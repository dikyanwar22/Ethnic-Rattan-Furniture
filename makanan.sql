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
  `guest_token` varchar(100) NOT NULL,
  `product_id` bigint NOT NULL,
  `quantity` int DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_guest_token` (`guest_token`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.carts: ~0 rows (approximately)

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.menu: ~2 rows (approximately)
INSERT INTO `menu` (`id`, `nama`, `icon`, `uri`, `tipe`, `level_id`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
	(1, 'Product', 'fa fa-box', 'product', 'dropdown', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:35:16', '2026-04-28 02:28:51'),
	(2, 'Setting', 'fas fa-gears', 'setting', 'dropdown', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-28 02:28:34', '2026-04-29 21:24:25'),
	(3, 'Dashboard', 'fa fa-dashboard', 'dashboard', 'menu', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-30 00:24:25', '2026-04-30 00:24:45'),
	(4, 'Orders', 'fa fa-money', 'orders', 'menu', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-05-04 06:23:11', '2026-05-04 06:23:20');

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
  `order_code` varchar(50) NOT NULL,
  `guest_token` varchar(100) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_address` text NOT NULL,
  `notes` text,
  `total_price` bigint NOT NULL,
  `status` enum('pending','confirmed','shipping','delivered','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_code` (`order_code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.orders: ~2 rows (approximately)
INSERT INTO `orders` (`id`, `order_code`, `guest_token`, `customer_name`, `customer_phone`, `customer_address`, `notes`, `total_price`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'ORD-20260504-013FE', 'guest_1777878255250_xztq2tijx', 'Diky Anwar', '0893023278', 'Ds Plumbon Kec Plumbon Kab Cirebon', 'Gapura BTN GKBI', 300000, 'delivered', '2026-05-04 00:17:51', '2026-05-04 07:01:49'),
	(2, 'ORD-20260505-1A8BD', 'guest_1777878255250_xztq2tijx', 'Hadi Anwar', '089302327823', 'Plumbon Cirebon', 'GKBI Plumbon', 100000, 'delivered', '2026-05-04 19:29:41', '2026-05-04 19:59:58'),
	(3, 'ORD-20260505-DEB77', 'guest_1777878255250_xztq2tijx', 'Epak', '0873523723823', 'Gempol Cirebon', 'warna merah uk L', 400000, 'delivered', '2026-05-04 20:01:48', '2026-05-04 20:02:37');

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.order_items: ~0 rows (approximately)
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_cover`, `price`, `quantity`) VALUES
	(1, 1, 6, 'Sepatu bagus', 'http://127.0.0.1:8000/uploads/product/1777364048_0.jpeg', 150000, 2),
	(2, 2, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 1),
	(3, 3, 5, 'Baju Claudy black sweet', 'http://127.0.0.1:8000/uploads/product/1777359696_0.jpeg', 100000, 4);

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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.order_trackings: ~3 rows (approximately)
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
	(10, 3, 'delivered', 'Barang Diterima', 'Barang telah diterima oleh pembeli. Transaksi selesai.', 'Admin', '2026-05-04 20:02:37', '2026-05-04 20:02:37');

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
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.products: ~2 rows (approximately)
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `price_discount`, `stock`, `is_preorder`, `created_at`, `updated_at`) VALUES
	(5, 2, 'Baju Claudy black sweet', 'baju-claudy-black-sweet', '<p>pre order</p>', 150000.00, 100000.00, 25, 0, '2026-04-28 00:01:36', '2026-04-29 20:36:43'),
	(6, 2, 'Sepatu bagus', 'sepatu-bagus', '<p>sepatu ini bagus dan keren yo</p>', 200000.00, 150000.00, 28, 0, '2026-04-28 01:14:08', '2026-04-29 20:41:57');

-- Dumping structure for table makanan.product_campaigns
CREATE TABLE IF NOT EXISTS `product_campaigns` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `type` enum('flash_sale','popular') NOT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.product_campaigns: ~2 rows (approximately)
INSERT INTO `product_campaigns` (`id`, `name`, `type`, `start_date`, `end_date`, `created_at`, `updated_at`) VALUES
	(1, 'Flash Sale April - Mei', 'flash_sale', '2026-04-28 10:32:00', '2026-05-31 10:32:00', '2026-04-28 03:32:41', '2026-04-29 22:49:25'),
	(2, 'Produk Populer', 'popular', NULL, NULL, '2026-04-28 03:32:41', '2026-04-30 05:48:13');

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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.product_campaign_items: ~2 rows (approximately)
INSERT INTO `product_campaign_items` (`id`, `product_id`, `campaign_id`) VALUES
	(11, 5, 2),
	(13, 6, 1);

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
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table makanan.product_images: ~7 rows (approximately)
INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `is_primary`, `created_at`) VALUES
	(18, 5, 'uploads/product/1777359696_0.jpeg', 1, '2026-04-28 00:01:36'),
	(19, 5, 'uploads/product/1777359709_0.png', 0, '2026-04-28 00:01:49'),
	(20, 5, 'uploads/product/1777359717_0.jpeg', 0, '2026-04-28 00:01:57'),
	(22, 6, 'uploads/product/1777364048_0.jpeg', 1, '2026-04-28 01:14:08'),
	(23, 5, 'uploads/product/1777520203_0.jpg', 0, '2026-04-29 20:36:43'),
	(24, 6, 'uploads/product/1777520508_0.png', 0, '2026-04-29 20:41:48'),
	(25, 6, 'uploads/product/1777520517_0.jpg', 0, '2026-04-29 20:41:57');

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.sub_menu: ~2 rows (approximately)
INSERT INTO `sub_menu` (`id`, `menu_id`, `nama`, `icon`, `uri`, `level_id`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
	(1, '1', 'Kategori', 'fa fa-envelope', 'category', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:35:49', '2026-04-27 20:36:03'),
	(2, '1', 'Item', 'fa fa-folder-open', 'items', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:36:49', '2026-04-27 20:37:03'),
	(3, '2', 'Carousel', 'fa fa-image', 'carousel', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-28 02:29:14', '2026-04-28 02:29:21'),
	(4, '2', 'Flash Sale', 'fa fa-globe', 'flash_sale', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-29 21:23:16', '2026-04-29 21:23:40');

-- Dumping structure for table makanan.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level_id` int DEFAULT NULL,
  `avatar` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table makanan.users: ~9 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `level_id`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Diky Anwar', 'dikyanwar22@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 1, '1771578998_1.png', NULL, '2026-01-10 16:39:16', '2026-02-20 02:16:38'),
	(2, 'Hesda', 'hesda@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 2, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(3, 'Samari', 'samari@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 3, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(4, 'Indra', 'indra@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 4, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(5, 'Lila', 'lila@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(11, 'Dina', 'dina@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(12, 'Dini', 'dini@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, '1771629454_bunga_kertas.png', NULL, '2026-01-10 16:39:16', '2026-02-20 16:17:34'),
	(13, 'Duni', 'duni@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(14, 'Dono', 'dono@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
