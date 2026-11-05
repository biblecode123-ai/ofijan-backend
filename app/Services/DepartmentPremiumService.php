<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\UserReward;

/**
 * Department-scoped Premium entitlement checks.
 *
 * The legacy users.is_premium flag is intentionally NOT treated as proof of
 * department access once payments are enabled: it has no department history.
 */
class DepartmentPremiumService
{
    public static function isFreeLaunch(): bool
    {
        return ! SystemSetting::paymentsEnabled();
    }

    public static function expiresAt(User $user, ?int $departmentId): ?\Illuminate\Support\Carbon
    {
        if ($departmentId !== null && (! $user->department_id
            || (int) $departmentId !== (int) $user->department_id)) {
            return null;
        }

        if (self::isFreeLaunch()) {
            return null;
        }

        if ($user->isTutorial()) {
            return $user->activeSubscription()?->end_date;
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
        // Department ownership is not bypassed by free launch: an unassigned
        // student cannot use a department-specific entitlement, and a profile
        // change never transfers access to a different department.
        if ($departmentId !== null && (! $user->department_id
            || (int) $departmentId !== (int) $user->department_id)) {
            return false;
        }

        // Preserve Ofijan's existing global free-launch behavior for the
        // student's own department (and global content with no department).
        if (self::isFreeLaunch()) {
            return true;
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
