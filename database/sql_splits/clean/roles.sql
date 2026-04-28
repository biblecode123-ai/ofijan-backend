-- Split from: ofijan (2)_cleaned.sql
-- Table: `roles`

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', 'Full system access with all permissions', NULL, '2026-04-22 21:24:48', '2026-04-22 21:24:48'),
(2, 'Encoder', 'encoder', 'Can create and manage exam content and questions', NULL, '2026-04-22 21:24:48', '2026-04-22 21:24:48'),
(3, 'Teacher', 'teacher', 'Can manage students and view analytics', NULL, '2026-04-22 21:24:48', '2026-04-22 21:24:48'),
(4, 'Student', 'student', 'Default role for learners', NULL, '2026-04-22 21:24:48', '2026-04-22 21:24:48');;
