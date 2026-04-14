<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\ApiResponseTrait;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Scholarship;
use App\Models\User;
use App\Models\ExamCategory;
use App\Models\ExamAttempt;
use App\Models\StudentActivityLog;
use App\Models\Topic;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    use ApiResponseTrait;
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
            
            // Check required tables exist before querying
            if (!$this->checkRequiredTables()) {
                return $this->errorResponse('Required database tables are missing', 500);
            }
            
            // 1. Temporal Exam Attempt Analytics
            $stats = [
                'attempts' => [
                    'daily' => $this->safeCount(ExamAttempt::whereDate('created_at', $now->toDateString())),
                    'weekly' => $this->safeCount(ExamAttempt::whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()])),
                    'monthly' => $this->safeCount(ExamAttempt::whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])),
                    'lifetime' => $this->safeCount(ExamAttempt::query()),
                ],
                'categories' => []
            ];

            // 2. Category-based Analytics
            $categories = ExamCategory::all();
            
            foreach ($categories as $category) {
                try {
                    $categoryStats = $this->getCategoryStats($category);
                    $stats['categories'][] = $categoryStats;
                } catch (\Exception $e) {
                    \Log::warning("Failed to get stats for category {$category->id}: " . $e->getMessage());
                    // Continue with other categories even if one fails
                    $stats['categories'][] = [
                        'id' => $category->id,
                        'name' => $category->category_name,
                        'exam_count' => 0,
                        'question_count' => 0,
                        'student_engagement' => 0,
                        'total_attempts' => 0,
                        'error' => config('app.debug') ? $e->getMessage() : null,
                    ];
                }
            }

            return $this->successResponse($stats, 'Analytics data retrieved successfully');
            
        } catch (QueryException $e) {
            return $this->serverErrorResponse(
                'Database error while loading analytics',
                $e,
                'AdminController::getDetailedAnalytics'
            );
        } catch (\Exception $e) {
            return $this->serverErrorResponse(
                'Failed to load analytics data',
                $e,
                'AdminController::getDetailedAnalytics'
            );
        }
    }

    /**
     * Check if required database tables exist.
     *
     * @return bool
     */
    private function checkRequiredTables()
    {
        try {
            $requiredTables = ['exams', 'exam_attempts', 'exam_categories', 'questions'];
            
            foreach ($requiredTables as $table) {
                if (!\Schema::hasTable($table)) {
                    \Log::error("Required table missing: {$table}");
                    return false;
                }
            }
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Error checking tables: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Safely execute a count query.
     *
     * @param mixed $query
     * @return int
     */
    private function safeCount($query)
    {
        try {
            return $query->count();
        } catch (\Exception $e) {
            \Log::warning('Count query failed: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get statistics for a single category.
     *
     * @param ExamCategory $category
     * @return array
     */
    private function getCategoryStats(ExamCategory $category)
    {
        // Count exams in this category
        $examCount = \DB::table('exams')
            ->where('category_id', $category->id)
            ->count();
        
        // Count questions through topics (if topics table exists)
        $questionCount = 0;
        if (\Schema::hasTable('topics')) {
            $questionCount = \DB::table('questions')
                ->join('topics', 'questions.topic_id', '=', 'topics.id')
                ->where('topics.category_id', $category->id)
                ->distinct('questions.id')
                ->count('questions.id');
        } else {
            // Fallback: count questions directly if topics relationship doesn't exist
            $questionCount = Question::where('category_id', $category->id)->count();
        }
        
        // Get exam IDs for this category
        $examIds = \DB::table('exams')
            ->where('category_id', $category->id)
            ->pluck('id');
        
        // Count unique students who attempted exams in this category
        $uniqueStudents = 0;
        $totalAttempts = 0;
        
        if ($examIds->isNotEmpty()) {
            $uniqueStudents = \DB::table('exam_attempts')
                ->whereIn('exam_id', $examIds)
                ->distinct('student_id')
                ->count('student_id');

            $totalAttempts = \DB::table('exam_attempts')
                ->whereIn('exam_id', $examIds)
                ->count();
        }

        return [
            'id' => $category->id,
            'name' => $category->category_name,
            'exam_count' => $examCount,
            'question_count' => $questionCount,
            'student_engagement' => $uniqueStudents,
            'total_attempts' => $totalAttempts,
        ];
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
            // Check if table exists
            if (!Schema::hasTable('student_activity_logs')) {
                return $this->successResponse([], 'No activity logs available');
            }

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

            return $this->successResponse($formattedLogs, 'Recent activity retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse(
                'Failed to load recent activity',
                $e,
                'AdminController::getRecentActivity'
            );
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
