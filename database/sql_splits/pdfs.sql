INSERT INTO `pdfs` (`id`, `name`, `path`, `department`, `year`, `user_id`, `created_at`, `updated_at`) VALUES
(14, '1707889252_Sociology.pdf', 'pdfs/1707889252_Sociology.pdf', '38', 2015, NULL, '2024-02-14 05:40:52', '2024-02-14 05:40:52'),
(13, '1707884295_Journalism.pdf', 'pdfs/1707884295_Journalism.pdf', '41', 2015, NULL, '2024-02-14 04:18:15', '2024-02-14 04:18:15'),
(15, '1707889339_WaterResourceIE.pdf', 'pdfs/1707889339_WaterResourceIE.pdf', '13', 2015, NULL, '2024-02-14 05:42:19', '2024-02-14 05:42:19'),
(16, '1707889436_Mathematics2015.pdf', 'pdfs/1707889436_Mathematics2015.pdf', '3', 2015, NULL, '2024-02-14 05:43:56', '2024-02-14 05:43:56');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

