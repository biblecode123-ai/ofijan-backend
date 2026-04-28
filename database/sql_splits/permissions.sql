INSERT INTO `permissions` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Manage Users', 'manage_users', 'Create, edit, delete and manage user accounts', '2026-04-24 22:45:04', '2026-04-24 22:45:04'),
(2, 'Create Questions', 'create_questions', 'Create and manage exam questions', '2026-04-24 22:45:05', '2026-04-24 22:45:05'),
(3, 'Create Exams', 'create_exams', 'Create and manage exams', '2026-04-24 22:45:05', '2026-04-24 22:45:05'),
(4, 'View Analytics', 'view_analytics', 'View student performance and analytics', '2026-04-24 22:45:06', '2026-04-24 22:45:06'),
(5, 'Publish Posts', 'publish_posts', 'Publish blog posts and social content', '2026-04-24 22:45:07', '2026-04-24 22:45:07'),
(6, 'Manage Scholarships', 'manage_scholarships', 'Create and manage scholarship listings', '2026-04-24 22:45:08', '2026-04-24 22:45:08'),
(7, 'Take Exams', 'take_exams', 'Take exams and view results', '2026-04-24 22:45:09', '2026-04-24 22:45:09'),
(8, 'Manage Settings', 'manage_settings', 'Manage system settings and configurations', '2026-04-24 22:45:09', '2026-04-24 22:45:09');

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

