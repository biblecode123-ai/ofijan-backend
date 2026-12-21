<?php

namespace App\Console\Commands\Ads;

use App\Models\AdPlacement;
use App\Services\Ads\AdCache;
use Illuminate\Console\Command;

/**
 * Creates the fixed ad placements (config/ads.php). Idempotent: existing
 * rows keep their admin-edited settings (name, description, active,
 * priority, limits); only the technical fields are refreshed.
 */
class SeedAdPlacements extends Command
{
    protected $signature = 'ads:seed-placements';

    protected $description = 'Create or refresh the fixed sponsorship ad placements';

    public function handle(): int
    {
        $created = 0;
        $updated = 0;
        foreach ((array) config('ads.placements', []) as $def) {
            $technical = [
                'supported_channels' => $def['supported_channels'],
                'supported_formats' => $def['supported_formats'] ?? [],
                'aspect_ratio' => $def['aspect_ratio'] ?? null,
                'recommended_width' => $def['recommended_width'] ?? null,
                'recommended_height' => $def['recommended_height'] ?? null,
                'legacy_placement' => $def['legacy_placement'] ?? null,
            ];
            $placement = AdPlacement::query()->where('placement_key', $def['placement_key'])->first();
            if (! $placement) {
                AdPlacement::create(array_merge($technical, [
                    'placement_key' => $def['placement_key'],
                    'placement_name' => $def['placement_name'],
                    'description' => $def['description'] ?? null,
                    'is_active' => (bool) ($def['is_active'] ?? true),
                    'priority' => (int) ($def['priority'] ?? 50),
                    'maximum_creatives' => $def['maximum_creatives'] ?? null,
                    'frequency_cap_daily' => $def['frequency_cap_daily'] ?? null,
                    'cooldown_seconds' => $def['cooldown_seconds'] ?? null,
                ]));
                $created++;
                $this->line("  created {$def['placement_key']}");
                continue;
            }
            $placement->fill($technical);
            if ($placement->isDirty()) {
                $placement->save();
                $updated++;
                $this->line("  updated {$def['placement_key']}");
            }
        }
        AdCache::bump();
        $this->info("Placements: {$created} created, {$updated} updated, ".AdPlacement::count().' total.');

        return self::SUCCESS;
    }
}
