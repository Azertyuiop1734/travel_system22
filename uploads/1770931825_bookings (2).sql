-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 12, 2026 at 10:21 PM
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
  `service_id` int(11) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `files` text DEFAULT NULL COMMENT 'تخزين مسارات الملفات مفصولة بـ ;',
  `desc` text DEFAULT NULL COMMENT 'تخزين تفاصيل المسافر المفصلة مفصولة بـ ;',
  `booking_date` datetime DEFAULT current_timestamp(),
  `state` varchar(50) DEFAULT 'InProcess',
  `rejection_reason` text DEFAULT NULL,
  `trip_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `service_id`, `full_name`, `phone`, `email`, `files`, `desc`, `booking_date`, `state`, `rejection_reason`, `trip_id`) VALUES
(25, NULL, 'عبد المالك لوث ', '0675635353', 'a.lot@esi-sba.dz', 'uploads/1770930994_travel_agency (2).sql;uploads/1770930994_Untitled (1).pdf', 'تاريخ  الدهاب : 2026-02-17 ; تاريخ المغادرة : 2026-02-20 ; عدد الأشخاص: 1 ; البالغين: 0 ; الأطفال: 0', '2026-02-12 22:16:34', 'InProcess', NULL, 33),
(26, 26, 'عبد المالك لوث ', '0675635353', 'a.lot@esi-sba.dz', 'uploads/1770931048_Untitled (1).pdf ; uploads/1770931048_Untitled (1).pdf', 'تاريخ الميلاد: 2026-02-11 ; الجنسية: الجزائر ; الجنس: ذكر ; المهنة: مبرمج ; نوع الدعوة: دعوة سياحية ; نوع الدخول: مرة واحدة ; تاريخ الوصول: 2026-02-10 ; تاريخ المغادرة: 2026-02-04 ; المدينة: ببب ; نوع الإقامة:  ; عنوان الاقامة : غير محدد ; عدد الاشخاص: 1 ; ملاحظات: nnnnnnnn', '2026-02-12 22:17:28', 'InProcess', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bookings_services` (`service_id`),
  ADD KEY `fk_bookings_trips` (`trip_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_services` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bookings_trips` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
