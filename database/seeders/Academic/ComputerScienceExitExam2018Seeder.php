<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ComputerScienceExitExam2018Seeder extends Seeder
{
    public function run()
    {
        $examId = 10007;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (! $categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Ensure exam exists or create it
        $examExists = DB::table('exams')->where('id', $examId)->exists();
        if (! $examExists) {
            DB::table('exams')->insert([
                'id' => $examId,
                'exam_title' => 'Computer Science Exit Exam 2018',
                'category_id' => $categoryId,
                // 'exam_type' column omitted as it may not exist in current schema

                'total_time' => 120,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $jsonPath = base_path('computer_science_exit_2018_questions.json');
        if (!File::exists($jsonPath)) {
            $this->command->error('JSON file not found: ' . $jsonPath);
            return;
        }
        // Strip a UTF-8 BOM if present; json_decode() rejects it.
        $raw = File::get($jsonPath);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
        $questions = json_decode($raw, true);
        if (!is_array($questions)) {
            $this->command->error('Invalid JSON in ' . $jsonPath . ': ' . json_last_error_msg());
            return;
        }
        foreach ($questions as $questionData) {
            // Insert or get existing question
            $question = DB::table('questions')
                ->where('question_text', $questionData['question_text'])
                ->first();
            if (! $question) {
                $questionId = DB::table('questions')->insertGetId([
                    'question_text'   => $questionData['question_text'],
                    'question_type'   => $questionData['question_type'] ?? 'multiple_choice',
                    'explanation'     => $questionData['explanation'] ?? null,
                    'bloom_level'     => $questionData['bloom_level'] ?? null,
                    'created_by'      => 1,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            } else {
                $questionId = $question->id;
            }

            // Options
            if (!empty($questionData['options'])) {
                foreach ($questionData['options'] as $opt) {
                    $label = $opt['label'] ?? $opt['option_label'] ?? 'a';
                    $text = $opt['text'] ?? $opt['option_text'] ?? '';
                    $isCorrect = $opt['is_correct'] ?? 0;

                    $exists = DB::table('question_options')
                        ->where('question_id', $questionId)
                        ->where('option_label', $label)
                        ->exists();
                    if (! $exists) {
                        DB::table('question_options')->insert([
                            'question_id' => $questionId,
                            'option_label'=> $label,
                            'option_text' => $text,
                            'is_correct'  => $isCorrect,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                    }
                }
            }

            // Link question to exam if not already linked
            $linkExists = DB::table('exam_questions')
                ->where('exam_id', $examId)
                ->where('question_id', $questionId)
                ->exists();
            if (! $linkExists) {
                DB::table('exam_questions')->insert([
                    'exam_id'     => $examId,
                    'question_id' => $questionId,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }
    }
}
?>
