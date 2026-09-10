<?php

namespace App\Http\Controllers\Api\V1\Media;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Resources\StudentShortNoteResource;
use App\Models\StudyMaterial;
use App\Services\EntitlementService;
use App\Services\ShortNoteProtectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;

/**
 * Student-facing Protected Short Note endpoints.
 *
 * - /short-notes        → lean list (no content) for navigation/discovery
 * - /short-notes/{id}   → protected detail: auth + entitlement + rate limit
 *                          + access logging + sanitized content only
 */
class StudentShortNoteController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $query = StudyMaterial::query()
            ->where('type', 'short_note')
            ->where('is_active', true);

        if (Schema::hasColumn('study_materials', 'status')) {
            $query->where(fn ($q) => $q->where('status', 'published')->orWhereNull('status'));
        }

        // Audience-driven visibility in lists (specific = assigned students).
        EntitlementService::applyAudienceFilter($query, $request->user());

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->integer('course_id'));
        }
        if ($request->filled('chapter_id')) {
            $query->where('chapter_id', $request->integer('chapter_id'));
        }
        if ($request->filled('topic_id')) {
            $query->where('topic_id', $request->integer('topic_id'));
        }
        if ($request->filled('sub_topic_id')) {
            $query->where('sub_topic_id', $request->integer('sub_topic_id'));
        }
        if ($request->filled('department_id')) {
            $query->whereHas('course.departments', fn ($q) => $q->where('departments.id', $request->integer('department_id')));
        }
        if ($request->filled('search')) {
            $s = $request->string('search')->trim();
            $query->where(fn ($q) => $q->where('title', 'like', "%{$s}%")->orWhere('description', 'like', "%{$s}%"));
        }

        $perPage = min(max((int) $request->query('per_page', 20), 1), 50);
        $materials = $query->with(['course:id,code,name', 'chapter:id,course_id,name', 'topic:id,chapter_id,topic_name'])
            // NOTE: `topics` has no `name` column — Topic::name is a model
            // accessor over topic_name, so it must not appear in selects.
            ->orderByDesc('is_recommended')
            ->orderByDesc('rating')
            ->orderByDesc('created_at')
            ->paginate($perPage);

        $items = collect($materials->items())
            ->map(fn ($m) => StudentShortNoteResource::listShape($m))
            ->values()
            ->all();

        $paginator = new LengthAwarePaginator(
            $items,
            $materials->total(),
            $materials->perPage(),
            $materials->currentPage(),
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return $this->paginatedResponse($paginator);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        $material = StudyMaterial::with(['course:id,code,name', 'chapter:id,course_id,name', 'topic:id,chapter_id,topic_name'])
            ->find($id);

        if (!$material) {
            return $this->notFoundResponse('Short note not found.');
        }

        if ($deny = ShortNoteProtectionService::authorize($user, $material)) {
            ShortNoteProtectionService::logAccess($user, $material, 'access_denied', $request->ip(), (string) $request->userAgent());
            return $this->errorResponse($deny[1], $deny[0]);
        }

        $flags = ShortNoteProtectionService::flags();

        // Persist the view count FIRST: `protected_content` / `protection_flags`
        // are transient, authorization-gated attributes and must be attached
        // only AFTER save(), otherwise Eloquent includes them in the UPDATE
        // and fails on environments without those columns.
        $material->view_count = $material->view_count + 1;
        $material->save();

        // Content is attached post-authorization so it can never leak through
        // an unauthenticated or unauthorized path.
        $material->protected_content = ShortNoteProtectionService::sanitize(
            $material->content ?: $material->cleaned_content ?: null
        );

        // Per-user session marker for the client-side watermark (minimum
        // necessary personal info: display name only, no email/ID).
        $material->protection_flags = $flags + [
            'viewer_label' => $user->name,
        ];

        ShortNoteProtectionService::logAccess($user, $material, 'view', $request->ip(), (string) $request->userAgent());

        if (ShortNoteProtectionService::looksLikeExtraction($user)) {
            \Log::warning('short_note_extraction_pattern', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
                'note_id' => $material->id,
            ]);
        }

        return $this->resourceResponse(new StudentShortNoteResource($material));
    }
}
