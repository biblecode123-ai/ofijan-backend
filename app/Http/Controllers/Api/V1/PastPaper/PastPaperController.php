<?php

namespace App\Http\Controllers\Api\V1\PastPaper;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\PastPaperImage;
use App\Models\PastPaperQuestion;
use App\Models\PastPaperSet;
use App\Models\User;
use App\Services\DepartmentPremiumService;
use App\Services\EntitlementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Past papers (exit-exam screenshots) for the website and the app.
 *
 * - Free questions (first `free_count` of a set): text + public image URL.
 *   These are what search engines and AI assistants index.
 * - Premium questions: only the number is public. Premium students of the
 *   set's department (and staff) get short-lived signed image URLs; the image
 *   bytes never sit on a public URL.
 */
class PastPaperController extends BaseController
{
    /** Signed image links stay valid this long (minutes). */
    private const SIGNED_TTL = 30;

    /** GET /past-papers/departments — every department that has past papers, with totals. */
    public function departments(): JsonResponse
    {
        $rows = Cache::remember('past-papers:departments', 600, function () {
            return PastPaperSet::published()
                ->join('departments', 'departments.id', '=', 'past_paper_sets.department_id')
                ->groupBy('past_paper_sets.department_id', 'departments.name')
                ->get([
                    'past_paper_sets.department_id',
                    DB::raw('COALESCE(MAX(past_paper_sets.department_label), departments.name) as department_name'),
                    DB::raw('COUNT(*) as sets'),
                    DB::raw('SUM(past_paper_sets.question_count) as questions'),
                    DB::raw('SUM(LEAST(10, past_paper_sets.free_count, past_paper_sets.question_count)) as free_questions'),
                    DB::raw('MIN(past_paper_sets.year_ec) as first_year_ec'),
                    DB::raw('MAX(past_paper_sets.year_ec) as last_year_ec'),
                ])
                ->map(function ($r) {
                    $questions = (int) $r->questions;
                    $free = (int) $r->free_questions;
                    return [
                        'department_id' => (int) $r->department_id,
                        'department_name' => trim($r->department_name),
                        'department_slug' => Str::slug($r->department_name),
                        'sets' => (int) $r->sets,
                        'questions' => $questions,
                        'free_questions' => $free,
                        'premium_questions' => max(0, $questions - $free),
                        'years_ec' => [(int) $r->first_year_ec, (int) $r->last_year_ec],
                    ];
                })->sortBy('department_name')->values()->all();
        });

        return $this->successResponse($rows);
    }

    /** GET /past-papers?department_id= — sets, newest first. */
    public function index(Request $request): JsonResponse
    {
        $query = PastPaperSet::published()->with('department:id,name')
            ->orderByDesc('year_ec')->orderBy('title');

        if ($request->filled('department_id')) {
            $query->where('department_id', (int) $request->input('department_id'));
        }

        $sets = $query->get()->map(fn (PastPaperSet $s) => $this->setSummary($s))->values();

        return $this->successResponse($sets);
    }

    /** GET /past-papers/{slug} — one set with its questions. */
    public function show(Request $request, string $slug): JsonResponse
    {
        $set = PastPaperSet::published()->with('department:id,name')->where('slug', $slug)->first();
        if (! $set) {
            return $this->notFoundResponse('Past paper not found.');
        }

        // Public route: resolve the Bearer token if one was sent.
        $user = $request->user() ?? auth('sanctum')->user();
        $unlocked = $this->canViewPremium($user, $set);

        // Never send Premium question numbers or empty locked placeholders to
        // free students. The Premium count remains in the set summary, but the
        // individual question sequence is returned only after entitlement passes.
        $freeLimit = min(10, (int) $set->free_count, (int) $set->question_count);
        $questions = $set->questions()->with('images')->get()
            ->filter(fn (PastPaperQuestion $q) => $q->number <= $freeLimit || $unlocked)
            ->map(function (PastPaperQuestion $q) use ($freeLimit) {
                $isFree = $q->number <= $freeLimit;
                return [
                    'number' => $q->number,
                    'is_free' => $isFree,
                    'locked' => false,
                    'text' => $isFree ? $q->question_text : null,
                    'options' => $isFree ? ($q->options ?? []) : null,
                    'images' => $q->images->map(fn (PastPaperImage $img) => [
                        'url' => $this->imageUrl($img, $isFree),
                        'width' => $img->width,
                        'height' => $img->height,
                    ])->values(),
                ];
            })->values();

        return $this->successResponse(array_merge($this->setSummary($set), [
            'access' => [
                'premium' => $unlocked,
                'reason' => $unlocked ? null : ($user ? 'PREMIUM_REQUIRED' : 'LOGIN_REQUIRED'),
                'signed_urls_expire_in' => $unlocked ? self::SIGNED_TTL * 60 : null,
            ],
            'questions' => $questions,
        ]));
    }

    /** GET /past-papers/image/{image} (signed) — streams a Premium image. */
    public function image(Request $request, PastPaperImage $image)
    {
        $disk = Storage::disk('local');
        if (! $disk->exists($image->path)) {
            abort(404);
        }

        return response()->file($disk->path($image->path), [
            'Content-Type' => $image->mime,
            'Cache-Control' => 'private, max-age=' . (self::SIGNED_TTL * 60),
            'X-Robots-Tag' => 'noindex, noimageindex',
        ]);
    }

    // ------------------------------------------------------------------

    private function canViewPremium(?User $user, PastPaperSet $set): bool
    {
        if (! $user) {
            return false;
        }
        if (EntitlementService::isStaff($user)) {
            return true;
        }
        return DepartmentPremiumService::hasAccess($user, (int) $set->department_id);
    }

    private function imageUrl(PastPaperImage $img, bool $free): string
    {
        if ($free) {
            // Free images are copied to the public disk: cacheable, crawlable, no PHP per request.
            // asset() uses the API's own address, like question images do. The disk URL
            // uses APP_URL, which may be the website, where these files do not exist.
            return asset('storage/' . $img->path);
        }
        return URL::temporarySignedRoute('past-papers.image', now()->addMinutes(self::SIGNED_TTL), ['image' => $img->id]);
    }

    private function setSummary(PastPaperSet $s): array
    {
        $free = min(10, $s->free_count, $s->question_count);
        return [
            'id' => $s->id,
            'slug' => $s->slug,
            'title' => $s->title,
            'department_id' => $s->department_id,
            'department_name' => $s->department_label ?: ($s->department ? trim($s->department->name) : null),
            'year_ec' => $s->year_ec,
            'year_gc' => $s->year_gc,
            'kind' => $s->kind,
            'variant' => $s->variant,
            'question_count' => $s->question_count,
            'free_count' => $free,
            'premium_count' => max(0, $s->question_count - $free),
            'updated_at' => optional($s->updated_at)->toIso8601String(),
        ];
    }
}
