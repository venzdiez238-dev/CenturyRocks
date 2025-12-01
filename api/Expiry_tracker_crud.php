<?php
// Expiry_tracker_crud.php - COMPLETE API
session_start();
require '../Project/dbcon.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

function sendJsonResponse($data) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    switch ($action) {
        case 'read_expiry_tracker':
            readExpiryTracker($conn, $user_id);
            break;
            
        case 'get_expiring_soon':
            getExpiringSoon($conn, $user_id);
            break;
            
        case 'get_expired_items':
            getExpiredItems($conn, $user_id);
            break;
            
        case 'discard_item':
            discardItem($conn, $user_id);
            break;
            
        case 'test':
            sendJsonResponse([
                'status' => 'success', 
                'message' => 'Expiry Tracker API is working perfectly!',
                'timestamp' => date('Y-m-d H:i:s'),
                'user_id' => $user_id
            ]);
            break;
            
        default:
            sendJsonResponse(['error' => 'Invalid action: ' . $action]);
    }
} catch (Exception $e) {
    error_log("Error in Expiry_tracker_crud: " . $e->getMessage());
    sendJsonResponse(['error' => $e->getMessage()]);
}

function readExpiryTracker($conn, $user_id) {
    $sql = "
        SELECT 
            id,
            item_name,
            category,
            quantity,
            unit,
            cost,
            expiry_date,
            CASE 
                WHEN expiry_date IS NULL THEN 999
                ELSE DATEDIFF(expiry_date, CURDATE())
            END as days_to_expiry,
            CASE 
                WHEN expiry_date IS NULL THEN 'no_expiry'
                WHEN DATEDIFF(expiry_date, CURDATE()) < 0 THEN 'expired'
                WHEN DATEDIFF(expiry_date, CURDATE()) <= 7 THEN 'critical'
                WHEN DATEDIFF(expiry_date, CURDATE()) <= 30 THEN 'warning'
                ELSE 'safe'
            END as status
        FROM inventory 
        WHERE user_id = ?
        ORDER BY 
            CASE 
                WHEN expiry_date IS NULL THEN 1
                ELSE 0
            END,
            expiry_date ASC
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        // Ensure proper data types
        $row['quantity'] = floatval($row['quantity']);
        $row['cost'] = floatval($row['cost'] ?? 0);
        $row['days_to_expiry'] = $row['days_to_expiry'] === 999 ? null : intval($row['days_to_expiry']);
        
        $items[] = $row;
    }
    
    sendJsonResponse($items);
}

function getExpiringSoon($conn, $user_id) {
    $sql = "
        SELECT 
            id,
            item_name,
            category,
            quantity,
            unit,
            expiry_date,
            DATEDIFF(expiry_date, CURDATE()) as days_to_expiry
        FROM inventory 
        WHERE user_id = ? 
        AND expiry_date IS NOT NULL
        AND DATEDIFF(expiry_date, CURDATE()) BETWEEN 0 AND 7
        ORDER BY expiry_date ASC
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    
    sendJsonResponse($items);
}

function getExpiredItems($conn, $user_id) {
    $sql = "
        SELECT 
            id,
            item_name,
            category,
            quantity,
            unit,
            expiry_date,
            DATEDIFF(expiry_date, CURDATE()) as days_to_expiry
        FROM inventory 
        WHERE user_id = ? 
        AND expiry_date IS NOT NULL
        AND DATEDIFF(expiry_date, CURDATE()) < 0
        ORDER BY expiry_date ASC
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    
    sendJsonResponse($items);
}

function discardItem($conn, $user_id) {
    $item_id = intval($_POST['item_id'] ?? 0);
    
    if (!$item_id) {
        sendJsonResponse(['error' => 'Invalid item ID']);
    }
    
    // Verify the item belongs to the user
    $checkSql = "SELECT id, item_name FROM inventory WHERE id = ? AND user_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ii", $item_id, $user_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    $item = $result->fetch_assoc();
    
    if (!$item) {
        sendJsonResponse(['error' => 'Item not found or access denied']);
    }
    
    // Log the discard action before removing
    logDiscardAction($conn, $item_id, $user_id, $item['item_name']);
    
    // Option 1: Set quantity to 0 (soft delete)
    $updateSql = "UPDATE inventory SET quantity = 0 WHERE id = ? AND user_id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("ii", $item_id, $user_id);
    
    if ($updateStmt->execute()) {
        sendJsonResponse([
            'success' => true, 
            'message' => 'Item discarded successfully',
            'item_name' => $item['item_name']
        ]);
    } else {
        sendJsonResponse(['error' => 'Failed to discard item']);
    }
}

function logDiscardAction($conn, $item_id, $user_id, $item_name) {
    $sql = "INSERT INTO expiry_discard_log (item_id, item_name, user_id, discarded_at) VALUES (?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isi", $item_id, $item_name, $user_id);
    $stmt->execute();
}

$conn->close();
?>