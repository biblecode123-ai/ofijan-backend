<?php

namespace App\Services;

use App\Models\User;

class EntitlementService
{
    /**
     * Check if the user is authorized to access content with the given audience.
     *
     * @param User|null $user
     * @param string $audience
     * @return bool
     */
    public static function canAccess(?User $user, string $audience): bool
    {
        if ($audience === 'public') {
            return true;
        }

        if (!$user) {
            return false;
        }

        if ($audience === 'premium') {
            return $user->isPremium() || $user->isTutorial();
        }

        if ($audience === 'tutorial') {
            return $user->isTutorial();
        }

        return false;
    }
}
