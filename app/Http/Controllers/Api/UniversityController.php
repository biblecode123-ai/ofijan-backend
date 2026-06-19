<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\University;
use Illuminate\Http\JsonResponse;

class UniversityController extends Controller
{
    public function index(): JsonResponse
    {
        $query = University::with(['campuses', 'travelRoute', 'socialMediaHandles']);

        if (request()->has('type')) {
            $type = request('type');
            if (in_array($type, ['Public', 'Private'])) {
                $query->where('institution_type', $type);
            }
        }

        $universities = $query->withCount('reviews')->withAvg('reviews', 'rating')->get();

        return response()->json([
            'status' => 'success',
            'data' => $universities,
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
}
