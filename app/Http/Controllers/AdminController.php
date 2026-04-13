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
use Illuminate\Support\Facades\DB;

use App\Models\SystemSetting;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Get platform settings.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSettings()
    {
        $settings = SystemSetting::all()->pluck('setting_value', 'setting_key');
        
        return response()->json($settings);
    }

    /**
     * Update platform settings.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateSettings(Request $request)
    {
        $settings = $request->all();
        
        foreach ($settings as $key => $value) {
            SystemSetting::updateOrCreate(
                ['setting_key' => $key],
                ['setting_value' => $value]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Settings updated successfully'
        ]);
    }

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
        // Fix: Remove status column check - use count of all questions instead
        $pendingQuestions = 0; // Placeholder until status column is added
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

        // Active Exams (all exams since deleted_at column doesn't exist)
        $activeExams = Exam::count();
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
     * Get detailed exam analytics including temporal breakdowns and category stats.
      *
      * @return \Illuminate\Http\JsonResponse
      */
    public function getDetailedAnalytics()
    {
        try {
            $now = Carbon::now();
            
            // 1. Temporal Exam Attempt Analytics
            $stats = [
                'attempts' => [
                    'daily' => ExamAttempt::whereDate('created_at', $now->toDateString())->count(),
                    'weekly' => ExamAttempt::whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()])->count(),
                    'monthly' => ExamAttempt::whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])->count(),
                    'lifetime' => ExamAttempt::count(),
                ],
                'categories' => []
            ];

            // 2. Category-based Analytics (FIXED - using topics instead of exam_id)
            $categories = ExamCategory::all();
            
            foreach ($categories as $category) {
                // Count exams in this category
                $examCount = \DB::table('exams')->where('category_id', $category->id)->count();
                
                // Count questions through topics in this category (FIXED - no more exam_id join)
                $questionCount = \DB::table('questions')
                    ->join('topics', 'questions.topic_id', '=', 'topics.id')
                    ->where('topics.category_id', $category->id)
                    ->distinct('questions.id')
                    ->count('questions.id');
                
                // Count unique students who attempted exams in this category
                $examIds = \DB::table('exams')->where('category_id', $category->id)->pluck('id');
                $uniqueStudents = \DB::table('exam_attempts')
                    ->whereIn('exam_id', $examIds)
                    ->distinct('student_id')
                    ->count('student_id');

                // Total attempts for this category
                $totalAttempts = \DB::table('exam_attempts')
                    ->whereIn('exam_id', $examIds)
                    ->count();

                $stats['categories'][] = [
                    'id' => $category->id,
                    'name' => $category->category_name,
                    'exam_count' => $examCount,
                    'question_count' => $questionCount,
                    'student_engagement' => $uniqueStudents,
                    'total_attempts' => $totalAttempts,
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            \Log::error('AdminController::getDetailedAnalytics error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load analytics data',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error'
            ], 500);
        }
    }

    /**
     * Get aggregate career analytics.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCareerAnalytics()
    {
        $totalCvs = User::whereNotNull('cv_data')->count();
        
        // Count job preferences entries as a proxy for engagement
        $totalPreferences = \DB::table('job_preferences')->count();

        // Get monthly CV creation trends
        $trends = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $count = User::whereNotNull('cv_data')
                ->whereYear('updated_at', $date->year)
                ->whereMonth('updated_at', $date->month)
                ->count();
            
            $trends[] = [
                'month' => $date->format('M'),
                'cvs' => $count
            ];
        }

        // Aggregate top categories from job_preferences
        $preferences = \DB::table('job_preferences')->get();
        $categories = [];
        foreach ($preferences as $p) {
            $cats = json_decode($p->categories ?? '[]', true);
            if (is_array($cats)) {
                foreach ($cats as $cat) {
                    $categories[$cat] = ($categories[$cat] ?? 0) + 1;
                }
            }
        }
        arsort($categories);
        $topCategories = array_slice($categories, 0, 8);
        $formattedCategories = [];
        foreach ($topCategories as $name => $count) {
            $formattedCategories[] = ['name' => $name, 'value' => $count];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'total_cvs' => $totalCvs,
                'total_preferences' => $totalPreferences,
                'cv_activity_trends' => $trends,
                'top_career_categories' => $formattedCategories,
                'summary' => [
                    'active_profiles' => $totalCvs,
                    'market_interest' => $totalPreferences,
                    'completion_rate' => $totalCvs > 0 ? round(($totalPreferences / $totalCvs) * 100) : 0
                ]
            ]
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
        try {
            $logs = StudentActivityLog::with('user')
                ->latest()
                ->limit(10)
                ->get();

            $formattedLogs = $logs->map(function ($log) {
                return [
                    'id' => $log->id,
                    'user_name' => $log->user->name ?? 'System',
                    'description' => $log->activity_description ?: $log->description,
                    'activity_type' => $log->activity_type,
                    'created_at' => $log->created_at->toISOString(),
                    'status' => 'success',
                ];
            });

            return response()->json($formattedLogs);
        } catch (\Exception $e) {
            \Log::error('AdminController::getRecentActivity error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load recent activity',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error'
            ], 500);
        }
    }

    /**
     * Get premium users for admin dashboard.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPremiumUsers(Request $request)
    {
        $query = User::where('is_premium', true)
            ->withoutGlobalScope(\Illuminate\Database\Eloquent\SoftDeletingScope::class)
            ->orderBy('created_at', 'desc');

        // Pagination
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);
        $offset = ($page - 1) * $limit;

        $total = $query->count();
        $users = $query->offset($offset)->limit($limit)->get();

        return response()->json([
            'success' => true,
            'data' => $users,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $limit,
                'total' => $total,
                'total_pages' => ceil($total / $limit),
            ]
        ]);
    }
}
