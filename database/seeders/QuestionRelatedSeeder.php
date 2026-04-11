<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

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
            $questionFields = [
                'created_by' => 1, // Assuming user ID 1 exists
                'order_number' => $index + 1,
            ];
            
            // Only add related_questions if column exists
            if (Schema::hasColumn('questions', 'related_questions')) {
                $questionFields['related_questions'] = json_encode($questionData['related_questions']);
            } else {
                $questionFields['related_questions'] = json_encode([]);
            }
            
            Question::create(array_merge($questionData, $questionFields));
        }

        $this->command->info('Sample questions with related questions created successfully.');
    }
}
