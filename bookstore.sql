-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 15, 2026 at 04:45 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `summary` text DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `price`, `genre`, `summary`, `image`, `author`) VALUES
(2, 'Good Girl Guide To Murder', 889, 'Thriller,Mystery,Murder', 'Pippa Fitz-Amobi, a high-school student who chooses an old local murder case for her school project. Five years earlier, a popular girl named Andie Bell was believed to have been murdered by her boyfriend Sal Singh, who then supposedly killed himself.\r\n\r\nPip doesn’t believe Sal was guilty. While investigating the case with Sal’s brother Ravi Singh, she uncovers hidden secrets about the town, Andie’s life, and several people connected to the case.\r\n\r\nAs Pip digs deeper, she realizes the truth is much darker and more dangerous than anyone thought—and that the real killer might still be out there.', '4.jpg', 'Holly Jackson'),
(3, 'Ikigai', 550, 'self help', 'Find what you love, what you’re good at, and what helps others—then make it part of your daily life.', '2.jpg', NULL),
(4, 'The Coral Island', 600, 'Adventure', 'Three boys survive a shipwreck and become stranded on a tropical island. They must learn to survive, build shelter, and face dangers like pirates and storms while relying on teamwork and courage', '5.jpg', 'R.M.Ballanthyne'),
(5, 'The Total Money Makeover', 800, 'Personal Finance / Self-Help', 'This book teaches how to get out of debt, manage money, and build financial stability. It explains practical steps and strategies for budgeting and saving money effectively.', '6.jpg', 'Dave Ramsey'),
(6, 'Superstitious', 550, 'Horror / Thriller', 'Sara Morgan falls in love with Liam O’Connor, but strange and supernatural events start happening around them. The story mixes romance with dark supernatural mystery as Sara discovers terrifying secrets.', '7.jpg', 'R. L. Stine'),
(7, 'Lady of  Sherwood', 559, 'Historical Fiction', 'This novel continues the story of Robin Hood and Lady Marian as they fight injustice after the death of King Richard. They face political struggles and threats from Prince John while protecting the people.', '8.jpg', 'Jennifer Roberson');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `total_price` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `book_id`, `name`, `address`, `phone`, `quantity`, `payment_method`, `total_price`, `order_date`) VALUES
(1, 2, 'Rashila Tamang', 'Hattigauda', '9807654322', 1, 'Cash On Delivery', 889, '2026-03-13 17:12:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'tin', 'rashilatamang330@gmail.com', 'hello'),
(2, 'Tin', 'Tin@gmail.com', 'tika'),
(3, 'Mina', 'Mina@gmail.com', 'minato'),
(4, 'Mina', 'Mina@gmail.com', 'minato'),
(5, 'momo', 'momo@gmail.com', 'momoji');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
