-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 23, 2025 at 07:39 PM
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
-- Database: `railway_reservation`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `train_id` int(11) DEFAULT NULL,
  `travel_date` date DEFAULT NULL,
  `class_type` enum('first','second','reserved','unreserved') DEFAULT NULL,
  `seats_booked` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `train_id`, `travel_date`, `class_type`, `seats_booked`, `user_id`, `total_amount`, `booking_date`) VALUES
(1, 1, '2025-02-13', 'first', 2, 1, NULL, '2025-02-11 08:30:40'),
(2, 1, '2025-02-13', 'reserved', 5, 1, NULL, '2025-02-11 08:30:40'),
(8, 1, '2025-02-24', 'first', 3, 3, NULL, '2025-02-11 10:02:24'),
(9, 1, '2025-02-24', 'second', 5, 1, NULL, '2025-02-11 10:02:39'),
(10, 1, '2025-02-13', 'second', 3, 4, NULL, '2025-02-11 10:15:56'),
(11, 1, '2025-02-15', 'first', 1, 3, 1500.00, '2025-02-11 10:21:37'),
(12, 2, '2025-02-12', 'first', 2, 4, 2400.00, '2025-02-11 10:49:34'),
(13, 1, '2025-02-12', 'second', 4, 3, 3200.00, '2025-02-11 10:51:41'),
(14, 2, '2025-02-14', 'reserved', 5, 1, 2250.00, '2025-02-11 10:58:38'),
(15, 3, '2025-02-20', 'second', 14, 4, 10500.00, '2025-02-11 10:59:32'),
(19, 3, '2025-05-04', 'second', 2, 1, 1500.00, '2025-03-16 04:01:07'),
(20, 2, '2025-05-13', 'unreserved', 5, 1, 1000.00, '2025-03-16 04:01:33'),
(21, 1, '2025-05-12', 'second', 3, 1, 2400.00, '2025-03-16 04:01:57'),
(22, 1, '2025-05-12', 'reserved', 4, 3, 2000.00, '2025-03-16 04:02:36'),
(23, 2, '2025-05-13', 'reserved', 2, 3, 900.00, '2025-03-16 04:03:00'),
(24, 3, '2025-05-04', 'reserved', 7, 3, 3325.00, '2025-03-16 04:03:18'),
(25, 1, '2025-05-12', 'second', 4, 4, 3200.00, '2025-03-16 04:04:04'),
(26, 2, '2025-05-13', 'reserved', 7, 4, 3150.00, '2025-03-16 04:04:31'),
(27, 3, '2025-05-04', 'second', 6, 4, 4500.00, '2025-03-16 04:04:53'),
(28, 1, '2025-03-23', 'first', 2, 1, 3000.00, '2025-03-23 09:02:26'),
(29, 1, '2025-03-23', 'first', 2, 1, 3000.00, '2025-03-23 09:02:40'),
(30, 1, '2025-03-23', 'first', 4, 1, 6000.00, '2025-03-23 09:03:05'),
(31, 1, '2025-03-23', 'first', 1, 1, 1500.00, '2025-03-23 09:03:40'),
(32, 1, '2025-03-23', 'second', 2, 1, 1600.00, '2025-03-23 09:11:27'),
(33, 1, '2025-03-23', 'second', 4, 1, 3200.00, '2025-03-23 09:11:51'),
(34, 1, '2025-03-23', 'reserved', 5, 1, 2500.00, '2025-03-23 09:16:10'),
(35, 1, '2025-03-23', 'reserved', 3, 1, 1500.00, '2025-03-23 09:16:30'),
(36, 1, '2025-03-23', 'reserved', 3, 1, 1500.00, '2025-03-23 09:21:37'),
(37, 1, '2025-03-23', 'unreserved', 3, 1, 750.00, '2025-03-23 09:21:58'),
(38, 1, '2025-03-23', 'unreserved', 6, 1, 1500.00, '2025-03-23 09:23:25');

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `seat_id` int(11) NOT NULL,
  `train_id` int(11) DEFAULT NULL,
  `class_type` enum('first','second','reserved','unreserved') DEFAULT NULL,
  `total_seats` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`seat_id`, `train_id`, `class_type`, `total_seats`) VALUES
(1, 1, 'first', 10),
(2, 1, 'second', 20),
(3, 1, 'reserved', 30),
(4, 1, 'unreserved', 30),
(5, 2, 'first', 10),
(6, 2, 'second', 20),
(7, 2, 'reserved', 30),
(8, 2, 'unreserved', 30),
(9, 3, 'first', 10),
(10, 3, 'second', 20),
(11, 3, 'reserved', 30),
(12, 3, 'unreserved', 30);

-- --------------------------------------------------------

--
-- Table structure for table `ticket_prices`
--

CREATE TABLE `ticket_prices` (
  `price_id` int(11) NOT NULL,
  `train_id` int(11) DEFAULT NULL,
  `class_type` enum('first','second','reserved','unreserved') DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket_prices`
--

INSERT INTO `ticket_prices` (`price_id`, `train_id`, `class_type`, `price`) VALUES
(1, 1, 'first', 1500.00),
(2, 1, 'second', 800.00),
(3, 1, 'reserved', 500.00),
(4, 1, 'unreserved', 250.00),
(5, 2, 'first', 1200.00),
(6, 2, 'second', 700.00),
(7, 2, 'reserved', 450.00),
(8, 2, 'unreserved', 200.00),
(9, 3, 'first', 1300.00),
(10, 3, 'second', 750.00),
(11, 3, 'reserved', 475.00),
(12, 3, 'unreserved', 225.00);

-- --------------------------------------------------------

--
-- Table structure for table `trains`
--

CREATE TABLE `trains` (
  `train_id` int(11) NOT NULL,
  `train_name` varchar(100) DEFAULT NULL,
  `source` varchar(100) DEFAULT NULL,
  `destination` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trains`
--

INSERT INTO `trains` (`train_id`, `train_name`, `source`, `destination`) VALUES
(1, 'Express 101', 'Mumbai', 'Delhi'),
(2, 'Superfast 202', 'Chennai', 'Bangalore'),
(3, 'Local 303', 'Kolkata', 'Hyderabad');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `phone`, `password`, `role`) VALUES
(1, 'User1', '1234567890', '$2y$10$OHcdeaTk/dDWWLfaCn4Ke.kO0aiOsTOLe.NioaTgvi604lKesJ43e', 'user'),
(2, 'Admin', 'admin', '$2y$10$pRRcsTXw0fYBPY7KswRLAeA456oDRHSEEbg2p2YxuuDAyaQ90pasS', 'admin'),
(3, 'User2', '9876543210', '$2y$10$MtDcB4W5/cs0NFSU7qHVWOmABhKdf.kd8Ucok7/ocqgXpYtyL9gMe', 'user'),
(4, 'User3', '9876501234', '$2y$10$JXIwG3l6Vz33UXrOeBj84e.N//oynTkNes3CkVJgFiUk0HOyD1ERi', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `train_id` (`train_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`seat_id`),
  ADD KEY `train_id` (`train_id`);

--
-- Indexes for table `ticket_prices`
--
ALTER TABLE `ticket_prices`
  ADD PRIMARY KEY (`price_id`),
  ADD KEY `train_id` (`train_id`);

--
-- Indexes for table `trains`
--
ALTER TABLE `trains`
  ADD PRIMARY KEY (`train_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `seat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `ticket_prices`
--
ALTER TABLE `ticket_prices`
  MODIFY `price_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `trains`
--
ALTER TABLE `trains`
  MODIFY `train_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`train_id`) REFERENCES `trains` (`train_id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_ibfk_1` FOREIGN KEY (`train_id`) REFERENCES `trains` (`train_id`);

--
-- Constraints for table `ticket_prices`
--
ALTER TABLE `ticket_prices`
  ADD CONSTRAINT `ticket_prices_ibfk_1` FOREIGN KEY (`train_id`) REFERENCES `trains` (`train_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
