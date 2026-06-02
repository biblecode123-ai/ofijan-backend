<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class GenerateExplanationsWithAISeeder extends Seeder
{
    /**
     * Generate question explanations using OpenRouter API
     */
    public function run(): void
    {
        // Try to get API key from command line argument first, then from .env
        $apiKey = $this->command->ask('Enter your OpenRouter API key (or press Enter to use .env file)', env('OPENROUTER_API_KEY'));
        
        if (empty($apiKey)) {
            $this->command->error('❌ No OpenRouter API key provided.');
            $this->command->error('❌ Please provide the key or add OPENROUTER_API_KEY to .env file.');
            return;
        }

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

        // Filter questions that need explanations (empty or null)
        $questionsNeedingExplanations = array_filter($rows, function($row) {
            $explanation = trim($row[5] ?? '');
            return empty($explanation);
        });

        $this->command->info('Found ' . count($questionsNeedingExplanations) . ' questions needing explanations.');
        $this->command->info('⚠️  This will use OpenRouter API and may incur costs.');
        $this->command->warn('⚠️  Press Ctrl+C to cancel if you want to review first.');
        $this->command->warn('⚠️  Waiting 5 seconds before starting...');
        sleep(5);

        $processedCount = 0;
        $errorCount = 0;
        $skippedCount = 0;

        // Open CSV for writing
        $outputFile = fopen($csvFile, 'w');
        fputcsv($outputFile, $header);

        foreach ($rows as $row) {
            $questionId = $row[0];
            $questionText = $row[1];
            $explanation = trim($row[5] ?? '');

            // Skip if explanation already exists
            if (!empty($explanation)) {
                $skippedCount++;
                fputcsv($outputFile, $row);
                continue;
            }

            $this->command->info("Processing Question ID {$questionId}...");

            try {
                // Call OpenRouter API to generate explanation
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                    'HTTP-Referer' => 'http://localhost:3000',
                    'X-Title' => 'Ofijan Exam System',
                ])->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model' => 'openai/gpt-3.5-turbo',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a helpful assistant that generates clear, concise explanations for exam questions. Provide the explanation in 1-2 sentences explaining why the correct answer is right.'
                        ],
                        [
                            'role' => 'user',
                            'content' => 'Generate an explanation for this question: ' . $questionText
                        ]
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 200,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $content = $data['choices'][0]['message']['content'] ?? '';
                    
                    // Clean up the explanation
                    $explanation = trim(str_replace(['"', "'"], '', $content));
                    
                    if (!empty($explanation)) {
                        // Update the row with generated explanation
                        $row[5] = $explanation;
                        $processedCount++;
                        $this->command->info("✅ Generated explanation for Question ID {$questionId}");
                    } else {
                        $this->command->warn("⚠️  Empty explanation generated for Question ID {$questionId}");
                        $errorCount++;
                    }
                } else {
                    $this->command->error("❌ API error for Question ID {$questionId}: " . $response->body());
                    $errorCount++;
                }

                // Rate limiting - wait between requests
                sleep(1);

            } catch (\Exception $e) {
                $this->command->error("❌ Error processing Question ID {$questionId}: " . $e->getMessage());
                $errorCount++;
            }

            fputcsv($outputFile, $row);
        }

        fclose($outputFile);

        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  AI Explanation Generation Complete');
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('✅ Processed: ' . $processedCount);
        $this->command->info('⚠️  Skipped: ' . $skippedCount);
        $this->command->info('❌ Errors: ' . $errorCount);
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('⚠️  Please review the generated explanations in the CSV file.');
        $this->command->info('⚠️  After review, run: php artisan db:seed --class=Database\\Seeders\\Academic\\ImportRealOptionsSeeder');
    }
}
