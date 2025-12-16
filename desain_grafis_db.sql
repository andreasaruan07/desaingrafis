-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 16, 2025 at 11:50 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `desain_grafis_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Logo Design', 'Desain logo untuk brand atau perusahaan', '2025-12-04 01:51:28'),
(2, 'Banner Design', 'Desain banner untuk promosi dan iklan', '2025-12-04 01:51:28'),
(3, 'Social Media Design', 'Desain konten untuk media sosial', '2025-12-04 01:51:28'),
(4, 'Print Design', 'Desain untuk keperluan cetak', '2025-12-04 01:51:28'),
(5, 'Web Design', 'Desain untuk website dan aplikasi', '2025-12-04 01:51:28');

-- --------------------------------------------------------

--
-- Table structure for table `custom_orders`
--

CREATE TABLE `custom_orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `user_notes` text,
  `category_id` int DEFAULT NULL,
  `budget` decimal(10,2) DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `status` enum('pending','in_progress','completed','cancelled') DEFAULT 'pending',
  `admin_notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `custom_orders`
--

INSERT INTO `custom_orders` (`id`, `user_id`, `title`, `description`, `user_notes`, `category_id`, `budget`, `deadline`, `status`, `admin_notes`, `created_at`, `updated_at`) VALUES
(1, 3, 'Logo Iron Vow', 'Iron Vow representasi visual dari ketangguhan dan misteri, menampilkan desain monogram bergaya gothic-tribal yang membentuk siluet perisai dengan sudut-sudut tajam menyerupai taring atau senjata kuno. Struktur garis tebal yang saling mengikat (interlocking) di bagian tengah melambangkan kekuatan serta persatuan yang tak terpisahkan, menciptakan estetika yang agresif namun tetap simetris dan elegan. Desain ini dirancang khusus sebagai aset visual premium yang sangat ideal untuk diaplikasikan pada identitas clothing line distro bergaya underground, maskot tim esports profesional, atau logo band metal yang ingin menonjolkan citra maskulin, berani, dan eksklusif.', NULL, 1, '100000.00', '2025-12-17', 'cancelled', 'apakah tidak ada detail yang lebih spesifik?', '2025-12-16 08:51:40', '2025-12-16 09:01:27');

-- --------------------------------------------------------

--
-- Table structure for table `order_files`
--

CREATE TABLE `order_files` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `uploaded_by` enum('user','admin') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `portfolios`
--

CREATE TABLE `portfolios` (
  `id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text,
  `category_id` int DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `portfolios`
--

INSERT INTO `portfolios` (`id`, `title`, `description`, `category_id`, `image`, `price`, `status`, `created_at`) VALUES
(1, 'Logo Iron Vow', 'Logo ini menampilkan estetika gothic-tribal berbentuk perisai tajam yang memancarkan aura kekuatan dominan. Pola garis yang saling mengunci (interlocking) di tengah melambangkan soliditas dan persatuan yang tak tergoyahkan. Sangat ideal digunakan sebagai identitas visual untuk tim esports, clothing line distro, atau band beraliran keras. Desainnya yang simetris dan agresif menjamin tampilan yang stand-out dan ikonik di berbagai media cetak maupun digital.', 1, '69410d8b149e1_1765870987.jpg', '150000.00', 'active', '2025-12-16 07:43:07'),
(2, 'Billie Eilish Banner', 'Banner ini mengusung estetika grunge modern dengan palet warna acid-green dan kuning vibrant khas sang ikon global. Tipografi sans-serif tebal yang dikomposisikan di belakang subjek menciptakan efek kedalaman visual yang dinamis dan berani. Penggunaan tekstur grainy dan elemen grafis minimalis memberikan sentuhan street style yang edgy dan autentik. Sangat ideal sebagai referensi desain untuk materi promosi konser, fan art editorial, atau visual media sosial yang eye-catching.', 2, '69412eebed145_1765879531.jpg', '50000.00', 'active', '2025-12-16 10:05:31'),
(3, 'Social Media', 'Social Media Desain', 3, '694134abf1d79_1765881003.jpg', '100000.00', 'active', '2025-12-16 10:30:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@desain.com', '$2a$12$mjrjCkCFimI2oQ/7ZEyQ6OQFWcW63W/baoJRaY77cXi.13XQvQYna', 'Administrator', NULL, 'admin', '2025-12-04 01:51:28'),
(3, 'andreasarn', 'andreas@gmail.com', '$2y$10$qMdm/WPPMKOmNzjaUZQSae7tS8HmcQlDVF07rTnn67XW2/jI.zsv6', 'andreas', '081911334512', 'user', '2025-12-04 02:06:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `custom_orders`
--
ALTER TABLE `custom_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `order_files`
--
ALTER TABLE `order_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `portfolios`
--
ALTER TABLE `portfolios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `custom_orders`
--
ALTER TABLE `custom_orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_files`
--
ALTER TABLE `order_files`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `portfolios`
--
ALTER TABLE `portfolios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `custom_orders`
--
ALTER TABLE `custom_orders`
  ADD CONSTRAINT `custom_orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `custom_orders_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_files`
--
ALTER TABLE `order_files`
  ADD CONSTRAINT `order_files_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `custom_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `portfolios`
--
ALTER TABLE `portfolios`
  ADD CONSTRAINT `portfolios_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
