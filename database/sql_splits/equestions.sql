INSERT INTO `equestions` (`id`, `question_text`, `exam_id`, `teacher_id`, `department_id`, `created_at`, `updated_at`) VALUES
(1, '<p>Explain briefly about Biology</p>', 222, 16, 1, '2025-01-07 09:29:22', '2025-01-07 09:29:22'),
(2, '<p>dffffffdfdfdfdfd</p>', 274, 16, 1, '2025-09-17 08:53:28', '2025-09-17 08:53:28'),
(3, '<p>fdfdfadfadfdafaf</p>', 280, 26296, 1, '2025-11-08 08:18:38', '2025-11-08 08:18:38');

-- --------------------------------------------------------

--
-- Table structure for table `essay_answers`
--

CREATE TABLE `essay_answers` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `questionEssay_id` int(10) UNSIGNED NOT NULL,
  `given_mark` double(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` int(10) UNSIGNED NOT NULL,
  `department_id` int(10) UNSIGNED NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `exam_name` varchar(255) NOT NULL,
  `description` varchar(1111) DEFAULT NULL,
  `exam_type` varchar(255) DEFAULT NULL,
  `exam_date` date DEFAULT NULL,
  `exam_duration` varchar(255) NOT NULL,
  `exam_grade` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `exam_password` varchar(250) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `exams`
--

