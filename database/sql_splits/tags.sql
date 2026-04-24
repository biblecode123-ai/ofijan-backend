INSERT INTO `tags` (`id`, `title`, `subtopic`, `description`, `reference_id`, `user_id`, `department_id`, `created_at`, `updated_at`) VALUES
(1, 'falacy', 'wechew gud', 'le go', 1, 16, NULL, '2024-02-01 15:12:27', '2024-02-01 15:12:27'),
(2, 'falacy', 'fantacy', 'fancy', 1, NULL, NULL, '2024-02-01 15:12:37', '2024-02-01 15:12:37'),
(3, 'Artificial Intelligence', 'ss', 'sas', 8, NULL, NULL, '2024-03-06 11:35:45', '2024-03-06 11:35:45'),
(4, 'Three-Schema Architecture', 'Database Design', '..', 9, NULL, NULL, '2024-03-10 07:57:42', '2024-03-10 07:57:42'),
(5, 'Computer Programming', 'Programming Languages ', 'Understanding, Applying, Understanding, Remembering', 1, 16, NULL, '2025-01-06 07:19:12', '2025-01-06 07:19:12'),
(6, 'Database Systems', 'Database Systems', 'Understanding, Remembering', 1, 16, NULL, '2025-01-06 07:33:18', '2025-01-06 07:33:18'),
(7, 'Object Oriented Programming ', 'Object Oriented Programming ', 'Understanding, Applying , Remembering', 1, 16, NULL, '2025-01-06 07:35:17', '2025-01-06 07:35:17'),
(8, 'Computer organization and Architecture', 'Computer organization and Architecture', 'Computer organization and Architecture', 1, 16, NULL, '2025-01-06 07:35:58', '2025-01-06 07:35:58'),
(9, 'Data Communication and Computer Networking', 'Data Communication and Computer Networking', 'Data Communication and Computer Networking', 1, 16, NULL, '2025-01-06 07:36:11', '2025-01-06 07:36:11'),
(10, 'Data Structures and Algorithms', 'Data Structures and Algorithms', 'Data Structures and Algorithms', 1, 16, NULL, '2025-01-06 07:36:22', '2025-01-06 07:36:22'),
(11, 'Web programming', 'Web programming', 'Web programming', 1, 16, NULL, '2025-01-06 07:36:35', '2025-01-06 07:36:35'),
(12, 'Operating System', 'Operating System', 'Operating System', 1, 16, NULL, '2025-01-06 07:36:46', '2025-01-06 07:36:46'),
(13, 'Software Engineering', 'Software Engineering', 'Software Engineering', 1, 16, NULL, '2025-01-06 07:36:59', '2025-01-06 07:36:59'),
(14, 'Design and Analysis of Algorithms', 'Design and Analysis of Algorithms', 'Design and Analysis of Algorithms', 1, 16, NULL, '2025-01-06 07:37:14', '2025-01-06 07:37:14'),
(15, 'Introduction to Artificial Intelligence', 'Introduction to Artificial Intelligence', 'Introduction to Artificial Intelligence', 1, 16, NULL, '2025-01-06 07:37:48', '2025-01-06 07:37:48'),
(16, 'Computer Security', 'Computer Security', 'Computer Security', 1, 16, NULL, '2025-01-06 07:38:04', '2025-01-06 07:38:04'),
(17, 'Network and System Administration', 'Network and System Administration', 'Network and System Administration', 1, 16, NULL, '2025-01-06 07:38:18', '2025-01-06 07:38:18'),
(18, 'Automata and Complexity Theory', 'Automata and Complexity Theory', 'Automata and Complexity Theory', 1, 16, NULL, '2025-01-06 07:38:33', '2025-01-06 07:38:33'),
(19, 'Compiler Design', 'Compiler Design', 'Compiler Design', 1, 16, NULL, '2025-01-06 07:38:49', '2025-01-06 07:38:49'),
(20, 'labor ', 'labor ', 'labor ', 11, NULL, NULL, '2025-02-04 11:48:32', '2025-02-04 11:48:32'),
(21, 'd', 'd', 'd', 11, NULL, NULL, '2025-02-04 11:52:23', '2025-02-04 11:52:23'),
(22, 'c', 'dd', 'd', 11, NULL, NULL, '2025-02-04 11:53:19', '2025-02-04 11:53:19'),
(23, 'new', 'new', 'new', 1, 16, NULL, '2025-02-04 12:08:52', '2025-02-04 12:08:52');

-- --------------------------------------------------------

--
-- Table structure for table `temporary_selected_answers`
--

CREATE TABLE `temporary_selected_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ugr` varchar(200) NOT NULL,
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `option_id` bigint(20) UNSIGNED NOT NULL,
  `correct` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `temporary_selected_answers`
--

