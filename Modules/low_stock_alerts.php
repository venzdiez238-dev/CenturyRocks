<?php
session_start();
require '../Project/dbcon.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Century Rocks Restaurant | Low Stock Alerts</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #0a0a0a;
    color: #fff;
    margin: 0;
}
.main-content {
    margin-left: 250px;
    padding: 30px;
    transition: margin-left 0.3s;
}
.card {
    background: rgba(255, 255, 255, 0.05);
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    border: 1px solid rgba(212, 175, 55, 0.15);
}
.table {
    width: 100%;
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
    color: #d4af37;
    font-weight: 600;
}
.critical-stock {
    background: rgba(255, 107, 107, 0.2);
    color: #ff6b6b;
    font-weight: bold;
}
.out-of-stock-row {
    background: rgba(220, 53, 69, 0.2);
    color: #dc3545;
    font-weight: bold;
    animation: blink 2s infinite;
}
.expiring-row {
    background: rgba(255, 167, 38, 0.2);
    color: #ffa726;
}
.low-stock-row {
    background: rgba(255, 167, 38, 0.1);
}
@keyframes blink {
    0%, 50% { opacity: 1; }
    51%, 100% { opacity: 0.7; }
}
.btn-gold {
    background: #d4af37;
    border: none;
    padding: 8px 15px;
    color: #000;
    font-weight: bold;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    margin: 2px;
}
.btn-info {
    background: #17a2b8;
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    margin: 2px;
}
.btn-danger {
    background: #dc3545;
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    margin: 2px;
}
.alert-summary {
    background: rgba(255, 107, 107, 0.2);
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    border-left: 4px solid #ff6b6b;
}
.date-display {
    color: #d4af37;
    font-size: 14px;
    padding: 12px 15px;
    background: rgba(212, 175, 55, 0.1);
    border-radius: 6px;
    text-align: center;
    margin-bottom: 15px;
}
.date-info {
    font-size: 12px;
    color: #bbb;
    margin-top: 5px;
}
.loading {
    text-align: center;
    padding: 20px;
    color: #d4af37;
}
.error-message {
    background: rgba(255, 107, 107, 0.2);
    padding: 15px;
    border-radius: 6px;
    margin: 10px 0;
    border-left: 4px solid #ff6b6b;
    color: #ff6b6b;
}
.success-message {
    background: rgba(102, 187, 106, 0.2);
    padding: 15px;
    border-radius: 6px;
    margin: 10px 0;
    border-left: 4px solid #66bb6a;
    color: #66bb6a;
}
.alert-history {
    background: rgba(212, 175, 55, 0.1);
    padding: 15px;
    border-radius: 8px;
    margin-top: 20px;
    border-left: 4px solid #d4af37;
}
.history-item {
    padding: 10px;
    margin: 5px 0;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 5px;
    font-size: 14px;
}
.filter-controls {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr auto;
    gap: 15px;
    margin-bottom: 20px;
    align-items: end;
}
.search-box {
    grid-column: 1 / -1;
}
.advanced-filters {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 15px;
    margin-bottom: 20px;
    align-items: end;
    background: rgba(212, 175, 55, 0.05);
    padding: 15px;
    border-radius: 8px;
    border: 1px solid rgba(212, 175, 55, 0.2);
}
.filter-toggle {
    background: rgba(212, 175, 55, 0.1);
    border: none;
    padding: 8px 15px;
    color: #d4af37;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    margin-bottom: 10px;
}
.filter-toggle:hover {
    background: rgba(212, 175, 55, 0.2);
}
input, select {
    padding: 12px 15px;
    border-radius: 6px;
    border: none;
    background: #0a0a0a;
    color: #fff;
    font-size: 15px;
    width: 100%;
    box-sizing: border-box;
}
input::placeholder {
    color: #bbb;
}
.results-info {
    background: rgba(212, 175, 55, 0.1);
    padding: 10px 15px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 14px;
    color: #d4af37;
}
.quick-actions {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}
.quick-action-btn {
    background: rgba(212, 175, 55, 0.1);
    border: 1px solid rgba(212, 175, 55, 0.3);
    padding: 8px 15px;
    color: #d4af37;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    transition: 0.3s;
}
.quick-action-btn:hover {
    background: rgba(212, 175, 55, 0.2);
}
.quick-action-btn.active {
    background: #d4af37;
    color: #000;
    font-weight: bold;
}
.menu-item-badge {
    background: #4285f4;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    margin-left: 5px;
}
.inventory-item-badge {
    background: #d4af37;
    color: black;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    margin-left: 5px;
    font-weight: bold;
}
.alert-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: bold;
    margin-left: 5px;
}
.alert-critical {
    background: #dc3545;
    color: white;
}
.alert-out-of-stock {
    background: #000;
    color: white;
}
.alert-expiring {
    background: #ffa726;
    color: black;
}
.alert-low {
    background: #ffa726;
    color: black;
}
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 20px;
}
.stat-card {
    background: rgba(255, 255, 255, 0.05);
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    border-left: 4px solid #d4af37;
}
.stat-number {
    font-size: 24px;
    font-weight: bold;
    color: #d4af37;
    margin: 5px 0;
}
.stat-label {
    font-size: 12px;
    color: #bbb;
    text-transform: uppercase;
}
.stat-critical { border-left-color: #dc3545; }
.stat-critical .stat-number { color: #dc3545; }
.stat-out-of-stock { border-left-color: #000; }
.stat-out-of-stock .stat-number { color: #000; }
.stat-expiring { border-left-color: #ffa726; }
.stat-expiring .stat-number { color: #ffa726; }
.stat-low { border-left-color: #ffa726; }
.stat-low .stat-number { color: #ffa726; }
@media (max-width: 1200px) {
    .main-content {
        margin-left: 0;
        padding: 15px;
    }
    .filter-controls {
        grid-template-columns: 1fr;
    }
    .advanced-filters {
        grid-template-columns: 1fr 1fr;
    }
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 768px) {
    .table {
        display: block;
        overflow-x: auto;
    }
    .table th, .table td {
        padding: 8px 6px;
        font-size: 14px;
    }
    .card {
        padding: 15px;
    }
    .advanced-filters {
        grid-template-columns: 1fr;
    }
    .quick-actions {
        flex-direction: column;
    }
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>
<?php include '../Project/sidebar.php'; ?>

<div class="main-content">
    <h1>🚨 Low Stock Alerts</h1>

    <div class="date-display">
        📅 Today's Date: <span id="currentDate"><?php echo date('F j, Y'); ?></span>
        <div class="date-info">Alerts update automatically every 30 seconds</div>
    </div>

    <div class="card">
        <!-- Stats Summary -->
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <div class="stat-label">Total Alerts</div>
                <div class="stat-number" id="totalAlerts">0</div>
            </div>
            <div class="stat-card stat-critical">
                <div class="stat-label">Critical</div>
                <div class="stat-number" id="criticalAlerts">0</div>
            </div>
            <div class="stat-card stat-out-of-stock">
                <div class="stat-label">Out of Stock</div>
                <div class="stat-number" id="outOfStockAlerts">0</div>
            </div>
            <div class="stat-card stat-expiring">
                <div class="stat-label">Expiring Soon</div>
                <div class="stat-number" id="expiringAlerts">0</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <button class="quick-action-btn active" onclick="applyQuickFilter('all')">📋 All Alerts</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('critical')">🔴 Critical</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('out_of_stock')">❌ Out of Stock</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('expiring')">🟠 Expiring</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('low')">🟡 Low Stock</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('inventory')">📦 Inventory</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('menu')">🍽️ Menu</button>
        </div>

        <!-- Search and Controls -->
        <div class="filter-controls">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="🔍 Search by item name, category, or alert level..." onkeyup="applyFilters()">
            </div>
        </div>

        <!-- Advanced Filters Toggle -->
        <button class="filter-toggle" onclick="toggleAdvancedFilters()">
            🔧 Advanced Filters
        </button>

        <!-- Advanced Filters -->
        <div class="advanced-filters" id="advancedFilters" style="display: none;">
            <div>
                <label>Category:</label>
                <select id="categoryFilter" onchange="applyFilters()">
                    <option value="">All Categories</option>
                </select>
            </div>
            <div>
                <label>Alert Level:</label>
                <select id="alertLevelFilter" onchange="applyFilters()">
                    <option value="">All Levels</option>
                    <option value="out_of_stock">Out of Stock</option>
                    <option value="critical">Critical</option>
                    <option value="expiring">Expiring Soon</option>
                    <option value="low">Low Stock</option>
                </select>
            </div>
            <div>
                <label>Item Type:</label>
                <select id="itemTypeFilter" onchange="applyFilters()">
                    <option value="">All Types</option>
                    <option value="inventory">Inventory</option>
                    <option value="menu">Menu Items</option>
                </select>
            </div>
            <div>
                <label>Sort By:</label>
                <select id="sortFilter" onchange="applyFilters()">
                    <option value="severity">Severity (High to Low)</option>
                    <option value="stock_asc">Stock (Low to High)</option>
                    <option value="stock_desc">Stock (High to Low)</option>
                    <option value="name_asc">Name (A-Z)</option>
                    <option value="name_desc">Name (Z-A)</option>
                    <option value="expiry_asc">Expiry (Soonest)</option>
                </select>
            </div>
        </div>

        <!-- Results Info -->
        <div class="results-info" id="resultsInfo" style="display: none;">
            <span>Showing <strong id="resultsCount">0</strong> of <strong id="totalResults">0</strong> alerts</span>
            <button class="btn-gold" onclick="exportAlerts()" style="margin-left: 15px;">📤 Export CSV</button>
            <button class="btn-info" onclick="loadLowStockAlerts()" style="margin-left: 10px;">🔄 Refresh</button>
            <button class="btn-danger" onclick="clearFilters()" style="margin-left: 10px;">🗑️ Clear Filters</button>
        </div>

        <!-- Loading and Error Messages -->
        <div id="loadingMessage" class="loading">🔄 Loading low stock alerts...</div>
        
        <!-- Alerts Table -->
        <table class="table" id="lowStockTable" style="display: none;">
            <thead>

                
                <tr>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Current Stock</th>
                    <th>Unit</th>
                    <th>Minimum Required</th>
                    <th>Days Until Expiry</th>
                    <th>Alert Level</th>
                    <th>Related Menus</th>



                    

                    <th>Actions</th>






                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <!-- Alert History -->
        <div class="alert-history" id="alertHistory" style="display: none;">
            <h4>📋 Recent Alert History</h4>
            <div id="historyList"></div>
        </div>
    </div>
</div>

<script>
// Global variables
let allAlerts = [];
let filteredAlerts = [];
let currentQuickFilter = 'all';

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Low Stock Alerts System Initialized');
    updateCurrentDate();
    loadLowStockAlerts();
    
    // Auto-refresh every 30 seconds
    setInterval(loadLowStockAlerts, 30000);
});

function updateCurrentDate() {
    const now = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', options);
}

function loadLowStockAlerts() {
    const loadingMessage = document.getElementById('loadingMessage');
    const table = document.getElementById('lowStockTable');
    const resultsInfo = document.getElementById('resultsInfo');
    
    loadingMessage.style.display = 'block';
    loadingMessage.innerHTML = '<div class="loading">🔄 Loading low stock alerts...</div>';
    table.style.display = 'none';
    resultsInfo.style.display = 'none';
    
    console.log('📡 Fetching low stock alerts from API...');
    
    fetch('../Api/Low_stock_alerts_crud.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=read_low_stock'
    })
    .then(response => {
        console.log('📊 API Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('✅ Low stock alerts data received:', data);
        loadingMessage.style.display = 'none';
        
        // Handle API errors
        if (data.error) {
            throw new Error(data.error);
        }
        
        // Handle empty data
        if (!data || data.length === 0) {
            loadingMessage.style.display = 'block';
            loadingMessage.innerHTML = '<div class="success-message">✅ No low stock items found. All inventory levels are good!</div>';
            updateStats(0, 0, 0, 0);
            return;
        }
        
        // Store all alerts for filtering
        allAlerts = Array.isArray(data) ? data : [];
        filteredAlerts = [...allAlerts];
        
        // Update category filter
        updateCategoryFilter();
        
        // Apply initial filters and display
        applyFilters();
        
    })
    .catch(error => {
        console.error('❌ Error loading low stock alerts:', error);
        loadingMessage.style.display = 'block';
        loadingMessage.innerHTML = `
            <div class="error-message">
                <h4>❌ Failed to load low stock alerts</h4>
                <p><strong>Error:</strong> ${error.message}</p>
                <div style="margin-top: 15px;">
                    <button class="btn-gold" onclick="loadLowStockAlerts()" style="margin-right: 10px;">
                        🔄 Retry
                    </button>
                    <button class="btn-info" onclick="testLowStockAPI()" style="margin-right: 10px;">
                        🧪 Test API
                    </button>
                </div>
            </div>
        `;
    });
}

function testLowStockAPI() {
    console.log('🧪 Testing Low Stock API...');
    fetch('../Api/Low_stock_alerts_crud.php?action=test')
        .then(response => response.json())
        .then(data => {
            console.log('API Test Result:', data);
            alert('✅ API Test Successful!\n\n' + JSON.stringify(data, null, 2));
        })
        .catch(error => {
            console.error('API Test Failed:', error);
            alert('❌ API Test Failed: ' + error.message);
        });
}

function updateCategoryFilter() {
    const categoryFilter = document.getElementById('categoryFilter');
    const categories = [...new Set(allAlerts.map(item => item.category).filter(Boolean))];
    
    categoryFilter.innerHTML = '<option value="">All Categories</option>';
    categories.forEach(category => {
        categoryFilter.innerHTML += `<option value="${category}">${category}</option>`;
    });
}

function updateStats(total, critical, outOfStock, expiring) {
    document.getElementById('totalAlerts').textContent = total;
    document.getElementById('criticalAlerts').textContent = critical;
    document.getElementById('outOfStockAlerts').textContent = outOfStock;
    document.getElementById('expiringAlerts').textContent = expiring;
}

function applyQuickFilter(filterType) {
    currentQuickFilter = filterType;
    
    // Update active button
    document.querySelectorAll('.quick-action-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    
    applyFilters();
}

function toggleAdvancedFilters() {
    const advancedFilters = document.getElementById('advancedFilters');
    const toggleBtn = event.target;
    
    if (advancedFilters.style.display === 'none') {
        advancedFilters.style.display = 'grid';
        toggleBtn.innerHTML = '🔧 Hide Advanced Filters';
    } else {
        advancedFilters.style.display = 'none';
        toggleBtn.innerHTML = '🔧 Advanced Filters';
    }
}

function clearFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('alertLevelFilter').value = '';
    document.getElementById('itemTypeFilter').value = '';
    document.getElementById('sortFilter').value = 'severity';
    
    // Reset quick filter to 'all'
    document.querySelectorAll('.quick-action-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector('.quick-action-btn').classList.add('active');
    currentQuickFilter = 'all';
    
    applyFilters();
}

function applyFilters() {
    let filtered = [...allAlerts];
    
    // Apply quick filter
    switch(currentQuickFilter) {
        case 'critical':
            filtered = filtered.filter(item => item.alert_level === 'critical');
            break;
        case 'out_of_stock':
            filtered = filtered.filter(item => item.alert_level === 'out_of_stock');
            break;
        case 'expiring':
            filtered = filtered.filter(item => item.alert_level === 'expiring');
            break;
        case 'low':
            filtered = filtered.filter(item => item.alert_level === 'low');
            break;
        case 'inventory':
            filtered = filtered.filter(item => item.item_type === 'inventory');
            break;
        case 'menu':
            filtered = filtered.filter(item => item.item_type === 'menu');
            break;
        // 'all' shows everything
    }
    
    // Apply search filter
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    if (searchTerm) {
        filtered = filtered.filter(item => 
            item.item_name.toLowerCase().includes(searchTerm) ||
            (item.category && item.category.toLowerCase().includes(searchTerm)) ||
            (item.alert_level && item.alert_level.toLowerCase().includes(searchTerm)) ||
            (item.related_menus && item.related_menus.toLowerCase().includes(searchTerm))
        );
    }
    
    // Apply category filter
    const categoryFilter = document.getElementById('categoryFilter').value;
    if (categoryFilter) {
        filtered = filtered.filter(item => item.category === categoryFilter);
    }
    
    // Apply alert level filter
    const alertLevelFilter = document.getElementById('alertLevelFilter').value;
    if (alertLevelFilter) {
        filtered = filtered.filter(item => item.alert_level === alertLevelFilter);
    }
    
    // Apply item type filter
    const itemTypeFilter = document.getElementById('itemTypeFilter').value;
    if (itemTypeFilter) {
        filtered = filtered.filter(item => item.item_type === itemTypeFilter);
    }
    
    // Apply sorting
    const sortFilter = document.getElementById('sortFilter').value;
    switch(sortFilter) {
        case 'severity':
            filtered.sort((a, b) => {
                const severityOrder = { 'out_of_stock': 4, 'critical': 3, 'expiring': 2, 'low': 1 };
                return (severityOrder[b.alert_level] || 0) - (severityOrder[a.alert_level] || 0);
            });
            break;
        case 'stock_asc':
            filtered.sort((a, b) => parseFloat(a.quantity) - parseFloat(b.quantity));
            break;
        case 'stock_desc':
            filtered.sort((a, b) => parseFloat(b.quantity) - parseFloat(a.quantity));
            break;
        case 'name_asc':
            filtered.sort((a, b) => a.item_name.localeCompare(b.item_name));
            break;
        case 'name_desc':
            filtered.sort((a, b) => b.item_name.localeCompare(a.item_name));
            break;
        case 'expiry_asc':
            filtered.sort((a, b) => (a.days_until_expiry || 999) - (b.days_until_expiry || 999));
            break;
    }
    
    filteredAlerts = filtered;
    displayAlerts(filteredAlerts);
}

function displayAlerts(alerts) {
    const tbody = document.querySelector('#lowStockTable tbody');
    const table = document.getElementById('lowStockTable');
    const resultsInfo = document.getElementById('resultsInfo');
    
    tbody.innerHTML = '';
    
    // Calculate stats
    const totalAlerts = alerts.length;
    const criticalAlerts = alerts.filter(item => item.alert_level === 'critical').length;
    const outOfStockAlerts = alerts.filter(item => item.alert_level === 'out_of_stock').length;
    const expiringAlerts = alerts.filter(item => item.alert_level === 'expiring').length;
    const lowAlerts = alerts.filter(item => item.alert_level === 'low').length;
    
    updateStats(totalAlerts, criticalAlerts, outOfStockAlerts, expiringAlerts);
    
    alerts.forEach(item => {
        const currentStock = parseFloat(item.quantity) || 0;
        const minStock = parseFloat(item.minimum_stock || 10);
        
        // Determine row class and styling based on alert level
        let rowClass = '';
        let alertBadgeClass = '';
        let alertBadgeText = '';
        
        switch(item.alert_level) {
            case 'out_of_stock':
                rowClass = 'out-of-stock-row';
                alertBadgeClass = 'alert-badge alert-out-of-stock';
                alertBadgeText = 'OUT OF STOCK';
                break;
            case 'critical':
                rowClass = 'critical-stock';
                alertBadgeClass = 'alert-badge alert-critical';
                alertBadgeText = 'CRITICAL';
                break;
            case 'expiring':
                rowClass = 'expiring-row';
                alertBadgeClass = 'alert-badge alert-expiring';
                alertBadgeText = 'EXPIRING SOON';
                break;
            case 'low':
                rowClass = 'low-stock-row';
                alertBadgeClass = 'alert-badge alert-low';
                alertBadgeText = 'LOW STOCK';
                break;
        }
        
        // Format days until expiry
        const daysUntilExpiry = item.days_until_expiry || 999;
        let expiryDisplay = 'N/A';
        if (daysUntilExpiry < 0) {
            expiryDisplay = 'EXPIRED';
        } else if (daysUntilExpiry < 999) {
            expiryDisplay = daysUntilExpiry + ' days';
        }
        
        // Item type badge
        const itemTypeBadge = item.item_type === 'menu' ? 
            '<span class="menu-item-badge">MENU</span>' : 
            '<span class="inventory-item-badge">INVENTORY</span>';
        
        tbody.innerHTML += `
            <tr class="${rowClass}">
                <td>
                    <strong>${item.item_name || 'Unknown Item'}</strong>
                    ${itemTypeBadge}
                </td>
                <td>${item.category || 'No Category'}</td>
                <td><strong>${item.item_type === 'menu' ? currentStock.toFixed(0) : currentStock.toFixed(2)}</strong></td>
                <td>${item.unit || ''}</td>
                <td>${minStock.toFixed(item.item_type === 'menu' ? 0 : 2)}</td>
                <td>${expiryDisplay}</td>
                <td><span class="${alertBadgeClass}">${alertBadgeText}</span></td>
                <td>${item.related_menus || 'N/A'}</td>



        



                <td>
                    <button class="btn-gold" onclick="redirectToRestock(${item.item_id}, '${item.item_type}')">


                        ${item.item_type === 'menu' ? '🍽️ Restock' : '📥 Restock'}
                    </button>
                    <button class="btn-info" onclick="viewItemDetails(${item.item_id}, '${item.item_type}')">
                        👁️ View
                    </button>
                    <button class="btn-danger" onclick="dismissAlert(${item.id})" title="Dismiss Alert">
                        ❌ Dismiss
                    </button>
                </td>






                
            </tr>`;
    });
    
    // Update results info
    document.getElementById('resultsCount').textContent = alerts.length;
    document.getElementById('totalResults').textContent = allAlerts.length;
    
    if (alerts.length === 0) {
        table.style.display = 'none';
        resultsInfo.style.display = 'block';
        resultsInfo.innerHTML = '<div class="success-message">✅ No alerts match your current filters.</div>';
    } else {
        table.style.display = 'table';
        resultsInfo.style.display = 'block';
    }
}

function redirectToRestock(itemId, itemType) {
    if (itemType === 'menu') {
        window.location.href = 'stock_movements.php?restock_menu=' + itemId;
    } else {
        window.location.href = 'stock_movements.php?restock=' + itemId;
    }
}

function viewItemDetails(itemId, itemType) {
    alert(`Viewing details for ${itemType} item ID: ${itemId}\n\nThis would show detailed information and stock history.`);
}

function dismissAlert(alertId) {
    if (confirm('Are you sure you want to dismiss this alert? This will mark it as resolved.')) {
        const formData = new URLSearchParams();
        formData.append('action', 'dismiss_alert');
        formData.append('alert_id', alertId);
        
        fetch('../Api/Low_stock_alerts_crud.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Alert dismissed successfully!');
                loadLowStockAlerts(); // Refresh the list
            } else {
                alert('❌ Failed to dismiss alert: ' + data.error);
            }
        })
        .catch(error => {
            alert('❌ Error dismissing alert: ' + error.message);
        });
    }
}

function exportAlerts() {
    if (filteredAlerts.length === 0) {
        alert('No data to export with current filters!');
        return;
    }
    
    const headers = ['Item Name', 'Category', 'Current Stock', 'Unit', 'Minimum Required', 'Alert Level', 'Days Until Expiry', 'Related Menus', 'Item Type'];
    const csvContent = [
        headers.join(','),
        ...filteredAlerts.map(item => [
            `"${item.item_name}"`,
            `"${item.category || ''}"`,
            item.item_type === 'menu' ? Math.round(item.quantity) : item.quantity.toFixed(2),
            `"${item.unit || ''}"`,
            item.item_type === 'menu' ? 5 : item.minimum_stock.toFixed(2),
            `"${item.alert_level}"`,
            item.days_until_expiry || 'N/A',
            `"${item.related_menus || ''}"`,
            `"${item.item_type}"`
        ].join(','))
    ].join('\n');
    
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `low_stock_alerts_${new Date().toISOString().split('T')[0]}.csv`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
    
    alert(`✅ Exported ${filteredAlerts.length} alerts successfully!`);
}
</script>
</body>
</html>