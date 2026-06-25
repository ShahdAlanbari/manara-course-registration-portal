-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- مضيف: localhost
-- وقت الجيل: 26 أبريل 2025 الساعة 20:34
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
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `user_type` enum('student','instructor') COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `email`, `password`, `user_type`) VALUES
(9, 'Shahd Alanbari', '0567926760', 'shahd.alanbari24@gmail.com', '$2y$10$j9Gv2nafHfku/CSKPu.vWuSp9glN3gh6krgKrwi6kxPqBicB.zqRy', 'student'),
(11, 'Shahd Alanbari', '0597679799', 'SS@stu.kau.edu.sa', '123456789', 'instructor'),
(12, 'Shahd Alanbari', '0567926760', 'ssalehalanbari@stu.kau.edu.sa', 'Oo_12345678', 'student'),
(13, 'Shahd Alanbari', '0567926760', 'ameraltamimi27@gmail.com', '$2y$10$Qp9De2sTpQkWKqyHRm9GTe9tnggPs3cRwJGnEKBww1RSQmXMND0Xy', 'student'),
(14, 'شهد حسان صالح عبدالمحسن العنبري', '0567926760', 'Shahd.Al_tamimi@outlook.sa', 'Aa@12345678', 'student');

--
-- Indexes for dumped tables
--

--
-- فهارس للجدول `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
