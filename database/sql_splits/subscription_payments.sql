INSERT INTO `subscription_payments` (`id`, `user_id`, `plan_id`, `amount`, `screenshot`, `status`, `admin_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 1, 0.00, 'screenshots/payments/sample_payment_2.jpg', 'rejected', 1, '2026-04-17 03:49:57', '2026-04-09 03:49:57', NULL),
(2, 64, 1, 0.00, 'screenshots/payments/sample_payment_1.jpg', 'rejected', 1, '2026-03-01 04:49:57', '2026-04-05 03:49:57', NULL),
(3, 65, 2, 200.00, 'screenshots/payments/sample_payment_3.jpg', 'pending', NULL, '2026-03-23 03:49:57', '2026-04-06 03:49:57', NULL),
(4, 66, 1, 0.00, 'screenshots/payments/sample_payment_4.jpg', 'approved', 1, '2026-04-22 03:49:57', '2026-04-17 03:49:57', NULL),
(5, 67, 1, 0.00, 'screenshots/payments/sample_payment_2.jpg', 'approved', 1, '2026-03-14 03:49:57', '2026-04-24 03:49:57', NULL),
(6, 78, 1, 0.00, 'screenshots/payments/sample_payment_4.jpg', 'pending', NULL, '2026-04-18 03:49:57', '2026-04-06 03:49:57', NULL),
(7, 79, 1, 0.00, 'screenshots/payments/sample_payment_2.jpg', 'approved', 1, '2026-03-20 03:49:57', '2026-04-22 03:49:57', NULL),
(8, 80, 2, 200.00, 'screenshots/payments/sample_payment_1.jpg', 'approved', 1, '2026-03-27 03:49:57', '2026-03-26 03:49:57', NULL),
(9, 81, 2, 200.00, 'screenshots/payments/sample_payment_4.jpg', 'pending', NULL, '2026-03-08 04:49:58', '2026-03-27 03:49:58', NULL),
(10, 82, 1, 0.00, 'screenshots/payments/sample_payment_3.jpg', 'approved', 1, '2026-03-08 04:49:58', '2026-03-29 03:49:58', NULL),
(11, 83, 1, 0.00, 'screenshots/payments/sample_payment_1.jpg', 'pending', NULL, '2026-03-23 03:49:58', '2026-03-26 03:49:58', NULL),
(12, 84, 1, 0.00, 'screenshots/payments/sample_payment_1.jpg', 'approved', 1, '2026-03-13 03:49:58', '2026-04-19 03:49:58', NULL),
(13, 85, 2, 200.00, 'screenshots/payments/sample_payment_1.jpg', 'approved', 1, '2026-04-24 03:49:58', '2026-04-17 03:49:58', NULL),
(14, 86, 2, 200.00, 'screenshots/payments/sample_payment_2.jpg', 'pending', NULL, '2026-02-28 04:49:58', '2026-04-18 03:49:58', NULL),
(15, 87, 1, 0.00, 'screenshots/payments/sample_payment_3.jpg', 'rejected', 1, '2026-04-21 03:49:58', '2026-04-03 03:49:58', NULL),
(16, 88, 2, 200.00, 'screenshots/payments/sample_payment_3.jpg', 'rejected', 1, '2026-04-21 03:49:58', '2026-04-20 03:49:58', NULL),
(17, 89, 2, 200.00, 'screenshots/payments/sample_payment_4.jpg', 'approved', 1, '2026-04-13 03:49:58', '2026-04-03 03:49:58', NULL),
(18, 90, 2, 200.00, 'screenshots/payments/sample_payment_1.jpg', 'rejected', 1, '2026-04-04 03:49:58', '2026-03-30 03:49:58', NULL),
(19, 91, 1, 0.00, 'screenshots/payments/sample_payment_1.jpg', 'approved', 1, '2026-03-06 04:49:58', '2026-04-08 03:49:58', NULL),
(20, 92, 1, 0.00, 'screenshots/payments/sample_payment_2.jpg', 'approved', 1, '2026-03-21 03:49:58', '2026-04-22 03:49:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `system_analytics`
--

CREATE TABLE `system_analytics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `total_participants` int(11) NOT NULL DEFAULT 0,
  `total_attempts` int(11) NOT NULL DEFAULT 0,
  `completed_attempts` int(11) NOT NULL DEFAULT 0,
  `average_score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `average_accuracy` decimal(5,2) NOT NULL DEFAULT 0.00,
  `new_premium_users` int(11) NOT NULL DEFAULT 0,
  `total_quizzes` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `setting_key` varchar(255) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_settings`
--

