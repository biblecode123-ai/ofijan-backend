<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionRelatedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Sample questions with related questions
        $questions = [
            [
                'question_text' => 'What is the capital of France?',
                'question_type' => 'multiple_choice',
                'topic_id' => 1,
                'related_questions' => [2, 3],
                'approved' => true,
                'points' => 1,
            ],
            [
                'question_text' => 'What is the capital of Germany?',
                'question_type' => 'multiple_choice',
                'topic_id' => 1,
                'related_questions' => [1, 4],
                'approved' => true,
                'points' => 1,
            ],
            [
                'question_text' => 'What is the capital of Italy?',
                'question_type' => 'multiple_choice',
                'topic_id' => 1,
                'related_questions' => [1, 2],
                'approved' => true,
                'points' => 1,
            ],
            [
                'question_text' => 'What is the capital of Spain?',
                'question_type' => 'multiple_choice',
                'topic_id' => 2,
                'related_questions' => [5, 6],
                'approved' => true,
                'points' => 1,
            ],
            [
                'question_text' => 'What is the capital of Portugal?',
                'question_type' => 'multiple_choice',
                'topic_id' => 2,
                'related_questions' => [7, 8],
                'approved' => true,
                'points' => 1,
            ],
        ];

        foreach ($questions as $index => $questionData) {
            Question::create(array_merge($questionData, [
                'created_by' => 1, // Assuming user ID 1 exists
                'order_number' => $index + 1,
                'related_questions' => json_encode($questionData['related_questions']),
            ]));
        }

        $this->command->info('Sample questions with related questions created successfully.');
    }
}
