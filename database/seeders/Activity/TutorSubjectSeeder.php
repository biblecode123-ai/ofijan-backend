<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorSubjectSeeder extends Seeder
{
    public function run(): void
    {
        $activeTutors = DB::table('tutor_profiles')
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->get();

        if ($activeTutors->isEmpty()) {
            $this->command->warn('No active tutor profiles found. Skipping TutorSubjectSeeder.');
            return;
        }

        $allSubjects = [
            ['name' => 'Mathematics',      'grades' => ['6','7','8','9','10','11','12']],
            ['name' => 'Physics',           'grades' => ['9','10','11','12']],
            ['name' => 'Chemistry',         'grades' => ['9','10','11','12']],
            ['name' => 'Biology',           'grades' => ['9','10','11','12']],
            ['name' => 'English',           'grades' => ['6','7','8','9','10','11','12']],
            ['name' => 'History',           'grades' => ['9','10','11','12']],
            ['name' => 'Geography',         'grades' => ['9','10','11','12']],
            ['name' => 'Economics',         'grades' => ['9','10','11','12']],
            ['name' => 'Civics',            'grades' => ['9','10','11','12']],
            ['name' => 'Computer Science',  'grades' => ['9','10','11','12']],
            ['name' => 'Accounting',        'grades' => ['11','12']],
            ['name' => 'Information Technology', 'grades' => ['9','10','11','12']],
        ];

        $now = now();
        $rows = [];

        foreach ($activeTutors as $tutor) {
            $tutorSubjects = array_slice($allSubjects, array_rand($allSubjects), rand(2, 4));
            $tutorSubjects = array_values(array_unique($tutorSubjects, SORT_REGULAR));

            foreach ($tutorSubjects as $subject) {
                $rows[] = [
                    'tutor_profile_id' => $tutor->id,
                    'subject_name' => $subject['name'],
                    'grade_levels' => json_encode($subject['grades']),
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('tutor_subjects')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' tutor subject records.');
    }
}
