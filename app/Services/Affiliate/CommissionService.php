<?php

namespace App\Services\Affiliate;

use App\Models\Affiliate\AffiliateAdRevenue;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Affiliate\AffiliatePremiumCommission;
use App\Models\SubscriptionPayment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CommissionService
{
    public function __construct(
        protected SettingsService $settings,
        protected WalletService $walletService
    ) {}

    /**
     * Get paginated commissions for a promoter.
     */
    public function getByPromoter(string $promoterId, array $filters = []): LengthAwarePaginator
    {
        $perPage = $filters['per_page'] ?? 15;

        $query = AffiliateCommission::where('promoter_id', $promoterId);

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Create commission from ad revenue.
     */
    public function createFromAdRevenue(AffiliateAdRevenue $adRevenue): AffiliateCommission
    {
        return DB::transaction(function () use ($adRevenue) {
            // Serialize retries for the same revenue row before checking its commission.
            $lockedRevenue = AffiliateAdRevenue::whereKey($adRevenue->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $commission = AffiliateCommission::firstOrCreate(
                [
                    'source_type' => AffiliateAdRevenue::class,
                    'source_id' => $lockedRevenue->id,
                ],
                [
                    'promoter_id' => $lockedRevenue->promoter_id,
                    'type' => 'ad',
                    'amount' => $lockedRevenue->commission_amount,
                    'commission_rate' => $lockedRevenue->commission_rate,
                    'currency' => $lockedRevenue->currency ?: 'ETB',
                    'status' => 'pending',
                    'description' => "Ad revenue commission for {$lockedRevenue->revenue_date}",
                ]
            );

            // A retry must not credit the same commission to the wallet twice.
            if ($commission->wasRecentlyCreated) {
                $this->walletService->addPendingBalance(
                    $lockedRevenue->promoter_id,
                    (float) $lockedRevenue->commission_amount
                );
            }

            return $commission;
        });
    }

    /**
     * Create commission from a premium subscription payment.
     */
    public function createFromPremiumPayment(SubscriptionPayment $payment, string $promoterId): AffiliateCommission
    {
        $commissionRate = $this->settings->getPremiumCommissionRate();

        return DB::transaction(function () use ($payment, $promoterId, $commissionRate) {
            // Serialize webhook/job retries for the same subscription payment.
            $lockedPayment = SubscriptionPayment::whereKey($payment->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $premiumCommission = AffiliatePremiumCommission::firstOrCreate(
                ['subscription_payment_id' => $lockedPayment->id],
                [
                    'user_id' => $lockedPayment->user_id,
                    'promoter_id' => $promoterId,
                    'premium_amount' => $lockedPayment->amount,
                    'commission_rate' => $commissionRate,
                    'commission_amount' => round($lockedPayment->amount * ($commissionRate / 100), 2),
                    'currency' => 'ETB',
                    'status' => 'pending',
                ]
            );

            $commission = AffiliateCommission::firstOrCreate(
                [
                    'source_type' => AffiliatePremiumCommission::class,
                    'source_id' => $premiumCommission->id,
                ],
                [
                    'promoter_id' => $promoterId,
                    'type' => 'premium',
                    'amount' => $premiumCommission->commission_amount,
                    'commission_rate' => $premiumCommission->commission_rate,
                    'currency' => $premiumCommission->currency ?: 'ETB',
                    'status' => 'pending',
                    'description' => "Premium subscription commission for payment #{$lockedPayment->id}",
                ]
            );

            // Only the first successful commission creation credits the wallet.
            if ($commission->wasRecentlyCreated) {
                $this->walletService->addPendingBalance(
                    $promoterId,
                    (float) $premiumCommission->commission_amount
                );
            }

            Log::info('Premium commission processed', [
                'promoter_id' => $promoterId,
                'payment_id' => $lockedPayment->id,
                'amount' => $premiumCommission->commission_amount,
                'created' => $commission->wasRecentlyCreated,
            ]);

            return $commission;
        });
    }

    /**
     * Create a bonus commission manually.
     */
    public function createBonus(string $promoterId, float $amount, string $description, ?int $createdBy = null): AffiliateCommission
    {
        return DB::transaction(function () use ($promoterId, $amount, $description, $createdBy) {
            $commission = AffiliateCommission::create([
                'promoter_id' => $promoterId,
                'type' => 'bonus',
                'amount' => $amount,
                'commission_rate' => 100,
                'currency' => 'ETB',
                'status' => 'approved', // Bonus is immediately approved
                'description' => $description,
                'created_by' => $createdBy,
            ]);

            $this->walletService->addApprovedBalance($promoterId, $amount);

            return $commission;
        });
    }

    /**
     * Approve a commission.
     */
    public function approve(string $commissionId, int $adminId): AffiliateCommission
    {
        return DB::transaction(function () use ($commissionId, $adminId) {
            $commission = AffiliateCommission::whereKey($commissionId)->lockForUpdate()->firstOrFail();

            if ($commission->status === 'approved') {
                return $commission;
            }

            if ($commission->status !== 'pending') {
                throw new \DomainException('Only pending commissions can be approved.');
            }

            $commission->update([
                'status' => 'approved',
                'approved_by' => $adminId,
                'approved_at' => now(),
            ]);

            $this->walletService->movePendingToApproved($commission->promoter_id, (float) $commission->amount);

            return $commission->fresh();
        });
    }

    /**
     * Reject a commission.
     */
    public function reject(string $commissionId, string $reason, int $adminId): AffiliateCommission
    {
        return DB::transaction(function () use ($commissionId, $reason, $adminId) {
            $commission = AffiliateCommission::whereKey($commissionId)->lockForUpdate()->firstOrFail();

            if ($commission->status === 'rejected') {
                return $commission;
            }

            if ($commission->status !== 'pending') {
                throw new \DomainException('Only pending commissions can be rejected.');
            }

            $commission->update([
                'status' => 'rejected',
                'admin_notes' => $reason,
            ]);

            $this->walletService->deductPendingBalance($commission->promoter_id, (float) $commission->amount);

            return $commission->fresh();
        });
    }

    /**
     * Mark commission as paid.
     */
    public function markAsPaid(string $commissionId, string $transactionRef): AffiliateCommission
    {
        return DB::transaction(function () use ($commissionId, $transactionRef) {
            $commission = AffiliateCommission::whereKey($commissionId)->lockForUpdate()->firstOrFail();

            if ($commission->status === 'paid') {
                return $commission;
            }

            if ($commission->status !== 'approved') {
                throw new \DomainException('Only approved commissions can be marked as paid.');
            }

            $commission->update([
                'status' => 'paid',
                'paid_at' => now(),
                'transaction_reference' => $transactionRef,
            ]);

            $this->walletService->moveApprovedToPaid($commission->promoter_id, (float) $commission->amount);

            return $commission->fresh();
        });
    }

    /**
     * Release pending commissions that have passed the holding period.
     */
    public function releasePending(): int
    {
        $holdingDays = $this->settings->getHoldingDays();
        $cutoff = now()->subDays($holdingDays);
        $released = 0;

        DB::transaction(function () use ($cutoff, &$released) {
            AffiliateCommission::where('status', 'pending')
                ->where('created_at', '<=', $cutoff)
                ->orderBy('id')
                ->lockForUpdate()
                ->chunkById(100, function ($commissions) use (&$released) {
                    foreach ($commissions as $commission) {
                        // Change status and wallet balances in the same transaction.
                        $commission->update([
                            'status' => 'approved',
                            'approved_at' => now(),
                        ]);

                        $this->walletService->movePendingToApproved(
                            $commission->promoter_id,
                            (float) $commission->amount
                        );

                        $released++;
                    }
                });
        });

        Log::info("Released {$released} pending commissions");
        return $released;
    }
}
