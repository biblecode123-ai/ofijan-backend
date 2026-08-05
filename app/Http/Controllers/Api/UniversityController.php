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

    public function show(int $id)
    {
        $university = University::with(['campuses', 'travelRoute', 'socialMediaHandles'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->find($id);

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

    public function update(UpdateUniversityRequest $request, int $id)
    {
        $university = University::find($id);

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $university->update($request->validated());

        return $this->successResponse(
            new UniversityResource($university->load(['campuses', 'travelRoute', 'socialMediaHandles']))
        );
    }

    public function destroy(int $id)
    {
        $university = University::find($id);

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $university->delete();

        return $this->successResponse(null, 'University deleted successfully');
    }

    public function restore(int $id)
    {
        $university = University::withTrashed()->find($id);

        if (!$university) {
            return $this->errorResponse('University not found', 404);
        }

        $university->restore();

        return $this->successResponse(
            new UniversityResource($university),
            'University restored successfully'
        );
    }
}
