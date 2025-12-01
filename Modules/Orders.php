<?php
// order.php - ADJUSTED BIGGER VERSION WITH PAYMENT HISTORY AND PDF RECEIPTS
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
<title>Century Rocks Restaurant | Place Order</title>
<!-- Include jsPDF library for PDF generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<style>
:root {
    --gold: #d4af37;
    --dark-bg: #0a0a0a;
    --card-bg: rgba(255,255, 255, 0.05);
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
    padding: 25px;
    transition: margin-left 0.3s;
}

.card {
    background: var(--card-bg);
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    border: 1px solid rgba(212, 175, 55, 0.15);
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
    font-size: 14px;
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
    font-size: 13px;
}

.btn-success {
    background: var(--success);
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 13px;
}

.btn-warning {
    background: var(--warning);
    border: none;
    padding: 8px 15px;
    color: #000;
    cursor: pointer;
    border-radius: 5px;
    font-size: 13px;
}

.btn-info {
    background: var(--info);
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 13px;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    font-size: 14px;
}

.table th, .table td {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding: 12px 10px;
    text-align: left;
    vertical-align: middle;
}

.table th {
    color: var(--gold);
    font-weight: 600;
    background: rgba(212, 175, 55, 0.1);
}

input, select {
    padding: 12px 15px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    background: var(--dark-bg);
    color: #fff;
    font-size: 14px;
    width: 100%;
    box-sizing: border-box;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    align-items: end;
    margin-bottom: 20px;
}

.item-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr auto;
    gap: 10px;
    align-items: center;
    margin-bottom: 10px;
    padding: 15px;
    background: rgba(255,255,255,0.03);
    border-radius: 6px;
    font-size: 14px;
}

.item-header {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr auto;
    gap: 10px;
    margin-bottom: 10px;
    padding: 10px;
    color: var(--gold);
    font-weight: bold;
    font-size: 14px;
}

.total-display {
    background: rgba(212,175,55,0.15);
    padding: 15px;
    border-radius: 6px;
    margin-top: 15px;
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    color: var(--gold);
}

.status-available {
    background: var(--success);
    color: #000;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
}

.status-unavailable {
    background: var(--danger);
    color: #000;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
}

.status-not-today {
    background: var(--warning);
    color: #000;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
}

.sync-btn {
    background: var(--info);
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 13px;
    margin-left: 10px;
}

.status-badge {
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
}

.status-completed { background: var(--success); color: white; }
.status-pending { background: var(--warning); color: #000; }
.status-canceled { background: var(--danger); color: white; }

.payment-method {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    background: rgba(212,175,55,0.2);
    color: var(--gold);
}

.action-buttons {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.change-calculator {
    background: rgba(212, 175, 55, 0.1);
    padding: 20px;
    border-radius: 8px;
    margin-top: 20px;
    border-left: 4px solid var(--gold);
}

.calculator-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 15px;
    align-items: end;
    margin-bottom: 15px;
}

.calculator-label {
    display: block;
    margin-bottom: 5px;
    color: var(--gold);
    font-size: 14px;
    font-weight: bold;
}

.quick-payment-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 10px;
}

.amount-input {
    font-size: 16px !important;
    font-weight: bold !important;
    text-align: center !important;
    background: rgba(212, 175, 55, 0.1) !important;
    border: 2px solid var(--gold) !important;
    padding: 10px !important;
}

.change-display {
    font-size: 18px !important;
}

.change-positive { background: rgba(40, 167, 69, 0.2) !important; color: var(--success) !important; }
.change-negative { background: rgba(220, 53, 69, 0.2) !important; color: var(--danger) !important; }

.amount-paid { color: var(--info); font-weight: bold; font-size: 14px; }
.amount-change { font-weight: bold; font-size: 14px; }
.amount-change.positive { color: var(--success); }
.amount-change.negative { color: var(--danger); }

.table-container {
    overflow-x: auto;
    border-radius: 8px;
}

/* Receipt Modal Styles */
.receipt-modal {
    position: fixed;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 2000;
    padding: 20px;
}

.receipt-modal-content {
    background: #fff;
    padding: 0;
    border-radius: 8px;
    width: 100%;
    max-width: 800px;
    max-height: 90vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.receipt-header {
    background: var(--gold);
    color: #000;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.receipt-body {
    padding: 30px;
    color: #333;
    overflow-y: auto;
    flex: 1;
}

.receipt-footer {
    padding: 20px;
    background: #f5f5f5;
    border-top: 2px solid #ddd;
    display: flex;
    gap: 10px;
    justify-content: center;
}

.receipt-content {
    font-family: 'Courier New', monospace;
    line-height: 1.6;
}

.receipt-title {
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 20px;
    color: var(--gold);
}

.receipt-details {
    margin: 20px 0;
}

.receipt-items {
    margin: 25px 0;
}

.receipt-item-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
    padding-bottom: 8px;
    border-bottom: 1px dashed #ddd;
}

.receipt-total {
    margin-top: 25px;
    padding-top: 15px;
    border-top: 2px solid #333;
    font-weight: bold;
    font-size: 18px;
}

.receipt-amount {
    text-align: right;
    font-weight: bold;
}

.receipt-change {
    color: var(--success);
    font-weight: bold;
}

.receipt-warning {
    color: var(--danger);
    font-weight: bold;
}

/* PDF specific styles */
.receipt-pdf {
    width: 100%;
    height: 100%;
    border: none;
}

@media (max-width: 1200px) {
    .main-content {
        margin-left: 0;
        padding: 20px;
    }
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .item-row {
        grid-template-columns: 1fr;
        gap: 8px;
    }
    
    .calculator-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-payment-buttons {
        justify-content: center;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .table {
        font-size: 13px;
    }
    
    .table th, .table td {
        padding: 10px 8px;
    }
    
    .receipt-modal-content {
        width: 95%;
        max-height: 80vh;
    }
}

@media (max-width: 480px) {
    .main-content {
        padding: 15px;
    }
    
    .card {
        padding: 20px;
    }
    
    input, select {
        padding: 10px 12px;
        font-size: 14px;
    }
    
    .btn-gold {
        padding: 10px 20px;
        font-size: 14px;
    }
}

.search-box {
    position: relative;
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.search-box input {
    padding-left: 40px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(212, 175, 55, 0.2);
    font-size: 14px;
}

.search-icon {
    position: absolute;
    left: 12px;
    color: var(--gold);
    font-size: 16px;
}

.date-filter-section {
    background: rgba(23, 162, 184, 0.1);
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid rgba(23, 162, 184, 0.2);
}

.date-filter-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 10px;
}

.date-filter-btn {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(23, 162, 184, 0.2);
    color: #fff;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    transition: 0.3s;
}

.date-filter-btn:hover {
    background: rgba(23, 162, 184, 0.15);
}

.date-filter-btn.active {
    background: rgba(23, 162, 184, 0.25);
    border-color: var(--info);
    color: var(--info);
}

.date-range-display {
    color: var(--info);
    font-size: 14px;
    padding: 10px;
    background: rgba(23, 162, 184, 0.1);
    border-radius: 5px;
    text-align: center;
    margin-top: 10px;
    border: 1px solid rgba(23, 162, 184, 0.15);
}

.order-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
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
}

.summary-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.summary-value {
    font-size: 24px;
    font-weight: bold;
    color: var(--gold);
    margin: 8px 0;
}

.summary-label {
    font-size: 12px;
    color: #bbb;
    text-transform: uppercase;
}

.menu-section {
    margin-top: 15px;
    background: rgba(212, 175, 55, 0.1);
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid var(--gold);
}

.stock-warning {
    color: var(--danger);
    font-size: 12px;
    margin-top: 5px;
    display: block;
}

.unavailable-row {
    opacity: 0.7;
    pointer-events: none;
}

.out-of-stock { color: var(--danger); font-weight: bold; }
.low-stock { color: var(--warning); font-weight: bold; }
.in-stock { color: var(--success); font-weight: bold; }
</style>
</head>
<body>
<?php include '../Project/sidebar.php'; ?>

<div class="main-content">
    <h1>🛒 Place Order 
        <button class="sync-btn" onclick="refreshMenuData()" title="Refresh stock data">🔄 Sync Stock</button>
    </h1>

    <!-- Order Summary -->
    <div class="order-summary">
        <div class="summary-card">
            <div class="summary-label">Today's Orders</div>
            <div class="summary-value" id="todayOrders">0</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Total Revenue</div>
            <div class="summary-value" id="totalRevenue">₱0</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Pending Orders</div>
            <div class="summary-value" id="pendingOrders">0</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Completed</div>
            <div class="summary-value" id="completedOrders">0</div>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="card date-filter-section">
        <h3>📅 Filter Orders</h3>
        <div class="date-filter-buttons">
            <button class="date-filter-btn active" onclick="setDateFilter('all')">All Orders</button>
            <button class="date-filter-btn" onclick="setDateFilter('today')">Today</button>
            <button class="date-filter-btn" onclick="setDateFilter('yesterday')">Yesterday</button>
            <button class="date-filter-btn" onclick="setDateFilter('this_week')">This Week</button>
            <button class="date-filter-btn" onclick="setDateFilter('this_month')">This Month</button>
        </div>
        <div class="date-range-display" id="dateRangeDisplay">
            Showing: All Orders
        </div>
    </div>

    <div class="card">
        <form id="orderForm">
            <input type="hidden" id="order_id">
            <div class="form-grid">
                <div>
                    <label style="color: var(--gold); font-size: 14px; margin-bottom: 5px; display: block;">Order Date</label>
                    <input type="date" id="order_date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div>
                    <label style="color: var(--gold); font-size: 14px; margin-bottom: 5px; display: block;">Payment Status</label>
                    <select id="payment_status" required>
                        <option value="pending">🟡 Pending</option>
                        <option value="completed">🟢 Completed</option>
                        <option value="canceled">🔴 Canceled</option>
                    </select>
                </div>
                <div>
                    <label style="color: var(--gold); font-size: 14px; margin-bottom: 5px; display: block;">Payment Method</label>
                    <select id="payment_method">
                        <option value="cash">💵 Cash</option>
                        <option value="card">💳 Card</option>
                        <option value="online">📱 Online</option>
                        <option value="other">🔗 Other</option>
                    </select>
                </div>
                <div>
                    <button class="btn-gold" type="submit" style="margin-top: 22px;">✅ CREATE ORDER</button>
                </div>
            </div>

            <div class="menu-section">
                <h3>📋 Menu Items</h3>
                <div class="item-header">
                    <div>Menu Item</div>
                    <div>Availability</div>
                    <div>Stock Left</div>
                    <div>Quantity</div>
                    <div>Action</div>
                </div>
                
                <div id="itemsContainer">
                    <div class="item-row">
                        <select class="menu-select" onchange="updateAvailability(this)">
                            <option value="">Select Menu Item</option>
                        </select>
                        <span class="availability-display">-</span>
                        <span class="stock-display">-</span>
                        <input type="number" class="order-qty" min="1" value="1" oninput="validateQty(this)">
                        <button type="button" class="btn-danger" onclick="removeItem(this)">❌ Remove</button>
                    </div>
                </div>
                
                <button type="button" class="btn-gold" onclick="addItem()" style="margin-top:10px; padding:8px 16px;">➕ Add Item</button>
                
                <div class="total-display">
                    💰 Total Order Amount: <span id="totalAmount">₱0.00</span>
                </div>
            </div>

            <!-- Change Calculator -->
            <div class="change-calculator">
                <h3>💵 Payment & Change Calculator</h3>
                <div class="calculator-grid">
                    <div>
                        <label class="calculator-label">Total Amount:</label>
                        <input type="text" id="displayTotal" readonly class="amount-input" value="₱0.00">
                    </div>
                    <div>
                        <label class="calculator-label">Amount Paid (₱):</label>
                        <input type="number" id="amountPaid" min="0" step="0.01" placeholder="0.00" 
                               oninput="calculateChange()" class="amount-input">
                    </div>
                    <div>
                        <label class="calculator-label">Change:</label>
                        <input type="text" id="changeAmount" readonly class="amount-input change-display" value="₱0.00">
                    </div>
                </div>
                
                <div class="quick-payment-buttons">
                    <button type="button" class="btn-info" onclick="addToPayment(100)">+₱100</button>
                    <button type="button" class="btn-info" onclick="addToPayment(500)">+₱500</button>
                    <button type="button" class="btn-info" onclick="addToPayment(1000)">+₱1000</button>
                    <button type="button" class="btn-info" onclick="addToPayment(50)">+₱50</button>
                    <button type="button" class="btn-warning" onclick="clearPayment()">Clear</button>
                    <button type="button" class="btn-success" onclick="setExactPayment()">Exact Amount</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Order History -->
    <div class="card table-container">
        <h3>📊 Order History</h3>
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchOrders" placeholder="Search orders by ID, date, or payment method..." onkeyup="filterOrders()">
        </div>
        <table class="table" id="ordersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total (₱)</th>
                    <th>Paid (₱)</th>
                    <th>Change (₱)</th>
                    <th>Status</th>
                    <th>Method</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Receipt Modal -->
<div id="receiptModal" class="receipt-modal" aria-hidden="true">
    <div class="receipt-modal-content">
        <div class="receipt-header">
            <h2 style="margin: 0;">🧾 Order Receipt</h2>
            <button class="btn-danger" onclick="closeReceiptModal()" title="Close">✖ Close</button>
        </div>
        <div class="receipt-body">
            <div id="receiptContent">
                <!-- Receipt will be dynamically inserted here -->
            </div>
        </div>
        <div class="receipt-footer">
            <button id="downloadPdfBtn" class="btn-gold">📄 Download as PDF</button>
            <button class="btn-info" onclick="printReceipt()">🖨️ Print Receipt</button>
        </div>
    </div>
</div>

<script>
// Global variables
let menuItems = [];
let allOrders = [];
let currentDateFilter = 'all';
let currentOrderForReceipt = null;

// Load menu items
function loadMenu() {
    fetch('../api/menu_crud.php', {
        method: 'POST', 
        body: new URLSearchParams({action: 'read'})
    })
    .then(r => {
        if (!r.ok) {
            console.error('Server returned status:', r.status);
            return r.text().then(text => {
                console.error('Response text:', text);
                throw new Error(`Server returned ${r.status}${text ? ': ' + text : ''}`);
            });
        }
        return r.text().then(text => {
            console.log('Menu raw response:', text);
            if (!text || text.trim() === '') {
                throw new Error('Empty response from server');
            }
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('JSON parse error in loadMenu:', e);
                console.error('Response was:', text);
                throw new Error('Invalid JSON response from server: ' + e.message);
            }
        });
    })
    .then(data => {
        if (data.error) {
            console.error('Error loading menu:', data.error);
            alert('Error loading menu: ' + data.error);
            return;
        }
        menuItems = data;
        updateMenuDropdowns();
        loadOrders();
    })
    .catch(error => {
        console.error('Error loading menu:', error);
        alert('Error loading menu data');
    });
}

function refreshMenuData() {
    loadMenu();
}

// Date Filter Functions
function setDateFilter(filterType) {
    document.querySelectorAll('.date-filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    
    currentDateFilter = filterType;
    applyDateFilter();
}

function applyDateFilter() {
    const today = new Date();
    let filteredOrders = [...allOrders];
    let displayText = '';

    switch(currentDateFilter) {
        case 'today':
            filteredOrders = allOrders.filter(order => order.order_date === today.toISOString().split('T')[0]);
            displayText = 'Today';
            break;
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(today.getDate() - 1);
            filteredOrders = allOrders.filter(order => order.order_date === yesterday.toISOString().split('T')[0]);
            displayText = 'Yesterday';
            break;
        case 'this_week':
            const startOfWeek = new Date(today);
            startOfWeek.setDate(today.getDate() - today.getDay());
            filteredOrders = allOrders.filter(order => new Date(order.order_date) >= startOfWeek);
            displayText = 'This Week';
            break;
        case 'this_month':
            const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            filteredOrders = allOrders.filter(order => new Date(order.order_date) >= startOfMonth);
            displayText = 'This Month';
            break;
        case 'all':
        default:
            displayText = 'All Orders';
            break;
    }

    document.getElementById('dateRangeDisplay').textContent = 'Showing: ' + displayText;
    displayOrdersTable(filteredOrders);
    updateOrderSummary(filteredOrders);
}

function filterOrders() {
    const searchTerm = document.getElementById('searchOrders').value.toLowerCase();
    const filteredOrders = allOrders.filter(order => 
        order.id.toString().includes(searchTerm) ||
        order.order_date.includes(searchTerm) ||
        order.payment_method.toLowerCase().includes(searchTerm) ||
        order.payment_status.toLowerCase().includes(searchTerm)
    );
    displayOrdersTable(filteredOrders);
}

function updateOrderSummary(orders = allOrders) {
    const today = new Date().toISOString().split('T')[0];
    const todayOrders = orders.filter(order => order.order_date === today).length;
    const pendingOrders = orders.filter(order => order.payment_status === 'pending').length;
    const completedOrders = orders.filter(order => order.payment_status === 'completed').length;
    
    const totalRevenue = orders
        .filter(order => order.payment_status === 'completed')
        .reduce((sum, order) => sum + parseFloat(order.total || 0), 0);

    document.getElementById('todayOrders').textContent = todayOrders;
    document.getElementById('pendingOrders').textContent = pendingOrders;
    document.getElementById('completedOrders').textContent = completedOrders;
    document.getElementById('totalRevenue').textContent = '₱' + totalRevenue.toFixed(0);
}

// Menu functions
function updateMenuDropdowns() {
    const selects = document.querySelectorAll('.menu-select');
    
    selects.forEach(select => {
        const currentValue = select.value;
        select.innerHTML = '<option value="">Select Menu Item</option>';
        
        menuItems.forEach(item => {
            const stockLeft = parseInt(item.current_stock) || 0;
            const isTodaySchedule = checkTodaySchedule(item.schedule_days);
            const canOrder = isTodaySchedule && stockLeft > 0;
            
            let statusText = '';
            let statusClass = '';
            
            if (!isTodaySchedule) {
                statusText = ' (Not Today)';
                statusClass = 'status-not-today';
            } else if (stockLeft <= 0) {
                statusText = ' (Out of Stock)';
                statusClass = 'status-unavailable';
            } else if (stockLeft <= 5) {
                statusText = ` (Low Stock: ${stockLeft})`;
                statusClass = 'status-unavailable';
            } else {
                statusText = ' (Available)';
                statusClass = 'status-available';
            }
            
            select.innerHTML += `
                <option value="${item.id}" 
                        data-price="${item.price}" 
                        data-stock="${stockLeft}"
                        data-schedule-days='${item.schedule_days}'
                        data-unit="${item.production_unit}"
                        ${!canOrder ? 'disabled' : ''}
                        class="${statusClass}">
                    ${item.menu_name} - ₱${parseFloat(item.price).toFixed(2)}${statusText}
                </option>
            `;
        });
        
        if (currentValue) select.value = currentValue;
        updateAvailability(select);
    });
}

function checkTodaySchedule(scheduleDays) {
    try {
        const schedules = JSON.parse(scheduleDays);
        const dayMap = {
            'monday': 'Mon', 'tuesday': 'Tue', 'wednesday': 'Wed', 'thursday': 'Thu',
            'friday': 'Fri', 'saturday': 'Sat', 'sunday': 'Sun'
        };
        
        const currentDay = new Date().getDay();
        const dayNames = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        const todayName = dayNames[currentDay];
        
        return schedules.includes(todayName);
    } catch (e) {
        return false;
    }
}

function updateAvailability(element) {
    const row = element.closest('.item-row');
    const availSpan = row.querySelector('.availability-display');
    const stockSpan = row.querySelector('.stock-display');
    const qtyInput = row.querySelector('.order-qty');
    
    // Remove existing warnings
    row.querySelectorAll('.stock-warning').forEach(warning => warning.remove());
    
    if (element.value) {
        const selectedOption = element.options[element.selectedIndex];
        const stock = parseInt(selectedOption.dataset.stock);
        const price = parseFloat(selectedOption.dataset.price);
        const scheduleDays = selectedOption.dataset.scheduleDays;
        const unit = selectedOption.dataset.unit || 'units';
        const isTodaySchedule = checkTodaySchedule(scheduleDays);
        
        if (!isTodaySchedule) {
            availSpan.innerHTML = '<span class="status-not-today">Not Scheduled Today</span>';
            stockSpan.innerHTML = '<span class="out-of-stock">-</span>';
            row.classList.add('unavailable-row');
            row.insertAdjacentHTML('beforeend', '<span class="stock-warning">Item not available today</span>');
        } else if (stock <= 0) {
            availSpan.innerHTML = '<span class="status-unavailable">Out of Stock</span>';
            stockSpan.innerHTML = '<span class="out-of-stock">0</span>';
            row.classList.add('unavailable-row');
            row.insertAdjacentHTML('beforeend', '<span class="stock-warning">Item out of stock</span>');
        } else if (stock <= 5) {
            availSpan.innerHTML = '<span class="status-unavailable">Low Stock</span>';
            stockSpan.innerHTML = `<span class="low-stock">${stock} ${unit}</span>`;
            row.classList.remove('unavailable-row');
            row.insertAdjacentHTML('beforeend', `<span class="stock-warning">Only ${stock} ${unit} left in stock</span>`);
        } else {
            availSpan.innerHTML = '<span class="status-available">Available</span>';
            stockSpan.innerHTML = `<span class="in-stock">${stock} ${unit}</span>`;
            row.classList.remove('unavailable-row');
        }
        
        qtyInput.max = stock;
        validateQty(qtyInput);
    } else {
        availSpan.textContent = '-';
        stockSpan.textContent = '-';
        qtyInput.max = '';
        row.classList.remove('unavailable-row');
    }
    calculateTotal();
}

function validateQty(input) {
    const row = input.closest('.item-row');
    const select = row.querySelector('.menu-select');
    
    // Remove existing warnings
    row.querySelectorAll('.stock-warning').forEach(warning => {
        if (warning.textContent.includes('Cannot exceed')) warning.remove();
    });
    
    if (select.value) {
        const stock = parseInt(select.options[select.selectedIndex].dataset.stock);
        const scheduleDays = select.options[select.selectedIndex].dataset.scheduleDays;
        const isTodaySchedule = checkTodaySchedule(scheduleDays);
        
        let qty = parseInt(input.value) || 0;
        
        if (!isTodaySchedule) {
            input.value = 0;
            row.insertAdjacentHTML('beforeend', '<span class="stock-warning">Item not available today</span>');
        } else if (qty > stock) {
            input.value = stock;
            row.insertAdjacentHTML('beforeend', '<span class="stock-warning">Cannot exceed available stock</span>');
        } else if (qty < 1) {
            input.value = 1;
        }
    }
    calculateTotal();
}

function addItem() {
    const container = document.getElementById('itemsContainer');
    const newRow = document.createElement('div');
    newRow.className = 'item-row';
    newRow.innerHTML = `
        <select class="menu-select" onchange="updateAvailability(this)">
            <option value="">Select Menu Item</option>
        </select>
        <span class="availability-display">-</span>
        <span class="stock-display">-</span>
        <input type="number" class="order-qty" min="1" value="1" oninput="validateQty(this)">
        <button type="button" class="btn-danger" onclick="removeItem(this)">❌ Remove</button>
    `;
    container.appendChild(newRow);
    updateMenuDropdowns();
}

function removeItem(button) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length > 1) {
        button.closest('.item-row').remove();
        calculateTotal();
    } else {
        alert('Order must have at least one item');
    }
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('.menu-select');
        const qty = parseInt(row.querySelector('.order-qty').value) || 0;
        if (select.value && !row.classList.contains('unavailable-row')) {
            const price = parseFloat(select.options[select.selectedIndex].dataset.price);
            total += price * qty;
        }
    });
    document.getElementById('totalAmount').textContent = `₱${total.toFixed(2)}`;
    calculateChange();
}

// Payment Calculator Functions
function calculateChange() {
    const total = parseFloat(document.getElementById('totalAmount').textContent.replace('₱', '')) || 0;
    const paid = parseFloat(document.getElementById('amountPaid').value) || 0;
    
    document.getElementById('displayTotal').value = `₱${total.toFixed(2)}`;
    
    let change = paid - total;
    const changeInput = document.getElementById('changeAmount');
    
    if (paid > 0) {
        if (change >= 0) {
            changeInput.value = `₱${change.toFixed(2)}`;
            changeInput.className = 'amount-input change-display change-positive';
        } else {
            changeInput.value = `-₱${Math.abs(change).toFixed(2)}`;
            changeInput.className = 'amount-input change-display change-negative';
        }
    } else {
        changeInput.value = '₱0.00';
        changeInput.className = 'amount-input change-display';
    }
}

function addToPayment(amount) {
    const currentPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
    const newAmount = currentPaid + amount;
    document.getElementById('amountPaid').value = newAmount.toFixed(2);
    calculateChange();
}

function setExactPayment() {
    const total = parseFloat(document.getElementById('totalAmount').textContent.replace('₱', '')) || 0;
    document.getElementById('amountPaid').value = total.toFixed(2);
    calculateChange();
}

function clearPayment() {
    document.getElementById('amountPaid').value = '';
    document.getElementById('changeAmount').value = '₱0.00';
    document.getElementById('changeAmount').className = 'amount-input change-display';
}

// Order Management
function loadOrders() {
    fetch('../api/Orders_crud.php', {
        method: 'POST', 
        body: new URLSearchParams({action: 'read'})
    })
    .then(r => {
        if (!r.ok) {
            console.error('Server returned status:', r.status);
            return r.text().then(text => {
                console.error('Response text:', text);
                throw new Error(`Server returned ${r.status}${text ? ': ' + text : ''}`);
            });
        }
        return r.text().then(text => {
            console.log('Orders raw response:', text);
            if (!text || text.trim() === '') {
                throw new Error('Empty response from server');
            }
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('JSON parse error in loadOrders:', e);
                console.error('Response was:', text);
                throw new Error('Invalid JSON response from server: ' + e.message);
            }
        });
    })
    .then(data => {
        if (data.error) {
            console.error('Error loading orders:', data.error);
            return;
        }
        
        allOrders = data;
        applyDateFilter();
        updateOrderSummary();
    })
    .catch(error => {
        console.error('Error loading orders:', error);
    });
}

function displayOrdersTable(orders) {
    const tbody = document.getElementById('ordersTable').querySelector('tbody');
    tbody.innerHTML = '';
    
    if (orders.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" style="text-align:center; padding: 20px;">No orders found for the selected filter</td></tr>';
        return;
    }
    
    orders.forEach(order => {
        let itemsHtml = '';
        try {
            const details = JSON.parse(order.details);
            itemsHtml = details.map(d => `${d.menu_name} x${d.quantity}`).join('<br>');
        } catch(e) { 
            itemsHtml = 'Error parsing items';
        }
        
        const statusClass = `status-${order.payment_status || 'pending'}`;
        const statusText = order.payment_status ? order.payment_status.charAt(0).toUpperCase() + order.payment_status.slice(1) : 'Pending';
        
        const paymentMethod = order.payment_method || 'cash';
        const paymentIcons = {
            'cash': '💵',
            'card': '💳', 
            'online': '📱',
            'other': '🔗'
        };
        
        const totalAmount = parseFloat(order.total) || 0;
        const amountPaid = parseFloat(order.amount_paid) || 0;
        const changeAmount = parseFloat(order.change_amount) || 0;
        const changeClass = changeAmount >= 0 ? 'positive' : 'negative';
        const changeDisplay = changeAmount >= 0 ? `₱${changeAmount.toFixed(2)}` : `-₱${Math.abs(changeAmount).toFixed(2)}`;
        
        tbody.innerHTML += `
            <tr>
                <td><strong>#${order.id}</strong></td>
                <td>${order.order_date}</td>
                <td>${itemsHtml}</td>
                <td><strong>₱${totalAmount.toFixed(2)}</strong></td>
                <td class="amount-paid">₱${amountPaid.toFixed(2)}</td>
                <td class="amount-change ${changeClass}">${changeDisplay}</td>
                <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                <td><span class="payment-method">${paymentIcons[paymentMethod]} ${paymentMethod}</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-success" onclick='updatePaymentStatus(${order.id}, "completed")' title="Mark as Completed">✅</button>
                        <button class="btn-warning" onclick='updatePaymentStatus(${order.id}, "pending")' title="Mark as Pending">🟡</button>
                        <button class="btn-danger" onclick='updatePaymentStatus(${order.id}, "canceled")' title="Mark as Canceled">❌</button>
                        <button class="btn-info" onclick='showReceipt(${order.id})' title="Show Receipt">🧾 View</button>
                        <button class="btn-gold" onclick='downloadReceiptAsPDF(${order.id})' title="Download PDF">📄 PDF</button>
                    </div>
                </td>
            </tr>`;
    });
}

function updatePaymentStatus(orderId, newStatus) {
    if(confirm(`Change order #${orderId} status to ${newStatus.toUpperCase()}?`)) {
        fetch('../api/Orders_crud.php', {
            method: 'POST', 
            body: new URLSearchParams({
                action: 'update_payment_status',
                id: orderId,
                payment_status: newStatus
            })
        })
        .then(r => {
            if (!r.ok) {
                console.error('Server returned status:', r.status);
                return r.text().then(text => {
                    console.error('Response text:', text);
                    throw new Error(`Server returned ${r.status}${text ? ': ' + text : ''}`);
                });
            }
            return r.text().then(text => {
                console.log('Update payment status response:', text);
                if (!text || text.trim() === '') {
                    throw new Error('Empty response from server');
                }
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('JSON parse error:', e);
                    console.error('Response was:', text);
                    throw new Error('Invalid JSON response from server: ' + e.message);
                }
            });
        })
        .then(result => {
            if(result.ok) {
                alert(`✅ Order #${orderId} status updated to ${newStatus}`);
                loadOrders();
                if (newStatus === 'canceled') {
                    loadMenu();
                }
            } else {
                alert('❌ ' + (result.error || 'Error updating order status'));
            }
        })
        .catch(error => {
            console.error('Error updating order status:', error);
            alert('❌ Error updating order status: ' + error.message);
        });
    }
}

// Receipt Functions
async function showReceipt(orderId) {
    try {
        const order = allOrders.find(o => o.id == orderId);
        if (!order) {
            alert('Order not found');
            return;
        }
        
        currentOrderForReceipt = order;
        
        // Parse order details
        let items = [];
        let itemsHtml = '';
        try {
            items = JSON.parse(order.details);
            itemsHtml = items.map(item => `
                <div class="receipt-item-row">
                    <div>${item.menu_name} x${item.quantity}</div>
                    <div>₱${(item.price * item.quantity).toFixed(2)}</div>
                </div>
            `).join('');
        } catch(e) {
            itemsHtml = '<div class="receipt-item-row"><div>Error loading items</div><div>-</div></div>';
        }
        
        const totalAmount = parseFloat(order.total) || 0;
        const amountPaid = parseFloat(order.amount_paid) || 0;
        const changeAmount = parseFloat(order.change_amount) || 0;
        const changeClass = changeAmount >= 0 ? 'receipt-change' : 'receipt-warning';
        const changeDisplay = changeAmount >= 0 ? `₱${changeAmount.toFixed(2)}` : `-₱${Math.abs(changeAmount).toFixed(2)}`;
        
        const receiptHtml = `
            <div class="receipt-content">
                <div class="receipt-title">Century Rocks Restaurant</div>
                <div style="text-align: center; margin-bottom: 20px;">
                    <p>Order Receipt</p>
                </div>
                
                <div class="receipt-details">
                    <p><strong>Order ID:</strong> #${order.id}</p>
                    <p><strong>Date:</strong> ${order.order_date}</p>
                    <p><strong>Status:</strong> <span class="status-badge status-${order.payment_status}">${order.payment_status.toUpperCase()}</span></p>
                    <p><strong>Payment Method:</strong> ${order.payment_method.toUpperCase()}</p>
                </div>
                
                <div class="receipt-items">
                    <h4 style="border-bottom: 1px solid #333; padding-bottom: 5px;">Order Items</h4>
                    ${itemsHtml}
                </div>
                
                <div class="receipt-total">
                    <div class="receipt-item-row">
                        <div><strong>Total Amount:</strong></div>
                        <div><strong>₱${totalAmount.toFixed(2)}</strong></div>
                    </div>
                    <div class="receipt-item-row">
                        <div>Amount Paid:</div>
                        <div class="receipt-amount">₱${amountPaid.toFixed(2)}</div>
                    </div>
                    <div class="receipt-item-row">
                        <div>Change:</div>
                        <div class="${changeClass}">${changeDisplay}</div>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px dashed #ddd;">
                    <p>Thank you for your order!</p>
                    <p><small>For inquiries, contact us at: contact@centuryrocks.com</small></p>
                </div>
            </div>
        `;
        
        document.getElementById('receiptContent').innerHTML = receiptHtml;
        document.getElementById('receiptModal').style.display = 'flex';
        
        // Set up PDF download button
        document.getElementById('downloadPdfBtn').onclick = () => downloadReceiptAsPDF(orderId);
        
    } catch (error) {
        console.error('Error showing receipt:', error);
        alert('Error displaying receipt: ' + error.message);
    }
}

function downloadReceiptAsPDF(orderId) {
    const order = allOrders.find(o => o.id == orderId);
    if (!order) {
        alert('Order not found');
        return;
    }
    
    try {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // Parse order details
        let items = [];
        try {
            items = JSON.parse(order.details);
        } catch(e) {
            items = [];
        }
        
        const totalAmount = parseFloat(order.total) || 0;
        const amountPaid = parseFloat(order.amount_paid) || 0;
        const changeAmount = parseFloat(order.change_amount) || 0;
        
        // Add header
        doc.setFontSize(20);
        doc.setTextColor(212, 175, 55); // Gold color
        doc.text("Century Rocks Restaurant", 105, 20, { align: 'center' });
        
        doc.setFontSize(12);
        doc.setTextColor(0, 0, 0);
        doc.text("Order Receipt", 105, 30, { align: 'center' });
        
        // Add order details
        doc.setFontSize(10);
        doc.text(`Order ID: #${order.id}`, 20, 45);
        doc.text(`Date: ${order.order_date}`, 20, 52);
        doc.text(`Status: ${order.payment_status.toUpperCase()}`, 20, 59);
        doc.text(`Payment Method: ${order.payment_method.toUpperCase()}`, 20, 66);
        
        // Add items table
        doc.setFontSize(12);
        doc.text("Order Items", 20, 80);
        
        doc.autoTable({
            startY: 85,
            head: [['Item', 'Qty', 'Price', 'Total']],
            body: items.map(item => [
                item.menu_name,
                item.quantity,
                `₱${parseFloat(item.price).toFixed(2)}`,
                `₱${(item.price * item.quantity).toFixed(2)}`
            ]),
            theme: 'striped',
            headStyles: { fillColor: [212, 175, 55] },
            margin: { left: 20, right: 20 }
        });
        
        // Add totals
        const finalY = doc.lastAutoTable.finalY + 10;
        doc.setFontSize(11);
        doc.text(`Total Amount: ₱${totalAmount.toFixed(2)}`, 140, finalY, { align: 'right' });
        doc.text(`Amount Paid: ₱${amountPaid.toFixed(2)}`, 140, finalY + 7, { align: 'right' });
        doc.text(`Change: ${changeAmount >= 0 ? '₱' + changeAmount.toFixed(2) : '-₱' + Math.abs(changeAmount).toFixed(2)}`, 
                 140, finalY + 14, { align: 'right' });
        
        // Add footer
        doc.setFontSize(10);
        doc.text("Thank you for your order!", 105, finalY + 30, { align: 'center' });
        doc.text("For inquiries, contact: contact@centuryrocks.com", 105, finalY + 37, { align: 'center' });
        
        // Save the PDF
        doc.save(`receipt_order_${orderId}.pdf`);
        
    } catch (error) {
        console.error('Error generating PDF:', error);
        alert('Error generating PDF receipt. Please try again.');
    }
}

function printReceipt() {
    const receiptContent = document.getElementById('receiptContent').innerHTML;
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Order Receipt</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .receipt-title { text-align: center; font-size: 24px; font-weight: bold; margin-bottom: 20px; }
                .receipt-item-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
                .receipt-total { margin-top: 20px; padding-top: 10px; border-top: 2px solid #000; }
                @media print {
                    body { margin: 0; padding: 10px; }
                    button { display: none; }
                }
            </style>
        </head>
        <body>
            ${receiptContent}
            <script>
                window.onload = function() { window.print(); window.close(); }
            <\/script>
        </body>
        </html>
    `);
    printWindow.document.close();
}

function closeReceiptModal() {
    document.getElementById('receiptModal').style.display = 'none';
    currentOrderForReceipt = null;
}

// Form submission
document.getElementById('orderForm').addEventListener('submit', e => {
    e.preventDefault();
    const orderDate = document.getElementById('order_date').value;
    const paymentStatus = document.getElementById('payment_status').value;
    const paymentMethod = document.getElementById('payment_method').value;
    const amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
    
    const items = [];
    let isValid = true;
    
    document.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('.menu-select');
        const qty = parseInt(row.querySelector('.order-qty').value) || 0;
        
        if (select.value && qty > 0 && !row.classList.contains('unavailable-row')) {
            const menuItem = menuItems.find(m => m.id == select.value);
            if (!menuItem) {
                alert('Selected menu item not found');
                isValid = false;
                return;
            }
            
            const stockLeft = parseInt(menuItem.current_stock) || 0;
            const isTodaySchedule = checkTodaySchedule(menuItem.schedule_days);
            
            if (qty > stockLeft) {
                alert(`❌ Insufficient stock for ${menuItem.menu_name}. Available: ${stockLeft}, Requested: ${qty}`);
                isValid = false;
                return;
            }
            
            if (!isTodaySchedule) {
                alert(`❌ ${menuItem.menu_name} is not available today`);
                isValid = false;
                return;
            }
            
            items.push({
                menu_id: select.value,
                menu_name: menuItem.menu_name,
                quantity: qty,
                price: menuItem.price
            });
        }
    });
    
    if (!isValid || items.length === 0) {
        alert('❌ Please add valid order items');
        return;
    }
    
    const total = items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const change = amountPaid - total;
    
    if (paymentStatus === 'completed' && amountPaid < total) {
        alert('❌ For completed orders, amount paid must be greater than or equal to total amount');
        return;
    }
    
    const formData = new URLSearchParams({
        action: 'create',
        order_date: orderDate,
        details: JSON.stringify(items),
        total: total.toFixed(2),
        amount_paid: amountPaid.toFixed(2),
        change_amount: change.toFixed(2),
        payment_status: paymentStatus,
        payment_method: paymentMethod
    });
    
    fetch('../api/Orders_crud.php', {
        method: 'POST', 
        body: formData
    })
    .then(r => {
        if (!r.ok) {
            console.error('Server returned status:', r.status);
            return r.text().then(text => {
                console.error('Response text:', text);
                throw new Error(`Server returned ${r.status}${text ? ': ' + text : ''}`);
            });
        }
        return r.text().then(text => {
            console.log('Raw response:', text);
            if (!text || text.trim() === '') {
                throw new Error('Empty response from server');
            }
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('JSON parse error:', e);
                console.error('Response was:', text);
                throw new Error('Invalid JSON response from server: ' + e.message);
            }
        });
    })
    .then(res => {
        if(res.ok) {
            alert('✅ Order created successfully! Stock has been deducted.');
            document.getElementById('orderForm').reset();
            document.getElementById('order_date').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('payment_status').value = 'pending';
            document.getElementById('payment_method').value = 'cash';
            document.getElementById('itemsContainer').innerHTML = `
                <div class="item-row">
                    <select class="menu-select" onchange="updateAvailability(this)">
                        <option value="">Select Menu Item</option>
                    </select>
                    <span class="availability-display">-</span>
                    <span class="stock-display">-</span>
                    <input type="number" class="order-qty" min="1" value="1" oninput="validateQty(this)">
                    <button type="button" class="btn-danger" onclick="removeItem(this)">❌ Remove</button>
                </div>
            `;
            clearPayment();
            loadMenu();
            loadOrders();
        } else {
            alert('❌ ' + (res.error || 'Error creating order'));
        }
    })
    .catch(error => {
        alert('❌ Error creating order: ' + error.message);
    });
});

// Auto-refresh every 30 seconds
setInterval(() => {
    loadMenu();
}, 30000);

// Initial load
loadMenu();
</script>
</body>
</html>