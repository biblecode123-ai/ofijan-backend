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
        try {
            // Get counts with null checks - strictly Students + Admins
            $totalUsers = User::whereIn('role', ['student', 'admin'])->count();
            $totalQuestions = Question::count();
            $totalExams = Exam::count();
            $totalCategories = ExamCategory::count();
            $activeStudents = User::where('role', 'student')->where('is_active', true)->count();
            $pendingQuestions = Question::where('approved', false)->count();
            $totalAttempts = ExamAttempt::count();
            $completedAttempts = ExamAttempt::where('status', 'completed')->count();

            // Get recent activity
            $recentActivity = StudentActivityLog::with('user')
                ->latest()
                ->limit(10)
                ->get()
                ->map(function ($log) {
                    return [
                        'id' => $log->id,
                        'user_name' => $log->user?->name ?? 'Unknown',
                        'activity_type' => $log->activity_type,
                        'description' => $log->description ?? $log->activity_description,
                        'created_at' => $log->created_at?->toISOString(),
                    ];
                });

            // Calculate revenue from approved payments only
            $totalRevenue = \App\Models\SubscriptionPayment::where('status', 'approved')
                ->sum('amount') ?? 0;

            $activeSubscriptions = \App\Models\Subscription::where('status', 'active')
                ->where('end_date', '>', now())
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_users' => $totalUsers,
                    'total_questions' => $totalQuestions,
                    'total_exams' => $totalExams,
                    'total_categories' => $totalCategories,
                    'active_students' => $activeStudents,
                    'pending_questions' => $pendingQuestions,
                    'total_exam_attempts' => $totalAttempts,
                    'completed_attempts' => $completedAttempts,
                    'total_revenue' => round($totalRevenue, 2),
                    'active_subscriptions' => $activeSubscriptions,
                    'recent_activity' => $recentActivity,
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('AdminController::dashboard error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard data',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error'
            ], 500);
        }
    }

    /**
     * Get dashboard statistics with percentage change vs last month.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDashboardStats()
    {
        try {
            $now = Carbon::now();
            $startOfThisMonth = $now->copy()->startOfMonth();
            $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
            $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

            // Total Users - strictly Students + Admins
            $totalUsers = User::whereIn('role', ['student', 'admin'])->count();
            $usersLastMonth = User::whereIn('role', ['student', 'admin'])
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                ->count();
            $usersPercentage = $this->calculatePercentageChange($usersLastMonth, $totalUsers - $usersLastMonth);

            // Total Questions
            $totalQuestions = Question::count();
            $questionsLastMonth = Question::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
            $questionsPercentage = $this->calculatePercentageChange($questionsLastMonth, $totalQuestions - $questionsLastMonth);

            // Active Exams
            $activeExams = Exam::where('is_active', true)->count();
            $examsLastMonth = Exam::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
            $examsPercentage = $this->calculatePercentageChange($examsLastMonth, $activeExams - $examsLastMonth);

            // Active Scholarships
            $activeScholarships = Scholarship::where('is_active', true)->count();
            $scholarshipsLastMonth = Scholarship::where('is_active', true)
                ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
            $scholarshipsPercentage = $this->calculatePercentageChange($scholarshipsLastMonth, $activeScholarships - $scholarshipsLastMonth);

            // Additional stats
            $userGrowth = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = $now->copy()->subMonths($i);
                $count = User::whereIn('role', ['student', 'admin'])
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count();
                $userGrowth[] = [
                    'date' => $date->format('Y-m'),
                    'count' => $count
                ];
            }

            // Exam completion rate
            $totalAttempts = ExamAttempt::count();
            $completedAttempts = ExamAttempt::where('status', 'completed')->count();
            $examCompletionRate = $totalAttempts > 0 ? round(($completedAttempts / $totalAttempts) * 100, 2) : 0;

            // Average score calculation
            $averageScore = ExamAttempt::where('status', 'completed')
                ->whereNotNull('score')
                ->avg('score') ?? 0;

            // Premium conversion rate
            $totalStudents = User::where('role', 'student')->count();
            $premiumStudents = User::where('role', 'student')
                ->where('is_premium', true)
                ->count();
            $premiumConversionRate = $totalStudents > 0 ? round(($premiumStudents / $totalStudents) * 100, 2) : 0;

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
                    'user_growth' => $userGrowth,
                    'exam_completion_rate' => $examCompletionRate,
                    'average_score' => round($averageScore, 2),
                    'premium_conversion_rate' => $premiumConversionRate,
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('AdminController::getDashboardStats error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard statistics',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error',
                'data' => [
                    'total_users' => ['count' => 0, 'percentage' => 0, 'vs_last_month' => '0%'],
                    'total_questions' => ['count' => 0, 'percentage' => 0, 'vs_last_month' => '0%'],
                    'active_exams' => ['count' => 0, 'percentage' => 0, 'vs_last_month' => '0%'],
                    'scholarships' => ['count' => 0, 'percentage' => 0, 'vs_last_month' => '0%'],
                    'user_growth' => [],
                    'exam_completion_rate' => 0,
                    'average_score' => 0,
                    'premium_conversion_rate' => 0,
                ]
            ], 500);
        }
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
        
        // Count questions - check if topics has category_id column first
        $questionCount = 0;
        if (\Schema::hasTable('topics') && \Schema::hasColumn('topics', 'category_id')) {
            // Topics table has category_id - use join
            $questionCount = \DB::table('questions')
                ->join('topics', 'questions.topic_id', '=', 'topics.id')
                ->where('topics.category_id', $category->id)
                ->distinct('questions.id')
                ->count('questions.id');
        } elseif (\Schema::hasTable('exam_questions')) {
            // Count questions through exam_questions pivot for exams in this category
            $examIds = \DB::table('exams')
                ->where('category_id', $category->id)
                ->pluck('id');
            
            if ($examIds->isNotEmpty()) {
                $questionCount = \DB::table('exam_questions')
                    ->whereIn('exam_id', $examIds)
                    ->distinct('question_id')
                    ->count('question_id');
            }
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
     * Only shows users with PAID subscriptions (plan price > 0).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPremiumUsers(Request $request)
    {
        try {
            // Validate pagination parameters
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 10);
            
            // Ensure valid pagination values
            $page = max(1, $page);
            $limit = min(max(1, $limit), 100); // Max 100 per page
            
            // Get users with PAID subscriptions only (plan price > 0)
            $query = User::whereHas('subscriptions', function ($q) {
                $q->where('status', 'active')
                  ->where('end_date', '>', now())
                  ->whereHas('plan', function ($pq) {
                      $pq->where('price', '>', 0);
                  });
            })->orderBy('created_at', 'desc');

            $total = $query->count();
            $users = $query->offset(($page - 1) * $limit)->limit($limit)->get();

            // Format users with subscription and payment info
            $formattedUsers = $users->map(function ($user) {
                // Get latest active paid subscription
                $latestSubscription = $user->subscriptions()
                    ->with('plan')
                    ->where('status', 'active')
                    ->where('end_date', '>', now())
                    ->whereHas('plan', function ($q) {
                        $q->where('price', '>', 0);
                    })
                    ->latest('start_date')
                    ->first();
                
                if (!$latestSubscription) {
                    return null;
                }
                
                $plan = $latestSubscription->plan;
                
                // Calculate billing cycle from plan duration
                $billingCycle = $this->calculateBillingCycle($plan?->duration_days);
                
                // Get payment info for this subscription period
                $payment = \DB::table('payments')
                    ->where('user_id', $user->id)
                    ->where('payment_status', 'completed')
                    ->whereBetween('paid_at', [
                        $latestSubscription->start_date->subDays(7),
                        $latestSubscription->start_date->addDays(7)
                    ])
                    ->orderBy('paid_at', 'desc')
                    ->first();
                
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'is_premium' => true,
                    'role' => $user->role,
                    'created_at' => $user->created_at,
                    'subscription' => [
                        'plan_name' => $plan?->name ?? 'N/A',
                        'amount_paid' => $payment ? number_format($payment->amount, 2) : number_format($plan?->price ?? 0, 2),
                        'billing_cycle' => $billingCycle,
                        'status' => $latestSubscription->status,
                        'expiry_date' => $latestSubscription->end_date?->format('Y-m-d'),
                        'start_date' => $latestSubscription->start_date,
                        'end_date' => $latestSubscription->end_date,
                    ],
                ];
            })->filter(); // Remove null values

            return response()->json([
                'success' => true,
                'data' => $formattedUsers->values(),
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $total,
                    'total_pages' => (int) ceil($total / $limit),
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('AdminController::getPremiumUsers error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load premium users',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error',
                'data' => [],
                'pagination' => [
                    'current_page' => 1,
                    'per_page' => 10,
                    'total' => 0,
                    'total_pages' => 0,
                ]
            ], 500);
        }
    }

    /**
     * Calculate billing cycle text from duration days.
     *
     * @param int|null $durationDays
     * @return string
     */
    private function calculateBillingCycle(?int $durationDays): string
    {
        if (!$durationDays) {
            return 'N/A';
        }
        
        if ($durationDays <= 7) {
            return 'Weekly';
        } elseif ($durationDays <= 31) {
            return 'Monthly';
        } elseif ($durationDays <= 95) {
            return 'Quarterly';
        } elseif ($durationDays <= 366) {
            return 'Yearly';
        } else {
            return $durationDays . ' Days';
        }
    }

    /**
     * Get all users for admin dashboard.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllUsers(Request $request)
    {
        try {
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 15);
            $search = $request->get('search', '');
            $role = $request->get('role', '');
            
            $page = max(1, $page);
            $limit = min(max(1, $limit), 100);

            $query = User::query();

            // Search by name or email
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            }

            // Filter by role
            if ($role && in_array($role, ['admin', 'encoder', 'student', 'teacher'])) {
                $query->where('role', $role);
            }

            $total = $query->count();
            $users = $query->orderBy('created_at', 'desc')
                ->offset(($page - 1) * $limit)
                ->limit($limit)
                ->get();

            // Format for admin dashboard
            $formattedUsers = $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'is_active' => $user->is_active,
                    'is_premium' => $user->is_premium,
                    'joined' => $user->created_at?->format('Y-m-d'),
                    'created_at' => $user->created_at,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedUsers,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $total,
                    'total_pages' => (int) ceil($total / $limit),
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('AdminController::getAllUsers error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load users',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error',
                'data' => [],
                'pagination' => [
                    'current_page' => 1,
                    'per_page' => 15,
                    'total' => 0,
                    'total_pages' => 0,
                ]
            ], 500);
        }
    }
}
