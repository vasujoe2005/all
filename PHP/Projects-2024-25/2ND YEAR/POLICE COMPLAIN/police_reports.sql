-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 11, 2025 at 07:26 PM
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
-- Database: `police_reports`
--

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `victim_phone` varchar(15) NOT NULL,
  `crime_type` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `report_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `suspect_name` varchar(100) DEFAULT NULL,
  `suspect_age` int(11) DEFAULT NULL,
  `suspect_address` varchar(255) DEFAULT NULL,
  `suspect_phone` varchar(15) DEFAULT NULL,
  `action_taken` text DEFAULT NULL,
  `suspect_found` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `user_name`, `victim_phone`, `crime_type`, `description`, `location`, `report_time`, `suspect_name`, `suspect_age`, `suspect_address`, `suspect_phone`, `action_taken`, `suspect_found`) VALUES
(1, 'Johnny', '9876543210', 'Theft', 'My wallet was stolen from my bag while I was shopping.', '123 Main St, Springfield', '2023-10-01 09:00:00', NULL, NULL, NULL, NULL, NULL, 0),
(2, 'Kumar', '7896543210', 'Cyber Crime', 'Received threatening emails from an unknown sender.', '456 Elm St, Springfield', '2023-10-02 03:45:00', 'Kishore', 42, 'abc street', '1234567890', 'brought to court', 1),
(3, 'Alice ', '8907654321', 'Domestic Violence', 'Heard loud shouting and screaming from my neighbor\'s house.', '789 Oak St, Springfield', '2023-10-03 06:15:00', NULL, NULL, NULL, NULL, NULL, 0),
(4, 'Bobby', '8765432091', 'Drug Dealing', 'Saw suspicious activity in the parking lot of the mall.', '101 Pine St, Springfield', '2023-10-04 11:30:00', 'Kishore', 35, 'xyz nagar', '0987654321', 'Fined Rs.15,000', 1),
(5, 'Charlie Davis', '9876540321', 'Hit and Run', 'A car hit my parked vehicle and drove away.', '202 Maple St, Springfield', '2023-10-05 15:00:00', 'Guru Prakash', 45, '193 Apple St, Springfield', '9513264782', 'Paid fine and taken to court', 1),
(6, 'Diana Mary', '9876543210', 'Vandalism', 'Graffiti was sprayed on the wall of the local park.', '303 Cedar St, Springfield', '2023-10-06 07:30:00', 'Georgie', 18, '145 Mapple St, Springfield', '7418529630', 'Made to clean the property and made to do social service', 1),
(7, 'Ethan ', '8526374190', 'Theft', 'My bicycle was stolen from the front yard.', '404 Birch St, Springfield', '2023-10-07 16:45:00', 'John', 45, '143 Apple St, Springfield', '7418526390', 'taken to court', 1),
(8, 'Ismail', '890-123-4567', 'Cyber Crime', 'My social media account was hacked.', '505 Walnut St, Springfield', '2023-10-08 13:15:00', NULL, NULL, NULL, NULL, NULL, 0),
(9, 'George ', '901-234-5678', 'Domestic Violence', 'Witnessed a domestic dispute next door.', '606 Spruce St, Springfield', '2023-10-09 05:00:00', 'John', 56, 'abc street', '9876541230', 'Taken legal actions', 1),
(10, 'Prince', '9516323847', 'Drug Dealing', 'Saw someone selling drugs in the alley.', '707 Cherry St, Springfield', '2023-10-10 09:30:00', NULL, NULL, NULL, NULL, NULL, 0),
(11, 'Sarah', '9876543211', 'Theft', 'My laptop was stolen from my office.', '888 Maple St, Springfield', '2023-10-11 03:30:00', NULL, NULL, NULL, NULL, NULL, 0),
(12, 'Michael', '7896543211', 'Cyber Crime', 'Received a phishing email pretending to be from my bank.', '999 Pine St, Springfield', '2023-10-12 08:45:00', NULL, NULL, NULL, NULL, NULL, 0),
(13, 'Jessica', '8907654322', 'Domestic Violence', 'Heard my neighbor yelling and saw them pushing someone.', '111 Oak St, Springfield', '2023-10-13 14:00:00', NULL, NULL, NULL, NULL, NULL, 0),
(14, 'David', '8765432100', 'Drug Dealing', 'Saw a group exchanging small packages in the park.', '222 Cedar St, Springfield', '2023-10-14 11:15:00', NULL, NULL, NULL, NULL, NULL, 0),
(15, 'Emma', '9876540322', 'Hit and Run', 'A car hit my fence and drove off without stopping.', '333 Birch St, Springfield', '2023-10-15 05:30:00', 'Sam Wilson', 30, '444 Elm St, Springfield', '1234567890', 'Paid fine and taken to court', 1),
(16, 'Liam', '9876543212', 'Vandalism', 'Someone broke the windows of the community center.', '555 Walnut St, Springfield', '2023-10-16 14:30:00', 'Tommy', 25, '666 Maple St, Springfield', '0987654321', 'Made to pay for damages', 1),
(17, 'Olivia', '8907654323', 'Theft', 'My purse was stolen while I was at the coffee shop.', '777 Cherry St, Springfield', '2023-10-17 10:00:00', 'Jake', 28, '888 Oak St, Springfield', '2345678901', 'Taken to court', 1),
(18, 'Noah', '9012345679', 'Cyber Crime', 'My credit card information was stolen online.', '999 Spruce St, Springfield', '2023-10-18 06:30:00', NULL, NULL, NULL, NULL, NULL, 0),
(19, 'Sophia', '9516323848', 'Domestic Violence', 'Saw a couple fighting and one person was pushed.', '1010 Pine St, Springfield', '2023-10-19 13:00:00', NULL, NULL, NULL, NULL, NULL, 0),
(20, 'James', '8526374191', 'Drug Dealing', 'Witnessed someone selling drugs near the school.', '1111 Cedar St, Springfield', '2023-10-20 08:30:00', NULL, NULL, NULL, NULL, NULL, 0),
(23, 'Raja', '1234567890', 'Hit and Run', 'Car ran over 2 pedestrians in highwqay 46', 'Tirunelveli', '2025-01-09 11:15:00', NULL, NULL, NULL, NULL, NULL, 0),
(24, 'Raja', '1234567890', 'Hit and Run', 'on the park', 'Tirunelveli', '2025-01-29 13:00:00', 'John', 34, 'abc street', '9876541230', 'paid fine', 1),
(25, 'Aravid', '1234567890', 'Theft', 'xyz', 'Nazereth', '2025-02-03 10:00:00', NULL, NULL, NULL, NULL, NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
