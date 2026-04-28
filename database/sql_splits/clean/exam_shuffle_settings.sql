-- Split from: ofijan (2)_cleaned.sql
-- Table: `exam_shuffle_settings`

INSERT INTO `exam_shuffle_settings` (`id`, `exam_id`, `shuffle_questions`, `shuffle_options`, `shuffle_type`, `shuffle_specific_questions`, `enabled`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 1, 'all', '[1,3,5]', 1, 1, '2026-04-24 22:46:57', '2026-04-24 22:46:57', NULL),
(2, 4, 1, 1, 'specific', NULL, 1, 1, '2026-04-24 22:46:57', '2026-04-24 22:46:57', NULL),
(3, 6, 1, 1, 'none', '[1,3,5]', 1, 1, '2026-04-24 22:46:57', '2026-04-24 22:46:57', NULL),
(4, 7, 1, 1, 'all', NULL, 1, 1, '2026-04-24 22:46:57', '2026-04-24 22:46:57', NULL),
(5, 8, 1, 1, 'specific', '[1,3,5]', 1, 1, '2026-04-24 22:46:57', '2026-04-24 22:46:57', NULL);;
