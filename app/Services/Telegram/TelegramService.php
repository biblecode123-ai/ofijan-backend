<?php

namespace App\Services\Telegram;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $botToken;
    protected string $baseUrl;

    public function __construct()
    {
        // Cast: a missing token must not crash the container with a TypeError.
        $this->botToken = (string) config('services.telegram.bot_token');
        $this->baseUrl = (string) config('services.telegram.api_base_url', 'https://api.telegram.org');
    }

    /**
     * Send a native Telegram quiz poll (the correct answer is revealed to each
     * member after they vote).
     */
    public function sendQuizPoll(string $chatId, string $question, array $options, int $correctOptionId, ?string $explanation = null): array
    {
        $payload = [
            'chat_id' => $chatId,
            'question' => $question,
            'options' => array_values($options),
            'type' => 'quiz',
            'correct_option_id' => $correctOptionId,
            'is_anonymous' => true,
        ];
        if ($explanation !== null && $explanation !== '') {
            $payload['explanation'] = $explanation;
        }

        return $this->call('sendPoll', $payload, $chatId);
    }

    /**
     * Call a Bot API method and normalise the result.
     * Returns: success, message_id, error, status (HTTP), retry_after (seconds, on 429).
     */
    public function call(string $method, array $payload, string $chatIdForLog = ''): array
    {
        $url = "{$this->baseUrl}/bot{$this->botToken}/{$method}";

        if (str_starts_with($method, 'send') && ($reason = app(TelegramSendGuard::class)->blockedReason($payload['chat_id'] ?? null)) !== null) {
            return ['success' => false, 'message_id' => null, 'error' => $reason, 'status' => 0];
        }

        try {
            $response = Http::timeout(20)->post($url, $payload);

            if ($response->successful() && $response->json('ok')) {
                return [
                    'success' => true,
                    'message_id' => $response->json('result.message_id'),
                    'error' => null,
                    'status' => $response->status(),
                ];
            }

            Log::warning("Telegram {$method} failed", [
                'chat_id' => $chatIdForLog,
                'status' => $response->status(),
                'description' => $response->json('description'),
            ]);

            return [
                'success' => false,
                'message_id' => null,
                'error' => $response->json('description') ?? "Telegram {$method} failed (HTTP {$response->status()})",
                'status' => $response->status(),
                'retry_after' => $response->json('parameters.retry_after'),
            ];
        } catch (\Throwable $e) {
            Log::error("Telegram {$method} exception", ['chat_id' => $chatIdForLog, 'message' => $e->getMessage()]);

            return ['success' => false, 'message_id' => null, 'error' => $e->getMessage(), 'status' => 0];
        }
    }

    public function sendMessage(string $chatId, string $text, array $options = [])
    {
        $url = "{$this->baseUrl}/bot{$this->botToken}/sendMessage";
        
        $payload = array_merge([
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ], $options);

        if (($reason = app(TelegramSendGuard::class)->blockedReason($chatId)) !== null) {
            return ['success' => false, 'error' => $reason];
        }

        try {
            $response = Http::post($url, $payload);
            
            if ($response->successful()) {
                return [
                    'success' => true,
                    'message_id' => $response->json('result.message_id'),
                    'response' => $response->json(),
                ];
            }
            
            Log::error('Telegram sendMessage failed', [
                'chat_id' => $chatId,
                'response' => $response->body(),
                'status' => $response->status(),
            ]);

            return [
                'success' => false,
                'error' => $response->json('description') ?? 'Unknown Telegram error',
            ];
        } catch (\Exception $e) {
            Log::error('Telegram sendMessage exception', [
                'chat_id' => $chatId,
                'message' => $e->getMessage(),
            ]);
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function getMe()
    {
        $url = "{$this->baseUrl}/bot{$this->botToken}/getMe";
        try {
            $response = Http::get($url);
            if ($response->successful()) {
                return [
                    'success' => true,
                    'response' => $response->json(),
                ];
            }
            return [
                'success' => false,
                'error' => $response->json('description') ?? 'Unknown error',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function getChat(string $chatId)
    {
        $url = "{$this->baseUrl}/bot{$this->botToken}/getChat";
        try {
            $response = Http::post($url, ['chat_id' => $chatId]);
            if ($response->successful()) {
                return [
                    'success' => true,
                    'response' => $response->json(),
                ];
            }
            return [
                'success' => false,
                'error' => $response->json('description') ?? 'Unknown error',
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
