-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 08, 2025 at 06:56 AM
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
-- Database: `laptop`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `user_name` varchar(110) NOT NULL,
  `password` varchar(110) NOT NULL,
  `log_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`user_name`, `password`, `log_id`) VALUES
('admin@gmail.com', '22uv84', 0),
('admin12@gmail.com', '770814', 2);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `cart_id` int(200) NOT NULL,
  `log_id` int(11) NOT NULL,
  `laptop_image` varchar(100) NOT NULL,
  `laptop_name` varchar(200) NOT NULL,
  `price` int(11) NOT NULL,
  `GST` int(11) NOT NULL,
  `discount` text NOT NULL,
  `qty` text NOT NULL,
  `total` int(11) NOT NULL,
  `cart_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `paymentstatus` varchar(100) NOT NULL,
  `payment_method` varchar(150) NOT NULL,
  `card_number` int(11) NOT NULL,
  `expiry_date` varchar(100) NOT NULL,
  `cvv` varchar(150) NOT NULL,
  `paypalEmail` varchar(150) NOT NULL,
  `bank_account` varchar(150) NOT NULL,
  `bank` varchar(150) NOT NULL,
  `ifc_code` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `cart_id`, `log_id`, `laptop_image`, `laptop_name`, `price`, `GST`, `discount`, `qty`, `total`, `cart_date`, `paymentstatus`, `payment_method`, `card_number`, `expiry_date`, `cvv`, `paypalEmail`, `bank_account`, `bank`, `ifc_code`) VALUES
(1, 10, 2, '../image/Asus vivobook.webp', 'Asus vivobook 16', 54990, 0, '69990', '1', 54990, '2025-02-05 12:00:20', '1', '', 0, '', '', '', '', '', ''),
(42, 5, 0, '../image/HP Laptop 255 G9(2024).webp', 'HP Laptop 255 G9(2024),', 31400, 0, '45000', '1', 31400, '2025-03-05 14:31:33', '1', '', 0, '', '', '', '', '', ''),
(46, 5, 1, '../image/HP Laptop 255 G9(2024).webp', 'HP Laptop 255 G9(2024),', 31400, 3768, '45000', '1', 35168, '2025-03-07 12:56:08', 'successfull', 'Cash On Delivery', 0, '', '', '', '', '', ''),
(47, 1, 1, '../image/Dell Inspiron 3520 1.webp', 'Dell Inspiron 3520 Laptop,', 47450, 5694, '85000', '1', 53144, '2025-03-07 13:03:16', 'successfull', 'Cash On Delivery', 0, '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `log`
--

CREATE TABLE `log` (
  `log_id` int(11) NOT NULL,
  `full` varchar(200) NOT NULL,
  `gen` varchar(200) NOT NULL,
  `user_name` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `address` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `zip` int(11) DEFAULT NULL,
  `mobile` int(11) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log`
--

INSERT INTO `log` (`log_id`, `full`, `gen`, `user_name`, `password`, `address`, `city`, `zip`, `mobile`, `state`) VALUES
(1, 'pandiselvan', 'male', '7708147489', '22uv84', '5/21a SMK street', 'Sivakasi', 623123, 2147483647, 'Tamil Nadu'),
(0, 'pandi', 'Male', '9585387576', '123', NULL, NULL, NULL, NULL, NULL),
(2, 'pandi', 'male', 'pandi12@gmail.com', '22uv84', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_date`
--

CREATE TABLE `order_date` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `payment_method` varchar(200) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `order_status` varchar(200) DEFAULT NULL,
  `card_number` varchar(110) DEFAULT NULL,
  `expiry_date` varchar(110) DEFAULT NULL,
  `cvv` varchar(110) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `bank` varchar(50) DEFAULT NULL,
  `bank_account` int(11) DEFAULT NULL,
  `ifc_code` varchar(10) DEFAULT NULL,
  `paypalEmail` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_date`
--

INSERT INTO `order_date` (`order_id`, `user_id`, `product_id`, `qty`, `payment_method`, `order_date`, `order_status`, `card_number`, `expiry_date`, `cvv`, `amount`, `bank`, `bank_account`, `ifc_code`, `paypalEmail`) VALUES
(169, 1, 5, 1, NULL, '2025-02-24 15:16:38', '1', NULL, NULL, NULL, 31400, NULL, NULL, NULL, NULL),
(170, 1, 5, 1, NULL, '2025-02-24 15:16:45', '1', NULL, NULL, NULL, 31400, NULL, NULL, NULL, NULL),
(171, 1, 5, 1, NULL, '2025-02-24 15:16:46', '1', NULL, NULL, NULL, 31400, NULL, NULL, NULL, NULL),
(172, 1, 17, 1, NULL, '2025-03-05 13:21:00', '1', NULL, NULL, NULL, 23000, NULL, NULL, NULL, NULL),
(173, 1, 17, 1, NULL, '2025-03-05 13:21:17', '1', NULL, NULL, NULL, 23000, NULL, NULL, NULL, NULL),
(174, 1, 17, 1, NULL, '2025-03-05 13:25:34', '1', NULL, NULL, NULL, 23000, NULL, NULL, NULL, NULL),
(175, 1, 5, 1, NULL, '2025-03-05 13:25:55', '1', NULL, NULL, NULL, 31400, NULL, NULL, NULL, NULL),
(176, 1, 17, 1, NULL, '2025-03-05 13:27:17', '1', NULL, NULL, NULL, 23000, NULL, NULL, NULL, NULL),
(177, 1, 17, 1, NULL, '2025-03-05 13:27:36', '1', NULL, NULL, NULL, 23000, NULL, NULL, NULL, NULL),
(178, 1, 17, 1, NULL, '2025-03-05 13:28:02', '1', NULL, NULL, NULL, 23000, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_track`
--

CREATE TABLE `order_track` (
  `id` int(11) NOT NULL,
  `order_status` varchar(150) DEFAULT NULL,
  `remark` varchar(150) DEFAULT NULL,
  `update_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `order_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_track`
--

INSERT INTO `order_track` (`id`, `order_status`, `remark`, `update_date`, `order_id`) VALUES
(46, 'shipped', 'Product is Shipped', '2025-03-07 14:29:35', 1),
(47, NULL, NULL, '2025-03-07 13:03:25', 2),
(0, 'cancelled', 'cancel your order', '2025-03-07 14:57:35', 3),
(0, 'cancelled', 'cancel your order', '2025-03-07 14:59:30', 4),
(46, 'delivered', 'sddv', '2025-03-07 15:00:29', 5);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `upi_id` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `upi_id`, `amount`, `status`, `created_at`) VALUES
(1, 'fgh', 100.00, 'Pending', '2025-02-12 14:57:44');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `search` varchar(200) NOT NULL,
  `laptop_name` varchar(200) NOT NULL,
  `ram` varchar(200) NOT NULL,
  `price` int(11) NOT NULL,
  `discount` int(11) NOT NULL,
  `offer` varchar(200) NOT NULL,
  `rating` varchar(200) NOT NULL,
  `laptop_image` varchar(200) NOT NULL,
  `pro_id` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`search`, `laptop_name`, `ram`, `price`, `discount`, `offer`, `rating`, `laptop_image`, `pro_id`, `date`) VALUES
('DELL', 'Dell Inspiron 3520 Laptop,', '12th Gen Intel Core i5-1235U Processer,8GB,512GB S...', 47450, 85000, '44%', '4', '../image/Dell Inspiron 3520 1.webp', 1, '2025-02-05 11:58:05'),
('HP', 'HP Laptop 255 G9(2024),', 'AMD Ryzen 5 5625U Hexa Core -(8GB/512GB SSD)', 31400, 45000, '30%', '4', '../image/HP Laptop 255 G9(2024).webp', 5, '2025-02-05 11:58:05'),
('HP', 'HP 15s, 12th Gen Intel Core', 'i3-1215U ,8GB DDR4, 512GB SSD,(Win 11,Office 21)', 37000, 51134, '28%', '4', '../image/HP 15s, 12th Gen Intel Core.webp', 7, '2025-02-05 11:58:05'),
('HP', 'HP 15, 13th Gen Intel Core', 'i5-1334U ,8GB DDR4, 512GB SSD,(Win 11,Office 21)', 54990, 71773, '23%', '3', '../image/HP 15, 13th Gen Intel Core.webp', 8, '2025-02-05 11:58:05'),
('SAMSUNG', 'Samsung Galaxy Book4(Gray,', '16GB RAM, 512GBnSSD)| Full HD screen', 56849, 82789, '31%', '4', '../image/Samsung Galaxy Book4.webp', 9, '2025-02-05 11:58:05'),
('Asus ', 'Asus vivobook 16\"FHD+', '(1920*1200),60Hz 300nits,Core i5-12500H,(16GB....', 54990, 69990, '21%', '4', '../image/Asus vivobook.webp', 10, '2025-02-05 11:58:05'),
('Asus', 'Asus vivobook 16X,16\"FHD+', '144Hz 300nits,intel Core i5-12000H 2.5 GHz....', 70990, 85000, '17%', '3', '../image/Asus vivobook 16X.webp', 11, '2025-02-05 11:58:05'),
('Asus', 'Asus vivobook Go 14', 'AMD Ryzen 5 7520U,14-inch(35.56cm)FHD,Thin&Lig...', 37518, 62990, '40%', '3', '../image/Asus vivobook Go 14.webp', 12, '2025-02-05 11:58:05'),
('Asus ', 'Asus TUF Gaming A15', 'AsusAMD Ryzen 7 7435Hs,15.6-Inch,FHD 144Hz,Gaming Laptop...', 71990, 83990, '14%', '4', '../image/Asus TUF Gaming A15.webp', 13, '2025-02-05 11:58:05'),
('Lenovo', 'Lenovo Ideapad Slim 1 AMD', 'Ryzen 5 5500U 15.6\" HD Thin and Light Laptop....', 40990, 58300, '30%', '4', '../image/IdeaPad-Slim-1-Gen-7-39.62cms-AMD-R5.jpg', 14, '2025-02-05 11:58:05'),
('Dell', 'Dell Inspion 3530 Thin &Light Laptop', '13th Gen Intel Core i3-1305U/8GB/512GB.....', 39990, 53040, '25%', '3', '../image/71--62aSasL._AC_SX296_SY426_FMwebp_QL65_.webp', 15, '2025-02-05 11:58:05'),
('Asus', 'Asus vivobook  15', 'Intel Core i5-12500 12th Gen,Thin and Light Laptop,15.6\"(39.62 c.....', 48990, 70990, '31%', '4', '../image/Asus vivobook  15.webp', 16, '2025-02-05 11:58:05'),
('hp', 'hp 123', 'Intel Core i5-12500 12th Gen,Thin and Light Laptop,15.6\"(39.62 c.....', 23000, 30000, '20%', '2', 'poiuy', 17, '2025-02-05 11:58:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `log`
--
ALTER TABLE `log`
  ADD PRIMARY KEY (`user_name`);

--
-- Indexes for table `order_date`
--
ALTER TABLE `order_date`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_track`
--
ALTER TABLE `order_track`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`pro_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `order_date`
--
ALTER TABLE `order_date`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=179;

--
-- AUTO_INCREMENT for table `order_track`
--
ALTER TABLE `order_track`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `pro_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2347;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
