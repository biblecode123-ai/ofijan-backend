INSERT INTO `exam_shuffle_settings` (`id`, `exam_id`, `shuffle_questions`, `shuffle_options`, `shuffle_type`, `shuffle_specific_questions`, `enabled`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 1, 'all', '[1,3,5]', 1, 1, '2026-04-24 22:46:57', '2026-04-24 22:46:57', NULL),
(2, 4, 1, 1, 'specific', NULL, 1, 1, '2026-04-24 22:46:57', '2026-04-24 22:46:57', NULL),
(3, 6, 1, 1, 'none', '[1,3,5]', 1, 1, '2026-04-24 22:46:57', '2026-04-24 22:46:57', NULL),
(4, 7, 1, 1, 'all', NULL, 1, 1, '2026-04-24 22:46:57', '2026-04-24 22:46:57', NULL),
(5, 8, 1, 1, 'specific', '[1,3,5]', 1, 1, '2026-04-24 22:46:57', '2026-04-24 22:46:57', NULL);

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
-- Table structure for table `job_preferences`
--

CREATE TABLE `job_preferences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `position` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `min_salary` decimal(12,2) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `categories` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`categories`)),
  `skills` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`skills`)),
  `telegram_id` varchar(255) DEFAULT NULL,
  `telegram_notifications` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leaderboards`
--

CREATE TABLE `leaderboards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `is_premium` tinyint(1) NOT NULL DEFAULT 0,
  `score` decimal(8,2) NOT NULL,
  `correct_answers` int(11) NOT NULL DEFAULT 0,
  `wrong_answers` int(11) NOT NULL DEFAULT 0,
  `skipped_answers` int(11) NOT NULL DEFAULT 0,
  `period_start` date DEFAULT NULL,
  `period_end` date DEFAULT NULL,
  `participation_count` int(11) NOT NULL DEFAULT 1,
  `average_score` decimal(8,2) DEFAULT NULL,
  `total_points` int(11) NOT NULL DEFAULT 0,
  `points_earned` int(11) NOT NULL DEFAULT 0,
  `total_questions` int(11) NOT NULL DEFAULT 0,
  `rank` int(11) NOT NULL,
  `time_taken` int(11) NOT NULL,
  `leaderboard_type` varchar(255) DEFAULT NULL,
  `mode` varchar(255) DEFAULT NULL,
  `accuracy_rate` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `quiz_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leaderboards`
--

