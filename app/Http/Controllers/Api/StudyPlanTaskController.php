<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StudyPlanTask;
use App\Models\Question;
use App\Models\StudySession;
use App\Services\StudyPlanService;
use Illuminate\Http\Request;
use App\Http\Requests\RescheduleStudyPlanTaskRequest;
use Carbon\Carbon;

class StudyPlanTaskController extends Controller
{
    protected StudyPlanService $studyPlanService;

    public function __construct(StudyPlanService $studyPlanService)
    {
        $this->studyPlanService = $studyPlanService;
    }
    /**
     * Start a study session for a task.
     */
    public function start(Request $request, $id)
    {
        $task = StudyPlanTask::findOrFail($id);

        // Ensure user owns this task via study plan
        if ($task->studyPlan->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check if there's already an active session
        $activeSession = StudySession::where('study_plan_task_id', $task->id)
            ->whereNull('ended_at')
            ->first();

        if ($activeSession) {
            return response()->json([
                'message' => 'Task is already in progress',
                'session' => $activeSession
            ], 400);
        }

        $session = StudySession::create([
            'study_plan_task_id' => $task->id,
            'started_at' => now(),
        ]);

        if ($task->status !== 'in_progress') {
            $task->update(['status' => 'in_progress']);
        }

        return response()->json([
            'message' => 'Task started successfully',
            'session' => $session
        ], 200);
    }

    /**
     * Complete a study session and optionally the task itself.
     */
    public function complete(Request $request, $id)
    {
        $task = StudyPlanTask::findOrFail($id);

        if ($task->studyPlan->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $activeSession = StudySession::where('study_plan_task_id', $task->id)
            ->whereNull('ended_at')
            ->first();

        $now = now();
        $actualMinutes = 0;

        if ($activeSession) {
            $startedAt = Carbon::parse($activeSession->started_at);
            $actualMinutes = $now->diffInMinutes($startedAt);

            $activeSession->update([
                'ended_at' => $now,
                'actual_minutes' => $actualMinutes
            ]);
        }

        $task->update(['status' => 'completed']);

        return response()->json([
            'message' => 'Task completed successfully',
            'session' => $activeSession,
            'task' => $task
        ], 200);
    }

    /**
     * Pause a study session.
     */
    public function pause(Request $request, $id)
    {
        $task = StudyPlanTask::findOrFail($id);

        if ($task->studyPlan->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $activeSession = StudySession::where('study_plan_task_id', $task->id)
            ->whereNull('ended_at')
            ->first();

        if (!$activeSession) {
            return response()->json(['message' => 'No active session found'], 404);
        }

        $now = now();
        $startedAt = Carbon::parse($activeSession->started_at);
        $actualMinutes = $now->diffInMinutes($startedAt);

        $activeSession->update([
            'ended_at' => $now,
            'actual_minutes' => $actualMinutes
        ]);

        return response()->json([
            'message' => 'Task paused successfully',
            'session' => $activeSession
        ], 200);
    }

    /**
     * Get materials for a study plan task with recommendation engine.
     */
    public function materials(Request $request, $id)
    {
        $task = StudyPlanTask::with('target')->findOrFail($id);

        if ($task->studyPlan->student_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $result = $this->studyPlanService->getTaskRecommendedMaterials($task, 10, $request->user());
        // A database row is not necessarily a usable learning resource: a file
        // may be missing, a .link placeholder may have no viewer, or a URL may
        // be absent. Only count and return resources with a real open_url.
        $materials = $result['materials']
            ->map(fn ($material) => (new \App\Http\Resources\StudyTaskMaterialResource($material))->resolve($request))
            ->filter(fn ($material) => !empty($material['open_url']))
            ->values();

        $practiceQuestionCount = $this->countEligiblePracticeQuestions($task);

        return response()->json([
            'success' => true,
            'data' => $materials,
            'task_id' => $result['task_id'],
            'target_type' => $result['target_type'],
            'count' => $materials->count(),
            'content_availability' => [
                'usable_materials_count' => $materials->count(),
                'approved_practice_questions_count' => $practiceQuestionCount,
                'learn_available' => $materials->isNotEmpty(),
                'practice_available' => $practiceQuestionCount > 0,
            ],
        ], 200);
    }

    /**
     * Count only questions that the Study Coach quiz generator can actually use.
     * Keep these rules aligned with StudyQuizController::eligibleStudyQuestionQuery.
     */
    private function countEligiblePracticeQuestions(StudyPlanTask $task): int
    {
        $target = $task->target;
        if (!$target) {
            return 0;
        }

        $query = Question::query()
            ->where('approved', true)
            ->whereNull('deleted_at')
            ->where(function ($questions) {
                $questions->whereNull('question_type')
                    ->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
            })
            ->where(function ($questions) {
                $questions->whereNull('visualization_type')
                    ->orWhereNotIn('visualization_type', ['view_only', 'view-only']);
            })
            ->whereRaw('(SELECT COUNT(*) FROM question_options WHERE question_options.question_id = questions.id) >= 2')
            ->whereRaw('(SELECT COUNT(*) FROM question_options WHERE question_options.question_id = questions.id AND question_options.is_correct = 1) = 1');

        if ($target->sub_topic_id) {
            $query->where('sub_topic_id', $target->sub_topic_id);
        } elseif ($target->topic_id) {
            $query->where(function ($questions) use ($target) {
                $questions->where('topic_id', $target->topic_id)
                    ->orWhereHas('subTopic', fn ($subTopics) => $subTopics->where('topic_id', $target->topic_id));
            });
        } elseif ($target->chapter_id) {
            $query->where(function ($questions) use ($target) {
                $questions->whereHas('topic', fn ($topics) => $topics->where('chapter_id', $target->chapter_id))
                    ->orWhereHas('subTopic.topic', fn ($topics) => $topics->where('chapter_id', $target->chapter_id));
            });
        } elseif ($target->course_id) {
            $query->where(function ($questions) use ($target) {
                $questions->whereHas('topic.chapter', fn ($chapters) => $chapters->where('course_id', $target->course_id))
                    ->orWhereHas('subTopic.topic.chapter', fn ($chapters) => $chapters->where('course_id', $target->course_id));
            });
        } else {
            return 0;
        }

        return (int) $query->count();
    }

    /**
     * Get task detail.
     */
    public function show($id)
    {
        $task = StudyPlanTask::with('target')->findOrFail($id);

        if ($task->studyPlan->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => new \App\Http\Resources\StudyPlanTaskResource($task),
        ]);
    }

    /**
     * Mark task as complete.
     */
    public function markComplete($id)
    {
        $task = StudyPlanTask::findOrFail($id);

        if ($task->studyPlan->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($task->status === 'missed') {
            return response()->json([
                'success' => false,
                'message' => 'This session was missed. Replan your study schedule before completing it.',
            ], 409);
        }

        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task marked as completed',
            'data' => new \App\Http\Resources\StudyPlanTaskResource($task),
        ]);
    }

    /**
     * Mark task as skipped.
     */
    public function markSkip($id)
    {
        $task = StudyPlanTask::findOrFail($id);

        if ($task->studyPlan->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->update([
            'status' => 'skipped',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task marked as skipped',
            'data' => new \App\Http\Resources\StudyPlanTaskResource($task),
        ]);
    }
}
