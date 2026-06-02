<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class GenerateOptionsWithAISeeder extends Seeder
{
    /**
     * Generate question options using OpenAI API
     */
    public function run(): void
    {
        // Get API key from .env file (production mode - no interactive prompts)
        $apiKey = env('OPENAI_API_KEY');

        if (empty($apiKey)) {
            $this->command->error('❌ No OpenAI API key found in .env file.');
            $this->command->error('❌ Please add OPENAI_API_KEY to .env file.');
            return;
        }

        // Setup error logging
        $logFile = storage_path('logs/options_seeder_' . date('Y-m-d_H-i-s') . '.log');

        $csvFile = database_path('seeders/questions_needing_fix.csv');

        if (!file_exists($csvFile)) {
            $this->command->error('❌ CSV file not found: ' . $csvFile);
            $this->command->error('❌ Please run FixDummyOptionsSeeder first to generate the CSV file.');
            return;
        }

        $this->command->info('Reading questions from CSV file...');

        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file); // Skip header

        $rows = [];
        while (($row = fgetcsv($file)) !== false) {
            $rows[] = $row;
        }
        fclose($file);

        $this->command->info('Found ' . count($rows) . ' questions to process.');
        $this->command->info('Starting AI option generation...');

        $processedCount = 0;
        $errorCount = 0;
        $skippedCount = 0;
        $totalQuestions = count($rows);
        $currentQuestion = 0;

        // Open CSV for writing
        $outputFile = fopen($csvFile, 'w');
        fputcsv($outputFile, $header);

        foreach ($rows as $row) {
            $currentQuestion++;
            $questionId = $row[0];
            $questionText = $row[1];
            $questionType = $row[2];
            $topicId = $row[3];
            $topicName = $row[4];
            $explanation = $row[5];
            $option1 = trim($row[6] ?? '');
            $option2 = trim($row[7] ?? '');
            $option3 = trim($row[8] ?? '');
            $option4 = trim($row[9] ?? '');
            $correctOptionIndex = trim($row[10] ?? '');

            // Skip if options are already filled (not dummy)
            if (!empty($option1) && !empty($option2) && !empty($option3) && !empty($option4)) {
                if (!str_contains($option1, 'Dummy Option') && !str_contains($option2, 'Dummy Option')) {
                    $skippedCount++;
                    fputcsv($outputFile, $row);
                    continue;
                }
            }

            $this->command->info("Processing Question ID {$questionId} ({$currentQuestion}/{$totalQuestions})...");

            try {
                // Call OpenAI API to generate options
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a helpful assistant that generates multiple choice question options. Return ONLY a JSON array with 4 options and indicate which is correct. Format: [{"option": "text", "is_correct": true/false}, ...]'
                        ],
                        [
                            'role' => 'user',
                            'content' => 'Generate 4 multiple choice options for this question: ' . $questionText . '. Make one option correct and three incorrect but plausible.'
                        ]
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 500,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $content = $data['choices'][0]['message']['content'] ?? '';

                    // Parse the response
                    $options = $this->parseAIResponse($content);

                    if ($options && count($options) === 4) {
                        // Update the row with generated options
                        $row[6] = $options[0]['option'];
                        $row[7] = $options[1]['option'];
                        $row[8] = $options[2]['option'];
                        $row[9] = $options[3]['option'];

                        // Find correct option index
                        foreach ($options as $index => $opt) {
                            if ($opt['is_correct']) {
                                $row[10] = $index;
                                break;
                            }
                        }

                        $processedCount++;
                        $this->command->info("✅ Generated options for Question ID {$questionId}");
                        fputcsv($outputFile, $row);
                    } else {
                        $this->command->warn("⚠️  Failed to parse AI response for Question ID {$questionId}");
                        $errorCount++;
                        fputcsv($outputFile, $row); // Keep original
                        // Log error to file
                        file_put_contents($logFile, date('Y-m-d H:i:s') . " - Failed to parse AI response for Question ID {$questionId}\n", FILE_APPEND);
                    }
                } else {
                    $this->command->error("❌ API error for Question ID {$questionId}: " . $response->body());
                    $errorCount++;
                    fputcsv($outputFile, $row); // Keep original
                    // Log error to file
                    file_put_contents($logFile, date('Y-m-d H:i:s') . " - API error for Question ID {$questionId}: " . $response->body() . "\n", FILE_APPEND);
                }

                // Rate limiting - wait between requests
                sleep(1);

            } catch (\Exception $e) {
                $this->command->error("❌ Error processing Question ID {$questionId}: " . $e->getMessage());
                $errorCount++;
                fputcsv($outputFile, $row); // Keep original
                // Log error to file
                file_put_contents($logFile, date('Y-m-d H:i:s') . " - Exception for Question ID {$questionId}: " . $e->getMessage() . "\n", FILE_APPEND);
            }
        }

        fclose($outputFile);

        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  AI Option Generation Complete');
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('✅ Processed: ' . $processedCount);
        $this->command->info('⚠️  Skipped: ' . $skippedCount);
        $this->command->info('❌ Errors: ' . $errorCount);
        $this->command->info('📝 Error log: ' . $logFile);
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('⚠️  Please review the generated options in the CSV file.');
        $this->command->info('⚠️  After review, run: php artisan db:seed --class=Database\\Seeders\\Academic\\ImportRealOptionsSeeder');
    }

    /**
     * Parse AI response to extract options
     */
    private function parseAIResponse($content): ?array
    {
        // Try to extract JSON from the response
        if (preg_match('/\[(.*)\]/s', $content, $matches)) {
            $json = '[' . $matches[1] . ']';
            $options = json_decode($json, true);

            if (is_array($options) && count($options) === 4) {
                return $options;
            }
        }

        // Fallback: try to parse as plain JSON
        $options = json_decode($content, true);
        if (is_array($options) && count($options) === 4) {
            return $options;
        }

        return null;
    }
}