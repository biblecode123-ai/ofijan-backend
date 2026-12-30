<?php

/*
| Feature switches. The value here is the default; an administrator can override
| it in the CMS (table feature_switches). Every change is written to the audit log.
| Turning one off must not affect the others.
*/
return [
    'telegram_sending' => ['label' => 'All Telegram sending (emergency pause)', 'default' => env('FEATURE_TELEGRAM_SENDING', true)],
    'challenge_publishing' => ['label' => 'Publish the daily challenge', 'default' => env('TELEGRAM_DAILY_QUESTIONS_ENABLED', false)],
    'challenge_bot_answers' => ['label' => 'Answer challenge questions in the bot', 'default' => env('INSIGHTS_DAILY_CHALLENGE_ENABLED', false)],
    'report_generation' => ['label' => 'Create weekly reports', 'default' => env('INSIGHTS_WEEKLY_REPORTS_ENABLED', false)],
    'report_delivery' => ['label' => 'Send weekly reports by Telegram', 'default' => env('INSIGHTS_WEEKLY_REPORTS_TELEGRAM_DELIVERY_ENABLED', false)],
    'engagement_reminders' => ['label' => 'Study reminders', 'default' => env('INSIGHTS_ENGAGEMENT_REMINDERS_ENABLED', false)],
    'peer_comparison' => ['label' => 'Comparison with other students', 'default' => env('INSIGHTS_PEER_COMPARISON_ENABLED', false)],
    'exam_results' => ['label' => 'Collect real exam results', 'default' => env('INSIGHTS_CONSENTED_EXAM_RESULTS_ENABLED', false)],
];
