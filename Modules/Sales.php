<?php
// sales_analytics.php - COMPLETELY REBUILT WITH PROPER NUMBER FORMATTING
session_start();
require '../Project/dbcon.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Get payment status summary for the header
$payment_summary = getPaymentStatusSummary($conn, $_SESSION['user_id']);

// Helper function for payment status summary
function getPaymentStatusSummary($conn, $user_id) {
    $sql = "SELECT 
                payment_status,
                COUNT(*) as order_count,
                SUM(total) as total_revenue
            FROM orders 
            WHERE user_id = ? 
            GROUP BY payment_status";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $summary = [
        'completed' => ['count' => 0, 'revenue' => 0],
        'pending' => ['count' => 0, 'revenue' => 0],
        'canceled' => ['count' => 0, 'revenue' => 0]
    ];
    
    while ($row = $result->fetch_assoc()) {
        $status = $row['payment_status'];
        if (isset($summary[$status])) {
            $summary[$status]['count'] = (int)$row['order_count'];
            $summary[$status]['revenue'] = floatval($row['total_revenue'] ?? 0);
        }
    }
    
    return $summary;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Century Rocks Restaurant | Sales Analytics Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/date-fns@2.29.3/index.min.js"></script>
<style>
:root {
    --gold: #d4af37;
    --gold-light: #f4e4a9;
    --dark-bg: #0a0a0a;
    --dark-card: #1a1a1a;
    --darker-card: #151515;
    --success: #66bb6a;
    --warning: #ffc107;
    --danger: #ff6b6b;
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
    color: #fff; 
    margin: 0;
    overflow-x: hidden;
}
.main-content { 
    margin-left: 280px; 
    padding: 30px; 
    min-height: 100vh;
    transition: var(--transition);
}
.page-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 20px;
}
.page-title {
    color: var(--gold); 
    font-size: 2.5rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 15px;
}
.page-subtitle {
    color: #bbb;
    font-size: 1.1rem;
    font-weight: 400;
}
.card { 
    background: linear-gradient(145deg, var(--dark-card), var(--darker-card));
    padding: 25px; 
    border-radius: var(--border-radius); 
    margin-bottom: 25px; 
    border: 1px solid rgba(212,175,55,0.15);
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    backdrop-filter: blur(10px);
    transition: var(--transition);
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(212,175,55,0.1);
}
.btn-primary { 
    background: linear-gradient(135deg, var(--gold), var(--gold-light));
    border: none; 
    padding: 12px 24px; 
    color: #000; 
    font-weight: 600; 
    cursor: pointer; 
    border-radius: var(--border-radius); 
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
}
.btn-primary:hover { 
    background: linear-gradient(135deg, var(--gold-light), var(--gold));
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212,175,55,0.3);
}
.btn-primary:disabled { 
    background: #666; 
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}
.btn-outline {
    background: transparent;
    border: 2px solid var(--gold);
    padding: 10px 20px;
    color: var(--gold);
    cursor: pointer;
    border-radius: var(--border-radius);
    transition: var(--transition);
    font-weight: 500;
}
.btn-outline:hover {
    background: var(--gold);
    color: #000;
    transform: translateY(-2px);
}
.btn-outline.active {
    background: var(--gold);
    color: #000;
    font-weight: 600;
}
.table-container { 
    overflow-x: auto; 
    border-radius: var(--border-radius);
}
.table { 
    width: 100%; 
    border-collapse: collapse; 
    margin-top: 10px;
    background: var(--darker-card);
    border-radius: var(--border-radius);
    overflow: hidden;
}
.table th, .table td { 
    border-bottom: 1px solid rgba(255,255,255,0.1); 
    padding: 15px 20px; 
    text-align: left; 
    vertical-align: middle;
}
.table th { 
    color: var(--gold); 
    font-weight: 600; 
    background: rgba(212,175,55,0.1);
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.table tbody tr {
    transition: var(--transition);
}
.table tbody tr:hover {
    background: rgba(212,175,55,0.05);
}
input, select { 
    padding: 12px 16px; 
    border-radius: var(--border-radius); 
    border: 1px solid rgba(255,255,255,0.2); 
    background: var(--dark-bg); 
    color: #fff; 
    font-size: 14px; 
    width: 100%; 
    transition: var(--transition);
}
input:focus, select:focus {
    outline: none;
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(212,175,55,0.2);
}
input::placeholder { 
    color: #666; 
}
.form-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
    gap: 20px; 
    align-items: end; 
}
.kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}
.kpi-card {
    background: linear-gradient(135deg, rgba(212,175,55,0.1), rgba(212,175,55,0.05));
    padding: 25px;
    border-radius: var(--border-radius);
    text-align: center;
    border-left: 4px solid var(--gold);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
}
.kpi-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
}
.kpi-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(212,175,55,0.15);
}
.kpi-value {
    font-size: 2.2rem;
    font-weight: bold;
    margin: 15px 0;
    color: var(--gold);
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}
.kpi-label {
    font-size: 0.9rem;
    color: #bbb;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}
.kpi-trend {
    font-size: 0.85rem;
    margin-top: 8px;
    font-weight: 500;
}
.trend-up { color: var(--success); }
.trend-down { color: var(--danger); }
.trend-neutral { color: var(--warning); }
.chart-container {
    background: var(--darker-card);
    padding: 25px;
    border-radius: var(--border-radius);
    margin-bottom: 25px;
    height: 400px;
    position: relative;
    border: 1px solid rgba(255,255,255,0.1);
}
.chart-title {
    color: var(--gold);
    margin-bottom: 20px;
    font-size: 1.3rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}
.quick-filters {
    display: flex;
    gap: 12px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}
.insight-card {
    background: rgba(102,187,106,0.1);
    padding: 20px;
    border-radius: var(--border-radius);
    margin-bottom: 15px;
    border-left: 4px solid var(--success);
    transition: var(--transition);
}
.insight-card:hover {
    transform: translateX(5px);
}
.insight-card.warning {
    background: rgba(255,193,7,0.1);
    border-left-color: var(--warning);
}
.insight-card.danger {
    background: rgba(255,107,107,0.1);
    border-left-color: var(--danger);
}
.insight-card.info {
    background: rgba(23,162,184,0.1);
    border-left-color: var(--info);
}
.insight-title {
    font-weight: 700;
    margin-bottom: 10px;
    color: var(--gold);
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 8px;
}
.insight-content {
    font-size: 0.95rem;
    color: #ccc;
    line-height: 1.5;
}
.loading {
    text-align: center;
    padding: 60px 20px;
    color: var(--gold);
    font-size: 1.1rem;
}
.loading::after {
    content: '...';
    animation: dots 1.5s steps(4, end) infinite;
}
@keyframes dots {
    0%, 20% { color: rgba(212,175,55,0); text-shadow: .25em 0 0 rgba(212,175,55,0), .5em 0 0 rgba(212,175,55,0); }
    40% { color: var(--gold); text-shadow: .25em 0 0 rgba(212,175,55,0), .5em 0 0 rgba(212,175,55,0); }
    60% { text-shadow: .25em 0 0 var(--gold), .5em 0 0 rgba(212,175,55,0); }
    80%, 100% { text-shadow: .25em 0 0 var(--gold), .5em 0 0 var(--gold); }
}
.analytics-tabs {
    display: flex;
    gap: 5px;
    margin-bottom: 25px;
    background: var(--darker-card);
    padding: 8px;
    border-radius: var(--border-radius);
    border: 1px solid rgba(255,255,255,0.1);
}
.analytics-tab {
    background: transparent;
    border: none;
    padding: 12px 24px;
    color: #bbb;
    cursor: pointer;
    border-radius: 8px;
    transition: var(--transition);
    font-weight: 500;
    flex: 1;
    text-align: center;
}
.analytics-tab.active {
    background: var(--gold);
    color: #000;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(212,175,55,0.3);
}
.analytics-tab:hover:not(.active) {
    background: rgba(212,175,55,0.1);
    color: var(--gold);
}
.tab-content {
    display: none;
    animation: fadeIn 0.5s ease;
}
.tab-content.active {
    display: block;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.progress-bar {
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    height: 8px;
    margin-top: 8px;
    overflow: hidden;
}
.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--gold), var(--gold-light));
    border-radius: 10px;
    transition: width 0.8s ease;
    box-shadow: 0 0 10px rgba(212,175,55,0.3);
}
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.status-completed { background: var(--success); color: #000; }
.status-pending { background: var(--warning); color: #000; }
.status-canceled { background: var(--danger); color: #fff; }
.payment-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}
.payment-summary-item {
    background: var(--darker-card);
    padding: 20px;
    border-radius: var(--border-radius);
    text-align: center;
    border-top: 4px solid;
}
.payment-summary-item.completed { border-color: var(--success); }
.payment-summary-item.pending { border-color: var(--warning); }
.payment-summary-item.canceled { border-color: var(--danger); }
.payment-summary-value {
    font-size: 1.8rem;
    font-weight: bold;
    margin: 10px 0;
}
.payment-summary-label {
    font-size: 0.9rem;
    color: #bbb;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.data-quality-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px;
    background: rgba(23,162,184,0.1);
    border-radius: var(--border-radius);
    margin-bottom: 20px;
    border-left: 4px solid var(--info);
}
.quality-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--success);
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}
.calendar-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    z-index: 1000;
    align-items: center;
    justify-content: center;
}
.calendar-content {
    background: var(--dark-card);
    padding: 30px;
    border-radius: var(--border-radius);
    width: 90%;
    max-width: 800px;
    border: 2px solid var(--gold);
}
.calendar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.calendar-title {
    color: var(--gold);
    font-size: 1.5rem;
}
.calendar-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.close-calendar {
    background: var(--danger);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: var(--border-radius);
    cursor: pointer;
    font-weight: 600;
}
@media (max-width: 1200px) {
    .main-content { margin-left: 0; padding: 20px; }
    .kpi-grid { grid-template-columns: repeat(2, 1fr); }
    .page-title { font-size: 2rem; }
    .calendar-grid { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .form-grid { grid-template-columns: 1fr; }
    .btn-primary { width: 100%; justify-content: center; }
    .kpi-grid { grid-template-columns: 1fr; }
    .quick-filters { flex-direction: column; }
    .analytics-tabs { flex-direction: column; }
    .page-header { flex-direction: column; align-items: flex-start; }
    .table { font-size: 0.85rem; }
    .table th, .table td { padding: 10px 12px; }
}
</style>
</head>
<body>
<?php include '../Project/sidebar.php'; ?>

<div class="main-content">
    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1 class="page-title">📈 Sales Analytics Dashboard</h1>
            <div class="page-subtitle">Real-time insights from completed orders only</div>
        </div>
        <div class="data-quality-indicator">
            <div class="quality-dot"></div>
            <div>✅ Only processing completed orders for accurate revenue reporting</div>
        </div>
    </div>

    <!-- Payment Status Summary -->
    <div class="payment-summary">
        <div class="payment-summary-item completed">
            <div class="payment-summary-label">Completed Orders</div>
            <div class="payment-summary-value"><?php echo $payment_summary['completed']['count'] ?? 0; ?></div>
            <div class="payment-summary-label">₱<?php echo number_format($payment_summary['completed']['revenue'] ?? 0, 2); ?></div>
        </div>
        <div class="payment-summary-item pending">
            <div class="payment-summary-label">Pending Orders</div>
            <div class="payment-summary-value"><?php echo $payment_summary['pending']['count'] ?? 0; ?></div>
            <div class="payment-summary-label">₱<?php echo number_format($payment_summary['pending']['revenue'] ?? 0, 2); ?></div>
        </div>
        <div class="payment-summary-item canceled">
            <div class="payment-summary-label">Canceled Orders</div>
            <div class="payment-summary-value"><?php echo $payment_summary['canceled']['count'] ?? 0; ?></div>
            <div class="payment-summary-label">₱<?php echo number_format($payment_summary['canceled']['revenue'] ?? 0, 2); ?></div>
        </div>
    </div>

    <!-- UPDATED Quick Date Filters -->
    <div class="card">
        <div class="quick-filters">
            <button class="btn-outline active" onclick="setQuickFilter('today')">📅 Today</button>
            <button class="btn-outline" onclick="setQuickFilter('week')">📅 This Week</button>
            <button class="btn-outline" onclick="setQuickFilter('month')">📅 This Month</button>
            <button class="btn-outline" onclick="setQuickFilter('overall')">📅 Overall</button>
            <button class="btn-outline" onclick="showCalendarModal()">📅 Calendar</button>
        </div>
        
        <form id="salesFilterForm">
            <div class="form-grid">
                <div>
                    <label for="start_date" style="display: block; margin-bottom: 8px; color: var(--gold); font-weight: 600;">Start Date</label>
                    <input type="date" id="start_date" value="<?php echo date('Y-m-d', strtotime('-30 days')); ?>" required>
                </div>
                <div>
                    <label for="end_date" style="display: block; margin-bottom: 8px; color: var(--gold); font-weight: 600;">End Date</label>
                    <input type="date" id="end_date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div>
                    <label for="report_type" style="display: block; margin-bottom: 8px; color: var(--gold); font-weight: 600;">Report Type</label>
                    <select id="report_type">
                        <option value="overview">📊 Overview</option>
                        <option value="daily">📅 Daily Analysis</option>
                        <option value="weekly">📆 Weekly Analysis</option>
                        <option value="monthly">📈 Monthly Analysis</option>
                        <option value="items">🍽️ Item Performance</option>
                        <option value="comparison">📋 Period Comparison</option>
                    </select>
                </div>
                <div style="display: flex; gap: 12px; align-items: end;">
                    <button class="btn-primary" type="submit">
                        <span>🔍 Generate Report</span>
                    </button>
                    <button class="btn-primary" type="button" id="exportCsvBtn" onclick="exportToCSV()">
                        <span>📥 Export CSV</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Calendar Modal -->
    <div id="calendarModal" class="calendar-modal">
        <div class="calendar-content">
            <div class="calendar-header">
                <h2 class="calendar-title">📅 Select Date Range</h2>
                <button class="close-calendar" onclick="hideCalendarModal()">✕ Close</button>
            </div>
            <div class="calendar-grid">
                <div>
                    <label for="calendar_start_date" style="display: block; margin-bottom: 8px; color: var(--gold); font-weight: 600;">Start Date</label>
                    <input type="date" id="calendar_start_date" value="<?php echo date('Y-m-d', strtotime('-30 days')); ?>">
                </div>
                <div>
                    <label for="calendar_end_date" style="display: block; margin-bottom: 8px; color: var(--gold); font-weight: 600;">End Date</label>
                    <input type="date" id="calendar_end_date" value="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>
            <div style="display: flex; gap: 12px; margin-top: 25px;">
                <button class="btn-primary" onclick="applyCalendarDates()" style="flex: 1;">
                    <span>✅ Apply Dates</span>
                </button>
                <button class="btn-outline" onclick="hideCalendarModal()" style="flex: 1;">
                    <span>❌ Cancel</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Analytics Tabs -->
    <div class="analytics-tabs">
        <button class="analytics-tab active" onclick="switchTab('overview')">📊 Overview</button>
        <button class="analytics-tab" onclick="switchTab('sales')">💰 Sales Details</button>
        <button class="analytics-tab" onclick="switchTab('items')">🍽️ Item Analysis</button>
        <button class="analytics-tab" onclick="switchTab('trends')">📈 Trends</button>
        <button class="analytics-tab" onclick="switchTab('insights')">💡 Insights</button>
    </div>

    <!-- KPI Metrics -->
    <div class="card">
        <div class="kpi-grid" id="kpiMetrics">
            <div class="kpi-card">
                <div class="kpi-label">Total Revenue</div>
                <div class="kpi-value" id="kpiRevenue">₱0.00</div>
                <div class="kpi-trend trend-up" id="kpiRevenueTrend">+0% vs previous period</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Completed Orders</div>
                <div class="kpi-value" id="kpiOrders">0</div>
                <div class="kpi-trend trend-up" id="kpiOrdersTrend">+0% vs previous period</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Average Order Value</div>
                <div class="kpi-value" id="kpiAOV">₱0.00</div>
                <div class="kpi-trend trend-up" id="kpiAOVTrend">+0% vs previous period</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Items Sold</div>
                <div class="kpi-value" id="kpiItemsSold">0</div>
                <div class="kpi-trend trend-up" id="kpiItemsSoldTrend">+0% vs previous period</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Best Selling Item</div>
                <div class="kpi-value" id="kpiBestItem">-</div>
                <div class="kpi-trend" id="kpiBestItemQty">0 sold</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Busiest Day</div>
                <div class="kpi-value" id="kpiBusiestDay">-</div>
                <div class="kpi-trend" id="kpiBusiestDayRevenue">₱0.00</div>
            </div>
        </div>

        <div style="background: rgba(212,175,55,0.1); padding: 20px; border-radius: var(--border-radius); margin-top: 20px; text-align: center;">
            <div style="font-size: 1.2rem; font-weight: bold; color: var(--gold);">
                💰 Total Sales: <span id="totalSales">₱0.00</span> | 
                📦 Total Items: <span id="totalItems">0</span> | 
                📊 Total Orders: <span id="totalOrders">0</span>
            </div>
            <div style="font-size: 0.9rem; color: #bbb; margin-top: 8px;">
                Based on completed orders only • Real-time data
            </div>
        </div>
    </div>

    <!-- Overview Tab -->
    <div id="overview-tab" class="tab-content active">
        <div class="card">
            <div class="chart-container">
                <div class="chart-title">📈 Revenue Trend (Completed Orders)</div>
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
            <div class="card">
                <div class="chart-container">
                    <div class="chart-title">🍽️ Top Selling Items</div>
                    <canvas id="topItemsChart"></canvas>
                </div>
            </div>
            <div class="card">
                <div class="chart-container">
                    <div class="chart-title">📅 Daily Sales Pattern</div>
                    <canvas id="dailyPatternChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Details Tab -->
    <div id="sales-tab" class="tab-content">
        <div class="card">
            <div class="table-container">
                <h3 style="color: var(--gold); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    📊 Sales Details (Completed Orders Only)
                </h3>
                <table class="table" id="salesTable">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Items Sold</th>
                            <th>Quantity</th>
                            <th>Total (₱)</th>
                            <th>Payment Method</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Item Analysis Tab -->
    <div id="items-tab" class="tab-content">
        <div class="card">
            <div class="table-container">
                <h3 style="color: var(--gold); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    🍽️ Item Sales Performance
                </h3>
                <table class="table" id="itemSummaryTable">
                    <thead>
                        <tr>
                            <th>Menu Item</th>
                            <th>Quantity Sold</th>
                            <th>Total Revenue (₱)</th>
                            <th>Avg Price</th>
                            <th>% of Total</th>
                            <th>Performance</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="chart-container">
                <div class="chart-title">📊 Revenue Distribution by Item</div>
                <canvas id="revenueDistributionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Trends Tab -->
    <div id="trends-tab" class="tab-content">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
            <div class="card">
                <div class="chart-container">
                    <div class="chart-title">📈 Monthly Growth Trend</div>
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
            <div class="card">
                <div class="chart-container">
                    <div class="chart-title">📅 Weekly Performance</div>
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="chart-container">
                <div class="chart-title">🔄 Year-over-Year Comparison</div>
                <canvas id="yoyChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Insights Tab -->
    <div id="insights-tab" class="tab-content">
        <div class="card">
            <h3 style="color: var(--gold); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                💡 Business Insights & Recommendations
            </h3>
            <div id="insightsContainer">
                <div class="loading">Analyzing your sales data</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
            <div class="card">
                <h3 style="color: var(--gold); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    🎯 Performance Metrics
                </h3>
                <div id="performanceMetrics"></div>
            </div>
            <div class="card">
                <h3 style="color: var(--gold); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    📋 Action Items
                </h3>
                <div id="actionItems"></div>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables
let salesData = [];
let analyticsData = {};
let charts = {};

// Number formatting utility functions
function formatCurrency(value) {
    const num = parseFloat(value) || 0;
    return `₱${num.toFixed(2)}`;
}

function formatNumber(value) {
    const num = parseFloat(value) || 0;
    return num.toLocaleString();
}

function parseNumber(value) {
    return parseFloat(value) || 0;
}

function parseIntNumber(value) {
    return parseInt(value) || 0;
}

// Initialize the dashboard
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Sales Analytics Dashboard Initialized - Processing Completed Orders Only');
    loadSalesData('<?php echo date('Y-m-d', strtotime('-30 days')); ?>', '<?php echo date('Y-m-d'); ?>');
    
    // Auto-refresh every 5 minutes
    setInterval(() => {
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;
        loadSalesData(startDate, endDate);
    }, 300000);
});

// UPDATED Quick filter buttons - Only Today, This Week, This Month, Overall + Calendar
function setQuickFilter(period) {
    const today = new Date();
    let startDate, endDate = today.toISOString().split('T')[0];
    
    // Update button states
    document.querySelectorAll('.btn-outline').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    switch(period) {
        case 'today':
            startDate = endDate;
            break;
        case 'week':
            // Start from Monday of this week
            const dayOfWeek = today.getDay();
            const diffToMonday = dayOfWeek === 0 ? -6 : 1 - dayOfWeek;
            const monday = new Date(today);
            monday.setDate(today.getDate() + diffToMonday);
            startDate = monday.toISOString().split('T')[0];
            break;
        case 'month':
            startDate = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0];
            break;
        case 'overall':
            // Get the earliest order date from database or use a reasonable default
            startDate = '2020-01-01'; // Adjust this based on your business start date
            break;
    }
    
    document.getElementById('start_date').value = startDate;
    document.getElementById('end_date').value = endDate;
    loadSalesData(startDate, endDate);
}

// Calendar modal functions
function showCalendarModal() {
    // Update button states
    document.querySelectorAll('.btn-outline').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Set current values in calendar modal
    document.getElementById('calendar_start_date').value = document.getElementById('start_date').value;
    document.getElementById('calendar_end_date').value = document.getElementById('end_date').value;
    
    document.getElementById('calendarModal').style.display = 'flex';
}

function hideCalendarModal() {
    document.getElementById('calendarModal').style.display = 'none';
}

function applyCalendarDates() {
    const startDate = document.getElementById('calendar_start_date').value;
    const endDate = document.getElementById('calendar_end_date').value;
    
    if (!startDate || !endDate) {
        alert('❌ Please select both start and end dates');
        return;
    }
    
    if (new Date(startDate) > new Date(endDate)) {
        alert('❌ Start date cannot be later than end date');
        return;
    }
    
    document.getElementById('start_date').value = startDate;
    document.getElementById('end_date').value = endDate;
    hideCalendarModal();
    loadSalesData(startDate, endDate);
}

// Switch between tabs
function switchTab(tabName) {
    // Update tab buttons
    document.querySelectorAll('.analytics-tab').forEach(tab => tab.classList.remove('active'));
    event.target.classList.add('active');
    
    // Show selected tab content
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
    document.getElementById(`${tabName}-tab`).classList.add('active');
}

// Main data loading function
function loadSalesData(startDate, endDate) {
    console.log('📊 Loading sales analytics for completed orders only...');
    
    showLoadingState();
    
    fetch('../Api/sales_analytics_crud.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            action: 'get_comprehensive_analytics',
            start_date: startDate,
            end_date: endDate
        })
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(data => {
        if (data.error) {
            throw new Error(data.error);
        }
        
        analyticsData = data;
        salesData = data.sales_data || [];
        
        updateKPIMetrics(data);
        renderOverviewCharts(data);
        renderSalesTable(data.sales_data);
        renderItemAnalysis(data.item_analysis);
        generateInsights(data);
        
        hideLoadingState();
    })
    .catch(error => {
        console.error('❌ Error loading analytics:', error);
        showErrorState(error.message);
    });
}

function showLoadingState() {
    document.querySelectorAll('.kpi-value').forEach(el => el.textContent = '...');
    document.querySelectorAll('.chart-container canvas').forEach(canvas => {
        canvas.style.opacity = '0.5';
    });
}

function hideLoadingState() {
    document.querySelectorAll('.chart-container canvas').forEach(canvas => {
        canvas.style.opacity = '1';
    });
}

function showErrorState(message) {
    alert('❌ Error loading analytics: ' + message);
    document.querySelectorAll('.kpi-value').forEach(el => el.textContent = 'Error');
}

// Update KPI metrics - FIXED NUMBER FORMATTING
function updateKPIMetrics(data) {
    const metrics = data.metrics || {};
    const trends = data.trends || {};
    
    // Safely parse all numbers
    const totalRevenue = parseNumber(metrics.total_revenue);
    const totalOrders = parseIntNumber(metrics.total_orders);
    const averageOrderValue = parseNumber(metrics.average_order_value);
    const totalItemsSold = parseIntNumber(metrics.total_items_sold);
    const revenueTrend = parseNumber(trends.revenue_trend);
    const ordersTrend = parseNumber(trends.orders_trend);
    const aovTrend = parseNumber(trends.aov_trend);
    const itemsTrend = parseNumber(trends.items_trend);

    // Revenue
    document.getElementById('kpiRevenue').textContent = formatCurrency(totalRevenue);
    document.getElementById('kpiRevenueTrend').textContent = formatTrend(revenueTrend);
    document.getElementById('kpiRevenueTrend').className = `kpi-trend ${getTrendClass(revenueTrend)}`;
    
    // Orders
    document.getElementById('kpiOrders').textContent = formatNumber(totalOrders);
    document.getElementById('kpiOrdersTrend').textContent = formatTrend(ordersTrend);
    document.getElementById('kpiOrdersTrend').className = `kpi-trend ${getTrendClass(ordersTrend)}`;
    
    // Average Order Value
    document.getElementById('kpiAOV').textContent = formatCurrency(averageOrderValue);
    document.getElementById('kpiAOVTrend').textContent = formatTrend(aovTrend);
    document.getElementById('kpiAOVTrend').className = `kpi-trend ${getTrendClass(aovTrend)}`;
    
    // Items Sold
    document.getElementById('kpiItemsSold').textContent = formatNumber(totalItemsSold);
    document.getElementById('kpiItemsSoldTrend').textContent = formatTrend(itemsTrend);
    document.getElementById('kpiItemsSoldTrend').className = `kpi-trend ${getTrendClass(itemsTrend)}`;
    
    // Best Selling Item
    const bestItem = data.best_selling_item || {};
    document.getElementById('kpiBestItem').textContent = bestItem.name ? 
        (bestItem.name.length > 12 ? bestItem.name.substring(0, 12) + '...' : bestItem.name) : '-';
    document.getElementById('kpiBestItemQty').textContent = bestItem.quantity ? 
        `${parseIntNumber(bestItem.quantity)} sold` : '-';
    
    // Busiest Day
    const busiestDay = data.busiest_day || {};
    document.getElementById('kpiBusiestDay').textContent = busiestDay.date ? formatDate(busiestDay.date) : '-';
    document.getElementById('kpiBusiestDayRevenue').textContent = busiestDay.revenue ? 
        formatCurrency(busiestDay.revenue) : '-';
    
    // Update total display
    document.getElementById('totalSales').textContent = formatCurrency(totalRevenue);
    document.getElementById('totalItems').textContent = formatNumber(totalItemsSold);
    document.getElementById('totalOrders').textContent = formatNumber(totalOrders);
}

function formatTrend(trend) {
    const numTrend = parseNumber(trend);
    if (numTrend === 0 && trend === undefined) return 'No previous data';
    const sign = numTrend >= 0 ? '+' : '';
    return `${sign}${numTrend.toFixed(1)}% vs previous period`;
}

function getTrendClass(trend) {
    const numTrend = parseNumber(trend);
    if (numTrend === 0 && trend === undefined) return 'trend-neutral';
    return numTrend >= 0 ? 'trend-up' : 'trend-down';
}

// Chart rendering functions
function renderOverviewCharts(data) {
    renderRevenueChart(data.daily_revenue || []);
    renderTopItemsChart(data.top_items || []);
    renderDailyPatternChart(data.daily_pattern || []);
}

function renderRevenueChart(dailyData) {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
    // Destroy existing chart
    if (charts.revenueChart) charts.revenueChart.destroy();
    
    const labels = dailyData.map(d => formatDate(d.date));
    const revenues = dailyData.map(d => parseNumber(d.revenue));
    
    charts.revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Daily Revenue (₱)',
                data: revenues,
                borderColor: '#d4af37',
                backgroundColor: 'rgba(212, 175, 55, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#d4af37',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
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
                x: {
                    ticks: { 
                        color: '#bbb',
                        maxTicksLimit: 10
                    },
                    grid: { 
                        color: 'rgba(255,255,255,0.1)',
                        drawBorder: false
                    }
                },
                y: {
                    ticks: { 
                        color: '#bbb',
                        callback: function(value) {
                            return formatCurrency(value);
                        }
                    },
                    grid: { 
                        color: 'rgba(255,255,255,0.1)',
                        drawBorder: false
                    }
                }
            }
        }
    });
}

function renderTopItemsChart(topItems) {
    const ctx = document.getElementById('topItemsChart').getContext('2d');
    
    if (charts.topItemsChart) charts.topItemsChart.destroy();
    
    // Take top 8 items for better readability
    const items = topItems.slice(0, 8);
    
    charts.topItemsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: items.map(item => 
                item.name.length > 15 ? item.name.substring(0, 15) + '...' : item.name
            ),
            datasets: [{
                label: 'Quantity Sold',
                data: items.map(item => parseIntNumber(item.quantity)),
                backgroundColor: 'rgba(212, 175, 55, 0.8)',
                borderColor: '#d4af37',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: {
                    labels: { 
                        color: '#fff',
                        font: { size: 12 }
                    }
                }
            },
            scales: {
                x: {
                    ticks: { 
                        color: '#bbb'
                    },
                    grid: { 
                        color: 'rgba(255,255,255,0.1)',
                        drawBorder: false
                    }
                },
                y: {
                    ticks: { 
                        color: '#bbb'
                    },
                    grid: { 
                        color: 'rgba(255,255,255,0.1)',
                        drawBorder: false
                    }
                }
            }
        }
    });
}

function renderDailyPatternChart(dailyPattern) {
    const ctx = document.getElementById('dailyPatternChart').getContext('2d');
    
    if (charts.dailyPatternChart) charts.dailyPatternChart.destroy();
    
    // Ensure we have data for all days of week
    const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    const revenueByDay = days.map(day => {
        const pattern = dailyPattern.find(p => p.day_of_week === day);
        return pattern ? parseNumber(pattern.revenue) : 0;
    });
    
    charts.dailyPatternChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: days,
            datasets: [{
                label: 'Average Revenue (₱)',
                data: revenueByDay,
                backgroundColor: 'rgba(102, 187, 106, 0.8)',
                borderColor: '#66bb6a',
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
                x: {
                    ticks: { 
                        color: '#bbb'
                    },
                    grid: { 
                        color: 'rgba(255,255,255,0.1)',
                        drawBorder: false
                    }
                },
                y: {
                    ticks: { 
                        color: '#bbb',
                        callback: function(value) {
                            return formatCurrency(value);
                        }
                    },
                    grid: { 
                        color: 'rgba(255,255,255,0.1)',
                        drawBorder: false
                    }
                }
            }
        }
    });
}

// Sales table rendering
function renderSalesTable(salesData) {
    const tbody = document.getElementById('salesTable').querySelector('tbody');
    tbody.innerHTML = '';
    
    if (!salesData || salesData.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;color:#ff6b6b;padding:40px;font-style:italic;">
            No completed orders found in the selected period
        </td></tr>`;
        return;
    }
    
    salesData.forEach(order => {
        let itemsHtml = '';
        let totalQuantity = 0;
        
        try {
            const details = JSON.parse(order.details);
            if (Array.isArray(details)) {
                itemsHtml = details.map(d => {
                    const qty = parseIntNumber(d.quantity);
                    totalQuantity += qty;
                    return `${d.menu_name} x${qty}`;
                }).join('<br>');
            }
        } catch(e) {
            itemsHtml = 'Error parsing items';
        }
        
        const orderTime = new Date(order.date_created).toLocaleTimeString('en-PH', {
            hour: '2-digit',
            minute: '2-digit'
        });
        
        // Payment method icon
        const paymentIcons = {
            'cash': '💵',
            'card': '💳',
            'online': '📱',
            'other': '🔗'
        };
        
        const orderTotal = parseNumber(order.total);
        
        tbody.innerHTML += `
            <tr>
                <td><strong>#${order.id}</strong></td>
                <td>${formatDate(order.order_date)}</td>
                <td>${orderTime}</td>
                <td>${itemsHtml}</td>
                <td>${totalQuantity}</td>
                <td><strong>${formatCurrency(orderTotal)}</strong></td>
                <td>${paymentIcons[order.payment_method]} ${order.payment_method}</td>
            </tr>`;
    });
}

// Item analysis rendering
function renderItemAnalysis(itemAnalysis) {
    const tbody = document.getElementById('itemSummaryTable').querySelector('tbody');
    tbody.innerHTML = '';
    
    if (!itemAnalysis || itemAnalysis.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;color:#ff6b6b;padding:40px;font-style:italic;">
            No item sales data available
        </td></tr>`;
        return;
    }
    
    const totalRevenue = itemAnalysis.reduce((sum, item) => sum + parseNumber(item.revenue), 0);
    
    itemAnalysis.forEach(item => {
        const itemRevenue = parseNumber(item.revenue);
        const itemQuantity = parseIntNumber(item.quantity);
        const percentage = totalRevenue > 0 ? (itemRevenue / totalRevenue) * 100 : 0;
        const avgPrice = itemQuantity > 0 ? itemRevenue / itemQuantity : 0;
        
        let performance = '';
        let performanceColor = '';
        if (percentage > 20) {
            performance = '🏆 Excellent';
            performanceColor = 'var(--success)';
        } else if (percentage > 10) {
            performance = '👍 Good';
            performanceColor = 'var(--success)';
        } else if (percentage > 5) {
            performance = '📊 Average';
            performanceColor = 'var(--warning)';
        } else {
            performance = '📉 Low';
            performanceColor = 'var(--danger)';
        }
        
        tbody.innerHTML += `
            <tr>
                <td><strong>${item.name}</strong></td>
                <td>${formatNumber(itemQuantity)}</td>
                <td><strong>${formatCurrency(itemRevenue)}</strong></td>
                <td>${formatCurrency(avgPrice)}</td>
                <td>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="font-weight: 600;">${percentage.toFixed(1)}%</span>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: ${percentage}%"></div>
                        </div>
                    </div>
                </td>
                <td style="color: ${performanceColor}; font-weight: 600;">${performance}</td>
            </tr>`;
    });
    
    // Render revenue distribution chart
    renderRevenueDistributionChart(itemAnalysis.slice(0, 8));
}

function renderRevenueDistributionChart(items) {
    const ctx = document.getElementById('revenueDistributionChart').getContext('2d');
    
    if (charts.revenueDistributionChart) charts.revenueDistributionChart.destroy();
    
    charts.revenueDistributionChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: items.map(item => 
                item.name.length > 12 ? item.name.substring(0, 12) + '...' : item.name
            ),
            datasets: [{
                data: items.map(item => parseNumber(item.revenue)),
                backgroundColor: [
                    '#d4af37', '#66bb6a', '#ff6b6b', '#17a2b8', '#ffc107',
                    '#6f42c1', '#e83e8c', '#20c997'
                ],
                borderWidth: 1,
                borderColor: 'rgba(255,255,255,0.1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: { 
                        color: '#fff',
                        font: { size: 11 }
                    }
                }
            }
        }
    });
}

// Generate business insights
function generateInsights(data) {
    const insightsContainer = document.getElementById('insightsContainer');
    const performanceContainer = document.getElementById('performanceMetrics');
    const actionContainer = document.getElementById('actionItems');
    
    const metrics = data.metrics || {};
    const trends = data.trends || {};
    const bestItem = data.best_selling_item || {};
    const busiestDay = data.busiest_day || {};
    const paymentSummary = data.payment_status_summary || [];
    
    insightsContainer.innerHTML = '';
    performanceContainer.innerHTML = '';
    actionContainer.innerHTML = '';
    
    // Convert all values to numbers
    const totalRevenue = parseNumber(metrics.total_revenue);
    const totalOrders = parseIntNumber(metrics.total_orders);
    const totalItemsSold = parseIntNumber(metrics.total_items_sold);
    const averageOrderValue = parseNumber(metrics.average_order_value);
    const revenueTrend = parseNumber(trends.revenue_trend);
    const daysInPeriod = parseIntNumber(metrics.days_in_period) || 1;
    
    // Payment status insights
    generatePaymentStatusInsights(paymentSummary, insightsContainer);
    
    // Revenue insights
    if (revenueTrend > 15) {
        insightsContainer.innerHTML += `
            <div class="insight-card">
                <div class="insight-title">🚀 Exceptional Revenue Growth</div>
                <div class="insight-content">
                    Revenue from completed orders is up <strong>${revenueTrend.toFixed(1)}%</strong> compared to the previous period. 
                    This indicates strong customer demand and effective order fulfillment.
                </div>
            </div>
        `;
    } else if (revenueTrend > 5) {
        insightsContainer.innerHTML += `
            <div class="insight-card">
                <div class="insight-title">📈 Steady Revenue Growth</div>
                <div class="insight-content">
                    Revenue is growing at <strong>${revenueTrend.toFixed(1)}%</strong>. 
                    Consider optimizing your best-performing items to accelerate growth.
                </div>
            </div>
        `;
    } else if (revenueTrend < -5) {
        insightsContainer.innerHTML += `
            <div class="insight-card warning">
                <div class="insight-title">📉 Revenue Decline Detected</div>
                <div class="insight-content">
                    Revenue has decreased by <strong>${Math.abs(revenueTrend).toFixed(1)}%</strong>. 
                    Review your marketing strategies and consider seasonal promotions.
                </div>
            </div>
        `;
    }
    
    // Best performing item insight
    if (bestItem.name && bestItem.quantity > 10) {
        insightsContainer.innerHTML += `
            <div class="insight-card">
                <div class="insight-title">🏆 Customer Favorite</div>
                <div class="insight-content">
                    "<strong>${bestItem.name}</strong>" is your top-selling item with <strong>${parseIntNumber(bestItem.quantity)} units</strong> sold. 
                    Consider featuring it prominently and ensuring adequate stock levels.
                </div>
            </div>
        `;
    }
    
    // Busiest day insight
    if (busiestDay.date && busiestDay.revenue > 0) {
        insightsContainer.innerHTML += `
            <div class="insight-card">
                <div class="insight-title">📅 Peak Performance Day</div>
                <div class="insight-content">
                    <strong>${formatDate(busiestDay.date)}</strong> was your busiest day with 
                    <strong>${formatCurrency(busiestDay.revenue)}</strong> in revenue. 
                    Plan staffing and inventory accordingly for similar days.
                </div>
            </div>
        `;
    }
    
    // AOV insight
    if (averageOrderValue < 300) {
        insightsContainer.innerHTML += `
            <div class="insight-card info">
                <div class="insight-title">💰 Average Order Value Opportunity</div>
                <div class="insight-content">
                    Your average order value is <strong>${formatCurrency(averageOrderValue)}</strong>. 
                    Consider implementing combo deals or upselling strategies to increase this metric.
                </div>
            </div>
        `;
    } else if (averageOrderValue > 800) {
        insightsContainer.innerHTML += `
            <div class="insight-card">
                <div class="insight-title">💰 Strong Order Values</div>
                <div class="insight-content">
                    Excellent! Your average order value of <strong>${formatCurrency(averageOrderValue)}</strong> 
                    indicates effective pricing and customer spending habits.
                </div>
            </div>
        `;
    }
    
    // Performance metrics
    performanceContainer.innerHTML = `
        <div style="display: grid; gap: 12px;">
            <div><strong>Revenue per Day:</strong> ${formatCurrency(totalRevenue / daysInPeriod)}</div>
            <div><strong>Items per Order:</strong> ${(totalItemsSold / (totalOrders || 1)).toFixed(1)}</div>
            <div><strong>Orders per Day:</strong> ${(totalOrders / daysInPeriod).toFixed(1)}</div>
            <div><strong>Peak Hour:</strong> ${data.peak_hour || 'Not available'}</div>
            <div><strong>Data Period:</strong> ${daysInPeriod} days</div>
        </div>
    `;
    
    // Action items
    actionContainer.innerHTML = `
        <div style="display: grid; gap: 12px;">
            <div>✅ <strong>Inventory Optimization:</strong> Review stock levels for best-selling items</div>
            <div>✅ <strong>Staff Planning:</strong> Schedule based on busiest days and peak hours</div>
            <div>✅ <strong>Menu Analysis:</strong> Consider promoting underperforming items</div>
            <div>✅ <strong>Customer Experience:</strong> Monitor order completion rates</div>
            <div>✅ <strong>Revenue Growth:</strong> Implement strategies to increase AOV</div>
        </div>
    `;
}

// Payment status insights
function generatePaymentStatusInsights(paymentSummary, container) {
    if (!paymentSummary || paymentSummary.length === 0) return;
    
    let completedOrders = 0;
    let pendingOrders = 0;
    let canceledOrders = 0;
    let totalOrders = 0;
    
    paymentSummary.forEach(status => {
        const count = parseIntNumber(status.order_count);
        if (status.payment_status === 'completed') completedOrders = count;
        if (status.payment_status === 'pending') pendingOrders = count;
        if (status.payment_status === 'canceled') canceledOrders = count;
    });
    
    totalOrders = completedOrders + pendingOrders + canceledOrders;
    
    if (totalOrders > 0) {
        const completionRate = (completedOrders / totalOrders) * 100;
        const pendingRate = (pendingOrders / totalOrders) * 100;
        const cancelationRate = (canceledOrders / totalOrders) * 100;
        
        // Completion rate insight
        if (completionRate >= 80) {
            container.innerHTML += `
                <div class="insight-card">
                    <div class="insight-title">✅ Excellent Order Completion</div>
                    <div class="insight-content">
                        <strong>${completionRate.toFixed(1)}%</strong> of orders are successfully completed. 
                        This indicates efficient order processing and customer satisfaction.
                    </div>
                </div>
            `;
        } else if (completionRate >= 60) {
            container.innerHTML += `
                <div class="insight-card warning">
                    <div class="insight-title">📊 Moderate Completion Rate</div>
                    <div class="insight-content">
                        <strong>${completionRate.toFixed(1)}%</strong> of orders are completed. 
                        ${pendingRate.toFixed(1)}% are pending and ${cancelationRate.toFixed(1)}% are canceled. 
                        Focus on converting pending orders to completed.
                    </div>
                </div>
            `;
        } else {
            container.innerHTML += `
                <div class="insight-card danger">
                    <div class="insight-title">⚠️ Low Completion Rate</div>
                    <div class="insight-content">
                        Only <strong>${completionRate.toFixed(1)}%</strong> of orders are completed. 
                        Investigate reasons for high pending (${pendingRate.toFixed(1)}%) and 
                        canceled (${cancelationRate.toFixed(1)}%) rates.
                    </div>
                </div>
            `;
        }
        
        // Cancelation rate insight
        if (cancelationRate > 15) {
            container.innerHTML += `
                <div class="insight-card danger">
                    <div class="insight-title">❌ High Order Cancelation</div>
                    <div class="insight-content">
                        <strong>${cancelationRate.toFixed(1)}%</strong> of orders are being canceled. 
                        This significantly impacts revenue. Review order processing and customer service procedures.
                    </div>
                </div>
            `;
        }
    }
}

// Utility functions
function formatDate(dateString) {
    if (!dateString) return 'Invalid date';
    return new Date(dateString).toLocaleDateString('en-PH', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Export functions
function exportToCSV() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    if (new Date(startDate) > new Date(endDate)) {
        alert('❌ Start date cannot be later than end date');
        return;
    }

    const btn = document.getElementById('exportCsvBtn');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '⏳ Exporting...';

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '../Api/sales_analytics_crud.php';
    form.style.display = 'none';

    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'export_comprehensive_report';

    const startDateInput = document.createElement('input');
    startDateInput.type = 'hidden';
    startDateInput.name = 'start_date';
    startDateInput.value = startDate;

    const endDateInput = document.createElement('input');
    endDateInput.type = 'hidden';
    endDateInput.name = 'end_date';
    endDateInput.value = endDate;

    form.appendChild(actionInput);
    form.appendChild(startDateInput);
    form.appendChild(endDateInput);
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);

    setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = originalText;
    }, 3000);
}

// Form submit handler
document.getElementById('salesFilterForm').addEventListener('submit', e => {
    e.preventDefault();
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    if (new Date(startDate) > new Date(endDate)) {
        alert('❌ Start date cannot be later than end date');
        return;
    }
    
    loadSalesData(startDate, endDate);
});

// Initial load
loadSalesData('<?php echo date('Y-m-d', strtotime('-30 days')); ?>', '<?php echo date('Y-m-d'); ?>');
</script>
</body>
</html>