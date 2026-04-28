INSERT INTO `question_images` (`id`, `question_id`, `image_url`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, '/images/questions/poem-analysis-1.jpg', '2026-04-22 21:34:16', '2026-04-22 21:34:16', NULL),
(2, 1, '/images/questions/poem-analysis-2.jpg', '2026-04-22 21:34:16', '2026-04-22 21:34:16', NULL),
(3, 5, '/images/questions/math-problem-1.png', '2026-04-22 21:34:16', '2026-04-22 21:34:16', NULL),
(4, 15, '/images/questions/graph-analysis.png', '2026-04-22 21:34:16', '2026-04-22 21:34:16', NULL),
(5, 1, '/images/questions/poem-analysis-1.jpg', '2026-04-24 19:02:27', '2026-04-24 19:02:27', NULL),
(6, 1, '/images/questions/poem-analysis-2.jpg', '2026-04-24 19:02:27', '2026-04-24 19:02:27', NULL),
(7, 5, '/images/questions/math-problem-1.png', '2026-04-24 19:02:27', '2026-04-24 19:02:27', NULL),
(8, 15, '/images/questions/graph-analysis.png', '2026-04-24 19:02:27', '2026-04-24 19:02:27', NULL),
(9, 25, '/images/questions/diagram-label.png', '2026-04-24 19:02:27', '2026-04-24 19:02:27', NULL),
(10, 1, '/images/questions/poem-analysis-1.jpg', '2026-04-24 19:04:32', '2026-04-24 19:04:32', NULL),
(11, 1, '/images/questions/poem-analysis-2.jpg', '2026-04-24 19:04:32', '2026-04-24 19:04:32', NULL),
(12, 5, '/images/questions/math-problem-1.png', '2026-04-24 19:04:32', '2026-04-24 19:04:32', NULL),
(13, 15, '/images/questions/graph-analysis.png', '2026-04-24 19:04:32', '2026-04-24 19:04:32', NULL),
(14, 25, '/images/questions/diagram-label.png', '2026-04-24 19:04:32', '2026-04-24 19:04:32', NULL),
(15, 1, '/images/questions/poem-analysis-1.jpg', '2026-04-24 19:06:33', '2026-04-24 19:06:33', NULL),
(16, 1, '/images/questions/poem-analysis-2.jpg', '2026-04-24 19:06:33', '2026-04-24 19:06:33', NULL),
(17, 5, '/images/questions/math-problem-1.png', '2026-04-24 19:06:34', '2026-04-24 19:06:34', NULL),
(18, 15, '/images/questions/graph-analysis.png', '2026-04-24 19:06:34', '2026-04-24 19:06:34', NULL),
(19, 25, '/images/questions/diagram-label.png', '2026-04-24 19:06:34', '2026-04-24 19:06:34', NULL),
(20, 1, '/images/questions/poem-analysis-1.jpg', '2026-04-24 19:16:30', '2026-04-24 19:16:30', NULL),
(21, 1, '/images/questions/poem-analysis-2.jpg', '2026-04-24 19:16:30', '2026-04-24 19:16:30', NULL),
(22, 5, '/images/questions/math-problem-1.png', '2026-04-24 19:16:30', '2026-04-24 19:16:30', NULL),
(23, 15, '/images/questions/graph-analysis.png', '2026-04-24 19:16:30', '2026-04-24 19:16:30', NULL),
(24, 25, '/images/questions/diagram-label.png', '2026-04-24 19:16:31', '2026-04-24 19:16:31', NULL),
(25, 1, '/images/questions/poem-analysis-1.jpg', '2026-04-24 23:30:12', '2026-04-24 23:30:12', NULL),
(26, 1, '/images/questions/poem-analysis-2.jpg', '2026-04-24 23:30:13', '2026-04-24 23:30:13', NULL),
(27, 5, '/images/questions/math-problem-1.png', '2026-04-24 23:30:13', '2026-04-24 23:30:13', NULL),
(28, 15, '/images/questions/graph-analysis.png', '2026-04-24 23:30:13', '2026-04-24 23:30:13', NULL),
(29, 25, '/images/questions/diagram-label.png', '2026-04-24 23:30:13', '2026-04-24 23:30:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `question_options`
--

CREATE TABLE `question_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `option_label` char(1) DEFAULT NULL,
  `option_text` text NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_options`
--

