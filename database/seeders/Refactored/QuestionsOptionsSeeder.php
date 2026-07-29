<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionsOptionsSeeder extends Seeder
{
    public function run(): void
    {
        DB::beginTransaction();
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('question_options')->delete();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        // Run large seeder parts in separate PHP subprocesses with raised memory
        $php = defined('PHP_BINARY') ? PHP_BINARY : 'php';
        $artisan = base_path('artisan');
        $parts = [
            database_path('seeders/Refactored/QuestionsOptionsSeederPart1.php') => 'Database\\Seeders\\Refactored\\QuestionsOptionsSeederPart1',
            database_path('seeders/Refactored/QuestionsOptionsSeederPart2.php') => 'Database\\Seeders\\Refactored\\QuestionsOptionsSeederPart2',
        ];
        foreach ($parts as $file => $class) {
            if (!file_exists($file)) {
                continue;
            }
            $this->command?->info("Seeding part: $class (subprocess)");
            $cmd = escapeshellarg($php) . ' -d memory_limit=1G ' . escapeshellarg($artisan) . ' db:seed --class="' . $class . '" --force';
            $output = [];
            $exit = 0;
            exec($cmd, $output, $exit);
            if ($exit !== 0) {
                $msg = implode("\n", $output);
                throw new \RuntimeException("Seeder part $class failed with exit $exit: $msg");
            }
        }

        $this->seedPartFixCorrectAnswers();
    }

    /**
     * Fix is_correct=1 for questions where the answer is known
     * but was not properly marked in the raw seeder data.
     */
    private function seedPartFixCorrectAnswers(): void
    {
        // 1. Clean up orphaned question_options (QIDs not in questions table)
        $deletedOrphans = DB::delete("
            DELETE qo FROM question_options qo
            LEFT JOIN questions q ON q.id = qo.question_id
            WHERE q.id IS NULL
        ");
        if ($deletedOrphans) {
            $this->command?->info("Cleaned up $deletedOrphans orphaned question_options.");
        }

        // 2. Fix by matching explanation (single letter a-d) to option_label
        $fixedByLabel = DB::update("
            UPDATE question_options qo
            JOIN questions q ON q.id = qo.question_id
            SET qo.is_correct = 1
            WHERE qo.is_correct = 0
              AND q.answer IS NOT NULL
              AND q.explanation IS NOT NULL
              AND LENGTH(TRIM(q.explanation)) = 1
              AND LOWER(TRIM(q.explanation)) = LOWER(TRIM(qo.option_label))
        ");
        if ($fixedByLabel) {
            $this->command?->info("Fixed $fixedByLabel by matching explanation to option_label.");
        }

        // 3. For questions still missing is_correct, try exact match
        //    between answer text and option_text
        $fixedByText = DB::update("
            UPDATE question_options qo
            JOIN questions q ON q.id = qo.question_id
            SET qo.is_correct = 1
            WHERE qo.is_correct = 0
              AND q.answer IS NOT NULL
              AND TRIM(REPLACE(REPLACE(REPLACE(q.answer, '\n', ''), '\r', ''), '\\n', ''))
                = TRIM(REPLACE(REPLACE(REPLACE(qo.option_text, '\n', ''), '\r', ''), '\\n', ''))
        ");
        if ($fixedByText) {
            $this->command?->info("Fixed $fixedByText by exact answer-to-text match.");
        }

        // 4. Fix questions where explanation says option X but wrong option was marked correct
        $fixes = [
            [2778, 11012, 11011],   // QID 2778: should be option 11011, not 11012
            [3190, 12658, 12656],   // QID 3190: should be option 12656, not 12658
            [7594, 30198, 30200],   // QID 7594: should be option 30200, not 30198
            [10137, 40369, 40367],  // QID 10137: should be option 40367, not 40369
        ];
        $fixedWrong = 0;
        foreach ($fixes as [$qid, $oldOptionId, $newOptionId]) {
            DB::update(
                "UPDATE question_options SET is_correct = 0 WHERE id = ? AND question_id = ?",
                [$oldOptionId, $qid]
            );
            $affected = DB::update(
                "UPDATE question_options SET is_correct = 1 WHERE id = ? AND question_id = ?",
                [$newOptionId, $qid]
            );
            if ($affected) $fixedWrong++;
        }
        if ($fixedWrong) {
            $this->command?->info("Fixed $fixedWrong questions where wrong option was marked correct.");
        }
    }
}
