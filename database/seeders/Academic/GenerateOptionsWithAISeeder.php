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

        // Get all questions with dummy options directly from database
        $questionsNeedingOptions = DB::table('questions')
            ->leftJoin('question_options', 'questions.id', '=', 'question_options.question_id')
            ->where('question_options.option_text', 'like', 'Dummy Option%')
            ->orWhereNull('question_options.option_text')
            ->select('questions.id', 'questions.question_text', 'questions.question_type')
            ->distinct()
            ->get();

        $this->command->info('Found ' . $questionsNeedingOptions->count() . ' questions needing options.');
        $this->command->info('Starting AI option generation...');

        $processedCount = 0;
        $errorCount = 0;
        $skippedCount = 0;
        $totalQuestions = $questionsNeedingOptions->count();
        $currentQuestion = 0;

        foreach ($questionsNeedingOptions as $question) {
            $currentQuestion++;
            $questionId = $question->id;
            $questionText = $question->question_text;
            $questionType = $question->question_type;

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
                        // Delete existing dummy options for this question
                        DB::table('question_options')
                            ->where('question_id', $questionId)
                            ->delete();

                        // Insert new options
                        foreach ($options as $index => $opt) {
                            DB::table('question_options')->insert([
                                'question_id' => $questionId,
                                'option_text' => $opt['option'],
                                'is_correct' => $opt['is_correct'] ? 1 : 0,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }

                        $processedCount++;
                        $this->command->info("✅ Generated options for Question ID {$questionId}");
                    } else {
                        $this->command->warn("⚠️  Failed to parse AI response for Question ID {$questionId}");
                        $errorCount++;
                        // Log error to file
                        file_put_contents($logFile, date('Y-m-d H:i:s') . " - Failed to parse AI response for Question ID {$questionId}\n", FILE_APPEND);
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
        $this->command->info('  AI Option Generation Complete');
        $this->command->info('═══════════════════════════════════════');
        $this->command->info('✅ Processed: ' . $processedCount);
        $this->command->info('⚠️  Skipped: ' . $skippedCount);
        $this->command->info('❌ Errors: ' . $errorCount);
        $this->command->info('📝 Error log: ' . $logFile);
        $this->command->info('═══════════════════════════════════════');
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
