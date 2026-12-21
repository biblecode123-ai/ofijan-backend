<?php

namespace App\Http\Controllers\Api\V1\Ads\Admin;

use App\Http\Resources\Ads\AdvertiserResource;
use App\Http\Resources\Ads\AgreementResource;
use App\Http\Resources\Ads\CampaignResource;
use App\Models\Advertiser;
use App\Services\Ads\AdAnalyticsService;
use App\Services\Ads\AdAuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdvertiserController extends AdsAdminController
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'search' => 'nullable|string|max:191',
            'status' => ['nullable', Rule::in(Advertiser::STATUSES)],
        ]);

        $query = Advertiser::query()->withCount(['agreements', 'campaigns']);
        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $q->where('company_name', 'like', $like)
                    ->orWhere('contact_person', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('industry', 'like', $like);
            });
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        $query->orderBy('company_name')->orderBy('id');

        return $this->paginatedResource($query->paginate($this->perPage($request)), AdvertiserResource::class);
    }

    private function rules(bool $creating): array
    {
        $req = $creating ? 'required' : 'sometimes|required';

        return [
            'company_name' => $req.'|string|max:191',
            'contact_person' => 'nullable|string|max:191',
            'email' => 'nullable|email|max:191',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:2000',
            'website_url' => 'nullable|url|max:500',
            'industry' => 'nullable|string|max:100',
            'status' => ['nullable', Rule::in(Advertiser::STATUSES)],
            'internal_notes' => 'nullable|string|max:10000',
            'logo' => 'nullable|file|mimetypes:'.implode(',', (array) config('ads.uploads.image_mimes')).'|max:'.(int) config('ads.uploads.logo_max_kb', 2048),
        ];
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules(true));
        unset($data['logo']);
        $data['status'] = $data['status'] ?? 'active';
        $data['created_by'] = $request->user()->id;

        $advertiser = DB::transaction(function () use ($data, $request) {
            $advertiser = Advertiser::create($data);
            if ($request->hasFile('logo')) {
                $advertiser->logo_path = $this->storeUpload($request->file('logo'), 'ads/advertisers/'.$advertiser->id, $this->publicDisk());
                $advertiser->save();
            }
            AdAuditLogger::log('created', 'advertiser', $advertiser->id, ['company_name' => $advertiser->company_name]);

            return $advertiser;
        });

        return $this->createdResponse((new AdvertiserResource($advertiser->loadCount(['agreements', 'campaigns'])))->resolve(), 'Advertiser created');
    }

    public function show(int $id): JsonResponse
    {
        $advertiser = Advertiser::withTrashed()->withCount(['agreements', 'campaigns'])->findOrFail($id);
        $data = (new AdvertiserResource($advertiser))->resolve();
        $data['agreements'] = $advertiser->agreements()->with(['advertiser', 'approver'])->withCount('campaigns')
            ->orderByDesc('id')->get()->map(fn ($a) => (new AgreementResource($a))->resolve())->values();
        $data['campaigns'] = $advertiser->campaigns()
            ->with(['advertiser', 'agreement', 'campaignPlacements.placement', 'targeting', 'approver', 'overrider', 'creator'])
            ->withCount(['creatives', 'creatives as approved_creatives_count' => fn ($q) => $q->where('creative_status', 'approved')])
            ->orderByDesc('id')->get()->map(fn ($c) => (new CampaignResource($c))->resolve())->values();
        $perf = DB::table('ad_campaign_daily_statistics as s')
            ->join('ad_campaigns as c', 'c.id', '=', 's.campaign_id')
            ->where('c.advertiser_id', $advertiser->id)
            ->selectRaw('COALESCE(SUM(s.impressions),0) as impressions, COALESCE(SUM(s.clicks),0) as clicks')
            ->first();
        $data['performance'] = [
            'impressions' => (int) $perf->impressions,
            'clicks' => (int) $perf->clicks,
            'ctr' => AdAnalyticsService::ctr($perf->clicks, $perf->impressions),
        ];

        return $this->successResponse($data);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $advertiser = Advertiser::findOrFail($id);
        $data = $request->validate($this->rules(false));
        unset($data['logo']);
        $original = $advertiser->getAttributes();

        $advertiser->fill($data);
        if ($request->hasFile('logo')) {
            $advertiser->logo_path = $this->storeUpload($request->file('logo'), 'ads/advertisers/'.$advertiser->id, $this->publicDisk());
        }
        $advertiser->save();
        AdAuditLogger::log('updated', 'advertiser', $advertiser->id, AdAuditLogger::diff($advertiser, $original));

        return $this->successResponse((new AdvertiserResource($advertiser->loadCount(['agreements', 'campaigns'])))->resolve(), 'Advertiser updated');
    }

    public function archive(Request $request, int $id): JsonResponse
    {
        $advertiser = Advertiser::findOrFail($id);
        $from = $advertiser->status;
        $advertiser->update(['status' => 'archived']);
        AdAuditLogger::log('archived', 'advertiser', $advertiser->id, ['status' => ['from' => $from, 'to' => 'archived']], $request->input('reason'));

        return $this->successResponse((new AdvertiserResource($advertiser->loadCount(['agreements', 'campaigns'])))->resolve(), 'Advertiser archived');
    }

    public function restore(Request $request, int $id): JsonResponse
    {
        $advertiser = Advertiser::withTrashed()->findOrFail($id);
        $from = $advertiser->status;
        if ($advertiser->trashed()) {
            $advertiser->restore();
        }
        $advertiser->update(['status' => 'active']);
        AdAuditLogger::log('restored', 'advertiser', $advertiser->id, ['status' => ['from' => $from, 'to' => 'active']], $request->input('reason'));

        return $this->successResponse((new AdvertiserResource($advertiser->loadCount(['agreements', 'campaigns'])))->resolve(), 'Advertiser restored');
    }

    public function destroy(int $id): JsonResponse
    {
        $advertiser = Advertiser::findOrFail($id);
        $hasTitleSponsorships = \Illuminate\Support\Facades\Schema::hasTable('ad_title_sponsorships')
            && \App\Models\AdTitleSponsorship::withTrashed()->where('advertiser_id', $advertiser->id)->exists();
        if ($advertiser->agreements()->withTrashed()->exists() || $advertiser->campaigns()->withTrashed()->exists() || $hasTitleSponsorships) {
            return $this->validationErrorResponse(
                ['advertiser' => ['This advertiser has agreements, campaigns or a title sponsorship. Archive it instead.']],
                'This advertiser has agreements, campaigns or a title sponsorship. Archive it instead.'
            );
        }
        $advertiser->delete();
        AdAuditLogger::log('deleted', 'advertiser', $advertiser->id, ['company_name' => $advertiser->company_name]);

        return $this->noContentResponse('Advertiser deleted');
    }
}
