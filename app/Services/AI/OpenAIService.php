<?php

namespace App\Services\AI;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService implements AIProviderInterface
{
    private string $apiKey;
    private string $model;
    private string $baseUrl;
    private int $timeout;

    public function __construct()
    {
        $this->apiKey = (string) SystemSetting::get('ai_api_key', config('services.openai.key', env('OPENAI_API_KEY', '')));
        $this->model = (string) SystemSetting::get('ai_model', config('services.openai.model', env('OPENAI_MODEL', 'gpt-4.1-mini')));
        $this->baseUrl = (string) SystemSetting::get('ai_base_url', config('services.openai.base_url', env('OPENAI_BASE_URL', 'https://api.openai.com/v1')));
        $this->timeout = (int) SystemSetting::get('ai_timeout', env('OPENAI_TIMEOUT', 60));
    }

    public function generateStructuredResponse(string $systemPrompt, string $userPrompt, array $options = []): array
    {
        $temperature = $options['temperature'] ?? 0.3;
        $maxTokens = $options['max_tokens'] ?? 2048;

        $response = $this->callApi($systemPrompt, $userPrompt, $temperature, $maxTokens);

        $content = $response['choices'][0]['message']['content'] ?? '';
        $content = $this->stripMarkdownCodeFences($content);

        $decoded = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('AI JSON parse failed', ['content' => $content]);
            return ['error' => 'Failed to parse AI response as JSON', 'raw' => $content];
        }

        return $decoded;
    }

    public function generateText(string $systemPrompt, string $userPrompt, array $options = []): string
    {
        $temperature = $options['temperature'] ?? 0.7;
        $maxTokens = $options['max_tokens'] ?? 2048;

        $response = $this->callApi($systemPrompt, $userPrompt, $temperature, $maxTokens);

        return $response['choices'][0]['message']['content'] ?? '';
    }

    public function getProviderName(): string
    {
        return 'openai';
    }

    private function callApi(string $systemPrompt, string $userPrompt, float $temperature, int $maxTokens): array
    {
        if (empty($this->apiKey)) {
            throw new \RuntimeException('AI API key is not configured. Please set it in Admin > Settings > AI.');
        }

        $url = rtrim($this->baseUrl, '/') . '/chat/completions';

        $httpResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->timeout($this->timeout)->post($url, [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
            'temperature' => $temperature,
            'max_tokens' => $maxTokens,
        ]);

        if ($httpResponse->failed()) {
            Log::error('AI API call failed', [
                'status' => $httpResponse->status(),
                'body' => $httpResponse->body(),
            ]);
            throw new \RuntimeException('AI API call failed: ' . $httpResponse->body());
        }

        return $httpResponse->json();
    }

    private function stripMarkdownCodeFences(string $content): string
    {
        $content = trim($content);
        if (str_starts_with($content, '```json')) {
            $content = substr($content, 7);
        } elseif (str_starts_with($content, '```')) {
            $content = substr($content, 3);
        }
        if (str_ends_with($content, '```')) {
            $content = substr($content, 0, -3);
        }
        return trim($content);
    }
}
