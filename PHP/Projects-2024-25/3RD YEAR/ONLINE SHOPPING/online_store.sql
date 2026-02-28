-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 02, 2025 at 06:57 PM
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
-- Database: `online_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image_path`) VALUES
(1, 'Fruits', 'images/fruits.jpg'),
(2, 'Vegetables', 'images/vegetables.jpg'),
(3, 'Dairy', 'images/dairy.jpg'),
(4, 'Pastry', 'images/pastry.jpg'),
(5, 'Juices/Drinks', 'images/drinks.jpg'),
(6, 'Condiments', 'images/sauce.jpg'),
(7, 'Frozen Foods', 'images/frozenfood.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `points_earned` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `created_at`, `points_earned`) VALUES
(38, 12, 160.00, '2025-02-02 17:00:46', 1.92),
(39, 12, 200.00, '2025-02-02 17:14:14', 2.40),
(40, 12, 180.00, '2025-02-02 17:15:17', 2.16),
(41, 12, 150.00, '2025-02-02 17:21:10', 1.80),
(42, 12, 120.00, '2025-02-02 17:23:20', 1.44);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`) VALUES
(18, 38, 46, 5),
(19, 38, 47, 3),
(20, 39, 42, 5),
(21, 40, 55, 1),
(22, 40, 54, 2),
(23, 41, 36, 3),
(24, 42, 27, 15);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `expiration_date` date DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `stock_amount` int(11) DEFAULT 0,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `expiration_date`, `category_id`, `stock_amount`, `image_path`) VALUES
(16, 'Apples', 'Fresh red apples', 15.00, '2025-12-31', 1, 44, 'images/apple.jpg'),
(17, 'Avacado', 'Creamy and ripe avocados', 35.00, '2025-05-26', 1, 39, 'images/avacado.jpg'),
(18, 'Banana', 'Sweet and ripe bananas', 7.00, '2025-06-08', 1, 61, 'images/Banana.jpg'),
(19, 'Dragon Fruit', 'Exotic and nutritious dragon fruit', 40.00, '2025-06-16', 1, 28, 'images/DragonFruit.jpg'),
(20, 'Guava', 'Aromatic and tropical guava', 12.00, '2025-06-09', 1, 79, 'images/Guava.jpg'),
(21, 'Orange', 'Pulpy and fresh Oranges', 18.00, '2025-06-18', 1, 78, 'images/orange.jpg'),
(22, 'Papaya', 'Sweet and tropical papaya', 20.00, '2025-06-04', 1, 30, 'images/papaya.jpg'),
(23, 'Strawberry', 'Sweet and fresh strawberries', 18.00, '2025-06-11', 1, 70, 'images/Strawberry.jpg'),
(24, 'Watermelon', 'Juicy and refreshing watermelon', 45.00, '2025-06-07', 1, 15, 'images/Watermelon.jpg'),
(27, 'Onion', 'Red onions', 8.00, '2025-06-11', 2, 55, 'images/onion.jpg'),
(28, 'Tomato', 'Juicy red tomatoes', 15.00, '2025-06-08', 2, 30, 'images/tomato.jpg'),
(29, 'Potato', 'Fresh brown potatoes', 15.00, '2025-07-12', 2, 50, 'images/potato.jpg'),
(30, 'Broccoli', 'Fresh green broccoli', 60.00, '2025-06-11', 2, 25, 'images/Broccoli.jpg'),
(31, 'Cauliflower', 'Fresh white cauliflower', 30.00, '2025-06-10', 2, 50, 'images/cauliflower.jpg'),
(32, 'Bell Pepper', 'Crunchy and colorful bell peppers', 20.00, '2025-06-06', 2, 60, 'images/bell peppers.jpg'),
(33, 'Garlic', 'Aromatic garlic bulbs', 15.00, '2025-06-01', 2, 45, 'images/garlic.jpg'),
(34, 'Butter', 'Salted creamy butter', 25.00, '2026-01-16', 3, 45, 'images/butter.jpg'),
(35, 'Cheese', 'Aged cheddar cheese', 60.00, '2026-01-23', 3, 39, 'images/cheese.jpg'),
(36, 'Heavy Cream', 'Heavy whipping cream', 50.00, '2025-11-22', 3, 37, 'images/heavy cream.jpg'),
(37, 'Sour Cream', 'Fresh sour cream', 50.00, '2025-12-13', 3, 31, 'images/sour cream.jpg'),
(38, 'Ice Cream', 'Creamy vanilla ice cream', 45.00, '2026-01-15', 3, 45, 'images/icecream.jpg'),
(39, 'Croissant', 'Buttery and flaky croissant', 25.00, '2025-06-08', 4, 31, 'images/croissant.jpg'),
(40, 'Donut', 'Glazed donuts', 20.00, '2025-06-08', 4, 19, 'images/donut.jpg'),
(41, 'Brownie', 'Fudge chocolate brownies', 20.00, '2025-06-09', 4, 30, 'images/brownies.jpg'),
(42, 'Bread', 'Soft White Bread', 40.00, '2025-06-01', 4, 14, 'images/bread.jpg'),
(43, 'Lemonade', 'Freshly squeezed lemonade', 30.00, '2025-06-02', 5, 39, 'images/lemonade.jpg'),
(44, 'Tea', 'Hot aromatic tea', 10.00, '2025-06-01', 5, 31, 'images/tea.jpg'),
(45, 'Coffee', 'Ready-to-drink coffee', 10.00, '2025-06-01', 5, 34, 'images/coffee.jpg'),
(46, 'Water', 'Pure bottled water', 20.00, '2025-09-27', 5, 56, 'images/water.jpg'),
(47, '7Up', 'Refreshing energy drink', 20.00, '2025-08-26', 5, 37, 'images/7up.jpg'),
(48, 'Mustard', 'Tangy yellow mustard.', 25.00, '2026-02-16', 6, 40, 'images/mustard.jpg'),
(49, 'Ketchup', 'Tomato ketchup bottle', 50.00, '2026-01-22', 6, 60, 'images/ketchup.jpg'),
(50, 'Mayonnaise', 'Creamy mayonnaise', 50.00, '2026-01-20', 6, 19, 'images/mayonnaise.jpg'),
(51, 'Hot Sauce', 'Spicy hot sauce', 45.00, '2026-01-23', 6, 18, 'images/Hot Sauce.jpg'),
(52, 'Vinegar', 'Classic white vinegar', 30.00, '2026-01-10', 6, 25, 'images/vinegar.jpg'),
(53, 'French Fries', 'Frozen French fries', 45.00, '2026-01-30', 7, 32, 'images/Frenchfries.jpg'),
(54, 'Chicken Nuggets', 'Frozen chicken nuggets', 60.00, '2026-03-23', 7, 18, 'images/chicken nuggets.jpg'),
(55, 'Frozen Pizza', 'Frozen cheese pizza', 60.00, '2026-01-05', 7, 19, 'images/Frozen cheese pizza.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('shopkeeper','customer') NOT NULL DEFAULT 'customer',
  `points` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone_number`, `password`, `role`, `points`) VALUES
(11, 'admin', '$2y$10$Bze4/qg/PU.krRZwp.8fWeqIdJw1hY.2OXQHE9eboVdjCsUS7.yiC', 'shopkeeper', 0.00),
(12, '1234567890', '$2y$10$/hvoIMFFILfR6I46Ah.es.rzyOM9F4ff4s.km51UG0vLGPfciCGnq', 'customer', 5.83);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone_number` (`phone_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
