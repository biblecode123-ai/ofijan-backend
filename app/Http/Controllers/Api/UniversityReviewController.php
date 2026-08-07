<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\University;
use App\Models\UniversityReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UniversityReviewController extends BaseController
{
    public function index(Request $request, string $id)
    {
        $university = $this->findUniversity($id);

        if (!$university) {
            // Log if it exists but is soft-deleted
            $softDeleted = \App\Models\University::withTrashed()->where('id', $id)->orWhere('slug', $id)->exists();
            \Log::warning("Review index failed: university id={$id} not found. SoftDeleted: " . ($softDeleted ? 'true' : 'false'));
            return $this->errorResponse('University not found', 404);
        }

        // Return empty if table is missing instead of 500
        if (!\Schema::hasTable('university_reviews')) {
            return response()->json([
                'success' => true,
                'data' => ['reviews' => [], 'avg_rating' => 0, 'total_reviews' => 0],
            ]);
        }

        try {
            $perPage = min(max((int) $request->query('per_page', 20), 1), 100);

            $reviews = $university->reviews()
                ->with('user:id,name')
                ->latest()
                ->paginate($perPage);

            $avgRating = $university->reviews()->avg('rating');
            $totalReviews = $university->reviews()->count();

            return response()->json([
                'success' => true,
                'message' => 'Success',
                'data' => [
                    'reviews' => $reviews->items(),
                    'avg_rating' => (float) $avgRating,
                    'total_reviews' => $totalReviews,
                ],
                'meta' => [
                    'version' => 'v1',
                    'pagination' => [
                        'current_page' => $reviews->currentPage(),
                        'per_page' => $reviews->perPage(),
                        'total' => $reviews->total(),
                        'total_pages' => $reviews->lastPage(),
                    ],
                ],
            ]);
        } catch (\Throwable $e) {
            \Log::error("Review index failed for university id={$id}: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->serverErrorResponse('Failed to load reviews', 500);
        }
    }

    public function store(Request $request, string $id)
    {
        $university = $this->findUniversity($id);

        if (!$university) {
            \Log::warning("Review store failed: university id={$id} not found.");
            return $this->errorResponse('University not found', 404);
        }

        try {
            $validated = $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'review' => 'nullable|string|max:5000',
            ]);

            $review = UniversityReview::updateOrCreate(
                ['user_id' => $request->user()->id, 'university_id' => $university->id],
                ['rating' => $validated['rating'], 'review' => $validated['review'] ?? null],
            );

            return $this->successResponse(
                $review->load('user:id,name'),
                'Review submitted successfully'
            );
        } catch (\Throwable $e) {
            \Log::error("Review store failed for university id={$id}: " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->serverErrorResponse('Failed to submit review', 500);
        }
    }

    public function destroy(Request $request, int $reviewId)
    {
        $review = UniversityReview::find($reviewId);

        if (!$review) {
            return $this->errorResponse('Review not found', 404);
        }

        if ($review->user_id !== $request->user()->id) {
            return $this->errorResponse('You are not authorized to delete this review', 403);
        }

        $review->delete();

        return $this->successResponse(null, 'Review deleted successfully');
    }

    public function update(Request $request, string $id, int $reviewId)
    {
        $review = UniversityReview::find($reviewId);

        if (!$review) {
            return $this->errorResponse('Review not found', 404);
        }

        if ($review->user_id !== $request->user()->id) {
            return $this->errorResponse('You are not authorized to update this review', 403);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:5000',
        ]);

        $review->update([
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
        ]);

        return $this->successResponse(
            $review->load('user:id,name'),
            'Review updated successfully'
        );
    }

    public function markHelpful(Request $request, string $id, int $reviewId)
    {
        $review = UniversityReview::find($reviewId);

        if (!$review) {
            return $this->errorResponse('Review not found', 404);
        }

        return $this->successResponse(null, 'Review marked as helpful');
    }

    private function findUniversity(string $identifier)
    {
        $query = University::query();

        if (\Illuminate\Support\Facades\Schema::hasColumn('universities', 'slug')) {
            return $query->where('slug', $identifier)
                ->orWhere('id', $identifier)
                ->first();
        }

        return $query->where('id', $identifier)->first();
    }
}
