INSERT INTO `subscriptions` (`id`, `user_id`, `plan_id`, `start_date`, `end_date`, `status`, `source`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 2, '2026-03-23 20:49:55', '2027-03-23 20:49:55', 'active', 'payment', NULL, '2026-04-25 03:49:55', '2026-04-25 03:49:55', NULL),
(2, 64, 2, '2026-04-12 20:49:55', '2027-04-12 20:49:55', 'active', 'payment', NULL, '2026-04-25 03:49:55', '2026-04-25 03:49:55', NULL),
(3, 65, 2, '2026-04-11 20:49:56', '2027-04-11 20:49:56', 'expired', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(4, 66, 2, '2026-01-30 20:49:56', '2027-01-30 20:49:56', 'active', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(5, 67, 2, '2026-02-12 20:49:56', '2027-02-12 20:49:56', 'active', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(6, 78, 2, '2026-04-21 20:49:56', '2027-04-21 20:49:56', 'active', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(7, 79, 2, '2026-03-20 20:49:56', '2027-03-20 20:49:56', 'active', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(8, 80, 2, '2026-01-26 20:49:56', '2027-01-26 20:49:56', 'cancelled', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(9, 81, 2, '2026-02-10 20:49:56', '2027-02-10 20:49:56', 'active', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(10, 82, 2, '2026-04-10 20:49:56', '2027-04-10 20:49:56', 'active', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(11, 83, 2, '2026-03-25 20:49:56', '2027-03-25 20:49:56', 'active', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(12, 84, 2, '2026-03-09 20:49:56', '2027-03-09 20:49:56', 'cancelled', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(13, 85, 2, '2026-03-01 20:49:56', '2027-03-01 20:49:56', 'active', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(14, 86, 2, '2026-01-27 20:49:56', '2027-01-27 20:49:56', 'active', 'payment', NULL, '2026-04-25 03:49:56', '2026-04-25 03:49:56', NULL),
(15, 87, 2, '2026-04-04 20:49:57', '2027-04-04 20:49:57', 'active', 'payment', NULL, '2026-04-25 03:49:57', '2026-04-25 03:49:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `subscription_payments`
--

CREATE TABLE `subscription_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `screenshot` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscription_payments`
--

