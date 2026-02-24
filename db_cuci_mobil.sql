-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 30, 2025 at 06:54 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_cuci_mobil`
--

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `unit` varchar(20) DEFAULT NULL COMMENT 'e.g., Pcs, Botol, Liter',
  `threshold` int(11) DEFAULT 5 COMMENT 'Minimum stock for alert',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `name`, `stock`, `unit`, `threshold`, `created_at`) VALUES
(1, 'Shampoo Mobil', 20, 'Botol', 5, '2025-12-26 15:44:34'),
(2, 'Lap Microfiber', 15, 'Pcs', 5, '2025-12-26 15:44:34'),
(3, 'Wax Mobil', 2, 'Botol', 3, '2025-12-26 15:44:34');

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `layanan_id` int(11) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`layanan_id`, `nama_layanan`, `harga`, `deskripsi`) VALUES
(1, 'Cuci Body', 35000.00, 'Cuci bagian luar mobil + semir ban mobil'),
(2, 'Cuci Robotik', 50000.00, 'Cuci menggunakan mesin otomatis'),
(3, 'Cuci Komplit', 60000.00, 'Cuci body, vacuum interior, semir ban, dashboard'),
(4, 'Detailing', 250000.00, 'Poles body, jamur kaca, interior detailing'),
(8, 'Wax Body', 100000.00, 'Waxing body untuk kilap dan perlindungan cat'),
(9, 'Nano Coating', 300000.00, 'Pelapisan nano untuk perlindungan cat mobil'),
(10, 'Glass Coating', 250000.00, 'Pelapisan kaca anti air dan jamur'),
(11, 'Poles Lampu', 80000.00, 'Membersihkan dan mengkilapkan lampu mobil'),
(12, 'Engine Detailing', 200000.00, 'Detailing ruang mesin secara menyeluruh');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `member_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `visit` varchar(50) NOT NULL,
  `point` int(11) NOT NULL,
  `free_wash_available` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`member_id`, `name`, `contact`, `visit`, `point`, `free_wash_available`) VALUES
(1, 'Budi Santoso', '081234567890', '8', 60, 0),
(2, 'Andi Wijaya', '081298765432', '17', 109, 1),
(3, 'Siti Aminah', '082112223333', '16', 128, 0),
(7, 'Davina Moklas', '082178313847', '7', 75, 1),
(8, 'Danil lala', '0821712345', '8', 30, 0),
(9, 'Faiz M', '081273645213', '6', 35, 0),
(10, 'jule', '086432123456', '4', 20, 0);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `transaksi_id` int(11) NOT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `total_bayar` int(11) NOT NULL,
  `cash_received` int(11) NOT NULL DEFAULT 0,
  `metode_bayar` enum('cash','qris') DEFAULT 'cash',
  `status_bayar` enum('pending','paid') DEFAULT 'paid',
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `member_id` int(11) DEFAULT NULL,
  `discount_percent` int(3) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`transaksi_id`, `nama_pelanggan`, `total_bayar`, `cash_received`, `metode_bayar`, `status_bayar`, `user_id`, `created_at`, `updated_at`, `member_id`, `discount_percent`) VALUES
(1, 'Guest', 35000, 0, 'cash', 'paid', 1, '2025-12-26 19:46:58', '2025-12-28 23:26:10', NULL, 0),
(2, 'Guest', 300000, 0, 'cash', 'paid', 1, '2025-12-27 11:23:22', '2025-12-28 23:26:10', NULL, 0),
(3, 'Guest', 145000, 0, 'cash', 'paid', 1, '2025-12-27 11:25:42', '2025-12-28 23:26:10', NULL, 0),
(4, 'Guest', 85000, 0, 'cash', 'paid', 1, '2025-12-27 12:08:35', '2025-12-28 23:26:10', NULL, 0),
(5, 'Guest', 85000, 0, 'cash', 'paid', 1, '2025-12-27 12:15:33', '2025-12-28 23:26:10', NULL, 0),
(6, 'Guest', 35000, 50000, 'cash', 'paid', 1, '2025-12-28 16:26:50', '2025-12-28 16:26:50', NULL, 0),
(7, 'Davina Moklas', 300000, 400000, 'cash', 'paid', 1, '2025-12-28 16:28:43', '2025-12-28 16:28:43', 7, 0),
(8, 'Davina Moklas', 35000, 50000, 'cash', 'paid', 1, '2025-12-28 16:42:39', '2025-12-28 16:42:39', 7, 0),
(9, 'Budi Santoso', 85000, 100000, 'cash', 'paid', 1, '2025-12-28 17:10:25', '2025-12-28 17:10:25', 1, 0),
(10, 'Davina Moklas', 95000, 100000, 'cash', 'paid', 1, '2025-12-28 17:25:09', '2025-12-28 17:25:09', 7, 0),
(11, 'Guest', 50000, 100000, 'cash', 'paid', 1, '2025-12-28 17:26:10', '2025-12-28 17:26:10', NULL, 0),
(12, 'Guest', 50000, 50000, 'cash', 'paid', 1, '2025-12-28 17:27:58', '2025-12-28 17:27:58', NULL, 0),
(13, 'Budi Santoso', 445000, 500000, 'cash', 'paid', 1, '2025-12-29 12:28:37', '2025-12-29 12:28:37', 1, 0),
(14, 'Davina Moklas', 85000, 0, 'qris', 'pending', 1, '2025-12-29 13:06:36', '2025-12-29 13:06:36', 7, 0),
(15, 'Guest', 195000, 0, 'qris', 'pending', 1, '2025-12-29 13:16:38', '2025-12-29 13:16:38', NULL, 0),
(16, 'Guest', 250000, 0, 'qris', 'pending', 1, '2025-12-29 13:16:54', '2025-12-29 13:16:54', NULL, 0),
(17, 'Guest', 300000, 400000, 'cash', 'paid', 1, '2025-12-29 13:17:13', '2025-12-29 13:17:13', NULL, 0),
(18, 'Guest', 300000, 0, 'qris', 'pending', 1, '2025-12-29 13:50:12', '2025-12-29 13:50:12', NULL, 0),
(19, 'Guest', 35000, 0, 'qris', 'pending', 1, '2025-12-29 14:10:41', '2025-12-29 14:10:41', NULL, 0),
(20, 'Andi Wijaya', 50000, 0, 'qris', 'pending', 1, '2025-12-29 14:46:18', '2025-12-29 14:46:18', 2, 0),
(21, 'Guest', 35000, 50000, 'cash', 'paid', 1, '2025-12-29 14:46:56', '2025-12-29 14:46:56', NULL, 0),
(22, 'Andi Wijaya', 335000, 0, 'qris', 'pending', 1, '2025-12-29 14:56:46', '2025-12-29 14:56:46', 2, 0),
(23, 'Guest', 35000, 0, 'qris', 'pending', 1, '2025-12-29 14:58:10', '2025-12-29 14:58:10', NULL, 0),
(24, 'Guest', 50000, 100000, 'cash', 'paid', 1, '2025-12-29 14:58:53', '2025-12-29 14:58:53', NULL, 0),
(25, 'Guest', 35000, 0, 'qris', 'pending', 1, '2025-12-29 15:04:39', '2025-12-29 15:04:39', NULL, 0),
(26, 'Guest', 35000, 0, 'qris', 'pending', 1, '2025-12-29 15:12:00', '2025-12-29 15:12:00', NULL, 0),
(27, 'Guest', 100000, 0, 'qris', 'paid', 1, '2025-12-29 15:19:41', '2025-12-29 15:19:41', NULL, 0),
(28, 'Andi Wijaya', 110000, 0, 'qris', 'paid', 1, '2025-12-29 15:32:01', '2025-12-29 15:32:01', 2, 0),
(29, 'Siti Aminah', 300000, 400000, 'cash', 'paid', 1, '2025-12-30 03:15:46', '2025-12-30 03:15:46', 3, 0),
(30, 'Budi Santoso', 450000, 0, 'qris', 'paid', 1, '2025-12-30 03:16:14', '2025-12-30 03:16:14', 1, 0),
(31, 'Siti Aminah', 35000, 50000, 'cash', 'paid', 1, '2025-12-30 09:58:32', '2025-12-30 09:58:32', 3, 0),
(32, 'Guest', 380000, 0, 'qris', 'paid', 1, '2025-12-30 09:58:59', '2025-12-30 09:58:59', NULL, 0),
(33, 'Guest', 513750, 550000, 'cash', 'paid', 1, '2025-12-30 14:19:48', '2025-12-30 14:19:48', NULL, 25),
(34, 'Guest', 450000, 0, 'qris', 'paid', 1, '2025-12-30 14:20:25', '2025-12-30 14:20:25', NULL, 25),
(35, 'Davina Moklas', 72000, 0, 'qris', 'paid', 1, '2025-12-30 14:34:34', '2025-12-30 14:34:34', 7, 10),
(36, 'Andi Wijaya', 127600, 0, 'qris', 'paid', 1, '2025-12-30 14:45:37', '2025-12-30 14:45:37', 2, 12),
(37, 'Andi Wijaya', 95000, 0, 'cash', 'paid', 1, '2025-12-30 15:24:05', '2025-12-30 15:24:05', 2, 0),
(38, 'Budi Santoso', 300000, 0, 'qris', 'paid', 1, '2025-12-30 15:24:31', '2025-12-30 15:24:31', 1, 0),
(39, 'Guest', 85000, 0, 'qris', 'paid', 1, '2025-12-30 15:45:23', '2025-12-30 15:45:23', NULL, 0),
(40, 'Guest', 300000, 300000, 'cash', 'paid', 1, '2025-12-30 15:45:58', '2025-12-30 15:45:58', NULL, 0),
(41, 'Andi Wijaya', 35000, 0, 'qris', 'paid', 1, '2025-12-30 15:58:02', '2025-12-30 15:58:02', 2, 0),
(42, 'Andi Wijaya', 95000, 0, 'qris', 'paid', 1, '2025-12-30 16:01:19', '2025-12-30 16:01:19', 2, 0),
(43, 'Guest', 60000, 0, 'qris', 'paid', 1, '2025-12-30 16:06:06', '2025-12-30 16:06:06', NULL, 0),
(44, 'Guest', 50000, 0, 'qris', 'paid', 1, '2025-12-30 16:06:22', '2025-12-30 16:06:22', NULL, 0),
(45, 'Andi Wijaya', 0, 0, 'qris', 'paid', 1, '2025-12-30 16:07:48', '2025-12-30 16:07:48', 2, 0),
(46, 'Budi Santoso', 0, 0, 'qris', 'paid', 1, '2025-12-30 16:20:17', '2025-12-30 16:20:17', 1, 0),
(47, 'Danil lala', 35000, 0, 'qris', 'paid', 1, '2025-12-30 16:26:10', '2025-12-30 16:26:10', 8, 0),
(48, 'Danil lala', 50000, 0, 'qris', 'paid', 1, '2025-12-30 16:26:25', '2025-12-30 16:26:25', 8, 0),
(49, 'Danil lala', 270000, 0, 'qris', 'paid', 1, '2025-12-30 16:26:44', '2025-12-30 16:26:44', 8, 10),
(50, 'Danil lala', 100000, 0, 'qris', 'paid', 1, '2025-12-30 16:26:58', '2025-12-30 16:26:58', 8, 0),
(51, 'Guest', 80750, 100000, 'cash', 'paid', 1, '2025-12-30 16:55:34', '2025-12-30 16:55:34', NULL, 5),
(52, 'Guest', 408750, 0, 'qris', 'paid', 1, '2025-12-30 16:56:45', '2025-12-30 16:56:45', NULL, 25),
(53, 'Siti Aminah', 85000, 0, 'qris', 'paid', 1, '2025-12-30 16:57:49', '2025-12-30 16:57:49', 3, 0),
(54, 'Davina Moklas', 355500, 0, 'qris', 'paid', 1, '2025-12-30 16:58:44', '2025-12-30 16:58:44', 7, 10),
(55, 'Faiz M', 255000, 0, 'qris', 'paid', 1, '2025-12-30 17:07:01', '2025-12-30 17:07:01', 9, 15),
(56, 'Danil lala', 300000, 0, 'qris', 'paid', 1, '2025-12-30 17:16:56', '2025-12-30 17:16:56', 8, 0),
(57, 'Andi Wijaya', 95000, 0, 'qris', 'paid', 1, '2025-12-30 17:18:18', '2025-12-30 17:18:18', 2, 0),
(58, 'Siti Aminah', 0, 0, 'qris', 'paid', 1, '2025-12-30 17:22:57', '2025-12-30 17:22:57', 3, 0),
(59, 'Danil lala', 0, 0, 'qris', 'paid', 1, '2025-12-30 17:26:18', '2025-12-30 17:26:18', 8, 0),
(60, 'Faiz M', 0, 0, 'qris', 'paid', 1, '2025-12-30 17:29:45', '2025-12-30 17:29:45', 9, 0),
(61, 'Guest', 35000, 0, 'qris', 'paid', 1, '2025-12-30 17:30:21', '2025-12-30 17:30:21', NULL, 0),
(62, 'jule', 335000, 0, 'qris', 'paid', 1, '2025-12-30 17:41:58', '2025-12-30 17:41:58', 10, 0),
(63, 'jule', 550000, 0, 'qris', 'paid', 1, '2025-12-30 17:42:23', '2025-12-30 17:42:23', 10, 0),
(64, 'Faiz M', 345000, 0, 'qris', 'paid', 1, '2025-12-30 17:52:40', '2025-12-30 17:52:40', 9, 0);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_detail`
--

CREATE TABLE `transaksi_detail` (
  `transaksi_detail_id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `layanan_id` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_detail`
--

INSERT INTO `transaksi_detail` (`transaksi_detail_id`, `transaksi_id`, `layanan_id`, `harga`, `created_at`) VALUES
(1, 1, 1, 35000, '2025-12-26 19:46:58'),
(2, 2, 2, 50000, '2025-12-27 11:23:22'),
(3, 2, 4, 250000, '2025-12-27 11:23:22'),
(4, 3, 1, 35000, '2025-12-27 11:25:42'),
(5, 3, 3, 60000, '2025-12-27 11:25:42'),
(6, 3, 2, 50000, '2025-12-27 11:25:42'),
(7, 4, 1, 35000, '2025-12-27 12:08:35'),
(8, 4, 2, 50000, '2025-12-27 12:08:35'),
(9, 5, 1, 35000, '2025-12-27 12:15:33'),
(10, 5, 2, 50000, '2025-12-27 12:15:33'),
(11, 6, 1, 35000, '2025-12-28 23:26:50'),
(12, 7, 2, 50000, '2025-12-28 23:28:43'),
(13, 7, 4, 250000, '2025-12-28 23:28:43'),
(14, 8, 1, 35000, '2025-12-28 23:42:39'),
(15, 9, 2, 50000, '2025-12-29 00:10:25'),
(16, 9, 1, 35000, '2025-12-29 00:10:25'),
(17, 10, 1, 35000, '2025-12-29 00:25:09'),
(18, 10, 3, 60000, '2025-12-29 00:25:09'),
(19, 11, 2, 50000, '2025-12-29 00:26:10'),
(20, 12, 2, 50000, '2025-12-29 00:27:58'),
(21, 13, 1, 35000, '2025-12-29 19:28:37'),
(22, 13, 4, 250000, '2025-12-29 19:28:37'),
(23, 13, 8, 100000, '2025-12-29 19:28:37'),
(24, 13, 3, 60000, '2025-12-29 19:28:37'),
(25, 14, 1, 35000, '2025-12-29 20:06:36'),
(26, 14, 2, 50000, '2025-12-29 20:06:36'),
(27, 15, 1, 35000, '2025-12-29 20:16:38'),
(28, 15, 3, 60000, '2025-12-29 20:16:38'),
(29, 15, 8, 100000, '2025-12-29 20:16:38'),
(30, 16, 4, 250000, '2025-12-29 20:16:54'),
(31, 17, 2, 50000, '2025-12-29 20:17:13'),
(32, 17, 4, 250000, '2025-12-29 20:17:13'),
(33, 18, 2, 50000, '2025-12-29 20:50:12'),
(34, 18, 4, 250000, '2025-12-29 20:50:12'),
(35, 19, 1, 35000, '2025-12-29 21:10:41'),
(36, 20, 2, 50000, '2025-12-29 21:46:18'),
(37, 21, 1, 35000, '2025-12-29 21:46:56'),
(38, 22, 1, 35000, '2025-12-29 21:56:46'),
(39, 22, 9, 300000, '2025-12-29 21:56:46'),
(40, 23, 1, 35000, '2025-12-29 21:58:10'),
(41, 24, 2, 50000, '2025-12-29 21:58:53'),
(42, 25, 1, 35000, '2025-12-29 22:04:39'),
(43, 26, 1, 35000, '2025-12-29 22:12:00'),
(44, 27, 8, 100000, '2025-12-29 22:19:41'),
(45, 28, 2, 50000, '2025-12-29 22:32:01'),
(46, 28, 3, 60000, '2025-12-29 22:32:01'),
(47, 29, 2, 50000, '2025-12-30 10:15:46'),
(48, 29, 4, 250000, '2025-12-30 10:15:46'),
(49, 30, 10, 250000, '2025-12-30 10:16:14'),
(50, 30, 12, 200000, '2025-12-30 10:16:14'),
(51, 31, 1, 35000, '2025-12-30 16:58:32'),
(52, 32, 9, 300000, '2025-12-30 16:58:59'),
(53, 32, 11, 80000, '2025-12-30 16:58:59'),
(54, 33, 1, 35000, '2025-12-30 21:19:48'),
(55, 33, 8, 100000, '2025-12-30 21:19:48'),
(56, 33, 4, 250000, '2025-12-30 21:19:48'),
(57, 33, 9, 300000, '2025-12-30 21:19:48'),
(58, 34, 2, 50000, '2025-12-30 21:20:25'),
(59, 34, 4, 250000, '2025-12-30 21:20:25'),
(60, 34, 9, 300000, '2025-12-30 21:20:25'),
(61, 35, 11, 80000, '2025-12-30 21:34:34'),
(62, 36, 1, 35000, '2025-12-30 21:45:37'),
(63, 36, 3, 60000, '2025-12-30 21:45:37'),
(64, 36, 2, 50000, '2025-12-30 21:45:37'),
(65, 37, 1, 35000, '2025-12-30 22:24:05'),
(66, 37, 3, 60000, '2025-12-30 22:24:05'),
(67, 38, 2, 50000, '2025-12-30 22:24:31'),
(68, 38, 4, 250000, '2025-12-30 22:24:31'),
(69, 39, 2, 50000, '2025-12-30 22:45:23'),
(70, 39, 1, 35000, '2025-12-30 22:45:23'),
(71, 40, 2, 50000, '2025-12-30 22:45:58'),
(72, 40, 4, 250000, '2025-12-30 22:45:58'),
(73, 41, 1, 35000, '2025-12-30 22:58:02'),
(74, 42, 1, 35000, '2025-12-30 23:01:19'),
(75, 42, 3, 60000, '2025-12-30 23:01:19'),
(76, 43, 3, 60000, '2025-12-30 23:06:06'),
(77, 44, 2, 50000, '2025-12-30 23:06:22'),
(78, 45, 4, 250000, '2025-12-30 23:07:48'),
(79, 45, 8, 100000, '2025-12-30 23:07:48'),
(80, 46, 1, 35000, '2025-12-30 23:20:17'),
(81, 46, 2, 50000, '2025-12-30 23:20:17'),
(82, 46, 3, 60000, '2025-12-30 23:20:17'),
(83, 46, 4, 250000, '2025-12-30 23:20:17'),
(84, 46, 8, 100000, '2025-12-30 23:20:17'),
(85, 46, 9, 300000, '2025-12-30 23:20:17'),
(86, 46, 10, 250000, '2025-12-30 23:20:17'),
(87, 46, 11, 80000, '2025-12-30 23:20:17'),
(88, 46, 12, 200000, '2025-12-30 23:20:17'),
(89, 47, 1, 35000, '2025-12-30 23:26:10'),
(90, 48, 2, 50000, '2025-12-30 23:26:25'),
(91, 49, 9, 300000, '2025-12-30 23:26:44'),
(92, 50, 8, 100000, '2025-12-30 23:26:58'),
(93, 51, 1, 35000, '2025-12-30 23:55:34'),
(94, 51, 2, 50000, '2025-12-30 23:55:34'),
(95, 52, 1, 35000, '2025-12-30 23:56:45'),
(96, 52, 3, 60000, '2025-12-30 23:56:45'),
(97, 52, 8, 100000, '2025-12-30 23:56:45'),
(98, 52, 9, 300000, '2025-12-30 23:56:45'),
(99, 52, 2, 50000, '2025-12-30 23:56:45'),
(100, 53, 1, 35000, '2025-12-30 23:57:49'),
(101, 53, 2, 50000, '2025-12-30 23:57:49'),
(102, 54, 1, 35000, '2025-12-30 23:58:44'),
(103, 54, 3, 60000, '2025-12-30 23:58:44'),
(104, 54, 4, 250000, '2025-12-30 23:58:44'),
(105, 54, 2, 50000, '2025-12-30 23:58:44'),
(106, 55, 2, 50000, '2025-12-31 00:07:01'),
(107, 55, 4, 250000, '2025-12-31 00:07:01'),
(108, 56, 2, 50000, '2025-12-31 00:16:56'),
(109, 56, 4, 250000, '2025-12-31 00:16:56'),
(110, 57, 1, 35000, '2025-12-31 00:18:18'),
(111, 57, 3, 60000, '2025-12-31 00:18:18'),
(112, 58, 1, 35000, '2025-12-31 00:22:57'),
(113, 58, 3, 60000, '2025-12-31 00:22:57'),
(114, 59, 3, 60000, '2025-12-31 00:26:18'),
(115, 60, 9, 300000, '2025-12-31 00:29:45'),
(116, 61, 1, 35000, '2025-12-31 00:30:21'),
(117, 62, 1, 35000, '2025-12-31 00:41:58'),
(118, 62, 2, 50000, '2025-12-31 00:41:58'),
(119, 62, 4, 250000, '2025-12-31 00:41:58'),
(120, 63, 4, 250000, '2025-12-31 00:42:23'),
(121, 63, 9, 300000, '2025-12-31 00:42:23'),
(122, 64, 1, 35000, '2025-12-31 00:52:40'),
(123, 64, 3, 60000, '2025-12-31 00:52:40'),
(124, 64, 4, 250000, '2025-12-31 00:52:40');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('owner','admin','staff') NOT NULL DEFAULT 'staff',
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `role`, `nama_lengkap`, `created_at`, `status`) VALUES
(1, 'owner', 'owner123', 'owner', 'Big Boss', '2025-12-25 20:21:37', 'Active'),
(2, 'admin', 'admin123', 'admin', 'Administrator', '2025-12-25 20:21:37', 'Active'),
(3, 'kasir', 'kasir123', 'staff', 'Kasir 1', '2025-12-25 20:21:37', 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`layanan_id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`transaksi_id`),
  ADD KEY `fk_member` (`member_id`);

--
-- Indexes for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD PRIMARY KEY (`transaksi_detail_id`),
  ADD KEY `fk_transaksi_detail_transaksi` (`transaksi_id`),
  ADD KEY `fk_transaksi_detail_layanan` (`layanan_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `layanan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `transaksi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  MODIFY `transaksi_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`member_id`);

--
-- Constraints for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD CONSTRAINT `fk_transaksi_detail_layanan` FOREIGN KEY (`layanan_id`) REFERENCES `layanan` (`layanan_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_transaksi_detail_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`transaksi_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
