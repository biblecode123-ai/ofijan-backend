<?php

namespace Database\Seeders\Activity;

use App\Models\TutorGrade;
use App\Models\TutorProfile;
use Illuminate\Database\Seeder;

class TutorGradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tutorProfiles = TutorProfile::where('status', 'active')->get();

        if ($tutorProfiles->isEmpty()) {
            $this->command->warn('No active tutor profiles found. Please run TutorProfileSeeder first.');

            return;
        }

        $gradeData = [
            // First tutor - Math
            [
                'tutor_index' => 0,
                'grades' => [
                    ['grade_level' => 6, 'hourly_rate' => 25.00, 'is_negotiable' => false],
                    ['grade_level' => 7, 'hourly_rate' => 25.00, 'is_negotiable' => false],
                    ['grade_level' => 8, 'hourly_rate' => 30.00, 'is_negotiable' => true],
                    ['grade_level' => 9, 'hourly_rate' => 35.00, 'is_negotiable' => false],
                    ['grade_level' => 10, 'hourly_rate' => 40.00, 'is_negotiable' => true],
                ],
            ],
            // Second tutor - Science
            [
                'tutor_index' => 1,
                'grades' => [
                    ['grade_level' => 9, 'hourly_rate' => 30.00, 'is_negotiable' => false],
                    ['grade_level' => 10, 'hourly_rate' => 35.00, 'is_negotiable' => false],
                    ['grade_level' => 11, 'hourly_rate' => 40.00, 'is_negotiable' => true],
                    ['grade_level' => 12, 'hourly_rate' => 45.00, 'is_negotiable' => false],
                ],
            ],
        ];

        foreach ($gradeData as $data) {
            if (isset($tutorProfiles[$data['tutor_index']])) {
                $tutorProfile = $tutorProfiles[$data['tutor_index']];

                foreach ($data['grades'] as $grade) {
                    TutorGrade::firstOrCreate(
                        [
                            'tutor_profile_id' => $tutorProfile->id,
                            'grade_level' => $grade['grade_level'],
                        ],
                        [
                            'hourly_rate' => $grade['hourly_rate'],
                            'is_negotiable' => $grade['is_negotiable'],
                        ]
                    );
                }
            }
        }

        $this->command->info('Tutor grades seeded successfully!');
    }
}
