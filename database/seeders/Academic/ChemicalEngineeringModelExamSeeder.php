<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChemicalEngineeringModelExamSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Chemical Engineering Model Examination...');
        
        // Ensure a category exists with a valid positive ID
        $category = DB::table('exam_categories')->where('slug', 'model-exam')->first();
        if ($category && $category->id > 0) {
            $categoryId = (int) $category->id;
        } else {
            // Also delete any stale row with id=0 or invalid values
            if ($category && $category->id <= 0) {
                DB::table('exam_categories')->where('id', $category->id)->delete();
            }
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Model Exam',
                'slug' => 'model-exam',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        $exam = DB::table('exams')->updateOrInsert(
            ['exam_title' => 'Chemical Engineering Model Examination'],
            [
                'description' => '100% Model Examination', 
                'category_id' => $categoryId,
                'created_by' => 1, // Assuming admin ID is 1
                'total_time' => 1440, // Default
                'created_at' => now(), 
                'updated_at' => now()
            ]
        );
        $examId = DB::table('exams')->where('exam_title', 'Chemical Engineering Model Examination')->value('id');

        $questions = require(base_path('questions_array.php'));

        // Seeding the questions
        if (is_array($questions)) {
            foreach ($questions as $q) {
                if (!is_array($q)) continue; // Skip invalid entries

                $qId = DB::table('questions')->insertGetId([
                    'question_text' => $q['text'] ?? 'No text',
                    'question_type' => 'multiple_choice',
                    'answer' => $q['answer'] ?? null,
                    'explanation' => $q['explanation'] ?? null,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('exam_questions')->insert([
                    'exam_id' => $examId,
                    'question_id' => $qId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (isset($q['options']) && is_array($q['options'])) {
                    foreach ($q['options'] as $index => $option) {
                        DB::table('question_options')->insert([
                            'question_id' => $qId,
                            'option_text' => $option['text'] ?? 'No option text',
                            'option_label' => chr(65 + $index),
                            'is_correct' => $option['is_correct'] ?? 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
            $this->command->info('Seeded ' . count($questions) . ' questions for Chemical Engineering Model Examination.');
        } else {
            $this->command->error('Questions data is not an array.');
        }
    }
}
