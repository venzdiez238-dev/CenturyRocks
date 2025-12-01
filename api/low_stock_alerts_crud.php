<?php
// Low_stock_alerts_crud.php - FIXED SQL SYNTAX VERSION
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
        case 'read_low_stock':
            generateLowStockAlerts($conn, $user_id);
            break;
            
        case 'get_alert_history':
            getAlertHistory($conn, $user_id);
            break;
            
        case 'resolve_alert':
            resolveAlert($conn, $user_id);
            break;
            
        case 'dismiss_alert':
            dismissAlert($conn, $user_id);
            break;
            
        case 'test':
            sendJsonResponse([
                'status' => 'success', 
                'message' => 'Low Stock Alerts API is working perfectly!',
                'timestamp' => date('Y-m-d H:i:s'),
                'user_id' => $user_id
            ]);
            break;
            
        default:
            sendJsonResponse(['error' => 'Invalid action: ' . $action]);
    }
} catch (Exception $e) {
    error_log("Error in Low_stock_alerts_crud: " . $e->getMessage());
    sendJsonResponse(['error' => $e->getMessage()]);
}

function generateLowStockAlerts($conn, $user_id) {
    // Clear old unresolved alerts
    clearOldAlerts($conn);
    
    // Generate new alerts
    $inventoryAlerts = generateInventoryAlerts($conn, $user_id);
    $menuAlerts = generateMenuAlerts($conn, $user_id);
    
    $allAlerts = array_merge($inventoryAlerts, $menuAlerts);
    
    // Store alerts in database
    storeAlerts($conn, $allAlerts, $user_id);
    
    // Return current active alerts
    $activeAlerts = getActiveAlerts($conn, $user_id);
    
    sendJsonResponse($activeAlerts);
}

function generateInventoryAlerts($conn, $user_id) {
    $sql = "
        SELECT 
            id,
            item_name,
            category,
            quantity as current_quantity,
            unit,
            cost,
            expiry_date,
            minimum_stock as minimum_quantity,
            'inventory' as item_type
        FROM inventory 
        WHERE user_id = ? 
        HAVING current_quantity < minimum_quantity OR current_quantity <= 5
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $alerts = [];
    while ($row = $result->fetch_assoc()) {
        $currentQty = floatval($row['current_quantity']);
        $minQty = floatval($row['minimum_quantity']);
        
        // Determine alert level
        if ($currentQty <= 0) {
            $alertLevel = 'out_of_stock';
        } elseif ($currentQty <= 5) {
            $alertLevel = 'critical';
        } else {
            $alertLevel = 'low';
        }
        
        // Check expiry
        $daysUntilExpiry = getDaysUntilExpiry($row['expiry_date']);
        if ($daysUntilExpiry <= 7 && $daysUntilExpiry >= 0) {
            $alertLevel = 'expiring';
        } elseif ($daysUntilExpiry < 0) {
            $alertLevel = 'critical';
        }
        
        $row['alert_level'] = $alertLevel;
        $row['related_menus'] = getRelatedMenusForInventory($conn, $row['id']);
        $row['days_until_expiry'] = $daysUntilExpiry;
        
        $alerts[] = $row;
    }
    
    return $alerts;
}

function generateMenuAlerts($conn, $user_id) {
    $sql = "
        SELECT 
            id,
            menu_name as item_name,
            category,
            current_stock as current_quantity,
            production_unit as unit,
            recipe_cost as cost,
            NULL as expiry_date,
            5 as minimum_quantity,
            'menu' as item_type
        FROM menu_items 
        WHERE user_id = ? 
        HAVING current_quantity < 5
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $alerts = [];
    while ($row = $result->fetch_assoc()) {
        $currentQty = intval($row['current_quantity']);
        
        // Determine alert level for menu items
        if ($currentQty <= 0) {
            $alertLevel = 'out_of_stock';
        } elseif ($currentQty <= 2) {
            $alertLevel = 'critical';
        } else {
            $alertLevel = 'low';
        }
        
        $row['alert_level'] = $alertLevel;
        $row['related_menus'] = $row['item_name'];
        $row['days_until_expiry'] = 999;
        
        $alerts[] = $row;
    }
    
    return $alerts;
}

function getRelatedMenusForInventory($conn, $inventoryId) {
    try {
        $sql = "
            SELECT DISTINCT mi.menu_name
            FROM menu_items mi
            JOIN recipes r ON mi.recipe_id = r.id
            WHERE (r.ingredients LIKE CONCAT('%\"inventory_id\":', ?, '%')
               OR r.ingredients LIKE CONCAT('%\"inventory_id\":\"', ?, '\"%'))
            LIMIT 3
        ";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $inventoryId, $inventoryId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $menus = [];
        while ($row = $result->fetch_assoc()) {
            $menus[] = $row['menu_name'];
        }
        
        return !empty($menus) ? implode(', ', $menus) : 'Not used in menus';
        
    } catch (Exception $e) {
        return 'Error loading menu data';
    }
}

function getDaysUntilExpiry($expiryDate) {
    if (!$expiryDate || $expiryDate === '0000-00-00') return 999;
    
    try {
        $today = new DateTime();
        $expiry = new DateTime($expiryDate);
        $interval = $today->diff($expiry);
        return $interval->days * ($interval->invert ? -1 : 1);
    } catch (Exception $e) {
        return 999;
    }
}

function storeAlerts($conn, $alerts, $user_id) {
    foreach ($alerts as $alert) {
        // Check if alert already exists and is unresolved
        $checkSql = "SELECT id FROM low_stock_alerts 
                     WHERE item_id = ? AND item_type = ? AND is_resolved = FALSE";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("is", $alert['id'], $alert['item_type']);
        $checkStmt->execute();
        $existing = $checkStmt->get_result()->fetch_assoc();
        
        if (!$existing) {
            // Insert new alert
            $insertSql = "INSERT INTO low_stock_alerts 
                         (item_id, item_type, item_name, category, current_quantity, 
                          minimum_quantity, unit, alert_level, expiry_date, related_menus) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->bind_param("isssddssss", 
                $alert['id'],
                $alert['item_type'],
                $alert['item_name'],
                $alert['category'],
                $alert['current_quantity'],
                $alert['minimum_quantity'],
                $alert['unit'],
                $alert['alert_level'],
                $alert['expiry_date'],
                $alert['related_menus']
            );
            $insertStmt->execute();
            
            // Log the alert creation
            $alertId = $conn->insert_id;
            logAlertAction($conn, $alertId, 'created', 'Low stock alert generated automatically', $user_id);
        }
    }
}

function getActiveAlerts($conn, $user_id) {
    $sql = "
        SELECT 
            lsa.*,
            CASE 
                WHEN lsa.item_type = 'inventory' THEN i.quantity
                WHEN lsa.item_type = 'menu' THEN mi.current_stock
            END as current_quantity,
            CASE 
                WHEN lsa.item_type = 'inventory' THEN i.minimum_stock
                WHEN lsa.item_type = 'menu' THEN 5
            END as minimum_quantity,
            CASE 
                WHEN lsa.item_type = 'inventory' THEN i.expiry_date
                WHEN lsa.item_type = 'menu' THEN NULL
            END as expiry_date
        FROM low_stock_alerts lsa
        LEFT JOIN inventory i ON lsa.item_type = 'inventory' AND lsa.item_id = i.id AND i.user_id = ?
        LEFT JOIN menu_items mi ON lsa.item_type = 'menu' AND lsa.item_id = mi.id AND mi.user_id = ?
        WHERE lsa.is_resolved = FALSE
        ORDER BY 
            CASE lsa.alert_level 
                WHEN 'out_of_stock' THEN 1
                WHEN 'critical' THEN 2
                WHEN 'expiring' THEN 3
                WHEN 'low' THEN 4
                ELSE 5
            END,
            lsa.current_quantity ASC
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $alerts = [];
    while ($row = $result->fetch_assoc()) {
        // Update alert data with current information
        updateAlertData($conn, $row);
        
        $alerts[] = [
            'id' => $row['id'],
            'item_id' => $row['item_id'],
            'item_type' => $row['item_type'],
            'item_name' => $row['item_name'],
            'category' => $row['category'],
            'quantity' => floatval($row['current_quantity']),
            'minimum_stock' => floatval($row['minimum_quantity']),
            'unit' => $row['unit'],
            'alert_level' => $row['alert_level'],
            'expiry_date' => $row['expiry_date'],
            'related_menus' => $row['related_menus'],
            'days_until_expiry' => getDaysUntilExpiry($row['expiry_date'])
        ];
    }
    
    return $alerts;
}

function updateAlertData($conn, $alert) {
    // Check if alert should still be active
    $currentQty = floatval($alert['current_quantity']);
    $minQty = floatval($alert['minimum_quantity']);
    
    if ($currentQty >= $minQty && $currentQty > 5) {
        // Stock is now sufficient, resolve the alert
        $updateSql = "UPDATE low_stock_alerts SET is_resolved = TRUE, resolved_at = NOW() WHERE id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("i", $alert['id']);
        $updateStmt->execute();
    }
}

function clearOldAlerts($conn) {
    // Clear alerts older than 7 days
    $sql = "DELETE FROM low_stock_alerts WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 DAY) AND is_resolved = TRUE";
    $conn->query($sql);
}

function getAlertHistory($conn, $user_id) {
    $sql = "
        SELECT ah.*, lsa.item_name, lsa.alert_level
        FROM alert_history ah
        JOIN low_stock_alerts lsa ON ah.alert_id = lsa.id
        WHERE ah.user_id = ?
        ORDER BY ah.created_at DESC
        LIMIT 20
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $history = [];
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
    
    sendJsonResponse($history);
}

function resolveAlert($conn, $user_id) {
    $alert_id = intval($_POST['alert_id'] ?? 0);
    
    if (!$alert_id) {
        sendJsonResponse(['error' => 'Invalid alert ID']);
    }
    
    $sql = "UPDATE low_stock_alerts SET is_resolved = TRUE, resolved_at = NOW(), resolved_by = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $alert_id);
    
    if ($stmt->execute()) {
        logAlertAction($conn, $alert_id, 'resolved', 'Alert manually resolved by user', $user_id);
        sendJsonResponse(['success' => true, 'message' => 'Alert resolved successfully']);
    } else {
        sendJsonResponse(['error' => 'Failed to resolve alert']);
    }
}

function dismissAlert($conn, $user_id) {
    $alert_id = intval($_POST['alert_id'] ?? 0);
    
    if (!$alert_id) {
        sendJsonResponse(['error' => 'Invalid alert ID']);
    }
    
    $sql = "UPDATE low_stock_alerts SET is_resolved = TRUE, resolved_at = NOW(), resolved_by = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $alert_id);
    
    if ($stmt->execute()) {
        logAlertAction($conn, $alert_id, 'dismissed', 'Alert dismissed by user', $user_id);
        sendJsonResponse(['success' => true, 'message' => 'Alert dismissed successfully']);
    } else {
        sendJsonResponse(['error' => 'Failed to dismiss alert']);
    }
}

function logAlertAction($conn, $alert_id, $action_type, $description, $user_id) {
    $sql = "INSERT INTO alert_history (alert_id, action_type, description, user_id) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issi", $alert_id, $action_type, $description, $user_id);
    $stmt->execute();
}

$conn->close();
?>