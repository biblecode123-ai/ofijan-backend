<?php

namespace App\Services\Telegram;

use App\Models\TelegramAccount;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

/** Links a Telegram account to an Ofijan account with a short-lived, one-time code. */
class TelegramLinkService
{
    public const VALID_MINUTES = 10;
    private const TRIES_PER_TELEGRAM_USER = 5;
    private const TRIES_IN_TOTAL = 300;

    /** Creates a new code and cancels any earlier one. */
    public function createCode(User $user): array
    {
        DB::table('telegram_link_codes')->where('expires_at', '<', now()->subDay())->delete();

        do {
            $code = (string) random_int(100000, 999999);
            $taken = DB::table('telegram_link_codes')->where('code_hash', $this->hash($code))->exists();
        } while ($taken);

        $expiresAt = now()->addMinutes(self::VALID_MINUTES);
        DB::table('telegram_link_codes')->updateOrInsert(
            ['user_id' => $user->id],
            ['code_hash' => $this->hash($code), 'expires_at' => $expiresAt, 'created_at' => now()]
        );

        return ['code' => $code, 'expires_at' => $expiresAt];
    }

    /** @return array{status:string,user:?User} status: linked, invalid, too_many or taken */
    public function redeem(string $code, array $from): array
    {
        $telegramId = (string) $from['id'];
        $perUser = "telegram-link:{$telegramId}";

        if (RateLimiter::tooManyAttempts($perUser, self::TRIES_PER_TELEGRAM_USER)
            || RateLimiter::tooManyAttempts('telegram-link:all', self::TRIES_IN_TOTAL)) {
            return ['status' => 'too_many', 'user' => null];
        }

        return DB::transaction(function () use ($code, $from, $telegramId, $perUser) {
            $row = DB::table('telegram_link_codes')
                ->where('code_hash', $this->hash($code))
                ->where('expires_at', '>', now())
                ->lockForUpdate()
                ->first();
            $user = $row ? User::find($row->user_id) : null;

            if (! $user) {
                RateLimiter::hit($perUser, 900);
                RateLimiter::hit('telegram-link:all', 3600);

                return ['status' => 'invalid', 'user' => null];
            }

            $ownedByOther = TelegramAccount::where('telegram_user_id', $telegramId)->where('user_id', '!=', $user->id)->exists()
                || User::where('telegram_user_id', $telegramId)->where('id', '!=', $user->id)->exists();
            if ($ownedByOther) {
                return ['status' => 'taken', 'user' => null];
            }

            TelegramAccount::where('user_id', $user->id)->where('telegram_user_id', '!=', $telegramId)->delete();
            TelegramAccount::updateOrCreate(['telegram_user_id' => $telegramId], [
                'user_id' => $user->id,
                'telegram_username' => $from['username'] ?? null,
                'telegram_first_name' => $from['first_name'] ?? null,
                'telegram_last_name' => $from['last_name'] ?? null,
                'linked_at' => now(),
            ]);
            $user->forceFill(['telegram_user_id' => $telegramId, 'telegram_chat_id' => $telegramId])->save();
            DB::table('telegram_link_codes')->where('user_id', $user->id)->delete();

            return ['status' => 'linked', 'user' => $user];
        });
    }

    /** The linked Ofijan user for a Telegram user, or null. */
    public function userFor(int|string|null $telegramId): ?User
    {
        if (! $telegramId) {
            return null;
        }
        $id = (string) $telegramId;

        return TelegramAccount::with('user')->where('telegram_user_id', $id)->first()?->user
            ?? User::where('telegram_user_id', $id)->first()
            ?? User::where('telegram_chat_id', $id)->first();
    }

    private function hash(string $code): string
    {
        return hash_hmac('sha256', $code, (string) config('app.key'));
    }
}
