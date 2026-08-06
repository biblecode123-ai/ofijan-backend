<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Requests\Api\V1\StoreUniversityRequest;
use App\Http\Requests\Api\V1\UpdateUniversityRequest;
use App\Http\Resources\V1\UniversityResource;
use App\Models\University;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UniversityController extends BaseController
{
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 50), 1), 200);
        $query = University::with(['campuses', 'travelRoute', 'socialMediaHandles']);

        if ($request->has('type')) {
            $type = $request->query('type');
            if (in_array($type, ['Public', 'Private'])) {
                $query->where('institution_type', $type);
            }
        }

        if ($request->has('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_am', 'like', "%{$search}%");
                if (\Illuminate\Support\Facades\Schema::hasColumn('universities', 'slug')) {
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

        $universities = $query->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->paginate($perPage);

        return $this->paginatedResponse(
            UniversityResource::collection($universities)
        );
    }

    public function show(string $identifier)
    {
        $university = $this->findUniversity($identifier);

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        return $this->successResponse(
            new UniversityResource($university)
        );
    }

    public function store(StoreUniversityRequest $request)
    {
        $university = University::create($request->validated());

        return $this->createdResponse(
            new UniversityResource($university->load(['campuses', 'travelRoute', 'socialMediaHandles']))
        );
    }

    public function update(UpdateUniversityRequest $request, string $identifier)
    {
        $university = $this->findUniversity($identifier);

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $university->update($request->validated());

        return $this->successResponse(
            new UniversityResource($university->load(['campuses', 'travelRoute', 'socialMediaHandles']))
        );
    }

    public function destroy(string $identifier)
    {
        $university = $this->findUniversity($identifier);

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $university->delete();

        return $this->successResponse(null, 'University deleted successfully');
    }

    public function restore(string $identifier)
    {
        $query = University::withTrashed();

        if (\Illuminate\Support\Facades\Schema::hasColumn('universities', 'slug')) {
            $query->where('slug', $identifier)->orWhere('id', $identifier);
        } else {
            $query->where('id', $identifier);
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
        $query = University::with(['campuses', 'travelRoute', 'socialMediaHandles'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        // Support slug lookup if column exists, otherwise fallback to ID only
        if (\Illuminate\Support\Facades\Schema::hasColumn('universities', 'slug')) {
            $query->where('slug', $identifier)
                  ->orWhere('id', $identifier);
        } else {
            $query->where('id', $identifier);
        }

        return $query->first();
    }
}
