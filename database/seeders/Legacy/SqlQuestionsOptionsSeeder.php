<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\QuestionOption;

class SqlQuestionsOptionsSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('question_options')) {
            $this->command->warn('Table question_options does not exist. Skipping seeder.');
            return;
        }

        // Pre-fetch all valid question IDs for fast lookup
        $validQuestionIds = \App\Models\Question::pluck('id')->flip()->toArray();

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $batch = [];
        $batchSize = 500;
        $total = 0;

        $this->parseSqlStream('clean/question_options.sql', [
            'questions_options' => function (array $data) use ($validQuestionIds, &$batch, &$total, $batchSize) {
                $questionId = empty($data['question_id']) ? null : (int) $data['question_id'];

                // Skip options that reference non-existent questions
                if (!$questionId || !isset($validQuestionIds[$questionId])) {
                    return;
                }

                $optionText = $data['option'] ?? '';

                // Skip dummy options created by previous seeder runs
                if (preg_match('/^Option [A-Z] for question \d+$/', $optionText)) {
                    return;
                }

                $batch[] = [
                    'id'          => (int) $data['id'],
                    'question_id' => $questionId,
                    'option_text' => $this->cleanText($optionText ?: '[Empty Option]'),
                    'is_correct'  => (bool) ($data['correct'] ?? false),
                ];

                // Flush in batches of 500
                if (count($batch) >= $batchSize) {
                    \Illuminate\Support\Facades\DB::table('question_options')->insertOrIgnore($batch);
                    $total += count($batch);
                    $batch = [];
                }
            }
        ]);

        // Insert any remaining records
        if (!empty($batch)) {
            \Illuminate\Support\Facades\DB::table('question_options')->insertOrIgnore($batch);
            $total += count($batch);
        }

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info("Question Options migrated successfully! Total inserted: {$total}");
    }

    private function cleanText(?string $text): ?string
    {
        if ($text === null || $text === '') {
            return $text;
        }

        if (str_starts_with($text, 'eyJpdiI6')) {
            return $text;
        }

        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace(['&nbsp;', "\xc2\xa0"], ' ', $text);
        $text = strip_tags($text);
        $text = preg_replace('/<[^>]*>/', '', $text);
        return trim($text);
    }
}
