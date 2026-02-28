-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2025 at 08:14 PM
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
-- Database: `quiz_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` int(11) NOT NULL,
  `question_id` int(11) DEFAULT NULL,
  `option_text` varchar(255) NOT NULL,
  `is_correct` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `question_id`, `option_text`, `is_correct`) VALUES
(1, 1, '17', 0),
(2, 1, '12', 0),
(3, 1, '13', 1),
(4, 1, '10', 0),
(5, 2, '8', 1),
(6, 2, '7', 0),
(7, 2, '6', 0),
(8, 2, '9', 0),
(9, 3, '42', 1),
(10, 3, '36', 0),
(11, 3, '48', 0),
(12, 3, '54', 0),
(13, 4, '5', 1),
(14, 4, '4', 0),
(15, 4, '6', 0),
(16, 4, '3', 0),
(17, 5, '4', 1),
(18, 5, '5', 0),
(19, 5, '3', 0),
(20, 5, '2', 0),
(21, 6, '3', 1),
(22, 6, '4', 0),
(23, 6, '2', 0),
(24, 6, '1', 0),
(25, 7, '19', 1),
(26, 7, '20', 0),
(27, 7, '18', 0),
(28, 7, '21', 0),
(29, 8, '9', 0),
(30, 8, '12', 1),
(31, 8, '6', 0),
(32, 8, '3', 0),
(45, 12, 'Perform arithmetic and logical operations', 1),
(46, 12, 'Store data', 0),
(47, 12, 'Display output', 0),
(48, 12, 'Control peripherals', 0),
(49, 13, 'Windows', 1),
(50, 13, 'Microsoft Word', 0),
(51, 13, 'Excel', 0),
(52, 13, 'PowerPoint', 0),
(53, 14, 'Random Access Memory', 1),
(54, 14, 'Read Access Memory', 0),
(55, 14, 'Run Access Memory', 0),
(56, 14, 'Rapid Access Memory', 0),
(57, 15, 'Translate high-level code to machine code', 1),
(58, 15, 'Execute code', 0),
(59, 15, 'Store data', 0),
(60, 15, 'Display output', 0),
(61, 16, 'Keyboard', 1),
(62, 16, 'Monitor', 0),
(63, 16, 'Printer', 0),
(64, 16, 'Speaker', 0),
(65, 17, 'Hypertext Transfer Protocol', 1),
(66, 17, 'High Transfer Text Protocol', 0),
(67, 17, 'Hyperlink Text Transfer Protocol', 0),
(68, 17, 'Hypertext Transmission Protocol', 0),
(69, 18, 'Python', 1),
(70, 18, 'HTML', 0),
(71, 18, 'CSS', 0),
(72, 18, 'JPEG', 0),
(77, 20, 'Graphical User Interface', 1),
(78, 20, 'General User Interface', 0),
(79, 20, 'Graphical Universal Interface', 0),
(80, 20, 'General Universal Interface', 0),
(81, 21, '#include <stdio.h>', 1),
(82, 21, '#include \"stdio.h\"', 0),
(83, 21, 'import <stdio.h>', 0),
(84, 21, 'using namespace std;', 0),
(85, 22, '1variable', 0),
(86, 22, 'variable1', 1),
(87, 22, 'variable-1', 0),
(88, 22, '1_variable', 0),
(89, 23, '7', 1),
(90, 23, '5', 0),
(91, 23, '2', 0),
(92, 23, 'Error', 0),
(93, 24, '=', 1),
(94, 24, '==', 0),
(95, 24, '+=', 0),
(96, 24, '->', 0),
(97, 25, 'void functionName()', 1),
(98, 25, 'functionName(void)', 0),
(99, 25, 'functionName()', 0),
(100, 25, 'void: functionName()', 0),
(101, 26, '\'\\0\'', 1),
(102, 26, 'NULL', 0),
(103, 26, 'END', 0),
(104, 26, 'None', 0),
(109, 28, 'do-while', 1),
(110, 28, 'for', 0),
(111, 28, 'while', 0),
(112, 28, 'if', 0),
(117, 30, '// This is a comment', 1),
(118, 30, '/* This is a comment */', 1),
(119, 30, '# This is a comment', 0),
(120, 30, '/* This is a comment', 0),
(121, 31, 'for (i = 0; i < 10; i++) ', 0),
(122, 31, ' for (int i = 0; i < 10; i++) {} ', 1),
(123, 31, 'for (i < 10; i++) {} ', 0),
(124, 31, 'for (int i = 0; i < 10; i++)', 0),
(125, 32, '2048', 0),
(126, 32, '256', 0),
(127, 32, '1024', 1),
(128, 32, '512', 0),
(129, 33, '5040', 0),
(130, 33, '720', 1),
(131, 33, '120', 0),
(132, 33, 'none', 0),
(134, 34, '2 bytes', 0),
(135, 34, '4 bytes', 1),
(136, 34, '8 bytes', 0),
(137, 34, '16 bytes', 0),
(138, 35, 'Monitor ', 0),
(139, 35, 'Keyboard ', 0),
(140, 35, 'Mouse', 0),
(141, 35, 'Hard Drive ', 1),
(142, 36, 'Universal System Bus ', 0),
(143, 36, 'Unified Serial Bus ', 0),
(144, 36, 'Universal Storage Bus', 0),
(145, 36, 'Universal Serial Bus', 1);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `quiz_id` int(11) DEFAULT NULL,
  `question_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `quiz_id`, `question_text`) VALUES
(1, 1, 'What is 5 + 13?'),
(2, 1, 'What is 12 - 4?'),
(3, 1, 'What is 7 * 6?'),
(4, 1, 'What is 20 / 4?'),
(5, 1, 'What is the square root of 16?'),
(6, 1, 'What is 15 % 4?'),
(7, 1, 'What is 9 + 10?'),
(8, 1, 'What is 3 * 3 + 3?'),
(12, 2, 'What is the main function of the ALU?'),
(13, 2, 'Which of the following is an operating system?'),
(14, 2, 'What does RAM stand for?'),
(15, 2, 'What is the function of a compiler?'),
(16, 2, 'Which device is used to input data?'),
(17, 2, 'What does HTTP stand for?'),
(18, 2, 'Which of the following is a programming language?'),
(20, 2, 'What does GUI stand for?'),
(21, 3, 'What is the correct syntax to include a header file in C?'),
(22, 3, 'Which of the following is a valid variable name?'),
(23, 3, 'What is the output of printf(\"%d\", 5 + 2);?'),
(24, 3, 'Which operator is used for assignment?'),
(25, 3, 'What is the correct way to declare a function in C?'),
(26, 3, 'Which of the following is used to terminate a string in C?'),
(28, 3, 'Which loop is guaranteed to execute at least once?'),
(30, 3, 'Which of the following is a valid comment in C?'),
(31, 3, 'Which of the following is the correct syntax for a for loop in C?'),
(32, 1, 'What is 2 to the power 10?'),
(33, 1, 'what is 6! ?'),
(34, 3, 'What is the size of an int data type in C (on most modern 32-bit systems)?'),
(35, 2, 'Which of the following is a storage device?'),
(36, 2, 'What is the full form of USB?');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `title`, `created_by`) VALUES
(1, 'Basic Mathematics', 1),
(2, 'Basic Computer Knowledge', 1),
(3, 'C Program Syntax', 1);

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `quiz_id` int(11) DEFAULT NULL,
  `score` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `user_id`, `quiz_id`, `score`) VALUES
(1, 2, 1, 9),
(8, 2, 3, 10),
(9, 2, 1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$hKtPQNhS38smSqkmiTB6duXWyIn9Am9EckuW0p2G.VdYzUQhbA.Zq', 'admin'),
(2, 'user', '$2y$10$CJqxSUHzSZhIYjPALRKtVOndhfVNDzr487juwcGt.1MC9AO.M4MeG', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=146;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `options`
--
ALTER TABLE `options`
  ADD CONSTRAINT `options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`);

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`);

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `results_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
