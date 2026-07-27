<?php

namespace App\Services;

use App\Models\Department;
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

    /**
     * Helper to query users by role(s) safely whether role is string column or role_id relation.
     * Uses users.role (fully qualified) to avoid ambiguous column errors in JOIN queries.
     */
    private function userRoleQuery(array $roles)
    {
        return User::where(function ($q) use ($roles) {
            // Check string column first (fully qualified to avoid ambiguous column in JOINs)
            $q->whereIn('users.role', $roles)
              ->orWhereExists(function ($sub) use ($roles) {
                  // Subquery: check via role_id FK -> roles table
                  $sub->select(DB::raw(1))
                      ->from('roles')
                      ->whereColumn('roles.id', 'users.role_id')
                      ->whereIn('roles.slug', $roles);
              });
        });
    }

    private function studentQuery()
    {
        return $this->userRoleQuery(['student']);
    }

    // ────────────────────────────────────────────────────────────
    //  SECTION 1: SYSTEM OVERVIEW
    // ────────────────────────────────────────────────────────────

    public function getSummary(): array
    {
        $cacheKey = 'bi_dashboard_summary';
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            $now = Carbon::now();
            $startOfMonth = $now->copy()->startOfMonth();

            $totalUsers = $this->userRoleQuery(['student', 'admin', 'encoder', 'teacher'])->count();

            $totalStudents = $this->studentQuery()->count();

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
            $monthlyNewUsers = $this->studentQuery()->where('created_at', '>=', $startOfMonth)->count();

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
            $studentIds = $this->studentQuery()->pluck('id');

            // Users by department (from users.department_id FK)
            $byDepartment = [];
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'department_id')) {
                $byDepartment = User::whereIn('id', $studentIds)
                    ->join('departments', 'users.department_id', '=', 'departments.id')
                    ->select('departments.name as department_name', DB::raw('COUNT(*) as total'))
                    ->whereNotNull('users.department_id')
                    ->groupBy('departments.id', 'departments.name')
                    ->orderByDesc('total')
                    ->limit(20)
                    ->get()
                    ->map(fn($row) => [
                        'department' => $row->department_name,
                        'total_students' => (int) $row->total,
                    ])
                    ->toArray();
            }

            // Users by university (from users.university string field)
            // Guarded by hasColumn check since this column may not exist on all deployments
            $byUniversity = [];
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'university')) {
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
            }

            // Users by university_id FK
            $byUniversityFk = [];
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'university_id')) {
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
            }

            // User growth - get actual data from database grouped by month
            // Uses DB::raw() for groupBy to avoid MySQL ONLY_FULL_GROUP_BY alias resolution errors
            $userGrowth = User::whereIn('id', $studentIds)
                ->select(DB::raw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count'))
                ->groupBy(DB::raw('YEAR(created_at)'), DB::raw('MONTH(created_at)'))
                ->orderBy(DB::raw('YEAR(created_at)'), 'asc')
                ->orderBy(DB::raw('MONTH(created_at)'), 'asc')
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
            // Guard: users table uses 'department' string column, not FK
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'department_id')) {
                // Fall back to string-based department grouping
                $departments = $this->studentQuery()
                    ->select('department', DB::raw('COUNT(*) as total_students'))
                    ->whereNotNull('department')
                    ->where('department', '!=', '')
                    ->groupBy('department')
                    ->orderByDesc('total_students')
                    ->limit(20)
                    ->get();

                $result = [];
                foreach ($departments as $dept) {
                    $userIds = $this->studentQuery()
                        ->where('department', $dept->department)
                        ->pluck('id');

                    $attempts = ExamAttempt::whereIn('user_id', $userIds)->count();
                    $activeUsers = User::whereIn('id', $userIds)->where('is_active', true)->count();
                    $premiumUsers = User::whereIn('id', $userIds)->where('is_premium', true)->count();

                    $result[] = [
                        'department' => $dept->department,
                        'total_students' => (int) $dept->total_students,
                        'total_attempts' => $attempts,
                        'active_users' => $activeUsers,
                        'premium_users' => $premiumUsers,
                    ];
                }

                return $result;
            }

            // FK-based (departments table join)
            $departments = $this->studentQuery()
                ->join('departments', 'users.department_id', '=', 'departments.id')
                ->select('departments.id as dept_id', 'departments.name as department_name', DB::raw('COUNT(*) as total_students'))
                ->whereNotNull('users.department_id')
                ->groupBy('departments.id', 'departments.name')
                ->orderByDesc('total_students')
                ->limit(20)
                ->get();

            $result = [];
            foreach ($departments as $dept) {
                $userIds = $this->studentQuery()
                    ->where('department_id', $dept->dept_id)
                    ->pluck('id');

                $attempts = ExamAttempt::whereIn('user_id', $userIds)->count();
                $activeUsers = User::whereIn('id', $userIds)->where('is_active', true)->count();
                $premiumUsers = User::whereIn('id', $userIds)->where('is_premium', true)->count();

                $result[] = [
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
            // Get from users.university string field (works on all deployments)
            $stringUniversities = $this->studentQuery()
                ->select('university', DB::raw('COUNT(*) as total'))
                ->whereNotNull('university')
                ->where('university', '!=', '')
                ->groupBy('university')
                ->orderByDesc('total')
                ->limit(30)
                ->get()
                ->map(function ($row) {
                    return [
                        'name' => $row->university,
                        'total_users' => (int) $row->total,
                    ];
                })
                ->toArray();

            // FK-based university stats (only if university_id column exists)
            $universities = [];
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'university_id')) {
                $self = $this;
                $universities = University::withCount(['users' => function ($q) use ($self) {
                    $q->where(function ($r) {
                        $r->whereIn('users.role', ['student'])
                          ->orWhereExists(function ($sub) {
                              $sub->select(DB::raw(1))
                                  ->from('roles')
                                  ->whereColumn('roles.id', 'users.role_id')
                                  ->where('roles.slug', 'student');
                          });
                    });
                }])
                    ->having('users_count', '>', 0)
                    ->orderByDesc('users_count')
                    ->limit(30)
                    ->get()
                    ->map(function ($uni) {
                        $userIds = $this->studentQuery()
                            ->where('university_id', $uni->id)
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
            }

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
            $totalStudents = $this->studentQuery()->count();
            $premiumUsers = User::where('is_premium', true)->count();
            $payingSubscribers = User::where('is_premium', true)
                ->whereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('subscription_payments')
                        ->whereColumn('subscription_payments.user_id', 'users.id')
                        ->where('subscription_payments.status', 'approved');
                })->count();
            // Add reward-based premium subscribers if user_rewards table exists
            if (\Illuminate\Support\Facades\Schema::hasTable('user_rewards')) {
                $rewardSubscribers = User::where('is_premium', true)
                    ->whereExists(function ($sub) {
                        $sub->select(DB::raw(1))
                            ->from('user_rewards')
                            ->whereColumn('user_rewards.user_id', 'users.id')
                            ->where('user_rewards.status', 'active')
                            ->where('user_rewards.reward_type', 'like', 'premium_%')
                            ->where('user_rewards.end_date', '>', now());
                    })->count();
                $payingSubscribers = max($payingSubscribers, $rewardSubscribers);
            }
            $freeUsers = $totalStudents - $premiumUsers;

            // Lifetime revenue (total cumulative approved payments)
            $lifetimeRevenue = (float) SubscriptionPayment::where('status', 'approved')->sum('amount');

            // Monthly Recurring Revenue — this month's approved payments
            $currentMrr = (float) SubscriptionPayment::where('status', 'approved')
                ->whereYear('created_at', $now->year)
                ->whereMonth('created_at', $now->month)
                ->sum('amount');

            // Monthly revenue for last 12 months (MRR trend)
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

            // Average actual paid amount from approved payments (reflects real revenue, not catalog price)
            // Uses subscription_payments.amount (may include discounts/promotions) not plans.price
            $avgPaidAmount = (float) SubscriptionPayment::where('status', 'approved')
                ->where('amount', '>', 0)
                ->avg('amount') ?? 0;

            // Projected revenue: last 3 months average × growth rate
            // More realistic than premiumUsers × avgPrice since it reflects actual payments
            $growthRate = 1.1; // 10% expected growth
            $last3MonthsRevenue = (float) SubscriptionPayment::where('status', 'approved')
                ->where('created_at', '>=', $now->copy()->subMonths(3)->startOfMonth())
                ->sum('amount');
            $projectedNextMonth = round(($last3MonthsRevenue / 3) * $growthRate, 2);
            // Fallback if no payment history yet
            if ($projectedNextMonth <= 0 && $premiumUsers > 0) {
                $projectedNextMonth = round($premiumUsers * $avgPaidAmount, 2);
            }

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
                'current_mrr' => round($currentMrr, 2),
                'lifetime_revenue' => round($lifetimeRevenue, 2),
                'pending_revenue' => round($pendingPayments, 2),
                'monthly_revenue' => $monthlyRevenue,
                'total_students' => $totalStudents,
                'free_users' => $freeUsers,
                'premium_users' => $premiumUsers,
                'active_premium_subscribers' => $payingSubscribers,
                'conversion_rate' => $totalStudents > 0 ? round(($premiumUsers / $totalStudents) * 100, 1) : 0,
                'avg_subscription_price' => round((float) $avgPaidAmount, 2),
                'projected_next_month' => $projectedNextMonth,
                'revenue_by_plan' => $revenueByPlan,
            ];
        });
    }

    // ────────────────────────────────────────────────────────────
    //  SECTION 6: MARKETING ANALYTICS
    // ────────────────────────────────────────────────────────────

    /**
     * Get a downloadable student list for marketing campaigns,
     * grouped by university and department.
     */
    public function getMarketingStudentList(array $filters = []): array
    {
        $query = $this->studentQuery()
            ->whereNotNull('phone_number')
            ->where('phone_number', '!=', '');

        // Filter by university (FK guard)
        if (!empty($filters['university_id']) && \Illuminate\Support\Facades\Schema::hasColumn('users', 'university_id')) {
            $query->where('university_id', $filters['university_id']);
        }

        // Filter by department (FK guard)
        if (!empty($filters['department_id']) && \Illuminate\Support\Facades\Schema::hasColumn('users', 'department_id')) {
            $query->where('department_id', $filters['department_id']);
        }

        // Filter by subscription type
        if (!empty($filters['subscription'])) {
            if ($filters['subscription'] === 'premium') {
                $query->where('is_premium', true);
            } elseif ($filters['subscription'] === 'free') {
                $query->where('is_premium', false);
            }
        }

        $orderByUniversity = \Illuminate\Support\Facades\Schema::hasColumn('users', 'university_id') ? 'university_id' : 'university';
        $orderByDepartment = \Illuminate\Support\Facades\Schema::hasColumn('users', 'department_id') ? 'department_id' : 'department';
        $students = $query->orderBy($orderByUniversity)->orderBy($orderByDepartment)->get();

        $result = $students->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone_number,
                'department' => $user->department?->name,
                'university' => $user->university?->name_en ?? $user->university?->name ?? $user->university,
                'subscription_status' => $user->is_premium ? 'premium' : 'free',
                'registration_date' => $user->created_at?->toDateString(),
            ];
        });

        return [
            'total' => $result->count(),
            'data' => $result->toArray(),
        ];
    }

    public function getMarketingAnalytics(): array
    {
        $cacheKey = 'bi_marketing_analytics';
        return Cache::remember($cacheKey, self::CACHE_TTL, function () {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'registration_source')) {
                return $this->getMockMarketingData();
            }

            $sources = $this->studentQuery()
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
        $query = $this->studentQuery();

        // Eager load only relationships whose FK columns exist
        $eagerLoads = ['subscriptions.plan', 'studentExamPreferences'];
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'university_id')) {
            $eagerLoads[] = 'university';
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'department_id')) {
            $eagerLoads[] = 'department';
        }
        $query->with($eagerLoads);

        // Search by name or phone
        if (!empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        // Optimization: Eager load necessary relations and counts
        $query->with(array_merge($eagerLoads, ['subscriptions.plan', 'studentExamPreferences.category', 'latestExamAttempt', 'latestActivityLog']))
              ->withCount('examAttempts');

        // Filter by university (FK or string)
        if (!empty($filters['university_id']) && \Illuminate\Support\Facades\Schema::hasColumn('users', 'university_id')) {
            $query->where('university_id', $filters['university_id']);
        }
        if (!empty($filters['university'])) {
            $query->where('university', 'like', "%{$filters['university']}%");
        }

        // Filter by department (FK or string)
        if (!empty($filters['department_id']) && \Illuminate\Support\Facades\Schema::hasColumn('users', 'department_id')) {
            $query->where('department_id', $filters['department_id']);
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
        if (!empty($filters['registration_source']) && \Illuminate\Support\Facades\Schema::hasColumn('users', 'registration_source')) {
            $query->where('registration_source', $filters['registration_source']);
        }

        $total = $query->count();
        $users = $query->orderBy('created_at', 'desc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $result = $users->map(function ($user) {
            // Get last activity
            $lastActivity = $user->latestActivityLog?->created_at?->toISOString();
            $lastAttempt = $user->latestExamAttempt;

            // Get active subscription with plan details
            $activeSub = $user->subscriptions
                ->where('status', 'active')
                ->where('end_date', '>', now())
                ->first();

            // Compute days left if premium
            $daysLeft = null;
            if ($activeSub && $activeSub->end_date) {
                $daysLeft = max(0, (int) now()->diffInDays($activeSub->end_date, false));
            } elseif ($user->premium_expires_at && $user->is_premium) {
                $daysLeft = max(0, (int) now()->diffInDays($user->premium_expires_at, false));
            }

            // Get exam preferences with category names
            $preferences = $user->studentExamPreferences->map(function ($pref) {
                return [
                    'category_id' => $pref->category_id,
                    'category_name' => $pref->category?->name ?? $pref->category?->category_name ?? 'Unknown',
                    'preferred_difficulty' => $pref->preferred_difficulty,
                    'preferred_topics' => $pref->preferred_topics,
                ];
            })->values()->toArray();

            $universityName = is_string($user->university) 
                ? $user->university 
                : ($user->university?->name_en ?? $user->university?->name ?? null);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone_number,
                'department' => $user->department?->name,
                'department_name' => $user->department?->name,
                'university' => $universityName,
                'university_name' => $universityName,
                'registration_date' => $user->created_at?->toISOString(),
                'subscription_status' => $user->is_premium ? 'premium' : 'free',
                'subscription_plan_name' => $activeSub?->plan?->name ?? ($user->is_premium ? 'Premium' : null),
                'subscription_start_date' => $activeSub?->start_date?->toISOString(),
                'subscription_expiry_date' => $activeSub?->end_date?->toISOString() ?? $user->premium_expires_at?->toISOString(),
                'subscription_days_left' => $daysLeft,
                'premium_expires_at' => $user->premium_expires_at?->toISOString(),
                'is_active' => $user->is_active,
                'registration_source' => $user->registration_source,
                'last_activity_at' => $lastActivity,
                'last_attempt_at' => $lastAttempt?->created_at?->toISOString(),
                'total_attempts' => $user->exam_attempts_count,
                'exam_preferences' => $preferences,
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
