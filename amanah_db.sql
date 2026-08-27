-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 16 يوليو 2026 الساعة 15:44
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `amanah_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `visit_id` int(11) NOT NULL,
  `note_text` text NOT NULL,
  `status` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `notes`
--

INSERT INTO `notes` (`id`, `visit_id`, `note_text`, `status`, `created_at`) VALUES
(1, 1, 'existence of cracks in the asphalt.', 'open', '2026-07-16 13:14:25'),
(2, 1, 'safety barriers are missing from site.', 'open', '2026-07-16 13:14:25'),
(3, 3, 'debris accumulated near the pedestrian bridge.', 'closed', '2026-07-16 13:14:25'),
(4, 5, 'main drainage pump requires maintenance.', 'open', '2026-07-16 13:14:25'),
(5, 6, 'pavement work delayed.', 'closed', '2026-07-16 13:14:25');

-- --------------------------------------------------------

--
-- بنية الجدول `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `project_name` varchar(255) NOT NULL,
  `supervisor` varchar(255) NOT NULL,
  `municipality` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `projects`
--

INSERT INTO `projects` (`id`, `project_name`, `supervisor`, `municipality`, `status`, `created_at`) VALUES
(1, 'صيانة الطرق الرئيسية المجموعة الأولى بمدينة الدمام للأعوام 2026 - 2028 م', 'إدارة صيانة الطرق و السلامة المرورية', 'الدمام', 'جاري العمل', '2026-07-16 13:14:25'),
(2, 'صيانة شوارع جنوب مدينة الدمام للاعوام 30-1433هـ', 'إدارة صيانة الطرق و السلامة المرورية', 'الدمام', 'تم الإستلام الإبتدائي', '2026-07-16 13:14:25'),
(3, 'إنشاء جسور مشاة المرحلة الثالثة', 'بلدية محافظة الخبر', 'بلدية الخبر', 'تم الإستلام الإبتدائي', '2026-07-16 13:14:25'),
(4, 'تصريف مياه الأمطار بالدمام - م5 ج2', 'إدارة الإشراف على تصريف مياه الأمطار', 'الدمام', 'تم الإستلام الإبتدائي', '2026-07-16 13:14:25'),
(5, 'سفلتة وانارة بالدمام للأمانة والقرى التابعة لها الجزء السادس', 'إدارة الإشراف على مشاريع الطرق', 'الدمام', 'تم الإستلام الإبتدائي', '2026-07-16 13:14:25'),
(6, 'صيانة شوارع مدينة الخبر 30-1433هـ', 'إدارة صيانة الطرق و السلامة المرورية', 'الدمام', 'تم الإستلام الإبتدائي', '2026-07-16 13:14:25'),
(7, 'تشغيل وصيانة الجسور والأنفاق بحاضرة الدمام', 'إدارة صيانة الجسور والأنفاق', 'الدمام', 'جاري العمل', '2026-07-16 13:14:25'),
(8, 'تشغيل وصيانة محطات تصريف مياة الأمطار بحاضرة الدمام النطاق الغربي', 'إدارة تشغيل وصيانة تصريف مياه الأمطار و السيول', 'الدمام', 'جاري العمل', '2026-07-16 13:14:25');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `created_at`) VALUES
(1, 'ريناد الغامدي', 'iau.edu.sa@2240007097', '$2y$10$fV3.vO9vXg4g9ZpXyA6/oO1rM7K6z7I9w8yZ8k7Q8W6H6V6E6E6E6', '2026-07-16 13:14:25'),
(2, 'المهندس أحمد', 'engineer@eamana.gov.sa', '$2y$10$fV3.vO9vXg4g9ZpXyA6/oO1rM7K6z7I9w8yZ8k7Q8W6H6V6E6E6E6', '2026-07-16 13:14:25'),
(3, 'r', 'r@2.com', '$2y$10$SM176q3Seu/59OPlVh4GvODW0p8v9DEookFIgx3aEdEhFOuYM0mFu', '2026-07-16 13:41:54');

-- --------------------------------------------------------

--
-- بنية الجدول `visits`
--

CREATE TABLE `visits` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `visit_date` date NOT NULL,
  `priority` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `visits`
--

INSERT INTO `visits` (`id`, `project_id`, `user_id`, `visit_date`, `priority`, `notes`) VALUES
(1, 1, 1, '2026-01-15', 'عالية', 'متابعة أعمال السفلتة وإصلاح الحفر بالطرق الرئيسية بمدينة الدمام.'),
(2, 2, 1, '2026-01-20', 'متوسطة', 'معاينة شوارع جنوب الدمام للتأكد من انتهاء الملاحظات السابقة.'),
(3, 3, 2, '2026-03-10', 'منخفضة', 'زيارة تفقدية لجسر المشاة والتأكد من سلامة الهيكل الإنشائي.'),
(4, 7, 2, '2026-05-05', 'عالية', 'فحص نفق تقاطع طريق الأمير نايف وتصريف المياه داخله.'),
(5, 8, 1, '2026-07-12', 'عالية', 'زيارة طارئة لمحطة تصريف غرب الدمام لمتابعة جاهزية المضخات قبل هطول الأمطار.'),
(6, 1, 2, '2026-07-22', 'متوسطة', 'معاينة أعمال الرصف ووضع اللوحات الإرشادية بالطريق.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `visit_id` (`visit_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `visits`
--
ALTER TABLE `visits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`visit_id`) REFERENCES `visits` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `visits`
--
ALTER TABLE `visits`
  ADD CONSTRAINT `visits_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `visits_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
