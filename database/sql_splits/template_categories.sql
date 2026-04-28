INSERT INTO `template_categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Business', 'business', 'Professional business presentation templates', '2026-04-25 03:50:04', '2026-04-25 03:50:04'),
(2, 'Education', 'education', 'Educational and academic presentation templates', '2026-04-25 03:50:04', '2026-04-25 03:50:04'),
(3, 'Marketing', 'marketing', 'Marketing and sales presentation templates', '2026-04-25 03:50:04', '2026-04-25 03:50:04'),
(4, 'Technology', 'technology', 'Tech and startup presentation templates', '2026-04-25 03:50:04', '2026-04-25 03:50:04'),
(5, 'Creative', 'creative', 'Creative and artistic presentation templates', '2026-04-25 03:50:04', '2026-04-25 03:50:04'),
(6, 'Finance', 'finance', 'Financial and investment presentation templates', '2026-04-25 03:50:04', '2026-04-25 03:50:04');

-- --------------------------------------------------------

--
-- Table structure for table `template_downloads`
--

CREATE TABLE `template_downloads` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `template_id` bigint(20) UNSIGNED NOT NULL,
  `downloaded_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `topics`
--

CREATE TABLE `topics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `topic_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `topics`
--

