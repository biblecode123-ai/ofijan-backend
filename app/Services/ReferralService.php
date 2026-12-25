<?php

namespace App\Services;

use App\Models\FraudLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReferralService
{
    protected PointService $pointService;
    protected FraudDetectionService $fraudService;

    public function __construct(PointService $pointService, FraudDetectionService $fraudService)
    {
        $this->pointService = $pointService;
        $this->fraudService = $fraudService;
    }

    /**
     * Generate referral code for a user.
     */
    public function generateReferralCode(User $user): string
    {
        return $user->generateReferralCode();
    }

    /**
     * Validate referral code.
     */
    public function validateReferralCode(string $code): ?User
    {
        return User::where('referral_code', $code)->first();
    }

    /**
     * Process user registration with referral code.
     */
    public function processReferral(User $user, ?string $referralCode = null): bool
    {
        if (!$referralCode) {
            return false;
        }

        $referrer = $this->validateReferralCode($referralCode);
        if (!$referrer) {
            return false;
        }

        // Check for self-referral fraud
        if ($this->fraudService->isSelfReferral($user, $referrer)) {
            FraudLog::create([
                'user_id' => $user->id,
                'fraud_type' => 'self_referral',
                'severity' => 'high',
                'details' => ['referrer_id' => $referrer->id, 'attempted_code' => $referralCode],
            ]);
            return false;
        }

        return DB::transaction(function () use ($user, $referrer) {
            // Serialize retries for the same student so the registration
            // reward cannot be issued twice by repeated processing.
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->first();
            if (!$lockedUser) {
                return false;
            }

            $lockedReferrer = User::whereKey($referrer->id)->lockForUpdate()->first();
            if (!$lockedReferrer || (int) $lockedUser->id === (int) $lockedReferrer->id) {
                return false;
            }

            if ($lockedUser->referred_by && (int) $lockedUser->referred_by !== (int) $lockedReferrer->id) {
                return false;
            }

            $alreadyAwarded = \App\Models\PointsLedger::where('user_id', $lockedReferrer->id)
                ->where('source_type', 'referral_register')
                ->where('source_id', $lockedUser->id)
                ->exists();

            if (!$lockedUser->referred_by) {
                $lockedUser->update(['referred_by' => $lockedReferrer->id]);
            }

            if (!$alreadyAwarded) {
                $this->pointService->awardPoints(
                    $lockedReferrer,
                    'referral_register',
                    $lockedUser->id,
                    ['referred_user_id' => $lockedUser->id, 'referred_user_email' => $lockedUser->email]
                );
            }

            return !$alreadyAwarded;
        });
    }

    /**
     * Award points when referred user becomes active.
     */
    public function awardActiveReferralPoints(User $user): void
    {
        DB::transaction(function () use ($user) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->first();
            if (!$lockedUser || !$lockedUser->referred_by) {
                return;
            }

            $referrer = User::whereKey($lockedUser->referred_by)->lockForUpdate()->first();
            if (!$referrer) {
                return;
            }

            $alreadyAwarded = \App\Models\PointsLedger::where('user_id', $referrer->id)
                ->where('source_type', 'referral_active')
                ->where('source_id', $lockedUser->id)
                ->exists();

            if ($alreadyAwarded) {
                return;
            }

            $this->pointService->awardPoints(
                $referrer,
                'referral_active',
                $lockedUser->id,
                ['referred_user_id' => $lockedUser->id, 'referred_user_email' => $lockedUser->email]
            );
        });
    }

    /**
     * Get referral statistics for a user.
     */
    public function getReferralStats(User $user): array
    {
        $totalReferrals = $user->referrals()->count();
        $activeReferrals = $user->referrals()
            ->where('is_active', true)
            ->count();

        $pointsFromReferrals = \App\Models\PointsLedger::where('user_id', $user->id)
            ->whereIn('source_type', ['referral_register', 'referral_active'])
            ->sum('points');

        return [
            'total_referrals' => $totalReferrals,
            'active_referrals' => $activeReferrals,
            'points_from_referrals' => (int) $pointsFromReferrals,
            'referral_code' => $user->referral_code,
            'referral_link' => $user->referral_link,
        ];
    }

    /**
     * Get top referrers.
     */
    public function getTopReferrers(int $limit = 10)
    {
        return User::withCount('referrals')
            ->orderByDesc('referrals_count')
            ->limit($limit)
            ->get()
            ->map(function ($user) {
                $pointsFromReferrals = \App\Models\PointsLedger::where('user_id', $user->id)
                    ->whereIn('source_type', ['referral_register', 'referral_active'])
                    ->sum('points');
                
                return [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'total_referrals' => $user->referrals_count,
                    'points_from_referrals' => $pointsFromReferrals,
                ];
            });
    }
}
