<?php

namespace App\Services\Telegram;

use App\Services\Platform\FeatureSwitches;
use Illuminate\Support\Facades\Log;

/**
 * Last check before anything is sent to Telegram.
 *
 * Outside production only chats in TELEGRAM_TEST_CHAT_IDS can receive messages,
 * so a test or local server can never post to the real channel.
 */
class TelegramSendGuard
{
    public function __construct(private readonly FeatureSwitches $switches) {}

    /** Null when sending is allowed, otherwise the reason it is not. */
    public function blockedReason(string|int|null $chatId): ?string
    {
        if (! $this->switches->enabled('telegram_sending')) {
            return $this->block('Telegram sending is paused', $chatId);
        }

        if (! app()->environment('production')) {
            $allowed = array_filter(array_map('trim', explode(',', (string) config('services.telegram.test_chat_ids'))));
            if (! in_array((string) $chatId, $allowed, true)) {
                return $this->block('This is not the production server and the chat is not a test chat', $chatId);
            }
        }

        return null;
    }

    private function block(string $reason, string|int|null $chatId): string
    {
        Log::warning('Telegram send blocked', ['reason' => $reason, 'chat_id' => $chatId, 'environment' => app()->environment()]);

        return $reason;
    }
}
