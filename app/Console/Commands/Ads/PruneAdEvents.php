<?php

namespace App\Console\Commands\Ads;

use App\Models\AdEvent;
use Illuminate\Console\Command;

/**
 * Deletes raw ad_events older than the retention window. Daily statistics
 * are kept.
 */
class PruneAdEvents extends Command
{
    protected $signature = 'ads:prune-events {--days= : Keep this many days (default config ads.event_retention_days)} {--chunk=5000}';

    protected $description = 'Delete raw ad events older than the retention window (daily statistics are kept)';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?: config('ads.event_retention_days', 90));
        if ($days < 1) {
            $this->error('--days must be at least 1.');

            return self::FAILURE;
        }
        $chunk = max(100, (int) $this->option('chunk'));
        $cutoff = now()->subDays($days);
        $total = 0;
        do {
            $ids = AdEvent::query()->where('occurred_at', '<', $cutoff)->orderBy('id')->limit($chunk)->pluck('id');
            if ($ids->isEmpty()) {
                break;
            }
            $total += AdEvent::query()->whereIn('id', $ids)->delete();
        } while ($ids->count() === $chunk);

        $this->info("Deleted {$total} ad events older than {$cutoff->toDateTimeString()} UTC.");

        return self::SUCCESS;
    }
}
