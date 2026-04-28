-- Split from: ofijan (2)_cleaned.sql
-- Table: `exam_modes`

INSERT INTO `exam_modes` (`id`, `name`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(5, 'quiz', 'Standard quiz mode - 24 minutes, single attempt, premium only', '2026-04-22 21:24:22', '2026-04-22 21:24:22', NULL),
(6, 'study', 'Relaxed mode for learning — answers are shown after each question.', '2026-04-24 22:46:19', '2026-04-24 22:46:19', NULL),
(7, 'test', 'Classic timed exam — results are revealed at the end.', '2026-04-24 22:46:19', '2026-04-24 22:46:19', NULL),
(8, 'gaming', 'Competitive, streak-based mode for premium users.', '2026-04-24 22:46:19', '2026-04-24 22:46:19', NULL),
(9, 'real_state', 'Password-protected, strictly timed mode that simulates an official exam.', '2026-04-24 22:46:19', '2026-04-24 22:46:19', NULL);;
