<?php

namespace App\Console\Commands\Ads;

use App\Models\AdCampaign;
use App\Services\Ads\AdAuditLogger;
use App\Services\Ads\AdCache;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Keeps live campaign statuses in step with their schedule:
 *  - scheduled → running once start_at has passed
 *  - scheduled/running → completed once end_at has passed
 *
 * Delivery already respects the date window, so this does not change which
 * ads are served; it keeps the admin's status labels, filters and counts
 * honest (a live campaign no longer shows "Scheduled", an ended one no
 * longer shows "Running").
 */
class SyncCampaignStatuses extends Command
{
    protected $signature = 'ads:sync-campaign-statuses';

    protected $description = 'Move scheduled campaigns to running and ended campaigns to completed';

    public function handle(): int
    {
        $now = now();
        $started = 0;
        $completed = 0;

        // Ended first, so a campaign whose whole window passed goes straight to completed.
        AdCampaign::query()
            ->whereIn('campaign_status', ['scheduled', 'running'])
            ->whereNotNull('end_at')
            ->where('end_at', '<=', $now)
            ->orderBy('id')
            ->each(function (AdCampaign $campaign) use ($now, &$completed) {
                $completed += $this->move($campaign, 'completed', ['completed_at' => $campaign->completed_at ?? $now]);
            });

        AdCampaign::query()
            ->where('campaign_status', 'scheduled')
            ->where(fn ($q) => $q->whereNull('start_at')->orWhere('start_at', '<=', $now))
            ->orderBy('id')
            ->each(function (AdCampaign $campaign) use (&$started) {
                $started += $this->move($campaign, 'running');
            });

        if ($started || $completed) {
            AdCache::bump();
        }

        $this->info("Campaigns started: {$started}, completed: {$completed}.");

        return self::SUCCESS;
    }

    /** Conditional update so a concurrent admin action is never overwritten. */
    private function move(AdCampaign $campaign, string $to, array $extra = []): int
    {
        $from = $campaign->campaign_status;
        $updated = DB::table($campaign->getTable())
            ->where('id', $campaign->id)
            ->where('campaign_status', $from)
            ->update(array_merge(['campaign_status' => $to, 'updated_at' => now()], $extra));

        if ($updated) {
            AdAuditLogger::log(
                $to === 'completed' ? 'auto_completed' : 'auto_started',
                'campaign',
                $campaign->id,
                ['campaign_status' => ['from' => $from, 'to' => $to]],
                $to === 'completed' ? 'End date passed.' : 'Start date reached.'
            );
        }

        return $updated;
    }
}
