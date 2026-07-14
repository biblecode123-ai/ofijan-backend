<?php

namespace Database\Seeders;

use App\Models\PointsSetting;
use Illuminate\Database\Seeder;

class PointsSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // REFERRAL SETTINGS
            [
                'key' => 'points_referral_register',
                'value' => '50',
                'group' => 'referral',
                'description' => 'Points awarded when a new user registers with a referral code',
                'is_active' => true,
            ],
            [
                'key' => 'points_referral_active',
                'value' => '100',
                'group' => 'referral',
                'description' => 'Points awarded when a referred user becomes active (completes meaningful activity)',
                'is_active' => true,
            ],
            [
                'key' => 'points_per_referral_leaderboard',
                'value' => '50',
                'group' => 'referral',
                'description' => 'Points per referral counted towards leaderboard score',
                'is_active' => true,
            ],

            // LEARNING SETTINGS
            [
                'key' => 'points_quiz_completion',
                'value' => '10',
                'group' => 'learning',
                'description' => 'Points awarded for completing a quiz',
                'is_active' => true,
            ],
            [
                'key' => 'points_chapter_completion',
                'value' => '25',
                'group' => 'learning',
                'description' => 'Points awarded for completing a chapter',
                'is_active' => true,
            ],

            // SOCIAL SETTINGS
            [
                'key' => 'points_social_action',
                'value' => '5',
                'group' => 'social',
                'description' => 'Points awarded for social actions (like, share, comment)',
                'is_active' => true,
            ],

            // SESSION SETTINGS
            [
                'key' => 'points_per_session_minute',
                'value' => '1',
                'group' => 'session',
                'description' => 'Points awarded per minute of active session time',
                'is_active' => true,
            ],
            [
                'key' => 'min_session_minutes',
                'value' => '5',
                'group' => 'session',
                'description' => 'Minimum session duration in minutes to qualify for points',
                'is_active' => true,
            ],
            [
                'key' => 'max_inactive_minutes',
                'value' => '30',
                'group' => 'session',
                'description' => 'Maximum inactive minutes before session is flagged',
                'is_active' => true,
            ],

            // LIMITS SETTINGS
            [
                'key' => 'daily_cap_quiz_completion',
                'value' => '100',
                'group' => 'limits',
                'description' => 'Daily cap on points from quiz completions',
                'is_active' => true,
            ],
            [
                'key' => 'daily_cap_session_time',
                'value' => '200',
                'group' => 'limits',
                'description' => 'Daily cap on points from session time',
                'is_active' => true,
            ],
            [
                'key' => 'daily_cap_social_action',
                'value' => '50',
                'group' => 'limits',
                'description' => 'Daily cap on points from social actions',
                'is_active' => true,
            ],
            [
                'key' => 'max_actions_per_hour',
                'value' => '100',
                'group' => 'limits',
                'description' => 'Maximum actions per hour before fraud flag',
                'is_active' => true,
            ],
            [
                'key' => 'max_actions_per_minute',
                'value' => '10',
                'group' => 'limits',
                'description' => 'Maximum actions per minute before spam flag',
                'is_active' => true,
            ],
            [
                'key' => 'max_points_per_hour',
                'value' => '500',
                'group' => 'limits',
                'description' => 'Maximum points per hour before abnormal activity flag',
                'is_active' => true,
            ],
            [
                'key' => 'fraud_block_threshold',
                'value' => '70',
                'group' => 'limits',
                'description' => 'Fraud score threshold (0-100) to block point earning',
                'is_active' => true,
            ],

            // PREMIUM SETTINGS
            [
                'key' => 'premium_threshold_7_days',
                'value' => '300',
                'group' => 'premium',
                'description' => 'Points threshold to auto-unlock 7 days premium',
                'is_active' => true,
            ],
            [
                'key' => 'premium_threshold_30_days',
                'value' => '1000',
                'group' => 'premium',
                'description' => 'Points threshold to auto-unlock 30 days premium',
                'is_active' => true,
            ],
            [
                'key' => 'premium_threshold_90_days',
                'value' => '2500',
                'group' => 'premium',
                'description' => 'Points threshold to auto-unlock 90 days premium',
                'is_active' => true,
            ],
            [
                'key' => 'premium_cost_premium_7_days',
                'value' => '300',
                'group' => 'premium',
                'description' => 'Points cost to redeem 7 days premium',
                'is_active' => true,
            ],
            [
                'key' => 'premium_cost_premium_30_days',
                'value' => '1000',
                'group' => 'premium',
                'description' => 'Points cost to redeem 30 days premium',
                'is_active' => true,
            ],
            [
                'key' => 'premium_cost_premium_90_days',
                'value' => '2500',
                'group' => 'premium',
                'description' => 'Points cost to redeem 90 days premium',
                'is_active' => true,
            ],
        ];

        foreach ($settings as $setting) {
            PointsSetting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'group' => $setting['group'],
                    'description' => $setting['description'],
                    'is_active' => $setting['is_active'],
                    'updated_by' => 1, // System user
                ]
            );
        }

        $this->command->info('Points settings seeded successfully.');
    }
}
