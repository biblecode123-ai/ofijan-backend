<?php

namespace Database\Seeders;

use App\Models\FeatureSetting;
use Illuminate\Database\Seeder;

class FeatureSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = [
            [
                'feature_name' => 'gaming_mode',
                'description' => 'Gaming mode for exams with points and rewards',
                'access_type' => 'premium',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'daily_quiz',
                'description' => 'Daily quiz access',
                'access_type' => 'premium',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'unlimited_exams',
                'description' => 'Unlimited exam attempts per day',
                'access_type' => 'premium',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'unlimited_questions',
                'description' => 'Access to all questions in exams',
                'access_type' => 'premium',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'exam_statistics',
                'description' => 'Detailed exam performance analytics',
                'access_type' => 'free',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'leaderboard',
                'description' => 'Leaderboard rankings',
                'access_type' => 'free',
                'price' => null,
                'is_active' => true,
            ],
            [
                'feature_name' => 'scholarship_search',
                'description' => 'Search and apply for scholarships',
                'access_type' => 'free',
                'price' => null,
                'is_active' => true,
            ],
        ];

        foreach ($features as $feature) {
            FeatureSetting::updateOrCreate(
                ['feature_name' => $feature['feature_name']],
                $feature
            );
        }
    }
}
