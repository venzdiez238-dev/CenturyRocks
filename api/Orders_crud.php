<?php
// orders_Crud.php - WITH PAYMENT STATUS SYSTEM AND RECEIPT FEATURES
ob_start();
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', '../logs/php_errors.log');

header('Content-Type: application/json; charset=utf-8');
session_start();

function sendJsonResponse($data) {
    while (ob_get_level() > 0) ob_end_clean();
    header('Content-Type: application/json; charset=utf-8');
    $json = json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        $errorResponse = ['ok' => false, 'error' => 'JSON encoding failed'];
        echo json_encode($errorResponse);
    } else {
        echo $json;
    }
    exit;
}

// Error handler
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    error_log("Error [$errno]: $errstr in $errfile on line $errline");
    sendJsonResponse(['ok' => false, 'error' => "PHP Error: $errstr"]);
});

// Shutdown handler to catch fatal errors
register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        error_log("Fatal Error: " . $error['message']);
        sendJsonResponse(['ok' => false, 'error' => 'Fatal Error: ' . $error['message']]);
    }
});

try {
    require '../Project/dbcon.php';
} catch (Exception $e) {
    sendJsonResponse(['ok' => false, 'error' => 'Database connection failed: ' . $e->getMessage()]);
}

if (!isset($conn) || !$conn) {
    sendJsonResponse(['ok' => false, 'error' => 'Database connection failed']);
}

function sanitize_action($action) {
    $action = trim(strtolower($action ?? ''));
    return preg_replace('/[^a-z0-9_]/', '', $action);
}

function sanitize($data) {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

function validateFloat($value) {
    return filter_var($value, FILTER_VALIDATE_FLOAT) !== false ? floatval($value) : null;
}

function validateInt($value) {
    return filter_var($value, FILTER_VALIDATE_INT) !== false ? intval($value) : null;
}

if (!isset($_SESSION['user_id'])) {
    sendJsonResponse(['ok' => false, 'error' => 'Unauthorized']);
}

try {
    if (!$conn->set_charset('utf8mb4')) {
        sendJsonResponse(['ok' => false, 'error' => 'Database charset error']);
    }
} catch (Exception $e) {
    sendJsonResponse(['ok' => false, 'error' => 'Charset error: ' . $e->getMessage()]);
}

$user_id = $_SESSION['user_id'];
$action = sanitize_action($_POST['action'] ?? '');

function validateOrderDetails($details) {
    try {
        $items = json_decode($details, true);
        
        if (!is_array($items) || count($items) === 0) {
            throw new Exception('Order must contain at least one valid item');
        }
        
        foreach ($items as $item) {
            if (!isset($item['menu_id']) || !isset($item['quantity']) || !isset($item['price']) || !isset($item['menu_name'])) {
                throw new Exception('Each item must have menu_id, menu_name, quantity, and price');
            }
            
            if ($item['quantity'] < 1) {
                throw new Exception('Quantity must be at least 1');
            }
        }
        
        return $items;
    } catch (Exception $e) {
        throw new Exception('Invalid order details: ' . $e->getMessage());
    }
}

// 🎯 FIXED: Stock deduction function
function deductStockForOrder($conn, $menu_id, $quantity, $user_id, $order_id, $menu_name) {
    // Get current stock ONLY - availability is checked in order.php frontend
    $stmt = $conn->prepare("SELECT current_stock FROM menu_items WHERE id = ? AND user_id = ?");
    if ($stmt === false) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ii", $menu_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $menu = $result->fetch_assoc();
    
    if (!$menu) {
        throw new Exception("Menu item not found: $menu_name");
    }
    
    if ($menu['current_stock'] < $quantity) {
        throw new Exception("Insufficient stock for $menu_name. Available: {$menu['current_stock']}, Requested: $quantity");
    }
    
    // Update stock
    $new_stock = $menu['current_stock'] - $quantity;
    $availability = $new_stock > 0 ? 1 : 0;
    
    $update_stmt = $conn->prepare("UPDATE menu_items SET current_stock = ?, sold_quantity = sold_quantity + ?, availability = ?, last_stock_update = NOW() WHERE id = ? AND user_id = ?");
    if ($update_stmt === false) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    $update_stmt->bind_param("iiiii", $new_stock, $quantity, $availability, $menu_id, $user_id);
    
    if (!$update_stmt->execute()) {
        throw new Exception("Stock update failed: " . $update_stmt->error);
    }
    $update_stmt->close();
    
    return ['previous_stock' => $menu['current_stock'], 'new_stock' => $new_stock];
}

// 🎯 FIXED: Stock restoration function
function restoreStockForOrder($conn, $menu_id, $quantity, $user_id, $order_id, $menu_name) {
    // Get current stock
    $stmt = $conn->prepare("SELECT current_stock FROM menu_items WHERE id = ? AND user_id = ?");
    if ($stmt === false) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ii", $menu_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $menu = $result->fetch_assoc();
    
    if (!$menu) {
        error_log("Menu item not found during restoration: $menu_id");
        return;
    }
    
    // Restore stock
    $new_stock = $menu['current_stock'] + $quantity;
    $availability = 1;
    
    $update_stmt = $conn->prepare("UPDATE menu_items SET current_stock = ?, sold_quantity = GREATEST(0, sold_quantity - ?), availability = ?, last_stock_update = NOW() WHERE id = ? AND user_id = ?");
    if ($update_stmt === false) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    $update_stmt->bind_param("iiiii", $new_stock, $quantity, $availability, $menu_id, $user_id);
    
    if (!$update_stmt->execute()) {
        error_log("Stock restoration failed: " . $update_stmt->error);
    }
    $update_stmt->close();
}
// 🆕 NEW: Send receipt notification with user role
function sendReceiptNotification($conn, $order_id, $user_id) {
    try {
        // Get order details with user information
        $stmt = $conn->prepare("
            SELECT o.id, o.order_date, o.details, o.total, o.amount_paid, o.change_amount,
                   o.payment_method, o.payment_status, u.username, u.role
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.id = ? AND o.user_id = ?
        ");
        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("ii", $order_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        
        if (!$order) {
            throw new Exception("Order not found");
        }
        
        $details = json_decode($order['details'], true);
        $total = $order['total'];
        $amount_paid = $order['amount_paid'] ?? 0;
        $change_amount = $order['change_amount'] ?? 0;
        
        // Generate receipt content with user role
        $receipt_content = "=== Century Rocks Restaurant ===\n";
        $receipt_content .= "Order #{$order_id}\n";
        $receipt_content .= "Date: {$order['order_date']}\n";
        $receipt_content .= "Cashier: {$order['username']} ({$order['role']})\n";
        $receipt_content .= "========================\n";
        
        foreach ($details as $item) {
            $item_total = $item['price'] * $item['quantity'];
            $receipt_content .= "{$item['menu_name']} x{$item['quantity']} - ₱{$item_total}\n";
        }
        
        $receipt_content .= "========================\n";
        $receipt_content .= "Total: ₱{$total}\n";
        $receipt_content .= "Amount Paid: ₱{$amount_paid}\n";
        $receipt_content .= "Change: ₱{$change_amount}\n";
        $receipt_content .= "Payment Method: " . strtoupper($order['payment_method']) . "\n";
        $receipt_content .= "Payment Status: " . strtoupper($order['payment_status']) . "\n";
        $receipt_content .= "========================\n";
        $receipt_content .= "Thank you for your order!\n";
        $receipt_content .= "Generated by: {$order['username']} ({$order['role']})\n";
        
        // Log the notification
        error_log("RECEIPT NOTIFICATION for Order #{$order_id}:\n" . $receipt_content);
        
        return [
            'ok' => true,
            'message' => 'Receipt notification sent successfully',
            'order_id' => $order_id,
            'receipt_content' => $receipt_content,
            'user_role' => $order['role'],
            'cashier_name' => $order['username']
        ];
        
    } catch (Exception $e) {
        throw new Exception("Notification failed: " . $e->getMessage());
    }
}
// 🚀 MAIN ACTION HANDLER
try {
    if (empty($action)) {
        sendJsonResponse(['ok' => false, 'error' => 'Action parameter is required']);
    }
    
    switch ($action) {
       case 'create':
    $order_date = sanitize($_POST['order_date']);
    $details = $_POST['details'];
    $total = validateFloat($_POST['total']);
    $payment_status = sanitize($_POST['payment_status'] ?? 'pending');
    $payment_method = sanitize($_POST['payment_method'] ?? 'cash');
    $amount_paid = validateFloat($_POST['amount_paid'] ?? 0);
    $change_amount = validateFloat($_POST['change_amount'] ?? 0);

    // Validate payment status
    $allowed_statuses = ['pending', 'completed', 'canceled'];
    if (!in_array($payment_status, $allowed_statuses)) {
        $payment_status = 'pending';
    }

    // Validate payment method
    $allowed_methods = ['cash', 'card', 'online', 'other'];
    if (!in_array($payment_method, $allowed_methods)) {
        $payment_method = 'cash';
    }

    if (empty($order_date) || empty($details) || $total === null || $total <= 0) {
        sendJsonResponse(['ok' => false, 'error' => 'Missing or invalid required fields']);
    }

    $order_items = validateOrderDetails($details);
    
    $conn->begin_transaction();

    try {
        // Step 1: Validate stock for all items
        foreach ($order_items as $item) {
            $menu_id = validateInt($item['menu_id']);
            $quantity = validateInt($item['quantity']);
            $menu_name = $item['menu_name'];
            
            if (!$menu_id || !$quantity) {
                throw new Exception("Invalid item data: $menu_name");
            }
            
            // Check stock availability
            $menu_stmt = $conn->prepare("SELECT current_stock FROM menu_items WHERE id = ? AND user_id = ?");
            if ($menu_stmt === false) {
                throw new Exception("Prepare failed: " . $conn->error);
            }
            $menu_stmt->bind_param("ii", $menu_id, $user_id);
            $menu_stmt->execute();
            $result = $menu_stmt->get_result();
            $menu = $result->fetch_assoc();
            
            if (!$menu) {
                throw new Exception("Menu item not found: $menu_name");
            }
            
            if ($menu['current_stock'] < $quantity) {
                throw new Exception("Insufficient stock for $menu_name. Available: {$menu['current_stock']}, Requested: $quantity");
            }
        }
        
        // Step 2: Create order with payment info
        // FIXED: Added more fields to match database structure
        $stmt = $conn->prepare("
            INSERT INTO orders (
                order_date, 
                details, 
                total, 
                user_id, 
                payment_status, 
                payment_method,
                amount_paid,
                change_amount,
                status
            ) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        // FIXED: Decimal values should be bound as strings in bind_param
        // Also note: The database has a 'status' field separate from 'payment_status'
        // We need to set 'status' as 'completed' (or other value) based on your logic
        $status = 'completed'; // Or you might want to make this configurable
        
        // Convert decimal values to strings for bind_param
        $total_str = (string)$total;
$amount_paid_str = (string)$amount_paid;
$change_amount_str = (string)$change_amount;
        
        // FIXED: Changed "dd" to "sss" for decimal fields
        $stmt->bind_param("sssisssss", 
            $order_date,        // s - string
            $details,           // s - string
            $total_str,         // s - string (decimal)
            $user_id,           // i - integer
            $payment_status,    // s - string
            $payment_method,    // s - string
            $amount_paid_str,   // s - string (decimal)
            $change_amount_str, // s - string (decimal)
            $status             // s - string
        );
        
        if (!$stmt->execute()) {
            throw new Exception("Order creation failed: " . $stmt->error);
        }
        
        $order_id = $conn->insert_id;
        $stmt->close();

        // Step 3: 🎯 DEDUCT STOCK FOR EACH ITEM (only if status is not canceled)
        $stock_results = [];
        if ($payment_status !== 'canceled' && $status !== 'cancelled') {
            foreach ($order_items as $item) {
                $menu_id = validateInt($item['menu_id']);
                $quantity = validateInt($item['quantity']);
                $menu_name = $item['menu_name'];
                
                $stock_result = deductStockForOrder($conn, $menu_id, $quantity, $user_id, $order_id, $menu_name);
                $stock_results[] = [
                    'menu_name' => $menu_name,
                    'quantity' => $quantity,
                    'previous_stock' => $stock_result['previous_stock'],
                    'new_stock' => $stock_result['new_stock']
                ];
            }
        }

        $conn->commit();
        
        sendJsonResponse([
            'ok' => true, 
            'order_id' => $order_id, 
            'message' => 'Order created successfully',
            'payment_status' => $payment_status,
            'stock_changes' => $stock_results,
            'amount_paid' => $amount_paid,
            'change_amount' => $change_amount
        ]);

    } catch (Exception $e) {
        $conn->rollback();
        throw new Exception($e->getMessage());
    }
    break;
      
    
    if ($action == 'get_order_receipt') {
    $order_id = $_POST['order_id'] ?? 0;
    
    try {
        // Fetch the complete order with all details
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order) {
            echo json_encode([
                'ok' => true,
                'order' => $order
            ]);
        } else {
            echo json_encode([
                'ok' => false,
                'error' => 'Order not found'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            'ok' => false,
            'error' => 'Database error: ' . $e->getMessage()
        ]);
    }
    exit();
}

    
    case 'read':
    $stmt = $conn->prepare("
        SELECT id, order_date, details, total, amount_paid, change_amount, 
               payment_status, payment_method, status, date_created 
        FROM orders 
        WHERE user_id = ? 
        ORDER BY order_date DESC, id DESC
    ");
    if ($stmt === false) {
        sendJsonResponse(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
    }
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = [];

    while ($row = $result->fetch_assoc()) {
        $orders[] = [
            'id' => (int)$row['id'],
            'order_date' => $row['order_date'],
            'details' => $row['details'],
            'total' => (float)$row['total'],
            'amount_paid' => (float)$row['amount_paid'],
            'change_amount' => (float)$row['change_amount'],
            'payment_status' => $row['payment_status'],
            'payment_method' => $row['payment_method'],
            'status' => $row['status'],  // Added this line
            'date_created' => $row['date_created']
        ];
    }
    $stmt->close();
    
    sendJsonResponse($orders);
    break;

    
        case 'read_menu':
            // Read menu items for dropdown
            $stmt = $conn->prepare("
                SELECT id, menu_name, price, current_stock, schedule_days, production_unit 
                FROM menu_items 
                WHERE user_id = ? 
                ORDER BY menu_name
            ");
            if ($stmt === false) {
                sendJsonResponse(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
            }
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $menu_items = [];

            while ($row = $result->fetch_assoc()) {
                $menu_items[] = [
                    'id' => (int)$row['id'],
                    'menu_name' => $row['menu_name'],
                    'price' => (float)$row['price'],
                    'current_stock' => (int)$row['current_stock'],
                    'schedule_days' => $row['schedule_days'],
                    'production_unit' => $row['production_unit']
                ];
            }
            $stmt->close();
            
            sendJsonResponse($menu_items);
            break;

        case 'update_payment_status':
            $id = validateInt($_POST['id']);
            $payment_status = sanitize($_POST['payment_status']);
            
            if (!$id) sendJsonResponse(['ok' => false, 'error' => 'Invalid order ID']);
            
            // Validate payment status
            $allowed_statuses = ['pending', 'completed', 'canceled'];
            if (!in_array($payment_status, $allowed_statuses)) {
                sendJsonResponse(['ok' => false, 'error' => 'Invalid payment status']);
            }

            $conn->begin_transaction();
            
            try {
                // Get current order details
                $order_stmt = $conn->prepare("SELECT details, payment_status FROM orders WHERE id = ? AND user_id = ?");
                if ($order_stmt === false) {
                    throw new Exception("Prepare failed: " . $conn->error);
                }
                $order_stmt->bind_param("ii", $id, $user_id);
                $order_stmt->execute();
                $result = $order_stmt->get_result();
                $order = $result->fetch_assoc();
                
                if (!$order) {
                    throw new Exception("Order not found");
                }
                
                $current_status = $order['payment_status'];
                $details = json_decode($order['details'], true);
                
                // Handle stock adjustments based on status changes
                if ($current_status !== $payment_status) {
                    // If changing TO canceled, restore stock
                    if ($payment_status === 'canceled' && $current_status !== 'canceled') {
                        foreach ($details as $item) {
                            $menu_id = validateInt($item['menu_id']);
                            $quantity = validateInt($item['quantity']);
                            $menu_name = $item['menu_name'] ?? 'Unknown Item';
                            
                            if ($menu_id && $quantity) {
                                restoreStockForOrder($conn, $menu_id, $quantity, $user_id, $id, $menu_name);
                            }
                        }
                    }
                    // If changing FROM canceled, deduct stock
                    elseif ($current_status === 'canceled' && $payment_status !== 'canceled') {
                        foreach ($details as $item) {
                            $menu_id = validateInt($item['menu_id']);
                            $quantity = validateInt($item['quantity']);
                            $menu_name = $item['menu_name'] ?? 'Unknown Item';
                            
                            if ($menu_id && $quantity) {
                                $stock_result = deductStockForOrder($conn, $menu_id, $quantity, $user_id, $id, $menu_name);
                            }
                        }
                    }
                }
                
                // Update payment status
                $update_stmt = $conn->prepare("UPDATE orders SET payment_status = ? WHERE id = ? AND user_id = ?");
                if ($update_stmt === false) {
                    throw new Exception("Prepare failed: " . $conn->error);
                }
                $update_stmt->bind_param("sii", $payment_status, $id, $user_id);
                
                if (!$update_stmt->execute()) {
                    throw new Exception("Status update failed: " . $update_stmt->error);
                }
                
                $conn->commit();
                sendJsonResponse(['ok' => true, 'message' => 'Payment status updated successfully']);
                
            } catch (Exception $e) {
                $conn->rollback();
                throw new Exception($e->getMessage());
            }
            break;

        case 'send_receipt_notification':
            $order_id = validateInt($_POST['order_id']);
            
            if (!$order_id) {
                sendJsonResponse(['ok' => false, 'error' => 'Invalid order ID']);
            }
            
            try {
                $result = sendReceiptNotification($conn, $order_id, $user_id);
                sendJsonResponse($result);
            } catch (Exception $e) {
                sendJsonResponse(['ok' => false, 'error' => $e->getMessage()]);
            }
            break;

        case 'delete':
            $id = validateInt($_POST['id']);
            if (!$id) sendJsonResponse(['ok' => false, 'error' => 'Invalid order ID']);

            $conn->begin_transaction();
            
            try {
                // Get order details
                $order_stmt = $conn->prepare("SELECT details FROM orders WHERE id = ? AND user_id = ?");
                if ($order_stmt === false) {
                    throw new Exception("Prepare failed: " . $conn->error);
                }
                $order_stmt->bind_param("ii", $id, $user_id);
                $order_stmt->execute();
                $result = $order_stmt->get_result();
                $order = $result->fetch_assoc();
                
                if (!$order) {
                    throw new Exception("Order not found");
                }
                
                $details = json_decode($order['details'], true);
                if (!is_array($details)) {
                    throw new Exception("Invalid order details");
                }
                
                // 🎯 RESTORE STOCK FOR EACH ITEM
                foreach ($details as $item) {
                    $menu_id = validateInt($item['menu_id']);
                    $quantity = validateInt($item['quantity']);
                    $menu_name = $item['menu_name'] ?? 'Unknown Item';
                    
                    if ($menu_id && $quantity) {
                        restoreStockForOrder($conn, $menu_id, $quantity, $user_id, $id, $menu_name);
                    }
                }
                
                // Delete order
                $delete_stmt = $conn->prepare("DELETE FROM orders WHERE id = ? AND user_id = ?");
                if ($delete_stmt === false) {
                    throw new Exception("Prepare failed: " . $conn->error);
                }
                $delete_stmt->bind_param("ii", $id, $user_id);
                
                if (!$delete_stmt->execute()) {
                    throw new Exception("Order deletion failed: " . $delete_stmt->error);
                }
                
                $conn->commit();
                sendJsonResponse(['ok' => true, 'message' => 'Order deleted and stock restored']);
                
            } catch (Exception $e) {
                $conn->rollback();
                throw new Exception($e->getMessage());
            }
            break;

        case 'test':
            // Simple test endpoint
            sendJsonResponse(['ok' => true, 'message' => 'Orders API is working', 'user_id' => $user_id]);
            break;

        default:
            sendJsonResponse(['ok' => false, 'error' => 'Invalid action: ' . $action]);
    }

} catch (Exception $e) {
    if (isset($conn) && $conn instanceof mysqli) {
        $conn->rollback();
    }
    sendJsonResponse(['ok' => false, 'error' => $e->getMessage()]);
}

if (isset($conn)) $conn->close();
exit;
?>