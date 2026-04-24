INSERT INTO `tfquestions` (`id`, `question_text`, `correct`, `exam_id`, `teacher_id`, `department_id`, `created_at`, `updated_at`) VALUES
(8, '<p>what is teh answer of the first true false question</p>', 'True', 222, 16, 1, '2025-01-06 15:04:49', '2025-01-06 15:04:49'),
(9, '<p>dsfsfsfsfsfsfsfsf</p>', 'True', 274, 16, 1, '2025-09-17 08:12:25', '2025-09-17 08:12:25'),
(10, '<p>The Fourth Industrial Revolution (IR 4.0) was driven by steam and water power.</p>', 'False', 280, 26296, 1, '2025-10-27 07:43:56', '2025-10-27 07:43:56'),
(11, '<p>Data science is only concerned with collecting data, not analyzing it.</p>', 'False', 280, 26296, 1, '2025-10-27 07:44:10', '2025-10-27 07:44:10'),
(12, '<p>Structured data follows a pre-defined model and is easy to analyze.</p>', 'True', 280, 26296, 1, '2025-10-27 07:44:34', '2025-10-27 07:44:34'),
(13, '<p>Metadata means “data about data” and provides additional information about other data.</p>', 'True', 280, 26296, 1, '2025-10-27 07:44:47', '2025-10-27 07:44:47'),
(14, '<p>Big Data is described by three main characteristics — Volume, Velocity, and Variety.</p>', 'True', 280, 26296, 1, '2025-10-27 07:44:59', '2025-10-27 07:44:59'),
(15, '<p>sdvssvvgdfvdfdfd</p>', 'True', 280, 26296, 1, '2025-11-08 08:17:08', '2025-11-08 08:17:08'),
(16, '<p><br></p>', 'True', 280, 26296, 1, '2025-11-08 08:17:44', '2025-11-08 08:17:44');

-- --------------------------------------------------------

--
-- Table structure for table `topics`
--

CREATE TABLE `topics` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `teacher_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `dept_id` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(10) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(255) DEFAULT NULL,
  `section` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `payment_status` enum('paid','not_paid') NOT NULL DEFAULT 'not_paid'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `users`
--

