<?php

namespace App\Services\Ads;

use Illuminate\Support\Str;

/**
 * Signed token attached to every served item. Events for campaign items
 * are only accepted with a valid token, so counts can't be forged by
 * posting arbitrary ids.
 *
 * Format: base64url(json payload) "." base64url(HMAC-SHA256(payload, app key))
 */
class AdTrackingToken
{
    public static function issue(array $claims): string
    {
        $payload = [
            'c' => $claims['creative_id'] ?? null,
            'k' => $claims['campaign_id'] ?? null,
            'l' => $claims['legacy_ad_id'] ?? null,
            'p' => $claims['placement_id'] ?? null,
            'pk' => $claims['placement_key'] ?? null,
            'ch' => $claims['channel'] ?? 'website',
            'v' => $claims['viewer_hash'] ?? null,
            'u' => $claims['user_id'] ?? null,
            's' => $claims['title_sponsorship_id'] ?? null,
            't' => $claims['served_at'] ?? now()->getTimestamp(),
            'n' => Str::random(10),
        ];
        $body = self::b64(json_encode($payload));

        return $body.'.'.self::b64(self::sign($body));
    }

    /**
     * Claims of a valid, unexpired token, or null.
     */
    public static function verify(?string $token): ?array
    {
        if (! is_string($token) || strlen($token) > 1024 || substr_count($token, '.') !== 1) {
            return null;
        }
        [$body, $sig] = explode('.', $token, 2);
        $expected = self::b64(self::sign($body));
        if (! hash_equals($expected, $sig)) {
            return null;
        }
        $payload = json_decode(self::unb64($body), true);
        if (! is_array($payload) || ! isset($payload['t'])) {
            return null;
        }
        $servedAt = (int) $payload['t'];
        $ttl = (int) config('ads.token_ttl_seconds', 86400);
        $now = now()->getTimestamp();
        if ($servedAt > $now + 300 || $servedAt < $now - $ttl) {
            return null;
        }

        return [
            'creative_id' => isset($payload['c']) ? (int) $payload['c'] : null,
            'campaign_id' => isset($payload['k']) ? (int) $payload['k'] : null,
            'legacy_ad_id' => isset($payload['l']) ? (int) $payload['l'] : null,
            'placement_id' => isset($payload['p']) ? (int) $payload['p'] : null,
            'placement_key' => $payload['pk'] ?? null,
            'channel' => $payload['ch'] ?? 'website',
            'viewer_hash' => $payload['v'] ?? null,
            'user_id' => isset($payload['u']) ? (int) $payload['u'] : null,
            'title_sponsorship_id' => isset($payload['s']) ? (int) $payload['s'] : null,
            'served_at' => $servedAt,
        ];
    }

    public static function hash(string $token): string
    {
        return hash('sha256', $token);
    }

    private static function sign(string $body): string
    {
        return hash_hmac('sha256', 'ads-tracking|'.$body, self::key(), true);
    }

    public static function key(): string
    {
        $key = (string) config('app.key');
        if (Str::startsWith($key, 'base64:')) {
            $decoded = base64_decode(substr($key, 7), true);
            if ($decoded !== false) {
                return $decoded;
            }
        }

        return $key;
    }

    private static function b64(string $raw): string
    {
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    private static function unb64(string $text): string
    {
        $pad = strlen($text) % 4;
        if ($pad) {
            $text .= str_repeat('=', 4 - $pad);
        }

        return (string) base64_decode(strtr($text, '-_', '+/'), true);
    }
}
