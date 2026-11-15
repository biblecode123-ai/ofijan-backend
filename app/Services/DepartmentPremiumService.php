<?php

namespace App\\Services;

use App\\Models\\Subscription;
use App\\Models\\User;
use App\\Models\\UserReward;

/**
 * Department-scoped Premium entitlement checks.
 *
 * New purchases are strictly department-scoped. For backward compatibility,
 * an unscoped active paid subscription created before department snapshots
 * existed remains valid for the user's current department until it expires.
 */
class DepartmentPremiumService
{
    /**
     * Legacy compatibility method. Free-launch no longer grants Premium;
     * payment availability and entitlement checks are deliberately separate.
     */
    public static function isFreeLaunch(): bool
    {
        return false;
    }

    /**
     * Query active paid subscriptions created before department scoping.
     *
     * These rows have no historical department snapshot. They are honored as
     * legacy entitlements for the account's current department, but never
     * transfer a newly scoped subscription between departments.
     */
    private static function legacyPaidSubscriptionQuery(User $user)
    {
        return Subscription::query()
            ->where('user_id', $user->id)
            ->whereNull('department_id')
            ->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>', now())
            ->whereHas('plan', function ($query) {
                $query->where('price', '>', 0)
                    ->where('name', 'not like', '%tutorial%');
            });
    }

    public static function expiresAt(User $user, ?int $departmentId): ?\\Illuminate\\Support\\Carbon
    {
        $userDepartmentId = $user->effectiveDepartmentId();

        if ($departmentId !== null && (! $userDepartmentId
            || (int) $departmentId !== (int) $userDepartmentId)) {
            return null;
        }

        if ($user->isTutorial()) {
            return $user->activeDepartmentSubscription()?->end_date;
        }

        if (! $departmentId) {
            return null;
        }

        $subscriptionEnd = Subscription::query()
            ->where('user_id', $user->id)
            ->where('department_id', $departmentId)
            ->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>', now())
            ->max('end_date');

        // Keep previously paid users active after the department-scope rollout.
        $legacySubscriptionEnd = self::legacyPaidSubscriptionQuery($user)->max('end_date');

        $rewardEnd = UserReward::query()
            ->where('user_id', $user->id)
            ->where('department_id', $departmentId)
            ->where('reward_type', 'like', 'premium_%')
            ->where('start_date', '<=', now())
            ->active()
            ->max('end_date');

        $latest = collect([$subscriptionEnd, $legacySubscriptionEnd, $rewardEnd])
            ->filter()
            ->max();

        return $latest ? \\Illuminate\\Support\\Carbon::parse($latest) : null;
    }

    public static function hasAccess(User $user, ?int $departmentId): bool
    {
        // Department ownership is always enforced for new scoped entitlements.
        if ($departmentId !== null && (! $user->effectiveDepartmentId()
            || (int) $departmentId !== (int) $user->effectiveDepartmentId())) {
            return false;
        }

        if (! $departmentId || ! $user->effectiveDepartmentId()) {
            return false;
        }

        $hasPaidSubscription = Subscription::query()
            ->where('user_id', $user->id)
            ->where(function ($query) use ($departmentId) {
                $query->where('department_id', $departmentId)
                      ->orWhereNull('department_id');
            })
            ->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>', now())
            ->whereHas('plan', function ($query) {
                $query->where('price', '>', 0)
                    ->where('name', 'not like', '%tutorial%');
            })
            ->exists();

        if ($hasPaidSubscription) {
            return true;
        }

        // Backward compatibility: old approved purchases produced active
        // subscriptions before department_id was introduced. Do not make
        // students pay again while one of those paid periods is still valid.
        if (self::legacyPaidSubscriptionQuery($user)->exists()) {
            return true;
        }

        return UserReward::query()
            ->where('user_id', $user->id)
            ->where(function ($query) use ($departmentId) {
                $query->where('department_id', $departmentId)
                      ->orWhereNull('department_id');
            })
            ->where('reward_type', 'like', 'premium_%')
            ->active()
            ->exists();
    }
}
