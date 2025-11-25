-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 06, 2025 at 02:17 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fia_complaints`
--

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
CREATE TABLE IF NOT EXISTS `branches` (
  `id` int NOT NULL AUTO_INCREMENT,
  `branch_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `branch_head` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `contact_info` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `branch_name` (`branch_name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `circle_admins`
--

DROP TABLE IF EXISTS `circle_admins`;
CREATE TABLE IF NOT EXISTS `circle_admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `circle` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `circle_admins`
--

INSERT INTO `circle_admins` (`id`, `username`, `password`, `circle`, `full_name`, `email`, `created_at`) VALUES
(1, 'sbc', 'sbc123', 'SBC', 'SBC Incharge', 'sbc@fia.gov', '2025-11-05 12:11:43'),
(2, 'cbc_incharge', 'cbc123', 'CBC', 'CBC Incharge', 'cbc@fia.gov', '2025-11-05 12:11:43'),
(3, 'ahtc_incharge', 'ahtc123', 'AHTC', 'AHTC Incharge', 'ahtc@fia.gov', '2025-11-05 12:11:43'),
(4, 'ccc_incharge', 'ccc123', 'CCC', 'CCC Incharge', 'ccc@fia.gov', '2025-11-05 12:11:43'),
(5, 'acc_incharge', 'acc123', 'ACC', 'ACC Incharge', 'acc@fia.gov', '2025-11-05 12:11:43'),
(6, 'aml_incharge', 'aml123', 'AML', 'AML Incharge', 'aml@fia.gov', '2025-11-05 12:11:43'),
(7, 'imm_incharge', 'imm123', 'IMMIGRATION KARACHI', 'IMM Incharge', 'imm@fia.gov', '2025-11-05 12:11:43');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
CREATE TABLE IF NOT EXISTS `complaints` (
  `id` int NOT NULL AUTO_INCREMENT,
  `circle` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sn` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `allegation` text COLLATE utf8mb4_general_ci,
  `status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `approx_time` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_received` date DEFAULT NULL,
  `reason` text COLLATE utf8mb4_general_ci,
  `disposal` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `circle`, `sn`, `allegation`, `status`, `approx_time`, `date_received`, `reason`, `disposal`, `created_at`) VALUES
(1, 'SBC', '1', 'crime', 'In Review', '', '2024-06-11', 'idk', '', '2025-11-05 10:30:18'),
(5, 'SBC', '4', 'WWW', 'Finalized', 'W3', '2023-01-03', 'WWWWWW', 'WWWW', '2025-11-05 14:37:37'),
(3, 'CBC', '1', 'crime', 'In Review', '3 weeks', '2023-12-31', 'dre', 'fdrttttttttt', '2025-11-05 11:26:42'),
(4, 'SBC', '3', 'ffffd', 'Pending', '2', '0000-00-00', 'wqw', 'wew', '2025-11-05 13:43:06');

-- --------------------------------------------------------

--
-- Table structure for table `main_admins`
--

DROP TABLE IF EXISTS `main_admins`;
CREATE TABLE IF NOT EXISTS `main_admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `main_admins`
--

INSERT INTO `main_admins` (`id`, `username`, `password`, `full_name`, `email`, `created_at`) VALUES
(1, 'kashaf', 'kashaf123', 'Head Administrator', 'mainadmin@fia.gov', '2025-11-05 12:11:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('main_admin','admin','incharge','circle') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'circle',
  `circle` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `circle`) VALUES
(1, 'admin', 'admin123', 'main_admin', NULL),
(2, 'sbc', 'sbc123', 'incharge', 'SBC'),
(3, 'cbc', 'cbc123', 'incharge', 'CBC'),
(4, 'ahtc', 'ahtc123', 'incharge', 'AHTC'),
(5, 'ccc', 'ccc123', 'incharge', 'CCC'),
(6, 'acc', 'acc123', 'incharge', 'ACC'),
(7, 'aml', 'aml123', 'incharge', 'AML'),
(8, 'imm', 'imm123', 'incharge', 'IMMIGRATION KARACHI');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
