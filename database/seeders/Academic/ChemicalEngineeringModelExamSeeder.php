<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChemicalEngineeringModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Chemical Engineering Model Examination...');

        $exam = DB::table('exams')->updateOrInsert(
            ['exam_title' => 'Chemical Engineering Model Examination'],
            ['description' => '100% Model Examination', 'created_at' => now(), 'updated_at' => now()]
        );
        $examId = DB::table('exams')->where('exam_title', 'Chemical Engineering Model Examination')->value('id');

        $questions = require(base_path('questions_array.php'));

        // Seeding the questions
        foreach ($questions as $q) {
            $qId = DB::table('questions')->insertGetId([
                'question_text' => $q['text'],
                'question_type' => 'multiple_choice',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($q['options'] as $index => $option) {
                DB::table('question_options')->insert([
                    'question_id' => $qId,
                    'option_text' => $option['text'],
                    'option_label' => chr(65 + $index),
                    'is_correct' => $option['is_correct'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->command->info('Seeded ' . count($questions) . ' questions for Chemical Engineering Model Examination.');
    }
}
