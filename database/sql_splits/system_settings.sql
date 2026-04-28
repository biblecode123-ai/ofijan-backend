INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'guest_question_limit', '10', 'Max questions a guest user can view per exam', NULL, '2026-04-25 03:50:02', NULL),
(2, 'non_premium_question_limit', '20', 'Max questions a free registered user can view per exam', NULL, '2026-04-25 03:50:02', NULL),
(3, 'guest_exam_limit_per_day', '3', 'Max exams a guest can attempt per day', NULL, '2026-04-25 03:50:02', NULL),
(4, 'non_premium_exam_limit_per_day', '5', 'Max exams a free registered user can attempt per day', NULL, '2026-04-25 03:50:02', NULL),
(5, 'app_name_custom', 'Ofijan', 'Custom display name of the application', '2026-04-25 03:50:02', '2026-04-25 03:50:02', NULL),
(6, 'app_version', '1.0.0', 'Current application version', '2026-04-25 03:50:02', '2026-04-25 03:50:02', NULL),
(7, 'maintenance_mode', 'false', 'Put the application in maintenance mode', '2026-04-25 03:50:03', '2026-04-25 03:50:03', NULL),
(8, 'allow_registration', 'true', 'Allow new user registrations', '2026-04-25 03:50:03', '2026-04-25 03:50:03', NULL),
(9, 'contact_email', 'support@ofijan.com', 'Support contact email', '2026-04-25 03:50:03', '2026-04-25 03:50:03', NULL),
(10, 'contact_phone', '+251900000000', 'Support contact phone number', '2026-04-25 03:50:03', '2026-04-25 03:50:03', NULL),
(11, 'premium_monthly_price', '99', 'Price for monthly premium subscription (ETB)', '2026-04-25 03:50:03', '2026-04-25 03:50:03', NULL),
(12, 'premium_yearly_price', '799', 'Price for yearly premium subscription (ETB)', '2026-04-25 03:50:03', '2026-04-25 03:50:03', NULL),
(13, 'default_exam_time_limit', '60', 'Default exam duration in minutes', '2026-04-25 03:50:03', '2026-04-25 03:50:03', NULL),
(14, 'show_answers_after_exam', 'true', 'Show correct answers to students after exam is completed', '2026-04-25 03:50:03', '2026-04-25 03:50:03', NULL),
(15, 'leaderboard_enabled', 'true', 'Enable/disable the public leaderboard', '2026-04-25 03:50:03', '2026-04-25 03:50:03', NULL),
(16, 'telegram_bot_enabled', 'true', 'Enable Telegram bot notifications', '2026-04-25 03:50:03', '2026-04-25 03:50:03', NULL),
(17, 'telegram_channel', '@ofijan_official', 'Official Telegram channel handle', '2026-04-25 03:50:04', '2026-04-25 03:50:04', NULL),
(18, 'meta_description', 'Ofijan — Ethiopia\'s #1 exam preparation platform.', 'Default meta description for SEO', '2026-04-25 03:50:04', '2026-04-25 03:50:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

