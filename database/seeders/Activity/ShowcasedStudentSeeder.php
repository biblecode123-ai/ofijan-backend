<?php

namespace Database\Seeders\Activity;

use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShowcasedStudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->whereNull('deleted_at')
            ->take(30)
            ->get();

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Skipping ShowcasedStudentSeeder.');
            return;
        }

        // Get active tutor profiles to link some showcases
        $activeTutorProfiles = TutorProfile::where('status', 'active')
            ->whereNull('deleted_at')
            ->pluck('id', 'student_id');

        $now = now();
        $rows = [];

        $showcases = [
            // Competition winners — active, with valid date ranges
            ['profile_type' => 'competition', 'status' => 'active', 'start_date' => $now->copy()->subMonths(2)->toDateString(), 'end_date' => $now->copy()->addMonths(4)->toDateString()],
            ['profile_type' => 'competition', 'status' => 'active', 'start_date' => $now->copy()->subMonth()->toDateString(), 'end_date' => $now->copy()->addMonths(3)->toDateString()],
            ['profile_type' => 'competition', 'status' => 'active', 'start_date' => $now->copy()->subMonths(3)->toDateString(), 'end_date' => $now->copy()->addMonths(2)->toDateString()],
            ['profile_type' => 'competition', 'status' => 'active', 'start_date' => $now->copy()->subDays(15)->toDateString(), 'end_date' => $now->copy()->addMonths(6)->toDateString()],
            ['profile_type' => 'competition', 'status' => 'active', 'start_date' => $now->copy()->subMonths(1)->toDateString(), 'end_date' => $now->copy()->addMonths(5)->toDateString()],
            // Competition winners — expired/inactive
            ['profile_type' => 'competition', 'status' => 'inactive', 'start_date' => $now->copy()->subMonths(6)->toDateString(), 'end_date' => $now->copy()->subMonth()->toDateString()],
            ['profile_type' => 'competition', 'status' => 'inactive', 'start_date' => $now->copy()->subYears(1)->toDateString(), 'end_date' => $now->copy()->subMonths(6)->toDateString()],
            // Top achievers — active
            ['profile_type' => 'top-achiever', 'status' => 'active', 'start_date' => $now->copy()->subMonths(2)->toDateString(), 'end_date' => $now->copy()->addMonths(3)->toDateString()],
            ['profile_type' => 'top-achiever', 'status' => 'active', 'start_date' => $now->copy()->subDays(10)->toDateString(), 'end_date' => $now->copy()->addMonths(6)->toDateString()],
            ['profile_type' => 'top-achiever', 'status' => 'active', 'start_date' => $now->copy()->subMonths(4)->toDateString(), 'end_date' => $now->copy()->addMonths(2)->toDateString()],
            ['profile_type' => 'top-achiever', 'status' => 'active', 'start_date' => $now->copy()->subMonth()->toDateString(), 'end_date' => $now->copy()->addMonths(4)->toDateString()],
            ['profile_type' => 'top-achiever', 'status' => 'active', 'start_date' => null, 'end_date' => null],
            // Top achievers — inactive/expired
            ['profile_type' => 'top-achiever', 'status' => 'inactive', 'start_date' => $now->copy()->subYears(1)->toDateString(), 'end_date' => $now->copy()->subMonths(9)->toDateString()],
        ];

        foreach ($showcases as $index => $showcase) {
            $student = $students[$index % $students->count()];
            $studentId = $student->id;

            // Find a tutor profile for this student if it exists
            $tutorProfileId = $activeTutorProfiles->get($studentId);

            // If no tutor profile for this specific student, try linking to any active tutor
            if (!$tutorProfileId && $activeTutorProfiles->isNotEmpty()) {
                // For some records, link to a random tutor profile
                if ($index % 3 === 0) {
                    $tutorProfileId = $activeTutorProfiles->random();
                }
            }

            $rows[] = [
                'student_id' => $studentId,
                'profile_type' => $showcase['profile_type'],
                'tutor_profile_id' => $tutorProfileId,
                'start_date' => $showcase['start_date'],
                'end_date' => $showcase['end_date'],
                'status' => $showcase['status'],
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('showcased_students')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' showcased student records for the tutor marketplace.');
    }
}
