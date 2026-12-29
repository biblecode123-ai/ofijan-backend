<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudyPlanRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateStudyPlanRequest;
use App\Http\Resources\StudyPlanResource;
use App\Http\Resources\StudyPlanTaskResource;
use App\Models\Course;
use App\Models\Blueprint;
use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Services\Curriculum\BlueprintStudyPlanGeneratorService;
use App\Services\Curriculum\StudyPlanTaskGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StudyPlanController extends Controller
{
    public function __construct(
        private StudyPlanTaskGeneratorService $taskGenerator,
        private BlueprintStudyPlanGeneratorService $blueprintGenerator
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);

            $query = StudyPlan::with(['department', 'targets', 'availabilities', 'student']);

            $user = auth()->user();
            if ($user && $user->role()?->first()?->slug !== 'admin') {
                $query->where('student_id', $user->id);
            }

            $studyPlans = $query->latest()->paginate($perPage);

            return StudyPlanResource::collection($studyPlans);

        } catch (\Exception $e) {
            \Log::error('StudyPlan index error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load study plans',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     * Automatically generates study tasks after the plan is created.
     */
    public function store(StoreStudyPlanRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        // A student can create a plan only for the department assigned to
        // their authenticated profile. Never trust a department ID from the client.
        if ($user && $user->hasRole('student')) {
            if (empty($user->department_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Add your department to your student profile before creating a study plan.',
                ], 422);
            }

            if ((int) $validated['department_id'] !== (int) $user->department_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can create a study plan only for your registered department.',
                ], 403);
            }
        }

        // Exit Exam plans must be based on a real active blueprint and a
        // curriculum containing active topics. Do not persist empty plans.
        if ($validated['purpose'] === 'exit_exam') {
            $hasActiveBlueprint = Blueprint::where('department_id', $validated['department_id'])
                ->where('is_active', true)
                ->exists();

            if (!$hasActiveBlueprint) {
                return response()->json([
                    'success' => false,
                    'message' => 'An active Exit Exam blueprint is not available for your department yet.',
                ], 422);
            }

            $hasUsableCurriculum = Course::whereHas('departments', fn ($query) =>
                    $query->where('departments.id', $validated['department_id'])
                )
                ->where('is_active', true)
                ->whereHas('chapters', fn ($query) =>
                    $query->where('is_active', true)
                        ->whereHas('topics', fn ($topics) => $topics->where('is_active', true))
                )
                ->exists();

            if (!$hasUsableCurriculum) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your department curriculum is not ready for study-plan generation yet. Please try again later.',
                ], 422);
            }
        }

        // Plan + availabilities + targets + generated tasks must commit
        // together — a partial plan (no tasks) is worse than a failed request.
        $studyPlan = DB::transaction(function () use ($validated) {
            $studyPlan = StudyPlan::create([
                'student_id'    => auth()->id(),
                'department_id' => $validated['department_id'],
                'purpose'       => $validated['purpose'],
                'stream'        => $validated['stream'] ?? null,
                'exam_date'     => $validated['exam_date'] ?? null,
                'status'        => 'active',
            ]);

            // Process Availabilities
            if (!empty($validated['availabilities'])) {
                $studyPlan->availabilities()->createMany($validated['availabilities']);
            }

            // Process Targets and generate tasks based on purpose
            if ($validated['purpose'] === 'exit_exam') {
                // Blueprint-driven: targets + tasks created by the service
                $this->blueprintGenerator->generateForExitExam($studyPlan);
            } elseif ($validated['purpose'] === 'entrance_exam') {
                // Stream-driven: targets + tasks created by the service
                $this->blueprintGenerator->generateForEntranceExam($studyPlan);
            } elseif (in_array($validated['purpose'], ['final_exam', 'mid_exam', 'other'])) {
                if (!empty($validated['targets'])) {
                    $studyPlan->targets()->createMany($validated['targets']);
                }
            }

            // Auto-generate tasks for non-blueprint plans (final/mid/other)
            if (in_array($validated['purpose'], ['final_exam', 'mid_exam', 'other'])) {
                $studyPlan->refresh()->load(['targets.course', 'targets.chapter', 'targets.topic', 'availabilities']);
                $this->taskGenerator->generate($studyPlan);
            }

            return $studyPlan;
        });

        $studyPlan->refresh()->load([
            'department', 'targets.course', 'targets.chapter', 'targets.topic', 'targets.subTopic',
            'availabilities', 'tasks.target.course', 'tasks.target.chapter', 'tasks.target.topic', 'tasks.target.subTopic',
        ]);

        $feasibility = app(\App\Services\Curriculum\StudyPlanFeasibilityService::class)->assess($studyPlan);

        return response()->json([
            'success' => true,
            'message' => 'Study plan created successfully',
            'data'    => new StudyPlanResource($studyPlan),
            'feasibility' => $feasibility,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        try {
            $studyPlan = StudyPlan::with([
                'department', 'student', 'targets.course', 'targets.chapter', 'targets.topic', 'targets.subTopic',
                'availabilities', 'tasks.target.course', 'tasks.target.chapter', 'tasks.target.topic', 'tasks.target.subTopic',
            ])
                ->findOrFail($id);

            $user = auth()->user();

            // Student plans contain private preparation and performance data.
            // Only admins may access another student's plan; all other users
            // (including teachers and encoders) are restricted to their own.
            if (!$user || (!$user->hasRole('admin') && (int) $studyPlan->student_id !== (int) $user->id)) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            return response()->json([
                'success' => true,
                'data'    => new StudyPlanResource($studyPlan),
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Study plan not found',
            ], 404);
        } catch (\Exception $e) {
            \Log::error('StudyPlan show error: ' . $e->getMessage(), [
                'id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load study plan',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }

    /**
     * Recalculate the current capacity assessment for an existing study plan.
     */
    public function feasibility(StudyPlan $studyPlan): JsonResponse
    {
        if (!$this->canAccess($studyPlan)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $assessment = app(\App\Services\Curriculum\StudyPlanFeasibilityService::class)->assess($studyPlan);

        return response()->json([
            'success' => true,
            'data' => $assessment,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudyPlanRequest $request, StudyPlan $studyPlan): JsonResponse
    {
        $user = auth()->user();
        if (!$user || (!$user->hasRole('admin') && (int) $studyPlan->student_id !== (int) $user->id)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validated();

        // Students cannot move an existing plan to another department. Also
        // block updates if a stale plan no longer matches their profile.
        if ($user->hasRole('student')) {
            if (empty($user->department_id) || (int) $studyPlan->department_id !== (int) $user->department_id) {
                return response()->json(['success' => false, 'message' => 'This study plan does not belong to your registered department.'], 403);
            }
            if (array_key_exists('department_id', $validated)
                && (int) $validated['department_id'] !== (int) $user->department_id) {
                return response()->json(['success' => false, 'message' => 'You cannot change the department of your study plan.'], 403);
            }
        }

        $studyPlan->update($validated);

        if (isset($validated['availabilities'])) {
            $studyPlan->availabilities()->delete();
            $studyPlan->availabilities()->createMany($validated['availabilities']);
        }

        if (isset($validated['targets']) && in_array($studyPlan->purpose, ['final_exam', 'mid_exam', 'other'])) {
            $studyPlan->targets()->delete();
            $studyPlan->targets()->createMany($validated['targets']);
        }

        $studyPlan->load(['department', 'targets', 'availabilities']);

        return response()->json([
            'success' => true,
            'message' => 'Study plan updated successfully',
            'data'    => new StudyPlanResource($studyPlan),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    private function canAccess(StudyPlan $studyPlan): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        // Admins may manage all plans. Other roles, including teachers and
        // encoders, may access only plans they personally own.
        return $user->hasRole('admin')
            || (int) $studyPlan->student_id === (int) $user->id;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StudyPlan $studyPlan): JsonResponse
    {
        if (!$this->canAccess($studyPlan)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $studyPlan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Study plan deleted successfully',
        ]);
    }

    /**
     * List all generated tasks for a study plan.
     */
    public function tasks(StudyPlan $studyPlan): JsonResponse
    {
        if (!$this->canAccess($studyPlan)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $query = $studyPlan->tasks()
            ->with(['target.course', 'target.chapter', 'target.topic', 'target.subTopic'])
            ->orderBy('scheduled_date')
            ->orderBy('start_time')
            ->orderBy('sort_order');

        // Apply filters
        if (request()->has('scheduled_date')) {
            $query->where('scheduled_date', request()->input('scheduled_date'));
        }

        if (request()->has('status')) {
            $query->where('status', request()->input('status'));
        }

        $tasks = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => StudyPlanTaskResource::collection($tasks),
            'meta' => [
                'current_page' => $tasks->currentPage(),
                'per_page' => $tasks->perPage(),
                'total' => $tasks->total(),
                'last_page' => $tasks->lastPage(),
            ],
        ]);
    }

    /**
     * Get study plan progress.
     */
    public function progress(StudyPlan $studyPlan): JsonResponse
    {
        if (!$this->canAccess($studyPlan)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $service = app(\App\Services\StudyPlanService::class);
            $progress = $service->getProgress($studyPlan);

            return response()->json([
                'success' => true,
                'data' => $progress,
            ]);
        } catch (\Exception $e) {
            \Log::error('StudyPlan progress error: ' . $e->getMessage(), [
                'study_plan_id' => $studyPlan->id,
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load study plan progress',
                'error' => config('app.debug') ? $e->getMessage() : 'An unexpected error occurred',
            ], 500);
        }
    }

    /**
     * Get dashboard summary.
     */
    public function dashboard(): JsonResponse
    {
        try {
            $service = app(\App\Services\StudyPlanService::class);
            $summary = $service->getDashboardSummary(auth()->id());

            return response()->json([
                'success' => true,
                'data' => $summary,
            ]);
        } catch (\Exception $e) {
            \Log::error('StudyPlan dashboard error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load study plan dashboard',
                'error' => config('app.debug') ? $e->getMessage() : 'An unexpected error occurred',
            ], 500);
        }
    }

    /**
     * Regenerate tasks for a study plan (deletes pending tasks and recreates them).
     */
    public function regenerateTasks(StudyPlan $studyPlan): JsonResponse
    {
        if (!$this->canAccess($studyPlan)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $studyPlan->load(['targets.course', 'targets.chapter', 'targets.topic', 'targets.subTopic', 'availabilities']);

        if ($studyPlan->purpose === 'exit_exam') {
            // Exit Exam plans must retain the blueprint -> competency -> topic
            // pipeline when regenerated. The legacy generator expands course
            // targets by chapter and would discard the blueprint weighting.
            $tasks = DB::transaction(function () use ($studyPlan) {
                StudyPlanTask::where('study_plan_id', $studyPlan->id)
                    ->where('status', 'pending')
                    ->delete();

                return $this->blueprintGenerator->generateForExitExam($studyPlan->fresh());
            });
        } else {
            $tasks = $this->taskGenerator->regenerate($studyPlan);
        }

        $tasks->load(['target.course', 'target.chapter', 'target.topic', 'target.subTopic']);

        return response()->json([
            'success' => true,
            'message' => 'Study plan tasks regenerated successfully',
            'data'    => StudyPlanTaskResource::collection($tasks),
        ]);
    }

    /**
     * Pause an active study plan.
     */
    public function pause(StudyPlan $studyPlan): JsonResponse
    {
        if (!$this->canAccess($studyPlan)) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($studyPlan->status !== 'active') {
            return response()->json(['success' => false, 'message' => 'Only active plans can be paused'], 400);
        }

        $studyPlan->update(['status' => 'paused']);

        return response()->json([
            'success' => true,
            'message' => 'Study plan paused',
            'data' => $studyPlan,
        ]);
    }

    /**
     * Resume a paused study plan.
     */
    public function resume(StudyPlan $studyPlan): JsonResponse
    {
        if ($studyPlan->student_id !== auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        if ($studyPlan->status !== 'paused') {
            return response()->json(['success' => false, 'message' => 'Only paused plans can be resumed'], 400);
        }

        $studyPlan->update(['status' => 'active']);

        return response()->json([
            'success' => true,
            'message' => 'Study plan resumed',
            'data' => $studyPlan,
        ]);
    }

    public function statistics(): JsonResponse
    {
        try {
            // Single query for all plan status counts
            $statusCounts = \App\Models\StudyPlan::selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as paused,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as cancelled,
                COUNT(DISTINCT CASE WHEN status = ? THEN student_id END) as students_studying
            ', ['active', 'completed', 'paused', 'cancelled', 'active'])->first();

            $totalPlans = (int) $statusCounts->total;
            $activePlans = (int) ($statusCounts->active ?? 0);
            $completedPlans = (int) ($statusCounts->completed ?? 0);
            $pausedPlans = (int) ($statusCounts->paused ?? 0);
            $cancelledPlans = (int) ($statusCounts->cancelled ?? 0);
            $studentsStudying = (int) ($statusCounts->students_studying ?? 0);

            $completionRate = $totalPlans > 0 ? round(($completedPlans / $totalPlans) * 100, 2) : 0;

            // Single query for task stats
            $taskStats = \App\Models\StudyPlanTask::selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as completed
            ', ['completed'])->first();

            $totalTasks = (int) $taskStats->total;
            $completedTasks = (int) ($taskStats->completed ?? 0);
            $taskCompletionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 2) : 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'active_plans' => $activePlans,
                    'completed_plans' => $completedPlans,
                    'paused_plans' => $pausedPlans,
                    'cancelled_plans' => $cancelledPlans,
                    'total_plans' => $totalPlans,
                    'students_studying' => $studentsStudying,
                    'average_completion_rate' => $completionRate,
                    'task_completion_rate' => $taskCompletionRate,
                    'average_daily_study_time' => 0,
                    'most_studied_courses' => [],
                    'most_skipped_topics' => [],
                    'topics_missing_content' => 0,
                    'total_topics' => 0,
                    'topics_with_study_notes' => 0,
                    'topics_missing_study_notes' => 0,
                    'topics_without_questions' => 0,
                    'total_study_materials' => 0,
                    'total_questions' => 0,
                    'average_questions_per_topic' => 0,
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('StudyPlan statistics error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch study plan statistics',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }
}
