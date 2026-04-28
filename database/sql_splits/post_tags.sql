INSERT INTO `post_tags` (`id`, `post_id`, `tag_id`, `created_at`, `updated_at`) VALUES
(1, 1, 6, NULL, NULL),
(2, 2, 6, NULL, NULL),
(3, 3, 6, NULL, NULL),
(4, 4, 6, NULL, NULL),
(5, 5, 6, NULL, NULL),
(6, 6, 6, NULL, NULL),
(7, 7, 6, NULL, NULL),
(8, 7, 5, NULL, NULL),
(9, 8, 6, NULL, NULL),
(10, 9, 6, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `exam_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_number` int(11) NOT NULL DEFAULT 0,
  `topic_id` bigint(20) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `instruction` text DEFAULT NULL,
  `question_image` longtext DEFAULT NULL,
  `question_type` enum('multiple_choice','true_false','matching','essay','blank') NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `approved` tinyint(1) NOT NULL DEFAULT 0,
  `explanation` text DEFAULT NULL,
  `answer` text DEFAULT NULL,
  `points` int(11) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

