<?php

namespace App\Services\Affiliate;

use App\Models\Affiliate\AffiliateWallet;
use App\Models\Affiliate\AffiliateWithdrawal;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WithdrawalService
{
    public function __construct(
        protected WalletService $walletService,
        protected SettingsService $settings
    ) {}

    /**
     * Get paginated withdrawals for a promoter.
     */
    public function getByPromoter(string $promoterId, array $filters = []): LengthAwarePaginator
    {
        $perPage = min(100, max(1, (int) ($filters['per_page'] ?? 15)));

        $query = AffiliateWithdrawal::where('promoter_id', $promoterId);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get all withdrawals (admin view).
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $perPage = min(100, max(1, (int) ($filters['per_page'] ?? 15)));

        $query = AffiliateWithdrawal::with(['promoter.user']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['promoter_id'])) {
            $query->where('promoter_id', $filters['promoter_id']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Request a withdrawal.
     */
    public function request(string $promoterId, array $data): AffiliateWithdrawal
    {
        $amount = (float) $data['amount'];
        $minimumWithdrawal = $this->settings->getMinimumWithdrawal();

        if ($amount < $minimumWithdrawal) {
            throw new \InvalidArgumentException("Minimum withdrawal amount is {$minimumWithdrawal}");
        }

        return DB::transaction(function () use ($promoterId, $data, $amount) {
            $wallet = $this->walletService->getOrCreate($promoterId);
            $wallet = AffiliateWallet::whereKey($wallet->getKey())->lockForUpdate()->firstOrFail();

            $reservedAmount = AffiliateWithdrawal::where('promoter_id', $promoterId)
                ->whereIn('status', ['pending', 'approved'])
                ->sum('amount');
            $availableAmount = max(0, (float) $wallet->approved_balance - (float) $reservedAmount);

            if ($availableAmount < $amount) {
                throw new \InvalidArgumentException('Insufficient withdrawable balance');
            }

            $fee = $this->calculateFee($amount, $data['payment_method'] ?? 'manual');
            $withdrawal = AffiliateWithdrawal::create([
                'promoter_id' => $promoterId,
                'transaction_reference' => $this->generateTransactionRef(),
                'amount' => $amount,
                'fee' => $fee,
                'net_amount' => $amount - $fee,
                'payment_method' => $data['payment_method'] ?? 'manual',
                'payment_details' => $data['payment_details'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => 'pending',
            ]);

            $this->walletService->recalculateWithdrawable($promoterId);

            Log::info('Withdrawal requested', [
                'promoter_id' => $promoterId,
                'amount' => $amount,
                'reference' => $withdrawal->transaction_reference,
            ]);

            return $withdrawal;
        });
    }

    /**
     * Approve a withdrawal request.
     */
    public function approve(string $withdrawalId, int $adminId): AffiliateWithdrawal
    {
        return DB::transaction(function () use ($withdrawalId, $adminId) {
            $withdrawal = AffiliateWithdrawal::whereKey($withdrawalId)->lockForUpdate()->firstOrFail();

            if ($withdrawal->status === 'approved') {
                return $withdrawal;
            }

            if ($withdrawal->status !== 'pending') {
                throw new \DomainException('Only pending withdrawals can be approved.');
            }

            $withdrawal->update([
                'status' => 'approved',
                'approved_by' => $adminId,
                'approved_at' => now(),
            ]);

            return $withdrawal->fresh();
        });
    }

    /**
     * Mark withdrawal as paid.
     */
    public function markAsPaid(string $withdrawalId, ?string $transactionRef = null): AffiliateWithdrawal
    {
        return DB::transaction(function () use ($withdrawalId, $transactionRef) {
            $withdrawal = AffiliateWithdrawal::whereKey($withdrawalId)->lockForUpdate()->firstOrFail();

            if ($withdrawal->status === 'paid') {
                return $withdrawal;
            }

            if ($withdrawal->status !== 'approved') {
                throw new \DomainException('Only approved withdrawals can be marked as paid.');
            }

            $withdrawal->update([
                'status' => 'paid',
                'paid_at' => now(),
                'transaction_reference' => $transactionRef ?? $withdrawal->transaction_reference,
            ]);

            $this->walletService->moveApprovedToPaid(
                $withdrawal->promoter_id,
                (float) $withdrawal->amount
            );
            $this->walletService->recalculateWithdrawable($withdrawal->promoter_id);

            Log::info('Withdrawal paid', [
                'withdrawal_id' => $withdrawalId,
                'promoter_id' => $withdrawal->promoter_id,
                'amount' => $withdrawal->amount,
            ]);

            return $withdrawal->fresh();
        });
    }

    /**
     * Reject a withdrawal request.
     */
    public function reject(string $withdrawalId, string $reason, int $adminId): AffiliateWithdrawal
    {
        return DB::transaction(function () use ($withdrawalId, $reason, $adminId) {
            $withdrawal = AffiliateWithdrawal::whereKey($withdrawalId)->lockForUpdate()->firstOrFail();

            if ($withdrawal->status === 'rejected') {
                return $withdrawal;
            }

            if (!in_array($withdrawal->status, ['pending', 'approved'], true)) {
                throw new \DomainException('Only pending or approved withdrawals can be rejected.');
            }

            $withdrawal->update([
                'status' => 'rejected',
                'admin_notes' => $reason,
                'rejected_at' => now(),
            ]);

            $this->walletService->recalculateWithdrawable($withdrawal->promoter_id);

            return $withdrawal->fresh();
        });
    }

    /**
     * Calculate withdrawal fee based on payment method.
     */
    protected function calculateFee(float $amount, string $method): float
    {
        return match ($method) {
            'telebirr' => $amount * 0.01, // 1% fee
            'cbe' => 0, // No fee for bank transfer
            'bank' => 0,
            default => $amount * 0.02, // 2% for other methods
        };
    }

    /**
     * Generate a unique transaction reference.
     */
    protected function generateTransactionRef(): string
    {
        return 'WTH-' . strtoupper(Str::random(4)) . '-' . time();
    }
}
