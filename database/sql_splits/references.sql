INSERT INTO `references` (`id`, `title`, `description`, `url`, `type`, `author`, `publication_date`, `user_id`, `department_id`, `created_at`, `updated_at`) VALUES
(1, 'Java cook book', 'A complete java tutorial', 'www.java.com/documentation', 'Journal', 'Dietel', '2020-01-28', 16, 1, '2023-12-28 13:45:34', '2023-12-28 13:45:34'),
(2, 'java ye', NULL, NULL, 'book', NULL, NULL, NULL, NULL, '2024-02-01 14:13:55', '2024-02-01 14:13:55'),
(3, 'hi', 'male', 'lo.com.com', 'Book', 'million sime', '2024-02-22', NULL, NULL, '2024-02-01 14:22:32', '2024-02-01 14:22:32'),
(4, 'java', 'jaba', 'www.java.com', 'Book', 'million sime', '2024-02-01', NULL, NULL, '2024-02-01 15:05:15', '2024-02-01 15:05:15'),
(5, 'hi male', 'hi male lo', 'www.java.com', 'Website', 'million sime', '2024-02-03', NULL, NULL, '2024-02-03 14:31:22', '2024-02-03 14:31:22'),
(6, 'khuulee', 'oromop', 'lo.com.com', 'Journal', 'million sime', '2024-02-03', 16, 1, '2024-02-03 14:34:34', '2024-02-03 14:34:34'),
(7, 'hi', 'hi', 'lo.com.com', 'Journal', NULL, '2024-02-10', NULL, NULL, '2024-02-29 12:01:42', '2024-02-29 12:01:42'),
(8, 'AI', NULL, NULL, 'Book', NULL, NULL, 3, 53, '2024-03-06 11:35:18', '2024-03-06 11:35:18'),
(9, 'Three-Schema Architecture', '...', 'https://ofijan.com/blog/General/What%20is%20Three-Schema%20Architecture%20in%20Database%20Design/full', 'Website', 'Million Sime', '2024-03-10', 3, 53, '2024-03-10 07:57:11', '2024-03-10 07:57:11'),
(10, 'Process Synchronization', '..', 'https://ofijan.com/blog/Education/Process%20Synchronization/full', 'Website', 'Million Sime', '2024-03-10', 3, 53, '2024-03-10 08:41:48', '2024-03-10 08:41:48'),
(11, 'c', 'c', 'c', 'Book', 'Adugna Ketema', '2025-02-04', 20314, 32, '2025-02-04 11:48:15', '2025-02-04 11:48:15'),
(12, 'Duta', NULL, NULL, 'Book', 'Adugna Ketema', '1994-02-08', 20314, 32, '2025-02-04 12:11:12', '2025-02-04 12:11:12');

-- --------------------------------------------------------

--
-- Table structure for table `reference_tag`
--

CREATE TABLE `reference_tag` (
  `reference_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `request_retake`
--

CREATE TABLE `request_retake` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `exam_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `correct` varchar(255) DEFAULT NULL,
  `answered` int(11) NOT NULL,
  `date` datetime DEFAULT NULL,
  `question_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `results`
--

