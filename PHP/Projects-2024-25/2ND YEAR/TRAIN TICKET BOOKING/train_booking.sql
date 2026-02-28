-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 23, 2025 at 07:40 PM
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
-- Database: `train_booking`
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
(8, 1, '2025-02-24', 'first', 3, 1, NULL, '2025-02-11 10:02:24'),
(9, 1, '2025-02-24', 'second', 5, 1, NULL, '2025-02-11 10:02:39'),
(10, 1, '2025-02-13', 'second', 3, 1, NULL, '2025-02-11 10:15:56'),
(11, 1, '2025-02-15', 'first', 1, 1, 1500.00, '2025-02-11 10:21:37'),
(12, 2, '2025-02-12', 'first', 2, 2, 2400.00, '2025-02-11 10:49:34'),
(13, 1, '2025-02-12', 'second', 4, 2, 3200.00, '2025-02-11 10:51:41'),
(14, 2, '2025-02-14', 'reserved', 5, 1, 2250.00, '2025-02-11 10:58:38'),
(15, 3, '2025-02-20', 'second', 14, 1, 10500.00, '2025-02-11 10:59:32'),
(16, 1, '2025-03-23', 'first', 3, 1, 4500.00, '2025-03-23 09:25:26'),
(17, 1, '2025-03-23', 'first', 4, 1, 6000.00, '2025-03-23 09:25:40');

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
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `phone`, `password`) VALUES
(1, 'User', '1234567890', '$2y$10$OHcdeaTk/dDWWLfaCn4Ke.kO0aiOsTOLe.NioaTgvi604lKesJ43e'),
(2, 'Prabakar', '9942644411', '$2y$10$pRRcsTXw0fYBPY7KswRLAeA456oDRHSEEbg2p2YxuuDAyaQ90pasS');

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
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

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
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
