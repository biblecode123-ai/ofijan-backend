INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Mathematics', 'mathematics', '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(2, 'Biology', 'biology', '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(3, 'Physics', 'physics', '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(4, 'Chemistry', 'chemistry', '2026-04-25 03:49:41', '2026-04-25 03:49:41', NULL),
(5, 'Exam Strategy', 'exam-strategy', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL),
(6, 'Study Tips', 'study-tips', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL),
(7, 'Scholarship', 'scholarship', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL),
(8, 'University', 'university', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL),
(9, 'Grade 12', 'grade-12', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL),
(10, 'Past Papers', 'past-papers', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL),
(11, 'Practice Questions', 'practice-questions', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL),
(12, 'Time Management', 'time-management', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL),
(13, 'English', 'english', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL),
(14, 'Essay Writing', 'essay-writing', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL),
(15, 'Revision', 'revision', '2026-04-25 03:49:42', '2026-04-25 03:49:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `teacher_students`
--

CREATE TABLE `teacher_students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `telegram_scholarship_notifications`
--

CREATE TABLE `telegram_scholarship_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `scholarship_id` bigint(20) UNSIGNED NOT NULL,
  `scholarship_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notification_type` enum('new_scholarship','deadline_reminder','deadline_alert','application_reminder','status_update','promotional') NOT NULL,
  `message_template` text NOT NULL,
  `custom_message` text DEFAULT NULL,
  `target_audience` enum('all','subscribed','specific_users','by_preference','by_type') NOT NULL,
  `target_user_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`target_user_ids`)),
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `priority` enum('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
  `status` enum('pending','sent','failed','cancelled') NOT NULL DEFAULT 'pending',
  `sent_by` bigint(20) UNSIGNED NOT NULL,
  `include_scholarship_details` tinyint(1) NOT NULL DEFAULT 1,
  `include_deadline_info` tinyint(1) NOT NULL DEFAULT 1,
  `include_application_link` tinyint(1) NOT NULL DEFAULT 1,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `telegram_scholarship_notifications`
--

