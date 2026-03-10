<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExamAttempt;
use App\Models\Exam;
use App\Models\User;

class ExamAttemptSeeder extends Seeder
{
    public function run()
    {
        $students = User::where('role', 'student')->get();
        $exams = Exam::all();
        
        if ($students->isEmpty()) {
            $this->command->warn('No student users found. Please run UserSeeder first.');
            return;
        }

        if ($exams->isEmpty()) {
            $this->command->warn('No exams found. Please run ExamSeeder first.');
            return;
        }

        $attempts = [];
        foreach ($students as $student) {
            foreach ($exams as $exam) {
                $attempts[] = [
                    'student_id' => $student->id,
                    'exam_id' => $exam->id,
                    'mode' => ['study', 'test', 'gaming'][rand(0, 2)],
                    'score' => rand(60, 95),
                    'start_time' => now()->subHours(rand(1, 24)),
                    'end_time' => now()->addMinutes(rand(60, 120)),
                ];
            }
        }

        foreach (array_chunk($attempts, 100) as $chunk) {
            ExamAttempt::insert($chunk);
        }
    }
}
