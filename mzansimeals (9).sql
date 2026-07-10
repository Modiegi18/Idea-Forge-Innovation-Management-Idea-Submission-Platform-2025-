-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 21, 2025 at 08:29 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mzansimeals`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_activity_log`
--

DROP TABLE IF EXISTS `admin_activity_log`;
CREATE TABLE IF NOT EXISTS `admin_activity_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `action` varchar(100) NOT NULL,
  `target_type` varchar(50) DEFAULT NULL,
  `target_id` int DEFAULT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `admin_id` (`admin_id`),
  KEY `created_at` (`created_at`),
  KEY `action` (`action`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_sessions`
--

DROP TABLE IF EXISTS `admin_sessions`;
CREATE TABLE IF NOT EXISTS `admin_sessions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `session_token` varchar(128) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `session_token` (`session_token`),
  KEY `admin_id` (`admin_id`),
  KEY `expires_at` (`expires_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `food_item_id` int NOT NULL,
  `quantity` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_item` (`user_id`,`food_item_id`),
  KEY `food_item_id` (`food_item_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `food_item_id`, `quantity`, `created_at`) VALUES
(6, 21, 1, 1, '2025-06-10 13:52:32'),
(10, 2, 9, 1, '2025-06-20 11:38:50');

-- --------------------------------------------------------

--
-- Table structure for table `food_items`
--

DROP TABLE IF EXISTS `food_items`;
CREATE TABLE IF NOT EXISTS `food_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `shop_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL,
  `category` varchar(50) NOT NULL,
  `image` varchar(255) DEFAULT 'placeholder.jpg',
  `delivery_option` enum('deliver','pickup','call') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `view_count` int DEFAULT '0',
  `order_count` int DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_food_items_shop_id` (`shop_id`)
) ENGINE=MyISAM AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `food_items`
--

INSERT INTO `food_items` (`id`, `shop_id`, `name`, `description`, `price`, `quantity`, `category`, `image`, `delivery_option`, `created_at`, `view_count`, `order_count`, `updated_at`) VALUES
(1, 2, 'Braai Platter Special', 'Delicious mix of boerewors, chicken, and beef with chakalaka', 175.00, 19, 'Full Meal', '682bb5e2b0c59.jpg', 'deliver', '2025-05-06 15:19:24', 0, 0, '2025-06-11 14:34:53'),
(2, 3, 'Durban Beef Bunny Chow', 'Spicy curry in a hollowed-out loaf of bread', 60.00, 14, 'Full Meal', '682ba97f4e74e.jpeg', 'deliver', '2025-05-06 15:19:24', 0, 0, '2025-06-11 14:34:53'),
(3, 4, 'Pap & Wors with Chakalaka', 'Traditional maize porridge with boerewors and spicy vegetable relish', 45.00, 24, 'Full Meal', '68265f34eea35.jpeg', 'pickup', '2025-05-06 15:19:24', 0, 0, '2025-06-20 11:27:34'),
(4, 5, 'Traditional Bobotie with Yellow Rice', 'Spiced minced meat baked with an egg-based topping', 65.00, 10, 'Full Meal', '682ba916a2785.png', 'deliver', '2025-05-06 15:19:24', 0, 0, '2025-06-11 14:34:53'),
(5, 2, 'Koeksisters', 'Sweet, sticky twisted doughnuts', 25.00, 30, 'Desserts', 'koeksisters.jpg', 'pickup', '2025-05-06 15:19:24', 0, 0, '2025-05-30 19:44:21'),
(6, 5, 'Malva Pudding', 'Sweet pudding of Cape Dutch origin', 30.00, 20, 'Desserts', '682ba905d5274.jpg', 'deliver', '2025-05-06 15:19:24', 0, 0, '2025-06-11 14:34:53'),
(7, 3, 'Chakalaka with Pap', 'Spicy vegetable relish with maize meal porridge', 35.00, 14, 'Starches', '682ba99a4bddc.jpeg', 'call', '2025-05-06 15:19:24', 0, 0, '2025-06-11 14:34:53'),
(8, 4, 'Samp and Beans', 'Slow-cooked crushed maize and beans', 40.00, 12, 'Starches', '6826600bc3b15.jpg', 'pickup', '2025-05-06 15:19:24', 0, 0, '2025-06-11 14:34:53'),
(9, 1, 'Chicken Curry', 'Spicy chicken curry with potatoes', 55.00, 8, 'Full Meal', '68264c34ef602.jpg', 'deliver', '2025-05-06 15:19:24', 0, 0, '2025-06-11 14:34:53'),
(10, 1, 'Homemade Amagwinya (Fat Cakes)', 'Deep-fried dough bread', 20.00, 40, 'Starches', '68264c5031e36.jpg', 'pickup', '2025-05-06 15:19:24', 0, 0, '2025-06-11 14:34:53'),
(11, 1, 'Soft Porridge', 'Soft porridge is a smooth, creamy, and easily digestible dish made by boiling grains in water or milk until tender. It has a mild flavor and a thick but pourable consistency, often enjoyed warm with sweet or savory toppings such as honey, sugar or butter. It\\\\\\\'s a comforting, nutritious meal commonly eaten for breakfast or as a light dish for those with digestive sensitivities. (Served in a 500ml Container )', 20.00, 17, 'Starches', '682bad9d45681.jpg', 'deliver', '2025-05-11 15:37:43', 0, 0, '2025-06-20 11:27:34'),
(12, 1, 'Chicken Feet with Pap & Side dish', 'South African cuisine, chicken feet—often called maotwana. They are typically boiled, stewed, or deep-fried, absorbing rich flavors from spices and sauces. \\r\\nServed in 500ml bowl container', 35.00, 40, 'Full Meal', '682bafd9887f7.jpg', 'deliver', '2025-05-19 22:25:29', 0, 0, '2025-05-30 19:44:21'),
(13, 3, 'Sheep head or Skopo or Smiley', 'Traditionally, Skopo is boiled with minimal seasoning like salt, allowing diners to add their own spices afterward.', 85.00, 10, 'Full Meal', '685606022891a.jpg', 'call', '2025-06-21 01:08:18', 0, 0, '2025-06-21 01:08:18'),
(14, 3, 'Cow feet with Pap and Spinach', 'Cow feet (Amathambo enkomo) with pap (umngqusho) and spinach (ispanatshi) is a traditional South African dish.  Tender, slow-cooked cow feet are served with creamy maize meal porridge (pap) and flavorful cooked spinach.', 50.00, 5, 'Full Meal', '685608ce9dba4.jpeg', 'call', '2025-06-21 01:20:14', 0, 0, '2025-06-21 01:20:14'),
(15, 7, 'Braaied Snoek', 'A braaied snoek is a South African culinary gem essentially a whole snoek fish grilled over open coals, often basted with a sweet and tangy glaze like apricot jam, butter, garlic, and lemon juice. The result? Smoky, flaky, and deeply flavourful fish that’s perfect for sharing at a weekend braai.', 110.00, 20, 'Full Meal', '6856ff861f555.jpeg', 'deliver', '2025-06-21 18:52:54', 0, 0, '2025-06-21 18:52:54'),
(16, 7, 'Crayfish', 'It’s grilled right on the beach over open fires, often served with just a touch of lemon and garlic butter to let the natural sweetness shine through.', 250.00, 35, 'Full Meal', '68570049d6898.jpg', 'deliver', '2025-06-21 18:56:09', 0, 0, '2025-06-21 18:56:09'),
(17, 7, 'Mussels', 'A delicious-looking serving of mussels on toast, likely part of a seaside or braai-style spread. Each plate holds a thick slice of bread generously topped with cooked mussels, garnished with herbs possibly parsley and what looks like a garlic butter sauce. The green bottle of Appletiser hints at a laid-back, summery South African vibe.', 154.00, 60, 'Full Meal', '685701038e1f1.jpg', 'deliver', '2025-06-21 18:59:15', 0, 0, '2025-06-21 18:59:15'),
(18, 7, 'Kingklip', 'A South African favourite known for its tender, white flesh and mild flavour.', 95.00, 40, 'Full Meal', '685709e6c6fe3.jpg', 'deliver', '2025-06-21 19:37:10', 0, 0, '2025-06-21 19:37:10'),
(19, 7, 'Pickle Fish', 'That’s a vibrant dish of pickled fish, a beloved South African tradition often enjoyed over Easter or on special coastal occasions. In the image, the fish is marinated in a fragrant turmeric-yellow curry sauce, layered with soft sliced onions, bay leaves, sprigs of thyme, and what looks like mustard seeds and peppercorns all nestled in a white ceramic dish.', 45.00, 15, 'Full Meal', '68570a7412acf.jpeg', 'deliver', '2025-06-21 19:39:32', 0, 0, '2025-06-21 19:39:32'),
(28, 9, 'Traditional Beer or Umqombothi', 'Often brewed from maize, sorghum, or millet, traditional South African beer—like umqombothi—is a thick, fermented beverage with a slightly sour taste and low alcohol content. It\'s more than a drink—it\'s a ceremonial symbol of unity, heritage, and community gatherings.', 50.00, 30, 'Starches', '685715c6061d9.jpg', 'call', '2025-06-21 20:27:50', 0, 0, '2025-06-21 20:27:50'),
(25, 8, 'PepperMint Tart', 'A legendary South African dessert Peppermint Crisp Tart. It tastes like joy and nostalgia had a baby.', 45.00, 20, 'Desserts', '68570fd80ab20.jpeg', 'pickup', '2025-06-21 20:02:32', 0, 0, '2025-06-21 20:02:32'),
(26, 8, 'Milk tart', 'Milk tart, or melktert, is a creamy custard tart with Dutch roots. It features a sweet pastry crust, often infused with vanilla and topped with a dusting of cinnamon. It’s typically served chilled and has a delicate, comforting flavour—like a hug from your ouma in dessert form.', 35.00, 20, 'Desserts', '68571034b3758.jpeg', 'pickup', '2025-06-21 20:04:04', 0, 0, '2025-06-21 20:04:04'),
(27, 9, 'Ginger Beer or Gemere', 'A naturally fermented, non-alcoholic or mildly alcoholic drink, ginger beer is made using fresh ginger root, sugar, and water, sometimes enhanced with lemon or spices. It\'s fizzy, refreshing, and carries a warming zing that blends nostalgia with timeless flavour.', 20.00, 50, 'Starches', '6857156d81c81.jpeg', 'call', '2025-06-21 20:26:21', 0, 0, '2025-06-21 20:26:21'),
(29, 9, 'Braaied Corn', 'Braaied corn, or mielies on the braai, is a beloved side dish where fresh corn cobs are grilled over hot coals until they’re beautifully charred and smoky. Once off the fire, they’re typically slathered in butter and seasoned with salt, pepper, or even a sprinkle of chilli flakes or lemon juice for extra zing', 10.00, 32, 'Starches', '6857161a3be26.jpeg', 'pickup', '2025-06-21 20:29:14', 0, 0, '2025-06-21 20:29:14');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `buyer_id` int NOT NULL,
  `seller_id` int NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','delivered','canceled') DEFAULT 'pending',
  `order_notes` text,
  `delivery_address` text,
  `delivery_phone` varchar(20) DEFAULT NULL,
  `estimated_delivery` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `buyer_id` (`buyer_id`),
  KEY `seller_id` (`seller_id`),
  KEY `idx_orders_status` (`status`),
  KEY `idx_orders_created_at` (`created_at`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `buyer_id`, `seller_id`, `total_amount`, `status`, `order_notes`, `delivery_address`, `delivery_phone`, `estimated_delivery`, `created_at`, `updated_at`) VALUES
(1, 6, 2, 75.00, 'confirmed', NULL, NULL, NULL, NULL, '2025-05-06 15:19:24', '2025-05-30 19:44:21'),
(2, 6, 3, 60.00, 'delivered', NULL, NULL, NULL, NULL, '2025-05-06 15:19:24', '2025-05-30 19:44:21'),
(3, 7, 1, 75.00, 'pending', NULL, NULL, NULL, NULL, '2025-05-06 15:19:24', '2025-05-30 19:44:21'),
(4, 7, 4, 45.00, 'confirmed', NULL, NULL, NULL, NULL, '2025-05-06 15:19:24', '2025-05-30 19:44:21'),
(5, 13, 3, 60.00, 'pending', NULL, NULL, NULL, NULL, '2025-05-11 01:31:17', '2025-05-30 19:44:21'),
(6, 14, 1, 20.00, 'pending', NULL, NULL, NULL, NULL, '2025-05-12 17:25:13', '2025-05-30 19:44:21'),
(7, 14, 3, 35.00, 'pending', NULL, NULL, NULL, NULL, '2025-05-29 06:47:15', '2025-05-30 19:44:21'),
(8, 21, 2, 175.00, 'pending', NULL, NULL, NULL, NULL, '2025-06-10 13:50:05', '2025-06-10 13:50:05'),
(9, 21, 1, 20.00, 'pending', NULL, NULL, NULL, NULL, '2025-06-10 13:50:46', '2025-06-10 13:50:46'),
(10, 2, 1, 20.00, 'pending', NULL, NULL, NULL, NULL, '2025-06-20 11:09:45', '2025-06-20 11:09:45'),
(11, 2, 4, 45.00, 'pending', NULL, NULL, NULL, NULL, '2025-06-20 11:27:34', '2025-06-20 11:27:34'),
(12, 2, 1, 20.00, 'pending', NULL, NULL, NULL, NULL, '2025-06-20 11:27:34', '2025-06-20 11:27:34');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `food_item_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `food_item_id` (`food_item_id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `food_item_id`, `quantity`, `price`) VALUES
(1, 1, 1, 1, 75.00),
(2, 2, 2, 1, 60.00),
(3, 3, 9, 1, 55.00),
(4, 3, 10, 1, 20.00),
(5, 4, 3, 1, 45.00),
(6, 5, 2, 1, 60.00),
(7, 6, 11, 1, 20.00),
(8, 7, 7, 1, 35.00),
(9, 8, 1, 1, 175.00),
(10, 9, 11, 1, 20.00),
(11, 10, 11, 1, 20.00),
(12, 11, 3, 1, 45.00),
(13, 12, 11, 1, 20.00);

-- --------------------------------------------------------

--
-- Table structure for table `shops`
--

DROP TABLE IF EXISTS `shops`;
CREATE TABLE IF NOT EXISTS `shops` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `shop_name` varchar(100) NOT NULL,
  `province` varchar(50) NOT NULL,
  `location` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `shops`
--

INSERT INTO `shops` (`id`, `user_id`, `shop_name`, `province`, `location`, `description`, `created_at`) VALUES
(1, 1, 'Reabetswe\'s Kitchen', 'Gauteng', 'Soweto', 'Authentic township food made with love', '2025-05-06 15:19:24'),
(2, 2, 'Mama Nthabi\'s Kitchen', 'Western Cape', 'Khayelitsha', 'Best braai in Cape Town', '2025-05-06 15:19:24'),
(3, 3, 'Gogo\'s Spice Kitchen', 'KwaZulu-Natal', 'Umlazi', 'Durban spices with traditional touch', '2025-05-06 15:19:24'),
(4, 4, 'Themba\'s Home Kitchen', 'Gauteng', 'Alexandra', 'Home-cooked township meals', '2025-05-06 15:19:24'),
(5, 5, 'Auntie Sarah\'s Place', 'Western Cape', 'Gugulethu', 'Traditional Cape Malay cuisine', '2025-05-06 15:19:24'),
(6, 9, 'Joan Kitchen', 'Free State', 'Rocklands', 'I sell cow feet', '2025-05-06 15:24:30'),
(7, 22, 'Faiths Cape Sea Basket', 'Western Cape', 'Langebaan', 'Faiths Cape Sea Basket brings the soul of the Cape coast to your plate  offering the freshest line-caught seafood, proudly prepared with heart, heritage, and a hint of home. From ocean to township, taste the spirit of the sea.', '2025-06-21 18:46:10'),
(8, 15, 'Star', 'Gauteng', 'Centurion', 'Our focus is on quality and charm, offering both traditional flavors and modern twists that celebrate local tastes.', '2025-06-21 19:46:51'),
(9, 23, 'Kwena Kitchen', 'North West', 'Rustenburg', 'Theres something deeply special about traditional beer its not just a drink, its culture in a glass.  Whether its umqombothi crafted from maize and sorghum or a refreshing ginger beer with that perfect kick, you’re tapping into heritage, hospitality, and a whole lot of soul.', '2025-06-21 20:13:03');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE IF NOT EXISTS `system_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `setting_type` enum('string','number','boolean','json') DEFAULT 'string',
  `description` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `updated_at`) VALUES
(1, 'site_name', 'MzansiMeals', 'string', 'Name of the website', '2025-05-30 19:44:21'),
(2, 'site_description', 'Traditional Food Marketplace', 'string', 'Site description', '2025-05-30 19:44:21'),
(3, 'default_currency', 'ZAR', 'string', 'Default currency code', '2025-05-30 19:44:21'),
(4, 'commission_rate', '5.0', 'number', 'Commission percentage taken from sellers', '2025-05-30 19:44:21'),
(5, 'max_file_upload_size', '5', 'number', 'Maximum file upload size in MB', '2025-05-30 19:44:21'),
(6, 'email_notifications', 'true', 'boolean', 'Enable email notifications', '2025-05-30 19:44:21'),
(7, 'maintenance_mode', 'false', 'boolean', 'Enable maintenance mode', '2025-05-30 19:44:21'),
(8, 'registration_enabled', 'true', 'boolean', 'Allow new user registrations', '2025-05-30 19:44:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text,
  `city` varchar(50) DEFAULT NULL,
  `province` varchar(50) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('buyer','seller','admin') NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_status` (`status`),
  KEY `idx_users_type_status` (`user_type`,`status`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `address`, `city`, `province`, `postal_code`, `password`, `user_type`, `status`, `created_at`) VALUES
(1, 'Reabetswe M', 'reabetswe@gmail.com', '0711234567', '123 Main Street, Soweto', 'Johannesburg', 'Gauteng', '1809', 'passwordREA', 'seller', 'active', '2025-05-06 15:19:24'),
(19, 'Tumi Smith', 'tumismith@gmail.com', '0783869394', '67 Nelson Mandela Drive, Sandton', 'Johannesburg', 'Gauteng', '2196', '$2y$10$zR8MZTwCdeYeXKr5oCd2SOMk.gcd5eJSrMwd1zBXv/wJQce2gY/Ju', 'buyer', 'active', '2025-05-28 23:27:13'),
(2, 'Mama Nthabi', 'mama.nthabi@gmail.com', '0821234567', '45 Beach Road, Khayelitsha', 'Cape Town', 'Western Cape', '7784', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'seller', 'active', '2025-05-06 15:19:24'),
(3, 'Gogo Spice', 'gogo.spice@gmail.com', '0831234567', '78 Ocean Drive, Umlazi', 'Durban', 'KwaZulu-Natal', '4031', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'seller', 'active', '2025-05-06 15:19:24'),
(4, 'Themba Home', 'themba@gmail.com', '0841234567', '12 Park Avenue, Alexandra', 'Johannesburg', 'Gauteng', '2090', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'seller', 'active', '2025-05-06 15:19:24'),
(5, 'Auntie Sarah', 'sarah@outlook.com', '0851234567', '34 Mountain View, Gugulethu', 'Cape Town', 'Western Cape', '7750', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'seller', 'active', '2025-05-06 15:19:24'),
(6, 'John Buyer', 'john@outlook.com', '0761234567', '56 Valley Road, Sandton', 'Johannesburg', 'Gauteng', '2196', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', '2025-05-06 15:19:24'),
(7, 'Sipho Customer', 'sipho@gmail.com', '0771234567', '89 Hill Street, Soweto', 'Johannesburg', 'Gauteng', '1868', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', 'active', '2025-05-06 15:19:24'),
(16, 'Joan', 'joanmafuma@gmail.com', '0823861802', '23 Mangaung Avenue, Rocklands', 'Bloemfontein', 'Free State', '9301', '$2y$10$uJnmm.9cJlEnI1Pg6y5/sehdaKO9/WHpYV8V9hmiwxB7JA3hMn41.', 'buyer', 'active', '2025-05-14 06:29:08'),
(15, 'MS MR MAFUMA', 'naledimafuma@gmail.com', '071548654', '15 Batho Street, Batho', 'Bloemfontein', 'Free State', '9300', '$2y$10$rKlkn/3cTwdTpWyTzLeCVOMdGgPlDmp7JuTin6DzEjMUAUcW/Gj1e', 'seller', 'active', '2025-05-13 06:23:16'),
(14, 'Reabetswe Mafuma', 'Reamafuma11@gmail.com', '0824556072', '42 Heidedal Road, Heidedal', 'Bloemfontein', 'Free State', '9306', '$2y$10$hChD6W/Izd3qH8UMiHgIq.Dkw4rUr7LPiU39er.ZNSxI4almwJLXa', 'buyer', 'active', '2025-05-11 15:43:33'),
(13, 'Modiegi Mafuma', 'modiegimafuma777@gmail.com', '0783717184', '89 Kagisano Street, Kagisanong', 'Bloemfontein', 'Free State', '9323', '$2y$10$n8j5Wd4HGdfVCA3qPwFwWO555mAdDTbb2Eiw1gKGd0iBKBJA81Zye', 'buyer', 'active', '2025-05-11 01:30:53'),
(20, 'Admin User', 'admin@mzansimeals.com', '0123456789', '101 Corporate Park, Century City', 'Cape Town', 'Western Cape', '7441', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', '2025-05-30 19:09:03'),
(21, 'Ipeleng Difereo', 'ipelengdifereo@gmail.com', '0670813829', '76 Church Street, Central', 'Bloemfontein', 'Free State', '9301', '$2y$10$WBkK6TGHp/bnKLRQ70kMiOuqJ/YIYalkWWLJ5MZ3X4IdZDCdziPhe', 'buyer', 'active', '2025-06-10 13:47:21'),
(22, 'Faith Smith', 'faithsmith@gmail.com', '0679581238', '52 Van der Street, Gordons bay', 'Cape Town', 'Western Cape', '7140', '$2y$10$DSwfRxdKliCfKD54apyDkeDEwOwaNze0EuYBTYlqiD8aRWkMHMDDi', 'seller', 'active', '2025-06-21 18:30:59'),
(23, 'Bonolo Kwena', 'Bonolokwena@gmail.com', '0738468956', '94 Bayers Street, Rustenburg', 'Rustenburg', 'North West', '0300', '$2y$10$MnrciDULew3w/SwM3z2dWea0FOsKri5A4eItpq5oS1zw8Usatob8O', 'seller', 'active', '2025-06-21 20:11:03');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
