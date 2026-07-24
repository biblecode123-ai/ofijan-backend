<?php

namespace App\Services\AIImport;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIProviderManager
{
    private string $provider;
    private string $model;
    private float $temperature;
    private int $maxTokens;
    private string $apiKey;
    private int $retryCount;

    public function __construct(?string $provider = null, ?string $model = null)
    {
        $this->provider = $provider ?? (string) SystemSetting::get('ai_import_provider', config('services.ai_import.provider', 'openrouter')));
        $this->model = $model ?? (string) SystemSetting::get('ai_import_model', config('services.ai_import.model', 'openai/gpt-4o-mini')));
        $this->temperature = (float) SystemSetting::get('ai_import_temperature', config('services.ai_import.temperature', 0.3)));
        $this->maxTokens = (int) SystemSetting::get('ai_import_max_tokens', config('services.ai_import.max_tokens', 4000)));
        $this->retryCount = (int) SystemSetting::get('ai_import_retry_count', config('services.ai_import.retry_count', 3)));
        $this->apiKey = $this->resolveApiKey();
    }

    private function resolveApiKey(): string
    {
        return match ($this->provider) {
            'openrouter' => (string) SystemSetting::get('openrouter_api_key', config('services.openrouter.key', '')),
            'openai' => (string) SystemSetting::get('ai_api_key', config('services.openai.key', '')),
            'gemini' => (string) SystemSetting::get('gemini_api_key', config('services.gemini.key', '')),
            'claude' => (string) SystemSetting::get('claude_api_key', config('services.claude.key', '')),
            default => '',
        };
    }

    public function generateStructuredResponse(string $systemPrompt, string $userPrompt): array
    {
        $lastException = null;

        for ($attempt = 1; $attempt <= $this->retryCount; $attempt++) {
            try {
                $response = $this->callApi($systemPrompt, $userPrompt);
                $parsed = json_decode($response, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $response = $this->extractJsonFromResponse($response);
                    $parsed = json_decode($response, true);
                }

                if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
                    throw new \RuntimeException('Invalid JSON response from AI provider');
                }

                return $parsed;
            } catch (\Throwable $e) {
                $lastException = $e;
                Log::warning("AI provider attempt {$attempt}/{$this->retryCount} failed: " . $e->getMessage());

                if ($attempt < $this->retryCount) {
                    sleep(min(2 * $attempt, 10));
                }
            }
        }

        throw new \RuntimeException("AI provider failed after {$this->retryCount} attempts: " . ($lastException?->getMessage() ?? 'Unknown error'));
    }

    private function callApi(string $systemPrompt, string $userPrompt): string
    {
        return match ($this->provider) {
            'openrouter' => $this->callOpenRouter($systemPrompt, $userPrompt),
            'openai' => $this->callOpenAI($systemPrompt, $userPrompt),
            'gemini' => $this::callGemini($systemPrompt, $userPrompt),
            'claude' => $this->callClaude($systemPrompt, $userPrompt),
            default => throw new \RuntimeException("Unsupported AI provider: {$this->provider}"),
        };
    }

    private function callOpenRouter(string $systemPrompt, string $userPrompt): string
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
            'HTTP-Referer' => config('app.url', 'https://ofijan.barakaagroplc.com'),
        ])->timeout(120)->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => $this->model,
            'temperature' => $this->temperature,
            'max_tokens' => $this->maxTokens,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
        ]);

        if ($response->failed()) {
            throw new \RuntimeException("OpenRouter API error: {$response->status()} " . $response->body());
        }

        return $response->json('choices.0.message.content', '');
    }

    private function callOpenAI(string $systemPrompt, string $userPrompt): string
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->timeout(120)->post('https://api.openai.com/v1/chat/completions', [
            'model' => $this->model,
            'temperature' => $this->temperature,
            'max_tokens' => $this->maxTokens,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
        ]);

        if ($response->failed()) {
            throw new \RuntimeException("OpenAI API error: {$response->status()} " . $response->body());
        }

        return $response->json('choices.0.message.content', '');
    }

    private static function callGemini(string $systemPrompt, string $userPrompt): string
    {
        $apiKey = (string) SystemSetting::get('gemini_api_key', config('services.gemini.key', ''));
        $model = (string) SystemSetting::get('ai_import_model', 'gemini-2.0-flash');

        $response = Http::timeout(120)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
            [
                'contents' => [
                    ['role' => 'user', 'parts' => [['text' => $systemPrompt . "\n\n" . $userPrompt]]],
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 4000,
                ],
            ]
        );

        if ($response->failed()) {
            throw new \RuntimeException("Gemini API error: {$response->status()} " . $response->body());
        }

        return $response->json('candidates.0.content.parts.0.text', '');
    }

    private function callClaude(string $systemPrompt, string $userPrompt): string
    {
        $response = Http::withHeaders([
            'x-api-key' => $this->apiKey,
            'anthropic-version' => '2023-06-01',
            'Content-Type' => 'application/json',
        ])->timeout(120)->post('https://api.anthropic.com/v1/messages', [
            'model' => $this->model,
            'max_tokens' => $this->maxTokens,
            'temperature' => $this->temperature,
            'system' => $systemPrompt,
            'messages' => [
                ['role' => 'user', 'content' => $userPrompt],
            ],
        ]);

        if ($response->failed()) {
            throw new \RuntimeException("Claude API error: {$response->status()} " . $response->body());
        }

        return $response->json('content.0.text', '');
    }

    private function extractJsonFromResponse(string $text): string
    {
        if (preg_match('/```json\s*([\s\S]*?)\s*```/', $text, $matches)) {
            return $matches[1];
        }
        if (preg_match('/```\s*([\s\S]*?)\s*```/', $text, $matches)) {
            return $matches[1];
        }
        if (preg_match('/\{[\s\S]*\}/', $text, $matches)) {
            return $matches[0];
        }
        return $text;
    }

    public function getProviderName(): string
    {
        return $this->provider;
    }

    public function getModelName(): string
    {
        return $this->model;
    }

    public function generateResponse(string $systemPrompt, string $userPrompt): array
    {
        $lastException = null;

        for ($attempt = 1; $attempt <= $this->retryCount; $attempt++) {
            try {
                $response = $this->callApi($systemPrompt, $userPrompt);
                $parsed = json_decode($response, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $response = $this->extractJsonFromResponse($response);
                    $parsed = json_decode($response, true);
                }

                if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
                    throw new \RuntimeException('Invalid JSON response from AI provider');
                }

                return $parsed;
            } catch (\Throwable $e) {
                $lastException = $e;
                Log::warning("AI provider attempt {$attempt}/{$this->retryCount} failed: " . $e->getMessage());

                if ($attempt < $this->retryCount) {
                    sleep(min(2 * $attempt, 10));
                }
            }
        }

        throw new \RuntimeException("AI provider failed after {$this->retryCount} attempts: " . ($lastException?->getMessage() ?? 'Unknown error'));
    }
}
