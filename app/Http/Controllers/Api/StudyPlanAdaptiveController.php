<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StudyPlan;
use App\Services\AdaptiveStudyPlanService;
use App\Services\StudentLearningInsightsService;
use Illuminate\Http\JsonResponse;

class StudyPlanAdaptiveController extends Controller
{
    public function summary(StudyPlan $studyPlan, AdaptiveStudyPlanService $service): JsonResponse
    {
        if (!$this->canAccess($studyPlan)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $service->summary($studyPlan),
        ]);
    }

    public function learningEvidence(StudyPlan $studyPlan, StudentLearningInsightsService $service): JsonResponse
    {
        if (!$this->canAccess($studyPlan)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($studyPlan->purpose !== 'exit_exam') {
            return response()->json([
                'success' => false,
                'message' => 'Blueprint-aligned learning evidence is currently available for Exit Exam study plans.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'data' => $service->getStudyPlanAdaptiveEvidence(
                (int) $studyPlan->student_id,
                (int) $studyPlan->id
            ),
        ]);
    }

    public function replan(StudyPlan $studyPlan, AdaptiveStudyPlanService $service): JsonResponse
    {
        if (!$this->canAccess($studyPlan)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($studyPlan->purpose !== 'exit_exam') {
            return response()->json([
                'success' => false,
                'message' => 'Adaptive replanning is currently available for Exit Exam study plans.',
            ], 422);
        }

        if ($studyPlan->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Only an active study plan can be replanned.',
            ], 409);
        }

        $result = $service->replan($studyPlan);
        return response()->json($result, $result['success'] ? 200 : 422);
    }

    private function canAccess(StudyPlan $studyPlan): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        // Student preparation data is private. Only admins may inspect or
        // replan another student's study plan; all other users are owner-scoped.
        return $user->hasRole('admin')
            || (int) $studyPlan->student_id === (int) $user->id;
    }
}
