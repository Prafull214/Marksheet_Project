-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 02:16 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `first_ai`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `marks`
--

CREATE TABLE `marks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `marks_obtained` smallint(5) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `marks`
--

INSERT INTO `marks` (`id`, `student_id`, `subject_id`, `marks_obtained`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 95, '2026-12-16 06:45:41', '2026-12-16 06:55:22'),
(2, 1, 2, 88, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(3, 1, 3, 97, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(4, 1, 4, 95, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(5, 1, 5, 90, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(6, 1, 6, 96, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(7, 1, 7, 91, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(8, 1, 8, 94, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(9, 2, 1, 95, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(10, 2, 2, 91, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(11, 2, 3, 96, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(12, 2, 4, 94, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(13, 2, 5, 93, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(14, 2, 6, 98, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(15, 2, 7, 94, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(16, 2, 8, 95, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(17, 3, 1, 82, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(18, 3, 2, 79, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(19, 3, 3, 88, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(20, 3, 4, 84, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(21, 3, 5, 80, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(22, 3, 6, 90, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(23, 3, 7, 76, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(24, 3, 8, 85, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(25, 4, 1, 89, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(26, 4, 2, 85, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(27, 4, 3, 84, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(28, 4, 4, 87, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(29, 4, 5, 88, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(30, 4, 6, 92, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(31, 4, 7, 83, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(32, 4, 8, 86, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(33, 5, 1, 74, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(34, 5, 2, 71, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(35, 5, 3, 78, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(36, 5, 4, 75, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(37, 5, 5, 72, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(38, 5, 6, 81, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(39, 5, 7, 69, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(40, 5, 8, 77, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(41, 6, 1, 91, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(42, 6, 2, 86, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(43, 6, 3, 89, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(44, 6, 4, 90, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(45, 6, 5, 92, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(46, 6, 6, 93, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(47, 6, 7, 85, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(48, 6, 8, 88, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(49, 7, 1, 68, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(50, 7, 2, 64, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(51, 7, 3, 73, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(52, 7, 4, 70, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(53, 7, 5, 66, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(54, 7, 6, 75, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(55, 7, 7, 62, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(56, 7, 8, 74, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(57, 8, 1, 85, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(58, 8, 2, 82, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(59, 8, 3, 91, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(60, 8, 4, 88, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(61, 8, 5, 84, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(62, 8, 6, 94, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(63, 8, 7, 80, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(64, 8, 8, 87, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(65, 9, 1, 58, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(66, 9, 2, 55, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(67, 9, 3, 62, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(68, 9, 4, 59, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(69, 9, 5, 57, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(70, 9, 6, 65, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(71, 9, 7, 53, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(72, 9, 8, 68, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(73, 10, 1, 79, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(74, 10, 2, 76, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(75, 10, 3, 81, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(76, 10, 4, 77, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(77, 10, 5, 80, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(78, 10, 6, 84, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(79, 10, 7, 74, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(80, 10, 8, 82, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(81, 11, 1, 48, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(82, 11, 2, 52, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(83, 11, 3, 28, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(84, 11, 4, 45, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(85, 11, 5, 50, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(86, 11, 6, 56, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(87, 11, 7, 44, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(88, 11, 8, 61, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(89, 12, 1, 87, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(90, 12, 2, 84, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(91, 12, 3, 86, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(92, 12, 4, 85, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(93, 12, 5, 89, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(94, 12, 6, 90, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(95, 12, 7, 81, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(96, 12, 8, 88, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(97, 13, 1, 63, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(98, 13, 2, 60, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(99, 13, 3, 67, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(100, 13, 4, 64, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(101, 13, 5, 61, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(102, 13, 6, 70, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(103, 13, 7, 58, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(104, 13, 8, 69, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(105, 14, 1, 76, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(106, 14, 2, 74, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(107, 14, 3, 79, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(108, 14, 4, 78, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(109, 14, 5, 75, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(110, 14, 6, 83, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(111, 14, 7, 72, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(112, 14, 8, 80, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(113, 15, 1, 42, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(114, 15, 2, 46, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(115, 15, 3, 39, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(116, 15, 4, 31, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(117, 15, 5, 44, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(118, 15, 6, 49, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(119, 15, 7, 29, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(120, 15, 8, 55, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(121, 16, 1, 90, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(122, 16, 2, 88, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(123, 16, 3, 93, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(124, 16, 4, 91, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(125, 16, 5, 87, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(126, 16, 6, 95, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(127, 16, 7, 86, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(128, 16, 8, 92, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(129, 17, 1, 71, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(130, 17, 2, 68, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(131, 17, 3, 74, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(132, 17, 4, 72, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(133, 17, 5, 69, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(134, 17, 6, 78, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(135, 17, 7, 66, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(136, 17, 8, 75, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(137, 18, 1, 83, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(138, 18, 2, 80, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(139, 18, 3, 85, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(140, 18, 4, 82, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(141, 18, 5, 84, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(142, 18, 6, 88, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(143, 18, 7, 79, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(144, 18, 8, 86, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(145, 19, 1, 54, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(146, 19, 2, 59, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(147, 19, 3, 51, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(148, 19, 4, 53, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(149, 19, 5, 56, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(150, 19, 6, 60, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(151, 19, 7, 50, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(152, 19, 8, 64, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(153, 20, 1, 77, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(154, 20, 2, 75, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(155, 20, 3, 82, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(156, 20, 4, 79, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(157, 20, 5, 76, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(158, 20, 6, 85, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(159, 20, 7, 73, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(160, 20, 8, 81, '2026-12-16 06:45:41', '2026-12-16 06:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_12_16_000001_add_is_admin_to_users_table', 1),
(6, '2026_12_16_000002_create_students_table', 1),
(7, '2026_12_16_000003_create_subjects_table', 1),
(8, '2026_12_16_000004_create_marks_table', 1);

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `roll_number` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `father_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mother_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Male',
  `class_name` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '10th',
  `section` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'A',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `roll_number`, `name`, `father_name`, `mother_name`, `dob`, `gender`, `class_name`, `section`, `status`, `created_at`, `updated_at`) VALUES
(1, '1001', 'Aarav Sharma', 'Rajesh Sharma', 'Sunita Sharma', '2011-04-12', 'Male', '10th', 'A', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(2, '1002', 'Ananya Iyer', 'Subramanian Iyer', 'Lakshmi Iyer', '2011-06-21', 'Female', '10th', 'A', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(3, '1003', 'Vivaan Patel', 'Mahesh Patel', 'Kiran Patel', '2011-01-15', 'Male', '10th', 'A', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(4, '1004', 'Diya Nair', 'Suresh Nair', 'Meera Nair', '2011-08-03', 'Female', '10th', 'A', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(5, '1005', 'Aditya Verma', 'Anil Verma', 'Rekha Verma', '2011-03-19', 'Male', '10th', 'A', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(6, '1006', 'Ishita Chatterjee', 'Debashis Chatterjee', 'Anjali Chatterjee', '2011-09-27', 'Female', '10th', 'A', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(7, '1007', 'Rohan Kulkarni', 'Prakash Kulkarni', 'Sneha Kulkarni', '2011-05-08', 'Male', '10th', 'A', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(8, '1008', 'Kavya Reddy', 'Venkatesh Reddy', 'Padma Reddy', '2011-11-14', 'Female', '10th', 'A', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(9, '1009', 'Arjun Singh', 'Vikram Singh', 'Pooja Singh', '2011-02-26', 'Male', '10th', 'A', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(10, '1010', 'Sanya Malhotra', 'Rohit Malhotra', 'Neha Malhotra', '2011-07-09', 'Female', '10th', 'A', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(11, '1011', 'Kabir Joshi', 'Deepak Joshi', 'Shalini Joshi', '2011-10-18', 'Male', '10th', 'B', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(12, '1012', 'Meera Deshmukh', 'Sanjay Deshmukh', 'Vandana Deshmukh', '2011-12-02', 'Female', '10th', 'B', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(13, '1013', 'Devansh Gupta', 'Manoj Gupta', 'Ritu Gupta', '2011-03-30', 'Male', '10th', 'B', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(14, '1014', 'Priya Menon', 'Ramesh Menon', 'Geetha Menon', '2011-05-25', 'Female', '10th', 'B', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(15, '1015', 'Harshvardhan Tiwari', 'Alok Tiwari', 'Suman Tiwari', '2011-01-29', 'Male', '10th', 'B', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(16, '1016', 'Nandini Bansal', 'Gaurav Bansal', 'Kavita Bansal', '2011-08-17', 'Female', '10th', 'B', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(17, '1017', 'Siddharth Rao', 'Kishore Rao', 'Bhavana Rao', '2011-04-06', 'Male', '10th', 'B', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(18, '1018', 'Tanvi Kapoor', 'Nitin Kapoor', 'Seema Kapoor', '2011-06-11', 'Female', '10th', 'B', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(19, '1019', 'Yashwant Yadav', 'Rambabu Yadav', 'Savita Yadav', '2011-09-04', 'Male', '10th', 'B', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(20, '1020', 'Riya Mukherjee', 'Soumen Mukherjee', 'Rupa Mukherjee', '2011-11-23', 'Female', '10th', 'B', 'active', '2026-12-16 06:45:41', '2026-12-16 06:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `max_marks` smallint(5) UNSIGNED NOT NULL DEFAULT 100,
  `passing_marks` smallint(5) UNSIGNED NOT NULL DEFAULT 33,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `code`, `name`, `max_marks`, `passing_marks`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'ENG101', 'English', 100, 33, 1, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(2, 'HIN102', 'Hindi', 100, 33, 1, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(3, 'MAT103', 'Mathematics', 100, 33, 1, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(4, 'SCI104', 'Science', 100, 33, 1, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(5, 'SST105', 'Social Science', 100, 33, 1, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(6, 'INF106', 'Information Technology', 100, 33, 1, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(7, 'SAN107', 'Sanskrit', 100, 33, 1, '2026-12-16 06:45:41', '2026-12-16 06:45:41'),
(8, 'PHE108', 'Physical & Health Education', 100, 33, 1, '2026-12-16 06:45:41', '2026-12-16 06:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'School Administrator', 'admin@school.test', NULL, '$2y$12$gkORlkwohZqKxoBuFeBwOumS8GsselNqjHuai.t4qFCyUDXYQBH4O', 1, NULL, '2026-12-16 06:45:41', '2026-12-16 06:45:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `marks`
--
ALTER TABLE `marks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `marks_student_id_subject_id_unique` (`student_id`,`subject_id`),
  ADD KEY `marks_subject_id_foreign` (`subject_id`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_roll_number_unique` (`roll_number`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subjects_code_unique` (`code`);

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
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `marks`
--
ALTER TABLE `marks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=166;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `marks`
--
ALTER TABLE `marks`
  ADD CONSTRAINT `marks_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `marks_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
