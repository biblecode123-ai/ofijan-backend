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

            // Retry logic with exponential backoff
            $maxRetries = 3;
            $retryCount = 0;
            $success = false;

            while ($retryCount < $maxRetries && !$success) {
                try {
                    // Call OpenRouter API to generate topic with increased timeout
                    $response = Http::timeout(90)->withHeaders([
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
                        $success = true;
                    } else {
                        $statusCode = $response->status();
                        $errorBody = $response->body();
                        
                        // Retry on 502, 503, 504, 429 (rate limit) errors
                        if (in_array($statusCode, [502, 503, 504, 429]) && $retryCount < $maxRetries - 1) {
                            $retryCount++;
                            $waitTime = pow(2, $retryCount) * 2; // Exponential backoff: 2s, 4s, 8s
                            $this->command->warn("⚠️  Rate limit or server error ({$statusCode}). Retrying in {$waitTime}s... (Attempt {$retryCount}/{$maxRetries})");
                            sleep($waitTime);
                            continue;
                        }
                        
                        $this->command->error("❌ API error for Question ID {$questionId}: " . $errorBody);
                        $errorCount++;
                        file_put_contents($logFile, date('Y-m-d H:i:s') . " - API error for Question ID {$questionId}: " . $errorBody . "\n", FILE_APPEND);
                        $success = false;
                    }

                    // Rate limiting - wait between successful requests
                    if ($success) {
                        sleep(2);
                    }

                } catch (\Exception $e) {
                    $retryCount++;
                    
                    // Retry on timeout or connection errors
                    if (strpos($e->getMessage(), 'timeout') !== false || strpos($e->getMessage(), 'cURL error') !== false) {
                        if ($retryCount < $maxRetries) {
                            $waitTime = pow(2, $retryCount) * 2; // Exponential backoff
                            $this->command->warn("⚠️  Timeout or connection error. Retrying in {$waitTime}s... (Attempt {$retryCount}/{$maxRetries})");
                            sleep($waitTime);
                            continue;
                        }
                    }
                    
                    $this->command->error("❌ Error processing Question ID {$questionId}: " . $e->getMessage());
                    $errorCount++;
                    file_put_contents($logFile, date('Y-m-d H:i:s') . " - Exception for Question ID {$questionId}: " . $e->getMessage() . "\n", FILE_APPEND);
                    $success = false;
                }
            }

            // Skip to next question if all retries failed
            if (!$success) {
                $this->command->warn("⏭️  Skipping Question ID {$questionId} after {$maxRetries} failed attempts");
                $skippedCount++;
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
