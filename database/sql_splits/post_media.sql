INSERT INTO `post_media` (`id`, `post_id`, `media_type`, `media_url`, `caption`, `order`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'image', 'https://example.com/posts/media/post-1-image-0.jpg', 'Featured image for: Breaking: Latest Technology Trends in 2026', 0, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(2, 1, 'file', 'https://example.com/posts/media/post-1-doc-1.pdf', 'Reference material for: Breaking: Latest Technology Trends in 2026', 1, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(3, 1, 'video', 'https://example.com/posts/media/post-1-video-2.mp4', 'Video demonstration for: Breaking: Latest Technology Trends in 2026', 2, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(4, 1, 'image', 'https://example.com/posts/media/post-1-image-3.jpg', 'Featured image for: Breaking: Latest Technology Trends in 2026', 3, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(5, 2, 'video', 'https://example.com/posts/media/post-2-video-0.mp4', 'Video content for: Top 10 High-Paying Jobs in Technology Sector', 0, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(6, 2, 'image', 'https://example.com/posts/media/post-2-image-1.jpg', 'Additional visual content for: Top 10 High-Paying Jobs in Technology Sector', 1, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(7, 2, 'image', 'https://example.com/posts/media/post-2-image-2.jpg', 'Featured image for: Top 10 High-Paying Jobs in Technology Sector', 2, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(8, 3, 'video', 'https://example.com/posts/media/post-3-video-0.mp4', 'Tutorial video related to: Business Strategy: How to Scale Your Startup in 2026', 0, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(9, 3, 'file', 'https://example.com/posts/media/post-3-doc-1.pdf', 'Reference material for: Business Strategy: How to Scale Your Startup in 2026', 1, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(10, 3, 'image', 'https://example.com/posts/media/post-3-image-2.jpg', 'Additional visual content for: Business Strategy: How to Scale Your Startup in 2026', 2, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(11, 4, 'image', 'https://example.com/posts/media/post-4-image-0.jpg', 'Illustration for: Personal Finance Tips: How to Build Wealth in Your 20s', 0, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(12, 4, 'image', 'https://example.com/posts/media/post-4-image-1.jpg', 'Additional visual content for: Personal Finance Tips: How to Build Wealth in Your 20s', 1, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(13, 4, 'video', 'https://example.com/posts/media/post-4-video-2.mp4', 'Video content for: Personal Finance Tips: How to Build Wealth in Your 20s', 2, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(14, 5, 'file', 'https://example.com/posts/media/post-5-doc-0.pdf', 'Supporting document for: Scientific Breakthrough: New Cancer Treatment Shows Promise', 0, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(15, 5, 'file', 'https://example.com/posts/media/post-5-doc-1.pdf', 'Reference material for: Scientific Breakthrough: New Cancer Treatment Shows Promise', 1, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(16, 5, 'file', 'https://example.com/posts/media/post-5-doc-2.pdf', 'Additional resources for: Scientific Breakthrough: New Cancer Treatment Shows Promise', 2, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(17, 6, 'file', 'https://example.com/posts/media/post-6-doc-0.pdf', 'Supporting document for: Research Study: Impact of Remote Work on Productivity', 0, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(18, 6, 'video', 'https://example.com/posts/media/post-6-video-1.mp4', 'Tutorial video related to: Research Study: Impact of Remote Work on Productivity', 1, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(19, 6, 'file', 'https://example.com/posts/media/post-6-doc-2.pdf', 'Supporting document for: Research Study: Impact of Remote Work on Productivity', 2, '2026-04-25 03:49:54', '2026-04-25 03:49:54', NULL),
(20, 7, 'file', 'https://example.com/posts/media/post-7-doc-0.pdf', 'Supporting document for: Exam Preparation: 10 Study Tips That Actually Work', 0, '2026-04-25 03:49:55', '2026-04-25 03:49:55', NULL),
(21, 8, 'image', 'https://example.com/posts/media/post-8-image-0.jpg', 'Illustration for: Breaking: Championship Finals Results 2026', 0, '2026-04-25 03:49:55', '2026-04-25 03:49:55', NULL),
(22, 8, 'file', 'https://example.com/posts/media/post-8-doc-1.pdf', 'Additional resources for: Breaking: Championship Finals Results 2026', 1, '2026-04-25 03:49:55', '2026-04-25 03:49:55', NULL),
(23, 9, 'image', 'https://example.com/posts/media/post-9-image-0.jpg', 'Supporting image 0 for: Top 10 Productivity Apps for 2026', 0, '2026-04-25 03:49:55', '2026-04-25 03:49:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `post_tags`
--

CREATE TABLE `post_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `post_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `post_tags`
--

