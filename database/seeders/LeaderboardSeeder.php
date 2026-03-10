<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Leaderboard;
use App\Models\Exam;
use App\Models\User;

class LeaderboardSeeder extends Seeder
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

        $leaderboardEntries = [];
        foreach ($students as $student) {
            $randomExams = $exams->random(min(3, $exams->count()));
            foreach ($randomExams as $exam) {
                $leaderboardEntries[] = [
                    'exam_id' => $exam->id,
                    'student_id' => $student->id,
                    'score' => rand(60, 95),
                    'rank' => rand(1, 50),
                    'time_taken' => rand(1800, 7200), // seconds
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now()->subDays(rand(1, 30)),
                ];
            }
        }

        foreach (array_chunk($leaderboardEntries, 50) as $chunk) {
            Leaderboard::insert($chunk);
        }
    }
}
