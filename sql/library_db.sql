-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 04, 2026 at 08:43 AM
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
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', '2026-04-02 12:39:37');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_books`
--

CREATE TABLE `tbl_books` (
  `id` int(11) NOT NULL,
  `book_id` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `isbn` varchar(50) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `available` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_books`
--

INSERT INTO `tbl_books` (`id`, `book_id`, `title`, `author`, `category_id`, `isbn`, `quantity`, `available`, `created_at`) VALUES
(1, 'BK001', 'Java', 'James Gosling', 4, NULL, 3, 2, '2026-04-02 12:39:38'),
(4, 'BK004', 'Harry Potter', 'Harry Potter', 3, NULL, 4, 4, '2026-04-02 12:39:38'),
(6, 'BK006', 'Math', 'Pitaker', 6, NULL, 5, 5, '2026-04-02 13:41:59'),
(9, 'BK003', 'Khmer History', 'Minister', 3, NULL, 5, 4, '2026-04-02 15:46:38'),
(10, 'BK005', 'Jbab Pross', 'Krom Nguy', 8, NULL, 1, 0, '2026-04-02 15:48:25');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_categories`
--

CREATE TABLE `tbl_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_categories`
--

INSERT INTO `tbl_categories` (`id`, `name`, `created_at`) VALUES
(1, 'Fiction', '2026-04-02 12:39:38'),
(2, 'Science', '2026-04-02 12:39:38'),
(3, 'History', '2026-04-02 12:39:38'),
(4, 'Technology', '2026-04-02 12:39:38'),
(5, 'Biography', '2026-04-02 12:39:38'),
(6, 'Mathematics', '2026-04-02 12:39:38'),
(7, 'Philosophy', '2026-04-02 12:39:38'),
(8, 'Law', '2026-04-02 12:39:38'),
(9, 'Arts', '2026-04-02 12:39:38'),
(10, 'Medicine', '2026-04-02 12:39:38');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_issues`
--

CREATE TABLE `tbl_issues` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `fine` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('issued','returned') NOT NULL DEFAULT 'issued',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_issues`
--

INSERT INTO `tbl_issues` (`id`, `student_id`, `book_id`, `issue_date`, `due_date`, `return_date`, `fine`, `status`, `created_at`) VALUES
(1, 1, 6, '2026-04-02', '2026-04-03', '2026-04-02', 0.00, 'returned', '2026-04-02 14:27:51'),
(2, 3, 1, '2026-04-02', '2026-04-03', NULL, 0.00, 'issued', '2026-04-03 11:35:48'),
(3, 2, 10, '2026-04-01', '2026-04-03', NULL, 0.00, 'issued', '2026-04-03 11:49:35'),
(4, 4, 9, '2026-04-03', '2026-04-17', NULL, 0.00, 'issued', '2026-04-03 11:50:35'),
(5, 1, 9, '2026-04-01', '2026-04-03', '2026-04-04', 0.50, 'returned', '2026-04-03 15:28:06');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_students`
--

CREATE TABLE `tbl_students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(100) NOT NULL,
  `full_name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `photo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_students`
--

INSERT INTO `tbl_students` (`id`, `student_id`, `full_name`, `email`, `password`, `mobile`, `status`, `created_at`, `photo`) VALUES
(1, 'STU28113E', 'Makara', 'makara@gmail.com', '3c71ac3f76f14f19af29c607e4884b32', '0977470426', 1, '2026-04-02 13:45:36', './assets/images/Img-69d0a860f40be.jpg'),
(2, 'STUB18395', 'Chiro', 'chiro@gmail.com', '96e79218965eb72c92a549dd5a330112', '012334455', 1, '2026-04-03 11:26:49', ''),
(3, 'STU391CAB', 'Meylis', 'meylis@gmail.com', 'e3ceb5881a0a1fdaad01296d7554868d', '011223344', 1, '2026-04-03 11:27:27', ''),
(4, 'STU9E8788', 'Bopha', 'bopha@gmail.com', '96e79218965eb72c92a549dd5a330112', '0126677880', 1, '2026-04-03 11:28:08', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tbl_books`
--
ALTER TABLE `tbl_books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `book_id` (`book_id`),
  ADD KEY `fk_books_category` (`category_id`);

--
-- Indexes for table `tbl_categories`
--
ALTER TABLE `tbl_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `tbl_issues`
--
ALTER TABLE `tbl_issues`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_issues_student` (`student_id`),
  ADD KEY `fk_issues_book` (`book_id`);

--
-- Indexes for table `tbl_students`
--
ALTER TABLE `tbl_students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_books`
--
ALTER TABLE `tbl_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_categories`
--
ALTER TABLE `tbl_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_issues`
--
ALTER TABLE `tbl_issues`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_students`
--
ALTER TABLE `tbl_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_books`
--
ALTER TABLE `tbl_books`
  ADD CONSTRAINT `fk_books_category` FOREIGN KEY (`category_id`) REFERENCES `tbl_categories` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `tbl_issues`
--
ALTER TABLE `tbl_issues`
  ADD CONSTRAINT `fk_issues_book` FOREIGN KEY (`book_id`) REFERENCES `tbl_books` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_issues_student` FOREIGN KEY (`student_id`) REFERENCES `tbl_students` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
