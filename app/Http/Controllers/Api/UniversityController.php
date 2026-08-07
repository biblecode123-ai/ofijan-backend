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

        $universities = $query->paginate($perPage);

        return $this->paginatedResponse(
            UniversityResource::collection($universities)
        );
    }

    public function show(string $id)
    {
        try {
            $university = $this->findUniversity($id);

            if (!$university) {
                // Log if it exists but is soft-deleted
                $softDeleted = University::withTrashed()->where('id', $id)->orWhere('slug', $id)->exists();
                \Log::warning("University show failed: id={$id} not found. SoftDeleted: " . ($softDeleted ? 'true' : 'false'));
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

    private function findUniversity(string $identifier)
    {
        $query = University::query()->with(['campuses', 'travelRoute', 'socialMediaHandles']);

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
