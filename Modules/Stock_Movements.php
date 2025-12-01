<?php
session_start();
require '../Project/dbcon.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

/* Initialise schema – silent, logs only */
try {
    initializeStockMovementsSchema($conn);
} catch (Exception $e) {
    error_log("Schema init: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Century Rocks Restaurant | Stock Movements</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
/* ────────────────────────────────────── CSS (unchanged) ────────────────────────────────────── */
body{font-family:'Poppins',sans-serif;background:#0a0a0a;color:#fff;margin:0}
.main-content{margin-left:250px;padding:30px;transition:margin-left .3s}
.card{background:rgba(255,255,255,.05);padding:25px;border-radius:10px;margin-bottom:25px;border:1px solid rgba(212,175,55,.15)}
.btn-gold{background:#d4af37;border:none;padding:12px 24px;color:#000;font-weight:bold;cursor:pointer;border-radius:6px;transition:.3s}
.btn-gold:hover{background:#f0d75c}
.table{width:100%;border-collapse:collapse;margin-top:10px}
.table th,.table td{border-bottom:1px solid rgba(255,255,255,.1);padding:14px 12px;text-align:left;vertical-align:middle}
.table th{color:#d4af37;font-weight:600}
input,select,textarea{padding:12px 15px;border-radius:6px;border:none;background:#0a0a0a;color:#fff;font-size:15px;width:100%;box-sizing:border-box}
input::placeholder,textarea::placeholder{color:#bbb}
.form-grid{display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:15px;align-items:end;margin-bottom:10px}
.movement-in{color:#66bb6a}.movement-out{color:#ff6b6b}
.low-stock-alert{background:rgba(255,107,107,.1);border-left:4px solid #ff6b6b;padding:15px;margin-bottom:15px;border-radius:6px}
.error-message{background:rgba(255,107,107,.2);border-left:4px solid #ff6b6b;padding:15px;margin-bottom:15px;border-radius:6px;color:#ff6b6b}
.success-message{background:rgba(102,187,106,.2);border-left:4px solid #66bb6a;padding:15px;margin-bottom:15px;border-radius:6px;color:#66bb6a}
.loading{text-align:center;padding:20px;color:#d4af37}
.item-type-badge{background:#d4af37;color:#000;padding:2px 8px;border-radius:12px;font-size:.7rem;font-weight:bold;margin-left:8px}
.form-label{color:#d4af37;font-size:14px;margin-bottom:5px;display:block;font-weight:600}
.menu-badge{background:#66bb6a;color:#000;padding:2px 8px;border-radius:12px;font-size:.7rem;font-weight:bold;margin-left:8px}
@media(max-width:1200px){.form-grid{grid-template-columns:1fr 1fr;gap:10px}.main-content{margin-left:0;padding:15px}.btn-gold{width:100%}}
@media(max-width:768px){.form-grid{grid-template-columns:1fr}.table{display:block;overflow-x:auto}.table th,.table td{padding:8px 6px;font-size:14px}.card{padding:15px}}
</style>
</head>
<body>
<?php include '../Project/sidebar.php'; ?>

<div class="main-content">
    <h1>Stock Movements & Restocking</h1>

    <!-- Low Stock Alerts -->
    <div class="card">
        <h2>Low Stock Items (Need Restocking)</h2>
        <div id="lowStockAlerts" class="loading">Loading low stock alerts…</div>
    </div>

    <!-- Restock Form -->
    <div class="card">
        <h2>Restock Inventory Items</h2>
        <form id="restockForm">
            <div class="form-grid">
                <div>
                    <label class="form-label">Select Inventory Item</label>
                    <select id="inventory_id" required><option value="">Select Low Stock Inventory Item</option></select>
                </div>
                <div>
                    <label class="form-label">Quantity to Add</label>
                    <input type="number" id="restock_quantity" step="0.01" min="0.01" placeholder="Enter quantity" required>
                </div>
                <div>
                    <label class="form-label">Cost per Unit</label>
                    <input type="text" id="restock_cost_display" placeholder="Cost per unit (auto-filled)" readonly style="background:rgba(212,175,55,.2);border:1px solid rgba(212,175,55,.3);">
                </div>
                <div>
                    <label class="form-label" style="visibility:hidden;">Action</label>
                    <button type="submit" class="btn-gold">RESTOCK INVENTORY</button>
    
                </div>
            </div>
          
            <div>
                <label class="form-label">Restocking Notes (Optional)</label>
                <textarea id="restock_notes" placeholder="Add any notes…" rows="2"></textarea>
            </div>
        </form>
    </div>

    <!-- Restock History -->
    <div class="card">
        <h2>Inventory Restocking History</h2>
        <div id="inventoryHistoryContainer">
            <table class="table" id="inventoryHistoryTable">
                <thead>
                    <tr><th>Date</th><th>Item</th><th>Qty</th><th>Unit</th><th>Unit Cost</th><th>Total Cost</th><th>Prev</th><th>New</th><th>Notes</th></tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- All Movements -->
    <div class="card">
        <h2>All Stock Movements</h2>
        <div id="stockMovementsContainer">
            <table class="table" id="stockMovementsTable">
                <thead>
                    <tr><th>Date</th><th>Item</th><th>Type</th><th>Movement</th><th>Qty</th><th>Prev</th><th>New</th><th>Notes</th></tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<script>
/* ────────────────────────────────────── JavaScript (unchanged logic, tiny clean-ups) ────────────────────────────────────── */
let inventoryItems = [];

document.addEventListener('DOMContentLoaded', () => {
    loadLowStockAlerts();
    loadLowStockInventoryForRestocking();
    loadInventoryRestockHistory();
    loadAllStockMovements();
});

/* ----- cost display ----- */
function updateInventoryCost() {
    const sel = document.getElementById('inventory_id');
    const costDisp = document.getElementById('restock_cost_display');
    if (!sel.value) { costDisp.value = 'Cost per unit: ₱0.00'; return; }
    const id = sel.value.split('_')[1];
    const itm = inventoryItems.find(i => i.id == id);
    costDisp.value = itm?.cost ? `Cost per unit: ₱${parseFloat(itm.cost).toFixed(2)}` : 'Cost per unit: ₱0.00';
}

/* ----- safe fetch ----- */
async function safeFetch(url, opts = {}) {
    const ctrl = new AbortController();
    const tid = setTimeout(() => ctrl.abort(), 10000);
    const res = await fetch(url, { ...opts, signal: ctrl.signal });
    clearTimeout(tid);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const txt = await res.text();
    if (!txt.trim()) throw new Error('Empty response');
    if (txt.includes('<br') || txt.includes('<!DOCTYPE') || txt.includes('Warning:')) throw new Error('Server HTML error');
    return JSON.parse(txt);
}

/* ----- load sections ----- */
function loadLowStockAlerts() {
    const el = document.getElementById('lowStockAlerts');
    el.innerHTML = '<div class="loading">Loading…</div>';
    safeFetch('../Api/Stock_Movements_crud.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:new URLSearchParams({action:'read_low_stock_inventory'})
    }).then(d => {
        el.innerHTML = '';
        if (d.error) { el.innerHTML = `<div class="error-message">Error: ${d.error}</div>`; return; }
        if (!d.length) { el.innerHTML = '<div class="success-message">No low-stock items.</div>'; return; }
        d.forEach(itm => {
            const init = itm.initial_quantity || (itm.quantity*3);
            const pct = Math.round((itm.quantity/init)*100);
            const div = document.createElement('div');
            div.className='low-stock-alert';
            div.innerHTML = `
                <h4>${itm.item_name} (${itm.category||'General'}) <span class="item-type-badge">INVENTORY</span></h4>
                <p>Current: <strong style="color:#ff6b6b;">${parseFloat(itm.quantity).toFixed(2)} ${itm.unit}</strong></p>
                <p>Level: ${pct}% of ${parseFloat(init).toFixed(2)} ${itm.unit}</p>
                <p>Min: ${parseFloat(itm.minimum_stock||10).toFixed(2)} ${itm.unit}</p>
                <button class="btn-gold" onclick="preSelectItem(${itm.id})" style="margin-top:8px;padding:6px 12px;">Restock</button>`;
            el.appendChild(div);
        });
    }).catch(err => {
        el.innerHTML = `<div class="error-message">Failed: ${err.message}<br><button class="btn-gold" onclick="loadLowStockAlerts()" style="margin-top:8px;">Retry</button></div>`;
    });
}

/* ----- dropdown ----- */
function loadLowStockInventoryForRestocking() {
    const sel = document.getElementById('inventory_id');
    sel.innerHTML = '<option value="">Select Low Stock Inventory Item</option>';
    safeFetch('../Api/Stock_Movements_crud.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:new URLSearchParams({action:'read_low_stock_inventory'})
    }).then(d => {
        if (d.error) { sel.innerHTML += '<option>Error loading</option>'; return; }
        inventoryItems = d;
        if (d.length) {
            d.forEach(itm => {
                const init = itm.initial_quantity || (itm.quantity*3);
                const pct = Math.round((itm.quantity/init)*100);
                sel.innerHTML += `<option value="inventory_${itm.id}" data-unit="${itm.unit}">
                    ${itm.item_name} – ${parseFloat(itm.quantity).toFixed(2)}/${parseFloat(init).toFixed(2)} ${itm.unit} (${pct}% left)
                </option>`;
            });
        } else sel.innerHTML += '<option>No low-stock items</option>';
        sel.addEventListener('change', updateInventoryCost);
    }).catch(() => sel.innerHTML = '<option>Error loading</option>');
}

function preSelectItem(id) {
    document.getElementById('inventory_id').value = `inventory_${id}`;
    updateInventoryCost();
    document.getElementById('restockForm').scrollIntoView({behavior:'smooth'});
}

/* ----- history tables ----- */
function loadInventoryRestockHistory() {
    const tbody = document.querySelector('#inventoryHistoryTable tbody');
    safeFetch('../Api/Stock_Movements_crud.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:new URLSearchParams({action:'read_inventory_history'})
    }).then(d => {
        tbody.innerHTML = '';
        if (d.error) { tbody.innerHTML = `<tr><td colspan="9" class="error-message">${d.error}</td></tr>`; return; }
        if (!d.length) { tbody.innerHTML = '<tr><td colspan="9" style="text-align:center;color:#d4af37;">No history</td></tr>'; return; }
        d.forEach(m => {
            const total = (m.unit_cost||0)*(m.quantity||0);
            tbody.innerHTML += `<tr>
                <td>${new Date(m.created_at).toLocaleDateString()}</td>
                <td><strong>${m.item_name}</strong></td>
                <td>${parseFloat(m.quantity).toFixed(2)}</td>
                <td>${m.unit}</td>
                <td>₱${parseFloat(m.unit_cost||0).toFixed(2)}</td>
                <td>₱${total.toFixed(2)}</td>
                <td>${parseFloat(m.previous_stock||0).toFixed(2)}</td>
                <td>${parseFloat(m.new_stock||0).toFixed(2)}</td>
                <td>${m.notes||'-'}</td>
            </tr>`;
        });
    }).catch(() => tbody.innerHTML = '<tr><td colspan="9" class="error-message">Load error</td></tr>');
}

function loadAllStockMovements() {
    const tbody = document.querySelector('#stockMovementsTable tbody');
    safeFetch('../Api/Stock_Movements_crud.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:new URLSearchParams({action:'read_all_stock_movements'})
    }).then(d => {
        tbody.innerHTML = '';
        if (d.error) { tbody.innerHTML = `<tr><td colspan="8" class="error-message">${d.error}</td></tr>`; return; }
        if (!d.length) { tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:#d4af37;">No movements</td></tr>'; return; }
        d.forEach(m => {
            const cls = m.movement_type==='in'?'movement-in':'movement-out';
            const ico = m.movement_type==='in'?'':'';
            const badge = m.item_type==='menu'?'menu-badge':'item-type-badge';
            tbody.innerHTML += `<tr>
                <td>${new Date(m.created_at).toLocaleDateString()}</td>
                <td>${m.item_type==='menu'?'':'📦'} <strong>${m.item_name}</strong></td>
                <td><span class="${badge}">${(m.item_type||'inventory').toUpperCase()}</span></td>
                <td class="${cls}">${ico} ${m.movement_type.toUpperCase()}</td>
                <td>${parseFloat(m.quantity).toFixed(2)} ${m.unit}</td>
                <td>${parseFloat(m.previous_stock||0).toFixed(2)}</td>
                <td>${parseFloat(m.new_stock||0).toFixed(2)}</td>
                <td>${m.notes||'-'}</td>
            </tr>`;
        });
    }).catch(() => tbody.innerHTML = '<tr><td colspan="8" class="error-message">Load error</td></tr>');
}

/* ----- restock submit ----- */
document.getElementById('restockForm').addEventListener('submit', async e => {
    e.preventDefault();
    const sel = document.getElementById('inventory_id').value;
    if (!sel) return alert('Select an item');
    const [_, id] = sel.split('_');
    const qty = parseFloat(document.getElementById('restock_quantity').value);
    if (!qty || qty<=0) return alert('Enter a valid quantity');
    const notes = document.getElementById('restock_notes').value.trim();
    const item = inventoryItems.find(i=>i.id==id);
    const cost = item?.cost||0;

    const btn = e.target.querySelector('button[type=submit]');
    const txt = btn.textContent;
    btn.textContent='Restocking…'; btn.disabled=true;

    try {
        const res = await safeFetch('../Api/Stock_Movements_crud.php', {
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:new URLSearchParams({
                action:'restock_inventory',
                item_id:id,
                quantity:qty,
                cost,
                notes
            })
        });
        if (res.ok) {
            alert('Restocked successfully!');
            e.target.reset();
            document.getElementById('restock_cost_display').value='Cost per unit: ₱0.00';
            loadLowStockAlerts();
            loadLowStockInventoryForRestocking();
            loadInventoryRestockHistory();
            loadAllStockMovements();
        } else {
            alert('Error: '+(res.error||'unknown'));
        }
    } catch (err) {
        alert('Error: '+err.message);
    } finally {
        btn.textContent=txt; btn.disabled=false;
    }
});

/* auto-refresh low-stock every minute */
setInterval(()=>{ loadLowStockAlerts(); loadLowStockInventoryForRestocking(); },60000);
</script>
</body>
</html>
<?php
/* ---------- Schema helper (same as in API) ---------- */
function initializeStockMovementsSchema($conn) {
    $tbl = $conn->query("SHOW TABLES LIKE 'stock_movements'");
    if ($tbl->num_rows===0) {
        $sql = "CREATE TABLE stock_movements (
            id INT AUTO_INCREMENT PRIMARY KEY,
            inventory_id INT NULL,
            item_type ENUM('inventory','menu') DEFAULT 'inventory',
            movement_type ENUM('in','out') NOT NULL,
            quantity DECIMAL(10,2) NOT NULL,
            unit VARCHAR(50) NOT NULL DEFAULT 'pcs',
            unit_cost DECIMAL(10,2) DEFAULT 0,
            total_cost DECIMAL(10,2) DEFAULT 0,
            previous_stock DECIMAL(10,2) NOT NULL,
            new_stock DECIMAL(10,2) NOT NULL,
            notes TEXT,
            user_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        if (!$conn->query($sql)) throw new Exception($conn->error);
    }

    $cols = [
        'initial_quantity'=>"ALTER TABLE inventory ADD COLUMN initial_quantity DECIMAL(10,2) DEFAULT 0",
        'minimum_stock'=>"ALTER TABLE inventory ADD COLUMN minimum_stock DECIMAL(10,2) DEFAULT 10",
        'category'=>"ALTER TABLE inventory ADD COLUMN category VARCHAR(100) DEFAULT 'General'"
    ];
    foreach ($cols as $c=>$q) {
        $chk = $conn->query("SHOW COLUMNS FROM inventory LIKE '$c'");
        if ($chk->num_rows===0) $conn->query($q);
    }

    $conn->query("UPDATE inventory SET initial_quantity = quantity*3 WHERE initial_quantity=0 OR initial_quantity IS NULL");
}
?>