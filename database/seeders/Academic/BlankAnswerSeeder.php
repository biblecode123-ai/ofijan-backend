<?php

namespace Database\Seeders\Academic;

use App\Models\BlankAnswer;
use App\Models\Question;
use Illuminate\Database\Seeder;

class BlankAnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get actual blank type questions from the database
        $blankQuestions = Question::where('question_type', 'blank')->get();
        
        if ($blankQuestions->isEmpty()) {
            $this->command->warn('No blank type questions found. Please run QuestionSeeder first.');
            return;
        }

        $blankAnswers = [];
        
        // Use first three blank questions if available
        if ($blankQuestions->count() >= 1) {
            $blankAnswers[] = [
                'question_id' => $blankQuestions->get(0)->id,
                'correct_answer' => 'Mitochondria',
            ];
        }
        
        if ($blankQuestions->count() >= 2) {
            $blankAnswers[] = [
                'question_id' => $blankQuestions->get(1)->id,
                'correct_answer' => 'H2O',
            ];
        }
        
        if ($blankQuestions->count() >= 3) {
            $blankAnswers[] = [
                'question_id' => $blankQuestions->get(2)->id,
                'correct_answer' => 'Isaac Newton',
            ];
        }

        foreach ($blankAnswers as $answer) {
            BlankAnswer::create($answer);
        }
    }
}
