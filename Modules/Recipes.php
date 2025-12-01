<?php
session_start();
require '../Project/dbcon.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$today_date = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Century Rocks Restaurant | Recipe Management</title>
    <style>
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

        .ingredient-section {
            background: rgba(212, 175, 55, 0.1);
            padding: 20px;
            border-radius: 8px;
            margin-top: 15px;
            border-left: 4px solid var(--gold);
        }

        .ingredient-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto;
            gap: 10px;
            margin-bottom: 10px;
            padding: 10px;
            color: var(--gold);
            font-weight: bold;
            background: rgba(212, 175, 55, 0.1);
            border-radius: 6px;
        }

        .ingredient-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr auto;
            gap: 10px;
            align-items: center;
            margin-bottom: 10px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .ingredient-row:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        .stock-info {
            font-size: 12px;
            color: var(--gold);
            margin-top: 5px;
        }

        .stock-warning {
            color: var(--danger);
            font-size: 12px;
            margin-top: 5px;
            font-weight: bold;
        }

        .quantity-input {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 10px;
        }

        .available-stock {
            background: rgba(212, 175, 55, 0.1);
            padding: 8px 12px;
            border-radius: 4px;
            text-align: center;
            font-size: 12px;
            color: var(--gold);
        }

        .out-of-stock {
            background: rgba(255, 107, 107, 0.1);
            color: var(--danger);
        }

        .total-cost, .total-selling-price {
            padding: 15px;
            border-radius: 6px;
            margin-top: 15px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }

        .total-cost {
            background: rgba(212,175,55,0.2);
            color: var(--gold);
        }

        .total-selling-price {
            background: rgba(102, 187, 106, 0.2);
            color: var(--success);
        }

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

        .history-table th {
            background: rgba(212, 175, 55, 0.2);
        }

        .history-table tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.02);
        }

        .ingredient-option {
            padding: 8px 12px;
        }

        .ingredient-available { color: var(--success); }
        .ingredient-low-stock { color: #ff9800; }
        .ingredient-out-of-stock { color: var(--danger); text-decoration: line-through; }
        .ingredient-expired { color: #d32f2f; text-decoration: line-through; font-style: italic; }
        .ingredient-warning { color: var(--warning); }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-available { background: var(--success); color: #000; }
        .status-unavailable { background: var(--danger); color: #000; }

        /* New Styles for Cost Breakdown and Expense Tracking */
        .total-section {
            background: rgba(212, 175, 55, 0.1);
            padding: 20px;
            border-radius: 8px;
            margin-top: 15px;
            border-left: 4px solid var(--gold);
        }

        .cost-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .cost-item.total {
            font-weight: bold;
            font-size: 18px;
            color: var(--gold);
            border-bottom: none;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 2px solid rgba(212, 175, 55, 0.3);
        }

        .expense-tracking-section {
            background: rgba(102, 187, 106, 0.1);
            padding: 20px;
            border-radius: 8px;
            margin-top: 25px;
            border-left: 4px solid var(--success);
        }

        .expense-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .expense-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: transform 0.3s ease;
        }

        .expense-card:hover {
            transform: translateY(-5px);
            border-color: var(--gold);
        }

        .expense-label {
            font-size: 14px;
            color: #bbb;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .expense-amount {
            font-size: 24px;
            font-weight: bold;
            color: var(--success);
        }

        #otherCosts {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: var(--gold);
            text-align: center;
            font-weight: bold;
        }

        #otherCosts:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.2);
        }

        .search-box {
            position: relative;
            margin-bottom: 20px;
        }

        .search-box .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #bbb;
        }

        .search-box input {
            padding-left: 45px;
        }

        @media (max-width: 1200px) {
            .main-content { margin-left: 0; padding: 15px; }
            .ingredient-header, .ingredient-row { grid-template-columns: 1fr 1fr; }
            .filter-grid { grid-template-columns: 1fr; }
            .profit-grid { grid-template-columns: 1fr 1fr; }
            .expense-summary { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 768px) {
            .form-grid, .ingredient-header, .ingredient-row { grid-template-columns: 1fr; }
            .ingredient-header { display: none; }
            .table { display: block; overflow-x: auto; }
            .table th, .table td { padding: 8px 6px; font-size: 14px; }
            .card { padding: 15px; }
            .profit-grid { grid-template-columns: 1fr; }
            .expense-summary { grid-template-columns: 1fr; }
        }

        @media (max-width: 480px) {
            .main-content { padding: 10px; }
            input, select { padding: 10px 12px; font-size: 14px; }
            .btn-gold, .btn-success, .btn-danger { padding: 10px 15px; font-size: 14px; }
        }
    </style>
</head>
<body>
    <?php include '../Project/sidebar.php'; ?>

    <div class="main-content">
        <h1>🍳 Recipe Management</h1>

        <div class="date-display">
            📅 Today's Date: <span id="currentDate"><?php echo date('F j, Y'); ?></span>
        </div>

        <div class="card filter-section">
            <h2>🔍 Recipe Filters</h2>
            <div class="filter-grid">
                <div>
                    <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Food Category</label>
                    <select id="categoryFilter" onchange="loadRecipes()">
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
                    <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Date Filter</label>
                    <select id="dateFilter" onchange="toggleCustomDateRange()">
                        <option value="all">All Dates</option>
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                        <option value="custom">Custom Range</option>
                    </select>
                </div>
                <div id="customDateRange" style="display: none;">
                    <label style="color: #d4af37; font-size: 14px; margin-bottom: 5px; display: block;">Custom Date Range</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <input type="date" id="startDate" onchange="loadRecipes()">
                        <input type="date" id="endDate" onchange="loadRecipes()">
                    </div>
                </div>
                <div>
                    <button class="btn-gold" onclick="resetFilters()">🔄 Reset Filters</button>
                </div>
            </div>
        </div>

        <!-- Expense Tracking Section -->
        <div class="card expense-tracking-section">
            <h2>💰 Expense Tracking</h2>
            <div class="expense-summary">
                <div class="expense-card">
                    <div class="expense-label">Today's Expenses</div>
                    <div class="expense-amount" id="todayExpenses">₱0.00</div>
                </div>
                <div class="expense-card">
                    <div class="expense-label">This Week's Expenses</div>
                    <div class="expense-amount" id="weekExpenses">₱0.00</div>
                </div>
                <div class="expense-card">
                    <div class="expense-label">This Month's Expenses</div>
                    <div class="expense-amount" id="monthExpenses">₱0.00</div>
                </div>
                <div class="expense-card">
                    <div class="expense-label">Custom Range</div>
                    <div class="expense-amount" id="customExpenses">₱0.00</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h2>➕ Add/Edit Recipe</h2>
            <form id="recipeForm">
                <input type="hidden" id="recipe_id">
                <div class="form-grid">
                    <div>
                        <input type="text" id="recipe_name" placeholder="Recipe Name *" required>
                    </div>
                    <div>
                        <select id="category" required>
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
                        <input type="number" id="cost" step="0.01" placeholder="Total Cost (₱)" readonly>
                    </div>
                    <div>
                        <input type="number" id="selling_price" step="0.01" placeholder="Selling Price (₱)" oninput="calculateProfit()">
                    </div>
                    <div>
                        <button type="submit" class="btn-gold">💾 SAVE RECIPE</button>
                    </div>
                </div>

                <div class="ingredient-section">
                    <h3>📋 Ingredients (Auto-deduct from Inventory)</h3>
                    <div class="ingredient-header">
                        <div>Ingredient & Stock</div>
                        <div>Quantity</div>
                        <div>Unit</div>
                        <div>Cost</div>
                        <div>Selling Price</div>
                        <div>Action</div>
                    </div>
                    <div id="ingredientsContainer"></div>
                    <button type="button" class="btn-success" onclick="addIngredient()">+ Add Ingredient</button>
                    
                    <div class="total-cost">
                        Total Recipe Cost: <span id="totalCost">₱0.00</span>
                    </div>
                    <div class="total-selling-price">
                        Total Selling Price: <span id="totalSellingPrice">₱0.00</span>
                    </div>
                    
                    <!-- Cost Breakdown Section -->
                    <div class="total-section">
                        <h4>📊 Cost Breakdown</h4>
                        <div class="cost-item">
                            <span>Ingredient Cost:</span>
                            <span id="ingredientTotalCost">₱0.00</span>
                        </div>
                        <div class="cost-item">
                            <span>Other Costs:</span>
                            <input type="number" id="otherCosts" step="0.01" placeholder="Additional costs (₱)" oninput="calculateOverallTotal()" value="0">
                        </div>
                        <div class="cost-item total">
                            <span>Overall Total Cost:</span>
                            <span id="overallTotalCost">₱0.00</span>
                        </div>
                    </div>
                </div>

                <div class="profit-section" id="profitSection" style="display: none;">
                    <h3>💰 Profit Analysis</h3>
                    <div class="profit-grid">
                        <div class="profit-display">
                            <div class="profit-label">Total Cost</div>
                            <div class="profit-value" id="displayTotalCost">₱0.00</div>
                        </div>
                        <div class="profit-display">
                            <div class="profit-label">Selling Price</div>
                            <div class="profit-value" id="displaySellingPrice">₱0.00</div>
                        </div>
                        <div class="profit-display">
                            <div class="profit-label">Total Profit</div>
                            <div class="profit-value profit-positive" id="displayTotalProfit">₱0.00</div>
                        </div>
                        <div class="profit-display">
                            <div class="profit-label">Profit Margin %</div>
                            <div class="profit-value profit-positive" id="displayProfitMargin">0%</div>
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

        <div class="card">
            <h2>📋 Recipe List</h2>
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchRecipes" placeholder="Search recipes..." onkeyup="filterRecipes()">
            </div>
            <table class="table" id="recipesTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Recipe Name</th>
                        <th>Category</th>
                        <th>Cost</th>
                        <th>Selling Price</th>
                        <th>Profit</th>
                        <th>Margin %</th>
                        <th>Date Created</th>
                        <th>Last Updated</th>
                        <th>Ingredients</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="card">
            <h2>📜 Recipe History</h2>
            <table class="table history-table" id="recipeHistoryTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Recipe Name</th>
                        <th>Category</th>
                        <th>Cost</th>
                        <th>Selling Price</th>
                        <th>Profit</th>
                        <th>Action</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <script>
        let inventoryItems = [];
        let allRecipes = [];
        const conversionRates = {
            'g': 1,
            'kg': 1000,
            'ml': 1,
            'L': 1000,
            'pcs': 1,
            'cup': 240,      // milliliters
            'tbsp': 15,      // milliliters
            'tsp': 5,        // milliliters
            'bottle': 750,   // milliliters (standard wine/soda bottle)
            'pack': 6,       // items per pack (e.g., 6 eggs or cans)
            'dozen': 12      // items
        };

        document.addEventListener('DOMContentLoaded', () => {
            loadInventory();
            loadRecipes();
            updateCurrentDate();
            loadExpenseSummary();
            
            // Add initial ingredient row
            addIngredient();
        });

        function updateCurrentDate() {
            const now = new Date();
            document.getElementById('currentDate').textContent = now.toLocaleDateString('en-US', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
            });
        }

        function toggleCustomDateRange() {
            const dateFilter = document.getElementById('dateFilter').value;
            document.getElementById('customDateRange').style.display = dateFilter === 'custom' ? 'block' : 'none';
            loadRecipes();
            loadExpenseSummary();
        }

        function resetFilters() {
            document.getElementById('categoryFilter').value = 'all';
            document.getElementById('dateFilter').value = 'all';
            document.getElementById('startDate').value = '';
            document.getElementById('endDate').value = '';
            document.getElementById('searchRecipes').value = '';
            document.getElementById('customDateRange').style.display = 'none';
            loadRecipes();
            loadExpenseSummary();
        }

        // New function to calculate overall total including other costs
        function calculateOverallTotal() {
            const ingredientCost = parseFloat(document.getElementById('totalCost').textContent.replace('₱', '')) || 0;
            const otherCosts = parseFloat(document.getElementById('otherCosts').value) || 0;
            const overallTotal = ingredientCost + otherCosts;
            
            document.getElementById('overallTotalCost').textContent = `₱${overallTotal.toFixed(2)}`;
            document.getElementById('ingredientTotalCost').textContent = `₱${ingredientCost.toFixed(2)}`;
            
            // Update the cost field used for saving
            document.getElementById('cost').value = overallTotal.toFixed(2);
            calculateProfit();
        }

        // Load expense summary
        function loadExpenseSummary() {
            const periods = ['today', 'week', 'month', 'custom'];
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            periods.forEach(period => {
                fetch('../Api/Recipes_crud.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'get_expense_summary',
                        period: period,
                        start_date: period === 'custom' ? startDate : '',
                        end_date: period === 'custom' ? endDate : ''
                    })
                })
                .then(response => response.json())
                .then(data => {
                    const expenseElement = document.getElementById(period + 'Expenses');
                    if (expenseElement) {
                        expenseElement.textContent = `₱${parseFloat(data.total_expenses || 0).toFixed(2)}`;
                    }
                })
                .catch(error => console.error('Error loading expense summary:', error));
            });
        }

        function loadInventory() {
            fetch('../Api/Inventory_crud.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ action: 'read', category_filter: 'all' })
            })
            .then(response => response.json())
            .then(data => {
                if (Array.isArray(data)) {
                    inventoryItems = data;
                    updateIngredientDropdowns();
                } else {
                    showError('Invalid inventory data format');
                }
            })
            .catch(error => showError('Error loading inventory: ' + error.message));
        }

        function loadRecipes() {
            const categoryFilter = document.getElementById('categoryFilter').value;
            const dateFilter = document.getElementById('dateFilter').value;
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;

            fetch('../Api/Recipes_crud.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    action: 'read',
                    category_filter: categoryFilter,
                    date_filter: dateFilter,
                    start_date: startDate,
                    end_date: endDate
                })
            })
            .then(response => response.json())
            .then(data => {
                if (Array.isArray(data)) {
                    allRecipes = data;
                    displayRecipesTable(allRecipes);
                    loadRecipeHistory();
                } else {
                    showError('Invalid recipes data format');
                }
            })
            .catch(error => showError('Error loading recipes: ' + error.message));
        }

        function loadRecipeHistory() {
            fetch('../Api/Recipes_crud.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ action: 'history' })
            })
            .then(response => response.json())
            .then(data => {
                if (Array.isArray(data)) {
                    displayRecipeHistory(data);
                } else {
                    showError('Invalid recipe history data format');
                }
            })
            .catch(error => showError('Error loading recipe history: ' + error.message));
        }

        function showError(message) {
            document.querySelector('#recipesTable tbody').innerHTML = `<tr><td colspan="11" style="text-align: center; color: #ff6b6b;">${message}</td></tr>`;
            document.querySelector('#recipeHistoryTable tbody').innerHTML = `<tr><td colspan="9" style="text-align: center; color: #ff6b6b;">${message}</td></tr>`;
        }

        function updateIngredientDropdowns() {
            const selects = document.querySelectorAll('.ingredient-select');
            selects.forEach(select => {
                const currentValue = select.value;
                select.innerHTML = '<option value="">Select Ingredient</option>';
                inventoryItems.forEach(item => {
                    const daysLeft = getDaysUntilExpiry(item.expiry_date);
                    let status = 'available';
                    let statusText = '';
                    if (daysLeft < 0) {
                        status = 'expired';
                        statusText = ' (EXPIRED)';
                    } else if (daysLeft <= 7) {
                        status = 'expiring';
                        statusText = ` (EXPIRING ${daysLeft}d)`;
                    } else if (item.quantity <= 0) {
                        status = 'out_of_stock';
                        statusText = ' (OUT OF STOCK)';
                    } else if (item.quantity <= (item.minimum_stock * 0.2)) {
                        status = 'critical';
                        statusText = ' (CRITICAL)';
                    } else if (item.quantity <= (item.minimum_stock * 0.5)) {
                        status = 'low_stock';
                        statusText = ' (LOW STOCK)';
                    }

                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = `${item.item_name}${statusText} (${item.quantity} ${item.unit})`;
                    option.dataset.cost = item.cost;
                    option.dataset.sellingPrice = item.selling_price || 0;
                    option.dataset.unit = item.unit;
                    option.dataset.stock = item.quantity;
                    option.dataset.status = status;
                    if (status === 'out_of_stock' || status === 'expired') {
                        option.disabled = true;
                    }
                    select.appendChild(option);
                });
                if (currentValue) {
                    select.value = currentValue;
                    updateIngredientDetails(select);
                }
            });
            calculateTotalCost();
        }

        function updateIngredientDetails(select) {
            const row = select.closest('.ingredient-row');
            const stockDisplay = row.querySelector('.available-stock-display');
            const unitDisplay = row.querySelector('.unit-display');
            const unitSelect = row.querySelector('.unit-select');

            if (select.value) {
                const selectedOption = select.options[select.selectedIndex];
                const baseUnit = selectedOption.dataset.unit;
                const currentStock = parseFloat(selectedOption.dataset.stock) || 0;
                stockDisplay.textContent = `${currentStock} ${baseUnit}`;
                unitDisplay.textContent = baseUnit;
                updateUnitOptions(unitSelect, baseUnit);
                const qtyInput = row.querySelector('.ingredient-qty');
                qtyInput.value = '1.00';
                updateIngredientCost(select);
            } else {
                stockDisplay.textContent = '-';
                unitDisplay.textContent = '-';
                updateIngredientCost(select);
            }
        }

        function updateUnitOptions(unitSelect, baseUnit) {
            const currentValue = unitSelect.value;
            unitSelect.innerHTML = '';
            let units = [];
            
            if (baseUnit.match(/^(kg|g)$/i)) {
                units = ['g', 'kg'];
            } else if (baseUnit.match(/^(l|ml|bottle)$/i)) {
                units = ['ml', 'L', 'bottle', 'cup', 'tbsp', 'tsp'];
            } else if (baseUnit.match(/^(pcs|pack|dozen)$/i)) {
                units = ['pcs', 'pack', 'dozen'];
            } else {
                units = [baseUnit, 'g', 'kg', 'ml', 'L', 'bottle', 'pcs', 'pack', 'dozen', 'cup', 'tbsp', 'tsp'];
            }

            units.forEach(unit => {
                const option = document.createElement('option');
                option.value = unit;
                option.textContent = unit;
                unitSelect.appendChild(option);
            });
            unitSelect.value = units.includes(currentValue) ? currentValue : units[0];
        }

        function updateIngredientCost(element) {
            const row = element.closest('.ingredient-row');
            const select = row.querySelector('.ingredient-select');
            const qtyInput = row.querySelector('.ingredient-qty');
            const unitSelect = row.querySelector('.unit-select');
            const costSpan = row.querySelector('.cost-display');
            const sellingPriceSpan = row.querySelector('.selling-price-display');
            const stockDisplay = row.querySelector('.available-stock-display');

            if (select.value && qtyInput.value) {
                const selectedOption = select.options[select.selectedIndex];
                const costPerUnit = parseFloat(selectedOption.dataset.cost) || 0;
                const sellingPricePerUnit = parseFloat(selectedOption.dataset.sellingPrice) || 0;
                const baseUnit = selectedOption.dataset.unit;
                const inputQuantity = parseFloat(qtyInput.value) || 0;
                const inputUnit = unitSelect.value;

                const baseQuantity = convertToBaseUnit(inputQuantity, inputUnit, baseUnit);

                costSpan.textContent = `₱${(costPerUnit * baseQuantity).toFixed(2)}`;
                sellingPriceSpan.textContent = `₱${(sellingPricePerUnit * baseQuantity).toFixed(2)}`;

                const currentStock = parseFloat(selectedOption.dataset.stock) || 0;
                const requiredInBaseUnits = baseQuantity;
                const availableInBaseUnits = currentStock;

                stockDisplay.className = 'available-stock-display';
                if (requiredInBaseUnits > availableInBaseUnits || selectedOption.dataset.status === 'out_of_stock' || selectedOption.dataset.status === 'expired') {
                    row.style.border = '2px solid #ff6b6b';
                    stockDisplay.classList.add('out-of-stock');
                    stockDisplay.innerHTML = selectedOption.dataset.status === 'out_of_stock' ? '<strong>OUT OF STOCK</strong>' :
                                            selectedOption.dataset.status === 'expired' ? '<strong>EXPIRED</strong>' :
                                            `<strong>${currentStock} ${baseUnit} (INSUFFICIENT)</strong>`;
                } else {
                    row.style.border = '1px solid rgba(255,255,255,0.1)';
                    stockDisplay.textContent = `${currentStock} ${baseUnit}`;
                }
            } else {
                costSpan.textContent = '₱0.00';
                sellingPriceSpan.textContent = '₱0.00';
                row.style.border = '1px solid rgba(255,255,255,0.1)';
                stockDisplay.className = 'available-stock-display';
                stockDisplay.textContent = '-';
            }
            calculateTotalCost();
        }

        function convertToBaseUnit(quantity, inputUnit, baseUnit) {
            if (!conversionRates[inputUnit] || !conversionRates[baseUnit]) {
                return quantity; // No conversion if units not in conversionRates
            }

            // Convert input quantity to the smallest common unit
            let quantityInSmallestUnit;
            if (inputUnit === 'kg' || baseUnit === 'kg') {
                quantityInSmallestUnit = inputUnit === 'kg' ? quantity * conversionRates['kg'] : quantity;
            } else if (inputUnit === 'L' || inputUnit === 'bottle' || inputUnit === 'cup' || inputUnit === 'tbsp' || inputUnit === 'tsp') {
                quantityInSmallestUnit = inputUnit === 'L' ? quantity * conversionRates['L'] :
                                        inputUnit === 'bottle' ? quantity * conversionRates['bottle'] :
                                        inputUnit === 'cup' ? quantity * conversionRates['cup'] :
                                        inputUnit === 'tbsp' ? quantity * conversionRates['tbsp'] :
                                        inputUnit === 'tsp' ? quantity * conversionRates['tsp'] : quantity;
            } else if (inputUnit === 'pack' || inputUnit === 'dozen') {
                quantityInSmallestUnit = inputUnit === 'pack' ? quantity * conversionRates['pack'] :
                                        inputUnit === 'dozen' ? quantity * conversionRates['dozen'] : quantity;
            } else {
                quantityInSmallestUnit = quantity;
            }

            // Convert from smallest unit to base unit
            if (baseUnit === 'kg' || baseUnit === 'g') {
                return baseUnit === 'kg' ? quantityInSmallestUnit / conversionRates['kg'] : quantityInSmallestUnit;
            } else if (baseUnit === 'L' || baseUnit === 'ml' || baseUnit === 'bottle') {
                return baseUnit === 'L' ? quantityInSmallestUnit / conversionRates['L'] :
                       baseUnit === 'bottle' ? quantityInSmallestUnit / conversionRates['bottle'] : quantityInSmallestUnit;
            } else if (baseUnit === 'pcs' || baseUnit === 'pack' || baseUnit === 'dozen') {
                return baseUnit === 'pack' ? quantityInSmallestUnit / conversionRates['pack'] :
                       baseUnit === 'dozen' ? quantityInSmallestUnit / conversionRates['dozen'] : quantityInSmallestUnit;
            }
            return quantityInSmallestUnit;
        }

        function calculateTotalCost() {
            let totalCost = 0, totalSellingPrice = 0;
            document.querySelectorAll('.ingredient-row').forEach(row => {
                totalCost += parseFloat(row.querySelector('.cost-display').textContent.replace('₱', '')) || 0;
                totalSellingPrice += parseFloat(row.querySelector('.selling-price-display').textContent.replace('₱', '')) || 0;
            });
            document.getElementById('totalCost').textContent = `₱${totalCost.toFixed(2)}`;
            document.getElementById('totalSellingPrice').textContent = `₱${totalSellingPrice.toFixed(2)}`;
            
            // Update the overall total calculation
            calculateOverallTotal();
        }

        function calculateProfit() {
            const totalCost = parseFloat(document.getElementById('cost').value) || 0;
            const totalSellingPrice = parseFloat(document.getElementById('selling_price').value) || 0;
            const profitSection = document.getElementById('profitSection');

            if (totalCost > 0 || totalSellingPrice > 0) {
                profitSection.style.display = 'block';
            } else {
                profitSection.style.display = 'none';
                return;
            }

            const totalProfit = totalSellingPrice - totalCost;
            const profitMargin = totalCost > 0 ? (totalProfit / totalCost) * 100 : 0;

            document.getElementById('displayTotalCost').textContent = `₱${totalCost.toFixed(2)}`;
            document.getElementById('displaySellingPrice').textContent = `₱${totalSellingPrice.toFixed(2)}`;
            document.getElementById('displayTotalProfit').textContent = `₱${totalProfit.toFixed(2)}`;
            document.getElementById('displayProfitMargin').textContent = `${profitMargin.toFixed(1)}%`;

            const profitClass = totalProfit > 0 ? 'profit-positive' : totalProfit < 0 ? 'profit-negative' : 'profit-neutral';
            document.getElementById('displayTotalProfit').className = `profit-value ${profitClass}`;
            document.getElementById('displayProfitMargin').className = `profit-value ${profitClass}`;
        }

        function applyStandardMargin(percentage) {
            const cost = parseFloat(document.getElementById('cost').value);
            if (!cost || cost <= 0) {
                alert('Please add ingredients first');
                return;
            }
            const sellingPrice = cost * (1 + (percentage / 100));
            document.getElementById('selling_price').value = sellingPrice.toFixed(2);
            calculateProfit();
        }

        function addIngredient() {
            const container = document.getElementById('ingredientsContainer');
            const newRow = document.createElement('div');
            newRow.className = 'ingredient-row';
            newRow.innerHTML = `
                <div>
                    <select class="ingredient-select" onchange="updateIngredientDetails(this)" required>
                        <option value="">Select Ingredient</option>
                    </select>
                    <div class="stock-info">Available: <span class="available-stock-display">-</span></div>
                </div>
                <div class="quantity-input">
                    <input type="number" class="ingredient-qty" step="0.01" min="0.01" placeholder="Qty" oninput="updateIngredientCost(this)" required>
                    <select class="unit-select" onchange="updateIngredientCost(this)">
                        <option value="g">g</option>
                        <option value="kg">kg</option>
                        <option value="ml">ml</option>
                        <option value="L">L</option>
                        <option value="bottle">bottle</option>
                        <option value="pcs">pcs</option>
                        <option value="pack">pack</option>
                        <option value="dozen">dozen</option>
                        <option value="cup">cup</option>
                        <option value="tbsp">tbsp</option>
                        <option value="tsp">tsp</option>
                    </select>
                </div>
                <div class="unit-display">-</div>
                <div class="cost-display">₱0.00</div>
                <div class="selling-price-display">₱0.00</div>
                <button type="button" class="btn-danger" onclick="removeIngredient(this)">Remove</button>
            `;
            container.appendChild(newRow);
            updateIngredientDropdowns();
        }

        function removeIngredient(button) {
            if (document.querySelectorAll('.ingredient-row').length > 1) {
                button.closest('.ingredient-row').remove();
                calculateTotalCost();
            } else {
                alert('Recipe must have at least one ingredient');
            }
        }

        function displayRecipesTable(recipes) {
            const tbody = document.querySelector('#recipesTable tbody');
            tbody.innerHTML = '';
            if (!recipes.length) {
                tbody.innerHTML = '<tr><td colspan="11" style="text-align: center;">No recipes found</td></tr>';
                return;
            }

            recipes.forEach(recipe => {
                const ingredients = JSON.parse(recipe.ingredients || '[]');
                const ingredientsHtml = ingredients.map(ing => 
                    `${ing.item_name}: ${ing.input_quantity} ${ing.input_unit}`
                ).join('<br>');
                const totalCost = parseFloat(recipe.cost) || 0;
                const sellingPrice = parseFloat(recipe.selling_price) || 0;
                const totalProfit = sellingPrice - totalCost;
                const profitMargin = totalCost > 0 ? (totalProfit / totalCost) * 100 : 0;
                const profitClass = totalProfit > 0 ? 'profit-positive' : totalProfit < 0 ? 'profit-negative' : 'profit-neutral';
                const marginClass = profitMargin >= 50 ? 'margin-high' : profitMargin >= 20 ? 'margin-medium' : 'margin-low';

                tbody.innerHTML += `
                    <tr>
                        <td>${recipe.id}</td>
                        <td><strong>${recipe.recipe_name}</strong></td>
                        <td>${recipe.category}</td>
                        <td>₱${totalCost.toFixed(2)}</td>
                        <td>₱${sellingPrice.toFixed(2)}</td>
                        <td class="${profitClass}">₱${totalProfit.toFixed(2)}</td>
                        <td><span class="margin-badge ${marginClass}">${profitMargin.toFixed(1)}%</span></td>
                        <td>${formatDate(recipe.date_created)}</td>
                        <td>${formatDate(recipe.last_updated)}</td>
                        <td><small>${ingredientsHtml || 'No ingredients'}</small></td>
                        <td>
                            <button class="btn-success" onclick="editRecipe(${recipe.id})">✏️ Edit</button>
                            <button class="btn-danger" onclick="deleteRecipe(${recipe.id})">🗑️ Delete</button>
                        </td>
                    </tr>`;
            });
        }

        function displayRecipeHistory(history) {
            const tbody = document.querySelector('#recipeHistoryTable tbody');
            tbody.innerHTML = '';
            if (!history.length) {
                tbody.innerHTML = '<tr><td colspan="9" style="text-align: center;">No history found</td></tr>';
                return;
            }

            history.forEach(record => {
                const totalCost = parseFloat(record.cost) || 0;
                const sellingPrice = parseFloat(record.selling_price) || 0;
                const totalProfit = sellingPrice - totalCost;
                tbody.innerHTML += `
                    <tr>
                        <td>${record.id}</td>
                        <td><strong>${record.recipe_name}</strong></td>
                        <td>${record.category}</td>
                        <td>₱${totalCost.toFixed(2)}</td>
                        <td>₱${sellingPrice.toFixed(2)}</td>
                        <td>₱${totalProfit.toFixed(2)}</td>
                        <td>${record.action.toUpperCase()}</td>
                        <td>${formatDate(record.action_date)}</td>
                        <td><span class="status-badge status-${record.status}">${record.status}</span></td>
                    </tr>`;
            });
        }

        function editRecipe(recipeId) {
            fetch('../Api/Recipes_crud.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ action: 'get_recipe', id: recipeId })
            })
            .then(response => response.json())
            .then(recipe => {
                if (recipe.error) {
                    alert(recipe.error);
                    return;
                }
                document.getElementById('recipe_id').value = recipe.id;
                document.getElementById('recipe_name').value = recipe.recipe_name;
                document.getElementById('category').value = recipe.category;
                document.getElementById('cost').value = recipe.cost;
                document.getElementById('selling_price').value = recipe.selling_price || '';
                document.getElementById('ingredientsContainer').innerHTML = '';
                const ingredients = JSON.parse(recipe.ingredients || '[]');
                ingredients.forEach((ing, index) => {
                    if (index > 0) addIngredient();
                });
                setTimeout(() => {
                    document.querySelectorAll('.ingredient-row').forEach((row, i) => {
                        if (ingredients[i]) {
                            const select = row.querySelector('.ingredient-select');
                            select.value = ingredients[i].inventory_id;
                            row.querySelector('.ingredient-qty').value = ingredients[i].input_quantity;
                            row.querySelector('.unit-select').value = ingredients[i].input_unit;
                            updateIngredientDetails(select);
                        }
                    });
                    calculateProfit();
                }, 100);
                document.getElementById('recipeForm').scrollIntoView({ behavior: 'smooth' });
            })
            .catch(error => alert('Error loading recipe: ' + error.message));
        }

        function deleteRecipe(recipeId) {
            if (!confirm('Are you sure you want to delete this recipe?')) return;
            fetch('../Api/Recipes_crud.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ action: 'delete', id: recipeId })
            })
            .then(response => response.json())
            .then(result => {
                if (result.ok) {
                    alert('Recipe deleted successfully!');
                    loadRecipes();
                } else {
                    alert(result.error || 'Error deleting recipe');
                }
            })
            .catch(error => alert('Error deleting recipe: ' + error.message));
        }

        document.getElementById('recipeForm').addEventListener('submit', e => {
            e.preventDefault();
            const recipeId = document.getElementById('recipe_id').value;
            const recipeName = document.getElementById('recipe_name').value.trim();
            const category = document.getElementById('category').value;
            const sellingPrice = parseFloat(document.getElementById('selling_price').value) || '';
            const ingredients = [];

            if (!recipeName || !category) {
                alert('Please fill in recipe name and category');
                return;
            }

            let isValid = true;
            document.querySelectorAll('.ingredient-row').forEach((row, index) => {
                const select = row.querySelector('.ingredient-select');
                const qtyInput = row.querySelector('.ingredient-qty');
                const unitSelect = row.querySelector('.unit-select');

                if (!select.value || !qtyInput.value || parseFloat(qtyInput.value) <= 0) {
                    alert(`Please select an ingredient and enter valid quantity for ingredient ${index + 1}`);
                    isValid = false;
                    return;
                }

                const selectedOption = select.options[select.selectedIndex];
                const inventoryItem = inventoryItems.find(item => item.id == select.value);
                if (!inventoryItem) {
                    alert('Selected ingredient not found in inventory');
                    isValid = false;
                    return;
                }

                const inputQuantity = parseFloat(qtyInput.value);
                const inputUnit = unitSelect.value;
                const baseUnit = inventoryItem.unit;
                const baseQuantity = convertToBaseUnit(inputQuantity, inputUnit, baseUnit);

                if (baseQuantity > inventoryItem.quantity || ['out_of_stock', 'expired'].includes(selectedOption.dataset.status)) {
                    alert(`Cannot use ${inventoryItem.item_name} - ${selectedOption.dataset.status === 'out_of_stock' ? 'Out of stock' : 'Expired'}`);
                    isValid = false;
                    return;
                }

                ingredients.push({
                    inventory_id: select.value,
                    item_name: inventoryItem.item_name,
                    quantity: baseQuantity,
                    unit: baseUnit,
                    input_quantity: inputQuantity,
                    input_unit: inputUnit,
                    cost: inventoryItem.cost,
                    selling_price: inventoryItem.selling_price || 0
                });
            });

            if (!isValid || !ingredients.length) {
                alert('Please add at least one valid ingredient');
                return;
            }

            const totalCost = parseFloat(document.getElementById('cost').value);
            fetch('../Api/Recipes_crud.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    action: recipeId ? 'update' : 'create',
                    id: recipeId,
                    recipe_name: recipeName,
                    category: category,
                    cost: totalCost,
                    selling_price: sellingPrice,
                    ingredients: JSON.stringify(ingredients)
                })
            })
            .then(response => response.json())
            .then(result => {
                if (result.ok) {
                    alert('Recipe saved successfully! Inventory updated.');
                    resetForm();
                    loadRecipes();
                    loadInventory();
                    loadExpenseSummary();
                } else {
                    alert(result.error || 'Error saving recipe');
                }
            })
            .catch(error => alert('Error saving recipe: ' + error.message));
        });

        function resetForm() {
            document.getElementById('recipeForm').reset();
            document.getElementById('recipe_id').value = '';
            document.getElementById('ingredientsContainer').innerHTML = '';
            document.getElementById('totalCost').textContent = '₱0.00';
            document.getElementById('totalSellingPrice').textContent = '₱0.00';
            document.getElementById('otherCosts').value = '0';
            document.getElementById('overallTotalCost').textContent = '₱0.00';
            document.getElementById('ingredientTotalCost').textContent = '₱0.00';
            document.getElementById('profitSection').style.display = 'none';
            // Add initial ingredient row back
            addIngredient();
        }

        function formatDate(dateString) {
            if (!dateString) return 'No date';
            return new Date(dateString).toLocaleDateString('en-US', {
                year: 'numeric', month: 'short', day: 'numeric'
            });
        }

        function filterRecipes() {
            const searchTerm = document.getElementById('searchRecipes').value.toLowerCase();
            const filteredRecipes = allRecipes.filter(recipe =>
                recipe.recipe_name.toLowerCase().includes(searchTerm) ||
                recipe.category.toLowerCase().includes(searchTerm) ||
                recipe.id.toString().includes(searchTerm)
            );
            displayRecipesTable(filteredRecipes);
        }

        function getDaysUntilExpiry(expiryDate) {
            if (!expiryDate) return 999;
            const today = new Date();
            const expiry = new Date(expiryDate);
            return Math.ceil((expiry - today) / (1000 * 60 * 60 * 24));
        }

        // Update expense summary when dates change
        function updateExpenseSummary() {
            const dateFilter = document.getElementById('dateFilter').value;
            if (dateFilter === 'custom') {
                loadExpenseSummary();
            }
        }

        // Add event listener for other costs
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('otherCosts').addEventListener('input', calculateOverallTotal);
        });

        // Update expense summary periodically
        setInterval(loadExpenseSummary, 300000); // Update every 5 minutes
    </script>
</body>
</html>