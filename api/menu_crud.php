<?php
// menu_crud.php - STANDALONE API FILE

// Start output buffering to prevent any accidental output
ob_start();

// Set JSON header FIRST
header('Content-Type: application/json; charset=utf-8');

// Prevent caching
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

session_start();
require '../Project/dbcon.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Setup database tables
function setupDatabaseTables($conn) {
    $tables = [
        "CREATE TABLE IF NOT EXISTS menu_items (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            recipe_id INT NOT NULL,
            menu_name VARCHAR(255) NOT NULL,
            category VARCHAR(100) NOT NULL,
            recipe_cost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            description TEXT,
            schedule_days TEXT,
            production_quantity INT NOT NULL DEFAULT 1,
            production_unit VARCHAR(50) DEFAULT 'servings',
            initial_quantity INT NOT NULL DEFAULT 1,
            current_stock INT NOT NULL DEFAULT 1,
            sold_quantity INT NOT NULL DEFAULT 0,
            availability TINYINT(1) DEFAULT 1,
            disposed_at DATETIME DEFAULT NULL,
            disposal_reason VARCHAR(500) DEFAULT NULL,
            disposal_loss DECIMAL(10,2) DEFAULT NULL,
            disposal_quantity INT DEFAULT NULL,
            status ENUM('active', 'inactive', 'disposed') DEFAULT 'active',
            date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_user_id (user_id),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        
        "CREATE TABLE IF NOT EXISTS menu_disposal_history (
            id INT PRIMARY KEY AUTO_INCREMENT,
            menu_item_id INT NOT NULL,
            menu_name VARCHAR(255) NOT NULL,
            category VARCHAR(100) NOT NULL,
            disposed_quantity INT NOT NULL,
            disposal_reason TEXT,
            cost_per_unit DECIMAL(10,2) NOT NULL,
            total_loss DECIMAL(10,2) NOT NULL,
            disposed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            disposed_by INT NOT NULL,
            notes TEXT,
            INDEX idx_disposed_by (disposed_by)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    ];
    
    foreach ($tables as $query) {
        if (!$conn->query($query)) {
            error_log("Table creation error: " . $conn->error);
        }
    }
}

setupDatabaseTables($conn);

try {
    switch ($action) {
        case 'create':
        case 'update':
            $id = $action === 'update' ? intval($_POST['id'] ?? 0) : 0;
            $recipe_id = intval($_POST['recipe_id'] ?? 0);
            $menu_name = trim($_POST['menu_name'] ?? '');
            $category = trim($_POST['category'] ?? '');
            $recipe_cost = floatval($_POST['recipe_cost'] ?? 0);
            $price = floatval($_POST['price'] ?? 0);
            $description = trim($_POST['description'] ?? '');
            $schedule_days = $_POST['schedule_days'] ?? '[]';
            $production_quantity = intval($_POST['production_quantity'] ?? 1);
            $production_unit = trim($_POST['production_unit'] ?? 'servings');
            
            // Validate required fields
            if (($action === 'update' && !$id) || !$recipe_id || empty($menu_name) || empty($category)) {
                echo json_encode(['ok' => false, 'error' => 'Missing required fields']);
                exit();
            }
            
            $initial_quantity = $production_quantity;
            $current_stock = $initial_quantity;
            $availability = $current_stock > 0 ? 1 : 0;
            
            if ($action === 'create') {
                $stmt = $conn->prepare("INSERT INTO menu_items 
                    (user_id, recipe_id, menu_name, category, recipe_cost, price, description, schedule_days, 
                    production_quantity, production_unit, initial_quantity, current_stock, availability) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("iissddssisiii", $user_id, $recipe_id, $menu_name, $category, $recipe_cost, $price, 
                    $description, $schedule_days, $production_quantity, $production_unit, $initial_quantity, $current_stock, $availability);
            } else {
                $stmt = $conn->prepare("UPDATE menu_items SET 
                    recipe_id = ?, menu_name = ?, category = ?, recipe_cost = ?, price = ?, description = ?, 
                    schedule_days = ?, production_quantity = ?, production_unit = ?, initial_quantity = ?, 
                    current_stock = ?, availability = ? WHERE id = ? AND user_id = ?");
                $stmt->bind_param("ssddssisiiiii", $recipe_id, $menu_name, $category, $recipe_cost, $price, 
                    $description, $schedule_days, $production_quantity, $production_unit, $initial_quantity, 
                    $current_stock, $availability, $id, $user_id);
            }
            
            if ($stmt->execute()) {
                $menu_id = $action === 'create' ? $conn->insert_id : $id;
                echo json_encode(['ok' => true, 'message' => "Menu item {$action}d", 'menu_id' => $menu_id]);
            } else {
                echo json_encode(['ok' => false, 'error' => 'Database error: ' . $stmt->error]);
            }
            $stmt->close();
            break;
            
        case 'read':
            $stmt = $conn->prepare("SELECT * FROM menu_items WHERE user_id = ? AND status = 'active' ORDER BY category, menu_name");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $items = [];
            
            while ($row = $result->fetch_assoc()) {
                $items[] = $row;
            }
            $stmt->close();
            
            echo json_encode($items);
            break;
            
        case 'get_menu_item':
            $id = intval($_GET['id'] ?? $_POST['id'] ?? 0);
            if (!$id) {
                echo json_encode(['ok' => false, 'error' => 'Invalid ID']);
                exit();
            }
            
            $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $id, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                echo json_encode($row);
            } else {
                echo json_encode(['ok' => false, 'error' => 'Menu item not found']);
            }
            $stmt->close();
            break;
            
        case 'delete':
            $id = intval($_POST['id'] ?? 0);
            if (!$id) {
                echo json_encode(['ok' => false, 'error' => 'Invalid ID']);
                exit();
            }
            
            $stmt = $conn->prepare("UPDATE menu_items SET status = 'inactive' WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $id, $user_id);
            
            if ($stmt->execute()) {
                echo json_encode(['ok' => true, 'message' => 'Menu item deleted']);
            } else {
                echo json_encode(['ok' => false, 'error' => 'Delete failed']);
            }
            $stmt->close();
            break;
            
        case 'mark_disposed':
            $id = intval($_POST['id'] ?? 0);
            $reason = trim($_POST['reason'] ?? '');
            $quantity = intval($_POST['quantity'] ?? 0);
            $notes = trim($_POST['notes'] ?? '');
            
            if (!$id || !$reason || $quantity <= 0) {
                echo json_encode(['ok' => false, 'error' => 'Invalid disposal data']);
                exit();
            }
            
            // Get menu item
            $stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ii", $id, $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $menuItem = $result->fetch_assoc();
            $stmt->close();
            
            if (!$menuItem) {
                echo json_encode(['ok' => false, 'error' => 'Menu item not found']);
                exit();
            }
            
            if ($menuItem['status'] === 'disposed') {
                echo json_encode(['ok' => false, 'error' => 'Already disposed']);
                exit();
            }
            
            if ($menuItem['current_stock'] < $quantity) {
                echo json_encode(['ok' => false, 'error' => "Insufficient stock. Available: {$menuItem['current_stock']}"]);
                exit();
            }
            
            // Calculate loss
            $cost_per_unit = $menuItem['recipe_cost'] / $menuItem['production_quantity'];
            $total_loss = $cost_per_unit * $quantity;
            
            // Start transaction
            $conn->begin_transaction();
            
            try {
                // Update menu item
                $updateStmt = $conn->prepare("UPDATE menu_items SET 
                    current_stock = current_stock - ?,
                    sold_quantity = sold_quantity + ?,
                    availability = CASE WHEN (current_stock - ?) > 0 THEN 1 ELSE 0 END,
                    disposed_at = NOW(),
                    disposal_reason = ?,
                    disposal_loss = ?,
                    disposal_quantity = ?,
                    status = 'disposed'
                    WHERE id = ? AND user_id = ?");
                $updateStmt->bind_param("iiisdiii", $quantity, $quantity, $quantity, $reason, $total_loss, $quantity, $id, $user_id);
                $updateStmt->execute();
                $updateStmt->close();
                
                // Add to history
                $historyStmt = $conn->prepare("INSERT INTO menu_disposal_history 
                    (menu_item_id, menu_name, category, disposed_quantity, disposal_reason, 
                    cost_per_unit, total_loss, disposed_by, notes) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $historyStmt->bind_param("issisddis", $id, $menuItem['menu_name'], $menuItem['category'], 
                    $quantity, $reason, $cost_per_unit, $total_loss, $user_id, $notes);
                $historyStmt->execute();
                $historyStmt->close();
                
                $conn->commit();
                echo json_encode(['ok' => true, 'message' => 'Menu item disposed', 'loss' => $total_loss]);
                
            } catch (Exception $e) {
                $conn->rollback();
                echo json_encode(['ok' => false, 'error' => 'Transaction failed: ' . $e->getMessage()]);
            }
            break;
            
        case 'get_disposal_history':
            $stmt = $conn->prepare("SELECT * FROM menu_disposal_history WHERE disposed_by = ? ORDER BY disposed_at DESC");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $history = [];
            
            while ($row = $result->fetch_assoc()) {
                $history[] = $row;
            }
            $stmt->close();
            
            echo json_encode($history);
            break;
            
        case 'get_overall_totals':
            // Active items
            $activeStmt = $conn->prepare("SELECT 
                COUNT(*) as active_count,
                SUM(recipe_cost) as total_cost,
                SUM(price * production_quantity) as total_revenue
                FROM menu_items WHERE user_id = ? AND status = 'active'");
            $activeStmt->bind_param("i", $user_id);
            $activeStmt->execute();
            $activeResult = $activeStmt->get_result();
            $activeData = $activeResult->fetch_assoc();
            $activeStmt->close();
            
            // Disposed items
            $disposedStmt = $conn->prepare("SELECT COUNT(*) as disposed_count FROM menu_items WHERE user_id = ? AND status = 'disposed'");
            $disposedStmt->bind_param("i", $user_id);
            $disposedStmt->execute();
            $disposedResult = $disposedStmt->get_result();
            $disposedData = $disposedResult->fetch_assoc();
            $disposedStmt->close();
            
            // Total loss
            $lossStmt = $conn->prepare("SELECT COALESCE(SUM(total_loss), 0) as total_loss FROM menu_disposal_history WHERE disposed_by = ?");
            $lossStmt->bind_param("i", $user_id);
            $lossStmt->execute();
            $lossResult = $lossStmt->get_result();
            $lossData = $lossResult->fetch_assoc();
            $lossStmt->close();
            
            $totalCost = $activeData['total_cost'] ?? 0;
            $totalRevenue = $activeData['total_revenue'] ?? 0;
            $totalProfit = $totalRevenue - $totalCost;
            $totalLoss = $lossData['total_loss'] ?? 0;
            
            echo json_encode([
                'ok' => true,
                'activeItems' => intval($activeData['active_count'] ?? 0),
                'disposedItems' => intval($disposedData['disposed_count'] ?? 0),
                'totalCost' => floatval($totalCost),
                'totalRevenue' => floatval($totalRevenue),
                'totalProfit' => floatval($totalProfit),
                'totalLoss' => floatval($totalLoss)
            ]);
            break;
            
        default:
            echo json_encode(['ok' => false, 'error' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    error_log("Menu API Error: " . $e->getMessage());
    echo json_encode(['ok' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
// End output buffering and send
ob_end_flush();
?>