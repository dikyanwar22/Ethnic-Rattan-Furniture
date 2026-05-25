-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for makanan
CREATE DATABASE IF NOT EXISTS `makanan` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `makanan`;

-- Dumping structure for table makanan.api
CREATE TABLE IF NOT EXISTS `api` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` text COLLATE utf8mb4_unicode_ci,
  `deleted` int DEFAULT '0',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.api: ~0 rows (approximately)

-- Dumping structure for table makanan.api_list
CREATE TABLE IF NOT EXISTS `api_list` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `api_id` int DEFAULT NULL,
  `nama` text COLLATE utf8mb4_unicode_ci,
  `ket_nama` text COLLATE utf8mb4_unicode_ci,
  `method` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` text COLLATE utf8mb4_unicode_ci,
  `struktural` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `permintaan` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `inputan` text COLLATE utf8mb4_unicode_ci,
  `hasil` text COLLATE utf8mb4_unicode_ci,
  `deleted` int DEFAULT '0',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.api_list: ~0 rows (approximately)

-- Dumping structure for table makanan.buyer_returns
CREATE TABLE IF NOT EXISTS `buyer_returns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `return_no` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_no` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty` int NOT NULL DEFAULT '1',
  `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `return_type` enum('refund','tukar_barang') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'refund',
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','diproses','disetujui','ditolak','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `reject_reason` text COLLATE utf8mb4_unicode_ci,
  `tracking_no` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `refund_amount` decimal(15,2) DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `submitted_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `approved_at` datetime DEFAULT NULL,
  `rejected_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_return_no` (`return_no`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_order_no` (`order_no`),
  KEY `idx_status` (`status`),
  KEY `idx_submitted_at` (`submitted_at`),
  CONSTRAINT `fk_buyer_returns_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.buyer_returns: ~0 rows (approximately)

-- Dumping structure for table makanan.buyer_return_photos
CREATE TABLE IF NOT EXISTS `buyer_return_photos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `return_id` bigint unsigned NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint unsigned DEFAULT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_return_id` (`return_id`),
  CONSTRAINT `fk_buyer_return_photos_return` FOREIGN KEY (`return_id`) REFERENCES `buyer_returns` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.buyer_return_photos: ~0 rows (approximately)

-- Dumping structure for table makanan.carousel
CREATE TABLE IF NOT EXISTS `carousel` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `image` varchar(255) DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.carousel: ~4 rows (approximately)
INSERT INTO `carousel` (`id`, `image`, `created_by`, `created_at`, `updated_at`, `updated_by`) VALUES
	(5, '1777520350_banner1.jpg', 1, '2026-04-29 20:39:10', NULL, NULL),
	(6, '1777520363_banner2.jpg', 1, '2026-04-29 20:39:23', NULL, NULL),
	(7, '1777520372_banner3.jpg', 1, '2026-04-29 20:39:32', NULL, NULL);

-- Dumping structure for table makanan.carts
CREATE TABLE IF NOT EXISTS `carts` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `guest_token` varchar(100) NOT NULL,
  `product_id` bigint NOT NULL,
  `quantity` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_guest_token` (`guest_token`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.carts: ~2 rows (approximately)
INSERT INTO `carts` (`id`, `user_id`, `guest_token`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
	(37, 1, 'guest_1777878255250_xztq2tijx', 9, 1, '2026-05-24 22:58:01', '2026-05-24 22:58:01');

-- Dumping structure for table makanan.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`,`name`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.categories: ~6 rows (approximately)
INSERT INTO `categories` (`id`, `name`, `icon`, `slug`, `created_at`) VALUES
	(1, 'Sepatu', 'fa fa-user', 'sepatu', '2026-04-28 03:32:25'),
	(2, 'Baju', 'fa fa-globe', 'baju', '2026-04-28 03:32:25'),
	(3, 'Aksesoris', 'fa fa-envelope', 'aksesoris', '2026-04-28 03:32:25'),
	(5, 'Tas', 'fa fa-user', 'tas', '2026-04-30 04:10:28'),
	(8, 'Makanan', 'fa fa-globe', 'makanan', '2026-04-30 04:13:35'),
	(9, 'Celana', 'fa fa-envelope', 'celana', '2026-04-30 04:15:03'),
	(10, 'Mainan', 'fa fa-envelope', 'mainan', '2026-04-30 04:16:34');

-- Dumping structure for table makanan.couriers
CREATE TABLE IF NOT EXISTS `couriers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.couriers: ~3 rows (approximately)
INSERT INTO `couriers` (`id`, `code`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'jne', 'JNE', 1, '2026-05-06 07:43:23', '2026-05-06 07:43:23'),
	(2, 'jnt', 'J&T', 1, '2026-05-06 07:43:23', '2026-05-06 07:43:23'),
	(3, 'sicepat', 'SiCepat', 1, '2026-05-06 07:43:23', '2026-05-06 01:19:24');

-- Dumping structure for table makanan.courier_services
CREATE TABLE IF NOT EXISTS `courier_services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `courier_id` bigint unsigned NOT NULL,
  `service` varchar(50) NOT NULL,
  `price_per_kg` int NOT NULL,
  `min_price` int DEFAULT '8000',
  `estimated_days` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_courier_id` (`courier_id`),
  CONSTRAINT `fk_courier` FOREIGN KEY (`courier_id`) REFERENCES `couriers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.courier_services: ~36 rows (approximately)
INSERT INTO `courier_services` (`id`, `courier_id`, `service`, `price_per_kg`, `min_price`, `estimated_days`, `created_at`, `updated_at`) VALUES
	(1, 1, 'REG', 10000, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(2, 1, 'YES', 15000, 10000, '1 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(3, 1, 'OKE', 8000, 8000, '3-5 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(4, 2, 'REG', 9000, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(5, 3, 'REG', 9500, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(6, 3, 'BEST', 12000, 9000, '3-5 hari', '2026-05-06 07:43:28', '2026-05-06 01:18:22'),
	(7, 1, 'REG', 10000, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(8, 1, 'YES', 15000, 10000, '1 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(9, 1, 'OKE', 8000, 8000, '3-5 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(10, 2, 'REG', 9000, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(11, 3, 'REG', 9500, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(12, 3, 'BEST', 12000, 9000, '3-5 hari', '2026-05-06 07:43:28', '2026-05-06 01:18:32'),
	(13, 1, 'REG', 10000, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(14, 1, 'YES', 15000, 10000, '1 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(15, 1, 'OKE', 8000, 8000, '3-5 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(16, 2, 'REG', 9000, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(17, 3, 'REG', 9500, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(18, 3, 'BEST', 12000, 9000, '3-5 hari', '2026-05-06 07:43:28', '2026-05-06 01:18:39'),
	(19, 1, 'REG', 10000, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(20, 1, 'YES', 15000, 10000, '1 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(21, 1, 'OKE', 8000, 8000, '3-5 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(22, 2, 'REG', 9000, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(23, 3, 'REG', 9500, 8000, '2-3 hari', '2026-05-06 07:43:28', '2026-05-06 07:47:25'),
	(24, 3, 'BEST', 12000, 9000, '3-5 hari', '2026-05-06 07:43:28', '2026-05-06 01:18:50'),
	(25, 1, 'REG', 10000, 8000, '2-3 hari', '2026-05-06 07:43:29', '2026-05-06 07:47:25'),
	(26, 1, 'YES', 15000, 10000, '1 hari', '2026-05-06 07:43:29', '2026-05-06 07:47:25'),
	(27, 1, 'OKE', 8000, 8000, '3-5 hari', '2026-05-06 07:43:29', '2026-05-06 07:47:25'),
	(28, 2, 'REG', 9000, 8000, '2-3 hari', '2026-05-06 07:43:29', '2026-05-06 07:47:25'),
	(29, 3, 'REG', 9500, 8000, '2-3 hari', '2026-05-06 07:43:29', '2026-05-06 07:47:25'),
	(30, 3, 'BEST', 12000, 9000, '3-5 hari', '2026-05-06 07:43:29', '2026-05-06 01:18:58'),
	(31, 1, 'REG', 10000, 8000, '2-3 hari', '2026-05-06 07:43:29', '2026-05-06 07:47:25'),
	(32, 1, 'YES', 15000, 10000, '1 hari', '2026-05-06 07:43:29', '2026-05-06 07:47:25'),
	(33, 1, 'OKE', 8000, 8000, '3-5 hari', '2026-05-06 07:43:29', '2026-05-06 07:47:25'),
	(34, 2, 'REG', 9000, 8000, '2-3 hari', '2026-05-06 07:43:29', '2026-05-06 07:47:25'),
	(35, 3, 'REG', 9500, 8000, '2-3 hari', '2026-05-06 07:43:29', '2026-05-06 07:47:25'),
	(36, 3, 'BEST', 12000, 9000, '3-5hari', '2026-05-06 07:43:29', '2026-05-06 01:19:12');

-- Dumping structure for table makanan.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table makanan.level
CREATE TABLE IF NOT EXISTS `level` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `updated_username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.level: ~0 rows (approximately)
INSERT INTO `level` (`id`, `nama`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator', 0, 1, NULL, NULL, NULL, NULL, NULL);

-- Dumping structure for table makanan.menu
CREATE TABLE IF NOT EXISTS `menu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uri` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe` enum('dropdown','menu') COLLATE utf8mb4_unicode_ci DEFAULT 'dropdown',
  `level_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `updated_username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `menu_uri_unique` (`uri`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.menu: ~2 rows (approximately)
INSERT INTO `menu` (`id`, `nama`, `icon`, `uri`, `tipe`, `level_id`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
	(1, 'Product', 'fa fa-box', 'product', 'dropdown', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:35:16', '2026-04-28 02:28:51'),
	(2, 'Setting', 'fas fa-gears', 'setting', 'dropdown', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-28 02:28:34', '2026-04-29 21:24:25'),
	(3, 'Dashboard', 'fa fa-dashboard', 'dashboard', 'menu', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-30 00:24:25', '2026-04-30 00:24:45'),
	(4, 'Orders', 'fa fa-dollar', 'orders', 'menu', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-05-04 06:23:11', '2026-05-06 09:07:11'),
	(5, 'Users', 'fa fa-user', 'users', 'menu', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-05-06 08:57:34', '2026-05-06 08:57:42'),
	(6, 'Return', 'fa fa-list', 'return_goods', 'menu', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-05-14 18:07:27', '2026-05-14 18:07:39');

-- Dumping structure for table makanan.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_resets_table', 1),
	(3, '2016_06_01_000001_create_oauth_auth_codes_table', 1),
	(4, '2016_06_01_000002_create_oauth_access_tokens_table', 1),
	(5, '2016_06_01_000003_create_oauth_refresh_tokens_table', 1),
	(6, '2016_06_01_000004_create_oauth_clients_table', 1),
	(7, '2016_06_01_000005_create_oauth_personal_access_clients_table', 1),
	(8, '2019_08_19_000000_create_failed_jobs_table', 1),
	(9, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(10, '2021_05_09_134700_create_products_table', 1),
	(11, '2023_11_21_120815_create_menu_table', 1),
	(12, '2023_11_21_120816_create_sub_menu_table', 1),
	(13, '2023_11_24_120816_create_level_table', 1),
	(14, '2024_01_22_040718_create_documentations_table', 1),
	(15, '2024_01_22_043501_create_api_list', 1);

-- Dumping structure for table makanan.notifications
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `icon` varchar(100) NOT NULL DEFAULT 'fas fa-bell',
  `icon_type` enum('success','info','warning','danger','primary') NOT NULL DEFAULT 'info',
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.notifications: ~50 rows (approximately)
INSERT INTO `notifications` (`id`, `user_id`, `icon`, `icon_type`, `title`, `description`, `is_read`, `created_at`, `updated_at`) VALUES
	(1, 1, 'fas fa-check-circle', 'success', 'Pesanan Berhasil Diproses', 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.', 1, '2026-05-25 05:37:34', '2026-05-24 23:11:02'),
	(2, 1, 'fas fa-shipping-fast', 'info', 'Paket Dalam Pengiriman', 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.', 1, '2026-05-25 04:07:34', '2026-05-24 23:11:02'),
	(3, 1, 'fas fa-gift', 'warning', 'Promo Spesial untuk Anda!', 'Dapatkan diskon hingga 50% untuk semua produk. Promo berlaku hingga akhir bulan ini.', 1, '2026-05-25 01:07:34', '2026-05-24 23:11:02'),
	(4, 1, 'fas fa-star', 'primary', 'Berikan Ulasan Produk', 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.', 1, '2026-05-24 06:07:34', '2026-05-24 23:11:02'),
	(5, 1, 'fas fa-exclamation-triangle', 'danger', 'Pembayaran Segera Berakhir', 'Pesanan #ORD-20260510-002 akan dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.', 1, '2026-05-24 22:07:34', '2026-05-24 23:11:02'),
	(6, 1, 'fas fa-money-bill-wave', 'success', 'Dana Dikembalikan', 'Pengembalian dana pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.', 1, '2026-05-23 06:07:34', '2026-05-24 23:11:02'),
	(7, 1, 'fas fa-box', 'info', 'Paket Telah Tiba', 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!', 1, '2026-05-22 06:07:34', '2026-05-24 23:11:02'),
	(8, 1, 'fas fa-tag', 'warning', 'Flash Sale Malam Ini!', 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial.', 1, '2026-05-21 06:07:34', '2026-05-24 23:11:02'),
	(9, 1, 'fas fa-comment-dots', 'primary', 'Pesan Baru dari Penjual', 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.', 1, '2026-05-20 06:07:34', '2026-05-24 23:11:02'),
	(10, 1, 'fas fa-trophy', 'success', 'Selamat! Anda Mendapat Voucher', 'Anda mendapatkan voucher belanja senilai Rp 50.000 untuk pembelian berikutnya.', 1, '2026-05-19 06:07:34', '2026-05-24 23:11:02'),
	(11, 1, 'fas fa-check-circle', 'success', 'Pesanan Berhasil Diproses', 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.', 1, '2026-05-25 05:37:34', '2026-05-24 23:11:02'),
	(12, 1, 'fas fa-shipping-fast', 'info', 'Paket Dalam Pengiriman', 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.', 1, '2026-05-25 04:07:34', '2026-05-24 23:11:02'),
	(13, 1, 'fas fa-gift', 'warning', 'Promo Spesial untuk Anda!', 'Dapatkan diskon hingga 50% untuk semua produk. Promo berlaku hingga akhir bulan ini.', 1, '2026-05-25 01:07:34', '2026-05-24 23:11:02'),
	(14, 1, 'fas fa-star', 'primary', 'Berikan Ulasan Produk', 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.', 1, '2026-05-24 06:07:34', '2026-05-24 23:11:02'),
	(15, 1, 'fas fa-exclamation-triangle', 'danger', 'Pembayaran Segera Berakhir', 'Pesanan #ORD-20260510-002 akan dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.', 1, '2026-05-24 22:07:34', '2026-05-24 23:11:02'),
	(16, 1, 'fas fa-money-bill-wave', 'success', 'Dana Dikembalikan', 'Pengembalian dana pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.', 1, '2026-05-23 06:07:34', '2026-05-24 23:11:02'),
	(17, 1, 'fas fa-box', 'info', 'Paket Telah Tiba', 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!', 1, '2026-05-22 06:07:34', '2026-05-24 23:11:02'),
	(18, 1, 'fas fa-tag', 'warning', 'Flash Sale Malam Ini!', 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial.', 1, '2026-05-21 06:07:34', '2026-05-24 23:11:02'),
	(19, 1, 'fas fa-comment-dots', 'primary', 'Pesan Baru dari Penjual', 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.', 1, '2026-05-20 06:07:34', '2026-05-24 23:11:02'),
	(20, 1, 'fas fa-trophy', 'success', 'Selamat! Anda Mendapat Voucher', 'Anda mendapatkan voucher belanja senilai Rp 50.000 untuk pembelian berikutnya.', 1, '2026-05-19 06:07:34', '2026-05-24 23:11:02'),
	(21, 1, 'fas fa-check-circle', 'success', 'Pesanan Berhasil Diproses', 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.', 1, '2026-05-25 05:37:34', '2026-05-24 23:11:02'),
	(22, 1, 'fas fa-shipping-fast', 'info', 'Paket Dalam Pengiriman', 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.', 1, '2026-05-25 04:07:34', '2026-05-24 23:11:02'),
	(23, 1, 'fas fa-gift', 'warning', 'Promo Spesial untuk Anda!', 'Dapatkan diskon hingga 50% untuk semua produk. Promo berlaku hingga akhir bulan ini.', 1, '2026-05-25 01:07:34', '2026-05-24 23:11:02'),
	(24, 1, 'fas fa-star', 'primary', 'Berikan Ulasan Produk', 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.', 1, '2026-05-24 06:07:34', '2026-05-24 23:11:02'),
	(25, 1, 'fas fa-exclamation-triangle', 'danger', 'Pembayaran Segera Berakhir', 'Pesanan #ORD-20260510-002 akan dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.', 1, '2026-05-24 22:07:34', '2026-05-24 23:11:02'),
	(26, 1, 'fas fa-money-bill-wave', 'success', 'Dana Dikembalikan', 'Pengembalian dana pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.', 1, '2026-05-23 06:07:34', '2026-05-24 23:11:02'),
	(27, 1, 'fas fa-box', 'info', 'Paket Telah Tiba', 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!', 1, '2026-05-22 06:07:34', '2026-05-24 23:11:02'),
	(28, 1, 'fas fa-tag', 'warning', 'Flash Sale Malam Ini!', 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial.', 1, '2026-05-21 06:07:34', '2026-05-24 23:11:02'),
	(29, 1, 'fas fa-comment-dots', 'primary', 'Pesan Baru dari Penjual', 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.', 1, '2026-05-20 06:07:34', '2026-05-24 23:11:02'),
	(30, 1, 'fas fa-trophy', 'success', 'Selamat! Anda Mendapat Voucher', 'Anda mendapatkan voucher belanja senilai Rp 50.000 untuk pembelian berikutnya.', 1, '2026-05-19 06:07:34', '2026-05-24 23:11:02'),
	(31, 1, 'fas fa-check-circle', 'success', 'Pesanan Berhasil Diproses', 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.', 1, '2026-05-25 05:37:35', '2026-05-24 23:11:02'),
	(32, 1, 'fas fa-shipping-fast', 'info', 'Paket Dalam Pengiriman', 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.', 1, '2026-05-25 04:07:35', '2026-05-24 23:11:02'),
	(33, 1, 'fas fa-gift', 'warning', 'Promo Spesial untuk Anda!', 'Dapatkan diskon hingga 50% untuk semua produk. Promo berlaku hingga akhir bulan ini.', 1, '2026-05-25 01:07:35', '2026-05-24 23:11:02'),
	(34, 1, 'fas fa-star', 'primary', 'Berikan Ulasan Produk', 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.', 1, '2026-05-24 06:07:35', '2026-05-24 23:11:02'),
	(35, 1, 'fas fa-exclamation-triangle', 'danger', 'Pembayaran Segera Berakhir', 'Pesanan #ORD-20260510-002 akan dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.', 1, '2026-05-24 22:07:35', '2026-05-24 23:11:02'),
	(36, 1, 'fas fa-money-bill-wave', 'success', 'Dana Dikembalikan', 'Pengembalian dana pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.', 1, '2026-05-23 06:07:35', '2026-05-24 23:11:02'),
	(37, 1, 'fas fa-box', 'info', 'Paket Telah Tiba', 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!', 1, '2026-05-22 06:07:35', '2026-05-24 23:11:02'),
	(38, 1, 'fas fa-tag', 'warning', 'Flash Sale Malam Ini!', 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial.', 1, '2026-05-21 06:07:35', '2026-05-24 23:11:02'),
	(39, 1, 'fas fa-comment-dots', 'primary', 'Pesan Baru dari Penjual', 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.', 1, '2026-05-20 06:07:35', '2026-05-24 23:11:02'),
	(40, 1, 'fas fa-trophy', 'success', 'Selamat! Anda Mendapat Voucher', 'Anda mendapatkan voucher belanja senilai Rp 50.000 untuk pembelian berikutnya.', 1, '2026-05-19 06:07:35', '2026-05-24 23:11:02'),
	(41, 1, 'fas fa-check-circle', 'success', 'Pesanan Berhasil Diproses', 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.', 1, '2026-05-25 05:37:35', '2026-05-24 23:11:02'),
	(42, 1, 'fas fa-shipping-fast', 'info', 'Paket Dalam Pengiriman', 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.', 1, '2026-05-25 04:07:35', '2026-05-24 23:11:02'),
	(43, 1, 'fas fa-gift', 'warning', 'Promo Spesial untuk Anda!', 'Dapatkan diskon hingga 50% untuk semua produk. Promo berlaku hingga akhir bulan ini.', 1, '2026-05-25 01:07:35', '2026-05-24 23:11:02'),
	(44, 1, 'fas fa-star', 'primary', 'Berikan Ulasan Produk', 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.', 1, '2026-05-24 06:07:35', '2026-05-24 23:11:02'),
	(45, 1, 'fas fa-exclamation-triangle', 'danger', 'Pembayaran Segera Berakhir', 'Pesanan #ORD-20260510-002 akan dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.', 1, '2026-05-24 22:07:35', '2026-05-24 23:11:02'),
	(46, 1, 'fas fa-money-bill-wave', 'success', 'Dana Dikembalikan', 'Pengembalian dana pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.', 1, '2026-05-23 06:07:35', '2026-05-24 23:11:02'),
	(47, 1, 'fas fa-box', 'info', 'Paket Telah Tiba', 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!', 1, '2026-05-22 06:07:35', '2026-05-24 23:11:02'),
	(48, 1, 'fas fa-tag', 'warning', 'Flash Sale Malam Ini!', 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial.', 1, '2026-05-21 06:07:35', '2026-05-24 23:11:02'),
	(49, 1, 'fas fa-comment-dots', 'primary', 'Pesan Baru dari Penjual', 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.', 1, '2026-05-20 06:07:35', '2026-05-24 23:11:02'),
	(50, 1, 'fas fa-trophy', 'success', 'Selamat! Anda Mendapat Voucher', 'Anda mendapatkan voucher belanja senilai Rp 50.000 untuk pembelian berikutnya.', 1, '2026-05-19 06:07:35', '2026-05-24 23:11:02');

-- Dumping structure for table makanan.oauth_access_tokens
CREATE TABLE IF NOT EXISTS `oauth_access_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `client_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_access_tokens_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.oauth_access_tokens: ~0 rows (approximately)

-- Dumping structure for table makanan.oauth_auth_codes
CREATE TABLE IF NOT EXISTS `oauth_auth_codes` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_auth_codes_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.oauth_auth_codes: ~0 rows (approximately)

-- Dumping structure for table makanan.oauth_clients
CREATE TABLE IF NOT EXISTS `oauth_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_clients_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.oauth_clients: ~0 rows (approximately)

-- Dumping structure for table makanan.oauth_personal_access_clients
CREATE TABLE IF NOT EXISTS `oauth_personal_access_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.oauth_personal_access_clients: ~0 rows (approximately)

-- Dumping structure for table makanan.oauth_refresh_tokens
CREATE TABLE IF NOT EXISTS `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.oauth_refresh_tokens: ~0 rows (approximately)

-- Dumping structure for table makanan.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `order_code` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `guest_token` varchar(100) DEFAULT NULL,
  `customer_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `customer_phone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `total_price` bigint DEFAULT NULL,
  `customer_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `province` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `village` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `location_type` varchar(10) DEFAULT NULL,
  `courier` varchar(50) DEFAULT NULL,
  `courier_service` varchar(50) DEFAULT NULL,
  `shipping_cost` bigint DEFAULT '0',
  `status` enum('pending','confirmed','shipping','delivered','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_code` (`order_code`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.orders: ~8 rows (approximately)
INSERT INTO `orders` (`id`, `user_id`, `order_code`, `guest_token`, `customer_name`, `customer_phone`, `notes`, `total_price`, `customer_address`, `province`, `city`, `district`, `village`, `postal_code`, `location_type`, `courier`, `courier_service`, `shipping_cost`, `status`, `created_at`, `updated_at`) VALUES
	(1, NULL, 'ORD-20260504-013FE', 'guest_1777878255250_xztq2tijx', 'Diky Anwar', '0893023278', 'Gapura BTN GKBI', 300000, 'Ds Plumbon Kec Plumbon Kab Cirebon', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'delivered', '2026-05-04 00:17:51', '2026-05-04 07:01:49'),
	(2, NULL, 'ORD-20260505-1A8BD', 'guest_1777878255250_xztq2tijx', 'Hadi Anwar', '089302327823', 'GKBI Plumbon', 100000, 'Plumbon Cirebon', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'delivered', '2026-05-04 19:29:41', '2026-05-04 19:59:58'),
	(3, NULL, 'ORD-20260505-DEB77', 'guest_1777878255250_xztq2tijx', 'Epak', '0873523723823', 'warna merah uk L', 400000, 'Gempol Cirebon', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'delivered', '2026-05-04 20:01:48', '2026-05-04 20:02:37'),
	(4, NULL, 'ORD-20260506-08AAA', 'guest_1777878255250_xztq2tijx', 'Diky Anwar', '0893023278323', 'warna kuning', 100000, 'plumbon', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 'pending', '2026-05-05 18:13:17', '2026-05-06 01:13:17'),
	(5, NULL, 'ORD-20260506-61EA8', 'guest_1777878255250_xztq2tijx', 'Arif Budiman', '0893023278434', NULL, 576000, 'ciwaru kuningan', '32', '3208', '3208060', '3208060014', '45155', 'KOST', 'sicepat', 'REG', 76000, 'pending', '2026-05-06 00:03:47', '2026-05-06 07:03:47'),
	(6, 1, 'ORD-20260514-CA4CD', 'guest_1777878255250_xztq2tijx', 'hesda pranto', '08930233637989', 'ukuran L', 448000, 'kongsijaya Indramayu', '32', '3212', '3212070', '3212070012', '45155', 'RUMAH', 'jne', 'OKE', 48000, 'delivered', '2026-05-14 07:47:43', '2026-05-14 08:03:24'),
	(7, 1, 'ORD-20260516-7B1D5', 'guest_1777878255250_xztq2tijx', 'Nama Penerima', '0813782378293', 'GKBI Plumbon', 130000, 'Jl lohbener lama, Ds Lohbener Kec Loh Bener Kab Indramayu - Jawa Barat', '32', '3212', '3212170', '3212170009', '45155', 'Perumahan', 'jne', 'YES', 30000, 'pending', '2026-05-15 17:48:46', '2026-05-16 00:48:46'),
	(8, 1, 'ORD-20260516-A3FD9', 'guest_1777878255250_xztq2tijx', 'Diky Anwar', '0893023278', 'warna merah uk L', 116000, 'Kelurahan Marok Kecil, Kecamatan Singkep Selatan, Kab Lingga - Kepulauan Riau', '21', '2104', '2104021', '2104021002', '45153', 'Bengkel', 'jne', 'OKE', 16000, 'pending', '2026-05-15 17:51:54', '2026-05-16 00:51:54'),
	(9, 1, 'ORD-20260516-0206B', 'guest_1777878255250_xztq2tijx', 'Yayah Supiyana', '08093287382', NULL, 130000, 'Getasan', '32', '3209', '3209141', '3209141004', '45155', 'Rumah', 'jne', 'YES', 30000, 'pending', '2026-05-15 21:27:41', '2026-05-16 04:27:41'),
	(10, 1, 'ORD-20260519-DC0FE', 'guest_1777878255250_xztq2tijx', 'Diky', '0893023278323', NULL, 124000, 'Jalan Sampora Cilimus Kuningan', '32', '3208', '3208170', '3208170021', '45157', 'Rumah', 'sicepat', 'BEST', 24000, 'pending', '2026-05-19 00:18:36', '2026-05-19 07:18:36');

-- Dumping structure for table makanan.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `order_id` bigint NOT NULL,
  `product_id` bigint NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `product_cover` varchar(255) DEFAULT NULL,
  `price` bigint NOT NULL,
  `quantity` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.order_items: ~9 rows (approximately)
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_cover`, `price`, `quantity`) VALUES
	(1, 1, 6, 'Sepatu bagus', 'http://127.0.0.1:8000/uploads/product/1777364048_0.jpeg', 150000, 2),
	(2, 2, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 1),
	(3, 3, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 4),
	(4, 4, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 1),
	(5, 5, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 2),
	(6, 5, 6, 'Sepatu bagus', 'http://127.0.0.1:8000/uploads/product/1777364048_0.jpeg', 150000, 2),
	(7, 6, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 4),
	(8, 7, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 1),
	(9, 8, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 1),
	(10, 9, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 1),
	(11, 10, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 1);

-- Dumping structure for table makanan.order_trackings
CREATE TABLE IF NOT EXISTS `order_trackings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `actor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.order_trackings: ~13 rows (approximately)
INSERT INTO `order_trackings` (`id`, `order_id`, `status`, `title`, `description`, `actor`, `created_at`, `updated_at`) VALUES
	(1, 1, 'confirmed', 'Pesanan Dikonfirmasi', 'Pesanan telah dikonfirmasi oleh admin dan sedang diproses.', 'Admin', '2026-05-04 06:57:08', '2026-05-04 06:57:08'),
	(2, 1, 'shipping', 'Barang Dikirim', 'Barang telah dikemas dan sedang dalam perjalanan ke alamat pembeli.', 'Admin', '2026-05-04 07:00:57', '2026-05-04 07:00:57'),
	(3, 1, 'delivered', 'Barang Diterima', 'Barang telah diterima oleh pembeli. Transaksi selesai.', 'Admin', '2026-05-04 07:01:49', '2026-05-04 07:01:49'),
	(4, 2, 'confirmed', 'Pesanan Dikonfirmasi', 'Barang dikirim via JNT', 'Admin', '2026-05-04 19:58:19', '2026-05-04 19:58:19'),
	(5, 2, 'cancelled', 'Pesanan Dibatalkan', 'Pesanan telah dibatalkan.', 'Admin', '2026-05-04 19:58:51', '2026-05-04 19:58:51'),
	(6, 2, 'shipping', 'Barang Dikirim', 'Barang telah dikemas dan sedang dalam perjalanan ke alamat pembeli.', 'Admin', '2026-05-04 19:59:42', '2026-05-04 19:59:42'),
	(7, 2, 'delivered', 'Barang Diterima', 'Barang telah diterima oleh pembeli. Transaksi selesai.', 'Admin', '2026-05-04 19:59:58', '2026-05-04 19:59:58'),
	(8, 3, 'confirmed', 'Pesanan Dikonfirmasi', 'barang dikirim dengan JNT', 'Admin', '2026-05-04 20:02:18', '2026-05-04 20:02:18'),
	(9, 3, 'shipping', 'Barang Dikirim', 'Barang telah dikemas dan sedang dalam perjalanan ke alamat pembeli.', 'Admin', '2026-05-04 20:02:31', '2026-05-04 20:02:31'),
	(10, 3, 'delivered', 'Barang Diterima', 'Barang telah diterima oleh pembeli. Transaksi selesai.', 'Admin', '2026-05-04 20:02:37', '2026-05-04 20:02:37'),
	(11, 6, 'confirmed', 'Pesanan Dikonfirmasi', 'JNE', 'Admin', '2026-05-14 07:56:46', '2026-05-14 07:56:46'),
	(12, 6, 'shipping', 'Barang Dikirim', 'Barang telah dikemas dan sedang dalam perjalanan ke alamat pembeli.', 'Admin', '2026-05-14 07:58:08', '2026-05-14 07:58:08');

-- Dumping structure for table makanan.password_resets
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.password_resets: ~0 rows (approximately)

-- Dumping structure for table makanan.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.personal_access_tokens: ~0 rows (approximately)

-- Dumping structure for table makanan.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `category_id` bigint DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(180) DEFAULT NULL,
  `description` text,
  `price` decimal(12,2) NOT NULL,
  `price_discount` decimal(12,2) DEFAULT NULL,
  `stock` int DEFAULT '0',
  `is_preorder` tinyint(1) DEFAULT '0',
  `weight` int DEFAULT '0' COMMENT 'gram',
  `rating` decimal(20,6) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.products: ~5 rows (approximately)
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `price_discount`, `stock`, `is_preorder`, `weight`, `rating`, `created_at`, `updated_at`) VALUES
	(5, 2, 'Baju Claudy black sweet', 'baju-claudy-black-sweet', '<p>pre order</p>', 150000.00, 100000.00, 21, 0, 1300, 3.000000, '2026-04-28 00:01:36', '2026-04-29 20:36:43'),
	(6, 2, 'Sepatu bagus', 'sepatu-bagus', '<p>sepatu ini bagus dan keren yo</p>', 200000.00, 150000.00, 28, 0, 2600, 4.000000, '2026-04-28 01:14:08', '2026-05-06 03:02:08'),
	(7, 2, 'Baju murah', 'baju-murah', '<p>baju yang sangat bagus</p>', 50000.00, 40000.00, 50, 0, 15, 5.000000, '2026-05-17 18:10:39', '2026-05-17 18:10:39'),
	(8, 2, 'Baju keren', 'baju-keren', '<p>baju yang sangat bagus</p>', 70000.00, 65000.00, 50, 0, 50, 1.000000, '2026-05-17 18:11:32', '2026-05-17 18:11:32'),
	(9, 2, 'Baju anak-anak', 'baju-anak-anak', '<p>Baju anak anak</p>', 80000.00, 75000.00, 70, 0, 50, 2.500000, '2026-05-17 18:13:12', '2026-05-20 09:13:52');

-- Dumping structure for table makanan.product_campaigns
CREATE TABLE IF NOT EXISTS `product_campaigns` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `type` enum('flash_sale','popular','terlaris','promo') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.product_campaigns: ~4 rows (approximately)
INSERT INTO `product_campaigns` (`id`, `name`, `type`, `is_active`, `start_date`, `end_date`, `created_at`, `updated_at`) VALUES
	(1, 'Flash Sale April - Mei', 'flash_sale', 1, '2026-04-28 10:32:00', '2026-05-31 10:32:00', '2026-04-28 03:32:41', '2026-05-18 19:36:33'),
	(2, 'Produk Populer', 'popular', 1, NULL, NULL, '2026-04-28 03:32:41', '2026-05-18 19:36:31'),
	(3, 'Paling Laris', 'terlaris', 1, NULL, NULL, '2026-05-18 03:26:24', '2026-05-18 19:36:31'),
	(4, 'Promo Bulan ini', 'promo', 1, NULL, NULL, '2026-05-18 19:25:11', '2026-05-18 20:04:02');

-- Dumping structure for table makanan.product_campaign_items
CREATE TABLE IF NOT EXISTS `product_campaign_items` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `product_id` bigint NOT NULL,
  `campaign_id` bigint NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_campaign_product` (`product_id`),
  KEY `fk_campaign` (`campaign_id`),
  CONSTRAINT `fk_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `product_campaigns` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_campaign_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.product_campaign_items: ~5 rows (approximately)
INSERT INTO `product_campaign_items` (`id`, `product_id`, `campaign_id`) VALUES
	(11, 5, 2),
	(16, 6, 1),
	(17, 7, 2),
	(18, 8, 2),
	(23, 9, 3);

-- Dumping structure for table makanan.product_images
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `product_id` bigint NOT NULL,
  `image_url` text NOT NULL,
  `is_primary` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_images_product` (`product_id`),
  CONSTRAINT `fk_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.product_images: ~9 rows (approximately)
INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `is_primary`, `created_at`) VALUES
	(18, 5, 'uploads/product/1777359696_0.jpeg', 1, '2026-04-28 00:01:36'),
	(19, 5, 'uploads/product/1777359709_0.png', 0, '2026-04-28 00:01:49'),
	(20, 5, 'uploads/product/1777359717_0.jpeg', 0, '2026-04-28 00:01:57'),
	(22, 6, 'uploads/product/1777364048_0.jpeg', 1, '2026-04-28 01:14:08'),
	(23, 5, 'uploads/product/1777520203_0.jpg', 0, '2026-04-29 20:36:43'),
	(24, 6, 'uploads/product/1777520508_0.png', 0, '2026-04-29 20:41:48'),
	(25, 6, 'uploads/product/1777520517_0.jpg', 0, '2026-04-29 20:41:57'),
	(26, 7, 'uploads/product/1779066639_0.jpg', 1, '2026-05-17 18:10:39'),
	(27, 8, 'uploads/product/1779066692_0.jpg', 1, '2026-05-17 18:11:32'),
	(28, 9, 'uploads/product/1779066792_0.jpeg', 1, '2026-05-17 18:13:12');

-- Dumping structure for table makanan.returns
CREATE TABLE IF NOT EXISTS `returns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `return_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'RTN-YYYYMMDD-XXX',
  `order_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nomor pesanan referensi',
  `user_id` bigint unsigned NOT NULL COMMENT 'FK ke tabel users',
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qty` smallint NOT NULL DEFAULT '1',
  `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `jenis_kembali` enum('refund','tukar_barang') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'refund',
  `alasan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','diproses','disetujui','ditolak','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `alasan_tolak` text COLLATE utf8mb4_unicode_ci COMMENT 'Diisi admin jika ditolak',
  `dana_kembali` decimal(15,2) DEFAULT NULL COMMENT 'Nominal dana yang dikembalikan',
  `nomor_resi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Resi pengiriman barang balik',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `return_code` (`return_code`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.returns: ~8 rows (approximately)
INSERT INTO `returns` (`id`, `return_code`, `order_id`, `user_id`, `product_name`, `qty`, `price`, `jenis_kembali`, `alasan`, `keterangan`, `status`, `alasan_tolak`, `dana_kembali`, `nomor_resi`, `created_at`, `updated_at`) VALUES
	(1, 'RTN-20260515-89325', 'ORD-20260514-CA4CD', 1, 'barang abang', 1, 5000.00, 'tukar_barang', 'Produk rusak/cacat', 'kirimkan barang', 'selesai', NULL, NULL, '743984934839', '2026-05-14 18:01:29', '2026-05-15 01:48:52'),
	(2, 'RTN-20260515-06174', 'ORD-20260514-CA4CD44', 1, 'barang emas', 1, 5000.00, 'tukar_barang', 'Produk rusak/cacat', 'saya minta return', 'ditolak', 'barang ini normal tidak ada kerusakan apapun', NULL, NULL, '2026-05-14 18:44:07', '2026-05-15 01:49:00'),
	(3, 'RTN-20260515-DB715', 'ORD-20260514-CA4CD4343', 1, 'berlian permata', 1, 5000.00, 'tukar_barang', 'Produk rusak/cacat', 'saya ingin tukar barang', 'diproses', NULL, NULL, '792392832', '2026-05-14 18:46:01', '2026-05-14 18:50:17'),
	(4, 'RTN-20260515-83F19', 'ORD-20260514-CA4CDw', 1, 'celana', 1, 5000.00, 'tukar_barang', 'Lainnya', 'saya mau tukar', 'pending', NULL, NULL, NULL, '2026-05-14 18:47:08', '2026-05-15 01:49:01'),
	(5, 'RTN-20260515-4E29B', 'ORD-20260514-CA4CDddd', 1, 'celana dalam', 1, 0.00, 'tukar_barang', 'Produk rusak/cacat', 'barang bagus', 'pending', NULL, NULL, NULL, '2026-05-14 18:55:34', '2026-05-14 18:55:34'),
	(6, 'RTN-20260515-ACCAD', 'ORD-20260514-CA4CD44d', 1, 'mutiara dari timu', 1, 35000.00, 'tukar_barang', 'Ukuran tidak sesuai', 'saya ingin tukar barang', 'disetujui', NULL, NULL, '434343', '2026-05-14 19:11:51', '2026-05-14 19:21:28'),
	(7, 'RTN-20260515-4BBEE', 'ORD-20260514-CAxxx', 1, 'sayur mayur', 1, 45000.00, 'tukar_barang', 'Produk tidak berfungsi', 'saya ingin tukar', 'selesai', NULL, NULL, NULL, '2026-05-14 19:24:10', '2026-05-14 19:24:27'),
	(8, 'RTN-20260515-88DFD', 'HTG9834390', 1, 'Barang Kemarin', 1, 75000.00, 'refund', 'Produk rusak/cacat', 'balikin', 'selesai', NULL, NULL, '797949850803', '2026-05-14 19:25:14', '2026-05-14 19:26:57');

-- Dumping structure for table makanan.return_images
CREATE TABLE IF NOT EXISTS `return_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `return_id` bigint unsigned NOT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Relatif dari public/',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_return_images_return` (`return_id`),
  CONSTRAINT `fk_return_images_return` FOREIGN KEY (`return_id`) REFERENCES `returns` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.return_images: ~8 rows (approximately)
INSERT INTO `return_images` (`id`, `return_id`, `file_path`, `created_at`) VALUES
	(1, 1, 'uploads/return/1/1778806889_6a0670699e011.png', '2026-05-14 18:01:29'),
	(2, 2, 'uploads/return/2/1778809447_6a067a67088d9.jpeg', '2026-05-14 18:44:07'),
	(3, 3, 'uploads/return/3/1778809561_6a067ad9de9fa.jpg', '2026-05-14 18:46:01'),
	(4, 4, 'uploads/return/4/1778809628_6a067b1c86d77.jpeg', '2026-05-14 18:47:08'),
	(5, 5, 'uploads/return/RTN-20260515-4E29B_1778810134_6a067d165043c.png', '2026-05-14 18:55:34'),
	(6, 6, 'uploads/return/RTN-20260515-ACCAD_1778811111_6a0680e7af718.jpeg', '2026-05-14 19:11:51'),
	(7, 7, 'uploads/return/RTN-20260515-4BBEE_1778811850_6a0683ca4ec7a.png', '2026-05-14 19:24:10'),
	(8, 8, 'uploads/return/RTN-20260515-88DFD_1778811914_6a06840a8b542.jpg', '2026-05-14 19:25:14');

-- Dumping structure for table makanan.sub_menu
CREATE TABLE IF NOT EXISTS `sub_menu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `menu_id` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `icon` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uri` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `updated_username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sub_menu_uri_unique` (`uri`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.sub_menu: ~2 rows (approximately)
INSERT INTO `sub_menu` (`id`, `menu_id`, `nama`, `icon`, `uri`, `level_id`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
	(1, '1', 'Kategori', 'fa fa-envelope', 'category', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:35:49', '2026-04-27 20:36:03'),
	(2, '1', 'Item', 'fa fa-folder-open', 'items', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:36:49', '2026-04-27 20:37:03'),
	(3, '2', 'Carousel', 'fa fa-image', 'carousel', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-28 02:29:14', '2026-04-28 02:29:21'),
	(4, '2', 'Campaign', 'fa fa-globe', 'campaign', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-29 21:23:16', '2026-05-18 19:23:33'),
	(5, '2', 'Couriers', 'fa fa-globe', 'courier', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-05-06 01:13:17', '2026-05-06 01:13:22');

-- Dumping structure for table makanan.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` enum('1','2') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '2' COMMENT '1=Laki-laki, 2=Perempuan',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level_id` int DEFAULT NULL,
  `avatar` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `province` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `village` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` enum('0','1') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.users: ~10 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `gender`, `email_verified_at`, `phone`, `password`, `level_id`, `avatar`, `province`, `city`, `district`, `village`, `postal_code`, `address`, `remember_token`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Diky Anwar', 'dikyanwar22@gmail.com', '1', NULL, '08932932932', '$2y$10$ifLfJG9lCDXA9oNI.CugkeiSl8gxgu61iArAeqBf1Qu6f5N/mopdm', 1, '1778724360_1.png', '32', '3208', '3208060', '3208060014', '45155', 'plumbon cirebon jawa barat', NULL, '1', '2026-01-10 16:39:16', '2026-05-14 07:07:16'),
	(2, 'Hesda', 'hesda@gmail.com', '1', NULL, NULL, '$2y$10$ifLfJG9lCDXA9oNI.CugkeiSl8gxgu61iArAeqBf1Qu6f5N/mopdm', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-01-10 16:39:16', '2026-05-15 16:45:17'),
	(3, 'Samari', 'samari@gmail.com', '1', NULL, NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '2026-01-10 16:39:16', '2026-05-06 18:27:52'),
	(4, 'Indra', 'indra@gmail.com', '1', NULL, NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(5, 'Lila', 'lila@gmail.com', '1', NULL, NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(11, 'Dina', 'dina@gmail.com', '1', NULL, NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(12, 'Dini', 'dini@gmail.com', '1', NULL, NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, '1771629454_bunga_kertas.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-10 16:39:16', '2026-02-20 16:17:34'),
	(13, 'Duni', 'duni@gmail.com', '1', NULL, NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(14, 'Dono', 'dono@gmail.com', '1', NULL, NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(15, 'tester', 'tester@gmail.com', '1', NULL, NULL, '$2y$10$IXBze5eOouosrYN1RlzBCuaApP5KAtYMi8wyDtXoXgKgO7W8LqGXy', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2026-05-13 06:33:58', '2026-05-13 06:33:58');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
