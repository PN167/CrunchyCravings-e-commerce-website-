-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 13, 2025 at 08:54 AM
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
                                                        (21, 'f0fad869c038d8b4ac2d424d41622653', '2025-05-08 02:10:37'),
                                                        (22, 'acaffc1338c9f40bc7d1aa24a70afa93', '2025-05-09 10:54:06'),
                                                        (27, '15db7a94b756bd4b73b9f39d5b724029', '2025-05-13 06:34:10'),
                                                        (35, '60be8fc9f9c1aadc9375fb7cebac215b', '2025-05-13 07:57:26');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
                              `id` int(11) NOT NULL,
                              `cart_id` int(11) NOT NULL,
                              `product_id` int(11) NOT NULL,
                              `quantity` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
                                                                         (44, 21, 26, 2),
                                                                         (45, 22, 27, 1),
                                                                         (51, 27, 25, 1),
                                                                         (70, 35, 25, 10);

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
-- Table structure for table `content_blocks`
--

CREATE TABLE `content_blocks` (
  `id` int(11) NOT NULL,
  `parent` varchar(128) NOT NULL,
  `slug` varchar(128) NOT NULL,
  `label` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `type` varchar(32) NOT NULL,
  `value` text DEFAULT NULL,
  `previous_value` text DEFAULT NULL,
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content_blocks`
--

INSERT INTO `content_blocks` (`id`, `parent`, `slug`, `label`, `description`, `type`, `value`, `previous_value`, `modified`) VALUES
(4, 'global', 'website-title', 'Website Title', 'Your business name displayed in browser title.', 'text', 'CrunchyCravings', NULL, '2025-05-12 08:57:38'),
(5, 'global', 'contact-phone', 'Contact Phone', 'Main contact phone number', 'text', '03 2323 2323', NULL, '2025-05-12 08:57:38'),
(6, 'global', 'contact-email', 'Contact Email', 'Main contact email address', 'text', 'CrunchyCravings.Melb@gmail.com', NULL, '2025-05-12 09:02:37'),
(7, 'global', 'address', 'Address', 'Physical address of your business', 'text', '3 CrunchyCravings Avenue, Toorak, 3142', NULL, '2025-05-12 08:57:38'),
(8, 'global', 'social-facebook', 'Social Media - Facebook', 'Facebook URL', 'text', 'https://facebook.com/', NULL, '2025-05-12 08:57:38'),
(9, 'global', 'social-instagram', 'Social Media - Instagram', 'Instagram URL', 'text', 'https://instagram.com/', NULL, '2025-05-12 08:57:38'),
(10, 'global', 'footer-copyright', 'Footer Copyright Text', 'Copyright text for the footer', 'text', '© 2025 CrunchyCravings - By Team 17. All rights reserved.', NULL, '2025-05-12 08:57:38'),
(11, 'global', 'footer-message', 'Footer Message', 'Your message displayed at the bottom of pages', 'text', 'Middle-eastern lavosh crafted with love', NULL, '2025-05-12 09:04:27');

-- --------------------------------------------------------

--
-- Table structure for table `content_blocks_phinxlog`
--

CREATE TABLE `content_blocks_phinxlog` (
  `version` bigint(20) NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content_blocks_phinxlog`
--

INSERT INTO `content_blocks_phinxlog` (`version`, `migration_name`, `start_time`, `end_time`, `breakpoint`) VALUES
(20230402063959, 'ContentBlocksMigration', '2025-05-10 11:15:48', '2025-05-10 11:15:48', 0);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(50) DEFAULT NULL,
  `order_status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `created` datetime DEFAULT current_timestamp(),
  `store_location_id` int(11) DEFAULT NULL,
  `payment_status` varchar(50) NOT NULL DEFAULT 'pending',
  `payment_id` varchar(255) DEFAULT NULL,
  `order_reference` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_email`, `customer_phone`, `order_status`, `total_amount`, `created`, `store_location_id`, `payment_status`, `payment_id`, `order_reference`) VALUES
(1, 'Phong', 'john123@gmail.com', '0040404', 'pending', 89.95, '2025-05-09 12:12:02', NULL, 'pending', NULL, NULL),
(2, 'test', 'test@gmail.com', '01234', 'pending', 101.90, '2025-05-10 02:30:01', NULL, 'pending', NULL, NULL),
(3, 'test1', 'test1@gmail.com', '01234', 'pending', 23.90, '2025-05-10 02:42:25', NULL, 'pending', NULL, NULL),
(4, 'Hunter Slattery', 'Hunterslattery3334@gmail.com', '0439450607', 'completed', 11.95, '2025-05-12 10:14:20', NULL, 'pending', NULL, NULL),
(5, 'das', 'dsa@gmail.com', '1234', 'pending', 15.95, '2025-05-13 06:55:44', NULL, 'paid', 'pi_3ROCkbRkYMuxkHOM05JbxBe4', 'ORD-6822ecdca40f1'),
(6, 'fdsa', 'fda@gmail.com', '123', 'pending', 15.95, '2025-05-13 07:13:47', NULL, 'paid', 'pi_3ROD24RkYMuxkHOM0HvUEgdg', 'ORD-6822f1191f746'),
(7, 'fdsa', 'fdsa@gmail.com', '123', 'pending', 95.90, '2025-05-13 07:21:59', NULL, 'paid', 'pi_3RODA0RkYMuxkHOM0m1Ep2IC', 'ORD-6822f304e3981'),
(8, 'fas', 'fdsa@gmail.com', '1234', 'pending', 44.95, '2025-05-13 07:25:28', NULL, 'paid', 'pi_3RODDNRkYMuxkHOM0olk08mU', 'ORD-6822f3d181b5c'),
(9, 'fdsa', 'fdsa@gmail.com', '123', 'pending', 95.90, '2025-05-13 07:33:37', NULL, 'paid', 'pi_3RODLGRkYMuxkHOM1oYNCWPr', 'ORD-6822f5bfb960c'),
(10, 'fda', 'fda@gmail.com', '1234', 'pending', 75.95, '2025-05-13 07:44:48', NULL, 'paid', 'pi_3RODW5RkYMuxkHOM19YiN6Ru', 'ORD-6822f85cd44b8'),
(11, 'fdaf', 'fdsa@gmail.com', '1234', 'pending', 15.95, '2025-05-13 07:54:18', 3, 'paid', 'pi_3RODfHRkYMuxkHOM0c8Tzecx', 'ORD-6822fa95335fb');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES
(1, 1, 27, 'Celebration Hamper – Limited Edition', 89.95, 1, 89.95),
(2, 2, 27, 'Celebration Hamper – Limited Edition', 89.95, 1, 89.95),
(3, 2, 26, 'Garlic & Chilli Lavosh Bites', 11.95, 1, 11.95),
(4, 3, 26, 'Garlic & Chilli Lavosh Bites', 11.95, 2, 23.90),
(5, 4, 26, 'Garlic & Chilli Lavosh Bites', 11.95, 1, 11.95),
(6, 5, 25, 'Lavosh Crackers (Gluten-Free)', 15.95, 1, 15.95),
(7, 6, 25, 'Lavosh Crackers (Gluten-Free)', 15.95, 1, 15.95),
(8, 7, 25, 'Lavosh Crackers (Gluten-Free)', 15.95, 1, 15.95),
(9, 7, 29, 'Lavosh Luxe Celebration Hamper', 79.95, 1, 79.95),
(10, 8, 25, 'Lavosh Crackers (Gluten-Free)', 15.95, 1, 15.95),
(11, 8, 32, '2022 Mornington Peninsula Chardonnay', 29.00, 1, 29.00),
(12, 9, 25, 'Lavosh Crackers (Gluten-Free)', 15.95, 1, 15.95),
(13, 9, 29, 'Lavosh Luxe Celebration Hamper', 79.95, 1, 79.95),
(14, 10, 25, 'Lavosh Crackers (Gluten-Free)', 15.95, 1, 15.95),
(15, 10, 30, 'Mediterranean Indulgence Pack', 60.00, 1, 60.00),
(16, 11, 25, 'Lavosh Crackers (Gluten-Free)', 15.95, 1, 15.95);

-- --------------------------------------------------------

--
-- Table structure for table `phinxlog`
--

CREATE TABLE `phinxlog` (
  `version` bigint(20) NOT NULL,
  `migration_name` varchar(100) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `phinxlog`
--

INSERT INTO `phinxlog` (`version`, `migration_name`, `start_time`, `end_time`, `breakpoint`) VALUES
(20250513000000, 'AddPaymentFieldsToOrders', '2025-05-13 06:28:38', '2025-05-13 06:28:38', 0);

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
  `recommended_product_name` varchar(255) DEFAULT NULL,
  `recommended_product_description` text DEFAULT NULL,
  `recommended_product_image` varchar(255) DEFAULT NULL,
  `recommended_product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock_quantity`, `image_url`, `energy`, `protein`, `fat`, `sugars`, `ingredients`, `recommended_product_name`, `recommended_product_description`, `recommended_product_image`, `recommended_product_id`) VALUES
(25, 'Lavosh Crackers (Gluten-Free)', 'Crafted from a blend of ancient grains including buckwheat, quinoa, and sorghum, this gluten-free Lavosh offers a hearty crunch and nutty flavour — perfect for cheese boards and clean snacking.', 15.95, 93, 'img/Products/25.jpg', 600.00, 6.00, 5.00, 30.00, 'Buckwheat flour, sorghum flour, quinoa flakes, olive oil, sea salt', '2022 Mornington Peninsula Chardonnay', 'A bright and crisp white wine with citrus and stone fruit notes — ideal with Sea Salt Lavosh and creamy dips.', 'img/Recommended/rec_25.jpg', 32),
(26, 'Garlic & Chilli Lavosh Bites', 'Bold and spicy Lavosh mini bites with a garlic-chilli kick. Great for snacking or pairing with cured meats.', 11.95, 0, 'img/Products/26.jpg', 600.00, 6.00, 10.00, 25.00, 'Bold and spicy Lavosh mini bites with a garlic-chilli kick. Great for snacking or pairing with cured meats.', '2022 Mornington Peninsula Chardonnay', 'A bright and crisp white wine with citrus and stone fruit notes — ideal with Sea Salt Lavosh and creamy dips.', 'img/Recommended/rec_26.jpg', 32),
(27, 'Celebration Hamper – Limited Edition', 'An exclusive hamper featuring premium Lavosh, truffle dip, champagne mustard, and Belgian chocolate. Designed for life’s biggest moments.', 89.95, 0, 'img/Products/27.jpg', 5000.00, 40.00, 60.00, 100.00, 'Lavosh, dip, chocolate, mustard', NULL, NULL, NULL, 34),
(28, 'Rosemary & Sea Salt Lavosh', 'Infused with aromatic rosemary and finished with a touch of sea salt. Perfect with soft cheeses and dips.', 14.95, 0, 'img/Products/28.jpg', 700.00, 5.00, 5.00, 40.00, 'Wheat flour, olive oil, rosemary, sea salt', NULL, NULL, NULL, 32),
(29, 'Lavosh Luxe Celebration Hamper', 'A premium gift box featuring our signature Sea Salt Lavosh, truffle dip, gourmet olives, and a bottle of Pinot Noir. Perfect for dinner parties or client gifts.', 79.95, 98, 'img/Products/29.jpg', 3000.00, 10.00, 15.00, 20.00, 'Sea Salt Lavosh, Truffle Dip, Kalamata Olives, 2021 Yarra Pinot Noir.', NULL, NULL, NULL, 0),
(30, 'Mediterranean Indulgence Pack', 'Inspired by Middle Eastern flavours — includes Za\'atar Lavosh, smoked hummus, sundried tomato spread, and a semi-dry rosé.', 60.00, 99, 'img/Products/30.jpg', 2500.00, 9.00, 20.00, 30.00, 'Za\'atar Lavosh, Smoked Hummus, Tomato Relish, Rosé.', NULL, NULL, NULL, 26),
(31, '2020 Barossa Valley Shiraz', 'A bold, rich Shiraz pairing beautifully with our Garlic & Herb Lavosh. Notes of blackberry, spice, and dark chocolate.', 34.00, 90, 'img/Products/31.jpg', 500.00, 5.00, 4.00, 10.00, 'Fermented Shiraz grapes, sulfites (preservative 220), French oak-aged tannins', NULL, NULL, NULL, 33),
(32, '2022 Mornington Peninsula Chardonnay', 'A bright and crisp white wine with citrus and stone fruit notes — ideal with Sea Salt Lavosh.', 29.00, 29, 'img/Products/32.jpg', 200.00, 0.00, 4.00, 70.00, 'Fermented Chardonnay grapes, sulfites (preservative 220), yeast', 'Gluten-Free Black Sesame Lavosh', 'A gluten-free twist on a CrunchyCravings classic. Crisp, nutty, and perfect for charcuterie boards or standalone snacking.', 'img/Recommended/rec_32.jpg', 31),
(33, 'Gluten-Free Black Sesame Lavosh', 'A gluten-free twist on a CrunchyCravings classic. Crisp, nutty, and perfect for charcuterie boards or standalone snacking.', 8.95, 50, 'img/Products/33.jpg', 100.00, 5.00, 6.00, 9.00, 'Brown rice flour, tapioca starch, black sesame seeds, olive oil, sea salt, rosemary extract, baking powder (gluten-free)', '2020 Barossa Valley Shiraz', 'A bold, rich Shiraz pairing beautifully with our Garlic & Herb Lavosh. Notes of blackberry, spice, and dark chocolate.', 'img/Recommended/rec_33.jpg', 31);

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
(30, 1),
(33, 1),
(26, 2),
(27, 2),
(29, 2),
(30, 2),
(26, 4),
(28, 4),
(31, 4),
(32, 4);

-- --------------------------------------------------------

--
-- Table structure for table `store_locations`
--

CREATE TABLE `store_locations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `business_hours` text DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created` datetime DEFAULT current_timestamp(),
  `modified` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `store_locations`
--

INSERT INTO `store_locations` (`id`, `name`, `address`, `phone`, `business_hours`, `active`, `created`, `modified`) VALUES
(1, 'Melbourne CBD', '123 Flinders Lane, Melbourne VIC 3000', '(03) 9123-4567', 'Mon-Fri: 8am-6pm, Sat-Sun: 9am-5pm', 1, '2025-05-10 12:04:10', '2025-05-10 12:04:10'),
(2, 'Southbank', '45 City Road, Southbank VIC 3006', '(03) 9234-5678', 'Mon-Fri: 9am-6pm, Sat-Sun: 10am-4pm', 1, '2025-05-10 12:04:10', '2025-05-10 12:04:10'),
(3, 'Brunswick', '287 Sydney Road, Brunswick VIC 3056', '(03) 9345-6789', 'Mon-Fri: 8am-7pm, Sat-Sun: 9am-5pm', 1, '2025-05-10 12:04:10', '2025-05-10 12:04:10'),
(4, 'St Kilda', '12 Acland Street, St Kilda VIC 3182', '(03) 9456-7890', 'Mon-Fri: 9am-5pm, Sat-Sun: 10am-4pm', 1, '2025-05-10 12:04:10', '2025-05-10 12:04:10');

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
-- Indexes for table `content_blocks`
--
ALTER TABLE `content_blocks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `content_blocks_phinxlog`
--
ALTER TABLE `content_blocks_phinxlog`
  ADD PRIMARY KEY (`version`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_ibfk_1` (`store_location_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `phinxlog`
--
ALTER TABLE `phinxlog`
  ADD PRIMARY KEY (`version`);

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
-- Indexes for table `store_locations`
--
ALTER TABLE `store_locations`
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
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `content_blocks`
--
ALTER TABLE `content_blocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `product_labels`
--
ALTER TABLE `product_labels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `store_locations`
--
ALTER TABLE `store_locations`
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
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`store_location_id`) REFERENCES `store_locations` (`id`);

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
