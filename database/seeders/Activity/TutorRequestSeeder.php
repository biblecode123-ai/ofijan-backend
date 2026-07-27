<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorRequestSeeder extends Seeder
{
    public function run(): void
    {
        $students = DB::table('users')
            ->whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->whereNull('deleted_at')
            ->take(10)
            ->get();

        if ($students->isEmpty()) {
            $this->command->warn('No students found. Skipping TutorRequestSeeder.');
            return;
        }

        $subjects = ['Mathematics', 'Physics', 'Chemistry', 'Biology', 'English', 'History', 'Geography', 'Economics'];
        $gradeLevels = ['Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 'Grade 10', 'Grade 11', 'Grade 12'];
        $learningGoals = ['entrance_exam', 'exit_exam', 'school_exam', 'university_course'];
        $teachingModes = ['online', 'physical', 'both'];
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $cities = ['Addis Ababa', 'Bahir Dar', 'Hawassa', 'Jimma', 'Mekelle', 'Dire Dawa'];
        $statuses = ['pending', 'matched', 'assigned', 'completed'];
        $now = now();
        $rows = [];

        foreach ($students as $index => $student) {
            $subject = $subjects[array_rand($subjects)];
            $startHour = rand(8, 16);
            $preferredDays = array_slice($days, 0, rand(2, 4));

            $rows[] = [
                'requester_full_name' => $student->name,
                'requester_phone' => '+2519' . str_pad(mt_rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                'requester_email' => $student->email,
                'subject' => $subject,
                'grade_level' => $gradeLevels[array_rand($gradeLevels)],
                'learning_goal' => $learningGoals[array_rand($learningGoals)],
                'learning_goal_other' => null,
                'teaching_mode' => $teachingModes[array_rand($teachingModes)],
                'gps_latitude' => 9.0 + (rand(-50, 50) / 1000),
                'gps_longitude' => 38.7 + (rand(-50, 50) / 1000),
                'country' => 'Ethiopia',
                'region' => 'Addis Ababa',
                'city' => $cities[array_rand($cities)],
                'area' => ['Bole', 'Merkato', 'Piassa', 'Kazanchis'][array_rand(['Bole', 'Merkato', 'Piassa', 'Kazanchis'])],
                'address' => 'Near ' . ['St. Mary Church', 'Merkato', 'Bole Road', 'CMC'][array_rand(['St. Mary Church', 'Merkato', 'Bole Road', 'CMC'])],
                'preferred_days' => json_encode($preferredDays),
                'preferred_start_time' => sprintf('%02d:00:00', $startHour),
                'preferred_end_time' => sprintf('%02d:00:00', $startHour + 2),
                'hours_per_week' => rand(2, 6),
                'min_budget_hour' => rand(100, 200),
                'max_budget_hour' => rand(300, 600),
                'additional_notes' => 'Looking for an experienced tutor for ' . $subject . ' preparation.',
                'status' => $statuses[array_rand($statuses)],
                'admin_notes' => null,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table('tutor_requests')->insertOrIgnore($chunk);
        }

        $this->command->info('Seeded ' . count($rows) . ' tutor requests.');
    }
}
