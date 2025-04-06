-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 21, 2025 at 07:26 AM
-- Server version: 11.7.2-MariaDB
-- PHP Version: 8.4.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `Team017_OnboardingProject`
--

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
                             `id` int(255) NOT NULL,
                             `name` varchar(255) NOT NULL,
                             `email` varchar(255) NOT NULL,
                             `message` text NOT NULL,
                             `created` datetime DEFAULT current_timestamp(),
                             `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactus`
--

INSERT INTO `contactus` (`id`, `name`, `email`, `message`, `created`, `is_read`) VALUES
                                                                                     (1, 'Sam', 'sam@crunchycravings.com', 'I want to buy the product', '2025-03-20 20:09:33', 1),
                                                                                     (2, 'test', 'test@gmail.com', 'test', '2025-03-20 09:16:40', 0),
                                                                                     (3, 'John', 'john@gmail.com', '1234', '2025-03-20 09:21:15', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
                         `id` int(11) NOT NULL,
                         `email` varchar(255) NOT NULL,
                         `password` varchar(255) NOT NULL,
                         `nonce` varchar(255) DEFAULT NULL,
                         `nonce_expiry` datetime DEFAULT NULL,
                         `created` datetime DEFAULT NULL,
                         `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `nonce`, `nonce_expiry`, `created`, `modified`) VALUES
                                                                                                    (1, 'test@example.com', 'secret-password', NULL, NULL, '2025-03-21 17:38:34', '2025-03-21 17:38:34'),
                                                                                                    (2, 'john123@gmail.com', '$2y$12$DQdP/pYxgvfgGMZJ6jqaEu4dw2HtePYbdoiunFHxu8YaxsAyN5Bg.', '2dcd464c08fa6f0b09bc8de0f2268c5f887941193175ca68ef87816bba81ef0105ceba81e0d14d860636f90da0e435718329999af7834979aae9b5e2eac1b44a', '2025-03-28 18:23:53', '2025-03-21 18:03:57', '2025-03-21 18:23:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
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
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
    MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;
