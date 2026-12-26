<?php

namespace App\Http\Controllers\Api\V1\Common;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\StudentTestimonial;
use App\Services\PlatformStatsService;
use Illuminate\Http\JsonResponse;

class PlatformStatsController extends BaseController
{
    public function __construct(private PlatformStatsService $platformStats)
    {
    }

    public function index(): JsonResponse
    {
        $stats = $this->platformStats->getStats();
        $avgRating = StudentTestimonial::where('is_approved', true)->avg('rating');

        return response()->json([
            ...$stats,
            // Keep legacy field names for existing consumers, but never invent
            // a success rate or rating when the underlying data is absent.
            'active_students' => $stats['total_students'],
            'exams_available' => $stats['total_exams'],
            'success_rate' => null,
            'student_rating' => $avgRating !== null ? number_format((float) $avgRating, 1) : null,
        ])->header('Cache-Control', 'public, max-age=60, s-maxage=60, stale-while-revalidate=300');
    }
}
