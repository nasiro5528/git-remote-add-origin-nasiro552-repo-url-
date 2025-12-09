-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 31, 2025 at 02:26 PM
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
-- Database: `radius`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `role` enum('staff','admin') DEFAULT 'staff',
  `age` int(11) DEFAULT NULL CHECK (`age` >= 0),
  `created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`id`, `full_name`, `username`, `email`, `password`, `status`, `role`, `age`, `created_date`) VALUES
(6, 'Chala Garensa', 'staff123', 'chala749@gmail.com', '$2y$10$PFsA2eGg1rzwinVk7XFP/.06PHbzbgW7l1Iyz90NHxiSTIN/oRj.O', 'active', 'staff', 23, '2025-05-12 20:42:33'),
(20, 'chala dece dembell', 'admin12', 'ram5410073@gmail.com', '$2y$10$bUPdAO0oRecGtvZ9lbE0COMWhIviyQuXjxKxEypQLRuDBO.uO8V7K', 'active', 'admin', 23, '2025-05-20 20:21:25');

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `suggestions` text NOT NULL,
  `created_date` datetime NOT NULL,
  `suggest_type` enum('new','seen') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`id`, `full_name`, `email`, `phone`, `suggestions`, `created_date`, `suggest_type`) VALUES
(13, 'staff123', 'warenasir749@gmail.com', '0950490887', 'i want ready for registeration this seasion because i faced the individuals problems', '2025-05-30 15:36:28', 'seen'),
(14, 'Nasir Mohammed Ware', 'nm5410073@gmail.com', '0955284887', 'someone we are registered last time is relocate from our l\r\nkebele to another  so we must delete the information  from database ', '2025-05-31 12:42:51', 'seen'),
(15, 'nasir mohammed', 'abdii@gmail.com', '1955284887', 'cercercecrerervrbttytybrghg', '2025-05-31 13:48:43', 'new'),
(16, 'admin12', 'nm5410073@gmail.com', '0955284887', 'someone we are registered last time is relocate from our l\r\nkebele to another  so we must delete the information  from database ', '2025-05-31 13:57:35', 'new');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` enum('F','M') NOT NULL,
  `age` tinyint(3) UNSIGNED DEFAULT NULL,
  `role` enum('Employ','Student','Farmer','Private','Trader') NOT NULL DEFAULT 'Student',
  `family_members` tinyint(3) UNSIGNED DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `current_address` varchar(255) DEFAULT NULL,
  `request_type` enum('new','completed','update','delete') DEFAULT 'new',
  `conditions` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive','pending') DEFAULT 'pending',
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `upload_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `phone`, `password`, `gender`, `age`, `role`, `family_members`, `birth_date`, `current_address`, `request_type`, `conditions`, `status`, `created`, `upload_file`) VALUES
(40, 'admin12 srt tyur', '0955289877', '$2y$10$Q5OivfgrBn.shdjm8KFoZOJEi7x52P1E8JASnr8WaJIGKoms3dLmK', '', 23, '', 6, '1993-12-12', 'hermeta', 'completed', 0, 'active', '2025-05-30 20:04:04', 'uploads/683a0f33c339f.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone_unique` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
