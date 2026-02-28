-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 11, 2025 at 07:22 PM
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
-- Database: `poly_admission`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `aadhaar_number` varchar(12) NOT NULL,
  `permanent_address` text NOT NULL,
  `course` varchar(100) NOT NULL,
  `father_name` varchar(100) NOT NULL,
  `mother_name` varchar(100) NOT NULL,
  `guardian_name` varchar(100) DEFAULT NULL,
  `father_phone` varchar(15) NOT NULL,
  `mother_phone` varchar(15) NOT NULL,
  `guardian_phone` varchar(15) DEFAULT NULL,
  `school_name` varchar(100) NOT NULL,
  `school_address` text NOT NULL,
  `cutoff_percentage` decimal(5,2) NOT NULL,
  `marks_physics` int(11) NOT NULL,
  `marks_chemistry` int(11) NOT NULL,
  `marks_mathematics` int(11) NOT NULL,
  `sslc_percentage` decimal(5,2) NOT NULL,
  `hse_percentage` decimal(5,2) NOT NULL,
  `community` varchar(50) NOT NULL,
  `nationality` varchar(50) NOT NULL,
  `disability` varchar(50) DEFAULT NULL,
  `admission_quota` enum('management_quota','government_quota','sports_quota','other_state_quota','nri_quota') NOT NULL,
  `scholarship_availability` enum('yes','no') NOT NULL,
  `scholarship_id` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','accepted','declined','held') NOT NULL DEFAULT 'pending',
  `admission_type` enum('Direct first year','Lateral entry') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `user_id`, `full_name`, `dob`, `gender`, `phone`, `email`, `aadhaar_number`, `permanent_address`, `course`, `father_name`, `mother_name`, `guardian_name`, `father_phone`, `mother_phone`, `guardian_phone`, `school_name`, `school_address`, `cutoff_percentage`, `marks_physics`, `marks_chemistry`, `marks_mathematics`, `sslc_percentage`, `hse_percentage`, `community`, `nationality`, `disability`, `admission_quota`, `scholarship_availability`, `scholarship_id`, `created_at`, `status`, `admission_type`) VALUES
(4, 3, 'Arjun Sharma', '2004-12-10', 'Male', '9876543210', 'arjun@gmail.com', '234567890123', '123 Main St, Chennai', 'Diploma Computer Engineering', 'Ramesh Sharma', 'Meena Sharma', NULL, '9876543210', '9123456789', NULL, 'National High School', '456 School Rd, Chennai', 189.75, 90, 92, 89, 94.00, 91.00, 'OBC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025A', '2025-01-18 03:00:00', 'pending', 'Direct first year'),
(5, 4, 'Meera Krishnan', '2005-03-15', 'Female', '8765432190', 'meera@gmail.com', '345678901234', '789 Market St, Bangalore', 'Diploma Electrical and Electronics Engineering', 'Krishnan R', 'Lakshmi K', NULL, '8765432190', '9823456712', NULL, 'Sunrise Academy', '123 Academy Rd, Bangalore', 182.25, 88, 85, 90, 92.50, 89.25, 'SC', 'Indian', 'No', 'sports_quota', 'no', NULL, '2025-01-18 03:05:00', 'accepted', 'Direct first year'),
(6, 5, 'Ravi Teja', '2003-11-05', 'Male', '7654321987', 'ravi@gmail.com', '456789012345', '654 Temple Rd, Hyderabad', 'Diploma Civil Engineering', 'Teja Sr.', 'Ravi Latha', NULL, '7654321987', '8912345678', NULL, 'Modern Public School', '789 Modern Rd, Hyderabad', 172.80, 85, 84, 80, 88.00, 85.00, 'ST', 'Indian', NULL, 'management_quota', 'no', NULL, '2025-01-18 03:10:00', 'accepted', 'Lateral entry'),
(10, 5, 'Nithya R', '2005-06-18', 'Female', '9123456789', 'nithya@gmail.com', '456789012345', '567 River Rd, Pune', 'Diploma Mechanical Engineering', 'Rajesh N', 'Maya N', NULL, '9123456789', '9234567891', NULL, 'Ocean View School', 'Pune', 182.50, 88, 89, 90, 93.00, 91.00, 'General', 'Indian', NULL, 'sports_quota', 'no', NULL, '2025-01-18 00:40:00', 'accepted', 'Lateral entry'),
(11, 1, 'Vikram Iyer', '2004-11-19', 'Male', '8765432109', 'vikram@gmail.com', '678901234567', '789 Sunset Blvd, Bangalore', 'Diploma Mechanical Engineering', 'Iyer P', 'Radha I', NULL, '8765432109', '9012345678', NULL, 'Sunrise Academy', 'Bangalore', 190.00, 92, 93, 94, 94.50, 92.75, 'BC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025D', '2025-01-18 00:45:00', 'declined', 'Direct first year'),
(12, 6, 'Meghna R', '2005-09-15', 'Female', '7654321987', 'meghna@gmail.com', '789012345678', '654 Temple Rd, Chennai', 'Diploma Electrical and Electronics Engineering', 'Ramesh R', 'Latha R', NULL, '7654321987', '8912345678', NULL, 'Modern Public School', 'Chennai', 185.80, 90, 89, 88, 92.00, 90.50, 'SC', 'Indian', NULL, 'management_quota', 'no', '', '2025-01-18 00:50:00', 'held', 'Direct first year'),
(13, 3, 'Harish Kumar', '2005-04-22', 'Male', '9123456789', 'harish@gmail.com', '345678901234', '321 Market St, Chennai', 'Diploma Mechanical Engineering', 'Kumar R', 'Lakshmi R', NULL, '9123456789', '9234567891', NULL, 'High School', 'Chennai', 180.75, 90, 85, 87, 91.00, 88.50, 'SC', 'Indian', NULL, 'sports_quota', 'no', NULL, '2025-01-18 00:40:00', 'pending', 'Lateral entry'),
(14, 4, 'Shalini T', '2004-05-12', 'Female', '9988776654', 'shalini@gmail.com', '567890123456', '890 Hill St, Chennai', 'Diploma Automobile Engineering', 'Tirupati S', 'Meera T', NULL, '9988776654', '9345678912', NULL, 'Hilltop High School', 'Chennai', 176.50, 88, 84, 83, 90.00, 89.00, 'BC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025E', '2025-01-18 00:55:00', 'accepted', 'Direct first year'),
(15, 5, 'Aravind K', '2004-12-28', 'Male', '9876543120', 'aravind@gmail.com', '678901234568', '678 Valley Rd, Hyderabad', 'Diploma Automobile Engineering', 'Krishna A', 'Lakshmi A', NULL, '9876543120', '9123456789', NULL, 'National School', 'Hyderabad', 183.50, 89, 88, 90, 91.00, 90.25, 'ST', 'Indian', NULL, 'government_quota', 'no', NULL, '2025-01-18 01:00:00', 'declined', 'Direct first year'),
(16, 1, 'Priya N', '2005-03-10', 'Female', '9876543121', 'priya@gmail.com', '567890123457', '234 Park Ave, Bangalore', 'Diploma Mechanical Engineering', 'Narayan P', 'Meena N', NULL, '9876543121', '9012345678', NULL, 'Park School', 'Bangalore', 179.50, 85, 86, 88, 90.00, 88.50, 'BC', 'Indian', NULL, 'management_quota', 'no', NULL, '2025-01-18 01:05:00', 'pending', 'Lateral entry'),
(17, 6, 'Rohit M', '2005-06-18', 'Male', '7654321098', 'rohit@gmail.com', '123456789014', '567 Sunrise Rd, Pune', 'Diploma Mechanical Engineering', 'Mohan R', 'Sunita M', NULL, '7654321098', '8912345670', NULL, 'Sunrise Academy', 'Pune', 182.50, 89, 88, 90, 92.00, 91.50, 'General', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025F', '2025-01-18 01:10:00', 'held', 'Direct first year'),
(18, 3, 'Karthik S', '2005-02-25', 'Male', '9987654321', 'karthik@gmail.com', '123456789015', '12 Tech Park Rd, Chennai', 'Diploma Computer Engineering', 'Suresh K', 'Latha K', NULL, '9987654321', '9123456780', NULL, 'Tech High School', 'Chennai', 191.50, 95, 94, 92, 96.00, 94.50, 'BC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025G', '2025-01-18 01:15:00', 'declined', 'Direct first year'),
(19, 5, 'Ananya R', '2005-07-10', 'Female', '9876541234', 'ananya@gmail.com', '234567890124', '45 Garden Rd, Pune', 'Diploma Computer Engineering', 'Ramesh A', 'Sunita A', NULL, '9876541234', '9123456710', NULL, 'Garden View School', 'Pune', 188.75, 92, 91, 93, 94.00, 92.25, 'General', 'Indian', NULL, 'sports_quota', 'no', NULL, '2025-01-18 01:20:00', 'accepted', 'Lateral entry'),
(20, 4, 'Vivek N', '2005-03-15', 'Male', '8765432198', 'vivek@gmail.com', '345678901235', '78 Hilltop Rd, Bangalore', 'Diploma Computer Engineering', 'Narayan V', 'Meera V', NULL, '8765432198', '9012345679', NULL, 'Hilltop High School', 'Bangalore', 189.00, 93, 92, 91, 95.00, 93.50, 'OBC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025H', '2025-01-18 01:25:00', 'accepted', 'Direct first year'),
(21, 6, 'Sneha K', '2005-09-18', 'Female', '7654321986', 'sneha@gmail.com', '456789012345', '123 Modern Rd, Hyderabad', 'Diploma Computer Engineering', 'Krishna S', 'Lakshmi S', NULL, '7654321986', '8912345671', NULL, 'Modern Public School', 'Hyderabad', 187.50, 90, 89, 91, 93.50, 91.75, 'SC', 'Indian', NULL, 'management_quota', 'no', NULL, '2025-01-18 01:30:00', 'held', 'Direct first year'),
(22, 1, 'Aarav S', '2004-11-25', 'Male', '6543219876', 'aarav@gmail.com', '567890123458', '789 Sunrise Blvd, Chennai', 'Diploma Computer Engineering', 'Srinivasan A', 'Latha S', NULL, '6543219876', '9123456789', NULL, 'Sunrise Academy', 'Chennai', 190.25, 94, 92, 93, 96.00, 93.75, 'BC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025I', '2025-01-18 01:35:00', 'pending', 'Lateral entry'),
(23, 3, 'Ashwin V', '2005-04-20', 'Male', '9876543211', 'ashwin@gmail.com', '678901234569', '234 Valley Rd, Mumbai', 'Diploma Automobile Engineering', 'Venkatesh A', 'Meera V', NULL, '9876543211', '9123456700', NULL, 'Valley School', 'Mumbai', 186.50, 88, 86, 89, 91.00, 90.50, 'General', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025J', '2025-01-18 01:40:00', 'pending', 'Direct first year'),
(24, 5, 'Rhea S', '2005-06-12', 'Female', '8765432101', 'rhea@gmail.com', '789012345679', '567 Park St, Pune', 'Diploma Automobile Engineering', 'Sharma K', 'Latha R', NULL, '8765432101', '8912345701', NULL, 'Park View High', 'Pune', 183.75, 86, 85, 87, 90.00, 89.25, 'SC', 'Indian', NULL, 'sports_quota', 'no', NULL, '2025-01-18 01:45:00', 'accepted', 'Direct first year'),
(25, 4, 'Aditya K', '2005-02-14', 'Male', '7654321090', 'aditya@gmail.com', '890123456789', '789 Greenway Rd, Delhi', 'Diploma Mechanical Engineering', 'Kumar R', 'Meena R', NULL, '7654321090', '9123456702', NULL, 'Greenway School', 'Delhi', 185.50, 89, 88, 90, 92.00, 91.00, 'OBC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025K', '2025-01-18 01:50:00', 'pending', 'Lateral entry'),
(26, 6, 'Ishita P', '2005-08-22', 'Female', '6543210987', 'ishita@gmail.com', '901234567890', '345 Tech Rd, Hyderabad', 'Diploma Automobile Engineering', 'Prakash I', 'Latha P', NULL, '6543210987', '9234567892', NULL, 'Tech High School', 'Hyderabad', 182.75, 87, 86, 89, 91.00, 90.25, 'BC', 'Indian', NULL, 'management_quota', 'no', NULL, '2025-01-18 01:55:00', 'pending', 'Lateral entry'),
(27, 1, 'Rohan A', '2005-03-18', 'Male', '5432109876', 'rohan@gmail.com', '123456789016', '456 Sunset Blvd, Bangalore', 'Diploma Mechanical Engineering', 'Anand R', 'Lakshmi A', NULL, '5432109876', '9123456710', NULL, 'Sunset Academy', 'Bangalore', 184.25, 88, 87, 89, 92.00, 90.50, 'General', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025L', '2025-01-18 02:00:00', 'accepted', 'Direct first year'),
(28, 1, 'Pranav M', '2005-01-15', 'Male', '9876543120', 'pranav@gmail.com', '123456789017', '12 Green Rd, Chennai', 'Diploma Civil Engineering', 'Mohan P', 'Radha M', NULL, '9876543120', '9123456711', NULL, 'Green High School', 'Chennai', 182.75, 85, 86, 87, 89.00, 88.25, 'BC', 'Indian', NULL, 'government_quota', 'no', NULL, '2025-01-18 02:05:00', 'accepted', 'Direct first year'),
(29, 4, 'Siddharth J', '2005-03-22', 'Male', '8765432109', 'siddharth@gmail.com', '234567890125', '456 Hilltop Rd, Bangalore', 'Diploma Civil Engineering', 'Jayaram S', 'Latha J', NULL, '8765432109', '9012345671', NULL, 'Hilltop School', 'Bangalore', 181.50, 84, 85, 86, 88.00, 87.50, 'SC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025M', '2025-01-18 02:10:00', 'held', 'Lateral entry'),
(30, 3, 'Ritika P', '2005-02-25', 'Female', '7654321098', 'ritika@gmail.com', '345678901236', '789 Sunrise Blvd, Mumbai', 'Diploma Civil Engineering', 'Prakash R', 'Lakshmi P', NULL, '7654321098', '9234567893', NULL, 'Sunrise Academy', 'Mumbai', 183.00, 86, 85, 87, 90.00, 89.25, 'General', 'Indian', NULL, 'sports_quota', 'no', NULL, '2025-01-18 02:15:00', 'declined', 'Direct first year'),
(31, 6, 'Aditi L', '2005-05-18', 'Female', '6543210986', 'aditi@gmail.com', '456789012346', '321 Modern Rd, Hyderabad', 'Diploma Civil Engineering', 'Lalit K', 'Suman L', NULL, '6543210986', '9123456785', NULL, 'Modern High School', 'Hyderabad', 181.00, 84, 83, 85, 87.00, 86.50, 'OBC', 'Indian', NULL, 'management_quota', 'no', NULL, '2025-01-18 02:20:00', 'pending', 'Lateral entry'),
(32, 5, 'Varun K', '2005-06-10', 'Male', '5432109877', 'varun@gmail.com', '567890123459', '789 Sunset Blvd, Pune', 'Diploma Civil Engineering', 'Krishna V', 'Maya V', NULL, '5432109877', '9123456712', NULL, 'Sunset High School', 'Pune', 182.25, 85, 86, 87, 89.00, 88.50, 'BC', 'Indian', NULL, 'government_quota', 'no', NULL, '2025-01-18 02:25:00', 'accepted', 'Direct first year'),
(33, 3, 'Rohit S', '2005-09-12', 'Male', '9987654321', 'rohit@gmail.com', '678901234570', '12 Park Rd, Mumbai', 'Diploma Electrical and Electronics Engineering', 'Suresh R', 'Latha S', NULL, '9987654321', '9123456713', NULL, 'Park View School', 'Mumbai', 184.50, 87, 88, 89, 91.00, 90.50, 'General', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025N', '2025-01-18 02:30:00', 'pending', 'Direct first year'),
(34, 6, 'Pooja I', '2005-07-22', 'Female', '8765432102', 'pooja@gmail.com', '789012345680', '456 Ocean Blvd, Pune', 'Diploma Electrical and Electronics Engineering', 'Ishwar R', 'Latha I', NULL, '8765432102', '8912345789', NULL, 'Ocean View High', 'Pune', 182.25, 86, 85, 87, 90.00, 89.25, 'OBC', 'Indian', NULL, 'sports_quota', 'no', NULL, '2025-01-18 02:35:00', 'pending', 'Direct first year'),
(35, 5, 'Ravi K', '2005-02-10', 'Male', '7654321097', 'ravi@gmail.com', '890123456790', '567 Hilltop Rd, Bangalore', 'Diploma Electrical and Electronics Engineering', 'Krishna R', 'Meena K', NULL, '7654321097', '9012345678', NULL, 'Hilltop Academy', 'Bangalore', 181.75, 85, 86, 88, 89.00, 88.75, 'SC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025O', '2025-01-18 02:40:00', 'declined', 'Lateral entry'),
(36, 1, 'Arun J', '2005-04-25', 'Male', '6543210985', 'arun@gmail.com', '901234567890', '789 Valley Rd, Chennai', 'Diploma Electrical and Electronics Engineering', 'Jayaraj K', 'Maya J', NULL, '6543210985', '9123456714', NULL, 'Valley High School', 'Chennai', 183.25, 87, 88, 90, 92.00, 91.00, 'General', 'Indian', NULL, 'management_quota', 'no', NULL, '2025-01-18 02:45:00', 'accepted', 'Lateral entry'),
(37, 4, 'Anjali L', '2005-03-05', 'Female', '5432109876', 'anjali@gmail.com', '123456789018', '123 Tech Rd, Bangalore', 'Diploma Electrical and Electronics Engineering', 'Lakshmi R', 'Krishna L', NULL, '5432109876', '9012345679', NULL, 'Tech High School', 'Bangalore', 182.50, 86, 87, 89, 91.00, 90.50, 'BC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025P', '2025-01-18 02:50:00', 'accepted', 'Direct first year'),
(38, 3, 'Arvind N', '2005-09-18', 'Male', '9876543101', 'arvind@gmail.com', '567890123460', '456 Greenway Blvd, Mumbai', 'Diploma Electronics and Communication Engineering', 'Narayan S', 'Meera N', NULL, '9876543101', '9012345670', NULL, 'Greenway High School', 'Mumbai', 185.50, 88, 89, 90, 92.00, 91.50, 'OBC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025Q', '2025-01-18 02:55:00', 'pending', 'Direct first year'),
(39, 6, 'Priya S', '2005-01-28', 'Female', '8765432098', 'priya@gmail.com', '678901234581', '123 Hilltop Rd, Pune', 'Diploma Electronics and Communication Engineering', 'Suresh L', 'Latha S', NULL, '8765432098', '8912345701', NULL, 'Hilltop Academy', 'Pune', 183.75, 87, 88, 89, 91.00, 90.75, 'General', 'Indian', NULL, 'sports_quota', 'no', NULL, '2025-01-18 03:00:00', 'held', 'Direct first year'),
(40, 1, 'Vinay K', '2005-06-20', 'Male', '7654321099', 'vinay@gmail.com', '789012345691', '789 Sunset Blvd, Bangalore', 'Diploma Electronics and Communication Engineering', 'Krishna L', 'Meena K', NULL, '7654321099', '9123456713', NULL, 'Sunset High School', 'Bangalore', 184.50, 88, 87, 89, 92.00, 91.50, 'BC', 'Indian', NULL, 'management_quota', 'no', NULL, '2025-01-18 03:05:00', 'accepted', 'Lateral entry'),
(41, 5, 'Sanjay R', '2005-02-02', 'Male', '6543210978', 'sanjay@gmail.com', '890123456781', '123 Modern Rd, Chennai', 'Diploma Electronics and Communication Engineering', 'Ramesh R', 'Maya S', NULL, '6543210978', '9234567894', NULL, 'Modern Academy', 'Chennai', 183.00, 86, 87, 88, 90.00, 89.50, 'SC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025R', '2025-01-18 03:10:00', 'accepted', 'Lateral entry'),
(42, 4, 'Divya L', '2005-05-12', 'Female', '5432109865', 'divya@gmail.com', '567890123471', '234 Ocean Blvd, Hyderabad', 'Diploma Electronics and Communication Engineering', 'Lalit R', 'Meera L', NULL, '5432109865', '9012345789', NULL, 'Ocean View School', 'Hyderabad', 184.00, 87, 88, 89, 91.00, 90.25, 'General', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025S', '2025-01-18 03:15:00', 'declined', 'Direct first year'),
(43, 3, 'Rahul Nair', '2005-01-10', 'Male', '9988776655', 'rahul@gmail.com', '123456789013', '12 Example St, Delhi', 'Diploma Automobile Engineering', 'Nair S', 'Latha N', NULL, '9988776655', '9876543210', NULL, 'Delhi Public School', 'Delhi', 178.50, 92, 88, 85, 91.50, 89.25, 'OBC', 'Indian', NULL, 'management_quota', 'no', NULL, '2025-01-18 00:30:00', 'pending', 'Direct first year'),
(44, 4, 'Kavya S', '2004-02-12', 'Female', '9876512345', 'kavya@gmail.com', '234567890123', '456 Town Rd, Mumbai', 'Diploma Automobile Engineering', 'Sharma K', 'Devi K', NULL, '9876512345', '9812345678', NULL, 'Modern School', 'Mumbai', 185.25, 89, 90, 91, 92.25, 91.00, 'BC', 'Indian', NULL, 'government_quota', 'yes', 'SCH2025C', '2025-01-18 00:35:00', 'held', 'Lateral entry');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `available_seats` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_name`, `available_seats`) VALUES
(1, 'Diploma Computer Engineering', 62),
(2, 'Diploma Mechanical Engineering', 126),
(3, 'Diploma Automobile Engineering', 62),
(4, 'Diploma Electronics and Communication Engineering', 62),
(5, 'Diploma Electrical and Electronics Engineering', 125),
(6, 'Diploma Civil Engineering', 61);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('student','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`) VALUES
(1, 'user3', '$2y$10$ntk8g.iBPtEy4.KwDqvMzuyRNwfTWFmVEWMRoHv4851I6QRsd1leS', 'user3@gmail.com', 'student'),
(2, 'admin', '$2y$10$OxG7LtQjpUzfsoIf0Q0jB.JBfvNiI88fep5EhglRwSka5JFfYKA.q', 'admin@gmail.com', 'admin'),
(3, 'user1', '$2y$10$cjF6qnMANusA1opSfg/kjegG5CVsDVnx73gX9Jn9vUrHZFQj25aYK', 'user1@gmail.com', 'student'),
(4, 'user5', '$2y$10$bKvZfonTLm6S2NlZ5HbKPeYLBMHyNin5q5X/Qmx32K3j54GlNC3Ca', 'user5@gmail.com', 'student'),
(5, 'user2', '$2y$10$gsyRCJkj0V5HBLkjoNkfBOJTDG8RCfhKn/5nsrjtr3g8nRdhOvQ/.', 'user2@gmail.com', 'student'),
(6, 'user4', '$2y$10$0FgFW9g8BvrqHMu.EWeBP.XxBgftdKuULOaiVKL52z1TptekHVQRS', 'user4@gmail.com', 'student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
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
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
