-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 09, 2026 at 01:15 AM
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
-- Database: `travel_agency`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `trip_id` int(11) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `files` text DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `state` varchar(50) NOT NULL DEFAULT 'InProcess',
  `rejection_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `trip_id`, `full_name`, `phone`, `email`, `files`, `booking_date`, `state`, `rejection_reason`) VALUES
(1, 23, 'ةةة', 'ننننننن', 'a.lot@esi-sba.dz', 'uploads/1770591198_3.jpg', '2026-02-08 22:53:18', 'Accepted', NULL),
(2, 23, 'ةةة', 'ننننننن', 'a.lot@esi-sba.dz', 'uploads/1770591499_2..jpg;uploads/1770591499_2.jpg', '2026-02-08 22:58:19', 'Accepted', NULL),
(3, 23, 'ةةة', 'ننننننن', 'a.lot@esi-sba.dz', 'uploads/1770591624_1.jpg;uploads/1770591624_2..jpg', '2026-02-08 23:00:24', 'Accepted', NULL),
(5, 24, 'عبد المالك لوث ', '0675635353', 'a.lot@esi-sba.dz', 'uploads/1770595394_1770591624_2. (1).jpg;uploads/1770595394_1770591499_2..jpg;uploads/1770595394_1770592344_1.jpg', '2026-02-09 00:03:14', 'Rejected', 'ةةةة');

-- --------------------------------------------------------

--
-- Table structure for table `bookings_archive`
--

CREATE TABLE `bookings_archive` (
  `id` int(11) NOT NULL,
  `trip_id` int(11) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `files` text DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `state` varchar(50) NOT NULL,
  `archived_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `name`) VALUES
(4, 'تونس '),
(5, 'تركيا'),
(6, 'سعودية '),
(7, 'مصر'),
(8, 'الصين');

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `destination_id` int(11) DEFAULT NULL,
  `required_files` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `rating` float DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `title`, `description`, `price`, `start_date`, `end_date`, `destination_id`, `required_files`, `image`, `rating`) VALUES
(18, 'رحلة لمدة اسبوع ', 'رحلة مدة اسبوع لتونس في سوسة فندق اربع نجوم', 100020.00, '2026-02-24', '2026-03-02', 4, 'جواز سفر ساري المفعول لمدة لا تقل عن 6 أشهر، نسخة من جواز السفر، صور شمسية، استمارة طلب التأشيرة (إن وجدت)، حجز فندقي أو عنوان الإقامة، تذكرة طيران ذهاب وإياب، تأمين سفر، كشف حساب بنكي لآخر 3 أشهر، شهادة عمل أو شهادة مدرسية أو سجل تجاري، إثبات القدرة المالية، دعوة من شخص مقيم في تركيا (إن وجدت)', 'uploads/17705812222526.jpg;uploads/17705812224672.jpg', 0),
(23, 'تدكرة طيران  طوكيو', 'تدكرة طيران  طوكيو طائرة مريحة جدا و ايضا تقديم وجبات وكل الضروف المتناسبة', 50000.00, '2026-02-20', '2026-02-20', 8, 'جواز سفر ساري المفعول لمدة لا تقل عن 6 أشهر، نسخة من جواز السفر، صور شمسية بخلفية بيضاء، استمارة طلب تأشيرة الصين، حجز تذكرة طيران ذهاب وإياب بسعر محدد، حجز فندقي أو إثبات مكان الإقامة، كشف حساب بنكي لآخر 3 أشهر، شهادة عمل أو سجل تجاري، تأمين سفر، برنامج الرحلة السياحية، خطاب دعوة من جهة أو شخص في الصين (إن وجد)، إثبات القدرة المالية', 'uploads/17705817416328.jpg;uploads/17705817417738.jpg', 0),
(24, ' رحلة ربيعية الى اسطنبول ', 'تشمل كل من الاكل و النقل و تدكرة طيران و ايضا فتدق اربع نجوم في اسطنبول بجانب برج البنات .', 3010000.00, '2026-02-19', '2026-02-26', 5, 'جواز سفر ساري المفعول لمدة لا تقل عن 6 أشهر، نسخة من جواز السفر، صور شمسية، استمارة طلب التأشيرة (إن وجدت)، حجز فندقي أو عنوان الإقامة، تذكرة طيران ذهاب وإياب، تأمين سفر، كشف حساب بنكي لآخر 3 أشهر، شهادة عمل أو شهادة مدرسية أو سجل تجاري، إثبات القدرة المالية، دعوة من شخص مقيم في تركيا (إن وجدت).', 'uploads/17705819319907.jpg;uploads/17705819312554.jpg;uploads/17705819313846.jpg', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trip_id` (`trip_id`);

--
-- Indexes for table `bookings_archive`
--
ALTER TABLE `bookings_archive`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `destination_id` (`destination_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_ibfk_1` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
