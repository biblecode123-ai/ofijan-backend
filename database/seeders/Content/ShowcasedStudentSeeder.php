<?php

namespace Database\Seeders\Content;

use App\Models\ShowcasedStudent;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class ShowcasedStudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('showcased_students')) {
            $this->command->warn('Table showcased_students does not exist. Skipping seeder.');
            return;
        }

        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->get();

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Please run UserSeeder first.');

            return;
        }

        // Get first student as a tutor for showcase linking
        $tutorProfile = TutorProfile::where('status', 'active')->first();

        $showcaseData = [
            [
                'student_index' => 0,
                'profile_type' => 'competition',
                'tutor_profile_id' => $tutorProfile ? $tutorProfile->id : null,
                'start_date' => now()->subDays(30),
                'end_date' => now()->addDays(30),
                'status' => 'active',
            ],
            [
                'student_index' => 1,
                'profile_type' => 'top-achiever',
                'tutor_profile_id' => null,
                'start_date' => now()->subDays(15),
                'end_date' => now()->addDays(45),
                'status' => 'active',
            ],
        ];

        foreach ($showcaseData as $data) {
            if (isset($students[$data['student_index']])) {
                $student = $students[$data['student_index']];

                ShowcasedStudent::withTrashed()->firstOrCreate(
                    ['student_id' => $student->id],
                    [
                        'profile_type' => $data['profile_type'],
                        'tutor_profile_id' => $data['tutor_profile_id'],
                        'start_date' => $data['start_date'],
                        'end_date' => $data['end_date'],
                        'status' => $data['status'],
                    ]
                );
            }
        }

        $this->command->info('Showcased students seeded successfully!');
    }
}
