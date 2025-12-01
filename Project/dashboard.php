<?php
session_start();
require 'dbcon.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Get real-time data for dashboard
$stats = [];

// Total Menu Items
$result = $conn->query("SELECT COUNT(*) as total FROM menu_items");
$stats['total_menu_items'] = $result->fetch_assoc()['total'];

// Total Orders Today
$result = $conn->query("SELECT COUNT(*) as total FROM orders WHERE DATE(order_date) = CURDATE()");
$stats['orders_today'] = $result->fetch_assoc()['total'];
 
// Total Sales Today
$result = $conn->query("SELECT COALESCE(SUM(total), 0) as total FROM orders WHERE DATE(order_date) = CURDATE()");
$stats['sales_today'] = $result->fetch_assoc()['total'];

// Low Stock Items
$result = $conn->query("SELECT COUNT(*) as total FROM inventory WHERE quantity < 10");
$stats['low_stock_items'] = $result->fetch_assoc()['total'];

// Expiring Soon Items
$result = $conn->query("SELECT COUNT(*) as total FROM inventory WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND expiry_date >= CURDATE()");
$stats['expiring_soon'] = $result->fetch_assoc()['total'];

// Recent Orders
$result = $conn->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 5");
$recent_orders = [];
while($row = $result->fetch_assoc()) {
    $recent_orders[] = $row;
}

// Get weekly sales data (compatible query)
$weekly_sales = [];
$result = $conn->query("
    SELECT 
        DAYNAME(order_date) as day_name,
        DAYOFWEEK(order_date) as day_num,
        COALESCE(SUM(total), 0) as total_sales,
        COUNT(*) as order_count
    FROM orders 
    WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DAYOFWEEK(order_date), DAYNAME(order_date)
    ORDER BY day_num
");

// Initialize all days with zero sales
$days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
$sales_data = array_fill_keys($days, 0);

while($row = $result->fetch_assoc()) {
    $sales_data[$row['day_name']] = floatval($row['total_sales']);
}

// Get inventory status
$result = $conn->query("
    SELECT 
        COUNT(*) as total_items,
        SUM(CASE WHEN quantity >= 10 THEN 1 ELSE 0 END) as in_stock,
        SUM(CASE WHEN quantity < 10 AND quantity > 0 THEN 1 ELSE 0 END) as low_stock,
        SUM(CASE WHEN quantity <= 0 THEN 1 ELSE 0 END) as out_of_stock
    FROM inventory
");
$inventory_stats = $result->fetch_assoc();

// Get top selling items (simplified query)
$result = $conn->query("
    SELECT m.menu_name, m.sold_quantity as total_sold
    FROM menu_items m 
    ORDER BY m.sold_quantity DESC 
    LIMIT 5
");
$top_selling = [];
while($row = $result->fetch_assoc()) {
    $top_selling[] = $row;
}

// Get today's hourly sales
$result = $conn->query("
    SELECT 
        HOUR(order_date) as hour,
        COALESCE(SUM(total), 0) as total_sales
    FROM orders 
    WHERE DATE(order_date) = CURDATE()
    GROUP BY HOUR(order_date)
    ORDER BY hour
");
$hourly_sales = array_fill(0, 24, 0);
while($row = $result->fetch_assoc()) {
    $hourly_sales[$row['hour']] = floatval($row['total_sales']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Century Rocks Restaurant | Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --gold: #d4af37;
    --gold-light: #f4e4a9;
    --dark-bg: #0a0a0a;
    --dark-card: #1a1a1a;
    --darker-card: #151515;
    --card-bg: rgba(255,255,255,0.05);
    --text-light: #ffffff;
    --text-muted: #bbbbbb;
    --success: #28a745;
    --danger: #dc3545;
    --warning: #ffc107;
    --info: #17a2b8;
    --border-radius: 12px;
    --transition: all 0.3s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: var(--dark-bg);
    color: var(--text-light);
    display: flex;
    min-height: 100vh;
    overflow-x: hidden;
}

.main-content {
    flex: 1;
    margin-left: 280px;
    padding: 30px;
    width: calc(100% - 280px);
    min-height: 100vh;
    transition: var(--transition);
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.dashboard-title {
    color: var(--gold);
    font-size: 2.5rem;
    margin: 0;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 15px;
}

.refresh-btn {
    background: var(--gold);
    border: none;
    padding: 12px 24px;
    color: #000;
    font-weight: bold;
    cursor: pointer;
    border-radius: var(--border-radius);
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 1rem;
}

.refresh-btn:hover {
    background: var(--gold-light);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: linear-gradient(145deg, var(--dark-card), var(--darker-card));
    padding: 25px;
    border-radius: var(--border-radius);
    border: 1px solid rgba(212,175,55,0.15);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    min-height: 180px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(212,175,55,0.15);
    border-color: rgba(212,175,55,0.3);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--gold);
}

.stat-card.warning::before {
    background: var(--warning);
}

.stat-card.danger::before {
    background: var(--danger);
}

.stat-card.success::before {
    background: var(--success);
}

.stat-card.info::before {
    background: var(--info);
}

.stat-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
    opacity: 0.9;
}

.stat-value {
    font-size: 2.2rem;
    font-weight: bold;
    color: var(--gold);
    margin-bottom: 5px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.stat-label {
    color: var(--text-muted);
    font-size: 1rem;
    font-weight: 500;
    margin-bottom: 8px;
}

.stat-change {
    font-size: 0.9rem;
    margin-top: 8px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.positive {
    color: var(--success);
}

.negative {
    color: var(--danger);
}

.charts-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 25px;
    margin-bottom: 40px;
}

.chart-card {
    background: linear-gradient(145deg, var(--dark-card), var(--darker-card));
    padding: 25px;
    border-radius: var(--border-radius);
    border: 1px solid rgba(212,175,55,0.15);
    min-height: 400px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.chart-title {
    color: var(--gold);
    font-size: 1.3rem;
    margin-bottom: 20px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.chart-container {
    height: 300px;
    position: relative;
    width: 100%;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.action-btn {
    background: rgba(212,175,55,0.1);
    border: 2px solid var(--gold);
    color: var(--gold);
    padding: 20px;
    border-radius: var(--border-radius);
    cursor: pointer;
    transition: var(--transition);
    text-align: center;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    min-height: 100px;
    justify-content: center;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.action-btn:hover {
    background: var(--gold);
    color: #000;
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(212,175,55,0.3);
}

.action-icon {
    font-size: 2rem;
}

.tables-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-bottom: 40px;
}

.table-card {
    background: linear-gradient(145deg, var(--dark-card), var(--darker-card));
    padding: 25px;
    border-radius: var(--border-radius);
    border: 1px solid rgba(212,175,55,0.15);
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    table-layout: fixed;
}

.table th, .table td {
    border-bottom: 1px solid rgba(255,255,255,0.1);
    padding: 12px 15px;
    text-align: left;
    word-wrap: break-word;
    overflow: hidden;
    text-overflow: ellipsis;
}

.table th {
    color: var(--gold);
    font-weight: 600;
    font-size: 0.9rem;
    background: rgba(212,175,55,0.05);
}

.table td {
    font-size: 0.9rem;
}

.table tr:last-child td {
    border-bottom: none;
}

.table tr:hover td {
    background: rgba(212,175,55,0.05);
}

.badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: bold;
    text-transform: uppercase;
    white-space: nowrap;
}

.badge-success {
    background: var(--success);
    color: #000;
}

.badge-warning {
    background: var(--warning);
    color: #000;
}

.badge-danger {
    background: var(--danger);
    color: #fff;
}

.loading {
    text-align: center;
    padding: 20px;
    color: var(--gold);
}

.realtime-indicator {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.8rem;
    color: var(--success);
    margin-left: 10px;
}

.pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

/* Additional Charts Section */
.additional-charts {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-bottom: 40px;
}

/* Responsive Design */
@media (max-width: 1600px) {
    .main-content {
        margin-left: 280px;
        width: calc(100% - 280px);
        padding: 25px;
    }
}

@media (max-width: 1400px) {
    .main-content {
        margin-left: 280px;
        width: calc(100% - 280px);
        padding: 20px;
    }
    
    .charts-grid {
        grid-template-columns: 1fr;
    }
    
    .additional-charts {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 1200px) {
    .main-content {
        margin-left: 0;
        width: 100%;
        padding: 20px;
    }
    
    .tables-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 992px) {
    .main-content {
        width: 100%;
        padding: 15px;
        margin-left: 0;
    }
    
    .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .dashboard-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .dashboard-title {
        font-size: 2rem;
    }
    
    .chart-card {
        min-height: 350px;
    }
    
    .quick-actions {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-actions {
        grid-template-columns: 1fr 1fr;
    }
    
    .chart-container {
        height: 250px;
    }
    
    .main-content {
        padding: 10px;
    }
    
    .stat-card {
        padding: 20px;
        min-height: 160px;
    }
}

@media (max-width: 576px) {
    .main-content {
        padding: 10px;
    }
    
    .quick-actions {
        grid-template-columns: 1fr;
    }
    
    .chart-card {
        padding: 15px;
        min-height: 300px;
    }
    
    .table-card {
        padding: 15px;
    }
    
    .table th, .table td {
        padding: 8px 10px;
        font-size: 0.8rem;
    }
    
    .dashboard-title {
        font-size: 1.8rem;
    }
    
    .stat-value {
        font-size: 1.8rem;
    }
}

/* Ensure tables are scrollable on mobile */
.table-card {
    overflow-x: auto;
}

/* Fix for chart responsiveness */
.chart-container canvas {
    max-width: 100%;
    height: auto !important;
}

/* Status indicators */
.status-indicator {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin-right: 8px;
}

.status-active {
    background: var(--success);
}

.status-pending {
    background: var(--warning);
}

.status-inactive {
    background: var(--danger);
}

/* Card header improvements */
.card-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 20px;
}

.view-all {
    color: var(--gold);
    text-decoration: none;
    font-size: 0.9rem;
    transition: var(--transition);
}

.view-all:hover {
    text-decoration: underline;
}
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="main-content">
    <div class="dashboard-header">
        <h1 class="dashboard-title">
            <i class="fas fa-chart-line"></i> Dashboard
                     <span class="realtime-indicator">
                <span class="pulse">●</span> Live
            </span>
        </h1>
        <button class="refresh-btn" onclick="refreshDashboard()">
            <i class="fas fa-sync-alt"></i> Refresh Data
        </button>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-utensils"></i></div>
            <div class="stat-value"><?php echo $stats['total_menu_items']; ?></div>
            <div class="stat-label">Total Menu Items</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i> Active
            </div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
            <div class="stat-value"><?php echo $stats['orders_today']; ?></div>
            <div class="stat-label">Orders Today</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i> Today's Count
            </div>
        </div>
        
        <div class="stat-card info">
            <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-value">₱<?php echo number_format($stats['sales_today'], 2); ?></div>
            <div class="stat-label">Sales Today</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i> Revenue
            </div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div class="stat-value"><?php echo $stats['low_stock_items']; ?></div>
            <div class="stat-label">Low Stock Items</div>
            <div class="stat-change negative">
                <i class="fas fa-exclamation-circle"></i> Need attention
            </div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-value"><?php echo $stats['expiring_soon']; ?></div>
            <div class="stat-label">Expiring Soon</div>
            <div class="stat-change negative">
                <i class="fas fa-exclamation-circle"></i> Check inventory
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="../Modules/menu.php" class="action-btn">
            <span class="action-icon"><i class="fas fa-utensils"></i></span>
            <span>Menu Management</span>
        </a>
        <a href="../Modules/Orders.php" class="action-btn">
            <span class="action-icon"><i class="fas fa-clipboard-list"></i></span>
            <span>Place Order</span>
        </a>
        <a href="../Modules/Recipes.php" class="action-btn">
            <span class="action-icon"><i class="fas fa-mortar-pestle"></i></span>
            <span>Recipes</span>
        </a>
        <a href="../Modules/inventory.php" class="action-btn">
            <span class="action-icon"><i class="fas fa-boxes"></i></span>
            <span>Inventory</span>
        </a>
        <a href="../Modules/stock_movements.php" class="action-btn">
            <span class="action-icon"><i class="fas fa-exchange-alt"></i></span>
            <span>Stock Movements</span>
        </a>
        <a href="../Modules/Low_stock_alerts.php" class="action-btn">
            <span class="action-icon"><i class="fas fa-bell"></i></span>
            <span>Low Stock Alerts</span>
        </a>
    </div>

    <!-- Charts and Tables -->
    <div class="charts-grid">
        <div class="chart-card">
            <h3 class="chart-title">
                <i class="fas fa-chart-bar"></i> Sales Performance (Last 7 Days)
            </h3>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
        
        <div class="chart-card">
            <h3 class="chart-title">
                <i class="fas fa-box-open"></i> Inventory Status
            </h3>
            <div class="chart-container">
                <canvas id="inventoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Charts -->
    <div class="additional-charts">
        <div class="chart-card">
            <h3 class="chart-title">
                <i class="fas fa-chart-line"></i> Today's Hourly Sales
            </h3>
            <div class="chart-container">
                <canvas id="hourlySalesChart"></canvas>
            </div>
        </div>
        
        <div class="chart-card">
            <h3 class="chart-title">
                <i class="fas fa-chart-pie"></i> Order Status Distribution
            </h3>
            <div class="chart-container">
                <canvas id="orderStatusChart"></canvas>
            </div>
        </div>
    </div>

    <div class="tables-grid">
        <div class="table-card">
            <div class="card-header">
                <h3 class="chart-title">
                    <i class="fas fa-receipt"></i> Recent Orders
                </h3>
                <a href="../Modules/Orders.php" class="view-all">View All</a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recent_orders as $order): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                        <td>₱<?php echo number_format($order['total'], 2); ?></td>
                        <td><span class="badge badge-success">Completed</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="table-card">
            <div class="card-header">
                <h3 class="chart-title">
                    <i class="fas fa-star"></i> Top Selling Items
                </h3>
                <a href="../Modules/menu.php" class="view-all">View All</a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Menu Item</th>
                        <th>Quantity Sold</th>
                        <th>Performance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($top_selling as $item): ?>
                    <tr>
                        <td><?php echo $item['menu_name']; ?></td>
                        <td><?php echo $item['total_sold'] ?? 0; ?></td>
                        <td>
                            <span class="badge badge-success">Popular</span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Initialize charts
let salesChart, inventoryChart, hourlySalesChart, orderStatusChart;

function initCharts() {
    // Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    salesChart = new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Sales (₱)',
                data: [
                    <?php echo $sales_data['Monday']; ?>,
                    <?php echo $sales_data['Tuesday']; ?>,
                    <?php echo $sales_data['Wednesday']; ?>,
                    <?php echo $sales_data['Thursday']; ?>,
                    <?php echo $sales_data['Friday']; ?>,
                    <?php echo $sales_data['Saturday']; ?>,
                    <?php echo $sales_data['Sunday']; ?>
                ],
                borderColor: '#d4af37',
                backgroundColor: 'rgba(212, 175, 55, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointBackgroundColor: '#d4af37',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { 
                        color: '#fff',
                        font: { size: 12 }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { 
                        color: '#bbb',
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                },
                x: {
                    ticks: { color: '#bbb' },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                }
            }
        }
    });

    // Inventory Chart
    const inventoryCtx = document.getElementById('inventoryChart').getContext('2d');
    inventoryChart = new Chart(inventoryCtx, {
        type: 'doughnut',
        data: {
            labels: ['In Stock', 'Low Stock', 'Out of Stock'],
            datasets: [{
                data: [
                    <?php echo $inventory_stats['in_stock'] ?? 0; ?>,
                    <?php echo $inventory_stats['low_stock'] ?? 0; ?>,
                    <?php echo $inventory_stats['out_of_stock'] ?? 0; ?>
                ],
                backgroundColor: [
                    '#28a745',
                    '#ffc107',
                    '#dc3545'
                ],
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { 
                        color: '#fff',
                        font: { size: 11 }
                    }
                }
            },
            cutout: '60%'
        }
    });

    // Hourly Sales Chart
    const hourlySalesCtx = document.getElementById('hourlySalesChart').getContext('2d');
    hourlySalesChart = new Chart(hourlySalesCtx, {
        type: 'bar',
        data: {
            labels: Array.from({length: 24}, (_, i) => i + ':00'),
            datasets: [{
                label: 'Sales (₱)',
                data: [
                    <?php echo implode(',', $hourly_sales); ?>
                ],
                backgroundColor: 'rgba(212, 175, 55, 0.7)',
                borderColor: '#d4af37',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { 
                        color: '#fff',
                        font: { size: 12 }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { 
                        color: '#bbb',
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        }
                    },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                },
                x: {
                    ticks: { 
                        color: '#bbb',
                        maxTicksLimit: 12
                    },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                }
            }
        }
    });

    // Order Status Chart
    const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');
    orderStatusChart = new Chart(orderStatusCtx, {
        type: 'pie',
        data: {
            labels: ['Completed', 'Processing', 'Pending', 'Cancelled'],
            datasets: [{
                data: [65, 15, 15, 5],
                backgroundColor: [
                    '#28a745',
                    '#17a2b8',
                    '#ffc107',
                    '#dc3545'
                ],
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { 
                        color: '#fff',
                        font: { size: 11 }
                    }
                }
            }
        }
    });
}

// Refresh dashboard data
function refreshDashboard() {
    const refreshBtn = document.querySelector('.refresh-btn');
    const originalText = refreshBtn.innerHTML;
    
    refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    refreshBtn.disabled = true;
    
    // Reload the page to get fresh data
    setTimeout(() => {
        location.reload();
    }, 1000);
}

// Auto-refresh every 30 seconds
setInterval(() => {
    // Update real-time indicators without full page reload
    updateLiveData();
}, 30000);

function updateLiveData() {
    // Simple indicator animation
    const indicator = document.querySelector('.realtime-indicator');
    indicator.style.color = '#28a745';
    
    setTimeout(() => {
        indicator.style.color = '#d4af37';
    }, 1000);
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    initCharts();
    
    // Add smooth animations to stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in');
    });
});

// Add some CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .fade-in {
        animation: fadeIn 0.6s ease-out forwards;
    }
`;
document.head.appendChild(style);
</script>
</body>
</html>