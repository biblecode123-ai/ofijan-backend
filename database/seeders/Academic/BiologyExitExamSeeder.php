<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiologyExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10001;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Biology Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 20,
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "d", 'answer' => "", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "c", 'answer' => "", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "b", 'answer' => "", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "a", 'answer' => "", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
        ];

        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'exam_id' => $examId, 'question_text' => $q['question_text'], 'answer' => $q['answer'], 'explanation' => $q['explanation'],
                'question_type' => 'multiple_choice', 'points' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($q['options'] as $o) {
                DB::table('question_options')->insert([
                    'question_id' => $qId, 'option_label' => $o['label'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct'],
                ]);
            }
        }
    }
}
