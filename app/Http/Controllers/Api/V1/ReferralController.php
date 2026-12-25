<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\PointsLedger;
use App\Models\PointsSetting;
use App\Models\User;
use App\Models\UserReward;
use App\Services\PointService;
use App\Services\PremiumService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * @OA\Tag(
 *     name="Referrals",
 *     description="Referral system overview, leaderboard, ledger, and settings"
 * )
 */
class ReferralController extends BaseController
{
    public function __construct(
        protected PointService $pointService,
        protected PremiumService $premiumService
    ) {}

    /**
     * GET /referrals/me
     * Referral code, share link, and rewards for the authenticated student.
     */
    public function myStats(Request $request, \App\Services\ReferralService $referralService): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->unauthorizedResponse('User not authenticated');
        }

        $referralService->generateReferralCode($user);

        return $this->successResponse(
            $referralService->getReferralStats($user),
            'Your referral details were retrieved.'
        );
    }

    /**
     * GET /referrals/overview
     * Aggregate stats for the referrals dashboard.
     */
    public function overview(): JsonResponse
    {
        $now = Carbon::now();

        // Points issued specifically for successful referrals.
        $totalPointsIssued = (int) PointsLedger::whereIn('source_type', ['referral_register', 'referral_active'])
            ->where('points', '>', 0)->sum('points');

        // Referred students who earned any positive points in the last 30 days.
        $activeUsersEngaged = PointsLedger::whereIn('user_id', User::whereNotNull('referred_by')->select('id'))
            ->where('points', '>', 0)
            ->where('created_at', '>=', $now->copy()->subDays(30))
            ->distinct('user_id')
            ->count('user_id');

        // Referral registrations — distinct users referred via referral system
        $referralRegistrations = User::whereNotNull('referred_by')->count();

        // Current Premium users who originally joined through a referral.
        // Current premium status among referred students; this is a stock metric,
        // not a count of premium purchase events in a time period.
        $referredPremiumUsers = User::whereNotNull('referred_by')->where('is_premium', true)->count();

        // Growth stats
        $yesterdayPoints = (int) PointsLedger::whereIn('source_type', ['referral_register', 'referral_active'])
            ->where('points', '>', 0)
            ->whereDate('created_at', $now->copy()->subDay())
            ->sum('points');
        $todayPoints = (int) PointsLedger::whereIn('source_type', ['referral_register', 'referral_active'])
            ->where('points', '>', 0)
            ->whereDate('created_at', $now)
            ->sum('points');
        $pointsGrowthRate = $yesterdayPoints > 0
            ? round((($todayPoints - $yesterdayPoints) / $yesterdayPoints) * 100, 1)
            : null;

        // Daily growth — new referrals today
        $dailyGrowth = User::whereNotNull('referred_by')
            ->whereDate('created_at', $now)
            ->count();

        // Weekly growth
        $weeklyGrowth = User::whereNotNull('referred_by')
            ->where('created_at', '>=', $now->copy()->subDays(7))
            ->count();

        // Monthly growth
        $monthlyGrowth = User::whereNotNull('referred_by')
            ->where('created_at', '>=', $now->copy()->subDays(30))
            ->count();

        // Rank referrers by actual referred-student count, not reward points.
        // Points remain a secondary display metric.
        $topReferrers = User::query()
            ->select('users.id', 'users.name')
            ->withCount('referrals')
            ->addSelect([
                'total_points' => PointsLedger::selectRaw('COALESCE(SUM(points), 0)')
                    ->whereColumn('user_id', 'users.id')
                    ->whereIn('source_type', ['referral_register', 'referral_active'])
                    ->where('points', '>', 0),
            ])
            ->whereHas('referrals')
            ->orderByDesc('referrals_count')
            ->orderBy('users.id')
            ->limit(10)
            ->get()
            ->map(fn ($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'referrals' => (int) $user->referrals_count,
                'points' => (int) $user->total_points,
            ]);

        // Recent activity
        $recentActivity = PointsLedger::with('user')
            ->whereIn('source_type', ['referral_register', 'referral_active'])
            ->where('points', '>', 0)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($entry) {
                return [
                    'id' => $entry->id,
                    'user' => $entry->user?->name ?? 'Unknown',
                    'action' => $this->getActionDescription($entry),
                    'points' => $entry->points,
                    'timestamp' => $entry->created_at->toIso8601String(),
                ];
            });

        return $this->successResponse([
            'total_points_issued' => $totalPointsIssued,
            'active_users_engaged' => $activeUsersEngaged,
            'referral_registrations' => $referralRegistrations,
            'referred_premium_users' => $referredPremiumUsers,
            // Deprecated compatibility alias; use referred_premium_users.
            'premium_conversions' => $referredPremiumUsers,
            'growth_stats' => [
                'daily_growth' => $dailyGrowth,
                'weekly_growth' => $weeklyGrowth,
                'monthly_growth' => $monthlyGrowth,
                'today_points' => $todayPoints,
                'yesterday_points' => $yesterdayPoints,
                'points_growth_rate' => $pointsGrowthRate,
            ],
            'top_referrers' => $topReferrers,
            'recent_activity' => $recentActivity,
        ]);
    }

    /**
     * GET /referrals/management
     * Auditable list of students registered with a referral code.
     */
    public function management(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->input('per_page', 20), 1), 100);

        $rewardTotals = PointsLedger::query()
            ->select('source_id')
            ->selectRaw('SUM(points) as points_awarded')
            ->selectRaw('MIN(created_at) as completed_at')
            ->whereIn('source_type', ['referral_register', 'referral_active'])
            ->where('points', '>', 0)
            ->whereNotNull('source_id')
            ->groupBy('source_id');

        $query = DB::table('users as referred')
            ->join('users as referrer', 'referrer.id', '=', 'referred.referred_by')
            ->leftJoinSub($rewardTotals, 'reward_totals', function ($join) {
                $join->on('reward_totals.source_id', '=', 'referred.id');
            })
            ->select([
                'referred.id as id',
                'referrer.id as referrer_id',
                'referrer.name as referrer_name',
                'referrer.email as referrer_email',
                'referred.id as referred_user_id',
                'referred.name as referred_name',
                'referred.email as referred_email',
                'referrer.referral_code',
                'referred.created_at',
                'reward_totals.completed_at',
            ])
            ->selectRaw('COALESCE(reward_totals.points_awarded, 0) as points_awarded')
            ->selectRaw("CASE WHEN reward_totals.source_id IS NULL THEN 'pending' ELSE 'completed' END as status");

        $status = $request->input('status');
        if ($status === 'completed') {
            $query->whereNotNull('reward_totals.source_id');
        } elseif ($status === 'pending') {
            $query->whereNull('reward_totals.source_id');
        }

        $paginator = $query->orderByDesc('referred.created_at')->paginate($perPage);
        $rows = collect($paginator->items())->map(function ($row) {
            $row->points_awarded = (int) $row->points_awarded;
            return $row;
        })->all();

        return response()->json([
            'success' => true,
            'message' => 'Referral management records retrieved.',
            'data' => [
                'data' => $rows,
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    /**
     * GET /referrals/leaderboard
     * Top referrers ranked by referral reward points, filterable by period.
     */
    public function leaderboard(Request $request): JsonResponse
    {
        $period = $request->input('period', 'all_time');
        $limit = min((int) $request->input('limit', 50), 100);

        $query = User::select('users.id', 'users.name', 'users.email', DB::raw('COALESCE(SUM(ledger.points), 0) as total_points'))
            ->join('points_ledger as ledger', 'users.id', '=', 'ledger.user_id')
            ->whereIn('ledger.source_type', ['referral_register', 'referral_active'])
            ->where('ledger.points', '>', 0);

        // Apply period filter
        $now = Carbon::now();
        match ($period) {
            'daily' => $query->whereDate('ledger.created_at', $now),
            'weekly' => $query->where('ledger.created_at', '>=', $now->copy()->subDays(7)),
            'monthly' => $query->where('ledger.created_at', '>=', $now->copy()->subDays(30)),
            default => null, // all_time — no date filter
        };

        $leaderboard = $query->groupBy('users.id', 'users.name', 'users.email')
            ->orderByDesc('total_points')
            ->limit($limit)
            ->get()
            ->values()
            ->map(function ($user, $index) {
                return [
                    'rank' => $index + 1,
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'points' => (int) $user->total_points,
                    'avatar' => null,
                ];
            });

        return $this->successResponse([
            'period' => $period,
            'data' => $leaderboard,
            'total' => count($leaderboard),
        ]);
    }

    /**
     * GET /referrals/ledger
     * Paginated point transaction history.
     */
    public function ledger(Request $request): JsonResponse
    {
        $perPage = min((int) $request->input('per_page', 20), 100);
        $sourceType = $request->input('source_type');
        $userId = $request->input('user_id');

        $query = PointsLedger::with('user')
            ->orderByDesc('created_at');

        if ($sourceType && $sourceType !== 'all') {
            $query->where('source_type', $sourceType);
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $paginated = $query->paginate($perPage);

        $paginated->getCollection()->transform(function ($entry) {
            return [
                'id' => $entry->id,
                'user_id' => $entry->user_id,
                'user_name' => $entry->user?->name ?? 'Unknown',
                'user_email' => $entry->user?->email ?? '',
                'points_change' => $entry->points,
                'balance_after' => $this->calculateBalanceAfter($entry),
                'source_type' => $entry->source_type,
                'description' => $this->getActionDescription($entry),
                'reference_type' => $entry->source_type,
                'reference_id' => $entry->source_id,
                'created_at' => $entry->created_at->toIso8601String(),
                'expires_at' => null,
            ];
        });

        return $this->paginatedResponse($paginated);
    }

    /**
     * GET /referrals/settings
     * Get point system settings.
     */
    public function getSettings(): JsonResponse
    {
        $settings = [
            'referral_points_per_signup' => (int) $this->pointService->getSetting('points_referral', 100),
            'referral_points_per_premium_conversion' => (int) $this->pointService->getSetting('points_premium_conversion', 500),
            'learning_points_per_minute' => (int) $this->pointService->getSetting('points_learning', 1),
            'session_points_cap' => (int) $this->pointService->getSetting('daily_cap_learning', 100),
            'daily_points_cap' => (int) $this->pointService->getSetting('daily_cap_total', 500),
            'social_media_share_points' => (int) $this->pointService->getSetting('points_social_share', 25),
            'social_media_follow_points' => (int) $this->pointService->getSetting('points_social_follow', 10),
            'max_referrals_per_user' => (int) $this->pointService->getSetting('max_referrals', 50),
            'points_expiry_days' => (int) $this->pointService->getSetting('points_expiry_days', 365),

            // Premium unlock threshold — from PremiumService settings
            'premium_unlock_threshold' => (int) $this->pointService->getSetting('premium_threshold_7_days', 300),
            'premium_7_days_threshold' => (int) $this->pointService->getSetting('premium_threshold_7_days', 300),
            'premium_30_days_threshold' => (int) $this->pointService->getSetting('premium_threshold_30_days', 1000),
            'premium_90_days_threshold' => (int) $this->pointService->getSetting('premium_threshold_90_days', 2500),
            'premium_7_days_cost' => (int) $this->pointService->getSetting('premium_cost_premium_7_days', 300),
            'premium_30_days_cost' => (int) $this->pointService->getSetting('premium_cost_premium_30_days', 1000),
            'premium_90_days_cost' => (int) $this->pointService->getSetting('premium_cost_premium_90_days', 2500),
            'max_unlocks_per_user' => (int) $this->pointService->getSetting('max_unlocks_per_user', 0),
        ];

        return $this->successResponse($settings);
    }

    /**
     * PUT /referrals/settings
     * Update point system settings.
     */
    public function updateSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'referral_points_per_signup' => 'integer|min:0|max:10000',
            'referral_points_per_premium_conversion' => 'integer|min:0|max:100000',
            'learning_points_per_minute' => 'integer|min:0|max:1000',
            'session_points_cap' => 'integer|min:0|max:10000',
            'daily_points_cap' => 'integer|min:0|max:100000',
            'social_media_share_points' => 'integer|min:0|max:10000',
            'social_media_follow_points' => 'integer|min:0|max:10000',
            'max_referrals_per_user' => 'integer|min:1|max:10000',
            'points_expiry_days' => 'integer|min:1|max:3650',
            'premium_unlock_threshold' => 'integer|min:0|max:1000000',
            'premium_7_days_threshold' => 'integer|min:0|max:1000000',
            'premium_30_days_threshold' => 'integer|min:0|max:1000000',
            'premium_90_days_threshold' => 'integer|min:0|max:1000000',
            'premium_7_days_cost' => 'integer|min:0|max:1000000',
            'premium_30_days_cost' => 'integer|min:0|max:1000000',
            'premium_90_days_cost' => 'integer|min:0|max:1000000',
            'max_unlocks_per_user' => 'integer|min:0|max:1000',
        ]);

        $keyMap = [
            'referral_points_per_signup' => 'points_referral',
            'referral_points_per_premium_conversion' => 'points_premium_conversion',
            'learning_points_per_minute' => 'points_learning',
            'session_points_cap' => 'daily_cap_learning',
            'daily_points_cap' => 'daily_cap_total',
            'social_media_share_points' => 'points_social_share',
            'social_media_follow_points' => 'points_social_follow',
            'max_referrals_per_user' => 'max_referrals',
            'points_expiry_days' => 'points_expiry_days',
            'premium_unlock_threshold' => 'premium_threshold_7_days',
            'premium_7_days_threshold' => 'premium_threshold_7_days',
            'premium_30_days_threshold' => 'premium_threshold_30_days',
            'premium_90_days_threshold' => 'premium_threshold_90_days',
            'premium_7_days_cost' => 'premium_cost_premium_7_days',
            'premium_30_days_cost' => 'premium_cost_premium_30_days',
            'premium_90_days_cost' => 'premium_cost_premium_90_days',
            'max_unlocks_per_user' => 'max_unlocks_per_user',
        ];

        DB::beginTransaction();
        try {
            foreach ($validated as $key => $value) {
                $settingKey = $keyMap[$key] ?? null;
                if ($settingKey) {
                    PointsSetting::updateOrCreate(
                        ['key' => $settingKey],
                        ['value' => (string) $value, 'is_active' => true]
                    );
                }
            }

            DB::commit();
            $this->pointService->clearSettingsCache();

            return $this->successResponse(
                $this->getSettingsData(),
                'Settings updated successfully'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Failed to update settings: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /referrals/premium/audit
     * Audit log: users who auto-unlocked premium via points.
     */
    public function premiumAudit(Request $request): JsonResponse
    {
        $perPage = min((int) $request->input('per_page', 20), 100);

        $rewards = UserReward::with('user')
            ->where('source', 'points_redemption')
            ->where('reward_type', 'like', 'premium_%')
            ->orderByDesc('created_at')
            ->paginate($perPage);

        $rewards->getCollection()->transform(function ($reward) {
            $meta = $reward->meta ?? [];
            return [
                'id' => $reward->id,
                'user_id' => $reward->user_id,
                'user_name' => $reward->user?->name ?? 'Unknown',
                'user_email' => $reward->user?->email ?? '',
                'reward_type' => $reward->reward_type,
                'duration_days' => $meta['duration_days'] ?? 7,
                'points_cost' => $meta['points_cost'] ?? 0,
                'status' => $reward->status,
                'start_date' => $reward->start_date?->toIso8601String(),
                'end_date' => $reward->end_date?->toIso8601String(),
                'created_at' => $reward->created_at->toIso8601String(),
            ];
        });

        return $this->paginatedResponse($rewards);
    }

    /**
     * GET /referrals/premium
     * List premium users with their subscription info.
     */
    public function premiumUsers(Request $request): JsonResponse
    {
        $perPage = min((int) $request->input('per_page', 20), 100);
        $isPremium = $request->input('is_premium');
        $subscriptionType = $request->input('subscription_type');

        $query = User::select([
            'users.id',
            'users.name',
            'users.email',
            'users.is_premium',
            'users.premium_expires_at',
            'users.created_at',
        ])->with(['rewards' => function ($q) {
            $q->where('reward_type', 'like', 'premium_%')
              ->where('status', 'active');
        }]);

        if ($isPremium !== null) {
            $query->where('is_premium', $isPremium === 'true' || $isPremium === '1');
        }

        if ($subscriptionType && $subscriptionType !== 'all') {
            match ($subscriptionType) {
                'points_unlocked' => $query->whereHas('rewards', fn($q) => $q->where('source', 'points_redemption')),
                'trial' => $query->whereHas('rewards', fn($q) => $q->where('source', 'trial')),
                default => null,
            };
        }

        $paginated = $query->orderByDesc('created_at')->paginate($perPage);

        $premiumThreshold = (int) $this->pointService->getSetting('premium_threshold_7_days', 300);

        $paginated->getCollection()->transform(function ($user) use ($premiumThreshold) {
            $activeReward = $user->rewards->first();
            $hasPointsUnlock = $activeReward && $activeReward->source === 'points_redemption';

            return [
                'id' => $user->id,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'is_premium' => $user->is_premium,
                'subscription_type' => $hasPointsUnlock
                    ? 'points_unlocked'
                    : ($user->is_premium ? 'active' : 'free'),
                'start_date' => $activeReward?->start_date?->toIso8601String(),
                'end_date' => $activeReward?->end_date?->toIso8601String() ?? $user->premium_expires_at?->toIso8601String(),
                'auto_renew' => false,
                'points_used_for_unlock' => $activeReward?->meta['points_cost'] ?? 0,
                'unlock_threshold' => $hasPointsUnlock ? $premiumThreshold : 0,
                'created_at' => $user->created_at->toIso8601String(),
            ];
        });

        return $this->paginatedResponse($paginated);
    }

    // ─── Helpers ───────────────────────────────────────

    /**
     * Get a human-readable description for a ledger entry.
     */
    protected function getActionDescription(PointsLedger $entry): string
    {
        return match ($entry->source_type) {
            'referral_register' => 'Referral bonus for new student registration',
            'referral_active' => 'Referral bonus for an active referred student',
            'session_time' => 'Learning session points',
            'quiz_completion' => 'Quiz completion points',
            'chapter_completion' => 'Chapter completion points',
            'social_action' => 'Social engagement reward',
            'premium_unlock' => 'Points redeemed for premium unlock',
            'admin_adjustment' => 'Manual adjustment by admin',
            'expiry' => 'Points expired',
            default => $entry->source_type ?? 'Point transaction',
        };
    }

    /**
     * Calculate balance after this transaction.
     */
    protected function calculateBalanceAfter(PointsLedger $entry): int
    {
        return (int) PointsLedger::where('user_id', $entry->user_id)
            ->where('id', '<=', $entry->id)
            ->sum('points');
    }

    /**
     * Get fresh settings data for response.
     */
    protected function getSettingsData(): array
    {
        return [
            'referral_points_per_signup' => (int) $this->pointService->getSetting('points_referral', 100),
            'referral_points_per_premium_conversion' => (int) $this->pointService->getSetting('points_premium_conversion', 500),
            'learning_points_per_minute' => (int) $this->pointService->getSetting('points_learning', 1),
            'session_points_cap' => (int) $this->pointService->getSetting('daily_cap_learning', 100),
            'daily_points_cap' => (int) $this->pointService->getSetting('daily_cap_total', 500),
            'social_media_share_points' => (int) $this->pointService->getSetting('points_social_share', 25),
            'social_media_follow_points' => (int) $this->pointService->getSetting('points_social_follow', 10),
            'max_referrals_per_user' => (int) $this->pointService->getSetting('max_referrals', 50),
            'points_expiry_days' => (int) $this->pointService->getSetting('points_expiry_days', 365),
            'premium_unlock_threshold' => (int) $this->pointService->getSetting('premium_threshold_7_days', 300),
            'premium_7_days_threshold' => (int) $this->pointService->getSetting('premium_threshold_7_days', 300),
            'premium_30_days_threshold' => (int) $this->pointService->getSetting('premium_threshold_30_days', 1000),
            'premium_90_days_threshold' => (int) $this->pointService->getSetting('premium_threshold_90_days', 2500),
            'premium_7_days_cost' => (int) $this->pointService->getSetting('premium_cost_premium_7_days', 300),
            'premium_30_days_cost' => (int) $this->pointService->getSetting('premium_cost_premium_30_days', 1000),
            'premium_90_days_cost' => (int) $this->pointService->getSetting('premium_cost_premium_90_days', 2500),
            'max_unlocks_per_user' => (int) $this->pointService->getSetting('max_unlocks_per_user', 0),
        ];
    }
}
