<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GISExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10003;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'GIS Exit Exam 2018', 'category_id' => $categoryId, 'department_id' => 31,
            'is_active' => 1, 'created_by' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('questions')->where('exam_id', $examId)->delete();

        $questions = [
            [
                'question_text' => "d", 'answer' => "While social media can provide data, the five core components of GIS are Hardware, Software, Data, People, and Methods.", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "a", 'answer' => "The vector data model uses coordinates to define explicit boundaries and shapes, making it ideal for discrete features like roads or property lines.", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "b", 'answer' => "A pixel (or cell) represents a specific area on the ground and holds a single value representing a characteristic of that location.", 'explanation' => "multiple_choice",
                'options' => [
                ]
            ],
            [
                'question_text' => "c", 'answer' => "The Geographic Coordinate System (GCS) uses a three-dimensional spherical surface to define locations in degrees, minutes, and seconds.", 'explanation' => "multiple_choice",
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
