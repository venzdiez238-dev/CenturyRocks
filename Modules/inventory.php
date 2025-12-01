<?php
session_start();
require '../Project/dbcon.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Get today's date for the date_received field
$today_date = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Century Rocks Restaurant | Inventory Management</title>
<style>
/* Modern CSS Styles */
:root {
    --gold: #d4af37;
    --dark-bg: #0a0a0a;
    --card-bg: rgba(255, 255, 255, 0.05);
    --success: #66bb6a;
    --warning: #ffc107;
    --danger: #ff6b6b;
    --info: #17a2b8;
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--dark-bg);
    color: #fff;
    margin: 0;
    padding: 0;
}

.main-content {
    margin-left: 250px;
    padding: 30px;
    transition: margin-left 0.3s;
}

.card {
    background: var(--card-bg);
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    border: 1px solid rgba(212, 175, 55, 0.15);
    backdrop-filter: blur(10px);
}

.btn-gold {
    background: var(--gold);
    border: none;
    padding: 12px 24px;
    color: #000;
    font-weight: bold;
    cursor: pointer;
    border-radius: 6px;
    transition: 0.3s;
}

.btn-gold:hover {
    background: #f0d75c;
    transform: translateY(-2px);
}

.btn-danger {
    background: #dc3545;
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    transition: 0.3s;
}

.btn-danger:hover {
    background: #c82333;
}

.btn-success {
    background: var(--success);
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    transition: 0.3s;
}

.btn-success:hover {
    background: #5aac5d;
}

.btn-info {
    background: var(--info);
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    transition: 0.3s;
}

.btn-info:hover {
    background: #138496;
}

.btn-secondary {
    background: #6c757d;
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    transition: 0.3s;
}

.btn-secondary:hover {
    background: #5a6268;
}

.table {
    width: 80%;
    border-collapse: collapse;
    margin-top: 10px;
}

.table th, .table td {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding: 14px 12px;
    text-align: left;
    vertical-align: middle;
}

.table th {
    color: var(--gold);
    font-weight: 600;
    background: rgba(212, 175, 55, 0.1);
}

input, select, textarea {
    padding: 12px 15px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    background: var(--dark-bg);
    color: #fff;
    font-size: 15px;
    width: 100%;
    box-sizing: border-box;
    transition: 0.3s;
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: var(--gold);
    box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.2);
}

input::placeholder, textarea::placeholder {
    color: #bbb;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    align-items: end;
    margin-bottom: 20px;
}

.date-display {
    color: var(--gold);
    font-size: 14px;
    padding: 12px 15px;
    background: rgba(212, 175, 55, 0.1);
    border-radius: 6px;
    text-align: center;
    margin-bottom: 15px;
    border: 1px solid rgba(212, 175, 55, 0.3);
}

/* Profit Margin Styles */
.profit-section {
    background: rgba(102, 187, 106, 0.1);
    padding: 20px;
    border-radius: 8px;
    margin-top: 15px;
    border-left: 4px solid var(--success);
}

.profit-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin-top: 10px;
}

.profit-display {
    background: rgba(255, 255, 255, 0.05);
    padding: 15px;
    border-radius: 6px;
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.profit-value {
    font-size: 18px;
    font-weight: bold;
    margin: 5px 0;
}

.profit-positive {
    color: var(--success);
}

.profit-negative {
    color: var(--danger);
}

.profit-neutral {
    color: var(--gold);
}

.profit-label {
    font-size: 12px;
    color: #bbb;
    text-transform: uppercase;
}

.margin-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: bold;
}

.margin-high {
    background: rgba(102, 187, 106, 0.3);
    color: var(--success);
}

.margin-medium {
    background: rgba(255, 193, 7, 0.3);
    color: var(--warning);
}

.margin-low {
    background: rgba(255, 107, 107, 0.3);
    color: var(--danger);
}

.pricing-controls {
    display: flex;
    gap: 10px;
    margin-top: 10px;
    flex-wrap: wrap;
}

.auto-price-btn {
    background: rgba(102, 187, 106, 0.2);
    border: 1px solid var(--success);
    color: var(--success);
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    transition: 0.3s;
}

.auto-price-btn:hover {
    background: rgba(102, 187, 106, 0.3);
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}

.status-available {
    background: var(--success);
    color: #000;
}

.status-unavailable {
    background: var(--danger);
    color: #000;
}

.status-disposed {
    background: #6c757d;
    color: #fff;
}

.status-in-stock {
    background: var(--success);
    color: #000;
}

/* Animation Styles */
.low-stock {
    background: rgba(255, 0, 0, 0.1);
}

.low-stock td {
    color: var(--danger);
}

.critical-stock {
    background: rgba(255, 0, 0, 0.2);
    border-left: 4px solid #ff0000;
}

.critical-stock td {
    color: #ff0000;
    font-weight: bold;
}

.out-of-stock {
    background: rgba(255, 0, 0, 0.3);
    border-left: 4px solid #ff4444;
}

.out-of-stock td {
    color: #ff4444;
    font-weight: bold;
}

.expired-item {
    background: rgba(255, 0, 0, 0.2);
    border-left: 4px solid var(--danger);
}

.expired-item td {
    color: var(--danger);
    text-decoration: line-through;
}

.expiring-soon {
    background: rgba(255, 193, 7, 0.1);
    border-left: 4px solid var(--warning);
}

.expiring-soon td {
    color: var(--warning);
}

.disposed-item {
    background: rgba(108, 117, 125, 0.2);
    border-left: 4px solid #6c757d;
}

.disposed-item td {
    color: #6c757d;
    text-decoration: line-through;
}

.table-container {
    overflow-x: auto;
    border-radius: 8px;
}

.alert-section {
    background: rgba(255, 107, 107, 0.1);
    border-left: 4px solid var(--danger);
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 6px;
}

.no-alerts {
    background: rgba(102, 187, 106, 0.1);
    border-left: 4px solid var(--success);
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 6px;
    text-align: center;
}

.inventory-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.summary-card {
    background: rgba(212, 175, 55, 0.1);
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    border: 1px solid rgba(212, 175, 55, 0.2);
    transition: 0.3s;
    position: relative;
}

.summary-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}

.summary-value {
    font-size: 24px;
    font-weight: bold;
    color: var(--gold);
    margin: 10px 0;
}

.summary-label {
    font-size: 14px;
    color: #bbb;
}

.summary-period {
    font-size: 12px;
    color: var(--gold);
    margin-top: 5px;
}

.search-box {
    position: relative;
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.search-box input {
    padding-left: 45px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(212, 175, 55, 0.3);
}

.search-icon {
    position: absolute;
    left: 15px;
    color: var(--gold);
    font-size: 18px;
}

/* Filter Styles */
.filter-section {
    background: rgba(212, 175, 55, 0.1);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid rgba(212, 175, 55, 0.3);
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    align-items: end;
}

/* Date Filter Styles */
.date-filter-section {
    background: rgba(23, 162, 184, 0.1);
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid rgba(23, 162, 184, 0.3);
}

.date-filter-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 10px;
}

.date-filter-btn {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(23, 162, 184, 0.3);
    color: #fff;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    transition: 0.3s;
}

.date-filter-btn:hover {
    background: rgba(23, 162, 184, 0.2);
}

.date-filter-btn.active {
    background: rgba(23, 162, 184, 0.4);
    border-color: var(--info);
    color: var(--info);
}

.date-range-display {
    color: var(--info);
    font-size: 14px;
    padding: 10px;
    background: rgba(23, 162, 184, 0.1);
    border-radius: 6px;
    text-align: center;
    margin-top: 10px;
    border: 1px solid rgba(23, 162, 184, 0.2);
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
}

.modal-content {
    background-color: var(--dark-bg);
    margin: 5% auto;
    padding: 20px;
    border: 1px solid var(--gold);
    border-radius: 10px;
    width: 80%;
    max-width: 600px;
    position: relative;
    animation: fadeIn 0.3s;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: var(--gold);
}

.modal-header {
    border-bottom: 1px solid rgba(212, 175, 55, 0.3);
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.modal-body {
    padding: 10px 0;
}

.modal-footer {
    border-top: 1px solid rgba(212, 175, 55, 0.3);
    padding-top: 15px;
    margin-top: 20px;
    text-align: right;
}

/* Confirmation Dialog Styles */
.confirmation-dialog {
    text-align: center;
    padding: 20px;
}

.confirmation-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .main-content {
        margin-left: 0;
        padding: 15px;
    }
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .profit-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-grid {
        grid-template-columns: 1fr;
    }
    
    .date-filter-buttons {
        justify-content: center;
    }
    
    .table {
        display: block;
        overflow-x: auto;
    }
    
    .table th,table .table td {
        padding: 8px 6px;
        font-size: 14px;
    }
    
    .pricing-controls {
        justify-content: center;
    }
    
    .confirmation-buttons {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .main-content {
        padding: 10px;
    }
    
    input,table select {
        padding: 10px 12px;
        font-size: 14px;
    }
    
    .btn-gold {
        padding: 10px 15px;
        font-size: 14px;
    }
    
    .card {
        padding: 15px;
    }
}

/* Loading Animation */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.fade-in {
    animation: fadeIn 0.5s ease-in-out;
}

.action-buttons {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

/* Dropdown Styles */
.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-btn {
    background: var(--gold);
    color: #000;
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.dropdown-btn:hover {
    background: #f0d75c;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: var(--dark-bg);
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.5);
    z-index: 1;
    border: 1px solid var(--gold);
    border-radius: 5px;
    overflow: hidden;
}

.dropdown-content a {
    color: white;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    transition: 0.3s;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.dropdown-content a:hover {
    background-color: rgba(212, 175, 55, 0.2);
}

.dropdown:hover .dropdown-content {
    display: block;
}

/* Tab Styles */
.tab-container {
    margin-top: 20px;
}

.tab-buttons {
    display: flex;
    border-bottom: 1px solid rgba(212, 175, 55, 0.3);
    margin-bottom: 20px;
}

.tab-button {
    background: transparent;
    border: none;
    color: #fff;
    padding: 12px 20px;
    cursor: pointer;
    transition: 0.3s;
    border-bottom: 3px solid transparent;
}

.tab-button.active {
    color: var(--gold);
    border-bottom: 3px solid var(--gold);
}

.tab-button:hover {
    background: rgba(212, 175, 55, 0.1);
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

/* History Table Styles */
.history-section {
    margin-top: 30px;
    padding: 20px;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 8px;
    border: 1px solid rgba(212, 175, 55, 0.1);
}

.history-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.history-table th, .history-table td {
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    padding: 10px 8px;
    text-align: left;
    font-size: 13px;
}

.history-table th {
    color: var(--gold);
    font-weight: 600;
    background: rgba(212, 175, 55, 0.05);
}

/* Summary Section Styles */
.summary-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.summary-title {
    color: var(--gold);
    margin: 0;
}

.summary-controls {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.export-btn {
    background: rgba(102, 187, 106, 0.2);
    border: 1px solid var(--success);
    color: var(--success);
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    transition: 0.3s;
}

.export-btn:hover {
    background: rgba(102, 187, 106, 0.3);
}
</style>
</head>
<body>
<?php include '../Project/sidebar.php'; ?>

<div class="main-content">
    <h1>📦 Inventory Management</h1>

    <div class="date-display">
        📅 Today's Date: <span id="currentDate"><?php echo date('F j, Y'); ?></span>
    </div>

    <!-- Inventory Summary with Date Filter -->
    <div class="card">
        <div class="summary-header">
            <h2 class="summary-title">📊 Inventory Summary</h2>
            <div class="summary-controls">
                <button class="export-btn" onclick="exportSummary()">📤 Export Summary</button>
            </div>
        </div>
        
        <!-- Summary Date Filter -->
        <div class="date-filter-section" style="margin-bottom: 20px;">
            <h3 style="color: var(--gold); margin-bottom: 15px;">Filter Summary by Date Range</h3>
            <div class="date-filter-buttons">
                <button class="date-filter-btn active" onclick="setSummaryDateFilter('all')">All Time</button>
                <button class="date-filter-btn" onclick="setSummaryDateFilter('today')">Today</button>
                <button class="date-filter-btn" onclick="setSummaryDateFilter('this_week')">This Week</button>
                <button class="date-filter-btn" onclick="setSummaryDateFilter('this_month')">This Month</button>
                <button class="date-filter-btn" onclick="setSummaryDateFilter('this_year')">This Year</button>
                <button class="date-filter-btn" onclick="setSummaryDateFilter('custom_summary')">Custom Range</button>
            </div>
            <div class="date-range-display" id="summaryDateRangeDisplay">
                Showing: All Time
            </div>
            
            <!-- Custom Date Range for Summary -->
            <div id="customSummaryDateRange" style="display: none; margin-top: 15px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 10px; align-items: end;">
                    <div>
                        <label style="color: #17a2b8; font-size: 14px; margin-bottom: 5px; display: block;">Start Date</label>
                        <input type="date" id="customSummaryStartDate">
                    </div>
                    <div>
                        <label style="color: #17a2b8; font-size: 14px; margin-bottom: 5px; display: block;">End Date</label>
                        <input type="date" id="customSummaryEndDate">
                    </div>
                    <div>
                        <button class="btn-info" onclick="applyCustomSummaryDateRange()">Apply</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="inventory-summary">
            <div class="summary-card">
                <div class="summary-label">Total Items</div>
                <div class="summary-value" id="totalItems">0</div>
                <div class="summary-period" id="totalItemsPeriod">All Time</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Total Inventory Value</div>
                <div class="summary-value" id="totalValue">₱0.00</div>
                <div class="summary-period" id="totalValuePeriod">All Time</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Low Stock Items</div>
                <div class="summary-value" id="lowStockItems">0</div>
                <div class="summary-period">Current Status</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Expiring Soon</div>
                <div class="summary-value" id="expiringItems">0</div>
                <div class="summary-period">Next 7 Days</div>
            </div>
        </div>

        <!-- Additional Summary Metrics -->
        <div class="inventory-summary" style="margin-top: 15px;">
            <div class="summary-card">
                <div class="summary-label">Average Item Value</div>
                <div class="summary-value" id="averageValue">₱0.00</div>
                <div class="summary-period">Per Item</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Highest Value Item</div>
                <div class="summary-value" id="highestValue">₱0.00</div>
                <div class="summary-period" id="highestValueItem">-</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Items Added</div>
                <div class="summary-value" id="itemsAdded">0</div>
                <div class="summary-period" id="itemsAddedPeriod">This Period</div>
            </div>
            <div class="summary-card">
                <div class="summary-label">Inventory Turnover</div>
                <div class="summary-value" id="turnoverRate">0%</div>
                <div class="summary-period">Efficiency</div>
            </div>
        </div>
    </div>

    <!-- Date Filter Section for Inventory Items -->
    <div class="card date-filter-section">
        <h2>📅 Filter Inventory Items by Date</h2>
        <div class="date-filter-buttons">
            <button class="date-filter-btn active" onclick="setDateFilter('all')">All Time</button>
            <button class="date-filter-btn" onclick="setDateFilter('today')">Today</button>
            <button class="date-filter-btn" onclick="setDateFilter('yesterday')">Yesterday</button>
            <button class="date-filter-btn" onclick="setDateFilter('this_week')">This Week</button>
            <button class="date-filter-btn" onclick="setDateFilter('last_week')">Last Week</button>
            <button class="date-filter-btn" onclick="setDateFilter('this_month')">This Month</button>
            <button class="date-filter-btn" onclick="setDateFilter('last_month')">Last Month</button>
            <button class="date-filter-btn" onclick="setDateFilter('this_year')">This Year</button>
            <button class="date-filter-btn" onclick="setDateFilter('custom')">Custom Range</button>
        </div>
        <div class="date-range-display" id="dateRangeDisplay">
            Showing: All Time
        </div>
        
        <!-- Custom Date Range -->
        <div id="customDateRange" style="display: none; margin-top: 15px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 10px; align-items: end;">
                <div>
                    <label style="color: #17a2b8; font-size: 14px; margin-bottom: 5px; display: block;">Start Date</label>
                    <input type="date" id="customStartDate">
                </div>
                <div>
                    <label style="color: #17a2b8; font-size: 14px; margin-bottom: 5px; display: block;">End Date</label>
                    <input type="date" id="customEndDate">
                </div>
                <div>
                    <button class="btn-info" onclick="applyCustomDateRange()">Apply</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card filter-section">
        <h2>🔍 Inventory Filters</h2>
        <div class="filter-grid">
            <div>
                <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Food Category</label>
                <select id="categoryFilter" onchange="loadInventory()">
                    <option value="all">All Categories</option>
                    <option value="Proteins">🥩 Proteins</option>
                    <option value="Vegetables">🥦 Vegetables</option>
                    <option value="Fruits">🍎 Fruits</option>
                    <option value="Dairy">🥛 Dairy</option>
                    <option value="Grains">🌾 Grains</option>
                    <option value="Spices">🌶️ Spices</option>
                    <option value="Oils">🫒 Oils</option>
                    <option value="Beverages">🥤 Beverages</option>
                    <option value="Condiments">🧂 Condiments</option>
                    <option value="Frozen">❄️ Frozen</option>
                    <option value="Canned">🥫 Canned</option>
                    <option value="Bakery">🍞 Bakery</option>
                </select>
            </div>
            <div>
                <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Sort By</label>
                <select id="sortFilter" onchange="sortInventory()">
                    <option value="id">ID (Low to High)</option>
                    <option value="id_desc">ID (High to Low)</option>
                    <option value="name">Name (A-Z)</option>
                    <option value="name_desc">Name (Z-A)</option>
                    <option value="expiry">Expiry Date (Soonest)</option>
                    <option value="expiry_desc">Expiry Date (Farthest)</option>
                    <option value="quantity">Quantity (Low to High)</option>
                    <option value="quantity_desc">Quantity (High to Low)</option>
                </select>
            </div>
            <div>
                <button class="btn-gold" onclick="resetFilters()">🔄 Reset All Filters</button>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>➕ Add/Edit Inventory Item</h2>
        <form id="inventoryForm">
            <input type="hidden" id="inventory_id">
            <div class="form-grid">
                <div>
                    <input type="text" id="item_name" placeholder="Item Name *" required>
                </div>
                <div>
                    <select id="food_category" required>
                        <option value="">Select Food Category *</option>
                        <option value="Proteins">🥩 Proteins</option>
                        <option value="Vegetables">🥦 Vegetables</option>
                        <option value="Fruits">🍎 Fruits</option>
                        <option value="Dairy">🥛 Dairy</option>
                        <option value="Grains">🌾 Grains</option>
                        <option value="Spices">🌶️ Spices</option>
                        <option value="Oils">🫒 Oils</option>
                        <option value="Beverages">🥤 Beverages</option>
                        <option value="Condiments">🧂 Condiments</option>
                        <option value="Frozen">❄️ Frozen</option>
                        <option value="Canned">🥫 Canned</option>
                        <option value="Bakery">🍞 Bakery</option>
                    </select>
                </div>
                <div>
                    <input type="text" id="category" placeholder="Sub-category (Optional)">
                </div>
                <div>
                    <input type="number" id="quantity" min="0" step="0.001" placeholder="Quantity *" required>
                </div>
                <div>
                    <select id="unit" required>
                        <option value="">Select Unit *</option>
                        <option value="kg">Kilogram (kg)</option>
                        <option value="L">Liter (L)</option>
                        <option value="pcs">Pieces (pcs)</option>
                        <option value="bottle">Bottle</option>
                        <option value="pack">Pack</option>
                        <option value="dozen">Dozen</option>
                    </select>
                </div>
                <div>
                    <input type="number" id="cost" min="0" step="0.01" placeholder="Cost Price (₱) *" required oninput="calculateProfit()">
                </div>
                <div>
                    <input type="number" id="selling_price" min="0" step="0.01" placeholder="Selling Price (₱)" oninput="calculateProfit()">
                </div>
                <div>
                    <input type="date" id="date_received" value="<?php echo $today_date; ?>" required>
                </div>
                <div>
                    <input type="date" id="expiry_date" required>
                </div>
                <div>
                    <input type="number" id="minimum_stock" min="0" step="0.001" placeholder="Minimum Stock *" value="10" required>
                </div>
                <div>
                    <button type="submit" class="btn-gold">💾 SAVE ITEM</button>
                </div>
            </div>
            
            <!-- Profit Margin Section -->
            <div class="profit-section" id="profitSection" style="display: none;">
                <h3>💰 Profit Margin Analysis</h3>
                <div class="profit-grid">
                    <div class="profit-display">
                        <div class="profit-label">Cost Price</div>
                        <div class="profit-value" id="displayCost">₱0.00</div>
                    </div>
                    <div class="profit-display">
                        <div class="profit-label">Selling Price</div>
                        <div class="profit-value" id="displaySellingPrice">₱0.00</div>
                    </div>
                    <div class="profit-display">
                        <div class="profit-label">Profit Margin</div>
                        <div class="profit-value profit-positive" id="displayProfitMargin">₱0.00</div>
                    </div>
                    <div class="profit-display">
                        <div class="profit-label">Margin %</div>
                        <div class="profit-value profit-positive" id="displayMarginPercentage">0%</div>
                    </div>
                </div>
                <div class="pricing-controls">
                    <button type="button" class="auto-price-btn" onclick="applyStandardMargin(30)">+30% Margin</button>
                    <button type="button" class="auto-price-btn" onclick="applyStandardMargin(50)">+50% Margin</button>
                    <button type="button" class="auto-price-btn" onclick="applyStandardMargin(100)">+100% Margin</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabbed Interface for Stock Status -->
    <div class="card">
        <div class="tab-container">
            <div class="tab-buttons">
                <button class="tab-button active" onclick="openTab('all-items')">All Items</button>
                <button class="tab-button" onclick="openTab('stocked-items')">In Stock</button>
                <button class="tab-button" onclick="openTab('disposed-items')">Disposed Items</button>
            </div>
            
            <!-- All Items Tab -->
            <div id="all-items" class="tab-content active">
                <h2>📦 All Inventory Items</h2>
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInventory" placeholder="Search inventory..." onkeyup="filterInventory()">
                </div>
                <table class="table" id="inventoryTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Cost (₱)</th>
                            <th>Selling Price (₱)</th>
                            <th>Profit Margin</th>
                            <th>Date Received</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            
            <!-- In Stock Items Tab -->
            <div id="stocked-items" class="tab-content">
                <h2>📦 In Stock Items</h2>
                <table class="table" id="stockedTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Cost (₱)</th>
                            <th>Selling Price (₱)</th>
                            <th>Profit Margin</th>
                            <th>Date Received</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            
            <!-- Disposed Items Tab -->
            <div id="disposed-items" class="tab-content">
                <h2>🗑️ Disposed Items</h2>
                <table class="table" id="disposedTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Cost (₱)</th>
                            <th>Disposal Date</th>
                            <th>Reason</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Item History Section -->
    <div class="card history-section">
        <h2>📋 Item Status History</h2>
        <table class="history-table" id="historyTable">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Item Name</th>
                    <th>Previous Status</th>
                    <th>New Status</th>
                    <th>Changed By</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody id="historyTableBody">
                <!-- History data will be loaded here -->
            </tbody>
        </table>
    </div>

    <!-- Alerts Section -->
    <div class="card">
        <h2>⚠️ Low Stock & Expiry Alerts</h2>
        <div id="lowStockAlerts">
            <div class="no-alerts">Loading alerts...</div>
        </div>
    </div>
</div>

<!-- Disposal Status Modal -->
<div id="disposalStatusModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>📋 Update Disposal Status</h2>
            <span class="close" onclick="closeDisposalModal()">&times;</span>
        </div>
        <div class="modal-body">
            <div id="disposalStatusContent">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-gold" onclick="closeDisposalModal()">Close</button>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmationModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>⚠️ Confirm Action</h2>
            <span class="close" onclick="closeConfirmationModal()">&times;</span>
        </div>
        <div class="modal-body">
            <div class="confirmation-dialog">
                <p id="confirmationMessage">Are you sure you want to proceed?</p>
                <div class="confirmation-buttons">
                    <button class="btn-success" id="confirmActionBtn">Confirm</button>
                    <button class="btn-secondary" id="nonConfirmBtn">Non-Confirm</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables
let allInventoryItems = [];
let currentAction = null;
let currentItemId = null;
let itemHistory = [];
let currentDateFilter = 'all';
let dateRange = { start: null, end: null };
let currentSummaryDateFilter = 'all';
let summaryDateRange = { start: null, end: null };

// Load inventory when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadInventory();
    loadItemHistory();
    updateCurrentDate();
    setDefaultCustomDates();
    setDefaultSummaryCustomDates();
});

function updateCurrentDate() {
    const now = new Date();
    document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function setDefaultCustomDates() {
    const today = new Date();
    const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    
    document.getElementById('customStartDate').value = firstDayOfMonth.toISOString().split('T')[0];
    document.getElementById('customEndDate').value = today.toISOString().split('T')[0];
}

function setDefaultSummaryCustomDates() {
    const today = new Date();
    const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    
    document.getElementById('customSummaryStartDate').value = firstDayOfMonth.toISOString().split('T')[0];
    document.getElementById('customSummaryEndDate').value = today.toISOString().split('T')[0];
}

// Summary Date Filter Functions
function setSummaryDateFilter(filterType) {
    // Remove active class from all summary filter buttons
    document.querySelectorAll('.date-filter-section:first-child .date-filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Add active class to clicked button
    event.target.classList.add('active');
    
    currentSummaryDateFilter = filterType;
    
    // Show/hide custom date range
    const customRangeDiv = document.getElementById('customSummaryDateRange');
    if (filterType === 'custom_summary') {
        customRangeDiv.style.display = 'block';
    } else {
        customRangeDiv.style.display = 'none';
        applySummaryDateFilter();
    }
}

function applySummaryDateFilter() {
    const today = new Date();
    let startDate = null;
    let endDate = null;
    let displayText = '';

    switch(currentSummaryDateFilter) {
        case 'today':
            startDate = new Date(today);
            endDate = new Date(today);
            displayText = 'Today';
            break;
            
        case 'this_week':
            const startOfWeek = new Date(today);
            startOfWeek.setDate(today.getDate() - today.getDay());
            const endOfWeek = new Date(today);
            endOfWeek.setDate(today.getDate() + (6 - today.getDay()));
            startDate = startOfWeek;
            endDate = endOfWeek;
            displayText = 'This Week (' + formatDate(startOfWeek) + ' to ' + formatDate(endOfWeek) + ')';
            break;
            
        case 'this_month':
            const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            startDate = startOfMonth;
            endDate = endOfMonth;
            displayText = 'This Month (' + formatDate(startOfMonth) + ' to ' + formatDate(endOfMonth) + ')';
            break;
            
        case 'this_year':
            const startOfYear = new Date(today.getFullYear(), 0, 1);
            const endOfYear = new Date(today.getFullYear(), 11, 31);
            startDate = startOfYear;
            endDate = endOfYear;
            displayText = 'This Year (' + formatDate(startOfYear) + ' to ' + formatDate(endOfYear) + ')';
            break;
            
        case 'all':
        default:
            displayText = 'All Time';
            break;
    }

    summaryDateRange = { start: startDate, end: endDate };
    document.getElementById('summaryDateRangeDisplay').textContent = 'Showing: ' + displayText;
    
    // Update the summary with filtered data
    updateInventorySummary();
}

function applyCustomSummaryDateRange() {
    const startDate = document.getElementById('customSummaryStartDate').value;
    const endDate = document.getElementById('customSummaryEndDate').value;
    
    if (!startDate || !endDate) {
        alert('Please select both start and end dates');
        return;
    }
    
    if (new Date(startDate) > new Date(endDate)) {
        alert('Start date cannot be after end date');
        return;
    }
    
    summaryDateRange = { 
        start: new Date(startDate), 
        end: new Date(endDate) 
    };
    
    const displayText = 'Custom Range (' + formatDate(new Date(startDate)) + ' to ' + formatDate(new Date(endDate)) + ')';
    document.getElementById('summaryDateRangeDisplay').textContent = 'Showing: ' + displayText;
    
    updateInventorySummary();
}

// Enhanced updateInventorySummary function
function updateInventorySummary() {
    let filteredItems = allInventoryItems;
    
    // Apply summary date filter if not "all"
    if (currentSummaryDateFilter !== 'all' && summaryDateRange.start && summaryDateRange.end) {
        filteredItems = allInventoryItems.filter(item => {
            if (!item.date_received) return false;
            const itemDate = new Date(item.date_received);
            return itemDate >= summaryDateRange.start && itemDate <= summaryDateRange.end;
        });
    }

    const totalItems = filteredItems.length;
    let totalValue = 0;
    let lowStockCount = 0;
    let expiringCount = 0;
    let itemsAdded = 0;
    let highestValue = 0;
    let highestValueItemName = '-';
    
    // Calculate today's date for comparison
    const today = new Date();
    const thirtyDaysAgo = new Date();
    thirtyDaysAgo.setDate(today.getDate() - 30);

    filteredItems.forEach(item => {
        const cost = parseFloat(item.cost) || 0;
        const quantity = parseFloat(item.quantity) || 0;
        const itemValue = cost * quantity;
        totalValue += itemValue;
        
        // Check for items added in current period
        if (item.date_received) {
            const receivedDate = new Date(item.date_received);
            if (currentSummaryDateFilter !== 'all' && summaryDateRange.start && summaryDateRange.end) {
                if (receivedDate >= summaryDateRange.start && receivedDate <= summaryDateRange.end) {
                    itemsAdded++;
                }
            }
        }
        
        // Find highest value item
        if (itemValue > highestValue) {
            highestValue = itemValue;
            highestValueItemName = item.item_name;
        }
        
        // Check for low stock (only for in-stock items)
        if (!checkIfDisposed(item) && quantity < (item.minimum_stock || 10)) {
            lowStockCount++;
        }
        
        // Check for expiring soon (within 7 days) - only for in-stock items
        const daysLeft = getDaysUntilExpiry(item.expiry_date);
        if (!checkIfDisposed(item) && daysLeft > 0 && daysLeft <= 7) {
            expiringCount++;
        }
    });

    const averageValue = totalItems > 0 ? totalValue / totalItems : 0;
    
    // Calculate turnover rate (simplified - items disposed vs total)
    const disposedItems = filteredItems.filter(item => checkIfDisposed(item)).length;
    const turnoverRate = totalItems > 0 ? (disposedItems / totalItems * 100) : 0;

    // Update summary displays
    document.getElementById('totalItems').textContent = totalItems.toLocaleString();
    document.getElementById('totalValue').textContent = `₱${totalValue.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,')}`;
    document.getElementById('lowStockItems').textContent = lowStockCount;
    document.getElementById('expiringItems').textContent = expiringCount;
    document.getElementById('averageValue').textContent = `₱${averageValue.toFixed(2)}`;
    document.getElementById('highestValue').textContent = `₱${highestValue.toFixed(2)}`;
    document.getElementById('highestValueItem').textContent = highestValueItemName.length > 15 ? 
        highestValueItemName.substring(0, 15) + '...' : highestValueItemName;
    document.getElementById('itemsAdded').textContent = itemsAdded;
    document.getElementById('turnoverRate').textContent = `${turnoverRate.toFixed(1)}%`;

    // Update period labels
    const periodLabel = getPeriodLabel();
    document.getElementById('totalItemsPeriod').textContent = periodLabel;
    document.getElementById('totalValuePeriod').textContent = periodLabel;
    document.getElementById('itemsAddedPeriod').textContent = periodLabel;
}

function getPeriodLabel() {
    switch(currentSummaryDateFilter) {
        case 'today': return 'Today';
        case 'this_week': return 'This Week';
        case 'this_month': return 'This Month';
        case 'this_year': return 'This Year';
        case 'custom_summary': return 'Custom Period';
        default: return 'All Time';
    }
}

// Export Summary Function
function exportSummary() {
    const summaryData = {
        period: document.getElementById('summaryDateRangeDisplay').textContent,
        totalItems: document.getElementById('totalItems').textContent,
        totalValue: document.getElementById('totalValue').textContent,
        lowStockItems: document.getElementById('lowStockItems').textContent,
        expiringItems: document.getElementById('expiringItems').textContent,
        averageValue: document.getElementById('averageValue').textContent,
        highestValue: document.getElementById('highestValue').textContent,
        itemsAdded: document.getElementById('itemsAdded').textContent,
        turnoverRate: document.getElementById('turnoverRate').textContent
    };
    
    const csvContent = "data:text/csv;charset=utf-8," 
        + "Inventory Summary Report\r\n"
        + "Period:," + summaryData.period + "\r\n"
        + "Total Items:," + summaryData.totalItems + "\r\n"
        + "Total Inventory Value:," + summaryData.totalValue + "\r\n"
        + "Low Stock Items:," + summaryData.lowStockItems + "\r\n"
        + "Expiring Soon:," + summaryData.expiringItems + "\r\n"
        + "Average Item Value:," + summaryData.averageValue + "\r\n"
        + "Highest Value Item:," + summaryData.highestValue + "\r\n"
        + "Items Added:," + summaryData.itemsAdded + "\r\n"
        + "Inventory Turnover:," + summaryData.turnoverRate + "\r\n";
    
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "inventory_summary_" + new Date().toISOString().split('T')[0] + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Date Filter Functions for Inventory Items
function setDateFilter(filterType) {
    // Remove active class from all buttons
    document.querySelectorAll('.date-filter-section:last-child .date-filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Add active class to clicked button
    event.target.classList.add('active');
    
    currentDateFilter = filterType;
    
    // Show/hide custom date range
    const customRangeDiv = document.getElementById('customDateRange');
    if (filterType === 'custom') {
        customRangeDiv.style.display = 'block';
    } else {
        customRangeDiv.style.display = 'none';
        applyDateFilter();
    }
}

function applyDateFilter() {
    const today = new Date();
    let startDate = null;
    let endDate = null;
    let displayText = '';

    switch(currentDateFilter) {
        case 'today':
            startDate = today;
            endDate = today;
            displayText = 'Today';
            break;
            
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(today.getDate() - 1);
            startDate = yesterday;
            endDate = yesterday;
            displayText = 'Yesterday';
            break;
            
        case 'this_week':
            const startOfWeek = new Date(today);
            startOfWeek.setDate(today.getDate() - today.getDay());
            const endOfWeek = new Date(today);
            endOfWeek.setDate(today.getDate() + (6 - today.getDay()));
            startDate = startOfWeek;
            endDate = endOfWeek;
            displayText = 'This Week (' + formatDate(startOfWeek) + ' to ' + formatDate(endOfWeek) + ')';
            break;
            
        case 'last_week':
            const startOfLastWeek = new Date(today);
            startOfLastWeek.setDate(today.getDate() - today.getDay() - 7);
            const endOfLastWeek = new Date(today);
            endOfLastWeek.setDate(today.getDate() - today.getDay() - 1);
            startDate = startOfLastWeek;
            endDate = endOfLastWeek;
            displayText = 'Last Week (' + formatDate(startOfLastWeek) + ' to ' + formatDate(endOfLastWeek) + ')';
            break;
            
        case 'this_month':
            const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            const endOfMonth = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            startDate = startOfMonth;
            endDate = endOfMonth;
            displayText = 'This Month (' + formatDate(startOfMonth) + ' to ' + formatDate(endOfMonth) + ')';
            break;
            
        case 'last_month':
            const startOfLastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            const endOfLastMonth = new Date(today.getFullYear(), today.getMonth(), 0);
            startDate = startOfLastMonth;
            endDate = endOfLastMonth;
            displayText = 'Last Month (' + formatDate(startOfLastMonth) + ' to ' + formatDate(endOfLastMonth) + ')';
            break;
            
        case 'this_year':
            const startOfYear = new Date(today.getFullYear(), 0, 1);
            const endOfYear = new Date(today.getFullYear(), 11, 31);
            startDate = startOfYear;
            endDate = endOfYear;
            displayText = 'This Year (' + formatDate(startOfYear) + ' to ' + formatDate(endOfYear) + ')';
            break;
            
        case 'all':
        default:
            displayText = 'All Time';
            break;
    }

    dateRange = { start: startDate, end: endDate };
    document.getElementById('dateRangeDisplay').textContent = 'Showing: ' + displayText;
    
    // Apply the filter to the current inventory data
    filterInventoryByDate();
}

function applyCustomDateRange() {
    const startDate = document.getElementById('customStartDate').value;
    const endDate = document.getElementById('customEndDate').value;
    
    if (!startDate || !endDate) {
        alert('Please select both start and end dates');
        return;
    }
    
    if (new Date(startDate) > new Date(endDate)) {
        alert('Start date cannot be after end date');
        return;
    }
    
    dateRange = { 
        start: new Date(startDate), 
        end: new Date(endDate) 
    };
    
    const displayText = 'Custom Range (' + formatDate(new Date(startDate)) + ' to ' + formatDate(new Date(endDate)) + ')';
    document.getElementById('dateRangeDisplay').textContent = 'Showing: ' + displayText;
    
    filterInventoryByDate();
}

function filterInventoryByDate() {
    if (currentDateFilter === 'all') {
        // Show all items
        displayInventoryTable(allInventoryItems);
        displayStockedItems();
        displayDisposedItems();
        return;
    }

    const filteredItems = allInventoryItems.filter(item => {
        if (!item.date_received) return false;
        
        const itemDate = new Date(item.date_received);
        const start = dateRange.start;
        const end = dateRange.end;
        
        if (start && end) {
            return itemDate >= start && itemDate <= end;
        }
        
        return false;
    });

    displayInventoryTable(filteredItems);
    
    // Also update the stocked and disposed tables
    const stockedItems = filteredItems.filter(item => !checkIfDisposed(item));
    const disposedItems = filteredItems.filter(item => checkIfDisposed(item));
    
    displayFilteredStockedItems(stockedItems);
    displayFilteredDisposedItems(disposedItems);
}

// Tab functionality
function openTab(tabName) {
    // Hide all tab contents
    const tabContents = document.getElementsByClassName('tab-content');
    for (let i = 0; i < tabContents.length; i++) {
        tabContents[i].classList.remove('active');
    }
    
    // Remove active class from all tab buttons
    const tabButtons = document.getElementsByClassName('tab-button');
    for (let i = 0; i < tabButtons.length; i++) {
        tabButtons[i].classList.remove('active');
    }
    
    // Show the specific tab content and activate the button
    document.getElementById(tabName).classList.add('active');
    event.currentTarget.classList.add('active');
    
    // Update tables based on active tab and current date filter
    if (currentDateFilter !== 'all') {
        filterInventoryByDate();
    } else {
        if (tabName === 'stocked-items') {
            displayStockedItems();
        } else if (tabName === 'disposed-items') {
            displayDisposedItems();
        }
    }
}

// Load inventory from server
function loadInventory() {
    const categoryFilter = document.getElementById('categoryFilter').value;
    
    fetch('../Api/Inventory_crud.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({ 
            action: 'read',
            category_filter: categoryFilter
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (Array.isArray(data)) {
            allInventoryItems = data;
            updateInventorySummary();
            applyDateFilter(); // Apply current date filter
            applySummaryDateFilter(); // Apply summary date filter
            updateAlertsDisplay();
            
            // Only display these if we're not filtering by date
            if (currentDateFilter === 'all') {
                displayStockedItems();
                displayDisposedItems();
            }
        } else {
            console.error('Invalid data format:', data);
            throw new Error('Invalid data format received from server');
        }
    })
    .catch(error => {
        console.error('Error loading inventory:', error);
        showError('Error loading inventory: ' + error.message);
    });
}

// Load item history from server
function loadItemHistory() {
    fetch('../Api/Inventory_crud.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({ 
            action: 'get_history'
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (Array.isArray(data)) {
            itemHistory = data;
            displayItemHistory();
        } else {
            console.error('Invalid history data format:', data);
            itemHistory = [];
            displayItemHistory();
        }
    })
    .catch(error => {
        console.error('Error loading item history:', error);
        itemHistory = [];
        displayItemHistory();
    });
}

function displayItemHistory() {
    const tbody = document.getElementById('historyTableBody');
    tbody.innerHTML = '';
    
    if (itemHistory.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No history records found</td></tr>';
        return;
    }
    
    // Sort history by date (newest first)
    itemHistory.sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));
    
    itemHistory.forEach(record => {
        tbody.innerHTML += `
            <tr class="fade-in">
                <td>${formatDateTime(record.timestamp)}</td>
                <td><strong>${record.item_name}</strong></td>
                <td><span class="status-badge ${getStatusClass(record.previous_status)}">${record.previous_status}</span></td>
                <td><span class="status-badge ${getStatusClass(record.new_status)}">${record.new_status}</span></td>
                <td>${record.changed_by || 'System'}</td>
                <td>${record.notes || '-'}</td>
            </tr>
        `;
    });
}

function getStatusClass(status) {
    if (!status) return 'status-available';
    
    switch(status.toLowerCase()) {
        case 'in stock': return 'status-in-stock';
        case 'disposed': return 'status-disposed';
        case 'permanently disposed': return 'status-disposed';
        case 'expired': return 'status-unavailable';
        case 'out of stock': return 'status-unavailable';
        case 'low stock': return 'status-warning';
        default: return 'status-available';
    }
}

function showError(message) {
    const tbody = document.querySelector('#inventoryTable tbody');
    tbody.innerHTML = `<tr><td colspan="12" style="text-align: center; color: #ff6b6b;">${message}</td></tr>`;
    document.getElementById('lowStockAlerts').innerHTML = `<div class="no-alerts">${message}</div>`;
}

function resetFilters() {
    document.getElementById('categoryFilter').value = 'all';
    document.getElementById('sortFilter').value = 'id';
    document.getElementById('searchInventory').value = '';
    currentDateFilter = 'all';
    currentSummaryDateFilter = 'all';
    
    // Reset both date filter sections
    document.querySelectorAll('.date-filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelectorAll('.date-filter-section:first-child .date-filter-btn')[0].classList.add('active');
    document.querySelector('.date-filter-section:last-child .date-filter-btn[onclick="setDateFilter(\'all\')"]').classList.add('active');
    
    document.getElementById('dateRangeDisplay').textContent = 'Showing: All Time';
    document.getElementById('summaryDateRangeDisplay').textContent = 'Showing: All Time';
    document.getElementById('customDateRange').style.display = 'none';
    document.getElementById('customSummaryDateRange').style.display = 'none';
    
    loadInventory();
}

function sortInventory() {
    const sortBy = document.getElementById('sortFilter').value;
    let sortedItems = [...allInventoryItems];
    
    switch(sortBy) {
        case 'id':
            sortedItems.sort((a, b) => a.id - b.id);
            break;
        case 'id_desc':
            sortedItems.sort((a, b) => b.id - a.id);
            break;
        case 'name':
            sortedItems.sort((a, b) => a.item_name.localeCompare(b.item_name));
            break;
        case 'name_desc':
            sortedItems.sort((a, b) => b.item_name.localeCompare(a.item_name));
            break;
        case 'expiry':
            sortedItems.sort((a, b) => new Date(a.expiry_date) - new Date(b.expiry_date));
            break;
        case 'expiry_desc':
            sortedItems.sort((a, b) => new Date(b.expiry_date) - new Date(a.expiry_date));
            break;
        case 'quantity':
            sortedItems.sort((a, b) => a.quantity - b.quantity);
            break;
        case 'quantity_desc':
            sortedItems.sort((a, b) => b.quantity - a.quantity);
            break;
    }
    
    displayInventoryTable(sortedItems);
}

// Profit Margin Calculations
function calculateProfit() {
    const cost = parseFloat(document.getElementById('cost').value) || 0;
    const sellingPrice = parseFloat(document.getElementById('selling_price').value) || 0;
    const profitSection = document.getElementById('profitSection');
    
    if (cost > 0 || sellingPrice > 0) {
        profitSection.style.display = 'block';
    } else {
        profitSection.style.display = 'none';
        return;
    }
    
    document.getElementById('displayCost').textContent = `₱${cost.toFixed(2)}`;
    document.getElementById('displaySellingPrice').textContent = `₱${sellingPrice.toFixed(2)}`;
    
    if (sellingPrice > 0 && cost > 0) {
        const profitMargin = sellingPrice - cost;
        const marginPercentage = ((profitMargin / cost) * 100);
        
        const profitValue = document.getElementById('displayProfitMargin');
        const percentageValue = document.getElementById('displayMarginPercentage');
        
        profitValue.textContent = `₱${profitMargin.toFixed(2)}`;
        percentageValue.textContent = `${marginPercentage.toFixed(1)}%`;
        
        if (profitMargin > 0) {
            profitValue.className = 'profit-value profit-positive';
            percentageValue.className = 'profit-value profit-positive';
        } else if (profitMargin < 0) {
            profitValue.className = 'profit-value profit-negative';
            percentageValue.className = 'profit-value profit-negative';
        } else {
            profitValue.className = 'profit-value profit-neutral';
            percentageValue.className = 'profit-value profit-neutral';
        }
    } else {
        document.getElementById('displayProfitMargin').textContent = '₱0.00';
        document.getElementById('displayMarginPercentage').textContent = '0%';
    }
}

function applyStandardMargin(percentage) {
    const cost = parseFloat(document.getElementById('cost').value);
    if (!cost || cost <= 0) {
        alert('Please enter a cost price first');
        return;
    }
    
    const sellingPrice = cost * (1 + (percentage / 100));
    document.getElementById('selling_price').value = sellingPrice.toFixed(2);
    calculateProfit();
}

function displayInventoryTable(items) {
    const tbody = document.querySelector('#inventoryTable tbody');
    tbody.innerHTML = '';

    if (items.length === 0) {
        tbody.innerHTML = '<tr><td colspan="12" style="text-align: center;">No inventory items found</td></tr>';
        return;
    }

    items.forEach(item => {
        const currentStock = parseFloat(item.quantity) || 0;
        const cost = parseFloat(item.cost) || 0;
        const sellingPrice = parseFloat(item.selling_price) || 0;
        const profitMargin = sellingPrice - cost;
        const daysLeft = getDaysUntilExpiry(item.expiry_date);
        const isDisposed = checkIfDisposed(item);

        // Determine row classes and status
        let rowClass = '';
        let status = 'OK';
        let statusColor = '#66bb6a';

        if (isDisposed) {
            rowClass = 'disposed-item';
            status = 'DISPOSED';
            statusColor = '#6c757d';
        } else if (currentStock <= 0) {
            rowClass = 'out-of-stock';
            status = 'OUT OF STOCK';
            statusColor = '#ff4444';
        } else if (daysLeft < 0) {
            rowClass = 'expired-item';
            status = 'EXPIRED';
            statusColor = '#ff6b6b';
        } else if (daysLeft <= 7) {
            rowClass = 'expiring-soon';
            status = `EXPIRING (${daysLeft}d)`;
            statusColor = '#ffc107';
        } else if (currentStock <= 5) {
            rowClass = 'critical-stock';
            status = 'CRITICAL';
            statusColor = '#ff0000';
        } else if (currentStock < (item.minimum_stock || 10)) {
            rowClass = 'low-stock';
            status = 'LOW STOCK';
            statusColor = '#ff6b6b';
        }

        // Profit display classes
        const profitClass = profitMargin > 0 ? 'profit-positive' : (profitMargin < 0 ? 'profit-negative' : 'profit-neutral');

        tbody.innerHTML += `
            <tr class="${rowClass} fade-in">
                <td>${item.id}</td>
                <td><strong>${item.item_name}</strong></td>
                <td>${item.food_category || item.category || 'Uncategorized'}</td>
                <td>${currentStock.toFixed(3)}</td>
                <td>${item.unit}</td>
                <td>₱${cost.toFixed(2)}</td>
                <td>${sellingPrice > 0 ? '₱' + sellingPrice.toFixed(2) : 'Not Set'}</td>
                <td class="${profitClass}">${sellingPrice > 0 ? '₱' + profitMargin.toFixed(2) : '-'}</td>
                <td>${item.date_received ? formatDate(item.date_received) : 'No date'}</td>
                <td>${item.expiry_date ? formatDate(item.expiry_date) : 'No expiry'}</td>
                <td><span class="status-badge" style="background: ${statusColor};">${status}</span></td>
                <td>
                    <div class="dropdown">
                        <button class="dropdown-btn">Actions ▼</button>
                        <div class="dropdown-content">
                            ${isDisposed ? 
                                `<a href="#" onclick="showDisposalModal(${item.id}, false)">Mark as In Stock</a>` : 
                                `<a href="#" onclick="showDisposalModal(${item.id}, true)">Mark as Disposed</a>`
                            }
                        </div>
                    </div>
                </td>
            </tr>`;
    });
}

function displayStockedItems() {
    const tbody = document.querySelector('#stockedTable tbody');
    tbody.innerHTML = '';

    const stockedItems = allInventoryItems.filter(item => !checkIfDisposed(item));
    
    if (stockedItems.length === 0) {
        tbody.innerHTML = '<tr><td colspan="12" style="text-align: center;">No stocked items found</td></tr>';
        return;
    }

    stockedItems.forEach(item => {
        const currentStock = parseFloat(item.quantity) || 0;
        const cost = parseFloat(item.cost) || 0;
        const sellingPrice = parseFloat(item.selling_price) || 0;
        const profitMargin = sellingPrice - cost;
        const daysLeft = getDaysUntilExpiry(item.expiry_date);

        // Determine row classes and status
        let rowClass = '';
        let status = 'OK';
        let statusColor = '#66bb6a';

        if (currentStock <= 0) {
            rowClass = 'out-of-stock';
            status = 'OUT OF STOCK';
            statusColor = '#ff4444';
        } else if (daysLeft < 0) {
            rowClass = 'expired-item';
            status = 'EXPIRED';
            statusColor = '#ff6b6b';
        } else if (daysLeft <= 7) {
            rowClass = 'expiring-soon';
            status = `EXPIRING (${daysLeft}d)`;
            statusColor = '#ffc107';
        } else if (currentStock <= 5) {
            rowClass = 'critical-stock';
            status = 'CRITICAL';
            statusColor = '#ff0000';
        } else if (currentStock < (item.minimum_stock || 10)) {
            rowClass = 'low-stock';
            status = 'LOW STOCK';
            statusColor = '#ff6b6b';
        }

        // Profit display classes
        const profitClass = profitMargin > 0 ? 'profit-positive' : (profitMargin < 0 ? 'profit-negative' : 'profit-neutral');

        tbody.innerHTML += `
            <tr class="${rowClass} fade-in">
                <td>${item.id}</td>
                <td><strong>${item.item_name}</strong></td>
                <td>${item.food_category || item.category || 'Uncategorized'}</td>
                <td>${currentStock.toFixed(3)}</td>
                <td>${item.unit}</td>
                <td>₱${cost.toFixed(2)}</td>
                <td>${sellingPrice > 0 ? '₱' + sellingPrice.toFixed(2) : 'Not Set'}</td>
                <td class="${profitClass}">${sellingPrice > 0 ? '₱' + profitMargin.toFixed(2) : '-'}</td>
                <td>${item.date_received ? formatDate(item.date_received) : 'No date'}</td>
                <td>${item.expiry_date ? formatDate(item.expiry_date) : 'No expiry'}</td>
                <td><span class="status-badge" style="background: ${statusColor};">${status}</span></td>
                <td>
                    <div class="dropdown">
                        <button class="dropdown-btn">Actions ▼</button>
                        <div class="dropdown-content">
                            <a href="#" onclick="showDisposalModal(${item.id}, true)">Mark as Disposed</a>
                        </div>
                    </div>
                </td>
            </tr>`;
    });
}

function displayDisposedItems() {
    const tbody = document.querySelector('#disposedTable tbody');
    tbody.innerHTML = '';

    const disposedItems = allInventoryItems.filter(item => checkIfDisposed(item));
    
    if (disposedItems.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" style="text-align: center;">No disposed items found</td></tr>';
        return;
    }

    disposedItems.forEach(item => {
        const currentStock = parseFloat(item.quantity) || 0;
        const cost = parseFloat(item.cost) || 0;
        
        // Get disposal info from history or use default
        const disposalInfo = getDisposalInfo(item.id);

        tbody.innerHTML += `
            <tr class="disposed-item fade-in">
                <td>${item.id}</td>
                <td><strong>${item.item_name}</strong></td>
                <td>${item.food_category || item.category || 'Uncategorized'}</td>
                <td>${currentStock.toFixed(3)}</td>
                <td>${item.unit}</td>
                <td>₱${cost.toFixed(2)}</td>
                <td>${disposalInfo.date}</td>
                <td>${disposalInfo.reason}</td>
                <td>
                    <div class="dropdown">
                        <button class="dropdown-btn">Actions ▼</button>
                        <div class="dropdown-content">
                            <a href="#" onclick="showDisposalModal(${item.id}, false)">Mark as In Stock</a>
                        </div>
                    </div>
                </td>
            </tr>`;
    });
}

function getDisposalInfo(itemId) {
    // Find disposal record in history
    const disposalRecord = itemHistory.find(record => 
        record.item_id == itemId && (record.new_status === 'Disposed' || record.new_status === 'Permanently Disposed')
    );
    
    if (disposalRecord) {
        return {
            date: formatDate(disposalRecord.timestamp),
            reason: disposalRecord.notes || disposalRecord.reason || 'No reason provided'
        };
    }
    
    // Fallback to default values
    return {
        date: formatDate(new Date()),
        reason: 'Manual disposal'
    };
}

function checkIfDisposed(item) {
    // Check if item has a disposal record in history
    return itemHistory.some(record => 
        record.item_id == item.id && (record.new_status === 'Disposed' || record.new_status === 'Permanently Disposed')
    );
}

function showDisposalModal(itemId, markAsDisposed) {
    // Find the item
    const item = allInventoryItems.find(i => i.id == itemId);
    if (!item) {
        alert('Item not found');
        return;
    }
    
    // Check if item is already permanently disposed
    if (isItemPermanentlyDisposed(itemId)) {
        alert('This item is permanently disposed and cannot be modified. Please add as new stock.');
        return;
    }
    
    let disposalContent = '';
    
    if (markAsDisposed) {
        disposalContent = `
            <div style="text-align: center; padding: 20px;">
                <div style="font-size: 48px; margin-bottom: 20px;">🗑️</div>
                <h3 style="color: #ff6b6b;">Permanently Dispose Item</h3>
                <p><strong>Item:</strong> ${item.item_name}</p>
                <p style="color: #ffc107; font-size: 14px; margin: 10px 0;">
                    ⚠️ Warning: This action cannot be undone. The item will be permanently marked as disposed.
                </p>
                <div style="margin-top: 15px;">
                    <label style="display: block; text-align: left; margin-bottom: 5px;">Reason for Disposal:</label>
                    <select id="disposalReason" style="width: 100%; margin-bottom: 15px;">
                        <option value="Expired">Expired</option>
                        <option value="Damaged">Damaged</option>
                        <option value="Quality Issues">Quality Issues</option>
                        <option value="Overstock">Overstock</option>
                        <option value="Other">Other</option>
                    </select>
                    <textarea id="disposalNotes" placeholder="Additional notes (optional)" style="width: 100%; height: 80px; margin-bottom: 15px;"></textarea>
                </div>
                <div style="margin-top: 20px;">
                    <button class="btn-danger" onclick="updateDisposalStatus(${itemId}, true)">Permanently Dispose</button>
                </div>
            </div>
        `;
    } else {
        disposalContent = `
            <div style="text-align: center; padding: 20px;">
                <div style="font-size: 48px; margin-bottom: 20px;">📦</div>
                <h3 style="color: #66bb6a;">Mark Item as In Stock</h3>
                <p><strong>Item:</strong> ${item.item_name}</p>
                <p>This will return the item to active inventory.</p>
                <div style="margin-top: 20px;">
                    <button class="btn-success" onclick="updateDisposalStatus(${itemId}, false)">Mark as In Stock</button>
                </div>
            </div>
        `;
    }
    
    document.getElementById('disposalStatusContent').innerHTML = disposalContent;
    document.getElementById('disposalStatusModal').style.display = 'block';
}

function isItemPermanentlyDisposed(itemId) {
    const disposalRecord = itemHistory.find(record => 
        record.item_id == itemId && record.new_status === 'Permanently Disposed'
    );
    return !!disposalRecord;
}

function updateDisposalStatus(itemId, isDisposed) {
    const item = allInventoryItems.find(i => i.id == itemId);
    if (!item) {
        alert('Item not found');
        return;
    }
    
    // Double-check if item is permanently disposed
    if (isItemPermanentlyDisposed(itemId)) {
        alert('This item is permanently disposed and cannot be modified. Please add as new stock.');
        closeDisposalModal();
        return;
    }
    
    // Get disposal reason and notes
    const reason = document.getElementById('disposalReason')?.value || '';
    const notes = document.getElementById('disposalNotes')?.value || '';
    
    const formData = new URLSearchParams({
        action: 'update_disposal_status',
        item_id: itemId,
        status: isDisposed ? 'Disposed' : 'In Stock',
        reason: reason,
        notes: notes
    });
    
    fetch('../Api/Inventory_crud.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(result => {
        if (result.ok) {
            if (isDisposed) {
                alert('Item permanently disposed successfully! To add new stock, please create a new inventory item.');
            } else {
                alert('Item returned to stock successfully!');
            }
            closeDisposalModal();
            loadInventory();
            loadItemHistory(); // Reload history to get updated records
        } else {
            alert('Error updating item status: ' + (result.error || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error updating item status:', error);
        alert('Error updating item status: ' + error.message);
    });
}

function closeDisposalModal() {
    document.getElementById('disposalStatusModal').style.display = 'none';
}

function editItem(itemId) {
    const item = allInventoryItems.find(i => i.id == itemId);
    if (!item) {
        alert('Item not found');
        return;
    }
    
    // Populate form with item data
    document.getElementById('inventory_id').value = item.id;
    document.getElementById('item_name').value = item.item_name;
    document.getElementById('food_category').value = item.food_category || '';
    document.getElementById('category').value = item.category || '';
    document.getElementById('quantity').value = item.quantity;
    document.getElementById('unit').value = item.unit;
    document.getElementById('cost').value = item.cost;
    document.getElementById('selling_price').value = item.selling_price || '';
    document.getElementById('date_received').value = item.date_received;
    document.getElementById('expiry_date').value = item.expiry_date;
    document.getElementById('minimum_stock').value = item.minimum_stock;
    
    // Calculate and show profit
    calculateProfit();
    
    // Scroll to form
    document.getElementById('inventoryForm').scrollIntoView({ behavior: 'smooth' });
}

// Form submission
document.getElementById('inventoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('inventory_id').value;
    const item_name = document.getElementById('item_name').value.trim();
    const category = document.getElementById('category').value.trim();
    const food_category = document.getElementById('food_category').value;
    const quantity = parseFloat(document.getElementById('quantity').value);
    const unit = document.getElementById('unit').value;
    const cost = parseFloat(document.getElementById('cost').value);
    const selling_price = parseFloat(document.getElementById('selling_price').value) || '';
    const date_received = document.getElementById('date_received').value;
    const expiry_date = document.getElementById('expiry_date').value;
    const minimum_stock = parseFloat(document.getElementById('minimum_stock').value);
    
    // Basic validation
    if (!item_name) {
        alert('Please enter item name');
        return;
    }
    if (!food_category) {
        alert('Please select food category');
        return;
    }
    if (isNaN(quantity) || quantity < 0) {
        alert('Please enter valid quantity');
        return;
    }
    if (!unit) {
        alert('Please select unit');
        return;
    }
    if (isNaN(cost) || cost < 0) {
        alert('Please enter valid cost price');
        return;
    }
    if (!date_received) {
        alert('Please select date received');
        return;
    }
    if (!expiry_date) {
        alert('Please select expiry date');
        return;
    }
    if (isNaN(minimum_stock) || minimum_stock < 0) {
        alert('Please enter valid minimum stock');
        return;
    }
    
    const formData = new URLSearchParams({
        action: id ? 'update' : 'create',
        id: id,
        item_name: item_name,
        category: category,
        food_category: food_category,
        quantity: quantity,
        unit: unit,
        cost: cost,
        selling_price: selling_price,
        date_received: date_received,
        expiry_date: expiry_date,
        minimum_stock: minimum_stock
    });
    
    fetch('../Api/Inventory_crud.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        return response.json();
    })
    .then(result => {
        if (result.ok) {
            alert('Item saved successfully!');
            document.getElementById('inventoryForm').reset();
            document.getElementById('inventory_id').value = '';
            document.getElementById('date_received').value = '<?php echo $today_date; ?>';
            document.getElementById('profitSection').style.display = 'none';
            loadInventory();
            loadItemHistory();
        } else {
            alert('Error saving item: ' + (result.error || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error saving item:', error);
        alert('Error saving item: ' + error.message);
    });
});

// Utility functions
function getDaysUntilExpiry(expiryDate) {
    if (!expiryDate) return 999;
    const today = new Date();
    const expiry = new Date(expiryDate);
    const diffTime = expiry - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays;
}

function formatDate(dateString) {
    if (!dateString) return 'No date';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

function formatDateTime(dateTimeString) {
    if (!dateTimeString) return 'No date';
    const date = new Date(dateTimeString);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function filterInventory() {
    const searchTerm = document.getElementById('searchInventory').value.toLowerCase();
    const filteredItems = allInventoryItems.filter(item => 
        item.item_name.toLowerCase().includes(searchTerm) ||
        (item.food_category && item.food_category.toLowerCase().includes(searchTerm)) ||
        (item.category && item.category.toLowerCase().includes(searchTerm)) ||
        item.id.toString().includes(searchTerm)
    );
    displayInventoryTable(filteredItems);
}

function updateAlertsDisplay() {
    const alertsContainer = document.getElementById('lowStockAlerts');

    // Filter alerts (only for in-stock items)
    const lowStockItems = allInventoryItems.filter(item => {
        if (checkIfDisposed(item)) return false;
        const currentStock = parseFloat(item.quantity) || 0;
        const minStock = parseFloat(item.minimum_stock) || 10;
        return (currentStock < minStock || currentStock <= 0);
    });

    const expiringItems = allInventoryItems.filter(item => {
        if (checkIfDisposed(item)) return false;
        const daysLeft = getDaysUntilExpiry(item.expiry_date);
        return (daysLeft > 0 && daysLeft <= 7);
    });

    const expiredItems = allInventoryItems.filter(item => {
        if (checkIfDisposed(item)) return false;
        const daysLeft = getDaysUntilExpiry(item.expiry_date);
        return (daysLeft < 0);
    });

    if (lowStockItems.length === 0 && expiringItems.length === 0 && expiredItems.length === 0) {
        alertsContainer.innerHTML = '<div class="no-alerts">✅ No alerts at this time</div>';
        return;
    }

    let alertsHTML = '';

    // Expired Items (Highest Priority)
    if (expiredItems.length > 0) {
        alertsHTML += `
            <div class="alert-section">
                <h3 style="color: #ff4444; margin-top: 0;">🚨 ${expiredItems.length} Expired Item(s)</h3>
                <div style="max-height: 200px; overflow-y: auto;">
        `;
        
        expiredItems.forEach(item => {
            const daysLeft = getDaysUntilExpiry(item.expiry_date);
            alertsHTML += `
                <div style="padding: 10px; border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <strong>${item.item_name}</strong> - 
                    Expired: ${formatDate(item.expiry_date)} - 
                    <span style="color: #ff4444;">${Math.abs(daysLeft)} days ago</span>
                    <button class="btn-danger" onclick="showDisposalModal(${item.id}, true)" style="float: right; margin-left: 10px;">Mark Disposed</button>
                </div>`;
        });
        
        alertsHTML += `</div></div>`;
    }

    // Low Stock Items
    if (lowStockItems.length > 0) {
        alertsHTML += `
            <div class="alert-section">
                <h3 style="color: #ff6b6b; margin-top: 20px;">⚠️ ${lowStockItems.length} Low Stock Item(s)</h3>
                <div style="max-height: 200px; overflow-y: auto;">
        `;
        
        lowStockItems.forEach(item => {
            const currentStock = parseFloat(item.quantity);
            const minStock = parseFloat(item.minimum_stock || 10);
            const status = currentStock <= 0 ? 'OUT OF STOCK' : 'LOW STOCK';
            const statusColor = currentStock <= 0 ? '#ff4444' : '#ff6b6b';
            
            alertsHTML += `
                <div style="padding: 10px; border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <strong>${item.item_name}</strong> - 
                    Stock: <span style="color: ${statusColor};">${currentStock.toFixed(3)} ${item.unit}</span> - 
                    Min: ${minStock.toFixed(3)} ${item.unit} - 
                    <span style="color: ${statusColor};">${status}</span>
                </div>`;
        });
        
        alertsHTML += `</div></div>`;
    }

    // Expiring Soon Items
    if (expiringItems.length > 0) {
        alertsHTML += `
            <div class="alert-section">
                <h3 style="color: #ffc107; margin-top: 20px;">⏰ ${expiringItems.length} Item(s) Expiring Soon</h3>
                <div style="max-height: 200px; overflow-y: auto;">
        `;
        
        expiringItems.forEach(item => {
            const daysLeft = getDaysUntilExpiry(item.expiry_date);
            alertsHTML += `
                <div style="padding: 10px; border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <strong>${item.item_name}</strong> - 
                    Expires: ${formatDate(item.expiry_date)} - 
                    <span style="color: #ffc107;">${daysLeft} days left</span>
                </div>`;
        });
        
        alertsHTML += `</div></div>`;
    }

    alertsContainer.innerHTML = alertsHTML;
}

// Auto-refresh every 2 minutes
setInterval(loadInventory, 120000);
</script>
</body>
</html>