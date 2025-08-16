-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2024 at 02:49 PM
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
-- Database: `matendes_updated`
--

-- --------------------------------------------------------

--
-- Table structure for table `product_ads`
--

CREATE TABLE `product_ads` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `currency_id` int(11) DEFAULT NULL,
  `price` double DEFAULT NULL,
  `banner_size` varchar(255) DEFAULT NULL,
  `banner` text DEFAULT NULL,
  `views` int(11) NOT NULL DEFAULT 0,
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_status` int(11) NOT NULL DEFAULT 0,
  `ad_start_date` int(11) DEFAULT NULL,
  `ad_end_date` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_ads`
--

INSERT INTO `product_ads` (`id`, `seller_id`, `product_id`, `currency_id`, `price`, `banner_size`, `banner`, `views`, `payment_method`, `payment_status`, `ad_start_date`, `ad_end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 10, 42, 29, 116, NULL, '1400', 0, NULL, 0, NULL, NULL, 1, '2024-09-02 05:51:36', '2024-09-02 06:43:29'),
(4, 10, 84, 24, 858, NULL, NULL, 0, NULL, 0, NULL, NULL, 1, '2024-09-02 05:54:50', '2024-09-02 05:54:50'),
(7, 10, 1, NULL, 30, NULL, '1401', 30, 'multicaixa', 1, 1726441200, 1727391599, 1, '2024-09-17 04:41:28', '2024-09-17 07:34:04'),
(8, 10, 10, NULL, 20, NULL, '1401', 30, 'multicaixa', 1, 1726395480, 1726827480, 1, '2024-09-17 04:43:00', '2024-09-17 07:34:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product_ads`
--
ALTER TABLE `product_ads`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product_ads`
--
ALTER TABLE `product_ads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
