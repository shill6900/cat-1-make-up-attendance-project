-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2025 at 01:58 PM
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
CREATE DATABASE IF NOT EXISTS `role_based_db`;
USE `role_based_db`;
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `articleId` int(11) NOT NULL,
  `authorId` int(11) NOT NULL,
  `article_title` varchar(255) NOT NULL,
  `article_full_text` text NOT NULL,
  `article_created_date` datetime DEFAULT current_timestamp(),
  `article_last_update` datetime DEFAULT NULL,
  `article_display` enum('Yes','No') NOT NULL DEFAULT 'Yes',
  `article_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`articleId`, `authorId`, `article_title`, `article_full_text`, `article_created_date`, `article_last_update`, `article_display`, `article_order`) VALUES
(1, 3, 'Welcome to the System', 'This is the first article in our role-based system.', '2025-08-12 11:00:07', NULL, 'Yes', 1),
(2, 3, 'Author Tips', 'How authors can create engaging and well-structured articles.', '2025-08-12 11:01:00', NULL, 'Yes', 2),
(3, 3, 'System Overview', 'An overview of the system functionalities.', '2025-08-12 11:02:00', NULL, 'Yes', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userId` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Full_Name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_Number` varchar(20) DEFAULT NULL,
  `UserType` enum('Super_User','Administrator','Author') NOT NULL,
  `AccessTime` datetime DEFAULT NULL,
  `profile_Image` varchar(255) DEFAULT NULL,
  `Address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `username`, `Password`, `Full_Name`, `email`, `phone_Number`, `UserType`, `AccessTime`, `profile_Image`, `Address`) VALUES
(1, 'super', '$2y$10$UboIDGmDz/aJUYN32.p3dePQv.v3RYBcqD78bzMUOet/HJ.u3buj.', 'Super User', 'super@example.com', '1234567890', 'Super_User', NULL, NULL, '123 Super St'),
(2, 'admin', '$2y$10$UboIDGmDz/aJUYN32.p3dePQv.v3RYBcqD78bzMUOet/HJ.u3buj.', 'Admin User', 'admin@example.com', '0987654321', 'Administrator', NULL, NULL, '456 Admin Ave'),
(3, 'author', '$2y$10$UboIDGmDz/aJUYN32.p3dePQv.v3RYBcqD78bzMUOet/HJ.u3buj.', 'Author User', 'author@example.com', '5555555555', 'Author', NULL, NULL, '789 Author Rd'),
(4, 'sup', '$2y$10$UboIDGmDz/aJUYN32.p3dePQv.v3RYBcqD78bzMUOet/HJ.u3buj.', 'sup er', 'q@w.e', '[123456]', 'Super_User', '0000-00-00 00:00:00', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`articleId`),
  ADD KEY `authorId` (`authorId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userId`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `articleId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_ibfk_1` FOREIGN KEY (`authorId`) REFERENCES `users` (`userId`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
