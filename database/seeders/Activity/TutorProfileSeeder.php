<?php

namespace Database\Seeders\Activity;

use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class TutorProfileSeeder extends Seeder
{
    public function run(): void
    {
        // Get students who can become tutors
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->take(5)->get();

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Skipping TutorProfileSeeder.');
            return;
        }

        $bios = [
            'Experienced math tutor with 5 years of teaching experience. I love helping students understand complex concepts.',
            'Science enthusiast specializing in physics and chemistry. Patient and dedicated to student success.',
            'English literature graduate. Helps students improve writing and comprehension skills.',
            'History buff passionate about making the past come alive for students.',
            'Computer science expert helping students master programming and digital skills.',
        ];

        foreach ($students as $index => $student) {
            TutorProfile::firstOrCreate(
                ['student_id' => $student->id],
                [
                    'bio' => $bios[$index % count($bios)],
                    'status' => $index === 0 ? 'active' : ($index === 1 ? 'active' : 'inactive'),
                ]
            );
        }

        $this->command->info('Tutor profiles seeded successfully.');
    }
}
