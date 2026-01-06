-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 06, 2026 at 02:54 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','editor','viewer') NOT NULL DEFAULT 'viewer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin User', 'admin@example.com', '$2y$10$87qIL3ipbHIDR.A9YkB6ZO4vFv7QTy1zuDe0mGEKNNbppG9DMMxsu', 'superadmin', '2025-02-27 12:18:13');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Cycle Parts', 'Various parts and accessories for bicycles'),
(2, 'Auto Parts', 'Automotive spare parts and accessories'),
(3, 'Hydraulic Parts', 'Hydraulic system components'),
(4, 'Machine Tool Parts', 'Components for machine tools'),
(5, 'Sewing Machine Parts', 'Spare parts for sewing machines');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `change_quantity` int(11) DEFAULT NULL,
  `change_reason` varchar(255) DEFAULT NULL,
  `change_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `product_id`, `quantity`, `total_price`, `status`, `created_at`, `updated_at`) VALUES
(2, 10, 2, 1, 500.00, 'Completed', '2025-02-25 12:06:07', '2025-03-03 12:28:44'),
(3, 11, 3, 2, 1200.00, 'Shipped', '2025-02-25 12:06:07', '2025-02-25 12:06:07'),
(4, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:17:00', '2025-12-02 23:17:00'),
(5, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:17:00', '2025-12-02 23:17:00'),
(6, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:17:41', '2025-12-02 23:17:41'),
(7, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:17:41', '2025-12-02 23:17:41'),
(8, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:17:48', '2025-12-02 23:17:48'),
(9, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:17:48', '2025-12-02 23:17:48'),
(10, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:18:02', '2025-12-02 23:18:02'),
(11, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:18:02', '2025-12-02 23:18:02'),
(12, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:19:28', '2025-12-02 23:19:28'),
(13, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:19:28', '2025-12-02 23:19:28'),
(14, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:20:03', '2025-12-02 23:20:03'),
(15, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:20:03', '2025-12-02 23:20:03'),
(16, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:36:17', '2025-12-02 23:36:17'),
(17, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:36:17', '2025-12-02 23:36:17'),
(18, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:37:08', '2025-12-02 23:37:08'),
(19, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:37:08', '2025-12-02 23:37:08'),
(20, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:38:06', '2025-12-02 23:38:06'),
(21, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:38:06', '2025-12-02 23:38:06'),
(22, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:38:16', '2025-12-02 23:38:16'),
(23, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:38:16', '2025-12-02 23:38:16'),
(24, 13, 9, 10, 1000.00, 'Pending', '2025-12-02 23:39:05', '2025-12-02 23:39:05'),
(25, 13, 13, 10, 1500.00, 'Pending', '2025-12-02 23:39:05', '2025-12-02 23:39:05');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `hsn_code` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock_quantity`, `category_id`, `image_url`, `created_at`, `updated_at`, `hsn_code`) VALUES
(9, 'Mild Steel Kids Side Wheel Support, For Bicycle', 'Mild Steel Kids Side Wheel Support, For Bicycle', 100.00, 100000, 1, 'uploads/p2.webp', '2025-11-29 15:04:09', '2025-12-03 03:17:36', '1'),
(10, 'Mild Steel Kids Side Wheel Support, For Bicycle', 'Mild Steel Kids Side Wheel Support, For Bicycle', 8.00, 100000, 1, 'uploads/p1.webp', '2025-11-29 15:04:46', '2025-12-03 03:17:36', '1'),
(11, 'road bike headsets', 'road bike headsets', 8.00, 100000, 1, 'uploads/p3.webp', '2025-11-29 15:06:11', '2025-12-03 03:17:36', '1'),
(12, 'BAJAJ HELDING RUBBER', 'BAJAJ HELDING RUBBER', 20.00, 100000, 1, 'uploads/p4.webp', '2025-11-29 15:11:13', '2025-12-03 03:17:36', '1'),
(13, 'forging part', 'forging part', 150.00, 100000, 2, 'uploads/p5.webp', '2025-11-29 15:16:53', '2025-12-03 03:17:36', '2'),
(14, 'Bike auto part', 'Bike auto part', 70.00, 100000, 2, 'uploads/p6.webp', '2025-11-29 15:17:42', '2025-12-03 03:17:36', '2'),
(15, 'Gararri wheel', 'Gararri wheel', 150.00, 100000, 2, 'uploads/p7.webp', '2025-11-29 15:18:47', '2025-12-03 03:17:36', '2'),
(16, 'spare part', 'spare part', 100.00, 100000, 2, 'uploads/p8.webp', '2025-11-29 15:20:07', '2025-12-03 03:17:36', '2'),
(17, 'Hose fitting', 'Hose fitting', 50.00, 100000, 3, 'uploads/p9.jpg', '2025-11-29 15:27:58', '2025-12-03 03:17:36', '3'),
(18, 'Double male', 'Double male', 40.00, 100000, 3, 'uploads/p10.jpg', '2025-11-29 15:31:06', '2025-12-03 03:17:36', '3'),
(19, 'Hex male', 'Hex male', 40.00, 100000, 3, 'uploads/p11.jpg', '2025-11-29 15:31:42', '2025-12-03 03:17:36', '3'),
(20, 'Hex cap', 'Hex cap', 50.00, 100000, 3, 'uploads/p12.jpg', '2025-11-29 15:32:59', '2025-12-03 03:17:36', '3'),
(21, 'Lathe chuck', 'Lathe chuck', 450.00, 100000, 4, 'uploads/p9.webp', '2025-11-29 15:35:34', '2025-12-03 03:17:36', '5'),
(22, 'cnc machine part', 'cnc machine part', 150.00, 100000, 4, 'uploads/p16.webp', '2025-11-29 15:36:44', '2025-12-03 03:17:36', '5'),
(23, 'Atorse cnc', 'Atorse cnc', 150.00, 100000, 4, 'uploads/p17.webp', '2025-11-29 15:38:11', '2025-12-03 03:17:36', '5'),
(24, 'chuck', 'chuck', 200.00, 100000, 4, 'uploads/p18.webp', '2025-11-29 15:39:13', '2025-12-03 03:17:36', '5'),
(25, 'single bobbin case', 'single bobbin case', 50.00, 100000, 5, 'uploads/p19.webp', '2025-11-29 15:40:34', '2025-12-03 03:17:36', '6'),
(26, 'zipper sewing', 'zipper sewing', 70.00, 100000, 5, 'uploads/p20.webp', '2025-11-29 15:41:27', '2025-12-03 03:17:36', '6'),
(27, 'Maxbell Lockstitch Computer Flat Sewing Machine Parts', 'Maxbell Lockstitch Computer Flat Sewing Machine Parts', 100.00, 100000, 5, 'uploads/p21.webp', '2025-11-29 15:42:46', '2025-12-03 03:17:36', '6'),
(28, 'Zipper Foot Ultra Glide', 'Zipper Foot Ultra Glide', 80.00, 100000, 5, 'uploads/p22.webp', '2025-11-29 15:44:19', '2025-12-03 03:17:36', '6');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `smtp_host` varchar(255) NOT NULL,
  `smtp_port` int(11) NOT NULL,
  `smtp_user` varchar(255) NOT NULL,
  `smtp_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `company_name`, `email`, `phone`, `address`, `smtp_host`, `smtp_port`, `smtp_user`, `smtp_password`) VALUES
(1, 'CH Industries', 'admin@chindustries.com', '1234567890', '123 Street, City', 'smtp.example.com', 587, 'smtp_user', 'smtp_pass');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile_number` varchar(15) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `mobile_number`, `password_hash`, `created_at`, `otp_code`, `otp_expiry`) VALUES
(10, 'manmeet singh', 'meetofficial17@gmail.com', '8264737223', '123456789', '2025-02-22 07:40:15', NULL, NULL),
(11, 'jaskirat', 'zjaskiratsingh@gmail.com', '6777050565', '$2y$10$9XmpNZu4MGIBlxni/N5X1eXtJkVhjcgGM6/AT4ujzpPlmzuMg9GiS', '2025-02-24 13:18:49', NULL, NULL),
(12, 'tumpreet singh', 'stumpreet@gmail.com', '6280505657', '$2y$10$PWexnpTNcorM3gcYsRVYWu8DgUHannXorYL3vujzXX6jpi3RAR57i', '2025-11-06 03:48:39', '130357', '2025-11-27 12:35:12'),
(13, 'jagmeet singh', 'meetpanesar123@gmail.com', '9464823203', '$2y$10$Xtv7pVLU2m.wDN9D6CdHKufnDSz/dnV4/n900wRBqQAPs3Lesvyka', '2025-11-06 05:06:38', NULL, NULL),
(14, 'Tumpreet singh', 'tumpreet@gmail.com', '9876543210', '$2y$10$wErcpESBxkVwpMjYQQg7zukZUmPEx83Ih.vRLoB/sa.x1OA4jbfKm', '2025-11-27 11:49:15', '550200', '2025-11-29 15:57:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_category` (`category_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `mobile_number` (`mobile_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
