<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EconomicsExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10002;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Economics Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 30,
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "d", 'answer' => "Only a change in the price of the good itself causes a movement along the curve. Changes in other factors (like income) shift the entire curve.", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "b", 'answer' => "Demand is elastic when the percentage change in quantity demanded is greater than the percentage change in price (E > 1).", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "c", 'answer' => "Each additional unit of a good consumed provides less additional satisfaction (utility) than the previous unit.", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "a", 'answer' => "There are so many buyers and sellers that no individual firm has the market power to influence the prevailing market price.", 'explanation' => "multiple_choice",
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
