<?php

/*
|--------------------------------------------------------------------------
| Sponsorship ads system
|--------------------------------------------------------------------------
| Delivery, tracking, uploads and retention settings for the ads system
| (advertisers, agreements, campaigns, creatives, placements).
*/

return [

    // Candidate lists per placement are cached this long. Every admin write
    // bumps a version number so changes show within one request.
    'cache_ttl_seconds' => (int) env('ADS_CACHE_TTL', 60),

    // Tracking tokens on served items are valid this long.
    'token_ttl_seconds' => (int) env('ADS_TOKEN_TTL', 86400),

    // Raw ad_events rows older than this are deleted by ads:prune-events.
    // Daily statistics are kept.
    'event_retention_days' => (int) env('ADS_EVENT_RETENTION_DAYS', 90),

    // Default number of items per placement when the request sends no limit
    // and the placement has no maximum_creatives.
    'default_limit' => 5,
    'max_limit' => 10,

    // Priority given to campaigns created by ads:import-legacy (new paid
    // campaigns default to 50, so they come first).
    'legacy_import_priority' => 10,

    // Routes that never show ads (mirrors the website's adPolicy.ts).
    // A path equal to a prefix, or under it, is excluded.
    'excluded_path_prefixes' => [
        '/exam', '/real-exam', '/attempts', '/practice', '/student',
        '/login', '/register', '/auth', '/forgot-password', '/reset-password',
        '/verify-email', '/onboarding', '/admin', '/live', '/play',
        '/short-notes', '/study-plan', '/pricing', '/payment',
    ],
    'excluded_path_patterns' => [
        '#^/leagues/[^/]+/live/?$#',
        '#^/past-papers/(?!department(?:/|$))[^/]+/?$#',
    ],

    // Upload limits in kilobytes and accepted MIME types (checked on content).
    'uploads' => [
        'image_max_kb' => 5120,
        'video_max_kb' => 51200,
        'thumbnail_max_kb' => 2048,
        'logo_max_kb' => 2048,
        'contract_max_kb' => 10240,
        'receipt_max_kb' => 10240,
        'legacy_image_max_kb' => 10240,
        'image_mimes' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
        'video_mimes' => ['video/mp4', 'video/webm', 'video/quicktime'],
        'document_mimes' => [
            'application/pdf', 'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'image/jpeg', 'image/png',
        ],
        'public_disk' => 'public',
        // Contracts and receipts are private and only downloadable by admins.
        'private_disk' => env('ADS_PRIVATE_DISK', 'local'),
    ],

    // Per-minute limits for the public endpoints, keyed by viewer + IP.
    'rate_limits' => [
        'delivery_per_minute' => (int) env('ADS_DELIVERY_RATE', 240),
        'events_per_minute' => (int) env('ADS_EVENTS_RATE', 180),
    ],

    // Trusted reverse proxies (comma separated IPs/CIDRs, or "*"). Unset
    // keeps the previous behaviour (no proxy trusted).
    'trusted_proxies' => env('TRUSTED_PROXIES', env('ADS_TRUSTED_PROXIES')),

    // Legacy placement names used by old clients and the ads table.
    'legacy_placement_map' => [
        'header' => ['site_footer_banner'],
        'sidebar' => ['blog_sidebar'],
        'footer' => ['site_sticky_footer'],
        'content' => ['site_popup', 'site_floating'],
    ],

    'audiences' => [
        ['value' => 'all', 'label' => 'Everyone (except Premium)'],
        ['value' => 'guest', 'label' => 'Guests (not signed in)'],
        ['value' => 'registered_free', 'label' => 'Signed-in free users'],
    ],

    // Seeded by `php artisan ads:seed-placements`.
    'placements' => [
        ['placement_key' => 'site_footer_banner', 'placement_name' => 'Site footer banner', 'description' => 'Banner above the site footer (SiteShell).', 'supported_channels' => ['website'], 'supported_formats' => ['image', 'video', 'text'], 'aspect_ratio' => '8:1', 'recommended_width' => 1200, 'recommended_height' => 150, 'legacy_placement' => 'header', 'is_active' => true, 'maximum_creatives' => 5],
        ['placement_key' => 'site_sticky_footer', 'placement_name' => 'Sticky footer bar', 'description' => 'Fixed bottom bar (728x90 desktop, 320x50 mobile).', 'supported_channels' => ['website'], 'supported_formats' => ['image', 'text'], 'aspect_ratio' => '8:1', 'recommended_width' => 728, 'recommended_height' => 90, 'legacy_placement' => 'footer', 'is_active' => true, 'maximum_creatives' => 3],
        ['placement_key' => 'site_popup', 'placement_name' => 'Site popup', 'description' => 'Popup; at most 1 per viewer per day with a 24h cooldown.', 'supported_channels' => ['website'], 'supported_formats' => ['image', 'video', 'text'], 'aspect_ratio' => '4:3', 'recommended_width' => 800, 'recommended_height' => 600, 'legacy_placement' => 'content', 'is_active' => true, 'maximum_creatives' => 1, 'frequency_cap_daily' => 1, 'cooldown_seconds' => 86400],
        ['placement_key' => 'site_floating', 'placement_name' => 'Floating card', 'description' => 'Floating card for signed-in visitors.', 'supported_channels' => ['website'], 'supported_formats' => ['image', 'text'], 'aspect_ratio' => '1:1', 'recommended_width' => 300, 'recommended_height' => 300, 'legacy_placement' => 'content', 'is_active' => true, 'maximum_creatives' => 1],
        ['placement_key' => 'homepage_top', 'placement_name' => 'Homepage top', 'description' => null, 'supported_channels' => ['website'], 'supported_formats' => ['image', 'video', 'text'], 'aspect_ratio' => '8:1', 'recommended_width' => 1200, 'recommended_height' => 150, 'legacy_placement' => null, 'is_active' => true],
        ['placement_key' => 'homepage_middle', 'placement_name' => 'Homepage middle', 'description' => null, 'supported_channels' => ['website'], 'supported_formats' => ['image', 'video', 'text'], 'aspect_ratio' => '8:1', 'recommended_width' => 1200, 'recommended_height' => 150, 'legacy_placement' => null, 'is_active' => true],
        ['placement_key' => 'homepage_bottom', 'placement_name' => 'Homepage bottom', 'description' => null, 'supported_channels' => ['website'], 'supported_formats' => ['image', 'video', 'text'], 'aspect_ratio' => '8:1', 'recommended_width' => 1200, 'recommended_height' => 150, 'legacy_placement' => null, 'is_active' => true],
        ['placement_key' => 'exit_exam_banner', 'placement_name' => 'Exit exam banner', 'description' => '/exams/exit-exam and /exams/exit-exam/[slug].', 'supported_channels' => ['website', 'android'], 'supported_formats' => ['image', 'text'], 'aspect_ratio' => '8:1', 'recommended_width' => 1200, 'recommended_height' => 150, 'legacy_placement' => null, 'is_active' => true],
        ['placement_key' => 'gat_banner', 'placement_name' => 'GAT banner', 'description' => '/exams/gat.', 'supported_channels' => ['website', 'android'], 'supported_formats' => ['image', 'text'], 'aspect_ratio' => '8:1', 'recommended_width' => 1200, 'recommended_height' => 150, 'legacy_placement' => null, 'is_active' => true],
        ['placement_key' => 'department_banner', 'placement_name' => 'Department banner', 'description' => '/exams/department/[id].', 'supported_channels' => ['website', 'android'], 'supported_formats' => ['image', 'text'], 'aspect_ratio' => '8:1', 'recommended_width' => 1200, 'recommended_height' => 150, 'legacy_placement' => null, 'is_active' => true],
        ['placement_key' => 'blog_sidebar', 'placement_name' => 'Blog sidebar', 'description' => '/blog Promoted column.', 'supported_channels' => ['website'], 'supported_formats' => ['image', 'text'], 'aspect_ratio' => '1:1', 'recommended_width' => 300, 'recommended_height' => 250, 'legacy_placement' => 'sidebar', 'is_active' => true],
        ['placement_key' => 'app_home_banner', 'placement_name' => 'App home banner', 'description' => 'Android; inactive until the app is confirmed.', 'supported_channels' => ['android'], 'supported_formats' => ['image'], 'aspect_ratio' => '6.4:1', 'recommended_width' => 320, 'recommended_height' => 50, 'legacy_placement' => null, 'is_active' => false],
        ['placement_key' => 'app_category_banner', 'placement_name' => 'App category banner', 'description' => 'Android; inactive until the app is confirmed.', 'supported_channels' => ['android'], 'supported_formats' => ['image'], 'aspect_ratio' => '6.4:1', 'recommended_width' => 320, 'recommended_height' => 50, 'legacy_placement' => null, 'is_active' => false],
    ],
];
