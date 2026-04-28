INSERT INTO `tutor_messages` (`id`, `sender_id`, `receiver_id`, `message`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 64, 3, 'Hi! I saw your profile and I need help with math. Are you available for tutoring?', 1, '2026-04-20 03:49:39', '2026-04-25 03:49:39', NULL),
(2, 3, 64, 'Yes, I am available! I can help you with math. What grade level are you in?', 1, '2026-04-21 03:49:39', '2026-04-25 03:49:39', NULL),
(3, 64, 3, 'I am in grade 9. Can we schedule a session for this weekend?', 0, '2026-04-24 03:49:39', '2026-04-25 03:49:39', NULL),
(4, 65, 3, 'Hello! I noticed you tutor math for grades 6-10. I am in grade 8 and struggling with algebra.', 0, '2026-04-24 15:49:39', '2026-04-25 03:49:39', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tutor_profiles`
--

CREATE TABLE `tutor_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `bio` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tutor_profiles`
--

