<?php

namespace App\Services\Subscription;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Services\DepartmentPremiumService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SubscriptionService
{
    public function mySubscription(User $user): array
    {
        $subscription = $user->subscriptions()
            ->where('department_id', $user->department_id)
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->with('plan')
            ->latest('end_date')
            ->first();

        return [
            'subscription' => $subscription,
            'is_premium' => DepartmentPremiumService::hasAccess($user, $user->department_id) || $user->isTutorial(),
            'premium_expires_at' => $user->premium_expires_at,
        ];
    }

    public function makePremium(User $user, User $admin, int $durationDays = 365, ?int $departmentId = null): array
    {
        if (! $departmentId || ! $user->department_id || (int) $departmentId !== (int) $user->department_id) {
            throw new \InvalidArgumentException('The selected department must match the student\'s current department.');
        }

        $currentEnd = Subscription::where('user_id', $user->id)
            ->where('department_id', $departmentId)
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->orderByDesc('end_date')
            ->value('end_date');
        $baseDate = $currentEnd ? Carbon::parse($currentEnd) : now();

        $startDate = $baseDate;
        $endDate = $baseDate->copy()->addDays($durationDays);

        $plan = \App\Models\Plan::where('name', 'Premium')->first();

        $subscription = $this->createScopedSubscription([
            'user_id' => $user->id,
            'plan_id' => $plan?->id,
            'department_id' => $departmentId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
            'source' => 'admin',
            'created_by' => $admin->id,
        ]);

        $user->update([
            'is_premium' => true,
            'premium_expires_at' => $endDate,
        ]);

        return [
            'subscription' => $subscription,
            'premium_expires_at' => $endDate,
        ];
    }

    public function removePremium(User $user): void
    {
        Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->update(['status' => 'cancelled']);

        $user->update([
            'is_premium' => false,
            'premium_expires_at' => null,
        ]);
    }

    public function extendSubscription(User $user, int $days, User $admin, int $departmentId): array
    {
        if (! $user->department_id || (int) $departmentId !== (int) $user->department_id) {
            throw new \InvalidArgumentException('The selected department must match the student\'s current department.');
        }

        $activeEnd = Subscription::where('user_id', $user->id)
            ->where('department_id', $departmentId)
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->orderByDesc('end_date')
            ->value('end_date');
        $currentExpiration = $activeEnd ? Carbon::parse($activeEnd) : now();

        $newExpiration = $currentExpiration->copy()->addDays($days);

        $subscription = $this->createScopedSubscription([
            'user_id' => $user->id,
            'plan_id' => Subscription::where('user_id', $user->id)->where('department_id', $departmentId)->latest('start_date')->value('plan_id'),
            'department_id' => $departmentId,
            'start_date' => $currentExpiration,
            'end_date' => $newExpiration,
            'status' => 'active',
            'source' => 'admin',
            'created_by' => $admin->id,
        ]);

        $user->update([
            'is_premium' => true,
            'premium_expires_at' => $newExpiration,
        ]);

        return [
            'subscription' => $subscription,
            'premium_expires_at' => $newExpiration,
        ];
    }

    public function cancelSubscription(User $user): void
    {
        Subscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->update(['status' => 'cancelled']);

        $user->update([
            'is_premium' => false,
            'premium_started_at' => null,
            'premium_expires_at' => null,
        ]);
    }

    public function giveaway(User $user, User $admin, int $durationDays = 365, ?int $departmentId = null): array
    {
        if (! $departmentId || ! $user->department_id || (int) $departmentId !== (int) $user->department_id) {
            throw new \InvalidArgumentException('The selected department must match the student\'s current department.');
        }

        $currentEnd = Subscription::where('user_id', $user->id)
            ->where('department_id', $departmentId)
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->orderByDesc('end_date')
            ->value('end_date');
        $baseDate = $currentEnd ? Carbon::parse($currentEnd) : now();

        $startDate = $baseDate;
        $endDate = $baseDate->copy()->addDays($durationDays);

        $plan = \App\Models\Plan::where('name', 'Premium')->first();

        $subscription = $this->createScopedSubscription([
            'user_id' => $user->id,
            'plan_id' => $plan?->id,
            'department_id' => $departmentId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
            'source' => 'giveaway',
            'created_by' => $admin->id,
        ]);

        $user->update([
            'is_premium' => true,
            'premium_expires_at' => $endDate,
        ]);

        return [
            'subscription' => $subscription,
            'premium_expires_at' => $endDate,
        ];
    }

    public function getPaginated(int $perPage = 20): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return Subscription::with(['user', 'plan', 'creator'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getUserSubscriptions(int $userId, int $perPage = 20): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $user = User::findOrFail($userId);
        return $user->subscriptions()->with('plan')->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getRevenue(): array
    {
        try {
            $now = Carbon::now();
            $startOfMonth = $now->copy()->startOfMonth();
            $endOfMonth = $now->copy()->endOfMonth();

            $totalRevenue = SubscriptionPayment::where('status', 'approved')->sum('amount') ?? 0;
            $monthlyRevenue = SubscriptionPayment::where('status', 'approved')
                ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                ->sum('amount') ?? 0;

            $totalPremiumCount = User::where('is_premium', true)
                ->whereHas('role', function ($q) {
                    $q->where('slug', 'student');
                })
                ->where('premium_expires_at', '>', $now)
                ->count();

            $paidPremiumCount = User::whereHas('subscriptions', function ($q) use ($now) {
                $q->where('status', 'active')
                  ->where('end_date', '>', $now)
                  ->whereHas('plan', function ($pq) {
                      $pq->where('price', '>', 0);
                  });
            })->count();

            $byMonth = [];
            for ($i = 5; $i >= 0; $i--) {
                $month = Carbon::now()->subMonths($i);
                $monthStart = $month->copy()->startOfMonth();
                $monthEnd = $month->copy()->endOfMonth();

                $monthRevenue = SubscriptionPayment::where('status', 'approved')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('amount') ?? 0;

                $byMonth[] = [
                    'month' => $month->format('M'),
                    'year' => $month->year,
                    'revenue' => round($monthRevenue, 2),
                    'monthly' => round($monthRevenue, 2),
                    'total' => round($monthRevenue, 2),
                ];
            }

            return [
                'monthly' => round($monthlyRevenue, 2),
                'lifetime' => round($totalRevenue, 2),
                'total' => round($totalRevenue, 2),
                'currency' => 'ETB',
                'total_premium_subscribers' => $totalPremiumCount,
                'paid_premium_subscribers' => $paidPremiumCount,
                'active_paid_subscribers' => $paidPremiumCount,
                'premium_subscribers' => $totalPremiumCount,
                'by_month' => $byMonth,
            ];
        } catch (\Exception $e) {
            Log::error('Revenue calculation error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getPremiumUsers(int $limit = 10): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = User::where('is_premium', true)
            ->where('premium_expires_at', '>', Carbon::now());

        $premiumUsers = $query->with([
            'subscriptions.plan' => function ($query) {
                $query->latest('start_date')->limit(1);
            }
        ])
        ->paginate($limit);

        $premiumUsers->getCollection()->transform(function ($user) {
            $latestSubscription = $user->subscriptions()->with('plan')->latest('start_date')->first();

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'is_premium' => $user->is_premium,
                'premium_expires_at' => $user->premium_expires_at?->toISOString(),
                'plan_name' => $latestSubscription?->plan?->name ?? 'Premium',
                'plan_id' => $latestSubscription?->plan?->id,
                'subscription_plan_id' => $latestSubscription?->plan?->id,
                'amount_paid' => (float) ($latestSubscription?->plan?->price ?? 200),
                'currency' => 'ETB',
                'payment_status' => $latestSubscription?->status ?? 'active',
                'last_payment_date' => $latestSubscription?->start_date?->toISOString(),
            ];
        });

        return $premiumUsers;
    }
    /**
     * Keep the service compatible with minimal legacy schemas while the
     * department-scope migration is deployed. Production always has the column.
     */
    private function createScopedSubscription(array $attributes): Subscription
    {
        if (! \Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'department_id')) {
            unset($attributes['department_id']);
        }

        return Subscription::create($attributes);
    }

}
