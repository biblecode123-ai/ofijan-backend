<?php

namespace App\Services\AIImport;

use App\Models\AIApiKey;
use App\Models\AIProvider;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIProviderManager
{
    // Legacy single-provider properties (kept for backward compatibility)
    private string $provider;
    private string $model;
    private float $temperature;
    private int $maxTokens;
    private int $retryCount;

    // Failover chain: array of ['provider' => AIProvider, 'key' => AIApiKey]
    private array $failoverChain = [];

    // Which provider/model actually succeeded last
    private string $lastUsedProvider = '';
    private string $lastUsedModel = '';

    private const RETRYABLE_HTTP_STATUSES = [402, 429, 500, 502, 503, 504];

    public function __construct(?string $provider = null, ?string $model = null)
    {
        $this->provider = $provider ?? (string) SystemSetting::get('ai_import_provider', 'openrouter');
        $this->model = $model ?? (string) SystemSetting::get('ai_import_model', 'openai/gpt-4o-mini');
        $this->temperature = (float) SystemSetting::get('ai_import_temperature', config('services.ai_import.temperature', 0.3));
        $this->maxTokens = (int) SystemSetting::get('ai_import_max_tokens', config('services.ai_import.max_tokens', 4000));
        $this->retryCount = (int) SystemSetting::get('ai_import_retry_count', config('services.ai_import.retry_count', 3));

        $this->failoverChain = $this->buildFailoverChain();
    }

    /**
     * Build a priority-ordered failover chain from the database.
     * Falls back to the legacy SystemSetting-based config if DB tables are empty.
     */
    private function buildFailoverChain(): array
    {
        $chain = [];

        try {
            // Tier 1: Use the ai_providers + ai_api_keys tables (multi-provider failover)
            // The seeder never sets 'enabled', so also match NULL (no explicit value)
            $providers = AIProvider::where(function ($q) {
                    $q->where('enabled', true)->orWhereNull('enabled');
                })
                ->orderBy('priority')
                ->get();

            foreach ($providers as $provider) {
                $keys = AIApiKey::where('provider_id', $provider->id)
                    ->where('status', 'active')
                    ->where(function ($q) {
                        $q->whereNull('cooldown_until')
                          ->orWhere('cooldown_until', '<=', now());
                    })
                    ->orderBy('is_backup')      // primary keys first
                    ->orderBy('priority')        // then by priority
                    ->orderBy('failure_count')    // fewest failures first
                    ->get();

                foreach ($keys as $key) {
                    if ($key->hasExceededDailyLimit()) {
                        continue;
                    }
                    $chain[] = [
                        'provider' => $provider,
                        'key'      => $key,
                    ];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('AIProviderManager: Failed to load providers from DB, falling back to SystemSettings: ' . $e->getMessage());
        }

        // If the DB returned nothing, fall back: scan ALL known SystemSetting keys
        // and use the first non-empty one (the user may have stored their key under
        // any provider — e.g. 'ai_api_key' for NVIDIA even when provider slug differs)
        if (empty($chain)) {
            $legacyEntry = $this->buildLegacyFallback();
            if ($legacyEntry !== null) {
                $chain[] = $legacyEntry;
            }
        }

        return $chain;
    }

    /**
     * Fall back to SystemSetting keys, scanning all known providers for the first
     * non-empty key. Auto-detects the provider from the key prefix so NVIDIA keys
     * (nvapi-) go to NVIDIA's endpoint, OpenAI keys (sk-) go to OpenAI, etc.
     */
    private function buildLegacyFallback(): ?array
    {
        $providerConfigs = [
            'openai'     => ['key' => 'ai_api_key',           'baseUrl' => 'https://api.openai.com/v1/',           'models' => ['gpt-4o-mini', 'gpt-4o']],
            'openrouter' => ['key' => 'openrouter_api_key',   'baseUrl' => 'https://openrouter.ai/api/v1/',         'models' => ['openai/gpt-4o-mini', 'deepseek/deepseek-chat-v3-0324:free']],
            'gemini'     => ['key' => 'gemini_api_key',       'baseUrl' => 'https://generativelanguage.googleapis.com/', 'models' => ['gemini-2.0-flash', 'gemini-1.5-flash']],
            'claude'     => ['key' => 'claude_api_key',       'baseUrl' => 'https://api.anthropic.com/',            'models' => ['claude-sonnet-4-20250514', 'claude-3-haiku-20240307']],
        ];

        // Additional providers that share the 'ai_api_key' SystemSetting but need
        // different base URLs. These are checked by key prefix if no exact match found.
        $keyDetectProviders = [
            [
                'prefix'  => 'nvapi-',
                'slug'    => 'nvidia',
                'baseUrl' => 'https://integrate.api.nvidia.com/v1/',
                'models'  => ['meta/llama-3.1-8b-instruct', 'mistralai/mixtral-8x22b-instruct-v0.1'],
            ],
        ];

        foreach ($providerConfigs as $slug => $config) {
            $apiKey = (string) SystemSetting::get($config['key'], config("services.{$slug}.key", ''));
            if (!empty($apiKey)) {
                // Auto-detect key type: if the key prefix matches a known non-standard provider, use that instead
                foreach ($keyDetectProviders as $detect) {
                    if (str_starts_with($apiKey, $detect['prefix'])) {
                        $this->provider = $detect['slug'];
                        $this->model = $detect['models'][0];
                        return [
                            'provider' => null,
                            'key'      => null,
                            'slug'     => $detect['slug'],
                            'model'    => $detect['models'][0],
                            'apiKey'   => $apiKey,
                            'baseUrl'  => $detect['baseUrl'],
                        ];
                    }
                }
                // Standard provider
                $this->provider = $slug;
                $this->model = $config['models'][0];
                return [
                    'provider' => null,
                    'key'      => null,
                    'slug'     => $slug,
                    'model'    => $config['models'][0],
                    'apiKey'   => $apiKey,
                    'baseUrl'  => $config['baseUrl'],
                ];
            }
        }

        return null;
    }

    /**
     * Resolve the API key using legacy SystemSetting-based logic.
     */
    private function resolveLegacyApiKey(): string
    {
        return match ($this->provider) {
            'openrouter' => (string) SystemSetting::get('openrouter_api_key', config('services.openrouter.key', '')),
            'openai'     => (string) SystemSetting::get('ai_api_key', config('services.openai.key', '')),
            'gemini'     => (string) SystemSetting::get('gemini_api_key', config('services.gemini.key', '')),
            'claude'     => (string) SystemSetting::get('claude_api_key', config('services.claude.key', '')),
            default      => '',
        };
    }

    private function resolveBaseUrl(): string
    {
        return match ($this->provider) {
            'openrouter' => 'https://openrouter.ai/api/v1/',
            'openai'     => 'https://api.openai.com/v1/',
            'gemini'     => 'https://generativelanguage.googleapis.com/',
            'claude'     => 'https://api.anthropic.com/',
            default      => 'https://api.openai.com/v1/',
        };
    }

    // ── Public API ──────────────────────────────────────────────────────

    /**
     * Check if at least one provider/key is configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->failoverChain);
    }

    /**
     * Get the name of the provider that last succeeded.
     */
    public function getProviderName(): string
    {
        if ($this->lastUsedProvider) {
            return $this->lastUsedProvider;
        }
        // Try DB-based chain entry first
        $first = $this->failoverChain[0] ?? null;
        if ($first) {
            return $first['slug'] ?? $first['provider']?->slug ?? $this->provider;
        }
        return $this->provider;
    }

    /**
     * Get the model name of the provider that last succeeded.
     */
    public function getModelName(): string
    {
        if ($this->lastUsedModel) {
            return $this->lastUsedModel;
        }
        // Try DB-based chain entry first
        $first = $this->failoverChain[0] ?? null;
        if ($first) {
            return $first['model'] ?? $first['provider']?->default_model ?? $this->model;
        }
        return $this->model;
    }

    /**
     * Generate a structured (JSON-parsed) response from the AI provider.
     * Tries each provider/key in the failover chain until one succeeds.
     */
    public function generateStructuredResponse(string $systemPrompt, string $userPrompt): array
    {
        $result = $this->callWithFailover($systemPrompt, $userPrompt, true);
        return $result;
    }

    /**
     * Generate a response from the AI provider and parse as JSON.
     * Same as generateStructuredResponse — alias used by VisualizationService.
     */
    public function generateResponse(string $systemPrompt, string $userPrompt): array
    {
        return $this->generateStructuredResponse($systemPrompt, $userPrompt);
    }

    // ── Core failover logic ────────────────────────────────────────────

    /**
     * Try each provider/key in the failover chain.
     * The chain is already sorted by (priority, is_backup, failure_count).
     */
    private function callWithFailover(string $systemPrompt, string $userPrompt, bool $parseJson = false): array
    {
        if (empty($this->failoverChain)) {
            throw new \RuntimeException('No AI providers or API keys configured. Add a key in Admin > Settings > AI.');
        }

        $lastException = null;

        foreach ($this->failoverChain as $index => $entry) {
            try {
                $response = $this->callSingleProvider($entry, $systemPrompt, $userPrompt);
                $rawContent = $this->extractContent($response);

                if ($parseJson) {
                    $parsed = $this->parseJsonResponse($rawContent);
                    // Record success
                    $this->recordSuccess($entry);
                    $this->lastUsedProvider = $entry['slug'] ?? $entry['provider']?->slug ?? 'unknown';
                    $this->lastUsedModel = $entry['model'] ?? $entry['provider']?->default_model ?? 'unknown';
                    return $parsed;
                }

                $this->recordSuccess($entry);
                return ['content' => $rawContent];

            } catch (\Throwable $e) {
                $lastException = $e;
                $this->recordFailure($entry, $e);

                $slug = $entry['slug'] ?? $entry['provider']?->slug ?? 'unknown';
                Log::warning("AI failover: {$slug} failed — trying next. Error: " . $e->getMessage());

                // Non-retryable status? Don't try other keys for the same provider
                $status = $this->extractHttpStatus($e->getMessage());
                if ($status !== null && !in_array($status, self::RETRYABLE_HTTP_STATUSES)) {
                    // Non-retryable (e.g. 400 bad request, 401 auth) — skip rest of this provider
                    // But other providers with different keys might work
                    continue;
                }

                continue; // Try next provider/key
            }
        }

        throw new \RuntimeException(
            'All AI providers exhausted. Last error: ' . ($lastException?->getMessage() ?? 'Unknown')
        );
    }

    /**
     * Call a single provider/key entry.
     */
    private function callSingleProvider(array $entry, string $systemPrompt, string $userPrompt): array
    {
        // Database-backed entry
        if (isset($entry['provider']) && $entry['provider'] !== null) {
            /** @var AIProvider $provider */
            $provider = $entry['provider'];
            /** @var AIApiKey $key */
            $key = $entry['key'];

            $decryptedKey = $key->encrypted_api_key; // encrypted cast auto-decrypts
            $baseUrl = rtrim($provider->base_url ?? '', '/');
            $model = $provider->default_model ?? 'gpt-4o-mini';

            return $this->callHttpApi(
                $baseUrl . '/chat/completions',
                $decryptedKey,
                $model,
                $systemPrompt,
                $userPrompt
            );
        }

        // Legacy SystemSetting-based entry
        $baseUrl = rtrim($entry['baseUrl'] ?? '', '/');
        $model = $entry['model'] ?? $this->model;
        $apiKey = $entry['apiKey'] ?? '';

        if ($this->provider === 'gemini') {
            return $this->callGeminiApi($systemPrompt, $userPrompt, $model, $apiKey);
        }

        return $this->callHttpApi(
            $baseUrl . '/chat/completions',
            $apiKey,
            $model,
            $systemPrompt,
            $userPrompt
        );
    }

    /**
     * Make an HTTP call to an OpenAI-compatible chat completions endpoint.
     */
    private function callHttpApi(
        string $url,
        string $apiKey,
        string $model,
        string $systemPrompt,
        string $userPrompt
    ): array {
        $response = Http::timeout(60)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
                'HTTP-Referer'  => config('app.url', 'https://ofijan.com'),
            ])
            ->post($url, [
                'model'       => $model,
                'temperature' => $this->temperature,
                'max_tokens'  => $this->maxTokens,
                'messages'    => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ]);

        if ($response->failed()) {
            $body = $response->body();
            throw new \RuntimeException("AI API error (HTTP {$response->status()}): {$body}");
        }

        return $response->json();
    }

    /**
     * Special handler for Google Gemini (different API format).
     */
    private function callGeminiApi(
        string $systemPrompt,
        string $userPrompt,
        string $model,
        string $apiKey
    ): array {
        $response = Http::timeout(60)
            ->post(
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}",
                [
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $systemPrompt . "\n\n" . $userPrompt]]],
                    ],
                    'generationConfig' => [
                        'temperature'    => $this->temperature,
                        'maxOutputTokens' => $this->maxTokens,
                    ],
                ]
            );

        if ($response->failed()) {
            throw new \RuntimeException("Gemini API error (HTTP {$response->status()}): " . $response->body());
        }

        // Convert Gemini response format to unified format
        $text = $response->json('candidates.0.content.parts.0.text', '');
        return [
            'choices' => [
                ['message' => ['content' => $text]],
            ],
        ];
    }

    /**
     * Extract content string from a unified response array.
     */
    private function extractContent(array $response): string
    {
        return $response['choices'][0]['message']['content'] ?? '';
    }

    /**
     * Parse JSON from the response content, handling markdown code fences.
     */
    private function parseJsonResponse(string $content): array
    {
        $content = trim($content);

        // Strip markdown code fences
        if (str_starts_with($content, '```')) {
            $content = preg_replace('/^```(?:json)?\s*/i', '', $content);
            $content = preg_replace('/\s*```$/', '', $content);
            $content = trim($content);
        }

        $parsed = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            // Try harder: extract the first JSON object from arbitrary text
            if (preg_match('/\{[\s\S]*\}/', $content, $matches)) {
                $parsed = json_decode($matches[0], true);
            }
        }

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
            throw new \RuntimeException('Invalid JSON response from AI provider. Parse error: ' . json_last_error_msg());
        }

        return $parsed;
    }

    /**
     * Extract HTTP status code from an error message.
     */
    private function extractHttpStatus(string $message): ?int
    {
        if (preg_match('/HTTP (\d{3})/', $message, $m)) {
            return (int) $m[1];
        }
        return null;
    }

    /**
     * Record a successful API call against a provider/key.
     */
    private function recordSuccess(array $entry): void
    {
        if (isset($entry['key']) && $entry['key'] !== null) {
            try {
                $entry['key']->increment('used_today');
                $entry['key']->increment('used_this_month');
                $entry['key']->update(['last_used_at' => now()]);
            } catch (\Throwable $e) {
                // Non-critical logging failure
            }
        }
    }

    /**
     * Record a failure against a provider/key.
     * Applies exponential cooldown so the key is skipped for future requests.
     */
    private function recordFailure(array $entry, \Throwable $exception): void
    {
        if (isset($entry['key']) && $entry['key'] !== null) {
            try {
                $failureCount = $entry['key']->failure_count + 1;

                // Exponential cooldown: 30s, 2min, 5min, 10min, 30min cap
                $cooldownMinutes = min(30, match (true) {
                    $failureCount <= 1 => 0.5,
                    $failureCount <= 3 => 2,
                    $failureCount <= 5 => 5,
                    $failureCount <= 10 => 10,
                    default => 30,
                });

                $entry['key']->update([
                    'failure_count'   => $failureCount,
                    'last_failed_at'  => now(),
                    'cooldown_until'  => now()->addMinutes($cooldownMinutes),
                ]);
            } catch (\Throwable $e) {
                // Non-critical logging failure
            }
        }
    }
}
