<?php

namespace Database\Seeders\Activity;

use App\Models\TutorGrade;
use App\Models\TutorProfile;
use Illuminate\Database\Seeder;

class TutorGradeSeeder extends Seeder
{
    public function run(): void
    {
        $tutorProfiles = TutorProfile::all();

        if ($tutorProfiles->isEmpty()) {
            $this->command->warn('No tutor profiles found. Skipping TutorGradeSeeder.');
            return;
        }

        foreach ($tutorProfiles as $index => $profile) {
            // Assign different grade levels to each tutor
            $gradeLevels = $index === 0 ? [6, 7, 8, 9, 10] : [9, 10, 11, 12];
            
            foreach ($gradeLevels as $gradeLevel) {
                TutorGrade::firstOrCreate(
                    [
                        'tutor_profile_id' => $profile->id,
                        'grade_level' => $gradeLevel,
                    ],
                    [
                        'hourly_rate' => 25 + ($gradeLevel - 6) * 5,
                        'is_negotiable' => rand(0, 1) === 1,
                    ]
                );
            }
        }

        $this->command->info('Tutor grades seeded successfully.');
    }
}
