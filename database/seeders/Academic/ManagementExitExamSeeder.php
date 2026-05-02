<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10004;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Management Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 32,
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "a", 'answer' => "This is the classic definition of management. Effectiveness refers to achieving goals, while efficiency refers to doing so with minimal waste.", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "b", 'answer' => "SWOT analysis looks at internal factors (Strengths/Weaknesses) and external factors (Opportunities/Threats) arising from the market or environment.", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "c", 'answer' => "Planning is the primary management function that defines the direction of the organization and the means to get there.", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "d", 'answer' => "Henri Fayol developed 14 principles of management, including division of work, authority, and unity of command, which laid the foundation for modern management.", 'explanation' => "multiple_choice",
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
