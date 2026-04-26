<?php

namespace Database\Seeders\Finance;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'price' => 0.00,
                'duration_days' => 365,
                'trial_type' => 'time',
                'feature_limits' => json_encode([
                    'exams_per_day' => 2,
                    'questions_per_exam' => 10,
                    'topics_access' => 3,
                    'scholarship_alerts' => true,
                    'download_templates' => false,
                    'advanced_analytics' => false,
                    'leaderboard_access' => true,
                    'ad_free' => false,
                ]),
                'has_unlimited_access' => false,
                'description' => 'Free tier with limited access to exams and features.',
                'is_active' => true,
            ],
            [
                'name' => 'Premium',
                'price' => 200.00,
                'duration_days' => 365,
                'trial_type' => 'time',
                'feature_limits' => null,
                'has_unlimited_access' => true,
                'description' => 'Full access to all exams and features for one year.',
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['name' => $plan['name']], $plan);
        }
    }
}
