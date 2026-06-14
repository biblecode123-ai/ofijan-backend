<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserReward;
use Illuminate\Support\Facades\DB;

class PremiumService
{
    protected PointService $pointService;

    public function __construct(PointService $pointService)
    {
        $this->pointService = $pointService;
    }

    /**
     * Check if user qualifies for premium auto-unlock.
     */
    public function checkPremiumEligibility(User $user): bool
    {
        $userPoints = $this->pointService->getUserPoints($user);
        
        // Check if user already has active premium
        if ($user->isPremium()) {
            return false;
        }

        // Check if user already has active premium reward
        if ($user->hasActivePremiumReward()) {
            return false;
        }

        // Get premium thresholds from settings
        $thresholds = [
            'premium_7_days' => (int) $this->pointService->getSetting('premium_threshold_7_days', 300),
            'premium_30_days' => (int) $this->pointService->getSetting('premium_threshold_30_days', 1000),
            'premium_90_days' => (int) $this->pointService->getSetting('premium_threshold_90_days', 2500),
        ];

        // Check if user qualifies for any premium tier
        foreach ($thresholds as $rewardType => $threshold) {
            if ($userPoints >= $threshold) {
                $this->unlockPremium($user, $rewardType);
                return true;
            }
        }

        return false;
    }

    /**
     * Unlock premium for a user.
     */
    public function unlockPremium(User $user, string $rewardType): UserReward
    {
        $durationDays = match($rewardType) {
            'premium_7_days' => 7,
            'premium_30_days' => 30,
            'premium_90_days' => 90,
            default => 7,
        };

        DB::beginTransaction();
        try {
            // Deduct points
            $pointsCost = (int) $this->pointService->getSetting("premium_cost_{$rewardType}", 0);
            if ($pointsCost > 0) {
                $this->pointService->deductPoints(
                    $user,
                    $pointsCost,
                    'premium_unlock',
                    null,
                    ['reward_type' => $rewardType]
                );
            }

            // Create reward
            $reward = UserReward::create([
                'user_id' => $user->id,
                'reward_type' => $rewardType,
                'status' => 'active',
                'start_date' => now(),
                'end_date' => now()->addDays($durationDays),
                'source' => 'points_redemption',
                'meta' => ['duration_days' => $durationDays, 'points_cost' => $pointsCost],
            ]);

            // Activate premium on user
            $user->update([
                'is_premium' => true,
                'premium_expires_at' => now()->addDays($durationDays),
            ]);

            DB::commit();
            return $reward;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Manually award premium (admin action).
     */
    public function awardPremium(User $user, string $rewardType, string $source = 'admin_award'): UserReward
    {
        $durationDays = match($rewardType) {
            'premium_7_days' => 7,
            'premium_30_days' => 30,
            'premium_90_days' => 90,
            default => 7,
        };

        return UserReward::create([
            'user_id' => $user->id,
            'reward_type' => $rewardType,
            'status' => 'active',
            'start_date' => now(),
            'end_date' => now()->addDays($durationDays),
            'source' => $source,
            'meta' => ['duration_days' => $durationDays],
        ]);
    }

    /**
     * Revoke premium reward.
     */
    public function revokePremium(int $rewardId): void
    {
        $reward = UserReward::findOrFail($rewardId);
        
        DB::beginTransaction();
        try {
            $reward->update(['status' => 'revoked']);

            // Check if user has any other active premium rewards
            $user = $reward->user;
            $hasOtherActivePremium = $user->rewards()
                ->active()
                ->where('reward_type', 'like', 'premium_%')
                ->where('id', '!=', $rewardId)
                ->exists();

            if (!$hasOtherActivePremium && !$user->hasActiveSubscription()) {
                $user->update([
                    'is_premium' => false,
                    'premium_expires_at' => null,
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get user's active premium rewards.
     */
    public function getActivePremiumRewards(User $user)
    {
        return $user->rewards()
            ->active()
            ->where('reward_type', 'like', 'premium_%')
            ->get();
    }

    /**
     * Check and expire premium rewards.
     */
    public function checkExpiredPremium(): void
    {
        $expiredRewards = UserReward::active()
            ->where('reward_type', 'like', 'premium_%')
            ->where('end_date', '<', now())
            ->get();

        foreach ($expiredRewards as $reward) {
            $reward->update(['status' => 'expired']);

            $user = $reward->user;
            $hasOtherActivePremium = $user->rewards()
                ->active()
                ->where('reward_type', 'like', 'premium_%')
                ->exists();

            if (!$hasOtherActivePremium && !$user->hasActiveSubscription()) {
                $user->update([
                    'is_premium' => false,
                    'premium_expires_at' => null,
                ]);
            }
        }
    }

    /**
     * Get premium redemption options.
     */
    public function getPremiumOptions(): array
    {
        return [
            [
                'type' => 'premium_7_days',
                'name' => '7 Days Premium',
                'points_cost' => (int) $this->pointService->getSetting('premium_cost_premium_7_days', 300),
                'duration_days' => 7,
            ],
            [
                'type' => 'premium_30_days',
                'name' => '30 Days Premium',
                'points_cost' => (int) $this->pointService->getSetting('premium_cost_premium_30_days', 1000),
                'duration_days' => 30,
            ],
            [
                'type' => 'premium_90_days',
                'name' => '90 Days Premium',
                'points_cost' => (int) $this->pointService->getSetting('premium_cost_premium_90_days', 2500),
                'duration_days' => 90,
            ],
        ];
    }
}
