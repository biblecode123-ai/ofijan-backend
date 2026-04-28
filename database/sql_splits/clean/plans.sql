-- Split from: ofijan (2)_cleaned.sql
-- Table: `plans`

INSERT INTO `plans` (`id`, `name`, `price`, `duration_days`, `trial_type`, `feature_limits`, `has_unlimited_access`, `description`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Free', 0.00, 365, 'time', '\"{\\\"exams_per_day\\\":2,\\\"questions_per_exam\\\":10,\\\"topics_access\\\":3,\\\"scholarship_alerts\\\":true,\\\"download_templates\\\":false,\\\"advanced_analytics\\\":false,\\\"leaderboard_access\\\":true,\\\"ad_free\\\":false}\"', 0, 'Free tier with limited access to exams and features.', 1, '2026-04-25 03:49:55', '2026-04-25 03:49:55', NULL),
(2, 'Premium', 200.00, 365, 'time', NULL, 1, 'Full access to all exams and features for one year.', 1, '2026-04-25 03:49:55', '2026-04-25 03:49:55', NULL);;
