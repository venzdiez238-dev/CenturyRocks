<?php
/* ────────  Stock_Movements_crud.php  ──────── */
ob_start();                       // <-- start buffering **once**
error_reporting(E_ALL);
ini_set('display_errors',0);
ini_set('log_errors',1);

session_start();

/* ---------- JSON helpers ---------- */
function jsonOut($data) {
    while (ob_get_level()) ob_end_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function jsonErr($msg){ jsonOut(['ok'=>false,'error'=>$msg]); }
function jsonOk($msg='OK',$extra=[]){ jsonOut(array_merge(['ok'=>true,'message'=>$msg],$extra)); }

/* ---------- Auth ---------- */
if (empty($_SESSION['user_id'])) jsonErr('Login required');
$user_id = (int)$_SESSION['user_id'];
$action  = $_POST['action'] ?? '';

if (!$action) jsonErr('No action');

/* ---------- DB ---------- */
require '../Project/dbcon.php';
if (!$conn || $conn->connect_error) jsonErr('DB connection failed');
$conn->set_charset('utf8mb4');

/* ---------- Schema init ---------- */
try { initializeStockMovementsSchema($conn); }
catch (Exception $e) { error_log('Schema: '.$e->getMessage()); }

/* ---------- Router ---------- */
try {
    switch ($action) {
        case 'test':                 jsonOk('API works',['user_id'=>$user_id]); break;
        case 'restock_inventory':    handleRestock($conn,$user_id); break;
        case 'read_inventory_history': readHistory($conn); break;
        case 'read_all_stock_movements': readAllMovements($conn); break;
        case 'read_low_stock_inventory': readLowStock($conn); break;
        default: jsonErr("Invalid action: $action");
    }
} catch (Exception $e) {
    error_log('API ERROR: '.$e->getMessage());
    jsonErr($e->getMessage());
}

/* ---------- Handlers ---------- */
function handleRestock(mysqli $conn, int $uid) {
    $id  = (int)($_POST['item_id'] ?? 0);
    $qty = (float)($_POST['quantity'] ?? 0);
    $cost= (float)($_POST['cost'] ?? 0);
    $notes = trim($_POST['notes'] ?? 'Restocked');

    if ($id<=0)   jsonErr('Invalid item_id');
    if ($qty<=0)  jsonErr('Quantity >0 required');

    $conn->begin_transaction();
    try {
        // ----- current item -----
        $stmt = $conn->prepare("SELECT item_name,quantity,unit,cost FROM inventory WHERE id=?");
        $stmt->bind_param('i',$id); $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows===0) throw new Exception('Item not found');
        $item = $res->fetch_assoc(); $stmt->close();

        $prev = (float)$item['quantity'];
        $new  = $prev + $qty;
        $unit = $item['unit'] ?? 'pcs';
        $ucost= $cost>0 ? $cost : (float)($item['cost']??0);
        $total= $qty * $ucost;

        // ----- update inventory -----
        $up = $conn->prepare("UPDATE inventory SET quantity=? WHERE id=?");
        $up->bind_param('di',$new,$id);
        if (!$up->execute()) throw new Exception('Update failed: '.$up->error);
        $up->close();

        // ----- log movement -----
        $log = $conn->prepare("INSERT INTO stock_movements
            (inventory_id,item_type,movement_type,quantity,unit,unit_cost,total_cost,previous_stock,new_stock,notes,user_id)
            VALUES ( ?,'inventory','in', ?, ?, ?, ?, ?, ?, ?, ? )");
        $log->bind_param('isddddssi',
            $id,$qty,$unit,$ucost,$total,$prev,$new,$notes,$uid);
        if (!$log->execute()) throw new Exception('Log failed: '.$log->error);
        $log->close();

        $conn->commit();
        jsonOk('Restocked',[
            'item'=>$item['item_name'],'added'=>$qty,
            'previous'=>$prev,'new'=>$new,'unit'=>$unit,'total_cost'=>$total
        ]);
    } catch (Exception $e) {
        $conn->rollback(); throw $e;
    }
}

function readHistory(mysqli $conn) {
    $q = "SELECT sm.id,sm.created_at,sm.quantity,sm.unit,sm.unit_cost,sm.total_cost,
                 sm.previous_stock,sm.new_stock,sm.notes,i.item_name,i.category
          FROM stock_movements sm
          LEFT JOIN inventory i ON sm.inventory_id=i.id
          WHERE sm.movement_type='in' AND sm.item_type='inventory'
          ORDER BY sm.created_at DESC LIMIT 50";
    $res = $conn->query($q) or jsonErr($conn->error);
    $out=[];
    while ($r=$res->fetch_assoc()) {
        $r['unit_cost']   = (float)($r['unit_cost']??0);
        $r['total_cost']  = (float)($r['total_cost']??0);
        $r['previous_stock']=(float)($r['previous_stock']??0);
        $r['new_stock']   =(float)($r['new_stock']??0);
        $r['quantity']    =(float)($r['quantity']??0);
        $r['category']    = $r['category']??'General';
        $out[]=$r;
    }
    jsonOut($out);
}

function readAllMovements(mysqli $conn) {
    $q = "SELECT sm.id,sm.created_at,sm.movement_type,sm.quantity,sm.previous_stock,
                 sm.new_stock,sm.notes,sm.user_id,sm.item_type,sm.unit,
                 COALESCE(i.item_name,'Unknown') AS item_name,
                 COALESCE(i.category,'General') AS category
          FROM stock_movements sm
          LEFT JOIN inventory i ON sm.inventory_id=i.id
          WHERE sm.item_type='inventory'
          ORDER BY sm.created_at DESC LIMIT 100";
    $res = $conn->query($q) or jsonErr($conn->error);
    $out=[];
    while ($r=$res->fetch_assoc()) {
        $r['quantity']=(float)($r['quantity']??0);
        $r['previous_stock']=(float)($r['previous_stock']??0);
        $r['new_stock']=(float)($r['new_stock']??0);
        $out[]=$r;
    }
    jsonOut($out);
}

function readLowStock(mysqli $conn) {
    $q = "SELECT id,item_name,quantity,unit,cost,
                 COALESCE(initial_quantity,quantity*3) AS initial_quantity,
                 COALESCE(minimum_stock,10) AS minimum_stock,
                 COALESCE(category,'General') AS category
          FROM inventory
          WHERE quantity <= COALESCE(minimum_stock,10)
             OR quantity <= (COALESCE(initial_quantity,quantity*3)*0.3)
          ORDER BY (quantity/COALESCE(initial_quantity,quantity*3)) ASC";
    $res = $conn->query($q) or jsonErr($conn->error);
    $out=[];
    while ($r=$res->fetch_assoc()) {
        $r['cost']=(float)($r['cost']??0);
        $r['quantity']=(float)$r['quantity'];
        $r['initial_quantity']=(float)$r['initial_quantity'];
        $r['minimum_stock']=(float)$r['minimum_stock'];
        $out[]=$r;
    }
    jsonOut($out);
}

/* ---------- Schema helper (same as page) ---------- */
function initializeStockMovementsSchema(mysqli $conn) {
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
        $conn->query($sql) or throw new Exception($conn->error);
    }

    $add = [
        'initial_quantity'=>"ALTER TABLE inventory ADD COLUMN initial_quantity DECIMAL(10,2) DEFAULT 0",
        'minimum_stock'=>"ALTER TABLE inventory ADD COLUMN minimum_stock DECIMAL(10,2) DEFAULT 10",
        'category'=>"ALTER TABLE inventory ADD COLUMN category VARCHAR(100) DEFAULT 'General'"
    ];
    foreach ($add as $c=>$q) {
        $chk = $conn->query("SHOW COLUMNS FROM inventory LIKE '$c'");
        if ($chk->num_rows===0) $conn->query($q);
    }

    $conn->query("UPDATE inventory SET initial_quantity=quantity*3 WHERE initial_quantity=0 OR initial_quantity IS NULL");
}

/* close connection */
$conn->close();