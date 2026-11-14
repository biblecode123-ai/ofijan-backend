<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\User;
use App\Models\UserReward;

/**
 * Department-scoped Premium entitlement checks.
 *
 * The legacy users.is_premium flag is never treated as proof of department
 * access because it has no reliable department history.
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

    public static function expiresAt(User $user, ?int $departmentId): ?\Illuminate\Support\Carbon
    {
        if ($departmentId !== null && (! $user->department_id
            || (int) $departmentId !== (int) $user->department_id)) {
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

        $rewardEnd = UserReward::query()
            ->where('user_id', $user->id)
            ->where('department_id', $departmentId)
            ->where('reward_type', 'like', 'premium_%')
            ->where('start_date', '<=', now())
            ->active()
            ->max('end_date');

        $latest = collect([$subscriptionEnd, $rewardEnd])->filter()->max();

        return $latest ? \Illuminate\Support\Carbon::parse($latest) : null;
    }

    public static function hasAccess(User $user, ?int $departmentId): bool
    {
        // Department ownership is always enforced. A profile change never
        // transfers a subscription to a different department.
        if ($departmentId !== null && (! $user->department_id
            || (int) $departmentId !== (int) $user->department_id)) {
            return false;
        }

        if (! $departmentId || ! $user->department_id) {
            return false;
        }

        $hasPaidSubscription = Subscription::query()
            ->where('user_id', $user->id)
            ->where('department_id', $departmentId)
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

        return UserReward::query()
            ->where('user_id', $user->id)
            ->where('department_id', $departmentId)
            ->where('reward_type', 'like', 'premium_%')
            ->active()
            ->exists();
    }
}
