<?php

namespace App\Services\Ads;

use App\Models\AdPlacement;
use Illuminate\Support\Facades\Schema;

/**
 * Placement lookups. Uses the ad_placements rows and falls back to the
 * definitions in config/ads.php for keys that are not seeded yet, so legacy
 * delivery keeps working before `ads:seed-placements` has run.
 */
class AdPlacementRegistry
{
    /** @var array<string, array>|null */
    private ?array $placements = null;

    /** Cache version the memoised list was built for (the instance can outlive a request). */
    private int $placementsVersion = 0;

    /**
     * @return array<string, array> keyed by placement_key
     */
    public function all(): array
    {
        $version = AdCache::version();
        if ($this->placements !== null && $this->placementsVersion === $version) {
            return $this->placements;
        }
        $this->placementsVersion = $version;

        $rows = AdCache::remember('placements', function () {
            if (! Schema::hasTable('ad_placements')) {
                return [];
            }

            return AdPlacement::query()->get()->map(fn (AdPlacement $p) => self::toArray($p))->keyBy('placement_key')->all();
        });

        foreach ((array) config('ads.placements', []) as $def) {
            $key = $def['placement_key'];
            if (! isset($rows[$key])) {
                $rows[$key] = self::normalise(array_merge($def, ['id' => null]));
            }
        }

        return $this->placements = $rows;
    }

    public function get(string $key): ?array
    {
        return $this->all()[$key] ?? null;
    }

    public function findById(?int $id): ?array
    {
        if (! $id) {
            return null;
        }
        foreach ($this->all() as $placement) {
            if ((int) $placement['id'] === $id) {
                return $placement;
            }
        }

        return null;
    }

    /**
     * Placement keys for a requested name: a key, or a legacy name
     * (header|sidebar|footer|content). Null when unknown.
     *
     * @return string[]|null
     */
    public function resolve(string $name): ?array
    {
        $name = strtolower(trim($name));
        $map = (array) config('ads.legacy_placement_map', []);
        if (isset($map[$name])) {
            return array_values($map[$name]);
        }

        return $this->get($name) ? [$name] : null;
    }

    public static function isLegacyName(string $name): bool
    {
        return array_key_exists(strtolower($name), (array) config('ads.legacy_placement_map', []));
    }

    /**
     * Legacy placement names whose ads are shown in a placement key
     * (content ads show in both site_popup and site_floating).
     *
     * @return string[]
     */
    public static function legacyNamesFor(string $key): array
    {
        $names = [];
        foreach ((array) config('ads.legacy_placement_map', []) as $name => $keys) {
            if (in_array($key, $keys, true)) {
                $names[] = $name;
            }
        }

        return $names;
    }

    /** Legacy name to report on an item of this placement (for old clients). */
    public static function legacyNameForKey(string $key, ?string $legacyPlacement = null): string
    {
        if ($legacyPlacement) {
            return $legacyPlacement;
        }
        $names = self::legacyNamesFor($key);

        return $names[0] ?? 'header';
    }

    public static function toArray(AdPlacement $p): array
    {
        return self::normalise([
            'id' => $p->id,
            'placement_key' => $p->placement_key,
            'placement_name' => $p->placement_name,
            'supported_channels' => $p->supported_channels,
            'supported_formats' => $p->supported_formats,
            'aspect_ratio' => $p->aspect_ratio,
            'recommended_width' => $p->recommended_width,
            'recommended_height' => $p->recommended_height,
            'maximum_creatives' => $p->maximum_creatives,
            'frequency_cap_daily' => $p->frequency_cap_daily,
            'cooldown_seconds' => $p->cooldown_seconds,
            'is_active' => $p->is_active,
            'priority' => $p->priority,
            'legacy_placement' => $p->legacy_placement,
        ]);
    }

    private static function normalise(array $p): array
    {
        return [
            'id' => isset($p['id']) ? (int) $p['id'] : null,
            'placement_key' => (string) $p['placement_key'],
            'placement_name' => (string) ($p['placement_name'] ?? $p['placement_key']),
            'supported_channels' => array_values((array) ($p['supported_channels'] ?? ['website'])),
            'supported_formats' => array_values((array) ($p['supported_formats'] ?? [])),
            'aspect_ratio' => $p['aspect_ratio'] ?? null,
            'recommended_width' => isset($p['recommended_width']) ? (int) $p['recommended_width'] : null,
            'recommended_height' => isset($p['recommended_height']) ? (int) $p['recommended_height'] : null,
            'maximum_creatives' => isset($p['maximum_creatives']) ? (int) $p['maximum_creatives'] : null,
            'frequency_cap_daily' => isset($p['frequency_cap_daily']) ? (int) $p['frequency_cap_daily'] : null,
            'cooldown_seconds' => isset($p['cooldown_seconds']) ? (int) $p['cooldown_seconds'] : null,
            'is_active' => (bool) ($p['is_active'] ?? true),
            'priority' => (int) ($p['priority'] ?? 50),
            'legacy_placement' => $p['legacy_placement'] ?? null,
        ];
    }
}
