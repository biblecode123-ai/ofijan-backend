INSERT INTO `plans` (`id`, `name`, `price`, `duration_days`, `trial_type`, `feature_limits`, `has_unlimited_access`, `description`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Free', 0.00, 365, 'time', '\"{\\\"exams_per_day\\\":2,\\\"questions_per_exam\\\":10,\\\"topics_access\\\":3,\\\"scholarship_alerts\\\":true,\\\"download_templates\\\":false,\\\"advanced_analytics\\\":false,\\\"leaderboard_access\\\":true,\\\"ad_free\\\":false}\"', 0, 'Free tier with limited access to exams and features.', 1, '2026-04-25 03:49:55', '2026-04-25 03:49:55', NULL),
(2, 'Premium', 200.00, 365, 'time', NULL, 1, 'Full access to all exams and features for one year.', 1, '2026-04-25 03:49:55', '2026-04-25 03:49:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `references` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `excerpt` text DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('draft','published','scheduled') DEFAULT 'draft',
  `telegram_sent_at` timestamp NULL DEFAULT NULL,
  `shares_count` int(11) NOT NULL DEFAULT 0,
  `share_platforms` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`share_platforms`)),
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` text DEFAULT NULL,
  `seo_keywords` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

