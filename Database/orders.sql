-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2025 at 09:35 AM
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
(16, '2025-12-01', '[{\"menu_id\":\"3\",\"menu_name\":\"ROASTED CHICKEN\",\"quantity\":1,\"price\":50}]', 50.00, 'completed', 10, '2025-12-01 12:17:48', '2025-12-01 12:17:48', 'completed', '2025-12-01 04:17:55', 0, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
