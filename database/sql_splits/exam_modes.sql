INSERT INTO `exam_modes` (`id`, `name`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(5, 'quiz', 'Standard quiz mode - 24 minutes, single attempt, premium only', '2026-04-22 21:24:22', '2026-04-22 21:24:22', NULL),
(6, 'study', 'Relaxed mode for learning — answers are shown after each question.', '2026-04-24 22:46:19', '2026-04-24 22:46:19', NULL),
(7, 'test', 'Classic timed exam — results are revealed at the end.', '2026-04-24 22:46:19', '2026-04-24 22:46:19', NULL),
(8, 'gaming', 'Competitive, streak-based mode for premium users.', '2026-04-24 22:46:19', '2026-04-24 22:46:19', NULL),
(9, 'real_state', 'Password-protected, strictly timed mode that simulates an official exam.', '2026-04-24 22:46:19', '2026-04-24 22:46:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `exam_shuffle_settings`
--

CREATE TABLE `exam_shuffle_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `shuffle_questions` tinyint(1) NOT NULL DEFAULT 0,
  `shuffle_options` tinyint(1) NOT NULL DEFAULT 0,
  `shuffle_type` enum('all','specific','none') NOT NULL DEFAULT 'none',
  `shuffle_specific_questions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`shuffle_specific_questions`)),
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_shuffle_settings`
--

