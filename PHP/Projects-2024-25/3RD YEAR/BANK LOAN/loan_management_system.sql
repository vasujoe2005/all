-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 23, 2025 at 06:56 PM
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
-- Database: `loan_management_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `loan_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `loan_type_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `tenure` int(11) NOT NULL,
  `monthly_installment` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `status` enum('PENDING','ACTIVE','PAID','REJECTED') DEFAULT 'PENDING',
  `total_paid` decimal(10,2) DEFAULT 0.00,
  `total_amount_payable` decimal(10,2) NOT NULL,
  `remaining_balance` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`loan_id`, `user_id`, `loan_type_id`, `amount`, `tenure`, `monthly_installment`, `start_date`, `status`, `total_paid`, `total_amount_payable`, `remaining_balance`) VALUES
(18, 2, 1, 100000.00, 24, 4848.66, '2025-03-06', 'ACTIVE', 29093.96, 116367.96, 66057.38),
(20, 3, 2, 5000000.00, 60, 94356.17, '2025-03-06', 'REJECTED', 0.00, 5661370.09, 5661370.00),
(21, 3, 4, 300000.00, 54, 6921.72, '2025-03-06', 'PENDING', 0.00, 373773.00, 373772.00),
(22, 4, 5, 1499998.00, 12, 131873.66, '2025-03-06', 'PAID', 1450610.26, 1582483.86, -82485.92),
(23, 4, 6, 100000.00, 60, 1796.87, '2025-03-06', 'PENDING', 0.00, 107812.14, 107812.00),
(24, 5, 2, 350000.00, 18, 20223.19, '2025-03-06', 'PENDING', 0.00, 364017.37, 364017.00);

-- --------------------------------------------------------

--
-- Table structure for table `loan_types`
--

CREATE TABLE `loan_types` (
  `loan_type_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `interest_rate` decimal(5,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loan_types`
--

INSERT INTO `loan_types` (`loan_type_id`, `name`, `interest_rate`) VALUES
(1, 'Personal Loan', 15.00),
(2, 'Studies Loan', 5.00),
(3, 'Housing Loan', 11.00),
(4, 'Car Loan', 10.00),
(5, 'Two Wheeler Loan', 10.00),
(6, 'Agriculture Loan', 3.00),
(7, 'Jewelry Loan', 8.00);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` enum('DEPOSIT','WITHDRAWAL','LOAN_PAYMENT') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `user_id`, `type`, `amount`, `transaction_date`) VALUES
(14, 2, 'DEPOSIT', 10000.00, '2024-02-01 05:00:00'),
(15, 2, 'LOAN_PAYMENT', 4823.33, '2024-02-10 06:30:00'),
(16, 3, 'WITHDRAWAL', 5000.00, '2024-01-05 09:50:00'),
(18, 4, 'DEPOSIT', 20000.00, '2024-02-20 03:30:00'),
(19, 4, 'LOAN_PAYMENT', 7612.50, '2024-02-25 06:00:00'),
(20, 5, 'LOAN_PAYMENT', 3866.67, '2024-03-01 10:30:00'),
(21, 5, 'WITHDRAWAL', 8000.00, '2024-02-28 12:15:00'),
(24, 2, 'LOAN_PAYMENT', 4850.66, '2024-11-06 07:47:20'),
(25, 2, 'LOAN_PAYMENT', 4848.66, '2024-12-06 07:47:25'),
(26, 2, 'LOAN_PAYMENT', 4848.66, '2025-01-06 07:47:28'),
(27, 2, 'LOAN_PAYMENT', 4848.66, '2025-02-06 07:47:32'),
(28, 2, 'LOAN_PAYMENT', 4848.66, '2025-03-06 07:47:36'),
(30, 2, 'DEPOSIT', 15000.00, '2025-03-06 07:47:55'),
(31, 4, 'DEPOSIT', 2000000.00, '2025-03-06 07:51:47'),
(32, 4, 'LOAN_PAYMENT', 131873.66, '2024-04-06 07:51:59'),
(33, 4, 'LOAN_PAYMENT', 131873.66, '2024-05-06 07:52:03'),
(34, 4, 'LOAN_PAYMENT', 131873.66, '2024-06-06 07:52:06'),
(35, 4, 'LOAN_PAYMENT', 131873.66, '2024-07-06 07:52:09'),
(36, 4, 'LOAN_PAYMENT', 131873.66, '2024-08-06 07:52:11'),
(37, 4, 'LOAN_PAYMENT', 131873.66, '2024-09-06 07:52:13'),
(38, 4, 'LOAN_PAYMENT', 131873.66, '2024-10-06 07:52:15'),
(39, 4, 'LOAN_PAYMENT', 131873.66, '2024-11-06 07:52:18'),
(40, 4, 'LOAN_PAYMENT', 131873.66, '2024-12-06 07:52:20'),
(41, 4, 'LOAN_PAYMENT', 131873.66, '2025-01-06 07:52:23'),
(42, 4, 'LOAN_PAYMENT', 131873.66, '2025-02-06 07:54:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `account_number` varchar(20) NOT NULL,
  `pin` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `ifsc_code` varchar(20) DEFAULT NULL,
  `branch_name` varchar(100) DEFAULT NULL,
  `balance` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `account_number`, `pin`, `name`, `phone`, `email`, `profile_photo`, `ifsc_code`, `branch_name`, `balance`) VALUES
(1, 'admin', '1234', '', '', '', NULL, NULL, NULL, 0.00),
(2, '1234567890', '1234', 'John Doe', '+919876543210', 'johndoe@email.com', 'uploads/user.png', 'ABCD0123456', 'XYZ Branch', 36224.04),
(3, '9876543210', '1234', 'Alice Smith', '+919812345678', 'alice@email.com', 'uploads/user.png', 'EFGH0987654', 'ABC Branch', 153672.47),
(4, '4567891230', '1234', 'Robert Brown', '+919887766554', 'robert@email.com', 'uploads/user.png', 'IJKL0345621', 'LMN Branch', 579389.74),
(5, '3216549870', '1234', 'Emily White', '+919876543219', 'emily@email.com', 'uploads/user.png', 'MNOP0293847', 'PQR Branch', 100000.00),
(9, '8765432091', '1234', 'User', '1234567890', 'abc@gmail.com', 'uploads/1742723467_user.png', 'SF345678', 'Chennai', 15000.00),
(10, '3456789688', '1234', 'User1', '1234567890', 'user1@gmail.com', 'uploads/1742723519_user.png', 'SF345678', 'Chennai', 25000.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`loan_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `loan_type_id` (`loan_type_id`);

--
-- Indexes for table `loan_types`
--
ALTER TABLE `loan_types`
  ADD PRIMARY KEY (`loan_type_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `account_number` (`account_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `loan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `loan_types`
--
ALTER TABLE `loan_types`
  MODIFY `loan_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`loan_type_id`) REFERENCES `loan_types` (`loan_type_id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
