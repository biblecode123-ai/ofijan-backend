<?php

namespace App\Services\Ads;

use App\Models\Ad;
use App\Models\AdCampaign;
use App\Models\AdCampaignPlacement;
use App\Models\AdEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

/**
 * Chooses the sponsored items for a placement.
 *
 * Eligible campaign items: campaign scheduled/running inside its date
 * window, creative approved, placement active and serving the channel,
 * advertiser active, agreement not cancelled/expired, targeting matched
 * (audience, department, category), frequency caps and cooldowns respected
 * (from ad_events), daily limit not reached. At most one item per
 * advertiser per response unless its agreement allows exclusivity.
 * Order: priority, then a rotation that moves with the viewer's impressions.
 * Legacy ads (ads table) fill the remaining slots until they are imported.
 */
class AdDeliveryService
{
    private AdPlacementRegistry $registry;

    public function __construct(AdPlacementRegistry $registry)
    {
        $this->registry = $registry;
    }

    public function registry(): AdPlacementRegistry
    {
        return $this->registry;
    }

    public static function isExcludedPath(?string $path): bool
    {
        if (! is_string($path) || trim($path) === '') {
            return false;
        }
        $path = '/'.ltrim(preg_split('/[?#]/', trim($path))[0], '/');
        foreach ((array) config('ads.excluded_path_patterns', []) as $pattern) {
            if (@preg_match($pattern, $path)) {
                return true;
            }
        }
        foreach ((array) config('ads.excluded_path_prefixes', []) as $prefix) {
            if ($path === $prefix || str_starts_with($path, rtrim($prefix, '/').'/')) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{items: array, placement: string, ad_free: bool, excluded: bool}
     */
    public function deliver(Request $request, string $placementName): array
    {
        $keys = $this->registry->resolve($placementName);
        if ($keys === null) {
            throw ValidationException::withMessages(['placement' => ['Unknown placement.']]);
        }
        $resolved = count($keys) === 1 ? $keys[0] : strtolower($placementName);

        $channel = (string) ($request->query('channel') ?: 'website');
        if (! in_array($channel, ['website', 'android'], true)) {
            throw ValidationException::withMessages(['channel' => ['The channel must be website or android.']]);
        }

        $result = ['items' => [], 'placement' => $resolved, 'ad_free' => false, 'excluded' => false];

        if (self::isExcludedPath($request->query('path'))) {
            $result['excluded'] = true;

            return $result;
        }

        $viewer = AdViewer::fromRequest($request);
        if ($viewer->isPremium) {
            $result['ad_free'] = true;

            return $result;
        }

        $limitParam = $request->query('limit');
        $requestedLimit = is_scalar($limitParam) && is_numeric($limitParam) ? (int) $limitParam : null;
        $categorySlug = $this->resolveCategory($request->query('category'), $viewer->departmentId);

        $history = null;
        $usedAdvertisers = [];
        $usedLegacy = [];
        $now = now()->getTimestamp();

        foreach ($keys as $key) {
            $placement = $this->registry->get($key);
            if (! $placement || ! $placement['is_active'] || ! in_array($channel, $placement['supported_channels'], true)) {
                continue;
            }
            $maxLimit = (int) config('ads.max_limit', 10);
            $limit = $requestedLimit ?? $placement['maximum_creatives'] ?? (int) config('ads.default_limit', 5);
            $limit = max(1, min($maxLimit, (int) $limit));

            $campaignCandidates = $placement['id'] ? $this->campaignCandidates((int) $placement['id'], $channel) : [];
            $legacyCandidates = $channel === 'website' ? $this->legacyCandidates($key) : [];
            if (! $campaignCandidates && ! $legacyCandidates) {
                continue;
            }

            $history ??= $this->viewerHistory($viewer->viewerHash);

            // Placement-wide caps (e.g. popup: 1 per viewer per day, 24h cooldown).
            $pStats = $placement['id'] ? ($history['placements'][$placement['id']] ?? null) : null;
            if ($pStats) {
                if ($placement['frequency_cap_daily'] && $pStats['today'] >= $placement['frequency_cap_daily']) {
                    continue;
                }
                if ($placement['cooldown_seconds'] && $pStats['last'] && ($now - $pStats['last']) < $placement['cooldown_seconds']) {
                    continue;
                }
            }

            $eligible = $this->filterCandidates($campaignCandidates, $viewer, $categorySlug, $history, (int) $placement['id'], $now);
            $chosen = $this->select($eligible, $viewer, $history, (int) $placement['id'], $limit, $usedAdvertisers);

            $items = [];
            foreach ($chosen as $candidate) {
                $token = AdTrackingToken::issue([
                    'creative_id' => $candidate['creative']['id'],
                    'campaign_id' => $candidate['campaign_id'],
                    'placement_id' => $placement['id'],
                    'placement_key' => $key,
                    'channel' => $channel,
                    'viewer_hash' => $viewer->viewerHash,
                    'user_id' => $viewer->userId,
                    'served_at' => $now,
                ]);
                $items[] = AdItemPresenter::campaignItem($candidate, $placement, $token);
                $this->countServed($candidate, (int) $placement['id'], $channel);
            }

            foreach ($legacyCandidates as $ad) {
                if (count($items) >= $limit) {
                    break;
                }
                if (isset($usedLegacy[$ad['id']])) {
                    continue;
                }
                if (! empty($history['legacy_dismissed'][$ad['id']])) {
                    continue;
                }
                $usedLegacy[$ad['id']] = true;
                $token = AdTrackingToken::issue([
                    'legacy_ad_id' => $ad['id'],
                    'placement_id' => $placement['id'],
                    'placement_key' => $key,
                    'channel' => $channel,
                    'viewer_hash' => $viewer->viewerHash,
                    'user_id' => $viewer->userId,
                    'served_at' => $now,
                ]);
                $items[] = AdItemPresenter::legacyItem($ad, $placement, $token);
            }

            array_push($result['items'], ...$items);
        }

        return $result;
    }

    /**
     * Campaign items that can serve in a placement + channel, before viewer
     * checks. Cached (versioned, 60s); every admin write bumps the version.
     */
    public function campaignCandidates(int $placementId, string $channel): array
    {
        return AdCache::remember("cands:{$placementId}:{$channel}", function () use ($placementId, $channel) {
            $rows = AdCampaignPlacement::query()
                ->where('placement_id', $placementId)
                ->where('channel', $channel)
                ->where('status', 'active')
                ->whereHas('campaign', function ($q) {
                    $q->whereIn('campaign_status', AdCampaign::DELIVERABLE_STATUSES)
                        ->where('end_at', '>=', now());
                })
                ->with(['campaign' => function ($q) {
                    $q->with([
                        'advertiser',
                        'agreement',
                        'targeting',
                        'creatives' => fn ($c) => $c->where('creative_status', 'approved')->orderBy('id'),
                    ]);
                }])
                ->get();

            $out = [];
            foreach ($rows as $cp) {
                $campaign = $cp->campaign;
                if (! $campaign || ! $campaign->advertiser || $campaign->advertiser->trashed()
                    || $campaign->advertiser->status !== 'active') {
                    continue;
                }
                $agreement = $campaign->agreement;
                if ($agreement && ($agreement->trashed() || in_array($agreement->agreement_status, ['cancelled', 'expired'], true))) {
                    continue;
                }
                $targeting = $campaign->targeting->map(fn ($r) => [
                    'rule_type' => $r->rule_type, 'value' => (string) $r->value, 'mode' => $r->mode,
                ])->values()->all();

                foreach ($campaign->creatives as $creative) {
                    $out[] = [
                        'campaign_id' => (int) $campaign->id,
                        'advertiser_id' => (int) $campaign->advertiser_id,
                        'sponsor_name' => $campaign->advertiser->is_legacy ? null : $campaign->advertiser->company_name,
                        'allow_exclusive' => (bool) ($agreement->allow_exclusive ?? false),
                        'priority' => (int) $campaign->priority,
                        'campaign_type' => $campaign->campaign_type,
                        'legacy_ad_id' => $campaign->legacy_ad_id,
                        'start_at' => $campaign->start_at?->getTimestamp(),
                        'end_at' => $campaign->end_at?->getTimestamp(),
                        'cp_start' => $cp->start_at?->getTimestamp(),
                        'cp_end' => $cp->end_at?->getTimestamp(),
                        'freq_daily' => $campaign->frequency_cap_daily,
                        'freq_total' => $campaign->frequency_cap_total,
                        'cooldown' => $campaign->cooldown_seconds,
                        'daily_limit' => $campaign->daily_limit,
                        'targeting' => $targeting,
                        'creative' => [
                            'id' => (int) $creative->id,
                            'title' => $creative->title,
                            'description' => $creative->description,
                            'media_type' => $creative->media_type,
                            'media_path' => $creative->media_path,
                            'thumbnail_path' => $creative->thumbnail_path,
                            'media_items' => $creative->media_items,
                            'is_slideshow' => (bool) $creative->is_slideshow,
                            'slideshow_timer' => (int) $creative->slideshow_timer,
                            'click_url' => $creative->click_url,
                            'call_to_action' => $creative->call_to_action,
                            'alt_text' => $creative->alt_text,
                        ],
                    ];
                }
            }

            return $out;
        });
    }

    /**
     * Live legacy ads for a placement key that have not been imported into
     * a campaign yet. Expiry is the end of expiration_date.
     */
    public function legacyCandidates(string $key): array
    {
        $names = AdPlacementRegistry::legacyNamesFor($key);
        if (! $names) {
            return [];
        }

        return AdCache::remember('legacy:'.implode(',', $names), function () use ($names) {
            $today = now()->toDateString();
            $query = Ad::query()
                ->whereIn('placement', $names)
                ->where('is_active', true)
                ->whereDate('start_date', '<=', $today)
                ->whereDate('expiration_date', '>=', $today)
                ->with('media')
                ->orderByDesc('id')
                ->limit(20);
            if (Schema::hasTable('ad_campaigns')) {
                $query->whereNotIn('id', function ($q) {
                    $q->select('legacy_ad_id')->from('ad_campaigns')->whereNotNull('legacy_ad_id')->whereNull('deleted_at');
                });
            }

            return $query->get()->map(fn (Ad $ad) => AdItemPresenter::legacyRow($ad))->all();
        });
    }

    /**
     * This viewer's recent impressions and dismissals, aggregated.
     */
    private function viewerHistory(string $viewerHash): array
    {
        $history = ['campaigns' => [], 'placements' => [], 'dismissed' => [], 'legacy_dismissed' => []];
        $todayStart = now()->startOfDay();
        $since = now()->subDays(max(1, (int) config('ads.event_retention_days', 90)));

        $rows = AdEvent::query()
            ->where('viewer_hash', $viewerHash)
            ->whereIn('event_type', ['impression', 'dismiss'])
            ->where('occurred_at', '>=', $since)
            ->groupBy('campaign_id', 'placement_id', 'legacy_ad_id', 'event_type')
            ->selectRaw('campaign_id, placement_id, legacy_ad_id, event_type, COUNT(*) as total, '
                .'SUM(CASE WHEN occurred_at >= ? THEN 1 ELSE 0 END) as today, MAX(occurred_at) as last_at', [$todayStart->format('Y-m-d H:i:s')])
            ->get();

        foreach ($rows as $row) {
            $last = $row->last_at ? strtotime($row->last_at.' UTC') : null;
            if ($row->event_type === 'dismiss') {
                if ((int) $row->today > 0) {
                    if ($row->campaign_id) {
                        $history['dismissed'][$row->campaign_id][(int) $row->placement_id] = true;
                    } elseif ($row->legacy_ad_id) {
                        $history['legacy_dismissed'][$row->legacy_ad_id] = true;
                    }
                }
                continue;
            }
            if ($row->campaign_id) {
                $c = &$history['campaigns'][$row->campaign_id];
                $c['total'] = ($c['total'] ?? 0) + (int) $row->total;
                $c['today'] = ($c['today'] ?? 0) + (int) $row->today;
                $c['last'] = max($c['last'] ?? 0, (int) $last);
                unset($c);
            }
            if ($row->placement_id) {
                $p = &$history['placements'][$row->placement_id];
                $p['total'] = ($p['total'] ?? 0) + (int) $row->total;
                $p['today'] = ($p['today'] ?? 0) + (int) $row->today;
                $p['last'] = max($p['last'] ?? 0, (int) $last);
                unset($p);
            }
        }

        return $history;
    }

    private function filterCandidates(array $candidates, AdViewer $viewer, ?string $categorySlug, array $history, int $placementId, int $now): array
    {
        if (! $candidates) {
            return [];
        }

        // Today's totals for campaigns with a daily limit.
        $limited = array_unique(array_column(array_filter($candidates, fn ($c) => $c['daily_limit']), 'campaign_id'));
        $todayTotals = [];
        if ($limited) {
            $todayTotals = DB::table('ad_campaign_daily_statistics')
                ->whereIn('campaign_id', $limited)
                ->where('date', now()->toDateString())
                ->groupBy('campaign_id')
                ->selectRaw('campaign_id, SUM(impressions) as impressions')
                ->pluck('impressions', 'campaign_id')
                ->all();
        }

        $categoryMap = $this->categorySlugs();
        $out = [];
        foreach ($candidates as $c) {
            if (($c['start_at'] && $c['start_at'] > $now) || ($c['end_at'] && $c['end_at'] < $now)) {
                continue;
            }
            if (($c['cp_start'] && $c['cp_start'] > $now) || ($c['cp_end'] && $c['cp_end'] < $now)) {
                continue;
            }
            if (! self::matchesTargeting($c['targeting'], $viewer, $categorySlug, $categoryMap)) {
                continue;
            }
            $stats = $history['campaigns'][$c['campaign_id']] ?? ['total' => 0, 'today' => 0, 'last' => 0];
            if ($c['freq_daily'] && $stats['today'] >= $c['freq_daily']) {
                continue;
            }
            if ($c['freq_total'] && $stats['total'] >= $c['freq_total']) {
                continue;
            }
            if ($c['cooldown'] && $stats['last'] && ($now - $stats['last']) < $c['cooldown']) {
                continue;
            }
            if (! empty($history['dismissed'][$c['campaign_id']][$placementId])) {
                continue;
            }
            if ($c['daily_limit'] && (int) ($todayTotals[$c['campaign_id']] ?? 0) >= $c['daily_limit']) {
                continue;
            }
            $out[] = $c;
        }

        return $out;
    }

    /**
     * @param  array  $rules  [{rule_type, value, mode}]
     */
    public static function matchesTargeting(array $rules, AdViewer $viewer, ?string $categorySlug, array $categoryMap = []): bool
    {
        $values = [
            'audience' => ['all', $viewer->audience],
            'department' => $viewer->departmentId ? [(string) $viewer->departmentId] : [],
            'category' => $categorySlug ? [$categorySlug] : [],
        ];

        foreach (['audience', 'department', 'category'] as $type) {
            $include = [];
            $exclude = [];
            foreach ($rules as $rule) {
                if ($rule['rule_type'] !== $type) {
                    continue;
                }
                $value = strtolower(trim((string) $rule['value']));
                if ($type === 'category' && ctype_digit($value) && isset($categoryMap[(int) $value])) {
                    $value = $categoryMap[(int) $value];
                }
                if ($rule['mode'] === 'exclude') {
                    $exclude[] = $value;
                } else {
                    $include[] = $value;
                }
            }
            if ($exclude && array_intersect($exclude, $values[$type])) {
                return false;
            }
            if ($include && ! array_intersect($include, $values[$type])) {
                return false;
            }
        }

        return true;
    }

    private function select(array $eligible, AdViewer $viewer, array $history, int $placementId, int $limit, array &$usedAdvertisers): array
    {
        if (! $eligible) {
            return [];
        }
        // One creative per campaign: rotate with the viewer's impressions of it.
        $byCampaign = [];
        foreach ($eligible as $c) {
            $byCampaign[$c['campaign_id']][] = $c;
        }
        $seed = (int) ($history['placements'][$placementId]['total'] ?? 0);
        $entries = [];
        foreach ($byCampaign as $campaignId => $list) {
            usort($list, fn ($a, $b) => $a['creative']['id'] <=> $b['creative']['id']);
            $seen = (int) ($history['campaigns'][$campaignId]['total'] ?? 0);
            $pick = $list[$seen % count($list)];
            $pick['_rot'] = crc32($viewer->viewerHash.'|'.$campaignId.'|'.$seed);
            $entries[] = $pick;
        }
        usort($entries, function ($a, $b) {
            return [$b['priority'], $a['_rot'], $a['campaign_id']] <=> [$a['priority'], $b['_rot'], $b['campaign_id']];
        });

        $chosen = [];
        foreach ($entries as $entry) {
            if (count($chosen) >= $limit) {
                break;
            }
            $adv = $entry['advertiser_id'];
            if (isset($usedAdvertisers[$adv]) && ! $entry['allow_exclusive']) {
                continue;
            }
            $usedAdvertisers[$adv] = true;
            unset($entry['_rot']);
            $chosen[] = $entry;
        }

        return $chosen;
    }

    private function countServed(array $candidate, int $placementId, string $channel): void
    {
        try {
            AdStatsWriter::add($candidate['campaign_id'], $candidate['creative']['id'], $placementId, $channel, now()->toDateString(), ['served' => 1]);
        } catch (\Throwable $e) {
            // Counting must never break delivery.
            report($e);
        }
    }

    /** Category slug for the request: ?category (slug or id), else the department's exam category. */
    private function resolveCategory($category, ?int $departmentId): ?string
    {
        if (is_scalar($category) && trim((string) $category) !== '') {
            $value = strtolower(trim((string) $category));
            if (ctype_digit($value)) {
                return $this->categorySlugs()[(int) $value] ?? null;
            }

            return substr($value, 0, 191);
        }
        if ($departmentId) {
            $catId = $this->departmentCategories()[$departmentId] ?? null;

            return $catId ? ($this->categorySlugs()[$catId] ?? null) : null;
        }

        return null;
    }

    /** @return array<int,string> exam category id => slug */
    private function categorySlugs(): array
    {
        return AdCache::remember('category_slugs', function () {
            return DB::table('exam_categories')->whereNull('deleted_at')->pluck('slug', 'id')
                ->map(fn ($s) => strtolower((string) $s))->all();
        });
    }

    /** @return array<int,int> department id => exam category id */
    private function departmentCategories(): array
    {
        return AdCache::remember('department_categories', function () {
            return DB::table('departments')->whereNull('deleted_at')->whereNotNull('exam_category_id')
                ->pluck('exam_category_id', 'id')->map(fn ($v) => (int) $v)->all();
        });
    }
}
