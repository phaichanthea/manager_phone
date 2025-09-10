-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 10, 2025 at 10:30 AM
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
-- Database: `ecommerce_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`, `created_at`, `image`, `updated_at`) VALUES
(2, 'PHAI CHANTHEA', '$2y$10$5QMB6B6bXJq5h8FymYNKi.6KCzaySCdrwTq/t/WdhsQSWAC57FdCq', '2025-09-09 03:17:16', '68c01733b1e07.jpg', '2025-09-09 19:01:55'),
(3, 'Horn Sreyyi', '$2y$10$i27YrB7.x9rg5VfZygD5oemPEbyVkfKNYaBN7toIbUvRgVhcxgC96', '2025-09-09 06:18:30', '68c017255ece1.jpg', '2025-09-09 19:01:43');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name_category` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name_category`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Phones', 'Smartphones and mobile devices', '2025-09-09 02:45:12', '2025-09-09 10:36:14'),
(2, 'Computers', 'Desktop and laptop computers', '2025-09-09 02:45:12', '2025-09-09 10:36:14'),
(3, 'Accessories', 'Headphones, chargers, etc.', '2025-09-09 02:45:12', '2025-09-09 10:36:14');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `name`, `email`, `password`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 'John Doe', 'john@example.com', '$2y$10$abcdef1234567890hashedpw', '0123456789', 'Phnom Penh, Cambodia', '2025-09-09 02:45:12', '2025-09-09 10:49:38'),
(2, 'Jane Smith', 'jane@example.com', '$2y$10$abcdef1234567890hashedpw', '0987654321', 'Siem Reap, Cambodia', '2025-09-09 02:45:12', '2025-09-09 10:49:38'),
(3, 'phai chanthea', 'example@gmail.com', '$2y$10$BWgQLTSiI/MYEUhGV9i4D.7icI6iVfUSCsrYWIUwdXQg88.MBV6yq', '0967431866', 'Cambodia', '2025-09-09 08:26:44', '2025-09-09 15:26:44'),
(5, 'Horn Sreyyi', 'example123@gmail.com', '$2y$10$aKrS1/YUSF67qm2/VPqh5uUEszqx8hAfYSzJ5q2gwW/3rrXqINure', '0967431866', 'ccc', '2025-09-09 08:31:36', '2025-09-09 15:31:36'),
(16, 'phai chanthea', 'example168@gmail.com', '$2y$10$yrt7sfzbePJSLckG3xR1puZ3OLy1XN6aY3wl5DA1aH5OfG/PSJKFm', '0967431866', 'aaaaaaaaaaaa', '2025-09-09 08:41:33', '2025-09-09 15:41:33');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','shipped','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `total`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2150.00, 'paid', '2025-09-09 02:45:12', '2025-09-09 11:13:45'),
(2, 1, 250.00, 'paid', '2025-09-09 04:12:57', '2025-09-09 11:13:45'),
(3, 1, 250.00, 'paid', '2025-09-09 04:15:03', '2025-09-09 11:15:03');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `product_id`, `quantity`, `price`, `updated_at`, `created_at`) VALUES
(2, 1, 4, 1, 950.00, '2025-09-09 11:26:08', '2025-09-09 11:26:08'),
(3, 1, 1, 1, 1500.00, '2025-09-09 11:26:08', '2025-09-09 11:26:08'),
(4, 1, 1, 1, 1500.00, '2025-09-09 11:27:14', '2025-09-09 11:27:14');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_mathod` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_startus` varchar(50) NOT NULL,
  `payment_date` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `payment_mathod`, `amount`, `payment_startus`, `payment_date`, `created_at`, `updated_at`) VALUES
(1, 2, 'ABA', 100.00, '0', '0000-00-00 00:00:00', '2025-09-09 13:02:56', '2025-09-09 13:03:21'),
(2, 1, 'ABA', 500.00, '0', '2025-09-09 01:00:00', '2025-09-09 13:04:20', '2025-09-09 13:04:20');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `name`, `brand`, `price`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 'iPhone 14 Pro', 'Apple', 1200.00, 'Latest Apple smartphone', '68bfa7d70e5a3.jpg', '2025-09-09 02:45:12', '2025-09-09 04:06:47'),
(2, 1, 'Samsung Galaxy S23', 'Samsung', 999.00, 'Samsung flagship phone', '68bfa7b36c712.jpg', '2025-09-09 02:45:12', '2025-09-09 04:06:11'),
(3, 2, 'Dell Inspiron 15', 'Dell', 650.00, '15-inch laptop with Intel i5', '68bfa7a6e31b9.jpg', '2025-09-09 02:45:12', '2025-09-09 04:05:58'),
(4, 2, 'MacBook Air M2', 'Apple', 1500.00, 'MacBook Air with M2 chip', '68bfa6e2b50f1.png', '2025-09-09 02:45:12', '2025-09-09 04:02:45'),
(5, 1, 'iPhone 14 Pro', 'Apple', 650.00, 'Latest Apple smartphone', '68bfde909a0c5.jpg', '2025-09-09 08:00:16', '2025-09-09 08:00:16'),
(15, 1, 'iPhone 14 Pro', 'Apple', 1500.00, 'Latest Apple smartphone', '68c0da244ab45.jpg', '2025-09-09 15:46:33', '2025-09-10 01:58:04'),
(16, 1, 'iPhone 14 Pro', 'Apple', 1500.00, 'Latest Apple smartphone', '68c0db410343b.jpg', '2025-09-09 15:53:21', '2025-09-10 01:58:25'),
(17, 1, 'iPhone 14 Pro', 'Apple', 1500.00, 'Latest Apple smartphone', '68c0db5241516.jpg', '2025-09-09 15:59:37', '2025-09-10 01:58:42'),
(18, 1, 'iPhone 14 Pro', 'Apple', 1500.00, 'Latest Apple smartphone', '68c0db5990c1f.jpg', '2025-09-09 15:59:39', '2025-09-10 01:58:49'),
(19, 2, 'MacBook Air M2', 'Apple', 1500.00, 'MacBook Air with M2 chip', '68c12b0fc7d2e.jpg', '2025-09-10 07:38:55', '2025-09-10 07:38:55'),
(20, 2, 'MacBook Air M2', 'Apple', 3000.00, 'Apple Macbook', '68c12bdc1ab1b.jpg', '2025-09-10 07:42:20', '2025-09-10 07:42:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `name` (`name_category`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
