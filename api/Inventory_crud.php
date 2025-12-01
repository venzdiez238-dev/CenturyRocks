<?php
// Start output buffering to capture any unintended output
ob_start();

// Set error reporting to log only, not display
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '../logs/php_errors.log');

// Set JSON header
header('Content-Type: application/json; charset=utf-8');

require '../Project/dbcon.php';
session_start();

// Function to send JSON response and exit
function sendJsonResponse($data) {
    ob_end_clean();
    echo json_encode($data, JSON_INVALID_UTF8_SUBSTITUTE);
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    sendJsonResponse(['ok' => false, 'error' => 'Unauthorized access']);
}

// Ensure database connection is UTF-8
if (!$conn->set_charset('utf8mb4')) {
    sendJsonResponse(['ok' => false, 'error' => 'Failed to set charset: ' . $conn->error]);
}

// Get the action from POST data
$action = isset($_POST['action']) ? trim($_POST['action']) : '';

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validateFloat($value) {
    return filter_var($value, FILTER_VALIDATE_FLOAT) !== false ? floatval($value) : null;
}

function validateInt($value) {
    return filter_var($value, FILTER_VALIDATE_INT) !== false ? intval($value) : null;
}

// Function to check if item is permanently disposed
function isItemPermanentlyDisposed($conn, $item_id) {
    $stmt = $conn->prepare("SELECT new_status FROM inventory_history WHERE item_id = ? AND new_status = 'Permanently Disposed' ORDER BY timestamp DESC LIMIT 1");
    if (!$stmt) return false;
    
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $is_disposed = $result->num_rows > 0;
    $stmt->close();
    
    return $is_disposed;
}

try {
    switch ($action) {
        case 'create':
            // Sanitize and validate input
            $item_name = sanitize($_POST['item_name'] ?? '');
            $category = sanitize($_POST['category'] ?? '');
            $food_category = sanitize($_POST['food_category'] ?? '');
            $quantity = validateFloat($_POST['quantity'] ?? 0);
            $unit = sanitize($_POST['unit'] ?? '');
            $cost = validateFloat($_POST['cost'] ?? 0);
            $selling_price = !empty($_POST['selling_price']) ? validateFloat($_POST['selling_price']) : null;
            $date_received = sanitize($_POST['date_received'] ?? '');
            $expiry_date = sanitize($_POST['expiry_date'] ?? '');
            $minimum_stock = validateFloat($_POST['minimum_stock'] ?? 10);

            // Validate required fields
            if (!$item_name || !$food_category || $quantity === null || !$unit || $cost === null || !$date_received || !$expiry_date || $minimum_stock === null) {
                sendJsonResponse(['ok' => false, 'error' => 'Missing or invalid required fields']);
            }

            // Insert new inventory item
            $stmt = $conn->prepare("INSERT INTO inventory (item_name, category, food_category, quantity, unit, cost, selling_price, date_received, expiry_date, minimum_stock, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                sendJsonResponse(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
            }
            $stmt->bind_param("sssdsddssdi", $item_name, $category, $food_category, $quantity, $unit, $cost, $selling_price, $date_received, $expiry_date, $minimum_stock, $_SESSION['user_id']);
            
            if ($stmt->execute()) {
                sendJsonResponse(['ok' => true, 'message' => 'Item created successfully']);
            } else {
                sendJsonResponse(['ok' => false, 'error' => 'Failed to create item: ' . $stmt->error]);
            }
            $stmt->close();
            break;

        case 'read':
            $category_filter = isset($_POST['category_filter']) && $_POST['category_filter'] !== 'all' ? sanitize($_POST['category_filter']) : null;
            
            $query = "SELECT id, item_name, category, food_category, quantity, unit, cost, selling_price, date_received, expiry_date, minimum_stock FROM inventory WHERE user_id = ?";
            $params = [$_SESSION['user_id']];
            $types = "i";

            if ($category_filter) {
                $query .= " AND food_category = ?";
                $params[] = $category_filter;
                $types .= "s";
            }

            $stmt = $conn->prepare($query);
            if (!$stmt) {
                sendJsonResponse(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
            }
            
            $stmt->bind_param($types, ...$params);
            if (!$stmt->execute()) {
                sendJsonResponse(['ok' => false, 'error' => 'Query execution failed: ' . $stmt->error]);
            }
            
            $result = $stmt->get_result();
            $inventory = [];
            while ($row = $result->fetch_assoc()) {
                $inventory[] = [
                    'id' => (int)$row['id'],
                    'item_name' => $row['item_name'] ?? '',
                    'category' => $row['category'] ?? '',
                    'food_category' => $row['food_category'] ?? '',
                    'quantity' => (float)$row['quantity'],
                    'unit' => $row['unit'] ?? '',
                    'cost' => (float)$row['cost'],
                    'selling_price' => $row['selling_price'] ? (float)$row['selling_price'] : null,
                    'date_received' => $row['date_received'] ?? '',
                    'expiry_date' => $row['expiry_date'] ?? '',
                    'minimum_stock' => (float)$row['minimum_stock']
                ];
            }
            
            sendJsonResponse($inventory);
            $stmt->close();
            break;

        case 'update':
            // Sanitize and validate input
            $id = validateInt($_POST['id'] ?? 0);
            $item_name = sanitize($_POST['item_name'] ?? '');
            $category = sanitize($_POST['category'] ?? '');
            $food_category = sanitize($_POST['food_category'] ?? '');
            $quantity = validateFloat($_POST['quantity'] ?? 0);
            $unit = sanitize($_POST['unit'] ?? '');
            $cost = validateFloat($_POST['cost'] ?? 0);
            $selling_price = !empty($_POST['selling_price']) ? validateFloat($_POST['selling_price']) : null;
            $date_received = sanitize($_POST['date_received'] ?? '');
            $expiry_date = sanitize($_POST['expiry_date'] ?? '');
            $minimum_stock = validateFloat($_POST['minimum_stock'] ?? 10);

            // Validate required fields
            if (!$id || !$item_name || !$food_category || $quantity === null || !$unit || $cost === null || !$date_received || !$expiry_date || $minimum_stock === null) {
                sendJsonResponse(['ok' => false, 'error' => 'Missing or invalid required fields']);
            }

            // Check if item is permanently disposed
            if (isItemPermanentlyDisposed($conn, $id)) {
                sendJsonResponse(['ok' => false, 'error' => 'Cannot update permanently disposed item. Please add as new stock.']);
            }

            // Check if item belongs to user
            $stmt = $conn->prepare("SELECT user_id FROM inventory WHERE id = ?");
            if (!$stmt) {
                sendJsonResponse(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
            }
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows === 0 || $result->fetch_assoc()['user_id'] != $_SESSION['user_id']) {
                sendJsonResponse(['ok' => false, 'error' => 'Unauthorized or item not found']);
            }
            $stmt->close();

            // Update inventory item
            $stmt = $conn->prepare("UPDATE inventory SET item_name = ?, category = ?, food_category = ?, quantity = ?, unit = ?, cost = ?, selling_price = ?, date_received = ?, expiry_date = ?, minimum_stock = ? WHERE id = ? AND user_id = ?");
            if (!$stmt) {
                sendJsonResponse(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
            }
            $stmt->bind_param("sssdsddssdii", $item_name, $category, $food_category, $quantity, $unit, $cost, $selling_price, $date_received, $expiry_date, $minimum_stock, $id, $_SESSION['user_id']);
            
            if ($stmt->execute()) {
                sendJsonResponse(['ok' => true, 'message' => 'Item updated successfully']);
            } else {
                sendJsonResponse(['ok' => false, 'error' => 'Failed to update item: ' . $stmt->error]);
            }
            $stmt->close();
            break;

        case 'delete':
            $id = validateInt($_POST['id'] ?? 0);
            
            if (!$id) {
                sendJsonResponse(['ok' => false, 'error' => 'Invalid item ID']);
            }

            // Check if item is permanently disposed
            if (isItemPermanentlyDisposed($conn, $id)) {
                sendJsonResponse(['ok' => false, 'error' => 'Cannot delete permanently disposed item.']);
            }

            // Check if item belongs to user
            $stmt = $conn->prepare("SELECT user_id FROM inventory WHERE id = ?");
            if (!$stmt) {
                sendJsonResponse(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
            }
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows === 0 || $result->fetch_assoc()['user_id'] != $_SESSION['user_id']) {
                sendJsonResponse(['ok' => false, 'error' => 'Unauthorized or item not found']);
            }
            $stmt->close();

            // Delete inventory item
            $stmt = $conn->prepare("DELETE FROM inventory WHERE id = ? AND user_id = ?");
            if (!$stmt) {
                sendJsonResponse(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
            }
            $stmt->bind_param("ii", $id, $_SESSION['user_id']);
            
            if ($stmt->execute()) {
                sendJsonResponse(['ok' => true, 'message' => 'Item deleted successfully']);
            } else {
                sendJsonResponse(['ok' => false, 'error' => 'Failed to delete item: ' . $stmt->error]);
            }
            $stmt->close();
            break;

        case 'update_disposal_status':
            $item_id = validateInt($_POST['item_id'] ?? 0);
            $status = sanitize($_POST['status'] ?? '');
            $reason = sanitize($_POST['reason'] ?? '');
            $notes = sanitize($_POST['notes'] ?? '');
            
            if (!$item_id || !$status) {
                sendJsonResponse(['ok' => false, 'error' => 'Invalid disposal status parameters']);
            }
            
            // Check if item is already permanently disposed
            if (isItemPermanentlyDisposed($conn, $item_id)) {
                sendJsonResponse(['ok' => false, 'error' => 'This item is permanently disposed and cannot be modified. Please add as new stock.']);
            }
            
            // Check if item exists and belongs to user, and get item_name
            $stmt = $conn->prepare("SELECT id, item_name, user_id FROM inventory WHERE id = ?");
            if (!$stmt) {
                sendJsonResponse(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
            }
            $stmt->bind_param("i", $item_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows === 0) {
                sendJsonResponse(['ok' => false, 'error' => 'Item not found']);
            }
            
            $item = $result->fetch_assoc();
            if ($item['user_id'] != $_SESSION['user_id']) {
                sendJsonResponse(['ok' => false, 'error' => 'Unauthorized access to this item']);
            }
            $stmt->close();
            
            // Get previous status from history
            $previous_status = 'In Stock'; // Default
            $prev_stmt = $conn->prepare("SELECT new_status FROM inventory_history WHERE item_id = ? ORDER BY timestamp DESC LIMIT 1");
            if ($prev_stmt) {
                $prev_stmt->bind_param("i", $item_id);
                $prev_stmt->execute();
                $prev_result = $prev_stmt->get_result();
                if ($prev_result->num_rows > 0) {
                    $previous_status = $prev_result->fetch_assoc()['new_status'];
                }
                $prev_stmt->close();
            }
            
            // For disposal, use "Permanently Disposed" status
            $final_status = ($status === 'Disposed') ? 'Permanently Disposed' : $status;
            
            // Log the status change with proper item_name
            $stmt = $conn->prepare("INSERT INTO inventory_history (item_id, item_name, previous_status, new_status, changed_by, reason, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) {
                sendJsonResponse(['ok' => false, 'error' => 'Prepare failed for history: ' . $conn->error]);
            }
            
            $changed_by = $_SESSION['username'] ?? 'System';
            $stmt->bind_param("issssss", $item_id, $item['item_name'], $previous_status, $final_status, $changed_by, $reason, $notes);
            
            if ($stmt->execute()) {
                sendJsonResponse(['ok' => true, 'message' => 'Item status updated successfully']);
            } else {
                sendJsonResponse(['ok' => false, 'error' => 'Failed to update item status: ' . $stmt->error]);
            }
            $stmt->close();
            break;

        case 'get_history':
            $stmt = $conn->prepare("SELECT item_id, item_name, previous_status, new_status, changed_by, notes, timestamp FROM inventory_history WHERE item_id IN (SELECT id FROM inventory WHERE user_id = ?) ORDER BY timestamp DESC");
            if (!$stmt) {
                sendJsonResponse(['ok' => false, 'error' => 'Prepare failed: ' . $conn->error]);
            }
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $history = [];
            while ($row = $result->fetch_assoc()) {
                $history[] = [
                    'item_id' => (int)$row['item_id'],
                    'item_name' => $row['item_name'],
                    'previous_status' => $row['previous_status'],
                    'new_status' => $row['new_status'],
                    'changed_by' => $row['changed_by'],
                    'notes' => $row['notes'],
                    'timestamp' => $row['timestamp']
                ];
            }
            sendJsonResponse($history);
            $stmt->close();
            break;

        default:
            sendJsonResponse(['ok' => false, 'error' => 'Invalid action']);
    }
} catch (Exception $e) {
    sendJsonResponse(['ok' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
ob_end_clean();
?>