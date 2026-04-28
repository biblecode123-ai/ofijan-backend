INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'Full system access with all permissions', NULL, '2026-04-22 21:24:48', '2026-04-22 21:24:48'),
(2, 'Encoder', 'encoder', 'Can create and manage exam content and questions', NULL, '2026-04-22 21:24:48', '2026-04-22 21:24:48'),
(3, 'Teacher', 'teacher', 'Can manage students and view analytics', NULL, '2026-04-22 21:24:48', '2026-04-22 21:24:48'),
(4, 'Student', 'student', 'Default role for learners', NULL, '2026-04-22 21:24:48', '2026-04-22 21:24:48');

-- --------------------------------------------------------

--
-- Table structure for table `scholarships`
--

CREATE TABLE `scholarships` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `study_field` varchar(255) DEFAULT NULL,
  `scholarship_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `country` varchar(255) NOT NULL,
  `target_countries` text DEFAULT NULL,
  `deadline` date NOT NULL,
  `application_link` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `amount` decimal(12,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT 'USD',
  `status` varchar(20) DEFAULT 'active',
  `telegram_sent_at` timestamp NULL DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(255) DEFAULT NULL,
  `education_level` varchar(50) DEFAULT NULL,
  `is_fully_funded` tinyint(1) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `scholarships`
--

