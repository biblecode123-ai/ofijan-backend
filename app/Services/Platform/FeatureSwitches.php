<?php

namespace App\Services\Platform;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/** Reads and changes the switches listed in config/features.php. */
class FeatureSwitches
{
    private const CACHE_KEY = 'feature_switches';

    public function enabled(string $key): bool
    {
        if (config("features.{$key}") === null) {
            throw new \InvalidArgumentException("Unknown feature switch: {$key}");
        }

        return $this->overrides()[$key] ?? (bool) config("features.{$key}.default");
    }

    /** @return array<int, array{key:string,label:string,enabled:bool,default:bool}> */
    public function all(): array
    {
        return collect(config('features'))->map(fn ($feature, $key) => [
            'key' => $key,
            'label' => $feature['label'],
            'enabled' => $this->enabled($key),
            'default' => (bool) $feature['default'],
        ])->values()->all();
    }

    public function set(string $key, bool $enabled, User $admin, ?string $ip = null): void
    {
        $before = $this->enabled($key);

        DB::transaction(function () use ($key, $enabled, $before, $admin, $ip) {
            DB::table('feature_switches')->updateOrInsert(
                ['key' => $key],
                ['enabled' => $enabled, 'updated_by' => $admin->id, 'updated_at' => now(), 'created_at' => now()]
            );
            AdminAudit::record($admin->id, 'feature_switch.changed', $key, ['enabled' => $before], ['enabled' => $enabled], $ip);
        });
        Cache::forget(self::CACHE_KEY);
    }

    /** @return array<string, bool> */
    private function overrides(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY, 30, fn () => DB::table('feature_switches')
                ->pluck('enabled', 'key')->map(fn ($value) => (bool) $value)->all());
        } catch (\Throwable $e) {
            // Before the migration has run, the defaults apply.
            Log::warning('Feature switches unavailable, using defaults', ['error' => $e->getMessage()]);

            return [];
        }
    }
}
