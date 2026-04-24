INSERT INTO `purchases` (`id`, `user_id`, `item_id`, `created_at`, `updated_at`) VALUES
(1, 34, 34, '2023-11-09 10:50:35', '2023-11-09 10:50:35'),
(2, 1, 16, '2023-11-09 10:53:09', '2023-11-09 10:53:09'),
(3, 1, 11, '2023-11-09 10:58:26', '2023-11-09 10:58:26'),
(4, 1, 82, '2023-11-09 11:15:53', '2023-11-09 11:15:53'),
(5, 1, 4, '2023-11-10 08:29:01', '2023-11-10 08:29:01'),
(6, 1, 88, '2023-11-10 10:21:56', '2023-11-10 10:21:56'),
(7, 1, 21, '2023-11-11 05:27:29', '2023-11-11 05:27:29');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(10) UNSIGNED NOT NULL,
  `exam_id` int(10) UNSIGNED DEFAULT NULL,
  `teacher_id` int(11) NOT NULL,
  `question_text` text DEFAULT NULL,
  `grade` double(8,2) DEFAULT NULL,
  `department_id` varchar(255) NOT NULL,
  `type` tinyint(1) NOT NULL DEFAULT 1,
  `answer_description` varchar(2500) DEFAULT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `topic_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `questions`
--

