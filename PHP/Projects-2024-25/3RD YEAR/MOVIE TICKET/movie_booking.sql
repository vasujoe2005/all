-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 02, 2025 at 08:50 AM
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
-- Database: `movie_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `shift` varchar(20) NOT NULL,
  `seat_number` varchar(3) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `booking_id` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `booking_date` date NOT NULL DEFAULT '2025-04-01',
  `status` enum('active','cancelled') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `email`, `phone`, `movie_id`, `shift`, `seat_number`, `price`, `booking_id`, `created_at`, `total_price`, `booking_date`, `status`) VALUES
(1, 'User', 'user@gmail.com', '1234567890', 7, '8:00 AM', 'B5', 350.00, 'BOOK_679f1d0be92739.35475985', '2025-02-02 07:21:47', 0.00, '2025-02-28', 'active'),
(2, 'User', 'user@gmail.com', '1234567890', 7, '8:00 AM', 'C4', 350.00, 'BOOK_679f1d0be92739.35475985', '2025-02-02 07:21:47', 0.00, '2025-02-28', 'active'),
(3, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'A1', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:52', 0.00, '2025-02-28', 'active'),
(4, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'A2', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:52', 0.00, '2025-02-28', 'active'),
(5, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'A3', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:52', 0.00, '2025-02-28', 'active'),
(6, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'A4', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:52', 0.00, '2025-02-28', 'active'),
(7, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'A5', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:52', 0.00, '2025-02-28', 'active'),
(8, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'A6', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(9, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'A7', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(10, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'A8', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(11, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'A9', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(12, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'A10', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(13, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'B1', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(14, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'B2', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(15, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'B3', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(16, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'B4', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(17, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'B5', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(18, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'B6', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(19, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'B7', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(20, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'B8', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(21, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'B9', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(22, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'B10', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(23, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'C1', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(24, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'C2', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(25, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'C3', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(26, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'C4', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(27, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'C5', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(28, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'C6', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(29, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'C7', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(30, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'C8', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(31, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'C9', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(32, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'C10', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(33, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'D1', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(34, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'D2', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(35, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'D3', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(36, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'D4', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(37, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'D5', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(38, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'D6', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(39, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'D7', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(40, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'D8', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(41, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'D9', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(42, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'D10', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(43, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'E1', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(44, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'E2', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(45, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'E3', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(46, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'E4', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(47, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'E5', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(48, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'E6', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(49, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'E7', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(50, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'E8', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(51, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'E9', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(52, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'E10', 350.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(53, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'F1', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(54, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'F2', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(55, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'F3', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(56, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'F4', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(57, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'F5', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(58, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'F6', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(59, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'F7', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(60, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'F8', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(61, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'F9', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(62, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'F10', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(63, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'G1', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(64, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'G2', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(65, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'G3', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(66, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'G4', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(67, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'G5', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(68, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'G6', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(69, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'G7', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(70, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'G8', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(71, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'G9', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(72, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'G10', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(73, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'H1', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(74, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'H2', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(75, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'H3', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(76, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'H4', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(77, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'H5', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(78, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'H6', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(79, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'H7', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(80, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'H8', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(81, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'H9', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(82, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'H10', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(83, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'I1', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(84, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'I2', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(85, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'I3', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(86, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'I4', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(87, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'I5', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(88, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'I6', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(89, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'I7', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(90, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'I8', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(91, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'I9', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(92, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'I10', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(93, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'J1', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(94, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'J2', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(95, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'J3', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(96, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'J4', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(97, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'J5', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(98, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'J6', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(99, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'J7', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(100, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'J8', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(101, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'J9', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active'),
(102, 'User', 'user@gmail.com', '1234567890', 2, '6:00 PM', 'J10', 200.00, 'BOOK_679f22ecf0e1f6.06221144', '2025-02-02 07:46:53', 0.00, '2025-02-28', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `status` enum('on_air','coming_soon','archived') DEFAULT 'on_air',
  `airing_from` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`id`, `title`, `description`, `image`, `duration`, `status`, `airing_from`, `created_at`) VALUES
(1, 'Kanguva', 'An action-packed historical drama starring Suriya, delving into the life of a warrior and his quest for justice.', 'https://tse2.mm.bing.net/th?id=OIP.M7iEfeB6QnAmN_qFBYee0AHaLl&pid=Api', 150, 'on_air', '2024-02-13 13:08:00', '2024-12-31 02:20:51'),
(2, 'Amaran', 'Featuring Sivakarthikeyan, this is a high-octane action entertainer with engaging storytelling.', 'https://m.media-amazon.com/images/M/MV5BZDc3MTliZWEtNDg3ZC00OTcwLWFiZDAtODVjODg3M2ZkOGQ2XkEyXkFqcGc@._V1_.jpg', 140, 'on_air', NULL, '2024-12-31 02:20:51'),
(3, 'Meiyazhagan', 'Starring Karthi and directed by Prem Kumar, this film narrates a compelling tale of love and sacrifice.', 'https://tse1.mm.bing.net/th?id=OIP.26ZlHB8iGHOUhH5RgNW3_QAAAA&pid=Api', 145, 'on_air', NULL, '2024-12-31 02:20:51'),
(4, 'Brother', 'A family drama featuring Jayam Ravi and Priyanka Mohan, exploring sibling relationships and personal growth.', 'https://tse2.mm.bing.net/th?id=OIP.XU21Yjuj_acIPB5pqMZh7gHaLk&pid=Api', 130, 'on_air', NULL, '2024-12-31 02:20:51'),
(5, 'Neela Nira Sooriyan', 'Portrays the journey of a transgender individual in a conservative society, directed by Samyuktha Vijayan.', 'https://tse1.mm.bing.net/th?id=OIP.qibM2N5JKu4ASZQfMzytHwHaLg&pid=Api', 150, 'on_air', '2024-07-23 13:13:00', '2024-12-31 02:20:51'),
(6, 'Thangalaan', 'An anticipated period drama starring Vikram with intense performances.', 'https://tse4.mm.bing.net/th?id=OIP.biAXXHffe-9R4dQesyEjbAHaLG&pid=Api', 150, 'on_air', NULL, '2024-12-31 02:20:51'),
(7, 'Viduthalai Part 1', 'Viduthalai (transl. Freedom ; titled on-screen as Viduthalai Part-1) is a 2023 Indian Tamil-language period political crime thriller film directed and co-produced by Vetrimaaran.', 'images/download1.jpeg', 150, 'on_air', '2023-03-31 12:49:00', '2025-02-02 07:20:57'),
(9, 'Veeram ', 'Veeram (transl. Valour) is a 2014 Indian Tamil-language romantic action comedy film directed by Siva .', 'images/download2.jpeg', 138, 'on_air', '2014-01-10 13:00:00', '2025-02-02 07:31:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `phone`, `password`, `created_at`, `role`) VALUES
(1, 'user@gmail.com', '1234567890', '$2y$10$S.QDTi7GreVV9owk1tN.fOvbTiGmC2rrW8bmWHaBq/1mpV7hu1Wkm', '2025-02-02 07:06:38', 'user'),
(2, 'admin@gmail.com', '1234567890', '$2y$10$U/8DD5THhJ0o0.e7hGLD9.uHdaIsDAm1kAchiPgKade50oryjSD/G', '2025-02-02 07:07:14', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
