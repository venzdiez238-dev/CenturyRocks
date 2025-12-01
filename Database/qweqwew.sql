-- Create database
CREATE DATABASE IF NOT EXISTS century_rocks;
USE century_rocks;

-- Table: alert_history
CREATE TABLE alert_history (
    alert_id INT(11) NOT NULL,
    action_type INT(11) NOT NULL,
    action_type_enum ENUM('created', 'resolved', 'updated') NOT NULL,
    description TEXT,
    user_id INT(11) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (alert_id)
);

INSERT INTO alert_history (alert_id, action_type, action_type_enum, description, user_id, created_at) VALUES
(1, 0, 'created', 'pg', 2, '2025-10-22 17:45:01'),
(2, 1, 'created', 'Low stock alert generated automatically', 2, '2025-10-22 17:45:01'),
(3, 2, 'created', 'Low stock alert generated automatically', 2, '2025-10-22 17:45:01'),
(4, 3, 'created', 'Low stock alert generated automatically', 2, '2025-10-22 17:45:01');

-- Table: expiry_discard_log
CREATE TABLE expiry_discard_log (
    id INT(11) NOT NULL,
    item_id INT(11) NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    user_id INT(11) NOT NULL,
    discarded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reason TEXT,
    PRIMARY KEY (id)
);

INSERT INTO expiry_discard_log (id, item_id, item_name, user_id, discarded_at, reason) VALUES
(1, 1, 'd', 1, NULL, 'd');

-- Table: inventory
CREATE TABLE inventory (
    id INT(11) NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    food_category VARCHAR(100) NOT NULL,
    quantity DECIMAL(10,3) NOT NULL,
    cost DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2),
    date_received DATE NOT NULL,
    expiry_date DATE NOT NULL,
    minimum_stock DECIMAL(10,3) NOT NULL,
    user_id INT(11) NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP NOT NULL,
    PRIMARY KEY (id)
);

INSERT INTO inventory (id, item_name, category, food_category, quantity, cost, selling_price, date_received, expiry_date, minimum_stock, user_id, created_at) VALUES
(7, 'HOM', 'Bakery', 'Bakery', 11.000, 60.00, 78.00, '2025-10-22', '2025-12-23', 10.000, 2, '2025-10-22 13:34:45'),
(8, 'COOKING OIL', 'Oils', 'Oils', 4.000, 60.00, 78.00, '2025-10-22', '2025-12-23', 10.000, 2, '2025-10-22 13:35:25'),
(9, 'Chicken Breast', 'Proteins', 'Proteins', 3.000, 30.00, 24.00, '2025-10-22', '2025-12-23', 10.000, 2, '2025-10-22 13:35:26'),
(10, 'FORKENO', 'Proteins', 'Proteins', 11.000, 360.00, 486.00, '2025-10-22', '2025-12-23', 10.000, 2, '2025-10-22 14:03:49'),
(11, 'DINION', 'Vegetables', 'Vegetables', 47.000, 6.00, 6.00, '2025-10-22', '2025-12-23', 10.000, 2, '2025-10-22 14:03:49'),
(12, 'WINE ASB', 'Cronaments', 'Cronaments', 18.000, 40.00, 52.00, '2025-10-22', '2025-12-23', 10.000, 2, '2025-10-22 14:07:42');

-- Table: inventory_log
CREATE TABLE inventory_log (
    id INT(11) NOT NULL,
    inventory_id INT(11) NOT NULL,
    user_id INT(11) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit VARCHAR(50) NOT NULL,
    action ENUM('off', 'declar', 'update') NOT NULL,
    reason VARCHAR(255),
    date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Table: low_stock_alerts
CREATE TABLE low_stock_alerts (
    id INT(11) NOT NULL,
    item_id INT(11) NOT NULL,
    item_type ENUM('inventory', 'menu') NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    current_quantity DECIMAL(10,2) NOT NULL,
    minimum_quantity DECIMAL(10,2) NOT NULL,
    unit VARCHAR(60),
    alert_level ENUM('critical', 'low', 'out_of_stock', 'expiring') NOT NULL,
    expiry_date DATE,
    related_menu_items TEXT,
    is_resolved TINYINT(1),
    resolved_at TIMESTAMP NULL,
    resolved_by INT(11),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO low_stock_alerts (id, item_id, item_type, item_name, category, current_quantity, minimum_quantity, unit, alert_level, expiry_date, related_menu_items, is_resolved, resolved_at, resolved_by, created_at, updated_at) VALUES
(1, 8, 'inventory', 'COOKING OIL', 'Oils', 4.00, 10.00, 'L', 'critical', '2025-12-27', 'PREJOCNICEMS_STEAX', 0, NULL, NULL, '2025-10-22 17:45:01', '2025-10-22 17:45:01'),
(2, 9, 'inventory', 'Chicken Breast', 'Proteins', 5.00, 10.00, 'kg', 'critical', '2025-12-27', 'PREJOCNICEMS_STEAX', 0, NULL, NULL, '2025-10-22 17:45:01', '2025-10-22 17:45:01'),
(3, 10, 'menu', 'STEAK', 'Proteins', 0.00, 5.00, 'portions', 'out_of_stock', NULL, 'STEAK', 0, NULL, NULL, '2025-10-22 17:45:01', '2025-10-22 17:45:01');

-- Table: menu_items
CREATE TABLE menu_items (
    id INT(11) NOT NULL,
    recipe_id INT(11) NOT NULL,
    menu_name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    recipe_cost DECIMAL(10,2) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    schedule_days SET('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL DEFAULT 'Monday',
    production_quantity INT(11) NOT NULL,
    production_unit VARCHAR(50) NOT NULL DEFAULT 'servings',
    total_cost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_revenue DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_profit DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    initial_quantity INT(11) NOT NULL DEFAULT 0,
    current_stock INT(11) NOT NULL DEFAULT 0,
    sold_quantity INT(11) NOT NULL DEFAULT 0,
    sold_today INT(11) NOT NULL DEFAULT 0,
    availability TINYINT(1) NOT NULL DEFAULT 1,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    date_created DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_stock_update DATETIME DEFAULT CURRENT_TIMESTAMP,
    user_id INT(11) NOT NULL,
    PRIMARY KEY (id)
);

INSERT INTO menu_items (id, recipe_id, menu_name, category, recipe_cost, price, description, schedule_days, production_quantity, production_unit, total_cost, total_revenue, total_profit, initial_quantity, current_stock, sold_quantity, sold_today, availability, status, date_created, last_updated, last_stock_update, user_id) VALUES
(8, 18, 'FABLOCHI OCEAN', 'Proteins', 7770.00, 30.00, NULL, 'Monday', 300, 'servings', 0.00, 0.00, 0.00, 300, 297, 3, 0, 1, 'active', '2025-10-22 16:21:07', '2025-10-22 22:45:26', '2025-10-22 22:45:26', 2),
(10, 19, 'STEAK', 'Proteins', 425.00, 60.00, NULL, 'Monday', 10, 'portions', 0.00, 0.00, 0.00, 10, 0, 15, 0, 0, 'active', '2025-10-27 17:11:01', '2025-10-27 17:16:17', '2025-10-27 17:16:17', 2);

-- Table: menu_stock_log
CREATE TABLE menu_stock_log (
    id INT(11) NOT NULL,
    menu_item_id INT(11) NOT NULL,
    user_id INT(11) NOT NULL,
    action ENUM('order_decrease', 'stock_update', 'manual_adjust') NOT NULL,
    quantity_change INT(11) NOT NULL,
    new_stock INT(11),
    reason TEXT,
    order_id INT(11) DEFAULT NULL,
    action_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Table: orders
CREATE TABLE orders (
    id INT(11) NOT NULL,
    order_date DATE NOT NULL,
    details JSON NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','complete') DEFAULT 'completed',
    user_id INT(11) NOT NULL,
    date_created DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO orders (id, order_date, details, total, status, user_id, date_created, last_updated) VALUES
(23, '2025-10-25', '{"menu_id":10,"menu_name":"STEAK","quantity":10,"price":60}', 600.00, 'completed', 2, '2025-10-22 17:11:11', '2025-10-22 17:11:11'),
(24, '2025-10-25', '{"menu_id":10,"menu_name":"STEAK","quantity":3,"price":60}', 100.00, 'completed', 2, '2025-10-22 17:16:11', '2025-10-22 17:16:11'),
(25, '2025-10-25', '{"menu_id":8,"menu_name":"TRECOUNCER","quantity":1,"price":30}', 120.00, 'completed', 2, '2025-10-22 22:45:20', '2025-10-22 22:45:20'),
(26, '2025-10-25', '{"menu_id":8,"menu_name":"TRECOUNCER","quantity":1,"price":30}', 130.00, 'completed', 2, '2025-10-22 22:43:24', '2025-10-22 22:43:24'),
(27, '2025-10-25', '{"menu_id":8,"menu_name":"TRECOUNCER","quantity":1,"price":30}', 130.00, 'completed', 2, '2025-10-22 22:43:26', '2025-10-22 22:43:26');

-- Table: order_log
CREATE TABLE order_log (
    id INT(11) NOT NULL,
    order_id INT(11) NOT NULL,
    status_id INT(11) NOT NULL,
    action ENUM('create','update','delete') NOT NULL,
    details JSON NOT NULL,
    action_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Table: recipes
CREATE TABLE recipes (
    id INT(11) NOT NULL,
    user_id INT(11),
    recipe_name VARCHAR(255) NOT NULL,
    category VARCHAR(60) NOT NULL,
    cost DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2),
    ingredients JSON NOT NULL,
    date_created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_updated DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status ENUM('active','inactive') DEFAULT 'active',
    PRIMARY KEY (id)
);

INSERT INTO recipes (id, user_id, recipe_name, category, cost, selling_price, ingredients, date_created, last_updated, status) VALUES
(18, 2, 'FRIEDCHICKEN', 'Proteins', 7770.00, 10101.00, '[{"inventory_id":"7","item_name":"FLOUR","quantity":44.5,"unit":"kg","input_quantity":44.5,"input_unit":"kg","cost":60,"selling_price":78},{"inventory_id":"8","item_name":"COOKING OIL","quantity":40,"unit":"L","input_quantity":40,"input_unit":"L","cost":60,"selling_price":78},{"inventory_id":"9","item_name":"Chicken Breast","quantity":15,"unit":"kg","input_quantity":15,"input_unit":"kg","cost":180,"selling_price":234}]', '2025-10-22 16:20:14', '2025-10-22 16:20:14', 'active'),
(19, 2, 'STEAK', 'Proteins', 425.00, 552.50, '[{"inventory_id":"10","item_name":"PORKCHOP","quantity":1,"unit":"kg","input_quantity":1,"input_unit":"kg","cost":360,"selling_price":468},{"inventory_id":"8","item_name":"COOKING OIL","quantity":1,"unit":"L","input_quantity":1,"input_unit":"L","cost":60,"selling_price":78},{"inventory_id":"11","item_name":"COHOMA","quantity":1,"unit":"kg","input_quantity":1,"input_unit":"kg","cost":5,"selling_price":6.5}]', '2025-10-22 17:10:29', '2025-10-22 17:10:29', 'active'),
(20, 2, 'CHICKEN CURRY', 'Proteins', 2700.00, 3510.00, '[{"inventory_id":"9","item_name":"CHICKEN BREAST","quantity":10,"unit":"kg","input_quantity":10,"input_unit":"kg","cost":120,"selling_price":156},{"inventory_id":"8","item_name":"COOKING OIL","quantity":5,"unit":"L","input_quantity":5,"input_unit":"L","cost":300,"selling_price":390}]', '2025-10-22 17:22:38', '2025-10-22 17:22:38', 'active');

-- Table: recipe_history
CREATE TABLE recipe_history (
    id INT(11) NOT NULL,
    recipe_id INT(11),
    recipe_name VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    cost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    selling_price DECIMAL(10,2) DEFAULT 0.00,
    action VARCHAR(50) NOT NULL,
    action_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'completed',
    PRIMARY KEY (id)
);

-- Table: recipe_log
CREATE TABLE recipe_log (
    id INT(11) NOT NULL,
    recipe_id INT(11) NOT NULL,
    user_id INT(11) NOT NULL,
    recipe_name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    cost DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2),
    ingredients JSON NOT NULL,
    action ENUM('create','update','delete') NOT NULL,
    action_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active','inactive') DEFAULT 'active',
    PRIMARY KEY (id)
);

-- Table: sales
CREATE TABLE sales (
    id INT(11) NOT NULL,
    sale_date DATE NOT NULL,
    customer_type VARCHAR(50),
    customer_name VARCHAR(255),
    customer_contact VARCHAR(255),
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    amount_paid DECIMAL(10,2) NOT NULL,
    change_amount DECIMAL(10,2) NOT NULL,
    status ENUM('completed','pending','canceled') DEFAULT 'completed',
    notes TEXT,
    user_id INT(11) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Table: staff
CREATE TABLE staff (
    id INT(11) NOT NULL,
    staff_code VARCHAR(20) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    position VARCHAR(50) NOT NULL,
    daily_salary DECIMAL(10,2) NOT NULL,
    hire_date DATE NOT NULL,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO staff (id, staff_code, full_name, address, position, daily_salary, hire_date, status, created_at, updated_at) VALUES
(7, 'SIT646', 'Earl Vemz Van Diez', 'Polish-on-Sibonos Cebu City', 'Cleaner', 400.00, '2025-10-23', 'active', '2025-10-23 00:37:25', '2025-10-23 00:37:25'),
(8, 'SIT746b', 'Jean-Marie Mae Tanes', 'Tapa-mandad man-guro in', 'Head Chef', 700.00, '2005-10-23', 'active', '2025-10-23 00:38:15', '2025-10-23 00:38:15'),
(9, 'SIT742b', 'Zara-Mate Gouano', 'massage', 'Head Chef', 800.00, '2005-10-23', 'active', '2025-10-23 00:39:05', '2025-10-23 00:39:05'),
(10, 'SIT934', 'Exceeding Cedro', 'quees', 'Head Chef', 800.00, '2005-10-23', 'active', '2025-10-23 00:39:05', '2025-10-23 00:39:05'),
(11, 'SIT986', 'Charity Mae Espanallson Dave', 'Server', 'Server', 700.00, '2025-10-23', 'active', '2025-10-23 00:39:05', '2025-10-23 00:39:05');

-- Table: staff_attendance
CREATE TABLE staff_attendance (
    id INT(11) NOT NULL,
    staff_id INT(11) NOT NULL,
    work_date DATE NOT NULL,
    hours_worked DECIMAL(4,2) DEFAULT 0.00,
    overtime_hours DECIMAL(3,2) NOT NULL,
    daily_earnings DECIMAL(10,2) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO staff_attendance (id, staff_id, work_date, hours_worked, overtime_hours, daily_earnings, notes, created_at, updated_at) VALUES
(1, 1, '2025-10-16', 8.00, 2.00, 2250.00, NULL, '2025-10-16 17:05:09', '2025-10-16 17:05:09'),
(2, 2, '2025-10-16', 8.00, 2.00, 880.00, NULL, '2025-10-16 17:05:09', '2025-10-16 17:05:09'),
(3, 3, '2025-10-16', 8.00, 1.00, 1300.00, NULL, '2025-10-16 17:05:09', '2025-10-16 17:05:09'),
(4, 4, '2025-10-16', 8.00, 0.00, 980.00, NULL, '2025-10-16 17:05:09', '2025-10-16 17:05:09'),
(5, 5, '2025-10-16', 8.00, 13.50, 1300.00, NULL, '2025-10-16 17:05:09', '2025-10-16 17:05:09');

-- Table: staff_payments
CREATE TABLE staff_payments (
    id INT(11) NOT NULL,
    staff_id INT(11) NOT NULL,
    payment_date DATE NOT NULL,
    period_start DATE NOT NULL,
    period_end DATE NOT NULL,
    total_hours DECIMAL(10,2) DEFAULT 0.00,
    total_earnings DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash','bank_transfer','check') DEFAULT 'cash',
    payment_status ENUM('pending','completed') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- Table: stock_movements
CREATE TABLE stock_movements (
    id INT(11) NOT NULL,
    inventory_id INT(11),
    menu_item_id INT(11) NOT NULL,
    movement_type ENUM('in','out') NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit_cost DECIMAL(10,2) DEFAULT 0.00,
    total_cost DECIMAL(10,2) DEFAULT 0.00,
    previous_stock DECIMAL(10,2) NOT NULL,
    new_stock DECIMAL(10,2) NOT NULL,
    notes TEXT,
    created_by INT(11),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    item_type ENUM('inventory','menu') DEFAULT 'inventory',
    unit VARCHAR(20) DEFAULT 'pieces',
    user_id INT(11),
    PRIMARY KEY (id)
);

INSERT INTO stock_movements (id, inventory_id, menu_item_id, movement_type, quantity, unit_cost, total_cost, previous_stock, new_stock, notes, created_by, created_at, item_type, unit, user_id) VALUES
(1, 10, 10, 'in', 5.00, 0.00, 0.00, 0.00, 5.00, NULL, 2, '2025-10-22 17:11:37', 'menu', 'servings', 2);

-- Table: users
CREATE TABLE users (
    id INT(11) NOT NULL,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('Owner','Manager') NOT NULL,
    q1 VARCHAR(255),
    q2 VARCHAR(255),
    q3 VARCHAR(255),
    q4 VARCHAR(255),
    q5 VARCHAR(255),
    token VARCHAR(255),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

INSERT INTO users (id, username, password, role, q1, q2, q3, q4, q5, token, created_at) VALUES
(2, 'save', 'save', 'Owner', 'save', 'save', 'save', 'save', 'save', 'save', '2025-10-22 08:33:37');













ALTER TABLE inventory AUTO_INCREMENT = 1;
ALTER TABLE inventory_log AUTO_INCREMENT = 1;
ALTER TABLE menu_items AUTO_INCREMENT = 1;
ALTER TABLE menu_stock_log AUTO_INCREMENT = 1;
ALTER TABLE orders AUTO_INCREMENT = 1;
ALTER TABLE order_log AUTO_INCREMENT = 1;
ALTER TABLE recipes AUTO_INCREMENT = 1;
ALTER TABLE recipe_log AUTO_INCREMENT = 1;
ALTER TABLE recipe_history AUTO_INCREMENT = 1;
ALTER TABLE sales AUTO_INCREMENT = 1;









