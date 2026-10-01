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
        $userId = DB::table('users')->value('id') ?? 1;

        $jsonContent = file_get_contents(base_path('parsed_questions.json'));

        // json_decode only accepts UTF-8 — fail fast with a clear message otherwise
        if (!mb_check_encoding($jsonContent, 'UTF-8')) {
            $this->command->error('parsed_questions.json is not UTF-8 (likely UTF-16/UTF-8 BOM issue). Re-save the file as UTF-8 without BOM.');
            return;
        }

        // Strip full-line // and /* */ comments. A greedy '/\/\/.*/' regex is
        // NOT used here because it also truncates any question text that
        // contains a URL (e.g. "http://example.com"), silently corrupting it.
        $jsonContent = $this->stripJsonComments($jsonContent);

        $questions = json_decode($jsonContent, true);

        if (!is_array($questions)) {
            $this->command->error('Failed to decode questions JSON: ' . json_last_error_msg());
            return;
        }

        // Seeding the questions
        if (is_array($questions)) {
            foreach ($questions as $q) {
                if (!is_array($q)) continue; // Skip invalid entries

                $qId = DB::table('questions')->insertGetId([
                    'question_text' => $q['text'] ?? 'No text',
                    'question_type' => 'multiple_choice',
                    'created_by'   => $userId,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);

                DB::table('exam_questions')->insert([
                    'exam_id'    => $examId,
                    'question_id'=> $qId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if (isset($q['options']) && is_array($q['options'])) {
                    foreach ($q['options'] as $index => $option) {
                        $optionText = is_array($option) ? ($option['text'] ?? 'No option text') : $option;
                        $isCorrect = is_array($option) ? ($option['is_correct'] ?? 0) : 0;
                        DB::table('question_options')->insert([
                            'question_id' => $qId,
                            'option_text' => $optionText,
                            'option_label'=> chr(65 + $index),
                            'is_correct'  => $isCorrect,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                    }
                }
            }
            $this->command->info('Seeded ' . count($questions) . ' questions for Chemical Engineering Model Examination.');
        } else {
            $this->command->error('Questions data is not an array.');
            $this->command->error('JSON decode error: ' . json_last_error_msg());
        }
    }

    /**
     * Remove comment lines and a UTF-8 BOM from a JSON payload.
     *
     * Only full-line comments are stripped, so "//" occurring inside string
     * values (for example a URL) is preserved.
     */
    private function stripJsonComments(string $content): string
    {
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content) ?? $content;

        $insideBlock = false;
        $kept = [];

        foreach (preg_split('/\R/', $content) ?: [$content] as $line) {
            $trimmed = trim($line);

            if ($insideBlock) {
                if (str_contains($trimmed, '*/')) {
                    $insideBlock = false;
                }
                continue;
            }

            if (str_starts_with($trimmed, '/*')) {
                if (! str_contains($trimmed, '*/')) {
                    $insideBlock = true;
                }
                continue;
            }

            if ($trimmed === '' || str_starts_with($trimmed, '//')) {
                continue;
            }

            $kept[] = $line;
        }

        return implode("\n", $kept);
    }
}
