<?php

namespace App\Http\Controllers\Api\V1\Ad;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Resources\AdResource;
use App\Models\Ad;
use App\Models\AdMedia;
use App\Services\Ads\AdAuditLogger;
use App\Services\Ads\AdCache;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Legacy ads admin CRUD (/ads). Kept for the existing CMS page; new work
 * goes through campaigns. Public delivery and tracking moved to
 * Ads\AdDeliveryController (legacy ads are served there by an adapter).
 */
class AdController extends BaseController
{
    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    private const PLACEMENTS = 'header,sidebar,footer,content';
    private const TYPES = 'banner,popup,video,text';

    /** Multipart booleans: 1/0 and also "true"/"false". */
    private function normaliseBooleans(Request $request): void
    {
        $merge = [];
        foreach (['is_active', 'is_slideshow'] as $field) {
            $value = $request->input($field);
            if (is_string($value)) {
                $lower = strtolower(trim($value));
                if (in_array($lower, ['true', 'on', 'yes'], true)) {
                    $merge[$field] = true;
                } elseif (in_array($lower, ['false', 'off', 'no'], true)) {
                    $merge[$field] = false;
                }
            }
        }
        if ($merge) {
            $request->merge($merge);
        }
    }

    private function mediaRules(): array
    {
        $mimes = array_merge((array) config('ads.uploads.image_mimes'), (array) config('ads.uploads.video_mimes'));

        return [
            'media' => 'nullable|array|max:20',
            'media.*' => 'file|mimetypes:'.implode(',', $mimes).'|max:'.(int) config('ads.uploads.video_max_kb', 51200),
        ];
    }

    /** Images keep the old 10 MB limit; videos may be up to 50 MB. */
    private function checkImageSizes(\Illuminate\Validation\Validator $validator, Request $request): void
    {
        $validator->after(function ($v) use ($request) {
            $files = $request->file('media');
            if (! is_array($files)) {
                return;
            }
            $maxImageKb = (int) config('ads.uploads.legacy_image_max_kb', 10240);
            foreach ($files as $i => $file) {
                if ($file instanceof UploadedFile && str_starts_with((string) $file->getMimeType(), 'image/')
                    && $file->getSize() > $maxImageKb * 1024) {
                    $v->errors()->add("media.$i", 'Images must be '.($maxImageKb / 1024).' MB or smaller.');
                }
            }
        });
    }

    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'per_page' => 'nullable|integer|min:1|max:200',
            'search' => 'nullable|string|max:191',
            'placement' => 'nullable|in:'.self::PLACEMENTS,
            'ad_type' => 'nullable|in:'.self::TYPES,
            'status' => 'nullable|in:active,inactive,expired',
        ]);
        $today = now()->toDateString();
        $query = Ad::query()->with(['createdBy', 'media']);
        if ($search = trim((string) $request->query('search'))) {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('description', 'like', $like));
        }
        if ($request->filled('placement')) {
            $query->where('placement', $request->query('placement'));
        }
        if ($request->filled('ad_type')) {
            $query->where('ad_type', $request->query('ad_type'));
        }
        switch ($request->query('status')) {
            case 'active':
                $query->where('is_active', true)->whereDate('expiration_date', '>=', $today);
                break;
            case 'inactive':
                $query->where('is_active', false);
                break;
            case 'expired':
                $query->whereDate('expiration_date', '<', $today);
                break;
        }
        $paginator = $query->orderByDesc('id')->paginate((int) $request->query('per_page', 10));
        $paginator->setCollection($paginator->getCollection()->map(fn ($ad) => (new AdResource($ad))->resolve()));

        return $this->paginatedResponse($paginator);
    }

    public function store(Request $request): JsonResponse
    {
        $this->normaliseBooleans($request);
        $validator = Validator::make($request->all(), array_merge([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'ad_type' => 'required|in:'.self::TYPES,
            'media_url' => 'nullable|string|max:191',
            'placement' => 'required|in:'.self::PLACEMENTS,
            'start_date' => 'required|date',
            'expiration_date' => 'required|date|after_or_equal:start_date',
            'created_by' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'slideshow_timer' => 'nullable|integer|min:1000|max:30000',
            'is_slideshow' => 'nullable|boolean',
        ], $this->mediaRules()));
        $this->checkImageSizes($validator, $request);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $data = collect($validator->validated())->except(['media'])->all();
        // The logged-in admin is the creator; a created_by sent by older clients is ignored.
        $data['created_by'] = $request->user()?->id ?? ($data['created_by'] ?? null);
        if (! $data['created_by']) {
            return $this->validationErrorResponse(['created_by' => ['The creator could not be determined.']]);
        }

        $ad = DB::transaction(function () use ($data, $request) {
            $ad = Ad::create($data);
            $this->addMedia($ad, $request->file('media'));
            AdAuditLogger::log('created', 'legacy_ad', $ad->id, ['title' => $ad->title, 'placement' => $ad->placement]);

            return $ad;
        });
        AdCache::bump();

        return $this->createdResponse(new AdResource($ad->load(['createdBy', 'media'])), 'Ad created successfully');
    }

    /** @param  UploadedFile[]|null  $files */
    private function addMedia(Ad $ad, $files): void
    {
        if (! is_array($files)) {
            return;
        }
        $next = (int) $ad->media()->max('sort_order');
        $next = $ad->media()->exists() ? $next + 1 : 0;
        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }
            $path = $this->imageService->uploadAdMedia($file, $ad->id);
            AdMedia::create([
                'ad_id' => $ad->id,
                'url' => $path,
                'media_type' => str_starts_with((string) $file->getMimeType(), 'video/') ? 'video' : 'image',
                'sort_order' => $next++,
            ]);
        }
    }

    public function show($id): JsonResponse
    {
        $ad = Ad::with(['createdBy', 'media'])->findOrFail($id);

        return $this->resourceResponse(new AdResource($ad));
    }

    /**
     * PUT /ads/{id}, or POST /ads/{id} (+ _method=PUT) as multipart with
     * media[] (new files), media_to_delete[] (media ids), is_slideshow and
     * slideshow_timer.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $ad = Ad::findOrFail($id);
        $this->normaliseBooleans($request);
        $validator = Validator::make($request->all(), array_merge([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'ad_type' => 'sometimes|required|in:'.self::TYPES,
            'media_url' => 'nullable|string|max:191',
            'placement' => 'sometimes|required|in:'.self::PLACEMENTS,
            'start_date' => 'sometimes|required|date',
            'expiration_date' => 'sometimes|required|date',
            'is_active' => 'sometimes|boolean',
            'slideshow_timer' => 'sometimes|nullable|integer|min:1000|max:30000',
            'is_slideshow' => 'sometimes|boolean',
            'media_to_delete' => 'nullable|array',
            'media_to_delete.*' => 'integer',
        ], $this->mediaRules()));
        $this->checkImageSizes($validator, $request);
        $validator->after(function ($v) use ($request, $ad) {
            $start = $request->input('start_date', optional($ad->start_date)->toDateString());
            $end = $request->input('expiration_date', optional($ad->expiration_date)->toDateString());
            if ($start && $end && strtotime((string) $end) < strtotime((string) $start)) {
                $v->errors()->add('expiration_date', 'The expiration date must be on or after the start date.');
            }
        });

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $data = collect($validator->validated())->except(['media', 'media_to_delete', 'created_by'])->all();
        if (array_key_exists('slideshow_timer', $data) && $data['slideshow_timer'] === null) {
            unset($data['slideshow_timer']);
        }
        $original = $ad->getAttributes();

        DB::transaction(function () use ($ad, $data, $request, $original) {
            $ad->update($data);
            $deleted = [];
            foreach ((array) $request->input('media_to_delete', []) as $mediaId) {
                $media = $ad->media()->whereKey((int) $mediaId)->first();
                if ($media) {
                    $this->deleteMediaRecord($media);
                    $deleted[] = (int) $mediaId;
                }
            }
            $this->addMedia($ad, $request->file('media'));
            $changes = AdAuditLogger::diff($ad, $original);
            if ($deleted) {
                $changes['media_deleted'] = $deleted;
            }
            if ($request->hasFile('media')) {
                $changes['media_added'] = count((array) $request->file('media'));
            }
            AdAuditLogger::log('updated', 'legacy_ad', $ad->id, $changes);
        });
        AdCache::bump();

        return $this->resourceResponse(new AdResource($ad->fresh(['createdBy', 'media'])), 'Ad updated successfully');
    }

    /** Soft-deletes the media row; the file is kept so the row can be restored. */
    private function deleteMediaRecord(AdMedia $media): void
    {
        $media->delete();
    }

    /** DELETE /ads/{id}/media/{mediaId} */
    public function destroyMedia($id, $mediaId): JsonResponse
    {
        $ad = Ad::findOrFail($id);
        $media = $ad->media()->whereKey((int) $mediaId)->firstOrFail();
        $this->deleteMediaRecord($media);
        AdAuditLogger::log('media_deleted', 'legacy_ad', $ad->id, ['media_id' => (int) $mediaId]);
        AdCache::bump();

        return $this->resourceResponse(new AdResource($ad->fresh(['createdBy', 'media'])), 'Media deleted');
    }

    public function destroy($id): JsonResponse
    {
        $ad = Ad::findOrFail($id);
        $ad->delete();
        AdAuditLogger::log('deleted', 'legacy_ad', $ad->id, ['title' => $ad->title]);
        AdCache::bump();

        return $this->noContentResponse('Ad deleted successfully');
    }

    public function toggleActive($id): JsonResponse
    {
        $ad = Ad::findOrFail($id);
        $ad->is_active = ! $ad->is_active;
        $ad->save();
        AdAuditLogger::log('toggled', 'legacy_ad', $ad->id, ['is_active' => ['from' => ! $ad->is_active, 'to' => $ad->is_active]]);
        AdCache::bump();

        return $this->resourceResponse(new AdResource($ad->load(['createdBy', 'media'])), 'Ad status toggled successfully');
    }

    public function statistics(): JsonResponse
    {
        $stats = AdCache::remember('legacy_statistics', function () {
            $today = now()->toDateString();

            return [
                'total_ads' => Ad::count(),
                'active_ads' => Ad::where('is_active', true)->whereDate('expiration_date', '>=', $today)->count(),
                'inactive_ads' => Ad::where('is_active', false)->count(),
                'expired_ads' => Ad::whereDate('expiration_date', '<', $today)->count(),
                'ads_by_type' => Ad::select('ad_type')->selectRaw('COUNT(*) as count')->groupBy('ad_type')->get()->toArray(),
                'ads_by_placement' => Ad::select('placement')->selectRaw('COUNT(*) as count')->groupBy('placement')->get()->toArray(),
                'total_impressions' => DB::table('ad_impressions')->count(),
            ];
        });

        return $this->successResponse($stats);
    }
}
