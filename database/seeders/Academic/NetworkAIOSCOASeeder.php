<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NetworkAIOSCOASeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Network & System Administration / AI / Operating Systems / Computer Organization & Architecture Model Examination...');

        // Ensure exam category exists
        $category = DB::table('exam_categories')->where('slug', 'network-ai-os-coa')->first();
        if ($category && $category->id > 0) {
            $categoryId = (int) $category->id;
        } else {
            if ($category && $category->id <= 0) {
                DB::table('exam_categories')->where('id', $category->id)->delete();
            }
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Network / AI / OS / COA',
                'slug' => 'network-ai-os-coa',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Insert or update exam record
        DB::table('exams')->updateOrInsert(
            ['exam_title' => 'Network & System Administration / AI / Operating Systems / Computer Organization & Architecture Model Examination'],
            [
                'description' => 'Model examination covering network, AI, OS and computer organization topics.',
                'category_id' => $categoryId,
                'created_by' => DB::table('users')->value('id') ?? 1,
                'total_time' => 1440,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        $examId = DB::table('exams')->where('exam_title', 'Network & System Administration / AI / Operating Systems / Computer Organization & Architecture Model Examination')->value('id');

        // Load questions JSON (same location as other seeders)
        $jsonContent = file_get_contents(base_path('parsed_questions.json'));
        if (!mb_check_encoding($jsonContent, 'UTF-8')) {
            $this->command->error('parsed_questions.json is not UTF-8 encoded.');
            return;
        }
        // The file carries a leading "//" comment line, which is not valid JSON.
        $questions = json_decode($this->stripLeadingComments($jsonContent), true);

        if (!is_array($questions)) {
            $this->command->error('Failed to decode questions JSON: ' . json_last_error_msg());
            return;
        }

        $userId = DB::table('users')->value('id') ?? 1;

        foreach ($questions as $q) {
            if (!is_array($q)) {
                continue;
            }

            $qId = DB::table('questions')->insertGetId([
                'question_text' => $q['text'] ?? 'No text',
                'question_type' => 'multiple_choice',
                'answer' => $q['answer'] ?? null,
                'explanation' => $q['explanation'] ?? null,
                'bloom_level' => $q['bloom_level'] ?? null,
                'created_by' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('exam_questions')->insert([
                'exam_id' => $examId,
                'question_id' => $qId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (! empty($q['options']) && is_array($q['options'])) {
                foreach ($q['options'] as $index => $option) {
                    $optionText = $option['text'] ?? '';
                    $isCorrect = $option['is_correct'] ?? 0;
                    DB::table('question_options')->insert([
                        'question_id' => $qId,
                        'option_text' => $optionText,
                        'option_label' => chr(65 + $index),
                        'is_correct' => $isCorrect,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        $this->command->info('Seeded ' . count($questions) . ' questions for Network & System Administration / AI / Operating Systems / Computer Organization & Architecture Model Examination.');
    }

    /**
     * Strip leading "//" comment lines from a JSON payload.
     *
     * parsed_questions.json begins with a comment line, which makes it invalid
     * JSON for json_decode().
     */
    private function stripLeadingComments(string $content): string
    {
        $lines = preg_split('/\R/', $content) ?: [$content];
        $kept = [];

        foreach ($lines as $line) {
            if (trim($line) === '' || str_starts_with(trim($line), '//')) {
                continue;
            }
            $kept[] = $line;
        }

        return implode("\n", $kept);
    }
}
