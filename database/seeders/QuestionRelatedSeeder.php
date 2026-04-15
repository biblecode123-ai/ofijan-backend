<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Exam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class QuestionRelatedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Get or create a demo exam for these questions
        $exam = Exam::first();
        if (!$exam) {
            $this->command->warn('No exam found. Skipping QuestionRelatedSeeder.');
            return;
        }

        // Sample questions with related questions
        $questions = [
            [
                'question_text' => 'What is the capital of France?',
                'question_type' => 'multiple_choice',
                'topic_id' => 1,
                'approved' => true,
                'points' => 1,
            ],
            [
                'question_text' => 'What is the capital of Germany?',
                'question_type' => 'multiple_choice',
                'topic_id' => 1,
                'approved' => true,
                'points' => 1,
            ],
            [
                'question_text' => 'What is the capital of Italy?',
                'question_type' => 'multiple_choice',
                'topic_id' => 1,
                'approved' => true,
                'points' => 1,
            ],
            [
                'question_text' => 'What is the capital of Spain?',
                'question_type' => 'multiple_choice',
                'topic_id' => 2,
                'approved' => true,
                'points' => 1,
            ],
            [
                'question_text' => 'What is the capital of Portugal?',
                'question_type' => 'multiple_choice',
                'topic_id' => 2,
                'approved' => true,
                'points' => 1,
            ],
        ];

        foreach ($questions as $index => $questionData) {
            $questionFields = [
                'created_by' => 1, // Assuming user ID 1 exists
                'order_number' => $index + 1,
            ];
            
            Question::create(array_merge($questionData, $questionFields));
        }

        $this->command->info('Sample questions created successfully.');
    }
}
