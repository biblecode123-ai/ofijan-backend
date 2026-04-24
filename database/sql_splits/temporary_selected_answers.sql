INSERT INTO `temporary_selected_answers` (`id`, `ugr`, `exam_id`, `question_id`, `option_id`, `correct`, `created_at`, `updated_at`) VALUES
(1, '123RR', 235, 11872, 47247, 0, '2025-02-23 13:31:05', '2025-02-23 13:32:31'),
(2, '123RR', 235, 11938, 47512, 0, '2025-02-23 13:31:36', '2025-02-23 13:32:29'),
(3, '123RR', 235, 11881, 47283, 0, '2025-02-23 13:32:03', '2025-02-23 13:32:28'),
(4, 'UGR/12345/12', 235, 11920, 47441, 0, '2025-02-23 14:40:43', '2025-02-23 14:40:43'),
(5, 'UGR/12345/12', 235, 11920, 47441, 0, '2025-02-23 14:40:43', '2025-02-23 14:40:43'),
(6, 'UGR/12345/12', 235, 11936, 47505, 0, '2025-02-23 14:40:49', '2025-02-23 14:40:49'),
(7, 'UGR/12345/12', 235, 11928, 47473, 0, '2025-02-23 14:40:52', '2025-02-23 14:40:52'),
(8, 'UGR/12345/12', 235, 11860, 47201, 1, '2025-02-23 14:40:54', '2025-02-23 14:40:54');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `result` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `test_answers`
--

CREATE TABLE `test_answers` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `test_id` int(10) UNSIGNED DEFAULT NULL,
  `question_id` int(10) UNSIGNED DEFAULT NULL,
  `correct` tinyint(4) DEFAULT 0,
  `option_id` int(10) UNSIGNED DEFAULT NULL,
  `essay_answer` varchar(255) DEFAULT NULL,
  `given_mark` double(8,2) UNSIGNED DEFAULT NULL,
  `teacher_feedback` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `test_answers`
--

