INSERT INTO `bsquestions` (`id`, `question_text`, `answers`, `exam_id`, `teacher_id`, `department_id`, `created_at`, `updated_at`) VALUES
(2, '<p>__________________ i unknown so far</p>', '\"[\\\"i don tknow man\\\"]\"', 222, 16, 1, '2025-01-12 13:36:58', '2025-01-12 13:36:58'),
(3, '<p>dfdfddddddddddd</p>', '\"[\\\"fddddddddddddvf\\\"]\"', 274, 16, 1, '2025-09-17 08:53:07', '2025-09-17 08:53:07'),
(4, '<p>efdefdefddfdgfdfdf</p>', '\"[\\\"aws\\\"]\"', 280, 26296, 1, '2025-11-08 08:18:25', '2025-11-08 08:18:25'),
(5, '<p>efdefdefddfdgfdfdf</p>', '\"[\\\"aws\\\"]\"', 280, 26296, 1, '2025-11-08 08:18:25', '2025-11-08 08:18:25');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `colleges`
--

CREATE TABLE `colleges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `abrevation` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `colleges`
--

