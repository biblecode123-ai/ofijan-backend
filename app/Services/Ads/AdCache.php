<?php

namespace App\Services\Ads;

use Illuminate\Support\Facades\Cache;

/**
 * Versioned cache for ad delivery. Every admin write calls bump(), which
 * makes every cached candidate list stale at once (no tag support needed).
 */
class AdCache
{
    private const VERSION_KEY = 'ads:cache_version';

    public static function version(): int
    {
        $version = Cache::get(self::VERSION_KEY);
        if (! $version) {
            $version = 1;
            Cache::forever(self::VERSION_KEY, $version);
        }

        return (int) $version;
    }

    public static function bump(): void
    {
        try {
            if (! Cache::has(self::VERSION_KEY)) {
                Cache::forever(self::VERSION_KEY, 1);
            }
            Cache::increment(self::VERSION_KEY);
        } catch (\Throwable $e) {
            // A cache outage must never break an admin write; entries expire anyway.
            report($e);
        }
    }

    public static function key(string $suffix): string
    {
        return 'ads:v'.self::version().':'.$suffix;
    }

    /**
     * @template T
     * @param  callable():T  $callback
     * @return T
     */
    public static function remember(string $suffix, callable $callback)
    {
        $ttl = max(1, (int) config('ads.cache_ttl_seconds', 60));

        return Cache::remember(self::key($suffix), $ttl, $callback);
    }
}
