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
        foreach ($exams as $exam) {
            // Get 15 random students for each exam to create a real leaderboard
            $randomStudents = $students->random(min(15, $students->count()));
            foreach ($randomStudents as $index => $student) {
                $leaderboardEntries[] = [
                    'exam_id' => $exam->id,
                    'student_id' => $student->id,
                    'score' => rand(50, 100),
                    'rank' => $index + 1,
                    'time_taken' => rand(600, 3600), // 10 to 60 minutes
                    'created_at' => now()->subDays(rand(1, 60)),
                    'updated_at' => now()->subDays(rand(1, 60)),
                ];
            }
        }

        foreach (array_chunk($leaderboardEntries, 50) as $chunk) {
            Leaderboard::insert($chunk);
        }
    }
}
