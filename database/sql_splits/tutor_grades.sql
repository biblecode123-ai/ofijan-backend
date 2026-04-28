INSERT INTO `tutor_grades` (`id`, `tutor_profile_id`, `grade_level`, `hourly_rate`, `is_negotiable`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 6, 25.00, 0, '2026-04-25 03:49:39', '2026-04-25 03:49:39', NULL),
(2, 1, 7, 25.00, 0, '2026-04-25 03:49:39', '2026-04-25 03:49:39', NULL),
(3, 1, 8, 30.00, 1, '2026-04-25 03:49:39', '2026-04-25 03:49:39', NULL),
(4, 1, 9, 35.00, 0, '2026-04-25 03:49:39', '2026-04-25 03:49:39', NULL),
(5, 1, 10, 40.00, 1, '2026-04-25 03:49:39', '2026-04-25 03:49:39', NULL),
(6, 2, 9, 30.00, 0, '2026-04-25 03:49:39', '2026-04-25 03:49:39', NULL),
(7, 2, 10, 35.00, 0, '2026-04-25 03:49:39', '2026-04-25 03:49:39', NULL),
(8, 2, 11, 40.00, 1, '2026-04-25 03:49:39', '2026-04-25 03:49:39', NULL),
(9, 2, 12, 45.00, 0, '2026-04-25 03:49:39', '2026-04-25 03:49:39', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tutor_messages`
--

CREATE TABLE `tutor_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `receiver_id` bigint(20) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tutor_messages`
--

