<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Models\StudySession;
use App\Models\StudyQuiz;
use App\Models\StudyPlanNotification;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StudyAdminController extends Controller
{
    public function plans(Request $request)
    {
        try {
            $query = StudyPlan::with([
                'student:id,name,email,gender,university',
                'department:id,name',
                'targets.course:id,name',
                'targets.chapter:id,name',
                'targets.topic:id,name',
                'availabilities',
                'tasks' => function ($q) {
                    $q->orderBy('scheduled_date', 'desc')->limit(5);
                },
            ]);

            if ($request->filled('department_id')) {
                $query->where('department_id', $request->department_id);
            }
            if ($request->filled('purpose')) {
                $query->where('purpose', $request->purpose);
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('student_id')) {
                $query->where('student_id', $request->student_id);
            }
            if ($request->filled('search')) {
                $query->whereHas('student', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                });
            } elseif ($request->filled('q')) {
                $query->whereHas('student', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->q . '%');
                });
            }
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
            if ($request->filled('days')) {
                $query->whereDate('created_at', '>=', now()->subDays((int) $request->days));
            }

            $perPage = min(max((int) ($request->get('per_page') ?? $request->get('limit', 15)), 1), 100);
            $plans = $query->orderBy('created_at', 'desc')->paginate($perPage);

            return response()->json($plans);
        } catch (\Exception $e) {
            Log::error('StudyAdmin::plans error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch study plans'], 500);
        }
    }

    public function planDetail($id)
    {
        try {
            $plan = StudyPlan::with([
                'student:id,name,email,gender,university',
                'department:id,name',
                'targets.course:id,name',
                'targets.chapter:id,name',
                'targets.topic:id,name',
                'targets.subTopic:id,name',
                'availabilities',
                'tasks.target.course:id,name',
                'tasks.target.chapter:id,name',
                'tasks.target.topic:id,name',
            ])->findOrFail($id);

            return response()->json($plan);
        } catch (\Exception $e) {
            Log::error('StudyAdmin::planDetail error: ' . $e->getMessage());
            return response()->json(['message' => 'Study plan not found'], 404);
        }
    }

    public function tasks(Request $request)
    {
        try {
            $query = StudyPlanTask::with([
                'studyPlan:id,student_id,purpose,status',
                'studyPlan.student:id,name,email',
                'studyPlan.department:id,name',
                'target.course:id,name',
                'target.chapter:id,name',
                'target.topic:id,name',
            ]);

            if ($request->filled('department_id')) {
                $query->whereHas('studyPlan', function ($q) use ($request) {
                    $q->where('department_id', $request->department_id);
                });
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('student_id')) {
                $query->whereHas('studyPlan', function ($q) use ($request) {
                    $q->where('student_id', $request->student_id);
                });
            }
            if ($request->filled('date_from')) {
                $query->whereDate('scheduled_date', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('scheduled_date', '<=', $request->date_to);
            }
            if ($request->filled('search')) {
                $query->whereHas('studyPlan.student', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                });
            }

            $perPage = min(max((int) $request->get('per_page', 15), 1), 100);
            $tasks = $query->orderBy('scheduled_date', 'desc')->paginate($perPage);

            return response()->json($tasks);
        } catch (\Exception $e) {
            Log::error('StudyAdmin::tasks error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch study tasks'], 500);
        }
    }

    public function taskDetail($id)
    {
        try {
            $task = StudyPlanTask::with([
                'studyPlan:id,student_id,purpose,status,department_id',
                'studyPlan.student:id,name,email',
                'studyPlan.department:id,name',
                'target.course:id,name',
                'target.chapter:id,name',
                'target.topic:id,name',
                'studyPlan.availabilities',
            ])->findOrFail($id);

            return response()->json($task);
        } catch (\Exception $e) {
            Log::error('StudyAdmin::taskDetail error: ' . $e->getMessage());
            return response()->json(['message' => 'Task not found'], 404);
        }
    }

    public function sessions(Request $request)
    {
        try {
            $query = StudySession::with([
                'task:id,study_plan_id,title,scheduled_date,status',
                'task.studyPlan:id,student_id,department_id',
                'task.studyPlan.student:id,name,email',
                'task.studyPlan.department:id,name',
            ]);

            if ($request->filled('department_id')) {
                $query->whereHas('task.studyPlan', function ($q) use ($request) {
                    $q->where('department_id', $request->department_id);
                });
            }
            if ($request->filled('student_id')) {
                $query->whereHas('task.studyPlan', function ($q) use ($request) {
                    $q->where('student_id', $request->student_id);
                });
            }
            if ($request->filled('status')) {
                if ($request->status === 'active') {
                    $query->whereNull('ended_at');
                } elseif ($request->status === 'completed') {
                    $query->whereNotNull('ended_at');
                }
            }
            if ($request->filled('date_from')) {
                $query->whereDate('started_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('started_at', '<=', $request->date_to);
            }

            $perPage = min(max((int) $request->get('per_page', 15), 1), 100);
            $sessions = $query->orderBy('started_at', 'desc')->paginate($perPage);

            return response()->json($sessions);
        } catch (\Exception $e) {
            Log::error('StudyAdmin::sessions error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch study sessions'], 500);
        }
    }

    public function quizzes(Request $request)
    {
        try {
            $query = StudyQuiz::with([
                'student:id,name,email',
                'task:id,study_plan_id,title,scheduled_date',
                'task.studyPlan:id,department_id',
                'task.studyPlan.department:id,name',
            ]);

            if ($request->filled('department_id')) {
                $query->whereHas('task.studyPlan', function ($q) use ($request) {
                    $q->where('department_id', $request->department_id);
                });
            }
            if ($request->filled('student_id')) {
                $query->where('student_id', $request->student_id);
            }
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $perPage = min(max((int) $request->get('per_page', 15), 1), 100);
            $quizzes = $query->orderBy('created_at', 'desc')->paginate($perPage);

            return response()->json($quizzes);
        } catch (\Exception $e) {
            Log::error('StudyAdmin::quizzes error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch study quizzes'], 500);
        }
    }

    public function quizDetail($id)
    {
        try {
            $quiz = StudyQuiz::with([
                'student:id,name,email',
                'task:id,study_plan_id,title,scheduled_date',
                'answers.question:id,question_text,question_type,explanation',
                'answers.selectedOption:id,option_text,is_correct',
                'answers.question.options:id,question_id,option_text,is_correct',
            ])->findOrFail($id);

            return response()->json($quiz);
        } catch (\Exception $e) {
            Log::error('StudyAdmin::quizDetail error: ' . $e->getMessage());
            return response()->json(['message' => 'Quiz not found'], 404);
        }
    }

    public function notifications(Request $request)
    {
        try {
            $query = StudyPlanNotification::with([
                'user:id,name,email',
                'studyPlan:id,purpose',
                'studyPlanTask:id,title,scheduled_date',
            ]);

            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }
            if ($request->filled('is_read')) {
                $query->where('is_read', $request->boolean('is_read'));
            }
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $perPage = min(max((int) $request->get('per_page', 15), 1), 100);
            $notifications = $query->orderBy('created_at', 'desc')->paginate($perPage);

            return response()->json($notifications);
        } catch (\Exception $e) {
            Log::error('StudyAdmin::notifications error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch notifications'], 500);
        }
    }

    public function analytics(Request $request)
    {
        try {
            $planQuery = StudyPlan::query();
            $taskQuery = StudyPlanTask::query();
            $quizQuery = StudyQuiz::query();

            if ($request->filled('department_id')) {
                $planQuery->where('department_id', $request->department_id);
                $taskQuery->whereHas('studyPlan', fn($q) => $q->where('department_id', $request->department_id));
                $quizQuery->whereHas('task.studyPlan', fn($q) => $q->where('department_id', $request->department_id));
            }
            if ($request->filled('date_from')) {
                $planQuery->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $planQuery->whereDate('created_at', '<=', $request->date_to);
            }

            $totalPlans = (clone $planQuery)->count();
            $activePlans = (clone $planQuery)->where('status', 'active')->count();
            $completedPlans = (clone $planQuery)->where('status', 'completed')->count();
            $totalQuizzes = (clone $quizQuery)->count();
            $avgScore = (clone $quizQuery)->where('status', 'completed')->avg('score');
            $completedTasks = (clone $taskQuery)->where('status', 'completed')->count();
            $totalTasks = (clone $taskQuery)->count();
            $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;

            $recentDays = 7;
            $tasksByDay = StudyPlanTask::select(
                DB::raw('DATE(scheduled_date) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed'),
                DB::raw('SUM(CASE WHEN status = "missed" THEN 1 ELSE 0 END) as missed')
            )
                ->whereDate('scheduled_date', '>=', now()->subDays($recentDays))
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            return response()->json([
                'kpi' => [
                    'total_plans' => $totalPlans,
                    'active_plans' => $activePlans,
                    'completed_plans' => $completedPlans,
                    'total_quizzes' => $totalQuizzes,
                    'average_score' => round($avgScore ?? 0, 1),
                    'completion_rate' => $completionRate,
                ],
                'tasks_by_day' => $tasksByDay,
            ]);
        } catch (\Exception $e) {
            Log::error('StudyAdmin::analytics error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch analytics'], 500);
        }
    }

    public function studentInsights($id)
    {
        try {
            $student = User::with('department:id,name')->findOrFail($id);

            $planIds = StudyPlan::where('student_id', $id)->pluck('id');

            $totalPlans = $planIds->count();
            $activePlans = StudyPlan::where('student_id', $id)->where('status', 'active')->count();
            $completedTasks = StudyPlanTask::whereIn('study_plan_id', $planIds)->where('status', 'completed')->count();
            $missedTasks = StudyPlanTask::whereIn('study_plan_id', $planIds)->where('status', 'missed')->count();
            $totalTasks = StudyPlanTask::whereIn('study_plan_id', $planIds)->count();

            $avgQuizScore = StudyQuiz::where('student_id', $id)
                ->where('status', 'completed')
                ->avg('score');

            $topicPerformance = DB::table('student_topic_performance')
                ->join('topics', 'student_topic_performance.topic_id', '=', 'topics.id')
                ->where('student_topic_performance.student_id', $id)
                ->select('topics.id', 'topics.topic_name', 'student_topic_performance.mastery_score')
                ->orderBy('student_topic_performance.mastery_score', 'desc')
                ->get();

            $strongest = $topicPerformance->take(5);
            $weakest = $topicPerformance->sortBy('mastery_score')->take(5);

            return response()->json([
                'student' => $student,
                'insights' => [
                    'total_plans' => $totalPlans,
                    'active_plans' => $activePlans,
                    'completed_tasks' => $completedTasks,
                    'missed_tasks' => $missedTasks,
                    'total_tasks' => $totalTasks,
                    'average_quiz_score' => round($avgQuizScore ?? 0, 1),
                    'strongest_topics' => $strongest,
                    'weakest_topics' => $weakest,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('StudyAdmin::studentInsights error: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch student insights'], 500);
        }
    }
}
