-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2025 at 09:23 AM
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
-- Database: `workforce_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `worker_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('pending','accepted','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(12, 'AC Technician'),
(5, 'Carpenter'),
(16, 'Computer Technician'),
(19, 'Delivery Person'),
(18, 'Driver'),
(1, 'Electrician'),
(7, 'Gardener'),
(6, 'Housekeeper'),
(8, 'Interior Designer'),
(10, 'Mason'),
(3, 'Mechanic 2 Wheeler'),
(4, 'Mechanic 4 Wheeler'),
(15, 'Mobile Phone Technician'),
(9, 'Painter'),
(2, 'Plumber'),
(13, 'Refrigerator Technician'),
(17, 'Security Guard'),
(20, 'Tutor'),
(14, 'Washing Machine Technician'),
(11, 'Welder');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','worker','client') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `name`, `phone`, `address`, `role`, `created_at`) VALUES
(1, 'admin1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'admin1@example.com', 'Admin One', '9000000001', 'Admin Address 1', 'admin', '2025-12-07 08:15:29'),
(2, 'client1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'client1@example.com', 'Client One', '9111111111', 'Client Address 1', 'client', '2025-12-07 08:15:29'),
(3, 'client2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'client2@example.com', 'Client Two', '9111111112', 'Client Address 2', 'client', '2025-12-07 08:15:29'),
(4, 'electrician1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'electrician1@example.com', 'Electrician 1', '9200000001', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(5, 'electrician2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'electrician2@example.com', 'Electrician 2', '9200000002', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(6, 'plumber1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'plumber1@example.com', 'Plumber 1', '9200000003', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(7, 'plumber2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'plumber2@example.com', 'Plumber 2', '9200000004', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(8, 'mechanic2w1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'mechanic2w1@example.com', 'Mechanic 2 Wheeler 1', '9200000005', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(9, 'mechanic2w2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'mechanic2w2@example.com', 'Mechanic 2 Wheeler 2', '9200000006', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(10, 'mechanic4w1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'mechanic4w1@example.com', 'Mechanic 4 Wheeler 1', '9200000007', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(11, 'mechanic4w2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'mechanic4w2@example.com', 'Mechanic 4 Wheeler 2', '9200000008', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(12, 'carpenter1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'carpenter1@example.com', 'Carpenter 1', '9200000009', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(13, 'carpenter2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'carpenter2@example.com', 'Carpenter 2', '9200000010', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(14, 'housekeeper1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'housekeeper1@example.com', 'Housekeeper 1', '9200000011', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(15, 'housekeeper2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'housekeeper2@example.com', 'Housekeeper 2', '9200000012', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(16, 'gardener1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'gardener1@example.com', 'Gardener 1', '9200000013', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(17, 'gardener2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'gardener2@example.com', 'Gardener 2', '9200000014', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(18, 'interiordesigner1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'interiordesigner1@example.com', 'Interior Designer 1', '9200000015', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(19, 'interiordesigner2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'interiordesigner2@example.com', 'Interior Designer 2', '9200000016', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(20, 'painter1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'painter1@example.com', 'Painter 1', '9200000017', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(21, 'painter2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'painter2@example.com', 'Painter 2', '9200000018', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(22, 'mason1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'mason1@example.com', 'Mason 1', '9200000019', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(23, 'mason2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'mason2@example.com', 'Mason 2', '9200000020', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(24, 'welder1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'welder1@example.com', 'Welder 1', '9200000021', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(25, 'welder2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'welder2@example.com', 'Welder 2', '9200000022', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(26, 'actech1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'actech1@example.com', 'AC Technician 1', '9200000023', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(27, 'actech2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'actech2@example.com', 'AC Technician 2', '9200000024', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(28, 'reftech1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'reftech1@example.com', 'Refrigerator Technician 1', '9200000025', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(29, 'reftech2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'reftech2@example.com', 'Refrigerator Technician 2', '9200000026', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(30, 'washingtech1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'washingtech1@example.com', 'Washing Machine Technician 1', '9200000027', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(31, 'washingtech2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'washingtech2@example.com', 'Washing Machine Technician 2', '9200000028', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(32, 'mobiletech1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'mobiletech1@example.com', 'Mobile Phone Technician 1', '9200000029', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(33, 'mobiletech2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'mobiletech2@example.com', 'Mobile Phone Technician 2', '9200000030', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(34, 'computertech1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'computertech1@example.com', 'Computer Technician 1', '9200000031', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(35, 'computertech2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'computertech2@example.com', 'Computer Technician 2', '9200000032', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(36, 'security1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'security1@example.com', 'Security Guard 1', '9200000033', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(37, 'security2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'security2@example.com', 'Security Guard 2', '9200000034', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(38, 'driver1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'driver1@example.com', 'Driver 1', '9200000035', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(39, 'driver2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'driver2@example.com', 'Driver 2', '9200000036', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(40, 'delivery1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'delivery1@example.com', 'Delivery Person 1', '9200000037', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(41, 'delivery2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'delivery2@example.com', 'Delivery Person 2', '9200000038', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(42, 'tutor1', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'tutor1@example.com', 'Tutor 1', '9200000039', 'Worker Address', 'worker', '2025-12-07 08:16:33'),
(43, 'tutor2', '$2y$10$2I8c0OsUi9M2qetbWwhuwuQ676PAn82VpDMg8/kRR/wqQn4Q5zTK.', 'tutor2@example.com', 'Tutor 2', '9200000040', 'Worker Address', 'worker', '2025-12-07 08:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `worker_profiles`
--

CREATE TABLE `worker_profiles` (
  `worker_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `skills` text DEFAULT NULL,
  `experience` int(11) DEFAULT 0,
  `rating` decimal(3,2) DEFAULT 0.00,
  `availability` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `worker_profiles`
--

INSERT INTO `worker_profiles` (`worker_id`, `category_id`, `skills`, `experience`, `rating`, `availability`) VALUES
(4, 1, 'Expert in wiring, MCB repair, and household electrical fitting', 5, 0.00, 'Available Morning'),
(5, 1, 'Specialist in fan installation, tube-light repair, and short-circuit fixes', 3, 0.00, 'Available Evening'),
(6, 2, 'Handles pipe leakage, bathroom fittings, and water motor installation', 4, 0.00, 'Available Full Day'),
(7, 2, 'Expert in sink repairs, tap replacement, and rainwater system setup', 2, 0.00, 'Available Afternoon'),
(8, 3, 'Bike servicing, engine tuning, and clutch cable replacement expert', 6, 0.00, 'Available Morning'),
(9, 3, 'Specialist in mileage tuning, tire change, and brake repair', 3, 0.00, 'Available Full Day'),
(10, 4, 'Car engine diagnostics, AC gas refill, and battery replacement', 7, 0.00, 'Available Afternoon'),
(11, 4, 'Skilled in suspension repair, oil service, and wheel alignment', 4, 0.00, 'Available Evening'),
(12, 5, 'Furniture making, door repair, and interior woodwork specialist', 8, 0.00, 'Available Morning'),
(13, 5, 'Expert in modular kitchen fitting and wooden shelf installation', 5, 0.00, 'Available Full Day'),
(14, 6, 'Deep cleaning, sweeping, and daily household maintenance', 2, 0.00, 'Available Full Day'),
(15, 6, 'Kitchen cleaning, laundry, and floor sanitization expert', 3, 0.00, 'Available Morning'),
(16, 7, 'Plant maintenance, lawn mowing, and fertilizer application', 6, 0.00, 'Available Afternoon'),
(17, 7, 'Trimming, watering schedule setup, and pest control', 4, 0.00, 'Available Morning'),
(18, 8, 'Space planning, color theme selection, and modern interiors', 7, 0.00, 'Available Full Day'),
(19, 8, 'Specialist in budget-friendly home redesign & décor ideas', 5, 0.00, 'Available Evening'),
(20, 9, 'House painting, wall putty, and waterproof coating expert', 8, 0.00, 'Available Morning'),
(21, 9, 'Interior painting, texture design, and stencil art specialist', 3, 0.00, 'Available Full Day'),
(22, 10, 'Cement work, tile fitting, and wall construction specialist', 9, 0.00, 'Available Full Day'),
(23, 10, 'Plastering, flooring, and brickwork professional', 6, 0.00, 'Available Afternoon'),
(24, 11, 'Gate welding, grill design, and fabrication skills', 10, 0.00, 'Available Morning'),
(25, 11, 'Metal repair, window grill welding, and onsite fabrication', 7, 0.00, 'Available Evening'),
(26, 12, 'AC service, gas filling, and cooling efficiency improvement', 5, 0.00, 'Available Full Day'),
(27, 12, 'AC installation, pipe fitting, and condenser repair expert', 4, 0.00, 'Available Afternoon'),
(28, 13, 'Expert in cooling issues, compressor replacement, and gas refill', 6, 0.00, 'Available Morning'),
(29, 13, 'Handles thermostat repair, wiring issues, and freezer problems', 3, 0.00, 'Available Evening'),
(30, 14, 'Motor repair, drum alignment, and board replacement specialist', 7, 0.00, 'Available Full Day'),
(31, 14, 'Leak repair, spin cycle fix, and pipe installation', 4, 0.00, 'Available Morning'),
(32, 15, 'Screen replacement, battery swap, and motherboard-level repair', 5, 0.00, 'Available Afternoon'),
(33, 15, 'Software flashing, charging port repair, and speaker issues expert', 2, 0.00, 'Available Evening'),
(34, 16, 'Laptop servicing, RAM upgrade, and software troubleshooting', 6, 0.00, 'Available Morning'),
(35, 16, 'Specialist in PC building, virus removal, and OS installation', 3, 0.00, 'Available Full Day'),
(36, 17, 'Trained in property monitoring, access control, and safety checks', 9, 0.00, 'Available Night Shift'),
(37, 17, 'Experienced in gate management, CCTV assistance, and patrolling', 6, 0.00, 'Available Full Day'),
(38, 18, 'Skilled in car driving, long-distance trips, and highway safety', 8, 0.00, 'Available Morning'),
(39, 18, 'City driving, parcel transport, and corporate driving experience', 5, 0.00, 'Available Evening'),
(40, 19, 'Fast parcel delivery, route optimization, and punctual service', 2, 0.00, 'Available Full Day'),
(41, 19, 'Food delivery, courier handling, and navigation skills', 1, 0.00, 'Available Morning'),
(42, 20, 'Experienced in teaching maths & science for school students', 4, 0.00, 'Available Evening'),
(43, 20, 'Teaches English & social studies with interactive methods', 3, 0.00, 'Available Afternoon');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `worker_id` (`worker_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `worker_profiles`
--
ALTER TABLE `worker_profiles`
  ADD PRIMARY KEY (`worker_id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`worker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `worker_profiles`
--
ALTER TABLE `worker_profiles`
  ADD CONSTRAINT `worker_profiles_ibfk_1` FOREIGN KEY (`worker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `worker_profiles_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
