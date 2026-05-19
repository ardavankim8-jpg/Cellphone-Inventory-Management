-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 19, 2026 at 02:02 PM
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
-- Database: `cellphone_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `created_at`) VALUES
(1, 'Apple', '2026-05-19 11:48:42'),
(2, 'Samsung', '2026-05-19 11:48:42'),
(3, 'Xiaomi', '2026-05-19 11:48:42'),
(4, 'OPPO', '2026-05-19 11:48:42'),
(5, 'Vivo', '2026-05-19 11:48:42'),
(6, 'Huawei', '2026-05-19 11:48:42'),
(7, 'OnePlus', '2026-05-19 11:48:42'),
(8, 'Realme', '2026-05-19 11:48:42'),
(9, 'Nokia', '2026-05-19 11:48:42'),
(10, 'Sony', '2026-05-19 11:48:42');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Flagship', '2026-05-19 11:48:42'),
(2, 'Mid-Range', '2026-05-19 11:48:42'),
(3, 'Budget', '2026-05-19 11:48:42'),
(4, 'Gaming', '2026-05-19 11:48:42'),
(5, 'Foldable', '2026-05-19 11:48:42');

-- --------------------------------------------------------

--
-- Table structure for table `cellphones`
--

CREATE TABLE `cellphones` (
  `id` int(11) NOT NULL,
  `model_name` varchar(150) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `sku` varchar(100) NOT NULL,
  `color` varchar(50) DEFAULT NULL,
  `storage` varchar(50) DEFAULT NULL,
  `ram` varchar(50) DEFAULT NULL,
  `battery` varchar(50) DEFAULT NULL,
  `display` varchar(100) DEFAULT NULL,
  `os` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cost_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `low_stock_threshold` int(11) DEFAULT 5,
  `status` enum('active','discontinued','out_of_stock') DEFAULT 'active',
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cellphones`
--

INSERT INTO `cellphones` (`id`, `model_name`, `brand_id`, `category_id`, `supplier_id`, `sku`, `color`, `storage`, `ram`, `battery`, `display`, `os`, `price`, `cost_price`, `quantity`, `low_stock_threshold`, `status`, `description`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 'iPhone 15 Pro Max', 1, 1, 1, 'APL-15PM-256-BLK', 'Black Titanium', '256GB', '8GB', '4422mAh', '6.7\" Super Retina XDR', 'iOS 17', 89999.00, 75000.00, 15, 3, 'active', 'Apple flagship with A17 Pro chip', NULL, '2026-05-19 11:48:42', '2026-05-19 11:48:42'),
(2, 'iPhone 15', 1, 2, 1, 'APL-15-128-BLU', 'Blue', '128GB', '6GB', '3877mAh', '6.1\" Super Retina XDR', 'iOS 17', 59999.00, 50000.00, 20, 5, 'active', 'Apple iPhone 15 standard model', NULL, '2026-05-19 11:48:42', '2026-05-19 11:48:42'),
(3, 'Samsung Galaxy S24 Ultra', 2, 1, 2, 'SAM-S24U-512-GRY', 'Titanium Gray', '512GB', '12GB', '5000mAh', '6.8\" QHD+ Dynamic AMOLED', 'Android 14', 79999.00, 65000.00, 10, 3, 'active', 'Samsung flagship with S Pen', NULL, '2026-05-19 11:48:42', '2026-05-19 11:48:42'),
(4, 'Samsung Galaxy A55', 2, 2, 2, 'SAM-A55-256-BLU', 'Awesome Iceblue', '256GB', '8GB', '5000mAh', '6.6\" FHD+ Super AMOLED', 'Android 14', 24999.00, 19000.00, 35, 10, 'active', 'Samsung mid-ranger', NULL, '2026-05-19 11:48:42', '2026-05-19 11:48:42'),
(5, 'Xiaomi 14 Ultra', 3, 1, 3, 'XMI-14U-512-BLK', 'Black', '512GB', '16GB', '5300mAh', '6.73\" LTPO AMOLED', 'Android 14', 69999.00, 57000.00, 8, 3, 'active', 'Xiaomi flagship with Leica camera', NULL, '2026-05-19 11:48:42', '2026-05-19 11:48:42'),
(6, 'Xiaomi Redmi Note 13', 3, 3, 3, 'XMI-RN13-128-GRN', 'Forest Green', '128GB', '6GB', '5000mAh', '6.67\" AMOLED', 'Android 13', 9999.00, 7500.00, 50, 15, 'active', 'Budget-friendly Redmi phone', NULL, '2026-05-19 11:48:42', '2026-05-19 11:48:42'),
(7, 'OPPO Reno 12 Pro', 4, 2, 1, 'OPP-R12P-256-GLD', 'Gold', '256GB', '12GB', '5000mAh', '6.7\" AMOLED', 'Android 14', 29999.00, 23000.00, 25, 8, 'active', 'OPPO mid-range with AI features', NULL, '2026-05-19 11:48:42', '2026-05-19 11:48:42'),
(8, 'Vivo V30 Pro', 5, 2, 2, 'VIV-V30P-256-RED', 'Red', '256GB', '12GB', '5000mAh', '6.78\" AMOLED', 'Android 14', 27999.00, 21000.00, 18, 5, 'active', 'Vivo mid-range with great camera', NULL, '2026-05-19 11:48:42', '2026-05-19 11:48:42'),
(9, 'OnePlus 12', 7, 1, 3, 'OPL-12-256-GRN', 'Flowy Emerald', '256GB', '12GB', '5400mAh', '6.82\" LTPO AMOLED', 'Android 14', 54999.00, 45000.00, 12, 3, 'active', 'OnePlus flagship with Hasselblad camera', NULL, '2026-05-19 11:48:42', '2026-05-19 11:48:42'),
(10, 'Realme GT 6', 8, 2, 1, 'RLM-GT6-256-SLV', 'Fluid Silver', '256GB', '12GB', '5500mAh', '6.78\" AMOLED', 'Android 14', 22999.00, 17000.00, 30, 10, 'active', 'Realme performance mid-ranger', NULL, '2026-05-19 11:48:42', '2026-05-19 11:48:42');

-- --------------------------------------------------------

--
-- Stand-in structure for view `inventory_summary`
-- (See below for the actual view)
--
CREATE TABLE `inventory_summary` (
`id` int(11)
,`model_name` varchar(150)
,`brand` varchar(100)
,`category` varchar(100)
,`sku` varchar(100)
,`color` varchar(50)
,`storage` varchar(50)
,`price` decimal(10,2)
,`cost_price` decimal(10,2)
,`quantity` int(11)
,`low_stock_threshold` int(11)
,`status` enum('active','discontinued','out_of_stock')
,`stock_alert` varchar(9)
,`profit_margin` decimal(11,2)
,`total_value` decimal(20,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact_person`, `phone`, `email`, `address`, `created_at`) VALUES
(1, 'TechDistrib PH', 'Juan dela Cruz', '+63-912-345-6789', 'juan@techdistrib.ph', 'Cebu City, Philippines', '2026-05-19 11:48:42'),
(2, 'GadgetSource Inc.', 'Maria Santos', '+63-917-654-3210', 'maria@gadgetsource.com', 'Mandaue City, Philippines', '2026-05-19 11:48:42'),
(3, 'MobileHub Trading', 'Pedro Reyes', '+63-918-111-2222', 'pedro@mobilehub.ph', 'Lapu-Lapu City, Philippines', '2026-05-19 11:48:42');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `cellphone_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` enum('sale','restock','adjustment','return') NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `cellphone_id`, `user_id`, `type`, `quantity`, `unit_price`, `total_amount`, `notes`, `created_at`) VALUES
(1, 1, 1, 'restock', 15, 75000.00, 1125000.00, 'Initial stock', '2026-05-19 11:48:42'),
(2, 2, 1, 'restock', 20, 50000.00, 1000000.00, 'Initial stock', '2026-05-19 11:48:42'),
(3, 3, 1, 'sale', 2, 79999.00, 159998.00, 'Walk-in customer', '2026-05-19 11:48:42'),
(4, 6, 1, 'sale', 5, 9999.00, 49995.00, 'Online order batch', '2026-05-19 11:48:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@cellphone.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin', '2026-05-19 11:48:42', '2026-05-19 11:48:42'),
(2, 'denver', 'denverbentulan87@gmail.com', '$2y$12$Y5RhMkq36qKXfGoALrEcXOxCuZGuD7DyYe3UIB7YMdRyRW8FxA/8K', 'Denver Bentulan', 'staff', '2026-05-19 11:55:35', '2026-05-19 11:55:35');

-- --------------------------------------------------------

--
-- Structure for view `inventory_summary`
--
DROP TABLE IF EXISTS `inventory_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `inventory_summary`  AS SELECT `c`.`id` AS `id`, `c`.`model_name` AS `model_name`, `b`.`name` AS `brand`, `cat`.`name` AS `category`, `c`.`sku` AS `sku`, `c`.`color` AS `color`, `c`.`storage` AS `storage`, `c`.`price` AS `price`, `c`.`cost_price` AS `cost_price`, `c`.`quantity` AS `quantity`, `c`.`low_stock_threshold` AS `low_stock_threshold`, `c`.`status` AS `status`, CASE WHEN `c`.`quantity` <= `c`.`low_stock_threshold` THEN 'Low Stock' ELSE 'OK' END AS `stock_alert`, `c`.`price`- `c`.`cost_price` AS `profit_margin`, `c`.`quantity`* `c`.`price` AS `total_value` FROM ((`cellphones` `c` join `brands` `b` on(`c`.`brand_id` = `b`.`id`)) join `categories` `cat` on(`c`.`category_id` = `cat`.`id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `cellphones`
--
ALTER TABLE `cellphones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `brand_id` (`brand_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cellphone_id` (`cellphone_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cellphones`
--
ALTER TABLE `cellphones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cellphones`
--
ALTER TABLE `cellphones`
  ADD CONSTRAINT `cellphones_ibfk_1` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`),
  ADD CONSTRAINT `cellphones_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `cellphones_ibfk_3` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`cellphone_id`) REFERENCES `cellphones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
