-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2025 at 05:33 AM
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
-- Database: `sports_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image_path`) VALUES
(1, 'Footwear', 'https://images-eu.ssl-images-amazon.com/images/I/61VHvg7wvCL._AC_UL210_SR210,210_.jpg'),
(2, 'Sports Wear', 'https://5.imimg.com/data5/BS/LU/MY-40400439/lawn-tennis-sports-wear.jpg'),
(3, 'Accessories', 'https://okcredit-blog-images-prod.storage.googleapis.com/2021/02/sportsstore2.jpg'),
(4, 'Equipment', 'https://images.livemint.com/img/2024/07/29/600x338/sports_equipment_1722242678912_1722242702955.jpg'),
(5, 'Fitness', 'https://thegadgetflow.com/wp-content/uploads/2021/04/Never-seen-before-workout-gadgets-and-gear-blog-featured.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_date`, `total_amount`) VALUES
(1, 2, '2025-01-05 09:21:32', 900.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 17, 1, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_amount` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `stock_amount`, `category_id`, `image_path`) VALUES
(1, 'Running Shoes', 350.00, 52, 1, 'https://assets.ajio.com/medias/sys_master/root/20240703/Xt2e/668528671d763220fab3412c/-473Wx593H-467121369-white-MODEL4.jpg'),
(2, 'Basketball Sneakers', 699.00, 45, 1, 'https://img.lazcdn.com/g/ff/kf/S649d9653a6864524a02596219bb32043T.jpg_720x720q80.jpg'),
(3, 'Football Cleats', 800.00, 39, 1, 'https://m.media-amazon.com/images/I/51m+FtyZmOL._AC_UY1000_.jpg'),
(4, 'Tennis Shoes', 560.00, 46, 1, 'https://5.imimg.com/data5/SELLER/Default/2022/1/EL/VW/PG/40983079/nivia-ray-2-0-tennis-shoes-white-and-blue--250x250.png'),
(5, 'Hiking Boots', 1200.00, 34, 1, 'https://giannelos.eu/wp-content/uploads/2020/11/MDL34-00792_%CE%9A%CE%91%CE%A6%CE%95.jpg.jpg'),
(6, 'Sports T-Shirt', 150.00, 60, 2, 'https://m.media-amazon.com/images/I/51Fk5E4852L._AC_UY1100_.jpg'),
(7, 'Running Shorts', 125.00, 40, 2, 'https://m.media-amazon.com/images/I/51BK9LnodeL._AC_UY1000_.jpg'),
(8, 'Basketball Jersey', 320.00, 35, 2, 'https://static.nike.com/a/images/t_PDP_936_v1/f_auto,q_auto:eco/d9aa1b6a-4385-4233-96b6-b03f5c83d1a6/LAL+MNK+DF+SWGMN+JSY+ICN+22.png'),
(9, 'Yoga Pants', 200.00, 34, 2, 'https://assets.adidas.com/images/w_600,f_auto,q_auto/f528c65f18454a678e35ae08015d1341_9366/3_STRIPES_YOGA_PANTS_Black_DU0841.jpg'),
(10, 'Windbreaker Jacket', 540.00, 27, 2, 'https://images-cdn.ubuy.co.in/635de6417728126e5c0d4945-men-running-cycling-jackets-thin-hoodies.jpg'),
(11, 'Sports Watch', 2500.00, 30, 3, 'https://www.apple.com/newsroom/images/product/watch/standard/Apple-Watch-Ultra-Blue-Gray-Trail-Loop-Running-Workout-View-220907_inline.jpg.large.jpg'),
(12, 'Water Bottle', 150.00, 53, 3, 'https://nwscdn.com/media/catalog/product/cache/h700xw700/m/u/multi_1_14.jpg'),
(13, 'Gym Bag', 450.00, 35, 3, 'https://m.media-amazon.com/images/I/71VH9kFMm8L._AC_UY1100_.jpg'),
(14, 'Headband', 100.00, 39, 3, 'https://m.media-amazon.com/images/I/51-0rHDBEqL._AC_UF1000,1000_QL80_.jpg'),
(15, 'Sunglasses', 486.00, 48, 3, 'https://zakpro.in/wp-content/uploads/2021/07/SUNGLASSES-BRIGHT-RED-1.jpg'),
(16, 'Dumbbells', 3600.00, 56, 4, 'https://m.media-amazon.com/images/I/710SxepIfiL.jpg'),
(17, 'Yoga Mat', 900.00, 48, 4, 'https://m.media-amazon.com/images/I/71b5fW+s18L.jpg'),
(18, 'Resistance Bands', 500.00, 41, 4, 'https://m.media-amazon.com/images/I/31tnozVY82L._AC_UF894,1000_QL80_.jpg'),
(19, 'Tennis Racket', 1300.00, 40, 4, 'https://images-cdn.ubuy.co.in/64c97e2dd2b12b1ef8407c32-wilson-tour-slam-lite-adult-tennis.jpg'),
(20, 'Football Ball', 790.00, 29, 4, 'https://m.media-amazon.com/images/I/6158LQ0EVyL.jpg'),
(21, 'Fitness Tracker', 1699.00, 46, 5, 'https://m.media-amazon.com/images/I/61dr0pCOsIL._AC_UF1000,1000_QL80_.jpg'),
(22, 'Jump Rope', 420.00, 55, 5, 'https://m.media-amazon.com/images/I/61KdPg2rXML.jpg'),
(23, 'Kettlebell', 720.00, 30, 5, 'https://yorkbarbell.com/wp-content/uploads/2017/01/Kettlebell-Group.jpg'),
(24, 'Foam Roller', 559.00, 37, 5, 'https://m.media-amazon.com/images/I/61QUuUuLlKL._AC_UF1000,1000_QL80_.jpg'),
(25, 'Exercise Bike', 20000.00, 20, 5, 'https://m.media-amazon.com/images/I/71-EnI4WN-L.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','shopkeeper') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone_number`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$dkB7LuvsIBk09xnJWlzJ1eRv5ersMVVzKfc4GDdUxhtGslVK.0HTi', 'shopkeeper'),
(2, '1234567890', '$2y$10$ib4xLaQyR0HoZdObrRixJ.0bsivNkkuW2LYcXh1ULDzqd/JXsp9SK', 'customer');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
