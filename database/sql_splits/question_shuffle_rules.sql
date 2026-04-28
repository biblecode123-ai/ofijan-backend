INSERT INTO `question_shuffle_rules` (`id`, `exam_id`, `question_id`, `shuffle_options`, `option_groups`, `keep_correct_position`, `shuffle_notes`, `created_by`, `created_at`, `updated_at`, `deleted_at`, `choice_positions`, `position_constraints`, `shuffle_strategy`, `shuffle_weights`, `position_patterns`, `preserve_relative_order`, `fixed_positions`, `enable_adaptive_shuffling`, `adaptive_rules`) VALUES
(1, 1, 1, 1, NULL, 0, 'Advanced shuffle using random strategy', 1, '2026-04-24 23:30:14', '2026-04-24 23:30:14', NULL, NULL, '{\"0\":{\"is_correct\":false},\"3\":{\"exclude_from_last\":true}}', 'random', NULL, NULL, 0, '{\"101\":0}', 0, NULL),
(2, 1, 2, 1, NULL, 0, 'Advanced shuffle using weighted strategy', 1, '2026-04-24 23:30:15', '2026-04-24 23:30:15', NULL, NULL, '{\"1\":{\"min_position\":1}}', 'weighted', '{\"111\":3,\"112\":2,\"113\":1,\"114\":4}', NULL, 0, NULL, 0, NULL),
(3, 1, 3, 1, NULL, 0, 'Advanced shuffle using pattern strategy', 1, '2026-04-24 23:30:15', '2026-04-24 23:30:15', NULL, NULL, NULL, 'pattern', NULL, '{\"0\":{\"style\":\"bold\"},\"2\":{\"prefix\":\"\\u2605\"}}', 1, NULL, 0, NULL),
(4, 1, 4, 1, NULL, 0, 'Advanced shuffle using fixed strategy', 1, '2026-04-24 23:30:15', '2026-04-24 23:30:15', NULL, '{\"131\":0,\"132\":2,\"133\":null,\"134\":3}', NULL, 'fixed', NULL, NULL, 0, NULL, 0, NULL),
(5, 1, 5, 1, NULL, 0, 'Advanced shuffle using random strategy', 1, '2026-04-24 23:30:15', '2026-04-24 23:30:15', NULL, NULL, '{\"0\":{\"is_correct\":false},\"3\":{\"exclude_from_last\":true}}', 'random', NULL, NULL, 0, '{\"141\":0}', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `question_stats`
--

CREATE TABLE `question_stats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `total_attempts` int(11) NOT NULL DEFAULT 0,
  `correct_answers` int(11) NOT NULL DEFAULT 0,
  `wrong_answers` int(11) NOT NULL DEFAULT 0,
  `skipped_answers` int(11) NOT NULL DEFAULT 0,
  `average_score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `unique_users_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `difficulty_index` decimal(5,4) NOT NULL DEFAULT 0.0000,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_stats`
--

