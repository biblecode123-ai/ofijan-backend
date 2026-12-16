<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Services\QuestionQuality\QuestionQualitySummaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Question bank quality dashboard. Admin only (see routes); global totals
 * when no department is given, one department's otherwise.
 */
class QuestionQualityDashboardController extends Controller
{
    public function __construct(private QuestionQualitySummaryService $quality)
    {
    }

    public function summary(Request $request): JsonResponse
    {
        $filters = $this->filters($request);
        @set_time_limit(120);

        return response()->json([
            'success' => true,
            'data' => $this->quality->summary($filters, $request->boolean('fresh')),
        ]);
    }

    public function questions(Request $request): JsonResponse
    {
        $filters = $this->filters($request);
        $request->validate([
            'metric' => ['required', 'string', Rule::in(QuestionQualitySummaryService::METRICS)],
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);
        @set_time_limit(120);

        return response()->json([
            'success' => true,
            'data' => $this->quality->questions($filters, $request->input('metric'), (int) $request->input('page', 1), (int) $request->input('per_page', 25)),
        ]);
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'department_id' => 'nullable|integer|min:1',
            'course_id' => 'nullable|integer|min:1',
            'chapter_id' => 'nullable|integer|min:1',
            'topic_id' => 'nullable|integer|min:1',
            'sub_topic_id' => 'nullable|integer|min:1',
            'exam_id' => 'nullable|integer|min:1',
            'batch_id' => 'nullable|integer|min:1',
            'question_type' => 'nullable|string|max:40|regex:/^[a-z_]+$/',
            'review_status' => ['nullable', 'string', Rule::in(['pending', 'approved', 'rejected', 'skipped', 'flagged', 'invalid'])],
        ]);
    }
}
