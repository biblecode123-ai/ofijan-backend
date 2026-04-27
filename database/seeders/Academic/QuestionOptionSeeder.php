<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use App\Models\QuestionOption;

class QuestionOptionSeeder extends Seeder
{
    public function run()
    {
        $questions = \App\Models\Question::where('question_type', 'multiple_choice')->get();
        
        if ($questions->isEmpty()) {
            $this->command->warn('No multiple choice questions found. Please run QuestionSeeder first.');
            return;
        }

        $options = [];
        foreach ($questions as $question) {
            // Skip if question already has options
            if ($question->options()->count() > 0) {
                continue;
            }

            // Check if encryption is required for this question
            $shouldEncrypt = $question->exam && $question->exam->category && 
                            $question->exam->category->slug === 'real-exam';

            for ($i = 1; $i <= 4; $i++) {
                $text = "Option " . chr(64 + $i) . " for question " . $question->id;
                $options[] = [
                    'question_id' => $question->id,
                    'option_text' => $shouldEncrypt ? encrypt($text) : $text,
                    'is_correct' => $i === 1,
                ];
            }
        }

        // Create options in batches
        foreach (array_chunk($options, 100) as $chunk) {
            QuestionOption::insert($chunk);
        }
    }
}
