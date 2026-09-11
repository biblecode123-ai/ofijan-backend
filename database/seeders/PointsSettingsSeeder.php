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
        try {
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE points_settings MODIFY COLUMN `group` VARCHAR(50) DEFAULT 'learning'");
        } catch (\Throwable $e) {
            // Ignore if table doesn't exist yet or DB user lacks alter permissions
        }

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

            // QUIZ ENGINE XP SETTINGS (canonical quiz competitive layer)
            [
                'key' => 'xp_base_per_question',
                'value' => '10',
                'group' => 'quiz',
                'description' => 'Default base XP per correctly answered question (used when a quiz-question has no explicit points)',
                'is_active' => true,
            ],
            [
                'key' => 'xp_completion_bonus',
                'value' => '25',
                'group' => 'quiz',
                'description' => 'XP awarded for completing a quiz attempt',
                'is_active' => true,
            ],
            [
                'key' => 'xp_accuracy_90_bonus',
                'value' => '15',
                'group' => 'quiz',
                'description' => 'Bonus XP when the attempt accuracy is >= 90%',
                'is_active' => true,
            ],
            [
                'key' => 'xp_difficulty_easy',
                'value' => '1.0',
                'group' => 'quiz',
                'description' => 'Difficulty XP multiplier for easy questions',
                'is_active' => true,
            ],
            [
                'key' => 'xp_difficulty_medium',
                'value' => '1.25',
                'group' => 'quiz',
                'description' => 'Difficulty XP multiplier for medium questions',
                'is_active' => true,
            ],
            [
                'key' => 'xp_difficulty_hard',
                'value' => '1.5',
                'group' => 'quiz',
                'description' => 'Difficulty XP multiplier for hard questions',
                'is_active' => true,
            ],
            [
                'key' => 'xp_speed_enabled',
                'value' => '1',
                'group' => 'quiz',
                'description' => 'Master switch for speed bonus XP (1 = on, 0 = off)',
                'is_active' => true,
            ],
            [
                'key' => 'xp_speed_band_1_seconds',
                'value' => '5',
                'group' => 'quiz',
                'description' => 'Speed band 1: answers faster than this many seconds earn the top bonus',
                'is_active' => true,
            ],
            [
                'key' => 'xp_speed_band_1_bonus',
                'value' => '5',
                'group' => 'quiz',
                'description' => 'Speed band 1 bonus XP (per correct fast answer)',
                'is_active' => true,
            ],
            [
                'key' => 'xp_speed_band_2_seconds',
                'value' => '10',
                'group' => 'quiz',
                'description' => 'Speed band 2: answers faster than this many seconds earn the medium bonus',
                'is_active' => true,
            ],
            [
                'key' => 'xp_speed_band_2_bonus',
                'value' => '3',
                'group' => 'quiz',
                'description' => 'Speed band 2 bonus XP (per correct answer)',
                'is_active' => true,
            ],
            [
                'key' => 'xp_speed_band_3_seconds',
                'value' => '20',
                'group' => 'quiz',
                'description' => 'Speed band 3: answers faster than this many seconds earn the small bonus',
                'is_active' => true,
            ],
            [
                'key' => 'xp_speed_band_3_bonus',
                'value' => '1',
                'group' => 'quiz',
                'description' => 'Speed band 3 bonus XP (per correct answer)',
                'is_active' => true,
            ],
            [
                'key' => 'xp_streak_day_3',
                'value' => '50',
                'group' => 'quiz',
                'description' => 'Streak milestone bonus XP at 3 consecutive days',
                'is_active' => true,
            ],
            [
                'key' => 'xp_streak_day_7',
                'value' => '150',
                'group' => 'quiz',
                'description' => 'Streak milestone bonus XP at 7 consecutive days',
                'is_active' => true,
            ],
            [
                'key' => 'xp_streak_day_30',
                'value' => '500',
                'group' => 'quiz',
                'description' => 'Streak milestone bonus XP at 30 consecutive days',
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
