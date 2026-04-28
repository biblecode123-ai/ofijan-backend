-- Split from: ofijan (2)_cleaned.sql
-- Table: `tutor_messages`

INSERT INTO `tutor_messages` (`id`, `sender_id`, `receiver_id`, `message`, `is_read`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 64, 3, 'Hi! I saw your profile and I need help with math. Are you available for tutoring?', 1, '2026-04-20 03:49:39', '2026-04-25 03:49:39', NULL),
(2, 3, 64, 'Yes, I am available! I can help you with math. What grade level are you in?', 1, '2026-04-21 03:49:39', '2026-04-25 03:49:39', NULL),
(3, 64, 3, 'I am in grade 9. Can we schedule a session for this weekend?', 0, '2026-04-24 03:49:39', '2026-04-25 03:49:39', NULL),
(4, 65, 3, 'Hello! I noticed you tutor math for grades 6-10. I am in grade 8 and struggling with algebra.', 0, '2026-04-24 15:49:39', '2026-04-25 03:49:39', NULL);;
