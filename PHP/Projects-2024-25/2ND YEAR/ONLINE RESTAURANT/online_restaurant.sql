-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 11, 2025 at 07:18 PM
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
-- Database: `online_restaurant`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `aadhar_number` varchar(12) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `aadhar_number`, `created_at`) VALUES
(1, 'User', 'user@gmail.com', '1234567890', '123456789012', '2025-02-11 14:29:10'),
(2, 'User1', 'user1@gmail.com', '1234567890', '123456789012', '2025-02-11 14:51:10'),
(3, 'Prabakar', 'ppraba@gmail.com', '9942644411', '123456789012', '2025-02-11 15:16:09'),
(4, 'User', 'user@gmail.com', '1234567890', '123456789012', '2025-02-11 15:25:48'),
(5, 'Vasu', 'joe@gmail.com', '9566975375', '123456789012', '2025-02-11 17:51:54'),
(6, 'Vasu', 'joe@gmail.com', '9566975375', '123456789012', '2025-02-11 17:53:46'),
(7, 'Vasu', 'joe@gmail.com', '9566975375', '123456789012', '2025-02-11 17:54:54'),
(8, 'Vasu', 'joe@gmail.com', '9566975375', '123456789012', '2025-02-11 17:54:57'),
(9, 'Vasu', 'joe@gmail.com', '9566975375', '123456789012', '2025-02-11 17:55:28'),
(10, 'Vasu', 'joe@gmail.com', '9566975375', '123456789012', '2025-02-11 17:56:09'),
(11, 'Vasu', 'joe@gmail.com', '9566975375', '123456789012', '2025-02-11 17:56:21'),
(12, 'Vasu', 'joe@gmail.com', '9566975375', '123456789012', '2025-02-11 17:57:30'),
(13, 'Vasu', 'joe@gmail.com', '9566975375', '123456789012', '2025-02-11 17:57:54'),
(14, 'User1', 'user1@gmail.com', '1234567890', '123456789012', '2025-02-11 17:58:37'),
(15, 'User1', 'user1@gmail.com', '1234567890', '123456789012', '2025-02-11 18:17:45');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `table_id` int(11) NOT NULL,
  `reservation_date` date NOT NULL,
  `reservation_time` time NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `end_time` time GENERATED ALWAYS AS (addtime(`reservation_time`,'1:00:00')) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `customer_id`, `table_id`, `reservation_date`, `reservation_time`, `status`, `created_at`) VALUES
(1, 1, 2, '2025-02-19', '21:00:00', 'confirmed', '2025-02-11 14:29:10'),
(2, 2, 3, '2025-02-18', '16:00:00', 'cancelled', '2025-02-11 14:51:10'),
(3, 3, 5, '2025-02-14', '17:00:00', 'confirmed', '2025-02-11 15:16:09'),
(4, 4, 2, '2025-02-14', '20:54:00', 'confirmed', '2025-02-11 15:25:48'),
(5, 5, 4, '2025-02-16', '17:30:00', 'confirmed', '2025-02-11 17:51:54'),
(6, 6, 4, '2025-02-16', '17:30:00', 'confirmed', '2025-02-11 17:53:46'),
(7, 7, 4, '2025-02-16', '17:30:00', 'confirmed', '2025-02-11 17:54:54'),
(8, 8, 4, '2025-02-16', '17:30:00', 'confirmed', '2025-02-11 17:54:57'),
(9, 9, 2, '2025-03-04', '17:30:00', 'confirmed', '2025-02-11 17:55:28'),
(10, 10, 2, '2025-03-04', '17:30:00', 'confirmed', '2025-02-11 17:56:09'),
(11, 11, 2, '2025-03-04', '17:30:00', 'confirmed', '2025-02-11 17:56:21'),
(12, 12, 2, '2025-03-04', '17:30:00', 'confirmed', '2025-02-11 17:57:30'),
(13, 13, 2, '2025-03-04', '17:30:00', 'confirmed', '2025-02-11 17:57:54'),
(14, 14, 3, '2025-02-19', '15:30:00', 'confirmed', '2025-02-11 17:58:37'),
(15, 15, 3, '2025-02-19', '18:20:00', 'confirmed', '2025-02-11 18:17:45');

--
-- Triggers `reservations`
--
DELIMITER $$
CREATE TRIGGER `update_table_status` AFTER UPDATE ON `reservations` FOR EACH ROW BEGIN
    -- If the current time is past the reservation end time, mark table as available
    IF NEW.status = 'confirmed' AND 
       CONCAT(NEW.reservation_date, ' ', NEW.end_time) < NOW() THEN
        UPDATE tables SET status = 'available' WHERE id = NEW.table_id;
    -- If reservation is confirmed and within time window, mark as reserved
    ELSEIF NEW.status = 'confirmed' THEN
        UPDATE tables SET status = 'reserved' WHERE id = NEW.table_id;
    -- If reservation is cancelled, mark table as available
    ELSEIF NEW.status = 'cancelled' THEN
        UPDATE tables SET status = 'available' WHERE id = NEW.table_id;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tables`
--

CREATE TABLE `tables` (
  `id` int(11) NOT NULL,
  `table_number` varchar(10) NOT NULL,
  `capacity` int(11) NOT NULL,
  `status` enum('available','reserved','occupied') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tables`
--

INSERT INTO `tables` (`id`, `table_number`, `capacity`, `status`) VALUES
(1, 'T1', 4, 'available'),
(2, 'T2', 2, 'available'),
(3, 'T3', 6, 'reserved'),
(4, 'T4', 8, 'available'),
(5, 'T5', 4, 'available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `table_id` (`table_id`);

--
-- Indexes for table `tables`
--
ALTER TABLE `tables`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tables`
--
ALTER TABLE `tables`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`table_id`) REFERENCES `tables` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
