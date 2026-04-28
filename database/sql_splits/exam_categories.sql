INSERT INTO `exam_categories` (`id`, `name`, `slug`, `description`, `time_limit_minutes`, `has_countdown`, `countdown_type`, `is_real_exam`, `encrypted_name`, `encrypted_description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Grade 6', 'grade-6', 'Grade 6 category', NULL, 0, NULL, 0, NULL, NULL, '2026-04-24 22:46:15', '2026-04-24 22:46:15', NULL),
(2, 'Grade 8', 'grade-8', 'Grade 8 category', NULL, 0, NULL, 0, NULL, NULL, '2026-04-24 22:46:15', '2026-04-24 22:46:15', NULL),
(3, 'Grade 12-natural', 'grade-12', 'Grade 12-natural category', NULL, 0, NULL, 0, NULL, NULL, '2026-04-24 22:46:15', '2026-04-24 22:46:16', NULL),
(4, 'COC', 'coc', 'COC category', NULL, 0, NULL, 0, NULL, NULL, '2026-04-24 22:46:16', '2026-04-24 22:46:16', NULL),
(5, 'Exit Exam', 'exit-exam', 'Exit Exam category', NULL, 0, NULL, 0, NULL, NULL, '2026-04-24 22:46:16', '2026-04-24 22:46:16', NULL),
(6, 'Job Exam', 'job-exam', 'Job Exam category', NULL, 0, NULL, 0, NULL, NULL, '2026-04-24 22:46:16', '2026-04-24 22:46:16', NULL),
(7, 'GAT', 'gat', 'GAT category', NULL, 0, NULL, 0, NULL, NULL, '2026-04-24 22:46:16', '2026-04-24 22:46:16', NULL),
(8, 'Real Exam', 'real-exam', 'Real Exam category', NULL, 0, NULL, 0, NULL, NULL, '2026-04-24 22:46:17', '2026-04-24 22:46:17', NULL),
(9, 'Quiz', 'quiz', 'Quiz category', NULL, 0, NULL, 0, NULL, NULL, '2026-04-24 22:46:18', '2026-04-24 22:46:18', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `exam_modes`
--

CREATE TABLE `exam_modes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_modes`
--

