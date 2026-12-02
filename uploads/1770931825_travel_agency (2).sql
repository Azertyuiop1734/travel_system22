-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 12, 2026 at 09:29 PM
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
  `service_id` int(11) NOT NULL,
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
(21, 26, 'عبد المالك لوث ', '0675635353', 'a.lot@esi-sba.dz', 'uploads/1770912720_1.jpg ; uploads/1770912720_2..jpg ; uploads/1770912720_2.jpg ; uploads/1770912720_2.jpg', 'تاريخ الميلاد: 2026-02-12 ; الجنسية: الجزائر ; الجنس: ذكر ; المهنة: مبرمج ; نوع الدعوة: أعمال ; نوع الدخول: متعدد ; تاريخ الوصول: 2026-02-25 ; تاريخ المغادرة: 2026-02-27 ; المدينة: بببب ; نوع الإقامة:  ; عنوان الاقامة : غير محدد ; عدد الاشخاص: 1 ; ملاحظات: لا توجد', '2026-02-12 17:12:00', 'InProcess', NULL, NULL);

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
  `rejection_reason` text DEFAULT NULL,
  `archived_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings_archive`
--

INSERT INTO `bookings_archive` (`id`, `trip_id`, `full_name`, `phone`, `email`, `files`, `booking_date`, `state`, `rejection_reason`, `archived_at`, `desc`) VALUES
(8, 33, 'عبد المالك لوث ', '0675635353', 'a.lot@esi-sba.dz', 'uploads/1770643367_1.jpg;uploads/1770643367_2..jpg;uploads/1770643367_2.jpg', '2026-02-09 13:22:47', 'InProcess', NULL, '2026-02-09 14:14:52', '');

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
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `sujet` varchar(200) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `date_envoyee` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `nom`, `email`, `sujet`, `message`, `date_envoyee`) VALUES
(1, 'mmm', 'dzmswd36@gmail.com', 'wrw', 'nrywegn', '2026-02-12 22:30:10'),
(2, 'mmm', 'dzmswd36@gmail.com', 'wrw', 'nrywegn', '2026-02-12 22:32:10'),
(3, 'mmm', 'dzmswd36@gmail.com', 'wrw', 'nrywegn', '2026-02-12 22:32:18'),
(4, 'mmm', 'dzmswd36@gmail.com', 'wrw', 'jv\r\n', '2026-02-12 22:32:26'),
(5, 'mmm', 'dzmswd36@gmail.com', 'wrw', 'kb\r\n\r\n\r\n\r\n\r\n', '2026-02-12 22:33:02'),
(6, 'mmm', 'dzmswd36@gmail.com', 'wrw', 'kghb', '2026-02-12 22:40:22');

-- --------------------------------------------------------

--
-- Table structure for table `required_documents`
--

CREATE TABLE `required_documents` (
  `id` int(11) NOT NULL,
  `document_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `required_documents`
--

INSERT INTO `required_documents` (`id`, `document_name`, `description`, `service_id`) VALUES
(31, 'جواز سفر ساري المفعول', 'وثيقة رسمية تثبت هوية المسافر وجنسيته، ويجب أن تكون صلاحيته سارية لمدة لا تقل عن 6 أشهر من تاريخ السفر.', 25),
(32, 'بطاقة بيومترية نسخة ', 'kkkkkkkkkkkkkkk', 25),
(33, 'جواز سفر ساري المفعول', 'وثيقة رسمية تثبت هوية المسافر وجنسيته، ويجب أن تكون صلاحيته سارية لمدة لا تقل عن 6 أشهر من تاريخ السفر.', 26),
(34, 'ثلاثة صور شمسية ', 'ثلاثة صور شمسية  بدون خلفية', 26),
(35, 'نسخة من بطاقة بيومترية', 'يجب ان تكون ثلاث نسخ او اكثر ', 26),
(36, 'جواز سفر ساري المفعول', 'وثيقة رسمية تثبت هوية المسافر وجنسيته، ويجب أن تكون صلاحيته سارية لمدة لا تقل عن 6 أشهر من تاريخ السفر.', 27),
(37, 'ثلاثة صور شمسية ', 'ثلاثة صور شمسية  بدون خلفية', 27),
(38, 'نسخة من بطاقة بيومترية', 'يجب ان تكون ثلاث نسخ او اكثر ', 27),
(39, 'شهادة ميلاد', '4 نسخ ', 27),
(40, 'كشف الراتب ', 'يجب ان يكون فوق 50    الف دينار ', 27),
(41, 'جواز سفر ساري المفعول', 'وثيقة رسمية تثبت هوية المسافر وجنسيته، ويجب أن تكون صلاحيته سارية لمدة لا تقل عن 6 أشهر من تاريخ السفر.', 28),
(42, 'ثلاثة صور شمسية ', 'ثلاثة صور شمسية  بدون خلفية', 28),
(43, 'نسخة من بطاقة بيومترية', 'يجب ان تكون ثلاث نسخ او اكثر ', 28),
(44, 'شهادة ميلاد', '4 نسخ ', 28);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `destination_id` int(11) DEFAULT NULL,
  `type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `destination_id`, `type`) VALUES
(25, 'رحلة سياحية اسطنبول ', 5, 'رحلة منضمة'),
(26, 'دعوة قنصلية لكل الاصناف ', 5, 'دعوة قنصلية'),
(27, 'دعوة قنصلية لكل الاصناف ', 8, 'دعوة قنصلية'),
(28, 'طلب فيزة ', 8, 'طلب فيزة');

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
(33, 'عطلة الى تونس', '', 0.08, '2026-02-10', '2026-02-27', 4, 'جواز سفر ساري المفعول ; نسخة من جواز السفر ; صور شمسية بخلفية بيضاء ; بطاقة تعريف وطنية', 'uploads/17706425057883.jpg;uploads/17706425053527.jpg', 0),
(34, 'عمرة', 'عمرة الى مكة المكرمة مع ضروف جد مناسبة و تشمل الاكل و النقل و السكن', 120000.00, '2026-02-26', '2026-03-14', 6, 'جواز السفر ; شهادة التطعيم ; تذكرة طيران', 'uploads/17706428163762.jpg;uploads/17706428166730.jpg', 0),
(35, 'تاشيرة بحث عن عمل في السعودية', 'برنامج رحلة البحث عن عمل في السعودية يتيح للمشاركين فرصة السفر إلى المملكة لفترة محددة لاستكشاف سوق العمل والتواصل مع الشركات وأصحاب الأعمال بشكل مباشر. يشمل البرنامج توجيهًا حول متطلبات العمل والإقامة، والمهن المطلوبة، وكيفية إعداد السيرة الذاتية بطريقة احترافية، إضافة إلى تقديم نصائح حول مقابلات العمل وأنظمة العمل في السعودية. كما يوفر معلومات حول إجراءات التأشيرة، الإقامة، وتكاليف المعيشة، لضمان تجربة آمنة ومنظمة للباحثين عن عمل. يهدف البرنامج إلى زيادة فرص الحصول على عقد عمل رسمي وتحسين الوضع المهني والمالي للمشاركين', 500000.00, '2026-02-24', '2026-03-31', 6, 'دعوة تجارية ; السجل التجاري ; كشف حساب بنكي', 'uploads/17706430522189.jpg;uploads/17706430526032.jpg', 0),
(36, 'رحلة سياحية لتونس شهر ', 'استمتع برحلة سياحية مميزة إلى تونس لمدة 7 أيام، حيث تجمع بين جمال الطبيعة، وعراقة التاريخ، وروعة الشواطئ. تشمل الرحلة زيارة أهم المعالم السياحية مثل المدينة العتيقة في تونس العاصمة، وقرطاج التاريخية، وقرية سيدي بوسعيد ذات الإطلالة الساحرة، إضافة إلى الاستمتاع بالشواطئ الرملية والأنشطة الترفيهية في المدن الساحلية مثل سوسة أو الحمامات. كما تتضمن الرحلة جولات ثقافية، وقتًا حرًا للتسوق واكتشاف المطبخ التونسي التقليدي، وإقامة مريحة في فندق مع خدمات سياحية منظمة. هذه الرحلة فرصة مثالية للاسترخاء واكتشاف جمال تونس في تجربة ممتعة ومتكاملة', 120000.00, '2026-02-17', '2026-04-02', 4, 'جواز سفر ساري المفعول ; نسخة من جواز السفر ; صور شمسية بخلفية بيضاء ; بطاقة تعريف وطنية', 'uploads/17706432682567.jpg;uploads/17706432687494.jpg', 0);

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
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `required_documents`
--
ALTER TABLE `required_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_service` (`service_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_service_destination` (`destination_id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `required_documents`
--
ALTER TABLE `required_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_services` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bookings_trips` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `required_documents`
--
ALTER TABLE `required_documents`
  ADD CONSTRAINT `fk_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `fk_service_destination` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_ibfk_1` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
