-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 16, 2025 at 06:25 AM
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
-- Database: `restaurant_booking`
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
(17, 'User', 'user@gmail.com', '1234567890', '123456789012', '2025-03-16 05:03:36'),
(18, 'User1', 'user1@gmail.com', '9876543210', '123456789012', '2025-03-16 05:04:06'),
(19, 'User2', 'user2@gmail.com', '9876501234', '123456789012', '2025-03-16 05:04:49'),
(20, 'User3', 'user3@gmail.com', '9876501234', '123456789012', '2025-03-16 05:05:30'),
(21, 'User4', 'user4@gmail.com', '1234567890', '123456789012', '2025-03-16 05:06:06'),
(22, 'User5', 'user5@gmail.com', '9876501234', '123456789012', '2025-03-16 05:06:39'),
(23, 'User6', 'user6@gmail.com', '9876543210', '123456789012', '2025-03-16 05:07:12'),
(24, 'User7', 'user7@gmail.com', '9876543210', '123456789012', '2025-03-16 05:07:48'),
(25, 'Prabakar', 'ppraba@gmail.com', '9942644411', '123456789012', '2025-03-16 05:18:52');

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
(17, 17, 2, '2025-05-15', '17:30:00', 'confirmed', '2025-03-16 05:03:36'),
(18, 18, 3, '2025-05-14', '14:30:00', 'confirmed', '2025-03-16 05:04:06'),
(19, 19, 4, '2025-05-16', '17:30:00', 'confirmed', '2025-03-16 05:04:49'),
(20, 20, 4, '2025-05-15', '17:30:00', 'confirmed', '2025-03-16 05:05:30'),
(21, 21, 2, '2025-05-14', '14:30:00', 'confirmed', '2025-03-16 05:06:06'),
(22, 22, 1, '2025-05-16', '17:30:00', 'confirmed', '2025-03-16 05:06:39'),
(23, 23, 5, '2025-05-14', '15:30:00', 'confirmed', '2025-03-16 05:07:12'),
(24, 24, 1, '2025-05-14', '15:30:00', 'confirmed', '2025-03-16 05:07:48'),
(26, 25, 4, '2025-03-16', '15:30:00', 'confirmed', '2025-03-16 05:24:55'),
(27, 25, 4, '2025-03-10', '15:30:00', 'confirmed', '2025-03-16 05:25:22');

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
(1, 'T1', 4, 'reserved'),
(2, 'T2', 2, 'reserved'),
(3, 'T3', 6, 'reserved'),
(4, 'T4', 8, 'reserved'),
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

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
