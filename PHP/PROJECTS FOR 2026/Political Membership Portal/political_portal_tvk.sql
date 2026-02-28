-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 09:30 AM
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
-- Database: `political_portal_tvk`
--

-- --------------------------------------------------------

--
-- Table structure for table `memberships`
--

CREATE TABLE `memberships` (
  `id` int(6) UNSIGNED NOT NULL,
  `user_id` int(6) UNSIGNED DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `dob` date NOT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `alt_phone` varchar(15) DEFAULT NULL,
  `address` text NOT NULL,
  `state` varchar(50) NOT NULL,
  `district` varchar(50) NOT NULL,
  `assembly_constituency` varchar(100) NOT NULL,
  `parliament_constituency` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `ward` varchar(100) NOT NULL,
  `voter_id` varchar(20) NOT NULL,
  `aadhaar` varchar(12) DEFAULT NULL,
  `marital_status` varchar(20) NOT NULL,
  `occupation` varchar(50) NOT NULL,
  `income_range` varchar(50) DEFAULT NULL,
  `education` varchar(50) NOT NULL,
  `category` varchar(10) DEFAULT NULL,
  `membership_type` varchar(20) NOT NULL,
  `party_wings` text DEFAULT NULL,
  `interests` text DEFAULT NULL,
  `booth_number` varchar(20) NOT NULL,
  `polling_station` varchar(100) NOT NULL,
  `declaration` tinyint(1) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `verified_by` varchar(50) DEFAULT NULL,
  `verification_status` varchar(20) DEFAULT 'pending',
  `reason_rejection` text DEFAULT NULL,
  `approval_date` date DEFAULT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role` varchar(100) DEFAULT NULL,
  `assigned_district` varchar(50) DEFAULT NULL,
  `assigned_constituency` varchar(100) DEFAULT NULL,
  `assigned_city` varchar(100) DEFAULT NULL,
  `assigned_union` varchar(100) DEFAULT NULL,
  `assigned_town` varchar(100) DEFAULT NULL,
  `assigned_village` varchar(100) DEFAULT NULL,
  `assigned_ward` varchar(100) DEFAULT NULL,
  `assigned_area` varchar(100) DEFAULT NULL,
  `assigned_zone` varchar(100) DEFAULT NULL,
  `membership_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memberships`
--

INSERT INTO `memberships` (`id`, `user_id`, `full_name`, `father_name`, `gender`, `dob`, `blood_group`, `mobile`, `email`, `alt_phone`, `address`, `state`, `district`, `assembly_constituency`, `parliament_constituency`, `pincode`, `ward`, `voter_id`, `aadhaar`, `marital_status`, `occupation`, `income_range`, `education`, `category`, `membership_type`, `party_wings`, `interests`, `booth_number`, `polling_station`, `declaration`, `status`, `verified_by`, `verification_status`, `reason_rejection`, `approval_date`, `reg_date`, `role`, `assigned_district`, `assigned_constituency`, `assigned_city`, `assigned_union`, `assigned_town`, `assigned_village`, `assigned_ward`, `assigned_area`, `assigned_zone`, `membership_id`) VALUES
(1, 2, 'Karthik Muralidharan', 'Muralidharan Selvam', 'Male', '1992-06-12', 'O+', '9876543201', 'karthik.m92@gmail.com', '', '25/7, Kalloori Salai, Thoppur, Tiruchirappalli – 620002', 'Tamil Nadu', 'Tiruchirappalli (Trichy)', 'Tiruchirappalli West', 'Tiruchirappalli', '620002', 'Ward 18 – Thoppur Municipality', 'TNJ2345678', '4578 9632 11', 'Single', 'Software Engineer – Private Company', '₹3–6 Lakhs per annum', 'B.E (Computer Science)', 'OBC', 'Primary', 'Youth Wing', 'Social Media Promotion,Ground Volunteering,Booth Management,Fundraising', '125', 'Government Higher Secondary School, Thoppur', 1, 'approved', 'Admin', 'approved', '', '2025-12-06', '2025-12-06 05:21:39', 'மாவட்டச் செயலாளர்', 'Trichy', '', '', '', '', '', '', '', '', 'WYO406EP52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(6) UNSIGNED NOT NULL,
  `username` varchar(30) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(10) DEFAULT 'user',
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `phone`, `password`, `role`, `reg_date`) VALUES
(1, 'admin', '0000000000', '$2y$10$.XopoPgF8YpqJIPu4YmcauFhkjUyCeqX8qUPkK1OxGox5Uz4Hw5K.', 'admin', '2025-12-02 07:28:25'),
(2, 'user1', '1234567890', '$2y$10$.XopoPgF8YpqJIPu4YmcauFhkjUyCeqX8qUPkK1OxGox5Uz4Hw5K.', 'user', '2025-12-02 05:44:55'),
(5, 'user2', '1234567890', '$2y$10$b2N1/dULvsuzjRQZ7jLoyuJ.wQbi/d9LZBB99UWv8sCNeXpGUeJIm', 'user', '2025-12-03 02:28:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `memberships`
--
ALTER TABLE `memberships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `memberships`
--
ALTER TABLE `memberships`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `memberships`
--
ALTER TABLE `memberships`
  ADD CONSTRAINT `memberships_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
