<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportRealOptionsSeeder extends Seeder
{
    /**
     * Import real options, explanations, and topics from CSV file
     */
    public function run(): void
    {
        $csvFile = database_path('seeders/questions_needing_fix.csv');
        
        if (!file_exists($csvFile)) {
            $this->command->error('❌ CSV file not found: ' . $csvFile);
            $this->command->error('❌ Please run FixDummyOptionsSeeder first to generate the CSV file.');
            return;
        }

        $this->command->info('Reading fixes from CSV file...');

        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file); // Skip header

        $updatedCount = 0;
        $errorCount = 0;
        $topicUpdatedCount = 0;
        $explanationUpdatedCount = 0;
        $optionsUpdatedCount = 0;

        while (($row = fgetcsv($file)) !== false) {
            $questionId = $row[0];
            $topicId = trim($row[3] ?? '');
            $explanation = trim($row[6] ?? '');
            $option1 = trim($row[7] ?? '');
            $option2 = trim($row[8] ?? '');
            $option3 = trim($row[9] ?? '');
            $option4 = trim($row[10] ?? '');
            $correctOptionIndex = trim($row[11] ?? '');

            // Skip if row is empty
            if (empty($questionId)) {
                continue;
            }

            // Update explanation if provided
            if (!empty($explanation)) {
                DB::table('questions')
                    ->where('id', $questionId)
                    ->update(['explanation' => $explanation]);
                $explanationUpdatedCount++;
            }

            // Update topic if provided
            if (!empty($topicId) && is_numeric($topicId)) {
                DB::table('questions')
                    ->where('id', $questionId)
                    ->update(['topic_id' => $topicId]);
                $topicUpdatedCount++;
            }

            // Update options if provided
            if (!empty($option1) && !empty($option2) && !empty($option3) && !empty($option4)) {
                // Skip if options are still dummy
                if (str_contains($option1, 'Dummy Option') || str_contains($option2, 'Dummy Option')) {
                    $this->command->warn("⚠️  Question ID {$questionId} still has dummy options, skipping options update...");
                    $errorCount++;
                } else {
                    // Delete existing options for this question
                    DB::table('question_options')->where('question_id', $questionId)->delete();

                    // Insert new options
                    $options = [
                        ['question_id' => $questionId, 'option_text' => $option1, 'is_correct' => ($correctOptionIndex == 0) ? 1 : 0],
                        ['question_id' => $questionId, 'option_text' => $option2, 'is_correct' => ($correctOptionIndex == 1) ? 1 : 0],
                        ['question_id' => $questionId, 'option_text' => $option3, 'is_correct' => ($correctOptionIndex == 2) ? 1 : 0],
                        ['question_id' => $questionId, 'option_text' => $option4, 'is_correct' => ($correctOptionIndex == 3) ? 1 : 0],
                    ];

                    DB::table('question_options')->insert($options);
                    $optionsUpdatedCount++;
                }
            }

            $updatedCount++;
        }

        fclose($file);

        $this->command->info('✅ Successfully processed ' . $updatedCount . ' questions.');
        $this->command->info('   - Topics updated: ' . $topicUpdatedCount);
        $this->command->info('   - Explanations updated: ' . $explanationUpdatedCount);
        $this->command->info('   - Options updated: ' . $optionsUpdatedCount);
        
        if ($errorCount > 0) {
            $this->command->warn('⚠️  Skipped options update for ' . $errorCount . ' questions due to dummy options.');
        }

        $this->command->info('✅ You can now delete the CSV file if desired.');
    }
}
