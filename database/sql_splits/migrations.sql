INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_resets_table', 1),
(2, '2016_11_22_155331_create_roles_table', 1),
(3, '2016_11_22_155331_create_users_table', 1),
(4, '2016_11_22_155332_create_user_actions_table', 1),
(5, '2016_11_22_160552_create_topics_table', 1),
(6, '2016_11_22_160943_create_questions_table', 1),
(7, '2016_11_22_161439_create_questions_options_table', 1),
(8, '2016_11_23_140354_create_results_table', 1),
(9, '2016_11_28_161439_create_tests_table', 1),
(10, '2016_11_28_161440_create_test_answers_table', 1),
(11, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(12, '2020_05_15_003532_create_question_essay_table', 1),
(13, '2020_05_15_103625_create_exams_table', 1),
(14, '2020_05_15_103701_create_marks_table', 1),
(15, '2020_05_15_105031_create_essay_answers_table', 1),
(16, '2020_05_18_110224_create_attendencs_1_table', 1),
(17, '2023_01_19_164143_create_departments_table', 1),
(18, '2023_01_19_174400_create_courses_table', 1),
(19, '2023_01_20_053115_create_products_table', 1),
(20, '2023_01_21_173325_add_department_id', 1),
(21, '2023_01_25_091435_departments', 1),
(22, '2023_04_05_133211_create_add_studs_table', 1),
(23, '2023_04_08_123752_create_colleges_table', 1),
(24, '2005_01_21_123319_add_payment_status_to_users_table', 2),
(25, '2004_02_14_014208_create_enrolled_students_table', 3),
(26, '0000_00_00_000000_create_websockets_statistics_entries_table', 4),
(27, '0000_00_00_000000_rename_statistics_counters', 4);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pdfs`
--

CREATE TABLE `pdfs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `year` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `pdfs`
--

