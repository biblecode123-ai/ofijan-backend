<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class QuestionRelatedSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Get or create a demo exam for these questions
        $exam = Exam::first();
        if (! $exam) {
            // Create a demo exam if none exists
            $admin = User::where('role', 'admin')->first() ?: User::first();
            $category = ExamCategory::first();

            if (! $category) {
                $category = ExamCategory::create([
                    'name' => 'General',
                    'slug' => 'general',
                ]);
            }

            $exam = Exam::create([
                'exam_title' => 'General Demo Exam',
                'category_id' => $category->id,
                'created_by' => $admin?->id ?? 1,
                'is_active' => true,
                'total_time' => 60,
            ]);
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
            $question = Question::create(array_merge($questionData, [
                'created_by' => 1,
            ]));

            // Link question to exam via pivot table (many-to-many)
            $question->exams()->attach($exam->id, [
                'order_number' => $index + 1,
                'points' => 1,
            ]);
        }

        $this->command->info('Sample questions created successfully.');
    }
}
