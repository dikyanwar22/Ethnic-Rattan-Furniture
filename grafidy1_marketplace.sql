-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 17, 2026 at 10:44 AM
-- Server version: 11.4.12-MariaDB-cll-lve
-- PHP Version: 8.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `grafidy1_marketplace`
--

-- --------------------------------------------------------

--
-- Table structure for table `api`
--

CREATE TABLE `api` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` text DEFAULT NULL,
  `deleted` int(11) DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `api_list`
--

CREATE TABLE `api_list` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `api_id` int(11) DEFAULT NULL,
  `nama` text DEFAULT NULL,
  `ket_nama` text DEFAULT NULL,
  `method` varchar(10) DEFAULT NULL,
  `url` text DEFAULT NULL,
  `struktural` varchar(30) DEFAULT NULL,
  `permintaan` varchar(30) DEFAULT NULL,
  `inputan` text DEFAULT NULL,
  `hasil` text DEFAULT NULL,
  `deleted` int(11) DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `buyer_returns`
--

CREATE TABLE `buyer_returns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `return_no` varchar(30) NOT NULL,
  `order_no` varchar(30) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `return_type` enum('refund','tukar_barang') NOT NULL DEFAULT 'refund',
  `reason` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` enum('pending','diproses','disetujui','ditolak','selesai','dibatalkan') NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `reject_reason` text DEFAULT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `refund_amount` decimal(15,2) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `approved_at` datetime DEFAULT NULL,
  `rejected_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `buyer_return_photos`
--

CREATE TABLE `buyer_return_photos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `return_id` bigint(20) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` bigint(20) UNSIGNED DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carousel`
--

CREATE TABLE `carousel` (
  `id` bigint(20) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `carousel`
--

INSERT INTO `carousel` (`id`, `image`, `created_by`, `created_at`, `updated_at`, `updated_by`) VALUES
(5, '1781407297_ChatGPT Image 14 Jun 2026, 10.09.36.png', 1, '2026-04-29 20:39:10', '2026-06-13 20:21:37', 1),
(6, '1781407271_ChatGPT Image 14 Jun 2026, 10.13.22.png', 1, '2026-04-29 20:39:23', '2026-06-13 20:21:11', 1),
(7, '1781407252_ChatGPT Image 14 Jun 2026, 10.18.13.png', 1, '2026-04-29 20:39:32', '2026-06-13 20:20:52', 1);

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `guest_token` varchar(100) DEFAULT NULL,
  `product_id` bigint(20) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `warna` varchar(255) DEFAULT NULL,
  `style` text DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `guest_token`, `product_id`, `size`, `warna`, `style`, `quantity`, `created_at`, `updated_at`) VALUES
(19, 2, NULL, 13, NULL, 'Black', 'Style 2', 2, '2026-06-16 20:43:01', '2026-06-16 20:43:01');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `icon`, `slug`, `created_at`) VALUES
(18, 'Gamis', 'fa fa-shirt', 'gamis', '2026-06-13 14:15:44'),
(19, 'Celana', 'fas fa-user-tie', 'celana', '2026-06-13 14:18:15'),
(20, 'Tas', 'fa fa-bag-shopping', 'tas', '2026-06-13 14:18:26'),
(21, 'Sepatu', 'fa fa-shoe-prints', 'sepatu', '2026-06-13 14:18:39'),
(22, 'Rok', 'fa fa-person-dress', 'rok', '2026-06-13 14:19:05'),
(23, 'Sandal', 'fa fa-person-walking', 'sandal', '2026-06-16 06:51:53'),
(24, 'Batik', 'fa fa-vest', 'batik', '2026-06-16 14:34:39');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `kontak` varchar(150) NOT NULL,
  `topik` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `couriers`
--

CREATE TABLE `couriers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `couriers`
--

INSERT INTO `couriers` (`id`, `code`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'jne', 'JNE', 1, '2026-05-06 07:43:23', '2026-05-06 07:43:23'),
(2, 'jnt', 'J&T', 1, '2026-05-06 07:43:23', '2026-05-27 18:39:12'),
(3, 'sicepat', 'SiCepat', 1, '2026-05-06 07:43:23', '2026-05-06 01:19:24');

-- --------------------------------------------------------

--
-- Table structure for table `courier_services`
--

CREATE TABLE `courier_services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `courier_id` bigint(20) UNSIGNED NOT NULL,
  `service` varchar(50) NOT NULL,
  `price_per_kg` int(11) NOT NULL,
  `min_price` int(11) DEFAULT 8000,
  `estimated_days` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `courier_services`
--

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

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `deleted` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_username` varchar(100) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_username` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`id`, `nama`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 0, 1, NULL, NULL, NULL, NULL, NULL),
(2, 'Buyer', 0, 1, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `uri` varchar(100) DEFAULT NULL,
  `tipe` enum('dropdown','menu') DEFAULT 'dropdown',
  `level_id` varchar(100) DEFAULT NULL,
  `deleted` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_username` varchar(100) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_username` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `nama`, `icon`, `uri`, `tipe`, `level_id`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
(1, 'Product', 'fa fa-box', 'product', 'dropdown', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:35:16', '2026-04-28 02:28:51'),
(2, 'Setting', 'fas fa-gears', 'setting', 'dropdown', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-28 02:28:34', '2026-04-29 21:24:25'),
(3, 'Dashboard', 'fa fa-dashboard', 'dashboard', 'menu', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-30 00:24:25', '2026-04-30 00:24:45'),
(4, 'Orders', 'fa fa-dollar', 'orders', 'menu', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-05-04 06:23:11', '2026-05-06 09:07:11'),
(5, 'Users', 'fa fa-user', 'users', 'menu', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-05-06 08:57:34', '2026-05-06 08:57:42'),
(6, 'Return', 'fa fa-list', 'return_goods', 'menu', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-05-14 18:07:27', '2026-05-14 18:07:39');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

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

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `icon` varchar(100) NOT NULL DEFAULT 'fas fa-bell',
  `icon_type` enum('success','info','warning','danger','primary') NOT NULL DEFAULT 'info',
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `icon`, `icon_type`, `title`, `description`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 1, 'fas fa-check-circle', 'success', 'Pesanan Berhasil Diproses', 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.', 1, '2026-05-25 05:37:34', '2026-06-13 22:12:35'),
(2, 1, 'fas fa-shipping-fast', 'info', 'Paket Dalam Pengiriman', 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.', 1, '2026-05-25 04:07:34', '2026-06-13 22:12:35'),
(3, 1, 'fas fa-gift', 'warning', 'Promo Spesial untuk Anda!', 'Dapatkan diskon hingga 50% untuk semua produk. Promo berlaku hingga akhir bulan ini.', 1, '2026-05-25 01:07:34', '2026-06-13 22:12:35'),
(4, 1, 'fas fa-star', 'primary', 'Berikan Ulasan Produk', 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.', 1, '2026-05-24 06:07:34', '2026-06-13 22:12:35'),
(5, 1, 'fas fa-exclamation-triangle', 'danger', 'Pembayaran Segera Berakhir', 'Pesanan #ORD-20260510-002 akan dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.', 1, '2026-05-24 22:07:34', '2026-06-13 22:12:35'),
(6, 1, 'fas fa-money-bill-wave', 'success', 'Dana Dikembalikan', 'Pengembalian dana pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.', 1, '2026-05-23 06:07:34', '2026-06-13 22:12:35'),
(7, 1, 'fas fa-box', 'info', 'Paket Telah Tiba', 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!', 1, '2026-05-22 06:07:34', '2026-06-13 22:12:35'),
(8, 1, 'fas fa-tag', 'warning', 'Flash Sale Malam Ini!', 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial.', 1, '2026-05-21 06:07:34', '2026-06-13 22:12:35'),
(9, 1, 'fas fa-comment-dots', 'primary', 'Pesan Baru dari Penjual', 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.', 1, '2026-05-20 06:07:34', '2026-06-13 22:12:35'),
(10, 1, 'fas fa-trophy', 'success', 'Selamat! Anda Mendapat Voucher', 'Anda mendapatkan voucher belanja senilai Rp 50.000 untuk pembelian berikutnya.', 1, '2026-05-19 06:07:34', '2026-06-13 22:12:35'),
(11, 1, 'fas fa-check-circle', 'success', 'Pesanan Berhasil Diproses', 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.', 1, '2026-05-25 05:37:34', '2026-06-13 22:12:35'),
(12, 1, 'fas fa-shipping-fast', 'info', 'Paket Dalam Pengiriman', 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.', 1, '2026-05-25 04:07:34', '2026-06-13 22:12:35'),
(13, 1, 'fas fa-gift', 'warning', 'Promo Spesial untuk Anda!', 'Dapatkan diskon hingga 50% untuk semua produk. Promo berlaku hingga akhir bulan ini.', 1, '2026-05-25 01:07:34', '2026-06-13 22:12:35'),
(14, 1, 'fas fa-star', 'primary', 'Berikan Ulasan Produk', 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.', 1, '2026-05-24 06:07:34', '2026-06-13 22:12:35'),
(15, 1, 'fas fa-exclamation-triangle', 'danger', 'Pembayaran Segera Berakhir', 'Pesanan #ORD-20260510-002 akan dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.', 1, '2026-05-24 22:07:34', '2026-06-13 22:12:35'),
(16, 1, 'fas fa-money-bill-wave', 'success', 'Dana Dikembalikan', 'Pengembalian dana pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.', 1, '2026-05-23 06:07:34', '2026-06-13 22:12:35'),
(17, 1, 'fas fa-box', 'info', 'Paket Telah Tiba', 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!', 1, '2026-05-22 06:07:34', '2026-06-13 22:12:35'),
(18, 1, 'fas fa-tag', 'warning', 'Flash Sale Malam Ini!', 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial.', 1, '2026-05-21 06:07:34', '2026-06-13 22:12:35'),
(19, 1, 'fas fa-comment-dots', 'primary', 'Pesan Baru dari Penjual', 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.', 1, '2026-05-20 06:07:34', '2026-06-13 22:12:35'),
(20, 1, 'fas fa-trophy', 'success', 'Selamat! Anda Mendapat Voucher', 'Anda mendapatkan voucher belanja senilai Rp 50.000 untuk pembelian berikutnya.', 1, '2026-05-19 06:07:34', '2026-06-13 22:12:35'),
(21, 1, 'fas fa-check-circle', 'success', 'Pesanan Berhasil Diproses', 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.', 1, '2026-05-25 05:37:34', '2026-06-13 22:12:35'),
(22, 1, 'fas fa-shipping-fast', 'info', 'Paket Dalam Pengiriman', 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.', 1, '2026-05-25 04:07:34', '2026-06-13 22:12:35'),
(23, 1, 'fas fa-gift', 'warning', 'Promo Spesial untuk Anda!', 'Dapatkan diskon hingga 50% untuk semua produk. Promo berlaku hingga akhir bulan ini.', 1, '2026-05-25 01:07:34', '2026-06-13 22:12:35'),
(24, 1, 'fas fa-star', 'primary', 'Berikan Ulasan Produk', 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.', 1, '2026-05-24 06:07:34', '2026-06-13 22:12:35'),
(25, 1, 'fas fa-exclamation-triangle', 'danger', 'Pembayaran Segera Berakhir', 'Pesanan #ORD-20260510-002 akan dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.', 1, '2026-05-24 22:07:34', '2026-06-13 22:12:35'),
(26, 1, 'fas fa-money-bill-wave', 'success', 'Dana Dikembalikan', 'Pengembalian dana pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.', 1, '2026-05-23 06:07:34', '2026-06-13 22:12:35'),
(27, 1, 'fas fa-box', 'info', 'Paket Telah Tiba', 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!', 1, '2026-05-22 06:07:34', '2026-06-13 22:12:35'),
(28, 1, 'fas fa-tag', 'warning', 'Flash Sale Malam Ini!', 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial.', 1, '2026-05-21 06:07:34', '2026-06-13 22:12:35'),
(29, 1, 'fas fa-comment-dots', 'primary', 'Pesan Baru dari Penjual', 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.', 1, '2026-05-20 06:07:34', '2026-06-13 22:12:35'),
(30, 1, 'fas fa-trophy', 'success', 'Selamat! Anda Mendapat Voucher', 'Anda mendapatkan voucher belanja senilai Rp 50.000 untuk pembelian berikutnya.', 1, '2026-05-19 06:07:34', '2026-06-13 22:12:35'),
(31, 1, 'fas fa-check-circle', 'success', 'Pesanan Berhasil Diproses', 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.', 1, '2026-05-25 05:37:35', '2026-06-13 22:12:35'),
(32, 1, 'fas fa-shipping-fast', 'info', 'Paket Dalam Pengiriman', 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.', 1, '2026-05-25 04:07:35', '2026-06-13 22:12:35'),
(33, 1, 'fas fa-gift', 'warning', 'Promo Spesial untuk Anda!', 'Dapatkan diskon hingga 50% untuk semua produk. Promo berlaku hingga akhir bulan ini.', 1, '2026-05-25 01:07:35', '2026-06-13 22:12:35'),
(34, 1, 'fas fa-star', 'primary', 'Berikan Ulasan Produk', 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.', 1, '2026-05-24 06:07:35', '2026-06-13 22:12:35'),
(35, 1, 'fas fa-exclamation-triangle', 'danger', 'Pembayaran Segera Berakhir', 'Pesanan #ORD-20260510-002 akan dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.', 1, '2026-05-24 22:07:35', '2026-06-13 22:12:35'),
(36, 1, 'fas fa-money-bill-wave', 'success', 'Dana Dikembalikan', 'Pengembalian dana pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.', 1, '2026-05-23 06:07:35', '2026-06-13 22:12:35'),
(37, 1, 'fas fa-box', 'info', 'Paket Telah Tiba', 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!', 1, '2026-05-22 06:07:35', '2026-06-13 22:12:35'),
(38, 1, 'fas fa-tag', 'warning', 'Flash Sale Malam Ini!', 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial.', 1, '2026-05-21 06:07:35', '2026-06-13 22:12:35'),
(39, 1, 'fas fa-comment-dots', 'primary', 'Pesan Baru dari Penjual', 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.', 1, '2026-05-20 06:07:35', '2026-06-13 22:12:35'),
(40, 1, 'fas fa-trophy', 'success', 'Selamat! Anda Mendapat Voucher', 'Anda mendapatkan voucher belanja senilai Rp 50.000 untuk pembelian berikutnya.', 1, '2026-05-19 06:07:35', '2026-06-13 22:12:35'),
(41, 1, 'fas fa-check-circle', 'success', 'Pesanan Berhasil Diproses', 'Pesanan #ORD-20260510-001 telah berhasil diproses dan akan segera dikirim. Estimasi pengiriman 2-3 hari kerja.', 1, '2026-05-25 05:37:35', '2026-06-13 22:12:35'),
(42, 1, 'fas fa-shipping-fast', 'info', 'Paket Dalam Pengiriman', 'Paket Anda dengan nomor resi JNE1234567890 sedang dalam perjalanan menuju alamat tujuan.', 1, '2026-05-25 04:07:35', '2026-06-13 22:12:35'),
(43, 1, 'fas fa-gift', 'warning', 'Promo Spesial untuk Anda!', 'Dapatkan diskon hingga 50% untuk semua produk. Promo berlaku hingga akhir bulan ini.', 1, '2026-05-25 01:07:35', '2026-06-13 22:12:35'),
(44, 1, 'fas fa-star', 'primary', 'Berikan Ulasan Produk', 'Anda telah menerima pesanan #ORD-20260508-099. Berikan ulasan untuk membantu pembeli lain.', 1, '2026-05-24 06:07:35', '2026-06-13 22:12:35'),
(45, 1, 'fas fa-exclamation-triangle', 'danger', 'Pembayaran Segera Berakhir', 'Pesanan #ORD-20260510-002 akan dibatalkan jika pembayaran tidak dilakukan dalam 2 jam.', 1, '2026-05-24 22:07:35', '2026-06-13 22:12:35'),
(46, 1, 'fas fa-money-bill-wave', 'success', 'Dana Dikembalikan', 'Pengembalian dana pesanan #ORD-20260505-045 sebesar Rp 150.000 telah diproses ke rekening Anda.', 1, '2026-05-23 06:07:35', '2026-06-13 22:12:35'),
(47, 1, 'fas fa-box', 'info', 'Paket Telah Tiba', 'Paket pesanan #ORD-20260507-078 telah tiba di alamat Anda. Terima kasih telah berbelanja!', 1, '2026-05-22 06:07:35', '2026-06-13 22:12:35'),
(48, 1, 'fas fa-tag', 'warning', 'Flash Sale Malam Ini!', 'Flash Sale mulai pukul 20:00 WIB. Produk pilihan dengan harga spesial.', 1, '2026-05-21 06:07:35', '2026-06-13 22:12:35'),
(49, 1, 'fas fa-comment-dots', 'primary', 'Pesan Baru dari Penjual', 'Anda memiliki pesan baru dari Toko Elektronik ABC terkait pesanan Anda.', 1, '2026-05-20 06:07:35', '2026-06-13 22:12:35'),
(50, 1, 'fas fa-trophy', 'success', 'Selamat! Anda Mendapat Voucher', 'Anda mendapatkan voucher belanja senilai Rp 50.000 untuk pembelian berikutnya.', 1, '2026-05-19 06:07:35', '2026-06-13 22:12:35');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `secret` varchar(100) DEFAULT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `redirect` text NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) NOT NULL,
  `access_token_id` varchar(100) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_code` varchar(50) DEFAULT NULL,
  `guest_token` varchar(100) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `total_price` bigint(20) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `village` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `location_type` varchar(10) DEFAULT NULL,
  `courier` varchar(50) DEFAULT NULL,
  `courier_service` varchar(50) DEFAULT NULL,
  `shipping_cost` bigint(20) DEFAULT 0,
  `status` enum('pending','confirmed','shipping','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_code`, `guest_token`, `customer_name`, `customer_phone`, `notes`, `total_price`, `customer_address`, `province`, `city`, `district`, `village`, `postal_code`, `location_type`, `courier`, `courier_service`, `shipping_cost`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'ORD-20260614-1D701', 'guest_1781399631243_l69ay159b', 'Anwar', '089620710050', 'warna yang bagus', 709000, 'pejambon sumber cirebon', '32', '3209', '3209120', '3209120020', '45156', 'Rumah', 'jne', 'OKE', 24000, 'delivered', '2026-06-13 21:38:25', '2026-06-15 00:23:38'),
(2, 2, 'ORD-20260615-0F1BB', NULL, 'Anwar', '089620710050', 'Saya mau request ukuran L', 766000, 'Wangunharja Jamblang Cirebon', '32', '3209', '3209191', '3209191006', '45155', 'Rumah', 'jne', 'OKE', 16000, 'delivered', '2026-06-15 00:25:48', '2026-06-15 00:28:39');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) NOT NULL,
  `order_id` bigint(20) DEFAULT NULL,
  `product_id` bigint(20) DEFAULT NULL,
  `product_name` varchar(200) DEFAULT NULL,
  `product_cover` varchar(255) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `warna` varchar(255) DEFAULT NULL,
  `style` text DEFAULT NULL,
  `price` bigint(20) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_cover`, `size`, `warna`, `style`, `price`, `quantity`) VALUES
(1, 1, 11, 'Sejiwa Couple By Kumala', 'https://grafidya.id/uploads/product/1781395880_0.jpeg', NULL, NULL, NULL, 375000, 1),
(2, 1, 10, 'Bilqis Couple', 'https://grafidya.id/uploads/product/1781361443_0.jpeg', NULL, NULL, NULL, 155000, 2),
(3, 2, 11, 'Sejiwa Couple By Kumala', 'https://grafidya.id/uploads/product/1781395880_0.jpeg', 'M', 'Hitam', 'B', 375000, 2);

-- --------------------------------------------------------

--
-- Table structure for table `order_trackings`
--

CREATE TABLE `order_trackings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `actor` varchar(255) NOT NULL DEFAULT 'Admin',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_trackings`
--

INSERT INTO `order_trackings` (`id`, `order_id`, `status`, `title`, `description`, `actor`, `created_at`, `updated_at`) VALUES
(1, 1, 'confirmed', 'Pesanan Dikonfirmasi', 'Pesanan telah dikonfirmasi oleh admin dan sedang diproses.', 'Admin', '2026-06-13 21:40:32', '2026-06-13 21:40:32'),
(2, 1, 'shipping', 'Barang Dikirim', 'Barang telah dikemas dan sedang dalam perjalanan ke alamat pembeli.', 'Admin', '2026-06-15 00:23:31', '2026-06-15 00:23:31'),
(3, 1, 'delivered', 'Barang Diterima', 'Barang telah diterima oleh pembeli. Transaksi selesai.', 'Admin', '2026-06-15 00:23:38', '2026-06-15 00:23:38'),
(4, 2, 'confirmed', 'Pesanan Dikonfirmasi', 'barang akan ready dalam 20 hari', 'Admin', '2026-06-15 00:26:34', '2026-06-15 00:26:34'),
(5, 2, 'shipping', 'Barang Dikirim', 'barang akan dikirim', 'Admin', '2026-06-15 00:27:58', '2026-06-15 00:27:58'),
(6, 2, 'delivered', 'Barang Diterima', 'barang akan segera diterima', 'Admin', '2026-06-15 00:28:39', '2026-06-15 00:28:39');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) NOT NULL,
  `category_id` bigint(20) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(180) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `price_discount` decimal(12,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `is_preorder` tinyint(1) DEFAULT 0,
  `weight` int(11) DEFAULT 0 COMMENT 'gram',
  `size` varchar(255) DEFAULT NULL,
  `warna` varchar(255) DEFAULT NULL,
  `style` text DEFAULT NULL,
  `rating` decimal(20,6) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `price_discount`, `stock`, `is_preorder`, `weight`, `size`, `warna`, `style`, `rating`, `created_at`, `updated_at`) VALUES
(10, 18, 'Bilqis Couple', 'bilqis-couple', '<p>𝐵𝐼𝐿𝑄𝐼𝑆 𝐶𝑂𝑈𝑃𝐿𝐸</p>\r\n<p>by. Alietha</p>\r\n<p>&nbsp;</p>\r\n<p>✨ Spesifikasi</p>\r\n<p>&nbsp; &nbsp; &nbsp; 💎 GAMIS</p>\r\n<p>🥀 Material Ity crepe&nbsp;</p>\r\n<p>🥀 Busui Friendly resleting</p>\r\n<p>🥀 Aksen payet dibagian belahan rok dengan kombinasi&nbsp;</p>\r\n<p>🥀 Bordir di bagian tangan&nbsp;&nbsp;</p>\r\n<p>🥀 Wudhu friendly dengan manset kancing mutiara</p>\r\n<p>🥀 Plat A dibagian depan</p>\r\n<p>🥀 Saku di sebelah kanan</p>\r\n<p>🥀 Tali pinggang kanan dan kiri</p>\r\n<p>🥀 Bahan lembut dan flowy&nbsp;</p>\r\n<p>🥀 Size XXXS dan XXS bisa mulai dari 7 tahun&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>💎 Jilbab</p>\r\n<p>❣️Pashmina 75cm x 180cm</p>\r\n<p>❣️Square 115cm x 115cm</p>\r\n<p>❣️Khimar (Panjang depan 90cm</p>\r\n<p>&nbsp; &nbsp; &nbsp;Panjang belakang 120cm)</p>\r\n<p>&nbsp;</p>\r\n<p>&nbsp; &nbsp;💎 KOKO</p>\r\n<p>🔹 Kerah Shanghai</p>\r\n<p>🔹 Bordir dibagian lapis kancing depan</p>\r\n<p>🔹 Saku di kiri depan&nbsp;</p>\r\n<p>🔹 Label Kulit Alietha</p>\r\n<p>🔹 List Hitam dibagian kerah, saku dan lengan&nbsp;</p>\r\n<p>🔹 Terdapat 2 pilihan Lengan panjang atau lengan pendek</p>\r\n<p>🔹 Aman wudhu friendly&nbsp;&nbsp;</p>\r\n<p>🔹 Size XXXS dan XXS koko bisa mulai dari 7 tahun</p>\r\n<p>&nbsp;</p>\r\n<p>✨Terdapat 8 warna pilihan</p>\r\n<p>🪴 Black</p>\r\n<p>🪴 Olive</p>\r\n<p>🪴 Army</p>\r\n<p>🪴 Seagreen</p>\r\n<p>🪴 Broken White</p>\r\n<p>🪴 Milo&nbsp;</p>\r\n<p>🪴 Spruce</p>\r\n<p>🪴 Maroon</p>', 249000.00, 155000.00, 28, 1, 900, NULL, NULL, NULL, 5.000000, '2026-06-13 07:29:48', '2026-06-13 16:30:24'),
(11, 18, 'Sejiwa Couple By Kumala', 'sejiwa-couple-by-kumala', '<p>Bismillahirrahmanirrahim......</p>\r\n<p>&nbsp;</p>\r\n<p>✨LAUNCHING! Sejiwa Couple by KUMALA 💕</p>\r\n<p>~~~~~~~~~</p>\r\n<p>Open Pre-order 25 MEI 2026 - 22 JUNI 2026</p>\r\n<p>&nbsp;</p>\r\n<p>Akhirnya yang ditunggu-tunggu hadir juga! Koleksi Sejiwa Couple resmi launching hari ini. Pas banget buat kamu dan pasangan yang mau tampil serasi tapi tetap elegan dan nggak berlebihan ✨</p>\r\n<p>&nbsp;</p>\r\n<p>Kenapa kamu harus punya Sejiwa Couple?</p>\r\n<p>&nbsp;</p>\r\n<p>Gamis Motif hadir dengan bahan Santorini Printing yang punya efek glossy cantik, tekstur crinkle halus yang nggak gampang kusut, dan ketebalan yang pas. Dipakai seharian tetap terasa halus, lembut, dan flowy mengikuti gerakan. Motif floralnya bikin tampilan makin manis dan berkelas💃🏻✨</p>\r\n<p>&nbsp;</p>\r\n<p>Koko dan bahan Polos bagian bawah gamis Style1, menggunakan bahan Royal Linen. Bahannya lembut, flowy, nggak mudah brudul, dan punya ketebalan yang pas jadi nyaman dipakai untuk acara formal maupun non-formal. Ada aksen benang smoke di bagian koko yang bikin kesan lebih mewah dan elegan✨</p>\r\n<p>&nbsp;</p>\r\n<p>🌸SPESIFIKASI</p>\r\n<p>&nbsp;</p>\r\n<p>✨Dress Style 1</p>\r\n<p>▪️Dress full motif sampai lutut &amp; bagian bawah Polos tanpa motif</p>\r\n<p>▪️List Polos &amp; Terdapat rempel motif di bagian lutut</p>\r\n<p>▪️Resleting depan (busui friendly)</p>\r\n<p>▪️Saku bagian kanan</p>\r\n<p>▪️tangan manset &amp; list Polos bagian kancing tangan&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>✨Dress Style 2</p>\r\n<p>▪️Dress full motif model abaya tanpa potongan pinggang&nbsp;</p>\r\n<p>▪️Rempel di bagian dada</p>\r\n<p>▪️Resleting depan (busui friendly)</p>\r\n<p>▪️Saku bagian kanan</p>\r\n<p>▪️Tangan manset kancing 1</p>\r\n<p>&nbsp;</p>\r\n<p>✨Koko</p>\r\n<p>▪️Kerah koko biasa &amp; Terdapat list bordir di bagian kerah</p>\r\n<p>▪️Kancing full hidup &amp; Terdapat list di bagian samping kancing&nbsp;</p>\r\n<p>▪️Terdapat saku di bagian kiri &amp; lits di bagian atas saku</p>\r\n<p>&nbsp;</p>\r\n<p>✨Terdapat 4 Pilihan warna</p>\r\n<p>▪️BUTTERSCOTCH</p>\r\n<p>▪️COFFE</p>\r\n<p>▪️LATTE</p>\r\n<p>▪️MATCHA</p>', 450000.00, 375000.00, 17, 1, 1000, 'S,M,L,XL', 'Hitam,Putih,Coklat,Merah', 'A,B,C,D', 4.500000, '2026-06-13 17:11:20', '2026-06-14 21:13:05'),
(12, 18, 'Safira Tunik Set Skirt', 'safira-tunik-set-skirt', '<p>\"Safira Tunik Set Skirt\" menggunakan material terbaik rayon twill premium yang sudah tidak diragukan lagi tingkat keamanannya, adem,halus dan lembut. Wajib jadi pilihan koleksimu selanjutnya.</p>\r\n<p>&nbsp;</p>\r\n<p>🌸Spesifikasi Produk Safira Tunik Set Skirt: 🌸</p>\r\n<p>📎 Bahan rayon twill premium, nyaman, adem, halus dan lembut dipakai</p>\r\n<p>📎 Tunik berkancing depan aktif (busui friendly)</p>\r\n<p>📎 Aksen tunik terdapat ploi (lipit) 2 bagian depan</p>\r\n<p>📎 Manset tangan kancing 2 (wudhu friendly) &amp; terdapat logo Nuradiba</p>\r\n<p>📎 Skirt/rok karet pinggang full&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>🌸 Size Chart Safira Tunik Set Skirt: 🌸</p>\r\n<p>📎 All Size&nbsp;</p>\r\n<p>Tunik/Atasan LD 110 PB 110&nbsp;</p>\r\n<p>Skirt/Rok LP 110 PR 95</p>\r\n<p>📎 Big Size</p>\r\n<p>Tunik/Atasan LD 120 PB 115</p>\r\n<p>Skirt/Rok LP 110 PR 105</p>\r\n<p>&nbsp;</p>\r\n<p>🌸 Price list Safira Tunik Set Skirt: 🌸</p>\r\n<p>📎 All Size Rp. 179.00</p>\r\n<p>📎 Big Size Rp. 189.000</p>\r\n<p>&nbsp;</p>\r\n<p>🌸 4 pilihan warna: 🌸</p>\r\n<p>📎 Brown&nbsp;</p>\r\n<p>📎 Black</p>\r\n<p>📎 Peach</p>\r\n<p>&nbsp;📎 Mauve</p>', 185000.00, 179000.00, 50, 1, 500, 'S,M,L,XL', 'Brown,Black,Peach,Mauve', 'Oneset rok', 4.500000, '2026-06-15 22:46:34', '2026-06-15 23:08:02'),
(13, 18, 'Ameera Abaya by Diva Hijab', 'ameera-abaya-by-diva-hijab', '<p>🎨 Terdapat 7 Pilihan Warna Cantik Dengan Dua Model Baju:</p>\r\n<p>1. Black</p>\r\n<p>2. White</p>\r\n<p>3. Navy</p>\r\n<p>4. Blue benhir&nbsp;</p>\r\n<p>5. Burgundy&nbsp;</p>\r\n<p>6. Bata</p>\r\n<p>7. Sage</p>\r\n<p>&nbsp;</p>\r\n<p>💫DETAIL BAHAN</p>\r\n<p>- Material Dress : Woolpeach strech Premium.&nbsp;</p>\r\n<p>- Karakteristik : Halus,adem,tidak mudah kusut, tidak menerawang, mudah disetrika &amp; nyaman dipakai.</p>\r\n<p>&nbsp;</p>\r\n<p>💫SPESIFIKASI AMEERA ABAYA REBORN B3 BY DVA HIJAB :</p>\r\n<p>&nbsp;</p>\r\n<p>&nbsp;ABAYA STYLE 1&nbsp;</p>\r\n<p>- Model simple dan elegant</p>\r\n<p>- Busui &amp; Wudhu friendly.</p>\r\n<p>- Saku dalam di bagian kanan dress.</p>\r\n<p>- Aksen Motif renda khas DVA HIJAB di bagian manset tangan dan bagian badan depan menambah kesan manis.</p>\r\n<p>- tali pinggang menempel di bagian kanan dan kiri.</p>\r\n<p>&nbsp;</p>\r\n<p>- ABAYA STYLE 2</p>\r\n<p>- Model simple dan elegant</p>\r\n<p>- Busui &amp; Wudhu friendly.</p>\r\n<p>- Saku dalam di bagian kanan dress.</p>\r\n<p>- Aksen Motif renda khas DVA HIJAB di bagian bawah lengan tangan dan bagian badan depan menambah kesan manis.</p>\r\n<p>- tali pinggang menempel di bagian kanan dan kiri.</p>\r\n<p>&nbsp;</p>\r\n<p>💫SIZE CHART AMEERA ABAYA REBORN B3 BY DVA HIJAB:</p>\r\n<p>&nbsp;</p>\r\n<p>- XS : LD 92 | PB 130| PL 53</p>\r\n<p>- S : LD 96&nbsp; | PB 130 | PL 55</p>\r\n<p>- M : LD 98 | PB 135 | PL 58</p>\r\n<p>- L : LD 104 | PB 140 | PL 60</p>\r\n<p>- XL : LD 110 | PB 142 | PL 61</p>\r\n<p>&nbsp;&bull;&nbsp; XXL : LD 120 | PB 142 | PL 62</p>\r\n<p>&nbsp;</p>\r\n<p>Ket :</p>\r\n<p>LD (Lingkar Dada)</p>\r\n<p>PB (Panjang Baju)</p>\r\n<p>PL (Panjang Lengan)</p>\r\n<p>&nbsp;</p>\r\n<p>💌 Kotak pemesanan&nbsp;</p>\r\n<p>Mulai Distributor/Agen terdekat dikotamu, @mitra. dva hijab&nbsp;&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>📌 Note :&nbsp;</p>\r\n<p>* Estimasi ready -+ 4-6 Minggu&nbsp;</p>\r\n<p>Setelah CLOSE PRE ORDER (semoga lebih cepat).&nbsp;</p>\r\n<p>* Hasil pencahayaan pada saat pemotretan &amp; perbedaan resolusi pada hp/laptop/komputer akan mempengaruhi hasil tampilan foto katalog.&nbsp;</p>\r\n<p>* Toleransi ukuran baju -+3cm dari size chart.</p>', 249000.00, 189000.00, 50, 1, 250, 'S,M,L,XL,XXL', 'Black,Burgundy,Blue Benhir,Bata,Sage,White', 'Style 1,Style 2', 4.500000, '2026-06-15 23:16:11', '2026-06-15 23:21:07'),
(14, 18, 'Sora Line Dress', 'sora-line-dress', '<p>Bismillah, RESMI OPEN PO SERAGAMAN&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>SORA LINE DRESS ❤️s</p>\r\n<p>&nbsp;</p>\r\n<p>Bahan Wollycrepe.&nbsp; Karakteristik kain lembut,bertekstur seperti pasir dan flowly📌</p>\r\n<p>&nbsp;</p>\r\n<p>Note : warna tidak bisa 100% sama. Panduan warna di Pantone Warna✅</p>\r\n<p>&nbsp;</p>\r\n<p>OPEN PO SAMPAI 25 JUNI✅</p>\r\n<p>Kuota limited harap setor list setiap hari</p>', 199000.00, 177000.00, 30, 1, 500, 'S,M,L,XL,XXL,X,3XL', 'Brown,Orchid,Salem Pink,Maroon,Grey,Army,Cloude Stone', NULL, 4.500000, '2026-06-15 23:28:38', '2026-06-15 23:28:38'),
(15, 23, 'Zivana Sandal', 'zivana-sandal', '<p>𝐒𝐏𝐄𝐒𝐈𝐅𝐈𝐊𝐀𝐒𝐈 𝐙𝐈𝐕𝐀𝐍𝐀 𝐒𝐀𝐍𝐃𝐀𝐋 ✨</p>\r\n<p>&nbsp;</p>\r\n<p>Minza spill spesifikasinya yukkk&hellip;</p>\r\n<p>&nbsp;</p>\r\n<p>👡 Upper material : Premium Synthetic Leather</p>\r\n<p>👡 Insole material : Premium foam 1 cm, dijamin nyaman dan empuk khas sole noza</p>\r\n<p>👡 Outsole material : TPR Anti Slip</p>\r\n<p>👡 Logo noza dengan embosed</p>\r\n<p>👡 Berat tanpa box kurang lebih 420 gr (tanp box) dan 560 (dengan box)</p>\r\n<p>👡 Tinggi 1 cm</p>\r\n<p>👡 Ringan, nyaman, dan cocok dipakai aktivitas harian</p>\r\n<p>Nah pilihan warna nya ada 5 nih, semua warnanya super cantik dan wajib banget dikolpri😍</p>\r\n<p>&nbsp;</p>\r\n<p>1. Black</p>\r\n<p>2. Grey</p>\r\n<p>3. Caramel</p>\r\n<p>4. Choco</p>\r\n<p>5. ⁠Chesnut</p>\r\n<p>&nbsp;</p>', 139000.00, 89000.00, 50, 0, 250, NULL, NULL, NULL, 4.500000, '2026-06-16 00:06:00', '2026-06-16 00:35:38'),
(16, 22, 'Rok Plisket Wanita', 'rok-plisket-wanita', '<p>SKIRT SERIES YASNA BY ALKHANSA DAILYWEAR 💗</p>\r\n<p>&nbsp;</p>\r\n<p>💗SPESIFIKASI&nbsp;</p>\r\n<p>Yasna plisket skirt menggunakan material bahan plisket premium. Bahan ini memiliki karakteristik bahan dengan&nbsp; tekstur lipit lipit kecil, rapi dan permanen yang memberikan kesan anggun, ringan dan modis.</p>\r\n<p>&nbsp;</p>\r\n<p>💗 SIZECHART&nbsp;</p>\r\n<p>- Lingkar pinggang : 60 - 120 cm</p>\r\n<p>- Panjang Rok : 92 - 95 cm</p>\r\n<p>&nbsp;</p>\r\n<p>💗 PRICELIST&nbsp;</p>\r\n<p>- All size : Rp. 65.000</p>\r\n<p>&nbsp;</p>\r\n<p>💗 VARIASI WARNA&nbsp;</p>\r\n<p>&nbsp;</p>\r\n<p>- Black&nbsp;</p>\r\n<p>- Mocca</p>\r\n<p>- Sage</p>\r\n<p>- Caramel</p>\r\n<p>- Maroon</p>\r\n<p>- Purple</p>\r\n<p>- Green</p>\r\n<p>- Beige</p>\r\n<p>- Navy</p>\r\n<p>- Mahogany&nbsp;</p>\r\n<p>- White&nbsp;</p>\r\n<p>- Denim</p>\r\n<p>- Dark grey</p>\r\n<p>- Milo</p>', 99000.00, 65000.00, 50, 0, 250, NULL, NULL, NULL, 4.500000, '2026-06-16 07:26:42', '2026-06-16 07:28:50'),
(17, 24, 'Batik Kemeja Pria', 'batik-kemeja-pria', '<p>NEW SERIES.. PANDAWA BATIK&nbsp; &nbsp;&nbsp;</p>\r\n<p>by @Watana_Cloth</p>\r\n<p>Series terbaru dari watana, kemeja batik dengan motif elegant.. Dengan cutting slimfit berbahan katun prima dobel furing.. cocok nih buat kembaran keluarga atau sebagai kemeja kerja..</p>\r\n<p>Terdapat beberapa pilihan size untuk :</p>\r\n<p>---------------------------------------</p>\r\n<p>PANJANG/PENDEK..&nbsp;</p>\r\n<p>M --- LD 106-108/ 70 (BB 50-60) -- Rp 210.000,-</p>\r\n<p>L --- LD 110-112/ 72&nbsp; (BB 60-75) -- Rp 220.000,-</p>\r\n<p>XL --- LD 114-116/ 74 (BB 75-84)&nbsp; -- Rp 230.000,-</p>\r\n<p>XXL --- LD 118-120/ 78 (BB 84-95) -- Rp 240.000,-</p>', 285000.00, 249000.00, 50, 0, 200, NULL, NULL, NULL, 4.500000, '2026-06-16 07:35:49', '2026-06-16 07:36:11');

-- --------------------------------------------------------

--
-- Table structure for table `product_campaigns`
--

CREATE TABLE `product_campaigns` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `type` enum('flash_sale','popular','terlaris','promo') NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_campaigns`
--

INSERT INTO `product_campaigns` (`id`, `name`, `type`, `is_active`, `start_date`, `end_date`, `created_at`, `updated_at`) VALUES
(1, 'Flash Sale April - Mei', 'flash_sale', 1, '2026-04-28 10:32:00', '2026-05-31 10:32:00', '2026-04-28 03:32:41', '2026-05-18 19:36:33'),
(2, 'Produk Populer', 'popular', 1, NULL, NULL, '2026-04-28 03:32:41', '2026-05-18 19:36:31'),
(3, 'Paling Laris', 'terlaris', 1, NULL, NULL, '2026-05-18 03:26:24', '2026-05-18 19:36:31'),
(4, 'Promo Bulan ini', 'promo', 1, NULL, NULL, '2026-05-18 19:25:11', '2026-05-18 20:04:02');

-- --------------------------------------------------------

--
-- Table structure for table `product_campaign_items`
--

CREATE TABLE `product_campaign_items` (
  `id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `campaign_id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_campaign_items`
--

INSERT INTO `product_campaign_items` (`id`, `product_id`, `campaign_id`) VALUES
(3, 10, 2),
(10, 11, 3),
(14, 12, 2),
(19, 13, 2),
(20, 14, 2),
(25, 15, 2),
(28, 16, 2),
(30, 17, 2);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) NOT NULL,
  `product_id` bigint(20) NOT NULL,
  `image_url` text NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `is_primary`, `created_at`) VALUES
(1, 10, 'uploads/product/1781361443_0.jpeg', 1, '2026-06-13 07:37:23'),
(2, 11, 'uploads/product/1781395880_0.jpeg', 1, '2026-06-13 17:11:20'),
(7, 11, 'uploads/product/1781396077_0.jpeg', 0, '2026-06-13 17:14:37'),
(8, 11, 'uploads/product/1781396077_1.jpeg', 0, '2026-06-13 17:14:37'),
(9, 11, 'uploads/product/1781396099_0.jpeg', 0, '2026-06-13 17:14:59'),
(10, 11, 'uploads/product/1781396099_1.jpeg', 0, '2026-06-13 17:14:59'),
(11, 11, 'uploads/product/1781396099_2.jpeg', 0, '2026-06-13 17:14:59'),
(12, 11, 'uploads/product/1781396099_3.jpeg', 0, '2026-06-13 17:14:59'),
(14, 12, 'uploads/product/1781590011_0.jpeg', 1, '2026-06-15 23:06:51'),
(15, 12, 'uploads/product/1781590082_0.jpeg', 0, '2026-06-15 23:08:02'),
(16, 12, 'uploads/product/1781590082_1.jpeg', 0, '2026-06-15 23:08:02'),
(17, 12, 'uploads/product/1781590082_2.jpeg', 0, '2026-06-15 23:08:02'),
(18, 12, 'uploads/product/1781590082_3.jpeg', 0, '2026-06-15 23:08:02'),
(19, 13, 'uploads/product/1781590571_0.jpeg', 1, '2026-06-15 23:16:11'),
(20, 13, 'uploads/product/1781590612_0.jpeg', 0, '2026-06-15 23:16:52'),
(21, 13, 'uploads/product/1781590612_1.jpeg', 0, '2026-06-15 23:16:52'),
(22, 13, 'uploads/product/1781590612_2.jpeg', 0, '2026-06-15 23:16:52'),
(23, 13, 'uploads/product/1781590612_3.jpeg', 0, '2026-06-15 23:16:52'),
(24, 13, 'uploads/product/1781590612_4.jpeg', 0, '2026-06-15 23:16:52'),
(25, 13, 'uploads/product/1781590612_5.jpeg', 0, '2026-06-15 23:16:52'),
(26, 13, 'uploads/product/1781590612_6.jpeg', 0, '2026-06-15 23:16:52'),
(27, 13, 'uploads/product/1781590612_7.jpeg', 0, '2026-06-15 23:16:52'),
(28, 13, 'uploads/product/1781590612_8.jpeg', 0, '2026-06-15 23:16:52'),
(29, 13, 'uploads/product/1781590612_9.jpeg', 0, '2026-06-15 23:16:52'),
(30, 13, 'uploads/product/1781590612_10.jpeg', 0, '2026-06-15 23:16:53'),
(31, 13, 'uploads/product/1781590613_11.jpeg', 0, '2026-06-15 23:16:53'),
(32, 13, 'uploads/product/1781590613_12.jpeg', 0, '2026-06-15 23:16:53'),
(33, 13, 'uploads/product/1781590613_13.jpeg', 0, '2026-06-15 23:16:53'),
(34, 13, 'uploads/product/1781590613_14.jpeg', 0, '2026-06-15 23:16:53'),
(35, 13, 'uploads/product/1781590613_15.jpeg', 0, '2026-06-15 23:16:53'),
(36, 13, 'uploads/product/1781590663_0.jpeg', 0, '2026-06-15 23:17:43'),
(37, 13, 'uploads/product/1781590663_1.jpeg', 0, '2026-06-15 23:17:43'),
(38, 13, 'uploads/product/1781590663_2.jpeg', 0, '2026-06-15 23:17:43'),
(39, 13, 'uploads/product/1781590663_3.jpeg', 0, '2026-06-15 23:17:43'),
(40, 14, 'uploads/product/1781591318_0.jpeg', 1, '2026-06-15 23:28:38'),
(41, 15, 'uploads/product/1781593560_0.jpeg', 1, '2026-06-16 00:06:00'),
(42, 15, 'uploads/product/1781593612_0.jpeg', 0, '2026-06-16 00:06:52'),
(43, 15, 'uploads/product/1781593612_1.jpeg', 0, '2026-06-16 00:06:52'),
(44, 15, 'uploads/product/1781593612_2.jpeg', 0, '2026-06-16 00:06:52'),
(45, 15, 'uploads/product/1781593612_3.jpeg', 0, '2026-06-16 00:06:52'),
(46, 15, 'uploads/product/1781593612_4.jpeg', 0, '2026-06-16 00:06:52'),
(47, 16, 'uploads/product/1781620002_0.jpeg', 1, '2026-06-16 07:26:42'),
(48, 16, 'uploads/product/1781620033_0.jpeg', 0, '2026-06-16 07:27:13'),
(49, 16, 'uploads/product/1781620033_1.jpeg', 0, '2026-06-16 07:27:13'),
(50, 16, 'uploads/product/1781620033_2.jpeg', 0, '2026-06-16 07:27:13'),
(51, 16, 'uploads/product/1781620033_3.jpeg', 0, '2026-06-16 07:27:13'),
(52, 16, 'uploads/product/1781620033_4.jpeg', 0, '2026-06-16 07:27:13'),
(53, 16, 'uploads/product/1781620033_5.jpeg', 0, '2026-06-16 07:27:13'),
(54, 16, 'uploads/product/1781620033_6.jpeg', 0, '2026-06-16 07:27:13'),
(55, 16, 'uploads/product/1781620033_7.jpeg', 0, '2026-06-16 07:27:13'),
(56, 16, 'uploads/product/1781620033_8.jpeg', 0, '2026-06-16 07:27:13'),
(57, 16, 'uploads/product/1781620033_9.jpeg', 0, '2026-06-16 07:27:13'),
(58, 16, 'uploads/product/1781620033_10.jpeg', 0, '2026-06-16 07:27:13'),
(59, 16, 'uploads/product/1781620033_11.jpeg', 0, '2026-06-16 07:27:13'),
(60, 16, 'uploads/product/1781620033_12.jpeg', 0, '2026-06-16 07:27:13'),
(61, 17, 'uploads/product/1781620549_0.jpeg', 1, '2026-06-16 07:35:49'),
(62, 17, 'uploads/product/1781620571_0.jpeg', 0, '2026-06-16 07:36:11'),
(63, 17, 'uploads/product/1781620571_1.jpeg', 0, '2026-06-16 07:36:11'),
(64, 17, 'uploads/product/1781620571_2.jpeg', 0, '2026-06-16 07:36:11'),
(65, 17, 'uploads/product/1781620571_3.jpeg', 0, '2026-06-16 07:36:11'),
(66, 17, 'uploads/product/1781620571_4.jpeg', 0, '2026-06-16 07:36:11'),
(67, 17, 'uploads/product/1781620571_5.jpeg', 0, '2026-06-16 07:36:11');

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

CREATE TABLE `product_sizes` (
  `id` bigint(20) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `price_discount` decimal(15,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `return_code` varchar(30) NOT NULL COMMENT 'RTN-YYYYMMDD-XXX',
  `order_id` varchar(50) NOT NULL COMMENT 'Nomor pesanan referensi',
  `user_id` bigint(20) UNSIGNED NOT NULL COMMENT 'FK ke tabel users',
  `product_name` varchar(255) NOT NULL,
  `qty` smallint(6) NOT NULL DEFAULT 1,
  `price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `jenis_kembali` enum('refund','tukar_barang') NOT NULL DEFAULT 'refund',
  `alasan` varchar(100) NOT NULL,
  `keterangan` text NOT NULL,
  `status` enum('pending','diproses','disetujui','ditolak','selesai') NOT NULL DEFAULT 'pending',
  `alasan_tolak` text DEFAULT NULL COMMENT 'Diisi admin jika ditolak',
  `dana_kembali` decimal(15,2) DEFAULT NULL COMMENT 'Nominal dana yang dikembalikan',
  `nomor_resi` varchar(100) DEFAULT NULL COMMENT 'Resi pengiriman barang balik',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `returns`
--

INSERT INTO `returns` (`id`, `return_code`, `order_id`, `user_id`, `product_name`, `qty`, `price`, `jenis_kembali`, `alasan`, `keterangan`, `status`, `alasan_tolak`, `dana_kembali`, `nomor_resi`, `created_at`, `updated_at`) VALUES
(9, 'RTN-20260614-E53E5', 'ORD-20260614-1D701', 2, 'baju', 1, 50000.00, 'tukar_barang', 'Ukuran tidak sesuai', 'saya ingin tukar barang', 'pending', NULL, NULL, NULL, '2026-06-13 22:31:24', '2026-06-13 22:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `return_images`
--

CREATE TABLE `return_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `return_id` bigint(20) UNSIGNED NOT NULL,
  `file_path` varchar(500) NOT NULL COMMENT 'Relatif dari public/',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `return_images`
--

INSERT INTO `return_images` (`id`, `return_id`, `file_path`, `created_at`) VALUES
(1, 9, 'uploads/return/RTN-20260614-E53E5_1781415084_6a2e3cace5d82.jpeg', '2026-06-13 22:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `shops`
--

CREATE TABLE `shops` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_toko` varchar(100) NOT NULL,
  `hp_toko` varchar(20) NOT NULL,
  `telp_toko` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `province` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `village` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shops`
--

INSERT INTO `shops` (`id`, `nama_toko`, `hp_toko`, `telp_toko`, `email`, `alamat`, `province`, `city`, `district`, `village`, `postal_code`, `logo`, `created_at`, `updated_at`) VALUES
(1, 'Nayara Hijab', '08889432403', '021363843', 'yayahsupiyana96@gmail.com', 'Blok Kesambi RT 09 RW 03 Desa Getasan Kec Depok Kab Cirebon - Jawa Barat', '32', '3209', '3209141', '3209141004', '45155', 'logo_1781360073.jpeg', '2026-06-12 01:12:07', '2026-06-13 07:14:33');

-- --------------------------------------------------------

--
-- Table structure for table `sub_menu`
--

CREATE TABLE `sub_menu` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `menu_id` varchar(11) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `uri` varchar(100) DEFAULT NULL,
  `level_id` varchar(100) DEFAULT NULL,
  `deleted` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_username` varchar(100) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_username` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_menu`
--

INSERT INTO `sub_menu` (`id`, `menu_id`, `nama`, `icon`, `uri`, `level_id`, `deleted`, `created_by`, `created_username`, `updated_by`, `updated_username`, `created_at`, `updated_at`) VALUES
(1, '1', 'Kategori', 'fa fa-envelope', 'category', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:35:49', '2026-04-27 20:36:03'),
(2, '1', 'Item', 'fa fa-folder-open', 'items', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-27 20:36:49', '2026-04-27 20:37:03'),
(3, '2', 'Carousel', 'fa fa-image', 'carousel', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-28 02:29:14', '2026-04-28 02:29:21'),
(4, '2', 'Campaign', 'fa fa-globe', 'campaign', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-04-29 21:23:16', '2026-05-18 19:23:33'),
(5, '2', 'Couriers', 'fa fa-globe', 'courier', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-05-06 01:13:17', '2026-05-06 01:13:22'),
(6, '2', 'My Shop', 'fa fa-home', 'my_shop', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-06-11 17:54:19', '2026-06-11 17:54:31'),
(7, '2', 'Message', 'fa fa-envelope', 'message', '1', 0, 1, 'dikyanwar22@gmail.com', 1, 'dikyanwar22@gmail.com', '2026-06-12 18:06:48', '2026-06-12 18:06:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `gender` enum('1','2') NOT NULL DEFAULT '2' COMMENT '1=Laki-laki, 2=Perempuan',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `level_id` int(11) DEFAULT NULL,
  `avatar` varchar(100) DEFAULT NULL,
  `province` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `district` varchar(50) DEFAULT NULL,
  `village` varchar(50) DEFAULT NULL,
  `postal_code` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `is_active` enum('0','1') DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `gender`, `email_verified_at`, `phone`, `password`, `level_id`, `avatar`, `province`, `city`, `district`, `village`, `postal_code`, `address`, `remember_token`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Diky Anwar', 'dikyanwar22@gmail.com', '1', NULL, '08932932932', '$2y$10$ifLfJG9lCDXA9oNI.CugkeiSl8gxgu61iArAeqBf1Qu6f5N/mopdm', 1, '1778724360_1.png', '32', '3208', '3208060', '3208060014', '45155', 'plumbon cirebon jawa barat', NULL, '1', '2026-01-10 16:39:16', '2026-05-14 07:07:16'),
(2, 'Anwar', 'anwar@gmail.com', '1', NULL, '089620710050', '$2y$10$pKkueXKyI25Q1Elf.zcAQ.p3yema5s/0rY.rdvE2eziWf3ZOLqX8S', 2, '1781408980_2.jpg', '32', '3209', '3209140', '3209140028', '45155', 'Kedungsana', NULL, '1', '2026-06-13 20:08:25', '2026-06-13 21:00:47'),
(3, 'rois', 'rois@gmail.com', '2', NULL, NULL, '$2y$10$1wbYnXZ6YgaDWffVspjNFeaE.mlMDlV16TOjSFzG2FWuxxjfzML06', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', '2026-06-13 22:45:52', '2026-06-13 22:45:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `api`
--
ALTER TABLE `api`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `api_list`
--
ALTER TABLE `api_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buyer_returns`
--
ALTER TABLE `buyer_returns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_return_no` (`return_no`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_order_no` (`order_no`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_submitted_at` (`submitted_at`);

--
-- Indexes for table `buyer_return_photos`
--
ALTER TABLE `buyer_return_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_return_id` (`return_id`);

--
-- Indexes for table `carousel`
--
ALTER TABLE `carousel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_guest_token` (`guest_token`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`,`name`) USING BTREE;

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `couriers`
--
ALTER TABLE `couriers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `courier_services`
--
ALTER TABLE `courier_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_courier_id` (`courier_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `menu_uri_unique` (`uri`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_auth_codes_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_trackings`
--
ALTER TABLE `order_trackings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_products_category` (`category_id`);

--
-- Indexes for table `product_campaigns`
--
ALTER TABLE `product_campaigns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_campaign_items`
--
ALTER TABLE `product_campaign_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_campaign_product` (`product_id`),
  ADD KEY `fk_campaign` (`campaign_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_images_product` (`product_id`);

--
-- Indexes for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `return_images`
--
ALTER TABLE `return_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_return_images_return` (`return_id`);

--
-- Indexes for table `shops`
--
ALTER TABLE `shops`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_menu`
--
ALTER TABLE `sub_menu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_menu_uri_unique` (`uri`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `api`
--
ALTER TABLE `api`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `api_list`
--
ALTER TABLE `api_list`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `buyer_returns`
--
ALTER TABLE `buyer_returns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `buyer_return_photos`
--
ALTER TABLE `buyer_return_photos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carousel`
--
ALTER TABLE `carousel`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `couriers`
--
ALTER TABLE `couriers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `courier_services`
--
ALTER TABLE `courier_services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `level`
--
ALTER TABLE `level`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_trackings`
--
ALTER TABLE `order_trackings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `product_campaigns`
--
ALTER TABLE `product_campaigns`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `product_campaign_items`
--
ALTER TABLE `product_campaign_items`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `product_sizes`
--
ALTER TABLE `product_sizes`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `return_images`
--
ALTER TABLE `return_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `shops`
--
ALTER TABLE `shops`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sub_menu`
--
ALTER TABLE `sub_menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buyer_returns`
--
ALTER TABLE `buyer_returns`
  ADD CONSTRAINT `fk_buyer_returns_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `buyer_return_photos`
--
ALTER TABLE `buyer_return_photos`
  ADD CONSTRAINT `fk_buyer_return_photos_return` FOREIGN KEY (`return_id`) REFERENCES `buyer_returns` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `courier_services`
--
ALTER TABLE `courier_services`
  ADD CONSTRAINT `fk_courier` FOREIGN KEY (`courier_id`) REFERENCES `couriers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_campaign_items`
--
ALTER TABLE `product_campaign_items`
  ADD CONSTRAINT `fk_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `product_campaigns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_campaign_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `return_images`
--
ALTER TABLE `return_images`
  ADD CONSTRAINT `fk_return_images_return` FOREIGN KEY (`return_id`) REFERENCES `returns` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
