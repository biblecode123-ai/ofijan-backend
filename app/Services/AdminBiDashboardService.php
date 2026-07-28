<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Models\University;
use App\Models\UserActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class AdminBiDashboardService
{
    /**
     * Cache dashboard analytics for 5 minutes to reduce DB load.
     */
    private const CACHE_TTL = 300;

    // ────────────────────────────────────────────────────────────
    //  SECTION 1: SYSTEM OVERVIEW
    // ────────────────────────────────────────────────────────────

    public function getSummary(): array
    {
        $cacheKey = 'bi_dashboard_summary';
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            $now = Carbon::now();
            $startOfMonth = $now->copy()->startOfMonth();

            $totalUsers = User::whereHas('role', fn($q) => $q->whereIn('slug', ['student', 'admin', 'encoder', 'teacher']))->count();
            $totalStudents = User::whereHas('role', fn($q) => $q->where('slug', 'student'))->count();
            $totalExams = Exam::count();
            $totalQuestions = Question::count();
            $totalAttempts = ExamAttempt::count();
            $completedAttempts = ExamAttempt::where('status', 'completed')->count();
            $premiumUsers = User::where('is_premium', true)->count();
            $activeSubscriptions = Subscription::where('status', 'active')->where('end_date', '>', $now)->count();
            $totalRevenue = SubscriptionPayment::where('status', 'approved')->sum('amount') ?? 0;
            $pendingRevenue = SubscriptionPayment::where('status', 'pending')->sum('amount') ?? 0;
            $totalCategories = ExamCategory::count();
            $activeExams = Exam::where('is_active', true)->count();
            $pendingQuestions = Question::where('approved', false)->count();

            // Monthly new users
            $monthlyNewUsers = User::whereHas('role', fn($q) => $q->whereIn('slug', ['student'])) 
                ->where('created_at', '>=', $startOfMonth)->count();

            // Monthly attempts
            $monthlyAttempts = ExamAttempt::where('created_at', '>=', $startOfMonth)->count();

            return [
                'total_users' => $totalUsers,
                'total_students' => $totalStudents,
                'total_exams' => $totalExams,
                'total_questions' => $totalQuestions,
                'total_attempts' => $totalAttempts,
                'completed_attempts' => $completedAttempts,
                'completion_rate' => $totalAttempts > 0 ? round(($completedAttempts / $totalAttempts) * 100, 1) : 0,
                'premium_users' => $premiumUsers,
                'active_subscriptions' => $activeSubscriptions,
                'total_revenue' => round((float) $totalRevenue, 2),
                'pending_revenue' => round((float) $pendingRevenue, 2),
                'total_categories' => $totalCategories,
                'active_exams' => $activeExams,
                'pending_questions' => $pendingQuestions,
                'monthly_new_users' => $monthlyNewUsers,
                'monthly_attempts' => $monthlyAttempts,
                'premium_conversion_rate' => $totalStudents > 0 ? round(($premiumUsers / $totalStudents) * 100, 1) : 0,
            ];
        });
    }

    // ────────────────────────────────────────────────────────────
    //  SECTION 2: EXAM INTELLIGENCE
    // ────────────────────────────────────────────────────────────

    public function getTopExams(int $limit = 10): array
    {
        $cacheKey = 'bi_top_exams_' . $limit;
        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($limit) {
            return ExamAttempt::select('exam_id', DB::raw('COUNT(*) as total_attempts'))
                ->with('exam.category', 'exam')
                ->groupBy('exam_id')
                ->orderByDesc('total_attempts')
                ->limit($limit)
                ->get()
                ->map(function ($row) {
                    $exam = $row->exam;
                    return [
                        'exam_id' => $row->exam_id,
                        'exam_title' => $exam?->exam_title ?? 'Deleted Exam',
                        'category_name' => $exam?->category?->name ?? ($exam?->category?->category_name ?? 'Unknown'),
                        'department_id' => $exam?->department_id,
                        'total_attempts' => (int) $row->total_attempts,
                        'is_active' => $exam?->is_active ?? false,
                    ];
                })
                ->values()
                ->toArray();
        });
    }

    public function getTopExamCategories(): array
    {
        $cacheKey = 'bi_top_categories';
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            return ExamCategory::withCount(['exams' => function ($q) {
                $q->withCount('examAttempts');
            }])
                ->get()
                ->map(function ($cat) {
                    $attempts = ExamAttempt::whereHas('exam', fn($q) => $q->where('category_id', $cat->id))->count();
                    $students = ExamAttempt::whereHas('exam', fn($q) => $q->where('category_id', $cat->id))
                        ->distinct('user_id')->count('user_id');
                    return [
                        'id' => $cat->id,
                        'name' => $cat->name ?? $cat->category_name ?? 'Unknown',
                        'slug' => $cat->slug,
                        'total_exams' => $cat->exams_count ?? 0,
                        'total_attempts' => $attempts,
                        'unique_students' => $students,
                    ];
                })
                ->sortByDesc('total_attempts')
                ->values()
                ->toArray();
        });
    }

    // ────────────────────────────────────────────────────────────
    //  SECTION 3: STUDENT ANALYTICS
    // ────────────────────────────────────────────────────────────

    public function getUserDistribution(): array
    {
        $cacheKey = 'bi_user_distribution';
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            $studentIds = User::whereHas('role', fn($q) => $q->where('slug', 'student'))->pluck('id');

            // Users by department (via dept_id FK -> departments table)
            $byDepartment = User::whereIn('id', $studentIds)
                ->join('departments', 'users.dept_id', '=', 'departments.id')
                ->select('departments.id as dept_id', 'departments.name as department_name', 'departments.abbreviation', DB::raw('COUNT(*) as total'))
                ->whereNotNull('users.dept_id')
                ->groupBy('departments.id', 'departments.name', 'departments.abbreviation')
                ->orderByDesc('total')
                ->limit(20)
                ->get()
                ->map(fn($row) => [
                    'dept_id' => (int) $row->dept_id,
                    'department' => $row->department_name,
                    'total_students' => (int) $row->total,
                ])
                ->toArray();

            // Users by university (from users.university string field)
            $byUniversity = User::whereIn('id', $studentIds)
                ->select('university', DB::raw('COUNT(*) as total'))
                ->whereNotNull('university')
                ->where('university', '!=', '')
                ->groupBy('university')
                ->orderByDesc('total')
                ->limit(20)
                ->get()
                ->map(fn($row) => [
                    'university' => $row->university,
                    'total_students' => (int) $row->total,
                ])
                ->toArray();

            // Users by university_id FK
            $byUniversityFk = User::whereIn('id', $studentIds)
                ->whereNotNull('university_id')
                ->select('university_id', DB::raw('COUNT(*) as total'))
                ->groupBy('university_id')
                ->orderByDesc('total')
                ->limit(20)
                ->get()
                ->map(function ($row) {
                    $uni = University::find($row->university_id);
                    return [
                        'university_id' => $row->university_id,
                        'university_name' => $uni?->name_en ?? $uni?->name ?? 'Unknown',
                        'total_students' => (int) $row->total,
                    ];
                })
                ->toArray();

            // User growth - get actual data from database grouped by month
            $userGrowth = User::whereIn('id', $studentIds)
                ->select(DB::raw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count'))
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get()
                ->map(function ($row) {
                    return [
                        'month' => $row->year . '-' . str_pad($row->month, 2, '0', STR_PAD_LEFT),
                        'label' => Carbon::create($row->year, $row->month, 1)->format('M Y'),
                        'count' => (int) $row->count,
                    ];
                })
                ->values()
                ->toArray();

            return [
                'by_department' => $byDepartment,
                'by_university' => $byUniversity,
                'by_university_fk' => $byUniversityFk,
                'user_growth' => $userGrowth,
                'total_students' => count($studentIds),
            ];
        });
    }

    public function getTopDepartments(): array
    {
        $cacheKey = 'bi_top_departments';
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            // Get departments from departments table via dept_id FK
            $departments = User::whereHas('role', fn($q) => $q->where('slug', 'student'))
                ->join('departments', 'users.dept_id', '=', 'departments.id')
                ->select('departments.id as dept_id', 'departments.name as department_name', 'departments.abbreviation', DB::raw('COUNT(*) as total_students'))
                ->whereNotNull('users.dept_id')
                ->groupBy('departments.id', 'departments.name', 'departments.abbreviation')
                ->orderByDesc('total_students')
                ->limit(20)
                ->get();

            $result = [];
            foreach ($departments as $dept) {
                $userIds = User::whereHas('role', fn($q) => $q->where('slug', 'student'))
                    ->where('dept_id', $dept->dept_id)
                    ->pluck('id');

                $attempts = ExamAttempt::whereIn('user_id', $userIds)->count();
                $activeUsers = User::whereIn('id', $userIds)->where('is_active', true)->count();
                $premiumUsers = User::whereIn('id', $userIds)->where('is_premium', true)->count();

                $result[] = [
                    'dept_id' => (int) $dept->dept_id,
                    'department' => $dept->department_name,
                    'total_students' => (int) $dept->total_students,
                    'total_attempts' => $attempts,
                    'active_users' => $activeUsers,
                    'premium_users' => $premiumUsers,
                ];
            }

            return $result;
        });
    }

    // ────────────────────────────────────────────────────────────
    //  SECTION 4: UNIVERSITY STATISTICS
    // ────────────────────────────────────────────────────────────

    public function getUniversityStatistics(): array
    {
        $cacheKey = 'bi_university_stats';
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            $studentIds = User::whereHas('role', fn($q) => $q->where('slug', 'student'));

            $universities = University::withCount(['users' => function ($q) {
                $q->whereHas('role', fn($r) => $r->where('slug', 'student'));
            }])
                ->having('users_count', '>', 0)
                ->orderByDesc('users_count')
                ->limit(30)
                ->get()
                ->map(function ($uni) {
                    $userIds = User::where('university_id', $uni->id)
                        ->whereHas('role', fn($q) => $q->where('slug', 'student'))
                        ->pluck('id');

                    $activeUsers = User::whereIn('id', $userIds)->where('is_active', true)->count();
                    $premiumUsers = User::whereIn('id', $userIds)->where('is_premium', true)->count();
                    $phoneAvailable = User::whereIn('id', $userIds)->whereNotNull('phone_number')->count();
                    $attempts = ExamAttempt::whereIn('user_id', $userIds)->count();

                    return [
                        'university_id' => $uni->id,
                        'name' => $uni->name_en ?? $uni->name ?? 'Unknown',
                        'type' => $uni->institution_type,
                        'total_users' => $uni->users_count,
                        'active_users' => $activeUsers,
                        'premium_users' => $premiumUsers,
                        'phone_available' => $phoneAvailable,
                        'total_attempts' => $attempts,
                    ];
                })
                ->toArray();

            // Also get from users.university string field
            $stringUniversities = User::whereHas('role', fn($q) => $q->where('slug', 'student'))
                ->select('university', DB::raw('COUNT(*) as total'))
                ->whereNotNull('university')
                ->where('university', '!=', '')
                ->groupBy('university')
                ->orderByDesc('total')
                ->limit(30)
                ->get()
                ->map(fn($row) => [
                    'name' => $row->university,
                    'total_users' => (int) $row->total,
                ])
                ->toArray();

            return [
                'by_relation' => $universities,
                'by_string' => $stringUniversities,
            ];
        });
    }

    // ────────────────────────────────────────────────────────────
    //  SECTION 5: REVENUE INTELLIGENCE
    // ────────────────────────────────────────────────────────────

    public function getRevenueAnalytics(): array
    {
        $cacheKey = 'bi_revenue_analytics';
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            $now = Carbon::now();
            $totalStudents = User::whereHas('role', fn($q) => $q->where('slug', 'student'))->count();
            $premiumUsers = User::where('is_premium', true)->count();
            $freeUsers = $totalStudents - $premiumUsers;

            // Current revenue from approved payments
            $currentRevenue = (float) SubscriptionPayment::where('status', 'approved')->sum('amount');

            // Monthly revenue for last 12 months
            $monthlyRevenue = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = $now->copy()->subMonths($i);
                $revenue = (float) SubscriptionPayment::where('status', 'approved')
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->sum('amount');
                $monthlyRevenue[] = [
                    'month' => $date->format('Y-m'),
                    'label' => $date->format('M Y'),
                    'revenue' => $revenue,
                ];
            }

            // Average subscription price
            $avgPrice = DB::table('plans')->avg('price') ?? 0;

            // Projected revenue: Current Premium Users × Subscription Price × Growth Rate
            $growthRate = 1.1; // 10% expected growth
            $projectedNextMonth = round($premiumUsers * $avgPrice * $growthRate, 2);

            // Revenue by plan
            $revenueByPlan = SubscriptionPayment::where('status', 'approved')
                ->join('plans', 'subscription_payments.plan_id', '=', 'plans.id')
                ->select('plans.name', DB::raw('COUNT(*) as count'), DB::raw('SUM(subscription_payments.amount) as total'))
                ->groupBy('plans.id', 'plans.name')
                ->get()
                ->map(fn($row) => [
                    'plan_name' => $row->name,
                    'count' => (int) $row->count,
                    'total' => (float) $row->total,
                ])
                ->toArray();

            // Pending payments (not yet approved)
            $pendingPayments = (float) SubscriptionPayment::where('status', 'pending')->sum('amount');

            return [
                'current_revenue' => round($currentRevenue, 2),
                'pending_revenue' => round($pendingPayments, 2),
                'monthly_revenue' => $monthlyRevenue,
                'total_students' => $totalStudents,
                'free_users' => $freeUsers,
                'premium_users' => $premiumUsers,
                'conversion_rate' => $totalStudents > 0 ? round(($premiumUsers / $totalStudents) * 100, 1) : 0,
                'avg_subscription_price' => round((float) $avgPrice, 2),
                'projected_next_month' => $projectedNextMonth,
                'revenue_by_plan' => $revenueByPlan,
            ];
        });
    }

    // ────────────────────────────────────────────────────────────
    //  SECTION 6: MARKETING ANALYTICS
    // ────────────────────────────────────────────────────────────

    public function getMarketingAnalytics(): array
    {
        $cacheKey = 'bi_marketing_analytics';
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'registration_source')) {
                return $this->getMockMarketingData();
            }

            $sources = User::whereHas('role', fn($q) => $q->where('slug', 'student'))
                ->select('registration_source',
                    DB::raw('COUNT(*) as total_users'),
                    DB::raw('SUM(CASE WHEN is_premium = 1 THEN 1 ELSE 0 END) as premium_users'))
                ->whereNotNull('registration_source')
                ->groupBy('registration_source')
                ->orderByDesc('total_users')
                ->get();

            if ($sources->isEmpty()) {
                return $this->getMockMarketingData();
            }

            $result = [];
            foreach ($sources as $source) {
                $conversionRate = $source->total_users > 0
                    ? round(($source->premium_users / $source->total_users) * 100, 1)
                    : 0;

                $result[] = [
                    'source' => $source->registration_source,
                    'total_users' => (int) $source->total_users,
                    'premium_users' => (int) $source->premium_users,
                    'conversion_rate' => $conversionRate,
                ];
            }

            return $result;
        });
    }

    private function getMockMarketingData(): array
    {
        return [
            ['source' => 'Organic', 'total_users' => 0, 'premium_users' => 0, 'conversion_rate' => 0],
            ['source' => 'Referral', 'total_users' => 0, 'premium_users' => 0, 'conversion_rate' => 0],
            ['source' => 'Telegram', 'total_users' => 0, 'premium_users' => 0, 'conversion_rate' => 0],
            ['source' => 'Google', 'total_users' => 0, 'premium_users' => 0, 'conversion_rate' => 0],
            ['source' => 'Facebook', 'total_users' => 0, 'premium_users' => 0, 'conversion_rate' => 0],
            ['source' => 'TikTok', 'total_users' => 0, 'premium_users' => 0, 'conversion_rate' => 0],
        ];
    }

    // ────────────────────────────────────────────────────────────
    //  SECTION 7: USER DIRECTORY
    // ────────────────────────────────────────────────────────────

    public function getUserDirectory(array $filters = [], int $page = 1, int $perPage = 20): array
    {
        $query = User::whereHas('role', fn($q) => $q->where('slug', 'student'))
            ->with('university');

        // Search by name or phone
        if (!empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        // Filter by university
        if (!empty($filters['university_id'])) {
            $query->where('university_id', $filters['university_id']);
        }
        if (!empty($filters['university'])) {
            $query->where('university', 'like', "%{$filters['university']}%");
        }

        // Filter by department (via dept_id FK)
        if (!empty($filters['department'])) {
            $query->whereHas('dept', function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['department']}%")
                  ->orWhere('abbreviation', 'like', "%{$filters['department']}%");
            });
        }

        // Filter by registration date range
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        // Filter by subscription type
        if (!empty($filters['subscription'])) {
            if ($filters['subscription'] === 'premium') {
                $query->where('is_premium', true);
            } elseif ($filters['subscription'] === 'free') {
                $query->where('is_premium', false);
            }
        }

        // Filter by registration source (marketing)
        if (!empty($filters['registration_source'])) {
            $query->where('registration_source', $filters['registration_source']);
        }

        $total = $query->count();
        $users = $query->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $result = $users->map(function ($user) {
            // Get last activity
            $lastActivity = null;
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable('student_activity_logs')) {
                    $log = UserActivityLog::where('student_id', $user->id)
                        ->latest()->first();
                    $lastActivity = $log?->created_at?->toISOString();
                }
            } catch (\Exception $e) {
                // Ignore
            }

            $lastAttempt = ExamAttempt::where('user_id', $user->id)
                ->latest()->first();

            // Load dept relationship if not already loaded
            if (!$user->relationLoaded('dept')) {
                $user->load('dept');
            }

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone_number,
                'dept_id' => $user->dept_id,
                'department' => $user->dept?->name,
                'university' => $user->university,
                'university_name' => $user->university?->name_en ?? $user->university?->name ?? $user->university,
                'registration_date' => $user->created_at?->toISOString(),
                'subscription_status' => $user->is_premium ? 'premium' : 'free',
                'premium_expires_at' => $user->premium_expires_at?->toISOString(),
                'is_active' => $user->is_active,
                'registration_source' => $user->registration_source,
                'last_activity_at' => $lastActivity,
                'last_attempt_at' => $lastAttempt?->created_at?->toISOString(),
                'total_attempts' => ExamAttempt::where('user_id', $user->id)->count(),
            ];
        });

        $lastPage = max(1, (int) ceil($total / $perPage));
        return [
            'data' => $result->toArray(),
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => $lastPage,
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => $lastPage,
            ],
        ];
    }

    // ────────────────────────────────────────────────────────────
    //  BONUS: GET ALL METRICS IN ONE CALL (for dashboard)
    // ────────────────────────────────────────────────────────────

    public function getAllMetrics(): array
    {
        return [
            'summary' => $this->getSummary(),
            'top_exams' => $this->getTopExams(),
            'top_categories' => $this->getTopExamCategories(),
            'top_departments' => $this->getTopDepartments(),
            'user_distribution' => $this->getUserDistribution(),
            'university_statistics' => $this->getUniversityStatistics(),
            'revenue' => $this->getRevenueAnalytics(),
            'marketing' => $this->getMarketingAnalytics(),
        ];
    }
}
