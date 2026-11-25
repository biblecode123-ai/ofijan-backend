<?php

namespace Database\Seeders\Academic;

use App\Models\EssayAnswer;
use App\Models\Question;
use Illuminate\Database\Seeder;

class EssayAnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get actual essay type questions from the database
        $essayQuestions = Question::where('question_type', 'essay')->get();
        
        if ($essayQuestions->isEmpty()) {
            $this->command->warn('No essay type questions found. Please run QuestionSeeder first.');
            return;
        }

        $essayAnswers = [];
        
        // Use first three essay questions if available
        if ($essayQuestions->count() >= 1) {
            $essayAnswers[] = [
                'question_id' => $essayQuestions->get(0)->id,
                'reference_answer' => 'The main theme of the poem is the transience of beauty and life, symbolized by the decaying society and wasted spring.',
            ];
        }
        
        if ($essayQuestions->count() >= 2) {
            $essayAnswers[] = [
                'question_id' => $essayQuestions->get(1)->id,
                'reference_answer' => 'The poet uses personification to give human qualities to natural elements, making the imagery more vivid and relatable.',
            ];
        }
        
        if ($essayQuestions->count() >= 3) {
            $essayAnswers[] = [
                'question_id' => $essayQuestions->get(2)->id,
                'reference_answer' => 'The rhyme scheme follows the traditional Shakespearean sonnet form with ABAB CDCD EFEF GG pattern.',
            ];
        }

        foreach ($essayAnswers as $answer) {
            EssayAnswer::create($answer);
        }
    }
}
