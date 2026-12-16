<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Controller;
use App\Services\Learning\LearningImprovementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * "My Learning Improvement" for the signed-in student. A student only ever
 * sees their own results; no user id is taken from the request.
 */
class MyLearningController extends Controller
{
    public function __construct(private LearningImprovementService $learning)
    {
    }

    private function filters(Request $request, bool $withStatus = false): array
    {
        $rules = [
            'department_id' => 'nullable|integer|min:1',
            'course_id' => 'nullable|integer|min:1',
            'chapter_id' => 'nullable|integer|min:1',
            'topic_id' => 'nullable|integer|min:1',
            'sub_topic_id' => 'nullable|integer|min:1',
            'exam_id' => 'nullable|integer|min:1',
            'from' => 'nullable|date_format:Y-m-d',
            'to' => 'nullable|date_format:Y-m-d|after_or_equal:from',
        ];
        if ($withStatus) {
            $rules += [
                'status' => 'nullable|in:correct,incorrect,unanswered,repeated,improved',
                'page' => 'nullable|integer|min:1',
                'per_page' => 'nullable|integer|min:1|max:100',
            ];
        }

        return $request->validate($rules);
    }

    public function summary(Request $request): JsonResponse
    {
        $filters = $this->filters($request);

        return response()->json(['success' => true, 'data' => $this->learning->summary($request->user(), $filters)]);
    }

    public function history(Request $request): JsonResponse
    {
        $filters = $this->filters($request, true);

        return response()->json([
            'success' => true,
            'data' => $this->learning->history(
                $request->user(),
                $filters,
                (int) ($filters['page'] ?? 1),
                (int) ($filters['per_page'] ?? 25)
            ),
        ]);
    }
}
