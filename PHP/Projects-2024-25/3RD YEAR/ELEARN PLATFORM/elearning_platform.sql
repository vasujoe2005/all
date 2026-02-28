-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2025 at 11:19 PM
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
-- Database: `elearning_platform`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `educator_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `author` varchar(255) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `educator_id`, `created_at`, `author`, `content`) VALUES
(3, 'OBJECT ORIENTED PROGRAMMING USING JAVA', 'This course on Object-Oriented Programming (OOP) using Java covers fundamental concepts such as classes, objects, inheritance, and polymorphism. Students will learn to design and implement Java applications, focusing on best practices and real-world applications of OOP principles. ', 2, '2025-01-19 09:13:30', 'Er. P. Prabakar  M.E.', 'C.pdf'),
(4, 'C - A STRUCTURAL PROGRAMMING LANGUAGE', 'C is a high-level programming language developed in the early 1970s by Dennis Ritchie at Bell Labs. Known for its efficiency and flexibility, C is a procedural language that emphasizes structured programming, allowing developers to break down complex tasks into manageable functions.', 2, '2025-01-19 14:15:09', 'Er. M. Regina Nirba  M.E.', 'C.pdf'),
(5, 'COMPUTER ORGANISATION AND ARCHITECTURE', 'Computer Organization and Architecture is a foundational course that explores the structure and functioning of computer systems. It covers key topics such as CPU architecture, memory hierarchy, and input/output systems. ', 2, '2025-01-19 21:45:58', 'Er. D. Serene  M.E. ', 'COA.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `user_id`, `course_id`, `enrollment_date`) VALUES
(13, 3, 3, '2025-01-19 14:29:20'),
(14, 3, 4, '2025-01-19 14:29:26'),
(15, 3, 4, '2025-01-19 14:29:39'),
(16, 4, 5, '2025-01-19 21:57:33'),
(17, 4, 4, '2025-01-19 22:02:40'),
(19, 5, 4, '2025-01-19 22:12:42'),
(20, 5, 3, '2025-01-19 22:14:34');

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
(45, 12, 'Inheritance', 0),
(46, 12, 'Object', 0),
(47, 12, 'Encapsulation', 0),
(48, 12, 'All of the above', 1),
(49, 13, 'class', 0),
(50, 13, 'this', 0),
(51, 13, 'extends', 1),
(52, 13, 'implements', 0),
(53, 14, 'Binding data and methods together', 1),
(54, 14, 'Restricting access to a class', 0),
(55, 14, 'Polymorphism', 0),
(56, 14, 'None of the above', 0),
(57, 15, 'To reuse code', 0),
(58, 15, 'To create new objects', 0),
(59, 15, 'To use the same method differently', 1),
(60, 15, 'To write faster code', 0),
(61, 16, 'Main()', 0),
(62, 16, 'Constructor', 1),
(63, 16, 'Static block', 0),
(64, 16, 'All of the above', 0),
(65, 17, 'A class that cannot be instantiated', 1),
(66, 17, 'A class that has no methods', 0),
(67, 17, 'A static class', 0),
(68, 17, 'None of the above', 0),
(69, 18, 'Encapsulation', 0),
(70, 18, 'Inheritance', 0),
(71, 18, 'Object-oriented design', 0),
(72, 18, 'Recursion', 1),
(73, 19, 'public', 0),
(74, 19, 'protected', 0),
(75, 19, 'default', 1),
(76, 19, 'private', 0),
(77, 20, 'Yes', 0),
(78, 20, 'No', 1),
(79, 20, 'Depends on the compiler', 0),
(80, 20, 'None of the above', 0),
(85, 22, 'A variable storing address of another variable', 1),
(86, 22, 'A variable holding a value', 0),
(87, 22, 'A function', 0),
(88, 22, 'None of the above', 0),
(89, 23, 'constant', 0),
(90, 23, 'static', 0),
(91, 23, 'const', 1),
(92, 23, 'define', 0),
(93, 24, '2 bytes', 0),
(94, 24, '4 bytes', 1),
(95, 24, '8 bytes', 0),
(96, 24, 'Compiler-dependent', 0),
(97, 25, 'stdio.h', 1),
(98, 25, 'iostream', 0),
(99, 25, 'string.h', 0),
(100, 25, 'None of the above', 0),
(101, 26, 'To define a macro', 0),
(102, 26, 'To include files in the program', 1),
(103, 26, 'To allocate memory', 0),
(104, 26, 'None of the above', 0),
(105, 27, 'Function declaration', 1),
(106, 27, 'A defined function', 0),
(107, 27, 'A function call', 0),
(108, 27, 'None of the above', 0),
(109, 28, 'malloc()', 1),
(110, 28, 'printf()', 0),
(111, 28, 'scanf()', 0),
(112, 28, 'None of the above', 0),
(113, 29, 'Skips the next statement', 0),
(114, 29, 'Terminates the loop', 0),
(115, 29, 'Skips the current iteration', 1),
(116, 29, 'None of the above', 0),
(117, 30, 'calloc() initializes memory; malloc() does not', 1),
(118, 30, 'malloc() initializes memory; calloc() does not', 0),
(119, 30, 'Both allocate memory similarly', 0),
(120, 30, 'None of the above', 0),
(125, 32, 'Bit', 1),
(126, 32, 'Byte', 0),
(127, 32, 'Nibble', 0),
(128, 32, 'Word', 0),
(129, 33, 'CPU', 1),
(130, 33, 'RAM', 0),
(131, 33, 'Hard Drive', 0),
(132, 33, 'Motherboard', 0),
(133, 34, 'To speed up data access', 1),
(134, 34, 'To increase storage', 0),
(135, 34, 'To manage I/O', 0),
(136, 34, 'None of the above', 0),
(137, 35, 'Parallel execution of instructions', 1),
(138, 35, 'Data transfer process', 0),
(139, 35, 'Interrupt handling', 0),
(140, 35, 'None of the above', 0),
(141, 36, 'A small storage unit in the CPU', 1),
(142, 36, 'A memory unit', 0),
(143, 36, 'An I/O device', 0),
(144, 36, 'None of the above', 0),
(145, 37, 'Performs arithmetic and logical operations', 1),
(146, 37, 'Stores data', 0),
(147, 37, 'Manages memory', 0),
(148, 37, 'Controls peripherals', 0),
(149, 38, 'A model describing the basic structure of computers', 1),
(150, 38, 'A storage unit', 0),
(151, 38, 'An input device', 0),
(152, 38, 'None of the above', 0),
(153, 39, 'Direct Memory Access', 1),
(154, 39, 'Dynamic Memory Allocation', 0),
(155, 39, 'Digital Media Access', 0),
(156, 39, 'None of the above', 0),
(157, 40, 'SRAM is faster and more expensive than DRAM', 1),
(158, 40, 'DRAM is faster and more expensive than SRAM', 0),
(159, 40, 'Both are equally fast', 0),
(160, 40, 'None of the above', 0),
(161, 41, 'Hard Drive', 1),
(162, 41, 'RAM', 0),
(163, 41, 'CPU Cache', 0),
(164, 41, 'Registers', 0),
(165, 42, 'Overloading is compile-time; overriding is runtime;', 1),
(166, 42, 'Both are compile-time', 0),
(167, 42, 'Both are runtime', 0),
(168, 42, 'They are unrelated', 0),
(170, 44, '. (dot)', 1),
(171, 44, '-> (arrow)', 0),
(172, 44, '* (asterisk)', 0),
(173, 44, '& (ampersand)', 0);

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
(12, 3, 'What is the primary feature of OOP?'),
(13, 3, 'Which keyword is used to inherit a class in Java?'),
(14, 3, 'What is encapsulation in OOP?'),
(15, 3, 'What is the purpose of polymorphism?'),
(16, 3, 'Which method is called when an object is created?'),
(17, 3, 'What is an abstract class?'),
(18, 3, 'Which of the following is not a pillar of OOP?'),
(19, 3, 'What is the default access modifier in Java?'),
(20, 3, 'Can multiple inheritance be achieved in Java using classes?'),
(22, 4, 'What is a pointer in C?'),
(23, 4, 'Which keyword is used to define a constant in C?'),
(24, 4, 'What is the size of an int data type in C?'),
(25, 4, 'Which of the following is used for input/output operations in C?'),
(26, 4, 'What is the purpose of the #include directive?'),
(27, 4, 'What is a function prototype?'),
(28, 4, 'How is dynamic memory allocation done in C?'),
(29, 4, 'What does the continue statement do?'),
(30, 4, 'What is the difference between malloc() and calloc()?'),
(32, 5, 'What is the basic unit of a computer system?'),
(33, 5, 'Which component is the brain of the computer?'),
(34, 5, 'What is the primary purpose of cache memory?'),
(35, 5, 'What is pipelining in computer architecture?'),
(36, 5, 'What is a register?'),
(37, 5, 'What is the function of an ALU?'),
(38, 5, 'What is the Von Neumann architecture?'),
(39, 5, 'What does DMA stand for?'),
(40, 5, 'What is the difference between SRAM and DRAM?'),
(41, 5, 'Which of the following is an example of secondary memory?'),
(42, 3, 'What is the difference between overloading and overriding? '),
(44, 4, 'Which operator is used to access a structure member?');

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
(3, 'OOP in Java', 2),
(4, 'C - A Structural Programming Language', 2),
(5, 'Computer Organization and Architecture', 2);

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
(1, 3, 4, 5),
(2, 3, 3, 5),
(3, 5, 4, 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','educator') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(2, 'admin', '$2y$10$SFa6IODLOjSRSdsg77u4GO1a2E/dmpaSHfVLNvx.TrrZ6r5qub0.e', 'educator', '2025-01-16 12:52:26'),
(3, 'user1', '$2y$10$9KIV3WcpIAXNueyG7/1To.l8BNPHwx.aPU6zwLFY74sMSr6v.jZGi', 'student', '2025-01-19 08:46:13'),
(4, 'user2', '$2y$10$dTajB8u8cvQLsI3qg3MzP.4BXLCqkF3PQyB56PayJEs37zyimAZOy', 'student', '2025-01-19 21:56:39'),
(5, 'user3', '$2y$10$FSEGnwnThvcUykY9F.eteeFcroEna5eVirdO7jPYgHhCenegBWugm', 'student', '2025-01-19 22:09:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `educator_id` (`educator_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`);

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
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=174;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`educator_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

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
