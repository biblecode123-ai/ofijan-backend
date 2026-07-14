<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\UniversityReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UniversityReviewController extends Controller
{
    public function index(int $universityId): JsonResponse
    {
        $university = University::find($universityId);

        if (!$university) {
            return response()->json(['status' => 'error', 'message' => 'Not found'], 404);
        }

        $reviews = $university->reviews()->with('user:id,name')->latest()->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'reviews' => $reviews,
                'avg_rating' => (float) $university->reviews()->avg('rating'),
                'total_reviews' => $university->reviews()->count(),
            ],
        ]);
    }

    public function store(Request $request, int $universityId): JsonResponse
    {
        $university = University::find($universityId);

        if (!$university) {
            return response()->json(['status' => 'error', 'message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:5000',
        ]);

        $review = UniversityReview::updateOrCreate(
            ['user_id' => $request->user()->id, 'university_id' => $universityId],
            ['rating' => $validated['rating'], 'review' => $validated['review'] ?? null],
        );

        return response()->json([
            'status' => 'success',
            'data' => $review->load('user:id,name'),
        ]);
    }

    public function destroy(Request $request, int $reviewId): JsonResponse
    {
        $review = UniversityReview::where('id', $reviewId)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$review) {
            return response()->json(['status' => 'error', 'message' => 'Not found'], 404);
        }

        $review->delete();

        return response()->json(['status' => 'success', 'message' => 'Review deleted']);
    }
}
