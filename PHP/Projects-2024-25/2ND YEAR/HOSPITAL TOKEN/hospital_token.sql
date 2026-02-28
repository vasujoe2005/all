-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 16, 2025 at 08:06 AM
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
-- Database: `hospital_token`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`, `name`, `created_at`) VALUES
(1, 'admin', '$2y$10$OxG7LtQjpUzfsoIf0Q0jB.JBfvNiI88fep5EhglRwSka5JFfYKA.q', 'System Administrator', '2025-03-07 11:30:28');

-- --------------------------------------------------------

--
-- Table structure for table `tokens`
--

CREATE TABLE `tokens` (
  `token_id` int(11) NOT NULL,
  `token_number` varchar(20) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `patient_age` int(11) DEFAULT NULL,
  `patient_dob` date DEFAULT NULL,
  `patient_phone` varchar(20) DEFAULT NULL,
  `patient_email` varchar(100) DEFAULT NULL,
  `problem` text DEFAULT NULL,
  `is_emergency` tinyint(1) DEFAULT 0,
  `status` enum('waiting','current','completed','cancelled') DEFAULT 'waiting',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tokens`
--

INSERT INTO `tokens` (`token_id`, `token_number`, `patient_name`, `patient_age`, `patient_dob`, `patient_phone`, `patient_email`, `problem`, `is_emergency`, `status`, `created_at`) VALUES
(3, '250307-001', 'John Doe', 35, '1989-05-12', '9876543210', 'johndoe@example.com', 'Fever and headache', 0, 'current', '2025-03-07 11:38:57'),
(4, '250307-002', 'Jane Smith', 28, '1996-08-23', '9876543211', 'janesmith@example.com', 'Cough and cold', 0, 'waiting', '2025-03-07 11:38:57'),
(5, '250307-003', 'Michael Johnson', 42, '1982-11-30', '9876543212', 'michaelj@example.com', 'Back pain', 0, 'waiting', '2025-03-07 11:38:57'),
(6, '250307-004', 'Emily Davis', 50, '1974-04-15', '9876543213', 'emilyd@example.com', 'Diabetes checkup', 0, 'waiting', '2025-03-07 11:38:57'),
(7, '250307-005', 'Robert Brown', 60, '1964-07-07', '9876543214', 'robertb@example.com', 'Heart palpitations', 0, 'waiting', '2025-03-07 11:38:57'),
(8, '250307-006', 'Olivia ', 25, '1999-02-10', '9876543215', 'oliviaw@example.com', 'Migraine', 0, 'waiting', '2025-03-07 11:38:57'),
(9, '250307-007', 'William Martinez', 55, '1969-09-21', '9876543216', 'williamm@example.com', 'Hypertension', 0, 'waiting', '2025-03-07 11:38:57'),
(10, '250307-008', 'Sophia Anderson', 38, '1986-06-18', '9876543217', 'sophiaa@example.com', 'Skin allergy', 0, 'waiting', '2025-03-07 11:38:57'),
(11, '250307-009', 'James Thomas', 45, '1979-03-25', '9876543218', 'jamest@example.com', 'Asthma', 0, 'waiting', '2025-03-07 11:38:57'),
(12, '250307-010', 'Isabella White', 32, '1992-12-12', '9876543219', 'isabellaw@example.com', 'Throat infection', 0, 'waiting', '2025-03-07 11:38:57'),
(13, '250307-011', 'Benjamin Harris', 48, '1976-01-29', '9876543220', 'benjaminh@example.com', 'High cholesterol', 0, 'waiting', '2025-03-07 11:38:57'),
(14, '250307-012', 'Charlotte Clark', 29, '1995-05-05', '9876543221', 'charlottec@example.com', 'Ear pain', 0, 'waiting', '2025-03-07 11:38:57'),
(15, '250307-013', 'Alexander Lewis', 40, '1984-08-14', '9876543222', 'alexanderl@example.com', 'Knee pain', 0, 'waiting', '2025-03-07 11:38:57'),
(16, '250307-014', 'Mia Walker', 33, '1991-11-09', '9876543223', 'miaw@example.com', 'Acid reflux', 0, 'waiting', '2025-03-07 11:38:57'),
(17, '250307-015', 'Daniel Hall', 52, '1972-07-28', '9876543224', 'danielh@example.com', 'Frequent dizziness', 0, 'waiting', '2025-03-07 11:38:57'),
(18, '250307-016', 'Evelyn Allen', 27, '1997-02-17', '9876543225', 'evelyna@example.com', 'Abdominal pain', 0, 'waiting', '2025-03-07 11:38:57'),
(19, '250307-017', 'Matthew Young', 39, '1985-04-06', '9876543226', 'matthewy@example.com', 'Joint pain', 0, 'waiting', '2025-03-07 11:38:57'),
(20, '250307-018', 'Amelia King', 24, '2000-10-30', '9876543227', 'ameliak@example.com', 'Toothache', 0, 'waiting', '2025-03-07 11:38:57'),
(21, '250307-019', 'David Wright', 58, '1966-03-19', '9876543228', 'davidw@example.com', 'Chest pain', 0, 'waiting', '2025-03-07 11:38:57'),
(22, '250307-020', 'Harper Scott', 31, '1993-06-25', '9876543229', 'harpers@example.com', 'Eye irritation', 0, 'waiting', '2025-03-07 11:38:57'),
(23, '250307-021', 'Joe', 20, '2005-08-19', '9566975375', 'vasujoe1985@gmail.com', 'Leg injury', 0, 'waiting', '2025-03-07 16:39:08'),
(24, '250307-022', 'patient1', 45, '1979-11-02', '1234567890', 'patient@gmail.com', 'Throat infection', 0, 'waiting', '2025-03-07 16:53:20'),
(25, '250307-023', 'patient2', 36, '1992-06-04', '1234567890', 'patient@gmail.com', 'Leg pain', 0, 'waiting', '2025-03-07 16:56:20'),
(26, '250307-024', 'patient3', 34, '1998-03-04', '1234567890', 'patient@gmail.com', 'Leg pain', 0, 'waiting', '2025-03-07 16:57:51'),
(27, '250307-025', 'patient4', 25, '2000-01-04', '1234567890', 'patient@gmail.com', 'Leg injury', 0, 'waiting', '2025-03-07 16:59:03'),
(28, '250307-026', 'patient5', 21, '1999-07-06', '1234567890', 'patient@gmail.com', 'Chest pain', 0, 'waiting', '2025-03-07 17:01:13'),
(29, '250315-001', 'Joe', 52, '1999-05-11', '1234567890', 'patient@gmail.com', 'fever', 0, 'waiting', '2025-03-15 17:25:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tokens`
--
ALTER TABLE `tokens`
  ADD PRIMARY KEY (`token_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tokens`
--
ALTER TABLE `tokens`
  MODIFY `token_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
