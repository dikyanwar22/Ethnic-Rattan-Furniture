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

-- Dumping structure for table makanan.admin_notifications
CREATE TABLE IF NOT EXISTS `admin_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `icon` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fas fa-bell',
  `icon_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `link` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_id` bigint unsigned DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `admin_notifications_is_read_created_at_index` (`is_read`,`created_at`),
  KEY `admin_notifications_type_index` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.admin_notifications: ~0 rows (approximately)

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
  `guest_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `product_id` bigint DEFAULT NULL,
  `size` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `warna` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `style` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `quantity` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.carts: ~2 rows (approximately)
INSERT INTO `carts` (`id`, `user_id`, `guest_token`, `product_id`, `size`, `warna`, `style`, `quantity`, `created_at`, `updated_at`) VALUES
	(7, 1, NULL, 16, 'L', 'hitam', 'outer', 2, '2026-06-16 07:43:53', '2026-06-18 18:25:51'),
	(8, 1, NULL, 16, 'XL', 'putih', 'outer', 2, '2026-06-16 07:44:51', '2026-06-16 18:03:09');

-- Dumping structure for table makanan.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`,`name`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.categories: ~1 rows (approximately)
INSERT INTO `categories` (`id`, `name`, `icon`, `slug`, `created_at`) VALUES
	(18, 'Baju', 'uploads/category/1781712201_6a32c549cb10a.png', 'baju', '2026-06-13 23:21:26');

-- Dumping structure for table makanan.contact_messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kontak` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `topik` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.contact_messages: ~0 rows (approximately)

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
	(2, 'jnt', 'J&T', 1, '2026-05-06 07:43:23', '2026-05-27 18:39:12'),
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.level: ~0 rows (approximately)
INSERT INTO `level` (`id`, `nama`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator', 0, 1, NULL, NULL, NULL, NULL, NULL),
	(2, 'Buyer', 0, 1, NULL, NULL, NULL, NULL, NULL);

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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
	(15, '2024_01_22_043501_create_api_list', 1),
	(16, '2026_09_11_000001_create_admin_notifications_table', 2);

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.orders: ~2 rows (approximately)
INSERT INTO `orders` (`id`, `user_id`, `order_code`, `guest_token`, `customer_name`, `customer_phone`, `notes`, `total_price`, `customer_address`, `province`, `city`, `district`, `village`, `postal_code`, `location_type`, `courier`, `courier_service`, `shipping_cost`, `status`, `created_at`, `updated_at`) VALUES
	(1, 1, 'ORD-20260615-2C630', 'guest_1777878255250_xztq2tijx', 'Karesi', '0896328323', 'ukuran L', 128000, 'Ciwaru kuningan', '32', '3208', '3208060', '3208060010', '45155', 'Warung', 'jne', 'YES', 15000, 'delivered', '2026-06-14 19:56:13', '2026-06-14 20:23:09'),
	(2, 4, 'ORD-20260615-F0767', NULL, 'yudi', '0899032392', 'kuning', 105000, 'muara tembesi', '15', '1504', '1504030', '1504030011', '45155', 'Rusun', 'jne', 'YES', 15000, 'delivered', '2026-06-14 23:58:12', '2026-06-15 00:00:28'),
	(3, 2, 'ORD-20260617-8F1A9', NULL, 'arif maulana', '0809328372832', 'ukuran L', 61000, 'jalan merdeka', '12', '1205', '1205060', '1205060023', '45155', 'Toko', 'jne', 'OKE', 8000, 'pending', '2026-06-16 18:10:31', '2026-06-17 01:10:31'),
	(4, 2, 'ORD-20260617-E6FAF', NULL, 'Lila', '0893628732', 'L', 128000, 'Bode Lor', '32', '3209', '3209140', '3209140019', '45155', 'Perumahan', 'jne', 'YES', 15000, 'delivered', '2026-06-16 20:17:31', '2026-06-16 20:37:17');

-- Dumping structure for table makanan.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `order_id` bigint NOT NULL,
  `product_id` bigint NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `product_cover` varchar(255) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `warna` varchar(255) DEFAULT NULL,
  `style` text,
  `price` bigint NOT NULL,
  `quantity` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.order_items: ~7 rows (approximately)
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_cover`, `size`, `warna`, `style`, `price`, `quantity`) VALUES
	(1, 1, 10, 'Baju couple', 'http://127.0.0.1:8000/uploads/product/1781392953_0.png', 'M', 'Putih', 'C', 45000, 1),
	(2, 1, 11, 'baju couple dua', 'http://127.0.0.1:8000/uploads/product/1781484636_0.jpeg', 'S', 'Hitam', 'Peplum', 34000, 2),
	(3, 2, 10, 'Baju couple', 'http://127.0.0.1:8000/uploads/product/1781392953_0.png', 'L', 'Putih', 'B', 45000, 2),
	(4, 3, 16, 'product 4', 'http://127.0.0.1:8000/uploads/product/1781599597_6a310d6d6e3e9.jpeg', 'XL', 'hitam', 'peplum', 19000, 1),
	(5, 3, 11, 'baju couple dua', 'http://127.0.0.1:8000/uploads/product/1781484636_0.jpeg', NULL, 'Hitam', 'Peplum', 34000, 1),
	(6, 4, 16, 'product 4', 'http://127.0.0.1:8000/uploads/product/1781599597_6a310d6d6e3e9.jpeg', 'L', 'hitam', 'peplum', 45000, 1),
	(7, 4, 11, 'baju couple dua', 'http://127.0.0.1:8000/uploads/product/1781484636_0.jpeg', NULL, 'Hitam', 'Slit', 34000, 2);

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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.order_trackings: ~7 rows (approximately)
INSERT INTO `order_trackings` (`id`, `order_id`, `status`, `title`, `description`, `actor`, `created_at`, `updated_at`) VALUES
	(1, 1, 'confirmed', 'Pesanan Dikonfirmasi', 'Pesanan telah dikonfirmasi oleh admin dan sedang diproses.', 'Admin', '2026-06-14 20:04:14', '2026-06-14 20:04:14'),
	(2, 1, 'shipping', 'Barang Dikirim', 'Barang telah dikemas dan sedang dalam perjalanan ke alamat pembeli.', 'Admin', '2026-06-14 20:22:45', '2026-06-14 20:22:45'),
	(3, 2, 'confirmed', 'Pesanan Dikonfirmasi', 'pesanan masuk', 'Admin', '2026-06-14 23:59:06', '2026-06-14 23:59:06'),
	(4, 2, 'shipping', 'Barang Dikirim', 'Barang telah dikemas dan sedang dalam perjalanan ke alamat pembeli.', 'Admin', '2026-06-14 23:59:59', '2026-06-14 23:59:59'),
	(5, 2, 'delivered', 'Barang Diterima', 'Barang telah diterima oleh pembeli. Transaksi selesai.', 'Admin', '2026-06-15 00:00:28', '2026-06-15 00:00:28'),
	(6, 4, 'confirmed', 'Pesanan Dikonfirmasi', 'Pesanan telah dikonfirmasi oleh admin dan sedang diproses.', 'Admin', '2026-06-16 20:19:02', '2026-06-16 20:19:02'),
	(7, 4, 'shipping', 'Barang Dikirim', 'Barang telah dikemas dan sedang dalam perjalanan ke alamat pembeli.', 'Admin', '2026-06-16 20:36:56', '2026-06-16 20:36:56');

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
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `slug` varchar(180) DEFAULT NULL,
  `description` text,
  `price` decimal(12,2) DEFAULT NULL,
  `price_discount` decimal(12,2) DEFAULT NULL,
  `stock` int DEFAULT '0',
  `is_preorder` tinyint(1) DEFAULT '0',
  `weight` int DEFAULT '0' COMMENT 'gram',
  `size` varchar(255) DEFAULT NULL,
  `warna` varchar(255) DEFAULT NULL,
  `style` text,
  `rating` decimal(20,6) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.products: ~5 rows (approximately)
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `price_discount`, `stock`, `is_preorder`, `weight`, `size`, `warna`, `style`, `rating`, `created_at`, `updated_at`) VALUES
	(10, 18, 'Baju couple', 'baju-couple', '<p>tersedia berbagai macam baju</p>', 50000.00, 45000.00, 78, 1, 50, 'S,L,M,XL', 'Hitam,Putih,Coklat', 'A,B,C', 4.500000, '2026-06-13 16:22:33', '2026-06-13 16:24:03'),
	(11, 18, 'baju couple dua', 'baju-couple-dua', '<p>warna sangat bagus dan indah</p>', 50000.00, 34000.00, 20, 0, 45, 'S,L,M,XL', 'Hitam,Putih,Coklat', 'Slit,Peplum,Test', 4.500000, '2026-06-14 17:50:36', '2026-06-14 17:56:43'),
	(12, 18, 'product 1', 'product-1', '<p>deskripsi produk ada disini</p>', 50000.00, 45000.00, 50, 1, 500, NULL, 'hitam,putih,coklat,merah', 'A,B,C', 4.500000, '2026-06-16 00:51:55', '2026-06-16 01:23:29'),
	(14, 18, 'product 2', 'product-2', '<p>deskripsi produk ada disini</p>', NULL, NULL, 20, 1, 500, NULL, 'Hitam,Putih,Coklat', 'Outer,Slit,Peplum', 4.500000, '2026-06-16 01:35:28', '2026-06-16 01:35:28'),
	(15, 18, 'product 3', 'product-3', '<p>produksi</p>', NULL, NULL, 50, 1, 500, NULL, 'Hitam', 'slit', 4.500000, '2026-06-16 01:39:12', '2026-06-16 01:39:12'),
	(16, 18, 'product 4', 'product-4', '<p>deskripsi produk</p>', 20000.00, 19000.00, 25, 1, 500, NULL, 'hitam,putih,coklat', 'outer,peplum', 4.500000, '2026-06-16 01:46:37', '2026-06-16 06:45:39');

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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.product_campaign_items: ~5 rows (approximately)
INSERT INTO `product_campaign_items` (`id`, `product_id`, `campaign_id`) VALUES
	(2, 10, 3),
	(4, 11, 2),
	(8, 12, 2),
	(10, 14, 2),
	(12, 16, 2);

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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.product_images: ~9 rows (approximately)
INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `is_primary`, `created_at`) VALUES
	(1, 10, 'uploads/product/1781392953_0.png', 1, '2026-06-13 16:22:33'),
	(2, 11, 'uploads/product/1781484636_0.jpeg', 1, '2026-06-14 17:50:36'),
	(3, 12, 'uploads/product/1781596315_0.png', 1, '2026-06-16 00:51:55'),
	(4, 12, 'uploads/product/1781598121_6a3107a9e32ae.jpeg', 0, '2026-06-16 01:22:01'),
	(5, 12, 'uploads/product/1781598121_6a3107a9e60ff.png', 0, '2026-06-16 01:22:01'),
	(9, 16, 'uploads/product/1781599597_6a310d6d6e3e9.jpeg', 1, '2026-06-16 01:46:37'),
	(10, 16, 'uploads/product/1781599597_6a310d6d7140d.png', 0, '2026-06-16 01:46:37'),
	(11, 16, 'uploads/product/1781599597_6a310d6d7405e.png', 0, '2026-06-16 01:46:37'),
	(12, 16, 'uploads/product/1781599597_6a310d6d77528.jpeg', 0, '2026-06-16 01:46:37');

-- Dumping structure for table makanan.product_sizes
CREATE TABLE IF NOT EXISTS `product_sizes` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `product_id` int DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `price_discount` decimal(15,2) DEFAULT NULL,
  `stock` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.product_sizes: ~7 rows (approximately)
INSERT INTO `product_sizes` (`id`, `product_id`, `size`, `price`, `price_discount`, `stock`, `created_at`, `updated_at`) VALUES
	(1, 12, 'M', 49000.00, 47000.00, 10, '2026-06-16 00:51:55', '2026-06-16 01:23:30'),
	(2, 12, 'S', 46000.00, 44000.00, 12, '2026-06-16 00:51:55', '2026-06-16 01:23:30'),
	(3, 12, 'XL', 50000.00, 49000.00, 20, '2026-06-16 01:23:30', '2026-06-16 01:23:30'),
	(6, 14, 'S', 50000.00, 49000.00, 12, '2026-06-16 01:35:28', '2026-06-16 01:35:28'),
	(7, 14, 'L', 49000.00, 48000.00, 13, '2026-06-16 01:35:28', '2026-06-16 01:35:28'),
	(8, 16, 'L', 50000.00, 45000.00, 12, '2026-06-16 01:46:37', '2026-06-16 06:45:39'),
	(9, 16, 'XL', 49000.00, 48000.00, 12, '2026-06-16 01:46:37', '2026-06-16 06:45:39');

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.returns: ~0 rows (approximately)

-- Dumping structure for table makanan.return_images
CREATE TABLE IF NOT EXISTS `return_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `return_id` bigint unsigned NOT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Relatif dari public/',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_return_images_return` (`return_id`),
  CONSTRAINT `fk_return_images_return` FOREIGN KEY (`return_id`) REFERENCES `returns` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.return_images: ~0 rows (approximately)

-- Dumping structure for table makanan.shops
CREATE TABLE IF NOT EXISTS `shops` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_toko` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hp_toko` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telp_toko` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `village` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.shops: ~1 rows (approximately)
INSERT INTO `shops` (`id`, `nama_toko`, `hp_toko`, `telp_toko`, `email`, `alamat`, `province`, `city`, `district`, `village`, `postal_code`, `logo`, `banner`, `created_at`, `updated_at`) VALUES
	(1, 'Dicky Shop', '08123456789', '021363843', 'dikyanwar22@gmail.com', 'Blok Kesambi RT 09 RW 01 Desa Getasan Kec Depok Kab Cirebon - Jawa Barat', '32', '3209', '3209140', NULL, '45155', 'logo_1783605739.png', 'banner_1783605739.jpg', '2026-06-12 01:12:07', '2026-07-09 07:02:19');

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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.sub_menu: ~2 rows (approximately)
INSERT INTO `sub_menu` (`id`, `menu_id`, `nama`, `icon`, `uri`, `level_id`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
	(1, '1', 'Kategori', 'fa fa-envelope', 'category', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:35:49', '2026-04-27 20:36:03'),
	(2, '1', 'Item', 'fa fa-folder-open', 'items', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:36:49', '2026-04-27 20:37:03'),
	(3, '2', 'Carousel', 'fa fa-image', 'carousel', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-28 02:29:14', '2026-04-28 02:29:21'),
	(4, '2', 'Campaign', 'fa fa-globe', 'campaign', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-29 21:23:16', '2026-05-18 19:23:33'),
	(5, '2', 'Couriers', 'fa fa-globe', 'courier', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-05-06 01:13:17', '2026-05-06 01:13:22'),
	(6, '2', 'My Shop', 'fa fa-home', 'my_shop', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-06-11 17:54:19', '2026-06-11 17:54:31'),
	(7, '2', 'Message', 'fa fa-envelope', 'message', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-06-12 18:06:48', '2026-06-12 18:06:56');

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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.users: ~3 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `gender`, `email_verified_at`, `phone`, `password`, `level_id`, `avatar`, `province`, `city`, `district`, `village`, `postal_code`, `address`, `remember_token`, `is_active`, `created_at`, `updated_at`) VALUES
	(1, 'Diky Anwar', 'dikyanwar22@gmail.com', '1', NULL, '08932932932', '$2y$10$u1JFzfxho1YKMaJRF9eeBuAxR0gawrjMxeuNUpG/MUuNpssLnB72u', 1, '1778724360_1.png', '32', '3208', '3208060', '3208060014', '45155', 'plumbon cirebon jawa barat', NULL, '1', '2026-01-10 16:39:16', '2026-09-03 18:37:36'),
	(2, 'anwar', 'anwar@gmail.com', '1', NULL, '08921682124', '$2y$10$u1JFzfxho1YKMaJRF9eeBuAxR0gawrjMxeuNUpG/MUuNpssLnB72u', 2, '1783590890_2.jpg', '13', '1305', '1305040', '1305040003', '45155', 'Pinggir Jalan', NULL, '1', '2026-06-13 21:26:39', '2026-07-09 02:54:50'),
	(3, 'Yayah', 'yayah@gmail.com', '2', NULL, NULL, '$2y$10$u1JFzfxho1YKMaJRF9eeBuAxR0gawrjMxeuNUpG/MUuNpssLnB72u', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2026-06-13 22:33:46', '2026-06-13 22:33:46'),
	(4, 'Yudi Rustomo', 'yudi@gmail.com', '2', NULL, NULL, '$2y$10$u1JFzfxho1YKMaJRF9eeBuAxR0gawrjMxeuNUpG/MUuNpssLnB72u', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2026-06-14 23:35:17', '2026-06-14 23:35:17');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
