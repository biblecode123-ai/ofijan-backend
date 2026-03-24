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
            // Get 20 random students for each exam to create a real leaderboard
            $randomStudents = $students->random(min(20, $students->count()));
            
            $examEntries = [];
            foreach ($randomStudents as $student) {
                // Better score simulation
                $isTopStudent = rand(1, 10) > 8; // 20% chance of high score
                $score = $isTopStudent ? rand(80, 100) : rand(40, 85);
                $timeTaken = $isTopStudent ? rand(600, 1800) : rand(1200, 3600); // 10-30 mins vs 20-60 mins
                
                $examEntries[] = [
                    'exam_id' => $exam->id,
                    'student_id' => $student->id,
                    'score' => $score,
                    'time_taken' => $timeTaken,
                    'correct_answers' => round($score / 10), // Mock data
                    'total_questions' => 10,
                    'created_at' => now()->subDays(rand(1, 60)),
                    'updated_at' => now()->subDays(rand(1, 60)),
                ];
            }
            
            // Sort to determine ranks: highest score first, then lowest time taken
            usort($examEntries, function ($a, $b) {
                if ($a['score'] == $b['score']) {
                    return $a['time_taken'] <=> $b['time_taken'];
                }
                return $b['score'] <=> $a['score'];
            });
            
            // Assign ranks
            foreach ($examEntries as $index => &$entry) {
                $entry['rank'] = $index + 1;
                $leaderboardEntries[] = $entry;
            }
        }

        foreach (array_chunk($leaderboardEntries, 50) as $chunk) {
            Leaderboard::insert($chunk);
        }
    }
}
