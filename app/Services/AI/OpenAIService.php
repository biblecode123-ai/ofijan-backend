<?php

namespace App\Services\AI;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAIService implements AIProviderInterface
{
    private array $apiKeys;
    private string $model;
    private string $baseUrl;
    private int $timeout;

    private const RETRYABLE_STATUSES = [402, 429, 500, 502, 503, 504];

    public function __construct()
    {
        $defaultModel = 'deepseek/deepseek-chat-v3-0324:free';
        $defaultBaseUrl = 'https://openrouter.ai/api/v1';

        // Remove 'gpt' prefix from base URL if it slipped in via OPENAI_BASE_URL
        $baseUrl = (string) env('OPENAI_BASE_URL', config('services.openai.base_url', $defaultBaseUrl));

        $this->model = (string) env('OPENAI_MODEL', config('services.openai.model', $defaultModel));
        $this->baseUrl = $baseUrl;
        $this->timeout = (int) env('OPENAI_TIMEOUT', 60);
        $this->apiKeys = $this->loadApiKeys();
    }

    private function loadApiKeys(): array
    {
        // Priority 1: OPENAI_API_KEY env var
        $configKey = env('OPENAI_API_KEY', config('services.openai.key', ''));
        if (!empty($configKey)) {
            return [$configKey];
        }

        // Priority 2: OPENROUTER_API_KEY env var (common fallback)
        $openRouterKey = env('OPENROUTER_API_KEY', '');
        if (!empty($openRouterKey)) {
            return [$openRouterKey];
        }

        // Priority 3: Database-stored keys from system_settings
        try {
            $keysJson = SystemSetting::get('ai_api_keys', '');
            if (!empty($keysJson)) {
                $decoded = json_decode($keysJson, true);
                if (is_array($decoded) && count($decoded) > 0) {
                    return array_values(array_filter(array_map('strval', $decoded)));
                }
            }

            $singleKey = SystemSetting::get('ai_api_key');
            if (!empty($singleKey)) {
                return [(string) $singleKey];
            }
        } catch (\Exception $e) {
            Log::warning('Failed to load AI API keys from database: ' . $e->getMessage());
        }

        return [];
    }

    public function generateStructuredResponse(string $systemPrompt, string $userPrompt, array $options = []): array
    {
        $temperature = $options['temperature'] ?? 0.3;
        $maxTokens = $options['max_tokens'] ?? 2048;

        $response = $this->callApiWithFallback($systemPrompt, $userPrompt, $temperature, $maxTokens);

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

        $response = $this->callApiWithFallback($systemPrompt, $userPrompt, $temperature, $maxTokens);

        return $response['choices'][0]['message']['content'] ?? '';
    }

    public function getProviderName(): string
    {
        return 'openai';
    }

    private function callApiWithFallback(string $systemPrompt, string $userPrompt, float $temperature, int $maxTokens): array
    {
        if (empty($this->apiKeys)) {
            throw new \RuntimeException('No AI API keys configured. Add keys in Admin > Settings > AI.');
        }

        $lastError = null;

        foreach ($this->apiKeys as $index => $key) {
            try {
                $result = $this->callApi($key, $systemPrompt, $userPrompt, $temperature, $maxTokens);
                if ($index > 0) {
                    Log::info("AI fallback succeeded with key #" . ($index + 1));
                }
                return $result;
            } catch (\RuntimeException $e) {
                $lastError = $e;
                $status = $this->extractStatus($e->getMessage());
                Log::warning("AI key #" . ($index + 1) . " failed (HTTP {$status}): " . $e->getMessage());

                if ($status === null || !in_array($status, self::RETRYABLE_STATUSES)) {
                    throw $e;
                }

                continue;
            }
        }

        throw $lastError ?? new \RuntimeException('All AI API keys failed.');
    }

    private function callApi(string $apiKey, string $systemPrompt, string $userPrompt, float $temperature, int $maxTokens): array
    {
        $url = rtrim($this->baseUrl, '/') . '/chat/completions';

        $httpResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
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
            $body = $httpResponse->body();
            throw new \RuntimeException("AI API call failed (HTTP {$httpResponse->status()}): {$body}");
        }

        return $httpResponse->json();
    }

    private function extractStatus(string $message): ?int
    {
        if (preg_match('/HTTP (\d{3})/', $message, $m)) {
            return (int) $m[1];
        }
        return null;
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
