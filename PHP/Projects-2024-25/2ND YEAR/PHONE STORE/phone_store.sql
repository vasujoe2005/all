-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2025 at 12:53 AM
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
-- Database: `phone_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image_path`, `created_at`) VALUES
(1, 'Samsung', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTOExBP0Ds7FPOYKMuYKeylZoWUFqM5Yp38JnukyxUoRE665DCDObBlQsM_zAgZ5B59aM8&usqp=CAU', '2024-12-28 15:17:31'),
(2, 'Apple', 'https://i.pinimg.com/736x/60/6b/c0/606bc0717982547e555a514b479365a0.jpg', '2024-12-28 15:17:31'),
(3, 'Vivo', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqWmUV8HRwaOavdOGa_r_4EkvKnT3tAkMMvw&s', '2024-12-28 15:17:31'),
(4, 'Oppo', 'https://download.logo.wine/logo/Oppo/Oppo-Logo.wine.png', '2024-12-28 15:17:31'),
(5, 'Redmi', 'https://madaboutkitchen.in/wp-content/uploads/2021/04/Xiaomi-redmi-logo.jpg', '2024-12-28 15:17:31'),
(6, 'Poco', 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/29/POCO_logo.svg/1200px-POCO_logo.svg.png', '2024-12-28 15:17:31');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `created_at`) VALUES
(9, 8, 6999.00, '2025-01-04 23:40:11');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `created_at`) VALUES
(12, 9, 25, 1, '2025-01-04 23:40:11');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_amount` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `production_date` date DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock_amount`, `category_id`, `production_date`, `image_path`, `created_at`) VALUES
(1, 'Samsung Galaxy S23 Ultra', 'Flagship with Snapdragon 8 Gen 2 processor, 200 MP camera.', 124999.00, 47, 1, '2023-02-01', 'https://m.media-amazon.com/images/I/71lD7eGdW-L.jpg', '2024-12-28 15:19:53'),
(2, 'Samsung Galaxy Z Fold 5', 'Foldable phone with large AMOLED display.', 154999.00, 30, 1, '2023-08-01', 'https://electronicparadise.in/cdn/shop/files/1_b8e57ace-9a04-4969-9f40-126bcfa9b91a.png?v=1702708789&width=620', '2024-12-28 15:19:53'),
(3, 'Samsung Galaxy A54', 'Mid-range phone with Exynos 1380 chipset.', 38999.00, 42, 1, '2023-03-15', 'https://taksit.hanot.com.dz/wp-content/uploads/sites/13/2023/10/SG-A54-5G-8_128_n_f1-600x600.jpg', '2024-12-28 15:19:53'),
(4, 'Samsung Galaxy M14', 'Affordable 5G phone with large 6000 mAh battery.', 13999.00, 11, 1, '2023-01-25', 'https://m.media-amazon.com/images/I/81X4XNYkFBL.jpg', '2024-12-28 15:19:53'),
(5, 'Samsung Galaxy S23', 'Compact flagship with excellent performance.', 79999.00, 32, 1, '2023-02-01', 'https://rukminim2.flixcart.com/image/720/864/xif0q/mobile/t/0/g/-original-imah4zp7fvqp8wev.jpeg?q=60&crop=false', '2024-12-28 15:19:53'),
(6, 'iPhone 15 Pro Max', 'Titanium design, A17 Pro chipset, 5x telephoto camera.', 159999.00, 39, 2, '2023-09-22', 'https://ansons.ph/wp-content/uploads/2023/11/09_Apple-iPhone-15-300x300.png', '2024-12-28 15:19:53'),
(7, 'iPhone 15 Pro', 'Pro performance with 3x telephoto camera.', 134999.00, 49, 2, '2023-09-22', 'https://assets.swappie.com/cdn-cgi/image/width=600,height=600,fit=contain,format=auto/swappie-iphone-15-pro-natural-titanium.png?v=63198538', '2024-12-28 15:19:53'),
(8, 'iPhone 15', 'Dynamic Island, A16 Bionic processor.', 79999.00, 34, 2, '2023-09-22', 'https://productimages.hepsiburada.net/s/462/375/110000498575735.jpg/format:webp', '2024-12-28 15:19:53'),
(9, 'iPhone 14 Plus', 'Larger display, improved battery life.', 89999.00, 26, 2, '2022-09-16', 'https://down-br.img.susercontent.com/file/br-11134207-7qukw-lhz2lbs9eph380', '2024-12-28 15:19:53'),
(10, 'iPhone SE 3', 'Compact design with A15 Bionic chip.', 49999.00, 43, 2, '2022-03-18', 'https://d2xamzlzrdbdbn.cloudfront.net/products/541b8c7b-fef9-4298-851f-55057e3092ab22111225_416x416.jpg', '2024-12-28 15:19:53'),
(11, 'Vivo X90 Pro', 'Flagship with ZEISS optics, Dimensity 9200 chipset.', 84999.00, 30, 3, '2023-04-30', 'https://m.media-amazon.com/images/I/61o9WyXyNML._AC_UF1000,1000_QL80_.jpg', '2024-12-28 15:19:53'),
(12, 'Vivo V29 Pro', 'Mid-range phone with excellent design, AMOLED display.', 42999.00, 15, 3, '2023-10-17', 'https://down-id.img.susercontent.com/file/id-11134207-7rasg-m1hwjeef8e9n9d', '2024-12-28 15:19:53'),
(13, 'Vivo T2 5G', 'Budget phone with Snapdragon 695 processor.', 15999.00, 31, 3, '2023-04-11', 'https://in-exstatic-vivofs.vivo.com/gdHFRinHEMrj3yPG/1680607453686/65638cecbf4e69c6a1f68e06cc44b18d.png', '2024-12-28 15:19:53'),
(14, 'Vivo Y100', 'Stylish mid-ranger with color-changing back panel.', 24999.00, 27, 3, '2023-02-16', 'https://asia-exstatic-vivofs.vivo.com/PSee2l50xoirPK7y/1710733386966/ed12c8b71cacba614d3744f215fd3e3d.png', '2024-12-28 15:19:53'),
(15, 'Vivo V27', 'Selfie-focused phone with Aura Light Portrait feature.', 32999.00, 42, 3, '2023-03-01', 'https://oxygendigitalshop.com/media/cache/2500x0/catalog/product/1/_/1_86_1_1679471198.webp', '2024-12-28 15:19:53'),
(16, 'Oppo Find X6 Pro', 'Flagship with Hasselblad partnership, Dimensity 9200.', 89999.00, 34, 4, '2023-03-24', 'https://www.gizmochina.com/wp-content/uploads/2023/02/Oppo-Find-X6-500x500.jpg', '2024-12-28 15:19:53'),
(17, 'Oppo Reno 10 Pro+', 'Mid-range with periscope zoom camera.', 54999.00, 19, 4, '2023-07-20', 'https://i.gadgets360cdn.com/products/large/Oppo-Reno-10-Pro-Plus-5G-DB-709x800-1685018454.jpg', '2024-12-28 15:19:53'),
(18, 'Oppo A78', 'Affordable phone with 67W charging.', 17999.00, 38, 4, '2023-07-01', 'https://d3fppka8t5rpz7.cloudfront.net/filters:format(webp)/dev/images/71TjL3zBQQL._SL1500_.jpg', '2024-12-28 15:19:53'),
(19, 'Oppo F23 5G', 'Stylish 5G phone with Snapdragon 695.', 24999.00, 29, 4, '2023-05-15', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTcYn2pUf7Mxnn2voaKWUPPzDipIm1gWjXZqw&s', '2024-12-28 15:19:53'),
(20, 'Oppo Reno 9', 'All-rounder phone with excellent design.', 36999.00, 70, 4, '2023-01-10', 'https://s.alicdn.com/@sc04/kf/H37e1cdc7e68f43ee84d1963b97e10c57z.jpg_720x720q50.jpg', '2024-12-28 15:19:53'),
(21, 'Redmi Note 13 Pro+', 'Premium Note with curved AMOLED display.', 24999.00, 25, 5, '2023-10-12', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSkRvzKXRPr9SnszFhFybHAwuhgY0paE-yDCfOok5cMXn4s3sQ56KebAJZeDih1iiqrRZw&usqp=CAU', '2024-12-28 15:19:53'),
(22, 'Redmi Note 12 Pro', '5G phone with 120 Hz OLED display.', 23999.00, 35, 5, '2023-01-11', 'https://m.media-amazon.com/images/I/51ZCk7jqdTL.jpg', '2024-12-28 15:19:53'),
(23, 'Redmi K60', 'Flagship killer with Snapdragon 8+ Gen 1.', 36999.00, 80, 5, '2023-04-15', 'https://s.alicdn.com/@sc04/kf/A7e97a05e7f714bc4bad524590701d8a1H.jpg_720x720q50.jpg', '2024-12-28 15:19:53'),
(24, 'Redmi 12 5G', 'Budget 5G phone with large display.', 13999.00, 29, 5, '2023-08-01', 'https://img.myipadbox.com/sec/product_l/EDA005260403A.jpg', '2024-12-28 15:19:53'),
(25, 'Redmi A2', 'Entry-level phone with MediaTek Helio G36.', 6999.00, 26, 5, '2023-05-22', 'https://m.media-amazon.com/images/I/81bh6SxXQ+L.jpg', '2024-12-28 15:19:53'),
(26, 'Poco F5', 'Performance-oriented phone with Snapdragon 7+ Gen 2.', 29999.00, 24, 6, '2023-05-09', 'https://m.media-amazon.com/images/I/712k9-7HfXL.jpg', '2024-12-28 15:19:53'),
(27, 'Poco X5 Pro', 'Mid-range phone with 120 Hz AMOLED.', 22999.00, 34, 6, '2023-02-06', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSr28YL0zl0Uvfk-Rm1rYgX11QFCoYRb1URe7GY-R22LPTFrdxVB6yIBwijBkE75dLkvbo&usqp=CAU', '2024-12-28 15:19:53'),
(28, 'Poco C55', 'Budget phone with leather-like back design.', 9499.00, 15, 6, '2023-02-28', 'https://rukminim2.flixcart.com/image/850/1000/xif0q/mobile/a/6/f/-original-imagnb6nvnqz7hqq.jpeg?q=90&crop=false', '2024-12-28 15:19:53'),
(29, 'Poco M6 Pro', 'Affordable 5G phone with Snapdragon 4 Gen 2.', 13999.00, 46, 6, '2023-08-05', 'https://rukminim2.flixcart.com/image/750/900/xif0q/mobile/s/9/i/m6-pro-5g-mzb0eqjin-poco-original-imags3e7dazavyje.jpeg?q=20&crop=false', '2024-12-28 15:19:53'),
(30, 'Poco X4 GT', 'Gaming-centric phone with Dimensity 8100.', 28999.00, 25, 6, '2023-07-10', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQubIFAK2gVdwmoCOUZOw2ApoOm_puW1UrFmQ&s', '2024-12-28 15:19:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','shopkeeper') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone_number`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$3xWEW5OHgdSN1pHEHRdWleQ7pb2XymZ0yUxyrGETRQUw8I837.cMS', 'shopkeeper', '2024-12-28 10:26:01'),
(8, '1234567890', '$2y$10$G/hJctqZeQerWh7/QMYjl.ZXs9oTbD6ashlo3ayZeRdBmOmAZDnXa', 'user', '2025-01-04 23:37:16');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
