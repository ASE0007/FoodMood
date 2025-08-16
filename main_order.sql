-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 15, 2025 at 02:07 AM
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
-- Database: `main_order`
--

-- --------------------------------------------------------

--
-- Table structure for table `all_orders`
--

CREATE TABLE `all_orders` (
  `order_id` varchar(20) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `special_instructions` text DEFAULT NULL,
  `customer_id` varchar(50) DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(10,2) DEFAULT 60.00,
  `tax` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','preparing','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `all_orders`
--

INSERT INTO `all_orders` (`order_id`, `customer_email`, `customer_name`, `customer_phone`, `customer_address`, `payment_method`, `special_instructions`, `customer_id`, `order_date`, `subtotal`, `delivery_fee`, `tax`, `discount`, `total_amount`, `status`, `created_at`, `updated_at`) VALUES
('ORD-20250804-D92C22', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', 'Cash on Delivery', NULL, NULL, '2025-08-05 00:19:57', 2600.00, 60.00, 130.00, 0.00, 2790.00, 'confirmed', '2025-08-04 18:19:57', '2025-08-13 03:27:55'),
('ORD-20250804-EB2F9A', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', 'Cash on Delivery', NULL, NULL, '2025-08-04 23:08:14', 2000.00, 60.00, 100.00, 200.00, 1960.00, 'delivered', '2025-08-04 17:08:14', '2025-08-13 03:27:55'),
('ORD-20250805-78FE29', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', 'Cash on Delivery', NULL, NULL, '2025-08-05 12:34:47', 125.00, 60.00, 6.00, 0.00, 191.00, 'delivered', '2025-08-05 06:34:47', '2025-08-13 03:27:55'),
('ORD-20250805-937F72', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', 'Cash on Delivery', NULL, NULL, '2025-08-05 09:01:29', 125.00, 60.00, 6.00, 0.00, 191.00, 'confirmed', '2025-08-05 03:01:29', '2025-08-13 03:27:55'),
('ORD-20250812-20912E', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', 'Cash on Delivery', NULL, NULL, '2025-08-12 18:44:50', 1852.00, 60.00, 93.00, 370.00, 1635.00, 'pending', '2025-08-12 12:44:50', '2025-08-13 03:27:55'),
('ORD-20250812-3B8FC0', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', 'Cash on Delivery', NULL, NULL, '2025-08-12 22:40:03', 250.00, 60.00, 13.00, 0.00, 323.00, 'delivered', '2025-08-12 16:40:03', '2025-08-13 03:46:23'),
('ORD-20250812-62FC15', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', 'Cash on Delivery', NULL, NULL, '2025-08-12 18:13:42', 330.00, 60.00, 17.00, 0.00, 407.00, 'pending', '2025-08-12 12:13:42', '2025-08-13 03:27:55'),
('ORD-20250812-94002D', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', 'Cash on Delivery', NULL, NULL, '2025-08-12 18:07:53', 1102.00, 60.00, 55.00, 110.00, 1107.00, 'pending', '2025-08-12 12:07:53', '2025-08-13 03:27:55'),
('ORD-20250812-EBB5A0', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', 'Cash on Delivery', NULL, NULL, '2025-08-12 18:47:10', 876.00, 60.00, 44.00, 0.00, 980.00, 'pending', '2025-08-12 12:47:10', '2025-08-13 03:27:55'),
('ORD-20250813-8P3JHB', 'succ@gmail.com', 'successfully', '01356789023', 'kushtia', 'Cash on Delivery', '', 'CUST-1755057274012-PL82', '2025-08-13 09:54:34', 375.00, 60.00, 19.00, 0.00, 454.00, 'pending', '2025-08-13 03:54:34', '2025-08-13 03:54:34'),
('ORD-20250813-AN11LE', 'abid@gmail.com', 'abid', '01727590390', 'Daffodil International University | DIU', 'Nagad', 'best.', 'CUST-1755057871400-JDWC', '2025-08-13 10:04:31', 230.00, 60.00, 12.00, 0.00, 302.00, 'delivered', '2025-08-13 04:04:31', '2025-08-13 04:05:31'),
('ORD-20250814-8U3LSQ', 'mkk@gmail.com', 'mkk', '01565748392', 'maherpur', 'bKash', 'hmmm...', 'CUST-1755138019541-PFEC', '2025-08-14 08:20:19', 1029.00, 60.00, 51.00, 0.00, 1140.00, 'delivered', '2025-08-14 02:20:19', '2025-08-14 02:21:54'),
('ORD-INFO-1', 'abid@gmail.com', 'abid shahoriar esti', '01727590390', 'Daffodil International University | DIU', 'bKash', '', '', '2025-08-12 18:20:21', 0.00, 60.00, 0.00, 0.00, 60.00, 'pending', '2025-08-12 12:20:21', '2025-08-13 03:27:55'),
('ORD-INFO-2', 'abid@gmail.com', 'abid shahoria', '01727590390', 'Daffodil International University | DIU', 'Nagad', '', '', '2025-08-12 18:21:37', 0.00, 60.00, 0.00, 0.00, 60.00, 'pending', '2025-08-12 12:21:37', '2025-08-13 03:27:55'),
('ORD-INFO-3', 'abid@gmail.com', 'abid shahoriar esti', '01727590390', 'Daffodil International University | DIU', 'bKash', '', '', '2025-08-12 18:23:23', 0.00, 60.00, 0.00, 0.00, 60.00, 'pending', '2025-08-12 12:23:23', '2025-08-13 03:27:55'),
('ORD-INFO-4', 'un@gmail.com', 'unexpected', '01727590390', 'Daffodil International University | DIU', 'Cash on Delivery', '', 'CUST-1755002689645-6428', '2025-08-12 18:44:49', 0.00, 60.00, 0.00, 0.00, 60.00, 'pending', '2025-08-12 12:44:49', '2025-08-13 03:27:55'),
('ORD-INFO-5', 'luck@gmail.com', 'luck', '0139336701', 'mirpur', 'Rocket', '', 'CUST-1755002830659-DJ83', '2025-08-12 18:47:10', 0.00, 60.00, 0.00, 0.00, 60.00, 'pending', '2025-08-12 12:47:10', '2025-08-13 03:27:55'),
('ORD-INFO-6', 'done@gmail.com', 'done', '01721002976', 'dhanmondi', 'Cash on Delivery', '', 'CUST-1755003092505-IT1N', '2025-08-12 18:51:32', 0.00, 60.00, 0.00, 0.00, 60.00, 'pending', '2025-08-12 12:51:32', '2025-08-13 03:27:55'),
('ORD-INFO-7', 'shahoriar@gmail.com', 'shahoriar', '01721654902', 'gulshan', 'Rocket', 'nothing', 'CUST-1755012236603-H13P', '2025-08-12 21:23:56', 0.00, 60.00, 0.00, 0.00, 60.00, 'pending', '2025-08-12 15:23:56', '2025-08-13 03:27:55'),
('ORD-INFO-8', 'ase@gmail.com', 'ase', '01727590390', 'Daffodil International University | DIU', 'Cash on Delivery', '', 'CUST-1755016803588-DXHY', '2025-08-12 22:40:03', 0.00, 60.00, 0.00, 0.00, 60.00, 'delivered', '2025-08-12 16:40:03', '2025-08-13 03:46:19');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `description`, `price`, `category`, `image`, `available`, `created_at`, `updated_at`) VALUES
(1, 'Spicy Penne Pasta', 'Life can be dull sometimes, doesn’t have to be. Turn your day around with my spicy.', 499.00, 'pasta', 'https://s.lightorangebean.com/media/20240914160809/Spicy-Penne-Pasta_-done.png', 1, '2025-08-05 02:50:01', '2025-08-05 02:58:33'),
(2, 'Spicy Chicken Biryani', 'Chicken Biryani or Murgh Biryani, is a classic Indian dish that has captured', 350.00, 'rice', 'https://recipe30.com/wp-content/uploads/2023/03/chicken-Biryani.jpg', 1, '2025-08-05 02:53:42', '2025-08-05 02:53:42'),
(3, 'Mutton Biryani', 'Mutton Biryani combines tender goat meat with spiced basmati rice.', 450.00, 'rice', 'https://delishglobe.com/wp-content/uploads/2024/10/Mutton-Biryani.png', 1, '2025-08-05 02:54:30', '2025-08-05 02:54:30'),
(4, 'Classic Cheese Pizza', 'This classic cheese pizza recipe makes a chewy crust,', 299.00, 'pizza', 'https://hips.hearstapps.com/hmg-prod/images/classic-cheese-pizza-recipe-2-64429a0cb408b.jpg?crop=0.8888888888888888xw:1xh;center,top&resize=1200:*', 1, '2025-08-05 02:55:14', '2025-08-05 02:55:14'),
(5, 'Pepperoni Vodka Pizza', 'Pepperoni pizza is elevated with vodka sauce and chili crisps on the dough for extr.', 301.00, 'pizza', 'https://mojo.generalmills.com/api/public/content/iD9XDP4qRGCvhuXE9QVkxg_gmi_hi_res_jpeg.jpeg?v=ce3e36a9&t=eae6004af7d84bc5a9fa522ac84b14a8', 1, '2025-08-05 02:56:02', '2025-08-05 02:58:52'),
(6, 'Panta bhat', 'tradiotional food in bangladesh.test is very good.everyone at list one time try it.', 125.00, 'bangladesh', 'https://upload.wikimedia.org/wikipedia/commons/e/e6/Panta_Ilish.jpg', 1, '2025-08-05 03:01:09', '2025-08-12 02:47:16'),
(7, 'Beef Burger', 'There\'s nothing like sinking your teeth into a juicy, tender beef burger that\'s been grilled', 125.00, 'burger', 'https://staticcookist.akamaized.net/wp-content/uploads/sites/22/2021/09/beef-burger.jpg?im=AspectCrop=(16,9);', 1, '2025-08-05 06:34:28', '2025-08-05 06:34:28'),
(8, 'Cold Drinks', 'Cold Drinks for better experiench.good for health and better experiench.', 80.00, 'drinks', 'https://static.vecteezy.com/system/resources/thumbnails/040/174/391/small/ai-generated-pictures-of-delicious-and-beautiful-drinks-photo.jpg', 1, '2025-08-12 02:49:18', '2025-08-12 02:49:18'),
(9, 'The Easiest Pizza', 'The Easiest Pizza is a good for test and better experiench.one time try it', 349.00, 'pizza', 'https://www.kingarthurbaking.com/sites/default/files/styles/featured_image/public/2022-03/Easiest-Pizza_22-2_11.jpg?itok=MD7gO9Kp', 1, '2025-08-12 12:49:36', '2025-08-12 12:49:36'),
(10, 'Creamy Fruity', 'Creamy Fruity Short Dissert Recipe by Fatima Rais - Cookpad.best Creamy Fruity', 150.00, 'dessert', 'https://img-global.cpcdn.com/recipes/051924c212fd8969/680x781cq80/creamy-fruity-short-dissert-recipe-main-photo.jpg', 1, '2025-08-13 03:58:54', '2025-08-13 03:59:27'),
(11, 'Pinata Cake', 'Rainbow Sprinkle Pinata Cake.best and good for test.atlist one time you try it.', 400.00, 'dessert', 'https://recipesblob.oetker.co.uk/assets/46b664a502ce4ebdb241e6667ce789b7/1272x764/pinata-rainbow-cake.webp', 1, '2025-08-13 04:07:59', '2025-08-13 04:07:59');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` varchar(20) NOT NULL,
  `customer_email` varchar(100) DEFAULT 'guest@example.com',
  `customer_name` varchar(100) DEFAULT 'Guest Customer',
  `customer_phone` varchar(20) DEFAULT '+880 1XXX-XXXXXX',
  `customer_address` text DEFAULT 'Dhaka, Bangladesh',
  `order_date` datetime DEFAULT current_timestamp(),
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(10,2) DEFAULT 60.00,
  `tax` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','preparing','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_email`, `customer_name`, `customer_phone`, `customer_address`, `order_date`, `subtotal`, `delivery_fee`, `tax`, `discount`, `total_amount`, `status`, `created_at`) VALUES
('ORD-20250804-D92C22', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-05 00:19:57', 2600.00, 60.00, 130.00, 0.00, 2790.00, 'confirmed', '2025-08-04 18:19:57'),
('ORD-20250804-EB2F9A', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-04 23:08:14', 2000.00, 60.00, 100.00, 200.00, 1960.00, 'delivered', '2025-08-04 17:08:14'),
('ORD-20250805-78FE29', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-05 12:34:47', 125.00, 60.00, 6.00, 0.00, 191.00, 'delivered', '2025-08-05 06:34:47'),
('ORD-20250805-937F72', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-05 09:01:29', 125.00, 60.00, 6.00, 0.00, 191.00, 'confirmed', '2025-08-05 03:01:29'),
('ORD-20250812-20912E', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-12 18:44:50', 1852.00, 60.00, 93.00, 370.00, 1635.00, 'pending', '2025-08-12 12:44:50'),
('ORD-20250812-3B8FC0', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-12 22:40:03', 250.00, 60.00, 13.00, 0.00, 323.00, 'pending', '2025-08-12 16:40:03'),
('ORD-20250812-62FC15', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-12 18:13:42', 330.00, 60.00, 17.00, 0.00, 407.00, 'pending', '2025-08-12 12:13:42'),
('ORD-20250812-94002D', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-12 18:07:53', 1102.00, 60.00, 55.00, 110.00, 1107.00, 'pending', '2025-08-12 12:07:53'),
('ORD-20250812-EBB5A0', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-12 18:47:10', 876.00, 60.00, 44.00, 0.00, 980.00, 'pending', '2025-08-12 12:47:10');

-- --------------------------------------------------------

--
-- Table structure for table `orders_backup`
--

CREATE TABLE `orders_backup` (
  `order_id` varchar(20) NOT NULL,
  `customer_email` varchar(100) DEFAULT 'guest@example.com',
  `customer_name` varchar(100) DEFAULT 'Guest Customer',
  `customer_phone` varchar(20) DEFAULT '+880 1XXX-XXXXXX',
  `customer_address` text DEFAULT 'Dhaka, Bangladesh',
  `order_date` datetime DEFAULT current_timestamp(),
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(10,2) DEFAULT 60.00,
  `tax` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','preparing','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders_backup`
--

INSERT INTO `orders_backup` (`order_id`, `customer_email`, `customer_name`, `customer_phone`, `customer_address`, `order_date`, `subtotal`, `delivery_fee`, `tax`, `discount`, `total_amount`, `status`, `created_at`) VALUES
('ORD-20250804-D92C22', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-05 00:19:57', 2600.00, 60.00, 130.00, 0.00, 2790.00, 'confirmed', '2025-08-04 18:19:57'),
('ORD-20250804-EB2F9A', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-04 23:08:14', 2000.00, 60.00, 100.00, 200.00, 1960.00, 'delivered', '2025-08-04 17:08:14'),
('ORD-20250805-78FE29', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-05 12:34:47', 125.00, 60.00, 6.00, 0.00, 191.00, 'delivered', '2025-08-05 06:34:47'),
('ORD-20250805-937F72', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-05 09:01:29', 125.00, 60.00, 6.00, 0.00, 191.00, 'confirmed', '2025-08-05 03:01:29'),
('ORD-20250812-20912E', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-12 18:44:50', 1852.00, 60.00, 93.00, 370.00, 1635.00, 'pending', '2025-08-12 12:44:50'),
('ORD-20250812-3B8FC0', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-12 22:40:03', 250.00, 60.00, 13.00, 0.00, 323.00, 'pending', '2025-08-12 16:40:03'),
('ORD-20250812-62FC15', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-12 18:13:42', 330.00, 60.00, 17.00, 0.00, 407.00, 'pending', '2025-08-12 12:13:42'),
('ORD-20250812-94002D', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-12 18:07:53', 1102.00, 60.00, 55.00, 110.00, 1107.00, 'pending', '2025-08-12 12:07:53'),
('ORD-20250812-EBB5A0', 'guest@example.com', 'Guest Customer', '+880 1XXX-XXXXXX', 'Dhaka, Bangladesh', '2025-08-12 18:47:10', 876.00, 60.00, 44.00, 0.00, 980.00, 'pending', '2025-08-12 12:47:10');

-- --------------------------------------------------------

--
-- Table structure for table `order_info`
--

CREATE TABLE `order_info` (
  `id` int(11) NOT NULL,
  `customer_id` varchar(50) DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `special_instructions` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_info`
--

INSERT INTO `order_info` (`id`, `customer_id`, `customer_name`, `customer_email`, `customer_phone`, `customer_address`, `payment_method`, `special_instructions`, `created_at`) VALUES
(1, 'CUST-1755056867051-RFAW', 'successfully', 'succ@gmail.com', '01863467234', 'diu', 'bKash', 'need first.', '2025-08-13 03:47:47'),
(2, 'CUST-1755056880731-WPUJ', 'successfully', 'succ@gmail.com', '01863467234', 'diu', 'Cash on Delivery', 'need first.', '2025-08-13 03:48:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_info_backup`
--

CREATE TABLE `order_info_backup` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `special_instructions` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `customer_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_info_backup`
--

INSERT INTO `order_info_backup` (`id`, `customer_name`, `customer_email`, `customer_phone`, `customer_address`, `payment_method`, `special_instructions`, `created_at`, `customer_id`) VALUES
(1, 'abid shahoriar esti', 'abid@gmail.com', '01727590390', 'Daffodil International University | DIU', 'bKash', '', '2025-08-12 12:20:21', ''),
(2, 'abid shahoria', 'abid@gmail.com', '01727590390', 'Daffodil International University | DIU', 'Nagad', '', '2025-08-12 12:21:37', ''),
(3, 'abid shahoriar esti', 'abid@gmail.com', '01727590390', 'Daffodil International University | DIU', 'bKash', '', '2025-08-12 12:23:23', ''),
(4, 'unexpected', 'un@gmail.com', '01727590390', 'Daffodil International University | DIU', 'Cash on Delivery', '', '2025-08-12 12:44:49', 'CUST-1755002689645-6428'),
(5, 'luck', 'luck@gmail.com', '0139336701', 'mirpur', 'Rocket', '', '2025-08-12 12:47:10', 'CUST-1755002830659-DJ83'),
(6, 'done', 'done@gmail.com', '01721002976', 'dhanmondi', 'Cash on Delivery', '', '2025-08-12 12:51:32', 'CUST-1755003092505-IT1N'),
(7, 'shahoriar', 'shahoriar@gmail.com', '01721654902', 'gulshan', 'Rocket', 'nothing', '2025-08-12 15:23:56', 'CUST-1755012236603-H13P'),
(8, 'ase', 'ase@gmail.com', '01727590390', 'Daffodil International University | DIU', 'Cash on Delivery', '', '2025-08-12 16:40:03', 'CUST-1755016803588-DXHY');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` varchar(20) DEFAULT NULL,
  `menu_name` varchar(255) NOT NULL,
  `menu_image` varchar(500) DEFAULT NULL,
  `menu_description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `item_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `menu_name`, `menu_image`, `menu_description`, `price`, `quantity`, `item_total`) VALUES
(3, 'ORD-20250804-EB2F9A', 'Alfredo Pasta', '', '', 420.00, 3, 1260.00),
(4, 'ORD-20250804-EB2F9A', 'Spaghetti Bolognese', '', '', 380.00, 1, 380.00),
(5, 'ORD-20250804-EB2F9A', 'Chocolate Cake', '', '', 180.00, 2, 360.00),
(9, 'ORD-20250804-D92C22', 'Chicken Biryani', '', '', 350.00, 1, 350.00),
(10, 'ORD-20250804-D92C22', 'Beef Bhuna', '', '', 450.00, 5, 2250.00),
(15, 'ORD-20250805-937F72', 'Panta bhat', '', '', 125.00, 1, 125.00),
(18, 'ORD-20250805-78FE29', 'Beef Burger', '', '', 125.00, 1, 125.00),
(25, 'ORD-20250812-94002D', 'Cold Drinks', '', '', 80.00, 1, 80.00),
(26, 'ORD-20250812-94002D', 'Panta bhat', '', '', 125.00, 1, 125.00),
(27, 'ORD-20250812-94002D', 'Classic Cheese Pizza', '', '', 299.00, 3, 897.00),
(28, 'ORD-20250812-62FC15', 'Beef Burger', '', '', 125.00, 1, 125.00),
(29, 'ORD-20250812-62FC15', 'Panta bhat', '', '', 125.00, 1, 125.00),
(30, 'ORD-20250812-62FC15', 'Cold Drinks', '', '', 80.00, 1, 80.00),
(31, 'ORD-20250812-20912E', 'Pepperoni Vodka Pizza', '', '', 301.00, 2, 602.00),
(32, 'ORD-20250812-20912E', 'Mutton Biryani', '', '', 450.00, 2, 900.00),
(33, 'ORD-20250812-20912E', 'Spicy Chicken Biryani', '', '', 350.00, 1, 350.00),
(34, 'ORD-20250812-EBB5A0', 'Panta bhat', '', '', 125.00, 1, 125.00),
(35, 'ORD-20250812-EBB5A0', 'Pepperoni Vodka Pizza', '', '', 301.00, 1, 301.00),
(36, 'ORD-20250812-EBB5A0', 'Mutton Biryani', '', '', 450.00, 1, 450.00),
(40, 'ORD-20250812-3B8FC0', 'Beef Burger', '', '', 125.00, 1, 125.00),
(41, 'ORD-20250812-3B8FC0', 'Panta bhat', '', '', 125.00, 1, 125.00),
(44, 'ORD-20250813-8P3JHB', 'Panta bhat', '', 'Delicious Bangladeshi cuisine', 125.00, 3, 375.00),
(45, 'ORD-20250813-AN11LE', 'Creamy Fruity', 'https://img-global.cpcdn.com/recipes/051924c212fd8969/680x781cq80/creamy-fruity-short-dissert-recipe-main-photo.jpg', 'Creamy Fruity Short Dissert Recipe by Fatima Rais - Cookpad.best Creamy Fruity', 150.00, 1, 150.00),
(46, 'ORD-20250813-AN11LE', 'Cold Drinks', 'https://static.vecteezy.com/system/resources/thumbnails/040/174/391/small/ai-generated-pictures-of-delicious-and-beautiful-drinks-photo.jpg', 'Cold Drinks for better experiench.good for health and better experiench.', 80.00, 1, 80.00),
(47, 'ORD-20250814-8U3LSQ', 'Cold Drinks', 'https://static.vecteezy.com/system/resources/thumbnails/040/174/391/small/ai-generated-pictures-of-delicious-and-beautiful-drinks-photo.jpg', 'Cold Drinks for better experiench.good for health and better experiench.', 80.00, 1, 80.00),
(48, 'ORD-20250814-8U3LSQ', 'The Easiest Pizza', 'https://www.kingarthurbaking.com/sites/default/files/styles/featured_image/public/2022-03/Easiest-Pizza_22-2_11.jpg?itok=MD7gO9Kp', 'The Easiest Pizza is a good for test and better experiench.one time try it', 349.00, 1, 349.00),
(49, 'ORD-20250814-8U3LSQ', 'Pepperoni Vodka Pizza', 'https://mojo.generalmills.com/api/public/content/iD9XDP4qRGCvhuXE9QVkxg_gmi_hi_res_jpeg.jpeg?v=ce3e36a9&t=eae6004af7d84bc5a9fa522ac84b14a8', 'Pepperoni pizza is elevated with vodka sauce and chili crisps on the dough for extr.', 301.00, 1, 301.00),
(50, 'ORD-20250814-8U3LSQ', 'Classic Cheese Pizza', 'https://hips.hearstapps.com/hmg-prod/images/classic-cheese-pizza-recipe-2-64429a0cb408b.jpg?crop=0.8888888888888888xw:1xh;center,top&resize=1200:*', 'This classic cheese pizza recipe makes a chewy crust,', 299.00, 1, 299.00);

-- --------------------------------------------------------

--
-- Table structure for table `pin_verifications`
--

CREATE TABLE `pin_verifications` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pin_code` varchar(6) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` timestamp NOT NULL DEFAULT (current_timestamp() + interval 10 minute),
  `is_used` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `user_type` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `address`, `user_type`, `created_at`) VALUES
(1, 'Admin', 'foodmood@gmail.com', '111111', NULL, NULL, 'admin', '2025-08-05 06:39:00'),
(2, 'Ahmed Hassan', 'ahmed@example.com', 'password123', NULL, NULL, 'user', '2025-08-05 06:42:09'),
(3, 'Fatema Khan', 'fatema@example.com', 'password123', NULL, NULL, 'user', '2025-08-05 06:42:09'),
(4, 'Rahul Das', 'rahul@example.com', 'password123', NULL, NULL, 'user', '2025-08-05 06:42:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `all_orders`
--
ALTER TABLE `all_orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `idx_customer_email` (`customer_email`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_order_date` (`order_date`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `orders_backup`
--
ALTER TABLE `orders_backup`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_info`
--
ALTER TABLE `order_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_info_backup`
--
ALTER TABLE `order_info_backup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `order_items_ibfk_1` (`order_id`);

--
-- Indexes for table `pin_verifications`
--
ALTER TABLE `pin_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_pin` (`pin_code`),
  ADD KEY `idx_expires` (`expires_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_info`
--
ALTER TABLE `order_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_info_backup`
--
ALTER TABLE `order_info_backup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `pin_verifications`
--
ALTER TABLE `pin_verifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `all_orders` (`order_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
