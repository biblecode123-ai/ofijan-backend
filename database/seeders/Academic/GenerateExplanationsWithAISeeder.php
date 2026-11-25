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
        // Get API key from .env file (production mode - no interactive prompts)
        $apiKey = env('OPENROUTER_API_KEY');
        
        if (empty($apiKey)) {
            $this->command->error('❌ No OpenRouter API key found in .env file.');
            $this->command->error('❌ Please add OPENROUTER_API_KEY to .env file.');
            return;
        }

        // Setup error logging
        $logFile = storage_path('logs/explanation_seeder_' . date('Y-m-d_H-i-s') . '.log');

        // Get all questions that need explanations directly from database
        $questionsNeedingExplanations = DB::table('questions')
            ->whereNull('explanation')
            ->orWhere('explanation', '')
            ->select('id', 'question_text')
            ->get();

        $this->command->info('Found ' . $questionsNeedingExplanations->count() . ' questions needing explanations.');
        $this->command->info('Starting AI explanation generation...');

        $processedCount = 0;
        $errorCount = 0;
        $skippedCount = 0;
        $totalQuestions = $questionsNeedingExplanations->count();
        $currentQuestion = 0;

        foreach ($questionsNeedingExplanations as $question) {
            $currentQuestion++;
            $questionId = $question->id;
            $questionText = $question->question_text;

            $this->command->info("Processing Question ID {$questionId} ({$currentQuestion}/{$totalQuestions})...");

            try {
                // Call OpenRouter API to generate explanation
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
                        // Update the question directly in database
                        DB::table('questions')
                            ->where('id', $questionId)
                            ->update(['explanation' => $explanation]);
                        
                        $processedCount++;
                        $this->command->info("✅ Generated explanation for Question ID {$questionId}");
                    } else {
                        $this->command->warn("⚠️  Empty explanation generated for Question ID {$questionId}");
                        $errorCount++;
                        // Log error to file
                        file_put_contents($logFile, date('Y-m-d H:i:s') . " - Empty explanation for Question ID {$questionId}\n", FILE_APPEND);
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
        $this->command->info('  AI Explanation Generation Complete');
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('✅ Processed: ' . $processedCount);
        $this->command->info('⚠️  Skipped: ' . $skippedCount);
        $this->command->info('❌ Errors: ' . $errorCount);
        $this->command->info('📝 Error log: ' . $logFile);
        $this->command->info('═══════════════════════════════════════');
    }
}
