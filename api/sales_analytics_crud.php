<?php
// sales_analytics_crud.php - COMPREHENSIVE SALES ANALYTICS API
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
        case 'get_comprehensive_analytics':
            getComprehensiveAnalytics($conn, $user_id);
            break;
            
        case 'export_comprehensive_report':
            exportComprehensiveReport($conn, $user_id);
            break;
            
        case 'test':
            sendJsonResponse([
                'status' => 'success', 
                'message' => 'Sales Analytics API is working perfectly!',
                'timestamp' => date('Y-m-d H:i:s'),
                'user_id' => $user_id
            ]);
            break;
            
        default:
            sendJsonResponse(['error' => 'Invalid action: ' . $action]);
    }
} catch (Exception $e) {
    error_log("Error in sales_analytics_crud: " . $e->getMessage());
    sendJsonResponse(['error' => $e->getMessage()]);
}

function getComprehensiveAnalytics($conn, $user_id) {
    $start_date = $_POST['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
    $end_date = $_POST['end_date'] ?? date('Y-m-d');
    
    // Validate dates
    if (strtotime($start_date) > strtotime($end_date)) {
        sendJsonResponse(['error' => 'Start date cannot be later than end date']);
    }
    
    $analytics = [
        'sales_data' => getSalesData($conn, $user_id, $start_date, $end_date),
        'metrics' => calculateMetrics($conn, $user_id, $start_date, $end_date),
        'trends' => calculateTrends($conn, $user_id, $start_date, $end_date),
        'item_analysis' => getItemAnalysis($conn, $user_id, $start_date, $end_date),
        'daily_revenue' => getDailyRevenue($conn, $user_id, $start_date, $end_date),
        'top_items' => getTopItems($conn, $user_id, $start_date, $end_date),
        'daily_pattern' => getDailyPattern($conn, $user_id, $start_date, $end_date),
        'best_selling_item' => getBestSellingItem($conn, $user_id, $start_date, $end_date),
        'busiest_day' => getBusiestDay($conn, $user_id, $start_date, $end_date),
        'peak_hour' => getPeakHour($conn, $user_id, $start_date, $end_date)
    ];
    
    sendJsonResponse($analytics);
}

function getSalesData($conn, $user_id, $start_date, $end_date) {
    $sql = "SELECT id, order_date, details, total, date_created 
            FROM orders 
            WHERE user_id = ? 
            AND order_date BETWEEN ? AND ?
            ORDER BY order_date DESC, id DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $sales = [];
    while ($row = $result->fetch_assoc()) {
        $sales[] = $row;
    }
    
    return $sales;
}

function calculateMetrics($conn, $user_id, $start_date, $end_date) {
    $sql = "SELECT 
                COUNT(*) as total_orders,
                SUM(total) as total_revenue,
                AVG(total) as average_order_value
            FROM orders 
            WHERE user_id = ? 
            AND order_date BETWEEN ? AND ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $metrics = $result->fetch_assoc();
    
    // Calculate total items sold
    $items_sql = "SELECT details FROM orders WHERE user_id = ? AND order_date BETWEEN ? AND ?";
    $stmt = $conn->prepare($items_sql);
    $stmt->bind_param("iss", $user_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $total_items = 0;
    while ($row = $result->fetch_assoc()) {
        try {
            $details = json_decode($row['details'], true);
            if (is_array($details)) {
                foreach ($details as $item) {
                    $total_items += intval($item['quantity'] ?? 0);
                }
            }
        } catch (Exception $e) {
            // Skip invalid details
        }
    }
    
    $metrics['total_items_sold'] = $total_items;
    $metrics['days_in_period'] = max(1, (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24) + 1);
    $metrics['orders_per_day'] = $metrics['total_orders'] / $metrics['days_in_period'];
    
    return $metrics;
}

function calculateTrends($conn, $user_id, $start_date, $end_date) {
    // Get previous period for comparison
    $days = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24) + 1;
    $prev_start_date = date('Y-m-d', strtotime($start_date . " -$days days"));
    $prev_end_date = date('Y-m-d', strtotime($start_date . " -1 day"));
    
    $current_metrics = calculateMetrics($conn, $user_id, $start_date, $end_date);
    $previous_metrics = calculateMetrics($conn, $user_id, $prev_start_date, $prev_end_date);
    
    $trends = [];
    
    // Revenue trend
    if ($previous_metrics['total_revenue'] > 0) {
        $trends['revenue_trend'] = (($current_metrics['total_revenue'] - $previous_metrics['total_revenue']) / $previous_metrics['total_revenue']) * 100;
    } else {
        $trends['revenue_trend'] = $current_metrics['total_revenue'] > 0 ? 100 : 0;
    }
    
    // Orders trend
    if ($previous_metrics['total_orders'] > 0) {
        $trends['orders_trend'] = (($current_metrics['total_orders'] - $previous_metrics['total_orders']) / $previous_metrics['total_orders']) * 100;
    } else {
        $trends['orders_trend'] = $current_metrics['total_orders'] > 0 ? 100 : 0;
    }
    
    // AOV trend
    if ($previous_metrics['average_order_value'] > 0) {
        $trends['aov_trend'] = (($current_metrics['average_order_value'] - $previous_metrics['average_order_value']) / $previous_metrics['average_order_value']) * 100;
    } else {
        $trends['aov_trend'] = $current_metrics['average_order_value'] > 0 ? 100 : 0;
    }
    
    // Items trend
    if ($previous_metrics['total_items_sold'] > 0) {
        $trends['items_trend'] = (($current_metrics['total_items_sold'] - $previous_metrics['total_items_sold']) / $previous_metrics['total_items_sold']) * 100;
    } else {
        $trends['items_trend'] = $current_metrics['total_items_sold'] > 0 ? 100 : 0;
    }
    
    return $trends;
}

function getItemAnalysis($conn, $user_id, $start_date, $end_date) {
    $sql = "SELECT details FROM orders WHERE user_id = ? AND order_date BETWEEN ? AND ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $item_summary = [];
    
    while ($row = $result->fetch_assoc()) {
        try {
            $details = json_decode($row['details'], true);
            if (is_array($details)) {
                foreach ($details as $item) {
                    $menu_name = $item['menu_name'] ?? 'Unknown Item';
                    $quantity = intval($item['quantity'] ?? 0);
                    $price = floatval($item['price'] ?? 0);
                    
                    if (!isset($item_summary[$menu_name])) {
                        $item_summary[$menu_name] = [
                            'name' => $menu_name,
                            'quantity' => 0,
                            'revenue' => 0
                        ];
                    }
                    
                    $item_summary[$menu_name]['quantity'] += $quantity;
                    $item_summary[$menu_name]['revenue'] += $price * $quantity;
                }
            }
        } catch (Exception $e) {
            // Skip invalid details
        }
    }
    
    // Convert to array and sort by revenue
    $item_analysis = array_values($item_summary);
    usort($item_analysis, function($a, $b) {
        return $b['revenue'] - $a['revenue'];
    });
    
    return $item_analysis;
}

function getDailyRevenue($conn, $user_id, $start_date, $end_date) {
    $sql = "SELECT 
                order_date as date,
                SUM(total) as revenue,
                COUNT(*) as orders
            FROM orders 
            WHERE user_id = ? 
            AND order_date BETWEEN ? AND ?
            GROUP BY order_date 
            ORDER BY order_date";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $daily_revenue = [];
    while ($row = $result->fetch_assoc()) {
        $daily_revenue[] = $row;
    }
    
    return $daily_revenue;
}

function getTopItems($conn, $user_id, $start_date, $end_date) {
    $item_analysis = getItemAnalysis($conn, $user_id, $start_date, $end_date);
    return array_slice($item_analysis, 0, 15); // Return top 15 items
}

function getDailyPattern($conn, $user_id, $start_date, $end_date) {
    $sql = "SELECT 
                DAYNAME(order_date) as day_of_week,
                AVG(total) as revenue,
                COUNT(*) as orders
            FROM orders 
            WHERE user_id = ? 
            AND order_date BETWEEN ? AND ?
            GROUP BY DAYNAME(order_date)
            ORDER BY FIELD(DAYNAME(order_date), 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $daily_pattern = [];
    while ($row = $result->fetch_assoc()) {
        $daily_pattern[] = $row;
    }
    
    return $daily_pattern;
}

function getBestSellingItem($conn, $user_id, $start_date, $end_date) {
    $item_analysis = getItemAnalysis($conn, $user_id, $start_date, $end_date);
    return $item_analysis[0] ?? null;
}

function getBusiestDay($conn, $user_id, $start_date, $end_date) {
    $daily_revenue = getDailyRevenue($conn, $user_id, $start_date, $end_date);
    
    if (empty($daily_revenue)) {
        return null;
    }
    
    $busiest_day = $daily_revenue[0];
    foreach ($daily_revenue as $day) {
        if ($day['revenue'] > $busiest_day['revenue']) {
            $busiest_day = $day;
        }
    }
    
    return $busiest_day;
}

function getPeakHour($conn, $user_id, $start_date, $end_date) {
    $sql = "SELECT 
                HOUR(date_created) as hour,
                COUNT(*) as orders
            FROM orders 
            WHERE user_id = ? 
            AND order_date BETWEEN ? AND ?
            GROUP BY HOUR(date_created)
            ORDER BY orders DESC 
            LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $start_date, $end_date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        return $row['hour'] . ':00 - ' . ($row['hour'] + 1) . ':00';
    }
    
    return 'Not available';
}

function exportComprehensiveReport($conn, $user_id) {
    $start_date = $_POST['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
    $end_date = $_POST['end_date'] ?? date('Y-m-d');
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="sales_report_' . $start_date . '_to_' . $end_date . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    fputs($output, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));
    
    // Sales Data
    fputcsv($output, ['SALES DETAILS']);
    fputcsv($output, ['Order ID', 'Date', 'Items', 'Total (₱)']);
    
    $sales_data = getSalesData($conn, $user_id, $start_date, $end_date);
    foreach ($sales_data as $order) {
        $items = '';
        try {
            $details = json_decode($order['details'], true);
            if (is_array($details)) {
                $items = implode('; ', array_map(function($item) {
                    return $item['menu_name'] . ' x' . $item['quantity'];
                }, $details));
            }
        } catch (Exception $e) {
            $items = 'Error parsing items';
        }
        
        fputcsv($output, [
            $order['id'],
            $order['order_date'],
            $items,
            number_format($order['total'], 2)
        ]);
    }
    
    fputcsv($output, []); // Empty row
    
    // Item Summary
    fputcsv($output, ['ITEM PERFORMANCE SUMMARY']);
    fputcsv($output, ['Menu Item', 'Quantity Sold', 'Total Revenue (₱)', 'Average Price (₱)']);
    
    $item_analysis = getItemAnalysis($conn, $user_id, $start_date, $end_date);
    foreach ($item_analysis as $item) {
        $avg_price = $item['quantity'] > 0 ? $item['revenue'] / $item['quantity'] : 0;
        fputcsv($output, [
            $item['name'],
            $item['quantity'],
            number_format($item['revenue'], 2),
            number_format($avg_price, 2)
        ]);
    }
    
    fputcsv($output, []); // Empty row
    
    // Metrics
    fputcsv($output, ['KEY PERFORMANCE INDICATORS']);
    $metrics = calculateMetrics($conn, $user_id, $start_date, $end_date);
    fputcsv($output, ['Total Revenue (₱)', number_format($metrics['total_revenue'], 2)]);
    fputcsv($output, ['Total Orders', $metrics['total_orders']]);
    fputcsv($output, ['Total Items Sold', $metrics['total_items_sold']]);
    fputcsv($output, ['Average Order Value (₱)', number_format($metrics['average_order_value'], 2)]);
    fputcsv($output, ['Orders per Day', number_format($metrics['orders_per_day'], 1)]);
    
    fclose($output);
    exit;
}

$conn->close();
?>