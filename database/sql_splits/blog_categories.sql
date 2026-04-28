INSERT INTO `blog_categories` (`id`, `name`, `slug`, `description`, `telegram_channel_id`, `telegram_channel_username`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Exit Exam Tips', 'exit-exam-tips', 'Essential tips and strategies for passing your exit exams', NULL, NULL, '2026-04-25 03:49:40', '2026-04-25 03:49:40', NULL),
(2, 'Grade 12 Study Materials', 'grade-12-study-materials', 'Comprehensive study materials for Grade 12 students', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(3, 'Scholarship Opportunities', 'scholarship-opportunities', 'Latest scholarship opportunities and application guides', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(4, 'University Entrance Preparation', 'university-entrance-preparation', 'Guides and resources for university entrance exams', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(5, 'Science Subjects', 'science-subjects', 'Study materials for Biology, Physics, and Chemistry', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(6, 'Mathematics', 'mathematics', 'Math problems, formulas, and exam preparation', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(7, 'English Language', 'english-language', 'English language skills and literature resources', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(8, 'Past Exam Questions', 'past-exam-questions', 'Previous years exam questions and answers', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(9, 'Sport', 'sport', 'Latest news and updates from the world of sports', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(10, 'News', 'news', 'Breaking news and current events', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(11, 'Jobs', 'jobs', 'Latest job openings and career opportunities', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(12, 'Science', 'science', 'Scientific discoveries, research, and educational content', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(13, 'Academics', 'academics', 'Academic resources and educational guidance', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(14, 'Healthy', 'healthy', 'Health tips, wellness, and medical advice', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(15, 'Tech Tips', 'tech-tips', 'Useful technology tips, tricks, and tutorials', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(16, 'Finance', 'finance', 'Student financial literacy, budgeting, and loan guides', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(17, 'Exam Tips', 'exam-tips', 'Proven strategies and tips for various academic examinations', NULL, NULL, '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `colleges`
--

CREATE TABLE `colleges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `abbreviation` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `colleges`
--

