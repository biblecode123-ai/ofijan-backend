<?php

namespace Database\Seeders\Academic\Nursing;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingExitExamPart2 extends Seeder
{
    public function run(): void
    {
        $questions = [
            // Questions 101-200 for the Nursing Exit Exam
            [
                'question_text' => 'Question 101 text...', // Replace with actual content
                'options' => [
                    ['option_label' => 'a', 'option_text' => 'Option A', 'is_correct' => 1],
                    ['option_label' => 'b', 'option_text' => 'Option B', 'is_correct' => 0],
                    ['option_label' => 'c', 'option_text' => 'Option C', 'is_correct' => 0],
                    ['option_label' => 'd', 'option_text' => 'Option D', 'is_correct' => 0],
                ],
                'answer' => 'A',
                'explanation' => 'Explanation for question 101...'
            ],
            // ... add questions up to 200 ...
        ];

        foreach ($questions as $q) {
            $questionId = DB::table('questions')->insertGetId([
                'question_text' => $q['question_text'],
                'question_type' => 'multiple_choice',
                'exam_id' => 10021,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $option) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $option['option_text'],
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
