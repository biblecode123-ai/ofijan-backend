<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\University;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->query('per_page', 50), 1), 200);
        $query = University::with(['campuses', 'travelRoute', 'socialMediaHandles']);

        if ($request->has('type')) {
            $type = $request->query('type');
            if (in_array($type, ['Public', 'Private'])) {
                $query->where('institution_type', $type);
            }
        }

        $universities = $query->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderBy('name_en')
            ->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $universities->items(),
            'meta' => [
                'pagination' => [
                    'current_page' => $universities->currentPage(),
                    'per_page' => $universities->perPage(),
                    'total' => $universities->total(),
                    'total_pages' => $universities->lastPage(),
                ],
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $university = University::with(['campuses', 'travelRoute', 'socialMediaHandles'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->find($id);

        if (!$university) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $university,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name_en' => 'required|string|max:255',
            'name_am' => 'nullable|string|max:255',
            'institution_type' => 'nullable|in:Public,Private',
            'generation' => 'nullable|integer',
            'distance_from_aa_km' => 'nullable|numeric',
            'weather_description' => 'nullable|string',
            'cafe_quality_info' => 'nullable|string',
            'restroom_condition' => 'nullable|string',
            'utilities_status' => 'nullable|string',
            'cost_of_living_index' => 'nullable|in:Low,Medium,High',
            'official_website' => 'nullable|url|max:255',
            'general_notes' => 'nullable|string',
        ]);

        $university = University::create($validated);

        return response()->json([
            'status' => 'success',
            'data' => $university,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $university = University::find($id);

        if (!$university) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found',
            ], 404);
        }

        $validated = $request->validate([
            'name_en' => 'sometimes|string|max:255',
            'name_am' => 'nullable|string|max:255',
            'institution_type' => 'nullable|in:Public,Private',
            'generation' => 'nullable|integer',
            'distance_from_aa_km' => 'nullable|numeric',
            'weather_description' => 'nullable|string',
            'cafe_quality_info' => 'nullable|string',
            'restroom_condition' => 'nullable|string',
            'utilities_status' => 'nullable|string',
            'cost_of_living_index' => 'nullable|in:Low,Medium,High',
            'official_website' => 'nullable|url|max:255',
            'general_notes' => 'nullable|string',
        ]);

        $university->update($validated);

        return response()->json([
            'status' => 'success',
            'data' => $university,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $university = University::find($id);

        if (!$university) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not found',
            ], 404);
        }

        $university->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Deleted successfully',
        ]);
    }
}
