-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 08, 2025 at 06:10 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `fit3047_crunchycravings`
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
(1, 'Sam', 'sam@crunchycravings.com', 'I want to buy the product', '2025-03-20 20:09:33', 0),
(2, 'test', 'test@gmail.com', 'test', '2025-03-20 09:16:40', 1),
(3, 'John', 'john@gmail.com', '1234', '2025-03-20 09:21:15', 1),
(8, 'phong', 'fdsajk@gma.com', 'fdsa', '2025-03-21 19:47:36', 1),
(10, 'ere', 'rew@gmail.com', 'fdsa', '2025-03-23 21:27:11', 0),
(15, 'test', 'test@gmail.com', 'test', '2025-03-26 12:29:00', 0),
(16, 'ew', 'rew@gmai.com', 'ewq', '2025-03-27 01:48:16', 0),
(17, 'gjh', 'w@gmail.com', 'Change is one of the few constants in life. From the moment we are born, we experience a series of transformations — some expected, others surprising. While change can be daunting, unpredictable, and even uncomfortable at times, it is also one of the most powerful forces for growth, self-discovery, and progress. Embracing change doesn’t mean we always have to like it or welcome it with open arms, but it does mean we can learn to navigate it with an open mind and a resilient spirit.\r\n\r\nMany of us find comfort in routines, in the familiar, and in what we can control. It’s natural to feel uneasy when circumstances shift or when the path ahead is uncertain. However, it\'s often during these very moments of uncertainty that we learn the most about ourselves. Change pushes us out of our comfort zones and encourages us to reevaluate what we value, what we believe, and how we see the world. It forces us to adapt, to problem-solve, and to find new ways of moving forward.\r\n\r\nConsider the many changes we go through in life — moving to a new place, starting a new job, ending a relationship, losing someone we love, or even waking up one day with a new perspective on what we want out of life. Each of these experiences, while sometimes difficult, offers a chance to grow. With every change comes a new lesson, a fresh perspective, or an unexpected opportunity.\r\n\r\nIt’s also important to remember that change isn’t always dramatic. Sometimes it’s as simple as shifting our mindset, letting go of old habits, or being open to trying something new. These smaller, incremental changes can have a profound impact on our lives over time. They remind us that we are never truly stuck — that we have the ability to evolve, to reinvent ourselves, and to shape our future.\r\n\r\nIn our ever-changing world, those who thrive are not necessarily the strongest or the smartest, but the ones who are most adaptable. Think about how quickly technology, society, and even our day-to-day routines have shifted in just the past few years. Whether we’re adjusting to remote work, learning to use new tools, or navigating changes in global events, our ability to stay flexible and positive plays a crucial role in our success and well-being.\r\n\r\nEmbracing change also builds empathy. When we’ve been through difficult transitions ourselves, we become more understanding of others going through similar experiences. We’re more likely to lend a hand, to listen without judgment, and to encourage someone else as they find their way.\r\n\r\nUltimately, change is a powerful teacher. It reminds us of our resilience, it challenges us to become better, and it opens doors we might never have noticed otherwise. While we cannot always control what changes come our way, we can choose how we respond to them. We can choose to face them with courage, curiosity, and hope.\r\n\r\nSo the next time life throws you a curveball, try to see it not as an obstacle, but as an invitation — an invitation to grow, to learn, and to become more fully yourself.', '2025-04-07 02:53:01', 0);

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
  `ingredients` text DEFAULT NULL,
  `recommended_product_name` varchar(255) NOT NULL,
  `recommended_product_description` text NOT NULL,
  `recommended_product_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock_quantity`, `image_url`, `energy`, `protein`, `fat`, `sugars`, `ingredients`, `recommended_product_name`, `recommended_product_description`, `recommended_product_image`) VALUES
(25, 'Lavosh Crackers (Gluten-Free)', 'Crafted from a blend of ancient grains including buckwheat, quinoa, and sorghum, this gluten-free Lavosh offers a hearty crunch and nutty flavour — perfect for cheese boards and clean snacking.', 15.95, 0, 'img/Products/25.jpg', 600.00, 6.00, 5.00, 35.00, 'Buckwheat flour, sorghum flour, quinoa flakes, olive oil, sea salt', '2020 Barossa Valley Shiraz', 'A bold, rich Shiraz pairing beautifully with our Garlic & Herb Lavosh. Notes of blackberry, spice, and dark chocolate.', 'img/Recommended/rec_25.jpg'),
(26, 'Garlic & Chilli Lavosh Bites', 'Bold and spicy Lavosh mini bites with a garlic-chilli kick. Great for snacking or pairing with cured meats.', 11.95, 0, 'img/Products/26.jpg', 600.00, 6.00, 10.00, 25.00, 'Bold and spicy Lavosh mini bites with a garlic-chilli kick. Great for snacking or pairing with cured meats.', '2022 Mornington Peninsula Chardonnay', 'A bright and crisp white wine with citrus and stone fruit notes — ideal with Sea Salt Lavosh and creamy dips.', 'img/Recommended/rec_26.jpg'),
(27, 'Celebration Hamper – Limited Edition', 'An exclusive hamper featuring premium Lavosh, truffle dip, champagne mustard, and Belgian chocolate. Designed for life’s biggest moments.', 89.95, 0, 'img/Products/27.jpg', 5000.00, 40.00, 60.00, 100.00, 'Lavosh, dip, chocolate, mustard', 'Test 1 ', 'Describ', ''),
(28, 'Rosemary & Sea Salt Lavosh', 'Infused with aromatic rosemary and finished with a touch of sea salt. Perfect with soft cheeses and dips.', 14.95, 0, 'img/Products/28.jpg', 700.00, 5.00, 5.00, 40.00, 'Wheat flour, olive oil, rosemary, sea salt', '2022 Mornington Peninsula Chardonnay', 'A bright and crisp white wine with citrus and stone fruit notes — ideal with Sea Salt Lavosh and creamy dips.', 'img/Recommended/rec_28.jpg'),
(29, 'Lavosh Luxe Celebration Hamper', 'A premium gift box featuring our signature Sea Salt Lavosh, truffle dip, gourmet olives, and a bottle of Pinot Noir. Perfect for dinner parties or client gifts.', 79.95, 15, 'img/Products/29.jpg', 3000.00, 20.00, 9.00, 24.00, ' Sea Salt Lavosh, Truffle Dip, Kalamata Olives, 2021 Yarra Pinot Noir.', '', '', ''),
(30, 'Mediterranean Indulgence Pack', ' Inspired by Middle Eastern flavours — includes Za\'atar Lavosh, smoked hummus, sundried tomato spread, and a semi-dry rosé.', 69.50, 10, 'img/Products/30.jpg', 3000.00, 10.00, 13.00, 16.00, 'Za\'atar Lavosh, Smoked Hummus, Tomato Relish, Rosé.', '', '', ''),
(31, '2020 Barossa Valley Shiraz', 'A bold, rich Shiraz pairing beautifully with our Garlic & Herb Lavosh. Notes of blackberry, spice, and dark chocolate.', 34.00, 25, 'img/Products/31.jpg', 100.00, 1.00, 10.00, 15.00, 'Fermented Shiraz grapes, sulfites (preservative 220), French oak-aged tannins', '', '', ''),
(32, '2022 Mornington Peninsula Chardonnay', 'A bright and crisp white wine with citrus and stone fruit notes — ideal with Sea Salt Lavosh and creamy dips.', 29.00, 18, 'img/Products/32.jpg', 100.00, 5.00, 1.00, 45.00, 'Fermented Chardonnay grapes, sulfites (preservative 220), yeast', '', '', ''),
(33, 'Gluten-Free Black Sesame Lavosh', ' A gluten-free twist on a CrunchyCravings classic. Crisp, nutty, and perfect for charcuterie boards or standalone snacking.', 8.95, 40, 'img/Products/33.jpg', 500.00, 10.00, 5.00, 5.00, 'Brown rice flour, tapioca starch, black sesame seeds, olive oil, sea salt, rosemary extract, baking powder (gluten-free)', '2022 Mornington Peninsula Chardonnay', 'A bright and crisp white wine with citrus and stone fruit notes — ideal with Sea Salt Lavosh and creamy dips.', 'img/Recommended/rec_33.jpg');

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
(26, 4),
(27, 2),
(28, 4),
(29, 1),
(30, 1),
(31, 1),
(31, 3),
(32, 2),
(32, 3),
(33, 1),
(33, 3);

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
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `product_labels`
--
ALTER TABLE `product_labels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--
-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 08, 2025 at 11:15 AM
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

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `session_id`, `created`) VALUES
(10, '5eb3f45d5754ce15b353c523f2cdc2b5', '2025-05-06 12:01:18'),
(11, '8aea1e5725d8066bd0d8863e2832e74c', '2025-05-06 12:15:09'),
(12, '40f5270215b24bdc957598aa09600f3a', '2025-05-06 12:18:41'),
(13, 'b4fbb274d50fe27c2ac114b8a961da02', '2025-05-06 12:20:45'),
(14, '49828622a799640e6c120cf883153542', '2025-05-06 12:39:31'),
(15, '83f4646f0d1f5407e10f9230e4d2b5ff', '2025-05-06 12:48:16'),
(16, '3f19f6c1cdbaaa352e051c421ced3bbe', '2025-05-06 12:49:22'),
(17, '6972b2d0b849f54ca48b3194a966936e', '2025-05-06 12:53:12'),
(18, '5e5ed0054b5a562e40c7785e5d5ac6bc', '2025-05-06 13:33:12'),
(19, '9746606b189b3e4bbfa74d94064e08c6', '2025-05-07 01:02:08'),
(20, 'c1ac015b8a1777b4ed95bdbb8aa15747', '2025-05-08 01:45:46'),
(21, 'f0fad869c038d8b4ac2d424d41622653', '2025-05-08 02:10:37');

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

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `quantity`) VALUES
(12, 10, 25, 1),
(13, 10, 27, 1),
(14, 10, 28, 1),
(15, 11, 28, 1),
(16, 11, 27, 1),
(17, 12, 26, 1),
(18, 12, 28, 1),
(19, 12, 27, 1),
(22, 14, 26, 1),
(24, 14, 28, 2),
(25, 14, 27, 1),
(27, 15, 28, 1),
(28, 16, 28, 2),
(29, 16, 27, 1),
(31, 17, 28, 6),
(32, 13, 27, 2),
(33, 17, 26, 1),
(34, 17, 25, 1),
(35, 18, 28, 1),
(36, 18, 27, 1),
(37, 17, 27, 1),
(38, 19, 25, 10),
(39, 19, 26, 4),
(40, 19, 27, 2),
(41, 20, 27, 1),
(44, 21, 26, 2);

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_reason` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `created` datetime DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactus`
--

INSERT INTO `contactus` (`id`, `name`, `email`, `contact_reason`, `message`, `created`, `is_read`) VALUES
(22, 'Ananya', 'john123@gmail.com', NULL, 'Wanting a call back quickly.', '2025-05-01 00:42:48', 1),
(23, 'Jeff', 'jeff1290@gmail.com', NULL, 'I am wanting to ask if CrunchyCraving\'s does birthday parties as well. Would love a call back on 0423454098', '2025-05-01 00:46:46', 1),
(24, 'Jeff ', 'jeff123@gmail.com', NULL, 'I want to discuss ingredients', '2025-05-01 01:06:43', 1),
(26, 'gfds', 'gfds@gmail.com', NULL, 'fd', '2025-05-08 11:10:03', 0),
(27, 'fdsa', 'fdsa@gmailc.om', 'Product Information', 'isa', '2025-05-08 11:12:23', 0);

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
                                                                                                                                                      (25, 'Lavosh Crackers (Gluten-Free)', 'Crafted from a blend of ancient grains including buckwheat, quinoa, and sorghum, this gluten-free Lavosh offers a hearty crunch and nutty flavour — perfect for cheese boards and clean snacking.', 15.95, 100, 'img/Products/25.png', 600.00, 6.00, 5.00, 30.00, 'Buckwheat flour, sorghum flour, quinoa flakes, olive oil, sea salt'),
                                                                                                                                                      (26, 'Garlic & Chilli Lavosh Bites', 'Bold and spicy Lavosh mini bites with a garlic-chilli kick. Great for snacking or pairing with cured meats.', 11.95, 4, 'img/Products/26.jpg', 600.00, 6.00, 10.00, 25.00, 'Bold and spicy Lavosh mini bites with a garlic-chilli kick. Great for snacking or pairing with cured meats.'),
                                                                                                                                                      (27, 'Celebration Hamper – Limited Edition', 'An exclusive hamper featuring premium Lavosh, truffle dip, champagne mustard, and Belgian chocolate. Designed for life’s biggest moments.', 89.95, 2, 'img/Products/27.jpg', 5000.00, 40.00, 60.00, 100.00, 'Lavosh, dip, chocolate, mustard'),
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
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
    MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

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

--
-- Constraints for table `product_label_associations`
--
ALTER TABLE `product_label_associations`
  ADD CONSTRAINT `product_label_associations_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_label_associations_ibfk_2` FOREIGN KEY (`label_id`) REFERENCES `product_labels` (`id`) ON DELETE CASCADE;
COMMIT;
