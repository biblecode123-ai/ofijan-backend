<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DailyQuizQuestion;
use App\Models\DailyQuiz;
use App\Models\Question;

class DailyQuizQuestionSeeder extends Seeder
{
    public function run()
    {
        $quizzes = DailyQuiz::all();
        $questions = Question::all();
        
        if ($quizzes->isEmpty()) {
            $this->command->warn('No daily quizzes found. Please run DailyQuizSeeder first.');
            return;
        }

        if ($questions->isEmpty()) {
            $this->command->warn('No questions found. Please run QuestionSeeder first.');
            return;
        }

        $quizQuestions = [];
        foreach ($quizzes as $quiz) {
            $randomQuestions = $questions->random(min(5, $questions->count()));
            foreach ($randomQuestions as $question) {
                $quizQuestions[] = [
                    'daily_quiz_id' => $quiz->id,
                    'question_id' => $question->id,
                ];
            }
        }

        foreach (array_chunk($quizQuestions, 50) as $chunk) {
            DailyQuizQuestion::insert($chunk);
        }
    }
}
