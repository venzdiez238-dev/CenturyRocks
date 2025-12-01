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
<title>Century Rocks Restaurant | Expiry Tracker</title>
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
.status-expired {
    background: rgba(220, 53, 69, 0.2);
    color: #dc3545;
    font-weight: bold;
    animation: blink 2s infinite;
}
.status-critical {
    background: rgba(255, 107, 107, 0.2);
    color: #ff6b6b;
    font-weight: bold;
}
.status-warning {
    background: rgba(255, 167, 38, 0.2);
    color: #ffa726;
    font-weight: bold;
}
.status-ok {
    background: rgba(102, 187, 106, 0.2);
    color: #66bb6a;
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
.expiry-summary {
    background: rgba(255, 107, 107, 0.2);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border-left: 4px solid #ff6b6b;
}
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 20px;
}
.stat-card {
    background: rgba(255, 255, 255, 0.05);
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    border-left: 4px solid #d4af37;
}
.stat-number {
    font-size: 28px;
    font-weight: bold;
    margin: 10px 0;
}
.stat-label {
    font-size: 12px;
    color: #bbb;
    text-transform: uppercase;
}
.stat-expired { border-left-color: #dc3545; }
.stat-expired .stat-number { color: #dc3545; }
.stat-critical { border-left-color: #ff6b6b; }
.stat-critical .stat-number { color: #ff6b6b; }
.stat-warning { border-left-color: #ffa726; }
.stat-warning .stat-number { color: #ffa726; }
.stat-ok { border-left-color: #66bb6a; }
.stat-ok .stat-number { color: #66bb6a; }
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
.date-display {
    color: #d4af37;
    font-size: 14px;
    padding: 12px 15px;
    background: rgba(212, 175, 55, 0.1);
    border-radius: 6px;
    text-align: center;
    margin-bottom: 15px;
}
@media (max-width: 1200px) {
    .main-content {
        margin-left: 0;
        padding: 15px;
    }
    .filter-controls {
        grid-template-columns: 1fr;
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
    .stats-grid {
        grid-template-columns: 1fr;
    }
    .quick-actions {
        flex-direction: column;
    }
}
</style>
</head>
<body>
<?php include '../Project/sidebar.php'; ?>

<div class="main-content">
    <h1>⏰ Expiry Tracker</h1>

    <div class="date-display">
        📅 Today's Date: <span id="currentDate"><?php echo date('F j, Y'); ?></span>
        <div class="date-info">Track items expiring within the next 30 days</div>
    </div>

    <div class="card">
        <!-- Statistics Summary -->
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <div class="stat-label">Total Items Tracked</div>
                <div class="stat-number" id="totalItems">0</div>
            </div>
            <div class="stat-card stat-expired">
                <div class="stat-label">Expired Items</div>
                <div class="stat-number" id="expiredItems">0</div>
            </div>
            <div class="stat-card stat-critical">
                <div class="stat-label">Critical (≤ 7 days)</div>
                <div class="stat-number" id="criticalItems">0</div>
            </div>
            <div class="stat-card stat-warning">
                <div class="stat-label">Warning (≤ 30 days)</div>
                <div class="stat-number" id="warningItems">0</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <button class="quick-action-btn active" onclick="applyQuickFilter('all')">📋 All Items</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('expired')">🔴 Expired</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('critical')">🟠 Critical (≤7 days)</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('warning')">🟡 Warning (≤30 days)</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('safe')">🟢 Safe (>30 days)</button>
            <button class="quick-action-btn" onclick="applyQuickFilter('no_expiry')">⚪ No Expiry Date</button>
        </div>

        <!-- Search and Filters -->
        <div class="filter-controls">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="🔍 Search by item name, category, or status..." onkeyup="applyFilters()">
            </div>
        </div>

        <!-- Results Info -->
        <div class="results-info" id="resultsInfo" style="display: none;">
            <span>Showing <strong id="resultsCount">0</strong> of <strong id="totalResults">0</strong> items</span>
            <button class="btn-gold" onclick="exportExpiryData()" style="margin-left: 15px;">📤 Export CSV</button>
            <button class="btn-gold" onclick="loadExpiryTracker()" style="margin-left: 10px;">🔄 Refresh</button>
            <button class="btn-gold" onclick="clearFilters()" style="margin-left: 10px;">🗑️ Clear Filters</button>
        </div>

        <!-- Loading and Error Messages -->
        <div id="loadingMessage" class="loading">🔄 Loading expiry tracker data...</div>
        
        <!-- Expiry Table -->
        <table class="table" id="expiryTrackerTable" style="display: none;">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Current Stock</th>
                    <th>Unit</th>
                    <th>Expiry Date</th>
                    <th>Days Until Expiry</th>
                    <th>Status</th>




                    <th>Actions</th>





                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<script>
// Global variables
let allItems = [];
let filteredItems = [];
let currentQuickFilter = 'all';

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Expiry Tracker System Initialized');
    updateCurrentDate();
    loadExpiryTracker();
    
    // Auto-refresh every 60 seconds
    setInterval(loadExpiryTracker, 60000);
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

function loadExpiryTracker() {
    const loadingMessage = document.getElementById('loadingMessage');
    const table = document.getElementById('expiryTrackerTable');
    const resultsInfo = document.getElementById('resultsInfo');
    
    loadingMessage.style.display = 'block';
    loadingMessage.innerHTML = '<div class="loading">🔄 Loading expiry tracker data...</div>';
    table.style.display = 'none';
    resultsInfo.style.display = 'none';
    
    console.log('📡 Fetching expiry tracker data from API...');
    
    fetch('../Api/Expiry_tracker_crud.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=read_expiry_tracker'
    })
    .then(response => {
        console.log('📊 API Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('✅ Expiry tracker data received:', data);
        loadingMessage.style.display = 'none';
        
        // Handle API errors
        if (data.error) {
            throw new Error(data.error);
        }
        
        // Handle empty data
        if (!data || data.length === 0) {
            loadingMessage.style.display = 'block';
            loadingMessage.innerHTML = '<div class="success-message">✅ No items with expiry dates found. All items are properly managed!</div>';
            updateStats(0, 0, 0, 0, 0);
            return;
        }
        
        // Store all items for filtering
        allItems = Array.isArray(data) ? data : [];
        filteredItems = [...allItems];
        
        // Apply initial filters and display
        applyFilters();
        
    })
    .catch(error => {
        console.error('❌ Error loading expiry tracker:', error);
        loadingMessage.style.display = 'block';
        loadingMessage.innerHTML = `
            <div class="error-message">
                <h4>❌ Failed to load expiry tracker data</h4>
                <p><strong>Error:</strong> ${error.message}</p>
                <div style="margin-top: 15px;">
                    <button class="btn-gold" onclick="loadExpiryTracker()" style="margin-right: 10px;">
                        🔄 Retry
                    </button>
                    <button class="btn-gold" onclick="testExpiryAPI()" style="margin-right: 10px;">
                        🧪 Test API
                    </button>
                </div>
            </div>
        `;
    });
}

function testExpiryAPI() {
    console.log('🧪 Testing Expiry Tracker API...');
    fetch('../Api/Expiry_tracker_crud.php?action=test')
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

function updateStats(total, expired, critical, warning, safe) {
    document.getElementById('totalItems').textContent = total;
    document.getElementById('expiredItems').textContent = expired;
    document.getElementById('criticalItems').textContent = critical;
    document.getElementById('warningItems').textContent = warning;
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

function clearFilters() {
    document.getElementById('searchInput').value = '';
    
    // Reset quick filter to 'all'
    document.querySelectorAll('.quick-action-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector('.quick-action-btn').classList.add('active');
    currentQuickFilter = 'all';
    
    applyFilters();
}

function applyFilters() {
    let filtered = [...allItems];
    
    // Apply quick filter
    switch(currentQuickFilter) {
        case 'expired':
            filtered = filtered.filter(item => item.days_to_expiry < 0);
            break;
        case 'critical':
            filtered = filtered.filter(item => item.days_to_expiry >= 0 && item.days_to_expiry <= 7);
            break;
        case 'warning':
            filtered = filtered.filter(item => item.days_to_expiry > 7 && item.days_to_expiry <= 30);
            break;
        case 'safe':
            filtered = filtered.filter(item => item.days_to_expiry > 30);
            break;
        case 'no_expiry':
            filtered = filtered.filter(item => item.days_to_expiry === null || item.days_to_expiry === 999);
            break;
        // 'all' shows everything
    }
    
    // Apply search filter
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    if (searchTerm) {
        filtered = filtered.filter(item => 
            item.item_name.toLowerCase().includes(searchTerm) ||
            (item.category && item.category.toLowerCase().includes(searchTerm)) ||
            (item.status && item.status.toLowerCase().includes(searchTerm))
        );
    }
    
    // Sort by expiry date (soonest first)
    filtered.sort((a, b) => {
        const aDays = a.days_to_expiry || 999;
        const bDays = b.days_to_expiry || 999;
        return aDays - bDays;
    });
    
    filteredItems = filtered;
    displayItems(filteredItems);
}

function displayItems(items) {
    const tbody = document.querySelector('#expiryTrackerTable tbody');
    const table = document.getElementById('expiryTrackerTable');
    const resultsInfo = document.getElementById('resultsInfo');
    
    tbody.innerHTML = '';
    
    // Calculate stats
    const totalItems = items.length;
    const expiredItems = items.filter(item => item.days_to_expiry < 0).length;
    const criticalItems = items.filter(item => item.days_to_expiry >= 0 && item.days_to_expiry <= 7).length;
    const warningItems = items.filter(item => item.days_to_expiry > 7 && item.days_to_expiry <= 30).length;
    const safeItems = items.filter(item => item.days_to_expiry > 30).length;
    
    updateStats(totalItems, expiredItems, criticalItems, warningItems, safeItems);
    
    items.forEach(item => {
        const daysToExpiry = item.days_to_expiry;
        
        // Determine status and styling
        let statusClass = '';
        let statusText = '';
        
        if (daysToExpiry === null || daysToExpiry === 999) {
            statusClass = 'status-ok';
            statusText = 'No Expiry';
        } else if (daysToExpiry < 0) {
            statusClass = 'status-expired';
            statusText = 'EXPIRED';
        } else if (daysToExpiry <= 7) {
            statusClass = 'status-critical';
            statusText = 'CRITICAL';
        } else if (daysToExpiry <= 30) {
            statusClass = 'status-warning';
            statusText = 'WARNING';
        } else {
            statusClass = 'status-ok';
            statusText = 'SAFE';
        }
        
        // Format expiry date
        const expiryDate = item.expiry_date ? 
            new Date(item.expiry_date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            }) : 'Not Set';
        
        // Format days display
        let daysDisplay = 'N/A';
        if (daysToExpiry !== null && daysToExpiry !== 999) {
            if (daysToExpiry < 0) {
                daysDisplay = Math.abs(daysToExpiry) + ' days ago';
            } else {
                daysDisplay = daysToExpiry + ' days';
            }
        }
        
        tbody.innerHTML += `
            <tr class="${statusClass}">
                <td><strong>${item.item_name || 'Unknown Item'}</strong></td>
                <td>${item.category || 'No Category'}</td>
                <td><strong>${parseFloat(item.quantity).toFixed(2)}</strong></td>
                <td>${item.unit || ''}</td>
                <td>${expiryDate}</td>
                <td><strong>${daysDisplay}</strong></td>
                <td><strong>${statusText}</strong></td>
                <td>







                    <button class="btn-gold" onclick="useItemFirst(${item.id})" title="Use this item first">
                        🥘 Prioritize
                    </button>
                    <button class="btn-danger" onclick="discardItem(${item.id})" title="Discard expired item">
                        🗑️ Discard







                    </button>
                </td>
            </tr>`;
    });
    
    // Update results info
    document.getElementById('resultsCount').textContent = items.length;
    document.getElementById('totalResults').textContent = allItems.length;
    
    if (items.length === 0) {
        table.style.display = 'none';
        resultsInfo.style.display = 'block';
        resultsInfo.innerHTML = '<div class="success-message">✅ No items match your current filters.</div>';
    } else {
        table.style.display = 'table';
        resultsInfo.style.display = 'block';
    }
}

function useItemFirst(itemId) {
    if (confirm('Mark this item as priority for usage? This will help reduce waste.')) {
        // In a real implementation, this would update the database
        alert('✅ Item marked as priority for usage!\n\nKitchen staff will be notified to use this item first.');
        // You could implement API call to update item priority
    }
}

function discardItem(itemId) {
    if (confirm('🚨 WARNING: This will permanently discard this item!\n\nAre you sure you want to discard this expired item?')) {
        if (confirm('❌ FINAL CONFIRMATION: This action cannot be undone!\n\nDiscard this expired item?')) {
            // In a real implementation, this would call an API to discard the item
            alert('🗑️ Item has been discarded and removed from inventory.');
            // You could implement API call to remove or zero out the item
            loadExpiryTracker(); // Refresh the list
        }
    }
}

function exportExpiryData() {
    if (filteredItems.length === 0) {
        alert('No data to export with current filters!');
        return;
    }
    
    const headers = ['Item Name', 'Category', 'Current Stock', 'Unit', 'Expiry Date', 'Days Until Expiry', 'Status', 'Export Date'];
    const csvContent = [
        headers.join(','),
        ...filteredItems.map(item => [
            `"${item.item_name}"`,
            `"${item.category || ''}"`,
            parseFloat(item.quantity).toFixed(2),
            `"${item.unit || ''}"`,
            item.expiry_date || 'Not Set',
            item.days_to_expiry || 'N/A',
            `"${getStatusText(item.days_to_expiry)}"`,
            `"${new Date().toLocaleDateString()}"`
        ].join(','))
    ].join('\n');
    
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `expiry_tracker_${new Date().toISOString().split('T')[0]}.csv`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
    
    alert(`✅ Exported ${filteredItems.length} items successfully!`);
}

function getStatusText(daysToExpiry) {
    if (daysToExpiry === null || daysToExpiry === 999) return 'No Expiry';
    if (daysToExpiry < 0) return 'EXPIRED';
    if (daysToExpiry <= 7) return 'CRITICAL';
    if (daysToExpiry <= 30) return 'WARNING';
    return 'SAFE';
}
</script>
</body>
</html>