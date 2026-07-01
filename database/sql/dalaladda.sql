-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2026 at 02:15 PM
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
-- Database: `dalaladda-3530383554a4`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$12$7plU6W9e1/F2oDIi3wzUhO3EJaj9T/5rNyIBIx5clv9.t0gnnVrgS', NULL, '2026-05-13 04:29:39', '2026-06-23 06:12:56');

-- --------------------------------------------------------

--
-- Table structure for table `ads`
--

CREATE TABLE `ads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `keyword` varchar(255) DEFAULT NULL,
  `meta_keywords` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_keywords`)),
  `services` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`services`)),
  `attention_to` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attention_to`)),
  `places` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`places`)),
  `locations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`locations`)),
  `credits` int(11) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL,
  `ad_type` varchar(255) NOT NULL DEFAULT 'free',
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_links`)),
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `featured_order` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `phone_verified` tinyint(1) NOT NULL DEFAULT 0,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `whatsapp_verified` tinyint(1) NOT NULL DEFAULT 0,
  `images` longtext DEFAULT NULL,
  `subscription_id` bigint(20) UNSIGNED DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `pck` varchar(255) DEFAULT NULL,
  `telegram` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ads`
--

INSERT INTO `ads` (`id`, `user_id`, `category_id`, `subcategory_id`, `title`, `description`, `keyword`, `meta_keywords`, `services`, `attention_to`, `places`, `locations`, `credits`, `status`, `ad_type`, `social_links`, `is_featured`, `featured_order`, `created_at`, `updated_at`, `phone_number`, `phone_verified`, `whatsapp_number`, `whatsapp_verified`, `images`, `subscription_id`, `slug`, `pck`, `telegram`) VALUES
(216, 14, 12, 108, 'ARE YOU LOOKING NOW SUPER FRIENDSHIP INDEPENDENT MALYALI GIR', '<p>I am Baila<br><br>my juicy ass and sweet boobs needs your attention ..<br>come see me and allow me to make you a happy guy ....<br><br>I enjoy cow-girl position and riding on top, probably<br>sitting on a chair to satisfy your hungry hungry cock.<br><br>I like to do the following services:<br><br>Incalls and Outcalls<br><br>69 kissing<br>pussy licking<br>hard blowjob<br>hand job with oil<br>ass shaking<br>face sitting<br>shower together<br>cuddling together<br>cow-girl riding<br>strip tease<br>lap dancing<br>lip locking<br>smooching<br><br><br><br>And there is a lot I can do for you. You just have to<br>come to me and discuss with me what you want from<br>me. I am an easy going person and you can relax with<br>me at my house and we can chill and enjoy.</p>', 'VVIP', '[\"aweqw\",\"qweqw\",\"eq\",\"q\"]', NULL, NULL, NULL, '[\"Bharuch, Gujarat, India\",\"Anjar, Gujarat, India\"]', 42, 'active', 'free', '[]', 1, 1, '2026-06-26 07:39:02', '2026-06-26 10:52:33', '+916295726764', 0, '+916295726764', 0, '[\"1782459542_9683.webp\"]', 8, 'are-you-looking-now-super-friendship-independent-malyali-gir-hvhynhf0', '358f22', '+916295726764'),
(217, 14, 12, 107, 'edit SUPER FRIENDSHIP INDEPENDENT MALYALI GIR', '<p>ARE YOU LOOKING NOW SUPER FRIENDSedtHIP INDEPENDENT MALYALI GIR</p>', 'Top', '[\"wyd\",\"ejer\",\"erewjrwe\",\"edit\"]', NULL, NULL, NULL, '[\"Sitamarhi, Bihar, India\",\"Madhupur, Jharkhand, India\"]', 5, 'active', 'free', '[]', 0, NULL, '2026-06-27 13:10:35', '2026-06-30 15:29:08', '+916295726764', 0, '+916295726764', 0, '[\"1782565835_6401.png\"]', 6, 'are-you-looking-now-super-friendship-independent-malyali-gir-onjzyc6k', '09c635', NULL),
(218, 14, 12, 108, 'NEW IMAGE  SUPER FRIENDSHIP INDEPENDENT MALYALI GIR', '<p>NEW IMAGE &nbsp;SUPER FRIENDSHIP INDEPENDENT MALYALI GIR</p>', NULL, '[\"QWEQWE\",\"WESFW\",\"REHE\"]', NULL, NULL, NULL, '[\"Baramula, Jammu and Kashmir, India\"]', 0, 'active', 'free', NULL, 0, NULL, '2026-06-30 14:34:57', '2026-06-30 14:34:57', '+916295726764', 0, '+916295726764', 0, '[\"1782830095_2222.jpg\",\"1782830097_7055.jpg\"]', NULL, 'new-image-super-friendship-independent-malyali-gir-pzv0l2rz', '7ebbfe', '+916295726764'),
(219, 14, 12, 108, 'NEW IMAGE  SUPER FRIENDSHIP INDEPENDENT MALYALI GIR', '<p>NEW IMAGE &nbsp;SUPER FRIENDSHIP INDEPENDENT MALYALI GIR</p>', NULL, '[\"QWEQWE\",\"WESFW\",\"REHE\"]', NULL, NULL, NULL, '[\"Baramula, Jammu and Kashmir, India\"]', 0, 'active', 'free', NULL, 0, NULL, '2026-06-30 14:36:08', '2026-06-30 16:03:00', '+916295726764', 0, '+916295726764', 0, '[\"1782830165_1441.jpg\",\"1782830167_5651.jpg\"]', NULL, 'new-image-super-friendship-independent-malyali-gir-j9u2vvss', '666f70', '+916295726764'),
(220, 14, 12, 108, 'NEW IMAGE  SUPER FRIENDSHIP INDEPENDENT MALYALI GIR', '<p>NEW IMAGE &nbsp;SUPER FRIENDSHIP INDEPENDENT MALYALI GIR</p>', NULL, '[\"QWEQWE\",\"WESFW\",\"REHE\"]', NULL, NULL, NULL, '[\"Baramula, Jammu and Kashmir, India\"]', 0, 'active', 'free', NULL, 0, NULL, '2026-06-30 15:25:51', '2026-06-30 15:25:51', '+916295726764', 0, '+916295726764', 0, '[\"1782833151_6393.jpg\"]', NULL, 'new-image-super-friendship-independent-malyali-gir-tqualq0t', 'c98644', '+916295726764'),
(221, 14, 13, 114, 'ARE YOU LOOKING NOW SUPER FRIENDSHIP INDEPENDENT MALYALI GIR', '<p>leheh</p>', NULL, '[\"leheh\"]', NULL, NULL, NULL, '[\"Durg, Chhattisgarh, India\"]', 0, 'active', 'free', '[]', 0, NULL, '2026-07-01 04:23:59', '2026-07-01 07:24:54', '+916295726764', 0, '+916295726764', 0, '[\"1782879839_6709.jpg\"]', NULL, 'are-you-looking-now-super-friendship-independent-malyali-gir-jqt7jqxv', '42cd31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ads_field_values`
--

CREATE TABLE `ads_field_values` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ad_id` bigint(20) UNSIGNED NOT NULL,
  `field_id` bigint(20) UNSIGNED NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ads_field_values`
--

INSERT INTO `ads_field_values` (`id`, `ad_id`, `field_id`, `value`, `created_at`, `updated_at`) VALUES
(2, 221, 33, '\"MAHINDRA\"', '2026-07-01 04:37:44', '2026-07-01 04:37:44'),
(3, 221, 34, '\"2013\"', '2026-07-01 04:37:44', '2026-07-01 04:37:44'),
(4, 221, 35, '\"2nd\"', '2026-07-01 04:37:44', '2026-07-01 04:37:44');

-- --------------------------------------------------------

--
-- Table structure for table `ad_slots`
--

CREATE TABLE `ad_slots` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ad_id` bigint(20) UNSIGNED NOT NULL,
  `slot_date` date NOT NULL,
  `slot_time` varchar(255) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `duration` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `boost` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ad_slots`
--

INSERT INTO `ad_slots` (`id`, `ad_id`, `slot_date`, `slot_time`, `start_time`, `end_time`, `duration`, `boost`, `created_at`, `updated_at`) VALUES
(116, 216, '2026-06-26', '8 PM – 10 PM', '2026-06-26 20:00:00', '2026-06-26 22:00:00', 1, 2, '2026-06-26 10:52:33', '2026-06-26 10:52:33'),
(117, 217, '2026-06-27', '8 PM – 10 PM', '2026-06-27 20:00:00', '2026-06-27 22:00:00', 1, 2, '2026-06-27 13:12:25', '2026-06-27 13:12:25');

-- --------------------------------------------------------

--
-- Table structure for table `analytics`
--

CREATE TABLE `analytics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `ad_id` bigint(20) UNSIGNED DEFAULT NULL,
  `count` int(11) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `viewtype` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `analytics`
--

INSERT INTO `analytics` (`id`, `user_id`, `ad_id`, `count`, `type`, `viewtype`, `created_at`, `updated_at`) VALUES
(6, 3, 13, 3, 'connect', NULL, '2026-05-15 08:29:12', '2026-05-15 11:18:16'),
(7, 3, 14, 2, 'connect', NULL, '2026-05-15 11:23:47', '2026-05-15 11:24:46'),
(8, 3, 14, 1, 'call', NULL, '2026-05-15 11:24:50', '2026-05-15 11:24:50'),
(9, 3, 14, 1, 'whatsapp', NULL, '2026-05-15 11:24:52', '2026-05-15 11:24:52'),
(10, 7, 36, 2, 'connect', NULL, '2026-05-22 03:55:13', '2026-05-22 04:23:27'),
(11, 7, 37, 1, 'connect', NULL, '2026-05-22 04:32:17', '2026-05-22 04:32:17'),
(12, 7, 47, 1, 'connect', NULL, '2026-05-25 07:10:39', '2026-05-25 07:10:39'),
(13, 7, 49, 3, 'connect', NULL, '2026-05-25 13:02:39', '2026-05-25 13:44:59'),
(14, 7, 120, 1, 'connect', NULL, '2026-05-27 11:18:26', '2026-05-27 11:18:26'),
(15, 7, 118, 2, 'connect', NULL, '2026-05-27 18:08:43', '2026-05-28 04:49:33'),
(16, 7, 122, 1, 'connect', NULL, '2026-05-27 18:10:06', '2026-05-27 18:10:06'),
(17, 7, 125, 3, 'connect', NULL, '2026-05-28 05:43:52', '2026-05-28 06:03:10'),
(18, 7, 127, 1, 'connect', NULL, '2026-05-28 06:03:59', '2026-05-28 06:03:59'),
(19, 7, 129, 2, 'connect', NULL, '2026-05-28 06:06:48', '2026-05-29 05:45:18'),
(20, 7, 138, 3, 'connect', NULL, '2026-05-29 06:00:38', '2026-05-29 06:10:16'),
(21, 7, 145, 2, 'connect', NULL, '2026-05-29 06:43:23', '2026-05-29 07:05:30'),
(22, 7, 150, 1, 'connect', NULL, '2026-05-29 06:51:30', '2026-05-29 06:51:30'),
(23, 7, 148, 1, 'call', NULL, '2026-05-29 06:56:54', '2026-05-29 06:56:54'),
(24, 7, 148, 1, 'connect', NULL, '2026-05-29 06:56:54', '2026-05-29 06:56:54'),
(25, 7, 147, 1, 'connect', NULL, '2026-05-29 06:57:01', '2026-05-29 06:57:01'),
(26, 10, 153, 5, 'connect', NULL, '2026-06-04 08:26:28', '2026-06-14 11:31:32'),
(27, 7, 151, 5, 'connect', NULL, '2026-06-04 16:22:53', '2026-06-05 15:31:39'),
(28, 10, 158, 10, 'connect', NULL, '2026-06-04 16:51:08', '2026-06-05 15:19:34'),
(29, 10, 157, 8, 'connect', NULL, '2026-06-04 16:51:49', '2026-06-16 13:06:34'),
(30, 10, 156, 5, 'connect', NULL, '2026-06-04 16:51:56', '2026-06-05 15:14:34'),
(31, 7, 133, 1, 'connect', NULL, '2026-06-05 13:00:07', '2026-06-05 13:00:07'),
(32, 7, 135, 1, 'connect', NULL, '2026-06-05 13:00:38', '2026-06-05 13:00:38'),
(33, 10, 157, 1, 'whatsapp', NULL, '2026-06-05 15:04:38', '2026-06-05 15:04:38'),
(34, 10, 152, 1, 'connect', NULL, '2026-06-05 15:07:24', '2026-06-05 15:07:24'),
(35, 10, 154, 1, 'connect', NULL, '2026-06-05 15:07:28', '2026-06-05 15:07:28'),
(36, 10, 155, 4, 'connect', NULL, '2026-06-05 15:07:33', '2026-06-17 13:02:47'),
(37, 12, 160, 2, 'connect', NULL, '2026-06-13 09:17:40', '2026-06-16 15:47:28'),
(38, 12, 162, 7, 'connect', NULL, '2026-06-13 09:18:11', '2026-06-23 10:43:37'),
(39, 7, 167, 4, 'connect', NULL, '2026-06-13 19:49:58', '2026-06-13 20:03:45'),
(40, 12, 163, 5, 'connect', NULL, '2026-06-13 20:12:22', '2026-06-15 11:50:38'),
(41, 12, 162, 1, 'call', NULL, '2026-06-13 20:41:42', '2026-06-13 20:41:42'),
(42, 12, 162, 5, 'whatsapp', NULL, '2026-06-13 20:41:45', '2026-06-13 20:42:27'),
(43, 7, 185, 1, 'connect', NULL, '2026-06-14 11:42:56', '2026-06-14 11:42:56'),
(44, 7, 189, 1, 'connect', NULL, '2026-06-14 11:52:42', '2026-06-14 11:52:42'),
(45, 10, 153, 1, 'whatsapp', NULL, '2026-06-14 13:58:48', '2026-06-14 13:58:48'),
(46, 10, 197, 5, 'connect', NULL, '2026-06-15 11:51:05', '2026-06-21 01:20:04'),
(47, 7, 201, 2, 'connect', NULL, '2026-06-15 12:11:21', '2026-06-15 12:17:58'),
(48, 7, 200, 3, 'connect', NULL, '2026-06-16 13:18:14', '2026-06-26 05:49:35'),
(49, 7, 198, 1, 'connect', NULL, '2026-06-16 13:18:34', '2026-06-16 13:18:34'),
(50, 7, 199, 1, 'connect', NULL, '2026-06-16 15:47:35', '2026-06-16 15:47:35'),
(51, 7, 202, 5, 'connect', NULL, '2026-06-17 13:03:29', '2026-06-22 15:57:45'),
(52, 14, 203, 4, 'connect', NULL, '2026-06-22 16:03:17', '2026-06-23 03:37:16'),
(53, 14, 205, 1, 'connect', NULL, '2026-06-23 06:20:27', '2026-06-23 06:20:27'),
(54, 14, 204, 1, 'connect', NULL, '2026-06-23 06:41:55', '2026-06-23 06:41:55'),
(55, 14, 206, 3, 'connect', NULL, '2026-06-23 10:38:34', '2026-06-23 10:40:00'),
(56, 14, 213, 1, 'connect', NULL, '2026-06-26 03:27:42', '2026-06-26 03:27:42'),
(57, 14, 216, 9, 'connect', NULL, '2026-06-26 10:06:55', '2026-06-30 14:12:57'),
(58, 14, 217, 1, 'connect', NULL, '2026-06-27 13:14:56', '2026-06-27 13:14:56');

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `icon_color` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `featured_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `icon`, `icon_color`, `description`, `slug`, `status`, `created_at`, `updated_at`, `is_featured`, `featured_order`) VALUES
(3, 'Jobs', 'fa-solid fa-briefcase', '#ec4899', '## Jobs Category\r\n\r\nFinding the right talent or the perfect career move is now easier than ever with **Dalaladda.com**. Our Jobs category serves as a dynamic bridge connecting local businesses, startups, and established enterprises with skilled professionals and fresh talent across various industries.\r\n\r\nWhether you are looking for corporate roles, technical experts, creative minds, or skilled trades and hospitality staff, this platform simplifies the hiring process. Employers can post openings to attract top-tier candidates, while job seekers can explore diverse opportunities to grow their careers. List your vacancies or resume today to unlock the best employment opportunities in the market!', 'jobs', 1, '2026-05-16 02:12:13', '2026-07-01 07:31:46', 1, 1),
(4, 'Community', 'fa-solid fa-users', '#ec4899', 'Connect, share, and grow with the Dalaladda.com Community category! This dedicated space is designed to bring local neighborhoods together by fostering meaningful connections and interactions.\r\n\r\nWhether you want to announce an upcoming neighborhood garage sale, broadcast public notices, report lost and found items, or find local volunteers for a cause, this is your go-to hub. It’s also the perfect place to discover local happenings—from workshops and music gigs to sports clubs and networking meetups. List your events, announcements, or community groups today to stay deeply connected with everything happening right in your local area!', 'community', 1, '2026-05-16 03:29:37', '2026-07-01 07:31:46', 1, 4),
(5, 'Real Estate', 'fa-solid fa-building', '#ec4899', 'Unlock the door to your next property milestone with Dalaladda.com. Our Real Estate category is a comprehensive marketplace designed to simplify buying, selling, renting, and leasing residential or commercial spaces.\r\n\r\nWhether you are looking for your dream home, a modern apartment, commercial office spaces, or profitable land plots, this platform connects property owners, buyers, and agents seamlessly. List your properties with detailed descriptions to attract genuine buyers, or browse through extensive local listings to find the perfect space that fits your budget and lifestyle. Start your property journey today for maximum reach and hassle-free transactions!', 'real-estate', 1, '2026-05-16 03:30:37', '2026-07-01 07:31:46', 1, 3),
(12, 'Personals', 'fa-solid fa-heart', '#ec4899', 'Build meaningful connections and expand your social circle with Dalaladda.com. Our Personals category offers a secure and friendly space for individuals looking to meet new people, find companions, or connect with like-minded individuals in their local area.\r\n\r\nWhether you are looking for long-term relationships, casual friendships, activity partners for sports and hobbies, or looking to network within your community, this platform makes it easy to find genuine connections. Create your personalized listing or browse through local profiles to find people who share your interests, values, and lifestyle. Start engaging today and bring your local community closer!', 'personals', 1, '2026-05-27 12:57:40', '2026-07-01 07:31:46', 1, 5),
(13, 'Vehicles', 'fa-solid fa-car', '#ec4899', 'Welcome to India\'s ultimate vehicle marketplace. Whether you are looking to upgrade to a premium sedan, buy a budget-friendly commuter bike, find heavy commercial trucks for business, or rent a self-drive car, Dalal Adda connects you directly with verified sellers, dealers, and rental experts instantly.', 'vehicles', 1, '2026-06-16 18:52:33', '2026-07-01 07:31:46', 1, 2),
(14, 'Electronics & Computers', 'fa-solid fa-laptop', '#ec4899', 'Upgrade your tech lifestyle without breaking the bank. Whether you are looking for a brand-new flagship smartphone, a certified refurbished gaming laptop, smart home appliances, or reliable local repair technicians, Dalal Adda connects you directly with verified local sellers, top dealers, and tech experts instantly.', 'electronics-computers', 1, '2026-06-16 19:10:35', '2026-07-01 07:31:46', 1, 6),
(15, 'Home & Garden', 'fa-solid fa-home', '#ec4899', 'Transform your house into a dream home. Whether you are looking for modern furniture, vibrant indoor plants, stylish decor, or essential home maintenance services, Dalal Adda connects you directly with local artisans, verified sellers, and interior experts.', 'home-garden', 1, '2026-06-16 19:26:31', '2026-07-01 07:31:46', 1, 7);

-- --------------------------------------------------------

--
-- Table structure for table `category_forms`
--

CREATE TABLE `category_forms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_forms`
--

INSERT INTO `category_forms` (`id`, `subcategory_id`, `created_at`, `updated_at`) VALUES
(6, 114, '2026-07-01 03:54:00', '2026-07-01 03:54:00'),
(7, 115, '2026-07-01 04:42:37', '2026-07-01 04:42:37'),
(8, 91, '2026-07-01 08:25:43', '2026-07-01 08:25:43');

-- --------------------------------------------------------

--
-- Table structure for table `category_form_fields`
--

CREATE TABLE `category_form_fields` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_form_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `type` enum('text','textarea','number','select','multiselect','file','phone','email','date','url','radio','checkbox') NOT NULL,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `placeholder` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_form_fields`
--

INSERT INTO `category_form_fields` (`id`, `category_form_id`, `name`, `label`, `type`, `options`, `is_required`, `sort_order`, `placeholder`, `created_at`, `updated_at`) VALUES
(33, 6, 'brand', 'Brand', 'select', '[\"TATA\",\"MAHINDRA\",\"SUZUKI\"]', 1, 0, 'Select brand', '2026-07-01 04:37:03', '2026-07-01 04:37:03'),
(34, 6, 'year', 'Year', 'number', '[]', 1, 1, 'Enter year', '2026-07-01 04:37:03', '2026-07-01 04:37:03'),
(35, 6, 'owner', 'Owner', 'radio', '[\"1st\",\"2nd\",\"3rd\",\"4th\"]', 1, 2, 'Enter owner', '2026-07-01 04:37:03', '2026-07-01 04:37:03'),
(36, 7, 'brand', 'Brand', 'select', '[\"TATA\",\"SUZUKI\",\"HUNDA\"]', 1, 0, NULL, '2026-07-01 04:42:37', '2026-07-01 04:42:37'),
(37, 7, 'type', 'Type', 'radio', '[\"AC\",\"NON AC\"]', 1, 1, 'Type', '2026-07-01 04:42:37', '2026-07-01 04:42:37'),
(38, 8, 'text_field', 'Text Field', 'text', '[]', 0, 0, NULL, '2026-07-01 08:25:43', '2026-07-01 08:25:43');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `state_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `state_id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(4658, 174, 'Port Blair', 'port-blair-r', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4659, 175, 'Visakhapatnam', 'visakhapatnam-m', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4660, 175, 'Vijayawada', 'vijayawada-a', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4661, 175, 'Guntur', 'guntur-r', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4662, 175, 'Nellore', 'nellore-e', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4663, 175, 'Kurnool', 'kurnool-l', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4664, 175, 'Rajahmundry', 'rajahmundry-y', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4665, 175, 'Kakinada', 'kakinada-a', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4666, 175, 'Tirupati', 'tirupati-i', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4667, 175, 'Anantapur', 'anantapur-r', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4668, 175, 'Kadapa', 'kadapa-a', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4669, 175, 'Vizianagaram', 'vizianagaram-m', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4670, 175, 'Eluru', 'eluru-u', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4671, 175, 'Ongole', 'ongole-e', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4672, 175, 'Nandyal', 'nandyal-l', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4673, 175, 'Machilipatnam', 'machilipatnam-m', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4674, 175, 'Adoni', 'adoni-i', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4675, 175, 'Tenali', 'tenali-i', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4676, 175, 'Chittoor', 'chittoor-r', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4677, 175, 'Hindupur', 'hindupur-r', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4678, 175, 'Proddatur', 'proddatur-r', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4679, 175, 'Bhimavaram', 'bhimavaram-m', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4680, 175, 'Madanapalle', 'madanapalle-e', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4681, 175, 'Guntakal', 'guntakal-l', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4682, 175, 'Dharmavaram', 'dharmavaram-m', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4683, 175, 'Gudivada', 'gudivada-a', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4684, 175, 'Srikakulam', 'srikakulam-m', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4685, 175, 'Narasaraopet', 'narasaraopet-t', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4686, 175, 'Rajampet', 'rajampet-t', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4687, 175, 'Tadpatri', 'tadpatri-i', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4688, 175, 'Tadepalligudem', 'tadepalligudem-m', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4689, 175, 'Chilakaluripet', 'chilakaluripet-t', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4690, 175, 'Yemmiganur', 'yemmiganur-r', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4691, 175, 'Kadiri', 'kadiri-i', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4692, 175, 'Chirala', 'chirala-a', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4693, 175, 'Anakapalle', 'anakapalle-e', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4694, 175, 'Kavali', 'kavali-i', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4695, 175, 'Palacole', 'palacole-e', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4696, 175, 'Sullurpeta', 'sullurpeta-a', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4697, 175, 'Tanuku', 'tanuku-u', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4698, 175, 'Rayachoti', 'rayachoti-i', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4699, 175, 'Srikalahasti', 'srikalahasti-i', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4700, 175, 'Bapatla', 'bapatla-a', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4701, 175, 'Naidupet', 'naidupet-t', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4702, 175, 'Nagari', 'nagari-i', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(4703, 175, 'Gudur', 'gudur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4704, 175, 'Vinukonda', 'vinukonda-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4705, 175, 'Narasapuram', 'narasapuram-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4706, 175, 'Nuzvid', 'nuzvid-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4707, 175, 'Markapur', 'markapur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4708, 175, 'Ponnur', 'ponnur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4709, 175, 'Kandukur', 'kandukur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4710, 175, 'Bobbili', 'bobbili-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4711, 175, 'Rayadurg', 'rayadurg-g', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4712, 175, 'Samalkot', 'samalkot-t', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4713, 175, 'Jaggaiahpet', 'jaggaiahpet-t', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4714, 175, 'Tuni', 'tuni-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4715, 175, 'Amalapuram', 'amalapuram-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4716, 175, 'Bheemunipatnam', 'bheemunipatnam-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4717, 175, 'Venkatagiri', 'venkatagiri-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4718, 175, 'Sattenapalle', 'sattenapalle-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4719, 175, 'Pithapuram', 'pithapuram-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4720, 175, 'Palasa Kasibugga', 'palasa-kasibugga-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4721, 175, 'Parvathipuram', 'parvathipuram-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4722, 175, 'Macherla', 'macherla-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4723, 175, 'Gooty', 'gooty-y', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4724, 175, 'Salur', 'salur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4725, 175, 'Mandapeta', 'mandapeta-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4726, 175, 'Jammalamadugu', 'jammalamadugu-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4727, 175, 'Peddapuram', 'peddapuram-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4728, 175, 'Punganur', 'punganur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4729, 175, 'Nidadavole', 'nidadavole-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4730, 175, 'Repalle', 'repalle-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4731, 175, 'Ramachandrapuram', 'ramachandrapuram-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4732, 175, 'Kovvur', 'kovvur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4733, 175, 'Tiruvuru', 'tiruvuru-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4734, 175, 'Uravakonda', 'uravakonda-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4735, 175, 'Narsipatnam', 'narsipatnam-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4736, 175, 'Yerraguntla', 'yerraguntla-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4737, 175, 'Pedana', 'pedana-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4738, 175, 'Puttur', 'puttur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4739, 175, 'Renigunta', 'renigunta-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4740, 175, 'Rajam', 'rajam-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4741, 175, 'Srisailam Project (Right Flank Colony) Township', 'srisailam-project-right-flank-colony-township-p', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4742, 176, 'Naharlagun', 'naharlagun-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4743, 176, 'Pasighat', 'pasighat-t', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4744, 177, 'Guwahati', 'guwahati-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4745, 177, 'Silchar', 'silchar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4746, 177, 'Dibrugarh', 'dibrugarh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4747, 177, 'Nagaon', 'nagaon-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4748, 177, 'Tinsukia', 'tinsukia-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4749, 177, 'Jorhat', 'jorhat-t', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4750, 177, 'Bongaigaon City', 'bongaigaon-city-y', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4751, 177, 'Dhubri', 'dhubri-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4752, 177, 'Diphu', 'diphu-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4753, 177, 'North Lakhimpur', 'north-lakhimpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4754, 177, 'Tezpur', 'tezpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4755, 177, 'Karimganj', 'karimganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4756, 177, 'Sibsagar', 'sibsagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4757, 177, 'Goalpara', 'goalpara-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4758, 177, 'Barpeta', 'barpeta-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4759, 177, 'Lanka', 'lanka-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4760, 177, 'Lumding', 'lumding-g', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4761, 177, 'Mankachar', 'mankachar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4762, 177, 'Nalbari', 'nalbari-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4763, 177, 'Rangia', 'rangia-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4764, 177, 'Margherita', 'margherita-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4765, 177, 'Mangaldoi', 'mangaldoi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4766, 177, 'Silapathar', 'silapathar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4767, 177, 'Mariani', 'mariani-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4768, 177, 'Marigaon', 'marigaon-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4769, 178, 'Patna', 'patna-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4770, 178, 'Gaya', 'gaya-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4771, 178, 'Bhagalpur', 'bhagalpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4772, 178, 'Muzaffarpur', 'muzaffarpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4773, 178, 'Darbhanga', 'darbhanga-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4774, 178, 'Arrah', 'arrah-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4775, 178, 'Begusarai', 'begusarai-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4776, 178, 'Chhapra', 'chhapra-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4777, 178, 'Katihar', 'katihar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4778, 178, 'Munger', 'munger-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4779, 178, 'Purnia', 'purnia-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4780, 178, 'Saharsa', 'saharsa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4781, 178, 'Sasaram', 'sasaram-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4782, 178, 'Hajipur', 'hajipur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4783, 178, 'Dehri-on-Sone', 'dehri-on-sone-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4784, 178, 'Bettiah', 'bettiah-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4785, 178, 'Motihari', 'motihari-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4786, 178, 'Bagaha', 'bagaha-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4787, 178, 'Siwan', 'siwan-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4788, 178, 'Kishanganj', 'kishanganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4789, 178, 'Jamalpur', 'jamalpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4790, 178, 'Buxar', 'buxar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4791, 178, 'Jehanabad', 'jehanabad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4792, 178, 'Aurangabad', 'aurangabad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4793, 178, 'Lakhisarai', 'lakhisarai-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4794, 178, 'Nawada', 'nawada-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4795, 178, 'Jamui', 'jamui-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4796, 178, 'Sitamarhi', 'sitamarhi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4797, 178, 'Araria', 'araria-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4798, 178, 'Gopalganj', 'gopalganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4799, 178, 'Madhubani', 'madhubani-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4800, 178, 'Masaurhi', 'masaurhi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4801, 178, 'Samastipur', 'samastipur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4802, 178, 'Mokameh', 'mokameh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4803, 178, 'Supaul', 'supaul-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4804, 178, 'Dumraon', 'dumraon-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4805, 178, 'Arwal', 'arwal-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4806, 178, 'Forbesganj', 'forbesganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4807, 178, 'Narkatiaganj', 'narkatiaganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4808, 178, 'Naugachhia', 'naugachhia-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4809, 178, 'Madhepura', 'madhepura-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4810, 178, 'Sheikhpura', 'sheikhpura-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4811, 178, 'Sultanganj', 'sultanganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4812, 178, 'Raxaul Bazar', 'raxaul-bazar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4813, 178, 'Ramnagar', 'ramnagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4814, 178, 'Mahnar Bazar', 'mahnar-bazar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4815, 178, 'Warisaliganj', 'warisaliganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4816, 178, 'Revelganj', 'revelganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4817, 178, 'Rajgir', 'rajgir-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4818, 178, 'Sonepur', 'sonepur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4819, 178, 'Sherghati', 'sherghati-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4820, 178, 'Sugauli', 'sugauli-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4821, 178, 'Makhdumpur', 'makhdumpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4822, 178, 'Maner', 'maner-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4823, 178, 'Rosera', 'rosera-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4824, 178, 'Nokha', 'nokha-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4825, 178, 'Piro', 'piro-o', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4826, 178, 'Rafiganj', 'rafiganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4827, 178, 'Marhaura', 'marhaura-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4828, 178, 'Mirganj', 'mirganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4829, 178, 'Lalganj', 'lalganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4830, 178, 'Murliganj', 'murliganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4831, 178, 'Motipur', 'motipur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4832, 178, 'Manihari', 'manihari-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4833, 178, 'Sheohar', 'sheohar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4834, 178, 'Maharajganj', 'maharajganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4835, 178, 'Silao', 'silao-o', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4836, 178, 'Barh', 'barh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4837, 178, 'Asarganj', 'asarganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4838, 179, 'Chandigarh', 'chandigarh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4839, 180, 'Raipur', 'raipur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4840, 180, 'Bhilai Nagar', 'bhilai-nagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4841, 180, 'Korba', 'korba-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4842, 180, 'Bilaspur', 'bilaspur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4843, 180, 'Durg', 'durg-g', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4844, 180, 'Rajnandgaon', 'rajnandgaon-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4845, 180, 'Jagdalpur', 'jagdalpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4846, 180, 'Raigarh', 'raigarh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4847, 180, 'Ambikapur', 'ambikapur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4848, 180, 'Mahasamund', 'mahasamund-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4849, 180, 'Dhamtari', 'dhamtari-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4850, 180, 'Chirmiri', 'chirmiri-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4851, 180, 'Bhatapara', 'bhatapara-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4852, 180, 'Dalli-Rajhara', 'dalli-rajhara-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4853, 180, 'Naila Janjgir', 'naila-janjgir-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4854, 180, 'Tilda Newra', 'tilda-newra-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4855, 180, 'Mungeli', 'mungeli-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4856, 180, 'Manendragarh', 'manendragarh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4857, 180, 'Sakti', 'sakti-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4858, 181, 'Silvassa', 'silvassa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4859, 182, 'Delhi', 'delhi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4860, 182, 'New Delhi', 'new-delhi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4861, 183, 'Marmagao', 'marmagao-o', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4862, 183, 'Panaji', 'panaji-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4863, 183, 'Margao', 'margao-o', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4864, 183, 'Mapusa', 'mapusa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4865, 184, 'Ahmedabad', 'ahmedabad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4866, 184, 'Surat', 'surat-t', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4867, 184, 'Vadodara', 'vadodara-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4868, 184, 'Rajkot', 'rajkot-t', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4869, 184, 'Bhavnagar', 'bhavnagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4870, 184, 'Jamnagar', 'jamnagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4871, 184, 'Nadiad', 'nadiad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4872, 184, 'Porbandar', 'porbandar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4873, 184, 'Anand', 'anand-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4874, 184, 'Morvi', 'morvi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4875, 184, 'Mahesana', 'mahesana-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4876, 184, 'Bharuch', 'bharuch-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4877, 184, 'Vapi', 'vapi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4878, 184, 'Navsari', 'navsari-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4879, 184, 'Veraval', 'veraval-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4880, 184, 'Bhuj', 'bhuj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4881, 184, 'Godhra', 'godhra-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4882, 184, 'Palanpur', 'palanpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4883, 184, 'Valsad', 'valsad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4884, 184, 'Patan', 'patan-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4885, 184, 'Deesa', 'deesa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4886, 184, 'Amreli', 'amreli-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4887, 184, 'Anjar', 'anjar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4888, 184, 'Dhoraji', 'dhoraji-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4889, 184, 'Khambhat', 'khambhat-t', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4890, 184, 'Mahuva', 'mahuva-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4891, 184, 'Keshod', 'keshod-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4892, 184, 'Wadhwan', 'wadhwan-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4893, 184, 'Ankleshwar', 'ankleshwar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4894, 184, 'Savarkundla', 'savarkundla-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4895, 184, 'Kadi', 'kadi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4896, 184, 'Visnagar', 'visnagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4897, 184, 'Upleta', 'upleta-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4898, 184, 'Una', 'una-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4899, 184, 'Sidhpur', 'sidhpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4900, 184, 'Unjha', 'unjha-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4901, 184, 'Mangrol', 'mangrol-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4902, 184, 'Viramgam', 'viramgam-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4903, 184, 'Modasa', 'modasa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4904, 184, 'Palitana', 'palitana-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4905, 184, 'Petlad', 'petlad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4906, 184, 'Kapadvanj', 'kapadvanj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4907, 184, 'Sihor', 'sihor-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4908, 184, 'Wankaner', 'wankaner-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4909, 184, 'Limbdi', 'limbdi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4910, 184, 'Mandvi', 'mandvi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4911, 184, 'Thangadh', 'thangadh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4912, 184, 'Vyara', 'vyara-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4913, 184, 'Padra', 'padra-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4914, 184, 'Lunawada', 'lunawada-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4915, 184, 'Rajpipla', 'rajpipla-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4916, 184, 'Umreth', 'umreth-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4917, 184, 'Sanand', 'sanand-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4918, 184, 'Rajula', 'rajula-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4919, 184, 'Radhanpur', 'radhanpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4920, 184, 'Mahemdabad', 'mahemdabad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4921, 184, 'Ranavav', 'ranavav-v', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4922, 184, 'Tharad', 'tharad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4923, 184, 'Mansa', 'mansa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4924, 184, 'Umbergaon', 'umbergaon-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4925, 184, 'Talaja', 'talaja-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4926, 184, 'Vadnagar', 'vadnagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4927, 184, 'Manavadar', 'manavadar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4928, 184, 'Salaya', 'salaya-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4929, 184, 'Vijapur', 'vijapur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4930, 184, 'Pardi', 'pardi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4931, 184, 'Rapar', 'rapar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4932, 184, 'Songadh', 'songadh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4933, 184, 'Lathi', 'lathi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4934, 184, 'Adalaj', 'adalaj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4935, 184, 'Gandhinagar', 'gandhinagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4936, 185, 'Faridabad', 'faridabad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4937, 185, 'Gurgaon', 'gurgaon-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4938, 185, 'Hisar', 'hisar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4939, 185, 'Rohtak', 'rohtak-k', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4940, 185, 'Panipat', 'panipat-t', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4941, 185, 'Karnal', 'karnal-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4942, 185, 'Sonipat', 'sonipat-t', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4943, 185, 'Yamunanagar', 'yamunanagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4944, 185, 'Panchkula', 'panchkula-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4945, 185, 'Bhiwani', 'bhiwani-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4946, 185, 'Bahadurgarh', 'bahadurgarh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4947, 185, 'Jind', 'jind-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4948, 185, 'Sirsa', 'sirsa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4949, 185, 'Thanesar', 'thanesar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4950, 185, 'Kaithal', 'kaithal-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4951, 185, 'Palwal', 'palwal-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4952, 185, 'Rewari', 'rewari-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4953, 185, 'Hansi', 'hansi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4954, 185, 'Narnaul', 'narnaul-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4955, 185, 'Fatehabad', 'fatehabad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4956, 185, 'Gohana', 'gohana-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4957, 185, 'Tohana', 'tohana-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4958, 185, 'Narwana', 'narwana-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4959, 185, 'Mandi Dabwali', 'mandi-dabwali-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4960, 185, 'Charkhi Dadri', 'charkhi-dadri-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4961, 185, 'Shahbad', 'shahbad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4962, 185, 'Pehowa', 'pehowa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4963, 185, 'Samalkha', 'samalkha-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4964, 185, 'Pinjore', 'pinjore-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4965, 185, 'Ladwa', 'ladwa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4966, 185, 'Sohna', 'sohna-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4967, 185, 'Safidon', 'safidon-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4968, 185, 'Taraori', 'taraori-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4969, 185, 'Mahendragarh', 'mahendragarh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4970, 185, 'Ratia', 'ratia-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4971, 185, 'Rania', 'rania-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4972, 185, 'Sarsod', 'sarsod-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4973, 186, 'Shimla', 'shimla-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4974, 186, 'Mandi', 'mandi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4975, 186, 'Solan', 'solan-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4976, 186, 'Nahan', 'nahan-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4977, 186, 'Sundarnagar', 'sundarnagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4978, 186, 'Palampur', 'palampur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4979, 186, 'Kullu', 'kullu-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4980, 186, 'Manali', 'manali-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4981, 187, 'Srinagar', 'srinagar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4982, 187, 'Jammu', 'jammu-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4983, 187, 'Baramula', 'baramula-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4984, 187, 'Anantnag', 'anantnag-g', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4985, 187, 'Sopore', 'sopore-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4986, 187, 'Rajauri', 'rajauri-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4987, 187, 'Punch', 'punch-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4988, 187, 'Udhampur', 'udhampur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4989, 188, 'Dhanbad', 'dhanbad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4990, 188, 'Ranchi', 'ranchi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4991, 188, 'Jamshedpur', 'jamshedpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4992, 188, 'Bokaro Steel City', 'bokaro-steel-city-y', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4993, 188, 'Deoghar', 'deoghar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4994, 188, 'Phusro', 'phusro-o', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4995, 188, 'Adityapur', 'adityapur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4996, 188, 'Hazaribag', 'hazaribag-g', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4997, 188, 'Giridih', 'giridih-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4998, 188, 'Ramgarh', 'ramgarh-h', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(4999, 188, 'Jhumri Tilaiya', 'jhumri-tilaiya-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5000, 188, 'Saunda', 'saunda-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5001, 188, 'Sahibganj', 'sahibganj-j', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5002, 188, 'Medininagar (Daltonganj)', 'medininagar-daltonganj-)', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5003, 188, 'Chaibasa', 'chaibasa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5004, 188, 'Chatra', 'chatra-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5005, 188, 'Gumia', 'gumia-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5006, 188, 'Dumka', 'dumka-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5007, 188, 'Madhupur', 'madhupur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5008, 188, 'Chirkunda', 'chirkunda-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5009, 188, 'Pakaur', 'pakaur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5010, 188, 'Simdega', 'simdega-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5011, 188, 'Musabani', 'musabani-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5012, 188, 'Mihijam', 'mihijam-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5013, 188, 'Patratu', 'patratu-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5014, 188, 'Lohardaga', 'lohardaga-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5015, 188, 'Tenu dam-cum-Kathhara', 'tenu-dam-cum-kathhara-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5016, 189, 'Bengaluru', 'bengaluru-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5017, 189, 'Hubli-Dharwad', 'hubli-dharwad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5018, 189, 'Belagavi', 'belagavi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5019, 189, 'Mangaluru', 'mangaluru-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5020, 189, 'Davanagere', 'davanagere-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5021, 189, 'Ballari', 'ballari-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5022, 189, 'Mysore', 'mysore-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5023, 189, 'Tumkur', 'tumkur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5024, 189, 'Shivamogga', 'shivamogga-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5025, 189, 'Raayachuru', 'raayachuru-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5026, 189, 'Robertson Pet', 'robertson-pet-t', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5027, 189, 'Kolar', 'kolar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5028, 189, 'Mandya', 'mandya-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5029, 189, 'Udupi', 'udupi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5030, 189, 'Chikkamagaluru', 'chikkamagaluru-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5031, 189, 'Karwar', 'karwar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5032, 189, 'Ranebennuru', 'ranebennuru-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5033, 189, 'Ranibennur', 'ranibennur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5034, 189, 'Ramanagaram', 'ramanagaram-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5035, 189, 'Gokak', 'gokak-k', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5036, 189, 'Yadgir', 'yadgir-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5037, 189, 'Rabkavi Banhatti', 'rabkavi-banhatti-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5038, 189, 'Shahabad', 'shahabad-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5039, 189, 'Sirsi', 'sirsi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5040, 189, 'Sindhnur', 'sindhnur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5041, 189, 'Tiptur', 'tiptur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5042, 189, 'Arsikere', 'arsikere-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5043, 189, 'Nanjangud', 'nanjangud-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5044, 189, 'Sagara', 'sagara-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5045, 189, 'Sira', 'sira-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5046, 189, 'Puttur', 'puttur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5047, 189, 'Athni', 'athni-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5048, 189, 'Mulbagal', 'mulbagal-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5049, 189, 'Surapura', 'surapura-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5050, 189, 'Siruguppa', 'siruguppa-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5051, 189, 'Mudhol', 'mudhol-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5052, 189, 'Sidlaghatta', 'sidlaghatta-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5053, 189, 'Shahpur', 'shahpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5054, 189, 'Saundatti-Yellamma', 'saundatti-yellamma-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5055, 189, 'Wadi', 'wadi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5056, 189, 'Manvi', 'manvi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5057, 189, 'Nelamangala', 'nelamangala-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5058, 189, 'Lakshmeshwar', 'lakshmeshwar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5059, 189, 'Ramdurg', 'ramdurg-g', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5060, 189, 'Nargund', 'nargund-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5061, 189, 'Tarikere', 'tarikere-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5062, 189, 'Malavalli', 'malavalli-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5063, 189, 'Savanur', 'savanur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5064, 189, 'Lingsugur', 'lingsugur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5065, 189, 'Vijayapura', 'vijayapura-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5066, 189, 'Sankeshwara', 'sankeshwara-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5067, 189, 'Madikeri', 'madikeri-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5068, 189, 'Talikota', 'talikota-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5069, 189, 'Sedam', 'sedam-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5070, 189, 'Shikaripur', 'shikaripur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5071, 189, 'Mahalingapura', 'mahalingapura-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5072, 189, 'Mudalagi', 'mudalagi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5073, 189, 'Muddebihal', 'muddebihal-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5074, 189, 'Pavagada', 'pavagada-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5075, 189, 'Malur', 'malur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5076, 189, 'Sindhagi', 'sindhagi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5077, 189, 'Sanduru', 'sanduru-u', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5078, 189, 'Afzalpur', 'afzalpur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5079, 189, 'Maddur', 'maddur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5080, 189, 'Madhugiri', 'madhugiri-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5081, 189, 'Tekkalakote', 'tekkalakote-e', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5082, 189, 'Terdal', 'terdal-l', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5083, 189, 'Mudabidri', 'mudabidri-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5084, 189, 'Magadi', 'magadi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5085, 189, 'Navalgund', 'navalgund-d', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5086, 189, 'Shiggaon', 'shiggaon-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5087, 189, 'Shrirangapattana', 'shrirangapattana-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5088, 189, 'Sindagi', 'sindagi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5089, 189, 'Sakaleshapura', 'sakaleshapura-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5090, 189, 'Srinivaspur', 'srinivaspur-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5091, 189, 'Ron', 'ron-n', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5092, 189, 'Mundargi', 'mundargi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5093, 189, 'Sadalagi', 'sadalagi-i', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5094, 189, 'Piriyapatna', 'piriyapatna-a', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5095, 189, 'Adyar', 'adyar-r', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5096, 190, 'Thiruvananthapuram', 'thiruvananthapuram-m', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(5097, 190, 'Kochi', 'kochi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5098, 190, 'Kozhikode', 'kozhikode-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5099, 190, 'Kollam', 'kollam-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5100, 190, 'Thrissur', 'thrissur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5101, 190, 'Palakkad', 'palakkad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5102, 190, 'Alappuzha', 'alappuzha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5103, 190, 'Malappuram', 'malappuram-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5104, 190, 'Ponnani', 'ponnani-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5105, 190, 'Vatakara', 'vatakara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5106, 190, 'Kanhangad', 'kanhangad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5107, 190, 'Taliparamba', 'taliparamba-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5108, 190, 'Koyilandy', 'koyilandy-y', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5109, 190, 'Neyyattinkara', 'neyyattinkara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5110, 190, 'Kayamkulam', 'kayamkulam-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5111, 190, 'Nedumangad', 'nedumangad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5112, 190, 'Kannur', 'kannur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5113, 190, 'Tirur', 'tirur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5114, 190, 'Kottayam', 'kottayam-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5115, 190, 'Kasaragod', 'kasaragod-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5116, 190, 'Kunnamkulam', 'kunnamkulam-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5117, 190, 'Ottappalam', 'ottappalam-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5118, 190, 'Thiruvalla', 'thiruvalla-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5119, 190, 'Thodupuzha', 'thodupuzha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5120, 190, 'Chalakudy', 'chalakudy-y', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5121, 190, 'Changanassery', 'changanassery-y', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5122, 190, 'Punalur', 'punalur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5123, 190, 'Nilambur', 'nilambur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5124, 190, 'Cherthala', 'cherthala-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5125, 190, 'Perinthalmanna', 'perinthalmanna-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5126, 190, 'Mattannur', 'mattannur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5127, 190, 'Shoranur', 'shoranur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5128, 190, 'Varkala', 'varkala-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5129, 190, 'Paravoor', 'paravoor-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5130, 190, 'Pathanamthitta', 'pathanamthitta-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5131, 190, 'Peringathur', 'peringathur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5132, 190, 'Attingal', 'attingal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5133, 190, 'Kodungallur', 'kodungallur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5134, 190, 'Pappinisseri', 'pappinisseri-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5135, 190, 'Chittur-Thathamangalam', 'chittur-thathamangalam-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5136, 190, 'Muvattupuzha', 'muvattupuzha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5137, 190, 'Adoor', 'adoor-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5138, 190, 'Mavelikkara', 'mavelikkara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5139, 190, 'Mavoor', 'mavoor-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5140, 190, 'Perumbavoor', 'perumbavoor-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5141, 190, 'Vaikom', 'vaikom-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5142, 190, 'Palai', 'palai-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5143, 190, 'Panniyannur', 'panniyannur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5144, 190, 'Guruvayoor', 'guruvayoor-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5145, 190, 'Puthuppally', 'puthuppally-y', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5146, 190, 'Panamattom', 'panamattom-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5147, 191, 'Indore', 'indore-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5148, 191, 'Bhopal', 'bhopal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5149, 191, 'Jabalpur', 'jabalpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5150, 191, 'Gwalior', 'gwalior-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5151, 191, 'Ujjain', 'ujjain-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5152, 191, 'Sagar', 'sagar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5153, 191, 'Ratlam', 'ratlam-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5154, 191, 'Satna', 'satna-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5155, 191, 'Murwara (Katni)', 'murwara-katni-)', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5156, 191, 'Morena', 'morena-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5157, 191, 'Singrauli', 'singrauli-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5158, 191, 'Rewa', 'rewa-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5159, 191, 'Vidisha', 'vidisha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5160, 191, 'Ganjbasoda', 'ganjbasoda-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5161, 191, 'Shivpuri', 'shivpuri-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5162, 191, 'Mandsaur', 'mandsaur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5163, 191, 'Neemuch', 'neemuch-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5164, 191, 'Nagda', 'nagda-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5165, 191, 'Itarsi', 'itarsi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5166, 191, 'Sarni', 'sarni-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5167, 191, 'Sehore', 'sehore-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5168, 191, 'Mhow Cantonment', 'mhow-cantonment-t', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5169, 191, 'Seoni', 'seoni-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5170, 191, 'Balaghat', 'balaghat-t', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5171, 191, 'Ashok Nagar', 'ashok-nagar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5172, 191, 'Tikamgarh', 'tikamgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5173, 191, 'Shahdol', 'shahdol-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5174, 191, 'Pithampur', 'pithampur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5175, 191, 'Alirajpur', 'alirajpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5176, 191, 'Mandla', 'mandla-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5177, 191, 'Sheopur', 'sheopur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5178, 191, 'Shajapur', 'shajapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5179, 191, 'Panna', 'panna-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5180, 191, 'Raghogarh-Vijaypur', 'raghogarh-vijaypur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5181, 191, 'Sendhwa', 'sendhwa-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5182, 191, 'Sidhi', 'sidhi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5183, 191, 'Pipariya', 'pipariya-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5184, 191, 'Shujalpur', 'shujalpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5185, 191, 'Sironj', 'sironj-j', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5186, 191, 'Pandhurna', 'pandhurna-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5187, 191, 'Nowgong', 'nowgong-g', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5188, 191, 'Mandideep', 'mandideep-p', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5189, 191, 'Sihora', 'sihora-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5190, 191, 'Raisen', 'raisen-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5191, 191, 'Lahar', 'lahar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5192, 191, 'Maihar', 'maihar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5193, 191, 'Sanawad', 'sanawad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5194, 191, 'Sabalgarh', 'sabalgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5195, 191, 'Umaria', 'umaria-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5196, 191, 'Porsa', 'porsa-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5197, 191, 'Narsinghgarh', 'narsinghgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5198, 191, 'Malaj Khand', 'malaj-khand-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5199, 191, 'Sarangpur', 'sarangpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5200, 191, 'Mundi', 'mundi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5201, 191, 'Nepanagar', 'nepanagar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5202, 191, 'Mahidpur', 'mahidpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5203, 191, 'Seoni-Malwa', 'seoni-malwa-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5204, 191, 'Rehli', 'rehli-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5205, 191, 'Manawar', 'manawar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5206, 191, 'Rahatgarh', 'rahatgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5207, 191, 'Panagar', 'panagar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5208, 191, 'Wara Seoni', 'wara-seoni-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5209, 191, 'Tarana', 'tarana-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5210, 191, 'Sausar', 'sausar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5211, 191, 'Rajgarh', 'rajgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5212, 191, 'Niwari', 'niwari-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5213, 191, 'Mauganj', 'mauganj-j', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5214, 191, 'Manasa', 'manasa-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5215, 191, 'Nainpur', 'nainpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5216, 191, 'Prithvipur', 'prithvipur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5217, 191, 'Sohagpur', 'sohagpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5218, 191, 'Shamgarh', 'shamgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5219, 191, 'Maharajpur', 'maharajpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5220, 191, 'Multai', 'multai-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5221, 191, 'Pachore', 'pachore-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5222, 191, 'Rau', 'rau-u', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5223, 191, 'Vijaypur', 'vijaypur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5224, 192, 'Mumbai', 'mumbai-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5225, 192, 'Pune', 'pune-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5226, 192, 'Nagpur', 'nagpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5227, 192, 'Thane', 'thane-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5228, 192, 'Nashik', 'nashik-k', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5229, 192, 'Kalyan-Dombivali', 'kalyan-dombivali-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5230, 192, 'Vasai-Virar', 'vasai-virar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5231, 192, 'Solapur', 'solapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5232, 192, 'Mira-Bhayandar', 'mira-bhayandar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5233, 192, 'Bhiwandi', 'bhiwandi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5234, 192, 'Amravati', 'amravati-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5235, 192, 'Nanded-Waghala', 'nanded-waghala-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5236, 192, 'Sangli', 'sangli-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5237, 192, 'Malegaon', 'malegaon-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5238, 192, 'Akola', 'akola-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5239, 192, 'Latur', 'latur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5240, 192, 'Dhule', 'dhule-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5241, 192, 'Ahmednagar', 'ahmednagar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5242, 192, 'Ichalkaranji', 'ichalkaranji-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5243, 192, 'Parbhani', 'parbhani-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5244, 192, 'Panvel', 'panvel-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5245, 192, 'Yavatmal', 'yavatmal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5246, 192, 'Achalpur', 'achalpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5247, 192, 'Osmanabad', 'osmanabad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5248, 192, 'Nandurbar', 'nandurbar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5249, 192, 'Satara', 'satara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5250, 192, 'Wardha', 'wardha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5251, 192, 'Udgir', 'udgir-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5252, 192, 'Aurangabad', 'aurangabad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5253, 192, 'Amalner', 'amalner-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5254, 192, 'Akot', 'akot-t', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5255, 192, 'Pandharpur', 'pandharpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5256, 192, 'Shrirampur', 'shrirampur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42');
INSERT INTO `cities` (`id`, `state_id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(5257, 192, 'Parli', 'parli-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5258, 192, 'Washim', 'washim-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5259, 192, 'Ambejogai', 'ambejogai-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5260, 192, 'Manmad', 'manmad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5261, 192, 'Ratnagiri', 'ratnagiri-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5262, 192, 'Uran Islampur', 'uran-islampur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5263, 192, 'Pusad', 'pusad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5264, 192, 'Sangamner', 'sangamner-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5265, 192, 'Shirpur-Warwade', 'shirpur-warwade-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5266, 192, 'Malkapur', 'malkapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5267, 192, 'Wani', 'wani-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5268, 192, 'Lonavla', 'lonavla-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5269, 192, 'Talegaon Dabhade', 'talegaon-dabhade-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5270, 192, 'Anjangaon', 'anjangaon-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5271, 192, 'Umred', 'umred-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5272, 192, 'Palghar', 'palghar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5273, 192, 'Shegaon', 'shegaon-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5274, 192, 'Ozar', 'ozar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5275, 192, 'Phaltan', 'phaltan-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5276, 192, 'Yevla', 'yevla-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5277, 192, 'Shahade', 'shahade-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5278, 192, 'Vita', 'vita-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5279, 192, 'Umarkhed', 'umarkhed-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5280, 192, 'Warora', 'warora-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5281, 192, 'Pachora', 'pachora-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5282, 192, 'Tumsar', 'tumsar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5283, 192, 'Manjlegaon', 'manjlegaon-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5284, 192, 'Sillod', 'sillod-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5285, 192, 'Arvi', 'arvi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5286, 192, 'Nandura', 'nandura-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5287, 192, 'Vaijapur', 'vaijapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5288, 192, 'Sailu', 'sailu-u', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5289, 192, 'Murtijapur', 'murtijapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5290, 192, 'Tasgaon', 'tasgaon-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5291, 192, 'Mehkar', 'mehkar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5292, 192, 'Yawal', 'yawal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5293, 192, 'Pulgaon', 'pulgaon-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5294, 192, 'Nilanga', 'nilanga-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5295, 192, 'Wai', 'wai-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5296, 192, 'Umarga', 'umarga-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5297, 192, 'Paithan', 'paithan-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5298, 192, 'Rahuri', 'rahuri-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5299, 192, 'Nawapur', 'nawapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5300, 192, 'Tuljapur', 'tuljapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5301, 192, 'Morshi', 'morshi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5302, 192, 'Purna', 'purna-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5303, 192, 'Satana', 'satana-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5304, 192, 'Pathri', 'pathri-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5305, 192, 'Sinnar', 'sinnar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5306, 192, 'Uran', 'uran-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5307, 192, 'Pen', 'pen-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5308, 192, 'Karjat', 'karjat-t', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5309, 192, 'Manwath', 'manwath-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5310, 192, 'Partur', 'partur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5311, 192, 'Sangole', 'sangole-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5312, 192, 'Mangrulpir', 'mangrulpir-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5313, 192, 'Risod', 'risod-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5314, 192, 'Shirur', 'shirur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5315, 192, 'Savner', 'savner-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5316, 192, 'Sasvad', 'sasvad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5317, 192, 'Pandharkaoda', 'pandharkaoda-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5318, 192, 'Talode', 'talode-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5319, 192, 'Shrigonda', 'shrigonda-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5320, 192, 'Shirdi', 'shirdi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5321, 192, 'Raver', 'raver-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5322, 192, 'Mukhed', 'mukhed-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5323, 192, 'Rajura', 'rajura-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5324, 192, 'Tirora', 'tirora-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5325, 192, 'Mahad', 'mahad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5326, 192, 'Lonar', 'lonar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5327, 192, 'Sawantwadi', 'sawantwadi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5328, 192, 'Pathardi', 'pathardi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5329, 192, 'Pauni', 'pauni-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5330, 192, 'Ramtek', 'ramtek-k', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5331, 192, 'Mul', 'mul-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5332, 192, 'Mangalvedhe', 'mangalvedhe-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5333, 192, 'Narkhed', 'narkhed-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5334, 192, 'Patur', 'patur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5335, 192, 'Mhaswad', 'mhaswad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5336, 192, 'Loha', 'loha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5337, 192, 'Nandgaon', 'nandgaon-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5338, 192, 'Warud', 'warud-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5339, 193, 'Imphal', 'imphal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5340, 193, 'Thoubal', 'thoubal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5341, 193, 'Lilong', 'lilong-g', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5342, 193, 'Mayang Imphal', 'mayang-imphal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5343, 194, 'Shillong', 'shillong-g', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5344, 194, 'Tura', 'tura-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5345, 194, 'Nongstoin', 'nongstoin-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5346, 195, 'Aizawl', 'aizawl-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5347, 195, 'Lunglei', 'lunglei-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5348, 195, 'Saiha', 'saiha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5349, 196, 'Dimapur', 'dimapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5350, 196, 'Kohima', 'kohima-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5351, 196, 'Zunheboto', 'zunheboto-o', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5352, 196, 'Tuensang', 'tuensang-g', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5353, 196, 'Wokha', 'wokha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5354, 196, 'Mokokchung', 'mokokchung-g', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5355, 197, 'Bhubaneswar', 'bhubaneswar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5356, 197, 'Cuttack', 'cuttack-k', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5357, 197, 'Raurkela', 'raurkela-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5358, 197, 'Brahmapur', 'brahmapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5359, 197, 'Sambalpur', 'sambalpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5360, 197, 'Puri', 'puri-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5361, 197, 'Baleshwar Town', 'baleshwar-town-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5362, 197, 'Baripada Town', 'baripada-town-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5363, 197, 'Bhadrak', 'bhadrak-k', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5364, 197, 'Balangir', 'balangir-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5365, 197, 'Jharsuguda', 'jharsuguda-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5366, 197, 'Bargarh', 'bargarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5367, 197, 'Paradip', 'paradip-p', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5368, 197, 'Bhawanipatna', 'bhawanipatna-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5369, 197, 'Dhenkanal', 'dhenkanal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5370, 197, 'Barbil', 'barbil-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5371, 197, 'Kendujhar', 'kendujhar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5372, 197, 'Sunabeda', 'sunabeda-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5373, 197, 'Rayagada', 'rayagada-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5374, 197, 'Jatani', 'jatani-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5375, 197, 'Byasanagar', 'byasanagar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5376, 197, 'Kendrapara', 'kendrapara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5377, 197, 'Rajagangapur', 'rajagangapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5378, 197, 'Parlakhemundi', 'parlakhemundi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5379, 197, 'Talcher', 'talcher-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5380, 197, 'Sundargarh', 'sundargarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5381, 197, 'Phulabani', 'phulabani-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5382, 197, 'Pattamundai', 'pattamundai-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5383, 197, 'Titlagarh', 'titlagarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5384, 197, 'Nabarangapur', 'nabarangapur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5385, 197, 'Soro', 'soro-o', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5386, 197, 'Malkangiri', 'malkangiri-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5387, 197, 'Rairangpur', 'rairangpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5388, 197, 'Tarbha', 'tarbha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5389, 198, 'Pondicherry', 'pondicherry-y', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5390, 198, 'Karaikal', 'karaikal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5391, 198, 'Yanam', 'yanam-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5392, 198, 'Mahe', 'mahe-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5393, 199, 'Ludhiana', 'ludhiana-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5394, 199, 'Patiala', 'patiala-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5395, 199, 'Amritsar', 'amritsar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5396, 199, 'Jalandhar', 'jalandhar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5397, 199, 'Bathinda', 'bathinda-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5398, 199, 'Pathankot', 'pathankot-t', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5399, 199, 'Hoshiarpur', 'hoshiarpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5400, 199, 'Batala', 'batala-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5401, 199, 'Moga', 'moga-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5402, 199, 'Malerkotla', 'malerkotla-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5403, 199, 'Khanna', 'khanna-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5404, 199, 'Mohali', 'mohali-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5405, 199, 'Barnala', 'barnala-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5406, 199, 'Firozpur', 'firozpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5407, 199, 'Phagwara', 'phagwara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5408, 199, 'Kapurthala', 'kapurthala-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5409, 199, 'Zirakpur', 'zirakpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5410, 199, 'Kot Kapura', 'kot-kapura-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5411, 199, 'Faridkot', 'faridkot-t', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5412, 199, 'Muktsar', 'muktsar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5413, 199, 'Rajpura', 'rajpura-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5414, 199, 'Sangrur', 'sangrur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5415, 199, 'Fazilka', 'fazilka-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5416, 199, 'Gurdaspur', 'gurdaspur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5417, 199, 'Kharar', 'kharar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5418, 199, 'Gobindgarh', 'gobindgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5419, 199, 'Mansa', 'mansa-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5420, 199, 'Malout', 'malout-t', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5421, 199, 'Nabha', 'nabha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5422, 199, 'Tarn Taran', 'tarn-taran-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5423, 199, 'Jagraon', 'jagraon-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5424, 199, 'Sunam', 'sunam-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5425, 199, 'Dhuri', 'dhuri-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5426, 199, 'Firozpur Cantt.', 'firozpur-cantt-.', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5427, 199, 'Sirhind Fatehgarh Sahib', 'sirhind-fatehgarh-sahib-b', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5428, 199, 'Rupnagar', 'rupnagar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5429, 199, 'Jalandhar Cantt.', 'jalandhar-cantt-.', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5430, 199, 'Samana', 'samana-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5431, 199, 'Nawanshahr', 'nawanshahr-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5432, 199, 'Rampura Phul', 'rampura-phul-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5433, 199, 'Nangal', 'nangal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5434, 199, 'Nakodar', 'nakodar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5435, 199, 'Zira', 'zira-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5436, 199, 'Patti', 'patti-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5437, 199, 'Raikot', 'raikot-t', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5438, 199, 'Longowal', 'longowal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5439, 199, 'Urmar Tanda', 'urmar-tanda-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5440, 199, 'Morinda', 'morinda-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5441, 199, 'Phillaur', 'phillaur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5442, 199, 'Pattran', 'pattran-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5443, 199, 'Qadian', 'qadian-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5444, 199, 'Sujanpur', 'sujanpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5445, 199, 'Mukerian', 'mukerian-n', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5446, 199, 'Talwara', 'talwara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5447, 200, 'Jaipur', 'jaipur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5448, 200, 'Jodhpur', 'jodhpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5449, 200, 'Bikaner', 'bikaner-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5450, 200, 'Udaipur', 'udaipur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5451, 200, 'Ajmer', 'ajmer-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5452, 200, 'Bhilwara', 'bhilwara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5453, 200, 'Alwar', 'alwar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5454, 200, 'Bharatpur', 'bharatpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5455, 200, 'Pali', 'pali-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5456, 200, 'Barmer', 'barmer-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5457, 200, 'Sikar', 'sikar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5458, 200, 'Tonk', 'tonk-k', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5459, 200, 'Sadulpur', 'sadulpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5460, 200, 'Sawai Madhopur', 'sawai-madhopur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5461, 200, 'Nagaur', 'nagaur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5462, 200, 'Makrana', 'makrana-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5463, 200, 'Sujangarh', 'sujangarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5464, 200, 'Sardarshahar', 'sardarshahar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5465, 200, 'Ladnu', 'ladnu-u', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5466, 200, 'Ratangarh', 'ratangarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5467, 200, 'Nokha', 'nokha-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5468, 200, 'Nimbahera', 'nimbahera-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5469, 200, 'Suratgarh', 'suratgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5470, 200, 'Rajsamand', 'rajsamand-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5471, 200, 'Lachhmangarh', 'lachhmangarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5472, 200, 'Nasirabad', 'nasirabad-d', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5473, 200, 'Nohar', 'nohar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5474, 200, 'Phalodi', 'phalodi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5475, 200, 'Nathdwara', 'nathdwara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5476, 200, 'Pilani', 'pilani-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5477, 200, 'Merta City', 'merta-city-y', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5478, 200, 'Sojat', 'sojat-t', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5479, 200, 'Neem-Ka-Thana', 'neem-ka-thana-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5480, 200, 'Sirohi', 'sirohi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5481, 200, 'Pratapgarh', 'pratapgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5482, 200, 'Rawatbhata', 'rawatbhata-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5483, 200, 'Sangaria', 'sangaria-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5484, 200, 'Lalsot', 'lalsot-t', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5485, 200, 'Pilibanga', 'pilibanga-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5486, 200, 'Pipar City', 'pipar-city-y', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5487, 200, 'Taranagar', 'taranagar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5488, 200, 'Sumerpur', 'sumerpur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5489, 200, 'Sagwara', 'sagwara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5490, 200, 'Ramganj Mandi', 'ramganj-mandi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5491, 200, 'Lakheri', 'lakheri-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5492, 200, 'Udaipurwati', 'udaipurwati-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5493, 200, 'Losal', 'losal-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5494, 200, 'Sri Madhopur', 'sri-madhopur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5495, 200, 'Rawatsar', 'rawatsar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5496, 200, 'Shahpura', 'shahpura-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5497, 200, 'Raisinghnagar', 'raisinghnagar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5498, 200, 'Malpura', 'malpura-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5499, 200, 'Nadbai', 'nadbai-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5500, 200, 'Sanchore', 'sanchore-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5501, 200, 'Nagar', 'nagar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5502, 200, 'Sheoganj', 'sheoganj-j', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5503, 200, 'Sadri', 'sadri-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5504, 200, 'Todaraisingh', 'todaraisingh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5505, 200, 'Todabhim', 'todabhim-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5506, 200, 'Reengus', 'reengus-s', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5507, 200, 'Rajaldesar', 'rajaldesar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5508, 200, 'Sadulshahar', 'sadulshahar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5509, 200, 'Sambhar', 'sambhar-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5510, 200, 'Prantij', 'prantij-j', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5511, 200, 'Mount Abu', 'mount-abu-u', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5512, 200, 'Mangrol', 'mangrol-l', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5513, 200, 'Phulera', 'phulera-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5514, 200, 'Mandawa', 'mandawa-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5515, 200, 'Pindwara', 'pindwara-a', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5516, 200, 'Mandalgarh', 'mandalgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5517, 200, 'Takhatgarh', 'takhatgarh-h', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5518, 201, 'Gangtok', 'gangtok-k', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5519, 201, 'Namchi', 'namchi-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5520, 202, 'Chennai', 'chennai-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5521, 202, 'Coimbatore', 'coimbatore-e', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5522, 202, 'Madurai', 'madurai-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5523, 202, 'Tiruchirappalli', 'tiruchirappalli-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5524, 202, 'Salem', 'salem-m', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5525, 202, 'Tirunelveli', 'tirunelveli-i', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5526, 202, 'Tiruppur', 'tiruppur-r', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(5527, 202, 'Ranipet', 'ranipet-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5528, 202, 'Nagercoil', 'nagercoil-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5529, 202, 'Thanjavur', 'thanjavur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5530, 202, 'Vellore', 'vellore-e', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5531, 202, 'Kancheepuram', 'kancheepuram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5532, 202, 'Erode', 'erode-e', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5533, 202, 'Tiruvannamalai', 'tiruvannamalai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5534, 202, 'Pollachi', 'pollachi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5535, 202, 'Rajapalayam', 'rajapalayam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5536, 202, 'Sivakasi', 'sivakasi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5537, 202, 'Pudukkottai', 'pudukkottai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5538, 202, 'Nagapattinam', 'nagapattinam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5539, 202, 'Viluppuram', 'viluppuram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5540, 202, 'Tiruchengode', 'tiruchengode-e', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5541, 202, 'Vaniyambadi', 'vaniyambadi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5542, 202, 'Theni Allinagaram', 'theni-allinagaram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5543, 202, 'Udhagamandalam', 'udhagamandalam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5544, 202, 'Aruppukkottai', 'aruppukkottai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5545, 202, 'Paramakudi', 'paramakudi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5546, 202, 'Arakkonam', 'arakkonam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5547, 202, 'Virudhachalam', 'virudhachalam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5548, 202, 'Srivilliputhur', 'srivilliputhur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5549, 202, 'Tindivanam', 'tindivanam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5550, 202, 'Virudhunagar', 'virudhunagar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5551, 202, 'Karur', 'karur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5552, 202, 'Valparai', 'valparai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5553, 202, 'Sankarankovil', 'sankarankovil-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5554, 202, 'Tenkasi', 'tenkasi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5555, 202, 'Palani', 'palani-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5556, 202, 'Pattukkottai', 'pattukkottai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5557, 202, 'Tirupathur', 'tirupathur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5558, 202, 'Ramanathapuram', 'ramanathapuram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5559, 202, 'Udumalaipettai', 'udumalaipettai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5560, 202, 'Gobichettipalayam', 'gobichettipalayam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5561, 202, 'Thiruvarur', 'thiruvarur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5562, 202, 'Thiruvallur', 'thiruvallur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5563, 202, 'Panruti', 'panruti-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5564, 202, 'Namakkal', 'namakkal-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5565, 202, 'Thirumangalam', 'thirumangalam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5566, 202, 'Vikramasingapuram', 'vikramasingapuram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5567, 202, 'Nellikuppam', 'nellikuppam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5568, 202, 'Rasipuram', 'rasipuram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5569, 202, 'Tiruttani', 'tiruttani-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5570, 202, 'Periyakulam', 'periyakulam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5571, 202, 'Pernampattu', 'pernampattu-u', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5572, 202, 'Vellakoil', 'vellakoil-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5573, 202, 'Sivaganga', 'sivaganga-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5574, 202, 'Vadalur', 'vadalur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5575, 202, 'Rameshwaram', 'rameshwaram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5576, 202, 'Perambalur', 'perambalur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5577, 202, 'Usilampatti', 'usilampatti-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5578, 202, 'Vedaranyam', 'vedaranyam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5579, 202, 'Sathyamangalam', 'sathyamangalam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5580, 202, 'Puliyankudi', 'puliyankudi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5581, 202, 'Nanjikottai', 'nanjikottai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5582, 202, 'Thuraiyur', 'thuraiyur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5583, 202, 'Sirkali', 'sirkali-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5584, 202, 'Tiruchendur', 'tiruchendur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5585, 202, 'Periyasemur', 'periyasemur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5586, 202, 'Sattur', 'sattur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5587, 202, 'Vandavasi', 'vandavasi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5588, 202, 'Tharamangalam', 'tharamangalam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5589, 202, 'Tirukkoyilur', 'tirukkoyilur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5590, 202, 'Oddanchatram', 'oddanchatram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5591, 202, 'Palladam', 'palladam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5592, 202, 'Vadakkuvalliyur', 'vadakkuvalliyur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5593, 202, 'Tirukalukundram', 'tirukalukundram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5594, 202, 'Uthamapalayam', 'uthamapalayam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5595, 202, 'Surandai', 'surandai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5596, 202, 'Sankari', 'sankari-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5597, 202, 'Shenkottai', 'shenkottai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5598, 202, 'Vadipatti', 'vadipatti-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5599, 202, 'Sholingur', 'sholingur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5600, 202, 'Manachanallur', 'manachanallur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5601, 202, 'Polur', 'polur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5602, 202, 'Uthiramerur', 'uthiramerur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5603, 202, 'Thiruthuraipoondi', 'thiruthuraipoondi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5604, 202, 'Ponneri', 'ponneri-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5605, 202, 'Lalgudi', 'lalgudi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5606, 202, 'Natham', 'natham-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5607, 202, 'Tharangambadi', 'tharangambadi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5608, 202, 'Tittakudi', 'tittakudi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5609, 202, 'Parangipettai', 'parangipettai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5610, 202, 'Pallikonda', 'pallikonda-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5611, 202, 'Sivagiri', 'sivagiri-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5612, 202, 'Padmanabhapuram', 'padmanabhapuram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5613, 202, 'Thirupuvanam', 'thirupuvanam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5614, 203, 'Hyderabad', 'hyderabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5615, 203, 'Warangal', 'warangal-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5616, 203, 'Nizamabad', 'nizamabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5617, 203, 'Karimnagar', 'karimnagar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5618, 203, 'Ramagundam', 'ramagundam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5619, 203, 'Khammam', 'khammam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5620, 203, 'Mahbubnagar', 'mahbubnagar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5621, 203, 'Mancherial', 'mancherial-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5622, 203, 'Adilabad', 'adilabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5623, 203, 'Suryapet', 'suryapet-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5624, 203, 'Jagtial', 'jagtial-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5625, 203, 'Miryalaguda', 'miryalaguda-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5626, 203, 'Nirmal', 'nirmal-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5627, 203, 'Kamareddy', 'kamareddy-y', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5628, 203, 'Kothagudem', 'kothagudem-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5629, 203, 'Bodhan', 'bodhan-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5630, 203, 'Palwancha', 'palwancha-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5631, 203, 'Mandamarri', 'mandamarri-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5632, 203, 'Koratla', 'koratla-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5633, 203, 'Sircilla', 'sircilla-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5634, 203, 'Tandur', 'tandur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5635, 203, 'Siddipet', 'siddipet-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5636, 203, 'Wanaparthy', 'wanaparthy-y', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5637, 203, 'Kagaznagar', 'kagaznagar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5638, 203, 'Gadwal', 'gadwal-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5639, 203, 'Sangareddy', 'sangareddy-y', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5640, 203, 'Bellampalle', 'bellampalle-e', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5641, 203, 'Bhongir', 'bhongir-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5642, 203, 'Vikarabad', 'vikarabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5643, 203, 'Jangaon', 'jangaon-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5644, 203, 'Bhadrachalam', 'bhadrachalam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5645, 203, 'Bhainsa', 'bhainsa-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5646, 203, 'Farooqnagar', 'farooqnagar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5647, 203, 'Medak', 'medak-k', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5648, 203, 'Narayanpet', 'narayanpet-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5649, 203, 'Sadasivpet', 'sadasivpet-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5650, 203, 'Yellandu', 'yellandu-u', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5651, 203, 'Manuguru', 'manuguru-u', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5652, 203, 'Kyathampalle', 'kyathampalle-e', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5653, 203, 'Nagarkurnool', 'nagarkurnool-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5654, 204, 'Agartala', 'agartala-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5655, 204, 'Udaipur', 'udaipur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5656, 204, 'Dharmanagar', 'dharmanagar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5657, 204, 'Pratapgarh', 'pratapgarh-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5658, 204, 'Kailasahar', 'kailasahar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5659, 204, 'Belonia', 'belonia-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5660, 204, 'Khowai', 'khowai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5661, 205, 'Lucknow', 'lucknow-w', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5662, 205, 'Kanpur', 'kanpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5663, 205, 'Firozabad', 'firozabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5664, 205, 'Agra', 'agra-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5665, 205, 'Meerut', 'meerut-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5666, 205, 'Varanasi', 'varanasi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5667, 205, 'Allahabad', 'allahabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5668, 205, 'Amroha', 'amroha-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5669, 205, 'Moradabad', 'moradabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5670, 205, 'Aligarh', 'aligarh-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5671, 205, 'Saharanpur', 'saharanpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5672, 205, 'Noida', 'noida-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5673, 205, 'Loni', 'loni-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5674, 205, 'Jhansi', 'jhansi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5675, 205, 'Shahjahanpur', 'shahjahanpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5676, 205, 'Rampur', 'rampur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5677, 205, 'Modinagar', 'modinagar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5678, 205, 'Hapur', 'hapur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5679, 205, 'Etawah', 'etawah-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5680, 205, 'Sambhal', 'sambhal-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5681, 205, 'Orai', 'orai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5682, 205, 'Bahraich', 'bahraich-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5683, 205, 'Unnao', 'unnao-o', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5684, 205, 'Rae Bareli', 'rae-bareli-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5685, 205, 'Lakhimpur', 'lakhimpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5686, 205, 'Sitapur', 'sitapur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5687, 205, 'Lalitpur', 'lalitpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5688, 205, 'Pilibhit', 'pilibhit-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5689, 205, 'Chandausi', 'chandausi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5690, 205, 'Hardoi', 'hardoi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5691, 205, 'Azamgarh', 'azamgarh-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5692, 205, 'Khair', 'khair-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5693, 205, 'Sultanpur', 'sultanpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5694, 205, 'Tanda', 'tanda-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5695, 205, 'Nagina', 'nagina-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5696, 205, 'Shamli', 'shamli-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5697, 205, 'Najibabad', 'najibabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5698, 205, 'Shikohabad', 'shikohabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5699, 205, 'Sikandrabad', 'sikandrabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5700, 205, 'Pilkhuwa', 'pilkhuwa-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5701, 205, 'Renukoot', 'renukoot-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5702, 205, 'Vrindavan', 'vrindavan-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5703, 205, 'Ujhani', 'ujhani-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5704, 205, 'Laharpur', 'laharpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5705, 205, 'Tilhar', 'tilhar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5706, 205, 'Sahaswan', 'sahaswan-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5707, 205, 'Rath', 'rath-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5708, 205, 'Sherkot', 'sherkot-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5709, 205, 'Kalpi', 'kalpi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5710, 205, 'Tundla', 'tundla-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5711, 205, 'Sandila', 'sandila-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5712, 205, 'Nanpara', 'nanpara-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5713, 205, 'Sardhana', 'sardhana-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5714, 205, 'Nehtaur', 'nehtaur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5715, 205, 'Seohara', 'seohara-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5716, 205, 'Padrauna', 'padrauna-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5717, 205, 'Mathura', 'mathura-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5718, 205, 'Thakurdwara', 'thakurdwara-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5719, 205, 'Nawabganj', 'nawabganj-j', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5720, 205, 'Siana', 'siana-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5721, 205, 'Noorpur', 'noorpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5722, 205, 'Sikandra Rao', 'sikandra-rao-o', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5723, 205, 'Puranpur', 'puranpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5724, 205, 'Rudauli', 'rudauli-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5725, 205, 'Thana Bhawan', 'thana-bhawan-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5726, 205, 'Palia Kalan', 'palia-kalan-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5727, 205, 'Zaidpur', 'zaidpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5728, 205, 'Nautanwa', 'nautanwa-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5729, 205, 'Zamania', 'zamania-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5730, 205, 'Naugawan Sadat', 'naugawan-sadat-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5731, 205, 'Fatehpur Sikri', 'fatehpur-sikri-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5732, 205, 'Robertsganj', 'robertsganj-j', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5733, 205, 'Utraula', 'utraula-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5734, 205, 'Sadabad', 'sadabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5735, 205, 'Rasra', 'rasra-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5736, 205, 'Lar', 'lar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5737, 205, 'Sirsaganj', 'sirsaganj-j', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5738, 205, 'Pihani', 'pihani-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5739, 205, 'Rudrapur', 'rudrapur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5740, 205, 'Soron', 'soron-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5741, 205, 'Samdhan', 'samdhan-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5742, 205, 'Sahjanwa', 'sahjanwa-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5743, 205, 'Rampur Maniharan', 'rampur-maniharan-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5744, 205, 'Sumerpur', 'sumerpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5745, 205, 'Shahganj', 'shahganj-j', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5746, 205, 'Tulsipur', 'tulsipur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5747, 205, 'Tirwaganj', 'tirwaganj-j', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5748, 205, 'Warhapur', 'warhapur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5749, 205, 'Powayan', 'powayan-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5750, 205, 'Sandi', 'sandi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5751, 205, 'Achhnera', 'achhnera-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5752, 205, 'Naraura', 'naraura-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5753, 205, 'Nakur', 'nakur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5754, 205, 'Sahaspur', 'sahaspur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5755, 205, 'Safipur', 'safipur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5756, 205, 'Reoti', 'reoti-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5757, 205, 'Sikanderpur', 'sikanderpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5758, 205, 'Saidpur', 'saidpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5759, 205, 'Sirsi', 'sirsi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5760, 205, 'Purwa', 'purwa-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5761, 205, 'Parasi', 'parasi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5762, 205, 'Lalganj', 'lalganj-j', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5763, 205, 'Phulpur', 'phulpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5764, 205, 'Shishgarh', 'shishgarh-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5765, 205, 'Sahawar', 'sahawar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5766, 205, 'Samthar', 'samthar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5767, 205, 'Pukhrayan', 'pukhrayan-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5768, 205, 'Obra', 'obra-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5769, 205, 'Niwai', 'niwai-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5770, 205, 'Mirzapur', 'mirzapur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5771, 206, 'Dehradun', 'dehradun-n', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5772, 206, 'Hardwar', 'hardwar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5773, 206, 'Haldwani-cum-Kathgodam', 'haldwani-cum-kathgodam-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5774, 206, 'Srinagar', 'srinagar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5775, 206, 'Kashipur', 'kashipur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5776, 206, 'Roorkee', 'roorkee-e', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5777, 206, 'Rudrapur', 'rudrapur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5778, 206, 'Rishikesh', 'rishikesh-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5779, 206, 'Ramnagar', 'ramnagar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5780, 206, 'Pithoragarh', 'pithoragarh-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5781, 206, 'Manglaur', 'manglaur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5782, 206, 'Nainital', 'nainital-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5783, 206, 'Mussoorie', 'mussoorie-e', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5784, 206, 'Tehri', 'tehri-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5785, 206, 'Pauri', 'pauri-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5786, 206, 'Nagla', 'nagla-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5787, 206, 'Sitarganj', 'sitarganj-j', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5788, 206, 'Bageshwar', 'bageshwar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5789, 207, 'Kolkata', 'kolkata-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5790, 207, 'Siliguri', 'siliguri-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5791, 207, 'Asansol', 'asansol-l', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5792, 207, 'Raghunathganj', 'raghunathganj-j', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5793, 207, 'Kharagpur', 'kharagpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5794, 207, 'Naihati', 'naihati-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5795, 207, 'English Bazar', 'english-bazar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5796, 207, 'Baharampur', 'baharampur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5797, 207, 'Hugli-Chinsurah', 'hugli-chinsurah-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5798, 207, 'Raiganj', 'raiganj-j', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5799, 207, 'Jalpaiguri', 'jalpaiguri-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5800, 207, 'Santipur', 'santipur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5801, 207, 'Balurghat', 'balurghat-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5802, 207, 'Medinipur', 'medinipur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5803, 207, 'Habra', 'habra-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5804, 207, 'Ranaghat', 'ranaghat-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5805, 207, 'Bankura', 'bankura-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5806, 207, 'Nabadwip', 'nabadwip-p', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5807, 207, 'Darjiling', 'darjiling-g', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5808, 207, 'Purulia', 'purulia-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5809, 207, 'Arambagh', 'arambagh-h', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5810, 207, 'Tamluk', 'tamluk-k', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5811, 207, 'Suri', 'suri-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5812, 207, 'Jhargram', 'jhargram-m', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5813, 207, 'Gangarampur', 'gangarampur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5814, 207, 'Rampurhat', 'rampurhat-t', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5815, 207, 'Kalimpong', 'kalimpong-g', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5816, 207, 'Sainthia', 'sainthia-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5817, 207, 'Taki', 'taki-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5818, 207, 'Murshidabad', 'murshidabad-d', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5819, 207, 'Memari', 'memari-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5820, 207, 'Tarakeswar', 'tarakeswar-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5821, 207, 'Sonamukhi', 'sonamukhi-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5822, 207, 'Mainaguri', 'mainaguri-i', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5823, 207, 'Malda', 'malda-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5824, 207, 'Panchla', 'panchla-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5825, 207, 'Raghunathpur', 'raghunathpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5826, 207, 'Mathabhanga', 'mathabhanga-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5827, 207, 'Monoharpur', 'monoharpur-r', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5828, 207, 'Srirampore', 'srirampore-e', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(5829, 207, 'Adra', 'adra-a', '2026-06-26 09:19:43', '2026-06-26 09:19:43');

-- --------------------------------------------------------

--
-- Table structure for table `cms_pages`
--

CREATE TABLE `cms_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `schema_markup` text DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `footer_section_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('Published','Draft') NOT NULL DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cms_pages`
--

INSERT INTO `cms_pages` (`id`, `title`, `slug`, `content`, `meta_title`, `meta_description`, `schema_markup`, `gallery`, `footer_section_id`, `status`, `created_at`, `updated_at`) VALUES
(2, 'About us', 'about-us', '<h3>Attention Business Owners! <a href=\"https://dalaladda.com/\"><strong>Dalaladda.com</strong></a> is going LIVE now!&nbsp;</h3><p><strong>Dalal Adda</strong> is a rapidly growing classified marketplace that is firmly on track to become India\'s number 1 platform for classified listings. &nbsp;</p><p>Apne business ki kamai aur pehchan dono ko badhayein! Agar aap chahte hain ki aapka business top par rank kare, toh sahi waqt yahi hai.</p><p><img src=\"https://static.xx.fbcdn.net/images/emoji.php/v9/tf4/1/16/2728.png\" alt=\"✨\"><strong> Abhi apni Business Listing bilkul FREE karein! <img src=\"https://static.xx.fbcdn.net/images/emoji.php/v9/tf4/1/16/2728.png\" alt=\"✨\"></strong></p><p>Grahak aapko dhoodhein, isse pehle ki aapka competitor wahan pahunch jaye, Dalaladda par apni jagah secure karein.</p><p><img src=\"https://static.xx.fbcdn.net/images/emoji.php/v9/tb3/1/16/1f517.png\" alt=\"🔗\"> Click karein aur aaj hi list karein: <a href=\"https://dalaladda.com/\"><strong>https://dalaladda.com/</strong></a></p><p><strong>#DalaladdaLive</strong> <strong>#SupportLocal</strong> <strong>#BusinessLeads</strong> <strong>#OnlinePresence&nbsp;</strong></p><p>Dalal Adda is a rapidly growing Indian online classified marketplace developed by the Lucknow-based <a href=\"https://armersgroup.com/\"><strong>Armers Group Enterprises</strong></a>, designed for local businesses and individuals to connect directly with buyers. The platform facilitates free ad posting across diverse categories, including real estate and automobiles, with a focus on direct, transparent, and user-friendly communication.</p><p>&nbsp;</p>', 'Dalal Adda is a rapidly growing classified marketplace', 'Dalal Adda is a rapidly growing Indian online classified marketplace developed by the Lucknow-based Armers Group Enterprises, designed for local businesses and individuals to connect directly with buyers.', '<script type=\"application/ld+json\">\r\n{\r\n  \"@context\": \"https://schema.org\",\r\n  \"@type\": \"AboutPage\",\r\n  \"mainEntity\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"Dalal Adda\",\r\n    \"url\": \"https://dalaladda.com\",\r\n    \"logo\": \"https://dalaladda.com/ \",\r\n    \"description\": \"Dalal Adda is a rapidly growing classified marketplace that is firmly on track to become India\'s number 1 platform for classified listings. \",\r\n    \"sameAs\": [\r\n      \"https://www.facebook.com/dalaladda\",\r\n      \"https://www.twitter.com/dalaladda\",\r\n      \"https://www.linkedin.com/company/dalaladda\"\r\n    ]\r\n  },\r\n  \"breadcrumb\": {\r\n    \"@type\": \"BreadcrumbList\",\r\n    \"itemListElement\": [\r\n      {\r\n        \"@type\": \"ListItem\",\r\n        \"position\": 1,\r\n        \"name\": \"Home\",\r\n        \"item\": \"https://dalaladda.com\"\r\n      },\r\n      {\r\n        \"@type\": \"ListItem\",\r\n        \"position\": 2,\r\n        \"name\": \"About Us\",\r\n        \"item\": \"https://dalaladda.com/about\"\r\n      }\r\n    ]\r\n  },\r\n  \"author\": {\r\n    \"@type\": \"Person\",\r\n    \"name\": \"Zaina Kapoor\",\r\n    \"jobTitle\": \"Administrator\",\r\n    \"worksFor\": {\r\n      \"@type\": \"Organization\",\r\n      \"name\": \"Dalal Adda\"\r\n    },\r\n    \"description\": \"Dalal Adda is a rapidly growing classified marketplace that is firmly on track to become India\'s number 1 platform for classified listings.\",\r\n    \"url\": \"https://dalaladda.com/\",\r\n    \"image\": \"https://dalaladda.com/\"\r\n  },\r\n  \"publisher\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"Dalal Adda\"\r\n  }\r\n}\r\n</script>', '[\"1780543104_ads4.png\"]', 10, 'Published', '2026-05-14 05:20:53', '2026-07-01 08:19:55'),
(3, 'contact us', 'contact-us', '<p>kthis is contact us&nbsp;</p>', NULL, NULL, NULL, '[\"1778863584_images (1).jpg\"]', 10, 'Published', '2026-05-15 11:16:24', '2026-05-21 05:24:57');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `name`, `slug`, `image`, `description`, `created_at`, `updated_at`) VALUES
(17, 'India', 'india', NULL, NULL, '2026-06-26 09:19:40', '2026-06-26 09:19:40');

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
-- Table structure for table `footer_sections`
--

CREATE TABLE `footer_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `footer_sections`
--

INSERT INTO `footer_sections` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(10, 'HOME', 'home', 1, '2026-05-21 05:24:50', '2026-05-21 05:42:22'),
(11, 'ADMIN', 'admin', 1, '2026-05-21 05:38:10', '2026-05-21 05:42:10'),
(12, 'Test', 'test', 1, '2026-05-22 04:28:49', '2026-05-22 04:28:49');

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
-- Table structure for table `keywords`
--

CREATE TABLE `keywords` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `keyword` varchar(255) NOT NULL,
  `plan_key` varchar(255) DEFAULT NULL,
  `credits` int(11) NOT NULL,
  `days` int(11) NOT NULL,
  `boost` int(10) UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Boost multiplier, e.g. 2 = 2x visibility',
  `description` text DEFAULT NULL COMMENT 'Short plan description shown to users',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `keywords`
--

INSERT INTO `keywords` (`id`, `keyword`, `plan_key`, `credits`, `days`, `boost`, `description`, `status`, `created_at`, `updated_at`) VALUES
(6, 'Top', 'top', 12, 1, 2, 'This plan offers 2 boost, Single image, Top marker', 1, '2026-06-25 10:17:16', '2026-06-25 10:17:16'),
(7, 'Premium', 'premium', 23, 1, 3, 'This is here my', 1, '2026-06-25 10:33:53', '2026-06-25 10:33:53'),
(8, 'VVIP', 'combo', 123, 1, 1, '1221', 1, '2026-06-26 10:48:13', '2026-06-26 10:48:13');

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
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2026_05_08_110917_creatte_myusers_table', 1),
(4, '2026_05_08_120700_add_breast_type_to_users_table', 1),
(5, '2026_05_08_122523_add_otp_to_users_table', 1),
(6, '2026_05_09_065133_create_subscription_table', 1),
(7, '2026_05_09_072714_create_user_wallet_table', 1),
(8, '2026_05_09_082701_create_paypal_transaction_table', 1),
(9, '2026_05_09_083943_add_product_id_to_paypal_transactions_table', 1),
(10, '2026_05_10_072226_create_ads_table', 1),
(11, '2026_05_10_081235_add_contact_fields_to_ads_table', 1),
(12, '2026_05_10_084945_add_images_to_ads_table', 1),
(13, '2026_05_13_084903_create_admins_table', 2),
(14, '2026_05_13_085323_create_admins_table', 3),
(15, '2026_05_13_115849_add_is_blocked_to_users_table', 4),
(16, '2026_05_14_100018_create_cms_pages_table', 5),
(17, '2026_05_14_100508_create_cms_pages_table', 6),
(18, '2026_05_14_112106_create_wallet_transactions_table', 7),
(19, '2026_05_14_115457_create_analytics_table', 8),
(20, '2026_05_14_122106_update_analytics_table', 9),
(21, '2026_05_15_122612_create_keywords_table', 10),
(22, '2026_05_16_070945_create_categories_table', 11),
(23, '2026_05_16_071427_add_category_id_to_ads_table', 12),
(24, '2026_05_16_073537_add_slug_to_categories_table', 13),
(25, '2026_05_16_094414_add_subscription_id_to_ads_table', 14),
(26, '2026_05_18_101204_create_sub_categories_table', 15),
(27, '2026_05_18_101452_add_description_to_categories_table', 16),
(28, '2026_05_18_102939_create_countries_table', 17),
(29, '2026_05_18_102947_create_states_table', 17),
(30, '2026_05_18_102956_create_cities_table', 17),
(31, '2026_05_18_110015_add_featured_to_categories_table', 18),
(32, '2026_05_18_120945_add_featured_columns_to_ads_table', 19),
(33, '2026_05_19_083217_add_subcategory_id_to_ads_table', 20),
(34, '2026_05_20_075314_add_new_fields_to_ads_table', 21),
(35, '2026_05_20_081813_add_slug_and_pck_to_ads_posts_table', 22),
(36, '2026_05_21_093828_add_footer_section_to_cms_pages_table', 23),
(37, '2026_05_21_094425_create_footer_sections_table', 24),
(38, '2026_05_21_094609_add_footer_section_id_to_cms_pages_table', 25),
(39, '2026_05_25_091244_add_ad_type_and_social_links_to_ads_posts_table', 26),
(40, '2026_05_25_092318_make_subscription_id_nullable_in_ads_table', 27),
(41, '2026_05_25_093618_create_ad_slots_table', 28),
(42, '2026_05_25_095236_add_plan_key_to_keywords_table', 29),
(43, '2026_05_27_145603_add_profile_fields_to_users_table', 30),
(44, '2026_05_27_162412_add_slug_pck_to_users_table', 31),
(45, '2026_05_27_180712_create_payments_table', 32),
(46, '2026_06_22_185753_add_icon_and_icon_color_to_categories', 33),
(47, '2026_06_25_150147_add_description_and_boost_field_to_keywords_table', 34),
(48, '2026_06_25_153853_add_boost_to_keyword_table', 35),
(49, '2026_06_26_082049_add_boost_and_day_field_to_ad_slots_table', 36),
(50, '2026_06_26_083152_add_boost_to_ad_slots_table', 37),
(51, '2026_06_26_130422_add_telegram_field_to_ads_table', 38),
(52, '2026_06_26_144833_fix_cities_slug_unique', 39),
(53, '2026_06_30_220317_create_category_forms_table', 40),
(54, '2026_06_30_233554_create_ads_field_values_table', 41),
(57, '2026_07_01_090506_add_subcategory_id_to_category_forms_table', 42),
(58, '2026_07_01_091908_add_subcategory_id_to_category_forms', 42),
(59, '2026_07_01_094156_add_ads_field_values_table', 43);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `contact_image` varchar(255) DEFAULT NULL,
  `note` longtext DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `qr_code`, `contact_image`, `note`, `status`, `created_at`, `updated_at`) VALUES
(3, '1779890409_qr.jpg', '1779890410_contact.jpg', 'Your payment', 1, '2026-05-27 14:00:10', '2026-05-27 14:00:10');

-- --------------------------------------------------------

--
-- Table structure for table `paypal_transaction`
--

CREATE TABLE `paypal_transaction` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `paypal_order_id` varchar(255) DEFAULT NULL,
  `paypal_capture_id` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'USD',
  `status` varchar(255) NOT NULL DEFAULT 'created',
  `raw_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_response`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paypal_transaction`
--

INSERT INTO `paypal_transaction` (`id`, `user_id`, `product_id`, `paypal_order_id`, `paypal_capture_id`, `amount`, `currency`, `status`, `raw_response`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, NULL, 500.00, 'INR', 'created', '{\"error\":{\"name\":\"UNPROCESSABLE_ENTITY\",\"details\":[{\"issue\":\"CURRENCY_NOT_SUPPORTED\",\"description\":\"Currency code is not currently supported. Please refer https:\\/\\/developer.paypal.com\\/docs\\/integration\\/direct\\/rest\\/currency-codes\\/ for list of supported currency codes.\"}],\"message\":\"The requested action could not be performed, semantically incorrect, or failed business validation.\",\"debug_id\":\"f2752592357af\",\"links\":[{\"href\":\"https:\\/\\/developer.paypal.com\\/api\\/rest\\/reference\\/orders\\/v2\\/errors\\/#CURRENCY_NOT_SUPPORTED\",\"rel\":\"information_link\",\"method\":\"GET\"}]}}', '2026-05-14 06:33:38', '2026-05-14 06:33:38'),
(2, 1, 3, NULL, NULL, 500.00, 'INR', 'created', '{\"error\":{\"name\":\"UNPROCESSABLE_ENTITY\",\"details\":[{\"issue\":\"CURRENCY_NOT_SUPPORTED\",\"description\":\"Currency code is not currently supported. Please refer https:\\/\\/developer.paypal.com\\/docs\\/integration\\/direct\\/rest\\/currency-codes\\/ for list of supported currency codes.\"}],\"message\":\"The requested action could not be performed, semantically incorrect, or failed business validation.\",\"debug_id\":\"f573008a2a343\",\"links\":[{\"href\":\"https:\\/\\/developer.paypal.com\\/api\\/rest\\/reference\\/orders\\/v2\\/errors\\/#CURRENCY_NOT_SUPPORTED\",\"rel\":\"information_link\",\"method\":\"GET\"}]}}', '2026-05-14 06:33:41', '2026-05-14 06:33:41'),
(3, 1, 3, NULL, NULL, 500.00, 'INR', 'created', '{\"error\":{\"name\":\"UNPROCESSABLE_ENTITY\",\"details\":[{\"issue\":\"CURRENCY_NOT_SUPPORTED\",\"description\":\"Currency code is not currently supported. Please refer https:\\/\\/developer.paypal.com\\/docs\\/integration\\/direct\\/rest\\/currency-codes\\/ for list of supported currency codes.\"}],\"message\":\"The requested action could not be performed, semantically incorrect, or failed business validation.\",\"debug_id\":\"f664184e000ad\",\"links\":[{\"href\":\"https:\\/\\/developer.paypal.com\\/api\\/rest\\/reference\\/orders\\/v2\\/errors\\/#CURRENCY_NOT_SUPPORTED\",\"rel\":\"information_link\",\"method\":\"GET\"}]}}', '2026-05-14 06:33:43', '2026-05-14 06:33:43'),
(4, 1, 3, NULL, NULL, 500.00, 'INR', 'created', '{\"error\":{\"name\":\"UNPROCESSABLE_ENTITY\",\"details\":[{\"issue\":\"CURRENCY_NOT_SUPPORTED\",\"description\":\"Currency code is not currently supported. Please refer https:\\/\\/developer.paypal.com\\/docs\\/integration\\/direct\\/rest\\/currency-codes\\/ for list of supported currency codes.\"}],\"message\":\"The requested action could not be performed, semantically incorrect, or failed business validation.\",\"debug_id\":\"f4808359b2cf0\",\"links\":[{\"href\":\"https:\\/\\/developer.paypal.com\\/api\\/rest\\/reference\\/orders\\/v2\\/errors\\/#CURRENCY_NOT_SUPPORTED\",\"rel\":\"information_link\",\"method\":\"GET\"}]}}', '2026-05-14 06:33:46', '2026-05-14 06:33:46'),
(5, 1, 3, NULL, NULL, 500.00, 'INR', 'created', '{\"error\":{\"name\":\"UNPROCESSABLE_ENTITY\",\"details\":[{\"issue\":\"CURRENCY_NOT_SUPPORTED\",\"description\":\"Currency code is not currently supported. Please refer https:\\/\\/developer.paypal.com\\/docs\\/integration\\/direct\\/rest\\/currency-codes\\/ for list of supported currency codes.\"}],\"message\":\"The requested action could not be performed, semantically incorrect, or failed business validation.\",\"debug_id\":\"f373316d45e08\",\"links\":[{\"href\":\"https:\\/\\/developer.paypal.com\\/api\\/rest\\/reference\\/orders\\/v2\\/errors\\/#CURRENCY_NOT_SUPPORTED\",\"rel\":\"information_link\",\"method\":\"GET\"}]}}', '2026-05-14 06:33:58', '2026-05-14 06:33:58'),
(6, 1, 3, NULL, NULL, 500.00, 'INR', 'created', '{\"error\":{\"name\":\"UNPROCESSABLE_ENTITY\",\"details\":[{\"issue\":\"CURRENCY_NOT_SUPPORTED\",\"description\":\"Currency code is not currently supported. Please refer https:\\/\\/developer.paypal.com\\/docs\\/integration\\/direct\\/rest\\/currency-codes\\/ for list of supported currency codes.\"}],\"message\":\"The requested action could not be performed, semantically incorrect, or failed business validation.\",\"debug_id\":\"f5317500fe5d8\",\"links\":[{\"href\":\"https:\\/\\/developer.paypal.com\\/api\\/rest\\/reference\\/orders\\/v2\\/errors\\/#CURRENCY_NOT_SUPPORTED\",\"rel\":\"information_link\",\"method\":\"GET\"}]}}', '2026-05-14 06:34:05', '2026-05-14 06:34:05'),
(7, 1, 3, '1F783323CT4844811', NULL, 500.00, 'USD', 'created', '{\"id\":\"1F783323CT4844811\",\"status\":\"CREATED\",\"links\":[{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/1F783323CT4844811\",\"rel\":\"self\",\"method\":\"GET\"},{\"href\":\"https:\\/\\/www.sandbox.paypal.com\\/checkoutnow?token=1F783323CT4844811\",\"rel\":\"approve\",\"method\":\"GET\"},{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/1F783323CT4844811\",\"rel\":\"update\",\"method\":\"PATCH\"},{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/1F783323CT4844811\\/capture\",\"rel\":\"capture\",\"method\":\"POST\"}]}', '2026-05-14 06:34:57', '2026-05-14 06:34:57'),
(8, 3, 3, '5RN13342HE997484X', NULL, 500.00, 'USD', 'created', '{\"id\":\"5RN13342HE997484X\",\"status\":\"CREATED\",\"links\":[{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/5RN13342HE997484X\",\"rel\":\"self\",\"method\":\"GET\"},{\"href\":\"https:\\/\\/www.sandbox.paypal.com\\/checkoutnow?token=5RN13342HE997484X\",\"rel\":\"approve\",\"method\":\"GET\"},{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/5RN13342HE997484X\",\"rel\":\"update\",\"method\":\"PATCH\"},{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/5RN13342HE997484X\\/capture\",\"rel\":\"capture\",\"method\":\"POST\"}]}', '2026-05-15 11:19:49', '2026-05-15 11:19:49'),
(9, 3, 3, '1LJ26599U1749901L', NULL, 500.00, 'USD', 'created', '{\"id\":\"1LJ26599U1749901L\",\"status\":\"CREATED\",\"links\":[{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/1LJ26599U1749901L\",\"rel\":\"self\",\"method\":\"GET\"},{\"href\":\"https:\\/\\/www.sandbox.paypal.com\\/checkoutnow?token=1LJ26599U1749901L\",\"rel\":\"approve\",\"method\":\"GET\"},{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/1LJ26599U1749901L\",\"rel\":\"update\",\"method\":\"PATCH\"},{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/1LJ26599U1749901L\\/capture\",\"rel\":\"capture\",\"method\":\"POST\"}]}', '2026-05-15 11:19:52', '2026-05-15 11:19:52'),
(10, 7, 3, '57G998347B547941J', NULL, 500.00, 'USD', 'created', '{\"id\":\"57G998347B547941J\",\"status\":\"CREATED\",\"links\":[{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/57G998347B547941J\",\"rel\":\"self\",\"method\":\"GET\"},{\"href\":\"https:\\/\\/www.sandbox.paypal.com\\/checkoutnow?token=57G998347B547941J\",\"rel\":\"approve\",\"method\":\"GET\"},{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/57G998347B547941J\",\"rel\":\"update\",\"method\":\"PATCH\"},{\"href\":\"https:\\/\\/api.sandbox.paypal.com\\/v2\\/checkout\\/orders\\/57G998347B547941J\\/capture\",\"rel\":\"capture\",\"method\":\"POST\"}]}', '2026-05-27 10:49:41', '2026-05-27 10:49:41');

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `country_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `country_id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(174, 17, 'Andaman and Nicobar Islands', 'andaman-and-nicobar-islands', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(175, 17, 'Andhra Pradesh', 'andhra-pradesh', '2026-06-26 09:19:40', '2026-06-26 09:19:40'),
(176, 17, 'Arunachal Pradesh', 'arunachal-pradesh', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(177, 17, 'Assam', 'assam', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(178, 17, 'Bihar', 'bihar', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(179, 17, 'Chandigarh', 'chandigarh', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(180, 17, 'Chhattisgarh', 'chhattisgarh', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(181, 17, 'Dadra and Nagar Haveli', 'dadra-and-nagar-haveli', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(182, 17, 'Delhi', 'delhi', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(183, 17, 'Goa', 'goa', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(184, 17, 'Gujarat', 'gujarat', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(185, 17, 'Haryana', 'haryana', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(186, 17, 'Himachal Pradesh', 'himachal-pradesh', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(187, 17, 'Jammu and Kashmir', 'jammu-and-kashmir', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(188, 17, 'Jharkhand', 'jharkhand', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(189, 17, 'Karnataka', 'karnataka', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(190, 17, 'Kerala', 'kerala', '2026-06-26 09:19:41', '2026-06-26 09:19:41'),
(191, 17, 'Madhya Pradesh', 'madhya-pradesh', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(192, 17, 'Maharashtra', 'maharashtra', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(193, 17, 'Manipur', 'manipur', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(194, 17, 'Meghalaya', 'meghalaya', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(195, 17, 'Mizoram', 'mizoram', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(196, 17, 'Nagaland', 'nagaland', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(197, 17, 'Odisha', 'odisha', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(198, 17, 'Puducherry', 'puducherry', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(199, 17, 'Punjab', 'punjab', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(200, 17, 'Rajasthan', 'rajasthan', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(201, 17, 'Sikkim', 'sikkim', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(202, 17, 'Tamil Nadu', 'tamil-nadu', '2026-06-26 09:19:42', '2026-06-26 09:19:42'),
(203, 17, 'Telangana', 'telangana', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(204, 17, 'Tripura', 'tripura', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(205, 17, 'Uttar Pradesh', 'uttar-pradesh', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(206, 17, 'Uttarakhand', 'uttarakhand', '2026-06-26 09:19:43', '2026-06-26 09:19:43'),
(207, 17, 'West Bengal', 'west-bengal', '2026-06-26 09:19:43', '2026-06-26 09:19:43');

-- --------------------------------------------------------

--
-- Table structure for table `subscription`
--

CREATE TABLE `subscription` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `credits` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscription`
--

INSERT INTO `subscription` (`id`, `title`, `credits`, `amount`, `description`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Starter', 1000, 500.00, NULL, 1, '2026-05-14 03:35:04', '2026-05-14 03:35:04');

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `category_id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(82, 3, 'Accounting and Financing', 'accounting-and-financing', '2026-06-22 14:00:37', '2026-06-22 14:00:37'),
(83, 3, 'BPO & KPO', 'bpo-kpo', '2026-06-22 14:00:37', '2026-06-22 14:00:37'),
(84, 3, 'Administrative & Support', 'administrative-support', '2026-06-22 14:00:37', '2026-06-22 14:00:37'),
(85, 3, 'Engineering', 'engineering', '2026-06-22 14:00:37', '2026-06-22 14:00:37'),
(86, 3, 'Legal & Consulting', 'legal-consulting', '2026-06-22 14:00:37', '2026-06-22 14:00:37'),
(87, 3, 'Recruitment & HR', 'recruitment-hr', '2026-06-22 14:00:37', '2026-06-22 14:00:37'),
(88, 3, 'Sales & Distribution', 'sales-distribution', '2026-06-22 14:00:37', '2026-06-22 14:00:37'),
(89, 3, 'Retail, Food & Wholesale', 'retail-food-wholesale', '2026-06-22 14:00:37', '2026-06-22 14:00:37'),
(90, 3, 'Others', 'others', '2026-06-22 14:00:37', '2026-06-22 14:00:37'),
(91, 4, 'Activity Partners', 'activity-partners', '2026-06-22 14:10:54', '2026-06-22 14:10:54'),
(92, 4, 'Home Care & Old Age Homes', 'home-care-old-age-homes', '2026-06-22 14:10:54', '2026-06-22 14:10:54'),
(93, 4, 'Household Help', 'household-help', '2026-06-22 14:10:54', '2026-06-22 14:10:54'),
(94, 4, 'Artists', 'artists', '2026-06-22 14:10:54', '2026-06-22 14:10:54'),
(95, 4, 'Missed Connections', 'missed-connections', '2026-06-22 14:10:54', '2026-06-22 14:10:54'),
(96, 4, 'Pet Sitting', 'pet-sitting', '2026-06-22 14:10:54', '2026-06-22 14:10:54'),
(97, 4, 'Creche & Babysitter', 'creche-babysitter', '2026-06-22 14:10:54', '2026-06-22 14:10:54'),
(98, 5, 'Flats for Rent', 'flats-for-rent', '2026-06-22 14:11:10', '2026-06-22 14:11:10'),
(99, 5, 'Rooms for Rent', 'rooms-for-rent', '2026-06-22 14:11:10', '2026-06-22 14:11:10'),
(100, 5, 'Houses for Rent', 'houses-for-rent', '2026-06-22 14:11:10', '2026-06-22 14:11:10'),
(101, 5, 'Commercial Space for Rent', 'commercial-space-for-rent', '2026-06-22 14:11:10', '2026-06-22 14:11:10'),
(102, 5, 'Flats for Sale', 'flats-for-sale', '2026-06-22 14:11:10', '2026-06-22 14:11:10'),
(103, 5, 'House for Sale', 'house-for-sale', '2026-06-22 14:11:10', '2026-06-22 14:11:10'),
(104, 5, 'Commercial Space for sale', 'commercial-space-for-sale', '2026-06-22 14:11:10', '2026-06-22 14:11:10'),
(105, 5, 'Land for Sale', 'land-for-sale', '2026-06-22 14:11:10', '2026-06-22 14:11:10'),
(106, 5, 'Land for Rent', 'land-for-rent', '2026-06-22 14:11:10', '2026-06-22 14:11:10'),
(107, 12, 'Long Term Relationships', 'long-term-relationships', '2026-06-22 14:12:01', '2026-06-22 14:12:01'),
(108, 12, 'Man looking for Women', 'man-looking-for-women', '2026-06-22 14:12:01', '2026-06-22 14:12:01'),
(109, 12, 'Women looking for Man', 'women-looking-for-man', '2026-06-22 14:12:01', '2026-06-22 14:12:01'),
(110, 12, 'Casual Encounters', 'casual-encounters', '2026-06-22 14:12:01', '2026-06-22 14:12:01'),
(111, 12, 'Massage & Spa', 'massage-spa', '2026-06-22 14:12:01', '2026-06-22 14:12:01'),
(112, 12, 'Dating', 'dating', '2026-06-22 14:12:01', '2026-06-22 14:12:01'),
(113, 12, 'Other Personal Services', 'other-personal-services', '2026-06-22 14:12:01', '2026-06-22 14:12:01'),
(114, 13, 'Spare Parts & Services', 'spare-parts-services', '2026-06-22 14:12:13', '2026-06-22 14:12:13'),
(115, 13, 'Vehicle Rentals', 'vehicle-rentals', '2026-06-22 14:12:13', '2026-06-22 14:12:13'),
(116, 13, 'Bicycles & Fitness', 'bicycles-fitness', '2026-06-22 14:12:13', '2026-06-22 14:12:13'),
(117, 13, 'Commercial Vehicles', 'commercial-vehicles', '2026-06-22 14:12:13', '2026-06-22 14:12:13'),
(118, 13, 'Cars & SUVs', 'cars-suvs', '2026-06-22 14:12:13', '2026-06-22 14:12:13'),
(119, 13, 'Bikes & Scooters', 'bikes-scooters', '2026-06-22 14:12:13', '2026-06-22 14:12:13'),
(120, 14, 'Mobiles & Tablets', 'mobiles-tablets', '2026-06-22 14:12:34', '2026-06-22 14:12:34'),
(121, 14, 'Laptops & Computers', 'laptops-computers', '2026-06-22 14:12:34', '2026-06-22 14:12:34'),
(122, 14, 'Home Appliances', 'home-appliances', '2026-06-22 14:12:34', '2026-06-22 14:12:34'),
(123, 14, 'Audio & Entertainment', 'audio-entertainment', '2026-06-22 14:12:34', '2026-06-22 14:12:34'),
(124, 14, 'Cameras & Accessories', 'cameras-accessories', '2026-06-22 14:12:34', '2026-06-22 14:12:34'),
(125, 14, 'Tech Services & Repairs', 'tech-services-repairs', '2026-06-22 14:12:34', '2026-06-22 14:12:34'),
(126, 14, 'Printers', 'printers', '2026-06-22 14:12:34', '2026-06-22 14:12:34'),
(127, 15, 'Furniture', 'furniture', '2026-06-22 14:12:49', '2026-06-22 14:12:49'),
(128, 15, 'Home Decor', 'home-decor', '2026-06-22 14:12:49', '2026-06-22 14:12:49'),
(129, 15, 'Garden & Outdoor', 'garden-outdoor', '2026-06-22 14:12:49', '2026-06-22 14:12:49'),
(130, 15, 'Home Improvement', 'home-improvement', '2026-06-22 14:12:49', '2026-06-22 14:12:49'),
(131, 15, 'Home Services', 'home-services', '2026-06-22 14:12:49', '2026-06-22 14:12:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `body_type` varchar(255) DEFAULT NULL,
  `hair_type` varchar(255) DEFAULT NULL,
  `breast_type` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `otp` varchar(255) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0,
  `profile_photo` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `locations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`locations`)),
  `address` text DEFAULT NULL,
  `whatsapp_number` varchar(255) DEFAULT NULL,
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_links`)),
  `instagram` varchar(255) DEFAULT NULL,
  `telegram` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `pck` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `age`, `gender`, `body_type`, `hair_type`, `breast_type`, `category`, `password`, `created_at`, `updated_at`, `otp`, `is_verified`, `is_blocked`, `profile_photo`, `bio`, `locations`, `address`, `whatsapp_number`, `social_links`, `instagram`, `telegram`, `facebook`, `website`, `slug`, `pck`) VALUES
(7, 'Abhijeet', 'tamitkumar20@gmail.com', '+916295726764', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$5lWuFtPCGUxwmHQoMnIcR.rw71ttw5Vlo7AMnHCZZvCmw8.LiuUbe', '2026-05-22 01:46:41', '2026-06-13 18:07:15', '578792', 1, 0, '1780381651_excited-amazed-charming-brunette-woman-talking-on-mobile-phone-isolated-over-gray-background-girl-with-mobile-cell-phone-photo.jpg', 'SOMETHING', '[]', 'Mamc\r\nMamc Shiv mandir', '0000000000', NULL, 'maibsdkbh', 'maibsdkbh', 'maibsdkbh', 'maibsdkbh', 'amit-kumar-thakur-3423', '2836c4'),
(9, 'Amit kumar Thakur', 'alpswebinfotech@gmail.com', '08700125816', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$vHcu0mHRocF2CBKF966Ly.sNUs.97y2bcML85YFjnT4sBDlG4ftL.', '2026-05-27 11:03:26', '2026-06-02 13:49:38', NULL, 1, 0, NULL, NULL, NULL, NULL, '0000000000', NULL, NULL, NULL, NULL, NULL, 'amit-kumar-thakur-6623', '5876c4'),
(10, 'Anurag Singh', 'backpageab2022@gmail.com', '9305562212', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$aCr35ehJ8BS5onr6DDH6N.yh7Rd/eQ1DliNhXN7elJJpuJZGB8ZFi', '2026-05-31 15:21:31', '2026-06-04 08:27:27', NULL, 1, 0, '1780545447_483098293_626277623516620_8853826025429534618_n.jpg', NULL, '[]', NULL, '9305562212', NULL, NULL, NULL, NULL, NULL, 'anurag-singh-7889', '90f0d8'),
(11, 'NEELESH TRIPATHI', 'neelesh.antic@gmail.com', '9140594749', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$cInoh5sV.K2Yu6ooKNEmIOTKndIpebHEP2AmLfwrVV4zP6OmCntly', '2026-05-31 20:27:07', '2026-06-02 13:49:38', NULL, 1, 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'neelesh-tripathi-4339', 'c8b224'),
(12, 'Vijay Kumar', 'vijay.miet07@gmail.com', '8218473939', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$ifsETkJGD3VhRlIOol5GVO3O2kUd54hr5demusqgFYuV2b5c/wZoi', '2026-06-01 10:51:01', '2026-06-05 15:02:09', NULL, 1, 0, '1780655529_photojhj.jpg', NULL, '[]', NULL, '8218473939', NULL, NULL, NULL, NULL, NULL, 'vijay-kumar-8278', '925f91'),
(14, 'Amit kumar Thakur', 'tamitkumar30@gmail.com', '6295726764', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$12$XN5FCURNcn.yu91A3T/EJ.0i/U3sBxCY2s8D2m.uk3w/nOmyWpbfK', '2026-06-02 12:59:24', '2026-07-01 07:09:57', NULL, 1, 0, '1782211013_images (6).jpg', NULL, '[]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'amit-kumar-thakur-2567', 'b79063');

-- --------------------------------------------------------

--
-- Table structure for table `user_wallet`
--

CREATE TABLE `user_wallet` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `credits` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_wallet`
--

INSERT INTO `user_wallet` (`id`, `user_id`, `credits`, `created_at`, `updated_at`) VALUES
(7, 7, 32, '2026-05-22 01:46:41', '2026-06-15 15:08:29'),
(9, 9, 0, '2026-05-27 11:03:26', '2026-05-27 11:03:26'),
(10, 10, 99869, '2026-05-31 15:21:31', '2026-06-15 11:44:38'),
(11, 11, 0, '2026-05-31 20:27:07', '2026-05-31 20:27:07'),
(12, 12, 0, '2026-06-01 10:51:01', '2026-06-01 10:51:01'),
(14, 14, 199633, '2026-06-02 12:59:24', '2026-06-27 13:12:25');

-- --------------------------------------------------------

--
-- Table structure for table `wallet_transactions`
--

CREATE TABLE `wallet_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` int(11) NOT NULL,
  `type` enum('Credit','Debit') NOT NULL,
  `remark` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wallet_transactions`
--

INSERT INTO `wallet_transactions` (`id`, `user_id`, `amount`, `type`, `remark`, `created_at`, `updated_at`) VALUES
(4, 3, 500, 'Credit', NULL, '2026-05-15 07:05:54', '2026-05-15 07:05:54'),
(5, 3, 500, 'Credit', NULL, '2026-05-15 07:05:59', '2026-05-15 07:05:59'),
(6, 2, 100, 'Credit', NULL, '2026-05-15 07:07:43', '2026-05-15 07:07:43'),
(7, 2, 100, 'Credit', NULL, '2026-05-15 11:13:19', '2026-05-15 11:13:19'),
(8, 3, 100000, 'Credit', NULL, '2026-05-15 11:22:53', '2026-05-15 11:22:53'),
(9, 7, 12, 'Debit', NULL, '2026-05-27 08:45:25', '2026-05-27 08:45:25'),
(10, 7, 12, 'Debit', NULL, '2026-05-27 09:01:39', '2026-05-27 09:01:39'),
(11, 7, 12, 'Debit', NULL, '2026-05-27 09:03:06', '2026-05-27 09:03:06'),
(12, 7, 12, 'Debit', NULL, '2026-05-27 09:03:35', '2026-05-27 09:03:35'),
(13, 7, 13, 'Debit', NULL, '2026-05-27 09:04:26', '2026-05-27 09:04:26'),
(14, 7, 13, 'Debit', NULL, '2026-05-27 09:04:44', '2026-05-27 09:04:44'),
(15, 7, 12, 'Debit', NULL, '2026-05-27 09:06:29', '2026-05-27 09:06:29'),
(16, 7, 13, 'Debit', NULL, '2026-05-27 09:10:57', '2026-05-27 09:10:57'),
(17, 7, 12, 'Debit', NULL, '2026-05-27 14:07:28', '2026-05-27 14:07:28'),
(18, 7, 13, 'Debit', NULL, '2026-05-27 14:08:22', '2026-05-27 14:08:22'),
(19, 7, 12, 'Debit', NULL, '2026-05-28 05:38:11', '2026-05-28 05:38:11'),
(20, 7, 12, 'Debit', NULL, '2026-05-28 05:38:38', '2026-05-28 05:38:38'),
(21, 10, 100000, 'Credit', NULL, '2026-05-31 20:46:35', '2026-05-31 20:46:35'),
(22, 10, 23, 'Debit', NULL, '2026-06-04 16:28:58', '2026-06-04 16:28:58'),
(23, 7, 12, 'Debit', NULL, '2026-06-14 12:38:30', '2026-06-14 12:38:30'),
(24, 7, 84000, 'Debit', NULL, '2026-06-14 13:15:58', '2026-06-14 13:15:58'),
(25, 7, 24, 'Debit', NULL, '2026-06-14 13:21:08', '2026-06-14 13:21:08'),
(26, 14, 200000, 'Credit', NULL, '2026-06-22 16:01:52', '2026-06-22 16:01:52'),
(27, 14, 33, 'Debit', NULL, '2026-06-25 10:46:57', '2026-06-25 10:46:57'),
(28, 14, 12, 'Debit', NULL, '2026-06-25 11:55:10', '2026-06-25 11:55:10'),
(29, 14, 3, 'Debit', NULL, '2026-06-25 12:01:21', '2026-06-25 12:01:21'),
(30, 14, 3, 'Debit', NULL, '2026-06-25 14:37:35', '2026-06-25 14:37:35'),
(31, 14, 12, 'Debit', NULL, '2026-06-26 02:51:59', '2026-06-26 02:51:59'),
(32, 14, 12, 'Debit', NULL, '2026-06-26 03:03:07', '2026-06-26 03:03:07'),
(33, 14, 12, 'Debit', NULL, '2026-06-26 03:07:04', '2026-06-26 03:07:04'),
(34, 14, 3, 'Debit', NULL, '2026-06-26 03:34:53', '2026-06-26 03:34:53'),
(35, 14, 12, 'Debit', NULL, '2026-06-26 06:49:00', '2026-06-26 06:49:00'),
(36, 14, 12, 'Debit', NULL, '2026-06-26 07:39:30', '2026-06-26 07:39:30'),
(37, 14, 123, 'Debit', NULL, '2026-06-26 10:49:26', '2026-06-26 10:49:26'),
(38, 14, 42, 'Debit', NULL, '2026-06-26 10:52:33', '2026-06-26 10:52:33'),
(39, 14, 5, 'Debit', NULL, '2026-06-27 13:12:25', '2026-06-27 13:12:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `ads`
--
ALTER TABLE `ads`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ads_slug_unique` (`slug`);

--
-- Indexes for table `ads_field_values`
--
ALTER TABLE `ads_field_values`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ads_field_values_ad_id_field_id_unique` (`ad_id`,`field_id`),
  ADD KEY `ads_field_values_field_id_foreign` (`field_id`);

--
-- Indexes for table `ad_slots`
--
ALTER TABLE `ad_slots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ad_slots_ad_id_foreign` (`ad_id`);

--
-- Indexes for table `analytics`
--
ALTER TABLE `analytics`
  ADD PRIMARY KEY (`id`);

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
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `category_forms`
--
ALTER TABLE `category_forms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_forms_category_id_unique` (`subcategory_id`);

--
-- Indexes for table `category_form_fields`
--
ALTER TABLE `category_form_fields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_form_fields_category_form_id_foreign` (`category_form_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cities_state_slug_unique` (`state_id`,`slug`),
  ADD KEY `cities_state_id_foreign` (`state_id`);

--
-- Indexes for table `cms_pages`
--
ALTER TABLE `cms_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cms_pages_slug_unique` (`slug`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `countries_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `footer_sections`
--
ALTER TABLE `footer_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `footer_sections_slug_unique` (`slug`);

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
-- Indexes for table `keywords`
--
ALTER TABLE `keywords`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paypal_transaction`
--
ALTER TABLE `paypal_transaction`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paypal_transaction_user_id_index` (`user_id`),
  ADD KEY `paypal_transaction_paypal_order_id_index` (`paypal_order_id`);

--
-- Indexes for table `states`
--
ALTER TABLE `states`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `states_slug_unique` (`slug`),
  ADD KEY `states_country_id_foreign` (`country_id`);

--
-- Indexes for table `subscription`
--
ALTER TABLE `subscription`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_categories_slug_unique` (`slug`),
  ADD KEY `sub_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_slug_unique` (`slug`),
  ADD UNIQUE KEY `users_pck_unique` (`pck`);

--
-- Indexes for table `user_wallet`
--
ALTER TABLE `user_wallet`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_wallet_user_id_foreign` (`user_id`);

--
-- Indexes for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ads`
--
ALTER TABLE `ads`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=222;

--
-- AUTO_INCREMENT for table `ads_field_values`
--
ALTER TABLE `ads_field_values`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ad_slots`
--
ALTER TABLE `ad_slots`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `analytics`
--
ALTER TABLE `analytics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `category_forms`
--
ALTER TABLE `category_forms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `category_form_fields`
--
ALTER TABLE `category_form_fields`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5830;

--
-- AUTO_INCREMENT for table `cms_pages`
--
ALTER TABLE `cms_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `footer_sections`
--
ALTER TABLE `footer_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `keywords`
--
ALTER TABLE `keywords`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `paypal_transaction`
--
ALTER TABLE `paypal_transaction`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=208;

--
-- AUTO_INCREMENT for table `subscription`
--
ALTER TABLE `subscription`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=132;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user_wallet`
--
ALTER TABLE `user_wallet`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ads_field_values`
--
ALTER TABLE `ads_field_values`
  ADD CONSTRAINT `ads_field_values_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ads_field_values_field_id_foreign` FOREIGN KEY (`field_id`) REFERENCES `category_form_fields` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ad_slots`
--
ALTER TABLE `ad_slots`
  ADD CONSTRAINT `ad_slots_ad_id_foreign` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `category_forms`
--
ALTER TABLE `category_forms`
  ADD CONSTRAINT `category_forms_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `sub_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `category_form_fields`
--
ALTER TABLE `category_form_fields`
  ADD CONSTRAINT `category_form_fields_category_form_id_foreign` FOREIGN KEY (`category_form_id`) REFERENCES `category_forms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `cities_state_id_foreign` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `states`
--
ALTER TABLE `states`
  ADD CONSTRAINT `states_country_id_foreign` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD CONSTRAINT `sub_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_wallet`
--
ALTER TABLE `user_wallet`
  ADD CONSTRAINT `user_wallet_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
