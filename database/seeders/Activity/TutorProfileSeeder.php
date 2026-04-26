<?php

namespace Database\Seeders\Activity;

use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class TutorProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get students from users table
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->get();

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Please run UserSeeder first.');

            return;
        }

        // Create tutor profiles for some students
        $tutorData = [
            [
                'student_index' => 0, // First student
                'bio' => 'Experienced math tutor with 5 years of teaching experience. I love helping students understand complex concepts.',
                'status' => 'active',
            ],
            [
                'student_index' => 1, // Second student
                'bio' => 'Science enthusiast specializing in physics and chemistry. Patient and dedicated to student success.',
                'status' => 'active',
            ],
            [
                'student_index' => 2, // Third student
                'bio' => 'English literature graduate. Helps students improve writing and comprehension skills.',
                'status' => 'inactive',
            ],
        ];

        foreach ($tutorData as $data) {
            if (isset($students[$data['student_index']])) {
                $student = $students[$data['student_index']];

                TutorProfile::firstOrCreate(
                    ['student_id' => $student->id],
                    [
                        'bio' => $data['bio'],
                        'status' => $data['status'],
                    ]
                );
            }
        }

        $this->command->info('Tutor profiles seeded successfully!');
    }
}
