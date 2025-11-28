-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 28, 2025 at 07:13 AM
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
-- Database: `foodiefy`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$wwOaJ2SsPNu3ESPtn935uO4Z7khn5TcSR5polwZ6AFOx4Y3ENBmFi', '2025-11-28 00:27:53', '2025-11-28 00:27:53');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'racmanM', 'montes@gmail.com', '$2y$10$rfd75AHp3dOhVcton0VQ3ugrPZa7wiSAkdqEwEU5rMKOvfYJWFyOG', '2025-11-28 00:31:55', '2025-11-28 03:21:19');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_name`, `fullname`, `address`, `phone`, `payment_method`, `total_amount`, `created_at`, `status`) VALUES
(1, NULL, 'racman montes', 'pudoc east', '09102637177', 'Cash on Delivery', 132.00, '2025-11-28 09:34:49', 'Pending'),
(2, NULL, 'racman montes', 'Pudoc east', '09102637177', 'Cash on Delivery', 462.00, '2025-11-28 09:41:35', 'Processing'),
(3, 'rmontes', 'racman montes', 'Pudoc east', '09102637177', 'Cash on Delivery', 132.00, '2025-11-28 10:06:50', 'Completed'),
(4, 'racmanM', 'racman montes', 'Pudoc east', '09102637177', 'GCash', 132.00, '2025-11-28 12:21:17', 'Cancelled'),
(5, 'racmanM', 'racman montes', 'tagudin', '09102637177', 'PayMaya', 132.00, '2025-11-28 14:08:08', 'Cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `price`, `quantity`) VALUES
(1, 1, 'Classic Pancake', 120.00, 1),
(2, 2, 'Blueberry Pancake', 150.00, 2),
(3, 2, 'Classic Pancake', 120.00, 1),
(4, 3, 'Classic Pancake', 120.00, 1),
(5, 4, 'Classic Pancake', 120.00, 1),
(6, 5, 'Classic Pancake', 120.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` enum('Pancake','Side','Drink') NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `description`, `price`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 'Classic Pancake', 'Pancake', 'Fluffy, golden brown, served with syrup', 120.00, 'https://th.bing.com/th/id/OIP.i6S9UPqcj6nG9FUhbsaXAQHaHa?w=185&h=185&c=7&r=0&o=7&dpr=1.3&pid=1.7', '2025-11-15 03:10:46', '2025-11-15 03:10:46'),
(2, 'Blueberry Pancake', 'Pancake', 'Fresh blueberries & whipped cream', 150.00, 'https://th.bing.com/th/id/OIP.iVtuBtUYUhG_l-l5dTsdawAAAA?w=300&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:10:46', '2025-11-15 03:10:46'),
(3, 'Chocolate Pancake', 'Pancake', 'Rich cocoa with chocolate drizzle', 160.00, 'https://th.bing.com/th/id/OIP.9_o4gTK2BvLfChRM0ye8kQHaLH?w=208&h=305&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:10:46', '2025-11-15 03:10:46'),
(4, 'Bacon', 'Side', 'Crispy bacon strips, perfect with pancakes', 100.00, 'https://th.bing.com/th/id/OIP.UotJESi0mBv2-Iu_ZDjLuQHaEK?w=247&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:10:46', '2025-11-15 03:10:46'),
(5, 'Fries', 'Side', 'Golden, crispy fries served with dip', 90.00, 'https://th.bing.com/th/id/OIP.eyUbsHrhRsJSHzrfOSFfEgHaEJ?w=322&h=181&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:10:46', '2025-11-15 03:10:46'),
(6, 'Iced Coffee', 'Drink', 'Refreshing brewed coffee over ice', 90.00, 'https://th.bing.com/th/id/OIP.XHpDE42XQJQdAyahVlURNQHaLH?w=121&h=181&c=7&r=0&o=7&dpr=1.3', '2025-11-15 03:10:46', '2025-11-15 03:10:46'),
(7, 'Cappuccino', 'Drink', 'Hot espresso with steamed milk foam', 110.00, 'https://th.bing.com/th/id/OIP.az0anM2hnSnzn1wtTsYBuAHaEK?w=335&h=187&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:10:46', '2025-11-15 03:10:46'),
(8, 'Bacon', 'Side', 'Crispy bacon strips, perfect with pancakes', 100.00, 'https://th.bing.com/th/id/OIP.UotJESi0mBv2-Iu_ZDjLuQHaEK?w=247&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3.jpg', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(9, 'French Fries', 'Side', 'Golden, crispy fries served with dip', 90.00, 'https://th.bing.com/th/id/OIP.eyUbsHrhRsJSHzrfOSFfEgHaEJ?w=322&h=181&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(10, 'Scrambled Eggs', 'Side', 'Fluffy soft eggs, that melts in your mouth', 35.00, 'https://th.bing.com/th/id/OIP.nZA9OjMD0823PRWHYXuSsgHaEK?w=333&h=187&c=7&r=0&o=7&cb=ucfimgc2&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(11, 'Sausage', 'Side', 'Smoky grilled sausage oozing with cheesy goodness', 70.00, 'https://th.bing.com/th/id/OIP.77OkD7-W8HSoCH1S4Av0twHaE8?w=255&h=180&c=7&r=0&o=7&cb=ucfimgc2&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(12, 'Hash Brown', 'Side', 'Crunchy and cheesy potato squares', 80.00, 'https://tse1.mm.bing.net/th/id/OIP.rP3hkB28AgXbs2H5VlVQsAHaJl?cb=ucfimgc2&pid=ImgDet&w=187&h=241&c=7&dpr=1.3&o=7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(13, 'Mojos', 'Side', 'Crunchy outer coating and soft inner potato fried to perfection', 100.00, 'https://th.bing.com/th/id/OIP.FvI-ftI7toFdJTkYSASqkgHaFj?w=231&h=180&c=7&r=0&o=7&cb=ucfimgc2&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(14, 'Fishball', 'Side', 'A little spice to our Filipino traditional snacks', 20.00, 'https://th.bing.com/th/id/OIP.BV8Os5BmOLLEL0ROfR4THQHaFB?w=277&h=187&c=7&r=0&o=7&cb=ucfimgc2&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(15, 'Kikiam', 'Side', 'Perfect partner of fishball', 20.00, 'https://th.bing.com/th/id/OIP.vpAC0tDAOseR8EX3lwHw7AHaE8?w=260&h=180&c=7&r=0&o=7&cb=ucfimgc2&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(16, 'Squidball', 'Side', 'Who said a squid can\'t be a ball?', 10.00, 'https://th.bing.com/th/id/OIP.udpMbOHSMRLduCUvfSlnZgHaEK?w=280&h=180&c=7&r=0&o=7&cb=ucfimgc2&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(17, 'Chicken Ball', 'Side', 'Delicious chicken balls perfect for starters', 15.00, 'https://th.bing.com/th/id/OIP.d5gUPvDR3Ga_3h6dUnj5BwHaE6?w=274&h=182&c=7&r=0&o=7&cb=ucfimgc2&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(18, 'Iced Coffee', 'Drink', 'Refreshing brewed coffee over ice', 90.00, 'https://th.bing.com/th/id/OIP.XHpDE42XQJQdAyahVlURNQHaLH?w=121&h=181&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(19, 'Cappuccino', 'Drink', 'Hot espresso with steamed milk foam', 110.00, 'https://th.bing.com/th/id/OIP.az0anM2hnSnzn1wtTsYBuAHaEK?w=335&h=187&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(20, 'Hot Chocolate', 'Drink', 'Rich cocoa drink topped with cream', 100.00, 'https://th.bing.com/th/id/OIP.jA5NqOJf7EhmdZNqGQ2bCQHaEy?w=258&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3.jpg', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(21, 'Milk Tea', 'Drink', 'Classic milk tea with tapioca pearls', 120.00, 'https://th.bing.com/th/id/OIP.qzYi8pswdL1ASDHugPsKHQHaE9?w=257&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(22, 'Strawberry Milk Tea', 'Drink', 'Sweet strawberry-flavored milk tea', 130.00, 'https://tse2.mm.bing.net/th/id/OIP.mLXJtRJBWlSd0c8WS4WNkQHaJQ?pid=ImgDet&w=184&h=230&c=7&dpr=1.3&o=7&rm=3.jpg', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(23, 'Mango Juice', 'Drink', 'Fresh tropical mango juice', 80.00, 'https://img.freepik.com/premium-photo/mango-juice-glass-dark-surface_979495-3947.jpg', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(24, 'Orange Juice', 'Drink', 'Freshly squeezed orange juice', 85.00, 'https://lovefoodfeed.com/wp-content/uploads/2023/10/Orange-juice-cocktails-px-1200-01.jpg', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(25, 'Green Apple Juice', 'Drink', 'Refreshing juice with a crisp apple taste', 90.00, 'https://tse3.mm.bing.net/th/id/OIP.pN-uXY-dTkok8XeiAndHkwHaHa?rs=1&pid=ImgDet', '2025-11-15 03:43:50', '2025-11-15 03:43:50'),
(26, 'Lemonade', 'Drink', 'Fresh lemon juice with a hint of sweetness', 75.00, 'https://th.bing.com/th/id/OIP.yw3iL5mvw4CWXeXAz1yptAHaJQ?w=147&h=184&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3', '2025-11-15 03:43:50', '2025-11-15 03:43:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
