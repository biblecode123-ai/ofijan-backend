<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OopJavaExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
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

        // Insert Exam
        $examId = DB::table('exams')->insertGetId([
            'exam_title' => $data['title'],
            'category_id' => 1,
            'total_time' => 60,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($data['questions'] as $q) {
            // Insert Question
            $questionId = DB::table('questions')->insertGetId([
                'exam_id' => $examId,
                'topic_id' => null,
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

            // Insert Options
            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $questionId,
                    'label' => $o['label'],
                    'text' => $o['text'],
                    'is_correct' => $o['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

