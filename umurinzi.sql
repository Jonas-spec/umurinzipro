-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 19, 2025 at 03:16 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `umurinzi`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `answer_text` text NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `id_number` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `site` varchar(255) NOT NULL,
  `preferred_date` date NOT NULL,
  `age` int(11) NOT NULL,
  `consent` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `full_name`, `id_number`, `phone`, `site`, `preferred_date`, `age`, `consent`, `created_at`, `updated_at`) VALUES
(1, 'Innocent', '1233333334555555', '+250787832490', 'Kigali-Remera', '2025-10-14', 12, 1, '2025-08-12 19:47:05', '2025-08-12 19:47:05');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sender` enum('user','bot') NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `user_id`, `sender`, `message`, `created_at`, `updated_at`) VALUES
(48, NULL, 'user', 'Hello!', '2025-08-13 14:05:55', '2025-08-13 14:05:55'),
(49, NULL, 'bot', 'Hello! How can I assist you today?', '2025-08-13 14:05:55', '2025-08-13 14:05:55'),
(50, NULL, 'bot', 'For further information, please call +250788446936 or email info@ivara.rw', '2025-08-13 14:05:55', '2025-08-13 14:05:55'),
(51, NULL, 'user', 'I\'m requesting for the recommendation', '2025-08-13 14:06:20', '2025-08-13 14:06:20'),
(52, NULL, 'bot', 'Thank you for your message. Let me understand your needs carefully...', '2025-08-13 14:06:20', '2025-08-13 14:06:20'),
(53, NULL, 'bot', 'For further information, please call +250788446936 or email info@ivara.rw', '2025-08-13 14:06:20', '2025-08-13 14:06:20'),
(54, NULL, 'user', 'About Job', '2025-08-13 14:06:30', '2025-08-13 14:06:30'),
(55, NULL, 'bot', 'Thank you for your message. Let me understand your needs carefully...', '2025-08-13 14:06:30', '2025-08-13 14:06:30'),
(56, NULL, 'bot', 'For further information, please call +250788446936 or email info@ivara.rw', '2025-08-13 14:06:30', '2025-08-13 14:06:30'),
(57, NULL, 'user', 'Okey', '2025-08-13 14:07:42', '2025-08-13 14:07:42'),
(58, NULL, 'bot', 'Thank you for your message. Let me understand your needs carefully...', '2025-08-13 14:07:42', '2025-08-13 14:07:42'),
(59, NULL, 'bot', 'For further information, please call +250788446936 or email info@ivara.rw', '2025-08-13 14:07:42', '2025-08-13 14:07:42'),
(60, NULL, 'user', 'Great', '2025-08-13 14:07:49', '2025-08-13 14:07:49'),
(61, NULL, 'bot', 'Thank you for your message. Let me understand your needs carefully...', '2025-08-13 14:07:49', '2025-08-13 14:07:49'),
(62, NULL, 'bot', 'For further information, please call +250788446936 or email info@ivara.rw', '2025-08-13 14:07:49', '2025-08-13 14:07:49'),
(63, 22, 'user', 'Hello  Team!', '2025-08-13 21:47:11', '2025-08-13 21:47:11'),
(64, 22, 'bot', 'Hello! How can I assist you today?', '2025-08-13 21:47:11', '2025-08-13 21:47:11'),
(65, 22, 'bot', 'For further information, please call +250788446936 or email info@ivara.rw', '2025-08-13 21:47:11', '2025-08-13 21:47:11'),
(66, 22, 'user', 'I need to buy some products', '2025-08-13 21:47:36', '2025-08-13 21:47:36'),
(67, 22, 'bot', 'Thank you for your message. Let me understand your needs carefully...', '2025-08-13 21:47:36', '2025-08-13 21:47:36'),
(68, 22, 'bot', 'For further information, please call +250788446936 or email info@ivara.rw', '2025-08-13 21:47:36', '2025-08-13 21:47:36'),
(69, 22, 'user', 'Yes, many', '2025-08-13 21:47:54', '2025-08-13 21:47:54'),
(70, 22, 'bot', 'Thank you for your message. Let me understand your needs carefully...', '2025-08-13 21:47:54', '2025-08-13 21:47:54'),
(71, 22, 'bot', 'For further information, please call +250788446936 or email info@ivara.rw', '2025-08-13 21:47:54', '2025-08-13 21:47:54'),
(72, 22, 'user', 'Go ahead!', '2025-08-13 21:48:06', '2025-08-13 21:48:06'),
(73, 22, 'bot', 'Thank you for your message. Let me understand your needs carefully...', '2025-08-13 21:48:06', '2025-08-13 21:48:06'),
(74, 22, 'bot', 'For further information, please call +250788446936 or email info@ivara.rw', '2025-08-13 21:48:06', '2025-08-13 21:48:06'),
(75, 22, 'user', 'Okey', '2025-08-13 21:48:15', '2025-08-13 21:48:15'),
(76, 22, 'bot', 'Thank you for your message. Let me understand your needs carefully...', '2025-08-13 21:48:15', '2025-08-13 21:48:15'),
(77, 22, 'bot', 'For further information, please call +250788446936 or email info@ivara.rw', '2025-08-13 21:48:15', '2025-08-13 21:48:15');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT 'Rwanda',
  `national_id` varchar(255) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `phone`, `email`, `address`, `city`, `country`, `national_id`, `gender`, `date_of_birth`, `notes`, `created_at`, `updated_at`) VALUES
(10, 'Kabera', '+250787832490', 'kabera@gmail.com', 'Kigali', 'Nyamirambo', 'Rwanda', '11111111111111111', 'Male', '2025-08-15', 'Good', '2025-08-03 12:11:01', '2025-08-03 12:11:01'),
(11, 'Girbert', '+25078782323', 'gilbert@gmail.com', 'Kigali', 'Nyamirambo', 'Rwanda', '11111111111111111', 'Male', '2025-07-31', 'Umurinzi Services', '2025-08-03 16:29:12', '2025-08-03 16:29:12'),
(12, 'Umwiza Umwali', '+250787832490', 'umu@gmail.com', 'Kigali Nyamirambo', 'Kigali, Kigali City, Rwanda', 'Rwanda', '122000035336633', 'Female', '2025-08-21', 'Keep it safe', '2025-08-10 16:23:28', '2025-08-10 16:23:28'),
(13, 'Umuhoza Dianne', '787832490', 'umuhoza@gmail.com', 'Kigali-Nyamirambo', 'Kigali', 'Rwanda', '111122233322211111', 'Female', '2022-06-09', 'Phone repair', '2025-08-12 19:30:00', '2025-08-12 19:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `completions`
--

CREATE TABLE `completions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` bigint(20) UNSIGNED NOT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `country_code` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `country_code`, `phone`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Umuhoza Dianne', 'umuhoza@gmail.com', '+250', '787832490', 'Request for Job Recommendation', 'Dear Manager,\r\n\r\nI hope this message finds you well. I am reaching out to kindly request your recommendation for a position I am applying for as an ICT Manager. Your endorsement would greatly strengthen my application, given your knowledge of my skills and professional background.\r\n\r\nThank you in advance for your consideration and support.\r\n\r\nBest regards,\r\nInnocent Ntakirutimana', '2025-08-12 23:25:30', '2025-08-12 23:25:30'),
(2, 'Innocent NTAKIRUTIMANA', 'innocentntakir@gmail.com', '+250', '787832490', 'Request', 'I need Recommendation Letter from IVARA Company!', '2025-08-13 21:27:38', '2025-08-13 21:27:38');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `role_target` varchar(255) DEFAULT NULL,
  `is_mandatory` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `devices`
--

CREATE TABLE `devices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `brand` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `serial_number` varchar(255) NOT NULL,
  `imei_1` varchar(255) DEFAULT NULL,
  `imei_2` varchar(255) DEFAULT NULL,
  `imei_3_or_mac_or_plate` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `os` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','under_repair','lost','disposed') DEFAULT 'active',
  `purchase_date` date DEFAULT NULL,
  `warranty_expiry` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `last_seen_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_technician_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `devices`
--

INSERT INTO `devices` (`id`, `brand`, `model`, `serial_number`, `imei_1`, `imei_2`, `imei_3_or_mac_or_plate`, `type`, `os`, `status`, `purchase_date`, `warranty_expiry`, `location`, `last_seen_at`, `notes`, `client_id`, `assigned_technician_id`, `created_at`, `updated_at`) VALUES
(1, 'Hp', 'Laptop', 'HTc454Vy', '123ExE', '3DFDDD5', '1234G', 'SAMSUNG', 'Android', 'under_repair', '2025-08-15', '2025-08-09', 'Remera', NULL, 'Still New At the market', 10, 2, '2025-08-03 12:12:49', '2025-08-03 12:13:36'),
(2, 'Laptop', 'Apple', '112rtyew', '2343', '11111', '1234', 'Black', 'Android', 'under_repair', '2026-08-13', '2027-09-14', 'Kigali City', NULL, 'Blue', 13, NULL, '2025-08-12 19:31:34', '2025-08-12 19:31:34');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `module` varchar(255) NOT NULL,
  `urgency` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `stock_level` int(11) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_items`
--

CREATE TABLE `inventory_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `stock_level` int(11) NOT NULL,
  `status` enum('In Stock','Low Stock','Critical') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `number` varchar(255) NOT NULL,
  `status` enum('draft','issued','partially_paid','paid','cancelled','refunded') NOT NULL DEFAULT 'draft',
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `amount_due` decimal(12,2) NOT NULL DEFAULT 0.00,
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `client_id`, `number`, `status`, `subtotal`, `discount_total`, `tax_total`, `grand_total`, `amount_due`, `due_date`, `created_at`, `updated_at`) VALUES
(12, 10, 'INV-20250815-0001', 'issued', 11200.00, 0.00, 2016.00, 13216.00, 13216.00, NULL, '2025-08-15 14:00:05', '2025-08-15 14:00:05'),
(13, 11, 'INV-20250815-0002', 'issued', 15900.00, 0.00, 2862.00, 18762.00, 18762.00, NULL, '2025-08-16 02:31:59', '2025-08-16 02:31:59'),
(14, NULL, 'INV-20250818-0003', 'issued', 700.00, 0.00, 126.00, 826.00, 826.00, NULL, '2025-08-19 06:43:58', '2025-08-19 06:43:58'),
(15, 10, 'INV-20250818-0004', 'issued', 700.00, 0.00, 126.00, 826.00, 826.00, NULL, '2025-08-19 06:56:34', '2025-08-19 06:56:34'),
(16, 10, 'INV-20250818-0005', 'issued', 800.00, 0.00, 144.00, 944.00, 944.00, NULL, '2025-08-19 06:56:53', '2025-08-19 06:56:53'),
(17, 11, 'INV-20250818-0006', 'issued', 800.00, 0.00, 144.00, 944.00, 944.00, NULL, '2025-08-19 06:58:22', '2025-08-19 06:58:22');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `qty` decimal(10,2) NOT NULL DEFAULT 1.00,
  `unit_price` decimal(12,2) NOT NULL,
  `line_total` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `product_id`, `description`, `qty`, `unit_price`, `line_total`, `created_at`, `updated_at`) VALUES
(44, 12, 3, 'New Bland', 1.00, 700.00, 700.00, '2025-08-15 14:00:05', '2025-08-15 14:00:05'),
(45, 12, 4, 'Laptop', 1.00, 10000.00, 10000.00, '2025-08-15 14:00:05', '2025-08-15 14:00:05'),
(46, 12, 6, 'Phone', 1.00, 500.00, 500.00, '2025-08-15 14:00:05', '2025-08-15 14:00:05'),
(47, 13, 2, 'iPhone', 4.00, 800.00, 3200.00, '2025-08-16 02:31:59', '2025-08-16 02:31:59'),
(48, 13, 3, 'New Bland', 8.00, 700.00, 5600.00, '2025-08-16 02:31:59', '2025-08-16 02:31:59'),
(49, 13, 7, 'Desktop Computers', 1.00, 600.00, 600.00, '2025-08-16 02:31:59', '2025-08-16 02:31:59'),
(50, 13, 5, 'Electric Iron', 13.00, 500.00, 6500.00, '2025-08-16 02:31:59', '2025-08-16 02:31:59'),
(51, 14, 3, 'New Bland', 1.00, 700.00, 700.00, '2025-08-19 06:43:58', '2025-08-19 06:43:58'),
(52, 15, 3, 'New Bland', 1.00, 700.00, 700.00, '2025-08-19 06:56:34', '2025-08-19 06:56:34'),
(53, 16, 2, 'iPhone', 1.00, 800.00, 800.00, '2025-08-19 06:56:53', '2025-08-19 06:56:53'),
(54, 17, 2, 'iPhone', 1.00, 800.00, 800.00, '2025-08-19 06:58:22', '2025-08-19 06:58:22');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` enum('video','text','quiz','pdf') NOT NULL,
  `content` text DEFAULT NULL,
  `media_url` varchar(255) DEFAULT NULL,
  `order` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mediators`
--

CREATE TABLE `mediators` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `commission_percentage` decimal(5,2) NOT NULL DEFAULT 10.00,
  `total_clients` int(11) NOT NULL DEFAULT 0,
  `total_transactions` decimal(12,2) NOT NULL DEFAULT 0.00,
  `level` enum('junior','mid','senior','super') NOT NULL DEFAULT 'junior',
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `approved_by_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mediator_commissions`
--

CREATE TABLE `mediator_commissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mediator_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `activity_type` varchar(100) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `commission_amount` decimal(12,2) NOT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meetings`
--

CREATE TABLE `meetings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `time` time NOT NULL,
  `link` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'unpublished',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`roles`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `meetings`
--

INSERT INTO `meetings` (`id`, `time`, `link`, `description`, `status`, `created_at`, `updated_at`, `roles`) VALUES
(4, '12:49:00', 'https://meet.google.com/dao-ghvx-cgj', 'Dufite inama uyu munsi, ntihagire ubura! Murakoze', 'published', '2025-08-16 01:49:05', '2025-08-16 02:03:56', '[\"Manager\"]');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_01_101727_create_permission_tables', 2);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `status` enum('Pending','Approved','Delivered','Confirmed') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `product_id`, `quantity`, `payment_method`, `status`, `created_at`, `updated_at`) VALUES
(138, 22, 4, 1, 'cash', 'Pending', '2025-08-14 16:56:34', '2025-08-14 16:56:34');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `method` enum('cash','mtn_momo','airtel_money','card','bank','other') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('pending','success','failed','refunded') NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `invoice_id`, `method`, `amount`, `status`, `paid_at`, `meta`, `created_at`, `updated_at`) VALUES
(1, NULL, 'airtel_money', 5310.00, 'success', '2025-08-15 11:15:15', NULL, '2025-08-15 11:15:15', '2025-08-15 11:15:15'),
(2, NULL, 'mtn_momo', 1770.00, 'success', '2025-08-15 11:17:57', NULL, '2025-08-15 11:17:57', '2025-08-15 11:17:57'),
(3, NULL, 'mtn_momo', 2006.00, 'success', '2025-08-15 11:25:03', NULL, '2025-08-15 11:25:03', '2025-08-15 11:25:03'),
(4, NULL, 'bank', 6372.00, 'success', '2025-08-15 11:25:50', NULL, '2025-08-15 11:25:50', '2025-08-15 11:25:50'),
(5, NULL, 'airtel_money', 5782.00, 'success', '2025-08-15 11:29:28', NULL, '2025-08-15 11:29:28', '2025-08-15 11:29:28'),
(6, NULL, 'bank', 15222.00, 'success', '2025-08-15 11:44:12', NULL, '2025-08-15 11:44:12', '2025-08-15 11:44:12'),
(7, NULL, 'airtel_money', 19470.00, 'success', '2025-08-15 11:51:27', NULL, '2025-08-15 11:51:27', '2025-08-15 11:51:27'),
(8, NULL, 'cash', 15930.00, 'success', '2025-08-15 12:18:48', NULL, '2025-08-15 12:18:48', '2025-08-15 12:18:48'),
(9, NULL, 'cash', 9676.00, 'success', '2025-08-15 12:55:17', NULL, '2025-08-15 12:55:17', '2025-08-15 12:55:17'),
(10, NULL, 'bank', 72216.00, 'success', '2025-08-15 13:03:12', NULL, '2025-08-15 13:03:12', '2025-08-15 13:03:12'),
(11, NULL, 'bank', 11800.00, 'success', '2025-08-15 13:52:12', NULL, '2025-08-15 13:52:12', '2025-08-15 13:52:12'),
(12, 12, 'airtel_money', 13216.00, 'success', '2025-08-15 14:00:05', NULL, '2025-08-15 14:00:05', '2025-08-15 14:00:05'),
(13, 13, 'airtel_money', 18762.00, 'success', '2025-08-16 02:31:59', NULL, '2025-08-16 02:31:59', '2025-08-16 02:31:59'),
(14, 14, 'airtel_money', 826.00, 'success', '2025-08-19 06:43:58', NULL, '2025-08-19 06:43:58', '2025-08-19 06:43:58'),
(15, 15, 'card', 826.00, 'success', '2025-08-19 06:56:34', NULL, '2025-08-19 06:56:34', '2025-08-19 06:56:34'),
(16, 16, 'card', 944.00, 'success', '2025-08-19 06:56:53', NULL, '2025-08-19 06:56:53', '2025-08-19 06:56:53'),
(17, 17, 'card', 944.00, 'success', '2025-08-19 06:58:22', NULL, '2025-08-19 06:58:22', '2025-08-19 06:58:22');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('Draft','Published') NOT NULL DEFAULT 'Draft',
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stock` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `status`, `image`, `created_at`, `updated_at`, `stock`) VALUES
(2, 'iPhone', '“New iPhone 15 with 256GB storage and advanced camera features.”', 800.00, 'Published', 'products/GkDYxz7bautGaqtUhvjaWjWhViD9RMQUAqNYbtYm.png', '2025-08-13 16:35:09', '2025-08-13 16:49:09', 0),
(3, 'New Bland', 'Old red telephone isolated on whiteLargest size:\r\n4752 x 3168 px (15.8', 700.00, 'Published', 'products/R90sjkKwoRGCDhp46iIaSAMbmaXuOD0qoOcifhys.jpg', '2025-08-13 16:54:21', '2025-08-13 16:54:35', 0),
(4, 'Laptop', 'The 3 Best Apple Laptops And MacBooks of 2025: Reviews ...', 10000.00, 'Published', 'products/ASnq2VDFKpniQvAvLenAfMCOrejjf15x16HWbRHR.jpg', '2025-08-13 16:56:58', '2025-08-13 17:00:47', 0),
(5, 'Electric Iron', '\"Compact electric iron for quick and efficient wrinkle removal, with adjustable temperature settings for all fabrics.\"', 500.00, 'Published', 'products/s6Y1lmlfJJ6SSEOfmDhcVFN8XzCCkGxKKXUitEDd.png', '2025-08-13 19:31:47', '2025-08-13 23:15:36', 0),
(6, 'Phone', 'A new bland phone is comming soon! Please Come to our shop!', 500.00, 'Published', 'products/08GcA0q3qGw5SvSsvKw1F5w3Rro48e5A4zKSBNIK.png', '2025-08-13 21:56:26', '2025-08-13 21:57:55', 0),
(7, 'Desktop Computers', 'We have bland new desktop computers , multi-purpose and with high capacity in performance RAM,processor,Screen/Monitor', 600.00, 'Published', 'products/MzyxYHG9Yb2pLpGHTtfw9GgsxnaWbtHAvnmYgxY7.png', '2025-08-13 22:20:02', '2025-08-13 22:20:30', 0);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `register_repairs`
--

CREATE TABLE `register_repairs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_name` varchar(255) NOT NULL,
  `device_model` varchar(255) DEFAULT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `issue_description` varchar(255) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_contact` varchar(255) DEFAULT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `date_received` date DEFAULT NULL,
  `expected_completion_date` date DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `repair_actions` text DEFAULT NULL,
  `repair_status` varchar(255) NOT NULL DEFAULT 'pending',
  `repair_cost` decimal(10,2) DEFAULT NULL,
  `technician` varchar(255) DEFAULT NULL,
  `warranty_status` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `register_repairs`
--

INSERT INTO `register_repairs` (`id`, `device_name`, `device_model`, `serial_number`, `issue_description`, `customer_name`, `customer_contact`, `customer_email`, `date_received`, `expected_completion_date`, `diagnosis`, `repair_actions`, `repair_status`, `repair_cost`, `technician`, `warranty_status`, `notes`, `created_at`, `updated_at`) VALUES
(2, 'Mobile Phone', 'iPhone', 'HT123UTC', 'Clear', 'Innocent NTAKIRUTIMANA', '0787832490', 'innocentntakir@gmail.com', '2025-07-30', '2025-08-02', 'Kept Clean', 'Screen Repair', 'completed', 30000.00, 'James', NULL, NULL, '2025-08-02 19:27:29', '2025-08-02 19:27:29');

-- --------------------------------------------------------

--
-- Table structure for table `repairs`
--

CREATE TABLE `repairs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_type` varchar(255) DEFAULT NULL,
  `device_name` varchar(255) NOT NULL,
  `serial_number` varchar(255) NOT NULL,
  `brand` varchar(255) NOT NULL,
  `model` varchar(255) NOT NULL,
  `operating_system` varchar(255) DEFAULT NULL,
  `device_owner` varchar(255) NOT NULL,
  `contact_number` varchar(255) NOT NULL,
  `received_date` date NOT NULL,
  `warranty_status` enum('Under Warranty','Out of Warranty') NOT NULL,
  `problem_description` text NOT NULL,
  `technician` varchar(255) DEFAULT NULL,
  `estimated_cost` decimal(10,2) DEFAULT NULL,
  `repair_status` enum('Pending','In Progress','Completed') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `repairs`
--

INSERT INTO `repairs` (`id`, `device_type`, `device_name`, `serial_number`, `brand`, `model`, `operating_system`, `device_owner`, `contact_number`, `received_date`, `warranty_status`, `problem_description`, `technician`, `estimated_cost`, `repair_status`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Desktop', 'SAMSUNG', 'HTc454VT', 'lexic', '12Px', 'Android', 'Clementine', '0787832490', '2025-08-15', 'Under Warranty', 'The screen', 'Kalisa Tec', 30000.00, 'Pending', '2025-08-04 00:03:19', '2025-08-04 00:03:19', 'pending'),
(2, 'Television', 'T71', 'q123rTsc', 'SAMSUNG', 'SAMSUNG', 'Android', 'Joseph', '0787843533', '2025-08-03', 'Out of Warranty', 'Screen Problems', 'Claude Kayumba', 50000.00, 'In Progress', '2025-08-04 13:38:51', '2025-08-04 13:38:51', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', '', NULL, NULL),
(2, 'manager', '', NULL, NULL),
(3, 'supervisor', '', NULL, NULL),
(4, 'technician', '', NULL, NULL),
(5, 'mechanic', '', NULL, NULL),
(6, 'craftsperson', '', NULL, NULL),
(7, 'businessperson', '', NULL, NULL),
(8, 'tailor', '', NULL, NULL),
(9, 'mediator', '', NULL, NULL),
(10, 'client', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `units_sold` int(11) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `revenue` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('qog2y5Ta6semTRihX9uqpRDNDbBegZwHlS59O5C6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiamFaRDlNTEFSV2RITzhpOXpIZ3gwSzl0VzFlNnVQREF0ejJKYXFwbyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1755609191);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'language', 'en', '2025-08-16 05:50:47', '2025-08-16 05:50:47'),
(2, 'direction', 'ltr', '2025-08-16 05:50:47', '2025-08-16 05:50:47');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive','cancelled') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `email`, `price`, `created_at`, `updated_at`, `status`) VALUES
(1, 'innocentntakir@gmail.com', 0, '2025-08-13 02:51:58', '2025-08-13 02:51:58', 'active'),
(2, 'inonecdreams@gmail.com', 0, '2025-08-13 21:30:16', '2025-08-13 21:30:16', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `team`
--

CREATE TABLE `team` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `contact` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('published','unpublished') NOT NULL DEFAULT 'unpublished'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `team`
--

INSERT INTO `team` (`id`, `full_name`, `position`, `contact`, `email`, `image`, `facebook`, `twitter`, `linkedin`, `instagram`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Mr. Girbert', 'Founder (CEO)', '+250 788 446 936', 'info@ivara.rw', 'team/HeK6qy0kh0eqWvQB51lHYVuws1Bt7iYbKzY1YAvy.jpg', NULL, NULL, NULL, NULL, '2025-08-13 20:21:06', '2025-08-13 20:32:00', 'published'),
(2, 'Basile NDUWAYEZU', 'Technical & Digital Entrepreneurship Manager', '+250 788 446 936', 'basile@gmail.com', 'team/LUvtOZUzaXvoGJBfxphRmAWR95OPzMEr0mJSS70Z.jpg', NULL, NULL, NULL, NULL, '2025-08-13 20:36:47', '2025-08-14 17:57:15', 'unpublished'),
(3, 'Clarisse IRADUKUNDA', 'Finance & Administration Manager', '+250 788 446 936', 'clarisse@gmail.com', 'team/QZf9kp5v9AjtfW86UOSx4RJGK8EumEWSLxxYEY2f.jpg', NULL, NULL, NULL, NULL, '2025-08-13 20:39:33', '2025-08-14 17:57:14', 'unpublished'),
(4, 'Edmond TURASA', 'Marketing Manager', '+250 788 446 936', 'edmod@gmail.com', 'team/lX8heK5IPuRCFMTE057TxHZGwYon032KUAEimLCN.png', NULL, NULL, NULL, NULL, '2025-08-13 20:40:31', '2025-08-14 17:57:14', 'unpublished'),
(5, 'Florence UWABERA', 'Project Manager', '+250 788 446 936', 'florence@gmail.com', 'team/OKjNewKjKhoBh0azENG4tEHkkJMphDVDQqvNVoht.jpg', NULL, NULL, NULL, NULL, '2025-08-13 20:41:24', '2025-08-14 17:57:13', 'unpublished'),
(6, 'Innocent', 'Manager', '+250 788 446 936', 'umu@gmail.com', 'team/8riY4ZxGln0g1gVdtjkbDm8nS3sTnsStmM8iLEfp.jpg', NULL, NULL, NULL, NULL, '2025-08-13 22:24:00', '2025-08-14 17:57:12', 'unpublished'),
(7, 'Innocent NTAKIRUTIMANA', 'Technician team leader', NULL, 'innocentntakir@gmail.com', NULL, NULL, NULL, NULL, NULL, '2025-08-19 05:05:07', '2025-08-19 05:05:07', 'unpublished');

-- --------------------------------------------------------

--
-- Table structure for table `technicians`
--

CREATE TABLE `technicians` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `expertise` varchar(255) NOT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `certifications` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','on_leave') DEFAULT 'active',
  `location` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `registered_on` date DEFAULT NULL,
  `received_by` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `technicians`
--

INSERT INTO `technicians` (`id`, `name`, `email`, `phone`, `expertise`, `experience_years`, `certifications`, `status`, `location`, `notes`, `registered_on`, `received_by`, `position`, `created_at`, `updated_at`) VALUES
(2, 'Girbert', 'gilbert@gmail.com', '+25078782323', 'Hardware Maintenence', 3, '23', 'inactive', 'Kivugizaa', 'Good', '2025-08-16', 'James', 'IT', '2025-08-03 12:13:36', '2025-08-07 17:56:02'),
(3, 'Innocent NTAKIRUTIMANA', 'innocentntakir@gmail.com', '+250787832490', 'Hardware Maintenence', 3, '23', 'active', 'Kivugiza/Nyamirambo', 'Work all Days', '2025-08-06', 'James', 'IT', '2025-08-03 16:40:04', '2025-08-03 16:40:04'),
(4, 'Umwiza Umwali', 'umu@gmail.com', '+250787832490', 'Hardware Maintenence', 2, 'Maintenance', 'on_leave', 'Remera', 'Keeep it safe', '2025-08-22', 'Kabera', 'Technician team leader', '2025-08-10 16:28:58', '2025-08-10 16:28:58'),
(5, 'Babindigili', 'kabindigili@gmail.com', '787832490', 'Screen Repair', 5, 'Get Certified', 'inactive', 'Kigali City', 'Tue', '2025-09-12', 'Kenny', 'Manager', '2025-08-12 19:33:34', '2025-08-12 19:33:34');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mediator_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `activity_type` varchar(255) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `commission_percentage` decimal(5,2) NOT NULL DEFAULT 10.00,
  `commission_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','paid') NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `updates`
--

CREATE TABLE `updates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `location` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `updates`
--

INSERT INTO `updates` (`id`, `event_name`, `date`, `location`, `image`, `description`, `created_at`, `updated_at`) VALUES
(4, 'New Product', '2025-09-11', 'Remera - Kigali', 'updates_images/n4nlu3uHrui6GasAssK4t1KmGOxMwsZXrsDvfpzW.jpg', 'Ane w bran of the  product we have for you. Please con on the shop!', '2025-08-12 22:56:22', '2025-08-12 22:56:22'),
(5, 'EXPO', '2025-08-07', 'Kibagabaga', 'updates_images/oSC3hPeSzCyNpHUwgPrdnbzoSIoDtZlhslkWlhKT.png', 'Join us at the IVARA Tech & Innovation Expo 2025, a premier gathering of technology enthusiasts, innovators, and industry leaders. This three-day event showcases the latest advancements in IT, digital solutions, startups, and local innovations.', '2025-08-13 21:19:43', '2025-08-13 21:19:43');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `country_code` varchar(10) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'client',
  `password` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `country_code`, `phone`, `email`, `role`, `password`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`, `status`) VALUES
(2, 'Umwiza Umwali joy', 'Umwali', NULL, '078783290', 'umwali@gmail.com', 'admin', '$2y$12$lX6kTLI.bAuPMJ0Al3Vav.2Rcf2KU747djOKoR7YAUpEuFD/JSxSu', NULL, NULL, '2025-08-01 07:05:39', '2025-08-19 09:58:53', 'inactive'),
(3, 'Kabera', 'kabera@gmail.com', 'RW - 250', '0787832490', 'kabera@gmail.com', 'client', '$2y$12$xxPiFE/HlVKuVCwh6l5Nbu//sFLm7sbhqUVbprnCn1w/XrsG6mrPW', NULL, NULL, '2025-08-02 17:55:11', '2025-08-02 17:55:11', 'active'),
(4, 'Umuragwa Hoziane', 'Hoziane', 'KE - 254', '07888867585', 'umuragwa@gmail.com', 'client', '$2y$12$v0cC/CgGOBsKQWfrdz63KedNjDoRNQesR/HQRfRWFnIaHfB4Vqg1K', NULL, NULL, '2025-08-04 02:18:37', '2025-08-04 02:18:37', 'active'),
(5, 'Lucie Jane', 'Jane', 'KE - 254', '+250787832490', 'lucie@gmail.com', 'client', '$2y$12$cOObM/LkUKE512TmhDiKEO.Q53ZjkG4qa0zWJqA2ue6GTxCQhJYnG', NULL, NULL, '2025-08-04 02:23:47', '2025-08-04 02:23:47', 'active'),
(6, 'Mudenge Hero', 'Mudenge', 'US - 1', '+250787832433', 'mud@gmail.com', 'client', '$2y$12$PxDq8PtKsxsmDTDTIn3s7e.enSjyuf5qlhrbIppy9MtLMR/sWJMu2', NULL, NULL, '2025-08-04 02:28:00', '2025-08-04 02:28:00', 'active'),
(14, 'Athanase Mudaheranwa', 'Athanase', 'RW - 250', '07878324901', 'athanase1@gmail.com', 'client', '$2y$12$P/ZKLX8rAE6ur6rIZ9yt4u3TUW.4z1T5tGqpkFa9fpGdE6UFAU4oO', NULL, NULL, '2025-08-04 04:36:51', '2025-08-19 09:48:17', 'inactive'),
(15, 'Kayumba Nyamwasa', 'Nyamwasa', 'RW - 250', '078783249111', 'nyamwasa@gmail.com', 'client', '$2y$12$WHTjCQQ9L12yKjgpFNtIuObGiplJQePdxmzouKGjR6VF5u16Kjwku', NULL, NULL, '2025-08-04 04:45:32', '2025-08-04 04:45:32', 'active'),
(16, 'Kwizera Emille', 'Emille', 'US - 1', '78782323111', 'gilbert@gmail.com', 'client', '$2y$12$MlUMiZ6VZKj7FqHlZEZASek6ppK62dtTjLrXr6.5W3KetXjtA158q', NULL, NULL, '2025-08-04 04:48:21', '2025-08-19 09:15:05', 'active'),
(18, 'Muhunde', 'Muhunde', 'US - 1', '78782323122', 'muh@gmail.com', 'client', '$2y$12$8Q2Hi7X9mTaZUJidTxQde.IAe7Ow/7KZ7Gej5d1kQyC70UYYwtEv6', NULL, NULL, '2025-08-04 04:57:14', '2025-08-04 04:57:14', 'active'),
(19, 'Innocent NTAKIRUTIMANA', 'Innocent', 'RW - 250', '787832490', 'innocentntakirkabera@gmail.com', 'admin', '$2y$12$IvGjyofbbwmVpVFZdBXe8.wP8hHgB2GyWPd4SY1sbuwbvW5kMDKW.', NULL, NULL, '2025-08-04 05:49:20', '2025-08-04 05:49:20', 'active'),
(20, 'Muhire Arriette', 'Arriette', 'US - 1', '7878324977', 'ariete@gmail.com', 'client', '$2y$12$X9JOEQMMiLPGDn3.nB.McOBDlffcsqNNI8TWKa6biwkM5.sE9.SIu', NULL, NULL, '2025-08-04 12:22:17', '2025-08-04 12:22:17', 'active'),
(21, 'Lavie James', 'James', 'RW - 250', '7878324565', 'james@gmail.com', 'admin', '$2y$12$Uxl4z1FRkTD.U8DWPp/BB.4kc6wRfuh6w.5IElEE79P6jS2Rt7Vse', NULL, NULL, '2025-08-04 13:19:44', '2025-08-04 13:19:44', 'active'),
(22, 'Admin', 'Admin', 'RW - 250', '78783244', 'admin@gmail.com', 'admin', '$2y$12$fy4bFAbJZ8pdOsjorLAC2usF.w2TkrXwczkOx37ZLyLnpk02xfXDS', NULL, NULL, '2025-08-07 01:32:08', '2025-08-07 01:32:08', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `user_scores`
--

CREATE TABLE `user_scores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `completion_id` bigint(20) UNSIGNED DEFAULT NULL,
  `score` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activities_user_id_foreign` (`user_id`);

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `completions`
--
ALTER TABLE `completions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `lesson_id` (`lesson_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `devices`
--
ALTER TABLE `devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`),
  ADD KEY `fk_device_client` (`client_id`),
  ADD KEY `fk_device_technician` (`assigned_technician_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_items`
--
ALTER TABLE `inventory_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `number` (`number`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_items_invoice_id_foreign` (`invoice_id`);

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
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `mediators`
--
ALTER TABLE `mediators`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_unique` (`user_id`);

--
-- Indexes for table `mediator_commissions`
--
ALTER TABLE `mediator_commissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mediator_id` (`mediator_id`);

--
-- Indexes for table `meetings`
--
ALTER TABLE `meetings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_product_id_foreign` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_invoice_id_foreign` (`invoice_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_id` (`lesson_id`);

--
-- Indexes for table `register_repairs`
--
ALTER TABLE `register_repairs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `repairs`
--
ALTER TABLE `repairs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `serial_number` (`serial_number`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tasks_user_id_foreign` (`user_id`);

--
-- Indexes for table `team`
--
ALTER TABLE `team`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `technicians`
--
ALTER TABLE `technicians`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_mediator_id_foreign` (`mediator_id`),
  ADD KEY `transactions_client_id_foreign` (`client_id`);

--
-- Indexes for table `updates`
--
ALTER TABLE `updates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_country_code_phone_unique` (`country_code`,`phone`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_scores`
--
ALTER TABLE `user_scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `quiz_id` (`quiz_id`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `completion_id` (`completion_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `completions`
--
ALTER TABLE `completions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `devices`
--
ALTER TABLE `devices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_items`
--
ALTER TABLE `inventory_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mediators`
--
ALTER TABLE `mediators`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mediator_commissions`
--
ALTER TABLE `mediator_commissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meetings`
--
ALTER TABLE `meetings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=139;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `register_repairs`
--
ALTER TABLE `register_repairs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `repairs`
--
ALTER TABLE `repairs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `team`
--
ALTER TABLE `team`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `technicians`
--
ALTER TABLE `technicians`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `updates`
--
ALTER TABLE `updates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `user_scores`
--
ALTER TABLE `user_scores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `completions`
--
ALTER TABLE `completions`
  ADD CONSTRAINT `completions_ibfk_1` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `completions_ibfk_2` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `devices`
--
ALTER TABLE `devices`
  ADD CONSTRAINT `fk_device_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_device_technician` FOREIGN KEY (`assigned_technician_id`) REFERENCES `technicians` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `lessons`
--
ALTER TABLE `lessons`
  ADD CONSTRAINT `lessons_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mediators`
--
ALTER TABLE `mediators`
  ADD CONSTRAINT `fk_mediators_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mediator_commissions`
--
ALTER TABLE `mediator_commissions`
  ADD CONSTRAINT `mediator_commissions_ibfk_1` FOREIGN KEY (`mediator_id`) REFERENCES `mediators` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_mediator_id_foreign` FOREIGN KEY (`mediator_id`) REFERENCES `mediators` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_scores`
--
ALTER TABLE `user_scores`
  ADD CONSTRAINT `user_scores_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_scores_ibfk_2` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_scores_ibfk_3` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `user_scores_ibfk_4` FOREIGN KEY (`completion_id`) REFERENCES `completions` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
