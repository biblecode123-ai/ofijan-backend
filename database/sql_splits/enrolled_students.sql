INSERT INTO `enrolled_students` (`id`, `name`, `institution_id`, `exam_id`, `section`, `exam_password`, `submitted`, `mac_address`, `enrollment_time`, `created_at`, `updated_at`) VALUES
(1, 'mil', '123456', '236', 'B', '123', 0, NULL, '2025-02-14 02:01:28', '2025-02-14 02:01:28', '2025-02-14 02:01:28'),
(2, 'sdfs', '5253', '235', 'E', '123456', 0, NULL, '2025-02-14 02:20:20', '2025-02-14 02:20:20', '2025-02-14 02:20:20'),
(3, 'jhj', '67', '235', 'B', '123456', 1, NULL, '2025-02-14 02:50:02', '2025-02-14 02:50:02', '2025-02-23 13:56:31'),
(4, 'hi', '45', '235', 'C', '123456', 0, NULL, '2025-02-14 03:18:43', '2025-02-14 03:18:43', '2025-02-14 03:18:43'),
(5, 'test', '12', '235', 'B', '123456', 0, NULL, '2025-02-14 03:24:32', '2025-02-14 03:24:32', '2025-02-14 03:24:32'),
(6, 'Million Sime', '1212', '235', 'A', '123456', 0, NULL, '2025-02-23 07:58:04', '2025-02-23 07:58:04', '2025-02-23 07:58:04'),
(7, 'dgfdfg', 'DGFDFGDFGD', '235', 'B', '123456', 0, NULL, '2025-02-23 08:14:53', '2025-02-23 08:14:53', '2025-02-23 08:14:53'),
(8, 'KEBEDE', 'GUTA', '235', 'B', '123456', 0, NULL, '2025-02-23 08:32:26', '2025-02-23 08:32:26', '2025-02-23 08:32:26'),
(9, 'fdsfsd', 'SFSDFS', '235', 'B', '123456', 0, NULL, '2025-02-23 12:01:59', '2025-02-23 12:01:59', '2025-02-23 12:01:59'),
(10, 'mil', '123RR', '235', 'C', '123456', 0, NULL, '2025-02-23 13:28:45', '2025-02-23 13:28:45', '2025-02-23 13:28:45'),
(11, 'werkalemahu abduljebar gobeze', 'UGR/12345/12', '235', '1', '123456', 1, NULL, '2025-02-23 14:33:57', '2025-02-23 14:33:57', '2025-02-23 15:17:02');

-- --------------------------------------------------------

--
-- Table structure for table `enrolment_and_results`
--

CREATE TABLE `enrolment_and_results` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) NOT NULL,
  `exam_id` int(10) NOT NULL,
  `institution_Id` int(10) NOT NULL,
  `final_result` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `equestions`
--

CREATE TABLE `equestions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `exam_id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `department_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `equestions`
--

