<?php

namespace App\Http\Controllers\Api\V1\QuizEngine;

use App\Services\QuizEngine\Exceptions\QuizEngineException;
use Illuminate\Http\JsonResponse;

/**
 * Maps QuizEngineException error codes to standardized API responses.
 */
trait HandlesQuizErrors
{
    private function engineErrorResponse(\Throwable $e): JsonResponse
    {
        if ($e instanceof QuizEngineException) {
            $status = [
                'ATTEMPT_ACCESS_DENIED' => 403,
                'QUIZ_NOT_PUBLISHED' => 403,
                'QUIZ_NOT_YET_AVAILABLE' => 403,
                'QUIZ_EXPIRED' => 403,
                'QUIZ_NOT_PUBLISHABLE' => 422,
                'QUIZ_NOT_REACTIVATABLE' => 422,
                'SOURCE_EXAM_NOT_QUIZ_CATEGORY' => 422,
                'QUIZ_HAS_NO_QUESTIONS' => 422,
                'ATTEMPT_ALREADY_EXISTS' => 409,
                'ATTEMPT_ALREADY_SUBMITTED' => 403,
                'ATTEMPT_EXPIRED' => 403,
                'ATTEMPT_NOT_SUBMITTED' => 409,
                'QUESTION_NOT_IN_ATTEMPT' => 422,
                'INVALID_OPTION' => 422,
                'LEAGUE_NOT_FOUND' => 422,
                'LEAGUE_HAS_QUIZZES' => 422,
            ];

            return response()->json(
                [
                    'success' => false,
                    'message' => $e->errorCode,
                    'error' => $e->getMessage(),
                    'data' => null,
                ],
                $status[$e->errorCode] ?? $e->httpStatus
            );
        }

        return response()->json(
            [
                'success' => false,
                'message' => 'INTERNAL_ERROR',
                'error' => config('app.debug') ? $e->getMessage() : 'Something went wrong',
            ],
            500
        );
    }
}