<?php

namespace App\Services\Ads;

use App\Models\AdAgreement;
use App\Models\AdCampaign;
use App\Models\AdCampaignCreative;
use App\Models\AdPlacement;
use App\Models\Advertiser;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Dashboard, per-campaign analytics and CSV export, from the daily
 * statistics rollup (raw events only for the estimated unique reach).
 * CTR = clicks / impressions * 100, 2 decimals, 0 without impressions.
 */
class AdAnalyticsService
{
    public static function ctr($clicks, $impressions): float
    {
        $impressions = (int) $impressions;

        return $impressions > 0 ? round(((int) $clicks / $impressions) * 100, 2) : 0.0;
    }

    /** @return array{0: Carbon, 1: Carbon} */
    public static function range(?string $from, ?string $to, int $defaultDays = 30): array
    {
        try {
            $end = $to ? Carbon::parse($to)->startOfDay() : now()->startOfDay();
        } catch (\Throwable $e) {
            $end = now()->startOfDay();
        }
        try {
            $start = $from ? Carbon::parse($from)->startOfDay() : $end->copy()->subDays($defaultDays - 1);
        } catch (\Throwable $e) {
            $start = $end->copy()->subDays($defaultDays - 1);
        }
        if ($start->gt($end)) {
            [$start, $end] = [$end, $start];
        }
        if ($start->diffInDays($end) > 366) {
            $start = $end->copy()->subDays(366);
        }

        return [$start, $end];
    }

    private static function stats(Carbon $from, Carbon $to)
    {
        return DB::table('ad_campaign_daily_statistics as s')
            ->whereBetween('s.date', [$from->toDateString(), $to->toDateString()]);
    }

    private static function sums(): string
    {
        return 'COALESCE(SUM(s.served),0) as served, COALESCE(SUM(s.impressions),0) as impressions, '
            .'COALESCE(SUM(s.clicks),0) as clicks, COALESCE(SUM(s.dismissals),0) as dismissals';
    }

    private static function daily(Carbon $from, Carbon $to, ?int $campaignId = null): array
    {
        $rows = self::stats($from, $to)
            ->when($campaignId, fn ($q) => $q->where('s.campaign_id', $campaignId))
            ->groupBy('s.date')
            ->selectRaw('s.date as d, '.self::sums())
            ->get()
            ->keyBy(fn ($r) => substr((string) $r->d, 0, 10));

        $out = [];
        for ($day = $from->copy(); $day->lte($to); $day->addDay()) {
            $key = $day->toDateString();
            $row = $rows[$key] ?? null;
            $out[] = [
                'date' => $key,
                'served' => (int) ($row->served ?? 0),
                'impressions' => (int) ($row->impressions ?? 0),
                'clicks' => (int) ($row->clicks ?? 0),
            ];
        }

        return $out;
    }

    private static function byPlacement(Carbon $from, Carbon $to, ?int $campaignId = null): array
    {
        $names = AdPlacement::query()->pluck('placement_name', 'id');
        $keys = AdPlacement::query()->pluck('placement_key', 'id');

        return self::stats($from, $to)
            ->when($campaignId, fn ($q) => $q->where('s.campaign_id', $campaignId))
            ->groupBy('s.placement_id')
            ->selectRaw('s.placement_id, '.self::sums())
            ->orderByDesc('impressions')
            ->get()
            ->map(fn ($r) => [
                'placement_key' => $keys[$r->placement_id] ?? (string) $r->placement_id,
                'placement_name' => $names[$r->placement_id] ?? null,
                'served' => (int) $r->served,
                'impressions' => (int) $r->impressions,
                'clicks' => (int) $r->clicks,
                'ctr' => self::ctr($r->clicks, $r->impressions),
            ])->values()->all();
    }

    private static function byChannel(Carbon $from, Carbon $to, ?int $campaignId = null): array
    {
        return self::stats($from, $to)
            ->when($campaignId, fn ($q) => $q->where('s.campaign_id', $campaignId))
            ->groupBy('s.channel')
            ->selectRaw('s.channel, '.self::sums())
            ->orderBy('s.channel')
            ->get()
            ->map(fn ($r) => [
                'channel' => $r->channel,
                'served' => (int) $r->served,
                'impressions' => (int) $r->impressions,
                'clicks' => (int) $r->clicks,
                'ctr' => self::ctr($r->clicks, $r->impressions),
            ])->values()->all();
    }

    private static function totals(Carbon $from, Carbon $to, ?int $campaignId = null): array
    {
        $r = self::stats($from, $to)
            ->when($campaignId, fn ($q) => $q->where('s.campaign_id', $campaignId))
            ->selectRaw(self::sums())
            ->first();

        return [
            'served' => (int) ($r->served ?? 0),
            'impressions' => (int) ($r->impressions ?? 0),
            'clicks' => (int) ($r->clicks ?? 0),
            'dismissals' => (int) ($r->dismissals ?? 0),
            'ctr' => self::ctr($r->clicks ?? 0, $r->impressions ?? 0),
        ];
    }

    public static function campaignMini(AdCampaign $c): array
    {
        return [
            'id' => $c->id,
            'campaign_name' => $c->campaign_name,
            'campaign_status' => $c->campaign_status,
            'advertiser' => $c->advertiser ? ['id' => $c->advertiser->id, 'company_name' => $c->advertiser->company_name] : null,
            'start_at' => $c->start_at?->toIso8601String(),
            'end_at' => $c->end_at?->toIso8601String(),
        ];
    }

    public function dashboard(?string $fromParam, ?string $toParam): array
    {
        [$from, $to] = self::range($fromParam, $toParam);
        $now = now();

        $totals = array_merge([
            'advertisers' => Advertiser::query()->where('status', '!=', 'archived')->count(),
            'active_agreements' => AdAgreement::query()->whereIn('agreement_status', ['approved', 'active'])->count(),
            'active_campaigns' => AdCampaign::query()->whereIn('campaign_status', ['running', 'scheduled'])
                ->where('start_at', '<=', $now)->where('end_at', '>=', $now)->count(),
            'scheduled_campaigns' => AdCampaign::query()->whereIn('campaign_status', ['scheduled', 'running', 'approved'])
                ->where('start_at', '>', $now)->count(),
            'pending_approvals' => [
                'campaigns' => AdCampaign::query()->where('campaign_status', 'pending_approval')->count(),
                'creatives' => AdCampaignCreative::query()->where('creative_status', 'pending_review')->count(),
                'agreements' => AdAgreement::query()->where('agreement_status', 'pending')->count(),
            ],
        ], self::totals($from, $to));

        $endingSoon = AdCampaign::query()->with('advertiser')
            ->whereIn('campaign_status', ['running', 'scheduled', 'paused'])
            ->whereBetween('end_at', [$now, $now->copy()->addDays(7)])
            ->orderBy('end_at')->limit(10)->get()
            ->map(fn ($c) => self::campaignMini($c))->values()->all();

        $byAdvertiser = self::stats($from, $to)
            ->join('ad_campaigns as c', 'c.id', '=', 's.campaign_id')
            ->join('advertisers as a', 'a.id', '=', 'c.advertiser_id')
            ->groupBy('a.id', 'a.company_name')
            ->selectRaw('a.id as advertiser_id, a.company_name, COALESCE(SUM(s.impressions),0) as impressions, COALESCE(SUM(s.clicks),0) as clicks')
            ->orderByDesc('impressions')->limit(20)->get()
            ->map(fn ($r) => [
                'advertiser_id' => (int) $r->advertiser_id,
                'company_name' => $r->company_name,
                'impressions' => (int) $r->impressions,
                'clicks' => (int) $r->clicks,
                'ctr' => self::ctr($r->clicks, $r->impressions),
            ])->values()->all();

        $legacyImpressions = DB::table('ad_impressions')
            ->whereBetween('impressed_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->count();

        return [
            'range' => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'totals' => $totals,
            'ending_soon' => $endingSoon,
            'by_advertiser' => $byAdvertiser,
            'by_channel' => self::byChannel($from, $to),
            'by_placement' => self::byPlacement($from, $to),
            'daily' => self::daily($from, $to),
            'legacy' => ['impressions' => $legacyImpressions],
        ];
    }

    public function campaign(AdCampaign $campaign, ?string $fromParam, ?string $toParam): array
    {
        $defaultFrom = $fromParam ?: ($campaign->start_at ? $campaign->start_at->toDateString() : null);
        $defaultTo = $toParam ?: ($campaign->end_at && $campaign->end_at->isPast() ? $campaign->end_at->toDateString() : now()->toDateString());
        [$from, $to] = self::range($defaultFrom, $defaultTo);

        $totals = self::totals($from, $to, $campaign->id);
        $totals['unique_reach_estimated'] = (int) DB::table('ad_events')
            ->where('campaign_id', $campaign->id)
            ->where('event_type', 'impression')
            ->whereBetween('occurred_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->distinct()->count('viewer_hash');

        $lifetime = DB::table('ad_campaign_daily_statistics')->where('campaign_id', $campaign->id)
            ->selectRaw('COALESCE(SUM(impressions),0) as impressions, COALESCE(SUM(clicks),0) as clicks')->first();
        $daysTotal = $campaign->start_at && $campaign->end_at
            ? max(1, (int) ceil($campaign->start_at->diffInSeconds($campaign->end_at) / 86400)) : 0;
        $daysElapsed = 0;
        if ($campaign->start_at && $campaign->start_at->isPast()) {
            $end = $campaign->end_at && $campaign->end_at->isPast() ? $campaign->end_at : now();
            $daysElapsed = min($daysTotal, (int) ceil($campaign->start_at->diffInSeconds($end) / 86400));
        }
        $pct = fn ($value, $target) => $target ? round(((int) $value / (int) $target) * 100, 2) : null;

        $titles = AdCampaignCreative::withTrashed()->where('campaign_id', $campaign->id)->pluck('title', 'id');
        $byCreative = self::stats($from, $to)
            ->where('s.campaign_id', $campaign->id)
            ->groupBy('s.creative_id')
            ->selectRaw('s.creative_id, '.self::sums())
            ->orderByDesc('impressions')->get()
            ->map(fn ($r) => [
                'creative_id' => (int) $r->creative_id,
                'title' => $titles[$r->creative_id] ?? null,
                'served' => (int) $r->served,
                'impressions' => (int) $r->impressions,
                'clicks' => (int) $r->clicks,
                'ctr' => self::ctr($r->clicks, $r->impressions),
            ])->values()->all();

        return [
            'campaign' => self::campaignMini($campaign->loadMissing('advertiser')),
            'range' => ['from' => $from->toDateString(), 'to' => $to->toDateString()],
            'totals' => $totals,
            'progress' => [
                'impressions_target' => $campaign->total_impression_target,
                'impressions_pct' => $pct($lifetime->impressions ?? 0, $campaign->total_impression_target),
                'clicks_target' => $campaign->total_click_target,
                'clicks_pct' => $pct($lifetime->clicks ?? 0, $campaign->total_click_target),
                'days_total' => $daysTotal,
                'days_elapsed' => $daysElapsed,
            ],
            'by_placement' => self::byPlacement($from, $to, $campaign->id),
            'by_channel' => self::byChannel($from, $to, $campaign->id),
            'by_creative' => $byCreative,
            'daily' => self::daily($from, $to, $campaign->id),
        ];
    }

    /**
     * CSV rows (first row is the header).
     *
     * @return array<int, array<int, string|int|float|null>>
     */
    public function exportRows(string $scope, ?int $campaignId, ?string $fromParam, ?string $toParam): array
    {
        [$from, $to] = self::range($fromParam, $toParam, 90);

        if ($scope === 'campaign' && $campaignId) {
            $placements = AdPlacement::query()->pluck('placement_key', 'id');
            $titles = AdCampaignCreative::withTrashed()->where('campaign_id', $campaignId)->pluck('title', 'id');
            $rows = [['date', 'placement', 'channel', 'creative_id', 'creative', 'served', 'impressions', 'unique_impressions', 'clicks', 'dismissals', 'ctr']];
            DB::table('ad_campaign_daily_statistics')
                ->where('campaign_id', $campaignId)
                ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
                ->orderBy('date')->orderBy('placement_id')->orderBy('creative_id')
                ->get()
                ->each(function ($r) use (&$rows, $placements, $titles) {
                    $rows[] = [
                        substr((string) $r->date, 0, 10), $placements[$r->placement_id] ?? $r->placement_id, $r->channel,
                        $r->creative_id, $titles[$r->creative_id] ?? '', (int) $r->served, (int) $r->impressions,
                        (int) $r->unique_impressions, (int) $r->clicks, (int) $r->dismissals, self::ctr($r->clicks, $r->impressions),
                    ];
                });

            return $rows;
        }

        $sums = DB::table('ad_campaign_daily_statistics as s')
            ->whereBetween('s.date', [$from->toDateString(), $to->toDateString()])
            ->groupBy('s.campaign_id')
            ->selectRaw('s.campaign_id, '.self::sums())
            ->get()->keyBy('campaign_id');

        $rows = [['campaign_id', 'campaign', 'advertiser', 'status', 'start_at', 'end_at', 'served', 'impressions', 'clicks', 'dismissals', 'ctr']];
        AdCampaign::query()->with('advertiser')->orderByDesc('id')->chunk(200, function ($campaigns) use (&$rows, $sums) {
            foreach ($campaigns as $c) {
                $s = $sums[$c->id] ?? null;
                $rows[] = [
                    $c->id, $c->campaign_name, $c->advertiser->company_name ?? '', $c->campaign_status,
                    $c->start_at?->toIso8601String(), $c->end_at?->toIso8601String(),
                    (int) ($s->served ?? 0), (int) ($s->impressions ?? 0), (int) ($s->clicks ?? 0), (int) ($s->dismissals ?? 0),
                    self::ctr($s->clicks ?? 0, $s->impressions ?? 0),
                ];
            }
        });

        return $rows;
    }
}
