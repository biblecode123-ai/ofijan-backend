<?php

namespace Database\Seeders;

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
                'name' => 'Basic Monthly',
                'price' => 150.00,
                'duration_days' => 30,
                'trial_type' => 'time',
                'feature_limits' => null,
                'has_unlimited_access' => false,
                'description' => 'Perfect for quick exam preparation and scholarship alerts.',
                'is_active' => true,
            ],
            [
                'name' => 'Premium Quarterly',
                'price' => 400.00,
                'duration_days' => 90,
                'trial_type' => 'time',
                'feature_limits' => null,
                'has_unlimited_access' => true,
                'description' => 'Unlock all features with a discount for three months.',
                'is_active' => true,
            ],
            [
                'name' => 'Elite Yearly',
                'price' => 1200.00,
                'duration_days' => 365,
                'trial_type' => 'time',
                'feature_limits' => null,
                'has_unlimited_access' => true,
                'description' => 'The best value for serious students planning their academic future.',
                'is_active' => true,
            ],
            [
                'name' => 'Trial Access',
                'price' => 0.00,
                'duration_days' => 30, // 30 days but feature-limited
                'trial_type' => 'feature',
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
                'description' => 'Free trial with limited features. Access 2 exams per day, 10 questions per exam, and 3 topics.',
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['name' => $plan['name']], $plan);
        }
    }
}
