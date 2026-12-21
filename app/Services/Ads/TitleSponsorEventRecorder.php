<?php

namespace App\Services\Ads;

use App\Models\AdEvent;
use App\Models\AdTitleSponsorship;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Views and clicks of the title sponsor. They go to the shared ad_events log
 * (with title_sponsorship_id set and no campaign) and to their own daily
 * table, so campaign reports never include them.
 *
 * The public payload is cached and shared, so its token proves the event is
 * about a real published sponsorship but is not tied to one visitor. Counts
 * are kept honest by de-duplicating per visitor and page: one view per
 * impression_dedupe_minutes and one click per click_dedupe_seconds.
 */
class TitleSponsorEventRecorder
{
    /**
     * @param  array  $input  {tracking_token, page_key, idempotency_key?}
     * @return array{recorded: bool, duplicate: bool, is_unique: bool}
     *
     * @throws ValidationException
     */
    public function record(string $type, array $input, Request $request): array
    {
        if (! in_array($type, ['impression', 'click'], true)) {
            throw ValidationException::withMessages(['type' => ['Unknown event type.']]);
        }
        $claims = AdTrackingToken::verify($input['tracking_token'] ?? null);
        $sponsorshipId = $claims['title_sponsorship_id'] ?? null;
        if (! $sponsorshipId) {
            throw ValidationException::withMessages(['tracking_token' => ['The tracking token is invalid or expired.']]);
        }
        $pageKey = is_string($input['page_key'] ?? null) ? $input['page_key'] : '';
        if (! in_array($pageKey, TitleSponsorService::pageKeys(), true)) {
            throw ValidationException::withMessages(['page_key' => ['Unknown page.']]);
        }
        $sponsorship = AdTitleSponsorship::query()->where('publication_status', 'published')->find($sponsorshipId);
        if (! $sponsorship) {
            // Deactivated or removed since the page was cached: nothing to count.
            return ['recorded' => false, 'duplicate' => false, 'is_unique' => false];
        }

        $viewer = AdViewer::fromRequest($request, false);
        $now = now();
        $window = $type === 'impression'
            ? $now->copy()->subMinutes(max(1, (int) config('ads.title_sponsor.impression_dedupe_minutes', 30)))
            : $now->copy()->subSeconds(max(1, (int) config('ads.title_sponsor.click_dedupe_seconds', 60)));

        $clientKey = isset($input['idempotency_key']) && is_string($input['idempotency_key'])
            && preg_match('/^[A-Za-z0-9_.:-]{8,100}$/', $input['idempotency_key']) ? $input['idempotency_key'] : null;
        $idempotencyKey = hash('sha256', 'title|'.$type.'|'.($clientKey ? 'k:'.$clientKey : 'r:'.Str::uuid()));

        $duplicate = AdEvent::query()->where('idempotency_key', $idempotencyKey)->exists()
            || AdEvent::query()
                ->where('title_sponsorship_id', $sponsorship->id)
                ->where('page_key', $pageKey)
                ->where('viewer_hash', $viewer->viewerHash)
                ->where('event_type', $type)
                ->where('occurred_at', '>=', $window)
                ->exists();

        $tz = TitleSponsorService::timezone();
        $localDayStart = Carbon::now($tz)->startOfDay()->utc();
        $isUnique = false;
        if (! $duplicate && $type === 'impression') {
            $isUnique = ! AdEvent::query()
                ->where('title_sponsorship_id', $sponsorship->id)
                ->where('viewer_hash', $viewer->viewerHash)
                ->where('event_type', 'impression')
                ->where('occurred_at', '>=', $localDayStart)
                ->exists();
        }

        if (! $duplicate) {
            try {
                AdEvent::create([
                    'event_type' => $type,
                    'campaign_id' => null,
                    'creative_id' => null,
                    'advertiser_id' => (int) $sponsorship->advertiser_id,
                    'placement_id' => null,
                    'legacy_ad_id' => null,
                    'title_sponsorship_id' => (int) $sponsorship->id,
                    'page_key' => $pageKey,
                    'channel' => 'website',
                    'viewer_hash' => $viewer->viewerHash,
                    'user_id' => $viewer->userId,
                    'ip_hash' => $viewer->ipHash,
                    'token_hash' => null, // the token is shared by every visitor
                    'idempotency_key' => $idempotencyKey,
                    'is_unique' => $isUnique,
                    'occurred_at' => $now,
                ]);
            } catch (QueryException $e) {
                if ((string) $e->getCode() !== '23000') {
                    throw $e;
                }
                $duplicate = true;
                $isUnique = false;
            }
        }

        if (! $duplicate) {
            $increments = $type === 'impression'
                ? ['impressions' => 1, 'unique_impressions' => $isUnique ? 1 : 0]
                : ['clicks' => 1];
            self::addStats((int) $sponsorship->id, $pageKey, Carbon::now($tz)->toDateString(), $increments);
        }

        return ['recorded' => ! $duplicate, 'duplicate' => $duplicate, 'is_unique' => $isUnique];
    }

    /** @param array<string,int> $increments */
    public static function addStats(int $sponsorshipId, string $pageKey, string $date, array $increments): void
    {
        $increments = array_filter(
            array_intersect_key($increments, array_flip(['impressions', 'unique_impressions', 'clicks'])),
            fn ($n) => (int) $n > 0
        );
        if (! $increments) {
            return;
        }
        $table = 'ad_title_sponsor_daily_statistics';
        $now = now()->format('Y-m-d H:i:s');
        $key = ['title_sponsorship_id' => $sponsorshipId, 'page_key' => $pageKey, 'date' => $date];
        $row = $key + ['impressions' => 0, 'unique_impressions' => 0, 'clicks' => 0, 'created_at' => $now, 'updated_at' => $now];
        foreach ($increments as $col => $n) {
            $row[$col] = (int) $n;
        }

        if (DB::getDriverName() === 'mysql') {
            $update = ['updated_at' => DB::raw('VALUES(updated_at)')];
            foreach ($increments as $col => $n) {
                $update[$col] = DB::raw("`{$col}` + ".(int) $n);
            }
            DB::table($table)->upsert([$row], array_keys($key), $update);

            return;
        }

        $existing = DB::table($table)->where($key)->first();
        if (! $existing) {
            DB::table($table)->insert($row);

            return;
        }
        $changes = ['updated_at' => $now];
        foreach ($increments as $col => $n) {
            $changes[$col] = (int) $existing->{$col} + (int) $n;
        }
        DB::table($table)->where('id', $existing->id)->update($changes);
    }
}
