<?php

namespace App\Console\Commands\Ads;

use App\Models\Ad;
use App\Models\AdCampaign;
use App\Models\AdCampaignCreative;
use App\Models\AdPlacement;
use App\Models\Advertiser;
use App\Services\Ads\AdAuditLogger;
use App\Services\Ads\AdCache;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Copies legacy ads (ads table) into the campaign system. Dry run by
 * default; --apply writes. Idempotent: an ad already linked through
 * ad_campaigns.legacy_ad_id is skipped. The ads rows are never changed or
 * deleted. Imported records are labeled legacy (one shared "Legacy ads"
 * advertiser, campaigns named "[Legacy] ..."). No agreements or payments
 * are created: campaigns carry an agreement exception reason instead.
 */
class ImportLegacyAds extends Command
{
    protected $signature = 'ads:import-legacy
        {--apply : Write the records (default is a dry run)}
        {--dry-run : Only report what would be imported (default)}
        {--batch=100 : Ads per batch}
        {--include-expired : Also import expired ads (as completed campaigns)}';

    protected $description = 'Import legacy ads into sponsorship campaigns (dry run unless --apply)';

    public const LEGACY_ADVERTISER = 'Legacy ads (imported)';

    public function handle(): int
    {
        $apply = (bool) $this->option('apply') && ! $this->option('dry-run');
        $batch = max(1, min(1000, (int) $this->option('batch')));
        $includeExpired = (bool) $this->option('include-expired');
        $placements = AdPlacement::query()->pluck('id', 'placement_key');
        $map = (array) config('ads.legacy_placement_map', []);

        if ($placements->isEmpty()) {
            $this->error('No placements found. Run `php artisan ads:seed-placements` first.');

            return self::FAILURE;
        }

        $this->info($apply ? 'Importing legacy ads (--apply).' : 'Dry run: nothing will be written. Use --apply to import.');

        $stats = ['seen' => 0, 'imported' => 0, 'skipped_linked' => 0, 'skipped_expired' => 0, 'skipped_placement' => 0];
        $advertiser = null;
        $today = now()->toDateString();

        Ad::query()->with('media')->orderBy('id')->chunkById($batch, function ($ads) use (&$stats, &$advertiser, $apply, $includeExpired, $placements, $map, $today) {
            $linked = AdCampaign::withTrashed()->whereIn('legacy_ad_id', $ads->pluck('id'))->pluck('legacy_ad_id')->flip();
            foreach ($ads as $ad) {
                $stats['seen']++;
                if (isset($linked[$ad->id])) {
                    $stats['skipped_linked']++;
                    continue;
                }
                $expired = $ad->expiration_date && $ad->expiration_date->toDateString() < $today;
                if ($expired && ! $includeExpired) {
                    $stats['skipped_expired']++;
                    $this->line("  skip #{$ad->id} (expired {$ad->expiration_date->toDateString()})");
                    continue;
                }
                $keys = array_values(array_filter($map[$ad->placement] ?? [], fn ($k) => isset($placements[$k])));
                if (! $keys) {
                    $stats['skipped_placement']++;
                    $this->line("  skip #{$ad->id} (unknown placement {$ad->placement})");
                    continue;
                }
                $status = $this->statusFor($ad, $expired);
                $this->line(sprintf('  %s #%d "%s" -> %s campaign in %s, %d media',
                    $apply ? 'import' : 'would import', $ad->id, mb_strimwidth((string) $ad->title, 0, 50, '...'),
                    $status, implode(', ', $keys), $ad->media->count()));

                if ($apply) {
                    $advertiser ??= $this->legacyAdvertiser();
                    DB::transaction(fn () => $this->import($ad, $advertiser, $keys, $placements->all(), $status));
                }
                $stats['imported']++;
            }
        });

        if ($apply) {
            AdCache::bump();
        }
        $this->table(['seen', $apply ? 'imported' : 'would import', 'already linked', 'expired (skipped)', 'unknown placement'], [[
            $stats['seen'], $stats['imported'], $stats['skipped_linked'], $stats['skipped_expired'], $stats['skipped_placement'],
        ]]);

        return self::SUCCESS;
    }

    private function statusFor(Ad $ad, bool $expired): string
    {
        if ($expired) {
            return 'completed';
        }
        if (! $ad->is_active) {
            return 'paused';
        }

        return $ad->start_date && $ad->start_date->toDateString() > now()->toDateString() ? 'scheduled' : 'running';
    }

    private function legacyAdvertiser(): Advertiser
    {
        return Advertiser::withTrashed()->firstOrCreate(
            ['company_name' => self::LEGACY_ADVERTISER, 'is_legacy' => true],
            ['status' => 'active', 'internal_notes' => 'Created by ads:import-legacy for ads made before the campaign system. Not a real company: imported items show no "Sponsored by" name.']
        );
    }

    private function import(Ad $ad, Advertiser $advertiser, array $keys, array $placementIds, string $status): void
    {
        $start = $ad->start_date ? $ad->start_date->copy()->startOfDay() : now()->startOfDay();
        $end = $ad->expiration_date ? $ad->expiration_date->copy()->endOfDay() : $start->copy()->addDays(30)->endOfDay();
        if ($end->lte($start)) {
            $end = $start->copy()->endOfDay();
        }
        $now = now();

        $campaign = AdCampaign::create([
            'advertiser_id' => $advertiser->id,
            'agreement_id' => null,
            'campaign_name' => mb_substr('[Legacy] '.$ad->title, 0, 191),
            'campaign_description' => $ad->description,
            'campaign_type' => in_array($ad->ad_type, ['banner', 'popup', 'video', 'text'], true) ? $ad->ad_type : 'banner',
            'start_at' => $start,
            'end_at' => $end,
            'campaign_status' => $status,
            'priority' => (int) config('ads.legacy_import_priority', 10),
            'delivery_mode' => 'even',
            'agreement_exception_reason' => "Imported from legacy ad #{$ad->id}; no agreement on record.",
            'is_legacy' => true,
            'legacy_ad_id' => $ad->id,
            'approved_at' => $now,
            'activated_at' => in_array($status, ['running', 'scheduled'], true) ? $now : null,
            'paused_at' => $status === 'paused' ? $now : null,
            'completed_at' => $status === 'completed' ? $now : null,
        ]);

        foreach ($keys as $key) {
            $campaign->campaignPlacements()->create([
                'placement_id' => $placementIds[$key],
                'channel' => 'website',
                'status' => 'active',
            ]);
        }

        $media = $ad->media->sortBy('sort_order')->values();
        $first = $media->first();
        if ($first) {
            $mediaType = $first->media_type === 'video' ? 'video' : 'image';
            $mediaPath = $first->url;
        } elseif ($ad->media_url) {
            $mediaType = $ad->ad_type === 'video' ? 'video' : 'image';
            $mediaPath = $ad->media_url;
        } else {
            $mediaType = 'text';
            $mediaPath = null;
        }
        $extra = $media->slice(1)->values()->map(fn ($m, $i) => [
            'path' => $m->url,
            'media_type' => $m->media_type === 'video' ? 'video' : 'image',
            'caption' => $m->caption,
            'sort_order' => $i + 1,
        ])->all();

        $creative = AdCampaignCreative::create([
            'campaign_id' => $campaign->id,
            'title' => mb_substr((string) $ad->title, 0, 191),
            'description' => $ad->description,
            'media_type' => $mediaType,
            'media_path' => $mediaPath,
            'media_items' => $extra ?: null,
            'is_slideshow' => (bool) $ad->is_slideshow,
            'slideshow_timer' => (int) ($ad->slideshow_timer ?: 5000),
            'click_url' => null,
            'alt_text' => mb_substr((string) $ad->title, 0, 191),
            'creative_status' => 'approved',
            'approval_notes' => "Imported from legacy ad #{$ad->id}.",
            'is_legacy' => true,
            'legacy_ad_id' => $ad->id,
            'approved_at' => $now,
        ]);

        AdAuditLogger::log('imported_legacy', 'campaign', $campaign->id, [
            'legacy_ad_id' => $ad->id,
            'creative_id' => $creative->id,
            'campaign_status' => $status,
            'placements' => $keys,
        ]);
    }
}
