<?php

namespace App\Services;

use App\Models\Question;
use App\Models\AIQuestionExplanation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIExplanationService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl = 'https://api.openai.com/v1/chat/completions';

    public function __construct()
    {
        $this->apiKey = env('OPENAI_API_KEY') ?? config('services.openai.key') ?? '';
        $this->model = env('OPENAI_MODEL', 'gpt-4.1-mini');
    }

    /**
     * Get or generate AI explanation for a question and student's answer.
     *
     * @param \App\Models\Question $question
     * @param string $studentAnswer
     * @return string|null
     */
    public function getExplanation(Question $question, string $studentAnswer): ?string
    {
        // 1. Check database cache
        $cached = AIQuestionExplanation::where('question_id', $question->id)
            ->where('student_answer', $studentAnswer)
            ->first();

        if ($cached) {
            Log::info("AI Explanation cache HIT for question ID: {$question->id}");
            return $cached->ai_explanation;
        }

        Log::info("AI Explanation cache MISS for question ID: {$question->id}. Generating via OpenAI...");

        // 2. Generate with AI
        $explanation = $this->generateWithAI($question, $studentAnswer);

        if ($explanation) {
            // 3. Save to database cache
            try {
                AIQuestionExplanation::create([
                    'question_id' => $question->id,
                    'student_answer' => $studentAnswer,
                    'ai_explanation' => $explanation,
                ]);
            } catch (\Exception $e) {
                Log::error("Failed to cache AI Explanation: " . $e->getMessage());
            }
        }

        return $explanation;
    }

    /**
     * Call OpenAI API to generate explanation.
     */
    protected function generateWithAI(Question $question, string $studentAnswer): ?string
    {
        if (empty($this->apiKey)) {
            Log::error('OpenAI API key is missing in AIExplanationService.');
            return null;
        }

        // Load options relation if not loaded
        if (!$question->relationLoaded('options')) {
            $question->load('options');
        }

        $questionText = $question->question_text;
        $manualExplanation = $question->explanation ?? 'No manual explanation provided.';
        
        // Find correct answer & options context
        $correctAnswer = '';
        $optionsText = '';
        if ($question->options->isNotEmpty()) {
            foreach ($question->options as $option) {
                $label = $option->option_label ?? '';
                $optionsText .= "- Option " . ($label ? "{$label}: " : "") . $option->option_text . "\n";
                if ($option->is_correct) {
                    $correctAnswer = ($label ? "{$label} - " : "") . $option->option_text;
                }
            }
        } else {
            $correctAnswer = $question->answer ?? 'Not specified';
        }

        $prompt = "You are a premium, supportive, and educational AI Tutor. Explain this question to a student who is studying.\n\n"
            . "Question: {$questionText}\n"
            . ($optionsText ? "Options:\n{$optionsText}\n" : "")
            . "Student's Selected Answer: {$studentAnswer}\n"
            . "Correct Answer: {$correctAnswer}\n"
            . "Base/Manual Explanation: {$manualExplanation}\n\n"
            . "Requirements:\n"
            . "- Explain the core concept deeply in clear, beginner-friendly language.\n"
            . "- Explain why the correct answer is correct.\n"
            . "- Gently explain why the wrong options (especially the student's selected answer if wrong) are wrong.\n"
            . "- Provide a real-world example to clarify the concept.\n"
            . "- Provide a memory trick or mnemonic to help them retain this knowledge.\n"
            . "- Encourage learning and stay highly supportive.\n\n"
            . "Format the response using clean Markdown with headings, bullet points, and key points highlighted in bold.";

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => "Bearer {$this->apiKey}",
                    'Content-Type' => 'application/json',
                ])
                ->post($this->baseUrl, [
                    'model' => $this->model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a professional educational tutor designed to help students learn effectively. Return your response in beautifully formatted markdown.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.7,
                    'max_tokens' => 2048,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['choices'][0]['message']['content'] ?? null;
            }

            Log::error('AIExplanationService API error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('AIExplanationService Exception: ' . $e->getMessage());
            return null;
        }
    }
}
