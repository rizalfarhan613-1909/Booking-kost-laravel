-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.32-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for kost_booking
DROP DATABASE IF EXISTS `kost_booking`;
CREATE DATABASE IF NOT EXISTS `kost_booking` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `kost_booking`;

-- Dumping structure for table kost_booking.bookings
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `duration_months` int(11) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_code` (`booking_code`),
  KEY `idx_bookings_user` (`user_id`),
  KEY `idx_bookings_room` (`room_id`),
  KEY `idx_bookings_status` (`status`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `kost_rooms` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table kost_booking.bookings: ~6 rows (approximately)
INSERT INTO `bookings` (`id`, `booking_code`, `user_id`, `room_id`, `check_in`, `check_out`, `duration_months`, `total_price`, `status`, `notes`, `created_at`, `updated_at`) VALUES
	(5, 'BK-20251108130307', 3, 2, '2025-11-22', '2026-03-22', 4, 2600000.00, 'completed', '', '2025-11-08 12:03:07', NULL),
	(7, 'BK-20251108150634', 2, 1, '2025-11-12', '2026-05-12', 6, 5100000.00, 'completed', '', '2025-11-08 14:06:34', NULL),
	(8, 'BK-20251108152325', 4, 3, '2025-11-23', '2026-01-23', 2, 1800000.00, 'cancelled', '', '2025-11-08 14:23:25', NULL),
	(9, 'BK-20251108171248', 4, 3, '2025-11-24', '2026-02-24', 3, 2700000.00, 'completed', '', '2025-11-08 16:12:48', NULL),
	(10, 'BK-20251109042549', 2, 1, '2025-11-25', '2026-01-25', 2, 1700000.00, 'pending', '', '2025-11-09 03:25:49', NULL),
	(11, 'BK1768084645', 5, 1, '2026-01-20', '2026-05-20', 4, 3400000.00, 'cancelled', NULL, '2026-01-10 22:37:25', NULL),
	(12, 'BK1768147921', 6, 3, '2026-01-25', '2026-07-25', 6, 5400000.00, 'pending', NULL, '2026-01-11 16:12:01', NULL);

-- Dumping structure for table kost_booking.kost_rooms
DROP TABLE IF EXISTS `kost_rooms`;
CREATE TABLE IF NOT EXISTS `kost_rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `room_code` varchar(20) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `facilities` text DEFAULT NULL,
  `price_per_month` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('available','booked','maintenance') DEFAULT 'available',
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `room_code` (`room_code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table kost_booking.kost_rooms: ~3 rows (approximately)
INSERT INTO `kost_rooms` (`id`, `room_code`, `room_name`, `facilities`, `price_per_month`, `status`, `photo`, `created_at`, `updated_at`) VALUES
	(1, 'K001', 'Kamar A1', 'Kasur, Lemari, Meja Belajar, Kamar Mandi Dalam', 850000.00, 'available', '1767525610_kamar1.jpg', '2025-11-05 19:29:27', '2026-01-04 04:20:12'),
	(2, 'K002', 'Kamar B1', 'Kasur, Lemari, Meja Belajar, Kamar Mandi Luar', 650000.00, 'booked', '1767525749_Kamar 2.jpg', '2025-11-05 19:29:27', '2026-01-04 04:22:29'),
	(3, 'KM003', 'Kamar C1', 'Kasur, Lemari, Kamar Mandi dalam, Meja Belajar, AC', 900000.00, 'available', '1767525765_Kamar 3.jpg', '2025-11-07 07:57:21', '2026-01-04 04:22:45');

-- Dumping structure for table kost_booking.payments
DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` enum('transfer','cash','e-wallet') DEFAULT 'transfer',
  `payment_date` datetime DEFAULT NULL,
  `status` enum('unpaid','paid','refunded') DEFAULT 'unpaid',
  `receipt` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_id` (`booking_id`),
  CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table kost_booking.payments: ~4 rows (approximately)
INSERT INTO `payments` (`id`, `booking_id`, `amount`, `method`, `payment_date`, `status`, `receipt`, `created_at`, `updated_at`) VALUES
	(6, 5, 2600000.00, 'cash', '2025-11-08 20:39:32', 'paid', NULL, '2025-11-08 13:39:32', NULL),
	(8, 7, 5100000.00, 'cash', '2025-11-08 21:21:46', 'paid', NULL, '2025-11-08 14:21:46', NULL),
	(9, 9, 2700000.00, 'cash', '2025-11-08 23:16:19', 'paid', NULL, '2025-11-08 16:16:19', NULL),
	(10, 10, 1700000.00, 'cash', '2025-11-09 10:38:57', 'unpaid', NULL, '2025-11-09 03:38:57', NULL),
	(11, 12, 5400000.00, 'cash', NULL, 'unpaid', NULL, '2026-01-11 09:57:28', '2026-01-11 09:57:28');

-- Dumping structure for table kost_booking.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table kost_booking.users: ~6 rows (approximately)
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `phone`, `role`, `created_at`, `updated_at`) VALUES
	(1, 'adminmono', 'pakmono@gmail.com', '$2y$10$kZZZ8v/Xm23s10YYVDvHvesy7LSsMviYNmD/ObtMEZKL2d2RAZJKq', 'Admin Kost Pak Mono', '081234567890', 'admin', '2025-11-05 19:29:27', NULL),
	(2, 'nabil', 'nabil777@gmail.com', '$2y$10$nY83.mdbPw8dDnZK4eIp2.sQ09y5SBvVBizfE3mZZFuE5FdaGVAry', 'Nabil Afiq', '082345678901', 'user', '2025-11-05 19:29:27', NULL),
	(3, 'Farhan', 'rizalfarhan613@gmail.com', '$2y$10$ncfKiBUy3kcB2rxeLWLyP.6njQInImLCVS.wE9B/oyiGa76SOhghW', 'MUHAMMAD FARHAN RIZAL', '0895410752231', 'user', '2025-11-08 03:58:50', NULL),
	(4, 'Rizal', 'rizal999@gmailcom', '$2y$10$JVjRV4V2vmPYUkfnmHaVAenTOsOmju9uv563T4CTwheppsHB/R8yq', 'Ahmad Rizal', '082363787711', 'user', '2025-11-08 13:51:40', NULL),
	(5, 'Fahri rizal', 'fachrir742@gmail.com', '$2y$12$LmH5F/I7.xeD0Mf2fEu9muKpGVbhcJZ7tLEuU9OsdTni1NjJGZ5pC', 'Muhammad Fachri Rizal', '085261962094', 'user', '2026-01-10 20:09:44', NULL),
	(6, 'Agus Salim', 'Agus@111gmail.com', '$2y$12$O.VB.5Zvkt18I7wgqemRaO7WyuG.d/T40HK0oglSW.Zkr6L6Vi1ry', 'Agus Salim Siregar', NULL, 'user', '2026-01-11 15:43:01', NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
