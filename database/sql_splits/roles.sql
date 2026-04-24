INSERT INTO `roles` (`id`, `title`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Administrator (can create other users)', NULL, NULL, NULL),
(2, 'Student', NULL, NULL, NULL),
(3, 'Teacher', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `selected_answers`
--

CREATE TABLE `selected_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `ugr` varchar(70) DEFAULT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `exam_id` int(11) NOT NULL,
  `option_id` bigint(20) UNSIGNED DEFAULT NULL,
  `correct` varchar(10) NOT NULL,
  `section` varchar(100) DEFAULT NULL,
  `result_code` varchar(70) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `selected_answers`
--

