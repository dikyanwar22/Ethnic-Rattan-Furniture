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


-- Dumping database structure for task_management
CREATE DATABASE IF NOT EXISTS `task_management` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `task_management`;

-- Dumping structure for table task_management.api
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

-- Dumping data for table task_management.api: ~0 rows (approximately)

-- Dumping structure for table task_management.api_list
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

-- Dumping data for table task_management.api_list: ~0 rows (approximately)

-- Dumping structure for table task_management.failed_jobs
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

-- Dumping data for table task_management.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table task_management.level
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table task_management.level: ~3 rows (approximately)
INSERT INTO `level` (`id`, `nama`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
	(1, 'Admin', 0, 1, 'Admin', NULL, NULL, '2026-01-06 05:54:18', NULL),
	(2, 'Project Manager', 0, 1, 'Admin', NULL, NULL, '2026-01-06 05:54:18', NULL),
	(3, 'UI/UX designer', 0, 1, 'Admin', NULL, NULL, '2026-01-06 05:54:18', NULL),
	(4, 'Backend Developer', 0, 1, 'Admin', NULL, NULL, '2026-01-06 05:54:18', NULL),
	(5, 'Front End Developer', 0, 1, 'Admin', NULL, NULL, '2026-01-06 05:54:18', NULL);

-- Dumping structure for table task_management.menu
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table task_management.menu: ~5 rows (approximately)
INSERT INTO `menu` (`id`, `nama`, `icon`, `uri`, `tipe`, `level_id`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
	(1, 'Laporan', 'fa fa-envelope', 'report', 'menu', '1,2,3', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-01-10 16:43:35', '2026-02-19 19:25:29'),
	(2, 'Tugas', 'fa fa-folder-open', 'task', 'dropdown', '1,2,3', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-01-10 17:51:12', '2026-02-19 19:26:03'),
	(3, 'Kalender', 'fa fa-folder-open', 'calendar', 'dropdown', '1,2,3', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-01-10 20:02:51', '2026-02-19 19:25:49'),
	(4, 'Dashboard', 'fa fa-globe', 'dashboard', 'menu', '1,2,3', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-01-10 21:59:10', '2026-02-19 19:12:58'),
	(5, 'Tim', 'fa fa-user', 'team', 'menu', '1,2,3', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-02-19 19:24:51', '2026-02-19 19:25:00');

-- Dumping structure for table task_management.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table task_management.migrations: ~15 rows (approximately)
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

-- Dumping structure for table task_management.oauth_access_tokens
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

-- Dumping data for table task_management.oauth_access_tokens: ~0 rows (approximately)

-- Dumping structure for table task_management.oauth_auth_codes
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

-- Dumping data for table task_management.oauth_auth_codes: ~0 rows (approximately)

-- Dumping structure for table task_management.oauth_clients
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

-- Dumping data for table task_management.oauth_clients: ~0 rows (approximately)

-- Dumping structure for table task_management.oauth_personal_access_clients
CREATE TABLE IF NOT EXISTS `oauth_personal_access_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table task_management.oauth_personal_access_clients: ~0 rows (approximately)

-- Dumping structure for table task_management.oauth_refresh_tokens
CREATE TABLE IF NOT EXISTS `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table task_management.oauth_refresh_tokens: ~0 rows (approximately)

-- Dumping structure for table task_management.password_resets
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table task_management.password_resets: ~0 rows (approximately)

-- Dumping structure for table task_management.personal_access_tokens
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

-- Dumping data for table task_management.personal_access_tokens: ~0 rows (approximately)

-- Dumping structure for table task_management.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table task_management.products: ~0 rows (approximately)

-- Dumping structure for table task_management.schedule
CREATE TABLE IF NOT EXISTS `schedule` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `type` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table task_management.schedule: ~1 rows (approximately)
INSERT INTO `schedule` (`id`, `title`, `description`, `start_date`, `end_date`, `type`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'rapat hari sabtu', 'saya akan mengadakan meeting di hari sabtu', '2026-02-21', '2026-02-21', 'Rapat', '2026-02-20 01:52:22', 1, NULL, NULL);

-- Dumping structure for table task_management.sub_menu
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

-- Dumping data for table task_management.sub_menu: ~5 rows (approximately)
INSERT INTO `sub_menu` (`id`, `menu_id`, `nama`, `icon`, `uri`, `level_id`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
	(1, '2', 'Tugas Saya', 'fa fa-user', 'my_task', '1,2,3', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-01-10 17:52:16', '2026-02-19 19:16:06'),
	(2, '2', 'Semua Tugas', 'fa fa-envelope', 'all_task', '1,2,3', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-01-10 20:33:32', '2026-02-19 19:15:55'),
	(3, '3', 'Buat Jadwal', 'fa fa-globe', 'create_schedule', '1,2,3', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-01-10 20:38:28', '2026-02-19 19:22:41'),
	(4, '2', 'Buat Tugas', 'fa fa-list', 'create_task', '1,2,3', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-02-19 19:16:42', '2026-02-19 19:16:57'),
	(5, '3', 'Jadwalku', 'fa fa-globe', 'my_schedule', '1,2,3', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-02-19 19:23:14', '2026-02-19 19:23:28');

-- Dumping structure for table task_management.task
CREATE TABLE IF NOT EXISTS `task` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `task_name` text COLLATE utf8mb4_unicode_ci,
  `leader` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assign_to` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `task_status` int DEFAULT NULL,
  `start_at` timestamp NULL DEFAULT NULL,
  `end_at` timestamp NULL DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table task_management.task: ~3 rows (approximately)
INSERT INTO `task` (`id`, `task_name`, `leader`, `assign_to`, `task_status`, `start_at`, `end_at`, `description`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'task menghitung panel cutting', '1', '2,3,4,5', 2, '2026-01-31 17:00:00', '2026-02-24 17:00:00', 'catatan disini', '2026-02-19 20:18:45', 1, '2026-02-20 00:38:50', 1),
	(2, 'Matching data warehouse hari ini', '1', '2,3', 1, '2026-02-20 17:00:00', '2026-02-23 17:00:00', 'saya memberikan catatan disini', '2026-02-19 20:40:41', 1, NULL, NULL),
	(3, 'Deskripsi proyek', '1', '2,5', 1, '2026-02-25 17:00:00', '2026-02-25 17:00:00', 'task hari ini', '2026-02-19 20:44:13', 1, NULL, NULL);

-- Dumping structure for table task_management.task_timeline
CREATE TABLE IF NOT EXISTS `task_timeline` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `task_id` bigint DEFAULT NULL,
  `file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `timeline` text COLLATE utf8mb4_unicode_ci,
  `timeline_status` int DEFAULT NULL,
  `timeline_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  CONSTRAINT `fk_task` FOREIGN KEY (`task_id`) REFERENCES `task` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table task_management.task_timeline: ~0 rows (approximately)
INSERT INTO `task_timeline` (`id`, `task_id`, `file`, `timeline`, `timeline_status`, `timeline_date`, `created_at`, `created_by`) VALUES
	(1, 1, 'upload_today.pdf', 'Implementasi Dashboard Components', 1, '2026-02-16 13:43:58', '2026-02-20 13:39:38', 2),
	(2, 1, 'upload_today.png', 'Review UI Design Homepage', 2, '2026-02-27 13:45:04', '2026-02-20 13:39:39', 5),
	(3, 1, 'upload_today.jpg', 'Memperbaiki backend', 3, '2026-02-23 13:43:59', '2026-02-20 13:39:41', 3),
	(4, 1, 'upload_today.docx', 'Memperbarui halaman profile', 3, '2026-02-24 13:44:58', '2026-02-20 13:39:42', 4),
	(5, 2, 'upload_pembaruan.pdf', 'Membuat menu history panel', 1, '2026-02-27 13:45:04', '2026-02-20 13:39:39', 2),
	(6, 2, 'upload_pembaruan.jpg', 'Memperbaiki gelar report', 3, '2026-02-27 13:45:04', '2026-02-20 13:39:39', 3),
	(7, 2, 'upload_pembaruan.png', 'memperbaiki receipt sewing', 2, '2026-02-27 13:45:04', '2026-02-20 13:39:39', 2),
	(8, 1, '1771571877_Data Missing Sync Movement (77).xlsx', 'Upload file: Data Missing Sync Movement (77).xlsx', 1, '2026-02-20 00:17:57', '2026-02-20 00:17:57', 1),
	(9, 1, '1771572372_Stock_on_Hand_20260217075707.xlsx', 'merapikan hari ini', 2, '2026-02-19 17:00:00', '2026-02-20 00:26:12', 1);

-- Dumping structure for table task_management.users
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table task_management.users: ~0 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `level_id`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Diky Anwar', 'dikyanwar22@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 1, '1771578998_1.png', NULL, '2026-01-10 16:39:16', '2026-02-20 02:16:38'),
	(2, 'Hesda', 'hesda@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 2, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(3, 'Samari', 'samari@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 3, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(4, 'Indra', 'indra@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 4, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16'),
	(5, 'Lila', 'lila@gmail.com', NULL, '$2y$10$jcAF34Z4y/X04.wRAvK.Lu0udqGik3JfxOj8zg.I30UKNxIGL/EHC', 5, NULL, NULL, '2026-01-10 16:39:16', '2026-01-10 16:39:16');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
