<?php
// menu_crud.php - UPDATED WITH DISPOSAL FEATURES
ob_start();
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '../logs/php_errors.log');

header('Content-Type: application/json; charset=utf-8');
session_start();

require '../Project/dbcon.php';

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

if (!isset($_SESSION['user_id'])) {
    sendJsonResponse(['ok' => false, 'error' => 'Unauthorized']);
}

if (!$conn->set_charset('utf8mb4')) {
    sendJsonResponse(['ok' => false, 'error' => 'Database charset error']);
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

function sanitize($data) {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

function validateFloat($value) {
    return filter_var($value, FILTER_VALIDATE_FLOAT) !== false ? floatval($value) : null;
}

function validateInt($value) {
    return filter_var($value, FILTER_VALIDATE_INT) !== false ? intval($value) : null;
}

// STOCK MANAGEMENT FUNCTIONS
function updateMenuStock($conn, $menu_id, $quantity_change, $user_id, $action_type = 'manual_adjust', $order_id = null, $reason = '') {
    $conn->begin_transaction();
    
    try {
        // Get current stock
        $stmt = $conn->prepare("SELECT current_stock, menu_name FROM menu_items WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $menu_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $menu = $result->fetch_assoc();
        
        if (!$menu) {
            throw new Exception("Menu item not found");
        }
        
        $previous_stock = $menu['current_stock'];
        $new_stock = $previous_stock + $quantity_change;
        
        // Prevent negative stock for deductions
        if ($new_stock < 0) {
            throw new Exception("Insufficient stock for {$menu['menu_name']}. Available: $previous_stock, Requested: " . abs($quantity_change));
        }
        
        // Calculate sold quantity change (opposite of stock change)
        $sold_change = -$quantity_change;
        
        // Update menu item
        $update_stmt = $conn->prepare("UPDATE menu_items SET 
            current_stock = ?,
            sold_quantity = sold_quantity + ?,
            availability = ?,
            last_stock_update = NOW()
            WHERE id = ? AND user_id = ?");
        
        $availability = $new_stock > 0 ? 1 : 0;
        $update_stmt->bind_param("iiiii", $new_stock, $sold_change, $availability, $menu_id, $user_id);
        
        if (!$update_stmt->execute()) {
            throw new Exception("Stock update failed: " . $update_stmt->error);
        }
        $update_stmt->close();
        
        // Log the change
        $log_stmt = $conn->prepare("INSERT INTO menu_stock_log 
            (menu_item_id, user_id, action, quantity_change, previous_stock, new_stock, reason, order_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $log_stmt->bind_param("iisiiisi", $menu_id, $user_id, $action_type, $quantity_change, $previous_stock, $new_stock, $reason, $order_id);
        
        if (!$log_stmt->execute()) {
            throw new Exception("Stock log failed: " . $log_stmt->error);
        }
        $log_stmt->close();
        
        $conn->commit();
        return [
            'success' => true,
            'menu_name' => $menu['menu_name'],
            'previous_stock' => $previous_stock,
            'new_stock' => $new_stock,
            'quantity_change' => $quantity_change
        ];
        
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
}

// MAIN ACTION HANDLER
try {
    switch ($action) {
        case 'create':
        case 'update':
            $id = $action === 'update' ? validateInt($_POST['id']) : null;
            $recipe_id = validateInt($_POST['recipe_id']);
            $menu_name = sanitize($_POST['menu_name']);
            $category = sanitize($_POST['category']);
            $recipe_cost = validateFloat($_POST['recipe_cost']);
            $price = validateFloat($_POST['price']);
            $description = sanitize($_POST['description']);
            $schedule_days = $_POST['schedule_days'] ?? '[]';
            $production_quantity = validateInt($_POST['production_quantity'] ?? 1);
            $production_unit = sanitize($_POST['production_unit'] ?? 'servings');

            // Validate required fields
            if (($action === 'update' && !$id) || !$recipe_id || empty($menu_name) || empty($category) || $recipe_cost === null || $price === null) {
                sendJsonResponse(['ok' => false, 'error' => 'Missing required fields']);
            }

            // Set stock values
            $initial_quantity = $production_quantity;
            $current_stock = $initial_quantity;
            $availability = $current_stock > 0 ? 1 : 0;

            // Save menu item
            if ($action === 'create') {
                $query = "INSERT INTO menu_items 
                    (user_id, recipe_id, menu_name, category, recipe_cost, price, description, schedule_days, 
                    production_quantity, production_unit, initial_quantity, current_stock, availability, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("iissddssisiii", $user_id, $recipe_id, $menu_name, $category, $recipe_cost, $price, 
                    $description, $schedule_days, $production_quantity, $production_unit, $initial_quantity, $current_stock, $availability);
            } else {
                $query = "UPDATE menu_items SET 
                    recipe_id = ?, menu_name = ?, category = ?, recipe_cost = ?, price = ?, description = ?, 
                    schedule_days = ?, production_quantity = ?, production_unit = ?, initial_quantity = ?, 
                    current_stock = ?, availability = ? WHERE id = ? AND user_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ssddssisiiiii", $recipe_id, $menu_name, $category, $recipe_cost, $price, 
                    $description, $schedule_days, $production_quantity, $production_unit, $initial_quantity, 
                    $current_stock, $availability, $id, $user_id);
            }

            if (!$stmt->execute()) {
                throw new Exception("Menu item save failed: " . $stmt->error);
            }
            
            $menu_id = $action === 'create' ? $conn->insert_id : $id;
            $stmt->close();

            sendJsonResponse(['ok' => true, 'message' => "Menu item {$action}d successfully", 'menu_id' => $menu_id]);
            break;

        case 'read':
            // Read only active (non-disposed) items
            $stmt = $conn->prepare("
                SELECT mi.*, r.recipe_name 
                FROM menu_items mi 
                LEFT JOIN recipes r ON mi.recipe_id = r.id 
                WHERE mi.user_id = ? AND mi.status = 'active'
                ORDER BY mi.category, mi.menu_name ASC
            ");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $menuItems = [];

            while ($row = $result->fetch_assoc()) {
                $menuItems[] = [
                    'id' => (int)$row['id'],
                    'recipe_id' => (int)$row['recipe_id'],
                    'menu_name' => $row['menu_name'],
                    'category' => $row['category'],
                    'recipe_cost' => (float)$row['recipe_cost'],
                    'price' => (float)$row['price'],
                    'description' => $row['description'],
                    'schedule_days' => $row['schedule_days'],
                    'production_quantity' => (int)$row['production_quantity'],
                    'production_unit' => $row['production_unit'],
                    'initial_quantity' => (int)$row['initial_quantity'],
                    'current_stock' => (int)$row['current_stock'],
                    'sold_quantity' => (int)$row['sold_quantity'],
                    'availability' => (bool)$row['availability'],
                    'recipe_name' => $row['recipe_name'],
                    'status' => $row['status']
                ];
            }
            $stmt->close();
            
            sendJsonResponse($menuItems);
            break;

        case 'get_recipes':
            // Get recipes for dropdown
            $stmt = $conn->prepare("
                SELECT id, recipe_name, category, cost, ingredients 
                FROM recipes 
                WHERE user_id = ? AND status = 'active'
                ORDER BY recipe_name ASC
            ");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $recipes = [];

            while ($row = $result->fetch_assoc()) {
                $recipes[] = [
                    'id' => (int)$row['id'],
                    'recipe_name' => $row['recipe_name'],
                    'category' => $row['category'],
                    'cost' => (float)$row['cost'],
                    'ingredients' => $row['ingredients']
                ];
            }
            $stmt->close();
            
            sendJsonResponse($recipes);
            break;

        case 'get_menu_item':
            $id = validateInt($_POST['id']);
            if (!$id) sendJsonResponse(['ok' => false, 'error' => 'Invalid menu item ID']);

            $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $id, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                sendJsonResponse([
                    'ok' => true,
                    'id' => (int)$row['id'],
                    'recipe_id' => (int)$row['recipe_id'],
                    'menu_name' => $row['menu_name'],
                    'category' => $row['category'],
                    'recipe_cost' => (float)$row['recipe_cost'],
                    'price' => (float)$row['price'],
                    'description' => $row['description'],
                    'schedule_days' => $row['schedule_days'],
                    'production_quantity' => (int)$row['production_quantity'],
                    'production_unit' => $row['production_unit'],
                    'initial_quantity' => (int)$row['initial_quantity'],
                    'current_stock' => (int)$row['current_stock'],
                    'sold_quantity' => (int)$row['sold_quantity'],
                    'availability' => (bool)$row['availability'],
                    'status' => $row['status']
                ]);
            } else {
                sendJsonResponse(['ok' => false, 'error' => 'Menu item not found']);
            }
            $stmt->close();
            break;

        case 'delete':
            $id = validateInt($_POST['id']);
            if (!$id) sendJsonResponse(['ok' => false, 'error' => 'Invalid menu item ID']);

            $stmt = $conn->prepare("UPDATE menu_items SET status = 'inactive' WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $id, $user_id);
            
            if ($stmt->execute()) {
                sendJsonResponse(['ok' => true, 'message' => 'Menu item deleted successfully']);
            } else {
                sendJsonResponse(['ok' => false, 'error' => 'Delete failed: ' . $stmt->error]);
            }
            $stmt->close();
            break;

        case 'mark_disposed':
            $id = validateInt($_POST['id']);
            $reason = sanitize($_POST['reason']);
            $quantity = validateInt($_POST['quantity']);
            $notes = sanitize($_POST['notes'] ?? '');
            
            if (!$id || !$reason || !$quantity || $quantity <= 0) {
                sendJsonResponse(['ok' => false, 'error' => 'Invalid disposal data']);
            }
            
            $conn->begin_transaction();
            
            try {
                // Get menu item details
                $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ? AND user_id = ?");
                $stmt->bind_param("ii", $id, $user_id);
                $stmt->execute();
                $result = $stmt->get_result();
                $menuItem = $result->fetch_assoc();
                
                if (!$menuItem) {
                    throw new Exception("Menu item not found");
                }
                
                // Calculate loss
                $cost_per_unit = $menuItem['recipe_cost'] / $menuItem['production_quantity'];
                $total_loss = $cost_per_unit * $quantity;
                
                // Check if we have enough stock
                if ($menuItem['current_stock'] < $quantity) {
                    throw new Exception("Insufficient stock. Available: {$menuItem['current_stock']}, Requested: $quantity");
                }
                
                // Deduct stock
                $updateStockStmt = $conn->prepare("UPDATE menu_items SET 
                    current_stock = current_stock - ?,
                    sold_quantity = sold_quantity + ?,
                    availability = CASE WHEN (current_stock - ?) > 0 THEN 1 ELSE 0 END,
                    disposed_at = NOW(),
                    disposal_reason = ?,
                    disposal_loss = ?,
                    disposal_quantity = ?,
                    status = 'disposed'
                    WHERE id = ? AND user_id = ?");
                
                $updateStockStmt->bind_param("iiisdiii", $quantity, $quantity, $quantity, $reason, $total_loss, $quantity, $id, $user_id);
                
                if (!$updateStockStmt->execute()) {
                    throw new Exception("Failed to update menu item: " . $updateStockStmt->error);
                }
                $updateStockStmt->close();
                
                // Record disposal in history table
                $historyStmt = $conn->prepare("INSERT INTO menu_disposal_history 
                    (menu_item_id, menu_name, category, disposed_quantity, disposal_reason, 
                    cost_per_unit, total_loss, disposed_by, notes) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $historyStmt->bind_param("issisddis", $id, $menuItem['menu_name'], $menuItem['category'], 
                    $quantity, $reason, $cost_per_unit, $total_loss, $user_id, $notes);
                
                if (!$historyStmt->execute()) {
                    throw new Exception("Failed to record disposal history: " . $historyStmt->error);
                }
                $historyStmt->close();
                
                $conn->commit();
                sendJsonResponse(['ok' => true, 'message' => 'Menu item marked as disposed successfully', 'loss' => $total_loss]);
                
            } catch (Exception $e) {
                $conn->rollback();
                sendJsonResponse(['ok' => false, 'error' => $e->getMessage()]);
            }
            break;

        case 'get_disposal_history':
            $stmt = $conn->prepare("
                SELECT 
                    mdh.id,
                    mdh.menu_item_id,
                    mdh.menu_name,
                    mdh.category,
                    mdh.disposed_quantity,
                    mdh.disposal_reason,
                    mdh.cost_per_unit,
                    mdh.total_loss,
                    mdh.disposed_at,
                    mdh.notes,
                    u.username as disposed_by_name
                FROM menu_disposal_history mdh
                LEFT JOIN users u ON mdh.disposed_by = u.id
                WHERE mdh.disposed_by = ?
                ORDER BY mdh.disposed_at DESC
            ");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $history = [];

            while ($row = $result->fetch_assoc()) {
                $history[] = [
                    'id' => (int)$row['id'],
                    'menu_item_id' => (int)$row['menu_item_id'],
                    'menu_name' => $row['menu_name'],
                    'category' => $row['category'],
                    'disposed_quantity' => (int)$row['disposed_quantity'],
                    'disposal_reason' => $row['disposal_reason'],
                    'cost_per_unit' => (float)$row['cost_per_unit'],
                    'total_loss' => (float)$row['total_loss'],
                    'disposed_at' => $row['disposed_at'],
                    'notes' => $row['notes'],
                    'disposed_by_name' => $row['disposed_by_name']
                ];
            }
            $stmt->close();
            
            sendJsonResponse($history);
            break;

        case 'update_stock':
            $menu_id = validateInt($_POST['menu_id']);
            $quantity = validateInt($_POST['quantity']);
            $action_type = sanitize($_POST['action_type'] ?? 'manual_adjust');
            $reason = sanitize($_POST['reason'] ?? 'Manual stock adjustment');
            
            if (!$menu_id || $quantity === null) {
                sendJsonResponse(['ok' => false, 'error' => 'Menu ID and quantity required']);
            }

            try {
                $result = updateMenuStock($conn, $menu_id, $quantity, $user_id, $action_type, null, $reason);
                sendJsonResponse(['ok' => true, 'message' => 'Stock updated successfully', 'data' => $result]);
            } catch (Exception $e) {
                sendJsonResponse(['ok' => false, 'error' => $e->getMessage()]);
            }
            break;

        case 'order_deduct_stock':
            $menu_id = validateInt($_POST['menu_id']);
            $quantity = validateInt($_POST['quantity']);
            $order_id = validateInt($_POST['order_id'] ?? null);
            
            if (!$menu_id || !$quantity) {
                sendJsonResponse(['ok' => false, 'error' => 'Menu ID and quantity required for stock deduction']);
            }

            try {
                // Use NEGATIVE quantity for deduction
                $result = updateMenuStock($conn, $menu_id, -$quantity, $user_id, 'order_deduct', $order_id, 'Order placement');
                sendJsonResponse(['ok' => true, 'message' => 'Stock deducted successfully', 'data' => $result]);
            } catch (Exception $e) {
                sendJsonResponse(['ok' => false, 'error' => $e->getMessage()]);
            }
            break;

        case 'order_restore_stock':
            $menu_id = validateInt($_POST['menu_id']);
            $quantity = validateInt($_POST['quantity']);
            $order_id = validateInt($_POST['order_id'] ?? null);
            
            if (!$menu_id || !$quantity) {
                sendJsonResponse(['ok' => false, 'error' => 'Menu ID and quantity required for stock restoration']);
            }

            try {
                // Use POSITIVE quantity for restoration
                $result = updateMenuStock($conn, $menu_id, $quantity, $user_id, 'order_restore', $order_id, 'Order cancellation');
                sendJsonResponse(['ok' => true, 'message' => 'Stock restored successfully', 'data' => $result]);
            } catch (Exception $e) {
                sendJsonResponse(['ok' => false, 'error' => $e->getMessage()]);
            }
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