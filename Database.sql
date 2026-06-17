-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2025 at 05:07 PM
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
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(5) NOT NULL,
  `user_id` int(5) NOT NULL,
  `food_id` int(5) NOT NULL,
  `quantity` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `food_id`, `quantity`) VALUES
(63, 2, 73, 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(5) NOT NULL,
  `catname` varchar(100) NOT NULL,
  `catdescription` text NOT NULL,
  `image` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `catname`, `catdescription`, `image`) VALUES
(32, 'lunch', 'lunch', '1758535636_lunch.jpg'),
(33, 'dinner', 'dinner', '1752404403_98670e4d-4821-4f2b-b43d-5a0165468e77.jpg'),
(34, 'drinks', 'drinks', '1752404569_Feel your best with these 5 quick and easy detox….jpg'),
(35, 'starters', 'starter', '1752404791_7fb4fb61-bf02-4f02-9118-b12d4baa3b37.jpg'),
(36, 'dessert', 'dessert', '1752404897_dc58e070-7b0a-43e8-a7ca-7a80aa861f2b.jpg'),
(39, 'HappyHours', 'this include in happy hours', '1752678754_download (1).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `message`, `created_at`) VALUES
(1, 'drashti savaliya', 'editor@gmail.com', '1234567890', 'good foods quality in the fire up the grill restaurant', '2025-09-16 18:08:28'),
(2, 'drashti savaliya', 'test@gmail.com', '65778779997', 'hello', '2025-09-16 18:32:37'),
(3, 'drashti savaliya', 'editor@gmail.com', '1234567890', 'good food', '2025-09-17 06:09:12'),
(4, 'vaibhvi', 'editor@gmail.com', '1234567890', 'aek number', '2025-09-17 11:51:04'),
(5, 'aaliya', 'abc@gmail.com', '1234567890', 'mast', '2025-09-20 10:18:01');

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` int(5) NOT NULL,
  `catid` int(5) NOT NULL,
  `subcatid` int(5) NOT NULL,
  `foodname` varchar(100) NOT NULL,
  `fooddescription` text NOT NULL,
  `foodprice` int(10) NOT NULL,
  `image` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `catid`, `subcatid`, `foodname`, `fooddescription`, `foodprice`, `image`) VALUES
(11, 33, 26, 'Pasta', '', 180, '1752469125_6015920a-9d87-434d-bad5-624fef0c5a9a.jpg'),
(21, 32, 32, 'Noodles', 'chenese food', 500, '1758023707_noodles.jpg'),
(22, 32, 32, 'fried rice', 'chenese food', 300, '1758023776_rice.jpg'),
(23, 32, 32, 'manchurian', 'chenese food', 150, '1758023920_manchurian.jpg'),
(24, 32, 32, 'spring rolls', 'chenese food', 150, '1758046791_spring rolls.jpg'),
(25, 32, 33, 'Idli', 'south indian', 50, '1758047034_Idli.jpg'),
(26, 32, 33, 'dosa', 'south indian food', 250, '1758047105_dosa.jpg'),
(27, 32, 33, 'uttapam', 'south indian', 100, '1758047198_uttapam.jpg'),
(28, 32, 34, 'dal', 'indian food', 50, '1758048298_dal1.jpg'),
(29, 32, 34, 'sabzi', 'this is for indian thali', 70, '1758048519_sabzi.jpg'),
(30, 32, 34, 'roti', 'this is for indian thali', 50, '1758048597_roti.jpg'),
(31, 32, 34, 'rice', 'this is for indian thali', 100, '1758048695_rice1.jpg'),
(32, 36, 35, 'Chocolate Cake', 'most favorite dessert', 700, '1758049076_Chocolate Cake.jpg'),
(33, 36, 35, 'Red Velvet Cake', 'this is dessert', 1200, '1758049172_Red Velvet Cake.jpg'),
(34, 36, 35, 'Cheesecake', 'cake', 1500, '1758049245_Cheesecake.jpg'),
(35, 36, 35, 'Choco Lava Cake', 'one type of chocolate cake', 2000, '1758049421_Choco Lava Cake.jpg'),
(36, 36, 36, 'Vanilla Ice Cream', 'ice cream', 90, '1758049677_Vanilla Ice Cream.jpg'),
(37, 36, 36, 'Chocolate Ice Cream', 'ice cream', 150, '1758049747_Chocolate Ice Cream.jpg'),
(38, 36, 36, 'Strawberry Ice Cream', 'ice cream', 70, '1758049809_Strawberry Ice Cream.jpg'),
(39, 36, 36, 'Butterscotch Ice Cream', 'ice cream', 120, '1758049865_Butterscotch Ice Cream.jpg'),
(40, 36, 37, 'Gulab Jamun', '', 500, '1758126932_Gulab Jamun.jpg'),
(41, 36, 37, 'Rasgulla', '', 700, '1758126993_Rasgulla.jpg'),
(42, 36, 37, 'Kaju Katli', '', 1200, '1758127152_Kaju Katli.jpg'),
(43, 36, 37, 'Jalebi', '', 100, '1758127229_Jalebi.jpg'),
(44, 36, 38, 'Fruit Custard', '', 100, '1758127707_Fruit Custard.jpg'),
(45, 36, 38, 'Caramel Pudding', '', 200, '1758127789_Caramel Pudding.jpg'),
(46, 36, 38, 'Chocolate Pudding', '', 400, '1758127875_Chocolate Pudding.jpg'),
(47, 36, 38, ' Falooda', '', 200, '1758127958_falloda.jpg'),
(48, 32, 25, 'Chole Bhature', '', 150, '1758128272_Chole Bhature.jpg'),
(49, 32, 25, 'Shahi Paneer', '', 200, '1758128329_Shahi Paneer.jpg'),
(50, 32, 25, 'Dal Makhani', '', 200, '1758128390_Dal Makhani.jpg'),
(51, 32, 25, 'Aloo Paratha', '', 70, '1758128453_Aloo Paratha.jpg'),
(52, 34, 39, 'Tea', '', 100, '1758128644_Tea.jpg'),
(53, 34, 39, 'Coffee', '', 400, '1758128702_Coffee.jpg'),
(54, 34, 39, 'Green Tea', '', 200, '1758128746_Green Tea.jpg'),
(55, 34, 39, 'Hot Chocolate', '', 500, '1758128794_Hot Chocolate.jpg'),
(56, 34, 40, 'Mojito', '', 250, '1758129029_Mojito.jpg'),
(58, 34, 40, 'pepsi', '', 70, '1758129215_pepsi.jpg'),
(59, 34, 40, 'Lemon Soda', 'soda', 100, '1758356281_Lemon Soda.jpg'),
(60, 35, 42, 'Tomato Soup', '', 20, '1758706809_Tomato Soup.jpg'),
(61, 35, 42, 'Sweet Corn Soup', '', 50, '1758706851_Sweet Corn Soup.jpg'),
(62, 35, 42, 'Manchow Soup', '', 70, '1758706896_Manchow Soup.jpg'),
(63, 35, 43, 'Green Salad', '', 50, '1758707001_Green Salad.jpg'),
(64, 35, 43, 'Caesar Salad', '', 100, '1758707044_Caesar Salad.jpg'),
(65, 35, 43, 'Russian Salad', '', 200, '1758707092_Russian Salad.jpg'),
(66, 33, 26, 'Paneer Butter Masala', '', 500, '1758707344_Paneer Butter Masala.jpg'),
(67, 33, 26, 'Dal Tadka', '', 200, '1758707393_Dal Tadka.jpg'),
(68, 33, 26, 'Stuffed Paratha', '', 300, '1758707487_Stuffed Paratha.jpg'),
(69, 33, 44, 'Veg Hakka Noodles', '', 400, '1758707605_Veg Hakka Noodles.jpg'),
(70, 33, 44, 'Fried Rice', '', 100, '1758707666_Fried Rice.jpg'),
(71, 39, 45, 'Beer Pitcher', '', 500, '1758707837_Beer Pitcher.jpg'),
(72, 39, 45, 'Vodka Cocktails', '', 700, '1758707922_Vodka Cocktails.jpg'),
(73, 39, 45, 'Margarita', '', 300, '1758707975_Margarita.jpg'),
(74, 39, 45, 'Virgin Mojito', '', 400, '1758708125_Virgin Mojito.jpg'),
(75, 39, 46, 'Iced Tea', '', 500, '1758708174_Iced Tea.jpg'),
(76, 39, 46, 'Fruit Punch', '', 600, '1758708220_Fruit Punch.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `front_user`
--

CREATE TABLE `front_user` (
  `id` int(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `address` varchar(250) NOT NULL,
  `mobile no` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `front_user`
--

INSERT INTO `front_user` (`id`, `username`, `password`, `address`, `mobile no`, `email`, `city`) VALUES
(1, 'user', 'ee11cbb19052e40b07aac0ca060c23ee', 'to rajkot', '1234567890', 'something@something.com', 'rajkot');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `fullname`, `phone`, `address`, `total_amount`, `created_at`) VALUES
(1, 88, 'drashti savaliya', 'dgfg', 'rajkot,gujarat', 220.00, '2025-09-14 05:26:02'),
(2, 88, 'drashti savaliya', '1234567890', 'rajkot,gujarat', 70.00, '2025-09-14 05:27:36'),
(3, 88, 'drashti savaliya', '7864543523', 'rajkot,gujarat', 50.00, '2025-09-14 05:32:11'),
(4, 88, 'drashti savaliya', '65778779997', 'rajkot,gujarat', 70.00, '2025-09-14 05:33:46'),
(11, 88, 'drashti savaliya', '1234567890', 'rajkot,gujarat', 70.00, '2025-09-15 11:23:56'),
(14, 88, 'bhavisha varu', '7864543523', 'dwarka,gujarat', 120.00, '2025-09-15 16:39:31'),
(15, 88, 'vishva pithva', '1234567890', 'chotila,gujarat', 50.00, '2025-09-16 04:36:52'),
(26, 88, 'drashti savaliya', '1234567890', 'rajkot,gujarat', 1900.00, '2025-10-03 11:20:05'),
(27, 88, 'priyanshi', '1234567890', 'rajkot,gujarat', 1900.00, '2025-10-03 14:56:56'),
(28, 95, 'drashti savaliya', '9265177919', 'rajkot,gujarat', 500.00, '2025-10-05 14:01:23'),
(29, 95, 'priyanshi donga', '7864543523', 'gujarat,india', 500.00, '2025-10-05 14:10:11'),
(30, 95, 'drashti savaliya', '1234567890', 'rajkot,gujarat', 1200.00, '2025-10-05 15:00:50'),
(31, 95, 'drashti savaliya', '1234567890', 'rajkot,gujarat', 500.00, '2025-10-05 15:04:56');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `food_id`, `quantity`, `price`) VALUES
(8, 7, 8, 1, 500.00),
(9, 8, 17, 1, 70.00),
(10, 9, 17, 1, 70.00),
(11, 10, 20, 1, 100.00),
(12, 11, 17, 1, 70.00),
(13, 12, 17, 1, 70.00),
(14, 13, 16, 1, 50.00),
(15, 13, 15, 1, 150.00),
(16, 14, 17, 1, 70.00),
(17, 14, 16, 1, 50.00),
(18, 15, 16, 1, 50.00),
(19, 16, 15, 1, 150.00),
(20, 16, 16, 1, 50.00),
(21, 17, 22, 1, 300.00),
(22, 17, 21, 1, 500.00),
(23, 18, 26, 1, 250.00),
(24, 19, 38, 1, 70.00),
(25, 19, 39, 1, 120.00),
(26, 20, 10, 1, 300.00),
(27, 21, 31, 1, 100.00),
(28, 22, 11, 1, 180.00),
(29, 22, 38, 1, 70.00),
(30, 22, 33, 1, 1200.00),
(31, 23, 23, 1, 150.00),
(32, 23, 38, 1, 70.00),
(33, 24, 26, 1, 250.00),
(34, 24, 27, 1, 100.00),
(35, 25, 49, 1, 200.00),
(36, 25, 33, 1, 1200.00),
(37, 26, 33, 1, 1200.00),
(38, 26, 72, 1, 700.00),
(39, 27, 72, 1, 700.00),
(40, 27, 33, 1, 1200.00),
(41, 28, 66, 1, 500.00),
(42, 29, 66, 1, 500.00),
(43, 30, 33, 1, 1200.00),
(44, 31, 75, 1, 500.00);

-- --------------------------------------------------------

--
-- Table structure for table `sitesettings`
--

CREATE TABLE `sitesettings` (
  `id` int(5) NOT NULL,
  `sitename` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `phoneno` varchar(12) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sitesettings`
--

INSERT INTO `sitesettings` (`id`, `sitename`, `address`, `phoneno`, `email`) VALUES
(1, 'FireUp TheGrill Restaurant 123', 'rajkot,gujarat', '1234567890', 'savaliyadrashti707@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(5) NOT NULL,
  `catid` int(5) NOT NULL,
  `subcatname` varchar(100) NOT NULL,
  `subcatdescription` text NOT NULL,
  `image` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `catid`, `subcatname`, `subcatdescription`, `image`) VALUES
(25, 32, 'punjabi food', 'This is  most favourite punjabi food', '1758535464_lunch1.jpg'),
(26, 33, 'Indian Dinner (Veg)', '', '1752468971_An appetizing assortment of Indian cuisine….jpg'),
(32, 32, 'Chinese Platters', 'chinese food', '1758023614_lunch1.jpg'),
(33, 32, 'South Indian Meals', 'this is for lunch', '1758046945_South Indian Meals.jpg'),
(34, 32, 'Indian Thali ', 'this is for lunch', '1758048050_Indian Thali.jpg'),
(35, 36, 'cakes', 'dessert', '1758048969_cakes.jpg'),
(36, 36, 'Ice Creams', '', '1758049622_Ice Creams.jpg'),
(37, 36, 'Indian Sweets', '', '1758126822_Indian Sweets.jpg'),
(38, 36, 'Puddings & Custards', '', '1758367105_Puddings & Custards.jpg'),
(39, 34, 'Hot Drinks', 'DRINKS', '1758128563_Hot Drinks.jpg'),
(40, 34, 'Cold Drinks', '', '1758128927_Cold Drinks.jpg'),
(42, 35, 'Soups', '', '1758706739_Soups.jpg'),
(43, 35, ' Salads', '', '1758706956_Salads.jpg'),
(44, 33, 'Chinese Dinner', '', '1758707540_Chinese Dinner.jpg'),
(45, 39, 'Drinks (Alcoholic)', '', '1758707754_Drinks (Alcoholic).jpg'),
(46, 39, 'Drinks (Non-Alcoholic)', '', '1758708040_Drinks (Non-Alcoholic).jpg'),
(47, 0, '', '', '1758708079_Drinks (Non-Alcoholic).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password`) VALUES
(88, 'drashti', 'editor@gmail.com', '21232f297a57a5a743894a0e4a801fc3'),
(89, 'admin', 'admin@gmail.com', '21232f297a57a5a743894a0e4a801fc3'),
(90, 'admin', 'abc@gmail.com', '21232f297a57a5a743894a0e4a801fc3'),
(91, 'admin', 'savaliyadrashti707@gmail.com', 'e807f1fcf82d132f9bb018ca6738a19f'),
(92, 'vishva', 'vishva@gmail.com', 'c487f09f3d5b197b8d51cb0601cbb227'),
(93, 'madhvi', 'madhvi@gmail.com', '0b34f7f36a8aa52bb127334fb01b3337'),
(94, 'priyanshi', 'priyanshi@gmail.com', '21232f297a57a5a743894a0e4a801fc3'),
(95, 'admin', 'test@gmail.com', '21232f297a57a5a743894a0e4a801fc3');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'admin', 'eea8379060e4d4560e9fd29a35caec93');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `front_user`
--
ALTER TABLE `front_user`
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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sitesettings`
--
ALTER TABLE `sitesettings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `front_user`
--
ALTER TABLE `front_user`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `sitesettings`
--
ALTER TABLE `sitesettings`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
