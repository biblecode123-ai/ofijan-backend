<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Requests\Api\V1\StoreUniversityRequest;
use App\Http\Requests\Api\V1\UpdateUniversityRequest;
use App\Http\Resources\V1\UniversityResource;
use App\Models\University;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class UniversityController extends BaseController
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 50), 1), 200);
        $query = University::query();

        // Public listing only shows published universities. The CMS admin may
        // request drafts too via ?include_unpublished=1 (admin-only escape hatch).
        $includeUnpublished = $request->boolean('include_unpublished')
            && $this->isAdminRequest($request);

        if (!$includeUnpublished) {
            $query->where(function ($q) {
                $q->where('is_published', true)->orWhereNull('is_published');
            });
        }

        if ($request->has('type')) {
            $type = $request->query('type');
            if (in_array(strtolower($type), ['public', 'private'])) {
                $query->where('institution_type', ucfirst(strtolower($type)));
            }
        }

        if ($request->has('institution_type')) {
            $type = $request->query('institution_type');
            if (in_array(strtolower($type), ['public', 'private'])) {
                $query->where('institution_type', ucfirst(strtolower($type)));
            }
        }

        if ($request->has('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_am', 'like', "%{$search}%");
                if (Schema::hasColumn('universities', 'slug')) {
                    $q->orWhere('slug', 'like', "%{$search}%");
                }
            });
        }

        $sortBy = $request->query('sort_by', 'name_en');
        $sortDir = $request->query('sort_dir', 'asc');
        $allowedSorts = ['name_en', 'name_am', 'distance_from_aa_km', 'generation', 'created_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('name_en', 'asc');
        }

        try {
            if (Schema::hasTable('university_reviews') && \Schema::hasColumn('university_reviews', 'rating')) {
                $query->withCount('reviews')->withAvg('reviews', 'rating');
            }
        } catch (\Throwable $e) {
            // Silently skip if reviews table/column has schema issues
        }

        try {
            if (Schema::hasTable('campuses')) {
                $query->withCount('campuses');
            }
        } catch (\Throwable $e) {
            // Silently skip if campuses table has issues
        }

        try {
            // Guard on the actual dependency: users.university_id drives the
            // count. (Checking universities.is_published here is wrong — it's
            // true in production, so withCount('users') still ran and crashed
            // at paginate() time when the FK column was missing.)
            if (Schema::hasTable('users') && Schema::hasColumn('users', 'university_id')) {
                $query->withCount('users');
            }
        } catch (\Throwable $e) {
            // Silently skip if users table has issues
        }

        $universities = $query->paginate($perPage);

        // Serialize items through UniversityResource while keeping the paginator
        // object (BaseController::paginatedResponse() requires a
        // LengthAwarePaginator). Passing UniversityResource::collection() here
        // was a TypeError (500); passing the raw paginator would silently drop
        // the resource's computed fields (name, student_life, statistics...).
        $universities->setCollection(
            UniversityResource::collection($universities->getCollection())->collection
        );

        return $this->paginatedResponse($universities);
    }

    public function show(Request $request, string $id)
    {
        try {
            $university = $this->findUniversity($id);

            if (!$university) {
                // Log if it exists but is soft-deleted
                $softDeleted = University::withTrashed()->where('id', $id)->orWhere('slug', $id)->exists();
                \Log::warning("University show failed: id={$id} not found. SoftDeleted: " . ($softDeleted ? 'true' : 'false'));
                return $this->errorResponse('University not found', 404);
            }

            // Unpublished universities must not leak through the public API —
            // only admins can view them (matches the index() escape hatch).
            if (!$this->isAdminRequest($request) && $university->is_published === false) {
                return $this->errorResponse('University not found', 404);
            }

            return $this->successResponse(
                new UniversityResource($university)
            );
        } catch (\Throwable $e) {
            \Log::error("University show failed for id={$id}: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->errorResponse('University not found', 404);
        }
    }

    public function store(StoreUniversityRequest $request)
    {
        $university = University::create($request->validated());

        return $this->createdResponse(
            new UniversityResource($university)
        );
    }

    public function update(UpdateUniversityRequest $request, string $id)
    {
        $university = $this->findUniversity($id);

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $university->update($request->validated());

        return $this->successResponse(
            new UniversityResource($university)
        );
    }

    public function destroy(string $id)
    {
        $university = $this->findUniversity($id);

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $university->delete();

        return $this->successResponse(null, 'University deleted successfully');
    }

    public function restore(string $id)
    {
        $query = University::withTrashed();

        if (Schema::hasColumn('universities', 'slug')) {
            $query->where('slug', $id)->orWhere('id', $id);
        } else {
            $query->where('id', $id);
        }

        $university = $query->first();

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $university->restore();

        return $this->successResponse(
            new UniversityResource($university),
            'University restored successfully'
        );
    }

    /**
     * Upload the university logo / cover image through the CMS.
     * Accepts multipart `logo` or `cover_image` file fields.
     */
    public function uploadImage(Request $request, string $id)
    {
        $university = $this->findUniversity($id);

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $request->validate([
            'type' => 'required|in:logo,cover_image',
            'image' => 'required|image|mimes:jpeg,png,webp|max:2048',
        ]);

        // Read from validated input (query OR body), not just the query string.
        $field = $request->input('type', 'logo') === 'cover_image' ? 'cover_image' : 'logo';
        $type = $field;

        try {
            $path = app(\App\Services\ImageService::class)->upload(
                $request->file('image'),
                'universities/' . $university->id . '/' . $type,
                $university->id
            );

            $university->update([$type => $path]);

            return $this->successResponse([
                'university_id' => $university->id,
                $type => $path,
            ], 'Image uploaded successfully');
        } catch (\Throwable $e) {
            \Log::error("University image upload failed for id={$id}: " . $e->getMessage());
            return $this->serverErrorResponse('Failed to upload image');
        }
    }

    /**
     * Universities of the same institution type, excluding the current one.
     */
    public function related(Request $request, string $id)
    {
        $university = University::query()
            ->where(fn ($q) => $q->where('is_published', true)->orWhereNull('is_published'))
            ->where(function ($q) use ($id) {
                $q->where('id', $id)->orWhere('slug', $id);
            })
            ->first();

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $related = University::query()
            ->where('id', '!=', $university->id)
            ->where(fn ($q) => $q->where('is_published', true)->orWhereNull('is_published'))
            ->when($university->institution_type, fn ($q, $type) => $q->where('institution_type', $type));

        try {
            if (Schema::hasTable('university_reviews') && \Schema::hasColumn('university_reviews', 'rating')) {
                $related->withCount('reviews')->withAvg('reviews', 'rating');
            }
        } catch (\Throwable $e) {
            // Skip review aggregation on schema issues.
        }

        $related = $related->limit(6)->get();

        return $this->successResponse(UniversityResource::collection($related));
    }

    /**
     * Structured statistics for a university — only reliable aggregates.
     */
    public function statistics(Request $request, string $id)
    {
        $query = University::query();

        // Guard each aggregate on its actual dependency so a missing FK column
        // (e.g. users.university_id) can never crash the query at execution time.
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'university_id')) {
            $query->withCount('users');
        }
        if (Schema::hasTable('campuses') && Schema::hasColumn('campuses', 'university_id')) {
            $query->withCount('campuses');
        }

        // Public statistics only for published universities (admin bypass).
        if (!$this->isAdminRequest($request)) {
            $query->where(fn ($q) => $q->where('is_published', true)->orWhereNull('is_published'));
        }

        try {
            if (Schema::hasTable('university_reviews') && \Schema::hasColumn('university_reviews', 'rating')) {
                $query->withCount('reviews')->withAvg('reviews', 'rating');
            }
        } catch (\Throwable $e) {
            // Skip review aggregation on schema issues.
        }

        if (is_numeric($id)) {
            $query->where('id', $id);
        } elseif (Schema::hasColumn('universities', 'slug')) {
            $query->where('slug', $id);
        } else {
            $query->where('id', $id);
        }

        $university = $query->first();

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $reviewsCount = $university->reviews_count ?? 0;

        return $this->successResponse([
            'university_id' => $university->id,
            'students_on_ofijan' => $university->users_count,
            'campuses_count' => $university->campuses_count,
            'reviews_count' => $reviewsCount,
            'average_rating' => $reviewsCount > 0 ? round((float) $university->reviews_avg_rating, 1) : null,
            'established_year' => $university->established_year,
            'generation' => $university->generation,
            'distance_from_addis' => $university->distance_from_aa_km,
            'institution_type' => $university->institution_type,
        ]);
    }

    /**
     * Resolve whether the request is an admin, regardless of auth guard.
     * On public routes $request->user() may be null even with a Bearer token,
     * so fall back to the Sanctum guard explicitly.
     */
    private function isAdminRequest(Request $request): bool
    {
        $user = auth('sanctum')->user() ?? $request->user();
        return (bool) ($user?->hasRole('admin') ?? false);
    }

    private function findUniversity(string $identifier)
    {
        $query = University::query()->with(['campuses', 'travelRoute.university', 'socialMediaHandles', 'gallery']);

        try {
            if (Schema::hasTable('university_reviews') && \Schema::hasColumn('university_reviews', 'rating')) {
                $query->withCount('reviews')->withAvg('reviews', 'rating');
            }
        } catch (\Throwable $e) {
            // Skip reviews aggregation on schema issues
        }

        try {
            if (Schema::hasTable('campuses')) {
                $query->withCount('campuses');
            }
        } catch (\Throwable $e) {
            // Skip campuses count on schema issues
        }

        try {
            // Guard on users.university_id (not universities.is_published) so
            // withCount('users') can never crash the detail query at execution
            // time when the FK column is absent.
            if (Schema::hasTable('users') && Schema::hasColumn('users', 'university_id')) {
                $query->withCount('users');
            }
        } catch (\Throwable $e) {
            // Skip users count on schema issues
        }

        if (is_numeric($identifier)) {
            $query->where('id', $identifier);
        } elseif (Schema::hasColumn('universities', 'slug')) {
            $query->where('slug', $identifier);
        } else {
            $query->where('id', $identifier);
        }

        $university = $query->first();

        // The catalog can still link to a university that was soft-deleted —
        // fall back to the trashed row so the detail page doesn't 404 for a
        // university that still exists in the system.
        if (!$university) {
            $trashed = University::withTrashed();
            if (is_numeric($identifier)) {
                $trashed->where('id', $identifier);
            } elseif (Schema::hasColumn('universities', 'slug')) {
                $trashed->where('slug', $identifier);
            } else {
                $trashed->where('id', $identifier);
            }
            $university = $trashed->first();
        }

        return $university;
    }
}
