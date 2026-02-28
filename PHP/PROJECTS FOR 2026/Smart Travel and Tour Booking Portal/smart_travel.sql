-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2026 at 06:08 AM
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
-- Database: `smart_travel`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `travel_date` date NOT NULL,
  `adults` int(11) DEFAULT 1,
  `children` int(11) DEFAULT 0,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tours`
--

CREATE TABLE `tours` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(100) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `child_price` decimal(10,2) DEFAULT 0.00,
  `capacity` int(11) DEFAULT 20
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tours`
--

INSERT INTO `tours` (`id`, `name`, `location`, `type`, `price`, `duration`, `description`, `image`, `created_at`, `child_price`, `capacity`) VALUES
(1, 'Bali Beach & Temple Tour', 'Bali, Indonesia', 'Leisure', 1200.00, '5 Days', 'Explore Bali beaches, Uluwatu Temple, Tanah Lot, and local culture.', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e', '2026-01-04 05:05:32', 800.00, 20),
(2, 'Paris City Highlights', 'Paris, France', 'Leisure', 2200.00, '6 Days', 'Visit Eiffel Tower, Louvre Museum, Seine River cruise, and city landmarks.', 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34', '2026-01-04 05:05:32', 1500.00, 25),
(3, 'Swiss Alps Scenic Adventure', 'Interlaken, Switzerland', 'Adventure', 2600.00, '7 Days', 'Enjoy snow-capped mountains, cable cars, and alpine villages.', 'https://images.unsplash.com/photo-1501785888041-af3ef285b470', '2026-01-04 05:05:32', 1800.00, 20),
(4, 'Dubai Luxury City Tour', 'Dubai, UAE', 'Luxury', 2000.00, '4 Days', 'Desert safari, Burj Khalifa visit, luxury shopping, and marina cruise.', 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c', '2026-01-04 05:05:32', 1300.00, 30),
(5, 'Kyoto Heritage & Temples', 'Kyoto, Japan', 'Cultural', 1800.00, '6 Days', 'Discover ancient temples, cherry blossom spots, and traditional culture.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS38K0Nc7AZfjnWgdjw9XJ95OH3wweKMYD3XQ&s', '2026-01-04 05:05:32', 1200.00, 20),
(6, 'Goa Beach Holiday', 'Goa, India', 'Leisure', 900.00, '4 Days', 'Relax at Goa beaches, enjoy nightlife, and Portuguese heritage.', 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21', '2026-01-04 05:05:32', 600.00, 25);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `role`, `created_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$10$/S4f0ZCHwP/fCow4qgUoCuqTx0kReu..bnKkrP0OWvlGLc4BvRWAq', NULL, 'admin', '2026-01-02 03:25:18'),
(2, 'user1', 'user1@gmail.com', '$2y$10$iRV34E7eSYmjszgwDt3SD.cv1HnpuucotoBEcQQwZ5zxNCt1xEo6i', NULL, 'user', '2026-01-02 03:43:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `tour_id` (`tour_id`);

--
-- Indexes for table `tours`
--
ALTER TABLE `tours`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tours`
--
ALTER TABLE `tours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
