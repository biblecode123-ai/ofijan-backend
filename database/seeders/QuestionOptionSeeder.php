<?php

namespace Database\Seeders;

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
            for ($i = 1; $i <= 4; $i++) {
                $options[] = [
                    'question_id' => $question->id,
                    'option_text' => encrypt("Option " . chr(64 + $i) . " for question " . $question->id),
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
