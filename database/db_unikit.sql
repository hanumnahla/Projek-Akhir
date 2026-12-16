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


-- Dumping database structure for db_unikit
CREATE DATABASE IF NOT EXISTS `db_unikit` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_unikit`;

-- Dumping structure for table db_unikit.articles
CREATE TABLE IF NOT EXISTS `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_id` bigint unsigned DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `status` enum('Draft','Published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_author_id_foreign` (`author_id`),
  CONSTRAINT `articles_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.articles: ~0 rows (approximately)

-- Dumping structure for table db_unikit.attendances
CREATE TABLE IF NOT EXISTS `attendances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `registration_id` bigint unsigned NOT NULL,
  `checked_in_by` bigint unsigned DEFAULT NULL,
  `attendance_status` enum('Present','Absent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Absent',
  `checked_in_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendances_registration_id_unique` (`registration_id`),
  KEY `attendances_checked_in_by_foreign` (`checked_in_by`),
  CONSTRAINT `attendances_checked_in_by_foreign` FOREIGN KEY (`checked_in_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `attendances_registration_id_foreign` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.attendances: ~0 rows (approximately)

-- Dumping structure for table db_unikit.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.cache: ~0 rows (approximately)

-- Dumping structure for table db_unikit.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.cache_locks: ~0 rows (approximately)

-- Dumping structure for table db_unikit.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categories_parent_id_foreign` (`parent_id`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.categories: ~36 rows (approximately)
INSERT INTO `categories` (`id`, `name`, `description`, `banner`, `parent_id`, `created_at`, `updated_at`) VALUES
	(1, 'Seminar', 'Kategori event Seminar', 'categories/seminar.jpg', NULL, '2026-12-08 00:26:41', '2026-12-11 23:56:57'),
	(2, 'Teknologi Digital', 'Subkategori Teknologi Digital', 'categories/seminar6.png', 1, '2026-12-08 00:26:41', '2026-12-08 19:06:02'),
	(3, 'Karier', 'Subkategori Karier', 'categories/seminar5.png', 1, '2026-12-08 00:26:41', '2026-12-08 19:06:51'),
	(4, 'Kewirausahaan', 'Subkategori Kewirausahaan', 'categories/seminar4.png', 1, '2026-12-08 00:26:41', '2026-12-08 19:07:12'),
	(5, 'Pendidikan', 'Subkategori Pendidikan', 'categories/seminar7.png', 1, '2026-12-08 00:26:41', '2026-12-08 19:08:40'),
	(6, 'Bisnis', 'Subkategori Bisnis', 'categories/seminar3.jpg', 1, '2026-12-08 00:26:41', '2026-12-08 19:08:52'),
	(7, 'Workshop', 'Kategori event Workshop', 'categories/workshop.jpg', NULL, '2026-12-08 00:26:41', '2026-12-11 23:58:09'),
	(8, 'UI/UX Design', 'Subkategori UI/UX Design', NULL, 7, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(9, 'Web Development', 'Subkategori Web Development', NULL, 7, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(10, 'Mobile Development', 'Subkategori Mobile Development', NULL, 7, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(11, 'Digital Marketing', 'Subkategori Digital Marketing', NULL, 7, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(12, 'Data Science', 'Subkategori Data Science', NULL, 7, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(13, 'Kompetisi', 'Kategori event Kompetisi', 'categories/kompetisi.jpg', NULL, '2026-12-08 00:26:41', '2026-12-11 23:56:43'),
	(14, 'Pemrograman', 'Subkategori Pemrograman', NULL, 13, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(15, 'UI/UX', 'Subkategori UI/UX', NULL, 13, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(16, 'Business Plan', 'Subkategori Business Plan', NULL, 13, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(17, 'Desain Grafis', 'Subkategori Desain Grafis', NULL, 13, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(18, 'Karya Ilmiah', 'Subkategori Karya Ilmiah', NULL, 13, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(19, 'Hiburan', 'Kategori event Hiburan', 'categories/hiburan.jpg', NULL, '2026-12-08 00:26:41', '2026-12-11 23:56:31'),
	(20, 'Musik', 'Subkategori Musik', NULL, 19, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(21, 'Seni', 'Subkategori Seni', NULL, 19, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(22, 'Budaya', 'Subkategori Budaya', NULL, 19, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(23, 'Festival', 'Subkategori Festival', NULL, 19, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(24, 'Pertunjukan', 'Subkategori Pertunjukan', NULL, 19, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(25, 'Webinar', 'Kategori event Webinar', 'categories/webinar.jpg', NULL, '2026-12-08 00:26:41', '2026-12-11 23:57:09'),
	(26, 'Artificial Intelligence', 'Subkategori Artificial Intelligence', NULL, 25, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(27, 'Cyber Security', 'Subkategori Cyber Security', NULL, 25, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(28, 'Karier', 'Subkategori Karier', NULL, 25, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(29, 'Teknologi', 'Subkategori Teknologi', NULL, 25, '2026-12-08 00:26:41', '2026-12-08 00:26:41'),
	(30, 'Bisnis Digital', 'Subkategori Bisnis Digital', NULL, 25, '2026-12-08 00:26:42', '2026-12-08 00:26:42'),
	(31, 'Gathering', 'Kategori event Gathering', 'categories/gathering.jpg', NULL, '2026-12-08 00:26:42', '2026-12-11 23:56:17'),
	(32, 'Alumni', 'Subkategori Alumni', NULL, 31, '2026-12-08 00:26:42', '2026-12-08 00:26:42'),
	(33, 'Komunitas', 'Subkategori Komunitas', NULL, 31, '2026-12-08 00:26:42', '2026-12-08 00:26:42'),
	(34, 'Networking', 'Subkategori Networking', NULL, 31, '2026-12-08 00:26:42', '2026-12-08 00:26:42'),
	(35, 'Reuni', 'Subkategori Reuni', NULL, 31, '2026-12-08 00:26:42', '2026-12-08 00:26:42'),
	(36, 'Kebersamaan', 'Subkategori Kebersamaan', NULL, 31, '2026-12-08 00:26:42', '2026-12-08 00:26:42');

-- Dumping structure for table db_unikit.contact_messages
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Belum Dibaca','Sudah Dibaca') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Dibaca',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.contact_messages: ~1 rows (approximately)
INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'Rahardiana F.N', 'rhrdiana.21@gmail.com', '082146651941', 'Saran', 'Tambah lebih banyak kategori', 'Belum Dibaca', '2026-12-14 21:44:05', '2026-12-14 21:44:05');

-- Dumping structure for table db_unikit.events
CREATE TABLE IF NOT EXISTS `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `registration_start` date DEFAULT NULL,
  `registration_end` date DEFAULT NULL,
  `event_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `quota` int unsigned NOT NULL,
  `poster` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organizer` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Draft','Published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `events_category_id_foreign` (`category_id`),
  CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.events: ~2 rows (approximately)
INSERT INTO `events` (`id`, `category_id`, `name`, `description`, `registration_start`, `registration_end`, `event_date`, `start_time`, `end_time`, `location`, `price`, `quota`, `poster`, `organizer`, `status`, `created_at`, `updated_at`) VALUES
	(1, 32, 'Alumni Connect 2027: Building Our Future', 'Acara pertemuan alumni untuk mempererat hubungan, berbagi pengalaman karier, dan membangun peluang kolaborasi.', '2027-01-10', '2027-01-17', '2027-01-20', '08:00:00', '12:00:00', 'Hotel Grasia, Semarang', 75000.00, 150, 'posters/seminar2.jpg', 'Ikatan Alumni Universitas', 'Published', '2026-12-08 21:56:32', '2026-12-09 00:54:22'),
	(2, 34, 'Networking Connect 2027', 'Acara networking yang mempertemukan mahasiswa, profesional, dan pengusaha muda untuk memperluas relasi, bertukar pengalaman, serta membangun peluang kolaborasi melalui sesi perkenalan dan diskusi bersama.', '2026-12-01', '2026-12-17', '2026-12-30', '10:00:00', '13:00:00', 'Padma Hotel Semarang', 350000.00, 75, 'posters/seminar1.jpg', 'NextGen Business Community', 'Published', '2026-12-09 01:01:12', '2026-12-09 01:01:12');

-- Dumping structure for table db_unikit.event_committees
CREATE TABLE IF NOT EXISTS `event_committees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `event_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_at` date DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_committees_event_id_user_id_unique` (`event_id`,`user_id`),
  KEY `event_committees_user_id_foreign` (`user_id`),
  CONSTRAINT `event_committees_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `event_committees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.event_committees: ~0 rows (approximately)

-- Dumping structure for table db_unikit.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table db_unikit.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.jobs: ~0 rows (approximately)

-- Dumping structure for table db_unikit.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.job_batches: ~0 rows (approximately)

-- Dumping structure for table db_unikit.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.migrations: ~19 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_12_08_070818_add_register_fields_to_users_table', 2),
	(5, '2026_12_08_071232_create_categories_table', 3),
	(6, '2026_12_08_071331_create_events_table', 4),
	(7, '2026_12_08_071528_create_registrations_table', 5),
	(8, '2026_12_08_071630_create_payments_table', 6),
	(9, '2026_12_08_071716_create_tickets_table', 7),
	(10, '2026_12_08_071813_create_attendances_table', 8),
	(11, '2026_12_08_071901_create_event_committees_table', 9),
	(12, '2026_12_09_013804_add_banner_to_categories_table', 10),
	(13, '2026_12_09_021705_add_registration_dates_to_events_table', 11),
	(14, '2026_12_15_021902_create_articles_table', 12),
	(15, '2026_12_15_032932_create_contact_messages_table', 13),
	(16, '2026_12_15_062240_add_payment_url_to_payments_table', 14),
	(17, '2026_12_15_202456_create_ticket_types_table', 15),
	(18, '2026_12_15_202504_add_ticket_type_id_to_registrations_table', 15),
	(19, '2026_12_15_204923_add_panitia_fields_to_users_and_event_committees', 16);

-- Dumping structure for table db_unikit.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table db_unikit.payments
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `registration_id` bigint unsigned NOT NULL,
  `order_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `snap_token` text COLLATE utf8mb4_unicode_ci,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_url` text COLLATE utf8mb4_unicode_ci,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `proof` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` enum('Pending','Approved','Rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_registration_id_unique` (`registration_id`),
  UNIQUE KEY `order_id` (`order_id`),
  CONSTRAINT `payments_registration_id_foreign` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.payments: ~6 rows (approximately)
INSERT INTO `payments` (`id`, `registration_id`, `order_id`, `snap_token`, `transaction_id`, `payment_url`, `amount`, `payment_method`, `proof`, `payment_status`, `verified_at`, `created_at`, `updated_at`) VALUES
	(3, 7, 'INV261215083829BVXWE', NULL, NULL, NULL, 86250.00, 'ShopeePay', NULL, 'Pending', NULL, '2026-12-15 01:30:07', '2026-12-15 01:38:29'),
	(5, 10, 'INV261215163437YGMET', '8e285631-6d5b-4d9e-a2f9-6fd10d47da0c', NULL, 'https://app.sandbox.midtrans.com/snap/v4/redirection/8e285631-6d5b-4d9e-a2f9-6fd10d47da0c', 402500.00, 'Midtrans Snap', NULL, 'Pending', NULL, '2026-12-15 09:34:37', '2026-12-15 09:34:38'),
	(6, 11, 'INV2612152256147MJYZ', 'b99efc38-d15b-42b5-9ced-1d9e2716ecd5', NULL, 'https://app.sandbox.midtrans.com/snap/v4/redirection/b99efc38-d15b-42b5-9ced-1d9e2716ecd5', 402500.00, 'Midtrans Snap', NULL, 'Approved', '2026-12-15 16:01:46', '2026-12-15 15:56:14', '2026-12-15 16:01:46'),
	(7, 12, 'INV261216002613VFC3G', '08759489-d558-40ef-bbe6-1a1d64c342e3', NULL, 'https://app.sandbox.midtrans.com/snap/v4/redirection/08759489-d558-40ef-bbe6-1a1d64c342e3', 86250.00, 'Midtrans Snap', NULL, 'Approved', '2026-12-15 17:28:47', '2026-12-15 17:04:21', '2026-12-15 17:28:47'),
	(8, 13, 'INV261216013308CWGR2', '59aa7213-f646-4711-a8b4-b6aced9fc683', NULL, 'https://app.sandbox.midtrans.com/snap/v4/redirection/59aa7213-f646-4711-a8b4-b6aced9fc683', 402500.00, 'Midtrans Snap', NULL, 'Pending', NULL, '2026-12-15 17:44:30', '2026-12-15 18:33:09'),
	(9, 14, 'INV261216005225SKQKR', '05f7dee6-70b2-4a12-81b2-80601cd5d310', NULL, 'https://app.sandbox.midtrans.com/snap/v4/redirection/05f7dee6-70b2-4a12-81b2-80601cd5d310', 86250.00, 'Midtrans Snap', NULL, 'Pending', NULL, '2026-12-15 17:46:05', '2026-12-15 17:52:26');

-- Dumping structure for table db_unikit.registrations
CREATE TABLE IF NOT EXISTS `registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nama_pemesan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_pemesan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_identitas` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_tiket` int unsigned NOT NULL DEFAULT '1',
  `event_id` bigint unsigned NOT NULL,
  `ticket_type_id` bigint unsigned DEFAULT NULL,
  `registration_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registration_status` enum('Pending','Approved','Rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `registered_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `registrations_user_id_event_id_unique` (`user_id`,`event_id`),
  UNIQUE KEY `registrations_registration_code_unique` (`registration_code`),
  KEY `registrations_event_id_foreign` (`event_id`),
  KEY `registrations_ticket_type_id_foreign` (`ticket_type_id`),
  CONSTRAINT `registrations_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `registrations_ticket_type_id_foreign` FOREIGN KEY (`ticket_type_id`) REFERENCES `ticket_types` (`id`) ON DELETE SET NULL,
  CONSTRAINT `registrations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.registrations: ~6 rows (approximately)
INSERT INTO `registrations` (`id`, `user_id`, `nama_pemesan`, `email_pemesan`, `no_hp`, `no_identitas`, `tanggal_lahir`, `jenis_kelamin`, `jumlah_tiket`, `event_id`, `ticket_type_id`, `registration_code`, `registration_status`, `registered_at`, `created_at`, `updated_at`) VALUES
	(7, 4, 'Rahardiana F.N', 'rhrdiana.21@gmail.com', '82146651941', '12345678909876', '2002-12-21', 'Perempuan', 1, 1, NULL, 'REGAHYTYQZCPDS3', 'Pending', '2026-12-15 01:30:07', '2026-12-15 01:30:07', '2026-12-15 01:38:29'),
	(10, 5, 'harkit', 'harkit@gmail.com', '82146651941', '12345678909876', '2002-12-21', 'Perempuan', 1, 2, NULL, 'REGQPVVSMJH4ULS', 'Pending', '2026-12-15 09:34:37', '2026-12-15 09:34:37', '2026-12-15 09:34:37'),
	(11, 6, 'tiara', 'haha@gmail.com', '895359486851', '63196617291', '2026-02-16', 'Perempuan', 1, 2, NULL, 'REG8DD3GKNXOUWR', 'Approved', '2026-12-15 15:56:14', '2026-12-15 15:56:14', '2026-12-15 16:01:46'),
	(12, 6, 'eca', 'hanum76543@gmail.com', '895359486851', '63196617291', '2005-03-10', 'Perempuan', 1, 1, NULL, 'REGNV3XWQTBGLEL', 'Approved', '2026-12-15 17:04:21', '2026-12-15 17:04:21', '2026-12-15 17:28:47'),
	(13, 7, 'Mark Lee', 'hanumnahlaa@gmail.com', '8929710237207', '28130246012', '2015-06-16', 'Laki-laki', 1, 2, NULL, 'REG7EAQLE0UEWMI', 'Pending', '2026-12-15 17:44:30', '2026-12-15 17:44:30', '2026-12-15 18:33:08'),
	(14, 7, 'Mark Lee', 'hanumnahlaa@gmail.com', '8929710237207', '28130246012', '2009-03-16', 'Laki-laki', 1, 1, NULL, 'REGNEC2ILDEKRLC', 'Pending', '2026-12-15 17:46:05', '2026-12-15 17:46:05', '2026-12-15 17:52:25');

-- Dumping structure for table db_unikit.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.sessions: ~2 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('2AI39nhhcrpC11lEQl6T0aqFAHgkBiIL8hYSyfNF', NULL, '127.0.0.1', 'okhttp/4.12.0', 'eyJfdG9rZW4iOiJ2a3V0elZHWTZiSGZyTkRDOUVrZzFHQnNoVkNOMlJqcWFqVHVVMXlvIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1797383318),
	('E5ShNAcMvk89VkJgDhawjukgHCFA0y0UTwn2Wn7k', 7, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'eyJfdG9rZW4iOiJ6aW9yZ0poWmNvNzhaSE1JakszMVFONHBlQ01CRzRmRnlSNnliVkU0IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3N0YXR1cy1wZW5kYWZ0YXJhbiIsInJvdXRlIjoidGlrZXQuc3RhdHVzIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo3LCJwYXNzd29yZF9oYXNoX3dlYiI6ImE3NTc2ZmIwOTlkMzZkYzRmODQzNzY3ZjUzZTQ0YjBjYjYyMzk1ZWFmYWNjYTczZTBlZDFlMDNkZGVjYzFiNzIifQ==', 1797385530);

-- Dumping structure for table db_unikit.tickets
CREATE TABLE IF NOT EXISTS `tickets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `registration_id` bigint unsigned NOT NULL,
  `ticket_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qr_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ticket_status` enum('Active','Used','Cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active',
  `issued_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tickets_ticket_code_unique` (`ticket_code`),
  KEY `tickets_registration_id_index` (`registration_id`),
  CONSTRAINT `tickets_registration_id_foreign` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.tickets: ~0 rows (approximately)

-- Dumping structure for table db_unikit.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Admin','Panitia','Peserta') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Peserta',
  `account_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_unikit.users: ~5 rows (approximately)
INSERT INTO `users` (`id`, `name`, `username`, `email`, `mobile_number`, `email_verified_at`, `password`, `role`, `account_status`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Administrator', 'admin', 'admin@event.com', '081234567890', NULL, '$2y$12$lzZBxmVn6pUY7tcgOc/hXub9WQEIBEZZ32z4vUQLuJT78BUerSxsK', 'Admin', 'Aktif', NULL, '2026-12-08 00:29:59', '2026-12-08 00:29:59'),
	(4, 'Rahardiana F.N', 'rahardianafn', 'rhrdiana.21@gmail.com', NULL, NULL, '$2y$12$6NoqCsidauj/hcjAk0PhEOOStl.8fms5PQUJFzRY5uZXIhaGk6V7K', 'Peserta', 'Aktif', NULL, '2026-12-14 20:21:26', '2026-12-14 20:21:26'),
	(5, 'harkit', 'harkit', 'harkit@gmail.com', NULL, NULL, '$2y$12$TqmlQHeEZ9eHqANfrk7uTeSuPq95tcKs2g8L0VFiOkUYdIpBgcG5e', 'Peserta', 'Aktif', NULL, '2026-12-15 09:33:27', '2026-12-15 09:33:27'),
	(6, 'Hanum Nahla Zahrani', 'hanumnahlazahrani', 'hanum76543@gmail.com', NULL, NULL, '$2y$12$PS.9.rZBKsRD2Xsp/XAhUuCc1mcw/SqPHomwfAb5yLQUICeL50xRa', 'Peserta', 'Aktif', 'vMCAb2OXmvKeejwNimw2h9lgJiPCltttoD9F1olfeZpxyt9BD11HCTa9o161', '2026-12-15 15:26:36', '2026-12-15 15:26:36'),
	(7, 'Mark Lee', 'mark lee', 'hanumnahlaa@gmail.com', '0895359486851', NULL, '$2y$12$vGxwKNk5rB3OUPwXXPSlMe6f.hK6/vLrnn5B5iQDTGYjGXkoDFqOS', 'Peserta', 'Aktif', NULL, '2026-12-15 17:43:19', '2026-12-15 17:43:19');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
