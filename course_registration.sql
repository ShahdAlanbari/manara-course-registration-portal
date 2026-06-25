-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- مضيف: localhost
-- وقت الجيل: 26 أبريل 2025 الساعة 20:33
-- إصدار الخادم: 8.0.39
-- نسخة PHP: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- قاعدة بيانات: `training_center`
--

-- --------------------------------------------------------

--
-- بنية الجدول `course_registration`
--

CREATE TABLE `course_registration` (
  `id` int NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `session_time` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `goals` text COLLATE utf8mb4_general_ci NOT NULL,
  `notes` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `course_registration`
--

INSERT INTO `course_registration` (`id`, `full_name`, `session_time`, `level`, `goals`, `notes`) VALUES
(12, 'ريما محمد', 'صباحية', 'مبتدئ', 'تطوير مهاراتي الوظيفية, تحسين مهاراتي الشخصية', ''),
(13, 'نور عبدالله ', 'صباحية', 'متوسط', 'تطوير مهاراتي الوظيفية, تحسين مهاراتي الشخصية', ''),
(14, 'ضياء ', 'مسائية', 'مبتدئ', 'تطوير مهاراتي الوظيفية, تغيير مجال عملي, تحسين مهاراتي الشخصية, بدء مشروع خاص', ''),
(16, 'صمام', 'صباحية', 'مبتدئ', 'بدء مشروع خاص', '');

--
-- Indexes for dumped tables
--

--
-- فهارس للجدول `course_registration`
--
ALTER TABLE `course_registration`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `course_registration`
--
ALTER TABLE `course_registration`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
