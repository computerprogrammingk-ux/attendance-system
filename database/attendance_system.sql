-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 13 ديسمبر 2025 الساعة 22:27
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
--
-- Database: `attendance_system`
--
-- --------------------------------------------------------
--
-- بنية الجدول `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `date` date NOT NULL COMMENT 'تاريخ اليوم',
  `check_in_time` time DEFAULT NULL COMMENT 'وقت تسجيل الحضور',
  `method` varchar(50) DEFAULT 'manual',
  `check_out_time` time DEFAULT NULL COMMENT 'وقت تسجيل الانصراف',
  `status` enum('present','absent','late','half_day') NOT NULL DEFAULT 'present',
  `notes` text DEFAULT NULL COMMENT 'ملاحظات',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `attendance`
--

INSERT INTO `attendance` (`id`, `employee_id`, `date`, `check_in_time`, `method`, `check_out_time`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(2, 7, '2025-12-11', '20:14:14', 'manual', '20:20:01', 'present', NULL, '2025-12-11 19:14:14', '2025-12-11 19:20:01'),
(3, 8, '2025-12-11', '21:01:58', 'manual', '21:01:59', 'present', NULL, '2025-12-11 20:01:58', '2025-12-11 20:01:59'),
(6, 1, '2025-12-12', '19:41:45', 'manual', NULL, 'present', NULL, '2025-12-12 18:41:45', '2025-12-12 18:41:45'),
(7, 8, '2025-12-13', '20:42:58', 'face_recognition', '20:53:02', 'present', NULL, '2025-12-13 17:42:58', '2025-12-13 17:53:02');

-- --------------------------------------------------------

--
-- بنية الجدول `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `table_name` varchar(100) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `old_values` longtext DEFAULT NULL,
  `new_values` longtext DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `details`, `table_name`, `record_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`) VALUES
(2, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 18:18:57'),
(3, 1, 'edit_employee', 'تعديل بيانات الموظف admin2', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 18:25:15'),
(4, 1, 'toggle_employee_status', 'تغيير حالة موظف: admin2', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 18:25:33'),
(5, 1, 'toggle_employee_status', 'تغيير حالة موظف: أحمد محمد', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 18:42:14'),
(6, 1, 'toggle_employee_status', 'تغيير حالة موظف: أحمد محمد', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 18:53:15'),
(7, 1, 'toggle_employee_status', 'تغيير حالة موظف: أحمد محمد', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 18:53:21'),
(8, 1, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:10:06'),
(9, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:11:45'),
(10, 1, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:12:02'),
(11, 7, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:13:40'),
(12, 7, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:20:58'),
(13, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:21:11'),
(14, 1, 'edit_employee', 'تعديل بيانات الموظف نور الدين', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:22:23'),
(15, 1, 'edit_employee', 'تعديل بيانات الموظف نور الدين', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:22:43'),
(16, 1, 'edit_employee', 'تعديل بيانات الموظف نور الدين', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:25:26'),
(17, 1, 'edit_employee', 'تعديل بيانات الموظف ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:28:19'),
(18, 1, 'edit_employee', 'تعديل بيانات الموظف ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:30:14'),
(19, 1, 'edit_employee', 'تعديل بيانات الموظف ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:30:23'),
(20, 1, 'edit_employee', 'تعديل بيانات الموظف ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:30:45'),
(21, 1, 'edit_employee', 'تعديل بيانات الموظف ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:33:48'),
(22, 1, 'edit_employee', 'تعديل بيانات الموظف أحمد محمد', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:36:51'),
(23, 1, 'edit_employee', 'تعديل بيانات الموظف أحمد محمد', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:39:47'),
(24, 1, 'toggle_employee_status', 'تغيير حالة موظف: فاطمة علي', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:39:51'),
(25, 1, 'toggle_employee_status', 'تغيير حالة موظف: محمود سالم', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:40:31'),
(26, 1, 'toggle_employee_status', 'تغيير حالة موظف: فاطمة علي', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:41:32'),
(27, 1, 'toggle_employee_status', 'تغيير حالة موظف: أحمد محمد', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:43:55'),
(28, 1, 'toggle_employee_status', 'تغيير حالة موظف: ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:56:14'),
(29, 1, 'toggle_employee_status', 'تغيير حالة موظف: أحمد محمد', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:57:36'),
(30, 1, 'toggle_employee_status', 'تغيير حالة موظف: فاطمة علي', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:57:39'),
(31, 1, 'toggle_employee_status', 'تغيير حالة موظف: فاطمة علي', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:57:41'),
(32, 1, 'toggle_employee_status', 'تغيير حالة موظف: admin2', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:57:43'),
(33, 1, 'toggle_employee_status', 'تغيير حالة موظف: ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:57:45'),
(34, 1, 'edit_employee', 'تعديل بيانات الموظف ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:57:48'),
(35, 1, 'delete_employee', 'حذف موظف: admin2', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 19:58:00'),
(36, 1, 'add_employee', 'إضافة موظف: ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:00:26'),
(37, 1, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:01:12'),
(38, 8, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:01:43'),
(39, 8, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:02:59'),
(40, 9, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:06:36'),
(41, 9, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:20:30'),
(42, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:22:17'),
(43, 1, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:24:09'),
(44, 7, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:24:17'),
(45, 7, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:24:52'),
(46, 7, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:31:58'),
(47, 7, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:37:28'),
(48, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 20:37:37'),
(49, 1, 'toggle_employee_status', 'تغيير حالة موظف: فاطمة علي', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 21:31:31'),
(50, 1, 'toggle_employee_status', 'تغيير حالة موظف: ali', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 21:31:38'),
(51, 1, 'edit_employee', 'تعديل بيانات الموظف ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 21:31:50'),
(52, 1, 'toggle_employee_status', 'تغيير حالة موظف: أحمد محمد', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 21:32:47'),
(53, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 21:38:12'),
(54, 1, 'toggle_employee_status', 'تغيير حالة موظف: ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 21:38:32'),
(55, 1, 'edit_employee', 'تعديل بيانات الموظف ali', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 21:38:40'),
(56, 1, 'delete_employee', 'حذف موظف: نور الدين', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 21:38:47'),
(57, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 22:48:25'),
(58, 1, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 22:48:40'),
(59, 8, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 22:48:52'),
(60, 8, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 22:50:18'),
(61, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 22:50:34'),
(62, 1, 'add_employee', 'إضافة موظف: ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 22:51:23'),
(63, 1, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-11 22:51:33'),
(65, 1, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 18:42:25'),
(66, 11, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 18:47:46'),
(67, 11, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 18:47:57'),
(68, 11, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 18:48:17'),
(69, 11, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 18:49:32'),
(70, 11, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 18:56:50'),
(71, 11, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 18:56:54'),
(72, 11, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 18:57:52'),
(73, 11, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 18:57:55'),
(74, 11, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 19:06:37'),
(75, 11, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 19:06:45'),
(76, 11, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-12 19:09:30'),
(77, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 14:08:41'),
(78, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 14:18:12'),
(79, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 14:41:11'),
(80, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 14:51:12'),
(81, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-13 14:55:11'),
(82, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 15:15:47'),
(83, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 15:21:00'),
(84, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 15:50:46'),
(85, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 16:25:18'),
(86, 1, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 16:45:25'),
(87, 1, 'toggle_employee_status', 'تغيير حالة موظف: admin1', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 16:49:32'),
(88, 1, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 17:05:55'),
(89, 8, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 17:06:29'),
(90, 8, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 17:53:18'),
(91, 11, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 19:43:19'),
(92, 11, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 19:43:53'),
(93, 11, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 19:48:04'),
(94, 11, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 19:48:08'),
(95, 11, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 19:51:14'),
(96, 11, 'logout', 'تسجيل الخروج', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 19:51:18'),
(97, 11, 'login', 'تسجيل الدخول', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 19:59:21'),
(98, 1, 'edit_employee', 'تعديل بيانات الموظف: ahmmed1', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 20:51:08'),
(99, 14, 'toggle_employee_status', 'تغيير حالة موظف: ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 20:52:02'),
(100, 14, 'toggle_employee_status', 'تغيير حالة موظف: ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 20:52:04'),
(101, 14, 'delete_employee', 'حذف موظف: ahmed', NULL, NULL, NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', '2025-12-13 20:52:09');

-- --------------------------------------------------------

--
-- بنية الجدول `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'إدارة تقنية المعلومات', 'قسم تقنية المعلومات والتطوير', '2025-12-11 16:45:58', '2025-12-11 16:45:58'),
(2, 'الموارد البشرية', 'قسم إدارة الموارد البشرية والتوظيف', '2025-12-11 16:45:58', '2025-12-11 16:45:58'),
(3, 'التسويق والمبيعات', 'قسم التسويق والمبيعات', '2025-12-11 16:45:58', '2025-12-11 16:45:58'),
(4, 'العمليات والإدارة', 'قسم العمليات والإدارة العامة', '2025-12-11 16:45:58', '2025-12-11 16:45:58');

-- --------------------------------------------------------

--
-- بنية الجدول `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `job_id` varchar(50) NOT NULL COMMENT 'الرقم الوظيفي',
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'كلمة المرور المشفرة',
  `job_title` varchar(100) NOT NULL COMMENT 'المسمى الوظيفي',
  `department_id` int(11) NOT NULL,
  `role` enum('employee','manager','admin') NOT NULL DEFAULT 'employee' COMMENT 'الدور والصلاحيات',
  `phone` varchar(20) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `status` enum('active','inactive','on_leave') NOT NULL DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `face_descriptor` longtext DEFAULT NULL COMMENT 'بصمة الوجه (Face Embedding)',
  `face_image` varchar(255) DEFAULT NULL COMMENT 'صورة الوجه المرجعية',
  `face_registered_at` datetime DEFAULT NULL COMMENT 'تاريخ تسجيل بصمة الوجه'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `employees`
--

INSERT INTO `employees` (`id`, `job_id`, `name`, `email`, `password`, `job_title`, `department_id`, `role`, `phone`, `profile_picture`, `address`, `hire_date`, `status`, `last_login`, `created_at`, `updated_at`, `face_descriptor`, `face_image`, `face_registered_at`) VALUES
(1, 'ADM001', 'مدير النظام', 'admin@company.com', '$2y$10$nMuAF.syNcD4cEokOdNAxOCrraLqTFwIHhRLglVxjExyJ62SlDh1.', 'مدير عام', 1, 'admin', '0501234567', 'user_1.jpg', NULL, '2023-01-15', 'active', '2025-12-13 19:45:25', '2025-12-11 16:45:58', '2025-12-13 16:45:25', NULL, NULL, NULL),
(2, 'MGR001', 'أحمد محمد', 'ahmed@company.com', '$2y$10$8.w1g0Y4.J2j3x4y5z6a7u8v9w0x1y2z3a4b5c6d7e8f9g0h1i2j3k4l5m6n7o8p9q', 'مدير الموارد البشرية', 2, 'manager', '0502345678', NULL, NULL, '2023-02-20', 'active', NULL, '2025-12-11 16:45:58', '2025-12-11 21:32:47', NULL, NULL, NULL),
(3, 'EMP001', 'فاطمة علي', 'fatima@company.com', '$2y$10$8.w1g0Y4.J2j3x4y5z6a7u8v9w0x1y2z3a4b5c6d7e8f9g0h1i2j3k4l5m6n7o8p9q', 'مطور ويب', 1, 'employee', '0503456789', NULL, NULL, '2023-03-10', 'active', NULL, '2025-12-11 16:45:58', '2025-12-13 17:40:01', NULL, NULL, NULL),
(4, 'EMP002', 'محمود سالم', 'mahmoud@company.com', '$2y$10$8.w1g0Y4.J2j3x4y5z6a7u8v9w0x1y2z3a4b5c6d7e8f9g0h1i2j3k4l5m6n7o8p9q', 'مطور قاعدة بيانات', 1, 'employee', '0504567890', NULL, NULL, '2023-04-05', 'active', NULL, '2025-12-11 16:45:58', '2025-12-13 17:40:01', NULL, NULL, NULL),
(7, 'EMP0018', 'ahmed', 'admin@gmail.com', '$2y$10$fGwIBjKUx9BgE.DTQLWbkeKinX2teqUjhN1X05IYvBs4xG2BiinjC', 'موظف', 1, 'employee', '050000000', 'user_7.jpg', NULL, '2025-12-11', 'active', '2025-12-11 23:31:58', '2025-12-11 19:13:26', '2025-12-13 20:52:04', NULL, NULL, NULL),
(8, 'EMP00121', 'ahmed', 'ahmed@gmail.com', '$2y$10$Dg8FrZlhSkE6/oxn7jwonu0FMY0/G8ACohhw79hqrCUvtmxO4WRam', '', 3, 'employee', '050000000', 'user_8.png', NULL, NULL, 'active', '2025-12-13 20:06:29', '2025-12-11 20:00:26', '2025-12-13 17:06:29', NULL, NULL, NULL),
(9, 'EMP0011', 'ali', 'ali2@gmail.com', '$2y$10$lZA7WQtOrAAic/zitd0queol80opTA5B7t3IfcJJRQsKljIydWsxe', 'موظف', 2, 'employee', '0505678901', NULL, NULL, '2025-12-11', 'active', '2025-12-11 23:06:36', '2025-12-11 20:05:38', '2025-12-13 17:40:01', NULL, NULL, NULL),
(11, '12', 'admin1', 'admin2@gmail.com', '$2y$10$ic/a1SUCUAJuuziQywcUFOtkxDX2rBbxRnrVRXtIB1NegZ/nittMK', 'موظف', 3, 'employee', '05000000', NULL, NULL, '2025-12-12', 'active', '2025-12-13 22:59:21', '2025-12-12 18:47:11', '2025-12-13 19:59:21', NULL, NULL, NULL),
(14, '19', 'ahmmed1', 'admin3@gmail.com', '$2y$10$CWColMVdApXMdvBBJjQKY.9RV8BRfL83i2wJ./ua8Rk4SgpGpjE4O', '', 1, 'admin', 'admin3@gmail.com', NULL, NULL, NULL, 'active', NULL, '2025-12-13 20:42:23', '2025-12-13 20:42:58', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `leaves`
--

CREATE TABLE `leaves` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `leave_type` varchar(100) NOT NULL COMMENT 'نوع الإجازة (إجازة سنوية، مرضية، إلخ)',
  `start_date` date NOT NULL COMMENT 'تاريخ البدء',
  `end_date` date NOT NULL COMMENT 'تاريخ الانتهاء',
  `reason` text DEFAULT NULL COMMENT 'سبب الطلب',
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending' COMMENT 'حالة الطلب',
  `approved_by` int(11) DEFAULT NULL COMMENT 'معرف المسؤول الذي وافق',
  `approval_date` datetime DEFAULT NULL COMMENT 'تاريخ الموافقة',
  `rejection_reason` text DEFAULT NULL COMMENT 'سبب الرفض',
  `applied_on` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'تاريخ تقديم الطلب',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `leaves`
--

INSERT INTO `leaves` (`id`, `employee_id`, `leave_type`, `start_date`, `end_date`, `reason`, `status`, `approved_by`, `approval_date`, `rejection_reason`, `applied_on`, `created_at`, `updated_at`) VALUES
(5, 7, '', '2025-12-11', '2025-12-11', 'مرض', 'approved', 1, '2025-12-11 22:21:39', NULL, '2025-12-11 19:14:09', '2025-12-11 19:14:09', '2025-12-11 19:21:39'),
(6, 8, '', '2025-12-11', '2025-12-11', 'مرض', 'approved', 14, '2025-12-13 23:52:16', NULL, '2025-12-11 20:02:34', '2025-12-11 20:02:34', '2025-12-13 20:52:16');

-- --------------------------------------------------------

--
-- بنية الجدول `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL COMMENT 'معرف الموظف (NULL للتقرير الشامل)',
  `report_type` varchar(100) NOT NULL COMMENT 'نوع التقرير',
  `month` int(2) DEFAULT NULL,
  `year` int(4) DEFAULT NULL,
  `total_days` int(11) DEFAULT NULL,
  `present_days` int(11) DEFAULT NULL,
  `absent_days` int(11) DEFAULT NULL,
  `late_days` int(11) DEFAULT NULL,
  `leave_days` int(11) DEFAULT NULL,
  `report_data` longtext DEFAULT NULL COMMENT 'بيانات التقرير بصيغة JSON',
  `generated_by` int(11) NOT NULL COMMENT 'معرف المسؤول الذي أنشأ التقرير',
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_monthly_attendance_summary`
-- (See below for the actual view)
--
CREATE TABLE `v_monthly_attendance_summary` (
`id` int(11)
,`name` varchar(255)
,`job_id` varchar(50)
,`department` varchar(100)
,`month` int(2)
,`year` int(4)
,`total_days` bigint(21)
,`present_days` decimal(22,0)
,`absent_days` decimal(22,0)
,`late_days` decimal(22,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_pending_leaves`
-- (See below for the actual view)
--
CREATE TABLE `v_pending_leaves` (
`id` int(11)
,`employee_id` int(11)
,`employee_name` varchar(255)
,`job_id` varchar(50)
,`department` varchar(100)
,`leave_type` varchar(100)
,`start_date` date
,`end_date` date
,`reason` text
,`status` enum('pending','approved','rejected')
,`applied_on` timestamp
,`duration_days` int(8)
);

-- --------------------------------------------------------

--
-- Structure for view `v_monthly_attendance_summary`
--
DROP TABLE IF EXISTS `v_monthly_attendance_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_monthly_attendance_summary`  AS SELECT `e`.`id` AS `id`, `e`.`name` AS `name`, `e`.`job_id` AS `job_id`, `d`.`name` AS `department`, month(`a`.`date`) AS `month`, year(`a`.`date`) AS `year`, count(0) AS `total_days`, sum(case when `a`.`status` = 'present' then 1 else 0 end) AS `present_days`, sum(case when `a`.`status` = 'absent' then 1 else 0 end) AS `absent_days`, sum(case when `a`.`status` = 'late' then 1 else 0 end) AS `late_days` FROM ((`employees` `e` left join `attendance` `a` on(`e`.`id` = `a`.`employee_id`)) left join `departments` `d` on(`e`.`department_id` = `d`.`id`)) WHERE `a`.`date` is not null GROUP BY `e`.`id`, month(`a`.`date`), year(`a`.`date`) ;

-- --------------------------------------------------------

--
-- Structure for view `v_pending_leaves`
--
DROP TABLE IF EXISTS `v_pending_leaves`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pending_leaves`  AS SELECT `l`.`id` AS `id`, `e`.`id` AS `employee_id`, `e`.`name` AS `employee_name`, `e`.`job_id` AS `job_id`, `d`.`name` AS `department`, `l`.`leave_type` AS `leave_type`, `l`.`start_date` AS `start_date`, `l`.`end_date` AS `end_date`, `l`.`reason` AS `reason`, `l`.`status` AS `status`, `l`.`applied_on` AS `applied_on`, to_days(`l`.`end_date`) - to_days(`l`.`start_date`) + 1 AS `duration_days` FROM ((`leaves` `l` join `employees` `e` on(`l`.`employee_id` = `e`.`id`)) join `departments` `d` on(`e`.`department_id` = `d`.`id`)) WHERE `l`.`status` = 'pending' ORDER BY `l`.`applied_on` DESC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_employee_date` (`employee_id`,`date`),
  ADD KEY `idx_date` (`date`),
  ADD KEY `idx_employee_date` (`employee_id`,`date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_id` (`job_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_job_id` (`job_id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_department` (`department_id`),
  ADD KEY `idx_role` (`role`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `approved_by` (`approved_by`),
  ADD KEY `idx_employee` (`employee_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_start_date` (`start_date`),
  ADD KEY `idx_end_date` (`end_date`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `generated_by` (`generated_by`),
  ADD KEY `idx_employee` (`employee_id`),
  ADD KEY `idx_month_year` (`month`,`year`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`);

--
-- قيود الجداول `leaves`
--
ALTER TABLE `leaves`
  ADD CONSTRAINT `leaves_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leaves_ibfk_2` FOREIGN KEY (`approved_by`) REFERENCES `employees` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`generated_by`) REFERENCES `employees` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
