<?php

namespace App\Http\Controllers\Api\V1\Ads\Admin;

use App\Http\Resources\Ads\CampaignResource;
use App\Models\AdAgreement;
use App\Models\AdCampaign;
use App\Models\AdCampaignTargeting;
use App\Models\AdPlacement;
use App\Models\Advertiser;
use App\Services\Ads\AdAuditLogger;
use App\Services\Ads\AdCampaignWorkflow;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CampaignController extends AdsAdminController
{
    public const WITH = ['advertiser', 'agreement', 'campaignPlacements.placement', 'targeting', 'approver', 'overrider', 'creator'];

    private function baseQuery()
    {
        return AdCampaign::query()->with(self::WITH)->withCount([
            'creatives',
            'creatives as approved_creatives_count' => fn ($q) => $q->where('creative_status', 'approved'),
        ]);
    }

    /** Attach lifetime stats (served, impressions, clicks) to campaigns. */
    public static function attachStats(Collection $campaigns): void
    {
        $ids = $campaigns->pluck('id')->all();
        if (! $ids) {
            return;
        }
        $rows = DB::table('ad_campaign_daily_statistics')->whereIn('campaign_id', $ids)
            ->groupBy('campaign_id')
            ->selectRaw('campaign_id, SUM(served) as served, SUM(impressions) as impressions, SUM(clicks) as clicks')
            ->get()->keyBy('campaign_id');
        foreach ($campaigns as $campaign) {
            $r = $rows[$campaign->id] ?? null;
            $campaign->setAttribute('stats_row', [
                'served' => (int) ($r->served ?? 0),
                'impressions' => (int) ($r->impressions ?? 0),
                'clicks' => (int) ($r->clicks ?? 0),
            ]);
        }
    }

    private function present(AdCampaign $campaign): array
    {
        $campaign = $this->baseQuery()->withTrashed()->findOrFail($campaign->id);
        self::attachStats(collect([$campaign]));
        $data = (new CampaignResource($campaign))->resolve();
        $campaign->setAttribute('stats_row', null);

        return $data;
    }

    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'search' => 'nullable|string|max:191',
            'status' => ['nullable', Rule::in(AdCampaign::STATUSES)],
            'advertiser_id' => 'nullable|integer',
            'agreement_id' => 'nullable|integer',
            'channel' => ['nullable', Rule::in(['website', 'android'])],
            'from' => 'nullable|date',
            'to' => 'nullable|date',
            'sort' => ['nullable', Rule::in(['created_at', 'start_at', 'end_at', 'priority', 'campaign_name'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $query = $this->baseQuery();
        if ($search = trim((string) $request->query('search'))) {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(function ($q) use ($like) {
                $q->where('campaign_name', 'like', $like)
                    ->orWhereHas('advertiser', fn ($a) => $a->where('company_name', 'like', $like));
            });
        }
        if ($request->filled('status')) {
            $query->where('campaign_status', $request->query('status'));
        }
        foreach (['advertiser_id', 'agreement_id'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, (int) $request->query($filter));
            }
        }
        if ($request->filled('channel')) {
            $query->whereHas('campaignPlacements', fn ($q) => $q->where('channel', $request->query('channel')));
        }
        // Campaigns whose run overlaps [from, to].
        if ($request->filled('from')) {
            $query->where('end_at', '>=', $request->date('from')->startOfDay());
        }
        if ($request->filled('to')) {
            $query->where('start_at', '<=', $request->date('to')->endOfDay());
        }
        $query->orderBy($request->query('sort', 'created_at'), $request->query('direction', 'desc'))->orderByDesc('id');

        $paginator = $query->paginate($this->perPage($request));
        self::attachStats($paginator->getCollection());

        return $this->paginatedResource($paginator, CampaignResource::class);
    }

    private function rules(bool $creating): array
    {
        $req = $creating ? 'required' : 'sometimes|required';

        return [
            'advertiser_id' => [$creating ? 'required' : 'sometimes', 'integer', Rule::exists('advertisers', 'id')->whereNull('deleted_at')],
            'agreement_id' => ['nullable', 'integer', Rule::exists('ad_agreements', 'id')->whereNull('deleted_at')],
            'agreement_exception_reason' => 'nullable|string|max:2000',
            'campaign_name' => $req.'|string|max:191',
            'campaign_description' => 'nullable|string|max:10000',
            'campaign_type' => ['nullable', Rule::in(AdCampaign::TYPES)],
            'start_at' => $req.'|date',
            'end_at' => $req.'|date',
            'priority' => 'nullable|integer|min:0|max:100',
            'delivery_mode' => ['nullable', Rule::in(['even', 'asap'])],
            'frequency_cap_daily' => 'nullable|integer|min:1|max:1000',
            'frequency_cap_total' => 'nullable|integer|min:1|max:100000',
            'cooldown_seconds' => 'nullable|integer|min:0|max:31536000',
            'daily_limit' => 'nullable|integer|min:1',
            'total_impression_target' => 'nullable|integer|min:1',
            'total_click_target' => 'nullable|integer|min:1',
            'placements' => ($creating ? 'nullable' : 'sometimes|nullable').'|array|max:50',
            'placements.*.placement_key' => ['required', 'string', Rule::exists('ad_placements', 'placement_key')],
            'placements.*.channel' => ['required', Rule::in(['website', 'android'])],
            'placements.*.start_at' => 'nullable|date',
            'placements.*.end_at' => 'nullable|date',
            'targeting' => ($creating ? 'nullable' : 'sometimes|nullable').'|array|max:200',
            'targeting.*.rule_type' => ['required', Rule::in(AdCampaignTargeting::RULE_TYPES)],
            'targeting.*.value' => 'required|string|max:191',
            'targeting.*.mode' => ['required', Rule::in(AdCampaignTargeting::MODES)],
        ];
    }

    /**
     * Cross-field checks: dates, agreement belongs to the advertiser,
     * agreement or exception, placement channels, audience values.
     */
    private function checkConsistency(array $data, ?AdCampaign $campaign = null): void
    {
        $errors = [];
        $advertiserId = (int) ($data['advertiser_id'] ?? $campaign?->advertiser_id);
        $agreementId = array_key_exists('agreement_id', $data) ? $data['agreement_id'] : $campaign?->agreement_id;
        $exception = array_key_exists('agreement_exception_reason', $data) ? $data['agreement_exception_reason'] : $campaign?->agreement_exception_reason;

        if (! $agreementId && trim((string) $exception) === '') {
            $errors['agreement_id'][] = 'Choose an agreement, or give an agreement exception reason.';
        }
        if ($agreementId) {
            $agreement = AdAgreement::find($agreementId);
            if ($agreement && (int) $agreement->advertiser_id !== $advertiserId) {
                $errors['agreement_id'][] = 'The agreement belongs to another advertiser.';
            }
        }
        $advertiser = Advertiser::find($advertiserId);
        if ($advertiser && $advertiser->status === 'archived' && (! $campaign || (int) $campaign->advertiser_id !== $advertiserId)) {
            $errors['advertiser_id'][] = 'The advertiser is archived.';
        }

        $start = $data['start_at'] ?? $campaign?->start_at;
        $end = $data['end_at'] ?? $campaign?->end_at;
        if ($start && $end && strtotime((string) $end) <= strtotime((string) $start)) {
            $errors['end_at'][] = 'The end must be after the start.';
        }

        if (! empty($data['placements'])) {
            $placements = AdPlacement::query()->whereIn('placement_key', array_column($data['placements'], 'placement_key'))->get()->keyBy('placement_key');
            $seen = [];
            foreach ($data['placements'] as $i => $p) {
                $placement = $placements[$p['placement_key']] ?? null;
                if ($placement && ! $placement->supportsChannel($p['channel'])) {
                    $errors["placements.$i.channel"][] = "{$placement->placement_key} does not run on {$p['channel']}.";
                }
                $k = $p['placement_key'].'|'.$p['channel'];
                if (isset($seen[$k])) {
                    $errors["placements.$i.placement_key"][] = 'This placement and channel are listed twice.';
                }
                $seen[$k] = true;
                if (! empty($p['start_at']) && ! empty($p['end_at']) && strtotime($p['end_at']) <= strtotime($p['start_at'])) {
                    $errors["placements.$i.end_at"][] = 'The end must be after the start.';
                }
            }
        }
        foreach ((array) ($data['targeting'] ?? []) as $i => $rule) {
            if ($rule['rule_type'] === 'audience' && ! in_array($rule['value'], AdCampaignTargeting::AUDIENCES, true)) {
                $errors["targeting.$i.value"][] = 'Audience must be all, guest or registered_free.';
            }
            if ($rule['rule_type'] === 'department' && ! ctype_digit((string) $rule['value'])) {
                $errors["targeting.$i.value"][] = 'Department must be a department id.';
            }
        }

        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function syncPlacements(AdCampaign $campaign, array $placements): void
    {
        $ids = AdPlacement::query()->whereIn('placement_key', array_column($placements, 'placement_key'))->pluck('id', 'placement_key');
        $keep = [];
        foreach ($placements as $p) {
            $row = $campaign->campaignPlacements()->updateOrCreate(
                ['placement_id' => $ids[$p['placement_key']], 'channel' => $p['channel']],
                ['start_at' => $p['start_at'] ?? null, 'end_at' => $p['end_at'] ?? null, 'status' => 'active']
            );
            $keep[] = $row->id;
        }
        $campaign->campaignPlacements()->whereNotIn('id', $keep ?: [0])->delete();
    }

    private function syncTargeting(AdCampaign $campaign, array $rules): void
    {
        $campaign->targeting()->delete();
        $seen = [];
        foreach ($rules as $rule) {
            $value = trim((string) $rule['value']);
            if ($rule['rule_type'] === 'category') {
                $value = strtolower($value);
            }
            $k = $rule['rule_type'].'|'.$value.'|'.$rule['mode'];
            if (isset($seen[$k])) {
                continue;
            }
            $seen[$k] = true;
            $campaign->targeting()->create(['rule_type' => $rule['rule_type'], 'value' => $value, 'mode' => $rule['mode']]);
        }
    }

    private function fields(array $data): array
    {
        return collect($data)->except(['placements', 'targeting'])->all();
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules(true));
        $this->checkConsistency($data);

        $campaign = DB::transaction(function () use ($data, $request) {
            $fields = $this->fields($data);
            $fields['campaign_type'] = $fields['campaign_type'] ?? 'sponsorship';
            $fields['priority'] = $fields['priority'] ?? 50;
            $fields['delivery_mode'] = $fields['delivery_mode'] ?? 'even';
            $fields['campaign_status'] = 'draft';
            $fields['created_by'] = $request->user()->id;
            $campaign = AdCampaign::create($fields);
            $this->syncPlacements($campaign, $data['placements'] ?? []);
            $this->syncTargeting($campaign, $data['targeting'] ?? []);
            AdAuditLogger::log('created', 'campaign', $campaign->id, [
                'campaign_name' => $campaign->campaign_name,
                'placements' => $data['placements'] ?? [],
                'targeting' => $data['targeting'] ?? [],
            ]);

            return $campaign;
        });

        return $this->createdResponse($this->present($campaign), 'Campaign created');
    }

    public function show(int $id): JsonResponse
    {
        return $this->successResponse($this->present(AdCampaign::findOrFail($id)));
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($id);
        if (in_array($campaign->campaign_status, ['completed', 'cancelled'], true)) {
            return $this->validationErrorResponse(
                ['campaign_status' => ["A {$campaign->campaign_status} campaign can't be edited."]],
                "A {$campaign->campaign_status} campaign can't be edited."
            );
        }
        $data = $request->validate($this->rules(false));
        $this->checkConsistency($data, $campaign);

        if (in_array($campaign->campaign_status, AdCampaign::LOCKED_STATUSES, true)) {
            $locked = [];
            foreach (['advertiser_id', 'agreement_id', 'agreement_exception_reason'] as $field) {
                if (array_key_exists($field, $data) && (string) $data[$field] !== (string) $campaign->{$field}) {
                    $locked[$field][] = 'This can\'t change after approval. Cancel and create a new campaign instead.';
                }
            }
            if ($locked) {
                throw ValidationException::withMessages($locked);
            }
        }

        $original = $campaign->getAttributes();
        DB::transaction(function () use ($campaign, $data, $original) {
            $campaign->fill($this->fields($data));
            // Moving the start date of a live campaign moves it between
            // scheduled and running, the same way activate/resume decide.
            if (in_array($campaign->campaign_status, ['scheduled', 'running'], true)) {
                $campaign->campaign_status = AdCampaignWorkflow::liveStatus($campaign);
            }
            $campaign->save();
            $changes = AdAuditLogger::diff($campaign, $original);
            if (array_key_exists('placements', $data)) {
                $this->syncPlacements($campaign, $data['placements'] ?? []);
                $changes['placements'] = $data['placements'] ?? [];
            }
            if (array_key_exists('targeting', $data)) {
                $this->syncTargeting($campaign, $data['targeting'] ?? []);
                $changes['targeting'] = $data['targeting'] ?? [];
            }
            AdAuditLogger::log('updated', 'campaign', $campaign->id, $changes);
        });

        return $this->successResponse($this->present($campaign), 'Campaign updated');
    }

    public function destroy(int $id): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($id);
        if ($campaign->campaign_status !== 'draft') {
            return $this->validationErrorResponse(
                ['campaign_status' => ['Only draft campaigns can be deleted. Cancel it instead.']],
                'Only draft campaigns can be deleted. Cancel it instead.'
            );
        }
        $campaign->delete();
        AdAuditLogger::log('deleted', 'campaign', $campaign->id, ['campaign_name' => $campaign->campaign_name]);

        return $this->noContentResponse('Campaign deleted');
    }

    public function eligibility(int $id): JsonResponse
    {
        return $this->successResponse(AdCampaignWorkflow::eligibility(AdCampaign::findOrFail($id)));
    }

    private function transition(AdCampaign $campaign, string $action, string $to, array $extra = [], ?string $reason = null): JsonResponse
    {
        $from = $campaign->campaign_status;
        $campaign->fill(array_merge(['campaign_status' => $to], $extra))->save();
        AdAuditLogger::log($action, 'campaign', $campaign->id, array_merge(
            ['campaign_status' => ['from' => $from, 'to' => $to]],
            collect($extra)->except(['submitted_at', 'approved_at', 'activated_at', 'paused_at', 'completed_at', 'cancelled_at'])->all()
        ), $reason);

        return $this->successResponse($this->present($campaign), 'Campaign '.str_replace('_', ' ', $to));
    }

    public function submit(int $id): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($id);
        AdCampaignWorkflow::assertCan($campaign, 'submit');

        return $this->transition($campaign, 'submitted', 'pending_approval', ['submitted_at' => now(), 'rejection_reason' => null]);
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($id);
        AdCampaignWorkflow::assertCan($campaign, 'approve');
        $data = $request->validate(['payment_override_reason' => 'nullable|string|max:2000']);
        $override = trim((string) ($data['payment_override_reason'] ?? '')) ?: null;

        $errors = AdCampaignWorkflow::approvalErrors($campaign, $override);
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $extra = ['approved_by' => $request->user()->id, 'approved_at' => now()];
        $agreement = $campaign->agreement;
        if ($override && $agreement && $agreement->payment_status !== 'paid') {
            $extra['payment_override_reason'] = $override;
            $extra['payment_override_by'] = $request->user()->id;
        }

        return $this->transition($campaign, 'approved', 'approved', $extra, $override);
    }

    public function reject(Request $request, int $id): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($id);
        AdCampaignWorkflow::assertCan($campaign, 'reject');
        $data = $request->validate(['reason' => 'required|string|min:3|max:2000']);

        return $this->transition($campaign, 'rejected', 'rejected', ['rejection_reason' => $data['reason']], $data['reason']);
    }

    private function assertCanGoLive(AdCampaign $campaign): void
    {
        if (! $campaign->creatives()->where('creative_status', 'approved')->exists()) {
            throw ValidationException::withMessages(['creatives' => ['Approve at least one creative before activating.']]);
        }
        if ($campaign->end_at && $campaign->end_at->isPast()) {
            throw ValidationException::withMessages(['end_at' => ['The campaign has already ended.']]);
        }
        if (! $campaign->campaignPlacements()->exists()) {
            throw ValidationException::withMessages(['placements' => ['Add a placement before activating.']]);
        }
    }

    public function activate(int $id): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($id);
        AdCampaignWorkflow::assertCan($campaign, 'activate');
        $this->assertCanGoLive($campaign);

        return $this->transition($campaign, 'activated', AdCampaignWorkflow::liveStatus($campaign), ['activated_at' => $campaign->activated_at ?? now()]);
    }

    public function pause(Request $request, int $id): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($id);
        AdCampaignWorkflow::assertCan($campaign, 'pause');

        return $this->transition($campaign, 'paused', 'paused', ['paused_at' => now()], $request->input('reason'));
    }

    public function resume(int $id): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($id);
        AdCampaignWorkflow::assertCan($campaign, 'resume');
        $this->assertCanGoLive($campaign);
        if (! $campaign->approved_at) {
            throw ValidationException::withMessages(['campaign_status' => ['This campaign was never approved.']]);
        }

        return $this->transition($campaign, 'resumed', AdCampaignWorkflow::liveStatus($campaign), ['paused_at' => null, 'activated_at' => $campaign->activated_at ?? now()]);
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($id);
        AdCampaignWorkflow::assertCan($campaign, 'cancel');
        $data = $request->validate(['reason' => 'nullable|string|max:2000']);

        return $this->transition($campaign, 'cancelled', 'cancelled', ['cancelled_at' => now(), 'cancellation_reason' => $data['reason'] ?? null], $data['reason'] ?? null);
    }

    public function complete(int $id): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($id);
        AdCampaignWorkflow::assertCan($campaign, 'complete');

        return $this->transition($campaign, 'completed', 'completed', ['completed_at' => now()]);
    }
}
