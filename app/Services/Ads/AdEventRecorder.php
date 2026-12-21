<?php

namespace App\Services\Ads;

use App\Models\Ad;
use App\Models\AdCampaignCreative;
use App\Models\AdEvent;
use App\Models\AdImpression;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Records impression/click/dismiss events.
 *
 * Campaign items ("c<creative_id>") need a valid tracking token. Each
 * served item (token) counts at most one event of each type; on top of
 * that an idempotency_key (client UUID) dedupes retries. Accepted events
 * go to ad_events and are added to the daily statistics. Legacy ads
 * (numeric ids) keep working without a token and still write
 * ad_impressions like before.
 */
class AdEventRecorder
{
    private AdPlacementRegistry $registry;

    public function __construct(AdPlacementRegistry $registry)
    {
        $this->registry = $registry;
    }

    /**
     * @param  array  $input  {tracking_token?, placement?, channel?, idempotency_key?, occurred_at?}
     * @return array{recorded: bool, duplicate: bool, is_unique: bool, destination: ?string}
     *
     * @throws ValidationException|ModelNotFoundException
     */
    public function record(string $type, string $id, array $input, Request $request, bool $allowOccurredAt = false): array
    {
        if (! in_array($type, AdEvent::TYPES, true)) {
            throw ValidationException::withMessages(['type' => ['Unknown event type.']]);
        }
        $id = trim($id);
        $token = isset($input['tracking_token']) && is_string($input['tracking_token']) && $input['tracking_token'] !== ''
            ? $input['tracking_token'] : null;
        $claims = $token ? AdTrackingToken::verify($token) : null;

        $creative = null;
        $legacyAd = null;
        if (preg_match('/^c(\d+)$/', $id, $m)) {
            if (! $token) {
                throw ValidationException::withMessages(['tracking_token' => ['A tracking token is required for this ad.']]);
            }
            if (! $claims || (int) $claims['creative_id'] !== (int) $m[1] || ! $claims['campaign_id']) {
                throw ValidationException::withMessages(['tracking_token' => ['The tracking token is invalid or expired.']]);
            }
            $creative = AdCampaignCreative::withTrashed()->with('campaign')->find((int) $m[1]);
            if (! $creative || (int) $creative->campaign_id !== (int) $claims['campaign_id']) {
                throw ValidationException::withMessages(['tracking_token' => ['The tracking token is invalid or expired.']]);
            }
        } elseif (ctype_digit($id)) {
            $legacyAd = Ad::query()->findOrFail((int) $id);
            if ($claims && (int) $claims['legacy_ad_id'] !== (int) $legacyAd->id) {
                // A token for another item: ignore it (legacy events need none).
                $claims = null;
                $token = null;
            }
        } else {
            throw (new ModelNotFoundException())->setModel(Ad::class, [$id]);
        }

        $viewer = null;
        $viewerHash = $claims['viewer_hash'] ?? null;
        if (! $viewerHash) {
            $viewer = AdViewer::fromRequest($request, false);
            $viewerHash = $viewer->viewerHash;
        }
        $ipHash = ($viewer ?? AdViewer::fromRequest($request, false))->ipHash;
        $userId = $claims['user_id'] ?? (auth('sanctum')->id() ?: null);

        $channel = $claims['channel'] ?? (in_array($input['channel'] ?? null, ['website', 'android'], true) ? $input['channel'] : 'website');
        $placementId = $claims['placement_id'] ?? null;
        $placementKey = $claims['placement_key'] ?? null;
        if (! $placementId && is_string($input['placement'] ?? null)) {
            $placement = $this->registry->get(strtolower($input['placement']));
            if ($placement) {
                $placementId = $placement['id'];
                $placementKey = $placement['placement_key'];
            }
        }

        $occurredAt = now();
        if ($allowOccurredAt && ! empty($input['occurred_at'])) {
            try {
                $at = Carbon::parse($input['occurred_at'])->utc();
                $earliest = $claims ? Carbon::createFromTimestampUTC($claims['served_at'])->subMinute() : now()->subDay();
                if ($at->lte(now()->addMinutes(5)) && $at->gte($earliest)) {
                    $occurredAt = $at->min(now());
                }
            } catch (\Throwable $e) {
                // Unparseable: use now.
            }
        }

        $clientKey = isset($input['idempotency_key']) && is_string($input['idempotency_key'])
            && preg_match('/^[A-Za-z0-9_.:-]{8,100}$/', $input['idempotency_key']) ? $input['idempotency_key'] : null;
        $rawKey = $clientKey ? 'k:'.$clientKey : ($token ? 't:'.AdTrackingToken::hash($token) : 'r:'.Str::uuid());
        $idempotencyKey = hash('sha256', $type.'|'.$rawKey);
        $tokenHash = $token ? AdTrackingToken::hash($token) : null;

        $campaignId = $creative ? (int) $creative->campaign_id : null;
        $destination = $type === 'click' && $creative ? AdItemPresenter::safeHttpsUrl($creative->click_url) : null;

        $duplicate = AdEvent::query()
            ->where('idempotency_key', $idempotencyKey)
            ->when($tokenHash, fn ($q) => $q->orWhere(fn ($w) => $w->where('token_hash', $tokenHash)->where('event_type', $type)))
            ->exists();

        $isUnique = false;
        if (! $duplicate && $type === 'impression') {
            $isUnique = ! AdEvent::query()
                ->where('viewer_hash', $viewerHash)
                ->where('event_type', 'impression')
                ->where('occurred_at', '>=', $occurredAt->copy()->startOfDay())
                ->when($campaignId, fn ($q) => $q->where('campaign_id', $campaignId), fn ($q) => $q->where('legacy_ad_id', $legacyAd->id))
                ->exists();
        }

        if (! $duplicate) {
            try {
                AdEvent::create([
                    'event_type' => $type,
                    'campaign_id' => $campaignId,
                    'creative_id' => $creative ? (int) $creative->id : null,
                    'advertiser_id' => $creative && $creative->campaign ? (int) $creative->campaign->advertiser_id : null,
                    'placement_id' => $placementId,
                    'legacy_ad_id' => $legacyAd ? (int) $legacyAd->id : ($creative->campaign->legacy_ad_id ?? null),
                    'channel' => $channel,
                    'viewer_hash' => $viewerHash,
                    'user_id' => $userId,
                    'ip_hash' => $ipHash,
                    'token_hash' => $tokenHash,
                    'idempotency_key' => $idempotencyKey,
                    'is_unique' => $isUnique,
                    'occurred_at' => $occurredAt,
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
            if ($creative && $placementId) {
                $column = ['impression' => 'impressions', 'click' => 'clicks', 'dismiss' => 'dismissals'][$type];
                $increments = [$column => 1];
                if ($type === 'impression' && $isUnique) {
                    $increments['unique_impressions'] = 1;
                }
                AdStatsWriter::add($campaignId, (int) $creative->id, (int) $placementId, $channel, $occurredAt->toDateString(), $increments);
            }
            if ($legacyAd && $type === 'impression') {
                // Keep the old impressions table filled for existing reports.
                AdImpression::create([
                    'ad_id' => $legacyAd->id,
                    'user_id' => $userId,
                    'ip_address' => substr((string) $ipHash, 0, 45), // hashed, like ad_events
                    'user_agent' => substr((string) $request->userAgent(), 0, 255),
                    'referrer_url' => substr((string) $request->header('referer'), 0, 255) ?: null,
                    'placement' => $placementKey ? substr($placementKey, 0, 191) : (is_string($input['placement'] ?? null) ? substr($input['placement'], 0, 191) : null),
                    'is_unique' => $isUnique,
                    'impressed_at' => $occurredAt,
                ]);
            }
        }

        return [
            'recorded' => ! $duplicate,
            'duplicate' => $duplicate,
            'is_unique' => $isUnique,
            'destination' => $destination,
        ];
    }
}
