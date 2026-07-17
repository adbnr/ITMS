-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 17, 2026 at 08:57 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `itms`
--

-- --------------------------------------------------------

--
-- Table structure for table `assets`
--

CREATE TABLE `assets` (
  `id` bigint UNSIGNED NOT NULL,
  `asset_tag` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `asset_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `model_id` bigint UNSIGNED DEFAULT NULL,
  `brand` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `serial_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specifications` json DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `purchase_cost` decimal(15,2) DEFAULT NULL,
  `supplier` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warranty_expired` date DEFAULT NULL,
  `warranty_expiration` date DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_id` bigint UNSIGNED DEFAULT NULL,
  `assigned_user_id` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `asset_assignments`
--

CREATE TABLE `asset_assignments` (
  `id` bigint UNSIGNED NOT NULL,
  `asset_id` bigint UNSIGNED NOT NULL,
  `assigned_to_user_id` bigint UNSIGNED NOT NULL,
  `assigned_by` bigint UNSIGNED NOT NULL,
  `assigned_date` date NOT NULL,
  `expected_return_date` date DEFAULT NULL,
  `returned_date` date DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `asset_files`
--

CREATE TABLE `asset_files` (
  `id` bigint UNSIGNED NOT NULL,
  `asset_id` bigint UNSIGNED NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint UNSIGNED DEFAULT NULL,
  `uploaded_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `asset_histories`
--

CREATE TABLE `asset_histories` (
  `id` bigint UNSIGNED NOT NULL,
  `asset_id` bigint UNSIGNED NOT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `performed_by` bigint UNSIGNED NOT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `asset_logs`
--

CREATE TABLE `asset_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `asset_id` bigint UNSIGNED NOT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `changes` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `asset_maintenance`
--

CREATE TABLE `asset_maintenance` (
  `id` bigint UNSIGNED NOT NULL,
  `asset_id` bigint UNSIGNED NOT NULL,
  `maintenance_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `vendor` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cost` decimal(15,2) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('Scheduled','In Progress','Completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Scheduled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `asset_models`
--

CREATE TABLE `asset_models` (
  `id` bigint UNSIGNED NOT NULL,
  `manufacturer_id` bigint UNSIGNED NOT NULL,
  `model_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specs` json DEFAULT NULL,
  `default_warranty_months` int UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attachments`
--

CREATE TABLE `attachments` (
  `id` bigint UNSIGNED NOT NULL,
  `attachable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachable_id` bigint UNSIGNED NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` int UNSIGNED NOT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `uploaded_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attachments`
--

INSERT INTO `attachments` (`id`, `attachable_type`, `attachable_id`, `file_name`, `file_path`, `file_size`, `mime_type`, `uploaded_by`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Ticket', 17, 'test-screenshot.png', 'tickets/attachments/oDzN7YhlppvCryS6U5cQ0fV7deBNwO7wjk3H2QY6.png', 108, 'image/png', NULL, '2026-07-16 21:47:38', '2026-07-16 21:47:38'),
(2, 'App\\Models\\Ticket', 18, 'screenshot-1784267711524.png', 'tickets/attachments/uaEg7fXyFSRuYAJrlRCkzbdWfSTwSKuVEN5JbyoE.png', 299019, 'image/png', NULL, '2026-07-16 22:55:13', '2026-07-16 22:55:13');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('ticket','asset') COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `icon`, `type`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Hardware', NULL, 'ticket', 'Hardware issues (PC, laptop, peripherals)', 1, '2026-06-19 18:50:18', '2026-06-19 18:50:18'),
(2, 'Software', NULL, 'ticket', 'Software installation, bugs, licensing', 1, '2026-06-19 18:50:19', '2026-06-19 18:50:19'),
(3, 'Network', NULL, 'ticket', 'Network connectivity, VPN, Wi-Fi', 1, '2026-06-19 18:50:19', '2026-06-19 18:50:19'),
(6, 'Printer', NULL, 'ticket', 'Printer and scanner related issues', 1, '2026-06-19 18:50:19', '2026-06-19 18:50:19'),
(7, 'Other', NULL, 'ticket', 'General IT support requests', 1, '2026-06-19 18:50:19', '2026-06-19 18:50:19'),
(8, 'Laptop', NULL, 'asset', 'Laptops and notebooks', 1, '2026-06-19 18:50:19', '2026-06-19 18:50:19'),
(9, 'PC', NULL, 'asset', 'Desktop computers', 1, '2026-06-19 18:50:19', '2026-06-19 18:50:19'),
(10, 'Printer', NULL, 'asset', 'Printers and scanners', 1, '2026-06-19 18:50:19', '2026-06-19 18:50:19'),
(15, 'Monitor', NULL, 'asset', 'Monitors and displays', 1, '2026-06-19 18:50:19', '2026-06-19 18:50:19'),
(17, 'Email', NULL, 'ticket', 'Email and communication issues', 1, '2026-07-17 00:36:33', '2026-07-17 00:36:33');

-- --------------------------------------------------------

--
-- Table structure for table `change_requests`
--

CREATE TABLE `change_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `change_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `impact` enum('Low','Medium','High') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Low',
  `risk_level` enum('Low','Medium','High') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Low',
  `status` enum('Draft','Submitted','Approved','Rejected','Implemented','Closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `requested_by` bigint UNSIGNED NOT NULL,
  `approved_by` bigint UNSIGNED DEFAULT NULL,
  `scheduled_date` datetime DEFAULT NULL,
  `implemented_at` datetime DEFAULT NULL,
  `rollback_plan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documentations`
--

CREATE TABLE `documentations` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment_original_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documentation_categories`
--

CREATE TABLE `documentation_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documentation_meta`
--

CREATE TABLE `documentation_meta` (
  `id` bigint UNSIGNED NOT NULL,
  `documentation_id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documentation_tags`
--

CREATE TABLE `documentation_tags` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `documentation_tag_relations`
--

CREATE TABLE `documentation_tag_relations` (
  `id` bigint UNSIGNED NOT NULL,
  `documentation_id` bigint UNSIGNED NOT NULL,
  `tag_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guide_faqs`
--

CREATE TABLE `guide_faqs` (
  `id` bigint UNSIGNED NOT NULL,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guide_faqs`
--

INSERT INTO `guide_faqs` (`id`, `question`, `answer`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Berapa lama tiket saya akan diproses?', 'Waktu pemrosesan tergantung prioritas tiket:<br>\n            <ul style=\"margin:8px 0; padding-left:20px;\">\n                <li><strong>Critical:</strong> Respon dalam 1 jam, penyelesaian maksimal 4 jam</li>\n                <li><strong>High:</strong> Respon dalam 2 jam, penyelesaian maksimal 8 jam</li>\n                <li><strong>Medium:</strong> Respon dalam 4 jam, penyelesaian maksimal 2 hari kerja</li>\n                <li><strong>Low:</strong> Respon dalam 1 hari kerja, penyelesaian maksimal 5 hari kerja</li>\n            </ul>\n            Anda akan mendapat notifikasi email setiap kali status tiket berubah.', 1, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(2, 'Kenapa tiket saya statusnya On Hold (Ditunda)?', 'Tiket bisa ditunda karena beberapa alasan:<br>\n            <ul style=\"margin:8px 0; padding-left:20px;\">\n                <li><strong>Menunggu Sparepart:</strong> Perlu pemesanan komponen hardware</li>\n                <li><strong>Menunggu Vendor:</strong> Masalah memerlukan bantuan pihak ketiga/vendor</li>\n                <li><strong>Menunggu User:</strong> Tim IT membutuhkan informasi tambahan dari Anda</li>\n                <li><strong>Menunggu Persetujuan:</strong> Perlu approval dari atasan/manajemen</li>\n            </ul>\n            SLA akan otomatis berhenti berjalan saat tiket On Hold dan dilanjutkan kembali saat tiket aktif kembali.', 2, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(3, 'Bisakah saya menambahkan informasi setelah tiket dibuat?', 'Saat ini, untuk menambahkan informasi tambahan pada tiket yang sudah dibuat, silakan hubungi tim IT langsung melalui telepon/WhatsApp, atau buat tiket baru sebagai follow-up. Fitur komentar pada tiket sedang dalam pengembangan.', 3, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(4, 'Apa yang harus saya lakukan jika masalah muncul lagi setelah tiket Resolved?', 'Jika masalah yang sama muncul kembali setelah tiket di-resolve:<br>\n            <ol style=\"margin:8px 0; padding-left:20px;\">\n                <li>Hubungi tim IT dan sebutkan nomor tiket sebelumnya</li>\n                <li>Tim IT bisa membuka kembali tiket tersebut (re-open), atau</li>\n                <li>Buat tiket baru jika masalah berbeda</li>\n            </ol>\n            Pastikan Anda menyimpan nomor tiket untuk referensi di kemudian hari.', 4, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(5, 'Apakah saya bisa membuat tiket untuk orang lain?', 'Ya, Anda bisa membuat tiket atas nama rekan kerja jika mereka tidak bisa mengakses sistem. Saat mengisi form, tuliskan nama dan kontak orang yang mengalami masalah di kolom deskripsi agar tim IT bisa menghubungi langsung.', 5, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(6, 'Bagaimana cara reset password?', 'Untuk reset password:<br>\n            <ul style=\"margin:8px 0; padding-left:20px;\">\n                <li><strong>Password sistem/aplikasi:</strong> Hubungi tim IT via telepon atau buat tiket dengan kategori \"Akses/Akun\"</li>\n                <li><strong>Password komputer (Windows):</strong> Hubungi tim IT, diperlukan akses admin</li>\n                <li><strong>Password email:</strong> Hubungi tim IT untuk proses reset</li>\n            </ul>\n            Untuk keamanan, Anda mungkin perlu verifikasi identitas sebelum password direset.', 6, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(7, 'Bagaimana cara request install software baru?', 'Untuk request pemasangan software:<br>\n            <ol style=\"margin:8px 0; padding-left:20px;\">\n                <li>Buat tiket baru dengan kategori <strong>\"Software\"</strong></li>\n                <li>Tuliskan nama software, versi, dan tujuan penggunaan</li>\n                <li>Lampirkan link download resmi jika ada</li>\n                <li>Tim IT akan memeriksa lisensi dan keamanan software</li>\n                <li>Jika disetujui, tim IT akan menjadwalkan pemasangan</li>\n            </ol>\n            Catatan: Tidak semua software bisa diinstal. Software harus sesuai kebijakan IT perusahaan.', 7, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(8, 'Bagaimana cara request akses folder/server/sistem tertentu?', 'Untuk request akses:<br>\n            <ol style=\"margin:8px 0; padding-left:20px;\">\n                <li>Buat tiket baru dengan kategori <strong>\"Akses/Akun\"</strong></li>\n                <li>Sebutkan sistem/folder/server yang ingin diakses</li>\n                <li>Jelaskan alasan kebutuhan akses</li>\n                <li>Sertakan persetujuan atasan (jika diperlukan)</li>\n                <li>Tim IT akan memproses setelah mendapat approval</li>\n            </ol>', 8, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(9, 'Kapan saya harus menghubungi IT langsung (bukan via tiket)?', 'Hubungi tim IT langsung jika:<br>\n            <ul style=\"margin:8px 0; padding-left:20px;\">\n                <li><strong>Sistem down total</strong> — server/aplikasi tidak bisa diakses semua orang</li>\n                <li><strong>Masalah keamanan</strong> — akun diretas, data bocor, ransomware</li>\n                <li><strong>Urgent di luar jam kerja</strong> — masalah critical yang menghalangi operasional</li>\n            </ul>\n            Untuk masalah rutin, tetap disarankan membuat tiket agar terdokumentasi dengan baik.', 9, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(10, 'Bagaimana cara melacak status tiket saya?', 'Ada 2 cara melacak tiket:<br>\n            <ol style=\"margin:8px 0; padding-left:20px;\">\n                <li><strong>Via halaman Lacak Tiket:</strong> Buka menu \"Lacak Tiket\" di navbar, masukkan nomor tiket Anda (contoh: TKT-20250101-0001)</li>\n                <li><strong>Via email:</strong> Setiap kali status berubah, Anda akan menerima notifikasi email. Klik tombol \"Lacak Status Ticket\" di email untuk melihat detail.</li>\n            </ol>', 10, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04');

-- --------------------------------------------------------

--
-- Table structure for table `guide_tips`
--

CREATE TABLE `guide_tips` (
  `id` bigint UNSIGNED NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fas fa-lightbulb',
  `icon_bg` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#dbeafe',
  `icon_color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#2563eb',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guide_tips`
--

INSERT INTO `guide_tips` (`id`, `icon`, `icon_bg`, `icon_color`, `title`, `body`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'fas fa-print', '#fef3c7', '#d97706', 'Printer Tidak Bisa Print', 'Cek koneksi kabel USB/LAN, pastikan printer menyala, coba restart printer dan install ulang driver.', 1, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(2, 'fas fa-wifi', '#dbeafe', '#2563eb', 'Internet Lambat / Putus', 'Restart modem/router, cek kabel LAN, pastikan tidak ada download besar. Coba pindah ke kabel LAN jika pakai WiFi.', 2, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(3, 'fas fa-desktop', '#d1fae5', '#059669', 'Komputer Lambat / Hang', 'Restart komputer, cek ruang hard disk, tutup program yang tidak dipakai, scan antivirus.', 3, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(4, 'fas fa-key', '#fee2e2', '#dc2626', 'Tidak Bisa Login', 'Cek Caps Lock, pastikan username & password benar. Jika lupa password, hubungi tim IT untuk reset.', 4, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(5, 'fas fa-envelope', '#e0e7ff', '#4f46e5', 'Email Penuh / Tidak Bisa Kirim', 'Hapus email lama atau arsipkan, kosongkan folder Trash/Spam, cek kuota storage email Anda.', 5, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04'),
(6, 'fas fa-shield-alt', '#fce7f3', '#db2777', 'Virus / Pop-up Aneh', 'Jangan klik pop-up mencurigakan, scan penuh dengan antivirus, laporkan ke tim IT segera.', 6, 1, '2026-06-19 21:17:04', '2026-06-19 21:17:04');

-- --------------------------------------------------------

--
-- Table structure for table `incidents`
--

CREATE TABLE `incidents` (
  `id` bigint UNSIGNED NOT NULL,
  `incident_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `severity` enum('Low','Medium','High','Critical') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Medium',
  `status` enum('Open','Investigating','Resolved','Closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Open',
  `reported_by` bigint UNSIGNED NOT NULL,
  `assigned_to` bigint UNSIGNED DEFAULT NULL,
  `related_asset_id` bigint UNSIGNED DEFAULT NULL,
  `related_ticket_id` bigint UNSIGNED DEFAULT NULL,
  `impact_description` text COLLATE utf8mb4_unicode_ci,
  `resolution` text COLLATE utf8mb4_unicode_ci,
  `occurred_at` datetime NOT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `licenses`
--

CREATE TABLE `licenses` (
  `id` bigint UNSIGNED NOT NULL,
  `software_id` bigint UNSIGNED NOT NULL,
  `license_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `seats` int UNSIGNED NOT NULL DEFAULT '1',
  `expiration_date` date DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `license_user`
--

CREATE TABLE `license_user` (
  `id` bigint UNSIGNED NOT NULL,
  `license_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('location','building','floor','room') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'location',
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_schedules`
--

CREATE TABLE `maintenance_schedules` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `asset_id` bigint UNSIGNED DEFAULT NULL,
  `maintenance_type` enum('Preventive','Corrective','Emergency') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Preventive',
  `frequency` enum('Daily','Weekly','Monthly','Quarterly','Yearly','One-time') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scheduled_date` datetime NOT NULL,
  `completed_date` datetime DEFAULT NULL,
  `assigned_to` bigint UNSIGNED DEFAULT NULL,
  `status` enum('Scheduled','In Progress','Completed','Cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Scheduled',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `manufacturers`
--

CREATE TABLE `manufacturers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `support_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '0001_01_01_000003_create_roles_table', 1),
(5, '0001_01_01_000004_create_permissions_table', 1),
(6, '0001_01_01_000005_create_role_user_table', 1),
(7, '0001_01_01_000006_create_permission_role_table', 1),
(8, '0001_01_01_000007_create_categories_table', 1),
(9, '0001_01_01_000008_create_tickets_table', 1),
(10, '0001_01_01_000009_create_ticket_comments_table', 1),
(11, '0001_01_01_000010_create_attachments_table', 1),
(12, '0001_01_01_000011_create_assets_table', 1),
(13, '0001_01_01_000012_create_asset_histories_table', 1),
(14, '0001_01_01_000013_create_change_requests_table', 1),
(15, '0001_01_01_000014_create_maintenance_schedules_table', 1),
(16, '0001_01_01_000015_create_incidents_table', 1),
(17, '0001_01_01_000016_create_root_cause_analyses_table', 1),
(18, '0001_01_01_000017_add_soft_deletes_and_closed_by', 1),
(19, '0001_01_01_000019_create_ticket_reporters_and_update_tickets', 1),
(20, '0001_01_01_000020_create_guide_tips_table', 1),
(21, '0001_01_01_000021_create_guide_faqs_table', 1),
(22, '2026_03_10_100001_alter_categories_add_icon', 1),
(23, '2026_03_10_100002_create_manufacturers_table', 1),
(24, '2026_03_10_100003_create_asset_models_table', 1),
(25, '2026_03_10_100004_create_locations_table', 1),
(26, '2026_03_10_100005_alter_assets_table_extend', 1),
(27, '2026_03_10_100006_create_asset_assignments_table', 1),
(28, '2026_03_10_100007_create_asset_maintenance_table', 1),
(29, '2026_03_10_100008_create_asset_files_table', 1),
(30, '2026_03_10_100009_create_asset_logs_table', 1),
(31, '2026_03_10_100010_create_software_table', 1),
(32, '2026_03_10_100011_create_licenses_table', 1),
(33, '2026_03_10_100012_create_license_user_table', 1),
(34, '2026_03_16_000001_create_documentation_categories_table', 1),
(35, '2026_03_16_000002_create_documentations_table', 1),
(36, '2026_03_16_000003_create_documentation_tags_table', 1),
(37, '2026_03_16_000004_create_documentation_tag_relations_table', 1),
(38, '2026_03_16_000005_create_documentation_meta_table', 1),
(39, '2026_06_20_100000_add_on_hold_to_tickets_and_create_status_logs', 2),
(40, '2026_07_17_100000_rename_nik_to_department_on_ticket_reporters', 3),
(41, '2026_07_17_043619_make_uploaded_by_nullable_on_attachments_table', 4),
(42, '2026_07_17_062901_create_priorities_table', 5),
(43, '2026_07_17_064458_add_is_active_to_categories_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES
(1, 'View Tickets', 'tickets.view', 'tickets', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(2, 'Create Tickets', 'tickets.create', 'tickets', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(3, 'Edit Tickets', 'tickets.edit', 'tickets', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(4, 'Delete Tickets', 'tickets.delete', 'tickets', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(5, 'View Assets', 'assets.view', 'assets', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(6, 'Create Assets', 'assets.create', 'assets', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(7, 'Edit Assets', 'assets.edit', 'assets', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(8, 'Delete Assets', 'assets.delete', 'assets', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(9, 'View Incidents', 'incidents.view', 'incidents', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(10, 'Create Incidents', 'incidents.create', 'incidents', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(11, 'Edit Incidents', 'incidents.edit', 'incidents', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(12, 'Delete Incidents', 'incidents.delete', 'incidents', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(13, 'View Changes', 'changes.view', 'changes', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(14, 'Create Changes', 'changes.create', 'changes', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(15, 'Edit Changes', 'changes.edit', 'changes', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(16, 'Delete Changes', 'changes.delete', 'changes', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(17, 'View Maintenance', 'maintenance.view', 'maintenance', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(18, 'Create Maintenance', 'maintenance.create', 'maintenance', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(19, 'Edit Maintenance', 'maintenance.edit', 'maintenance', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(20, 'Delete Maintenance', 'maintenance.delete', 'maintenance', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(21, 'View Reports', 'reports.view', 'reports', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(22, 'Create Reports', 'reports.create', 'reports', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(23, 'Edit Reports', 'reports.edit', 'reports', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(24, 'Delete Reports', 'reports.delete', 'reports', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(25, 'View Users', 'users.view', 'users', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(26, 'Create Users', 'users.create', 'users', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(27, 'Edit Users', 'users.edit', 'users', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(28, 'Delete Users', 'users.delete', 'users', NULL, '2026-06-19 18:50:16', '2026-06-19 18:50:16');

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(1, 2),
(2, 2),
(3, 2),
(5, 2),
(9, 2),
(10, 2),
(11, 2),
(13, 2),
(14, 2),
(15, 2),
(17, 2),
(21, 2),
(1, 3),
(2, 3),
(3, 3),
(5, 3),
(6, 3),
(7, 3),
(9, 3),
(10, 3),
(11, 3),
(13, 3),
(14, 3),
(17, 3),
(18, 3),
(19, 3),
(1, 4),
(2, 4);

-- --------------------------------------------------------

--
-- Table structure for table `priorities`
--

CREATE TABLE `priorities` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sla_hours` int UNSIGNED NOT NULL DEFAULT '24',
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `priorities`
--

INSERT INTO `priorities` (`id`, `name`, `description`, `sla_hours`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Low', 'Tidak mendesak', 72, 10, 1, '2026-07-16 23:47:24', '2026-07-16 23:47:24'),
(2, 'Medium', 'Normal', 24, 20, 1, '2026-07-16 23:47:24', '2026-07-16 23:47:24'),
(3, 'High', 'Mendesak', 8, 30, 1, '2026-07-16 23:47:24', '2026-07-16 23:47:24'),
(4, 'Critical', 'Sangat mendesak', 4, 40, 1, '2026-07-16 23:47:24', '2026-07-16 23:47:24');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'Full system access', '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(2, 'Manager', 'manager', 'Department manager with reporting access', '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(3, 'IT Staff', 'it-staff', 'IT technician / support staff', '2026-06-19 18:50:16', '2026-06-19 18:50:16'),
(4, 'User', 'user', 'Regular end user', '2026-06-19 18:50:16', '2026-06-19 18:50:16');

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

CREATE TABLE `role_user` (
  `role_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_user`
--

INSERT INTO `role_user` (`role_id`, `user_id`) VALUES
(1, 1),
(2, 2),
(3, 3),
(3, 4),
(3, 5);

-- --------------------------------------------------------

--
-- Table structure for table `root_cause_analyses`
--

CREATE TABLE `root_cause_analyses` (
  `id` bigint UNSIGNED NOT NULL,
  `incident_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `root_cause` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contributing_factors` text COLLATE utf8mb4_unicode_ci,
  `corrective_action` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `preventive_action` text COLLATE utf8mb4_unicode_ci,
  `analyzed_by` bigint UNSIGNED NOT NULL,
  `status` enum('Draft','Under Review','Approved','Implemented') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('3zp3jBeoWcL8VGsBtQokmxYJlngCQM3Ks9Hb7meV', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiWVV1bHg2cTk2c0ZHSG1aUXowNW14YlAyZUtPVDAwZGd2QlI3MjAwVSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly9sb2NhbGhvc3QvaXRtcy9wdWJsaWMvcHJpb3JpdGllcyI7czo1OiJyb3V0ZSI7czoxNjoicHJpb3JpdGllcy5pbmRleCI7fXM6MzoidXJsIjthOjA6e31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1784278639),
('ZsHF2g5jH2QPLuOq163QOvzpCv514yILCgE6BSV5', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSFYwRmk4UmdvaTBIdEs2N3ozU3BLTk9ZWnRWcEdKNElsZ1hzVzZyOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly9sb2NhbGhvc3QvaXRtcy9wdWJsaWMvaGVscGRlc2svY3JlYXRlIjtzOjU6InJvdXRlIjtzOjE1OiJoZWxwZGVzay5jcmVhdGUiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1784273959);

-- --------------------------------------------------------

--
-- Table structure for table `software`
--

CREATE TABLE `software` (
  `id` bigint UNSIGNED NOT NULL,
  `software_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vendor` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `version` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint UNSIGNED NOT NULL,
  `ticket_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `priority` enum('Low','Medium','High','Critical') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Medium',
  `status` enum('Open','In Progress','On Hold','Resolved','Closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Open',
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `reporter_id` bigint UNSIGNED DEFAULT NULL,
  `assigned_to` bigint UNSIGNED DEFAULT NULL,
  `sla_deadline` datetime DEFAULT NULL,
  `on_hold_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `on_hold_note` text COLLATE utf8mb4_unicode_ci,
  `on_hold_at` datetime DEFAULT NULL,
  `total_hold_minutes` int UNSIGNED NOT NULL DEFAULT '0',
  `resolved_at` datetime DEFAULT NULL,
  `resolution_note` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `source` enum('internal','public') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'internal',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `closed_by` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ticket_comments`
--

CREATE TABLE `ticket_comments` (
  `id` bigint UNSIGNED NOT NULL,
  `ticket_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_internal` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ticket_reporters`
--

CREATE TABLE `ticket_reporters` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticket_reporters`
--

INSERT INTO `ticket_reporters` (`id`, `uuid`, `full_name`, `department`, `whatsapp`, `email`, `created_at`, `updated_at`) VALUES
(1, '6083a6eb-f844-4bef-9743-51b770dfa2ba', 'Test User', 'TEST001', '08123456789', 'itdarongdcgi@gmail.com', '2026-06-19 20:52:44', '2026-06-19 20:52:44'),
(2, 'd7fe213e-28d8-4874-b273-a399c48b32fd', 'Testing employee', 'HR', '08921381235', 'madib366@gmail.com', '2026-07-16 18:14:16', '2026-07-16 18:14:16'),
(3, '32353952-8af6-4ce8-9628-68bce0ef284d', 'Judika', 'IT', '08921381235', 'whatsappadib@gmail.com', '2026-07-16 18:26:57', '2026-07-16 18:26:57'),
(7, 'bb299c1f-8a98-4c7b-be6d-9a9433cb920b', 'Nur', 'IT', '089213812352', 'madib366@gmail.com', '2026-07-16 22:55:13', '2026-07-16 22:55:13');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_status_logs`
--

CREATE TABLE `ticket_status_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `ticket_id` bigint UNSIGNED NOT NULL,
  `old_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `on_hold_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `changed_by` bigint UNSIGNED DEFAULT NULL,
  `changed_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `department`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'itdarongdcgi@gmail.com', NULL, '$2y$12$qbgHqedBi37x/KBLD9m93.uHa/kZpNspbdaw/Q9nnMOFK6AK4DAey', '08123456001', 'IT', 1, NULL, '2026-06-19 18:50:16', '2026-07-16 18:26:21'),
(2, 'IT Manager', 'manager@itms.test', NULL, '$2y$12$SwPIHL1tfNLtvGkMX6D5g.7mhOTx1cOaKSbZMBF2mzJIG47DoMoQO', '08123456002', 'IT', 1, NULL, '2026-06-19 18:50:17', '2026-06-19 18:50:17'),
(3, 'Budi Santoso', 'budi@itms.test', NULL, '$2y$12$2dSZjk7YIgWVTrKrK7jrQuIiPrp49ffXZA19jB5oYrGBTd8soUH/y', '08123453530', 'IT Support', 1, NULL, '2026-06-19 18:50:17', '2026-06-19 18:50:17'),
(4, 'Sari Dewi', 'sari@itms.test', NULL, '$2y$12$InCWV97wRyVvBnhWIdnKeOi85n56htXSqYQITL8iwpEs1WorQ2Zae', '08123459319', 'IT Infrastructure', 1, NULL, '2026-06-19 18:50:17', '2026-06-19 18:50:17'),
(5, 'Andi Pratama', 'andi@itms.test', NULL, '$2y$12$y5o6D6GJbIJ8AIDCynwqveuGENB7WmkiwhLIf08y.iWcAndl8N4O.', '08123453917', 'IT Support', 1, NULL, '2026-06-19 18:50:17', '2026-06-19 18:50:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assets`
--
ALTER TABLE `assets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `assets_asset_code_unique` (`asset_code`),
  ADD UNIQUE KEY `assets_serial_number_unique` (`serial_number`),
  ADD UNIQUE KEY `assets_asset_tag_unique` (`asset_tag`),
  ADD KEY `assets_category_id_foreign` (`category_id`),
  ADD KEY `assets_assigned_user_id_foreign` (`assigned_user_id`),
  ADD KEY `assets_status_index` (`status`),
  ADD KEY `assets_warranty_expired_index` (`warranty_expired`),
  ADD KEY `assets_asset_tag_index` (`asset_tag`),
  ADD KEY `assets_model_id_index` (`model_id`),
  ADD KEY `assets_location_id_index` (`location_id`);

--
-- Indexes for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asset_assignments_assigned_to_user_id_foreign` (`assigned_to_user_id`),
  ADD KEY `asset_assignments_assigned_by_foreign` (`assigned_by`),
  ADD KEY `asset_assignments_asset_id_returned_date_index` (`asset_id`,`returned_date`);

--
-- Indexes for table `asset_files`
--
ALTER TABLE `asset_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asset_files_uploaded_by_foreign` (`uploaded_by`),
  ADD KEY `asset_files_asset_id_index` (`asset_id`);

--
-- Indexes for table `asset_histories`
--
ALTER TABLE `asset_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asset_histories_asset_id_foreign` (`asset_id`),
  ADD KEY `asset_histories_performed_by_foreign` (`performed_by`);

--
-- Indexes for table `asset_logs`
--
ALTER TABLE `asset_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asset_logs_user_id_foreign` (`user_id`),
  ADD KEY `asset_logs_asset_id_created_at_index` (`asset_id`,`created_at`);

--
-- Indexes for table `asset_maintenance`
--
ALTER TABLE `asset_maintenance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asset_maintenance_asset_id_status_index` (`asset_id`,`status`);

--
-- Indexes for table `asset_models`
--
ALTER TABLE `asset_models`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asset_models_category_id_foreign` (`category_id`),
  ADD KEY `asset_models_manufacturer_id_category_id_index` (`manufacturer_id`,`category_id`);

--
-- Indexes for table `attachments`
--
ALTER TABLE `attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attachments_attachable_type_attachable_id_index` (`attachable_type`,`attachable_id`),
  ADD KEY `attachments_uploaded_by_foreign` (`uploaded_by`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `change_requests`
--
ALTER TABLE `change_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `change_requests_change_number_unique` (`change_number`),
  ADD KEY `change_requests_requested_by_foreign` (`requested_by`),
  ADD KEY `change_requests_approved_by_foreign` (`approved_by`),
  ADD KEY `change_requests_status_index` (`status`);

--
-- Indexes for table `documentations`
--
ALTER TABLE `documentations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `documentations_slug_unique` (`slug`),
  ADD KEY `documentations_category_id_foreign` (`category_id`),
  ADD KEY `documentations_created_by_foreign` (`created_by`),
  ADD KEY `documentations_updated_by_foreign` (`updated_by`);

--
-- Indexes for table `documentation_categories`
--
ALTER TABLE `documentation_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `documentation_categories_slug_unique` (`slug`);

--
-- Indexes for table `documentation_meta`
--
ALTER TABLE `documentation_meta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `documentation_meta_documentation_id_foreign` (`documentation_id`);

--
-- Indexes for table `documentation_tags`
--
ALTER TABLE `documentation_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `documentation_tags_slug_unique` (`slug`);

--
-- Indexes for table `documentation_tag_relations`
--
ALTER TABLE `documentation_tag_relations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `documentation_tag_relations_documentation_id_tag_id_unique` (`documentation_id`,`tag_id`),
  ADD KEY `documentation_tag_relations_tag_id_foreign` (`tag_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `guide_faqs`
--
ALTER TABLE `guide_faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guide_tips`
--
ALTER TABLE `guide_tips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `incidents`
--
ALTER TABLE `incidents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `incidents_incident_number_unique` (`incident_number`),
  ADD KEY `incidents_reported_by_foreign` (`reported_by`),
  ADD KEY `incidents_assigned_to_foreign` (`assigned_to`),
  ADD KEY `incidents_related_asset_id_foreign` (`related_asset_id`),
  ADD KEY `incidents_related_ticket_id_foreign` (`related_ticket_id`),
  ADD KEY `incidents_status_severity_index` (`status`,`severity`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `licenses`
--
ALTER TABLE `licenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `licenses_software_id_index` (`software_id`),
  ADD KEY `licenses_expiration_date_index` (`expiration_date`);

--
-- Indexes for table `license_user`
--
ALTER TABLE `license_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `license_user_license_id_user_id_unique` (`license_id`,`user_id`),
  ADD KEY `license_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `locations_parent_id_index` (`parent_id`),
  ADD KEY `locations_type_index` (`type`);

--
-- Indexes for table `maintenance_schedules`
--
ALTER TABLE `maintenance_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `maintenance_schedules_asset_id_foreign` (`asset_id`),
  ADD KEY `maintenance_schedules_assigned_to_foreign` (`assigned_to`),
  ADD KEY `maintenance_schedules_status_scheduled_date_index` (`status`,`scheduled_date`);

--
-- Indexes for table `manufacturers`
--
ALTER TABLE `manufacturers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`),
  ADD UNIQUE KEY `permissions_slug_unique` (`slug`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `permission_role_role_id_foreign` (`role_id`);

--
-- Indexes for table `priorities`
--
ALTER TABLE `priorities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `priorities_name_unique` (`name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

--
-- Indexes for table `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`role_id`,`user_id`),
  ADD KEY `role_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `root_cause_analyses`
--
ALTER TABLE `root_cause_analyses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `root_cause_analyses_incident_id_foreign` (`incident_id`),
  ADD KEY `root_cause_analyses_analyzed_by_foreign` (`analyzed_by`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `software`
--
ALTER TABLE `software`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tickets_ticket_number_unique` (`ticket_number`),
  ADD KEY `tickets_category_id_foreign` (`category_id`),
  ADD KEY `tickets_user_id_foreign` (`user_id`),
  ADD KEY `tickets_assigned_to_foreign` (`assigned_to`),
  ADD KEY `tickets_status_priority_index` (`status`,`priority`),
  ADD KEY `tickets_sla_deadline_index` (`sla_deadline`),
  ADD KEY `tickets_closed_by_foreign` (`closed_by`),
  ADD KEY `tickets_reporter_id_foreign` (`reporter_id`);

--
-- Indexes for table `ticket_comments`
--
ALTER TABLE `ticket_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_comments_ticket_id_foreign` (`ticket_id`),
  ADD KEY `ticket_comments_user_id_foreign` (`user_id`);

--
-- Indexes for table `ticket_reporters`
--
ALTER TABLE `ticket_reporters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_reporters_uuid_unique` (`uuid`),
  ADD KEY `ticket_reporters_email_index` (`email`),
  ADD KEY `ticket_reporters_department_index` (`department`);

--
-- Indexes for table `ticket_status_logs`
--
ALTER TABLE `ticket_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_status_logs_changed_by_foreign` (`changed_by`),
  ADD KEY `ticket_status_logs_ticket_id_changed_at_index` (`ticket_id`,`changed_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assets`
--
ALTER TABLE `assets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `asset_files`
--
ALTER TABLE `asset_files`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `asset_histories`
--
ALTER TABLE `asset_histories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `asset_logs`
--
ALTER TABLE `asset_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `asset_maintenance`
--
ALTER TABLE `asset_maintenance`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `asset_models`
--
ALTER TABLE `asset_models`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attachments`
--
ALTER TABLE `attachments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `change_requests`
--
ALTER TABLE `change_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documentations`
--
ALTER TABLE `documentations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documentation_categories`
--
ALTER TABLE `documentation_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documentation_meta`
--
ALTER TABLE `documentation_meta`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documentation_tags`
--
ALTER TABLE `documentation_tags`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `documentation_tag_relations`
--
ALTER TABLE `documentation_tag_relations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guide_faqs`
--
ALTER TABLE `guide_faqs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `guide_tips`
--
ALTER TABLE `guide_tips`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `incidents`
--
ALTER TABLE `incidents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `licenses`
--
ALTER TABLE `licenses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `license_user`
--
ALTER TABLE `license_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `maintenance_schedules`
--
ALTER TABLE `maintenance_schedules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `manufacturers`
--
ALTER TABLE `manufacturers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `priorities`
--
ALTER TABLE `priorities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `root_cause_analyses`
--
ALTER TABLE `root_cause_analyses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `software`
--
ALTER TABLE `software`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `ticket_comments`
--
ALTER TABLE `ticket_comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ticket_reporters`
--
ALTER TABLE `ticket_reporters`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ticket_status_logs`
--
ALTER TABLE `ticket_status_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assets`
--
ALTER TABLE `assets`
  ADD CONSTRAINT `assets_assigned_user_id_foreign` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `assets_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `assets_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `assets_model_id_foreign` FOREIGN KEY (`model_id`) REFERENCES `asset_models` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  ADD CONSTRAINT `asset_assignments_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asset_assignments_assigned_by_foreign` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `asset_assignments_assigned_to_user_id_foreign` FOREIGN KEY (`assigned_to_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `asset_files`
--
ALTER TABLE `asset_files`
  ADD CONSTRAINT `asset_files_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asset_files_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `asset_histories`
--
ALTER TABLE `asset_histories`
  ADD CONSTRAINT `asset_histories_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asset_histories_performed_by_foreign` FOREIGN KEY (`performed_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `asset_logs`
--
ALTER TABLE `asset_logs`
  ADD CONSTRAINT `asset_logs_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `asset_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `asset_maintenance`
--
ALTER TABLE `asset_maintenance`
  ADD CONSTRAINT `asset_maintenance_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `asset_models`
--
ALTER TABLE `asset_models`
  ADD CONSTRAINT `asset_models_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `asset_models_manufacturer_id_foreign` FOREIGN KEY (`manufacturer_id`) REFERENCES `manufacturers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attachments`
--
ALTER TABLE `attachments`
  ADD CONSTRAINT `attachments_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `change_requests`
--
ALTER TABLE `change_requests`
  ADD CONSTRAINT `change_requests_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `change_requests_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `documentations`
--
ALTER TABLE `documentations`
  ADD CONSTRAINT `documentations_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `documentation_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documentations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `documentations_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `documentation_meta`
--
ALTER TABLE `documentation_meta`
  ADD CONSTRAINT `documentation_meta_documentation_id_foreign` FOREIGN KEY (`documentation_id`) REFERENCES `documentations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `documentation_tag_relations`
--
ALTER TABLE `documentation_tag_relations`
  ADD CONSTRAINT `documentation_tag_relations_documentation_id_foreign` FOREIGN KEY (`documentation_id`) REFERENCES `documentations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `documentation_tag_relations_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `documentation_tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `incidents`
--
ALTER TABLE `incidents`
  ADD CONSTRAINT `incidents_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `incidents_related_asset_id_foreign` FOREIGN KEY (`related_asset_id`) REFERENCES `assets` (`id`),
  ADD CONSTRAINT `incidents_related_ticket_id_foreign` FOREIGN KEY (`related_ticket_id`) REFERENCES `tickets` (`id`),
  ADD CONSTRAINT `incidents_reported_by_foreign` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `licenses`
--
ALTER TABLE `licenses`
  ADD CONSTRAINT `licenses_software_id_foreign` FOREIGN KEY (`software_id`) REFERENCES `software` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `license_user`
--
ALTER TABLE `license_user`
  ADD CONSTRAINT `license_user_license_id_foreign` FOREIGN KEY (`license_id`) REFERENCES `licenses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `license_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `locations`
--
ALTER TABLE `locations`
  ADD CONSTRAINT `locations_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `maintenance_schedules`
--
ALTER TABLE `maintenance_schedules`
  ADD CONSTRAINT `maintenance_schedules_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`),
  ADD CONSTRAINT `maintenance_schedules_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`);

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_user`
--
ALTER TABLE `role_user`
  ADD CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `root_cause_analyses`
--
ALTER TABLE `root_cause_analyses`
  ADD CONSTRAINT `root_cause_analyses_analyzed_by_foreign` FOREIGN KEY (`analyzed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `root_cause_analyses_incident_id_foreign` FOREIGN KEY (`incident_id`) REFERENCES `incidents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tickets_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `tickets_closed_by_foreign` FOREIGN KEY (`closed_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tickets_reporter_id_foreign` FOREIGN KEY (`reporter_id`) REFERENCES `ticket_reporters` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `ticket_comments`
--
ALTER TABLE `ticket_comments`
  ADD CONSTRAINT `ticket_comments_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ticket_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `ticket_status_logs`
--
ALTER TABLE `ticket_status_logs`
  ADD CONSTRAINT `ticket_status_logs_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ticket_status_logs_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
