INSERT INTO `colleges` (`id`, `name`, `abrevation`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'College of Computing', 'COMP', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL),
(2, 'College of Engineering', 'ENG', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL),
(3, 'College of Agriculture and Natural Science', 'AGRI', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL),
(4, 'College of Natural Science and Computational', 'APSc', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL),
(5, 'College of Social Science and Humanities', 'SScH', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL),
(7, 'College of Education and Behavioral Studies', 'EBS', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL),
(8, 'School of Law', 'Law', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL),
(9, 'College of Medicine', 'MED', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL),
(10, 'College of Business and Economics', 'FBE', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL),
(11, 'College of Health Science', 'HSc', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL),
(12, 'MWU', 'MWU', '2023-12-05 08:24:33', '2023-12-05 08:24:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` varchar(1111) NOT NULL,
  `context_type` varchar(111) NOT NULL,
  `context_id` varchar(60) NOT NULL,
  `parent_id` varchar(1111) NOT NULL,
  `created_at` date NOT NULL,
  `updated_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `comments`
--

