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
        // Get API key from .env file (production mode - no interactive prompts)
        $apiKey = env('OPENROUTER_API_KEY');
        
        if (empty($apiKey)) {
            $this->command->error('❌ No OpenRouter API key found in .env file.');
            $this->command->error('❌ Please add OPENROUTER_API_KEY to .env file.');
            return;
        }

        // Setup error logging
        $logFile = storage_path('logs/topic_seeder_' . date('Y-m-d_H-i-s') . '.log');

        // Get all existing topics from database to avoid duplicates
        $existingTopics = DB::table('topics')->select('id', 'topic_name')->get();
        $existingTopicNames = $existingTopics->pluck('topic_name')->toArray();

        // Get all questions from database
        $allQuestions = DB::table('questions')
            ->select('id', 'question_text', 'topic_id')
            ->get();

        $this->command->info('Found ' . $allQuestions->count() . ' questions to process.');
        $this->command->info('Starting AI topic assignment...');

        $processedCount = 0;
        $errorCount = 0;
        $skippedCount = 0;
        $totalQuestions = $allQuestions->count();
        $currentQuestion = 0;

        foreach ($allQuestions as $question) {
            $currentQuestion++;
            $questionId = $question->id;
            $questionText = $question->question_text;

            $this->command->info("Processing Question ID {$questionId} ({$currentQuestion}/{$totalQuestions})...");

            try {
                // Call OpenRouter API to generate topic
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                    'HTTP-Referer' => request()->getSchemeAndHttpHost(),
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
                        DB::table('questions')
                            ->where('id', $questionId)
                            ->update(['topic_id' => $existingTopicId]);
                        $processedCount++;
                        $this->command->info("✅ Assigned existing topic ID {$existingTopicId} to Question ID {$questionId}");
                    } else {
                        // Create new topic
                        $newTopicName = $generatedTopic;
                        
                        // Insert new topic into database (let database auto-generate ID)
                        $newTopicId = DB::table('topics')->insertGetId([
                            'topic_name' => $newTopicName,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        
                        // Add to existing topics for future checks
                        $existingTopics->push((object)['id' => $newTopicId, 'topic_name' => $newTopicName]);
                        
                        // Update question with new topic
                        DB::table('questions')
                            ->where('id', $questionId)
                            ->update(['topic_id' => $newTopicId]);
                        
                        $processedCount++;
                        $this->command->info("✅ Created and assigned new topic '{$newTopicName}' (ID: {$newTopicId}) to Question ID {$questionId}");
                    }
                } else {
                    $this->command->error("❌ API error for Question ID {$questionId}: " . $response->body());
                    $errorCount++;
                    // Log error to file
                    file_put_contents($logFile, date('Y-m-d H:i:s') . " - API error for Question ID {$questionId}: " . $response->body() . "\n", FILE_APPEND);
                }

                // Rate limiting - wait between requests
                sleep(1);

            } catch (\Exception $e) {
                $this->command->error("❌ Error processing Question ID {$questionId}: " . $e->getMessage());
                $errorCount++;
                // Log error to file
                file_put_contents($logFile, date('Y-m-d H:i:s') . " - Exception for Question ID {$questionId}: " . $e->getMessage() . "\n", FILE_APPEND);
            }
        }

        $this->command->info('═══════════════════════════════════════');
        $this->command->info('  AI Topic Assignment Complete');
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('✅ Processed: ' . $processedCount);
        $this->command->info('⚠️  Skipped: ' . $skippedCount);
        $this->command->info('❌ Errors: ' . $errorCount);
        $this->command->info('📝 Error log: ' . $logFile);
        $this->command->info('═══════════════════════════════════════');
    }
}
