<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\StudentExamView;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function getDashboard(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->loadMissing(['department', 'university', 'role']);

        $departmentId = $user->department_id ?? ($user->department->id ?? null);

        $seenExamIds = StudentExamView::where('user_id', $user->id)
            ->pluck('exam_id')
            ->toArray();

        $availableExams = Exam::where(function ($q) use ($departmentId) {
            if ($departmentId) {
                $q->where('department_id', $departmentId)->orWhereNull('department_id');
            } else {
                $q->whereNull('department_id');
            }
        })->where('is_active', true)->get();

        $totalAvailableExams = $availableExams->count();

        $newExams = $availableExams->filter(function ($exam) use ($seenExamIds) {
            return !in_array($exam->id, $seenExamIds);
        })->values();

        $attempts = ExamAttempt::where('user_id', $user->id)
            ->with('exam')
            ->orderBy('created_at', 'desc')
            ->get();

        $completedAttempts = $attempts->filter(function ($attempt) {
            return in_array($attempt->status, ['completed', 'submitted']);
        });

        $totalCompletedAttempts = $completedAttempts->count();

        $totalQuestionsAnswered = $attempts->sum(function ($attempt) {
            return ($attempt->correct_answers ?? 0) + ($attempt->wrong_answers ?? 0) + ($attempt->skipped_answers ?? 0);
        });

        $scores = $completedAttempts->map(function ($attempt) {
            if (($attempt->total_questions ?? 0) > 0) {
                return (($attempt->correct_answers ?? 0) / $attempt->total_questions) * 100;
            }
            return $attempt->score ?? 0;
        })->filter(function ($score) {
            return $score >= 0 && $score <= 100;
        });

        $averageScore = $scores->count() > 0 ? round($scores->average(), 2) : 0;
        $bestScore = $scores->count() > 0 ? round($scores->max(), 2) : 0;

        $trend = $this->calculateTrend($completedAttempts);

        $firstName = explode(' ', $user->name)[0];
        $hour = now()->hour;
        $timeGreeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');

        if ($trend['status'] === 'improving' && $totalCompletedAttempts > 0) {
            $greeting = "{$timeGreeting}, {$firstName}! Your hard work is paying off. Keep going!";
        } elseif ($totalCompletedAttempts == 0) {
            $greeting = "Welcome to Ofijan, {$firstName}! Your learning journey starts here.";
        } else {
            $greeting = "{$timeGreeting}, {$firstName}! Welcome back to Ofijan. Let's continue making progress.";
        }

        $summary = "{$timeGreeting}, {$firstName}! You have {$newExams->count()} new examination" . ($newExams->count() != 1 ? 's' : '') . " to explore. Completed {$totalCompletedAttempts} examination" . ($totalCompletedAttempts != 1 ? 's' : '') . " with an average score of {$averageScore}%. Your learning journey is progressing well. Keep it up!";

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'department' => $user->department ? ['id' => $user->department->id, 'name' => $user->department->name] : null,
                    'university' => $user->university ? ['id' => $user->university->id, 'name' => $user->university->name] : null,
                    'is_premium' => method_exists($user, 'isPremium') ? $user->isPremium() : ($user->is_premium ?? false),
                ],
                'greeting' => $greeting,
                'summary' => $summary,
                'new_exams' => $newExams->map(function ($exam) {
                    return [
                        'id' => $exam->id,
                        'title' => $exam->exam_title ?? $exam->name,
                        'category' => $exam->category ? $exam->category->name : null,
                        'is_premium' => $exam->is_premium ?? false,
                        'created_at' => $exam->created_at,
                    ];
                })->values(),
                'new_exams_count' => $newExams->count(),
                'progress' => [
                    'total_available_exams' => $totalAvailableExams,
                    'total_exams_attempted' => $attempts->pluck('exam_id')->unique()->count(),
                    'total_completed_attempts' => $totalCompletedAttempts,
                    'total_questions_answered' => $totalQuestionsAnswered,
                    'average_score' => $averageScore,
                    'best_score' => $bestScore,
                ],
                'performance_trend' => $trend,
                'recent_attempts' => $completedAttempts->take(10)->map(function ($attempt) {
                    $score = ($attempt->total_questions ?? 0) > 0 ? round((($attempt->correct_answers ?? 0) / $attempt->total_questions) * 100, 2) : ($attempt->score ?? 0);
                    return [
                        'id' => $attempt->id,
                        'exam_id' => $attempt->exam_id,
                        'exam_name' => $attempt->exam ? ($attempt->exam->exam_title ?? $attempt->exam->name) : 'Unknown',
                        'score' => $score,
                        'completed_at' => $attempt->completed_at ?? $attempt->updated_at,
                    ];
                })->values(),
                'recommendations' => $this->generateRecommendations($newExams, $completedAttempts, $averageScore),
            ]
        ]);
    }

    private function calculateTrend($completedAttempts)
    {
        if ($completedAttempts->count() < 2) {
            return ['status' => 'insufficient_data', 'message' => 'Complete more exams to see your performance trend.', 'change' => 0];
        }
        $attemptsWithScores = $completedAttempts->filter(function ($a) { return ($a->total_questions ?? 0) > 0; })->values();
        if ($attemptsWithScores->count() < 2) {
            return ['status' => 'insufficient_data', 'message' => 'Complete more exams to see your performance trend.', 'change' => 0];
        }
        $mid = intdiv($attemptsWithScores->count(), 2);
        $recent = $attemptsWithScores->take($mid);
        $earlier = $attemptsWithScores->slice($mid);
        $recentAvg = $recent->avg(function ($a) { return (($a->correct_answers ?? 0) / $a->total_questions) * 100; });
        $earlierAvg = $earlier->avg(function ($a) { return (($a->correct_answers ?? 0) / $a->total_questions) * 100; });
        $change = round($recentAvg - $earlierAvg, 2);
        if ($change > 5) return ['status' => 'improving', 'message' => "Your average score increased by {$change}%. You are improving!", 'change' => $change];
        if ($change < -5) return ['status' => 'declining', 'message' => "Your recent performance has declined by " . abs($change) . "%. Review topics where you need more practice.", 'change' => $change];
        return ['status' => 'stable', 'message' => 'Your performance has been stable. Keep up the consistent practice!', 'change' => $change];
    }

    private function generateRecommendations($newExams, $completedAttempts, $averageScore)
    {
        $recs = [];
        if ($newExams->count() > 0) {
            $recs[] = ['type' => 'new_exams', 'message' => "You have {$newExams->count()} new examination" . ($newExams->count() != 1 ? 's' : '') . " available in your department.", 'priority' => 'high'];
        }
        if ($completedAttempts->count() == 0) {
            $recs[] = ['type' => 'start', 'message' => 'Start your first examination to begin tracking your progress.', 'priority' => 'high'];
        } elseif ($completedAttempts->count() > 0) {
            $first = $completedAttempts->first();
            if ($first && now()->diffInDays($first->created_at) > 7) {
                $recs[] = ['type' => 'practice', 'message' => 'You have not attempted an examination recently. Try one today.', 'priority' => 'medium'];
            }
        }
        if ($averageScore < 60 && $completedAttempts->count() > 0) {
            $recs[] = ['type' => 'improve', 'message' => 'Focus on reviewing explanations for questions you got wrong to improve your score.', 'priority' => 'high'];
        }
        return $recs;
    }

    public function markExamAsSeen(Request $request, $examId): JsonResponse
    {
        $user = $request->user();
        StudentExamView::firstOrCreate([
            'user_id' => $user->id,
            'exam_id' => $examId,
        ], ['viewed_at' => now()]);
        return response()->json(['success' => true, 'message' => 'Exam marked as seen']);
    }

    public function getNewExams(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->loadMissing(['department']);
        $departmentId = $user->department_id ?? ($user->department->id ?? null);
        $seenExamIds = StudentExamView::where('user_id', $user->id)->pluck('exam_id')->toArray();
        $newExams = Exam::with('category')
            ->where(function ($q) use ($departmentId) {
                if ($departmentId) {
                    $q->where('department_id', $departmentId)->orWhereNull('department_id');
                } else {
                    $q->whereNull('department_id');
                }
            })
            ->where('is_active', true)
            ->whereNotIn('id', $seenExamIds)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($exam) {
                return ['id' => $exam->id, 'title' => $exam->exam_title ?? $exam->name, 'category' => $exam->category ? $exam->category->name : null, 'is_premium' => $exam->is_premium ?? false, 'created_at' => $exam->created_at];
            });
        return response()->json(['success' => true, 'data' => ['new_exams' => $newExams, 'count' => $newExams->count()]]);
    }
}
