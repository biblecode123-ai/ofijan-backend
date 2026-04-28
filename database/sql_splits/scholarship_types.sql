INSERT INTO `scholarship_types` (`id`, `name`, `type_name`, `description`, `is_active`, `deleted_at`) VALUES
(1, 'Academic Scholarship', 'academic', NULL, 1, NULL),
(2, 'Athletic Scholarship', 'athletic', NULL, 1, NULL),
(3, 'Need-Based Scholarship', 'need_based', NULL, 1, NULL),
(4, 'International Scholarship', 'international', NULL, 1, NULL),
(5, 'STEM Scholarship', 'stem', NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_answers`
--

CREATE TABLE `student_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attempt_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `selected_option` varchar(255) DEFAULT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `points` int(11) DEFAULT NULL,
  `answered_at` timestamp NULL DEFAULT NULL,
  `selected_option_id` bigint(20) UNSIGNED DEFAULT NULL,
  `answer_text` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_answers`
--

