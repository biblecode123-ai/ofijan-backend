<?php

namespace App\Http\Controllers\Api\V1\Ads\Admin;

use App\Http\Resources\Ads\CreativeResource;
use App\Models\AdCampaign;
use App\Models\AdCampaignCreative;
use App\Services\Ads\AdAuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Creatives: upload, review (approve/reject), archive, replace.
 * Approved creatives are immutable; /replace makes a pending copy and the
 * old one keeps serving until the copy is approved (then it is archived).
 */
class CreativeController extends AdsAdminController
{
    private const WITH = ['campaign.advertiser', 'approver'];

    private function present(AdCampaignCreative $creative): array
    {
        return (new CreativeResource($creative->fresh(self::WITH)))->resolve();
    }

    /** GET /admin/ad-campaigns/{id}/creatives (plain list). */
    public function forCampaign(int $campaignId): JsonResponse
    {
        $campaign = AdCampaign::withTrashed()->findOrFail($campaignId);
        $creatives = $campaign->creatives()->with(self::WITH)->orderByDesc('id')->get();

        return $this->successResponse($creatives->map(fn ($c) => (new CreativeResource($c))->resolve())->values());
    }

    /** GET /admin/ad-creatives (review queue). */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'status' => ['nullable', Rule::in(AdCampaignCreative::STATUSES)],
            'campaign_id' => 'nullable|integer',
            'media_type' => ['nullable', Rule::in(AdCampaignCreative::MEDIA_TYPES)],
            'search' => 'nullable|string|max:191',
        ]);
        $query = AdCampaignCreative::query()->with(self::WITH);
        if ($request->filled('status')) {
            $query->where('creative_status', $request->query('status'));
        }
        if ($request->filled('campaign_id')) {
            $query->where('campaign_id', (int) $request->query('campaign_id'));
        }
        if ($request->filled('media_type')) {
            $query->where('media_type', $request->query('media_type'));
        }
        if ($search = trim((string) $request->query('search'))) {
            $query->where('title', 'like', '%'.addcslashes($search, '%_\\').'%');
        }
        $query->orderBy($request->query('status') === 'pending_review' ? 'submitted_at' : 'id', $request->query('status') === 'pending_review' ? 'asc' : 'desc')
            ->orderByDesc('id');

        return $this->paginatedResource($query->paginate($this->perPage($request)), CreativeResource::class);
    }

    public function show(int $id): JsonResponse
    {
        return $this->successResponse($this->present(AdCampaignCreative::findOrFail($id)));
    }

    /**
     * @param  bool  $mediaRequired  media file required for image/video
     */
    private function rules(bool $creating, bool $mediaRequired): array
    {
        $up = (array) config('ads.uploads');
        $req = $creating ? 'required' : 'sometimes|required';

        return [
            'title' => $req.'|string|max:191',
            'description' => 'nullable|string|max:5000',
            'media_type' => [$creating ? 'required' : 'sometimes', Rule::in(AdCampaignCreative::MEDIA_TYPES)],
            'media' => [$mediaRequired ? 'required_unless:media_type,text' : 'nullable', 'nullable', 'file'],
            'thumbnail' => 'nullable|file|mimetypes:'.implode(',', $up['image_mimes']).'|max:'.(int) $up['thumbnail_max_kb'],
            'click_url' => ['nullable', 'string', 'max:2048', self::httpsRule()],
            'call_to_action' => 'nullable|string|max:100',
            'alt_text' => 'nullable|string|max:191',
        ];
    }

    /** Media must match its media_type, checked on the real content type. */
    private function validateMedia(Request $request, string $mediaType): void
    {
        if (! $request->hasFile('media') || $mediaType === 'text') {
            return;
        }
        $up = (array) config('ads.uploads');
        $rule = $mediaType === 'video'
            ? 'mimetypes:'.implode(',', $up['video_mimes']).'|max:'.(int) $up['video_max_kb']
            : 'mimetypes:'.implode(',', $up['image_mimes']).'|max:'.(int) $up['image_max_kb'];
        $messages = $mediaType === 'video'
            ? ['media.mimetypes' => 'Videos must be MP4, WebM or MOV.', 'media.max' => 'Videos must be 50 MB or smaller.']
            : ['media.mimetypes' => 'Images must be JPG, PNG, WebP or GIF.', 'media.max' => 'Images must be 5 MB or smaller.'];
        $request->validate(['media' => $rule], $messages);
    }

    private function storeFiles(Request $request, AdCampaignCreative $creative): void
    {
        $folder = 'ads/campaigns/'.$creative->campaign_id;
        if ($request->hasFile('media') && $creative->media_type !== 'text') {
            $file = $request->file('media');
            $creative->media_path = $this->storeUpload($file, $folder, $this->publicDisk());
            $creative->media_mime = $file->getMimeType();
            $creative->media_size = $file->getSize();
        }
        if ($request->hasFile('thumbnail')) {
            $creative->thumbnail_path = $this->storeUpload($request->file('thumbnail'), $folder, $this->publicDisk());
        }
    }

    public function store(Request $request, int $campaignId): JsonResponse
    {
        $campaign = AdCampaign::findOrFail($campaignId);
        if (in_array($campaign->campaign_status, ['completed', 'cancelled'], true)) {
            return $this->validationErrorResponse(['campaign_id' => ["Creatives can't be added to a {$campaign->campaign_status} campaign."]]);
        }
        $data = $request->validate($this->rules(true, true));
        $this->validateMedia($request, $data['media_type']);

        $creative = DB::transaction(function () use ($request, $data, $campaign) {
            $creative = new AdCampaignCreative(collect($data)->except(['media', 'thumbnail'])->all());
            $creative->campaign_id = $campaign->id;
            $creative->creative_status = 'draft';
            $creative->created_by = $request->user()->id;
            $this->storeFiles($request, $creative);
            $creative->save();
            AdAuditLogger::log('created', 'creative', $creative->id, [
                'campaign_id' => $campaign->id, 'title' => $creative->title, 'media_type' => $creative->media_type,
            ]);

            return $creative;
        });

        return $this->createdResponse($this->present($creative), 'Creative uploaded');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $creative = AdCampaignCreative::findOrFail($id);
        if ($creative->creative_status === 'approved') {
            return $this->validationErrorResponse(
                ['creative_status' => ['Approved creatives can\'t be edited. Use replace instead.']],
                'Approved creatives can\'t be edited. Use replace instead.'
            );
        }
        if ($creative->creative_status === 'archived') {
            return $this->validationErrorResponse(['creative_status' => ['Archived creatives can\'t be edited.']], 'Archived creatives can\'t be edited.');
        }
        $data = $request->validate($this->rules(false, false));
        $mediaType = $data['media_type'] ?? $creative->media_type;
        $this->validateMedia($request, $mediaType);
        if ($mediaType !== 'text' && ! $request->hasFile('media') && ! $creative->media_path) {
            throw ValidationException::withMessages(['media' => ['Upload the image or video.']]);
        }

        $original = $creative->getAttributes();
        $creative->fill(collect($data)->except(['media', 'thumbnail'])->all());
        $this->storeFiles($request, $creative);
        if ($mediaType === 'text') {
            $creative->media_path = null;
            $creative->media_mime = null;
            $creative->media_size = null;
        }
        if ($creative->creative_status === 'rejected') {
            $creative->creative_status = 'draft';
        }
        $creative->save();
        AdAuditLogger::log('updated', 'creative', $creative->id, AdAuditLogger::diff($creative, $original));

        return $this->successResponse($this->present($creative), 'Creative updated');
    }

    private function transition(AdCampaignCreative $creative, array $from, string $to, string $action, array $extra = [], ?string $reason = null): JsonResponse
    {
        if (! in_array($creative->creative_status, $from, true)) {
            $msg = "A creative that is {$creative->creative_status} can't be {$action}.";

            return $this->validationErrorResponse(['creative_status' => [$msg]], $msg);
        }
        $before = $creative->creative_status;
        $creative->fill(array_merge(['creative_status' => $to], $extra))->save();
        AdAuditLogger::log($action, 'creative', $creative->id, ['creative_status' => ['from' => $before, 'to' => $to]], $reason);

        return $this->successResponse($this->present($creative), 'Creative '.str_replace('_', ' ', $to));
    }

    public function submit(int $id): JsonResponse
    {
        $creative = AdCampaignCreative::findOrFail($id);

        return $this->transition($creative, ['draft', 'rejected'], 'pending_review', 'submitted', ['submitted_at' => now()]);
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        $creative = AdCampaignCreative::findOrFail($id);
        $data = $request->validate(['notes' => 'nullable|string|max:2000']);
        if (! in_array($creative->creative_status, ['draft', 'pending_review'], true)) {
            $msg = "A creative that is {$creative->creative_status} can't be approved.";

            return $this->validationErrorResponse(['creative_status' => [$msg]], $msg);
        }
        if ($creative->media_type !== 'text' && ! $creative->media_path) {
            return $this->validationErrorResponse(['media' => ['This creative has no media.']], 'This creative has no media.');
        }

        return DB::transaction(function () use ($creative, $data, $request) {
            $response = $this->transition($creative, ['draft', 'pending_review'], 'approved', 'approved', [
                'approval_notes' => $data['notes'] ?? null,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ], $data['notes'] ?? null);

            // A replacement is live: retire the creative it replaces.
            if ($creative->replaces_creative_id) {
                $old = AdCampaignCreative::find($creative->replaces_creative_id);
                if ($old && $old->creative_status !== 'archived') {
                    $before = $old->creative_status;
                    $old->update(['creative_status' => 'archived']);
                    AdAuditLogger::log('archived', 'creative', $old->id, [
                        'creative_status' => ['from' => $before, 'to' => 'archived'],
                        'replaced_by' => $creative->id,
                    ], 'Replaced by creative #'.$creative->id);
                }
            }

            return $response;
        });
    }

    public function reject(Request $request, int $id): JsonResponse
    {
        $creative = AdCampaignCreative::findOrFail($id);
        $data = $request->validate(['notes' => 'required|string|min:3|max:2000']);

        return $this->transition($creative, ['draft', 'pending_review'], 'rejected', 'rejected', ['approval_notes' => $data['notes']], $data['notes']);
    }

    public function archive(Request $request, int $id): JsonResponse
    {
        $creative = AdCampaignCreative::findOrFail($id);

        return $this->transition($creative, ['draft', 'pending_review', 'approved', 'rejected'], 'archived', 'archived', [], $request->input('reason'));
    }

    public function replace(Request $request, int $id): JsonResponse
    {
        $old = AdCampaignCreative::findOrFail($id);
        if ($old->creative_status !== 'approved') {
            return $this->validationErrorResponse(
                ['creative_status' => ['Only approved creatives are replaced; edit this one instead.']],
                'Only approved creatives are replaced; edit this one instead.'
            );
        }
        $data = $request->validate($this->rules(false, false));
        $mediaType = $data['media_type'] ?? $old->media_type;
        $this->validateMedia($request, $mediaType);
        if ($mediaType !== $old->media_type && $mediaType !== 'text' && ! $request->hasFile('media')) {
            throw ValidationException::withMessages(['media' => ['Upload the new '.$mediaType.'.']]);
        }

        $copy = DB::transaction(function () use ($request, $data, $old, $mediaType) {
            $copy = $old->replicate(['approved_by', 'approved_at', 'approval_notes', 'submitted_at', 'legacy_ad_id']);
            $copy->fill(collect($data)->except(['media', 'thumbnail'])->all());
            $copy->media_type = $mediaType;
            $copy->creative_status = 'pending_review';
            $copy->submitted_at = now();
            $copy->replaces_creative_id = $old->id;
            $copy->created_by = $request->user()->id;
            $this->storeFiles($request, $copy);
            if ($mediaType === 'text') {
                $copy->media_path = null;
                $copy->media_mime = null;
                $copy->media_size = null;
            }
            $copy->save();
            AdAuditLogger::log('replacement_created', 'creative', $copy->id, ['replaces_creative_id' => $old->id]);

            return $copy;
        });

        return $this->createdResponse($this->present($copy), 'Replacement sent for review');
    }
}
