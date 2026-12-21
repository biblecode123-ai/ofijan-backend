<?php

namespace App\Http\Controllers\Api\V1\Ads\Admin;

use App\Http\Resources\Ads\TitleSponsorshipResource;
use App\Models\AdAgreement;
use App\Models\Advertiser;
use App\Models\AdTitleSponsorship;
use App\Services\Ads\AdAnalyticsService;
use App\Services\Ads\AdAuditLogger;
use App\Services\Ads\TitleSponsorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Admin API for the exclusive title sponsor (Ads > Title sponsor in the CMS).
 * Same guard as the rest of the ads admin: auth:sanctum + role:admin.
 */
class TitleSponsorController extends AdsAdminController
{
    private const RELATIONS = ['advertiser', 'agreement', 'publisher', 'deactivator'];

    /** Fields whose change counts as an unpublished edit. */
    private const CONTENT_FIELDS = [
        'sponsor_name', 'description', 'partnership_statement', 'website_url', 'cta_text', 'cta_url',
        'logo_path', 'logo_width', 'logo_height', 'logo_dark_path', 'logo_dark_width', 'logo_dark_height',
        'logo_alt', 'start_date', 'end_date',
    ];

    private function find(int $id, bool $withTrashed = false): AdTitleSponsorship
    {
        $q = AdTitleSponsorship::query()->with(self::RELATIONS);
        if ($withTrashed) {
            $q->withTrashed();
        }

        return $q->findOrFail($id);
    }

    private function detail(AdTitleSponsorship $s, string $message = 'Success', int $code = 200): JsonResponse
    {
        $s->load(self::RELATIONS);
        $data = (new TitleSponsorshipResource($s))->detailed()->resolve();

        return $code === 201 ? $this->createdResponse($data, $message) : $this->successResponse($data, $message);
    }

    /** GET /admin/title-sponsors/pages: page registry, variants and today's date. */
    public function pages(): JsonResponse
    {
        $current = TitleSponsorService::current();

        return $this->successResponse([
            'pages' => TitleSponsorService::pages(),
            'variants' => TitleSponsorService::variants(),
            'timezone' => TitleSponsorService::timezone(),
            'today' => TitleSponsorService::today(),
            'allow_overlap' => (bool) config('ads.title_sponsor.allow_overlap', false),
            'logo' => [
                'max_kb' => (int) config('ads.title_sponsor.logo.max_kb', 2048),
                'min_width' => (int) config('ads.title_sponsor.logo.min_width', 120),
                'min_height' => (int) config('ads.title_sponsor.logo.min_height', 40),
                'max_width' => (int) config('ads.title_sponsor.logo.max_width', 4000),
                'max_height' => (int) config('ads.title_sponsor.logo.max_height', 4000),
                'mimes' => (array) config('ads.title_sponsor.logo.mimes', []),
            ],
            'current' => $current ? ['id' => $current->id, 'sponsor_name' => $current->sponsor_name] : null,
        ]);
    }

    /** GET /admin/title-sponsors?status=&search= */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'status' => ['nullable', Rule::in(AdTitleSponsorship::STATUSES)],
            'search' => 'nullable|string|max:191',
        ]);
        $today = TitleSponsorService::today();
        $q = AdTitleSponsorship::query()->with(self::RELATIONS);
        if ($search = trim((string) $request->query('search'))) {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $q->where('sponsor_name', 'like', $like);
        }
        switch ($request->query('status')) {
            case 'draft':
                $q->where('publication_status', 'draft');
                break;
            case 'inactive':
                $q->where('publication_status', 'inactive');
                break;
            case 'scheduled':
                $q->where('publication_status', 'published')->whereDate('published_start_date', '>', $today);
                break;
            case 'active':
                $q->where('publication_status', 'published')->whereDate('published_start_date', '<=', $today)
                    ->whereDate('published_end_date', '>=', $today);
                break;
            case 'expired':
                $q->where('publication_status', 'published')->whereDate('published_end_date', '<', $today);
                break;
        }
        $q->orderByDesc('start_date')->orderByDesc('id');

        return $this->paginatedResource($q->paginate($this->perPage($request)), TitleSponsorshipResource::class);
    }

    private function rules(bool $creating): array
    {
        $req = $creating ? 'required' : 'sometimes|required';
        $mimes = implode(',', (array) config('ads.title_sponsor.logo.mimes', ['image/jpeg', 'image/png', 'image/webp']));
        $maxKb = (int) config('ads.title_sponsor.logo.max_kb', 2048);

        return [
            'advertiser_id' => [$req, 'integer', Rule::exists('advertisers', 'id')->whereNull('deleted_at')],
            'agreement_id' => ['nullable', 'integer', Rule::exists('ad_agreements', 'id')->whereNull('deleted_at')],
            'sponsor_name' => 'nullable|string|max:191',
            'description' => 'nullable|string|max:500',
            'partnership_statement' => 'nullable|string|max:300',
            'website_url' => ['nullable', 'string', 'max:500', self::httpsRule()],
            'cta_text' => 'nullable|string|max:60',
            'cta_url' => ['nullable', 'string', 'max:500', self::httpsRule()],
            'logo_alt' => 'nullable|string|max:191',
            'start_date' => $req.'|date_format:Y-m-d',
            'end_date' => $req.'|date_format:Y-m-d',
            'internal_notes' => 'nullable|string|max:10000',
            'logo' => "nullable|file|mimetypes:{$mimes}|max:{$maxKb}",
            'logo_dark' => "nullable|file|mimetypes:{$mimes}|max:{$maxKb}",
            'remove_logo_dark' => 'nullable|boolean',
        ];
    }

    /** Width and height of an uploaded logo, checked against the limits. */
    private function logoSize(UploadedFile $file, string $field): array
    {
        $size = @getimagesize($file->getRealPath());
        if (! $size || empty($size[0]) || empty($size[1])) {
            throw ValidationException::withMessages([$field => ['The logo could not be read as an image.']]);
        }
        [$w, $h] = [(int) $size[0], (int) $size[1]];
        $c = (array) config('ads.title_sponsor.logo', []);
        if ($w < ($c['min_width'] ?? 120) || $h < ($c['min_height'] ?? 40)) {
            throw ValidationException::withMessages([$field => [sprintf(
                'The logo is %dx%d pixels. Use one at least %dx%d pixels so it stays sharp.',
                $w, $h, $c['min_width'] ?? 120, $c['min_height'] ?? 40
            )]]);
        }
        if ($w > ($c['max_width'] ?? 4000) || $h > ($c['max_height'] ?? 4000)) {
            throw ValidationException::withMessages([$field => [sprintf(
                'The logo is %dx%d pixels. Use one no larger than %dx%d pixels.',
                $w, $h, $c['max_width'] ?? 4000, $c['max_height'] ?? 4000
            )]]);
        }

        return [$w, $h];
    }

    private function checkDates(array $data, ?AdTitleSponsorship $s): void
    {
        $start = $data['start_date'] ?? ($s ? $s->start_date?->format('Y-m-d') : null);
        $end = $data['end_date'] ?? ($s ? $s->end_date?->format('Y-m-d') : null);
        if ($start && $end && $end < $start) {
            throw ValidationException::withMessages(['end_date' => ['The end date must be on or after the start date.']]);
        }
    }

    private function checkAgreement(array $data, ?AdTitleSponsorship $s): void
    {
        $agreementId = array_key_exists('agreement_id', $data) ? $data['agreement_id'] : ($s->agreement_id ?? null);
        $advertiserId = $data['advertiser_id'] ?? ($s->advertiser_id ?? null);
        if ($agreementId && $advertiserId) {
            $agreement = AdAgreement::find($agreementId);
            if ($agreement && (int) $agreement->advertiser_id !== (int) $advertiserId) {
                throw ValidationException::withMessages(['agreement_id' => ['This agreement belongs to another advertiser.']]);
            }
        }
    }

    /** Apply uploads to the model (stored on the public disk, like advertiser logos). */
    private function applyUploads(Request $request, AdTitleSponsorship $s): void
    {
        $folder = 'ads/title-sponsors/'.$s->id;
        if ($request->hasFile('logo')) {
            [$w, $h] = $this->logoSize($request->file('logo'), 'logo');
            $s->logo_path = $this->storeUpload($request->file('logo'), $folder, $this->publicDisk());
            $s->logo_width = $w;
            $s->logo_height = $h;
        }
        if ($request->hasFile('logo_dark')) {
            [$w, $h] = $this->logoSize($request->file('logo_dark'), 'logo_dark');
            $s->logo_dark_path = $this->storeUpload($request->file('logo_dark'), $folder, $this->publicDisk());
            $s->logo_dark_width = $w;
            $s->logo_dark_height = $h;
        } elseif ($request->boolean('remove_logo_dark')) {
            $s->logo_dark_path = null;
            $s->logo_dark_width = null;
            $s->logo_dark_height = null;
        }
    }

    /** POST /admin/title-sponsors (multipart) */
    public function store(Request $request): JsonResponse
    {
        $this->normaliseBooleans($request, ['remove_logo_dark']);
        $data = $request->validate($this->rules(true));
        $this->checkDates($data, null);
        $this->checkAgreement($data, null);
        if ($request->hasFile('logo')) {
            $this->logoSize($request->file('logo'), 'logo');
        }
        if ($request->hasFile('logo_dark')) {
            $this->logoSize($request->file('logo_dark'), 'logo_dark');
        }

        $advertiser = Advertiser::findOrFail($data['advertiser_id']);
        $fields = collect($data)->except(['logo', 'logo_dark', 'remove_logo_dark'])->all();
        $fields['sponsor_name'] = trim((string) ($fields['sponsor_name'] ?? '')) !== '' ? $fields['sponsor_name'] : $advertiser->company_name;
        $fields['website_url'] = $fields['website_url'] ?? (\App\Services\Ads\AdItemPresenter::safeHttpsUrl($advertiser->website_url));
        $fields['publication_status'] = 'draft';
        $fields['created_by'] = $request->user()->id;
        $fields['updated_by'] = $request->user()->id;

        $s = DB::transaction(function () use ($fields, $request, $advertiser) {
            $s = AdTitleSponsorship::create($fields);
            $this->applyUploads($request, $s);
            if (! $s->logo_path && $advertiser->logo_path) {
                // Start from the advertiser's logo; a dedicated upload can replace it.
                $s->logo_path = $advertiser->logo_path;
                $path = \Illuminate\Support\Facades\Storage::disk($this->publicDisk())->path($advertiser->logo_path);
                $size = is_file($path) ? @getimagesize($path) : false;
                if ($size) {
                    [$s->logo_width, $s->logo_height] = [(int) $size[0], (int) $size[1]];
                }
            }
            $s->save();
            TitleSponsorService::ensurePlacements($s);
            AdAuditLogger::log('created', 'title_sponsorship', $s->id, [
                'sponsor_name' => $s->sponsor_name,
                'start_date' => $s->start_date?->format('Y-m-d'),
                'end_date' => $s->end_date?->format('Y-m-d'),
            ]);

            return $s;
        });

        return $this->detail($s->fresh(), 'Title sponsorship created', 201);
    }

    /** GET /admin/title-sponsors/{id} */
    public function show(int $id): JsonResponse
    {
        return $this->detail($this->find($id, true));
    }

    /** PUT /admin/title-sponsors/{id} (or POST + _method=PUT for files) */
    public function update(Request $request, int $id): JsonResponse
    {
        $s = $this->find($id);
        $this->normaliseBooleans($request, ['remove_logo_dark']);
        $data = $request->validate($this->rules(false));
        $this->checkDates($data, $s);
        $this->checkAgreement($data, $s);
        $original = $s->getAttributes();

        $fields = collect($data)->except(['logo', 'logo_dark', 'remove_logo_dark'])->all();
        if (array_key_exists('sponsor_name', $fields) && trim((string) $fields['sponsor_name']) === '') {
            throw ValidationException::withMessages(['sponsor_name' => ['Add the sponsor name.']]);
        }
        $s->fill($fields);
        $this->applyUploads($request, $s);
        $s->updated_by = $request->user()->id;
        if ($s->publication_status !== 'draft' && array_intersect(array_keys($s->getDirty()), self::CONTENT_FIELDS)) {
            $s->has_unpublished_changes = true;
        }
        $s->save();
        AdAuditLogger::log('updated', 'title_sponsorship', $s->id, AdAuditLogger::diff($s, $original));

        return $this->detail($s, $s->publication_status === 'published'
            ? 'Saved. Publish to show the changes on the website.' : 'Title sponsorship saved');
    }

    /** PUT /admin/title-sponsors/{id}/placements {placements:[{page_key,is_enabled,variant,display_message,show_cta}]} */
    public function placements(Request $request, int $id): JsonResponse
    {
        $s = $this->find($id);
        $request->validate([
            'placements' => 'required|array|min:1',
            'placements.*.page_key' => ['required', 'string', Rule::in(TitleSponsorService::pageKeys())],
            'placements.*.is_enabled' => 'required|boolean',
            'placements.*.variant' => ['required', 'string', Rule::in(TitleSponsorService::variants())],
            'placements.*.display_message' => 'nullable|string|max:300',
            'placements.*.show_cta' => 'required|boolean',
        ]);
        $rows = TitleSponsorService::ensurePlacements($s);
        $changes = [];
        foreach ($request->input('placements') as $input) {
            $row = $rows[$input['page_key']];
            $before = $row->only(['is_enabled', 'variant', 'display_message', 'show_cta']);
            $message = isset($input['display_message']) ? trim((string) $input['display_message']) : '';
            $row->fill([
                'is_enabled' => (bool) $input['is_enabled'],
                'variant' => $input['variant'],
                'display_message' => $message !== '' ? $message : null,
                'show_cta' => (bool) $input['show_cta'],
            ]);
            if ($row->isDirty()) {
                $row->save();
                $changes[$input['page_key']] = ['from' => $before, 'to' => $row->only(array_keys($before))];
            }
        }
        if ($changes) {
            if ($s->publication_status !== 'draft') {
                $s->has_unpublished_changes = true;
            }
            $s->updated_by = $request->user()->id;
            $s->save();
            AdAuditLogger::log('placements_updated', 'title_sponsorship', $s->id, $changes);
        }

        return $this->detail($s, $s->publication_status === 'published' && $changes
            ? 'Page settings saved. Publish to show them on the website.' : 'Page settings saved');
    }

    /** GET /admin/title-sponsors/check-dates?start_date=&end_date=&except_id= */
    public function checkDatesEndpoint(Request $request): JsonResponse
    {
        $data = $request->validate([
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
            'except_id' => 'nullable|integer',
        ]);
        $conflicts = TitleSponsorService::conflicts($data['start_date'], $data['end_date'], $data['except_id'] ?? null);

        return $this->successResponse([
            'ok' => $conflicts->isEmpty(),
            'conflicts' => TitleSponsorService::conflictList($conflicts),
        ]);
    }

    /** POST /admin/title-sponsors/{id}/publish: copy the working copy live. */
    public function publish(Request $request, int $id): JsonResponse
    {
        $s = $this->find($id);

        $s = DB::transaction(function () use ($s, $request) {
            // Lock published rows so two admins can't publish overlapping dates at once.
            AdTitleSponsorship::query()->where('publication_status', 'published')->lockForUpdate()->get(['id']);
            $s = AdTitleSponsorship::query()->lockForUpdate()->findOrFail($s->id);
            $problems = TitleSponsorService::publishProblems($s);
            if ($problems) {
                throw ValidationException::withMessages($problems);
            }
            $from = TitleSponsorService::status($s);
            $snapshot = TitleSponsorService::snapshot($s);
            $s->fill([
                'publication_status' => 'published',
                'published_snapshot' => $snapshot,
                'published_start_date' => $snapshot['start_date'],
                'published_end_date' => $snapshot['end_date'],
                'published_at' => now(),
                'published_by' => $request->user()->id,
                'publish_count' => (int) $s->publish_count + 1,
                'has_unpublished_changes' => false,
                'deactivated_at' => null,
                'deactivated_by' => null,
                'deactivation_reason' => null,
            ]);
            $s->save();
            AdAuditLogger::log('published', 'title_sponsorship', $s->id, [
                'status' => ['from' => $from, 'to' => TitleSponsorService::status($s)],
                'start_date' => $snapshot['start_date'],
                'end_date' => $snapshot['end_date'],
                'pages' => array_keys(array_filter($snapshot['placements'], fn ($p) => $p['is_enabled'])),
            ]);

            return $s;
        });

        $status = TitleSponsorService::status($s);
        $message = $status === 'scheduled'
            ? 'Published. It will show on the website from '.$s->published_start_date->format('Y-m-d').'.'
            : 'Published. It shows on the website within a few minutes.';

        return $this->detail($s, $message);
    }

    /** POST /admin/title-sponsors/{id}/deactivate {reason?}: off the website now; history kept. */
    public function deactivate(Request $request, int $id): JsonResponse
    {
        $request->validate(['reason' => 'nullable|string|max:2000']);
        $s = $this->find($id);
        if ($s->publication_status === 'inactive') {
            return $this->detail($s, 'Already inactive');
        }
        $from = TitleSponsorService::status($s);
        $s->fill([
            'publication_status' => 'inactive',
            'deactivated_at' => now(),
            'deactivated_by' => $request->user()->id,
            'deactivation_reason' => $request->input('reason'),
        ])->save();
        AdAuditLogger::log('deactivated', 'title_sponsorship', $s->id, ['status' => ['from' => $from, 'to' => 'inactive']], $request->input('reason'));

        return $this->detail($s, 'Deactivated. It no longer shows on the website.');
    }

    /** POST /admin/title-sponsors/{id}/discard-changes: back to the published version. */
    public function discardChanges(int $id): JsonResponse
    {
        $s = $this->find($id);
        $snap = (array) $s->published_snapshot;
        if (! $snap) {
            throw ValidationException::withMessages(['published_snapshot' => ['This sponsorship has never been published.']]);
        }
        DB::transaction(function () use ($s, $snap) {
            $s->fill(collect($snap)->only(self::CONTENT_FIELDS)->all());
            $s->has_unpublished_changes = false;
            $s->save();
            foreach (TitleSponsorService::ensurePlacements($s) as $key => $row) {
                if (isset($snap['placements'][$key])) {
                    $row->fill($snap['placements'][$key])->save();
                }
            }
            AdAuditLogger::log('changes_discarded', 'title_sponsorship', $s->id);
        });

        return $this->detail($s->fresh(), 'Unpublished changes discarded');
    }

    /** DELETE /admin/title-sponsors/{id}: only drafts that were never published. */
    public function destroy(int $id): JsonResponse
    {
        $s = $this->find($id);
        if ($s->published_at || $s->publish_count > 0) {
            return $this->validationErrorResponse(
                ['title_sponsorship' => ['This sponsorship has been published. Deactivate it instead so its history is kept.']],
                'This sponsorship has been published. Deactivate it instead so its history is kept.'
            );
        }
        $s->delete();
        AdAuditLogger::log('deleted', 'title_sponsorship', $s->id, ['sponsor_name' => $s->sponsor_name]);

        return $this->noContentResponse('Draft deleted');
    }

    /** GET /admin/title-sponsors/{id}/analytics?from=&to= (dates in the sponsor time zone) */
    public function analytics(Request $request, int $id): JsonResponse
    {
        $request->validate(['from' => 'nullable|date', 'to' => 'nullable|date']);
        $s = $this->find($id, true);
        $today = TitleSponsorService::today();
        $start = $s->published_start_date?->format('Y-m-d');
        $end = $s->published_end_date?->format('Y-m-d');
        $defaultFrom = $request->query('from') ?: ($start ?: Carbon::parse($today)->subDays(29)->toDateString());
        $defaultTo = $request->query('to') ?: ($end && $end < $today ? $end : $today);
        [$from, $to] = AdAnalyticsService::range($defaultFrom, $defaultTo);
        $fromStr = $from->toDateString();
        $toStr = $to->toDateString();

        $base = DB::table('ad_title_sponsor_daily_statistics')
            ->where('title_sponsorship_id', $s->id)
            ->whereBetween('date', [$fromStr, $toStr]);

        $totals = (clone $base)->selectRaw('COALESCE(SUM(impressions),0) as impressions, COALESCE(SUM(unique_impressions),0) as unique_impressions, COALESCE(SUM(clicks),0) as clicks')->first();

        $names = collect(TitleSponsorService::pages())->pluck('page_name', 'page_key');
        $byPage = (clone $base)->groupBy('page_key')
            ->selectRaw('page_key, SUM(impressions) as impressions, SUM(clicks) as clicks')
            ->get()->keyBy('page_key');
        $pages = collect(TitleSponsorService::pageKeys())->map(function ($key) use ($byPage, $names) {
            $row = $byPage[$key] ?? null;
            $imp = (int) ($row->impressions ?? 0);
            $clk = (int) ($row->clicks ?? 0);

            return ['page_key' => $key, 'page_name' => $names[$key] ?? $key, 'impressions' => $imp, 'clicks' => $clk, 'ctr' => AdAnalyticsService::ctr($clk, $imp)];
        })->values();

        $dailyRows = (clone $base)->groupBy('date')
            ->selectRaw('date, SUM(impressions) as impressions, SUM(clicks) as clicks')
            ->get()->keyBy(fn ($r) => substr((string) $r->date, 0, 10));
        $daily = [];
        for ($d = $from->copy(); $d->lte($to); $d->addDay()) {
            $key = $d->toDateString();
            $daily[] = ['date' => $key, 'impressions' => (int) ($dailyRows[$key]->impressions ?? 0), 'clicks' => (int) ($dailyRows[$key]->clicks ?? 0)];
        }

        $tz = TitleSponsorService::timezone();
        $reach = 0;
        try {
            $reach = (int) DB::table('ad_events')
                ->where('title_sponsorship_id', $s->id)
                ->where('event_type', 'impression')
                ->whereBetween('occurred_at', [
                    Carbon::parse($fromStr, $tz)->startOfDay()->utc(),
                    Carbon::parse($toStr, $tz)->endOfDay()->utc(),
                ])
                ->distinct()->count('viewer_hash');
        } catch (\Throwable $e) {
            report($e);
        }

        return $this->successResponse([
            'sponsorship' => ['id' => $s->id, 'sponsor_name' => $s->sponsor_name, 'status' => TitleSponsorService::status($s),
                'start_date' => $start, 'end_date' => $end],
            'from' => $fromStr,
            'to' => $toStr,
            'timezone' => $tz,
            'totals' => [
                'impressions' => (int) $totals->impressions,
                'unique_impressions' => (int) $totals->unique_impressions,
                'clicks' => (int) $totals->clicks,
                'ctr' => AdAnalyticsService::ctr($totals->clicks, $totals->impressions),
                'unique_reach_estimated' => $reach,
            ],
            'by_page' => $pages,
            'daily' => $daily,
            'counting' => [
                'impression_dedupe_minutes' => (int) config('ads.title_sponsor.impression_dedupe_minutes', 30),
                'click_dedupe_seconds' => (int) config('ads.title_sponsor.click_dedupe_seconds', 60),
            ],
        ]);
    }
}
