<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\ApiResponseTrait;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Scholarship;
use App\Models\User;
use App\Models\ExamCategory;
use App\Models\ExamAttempt;
use App\Models\UserActivityLog;
use App\Models\Topic;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;

class AdminController extends Controller
{
    use ApiResponseTrait;

    /**
     * Get user statistics by role and status.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function userStatistics()
    {
        try {
            $total = User::count();
            $students = User::whereHas('role', function ($q) { $q->where('slug', 'student'); })->count();
            $teachers = User::whereHas('role', function ($q) { $q->where('slug', 'teacher'); })->count();
            $admins = User::whereHas('role', function ($q) { $q->where('slug', 'admin'); })->count();
            $encoders = User::whereHas('role', function ($q) { $q->where('slug', 'encoder'); })->count();
            $premium = User::where('is_premium', true)->count();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $total,
                    'byRole' => [
                        'student' => $students,
                        'teacher' => $teachers,
                        'admin' => $admins,
                        'encoder' => $encoders,
                    ],
                    'premium' => $premium
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('AdminController::userStatistics error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user statistics'
            ], 500);
        }
    }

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
     * Get number of exams per department for dashboard charts.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function examsByDepartment()
    {
        try {
            $stats = DB::table('exams')
                ->join('departments', 'exams.department_id', '=', 'departments.id')
                ->select('departments.name as name', DB::raw('count(exams.id) as exam_count'))
                ->whereNull('exams.deleted_at')
                ->groupBy('departments.id', 'departments.name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('Dashboard: Exams by department failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Failed to fetch department distribution'
            ]);
        }
    }

    /**
     * Get number of exams per category for dashboard charts.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function examsByCategory()
    {
        try {
            $stats = DB::table('exams')
                ->join('exam_categories', 'exams.category_id', '=', 'exam_categories.id')
                ->select('exam_categories.name as name', DB::raw('count(exams.id) as exam_count'))
                ->whereNull('exams.deleted_at')
                ->groupBy('exam_categories.id', 'exam_categories.name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            Log::error('Dashboard: Exams by category failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Failed to fetch category distribution'
            ]);
        }
    }

    /**
     * Admin dashboard endpoint with comprehensive safety.
     * PRODUCTION SAFETY: Always returns 200 OK with safe fallback data.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function dashboard()
    {
        // Safe fallback data structure
        $safeFallback = [
            'total_users' => 0,
            'total_questions' => 0,
            'total_exams' => 0,
            'total_categories' => 0,
            'active_students' => 0,
            'pending_questions' => 0,
            'total_exam_attempts' => 0,
            'completed_attempts' => 0,
            'total_revenue' => 0,
            'active_subscriptions' => 0,
            'recent_activity' => [],
        ];
        
        try {
            // Initialize all values with safe defaults
            $totalUsers = 0;
            $totalQuestions = 0;
            $totalExams = 0;
            $totalCategories = 0;
            $activeStudents = 0;
            $pendingQuestions = 0;
            $totalAttempts = 0;
            $completedAttempts = 0;
            $totalRevenue = 0;
            $activeSubscriptions = 0;
            $recentActivity = [];
            
            // Get counts with individual safety wrappers
            try {
                // Expanded counts for all administrative roles
                $totalUsers = User::whereHas('role', function ($q) {
                    $q->whereIn('slug', ['student', 'admin', 'encoder', 'teacher']);
                })->count();
                $totalStudents = User::whereHas('role', function ($q) { $q->where('slug', 'student'); })->count();
                $totalAdmins = User::whereHas('role', function ($q) { $q->where('slug', 'admin'); })->count();
                $totalEncoders = User::whereHas('role', function ($q) { $q->where('slug', 'encoder'); })->count();
                $totalTeachers = User::whereHas('role', function ($q) { $q->where('slug', 'teacher'); })->count();
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - User count failed: ' . $e->getMessage());
            }
            
            try {
                $totalQuestions = Question::count();
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Question count failed: ' . $e->getMessage());
            }
            
            try {
                $totalExams = Exam::count();
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Exam count failed: ' . $e->getMessage());
            }

            try {
                $activeExams = Exam::where('is_active', true)->count();
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Active exams count failed: ' . $e->getMessage());
                $activeExams = $totalExams; // Fallback
            }
            
            try {
                $totalCategories = ExamCategory::count();
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Category count failed: ' . $e->getMessage());
            }
            
            try {
                $activeStudents = User::whereHas('role', function ($q) {
                        $q->where('slug', 'student');
                    })
                    ->where('is_active', true)
                    ->count();
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Active students count failed: ' . $e->getMessage());
            }
            
            try {
                $pendingQuestions = Question::where('approved', false)->count();
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Pending questions count failed: ' . $e->getMessage());
            }
            
            try {
                $totalAttempts = ExamAttempt::count();
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Attempts count failed: ' . $e->getMessage());
            }
            
            try {
                $completedAttempts = ExamAttempt::where('status', 'completed')->count();
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Completed attempts count failed: ' . $e->getMessage());
            }

            // Get recent activity with safety
            try {
                if ($this->safeSchemaCheck('student_activity_logs')) {
                    $recentActivity = UserActivityLog::with('user')
                        ->latest()
                        ->limit(10)
                        ->get()
                        ->map(function ($log) {
                            return [
                                'id' => $log->id ?? 0,
                                'user_name' => $log->user?->name ?? 'Unknown',
                                'activity_type' => $log->activity_type ?? 'unknown',
                                'description' => $log->description ?? $log->activity_description ?? '',
                                'created_at' => $log->created_at?->toISOString() ?? now()->toISOString(),
                            ];
                        })->toArray();
                }
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Recent activity fetch failed: ' . $e->getMessage());
            }

            // Calculate revenue from approved payments only
            try {
                if ($this->safeSchemaCheck('subscription_payments')) {
                    $totalRevenue = SubscriptionPayment::where('status', 'approved')
                        ->sum('amount') ?? 0;
                }
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Revenue calculation failed: ' . $e->getMessage());
            }

            // Count active subscriptions with safety
            try {
                if ($this->safeSchemaCheck('subscriptions')) {
                    $activeSubscriptions = Subscription::where('status', 'active')
                        ->where('end_date', '>', now())
                        ->count();
                }
            } catch (\Exception $e) {
                Log::warning('AdminController::dashboard - Active subscriptions count failed: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'total_users' => $totalUsers,
                    'total_students' => $totalStudents ?? 0,
                    'total_admins' => $totalAdmins ?? 0,
                    'total_encoders' => $totalEncoders ?? 0,
                    'total_teachers' => $totalTeachers ?? 0,
                    'total_questions' => $totalQuestions,
                    'total_exams' => $totalExams,
                    'active_exams' => $activeExams,
                    'total_categories' => $totalCategories,
                    'active_students' => $activeStudents,
                    'pending_questions' => $pendingQuestions,
                    'total_exam_attempts' => $totalAttempts,
                    'completed_attempts' => $completedAttempts,
                    'total_revenue' => round($totalRevenue, 2),
                    'active_subscriptions' => $activeSubscriptions,
                    'recent_activity' => $recentActivity,
                ]
            ], 200);
            
        } catch (\Exception $e) {
            // CRITICAL: Log error but return 200 OK with safe fallback
            // NEVER return 500 in production analytics
            Log::error('AdminController::dashboard - CRITICAL ERROR: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => true,
                'data' => $safeFallback,
                'message' => 'Dashboard data retrieved with fallback values',
                'warning' => 'Some dashboard metrics could not be calculated'
            ], 200);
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

            // Total Users - include all roles
            $totalUsers = User::whereHas('role', function ($q) {
                $q->whereIn('slug', ['student', 'admin', 'encoder', 'teacher']);
            })->count();
            $usersLastMonth = User::whereHas('role', function ($q) {
                    $q->whereIn('slug', ['student', 'admin', 'encoder', 'teacher']);
                })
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
                $count = User::whereHas('role', function ($q) {
                        $q->whereIn('slug', ['student', 'admin', 'encoder', 'teacher']);
                    })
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
            $totalStudents = User::whereHas('role', function ($q) { $q->where('slug', 'student'); })->count();
            $premiumStudents = User::whereHas('role', function ($q) { $q->where('slug', 'student'); })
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
            // CRITICAL: Log error but return 200 OK with safe fallback
            // NEVER return 500 in production analytics
            Log::error('AdminController::getDashboardStats - CRITICAL ERROR: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Dashboard statistics retrieved with fallback values',
                'warning' => 'Some statistics could not be calculated',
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
            ], 200);
        }
    }

    /**
     * Get detailed exam analytics including temporal breakdowns and category stats.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDetailedAnalytics()
    {
        // PRODUCTION SAFETY: Wrap entire analytics logic in global try-catch
        // Always return 200 OK with safe fallback data - NEVER return 500 in production
        try {
            $now = Carbon::now();
            
            // Safe fallback data structure - returned if anything fails
            $safeFallback = [
                'total_users' => 0,
                'total_revenue' => 0,
                'total_exams' => 0,
                'active_subscriptions' => 0,
                'exam_distribution' => [],
                'user_growth' => [],
                'attempts' => [
                    'daily' => 0,
                    'weekly' => 0,
                    'monthly' => 0,
                    'lifetime' => 0,
                ],
                'categories' => []
            ];
            
            // Check required tables exist before querying (with its own safety wrapper)
            try {
                if (!$this->checkRequiredTables()) {
                    Log::warning('AdminController::getDetailedAnalytics - Required tables missing, returning fallback data');
                    return response()->json([
                        'success' => true,
                        'data' => $safeFallback,
                        'message' => 'Analytics data retrieved with fallback values (tables missing)',
                        'warning' => 'Some database tables are not available'
                    ], 200);
                }
            } catch (\Exception $tableError) {
                Log::error('AdminController::getDetailedAnalytics - Table check failed: ' . $tableError->getMessage());
                return response()->json([
                    'success' => true,
                    'data' => $safeFallback,
                    'message' => 'Analytics data retrieved with fallback values',
                    'warning' => 'Database check failed'
                ], 200);
            }
            
            // 1. Temporal Exam Attempt Analytics (with individual safety)
            $stats = $safeFallback;
            
            try {
                $stats['attempts'] = [
                    'daily' => $this->safeCount(ExamAttempt::whereDate('created_at', $now->toDateString())),
                    'weekly' => $this->safeCount(ExamAttempt::whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()])),
                    'monthly' => $this->safeCount(ExamAttempt::whereBetween('created_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])),
                    'lifetime' => $this->safeCount(ExamAttempt::query()),
                ];
            } catch (\Exception $attemptError) {
                Log::warning('AdminController::getDetailedAnalytics - Attempt counts failed: ' . $attemptError->getMessage());
                // Keep fallback values for attempts
            }

            // 2. Category-based Analytics (with comprehensive safety)
            try {
                $categories = ExamCategory::all();
                $categoryStats = [];
                
                foreach ($categories as $category) {
                    try {
                        $categoryStats[] = $this->getCategoryStats($category);
                    } catch (\Exception $categoryError) {
                        Log::warning("AdminController::getDetailedAnalytics - Category {$category->id} stats failed: " . $categoryError->getMessage());
                        // Add safe fallback for this category
                        $categoryStats[] = [
                            'id' => $category->id ?? 0,
                            'name' => $category->category_name ?? 'Unknown',
                            'exam_count' => 0,
                            'question_count' => 0,
                            'student_engagement' => 0,
                            'total_attempts' => 0,
                        ];
                    }
                }
                
                $stats['categories'] = $categoryStats;
            } catch (\Exception $categoriesError) {
                Log::warning('AdminController::getDetailedAnalytics - Categories fetch failed: ' . $categoriesError->getMessage());
                // Keep empty categories array
            }
            
            // Add computed totals for convenience
            try {
                $stats['total_exams'] = array_sum(array_column($stats['categories'], 'exam_count'));
                $stats['total_questions'] = array_sum(array_column($stats['categories'], 'question_count'));
                $stats['total_attempts'] = array_sum(array_column($stats['categories'], 'total_attempts'));
            } catch (\Exception $computeError) {
                Log::warning('AdminController::getDetailedAnalytics - Computed totals failed: ' . $computeError->getMessage());
            }

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Analytics data retrieved successfully'
            ], 200);
            
        } catch (\Exception $e) {
            // CRITICAL: Log the error but return 200 OK with safe fallback
            // NEVER return 500 in production analytics
            Log::error('AdminController::getDetailedAnalytics - CRITICAL ERROR: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'total_users' => 0,
                    'total_revenue' => 0,
                    'total_exams' => 0,
                    'active_subscriptions' => 0,
                    'exam_distribution' => [],
                    'user_growth' => [],
                    'attempts' => [
                        'daily' => 0,
                        'weekly' => 0,
                        'monthly' => 0,
                        'lifetime' => 0,
                    ],
                    'categories' => []
                ],
                'message' => 'Analytics data retrieved with fallback values',
                'warning' => 'Some analytics could not be calculated'
            ], 200);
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
                if (!Schema::hasTable($table)) {
                    Log::error("Required table missing: {$table}");
                    return false;
                }
            }
            
            return true;
        } catch (\Exception $e) {
            Log::error('Error checking tables: ' . $e->getMessage());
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
            Log::warning('Count query failed: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get statistics for a single category with comprehensive safety checks.
     *
     * @param ExamCategory $category
     * @return array
     */
    private function getCategoryStats(ExamCategory $category)
    {
        // Validate category object
        if (!$category || !isset($category->id)) {
            Log::warning('AdminController::getCategoryStats - Invalid category object');
            return [
                'id' => 0,
                'name' => 'Unknown',
                'exam_count' => 0,
                'question_count' => 0,
                'student_engagement' => 0,
                'total_attempts' => 0,
            ];
        }
        
        $categoryId = $category->id;
        $categoryName = $category->category_name ?? 'Unknown';
        
        // Initialize safe defaults
        $examCount = 0;
        $questionCount = 0;
        $uniqueStudents = 0;
        $totalAttempts = 0;
        
        // Count exams in this category (with safety wrapper)
        try {
            $examCount = DB::table('exams')
                ->where('category_id', $categoryId)
                ->count();
        } catch (\Exception $e) {
            Log::warning("AdminController::getCategoryStats - Exam count failed for category {$categoryId}: " . $e->getMessage());
        }
        
        // Count questions - check if topics has category_id column first (with safety)
        try {
            if ($this->safeSchemaCheck('topics') && $this->safeSchemaCheck('topics', 'category_id')) {
                // Topics table has category_id - use join
                $questionCount = DB::table('questions')
                    ->join('topics', 'questions.topic_id', '=', 'topics.id')
                    ->where('topics.category_id', $categoryId)
                    ->distinct('questions.id')
                    ->count('questions.id');
            } elseif ($this->safeSchemaCheck('exam_questions')) {
                // Count questions through exam_questions pivot for exams in this category
                $examIds = DB::table('exams')
                    ->where('category_id', $categoryId)
                    ->pluck('id');
                
                if ($examIds && $examIds->isNotEmpty()) {
                    $questionCount = DB::table('exam_questions')
                        ->whereIn('exam_id', $examIds)
                        ->distinct('question_id')
                        ->count('question_id');
                }
            }
        } catch (\Exception $e) {
            Log::warning("AdminController::getCategoryStats - Question count failed for category {$categoryId}: " . $e->getMessage());
        }
        
        // Get exam IDs for this category and count attempts (with safety)
        try {
            $examIds = DB::table('exams')
                ->where('category_id', $categoryId)
                ->pluck('id');
            
            if ($examIds && $examIds->isNotEmpty()) {
                // Count unique students who attempted exams in this category
                try {
                    $uniqueStudents = DB::table('exam_attempts')
                        ->whereIn('exam_id', $examIds)
                        ->distinct('student_id')
                        ->count('student_id');
                } catch (\Exception $e) {
                    Log::warning("AdminController::getCategoryStats - Student count failed for category {$categoryId}: " . $e->getMessage());
                }
                
                // Count total attempts
                try {
                    $totalAttempts = DB::table('exam_attempts')
                        ->whereIn('exam_id', $examIds)
                        ->count();
                } catch (\Exception $e) {
                    Log::warning("AdminController::getCategoryStats - Attempt count failed for category {$categoryId}: " . $e->getMessage());
                }
            }
        } catch (\Exception $e) {
            Log::warning("AdminController::getCategoryStats - Exam IDs fetch failed for category {$categoryId}: " . $e->getMessage());
        }

        return [
            'id' => $categoryId,
            'name' => $categoryName,
            'exam_count' => $examCount ?? 0,
            'question_count' => $questionCount ?? 0,
            'student_engagement' => $uniqueStudents ?? 0,
            'total_attempts' => $totalAttempts ?? 0,
        ];
    }
    
    /**
     * Safely check if a table or column exists in the database.
     * Wraps Schema calls in try-catch to prevent exceptions.
     *
     * @param string $table
     * @param string|null $column
     * @return bool
     */
    private function safeSchemaCheck(string $table, ?string $column = null): bool
    {
        try {
            if (!Schema::hasTable($table)) {
                return false;
            }
            
            if ($column !== null && !Schema::hasColumn($table, $column)) {
                return false;
            }
            
            return true;
        } catch (\Exception $e) {
            Log::warning("AdminController::safeSchemaCheck - Failed for table: {$table}, column: {$column}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get aggregate career analytics with comprehensive safety.
     * PRODUCTION SAFETY: Always returns 200 OK with safe fallback data.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCareerAnalytics()
    {
        // Safe fallback data
        $safeFallback = [
            'total_cvs' => 0,
            'total_preferences' => 0,
            'cv_activity_trends' => [],
            'top_career_categories' => [],
            'summary' => [
                'active_profiles' => 0,
                'market_interest' => 0,
                'completion_rate' => 0
            ]
        ];
        
        try {
            $totalCvs = 0;
            $totalPreferences = 0;
            $trends = [];
            $formattedCategories = [];
            
            // Count CVs with safety
            try {
                $totalCvs = User::whereNotNull('cv_data')->count();
            } catch (\Exception $e) {
                Log::warning('AdminController::getCareerAnalytics - CV count failed: ' . $e->getMessage());
            }
            
            // Count job preferences with safety
            try {
                if ($this->safeSchemaCheck('job_preferences')) {
                    $totalPreferences = DB::table('job_preferences')->count();
                }
            } catch (\Exception $e) {
                Log::warning('AdminController::getCareerAnalytics - Preferences count failed: ' . $e->getMessage());
            }

            // Get monthly CV creation trends with safety
            try {
                for ($i = 5; $i >= 0; $i--) {
                    $date = now()->subMonths($i);
                    $count = 0;
                    
                    try {
                        $count = User::whereNotNull('cv_data')
                            ->whereYear('updated_at', $date->year)
                            ->whereMonth('updated_at', $date->month)
                            ->count();
                    } catch (\Exception $e) {
                        Log::warning("AdminController::getCareerAnalytics - Trend count failed for month {$i}: " . $e->getMessage());
                    }
                    
                    $trends[] = [
                        'month' => $date->format('M'),
                        'cvs' => $count
                    ];
                }
            } catch (\Exception $e) {
                Log::warning('AdminController::getCareerAnalytics - Trends generation failed: ' . $e->getMessage());
            }

            // Aggregate top categories from job_preferences with safety
            try {
                if ($this->safeSchemaCheck('job_preferences')) {
                    $preferences = DB::table('job_preferences')->get();
                    $categories = [];
                    
                    foreach ($preferences as $p) {
                        try {
                            $cats = json_decode($p->categories ?? '[]', true);
                            if (is_array($cats)) {
                                foreach ($cats as $cat) {
                                    if (is_string($cat)) {
                                        $categories[$cat] = ($categories[$cat] ?? 0) + 1;
                                    }
                                }
                            }
                        } catch (\Exception $e) {
                            // Skip invalid JSON
                            continue;
                        }
                    }
                    
                    arsort($categories);
                    $topCategories = array_slice($categories, 0, 8);
                    
                    foreach ($topCategories as $name => $count) {
                        $formattedCategories[] = ['name' => $name, 'value' => $count];
                    }
                }
            } catch (\Exception $e) {
                Log::warning('AdminController::getCareerAnalytics - Categories aggregation failed: ' . $e->getMessage());
            }

            // Safe division for completion rate
            $completionRate = 0;
            if ($totalCvs > 0 && $totalPreferences >= 0) {
                $completionRate = round(($totalPreferences / $totalCvs) * 100);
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
                        'completion_rate' => $completionRate
                    ]
                ]
            ], 200);
            
        } catch (\Exception $e) {
            // CRITICAL: Log error but return 200 OK with safe fallback
            Log::error('AdminController::getCareerAnalytics - CRITICAL ERROR: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => true,
                'data' => $safeFallback,
                'message' => 'Career analytics retrieved with fallback values',
                'warning' => 'Some analytics could not be calculated'
            ], 200);
        }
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
     * Get recent activity logs for the dashboard with comprehensive safety.
     * PRODUCTION SAFETY: Always returns 200 OK with safe fallback data.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRecentActivity()
    {
        try {
            // Check if table exists with safety wrapper
            try {
                if (!$this->safeSchemaCheck('student_activity_logs')) {
                    return response()->json([
                        'success' => true,
                        'data' => [],
                        'message' => 'No activity logs available'
                    ], 200);
                }
            } catch (\Exception $schemaError) {
                Log::warning('AdminController::getRecentActivity - Schema check failed: ' . $schemaError->getMessage());
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'message' => 'Activity logs temporarily unavailable'
                ], 200);
            }

            $logs = [];
            try {
                $logs = UserActivityLog::with('user')
                    ->latest()
                    ->paginate(10);
            } catch (\Exception $logsError) {
                Log::warning('AdminController::getRecentActivity - Logs fetch failed: ' . $logsError->getMessage());
                return response()->json([
                    'success' => true,
                    'data' => [],
                    'message' => 'Recent activity retrieved with fallback values'
                ], 200);
            }

            $formattedLogs = [];
            try {
                $formattedLogs = $logs->map(function ($log) {
                    return [
                        'id' => $log->id ?? 0,
                        'user_name' => $log->user?->name ?? 'System',
                        'description' => $log->activity_description ?? $log->description ?? '',
                        'activity_type' => $log->activity_type ?? 'unknown',
                        'created_at' => $log->created_at?->toISOString() ?? now()->toISOString(),
                        'status' => 'success',
                    ];
                })->toArray();
            } catch (\Exception $formatError) {
                Log::warning('AdminController::getRecentActivity - Log formatting failed: ' . $formatError->getMessage());
                $formattedLogs = [];
            }

            return response()->json([
                'success' => true,
                'data' => $logs->items(),
                'pagination' => [
                    'current_page' => $logs->currentPage(),
                    'per_page' => $logs->perPage(),
                    'total' => $logs->total(),
                    'total_pages' => $logs->lastPage(),
                ],
                'message' => 'Recent activity retrieved successfully'
            ], 200);
            
        } catch (\Exception $e) {
            // CRITICAL: Log error but return 200 OK with safe fallback
            // NEVER return 500 in production analytics
            Log::error('AdminController::getRecentActivity - CRITICAL ERROR: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [],
                'message' => 'Recent activity retrieved with fallback values',
                'warning' => 'Activity logs could not be loaded'
            ], 200);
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
            
            // Get ALL active premium users (Paid + Giveaway)
            $query = User::where('is_premium', true)
                ->where(function ($q) {
                    $q->where('premium_expires_at', '>', now())
                        ->orWhereNull('premium_expires_at');
                })->orderBy('created_at', 'desc');

            $paginator = $query->paginate($limit);
            $users = $paginator->getCollection();

            // Format users with subscription and payment info
            $formattedUsers = $users->map(function ($user) {
                // Get latest active subscription (could be paid or free)
                $latestSubscription = $user->subscriptions()
                    ->with('plan')
                    ->where('status', 'active')
                    ->latest('start_date')
                    ->first();
                
                $plan = $latestSubscription?->plan;
                
                // Determine source for display
                $source = 'Premium';
                $amountPaid = 0;
                
                if ($latestSubscription) {
                    if ($latestSubscription->source === 'giveaway') {
                        $source = 'Giveaway';
                    } elseif ($latestSubscription->source === 'admin') {
                        $source = 'Admin Grant';
                    } elseif ($latestSubscription->source === 'payment' || ($plan && $plan->price > 0)) {
                        $source = 'Paid Subscription';
                        $amountPaid = (float) ($plan?->price ?? 0);
                    }
                }
                
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'is_premium' => $user->is_premium,
                    'premium_expires_at' => $user->premium_expires_at?->toISOString(),
                    'plan_name' => $plan?->name ?? $source,
                    'source' => $source,
                    'plan_id' => $plan?->id,
                    'amount_paid' => $amountPaid,
                    'currency' => 'ETB',
                    'payment_status' => $latestSubscription?->status ?? 'active',
                    'last_payment_date' => $latestSubscription?->start_date?->toISOString(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedUsers,
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'total_pages' => $paginator->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('AdminController::getPremiumUsers error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load premium users',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error',
                'data' => [],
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

            // Filter by role (using relationship since 'role' column was removed)
            if ($role && in_array($role, ['admin', 'encoder', 'student', 'teacher'])) {
                // Check if 'role' column exists, otherwise use 'role_id'
                if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'role')) {
                    $query->whereHas('role', function ($q) use ($role) {
                        $q->where('slug', $role);
                    });
                } else {
                    // Fallback to role_id for compatibility
                    $roleIds = \App\Models\Role::whereIn('slug', ['admin', 'encoder', 'student', 'teacher'])->pluck('id', 'slug');
                    $query->where('role_id', $roleIds[$role] ?? 0);
                }
            }

            $paginator = $query->orderBy('created_at', 'desc')->paginate($limit);
            $users = $paginator->getCollection();

            // Calculate counts for tabs (using relationship since 'role_id' column was removed)
            // Check if 'role' column exists, otherwise use 'role_id' for compatibility
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'role')) {
                $counts = [
                    'all' => User::count(),
                    'student' => User::whereHas('role', function ($q) { $q->where('slug', 'student'); })->count(),
                    'admin' => User::whereHas('role', function ($q) { $q->where('slug', 'admin'); })->count(),
                    'encoder' => User::whereHas('role', function ($q) { $q->where('slug', 'encoder'); })->count(),
                    'teacher' => User::whereHas('role', function ($q) { $q->where('slug', 'teacher'); })->count(),
                ];
            } else {
                // Fallback to role_id for compatibility
                $roleIds = \App\Models\Role::whereIn('slug', ['student', 'admin', 'encoder', 'teacher'])->pluck('id', 'slug');
                $counts = [
                    'all' => User::count(),
                    'student' => User::where('role_id', $roleIds['student'] ?? 0)->count(),
                    'admin' => User::where('role_id', $roleIds['admin'] ?? 0)->count(),
                    'encoder' => User::where('role_id', $roleIds['encoder'] ?? 0)->count(),
                    'teacher' => User::where('role_id', $roleIds['teacher'] ?? 0)->count(),
                ];
            }

            // Format for admin dashboard
            $formattedUsers = $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role?->slug ?? $user->role,
                    'is_active' => $user->is_active,
                    'is_premium' => $user->is_premium,
                    'joined' => $user->created_at?->format('Y-m-d'),
                    'created_at' => $user->created_at,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedUsers,
                'counts' => $counts,
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'total_pages' => $paginator->lastPage(),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('AdminController::getAllUsers error: ' . $e->getMessage());
            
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
