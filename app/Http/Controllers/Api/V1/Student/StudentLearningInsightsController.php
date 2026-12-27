<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\StudentLearningInsightsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class StudentLearningInsightsController extends BaseController
{
    public function __construct(private StudentLearningInsightsService $insightsService)
    {
    }

    /**
     * GET /api/v1/student/learning-insights
     *
     * The student identity always comes from the authenticated Sanctum user.
     */
    public function show(Request $request): JsonResponse
    {
        $student = $request->user();
        if (!$student) {
            return $this->unauthorizedResponse();
        }

        try {
            return $this->successResponse(
                $this->insightsService->getInsights((int) $student->id)
            );
        } catch (Throwable $exception) {
            return $this->serverErrorResponse('Failed to calculate learning insights.', $exception);
        }
    }
}
