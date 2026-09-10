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
        // Ensure exam exists or create it
        $examExists = DB::table('exams')->where('id', $examId)->exists();
        if (! $examExists) {
            DB::table('exams')->insert([
                'id' => $examId,
                'exam_title' => 'Computer Science Exit Exam 2018',
                'category_id' => DB::table('exam_categories')->where('slug', 'exit-exam')->value('id'),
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
        $questions = json_decode(File::get($jsonPath), true);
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

            // Options (assume array of ['label'=>..., 'option_text'=>...])
            if (!empty($questionData['options'])) {
                foreach ($questionData['options'] as $opt) {
                    $exists = DB::table('question_options')
                        ->where('question_id', $questionId)
                        ->where('label', $opt['label'])
                        ->exists();
                    if (! $exists) {
                        DB::table('question_options')->insert([
                            'question_id' => $questionId,
                            'label'       => $opt['label'],
                            'option_text' => $opt['option_text'],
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
