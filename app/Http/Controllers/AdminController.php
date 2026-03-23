<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Question;
use App\Models\Scholarship;
use App\Models\User;
use App\Models\ExamCategory;
use App\Models\ExamAttempt;
use App\Models\StudentActivityLog;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Admin dashboard endpoint.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalQuestions = Question::count();
        $totalExams = Exam::count();
        $totalCategories = ExamCategory::count();
        $activeStudents = User::where('role', 'student')->count();
        $pendingQuestions = Question::where('status', 'pending')->count();
        $totalAttempts = ExamAttempt::count();
        $completedAttempts = ExamAttempt::where('status', 'completed')->count();

        return response()->json([
            'total_users' => $totalUsers,
            'total_questions' => $totalQuestions,
            'total_exams' => $totalExams,
            'total_categories' => $totalCategories,
            'active_students' => $activeStudents,
            'pending_questions' => $pendingQuestions,
            'total_exam_attempts' => $totalAttempts,
            'completed_attempts' => $completedAttempts,
        ]);
    }

    /**
     * Get dashboard statistics with percentage change vs last month.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDashboardStats()
    {
        $now = Carbon::now();
        $startOfThisMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

        // Total Users
        $totalUsers = User::count();
        $usersLastMonth = User::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $usersPercentage = $this->calculatePercentageChange($usersLastMonth, $totalUsers - $usersLastMonth);

        // Total Questions
        $totalQuestions = Question::count();
        $questionsLastMonth = Question::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $questionsPercentage = $this->calculatePercentageChange($questionsLastMonth, $totalQuestions - $questionsLastMonth);

        // Active Exams (non-deleted exams)
        $activeExams = Exam::whereNull('deleted_at')->count();
        $examsLastMonth = Exam::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $examsPercentage = $this->calculatePercentageChange($examsLastMonth, $activeExams - $examsLastMonth);

        // Active Scholarships
        $activeScholarships = Scholarship::where('is_active', true)->count();
        $scholarshipsLastMonth = Scholarship::where('is_active', true)
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $scholarshipsPercentage = $this->calculatePercentageChange($scholarshipsLastMonth, $activeScholarships - $scholarshipsLastMonth);

        return response()->json([
            'success' => true,
            'data' => [
                'total_users' => [
                    'count' => $totalUsers,
                    'percentage' => $usersPercentage,
                    'vs_last_month' => $this->formatPercentage($usersPercentage),
                ],
                'total_questions' => [
                    'count' => $totalQuestions,
                    'percentage' => $questionsPercentage,
                    'vs_last_month' => $this->formatPercentage($questionsPercentage),
                ],
                'active_exams' => [
                    'count' => $activeExams,
                    'percentage' => $examsPercentage,
                    'vs_last_month' => $this->formatPercentage($examsPercentage),
                ],
                'scholarships' => [
                    'count' => $activeScholarships,
                    'percentage' => $scholarshipsPercentage,
                    'vs_last_month' => $this->formatPercentage($scholarshipsPercentage),
                ],
            ],
        ]);
    }

    /**
     * Calculate percentage change between last month and current month.
     *
     * @param  int  $lastMonthCount
     * @param  int  $currentMonthCount
     * @return float|int
     */
    private function calculatePercentageChange($lastMonthCount, $currentMonthCount)
    {
        if ($lastMonthCount == 0) {
            return $currentMonthCount > 0 ? 100 : 0;
        }

        return round((($currentMonthCount - $lastMonthCount) / $lastMonthCount) * 100, 2);
    }

    /**
     * Format percentage for display.
     *
     * @param  float|int  $percentage
     * @return string
     */
    private function formatPercentage($percentage)
    {
        $sign = $percentage >= 0 ? '+' : '';

        return $sign.number_format($percentage, 2).'%';
    }
    /**
     * Get recent activity logs for the dashboard.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRecentActivity()
    {
        $logs = StudentActivityLog::with('student')
            ->latest()
            ->limit(10)
            ->get();

        $formattedLogs = $logs->map(function ($log) {
            return [
                'id' => $log->id,
                'user_name' => $log->student->name ?? 'System',
                'description' => $log->activity_description ?: $log->description,
                'activity_type' => $log->activity_type,
                'created_at' => $log->created_at->toISOString(),
                'status' => 'success',
            ];
        });

        return response()->json($formattedLogs);
    }
}
