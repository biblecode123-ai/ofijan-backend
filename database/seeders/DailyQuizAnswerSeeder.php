<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DailyQuizAnswer;
use App\Models\DailyQuizQuestion;
use App\Models\User;

class DailyQuizAnswerSeeder extends Seeder
{
    public function run()
    {
        $students = User::where('role', 'student')->get();
        $quizQuestions = DailyQuizQuestion::all();
        
        if ($students->isEmpty()) {
            $this->command->warn('No student users found. Please run UserSeeder first.');
            return;
        }

        if ($quizQuestions->isEmpty()) {
            $this->command->warn('No daily quiz questions found. Please run DailyQuizQuestionSeeder first.');
            return;
        }

        $answers = [];
        foreach ($students as $student) {
            foreach ($quizQuestions as $quizQuestion) {
                $isCorrect = rand(0, 1) == 1;
                $answers[] = [
                    'quiz_id' => $quizQuestion->quiz_id,
                    'student_id' => $student->id,
                    'question_id' => $quizQuestion->question_id,
                    'selected_option' => $isCorrect ? 'Correct Answer' : 'Wrong Answer',
                    'is_correct' => $isCorrect,
                    'points' => rand(1, 5),
                    'answered_at' => now()->subMinutes(rand(1, 1440)),
                ];
            }
        }

        foreach (array_chunk($answers, 50) as $chunk) {
            DailyQuizAnswer::insert($chunk);
        }
    }
}
