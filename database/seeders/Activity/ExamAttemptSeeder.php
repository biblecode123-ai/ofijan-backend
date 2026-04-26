<?php

namespace Database\Seeders\Activity;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamMode;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExamAttemptSeeder extends Seeder
{
    public function run()
    {
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->get();
        $exams = Exam::all();

        if ($students->isEmpty()) {
            $this->command->warn('No student users found. Please run UserSeeder first.');

            return;
        }

        if ($exams->isEmpty()) {
            $this->command->warn('No exams found. Please run ExamSeeder first.');

            return;
        }

        // Load exam mode IDs by name (replaces the old enum string)
        $modeIds = ExamMode::pluck('id', 'name');

        if ($modeIds->isEmpty()) {
            $this->command->warn('No exam modes found. Please run ExamModeSeeder first.');
            return;
        }

        $availableModes = $modeIds->keys()->all(); // ['study', 'test', 'gaming', 'real_state']

        $totalAttempts = 0;
        User::whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->orderBy('id')
            ->chunk(100, function ($students) use ($exams, $modeIds, $availableModes, &$totalAttempts) {
                $attempts = [];
                foreach ($students as $student) {
                    // Seed a random selection of 1 exam per student instead of 2 to speed up seeding
                    $randomExams = $exams->random(min(1, $exams->count()));
                    foreach ($randomExams as $exam) {
                        $modeName = $availableModes[array_rand($availableModes)];
                        $baseTime = now();

                        $attempts[] = [
                            'user_id' => $student->id,
                            'exam_id' => $exam->id,
                            'exam_mode_id' => $modeIds[$modeName],
                            'score' => rand(60, 95),
                            'start_time' => (clone $baseTime)->subHours(rand(1, 24)),
                            'end_time' => (clone $baseTime)->subHours(rand(1, 24))->addMinutes(rand(60, 120)),
                            'created_at' => (clone $baseTime)->subDays(rand(1, 60)),
                            'updated_at' => (clone $baseTime)->subDays(rand(1, 60)),
                        ];
                    }
                }
                ExamAttempt::insert($attempts);
                $totalAttempts += count($attempts);
            });

        $this->command->info("Exam attempts seeded successfully! Total: {$totalAttempts}");
    }
}
