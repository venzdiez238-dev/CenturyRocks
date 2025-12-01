<?php
session_start();
require '../Project/dbcon.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$user_id = $_SESSION['user_id'];

// Function to get expense summary
function getExpenseSummary($conn, $period = 'today', $startDate = null, $endDate = null) {
    $query = "SELECT SUM(cost) as total_expenses FROM recipes WHERE 1=1";
    $params = [];
    $types = "";
    
    switch ($period) {
        case 'today':
            $query .= " AND DATE(date_created) = CURDATE()";
            break;
        case 'week':
            $query .= " AND YEARWEEK(date_created, 1) = YEARWEEK(CURDATE(), 1)";
            break;
        case 'month':
            $query .= " AND MONTH(date_created) = MONTH(CURDATE()) AND YEAR(date_created) = YEAR(CURDATE())";
            break;
        case 'custom':
            if ($startDate && $endDate) {
                $query .= " AND DATE(date_created) BETWEEN ? AND ?";
                $params[] = $startDate;
                $params[] = $endDate;
                $types .= "ss";
            }
            break;
    }
    
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row['total_expenses'] ?? 0;
}

// Function to get overall recipe cost
function getOverallRecipeCost($conn, $recipeId = null) {
    if ($recipeId) {
        $query = "SELECT cost FROM recipes WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $recipeId);
        $stmt->execute();
        $result = $stmt->get_result();
        $recipe = $result->fetch_assoc();
        return $recipe['cost'] ?? 0;
    }
    return 0;
}

try {
    switch ($action) {
        case 'create':
        case 'update':
            $recipeId = $_POST['id'] ?? 0;
            $recipeName = trim($_POST['recipe_name'] ?? '');
            $category = trim($_POST['category'] ?? '');
            $cost = floatval($_POST['cost'] ?? 0);
            $sellingPrice = floatval($_POST['selling_price'] ?? 0);
            $ingredientsJson = $_POST['ingredients'] ?? '[]';
            
            // Debug logging
            error_log("Ingredients JSON received: " . $ingredientsJson);
            
            if (empty($recipeName) || empty($category)) {
                echo json_encode(['error' => 'Recipe name and category are required']);
                exit();
            }
            
            // Better JSON decoding with error handling
            $ingredients = json_decode($ingredientsJson, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log("JSON decode error: " . json_last_error_msg());
                echo json_encode(['error' => 'Invalid ingredients format: ' . json_last_error_msg()]);
                exit();
            }
            
            if (!is_array($ingredients) || empty($ingredients)) {
                echo json_encode(['error' => 'At least one ingredient is required']);
                exit();
            }
            
            $conn->begin_transaction();
            
            try {
                if ($action === 'create') {
                    $stmt = $conn->prepare("INSERT INTO recipes (recipe_name, category, cost, selling_price, ingredients) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssdds", $recipeName, $category, $cost, $sellingPrice, $ingredientsJson);
                    $stmt->execute();
                    $recipeId = $conn->insert_id;
                } else {
                    $stmt = $conn->prepare("UPDATE recipes SET recipe_name = ?, category = ?, cost = ?, selling_price = ?, ingredients = ?, last_updated = NOW() WHERE id = ?");
                    $stmt->bind_param("ssddsi", $recipeName, $category, $cost, $sellingPrice, $ingredientsJson, $recipeId);
                    $stmt->execute();
                }
                
                // Update inventory
                foreach ($ingredients as $ingredient) {
                    if (!isset($ingredient['inventory_id']) || !isset($ingredient['quantity'])) {
                        throw new Exception('Invalid ingredient data structure');
                    }
                    
                    $inventoryId = intval($ingredient['inventory_id']);
                    $quantityUsed = floatval($ingredient['quantity']);
                    
                    // Check if inventory item exists and has sufficient quantity
                    $checkStmt = $conn->prepare("SELECT quantity FROM inventory WHERE id = ?");
                    $checkStmt->bind_param("i", $inventoryId);
                    $checkStmt->execute();
                    $checkResult = $checkStmt->get_result();
                    
                    if ($checkResult->num_rows === 0) {
                        throw new Exception('Inventory item not found');
                    }
                    
                    $inventoryItem = $checkResult->fetch_assoc();
                    if ($inventoryItem['quantity'] < $quantityUsed) {
                        throw new Exception('Insufficient inventory for item ID: ' . $inventoryId);
                    }
                    
                    $updateStmt = $conn->prepare("UPDATE inventory SET quantity = quantity - ? WHERE id = ?");
                    $updateStmt->bind_param("di", $quantityUsed, $inventoryId);
                    $updateStmt->execute();
                }
                
                $conn->commit();
                echo json_encode(['ok' => true, 'message' => 'Recipe saved successfully']);
                
            } catch (Exception $e) {
                $conn->rollback();
                echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
            }
            break;

        case 'read':
            $categoryFilter = $_POST['category_filter'] ?? 'all';
            $dateFilter = $_POST['date_filter'] ?? 'all';
            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            
            $query = "SELECT id, recipe_name, category, cost, selling_price, ingredients, date_created, last_updated FROM recipes WHERE 1=1";
            $params = [];
            $types = "";
            
            if ($categoryFilter !== 'all') {
                $query .= " AND category = ?";
                $params[] = $categoryFilter;
                $types .= "s";
            }
            
            if ($dateFilter !== 'all') {
                $currentDate = date('Y-m-d');
                switch ($dateFilter) {
                    case 'today':
                        $query .= " AND DATE(date_created) = ?";
                        $params[] = $currentDate;
                        $types .= "s";
                        break;
                    case 'week':
                        $query .= " AND YEARWEEK(date_created, 1) = YEARWEEK(?, 1)";
                        $params[] = $currentDate;
                        $types .= "s";
                        break;
                    case 'month':
                        $query .= " AND MONTH(date_created) = MONTH(?) AND YEAR(date_created) = YEAR(?)";
                        $params[] = $currentDate;
                        $params[] = $currentDate;
                        $types .= "ss";
                        break;
                    case 'custom':
                        if (!empty($startDate) && !empty($endDate)) {
                            $query .= " AND DATE(date_created) BETWEEN ? AND ?";
                            $params[] = $startDate;
                            $params[] = $endDate;
                            $types .= "ss";
                        }
                        break;
                }
            }
            
            $query .= " ORDER BY last_updated DESC";
            
            $stmt = $conn->prepare($query);
            
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            $result = $stmt->get_result();
            $recipes = [];
            
            while ($row = $result->fetch_assoc()) {
                // Ensure ingredients is properly formatted
                if (!empty($row['ingredients'])) {
                    $ingredients = json_decode($row['ingredients'], true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        // If JSON is invalid, set to empty array
                        $row['ingredients'] = '[]';
                    }
                } else {
                    $row['ingredients'] = '[]';
                }
                $recipes[] = $row;
            }
            
            echo json_encode($recipes);
            break;

        case 'get_recipe':
            $recipeId = intval($_POST['id'] ?? 0);
            
            if ($recipeId <= 0) {
                echo json_encode(['error' => 'Invalid recipe ID']);
                exit();
            }
            
            $stmt = $conn->prepare("SELECT id, recipe_name, category, cost, selling_price, ingredients FROM recipes WHERE id = ?");
            $stmt->bind_param("i", $recipeId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                echo json_encode(['error' => 'Recipe not found']);
                exit();
            }
            
            $recipe = $result->fetch_assoc();
            
            // Validate ingredients JSON
            if (!empty($recipe['ingredients'])) {
                $ingredients = json_decode($recipe['ingredients'], true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $recipe['ingredients'] = '[]';
                }
            } else {
                $recipe['ingredients'] = '[]';
            }
            
            echo json_encode($recipe);
            break;

        case 'delete':
            $recipeId = intval($_POST['id'] ?? 0);
            
            if ($recipeId <= 0) {
                echo json_encode(['error' => 'Invalid recipe ID']);
                exit();
            }
            
            $stmt = $conn->prepare("SELECT recipe_name FROM recipes WHERE id = ?");
            $stmt->bind_param("i", $recipeId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                echo json_encode(['error' => 'Recipe not found']);
                exit();
            }
            
            $recipe = $result->fetch_assoc();
            $recipeName = $recipe['recipe_name'];
            
            $deleteStmt = $conn->prepare("DELETE FROM recipes WHERE id = ?");
            $deleteStmt->bind_param("i", $recipeId);
            
            if ($deleteStmt->execute()) {
                echo json_encode(['ok' => true, 'message' => 'Recipe deleted successfully']);
            } else {
                echo json_encode(['error' => 'Error deleting recipe']);
            }
            break;

        case 'history':
            $stmt = $conn->prepare("SELECT id, recipe_id, recipe_name, category, cost, selling_price, action, action_date, status FROM recipe_history ORDER BY action_date DESC LIMIT 100");
            $stmt->execute();
            $result = $stmt->get_result();
            $history = [];
            
            while ($row = $result->fetch_assoc()) {
                $history[] = $row;
            }
            
            echo json_encode($history);
            break;

        case 'get_expense_summary':
            $period = $_POST['period'] ?? 'today';
            $startDate = $_POST['start_date'] ?? null;
            $endDate = $_POST['end_date'] ?? null;
            
            $expenses = getExpenseSummary($conn, $period, $startDate, $endDate);
            echo json_encode(['total_expenses' => $expenses]);
            break;
            
        case 'get_overall_cost':
            $recipeId = $_POST['recipe_id'] ?? null;
            $cost = getOverallRecipeCost($conn, $recipeId);
            echo json_encode(['overall_cost' => $cost]);
            break;

        default:
            echo json_encode(['error' => 'Invalid action']);
    }

} catch (Exception $e) {
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
?>