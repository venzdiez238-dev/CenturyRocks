-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2025 at 10:10 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `century_rocks`
--

-- --------------------------------------------------------

--
-- Table structure for table `alert_history`
--

CREATE TABLE `alert_history` (
  `id` int(11) NOT NULL,
  `alert_id` int(11) NOT NULL,
  `action_type` enum('created','resolved','updated','dismissed') NOT NULL,
  `description` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alert_history`
--

INSERT INTO `alert_history` (`id`, `alert_id`, `action_type`, `description`, `user_id`, `created_at`) VALUES
(15, 15, 'created', 'Low stock alert generated automatically', 10, '2025-11-27 03:58:31');

-- --------------------------------------------------------

--
-- Table structure for table `expiry_discard_log`
--

CREATE TABLE `expiry_discard_log` (
  `id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `discarded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `food_category` varchar(100) NOT NULL,
  `quantity` decimal(10,3) NOT NULL,
  `initial_quantity` decimal(10,2) DEFAULT 0.00,
  `unit` varchar(20) NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `date_received` date NOT NULL,
  `expiry_date` date NOT NULL,
  `minimum_stock` decimal(10,3) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `item_name`, `category`, `food_category`, `quantity`, `initial_quantity`, `unit`, `cost`, `selling_price`, `date_received`, `expiry_date`, `minimum_stock`, `user_id`, `created_at`) VALUES
(1, 'Chicke Leg', '', 'Proteins', 13.000, 45.00, 'kg', 220.00, 286.00, '2025-11-26', '2025-12-12', 10.000, 10, '2025-11-26 22:28:49'),
(2, 'Chicken Thigh', '', 'Proteins', 13.000, 45.00, 'kg', 240.00, 312.00, '2025-11-26', '2025-12-12', 10.000, 10, '2025-11-26 22:29:21'),
(3, 'Whole Chicken', '', 'Proteins', 14.000, 45.00, 'kg', 220.00, 286.00, '2025-11-26', '2025-12-12', 10.000, 10, '2025-11-26 22:29:46'),
(4, 'Cooking Oil', '', 'Oils', 18.250, 60.00, 'L', 80.00, 104.00, '2025-11-26', '2025-12-12', 10.000, 10, '2025-11-26 22:30:35'),
(5, 'Pork Boneless', '', 'Proteins', 10.000, 45.00, 'kg', 360.00, 468.00, '2025-11-26', '2025-12-12', 10.000, 10, '2025-11-26 22:31:34'),
(6, 'Pork Ribs', '', 'Proteins', 15.000, 45.00, 'kg', 270.00, 351.00, '2025-11-26', '2025-12-12', 10.000, 10, '2025-11-26 22:31:54'),
(7, 'Shrimp', '', 'Proteins', 12.000, 45.00, 'kg', 200.00, 260.00, '2025-11-26', '2025-12-12', 10.000, 10, '2025-11-26 22:32:21'),
(8, 'Butter', '', 'Oils', 14.000, 45.00, 'pcs', 100.00, 130.00, '2025-11-26', '2025-12-12', 10.000, 10, '2025-11-26 22:33:02'),
(9, 'Fish', '', 'Proteins', 14.000, 45.00, 'kg', 280.00, 364.00, '2025-11-26', '2025-12-12', 10.000, 10, '2025-11-26 22:33:34'),
(10, 'Garlic', '', 'Vegetables', 9.650, 30.00, 'kg', 120.00, 156.00, '2025-11-26', '2025-11-30', 10.000, 10, '2025-11-26 22:35:04'),
(11, 'Onions', '', 'Vegetables', 14.700, 45.00, 'kg', 120.00, 156.00, '2025-11-26', '2025-11-30', 10.000, 10, '2025-11-26 22:35:33'),
(12, 'KETCHUP', '', 'Condiments', 15.000, 45.00, 'bottle', 40.00, 52.00, '2025-11-27', '2025-11-25', 10.000, 10, '2025-11-27 03:19:15'),
(13, 'CABBAGE', '', 'Vegetables', 14.000, 42.00, 'kg', 50.00, 65.00, '2025-11-27', '2025-11-30', 10.000, 10, '2025-11-27 03:20:39'),
(14, 'CARROT', '', 'Vegetables', 14.500, 43.50, 'kg', 100.00, 156.00, '2025-11-27', '2025-11-30', 10.000, 10, '2025-11-27 03:21:36'),
(15, 'PATATAS', '', 'Vegetables', 15.000, 45.00, 'kg', 100.00, NULL, '2025-11-27', '2025-11-24', 10.000, 10, '2025-11-27 03:22:21'),
(16, 'PORK BELLY', '', 'Proteins', 15.000, 45.00, 'kg', 360.00, 468.00, '2025-11-27', '2025-11-21', 10.000, 10, '2025-11-27 03:23:19'),
(17, 'BLACK BEANS', '', 'Canned', 15.000, 45.00, 'pcs', 50.00, 75.00, '2025-11-27', '2025-11-01', 10.000, 10, '2025-11-27 03:24:21'),
(18, 'Soy Sauce', '', 'Condiments', 14.867, 44.60, 'bottle', 35.00, 45.50, '2025-11-27', '2025-12-02', 10.000, 10, '2025-11-27 03:25:29'),
(19, 'SUKA', '', 'Condiments', 15.000, 45.00, 'bottle', 40.00, NULL, '2025-11-27', '2025-11-15', 10.000, 10, '2025-11-27 03:26:15'),
(20, 'FLOUR', '', 'Bakery', 13.000, 42.00, 'kg', 60.00, 78.00, '2025-11-27', '2025-12-07', 10.000, 10, '2025-11-27 03:34:18'),
(21, 'MSG/VITSEN', '', 'Condiments', 15.000, 27.00, 'pcs', 5.00, 7.00, '2025-11-27', '2025-12-12', 10.000, 10, '2025-11-27 04:08:10');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_history`
--

CREATE TABLE `inventory_history` (
  `id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `previous_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) NOT NULL,
  `changed_by` varchar(100) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_history`
--

INSERT INTO `inventory_history` (`id`, `item_id`, `item_name`, `previous_status`, `new_status`, `changed_by`, `reason`, `notes`, `timestamp`) VALUES
(1, 1, 'Chicke Leg', 'In Stock', 'Disposed', 'System', 'Quality Issues', '', '2025-11-30 21:26:19'),
(2, 1, 'Chicke Leg', 'Disposed', 'In Stock', 'System', '', '', '2025-11-30 21:26:33'),
(3, 1, 'Chicke Leg', 'In Stock', 'In Stock', 'System', '', '', '2025-11-30 21:27:14'),
(4, 1, 'Chicke Leg', 'In Stock', 'Permanently Disposed', 'System', 'Quality Issues', '', '2025-11-30 21:35:06'),
(5, 10, 'Garlic', 'In Stock', 'Permanently Disposed', 'System', 'Expired', '', '2025-12-01 03:16:55'),
(6, 19, 'SUKA', 'In Stock', 'Permanently Disposed', 'System', 'Overstock', '', '2025-12-01 03:37:49'),
(7, 2, 'Chicken Thigh', 'In Stock', 'Permanently Disposed', 'System', 'Overstock', '', '2025-12-01 05:38:01');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_log`
--

CREATE TABLE `inventory_log` (
  `id` int(11) NOT NULL,
  `inventory_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `action` enum('add','deduct','update') NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `low_stock_alerts`
--

CREATE TABLE `low_stock_alerts` (
  `id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_type` enum('inventory','menu') NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `current_quantity` decimal(10,2) NOT NULL,
  `minimum_quantity` decimal(10,2) NOT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `alert_level` enum('critical','low','out_of_stock','expiring') NOT NULL,
  `expiry_date` date DEFAULT NULL,
  `related_menus` text DEFAULT NULL,
  `is_resolved` tinyint(1) DEFAULT 0,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `resolved_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `low_stock_alerts`
--

INSERT INTO `low_stock_alerts` (`id`, `item_id`, `item_type`, `item_name`, `category`, `current_quantity`, `minimum_quantity`, `unit`, `alert_level`, `expiry_date`, `related_menus`, `is_resolved`, `resolved_at`, `resolved_by`, `created_at`, `updated_at`) VALUES
(15, 10, 'inventory', 'Garlic', '', 9.65, 10.00, 'kg', 'expiring', '2025-11-30', 'PORK ADOBO, Buttered Shrimp', 0, NULL, NULL, '2025-11-27 03:58:31', '2025-11-27 03:58:31');

-- --------------------------------------------------------

--
-- Table structure for table `menu_disposal_history`
--

CREATE TABLE `menu_disposal_history` (
  `id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `menu_name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `disposed_quantity` int(11) NOT NULL,
  `disposal_reason` text DEFAULT NULL,
  `cost_per_unit` decimal(10,2) NOT NULL,
  `total_loss` decimal(10,2) NOT NULL,
  `disposed_at` datetime DEFAULT current_timestamp(),
  `disposed_by` int(11) NOT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_disposal_history`
--

INSERT INTO `menu_disposal_history` (`id`, `menu_item_id`, `menu_name`, `category`, `disposed_quantity`, `disposal_reason`, `cost_per_unit`, `total_loss`, `disposed_at`, `disposed_by`, `notes`) VALUES
(1, 1, 'SINIGANG BABOY', 'Proteins', 1, 'spoiled', 41.30, 41.30, '2025-12-01 13:29:11', 10, ''),
(2, 3, 'ROASTED CHICKEN', 'Proteins', 11, 'spoiled', 20.00, 220.00, '2025-12-01 13:29:39', 10, ''),
(3, 5, 'CHICKEN ASADO', 'Proteins', 5, 'spoiled', 25.50, 127.50, '2025-12-01 13:31:16', 10, ''),
(4, 2, 'Fried Chicken', 'Proteins', 20, 'spoiled', 29.00, 580.00, '2025-12-01 13:32:05', 10, ''),
(5, 7, 'Buttered Shrimp', 'Proteins', 10, 'spoiled', 38.50, 385.00, '2025-12-01 13:33:28', 10, ''),
(6, 4, 'FRIED FISH', 'Proteins', 10, 'overstock', 24.00, 240.00, '2025-12-01 13:35:16', 10, '');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `menu_name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `recipe_cost` decimal(10,2) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `schedule_days` longtext NOT NULL,
  `production_quantity` int(11) NOT NULL DEFAULT 1,
  `production_unit` varchar(50) NOT NULL DEFAULT 'servings',
  `total_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_revenue` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_profit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `initial_quantity` int(11) NOT NULL DEFAULT 0,
  `minimum_stock` int(11) DEFAULT 10,
  `current_stock` int(11) NOT NULL DEFAULT 0,
  `sold_quantity` int(11) NOT NULL DEFAULT 0,
  `sold_today` int(11) NOT NULL DEFAULT 0,
  `availability` tinyint(1) NOT NULL DEFAULT 1,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `date_created` datetime DEFAULT current_timestamp(),
  `last_updated` datetime DEFAULT current_timestamp(),
  `last_stock_update` datetime DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL,
  `disposed_at` datetime DEFAULT NULL,
  `disposal_reason` varchar(500) DEFAULT NULL,
  `disposal_loss` decimal(10,2) DEFAULT NULL,
  `disposal_quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `recipe_id`, `menu_name`, `category`, `recipe_cost`, `price`, `description`, `schedule_days`, `production_quantity`, `production_unit`, `total_cost`, `total_revenue`, `total_profit`, `initial_quantity`, `minimum_stock`, `current_stock`, `sold_quantity`, `sold_today`, `availability`, `status`, `date_created`, `last_updated`, `last_stock_update`, `user_id`, `disposed_at`, `disposal_reason`, `disposal_loss`, `disposal_quantity`) VALUES
(1, 7, 'SINIGANG BABOY', 'Proteins', 826.00, 50.00, '', '[\"monday\",\"wednesday\",\"friday\"]', 20, 'servings', 0.00, 0.00, 0.00, 20, 10, 19, 1, 0, 1, '', '2025-11-27 11:52:50', '2025-11-27 11:52:50', '2025-11-27 11:52:50', 10, '2025-12-01 13:29:11', 'spoiled', 41.30, 1),
(2, 2, 'Fried Chicken', 'Proteins', 580.00, 30.00, '', '[\"saturday\",\"sunday\"]', 20, 'servings', 0.00, 0.00, 0.00, 20, 10, 0, 20, 0, 0, '', '2025-11-27 11:54:14', '2025-11-27 11:54:14', '2025-11-27 11:54:14', 10, '2025-12-01 13:32:05', 'spoiled', 580.00, 20),
(3, 6, 'ROASTED CHICKEN', 'Proteins', 300.00, 50.00, '', '[\"monday\",\"tuesday\",\"wednesday\",\"thursday\",\"friday\"]', 15, 'servings', 0.00, 0.00, 0.00, 15, 10, 0, 15, 0, 0, '', '2025-11-27 11:55:38', '2025-11-27 11:55:38', '2025-12-01 12:17:48', 10, '2025-12-01 13:29:39', 'spoiled', 220.00, 11),
(4, 5, 'FRIED FISH', 'Proteins', 360.00, 25.00, '', '[\"tuesday\",\"thursday\"]', 15, 'servings', 0.00, 0.00, 0.00, 15, 10, 5, 10, 0, 0, '', '2025-11-27 11:55:59', '2025-11-27 11:55:59', '2025-11-27 15:00:03', 10, '2025-12-01 13:35:16', 'overstock', 240.00, 10),
(5, 4, 'CHICKEN ASADO', 'Proteins', 510.00, 30.00, '', '[\"monday\",\"tuesday\",\"wednesday\",\"thursday\",\"friday\"]', 20, 'servings', 0.00, 0.00, 0.00, 20, 10, 0, 21, 0, 0, '', '2025-11-27 11:56:27', '2025-11-27 11:56:27', '2025-12-01 11:35:13', 10, '2025-12-01 13:31:16', 'spoiled', 127.50, 5),
(6, 3, 'PORK ADOBO', 'Proteins', 756.67, 60.00, '', '[\"monday\",\"tuesday\",\"wednesday\",\"thursday\",\"friday\",\"saturday\",\"sunday\"]', 15, 'servings', 0.00, 0.00, 0.00, 15, 10, 11, 4, 0, 1, 'active', '2025-11-27 11:56:51', '2025-11-27 11:56:51', '2025-12-01 11:19:14', 10, NULL, NULL, NULL, NULL),
(7, 1, 'Buttered Shrimp', 'Proteins', 770.00, 40.00, '', '[\"saturday\",\"sunday\"]', 20, 'servings', 0.00, 0.00, 0.00, 20, 10, 10, 10, 0, 0, '', '2025-11-27 11:58:08', '2025-11-27 11:58:08', '2025-11-27 11:58:08', 10, '2025-12-01 13:33:28', 'spoiled', 385.00, 10),
(8, 8, 'adobo baboyyy', 'Proteins', 500.00, 55.00, '', '[\"monday\",\"tuesday\",\"wednesday\",\"thursday\",\"friday\",\"saturday\",\"sunday\"]', 12, 'servings', 0.00, 0.00, 0.00, 12, 10, 11, 1, 0, 1, 'active', '2025-12-01 15:53:09', '2025-12-01 15:53:09', '2025-12-01 16:43:26', 10, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `menu_stock_log`
--

CREATE TABLE `menu_stock_log` (
  `id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` enum('order_deduct','stock_update','manual_adjust') NOT NULL,
  `quantity_change` int(11) NOT NULL,
  `previous_stock` int(11) NOT NULL,
  `new_stock` int(11) NOT NULL,
  `reason` text DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `action_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `ID` int(11) NOT NULL,
  `order_date` date NOT NULL,
  `details` longtext NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','completed','cancelled') DEFAULT 'completed',
  `user_id` int(11) NOT NULL,
  `date_created` datetime DEFAULT current_timestamp(),
  `last_updated` datetime DEFAULT current_timestamp(),
  `payment_status` enum('pending','completed','canceled') DEFAULT 'pending',
  `status_updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `receipt_printed` tinyint(1) DEFAULT 0,
  `amount_paid` decimal(10,2) DEFAULT NULL,
  `change_amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`ID`, `order_date`, `details`, `total`, `status`, `user_id`, `date_created`, `last_updated`, `payment_status`, `status_updated_at`, `receipt_printed`, `amount_paid`, `change_amount`, `payment_method`) VALUES
(1, '2025-11-27', '[{\"menu_id\":\"5\",\"menu_name\":\"CHICKEN ASADO\",\"quantity\":1,\"price\":30}]', 30.00, 'completed', 10, '2025-11-27 12:20:26', '2025-11-27 12:20:26', 'canceled', '2025-11-27 04:20:26', 0, NULL, NULL, NULL),
(2, '2025-11-27', '[{\"menu_id\":\"4\",\"menu_name\":\"FRIED FISH\",\"quantity\":1,\"price\":25}]', 25.00, 'completed', 10, '2025-11-27 12:20:41', '2025-11-27 12:20:41', 'pending', '2025-11-27 04:20:41', 0, NULL, NULL, NULL),
(3, '2025-11-27', '[{\"menu_id\":\"3\",\"menu_name\":\"ROASTED CHICKEN\",\"quantity\":1,\"price\":50}]', 50.00, 'completed', 10, '2025-11-27 12:20:47', '2025-11-27 12:20:47', 'completed', '2025-11-27 04:20:47', 0, NULL, NULL, NULL),
(4, '2025-11-27', '[{\"menu_id\":\"5\",\"menu_name\":\"CHICKEN ASADO\",\"quantity\":5,\"price\":30}]', 150.00, 'completed', 10, '2025-11-27 15:35:19', '2025-11-27 15:35:19', 'completed', '2025-11-27 07:35:57', 0, NULL, NULL, NULL),
(5, '2025-11-30', '[{\"menu_id\":\"5\",\"menu_name\":\"CHICKEN ASADO\",\"quantity\":5,\"price\":30}]', 150.00, 'completed', 10, '2025-12-01 02:12:39', '2025-12-01 02:12:39', 'completed', '2025-11-30 18:12:39', 0, NULL, NULL, NULL),
(6, '2025-11-30', '[{\"menu_id\":\"5\",\"menu_name\":\"CHICKEN ASADO\",\"quantity\":1,\"price\":30}]', 30.00, 'completed', 10, '2025-12-01 02:13:24', '2025-12-01 02:13:24', 'completed', '2025-11-30 18:13:43', 0, NULL, NULL, NULL),
(7, '2025-11-30', '[{\"menu_id\":\"6\",\"menu_name\":\"PORK ADOBO\",\"quantity\":1,\"price\":60}]', 60.00, 'completed', 10, '2025-12-01 02:14:13', '2025-12-01 02:14:13', 'pending', '2025-11-30 18:14:13', 0, NULL, NULL, NULL),
(8, '2025-11-30', '[{\"menu_id\":\"6\",\"menu_name\":\"PORK ADOBO\",\"quantity\":1,\"price\":60},{\"menu_id\":\"3\",\"menu_name\":\"ROASTED CHICKEN\",\"quantity\":1,\"price\":50}]', 110.00, 'completed', 10, '2025-12-01 02:46:01', '2025-12-01 02:46:01', 'completed', '2025-11-30 18:47:42', 0, NULL, NULL, NULL),
(9, '2025-11-30', '[{\"menu_id\":\"5\",\"menu_name\":\"CHICKEN ASADO\",\"quantity\":1,\"price\":30}]', 30.00, 'completed', 10, '2025-12-01 03:07:13', '2025-12-01 03:07:13', 'completed', '2025-11-30 19:07:37', 0, NULL, NULL, NULL),
(10, '2025-11-30', '[{\"menu_id\":\"5\",\"menu_name\":\"CHICKEN ASADO\",\"quantity\":1,\"price\":30}]', 30.00, 'completed', 10, '2025-12-01 03:10:58', '2025-12-01 03:10:58', 'pending', '2025-11-30 19:10:58', 0, NULL, NULL, NULL),
(11, '2025-11-30', '[{\"menu_id\":\"6\",\"menu_name\":\"PORK ADOBO\",\"quantity\":1,\"price\":60}]', 60.00, 'completed', 10, '2025-12-01 05:20:13', '2025-12-01 05:20:13', 'completed', '2025-11-30 21:20:42', 0, NULL, NULL, NULL),
(12, '2025-12-01', '[{\"menu_id\":\"5\",\"menu_name\":\"CHICKEN ASADO\",\"quantity\":1,\"price\":30}]', 30.00, 'completed', 10, '2025-12-01 11:14:23', '2025-12-01 11:14:23', 'completed', '2025-12-01 03:14:37', 0, NULL, NULL, NULL),
(13, '2025-12-01', '[{\"menu_id\":\"5\",\"menu_name\":\"CHICKEN ASADO\",\"quantity\":1,\"price\":30},{\"menu_id\":\"3\",\"menu_name\":\"ROASTED CHICKEN\",\"quantity\":1,\"price\":50}]', 80.00, 'completed', 10, '2025-12-01 11:15:27', '2025-12-01 11:15:27', 'completed', '2025-12-01 03:15:48', 0, NULL, NULL, NULL),
(14, '2025-12-01', '[{\"menu_id\":\"6\",\"menu_name\":\"PORK ADOBO\",\"quantity\":1,\"price\":60}]', 60.00, 'completed', 10, '2025-12-01 11:19:14', '2025-12-01 11:19:14', 'completed', '2025-12-01 03:19:14', 0, NULL, NULL, NULL),
(15, '2025-12-01', '[{\"menu_id\":\"5\",\"menu_name\":\"CHICKEN ASADO\",\"quantity\":1,\"price\":30}]', 30.00, 'completed', 10, '2025-12-01 11:35:13', '2025-12-01 11:35:13', 'completed', '2025-12-01 03:35:52', 0, NULL, NULL, NULL),
(16, '2025-12-01', '[{\"menu_id\":\"3\",\"menu_name\":\"ROASTED CHICKEN\",\"quantity\":1,\"price\":50}]', 50.00, 'completed', 10, '2025-12-01 12:17:48', '2025-12-01 12:17:48', 'completed', '2025-12-01 04:17:55', 0, NULL, NULL, NULL),
(17, '2025-12-01', '[{\"menu_id\":\"8\",\"menu_name\":\"adobo baboyyy\",\"quantity\":1,\"price\":\"55.00\"}]', 55.00, 'completed', 10, '2025-12-01 16:43:26', '2025-12-01 16:43:26', 'pending', '2025-12-01 08:43:26', 0, 100.00, 45.00, 'cash');

-- --------------------------------------------------------

--
-- Table structure for table `order_log`
--

CREATE TABLE `order_log` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` enum('create','update','delete','status_change') NOT NULL,
  `details` longtext NOT NULL,
  `action_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `recipe_name` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `ingredients` longtext NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `last_updated` datetime NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`id`, `user_id`, `recipe_name`, `category`, `cost`, `selling_price`, `ingredients`, `date_created`, `last_updated`, `status`) VALUES
(2, NULL, 'Fried Chicken', 'Proteins', 580.00, 754.00, '[{\"inventory_id\":\"2\",\"item_name\":\"Chicken Thigh\",\"quantity\":2,\"unit\":\"kg\",\"input_quantity\":2,\"input_unit\":\"kg\",\"cost\":240,\"selling_price\":312},{\"inventory_id\":\"20\",\"item_name\":\"FLOUR\",\"quantity\":1,\"unit\":\"kg\",\"input_quantity\":1,\"input_unit\":\"kg\",\"cost\":60,\"selling_price\":78},{\"inventory_id\":\"4\",\"item_name\":\"Cooking Oil\",\"quantity\":0.5,\"unit\":\"L\",\"input_quantity\":500,\"input_unit\":\"ml\",\"cost\":80,\"selling_price\":104}]', '2025-11-27 11:37:25', '2025-11-27 11:37:25', 'active'),
(3, NULL, 'PORK ADOBO', 'Proteins', 756.67, 983.67, '[{\"inventory_id\":\"5\",\"item_name\":\"Pork Boneless\",\"quantity\":2,\"unit\":\"kg\",\"input_quantity\":2,\"input_unit\":\"kg\",\"cost\":360,\"selling_price\":468},{\"inventory_id\":\"4\",\"item_name\":\"Cooking Oil\",\"quantity\":0.25,\"unit\":\"L\",\"input_quantity\":250,\"input_unit\":\"ml\",\"cost\":80,\"selling_price\":104},{\"inventory_id\":\"18\",\"item_name\":\"Soy Sauce\",\"quantity\":0.13333333333333333,\"unit\":\"bottle\",\"input_quantity\":100,\"input_unit\":\"ml\",\"cost\":35,\"selling_price\":45.5},{\"inventory_id\":\"10\",\"item_name\":\"Garlic\",\"quantity\":0.1,\"unit\":\"kg\",\"input_quantity\":100,\"input_unit\":\"g\",\"cost\":120,\"selling_price\":156}]', '2025-11-27 11:41:17', '2025-11-27 11:41:17', 'active'),
(4, NULL, 'CHICKEN ASADO', 'Proteins', 510.00, 663.00, '[{\"inventory_id\":\"1\",\"item_name\":\"Chicke Leg\",\"quantity\":2,\"unit\":\"kg\",\"input_quantity\":2,\"input_unit\":\"kg\",\"cost\":220,\"selling_price\":286},{\"inventory_id\":\"14\",\"item_name\":\"CARROT\",\"quantity\":0.5,\"unit\":\"kg\",\"input_quantity\":500,\"input_unit\":\"g\",\"cost\":100,\"selling_price\":156},{\"inventory_id\":\"4\",\"item_name\":\"Cooking Oil\",\"quantity\":0.25,\"unit\":\"L\",\"input_quantity\":250,\"input_unit\":\"ml\",\"cost\":80,\"selling_price\":104}]', '2025-11-27 11:44:03', '2025-11-27 11:44:03', 'active'),
(5, NULL, 'FRIED FISH', 'Proteins', 360.00, 468.00, '[{\"inventory_id\":\"9\",\"item_name\":\"Fish\",\"quantity\":1,\"unit\":\"kg\",\"input_quantity\":1,\"input_unit\":\"kg\",\"cost\":280,\"selling_price\":364},{\"inventory_id\":\"4\",\"item_name\":\"Cooking Oil\",\"quantity\":1,\"unit\":\"L\",\"input_quantity\":1,\"input_unit\":\"L\",\"cost\":80,\"selling_price\":104}]', '2025-11-27 11:47:08', '2025-11-27 11:47:08', 'active'),
(6, NULL, 'ROASTED CHICKEN', 'Proteins', 300.00, 390.00, '[{\"inventory_id\":\"3\",\"item_name\":\"Whole Chicken\",\"quantity\":1,\"unit\":\"kg\",\"input_quantity\":1,\"input_unit\":\"kg\",\"cost\":220,\"selling_price\":286},{\"inventory_id\":\"4\",\"item_name\":\"Cooking Oil\",\"quantity\":1,\"unit\":\"L\",\"input_quantity\":1,\"input_unit\":\"L\",\"cost\":80,\"selling_price\":104}]', '2025-11-27 11:48:32', '2025-11-27 11:48:32', 'active'),
(7, NULL, 'SINIGANG BABOY', 'Proteins', 826.00, 1073.80, '[{\"inventory_id\":\"5\",\"item_name\":\"Pork Boneless\",\"quantity\":2,\"unit\":\"kg\",\"input_quantity\":2,\"input_unit\":\"kg\",\"cost\":360,\"selling_price\":468},{\"inventory_id\":\"4\",\"item_name\":\"Cooking Oil\",\"quantity\":0.25,\"unit\":\"L\",\"input_quantity\":250,\"input_unit\":\"ml\",\"cost\":80,\"selling_price\":104},{\"inventory_id\":\"13\",\"item_name\":\"CABBAGE\",\"quantity\":1,\"unit\":\"kg\",\"input_quantity\":1,\"input_unit\":\"kg\",\"cost\":50,\"selling_price\":65},{\"inventory_id\":\"11\",\"item_name\":\"Onions\",\"quantity\":0.3,\"unit\":\"kg\",\"input_quantity\":300,\"input_unit\":\"g\",\"cost\":120,\"selling_price\":156}]', '2025-11-27 11:50:26', '2025-11-27 11:50:26', 'active'),
(8, NULL, 'adobo baboyyy', 'Proteins', 500.00, 0.00, '[{\"inventory_id\":\"5\",\"item_name\":\"Pork Boneless\",\"quantity\":1,\"unit\":\"kg\",\"input_quantity\":1,\"input_unit\":\"kg\",\"cost\":360,\"selling_price\":468},{\"inventory_id\":\"4\",\"item_name\":\"Cooking Oil\",\"quantity\":1,\"unit\":\"L\",\"input_quantity\":1,\"input_unit\":\"L\",\"cost\":80,\"selling_price\":104},{\"inventory_id\":\"20\",\"item_name\":\"FLOUR\",\"quantity\":1,\"unit\":\"kg\",\"input_quantity\":1,\"input_unit\":\"kg\",\"cost\":60,\"selling_price\":78}]', '2025-12-01 13:57:36', '2025-12-01 13:57:36', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `recipe_history`
--

CREATE TABLE `recipe_history` (
  `id` int(11) NOT NULL,
  `recipe_id` int(11) DEFAULT NULL,
  `recipe_name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT 0.00,
  `selling_price` decimal(10,2) DEFAULT 0.00,
  `action` varchar(50) NOT NULL,
  `action_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recipe_log`
--

CREATE TABLE `recipe_log` (
  `id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipe_name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `ingredients` text NOT NULL,
  `action` enum('create','update','delete') NOT NULL,
  `action_date` datetime DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `sale_date` date NOT NULL,
  `customer_type` varchar(50) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_contact` varchar(255) DEFAULT NULL,
  `items` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `change_amount` decimal(10,2) NOT NULL,
  `status` enum('completed','pending','cancelled') DEFAULT 'completed',
  `notes` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `staff_code` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `position` varchar(50) NOT NULL,
  `daily_salary` decimal(10,2) NOT NULL,
  `hire_date` date NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `staff_code`, `full_name`, `address`, `position`, `daily_salary`, `hire_date`, `status`, `created_at`, `updated_at`) VALUES
(7, 'STF646', 'Earl Venz Ivan Diez', 'Poblacion Sibonga Cebu City', 'Cleaner', 400.00, '2025-10-23', 'active', '2025-10-22 16:37:25', '2025-10-22 16:37:25'),
(8, 'STF446', 'Jeannette Mae Flores', 'Taga manatad man guro ni', 'Head Chef', 700.00, '2025-10-23', 'active', '2025-10-22 16:38:15', '2025-10-22 16:38:15'),
(9, 'STF921', 'Lyza Mae Toquero', 'qweqwe', 'Host', 600.00, '2025-10-23', 'active', '2025-10-22 16:38:44', '2025-10-22 16:38:44'),
(10, 'STF944', 'Excequiel Canen', 'qweq', 'Head Chef', 800.00, '2025-10-23', 'active', '2025-10-22 16:39:06', '2025-10-22 16:39:06'),
(11, 'STF965', 'Charity Mae Espantalleon', 'qwe', 'Server', 700.00, '2025-10-23', 'active', '2025-10-22 16:39:35', '2025-10-22 16:39:35');

-- --------------------------------------------------------

--
-- Table structure for table `staff_attendance`
--

CREATE TABLE `staff_attendance` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `work_date` date NOT NULL,
  `hours_worked` decimal(4,2) NOT NULL,
  `overtime_hours` decimal(4,2) DEFAULT 0.00,
  `daily_earnings` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_attendance`
--

INSERT INTO `staff_attendance` (`id`, `staff_id`, `work_date`, `hours_worked`, `overtime_hours`, `daily_earnings`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-10-16', 8.00, 2.00, 2250.00, NULL, '2025-10-16 09:05:09', '2025-10-16 09:05:09'),
(2, 2, '2025-10-16', 8.00, 0.00, 880.00, NULL, '2025-10-16 09:05:09', '2025-10-16 09:05:09'),
(3, 3, '2025-10-16', 8.00, 1.00, 1350.00, NULL, '2025-10-16 09:05:09', '2025-10-16 09:05:09'),
(4, 4, '2025-10-16', 8.00, 0.00, 980.00, NULL, '2025-10-16 09:05:09', '2025-10-16 09:05:09'),
(5, 5, '2025-10-16', 8.00, 1.50, 1300.00, NULL, '2025-10-16 09:05:09', '2025-10-16 09:05:09');

-- --------------------------------------------------------

--
-- Table structure for table `staff_payments`
--

CREATE TABLE `staff_payments` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  `period_start` date NOT NULL,
  `period_end` date NOT NULL,
  `total_hours` decimal(8,2) DEFAULT 0.00,
  `total_earnings` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','bank_transfer','check') DEFAULT 'cash',
  `payment_status` enum('pending','completed') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` int(11) NOT NULL,
  `inventory_id` int(11) DEFAULT NULL,
  `menu_item_id` int(11) DEFAULT NULL,
  `movement_type` enum('in','out') NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_cost` decimal(10,2) DEFAULT 0.00,
  `previous_stock` decimal(10,2) NOT NULL,
  `new_stock` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `item_type` enum('inventory','menu') DEFAULT 'inventory',
  `unit` varchar(20) DEFAULT 'pieces',
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `inventory_id`, `menu_item_id`, `movement_type`, `quantity`, `unit_cost`, `total_cost`, `previous_stock`, `new_stock`, `notes`, `created_by`, `created_at`, `item_type`, `unit`, `user_id`) VALUES
(22, 4, NULL, 'in', 3.00, 80.00, 240.00, 16.25, 19.25, 'RESTOCK 3 LITERS', NULL, '2025-11-27 04:14:53', 'inventory', '0', 10);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Owner','Manager','Staff') NOT NULL,
  `q1` varchar(255) DEFAULT NULL,
  `q2` varchar(255) DEFAULT NULL,
  `q3` varchar(255) DEFAULT NULL,
  `q4` varchar(255) DEFAULT NULL,
  `q5` varchar(255) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `q1`, `q2`, `q3`, `q4`, `q5`, `token`, `created_at`) VALUES
(10, 'Admin', 'Admin', 'Owner', 'Admin', 'Admin', 'Admin', 'Admin', 'Admin', 'Admin', '2025-11-26 22:05:40'),
(11, 'Staff', 'Staff', 'Staff', 'Staff', 'Staff', 'Staff', 'Staff', 'Staff', '', '2025-11-26 22:21:47'),
(12, 'Manager', 'Manager', 'Manager', 'Manager', 'Manager', 'Manager', 'Manager', 'Manager', '', '2025-11-26 23:28:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alert_history`
--
ALTER TABLE `alert_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expiry_discard_log`
--
ALTER TABLE `expiry_discard_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_history`
--
ALTER TABLE `inventory_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_log`
--
ALTER TABLE `inventory_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `low_stock_alerts`
--
ALTER TABLE `low_stock_alerts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_disposal_history`
--
ALTER TABLE `menu_disposal_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_item_id` (`menu_item_id`),
  ADD KEY `disposed_by` (`disposed_by`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_stock_log`
--
ALTER TABLE `menu_stock_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `order_log`
--
ALTER TABLE `order_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recipe_history`
--
ALTER TABLE `recipe_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recipe_log`
--
ALTER TABLE `recipe_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_attendance`
--
ALTER TABLE `staff_attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff_payments`
--
ALTER TABLE `staff_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alert_history`
--
ALTER TABLE `alert_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `expiry_discard_log`
--
ALTER TABLE `expiry_discard_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `inventory_history`
--
ALTER TABLE `inventory_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `inventory_log`
--
ALTER TABLE `inventory_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `low_stock_alerts`
--
ALTER TABLE `low_stock_alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `menu_disposal_history`
--
ALTER TABLE `menu_disposal_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `menu_stock_log`
--
ALTER TABLE `menu_stock_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `order_log`
--
ALTER TABLE `order_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `recipe_history`
--
ALTER TABLE `recipe_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `recipe_log`
--
ALTER TABLE `recipe_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `staff_attendance`
--
ALTER TABLE `staff_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `staff_payments`
--
ALTER TABLE `staff_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu_disposal_history`
--
ALTER TABLE `menu_disposal_history`
  ADD CONSTRAINT `menu_disposal_history_ibfk_1` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `menu_disposal_history_ibfk_2` FOREIGN KEY (`disposed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
