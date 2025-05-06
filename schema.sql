-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 06, 2025 at 10:49 AM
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
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
                         `id` int(11) NOT NULL,
                         `session_id` varchar(255) NOT NULL,
                         `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
                              `id` int(11) NOT NULL,
                              `cart_id` int(11) NOT NULL,
                              `product_id` int(11) NOT NULL,
                              `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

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
                                                                                     (22, 'Ananya', 'john123@gmail.com', 'Wanting a call back quickly.', '2025-05-01 00:42:48', 1),
                                                                                     (23, 'Jeff', 'jeff1290@gmail.com', 'I am wanting to ask if CrunchyCraving\'s does birthday parties as well. Would love a call back on 0423454098', '2025-05-01 00:46:46', 1),
(24, 'Jeff ', 'jeff123@gmail.com', 'I want to discuss ingredients', '2025-05-01 01:06:43', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(50) DEFAULT NULL,
  `order_status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `created` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  `energy` decimal(8,2) DEFAULT NULL,
  `protein` decimal(8,2) DEFAULT NULL,
  `fat` decimal(8,2) DEFAULT NULL,
  `sugars` decimal(8,2) DEFAULT NULL,
  `ingredients` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock_quantity`, `image_url`, `energy`, `protein`, `fat`, `sugars`, `ingredients`) VALUES
(25, 'Lavosh Crackers (Gluten-Free)', 'Crafted from a blend of ancient grains including buckwheat, quinoa, and sorghum, this gluten-free Lavosh offers a hearty crunch and nutty flavour — perfect for cheese boards and clean snacking.', 15.95, 0, 'img/Products/25.jpg', 600.00, 6.00, 5.00, 30.00, 'Buckwheat flour, sorghum flour, quinoa flakes, olive oil, sea salt'),
(26, 'Garlic & Chilli Lavosh Bites', 'Bold and spicy Lavosh mini bites with a garlic-chilli kick. Great for snacking or pairing with cured meats.', 11.95, 0, 'img/Products/26.jpg', 600.00, 6.00, 10.00, 25.00, 'Bold and spicy Lavosh mini bites with a garlic-chilli kick. Great for snacking or pairing with cured meats.'),
(27, 'Celebration Hamper – Limited Edition', 'An exclusive hamper featuring premium Lavosh, truffle dip, champagne mustard, and Belgian chocolate. Designed for life’s biggest moments.', 89.95, 0, 'img/Products/27.jpg', 5000.00, 40.00, 60.00, 100.00, 'Lavosh, dip, chocolate, mustard'),
(28, 'Rosemary & Sea Salt Lavosh', 'Infused with aromatic rosemary and finished with a touch of sea salt. Perfect with soft cheeses and dips.', 14.95, 0, 'img/Products/28.jpg', 700.00, 5.00, 5.00, 40.00, 'Wheat flour, olive oil, rosemary, sea salt');

-- --------------------------------------------------------

--
-- Table structure for table `product_labels`
--

CREATE TABLE `product_labels` (
  `id` int(11) NOT NULL,
  `label_name` varchar(255) NOT NULL,
  `label_description` text DEFAULT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_labels`
--

INSERT INTO `product_labels` (`id`, `label_name`, `label_description`, `created`, `modified`) VALUES
(1, 'Gluten-Free', 'Products that are gluten-free', '2025-04-08 16:50:13', '2025-04-08 16:50:13'),
(2, 'Best Seller', 'Top-selling products', '2025-04-08 16:50:13', '2025-04-08 16:50:13'),
(3, 'Dairy Free', 'No Dairy', '2025-04-16 01:41:21', '2025-04-16 01:41:21'),
(4, 'Nut free', 'No nuts ', '2025-04-16 01:41:33', '2025-04-16 01:41:33');

-- --------------------------------------------------------

--
-- Table structure for table `product_label_associations`
--

CREATE TABLE `product_label_associations` (
  `product_id` int(11) NOT NULL,
  `label_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_label_associations`
--

INSERT INTO `product_label_associations` (`product_id`, `label_id`) VALUES
(25, 1),
(26, 2),
(27, 2),
(26, 4),
(28, 4);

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
(2, 'john123@gmail.com', '$2y$12$DQdP/pYxgvfgGMZJ6jqaEu4dw2HtePYbdoiunFHxu8YaxsAyN5Bg.', '2dcd464c08fa6f0b09bc8de0f2268c5f887941193175ca68ef87816bba81ef0105ceba81e0d14d860636f90da0e435718329999af7834979aae9b5e2eac1b44a', '2025-03-28 18:23:53', '2025-03-21 18:03:57', '2025-03-21 18:23:53'),
(3, 'crunchycravings.general@gmail.com', '$2y$10$8cOj.FUN7yqjj2P5lOL5Q.xyRa6/Odqbm3XNlAmsnaZegfVEUSTWy', '1ae4994f41d243c9c79c4c8b5edf6ad62af35adfce0e6417785d700bc1260846f697c1bdc05c19cc19f315646fb6d93c3039bd7d7b6b409cb81c74f9aee55d6c', '2025-05-01 00:09:24', '2025-04-23 23:38:32', '2025-04-24 00:09:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_labels`
--
ALTER TABLE `product_labels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_label_associations`
--
ALTER TABLE `product_label_associations`
  ADD PRIMARY KEY (`product_id`,`label_id`),
  ADD KEY `label_id` (`label_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `product_labels`
--
ALTER TABLE `product_labels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `product_label_associations`
--
ALTER TABLE `product_label_associations`
  ADD CONSTRAINT `product_label_associations_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_label_associations_ibfk_2` FOREIGN KEY (`label_id`) REFERENCES `product_labels` (`id`) ON DELETE CASCADE;
COMMIT;
