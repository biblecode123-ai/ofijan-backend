<?php

namespace App\Http\Controllers\Api\V1\Exam;

use App\Http\Controllers\Api\V1\BaseController;
use Illuminate\Http\JsonResponse;

/**
 * Legacy daily-quiz endpoints (pre-quiz-engine) are deprecated and removed.
 *
 * The old implementation relied on the UserExamAttempt model whose table was
 * dropped by 2026_06_22_000003_merge_drop_user_exam_attempts, so these routes
 * would fatal with Class not found. Instead of leaving dead/broken routes they
 * now respond 410 Gone and point clients at the canonical Quiz Engine API.
 */
class LegacyQuizDeprecationController extends BaseController
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'LEGACY_QUIZ_DEPRECATED',
            'error' => 'The legacy /quiz/* API has been removed. Use the Quiz Engine endpoints under /api/v1/quiz-engine/* instead (e.g. POST /quiz-engine/quizzes/{quiz}/start, GET /quiz-engine/history, GET /quiz-engine/leaderboard).',
            'data' => null,
        ], 410);
    }
}
