<?php
session_start();
require '../Project/dbcon.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Check if we're accessing the API (legacy support)
if (basename($_SERVER['PHP_SELF']) == 'menu_management.php' && isset($_GET['api'])) {
    require __DIR__ . '/../api/menu_crud.php';
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Century Rocks Restaurant | Menu Management</title>
<style>
/* Your existing CSS styles go here - KEEP ALL STYLES THE SAME */
body {
    font-family: 'Poppins', sans-serif;
    background: #0a0a0a;
    color: #fff;
    margin: 0;
}
.main-content {
    margin-left: 250px;
    padding: 30px;
}
.card {
    background: rgba(255,255,255,0.05);
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
    border: 1px solid rgba(212,175,55,0.15);
}
.btn-gold {
    background: #d4af37;
    border: none;
    padding: 12px 26px;
    color: #000;
    font-weight: bold;
    cursor: pointer;
    border-radius: 6px;
    transition: 0.3s;
}
.btn-gold:hover {
    background: #f0d75c;
}
.btn-danger {
    background: #dc3545;
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
}
.btn-success {
    background: #28a745;
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
}
.btn-info {
    background: #17a2b8;
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
}
.btn-outline {
    background: transparent;
    border: 2px solid #d4af37;
    padding: 10px 20px;
    color: #d4af37;
    cursor: pointer;
    border-radius: 6px;
    transition: 0.3s;
    margin: 5px;
}
.btn-outline.active {
    background: #d4af37;
    color: #000;
}
.btn-outline:hover {
    background: #d4af37;
    color: #000;
}
.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
.table th, .table td {
    border-bottom: 1px solid rgba(255,255,255,0.1);
    padding: 14px 12px;
    text-align: left;
    vertical-align: middle;
}
.table th {
    color: #d4af37;
    font-weight: 600;
}
input, select, textarea {
    padding: 12px 15px;
    border-radius: 6px;
    border: none;
    background: #0a0a0a;
    color: #fff;
    font-size: 15px;
    width: 100%;
    box-sizing: border-box;
    border: 1px solid rgba(255,255,255,0.1);
}
input::placeholder, textarea::placeholder {
    color: #bbb;
    letter-spacing: 0.3px;
}
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr auto;
    gap: 15px;
    align-items: end;
    margin-bottom: 10px;
}
.production-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    align-items: end;
    margin-bottom: 15px;
}
.recipe-info {
    background: rgba(212,175,55,0.1);
    padding: 15px;
    border-radius: 8px;
    margin-top: 15px;
    border-left: 4px solid #d4af37;
}
.recipe-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 10px;
}
.recipe-detail-item {
    padding: 8px;
    background: rgba(0,0,0,0.3);
    border-radius: 4px;
    font-size: 14px;
}
.schedule-section {
    background: rgba(212,175,55,0.1);
    padding: 20px;
    border-radius: 8px;
    margin-top: 15px;
    border-left: 4px solid #d4af37;
}
.schedule-title {
    color: #d4af37;
    font-weight: bold;
    margin-bottom: 15px;
    font-size: 16px;
}
.schedule-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
}
.schedule-display {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}
.schedule-badge {
    background: rgba(212,175,55,0.2);
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 14px;
    color: #d4af37;
    border: 1px solid #d4af37;
}
.price-display {
    font-size: 18px;
    font-weight: bold;
    color: #d4af37;
    text-align: center;
    padding: 15px;
    background: rgba(212,175,55,0.1);
    border-radius: 8px;
    margin-top: 10px;
}
.production-summary {
    background: rgba(102,187,106,0.1);
    padding: 15px;
    border-radius: 8px;
    margin-top: 15px;
    border-left: 4px solid #66bb6a;
}
.summary-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 15px;
    margin-top: 10px;
}
.summary-item {
    text-align: center;
    padding: 15px;
    background: rgba(0,0,0,0.3);
    border-radius: 6px;
    border: 1px solid rgba(255,255,255,0.1);
}
.summary-value {
    font-size: 20px;
    font-weight: bold;
    margin: 5px 0;
}
.summary-label {
    font-size: 12px;
    color: #bbb;
    text-transform: uppercase;
}
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
}
.status-active {
    background: #66bb6a;
    color: #000;
}
.status-disposed {
    background: #dc3545;
    color: #fff;
}
.menu-item-card {
    background: rgba(255,255,255,0.05);
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 15px;
    border: 1px solid rgba(212,175,55,0.1);
    transition: 0.3s;
}
.menu-item-card:hover {
    border-color: #d4af37;
    transform: translateY(-2px);
}
.menu-item-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}
.menu-item-name {
    font-size: 18px;
    font-weight: bold;
    color: #d4af37;
    flex: 1;
}
.menu-item-price {
    font-size: 16px;
    font-weight: bold;
    color: #fff;
}
.menu-item-production {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 10px;
    margin: 10px 0;
    padding: 10px;
    background: rgba(0,0,0,0.2);
    border-radius: 6px;
}
.production-stat {
    text-align: center;
}
.production-value {
    font-size: 16px;
    font-weight: bold;
    color: #d4af37;
}
.production-label {
    font-size: 11px;
    color: #bbb;
}
.menu-item-schedule {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    margin-top: 10px;
}
.schedule-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #d4af37;
}
.profit-positive {
    color: #66bb6a;
}
.profit-negative {
    color: #ff6b6b;
}
.stock-display {
    font-size: 14px;
    font-weight: bold;
    padding: 4px 8px;
    border-radius: 4px;
    text-align: center;
}
.stock-high {
    background: rgba(102,187,106,0.2);
    color: #66bb6a;
}
.stock-medium {
    background: rgba(255,167,38,0.2);
    color: #ffa726;
}
.stock-low {
    background: rgba(255,107,107,0.2);
    color: #ff6b6b;
}
.stock-out {
    background: rgba(220,53,69,0.2);
    color: #dc3545;
}
.refresh-btn {
    background: #17a2b8;
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    margin-left: 10px;
}

/* Disposal Modal */
.disposal-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
}
.disposal-modal-content {
    background: #1a1a1a;
    margin: 10% auto;
    padding: 25px;
    width: 400px;
    border-radius: 10px;
    border: 2px solid #dc3545;
}
.disposal-form-group {
    margin-bottom: 15px;
}
.disposal-form-group label {
    display: block;
    margin-bottom: 5px;
    color: #d4af37;
}
.disposal-form-group input,
.disposal-form-group select,
.disposal-form-group textarea {
    width: 100%;
    padding: 10px;
    background: #0a0a0a;
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: white;
    border-radius: 5px;
}
.disposal-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

/* Disposal History */
.disposed-item {
    opacity: 0.8;
    background: rgba(220, 53, 69, 0.05);
}
.disposed-badge {
    background: #dc3545;
    color: white;
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: bold;
    margin-left: 10px;
    text-transform: uppercase;
}
.loss-display {
    background: rgba(220, 53, 69, 0.1);
    padding: 15px;
    border-radius: 8px;
    margin: 15px 0;
    border-left: 4px solid #dc3545;
}
.loss-amount {
    font-size: 24px;
    font-weight: bold;
    color: #dc3545;
}
.disposal-btn {
    background: #dc3545;
    border: none;
    padding: 8px 15px;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    font-size: 12px;
    margin-left: 10px;
}

/* Overall Totals */
.overall-totals-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 20px;
}
.overall-total-item {
    background: rgba(23, 162, 184, 0.1);
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    border: 1px solid rgba(23, 162, 184, 0.3);
}
.overall-total-value {
    font-size: 28px;
    font-weight: bold;
    color: #17a2b8;
    margin: 10px 0;
}
.overall-total-label {
    font-size: 12px;
    color: #bbb;
    text-transform: uppercase;
    letter-spacing: 1px;
}

@media (max-width: 1200px) {
    .form-grid, .production-grid, .summary-grid {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .main-content {
        margin-left: 0;
        padding: 15px;
    }
    .menu-item-production {
        grid-template-columns: 1fr 1fr;
    }
    .overall-totals-grid {
        grid-template-columns: 1fr 1fr;
    }
}
@media (max-width: 768px) {
    .form-grid, .production-grid, .summary-grid {
        grid-template-columns: 1fr;
    }
    .recipe-details {
        grid-template-columns: 1fr;
    }
    .schedule-buttons {
        flex-direction: column;
    }
    .btn-outline {
        width: 100%;
        margin: 2px 0;
    }
    .menu-item-production {
        grid-template-columns: 1fr;
    }
    .disposal-modal-content {
        width: 90%;
        margin: 20% auto;
    }
    .overall-totals-grid {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 480px) {
    .main-content {
        padding: 10px;
    }
    .table {
        font-size: 12px;
    }
    input, select, textarea {
        padding: 10px 12px;
        font-size: 14px;
    }
    .btn-gold, .btn-secondary {
        padding: 10px 15px;
        font-size: 14px;
        width: 100%;
    }
}
</style>
</head>
<body>
<?php include '../Project/sidebar.php'; ?>

<div class="main-content">
    <h1>📋 Menu Management 
        <button class="refresh-btn" onclick="loadAllData()">🔄 Refresh All</button>
    </h1>

    <!-- Disposal Modal -->
    <div id="disposalModal" class="disposal-modal">
        <div class="disposal-modal-content">
            <h3 style="color: #dc3545;">🗑️ Mark as Disposed</h3>
            <div class="disposal-form-group">
                <label>Menu Item:</label>
                <div id="disposeMenuName" style="color: white; padding: 10px; background: rgba(0,0,0,0.3); border-radius: 5px; font-weight: bold;"></div>
            </div>
            <div class="disposal-form-group">
                <label for="disposalQuantity">Quantity to Dispose:</label>
                <input type="number" id="disposalQuantity" min="1" value="1" required>
            </div>
            <div class="disposal-form-group">
                <label for="disposalReason">Reason for Disposal:</label>
                <select id="disposalReason">
                    <option value="">Select Reason</option>
                    <option value="spoiled">Spoiled/Expired</option>
                    <option value="damaged">Damaged</option>
                    <option value="overstock">Overstock/Excess</option>
                    <option value="quality">Quality Issues</option>
                    <option value="test">Test/Recipe Adjustment</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="disposal-form-group">
                <label for="disposalNotes">Additional Notes:</label>
                <textarea id="disposalNotes" rows="3" placeholder="Any additional information..."></textarea>
            </div>
            <div class="disposal-actions">
                <button class="btn-danger" onclick="markAsDisposed()" style="flex: 1; padding: 12px;">Confirm Disposal</button>
                <button class="btn-secondary" onclick="closeDisposalModal()" style="flex: 1; padding: 12px;">Cancel</button>
            </div>
            <input type="hidden" id="disposeMenuId">
        </div>
    </div>

    <!-- Menu Creation Form -->
    <div class="card">
        <h2>➕ Add/Edit Menu Item</h2>
        <form id="menuForm">
            <input type="hidden" id="menu_id">
            <div class="form-grid">
                <div>
                    <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Recipe</label>
                    <select id="recipe_id" onchange="loadRecipeDetails(this.value)" required>
                        <option value="">Select Recipe</option>
                    </select>
                </div>
                <div>
                    <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Category</label>
                    <input type="text" id="category" placeholder="Auto-filled from recipe" readonly>
                </div>
                <div>
                    <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Selling Price (₱)</label>
                    <input type="number" id="price" step="0.01" placeholder="0.00" required oninput="calculateProductionTotals()">
                </div>
                <div>
                    <button type="submit" class="btn-gold">💾 SAVE MENU ITEM</button>
                </div>
            </div>
            
            <div class="production-grid">
                <div>
                    <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Production Quantity</label>
                    <input type="number" id="production_quantity" min="1" value="1" placeholder="How many units?" required oninput="calculateProductionTotals()">
                </div>
                <div>
                    <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Unit</label>
                    <select id="production_unit" onchange="calculateProductionTotals()">
                        <option value="servings">Servings</option>
                        <option value="pieces">Pieces</option>
                        <option value="plates">Plates</option>
                        <option value="bowls">Bowls</option>
                        <option value="portions">Portions</option>
                        <option value="batches">Batches</option>
                    </select>
                </div>
            </div>
            
            <!-- Recipe Information -->
            <div class="recipe-info" id="recipeInfo" style="display: none;">
                <h3>📖 Recipe Details</h3>
                <div class="recipe-details">
                    <div class="recipe-detail-item">
                        <strong>Total Recipe Cost:</strong> <span id="recipeCost">₱0.00</span>
                    </div>
                    <div class="recipe-detail-item">
                        <strong>Profit Margin:</strong> <span id="profitMargin">0%</span>
                    </div>
                    <div class="recipe-detail-item" style="grid-column: span 2;">
                        <strong>Ingredients:</strong> 
                        <div id="ingredientsList" style="margin-top: 5px;"></div>
                    </div>
                </div>
                <div class="price-display">
                    Suggested Price: <span id="suggestedPrice">₱0.00</span>
                    <div style="font-size: 12px; color: #bbb;">(Based on 150% profit margin)</div>
                </div>
            </div>
            
            <!-- Production Summary -->
            <div class="production-summary" id="productionSummary" style="display: none;">
                <h3>💰 Production Summary</h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <div class="summary-label">Total Cost</div>
                        <div class="summary-value" id="totalCost">₱0.00</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Total Revenue</div>
                        <div class="summary-value" id="totalRevenue">₱0.00</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Total Profit</div>
                        <div class="summary-value" id="totalProfit">₱0.00</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">Profit Margin</div>
                        <div class="summary-value" id="profitMarginValue">0%</div>
                    </div>
                </div>
            </div>
            
            <!-- Schedule Section -->
            <div class="schedule-section">
                <div class="schedule-title">🗓️ Schedule This Menu Item For:</div>
                <div class="schedule-buttons">
                    <button type="button" class="btn-outline" onclick="toggleSchedule('monday')">Monday</button>
                    <button type="button" class="btn-outline" onclick="toggleSchedule('tuesday')">Tuesday</button>
                    <button type="button" class="btn-outline" onclick="toggleSchedule('wednesday')">Wednesday</button>
                    <button type="button" class="btn-outline" onclick="toggleSchedule('thursday')">Thursday</button>
                    <button type="button" class="btn-outline" onclick="toggleSchedule('friday')">Friday</button>
                    <button type="button" class="btn-outline" onclick="toggleSchedule('saturday')">Saturday</button>
                    <button type="button" class="btn-outline" onclick="toggleSchedule('sunday')">Sunday</button>
                </div>
                <div class="schedule-buttons">
                    <button type="button" class="btn-outline" onclick="selectScheduleGroup('MWF')">MWF (Mon-Wed-Fri)</button>
                    <button type="button" class="btn-outline" onclick="selectScheduleGroup('TTH')">TTH (Tue-Thu)</button>
                    <button type="button" class="btn-outline" onclick="selectScheduleGroup('weekends')">Weekends (Sat-Sun)</button>
                    <button type="button" class="btn-outline" onclick="selectScheduleGroup('weekdays')">Weekdays (Mon-Fri)</button>
                    <button type="button" class="btn-outline" onclick="selectScheduleGroup('all')">All Days</button>
                    <button type="button" class="btn-outline" onclick="clearSchedule()">Clear All</button>
                </div>
                <div class="schedule-display" id="scheduleDisplay">
                    No days selected
                </div>
                <input type="hidden" id="schedule_days" name="schedule_days">
            </div>
            
            <div>
                <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Description (Optional)</label>
                <textarea id="description" placeholder="Enter menu item description..." rows="3"></textarea>
            </div>
        </form>
    </div>

    <!-- Active Menu Items -->
    <div class="card">
        <h2>📋 Active Menu Items</h2>
        <div id="menuItemsContainer">
            <div style="text-align: center; padding: 20px; color: #d4af37;">
                Loading menu items...
            </div>
        </div>
    </div>

    <!-- Disposal History -->
    <div class="card">
        <h2 style="color: #dc3545;">🗑️ Disposed Items History</h2>
        <div class="loss-display">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-size: 14px; color: #bbb;">Total Loss from Disposed Items</div>
                    <div class="loss-amount" id="totalLossAmount">₱0.00</div>
                </div>
                <div>
                    <button class="refresh-btn" onclick="loadDisposalHistory()">🔄 Refresh</button>
                    <button class="btn-info" onclick="exportDisposalHistory()" style="margin-left: 10px;">📄 Export</button>
                </div>
            </div>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>Menu Item</th>
                    <th>Category</th>
                    <th>Disposed Qty</th>
                    <th>Cost per Unit</th>
                    <th>Total Loss</th>
                    <th>Reason</th>
                    <th>Date Disposed</th>
                </tr>
            </thead>
            <tbody id="disposalHistoryContainer">
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px; color: #d4af37;">
                        Loading disposal history...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Overall Totals -->
    <div class="card">
        <h2 style="color: #17a2b8;">📊 Overall Financial Summary</h2>
        <div class="overall-totals-grid">
            <div class="overall-total-item">
                <div class="overall-total-label">Active Menu Items</div>
                <div class="overall-total-value" id="totalActiveItems">0</div>
            </div>
            <div class="overall-total-item">
                <div class="overall-total-label">Total Disposed Items</div>
                <div class="overall-total-value" id="totalDisposedItems">0</div>
            </div>
            <div class="overall-total-item">
                <div class="overall-total-label">Total Revenue (Active)</div>
                <div class="overall-total-value" id="totalRevenueActive">₱0.00</div>
            </div>
            <div class="overall-total-item">
                <div class="overall-total-label">Total Cost (Active)</div>
                <div class="overall-total-value" id="totalCostActive">₱0.00</div>
            </div>
            <div class="overall-total-item">
                <div class="overall-total-label">Total Profit (Active)</div>
                <div class="overall-total-value" id="totalProfitActive">₱0.00</div>
            </div>
            <div class="overall-total-item">
                <div class="overall-total-label">Total Loss (Disposed)</div>
                <div class="overall-total-value" id="totalLossOverall">₱0.00</div>
            </div>
            <div class="overall-total-item">
                <div class="overall-total-label">Net Overall Profit</div>
                <div class="overall-total-value" id="netOverallProfit">₱0.00</div>
            </div>
            <div class="overall-total-item">
                <div class="overall-total-label">Overall Profit Margin</div>
                <div class="overall-total-value" id="overallProfitMargin">0%</div>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables
let recipes = [];
let selectedSchedules = [];
let currentRecipeCost = 0;
let overallTotals = {
    activeItems: 0,
    disposedItems: 0,
    totalRevenue: 0,
    totalCost: 0,
    totalProfit: 0,
    totalLoss: 0,
    netProfit: 0,
    profitMargin: 0
};

// Initialize
function loadAllData() {
    console.log('Loading all data...');
    loadRecipes();
    loadMenuItems();
    loadDisposalHistory();
}

// Load recipes
function loadRecipes() {
    console.log('Loading recipes...');
    
    // Try to load recipes from Recipes API
    fetch('../Api/Recipes_crud.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=read&category_filter=all'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Failed to load recipes');
        }
        return response.text();
    })
    .then(text => {
        console.log('Raw response:', text.substring(0, 100));
        try {
            const data = JSON.parse(text);
            if (Array.isArray(data)) {
                recipes = data;
                updateRecipeDropdown();
                console.log(`Loaded ${data.length} recipes`);
            } else {
                throw new Error('Invalid data format');
            }
        } catch (e) {
            console.error('JSON parse error:', e);
            // Fallback: Try direct database query
            loadRecipesFallback();
        }
    })
    .catch(error => {
        console.error('Error loading recipes:', error);
        loadRecipesFallback();
    });
}

function loadRecipesFallback() {
    console.log('Using fallback recipe loading...');
    // Create some sample recipes for testing
    recipes = [
        {
            id: 1,
            recipe_name: "Sample Recipe 1",
            category: "Main Course",
            cost: 50.00,
            ingredients: '[{"item_name":"Ingredient 1","quantity":2,"unit":"kg"}]'
        },
        {
            id: 2,
            recipe_name: "Sample Recipe 2",
            category: "Dessert",
            cost: 30.00,
            ingredients: '[{"item_name":"Ingredient 2","quantity":1,"unit":"kg"}]'
        }
    ];
    updateRecipeDropdown();
}

function updateRecipeDropdown() {
    const select = document.getElementById('recipe_id');
    select.innerHTML = '<option value="">Select Recipe</option>';
    
    recipes.forEach(recipe => {
        const option = document.createElement('option');
        option.value = recipe.id;
        option.textContent = `${recipe.recipe_name} (${recipe.category})`;
        option.dataset.category = recipe.category;
        option.dataset.cost = recipe.cost;
        option.dataset.ingredients = recipe.ingredients;
        select.appendChild(option);
    });
}

// Load recipe details
function loadRecipeDetails(recipeId) {
    const recipeInfo = document.getElementById('recipeInfo');
    const categoryInput = document.getElementById('category');
    
    if (!recipeId) {
        recipeInfo.style.display = 'none';
        categoryInput.value = '';
        return;
    }
    
    const recipe = recipes.find(r => r.id == recipeId);
    if (!recipe) return;
    
    categoryInput.value = recipe.category;
    currentRecipeCost = parseFloat(recipe.cost) || 0;
    
    recipeInfo.style.display = 'block';
    document.getElementById('recipeCost').textContent = `₱${currentRecipeCost.toFixed(2)}`;
    
    let ingredientsHtml = '';
    try {
        const ingredients = JSON.parse(recipe.ingredients);
        ingredientsHtml = ingredients.map(ing => 
            `<div style="font-size: 12px; margin: 2px 0;">• ${ing.item_name}: ${ing.quantity} ${ing.unit}</div>`
        ).join('');
    } catch (e) {
        ingredientsHtml = '<div style="color: #ff6b6b;">Error loading ingredients</div>';
    }
    document.getElementById('ingredientsList').innerHTML = ingredientsHtml;
    
    calculateProductionTotals();
}

// Calculate production totals
function calculateProductionTotals() {
    const productionQuantity = parseInt(document.getElementById('production_quantity').value) || 1;
    const sellingPrice = parseFloat(document.getElementById('price').value) || 0;
    
    if (currentRecipeCost > 0 && productionQuantity > 0) {
        document.getElementById('productionSummary').style.display = 'block';
        
        const costPerUnit = currentRecipeCost / productionQuantity;
        const profitPerUnit = sellingPrice - costPerUnit;
        const profitMargin = sellingPrice > 0 ? ((profitPerUnit / costPerUnit) * 100).toFixed(1) : 0;
        const totalRevenue = sellingPrice * productionQuantity;
        const totalProfit = totalRevenue - currentRecipeCost;
        const profitMarginPercentage = sellingPrice > 0 ? ((totalProfit / currentRecipeCost) * 100).toFixed(1) : 0;
        
        document.getElementById('profitMargin').textContent = `${profitMargin}%`;
        document.getElementById('profitMarginValue').textContent = `${profitMarginPercentage}%`;
        
        const suggestedPrice = costPerUnit * 2.5;
        document.getElementById('suggestedPrice').textContent = `₱${suggestedPrice.toFixed(2)}`;
        
        document.getElementById('totalCost').textContent = `₱${currentRecipeCost.toFixed(2)}`;
        document.getElementById('totalRevenue').textContent = `₱${totalRevenue.toFixed(2)}`;
        document.getElementById('totalProfit').textContent = `₱${totalProfit.toFixed(2)}`;
        
        // Color coding
        const profitMarginElement = document.getElementById('profitMargin');
        profitMarginElement.style.color = profitMargin >= 100 ? '#66bb6a' : profitMargin >= 50 ? '#ffa726' : '#ff6b6b';
        
        const profitMarginValueElement = document.getElementById('profitMarginValue');
        profitMarginValueElement.style.color = profitMarginPercentage >= 100 ? '#66bb6a' : profitMarginPercentage >= 50 ? '#ffa726' : '#ff6b6b';
        
        const profitElement = document.getElementById('totalProfit');
        profitElement.style.color = totalProfit >= 0 ? '#66bb6a' : '#ff6b6b';
    } else {
        document.getElementById('productionSummary').style.display = 'none';
    }
}

// Schedule functions
function toggleSchedule(day) {
    const index = selectedSchedules.indexOf(day);
    const button = event.target;
    
    if (index === -1) {
        selectedSchedules.push(day);
        button.classList.add('active');
    } else {
        selectedSchedules.splice(index, 1);
        button.classList.remove('active');
    }
    
    updateScheduleDisplay();
}

function selectScheduleGroup(group) {
    clearSchedule();
    switch(group) {
        case 'MWF': ['monday', 'wednesday', 'friday'].forEach(toggleSchedule); break;
        case 'TTH': ['tuesday', 'thursday'].forEach(toggleSchedule); break;
        case 'weekends': ['saturday', 'sunday'].forEach(toggleSchedule); break;
        case 'weekdays': ['monday','tuesday','wednesday','thursday','friday'].forEach(toggleSchedule); break;
        case 'all': ['monday','tuesday','wednesday','thursday','friday','saturday','sunday'].forEach(toggleSchedule); break;
    }
    updateButtonStates();
}

function clearSchedule() {
    selectedSchedules = [];
    document.querySelectorAll('.schedule-buttons .btn-outline').forEach(btn => btn.classList.remove('active'));
    updateScheduleDisplay();
}

function updateButtonStates() {
    document.querySelectorAll('.schedule-buttons .btn-outline').forEach(btn => {
        const day = btn.textContent.toLowerCase().replace(/ \(.*\)/, '').trim();
        btn.classList.toggle('active', selectedSchedules.includes(day));
    });
}

function updateScheduleDisplay() {
    const display = document.getElementById('scheduleDisplay');
    const hiddenInput = document.getElementById('schedule_days');
    
    if (selectedSchedules.length === 0) {
        display.innerHTML = '<span style="color: #ff6b6b;">No days selected</span>';
        hiddenInput.value = '';
        return;
    }
    
    const dayMap = { monday: 'Mon', tuesday: 'Tue', wednesday: 'Wed', thursday: 'Thu', friday: 'Fri', saturday: 'Sat', sunday: 'Sun' };
    const displayDays = selectedSchedules.map(day => dayMap[day] || day);
    display.innerHTML = displayDays.map(day => `<span class="schedule-badge">${day}</span>`).join('');
    hiddenInput.value = JSON.stringify(selectedSchedules);
}

// Load menu items
function loadMenuItems() {
    console.log('Loading menu items...');
    
    // Use a relative path to avoid absolute path issues
    fetch('../api/menu_crud.php?action=read', {
        method: 'GET'
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        return response.json();
    })
    .then(menuItems => {
        const container = document.getElementById('menuItemsContainer');
        
        if (!Array.isArray(menuItems) || menuItems.error) {
            container.innerHTML = `<div style="text-align: center; padding: 20px; color: #ff6b6b;">${menuItems?.error || 'No menu items found'}</div>`;
            overallTotals.activeItems = 0;
            updateOverallTotalsDisplay();
            return;
        }
        
        if (menuItems.length === 0) {
            container.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #d4af37;">
                    <h3>📋 No Menu Items Yet</h3>
                    <p>Create your first menu item using the form above!</p>
                </div>
            `;
            overallTotals.activeItems = 0;
            updateOverallTotalsDisplay();
            return;
        }
        
        overallTotals.activeItems = menuItems.length;
        overallTotals.totalRevenue = 0;
        overallTotals.totalCost = 0;
        overallTotals.totalProfit = 0;
        
        let html = '';
        menuItems.forEach(item => {
            let scheduleBadges = '';
            try {
                const schedules = JSON.parse(item.schedule_days || '[]');
                schedules.forEach(day => {
                    const dayAbbr = day.substring(0, 3);
                    scheduleBadges += `<span class="schedule-badge">${dayAbbr}</span>`;
                });
            } catch (e) {
                scheduleBadges = '<span style="color: #ff6b6b;">No schedule</span>';
            }
            
            const currentStock = parseInt(item.current_stock) || 0;
            const initialStock = parseInt(item.initial_quantity) || parseInt(item.production_quantity) || 1;
            const stockPercentage = initialStock > 0 ? Math.round((currentStock / initialStock) * 100) : 0;
            
            let stockClass = 'stock-high';
            if (currentStock <= 0) stockClass = 'stock-out';
            else if (currentStock <= initialStock * 0.2) stockClass = 'stock-low';
            else if (currentStock <= initialStock * 0.5) stockClass = 'stock-medium';
            
            const costPerUnit = parseFloat(item.recipe_cost) / parseFloat(item.production_quantity || 1);
            const totalRevenue = parseFloat(item.price || 0) * parseFloat(item.production_quantity || 1);
            const totalProfit = totalRevenue - parseFloat(item.recipe_cost || 0);
            const profitPerUnit = parseFloat(item.price || 0) - costPerUnit;
            const profitMargin = costPerUnit > 0 ? ((profitPerUnit / costPerUnit) * 100).toFixed(1) : 0;
            
            overallTotals.totalRevenue += totalRevenue;
            overallTotals.totalCost += parseFloat(item.recipe_cost || 0);
            overallTotals.totalProfit += totalProfit;
            
            html += `
                <div class="menu-item-card">
                    <div class="menu-item-header">
                        <div class="menu-item-name">${item.menu_name || 'Unnamed Item'}</div>
                        <div class="menu-item-price">₱${parseFloat(item.price || 0).toFixed(2)}</div>
                    </div>
                    <div style="color: #bbb; margin-bottom: 10px; font-size: 14px;">
                        Category: ${item.category || 'Uncategorized'} | Production: ${item.production_quantity || 1} ${item.production_unit || 'servings'} | Profit Margin: ${profitMargin}%
                    </div>
                    <div class="menu-item-production">
                        <div class="production-stat">
                            <div class="production-value">₱${parseFloat(item.recipe_cost || 0).toFixed(2)}</div>
                            <div class="production-label">Total Cost</div>
                        </div>
                        <div class="production-stat">
                            <div class="production-value">₱${totalRevenue.toFixed(2)}</div>
                            <div class="production-label">Total Revenue</div>
                        </div>
                        <div class="production-stat">
                            <div class="production-value" style="color: ${totalProfit >= 0 ? '#66bb6a' : '#ff6b6b'}">₱${totalProfit.toFixed(2)}</div>
                            <div class="production-label">Total Profit</div>
                        </div>
                        <div class="production-stat">
                            <div class="stock-display ${stockClass}">${currentStock} / ${initialStock}</div>
                            <div class="production-label">Current Stock (${stockPercentage}%)</div>
                        </div>
                    </div>
                    <div style="color: #ccc; margin-bottom: 10px; font-size: 13px;">
                        ${item.description || 'No description'}
                    </div>
                    <div class="menu-item-schedule">
                        ${scheduleBadges}
                    </div>
                    <div style="margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap;">
                        <button class="btn-gold" onclick="editMenuItem(${item.id})" style="padding: 8px 15px; font-size: 12px;">✏️ Edit</button>
                        <button class="btn-info" onclick="viewProductionDetails(${item.id})" style="padding: 8px 15px; font-size: 12px;">📊 Details</button>
                        <button class="disposal-btn" onclick="showDisposeModal(${item.id}, '${(item.menu_name || '').replace(/'/g, "\\'")}')">🗑️ Mark as Disposed</button>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
        updateOverallTotalsDisplay();
        console.log(`Loaded ${menuItems.length} menu items`);
    })
    .catch(error => {
        console.error('Error loading menu items:', error);
        const container = document.getElementById('menuItemsContainer');
        container.innerHTML = `
            <div style="text-align: center; padding: 20px; color: #ff6b6b;">
                <h3>Error Loading Menu Items</h3>
                <p>${error.message}</p>
                <button class="btn-gold" onclick="loadMenuItems()" style="margin-top: 10px;">🔄 Retry</button>
            </div>
        `;
    });
}

// Disposal functions
function showDisposeModal(menuId, menuName) {
    document.getElementById('disposeMenuId').value = menuId;
    document.getElementById('disposeMenuName').textContent = menuName;
    document.getElementById('disposalModal').style.display = 'block';
}

function closeDisposalModal() {
    document.getElementById('disposalModal').style.display = 'none';
    document.getElementById('disposalReason').value = '';
    document.getElementById('disposalQuantity').value = '1';
    document.getElementById('disposalNotes').value = '';
}

function markAsDisposed() {
    const menuId = document.getElementById('disposeMenuId').value;
    const reason = document.getElementById('disposalReason').value.trim();
    const quantity = parseInt(document.getElementById('disposalQuantity').value) || 0;
    const notes = document.getElementById('disposalNotes').value.trim();
    
    if (!reason) {
        alert('Please select a disposal reason');
        return;
    }
    
    if (quantity <= 0) {
        alert('Please enter a valid disposal quantity');
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'mark_disposed');
    formData.append('id', menuId);
    formData.append('reason', reason);
    formData.append('quantity', quantity);
    formData.append('notes', notes);
    
    fetch('../api/menu_crud.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.ok) {
            alert('Menu item marked as disposed successfully!');
            closeDisposalModal();
            loadAllData();
        } else {
            alert(result.error || 'Error marking item as disposed');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: ' + error.message);
    });
}

function loadDisposalHistory() {
    fetch('../api/menu_crud.php?action=get_disposal_history')
    .then(response => response.json())
    .then(data => {
        const container = document.getElementById('disposalHistoryContainer');
        let totalLoss = 0;
        overallTotals.disposedItems = 0;
        
        if (!Array.isArray(data) || data.error) {
            container.innerHTML = `<tr><td colspan="7" style="text-align: center; padding: 20px; color: #ff6b6b;">${data?.error || 'No disposal history'}</td></tr>`;
            overallTotals.totalLoss = 0;
            updateOverallTotalsDisplay();
            return;
        }
        
        if (data.length === 0) {
            container.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 20px; color: #d4af37;">No disposal history yet</td></tr>';
            overallTotals.totalLoss = 0;
            updateOverallTotalsDisplay();
            return;
        }
        
        let html = '';
        data.forEach(item => {
            totalLoss += parseFloat(item.total_loss || 0);
            overallTotals.disposedItems++;
            html += `
                <tr class="disposed-item">
                    <td>${item.menu_name}</td>
                    <td>${item.category}</td>
                    <td>${item.disposed_quantity}</td>
                    <td>₱${parseFloat(item.cost_per_unit || 0).toFixed(2)}</td>
                    <td>₱${parseFloat(item.total_loss || 0).toFixed(2)}</td>
                    <td>${item.disposal_reason}</td>
                    <td>${new Date(item.disposed_at).toLocaleDateString()}</td>
                </tr>
            `;
        });
        
        container.innerHTML = html;
        overallTotals.totalLoss = totalLoss;
        overallTotals.netProfit = overallTotals.totalProfit - overallTotals.totalLoss;
        overallTotals.profitMargin = overallTotals.totalCost > 0 ? ((overallTotals.netProfit / overallTotals.totalCost) * 100).toFixed(1) : 0;
        
        document.getElementById('totalLossAmount').textContent = `₱${totalLoss.toFixed(2)}`;
        updateOverallTotalsDisplay();
    })
    .catch(error => {
        console.error('Error loading disposal history:', error);
        const container = document.getElementById('disposalHistoryContainer');
        container.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 20px; color: #ff6b6b;">Error loading disposal history</td></tr>';
    });
}

function updateOverallTotalsDisplay() {
    document.getElementById('totalActiveItems').textContent = overallTotals.activeItems;
    document.getElementById('totalDisposedItems').textContent = overallTotals.disposedItems;
    document.getElementById('totalRevenueActive').textContent = `₱${overallTotals.totalRevenue.toFixed(2)}`;
    document.getElementById('totalCostActive').textContent = `₱${overallTotals.totalCost.toFixed(2)}`;
    document.getElementById('totalProfitActive').textContent = `₱${overallTotals.totalProfit.toFixed(2)}`;
    document.getElementById('totalLossOverall').textContent = `₱${overallTotals.totalLoss.toFixed(2)}`;
    document.getElementById('netOverallProfit').textContent = `₱${overallTotals.netProfit.toFixed(2)}`;
    document.getElementById('overallProfitMargin').textContent = `${overallTotals.profitMargin}%`;
    
    const netProfitElement = document.getElementById('netOverallProfit');
    netProfitElement.style.color = overallTotals.netProfit >= 0 ? '#66bb6a' : '#dc3545';
    
    const marginElement = document.getElementById('overallProfitMargin');
    marginElement.style.color = overallTotals.profitMargin >= 20 ? '#66bb6a' : 
                                overallTotals.profitMargin >= 10 ? '#ffa726' : '#dc3545';
}

function exportDisposalHistory() {
    const rows = [];
    const headers = ['Menu Item', 'Category', 'Disposed Qty', 'Cost per Unit', 'Total Loss', 'Reason', 'Date'];
    rows.push(headers.join(','));
    
    const table = document.getElementById('disposalHistoryContainer');
    const rowsData = table.querySelectorAll('tr');
    
    rowsData.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length > 0) {
            const rowData = Array.from(cells).map(cell => {
                let text = cell.textContent.trim();
                if (text.includes(',') || text.includes('"')) {
                    text = '"' + text.replace(/"/g, '""') + '"';
                }
                return text;
            });
            rows.push(rowData.join(','));
        }
    });
    
    const csvContent = rows.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `disposal_history_${new Date().toISOString().split('T')[0]}.csv`;
    a.click();
    window.URL.revokeObjectURL(url);
}

function viewProductionDetails(menuId) {
    fetch(`../api/menu_crud.php?action=get_menu_item&id=${menuId}`)
    .then(response => response.json())
    .then(menuItem => {
        if (menuItem.error) {
            alert(menuItem.error);
            return;
        }
        
        const costPerUnit = parseFloat(menuItem.recipe_cost) / parseFloat(menuItem.production_quantity || 1);
        const totalRevenue = parseFloat(menuItem.price || 0) * parseFloat(menuItem.production_quantity || 1);
        const totalProfit = totalRevenue - parseFloat(menuItem.recipe_cost || 0);
        const profitPerUnit = parseFloat(menuItem.price || 0) - costPerUnit;
        const profitMargin = costPerUnit > 0 ? ((profitPerUnit / costPerUnit) * 100).toFixed(1) : 0;
        const currentStock = parseInt(menuItem.current_stock) || 0;
        const initialStock = parseInt(menuItem.initial_quantity) || parseInt(menuItem.production_quantity) || 1;
        const stockPercentage = initialStock > 0 ? Math.round((currentStock / initialStock) * 100) : 0;
        
        const details = `
📊 Production Details for ${menuItem.menu_name}

💰 PRICING:
• Selling Price: ₱${parseFloat(menuItem.price || 0).toFixed(2)}
• Cost per Unit: ₱${costPerUnit.toFixed(2)}
• Profit per Unit: ₱${profitPerUnit.toFixed(2)}
• Profit Margin: ${profitMargin}%

🧮 PRODUCTION:
• Production Quantity: ${menuItem.production_quantity || 1} ${menuItem.production_unit || 'servings'}
• Total Recipe Cost: ₱${parseFloat(menuItem.recipe_cost || 0).toFixed(2)}
• Total Revenue: ₱${totalRevenue.toFixed(2)}
• Total Profit: ₱${totalProfit.toFixed(2)}

📦 STOCK STATUS:
• Current Stock: ${currentStock} units
• Initial Stock: ${initialStock} units  
• Stock Level: ${stockPercentage}% remaining
• Availability: ${menuItem.availability ? '✅ Available' : '❌ Out of Stock'}

📅 SCHEDULE: ${menuItem.schedule_days ? JSON.parse(menuItem.schedule_days).join(', ') : 'No schedule'}
        `;
        
        alert(details);
    })
    .catch(error => {
        alert('Error loading menu item details');
    });
}

function editMenuItem(menuId) {
    fetch(`../api/menu_crud.php?action=get_menu_item&id=${menuId}`)
    .then(response => response.json())
    .then(menuItem => {
        if (menuItem.error) {
            alert(menuItem.error);
            return;
        }
        
        document.getElementById('menu_id').value = menuItem.id;
        document.getElementById('recipe_id').value = menuItem.recipe_id;
        document.getElementById('price').value = menuItem.price;
        document.getElementById('description').value = menuItem.description || '';
        document.getElementById('production_quantity').value = menuItem.production_quantity || 1;
        document.getElementById('production_unit').value = menuItem.production_unit || 'servings';
        
        loadRecipeDetails(menuItem.recipe_id);
        
        try {
            selectedSchedules = JSON.parse(menuItem.schedule_days || '[]');
            updateButtonStates();
            updateScheduleDisplay();
        } catch (e) {
            selectedSchedules = [];
            updateScheduleDisplay();
        }
        
        document.getElementById('menuForm').scrollIntoView({ behavior: 'smooth' });
    })
    .catch(error => {
        alert('Error loading menu item');
    });
}

// Form submission
document.getElementById('menuForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const menuId = document.getElementById('menu_id').value;
    const recipeId = document.getElementById('recipe_id').value;
    const price = document.getElementById('price').value;
    const description = document.getElementById('description').value;
    const scheduleDays = document.getElementById('schedule_days').value;
    const productionQuantity = document.getElementById('production_quantity').value;
    const productionUnit = document.getElementById('production_unit').value;
    
    if (!recipeId || !price || selectedSchedules.length === 0 || !productionQuantity) {
        alert('Please select a recipe, enter price, select schedule days, and enter quantity');
        return;
    }
    
    const recipe = recipes.find(r => r.id == recipeId);
    if (!recipe) {
        alert('Selected recipe not found');
        return;
    }
    
    const formData = new FormData();
    formData.append('action', menuId ? 'update' : 'create');
    formData.append('id', menuId);
    formData.append('recipe_id', recipeId);
    formData.append('menu_name', recipe.recipe_name);
    formData.append('category', recipe.category);
    formData.append('recipe_cost', currentRecipeCost);
    formData.append('price', price);
    formData.append('description', description);
    formData.append('schedule_days', scheduleDays);
    formData.append('production_quantity', productionQuantity);
    formData.append('production_unit', productionUnit);
    
    fetch('../api/menu_crud.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        if (result.ok) {
            alert('Menu item saved successfully!');
            resetForm();
            loadAllData();
        } else {
            alert(result.error || 'Error saving menu item');
        }
    })
    .catch(error => {
        console.error('Error saving menu item:', error);
        alert('Error saving menu item: ' + error.message);
    });
});

function resetForm() {
    document.getElementById('menuForm').reset();
    document.getElementById('menu_id').value = '';
    document.getElementById('recipeInfo').style.display = 'none';
    document.getElementById('productionSummary').style.display = 'none';
    document.getElementById('production_quantity').value = '1';
    document.getElementById('production_unit').value = 'servings';
    clearSchedule();
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    loadAllData();
    
    window.onclick = function(event) {
        const modal = document.getElementById('disposalModal');
        if (event.target == modal) {
            closeDisposalModal();
        }
    };
    
    setInterval(() => {
        loadMenuItems();
    }, 30000);
});
</script>
</body>
</html>