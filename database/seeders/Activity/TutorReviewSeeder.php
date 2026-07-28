<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorReviewSeeder extends Seeder
{
    public function run(): void
    {
        $activeTutors = DB::table('tutor_profiles')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->get();

        if ($activeTutors->isEmpty()) {
            $this->command->warn('No active tutor profiles found. Skipping TutorReviewSeeder.');
            return;
        }

        $reviewerNames = [
            'Abebe Kebede', 'Tigist Mulugeta', 'Daniel Tesfaye', 'Hana Worku',
            'Yonas Birhanu', 'Fatima Ahmed', 'Samuel Getachew', 'Meron Tadesse',
            'Dawit Hailu', 'Rahel Zewde', 'Kaleb Mekonnen', 'Selam Amare',
        ];

        $comments = [
            'Excellent tutor! Very patient and explains concepts clearly.',
            'Great experience. My child improved significantly in just a few weeks.',
            'Knowledgeable and punctual. Highly recommended.',
            'Good teaching style but could be more interactive.',
            'Helped me prepare for my exit exam. Very effective.',
            'Professional and well-prepared. Will book again.',
            'Made difficult topics easy to understand. Thank you!',
            'Average experience. The tutor was knowledgeable but sessions ran short.',
            'Outstanding! Best tutor I have had. Very dedicated.',
            'Good but the schedule was sometimes hard to coordinate.',
            'Highly recommended for math and science subjects.',
            'Patient with beginners. My grade 9 student loves the sessions.',
        ];

        $now = now();
        $rows = [];

        foreach ($activeTutors as $tutor) {
            $reviewCount = rand(1, 4);

            for ($i = 0; $i < $reviewCount; $i++) {
                $rating = rand(3, 5);
                $rows[] = [
                    'tutor_profile_id' => $tutor->id,
                    'tutor_assignment_id' => null,
                    'reviewer_name' => $reviewerNames[array_rand($reviewerNames)],
                    'reviewer_email' => 'reviewer' . mt_rand(100, 999) . '@example.com',
                    'rating' => $rating,
                    'comment' => $comments[array_rand($comments)],
                    'is_approved' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'deleted_at' => null,
                ];
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('tutor_reviews')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' tutor reviews.');
    }
}
