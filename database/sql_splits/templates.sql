INSERT INTO `templates` (`id`, `title`, `description`, `category_id`, `file_path`, `preview_images`, `is_premium`, `downloads_count`, `created_at`, `updated_at`) VALUES
(1, 'Corporate Annual Report', 'Professional annual report template with charts and graphs', 1, 'templates/business/corporate_annual_report.pptx', '[\"previews\\/business\\/report_1.jpg\",\"previews\\/business\\/report_2.jpg\"]', 1, 438, '2026-04-25 03:50:04', '2026-04-25 03:50:04'),
(2, 'Business Pitch Deck', 'Investor pitch deck template for startups', 1, 'templates/business/pitch_deck.pptx', '[\"previews\\/business\\/pitch_1.jpg\",\"previews\\/business\\/pitch_2.jpg\"]', 1, 43, '2026-04-25 03:50:04', '2026-04-25 03:50:04'),
(3, 'Company Profile', 'Clean company profile presentation template', 1, 'templates/business/company_profile.pptx', '[\"previews\\/business\\/profile_1.jpg\"]', 0, 233, '2026-04-25 03:50:05', '2026-04-25 03:50:05'),
(4, 'Academic Research Presentation', 'Research paper defense template with data visualization', 2, 'templates/education/research_presentation.pptx', '[\"previews\\/education\\/research_1.jpg\",\"previews\\/education\\/research_2.jpg\"]', 1, 168, '2026-04-25 03:50:05', '2026-04-25 03:50:05'),
(5, 'Lesson Plan Template', 'Educational lesson plan presentation for teachers', 2, 'templates/education/lesson_plan.pptx', '[\"previews\\/education\\/lesson_1.jpg\"]', 0, 378, '2026-04-25 03:50:05', '2026-04-25 03:50:05'),
(6, 'Social Media Strategy', 'Social media marketing plan template', 3, 'templates/marketing/social_strategy.pptx', '[\"previews\\/marketing\\/social_1.jpg\",\"previews\\/marketing\\/social_2.jpg\"]', 1, 404, '2026-04-25 03:50:05', '2026-04-25 03:50:05'),
(7, 'Product Launch Campaign', 'Product launch marketing campaign template', 3, 'templates/marketing/product_launch.pptx', '[\"previews\\/marketing\\/launch_1.jpg\",\"previews\\/marketing\\/launch_2.jpg\"]', 1, 361, '2026-04-25 03:50:05', '2026-04-25 03:50:05'),
(8, 'Tech Startup Pitch', 'Technology startup investor presentation', 4, 'templates/technology/startup_pitch.pptx', '[\"previews\\/tech\\/pitch_1.jpg\",\"previews\\/tech\\/pitch_2.jpg\"]', 1, 148, '2026-04-25 03:50:05', '2026-04-25 03:50:05'),
(9, 'Software Demo', 'Software product demonstration template', 4, 'templates/technology/software_demo.pptx', '[\"previews\\/tech\\/demo_1.jpg\"]', 0, 436, '2026-04-25 03:50:05', '2026-04-25 03:50:05'),
(10, 'Portfolio Showcase', 'Creative portfolio presentation template', 5, 'templates/creative/portfolio.pptx', '[\"previews\\/creative\\/portfolio_1.jpg\",\"previews\\/creative\\/portfolio_2.jpg\"]', 1, 153, '2026-04-25 03:50:05', '2026-04-25 03:50:05'),
(11, 'Financial Analysis', 'Financial report and analysis template', 6, 'templates/finance/financial_analysis.pptx', '[\"previews\\/finance\\/finance_1.jpg\",\"previews\\/finance\\/finance_2.jpg\"]', 1, 85, '2026-04-25 03:50:05', '2026-04-25 03:50:05');

-- --------------------------------------------------------

--
-- Table structure for table `template_categories`
--

CREATE TABLE `template_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `template_categories`
--

