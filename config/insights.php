<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Student Insights feature flags
    |--------------------------------------------------------------------------
    |
    | Each new insight feature is gated behind a switch so it can be turned
    | on or off without a code change. Defaults are off until a phase is
    | approved and verified.
    |
    */
    'enabled' => env('INSIGHTS_ENABLED', false),

    'features' => [
        'capture' => env('INSIGHTS_CAPTURE_ENABLED', true),
        'mastery' => env('INSIGHTS_MASTERY_ENABLED', false),
        'coverage' => env('INSIGHTS_COVERAGE_ENABLED', false),
        'readiness' => env('INSIGHTS_READINESS_ENABLED', false),
        'bloom' => env('INSIGHTS_BLOOM_ENABLED', false),
        'difficulty' => env('INSIGHTS_DIFFICULTY_ENABLED', false),
        'mistakes' => env('INSIGHTS_MISTAKES_ENABLED', false),
        'recommendations' => env('INSIGHTS_RECOMMENDATIONS_ENABLED', false),
        'weekly_reports' => env('INSIGHTS_WEEKLY_REPORTS_ENABLED', false),
        'weekly_reports_telegram_delivery' => env('INSIGHTS_WEEKLY_REPORTS_TELEGRAM_DELIVERY_ENABLED', false),
        'weekly_reports_cms_monitoring' => env('INSIGHTS_WEEKLY_REPORTS_CMS_MONITORING_ENABLED', false),
        'telegram_delivery' => env('INSIGHTS_TELEGRAM_DELIVERY_ENABLED', false),
        'daily_challenge' => env('INSIGHTS_DAILY_CHALLENGE_ENABLED', false),
        'study_plan_analytics' => env('INSIGHTS_STUDY_PLAN_ANALYTICS_ENABLED', false),
        'goals' => env('INSIGHTS_GOALS_ENABLED', false),
        'engagement_reminders' => env('INSIGHTS_ENGAGEMENT_REMINDERS_ENABLED', false),
        'peer_comparison' => env('INSIGHTS_PEER_COMPARISON_ENABLED', false),
        'consented_exam_results' => env('INSIGHTS_CONSENTED_EXAM_RESULTS_ENABLED', false),
    ],

    'telegram' => [
        'challenge_expiry_hours' => (int) env('INSIGHTS_CHALLENGE_EXPIRY_HOURS', 24),
    ],

    /*
    |--------------------------------------------------------------------------
    | Calculation thresholds (single source of truth)
    |--------------------------------------------------------------------------
    */
    'thresholds' => [
        'mastery_min_questions' => 10,
        'difficulty_min_first_attempts' => (int) env('INSIGHTS_DIFFICULTY_MIN_FIRST_ATTEMPTS', 30),
        'peer_min_students' => 20,
        'trend_min_weeks' => 2,
        'mastery_weak_below' => 50,
        'mastery_strong_at' => 80,
        'forgotten_days' => 14,
        'dismiss_reminder_days' => 7,
        'max_recommendations' => 3,
        'reminders_per_day' => 1,
        'course_inventory_target' => 10,
    ],

    /*
    |--------------------------------------------------------------------------
    | Mastery status boundaries (percent)
    |--------------------------------------------------------------------------
    */
    'mastery_status' => [
        'weak_below' => 50,
        'strong_at' => 80,
    ],

    /*
    |--------------------------------------------------------------------------
    | Difficulty boundaries (percent correct on first attempt)
    |--------------------------------------------------------------------------
    */
    'difficulty' => [
        'easy_at' => (float) env('INSIGHTS_DIFFICULTY_EASY_AT', 70),
        'medium_at' => (float) env('INSIGHTS_DIFFICULTY_MEDIUM_AT', 40),
        'easy_practice_below' => (float) env('INSIGHTS_EASY_PRACTICE_BELOW', 70),
        'medium_practice_below' => (float) env('INSIGHTS_MEDIUM_PRACTICE_BELOW', 60),
    ],

    /*
    |--------------------------------------------------------------------------
    | Timezone for day boundaries
    |--------------------------------------------------------------------------
    */
    'timezone' => env('INSIGHTS_TIMEZONE', 'Africa/Addis_Ababa'),

    /*
    |--------------------------------------------------------------------------
    | Blueprint weights
    |--------------------------------------------------------------------------
    */
    'blueprint' => [
        'scope' => 'department_year', // per department and year
    ],
];
