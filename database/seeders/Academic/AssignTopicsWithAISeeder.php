<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class AssignTopicsWithAISeeder extends Seeder
{
    /**
     * Assign topics to questions using OpenRouter API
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

        // Get all existing topics from database to avoid duplicates
        $existingTopics = DB::table('topics')->select('id', 'topic_name')->get();
        $existingTopicNames = $existingTopics->pluck('topic_name')->toArray();
        $nextTopicId = $existingTopics->max('id') + 1;

        $csvFile = database_path('seeders/questions_needing_fix.csv');
        
        if (!file_exists($csvFile)) {
            $this->command->error('❌ CSV file not found: ' . $csvFile);
            $this->command->error('❌ Please run FixDummyOptionsSeeder first to generate the CSV file.');
            return;
        }

        $this->command->info('Reading questions from CSV file...');
        $this->command->info('AI will generate specific topics for each question.');

        $file = fopen($csvFile, 'r');
        $header = fgetcsv($file); // Skip header

        $rows = [];
        while (($row = fgetcsv($file)) !== false) {
            $rows[] = $row;
        }
        fclose($file);

        // Process ALL questions to re-assign topics based on AI analysis
        $this->command->info('Found ' . count($rows) . ' questions to re-assign topics.');
        $this->command->info('⚠️  This will use OpenRouter API to analyze each question and assign appropriate topics.');
        $this->command->warn('⚠️  This will replace ALL existing topic assignments.');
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
            $topicId = trim($row[3] ?? '');

            // Process ALL questions to re-assign topics based on AI
            $this->command->info("Processing Question ID {$questionId}...");

            try {
                // Call OpenRouter API to generate topic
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
                            'content' => 'You are a helpful assistant that generates specific topic names for exam questions. Generate a short, descriptive topic name (2-4 words) that best describes the subject area of the question. Return ONLY the topic name, no other text.'
                        ],
                        [
                            'role' => 'user',
                            'content' => 'Generate a specific topic name for this question: ' . $questionText
                        ]
                    ],
                    'temperature' => 0.5,
                    'max_tokens' => 30,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $content = $data['choices'][0]['message']['content'] ?? '';
                    
                    // Clean up the topic name
                    $generatedTopic = trim(str_replace(['"', "'", '.'], '', $content));
                    
                    // Check if topic already exists
                    $existingTopicId = null;
                    foreach ($existingTopics as $topic) {
                        if (stripos($topic->topic_name, $generatedTopic) !== false || stripos($generatedTopic, $topic->topic_name) !== false) {
                            $existingTopicId = $topic->id;
                            break;
                        }
                    }

                    if ($existingTopicId) {
                        // Use existing topic
                        $row[3] = $existingTopicId;
                        $row[4] = $existingTopics->where('id', $existingTopicId)->first()->topic_name;
                        $processedCount++;
                        $this->command->info("✅ Assigned existing topic '{$row[4]}' to Question ID {$questionId}");
                    } else {
                        // Create new topic
                        $newTopicName = $generatedTopic;
                        
                        // Insert new topic into database (let database auto-generate ID)
                        $newTopicId = DB::table('topics')->insertGetId([
                            'topic_name' => $newTopicName,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        
                        // Update the row with new topic
                        $row[3] = $newTopicId;
                        $row[4] = $newTopicName;
                        $processedCount++;
                        $this->command->info("✅ Created and assigned new topic '{$newTopicName}' (ID: {$newTopicId}) to Question ID {$questionId}");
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
        $this->command->info('  AI Topic Assignment Complete');
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('✅ Processed: ' . $processedCount);
        $this->command->info('⚠️  Skipped: ' . $skippedCount);
        $this->command->info('❌ Errors: ' . $errorCount);
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('⚠️  Please review the assigned topics in the CSV file.');
        $this->command->info('⚠️  After review, run: php artisan db:seed --class=Database\\Seeders\\Academic\\ImportRealOptionsSeeder');
    }
}
