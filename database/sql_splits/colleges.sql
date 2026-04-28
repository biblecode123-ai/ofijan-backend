INSERT INTO `colleges` (`id`, `name`, `abbreviation`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'College of Computing', 'COMP', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(2, 'College of Engineering', 'ENG', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(3, 'College of Agriculture and Natural Science', 'AGRI', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(4, 'College of Natural Science and Computational', 'APSc', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(5, 'College of Social Science and Humanities', 'SScH', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(6, 'College of computing', 'coc', '2026-04-22 21:24:49', '2026-04-22 21:24:49', NULL),
(7, 'College of Education and Behavioral Studies', 'EBS', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(8, 'School of Law', 'Law', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(9, 'College of Medicine', 'MED', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(10, 'College of Business and Economics', 'FBE', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(11, 'College of Health Science', 'HSc', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(12, 'MWU', 'MWU', '2023-12-05 16:24:33', '2023-12-05 16:24:33', NULL),
(13, 'job', 'job', '2026-04-22 21:24:49', '2026-04-22 21:24:49', NULL),
(14, 'Gat', 'gat', '2026-04-22 21:24:49', '2026-04-22 21:24:49', NULL),
(15, 'Grade6', 'g6', '2026-04-22 21:24:49', '2026-04-22 21:24:49', NULL),
(16, 'Grade8', 'g8', '2026-04-22 21:24:49', '2026-04-22 21:24:49', NULL),
(999, 'Miscellaneous / Other', 'MISC', '2026-04-22 21:24:49', '2026-04-22 21:24:49', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `delta_sync_tracking`
--

CREATE TABLE `delta_sync_tracking` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `deleted_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `college_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

