INSERT INTO `tutor_profiles` (`id`, `student_id`, `bio`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 'Experienced math tutor with 5 years of teaching experience. I love helping students understand complex concepts.', 'active', '2026-04-25 03:49:38', '2026-04-25 03:49:38', NULL),
(2, 64, 'Science enthusiast specializing in physics and chemistry. Patient and dedicated to student success.', 'active', '2026-04-25 03:49:38', '2026-04-25 03:49:38', NULL),
(3, 65, 'English literature graduate. Helps students improve writing and comprehension skills.', 'inactive', '2026-04-25 03:49:38', '2026-04-25 03:49:38', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_premium` tinyint(1) NOT NULL DEFAULT 0,
  `premium_expires_at` timestamp NULL DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified` tinyint(1) NOT NULL DEFAULT 0,
  `telegram_username` varchar(255) DEFAULT NULL,
  `telegram_chat_id` varchar(255) DEFAULT NULL,
  `telegram_user_id` varchar(255) DEFAULT NULL,
  `telegram_link_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

