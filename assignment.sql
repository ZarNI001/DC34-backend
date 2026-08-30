-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2025 at 07:04 AM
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
-- Database: `assignment`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `cookbook_id` int(11) NOT NULL,
  `comment_text` text NOT NULL,
  `commented_by` varchar(300) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `cookbook_id`, `comment_text`, `commented_by`, `created_at`) VALUES
(3, 3, 'Nice .... I will cook ', '0', '2025-12-14 04:08:39'),
(4, 8, 'ma sar chin bu', 'Paing Paing  ', '2025-12-14 05:04:43');

-- --------------------------------------------------------

--
-- Table structure for table `community_cookbook`
--

CREATE TABLE `community_cookbook` (
  `cookbook_id` int(11) NOT NULL,
  `recipe_title` varchar(255) NOT NULL,
  `instructions` text NOT NULL,
  `ingredients` text NOT NULL,
  `submitted_by` varchar(400) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `community_cookbook`
--

INSERT INTO `community_cookbook` (`cookbook_id`, `recipe_title`, `instructions`, `ingredients`, `submitted_by`, `created_at`) VALUES
(3, 'Fried Chiecken with Cola ', 'Fired ', 'Cola \r\nChicken\r\nOil', 'Phyu Phyu Khaing ', '2025-12-14 04:08:11'),
(8, 'Fired Noodle', 'Fried Fried ', 'Noodle \r\nChicken', 'Paing Paing  ', '2025-12-14 05:04:24');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `message_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`message_id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'User Name', 'email', 'sub', 'msg', '2025-08-27 04:05:24'),
(2, 'Kyaw Kyaw ', 'kyaw@gmail.com', 'To get receipt of topoki', 'Pls ... give me .... bla lba', '2025-08-27 04:07:50'),
(3, 'susu aung', 'user@gmail.com', 'Testing ', 'Testing Message ', '2025-09-22 07:57:33'),
(4, 'susu aung', 'user@gmail.com', 'Testing', 'Good Afternoon', '2025-09-22 07:58:25'),
(5, '$name', '\r\n$emial', '$subject', '$msg', '2025-11-18 04:13:07'),
(6, 'Su su', '\r\n', 'Enquiry', 'Testing ', '2025-11-18 04:15:39');

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `recipe_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `cuisine_type` varchar(50) NOT NULL,
  `dietary_preference` varchar(50) NOT NULL,
  `difficulty_level` varchar(255) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `created_by` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`recipe_id`, `title`, `description`, `cuisine_type`, `dietary_preference`, `difficulty_level`, `image_url`, `created_by`, `created_at`) VALUES
(1, 'Chicken Masala', 'Chicken Masala', 'Indian Cuisine', 'Normal', 'Very Easy', 'Chicken Tikka Masala.jpg', 'admin@gmail.com', '2025-11-11 03:48:35'),
(3, 'Mont Hin Ngar', 'Mi Lay San ( မိလေးစံ ) - Mohingha Gravy Paste ( အသင့်စား တစ်ပွဲစာမုန့်ဖတ်ပါပြီး မုန့်ဟင်းခါး ) ', 'Burmese Cuisine', 'Normal', 'Medium', 'MonthinNgar.jpg', 'admin@gmail.com', '2025-11-18 06:10:52'),
(4, 'Fried Noodle', 'Fried Noodle Fried Noodle Fried Noodle', 'Chinese Cuisine', 'Vegetarian', 'Medium', 'friednoodle.jpg', 'admin@gmail.com', '2025-11-18 06:11:45');

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `resource_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`resource_id`, `title`, `description`, `category`, `file_url`, `created_at`) VALUES
(3, 'Education Resources ', 'Education Resources ', 'Educaitonal Resources', 'Italian Pasta Recipe.png', '2025-11-11 04:26:08'),
(4, 'Cooking Guide', 'Cooking Guide', 'Culinary Resources', 'Vegan Meal Prep Guide.png', '2025-11-18 06:12:45'),
(5, 'Culinary Resources', 'Culinary Resources', 'Culinary Resources', 'Knife Skills 101.png', '2025-11-18 06:13:15'),
(6, 'How to recycle', 'How to recycle', 'Educaitonal Resources', 'Italian Pasta Recipe.png', '2025-11-18 06:14:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `failed_attempts` int(11) NOT NULL DEFAULT 0,
  `lockout_time` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `usertype` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `email`, `password_hash`, `failed_attempts`, `lockout_time`, `created_at`, `usertype`) VALUES
(2, 'admin', '1', 'admin@gmail.com', '12345', 0, '0000-00-00 00:00:00', '2025-11-18 05:14:39', 1),
(5, 'Paing Paing ', 'Moe', 'paingpaingmoe@gmail.com', '$2y$10$gLIDepT0lhWw7iE.6HAwU.VqnJDFhUbChOu6qOwT9cL71RVs5vcyu', 0, '0000-00-00 00:00:00', '2025-12-14 04:36:45', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`);

--
-- Indexes for table `community_cookbook`
--
ALTER TABLE `community_cookbook`
  ADD PRIMARY KEY (`cookbook_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`recipe_id`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`resource_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `community_cookbook`
--
ALTER TABLE `community_cookbook`
  MODIFY `cookbook_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `recipe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
