<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OopJavaExamSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'title' => "Object-Oriented Programming (Java) — 100 MCQs",
            'questions' => [
                [
                    "question_text" => "Which statement best describes object-oriented programming?",
                    "options" => [
                        ["label" => "A", "text" => "A programming approach based only on mathematical calculations", "is_correct" => false],
                        ["label" => "B", "text" => "A programming approach that organizes software around objects containing data and behavior", "is_correct" => true],
                        ["label" => "C", "text" => "A programming approach that prohibits reusable code", "is_correct" => false],
                        ["label" => "D", "text" => "A programming approach that uses only global variables", "is_correct" => false]
                    ],
                    "correct_answer" => "B",
                    "explanation" => "Object-oriented programming organizes programs around objects. Objects combine state, represented by data, with behavior, represented by methods.",
                    "marks" => 1
                ]
            ]
        ];

        // Find the category_id by slug instead of hardcoding
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id') ?? 1;

        // Insert Exam
        $examId = DB::table('exams')->insertGetId([
            'exam_title' => $data['title'],
            'category_id' => $categoryId,
            'total_time' => 60,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($data['questions'] as $q) {
            // Insert Question
            $questionId = DB::table('questions')->insertGetId([
                // 'exam_id' => $examId, // Removed as per schema update
                // 'topic_id' => 1, // Commented out to test if constraint allows null
                'question_text' => $q['question_text'],
                'question_image' => null,
                'question_type' => 'multiple_choice',
                'created_by' => 1,
                'approved' => true,
                'explanation' => $q['explanation'],
                'answer' => $q['correct_answer'],
                'order_number' => 0,
                'points' => $q['marks'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Add to pivot table
            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $questionId,
                'order_number' => 0,
            ]);



            // Insert Options - Check field name: option_text vs text
            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'option_text' => $o['text'],
                    'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
