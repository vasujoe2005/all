-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2025 at 04:22 PM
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
-- Database: `book_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `edition` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_amount` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `review` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `production_date` date DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `edition`, `price`, `stock_amount`, `category_id`, `review`, `description`, `production_date`, `image_path`) VALUES
(1, 'The Great Gatsby', 'F. Scott Fitzgerald', '1st', 699.00, 49, 1, '4.3', 'A story about the American dream.', '1925-04-10', 'https://m.media-amazon.com/images/I/81Q6WkLhX4L._UF1000,1000_QL80_.jpg'),
(2, 'To Kill a Mockingbird', 'Harper Lee', '1st', 399.00, 29, 1, '4.5', 'A novel about racial injustice.', '1960-07-11', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4f/To_Kill_a_Mockingbird_%28first_edition_cover%29.jpg/800px-To_Kill_a_Mockingbird_%28first_edition_cover%29.jpg'),
(3, '1984', 'George Orwell', '1st', 599.00, 19, 1, '4.2', 'A story about totalitarianism.', '1949-06-08', 'https://thewonk.in/wp-content/uploads/2024/02/ninteen-eighty-four-book-review.jpg'),
(4, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', '1st', 499.00, 38, 2, '4.3', 'A book about the history of humankind.', '2011-01-01', 'https://m.media-amazon.com/images/I/713jIoMO3UL.jpg'),
(5, 'Educated', 'Tara Westover', '1st', 399.00, 25, 2, '4.8', 'A memoir about a woman who grows up in a strict and isolated household in rural Idaho.', '2018-02-20', 'https://m.media-amazon.com/images/I/71N2HZwRo3L._AC_UF350,350_QL50_.jpg'),
(6, 'The Silent Patient', 'Alex Michaelides', '1st', 450.00, 15, 1, '4.1', 'A story about a woman who stops speaking after committing a crime.', '2019-02-05', 'https://m.media-amazon.com/images/I/81JJPDNlxSL._AC_UF1000,1000_QL80_.jpg'),
(7, 'Becoming', 'Michelle Obama', '1st', 568.00, 35, 2, '3.8', 'The memoir of the former First Lady of the United States.', '2018-11-13', 'https://m.media-amazon.com/images/I/81KGjsBXQ7L.jpg'),
(8, 'The Alchemist', 'Paulo Coelho', '1st', 624.00, 59, 1, '4.9', 'A story about following your dreams.', '1988-04-15', 'https://m.media-amazon.com/images/I/81UGPuNl7kL._UF1000,1000_QL80_.jpg'),
(10, 'The Hobbit', 'J.R.R. Tolkien', '1st', 502.00, 63, 1, '4.72', 'A tale of adventure and discovery.', '1937-09-21', 'https://m.media-amazon.com/images/I/81hylMcxa3L._AC_UF1000,1000_QL80_.jpg'),
(11, 'The Power of Habit', 'Charles Duhigg', '1st', 450.00, 20, 2, '4.5', 'A book about the science of habit formation.', '2012-02-28', 'https://m.media-amazon.com/images/I/71ONWR6eXDL.jpg'),
(20, 'A Brief History of Time', 'Stephen Hawking', '1st', 398.00, 24, 3, '4.8', 'Explores the universe’s most profound mysteries.', '1988-04-01', 'https://m.media-amazon.com/images/I/91ebghaV-eL.jpg'),
(21, 'The Selfish Gene', 'Richard Dawkins', '3rd', 502.00, 43, 3, '4.7', 'A revolutionary look at evolutionary biology.', '1976-11-13', 'https://m.media-amazon.com/images/I/71+Ggj5aqKL._UF1000,1000_QL80_.jpg'),
(22, 'Cosmos', 'Carl Sagan', '2nd', 450.00, 30, 3, '4.9', 'A personal voyage through the universe.', '1980-09-28', 'https://m.media-amazon.com/images/I/71bqPJo2ieL._AC_UF350,350_QL50_.jpg'),
(23, 'The Gene', 'Siddhartha Mukherjee', '1st', 499.00, 35, 3, '4.2', 'A deep dive into the history of genetics.', '2016-05-17', 'https://m.media-amazon.com/images/I/514qXalERqL._AC_UF1000,1000_QL80_.jpg'),
(24, 'Silent Spring', 'Rachel Carson', '1st', 450.00, 45, 3, '4.5', 'A groundbreaking work in environmental science.', '1962-09-27', 'https://m.media-amazon.com/images/I/61vpxUUJmIL._AC_UF1000,1000_QL80_.jpg'),
(25, 'Sapiens', 'Yuval Noah Harari', '1st', 446.00, 60, 4, '4.9', 'A brief history of humankind.', '2011-06-04', 'https://m.media-amazon.com/images/I/713jIoMO3UL.jpg'),
(26, 'The Silk Roads', 'Peter Frankopan', '1st', 442.00, 50, 4, '4.8', 'A new history of the world.', '2015-08-27', 'https://m.media-amazon.com/images/I/A15++jTYXJL.jpg'),
(27, 'Guns, Germs, and Steel', 'Jared Diamond', '2nd', 750.00, 40, 4, '4.7', 'The fates of human societies.', '1997-03-07', 'https://m.media-amazon.com/images/I/81RdveuYXWL._AC_UF1000,1000_QL80_.jpg'),
(28, 'A People’s History of the United States', 'Howard Zinn', '1st', 750.00, 35, 4, '4.6', 'A look at U.S. history from the bottom up.', '1980-01-01', 'https://m.media-amazon.com/images/I/71Zb-D8NaGL.jpg'),
(29, '1776', 'David McCullough', '1st', 899.00, 25, 4, '4.8', 'The story of the American Revolution.', '2005-05-24', 'https://m.media-amazon.com/images/I/61SGZMSks-L._AC_UF1000,1000_QL80_.jpg'),
(31, 'Harry Potter and the Sorcerer’s Stone', 'J.K. Rowling', '1st', 393.00, 84, 5, '4.8', 'The first book in the Harry Potter series.', '1997-06-26', 'https://m.media-amazon.com/images/I/81q77Q39nEL.jpg'),
(32, 'A Game of Thrones', 'George R.R. Martin', '1st', 451.00, 45, 5, '4.7', 'The first book in A Song of Ice and Fire.', '1996-08-06', 'https://m.media-amazon.com/images/I/714ExofeKJL.jpg'),
(33, 'The Name of the Wind', 'Patrick Rothfuss', '1st', 452.00, 55, 5, '4.8', 'The story of a gifted young man.', '2007-03-27', 'https://m.media-amazon.com/images/I/611iKJa7a-L.jpg'),
(34, 'Mistborn: The Final Empire', 'Brandon Sanderson', '1st', 899.00, 65, 5, '4.9', 'A fantasy epic of rebellion and magic.', '2006-07-17', 'https://m.media-amazon.com/images/I/81NGmugxgSL._AC_UF1000,1000_QL80_.jpg'),
(35, 'Thinking, Fast and Slow', 'Daniel Kahneman', '1st', 462.00, 36, 2, '4.5', 'An exploration of the two systems of thought.', NULL, 'images/71f6DceqZAL.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `image_path`) VALUES
(1, 'Fiction', 'https://i.pinimg.com/600x315/9f/25/76/9f2576361081b7b038231e5f0a62d045.jpg'),
(2, 'Non-Fiction', 'https://ecdn.teacherspayteachers.com/thumbitem/Non-Fiction-library-sign-3337399-1503165546/original-3337399-1.jpg'),
(3, 'Science', 'https://thumbs.dreamstime.com/b/science-doodles-lettering-white-background-140128143.jpg'),
(4, 'History', 'https://static.vecteezy.com/system/resources/thumbnails/002/236/242/small_2x/history-minimal-thin-line-icons-set-vector.jpg'),
(5, 'Fantasy', 'https://as1.ftcdn.net/v2/jpg/00/71/49/44/1000_F_71494439_YlQR5mI03Ukc8kr1DTLX43AnAuy3MJ9l.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `order_date`) VALUES
(1, 4, 699.98, '2025-01-03 07:35:39'),
(2, 4, 199.99, '2025-01-03 07:41:52'),
(3, 6, 499.99, '2025-01-03 07:46:39'),
(4, 4, 499.99, '2025-01-03 14:27:21'),
(5, 4, 199.99, '2025-01-03 14:38:14'),
(6, 4, 3514.00, '2025-01-04 14:50:01'),
(7, 7, 6288.00, '2025-01-04 14:57:25');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `book_id`, `quantity`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 1),
(3, 2, 3, 1),
(4, 3, 4, 1),
(5, 4, 4, 1),
(6, 5, 8, 1),
(7, 6, 10, 7),
(8, 7, 31, 16);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','shopkeeper') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone_number`, `password`, `role`) VALUES
(7, '1234567890', '$2y$10$xHdfyz27EtnyVd9a9vGrb.6ouF1XQKRwMXctoi4XlO3EEHDYQPk1.', 'user'),
(8, 'admin', '$2y$10$WC720wQ3s2lARJxYM7c32.5gslasBhImJU/g8FDGuZRKJx31/d2Vi', 'shopkeeper');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone_number` (`phone_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
