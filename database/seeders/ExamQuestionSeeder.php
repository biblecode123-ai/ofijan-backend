<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExamQuestion;
use App\Models\Exam;
use App\Models\Question;

class ExamQuestionSeeder extends Seeder
{
    public function run()
    {
        $exams = Exam::all();
        $questions = Question::all();
        
        if ($exams->isEmpty()) {
            $this->command->warn('No exams found. Please run ExamSeeder first.');
            return;
        }

        if ($questions->isEmpty()) {
            $this->command->warn('No questions found. Please run QuestionSeeder first.');
            return;
        }

        $examQuestions = [];
        foreach ($exams as $exam) {
            $randomQuestions = $questions->random(min(10, $questions->count()));
            foreach ($randomQuestions as $question) {
                $examQuestions[] = [
                    'exam_id' => $exam->id,
                    'question_id' => $question->id,
                    'order_number' => rand(1, 20),
                ];
            }
        }

        foreach (array_chunk($examQuestions, 50) as $chunk) {
            ExamQuestion::insert($chunk);
        }
    }
}
