<?php

namespace App\Services;

use App\Models\SubscriptionPayment;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\User;
use App\Notifications\PaymentApprovedNotification;
use App\Notifications\PaymentRejectedNotification;
use App\Notifications\PaymentReUploadRequestedNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SubscriptionPaymentService
{
    public function createPayment(User $user, array $data): SubscriptionPayment
    {
        $plan = Plan::findOrFail($data['plan_id']);

        return SubscriptionPayment::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'plan_name' => $plan->name,
            'plan_price' => $plan->price,
            'payment_account_id' => $data['payment_account_id'] ?? null,
            'amount' => $data['amount'] ?? $plan->price,
            'payment_method' => $data['payment_method'] ?? null,
            'transaction_id' => $data['transaction_id'] ?? null,
            'screenshot' => $data['screenshot'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
            'receipt_uploaded_at' => now(),
        ]);
    }

    public function approvePayment(int $paymentId, User $admin): SubscriptionPayment
    {
        DB::beginTransaction();
        try {
            $payment = SubscriptionPayment::with('plan', 'user')->findOrFail($paymentId);

            if ($payment->status !== 'pending') {
                throw new \Exception('Payment can only be approved if status is pending.');
            }

            // Block approval for zero-amount payments (covers snapshot, stored amount, and live plan price)
            $checkAmount = $payment->plan_price ?? $payment->amount ?? $payment->plan->price ?? 0;
            if ((float) $checkAmount <= 0) {
                throw new \Exception('Cannot approve payment for a free plan.');
            }

            $payment->update([
                'status' => 'approved',
                'admin_id' => $admin->id,
                'approved_at' => now(),
            ]);

            $plan = $payment->plan;
            $user = $payment->user;

            $startDate = now();
            $endDate = now()->addDays($plan->duration_days);

            Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'active',
                'source' => 'payment',
                'created_by' => $admin->id,
            ]);

            $user->activatePremium($plan->duration_days);

            DB::commit();

            $payment->load('user', 'plan', 'admin', 'paymentAccount');

            // Notify student
            try {
                $user->notify(new PaymentApprovedNotification($payment));
            } catch (\Exception $e) {
                Log::error('Failed to send payment approved notification: ' . $e->getMessage());
            }

            return $payment;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function rejectPayment(int $paymentId, User $admin, ?string $reason = null): SubscriptionPayment
    {
        $payment = SubscriptionPayment::findOrFail($paymentId);

        if (!in_array($payment->status, ['pending', 're_upload_requested'])) {
            throw new \Exception('Payment can only be rejected if status is pending or re-upload requested.');
        }

        $payment->update([
            'status' => 'rejected',
            'admin_id' => $admin->id,
            'admin_note' => $reason,
        ]);

        $payment->load('user', 'plan', 'admin');

        // Notify student
        try {
            $payment->user->notify(new PaymentRejectedNotification($payment));
        } catch (\Exception $e) {
            Log::error('Failed to send payment rejected notification: ' . $e->getMessage());
        }

        return $payment;
    }

    public function requestReUpload(int $paymentId, User $admin, string $reason): SubscriptionPayment
    {
        $payment = SubscriptionPayment::with('plan', 'user')->findOrFail($paymentId);

        if (!in_array($payment->status, ['pending', 're_upload_requested'])) {
            throw new \Exception('Can only request re-upload for pending or previously requested payments.');
        }

        $payment->update([
            'status' => 're_upload_requested',
            'admin_id' => $admin->id,
            'admin_note' => $reason,
        ]);

        $payment->load('user', 'plan', 'admin');

        // Notify student
        try {
            $payment->user->notify(new PaymentReUploadRequestedNotification($payment));
        } catch (\Exception $e) {
            Log::error('Failed to send re-upload notification: ' . $e->getMessage());
        }

        return $payment;
    }

    public function reUploadPayment(int $paymentId, User $user, array $data): SubscriptionPayment
    {
        $payment = SubscriptionPayment::findOrFail($paymentId);

        if ($payment->user_id !== $user->id) {
            throw new \Exception('You can only re-upload to your own payment request.');
        }

        if ($payment->status !== 're_upload_requested') {
            throw new \Exception('This payment request is not awaiting re-upload.');
        }

        $updateData = [
            'status' => 'pending',
            'receipt_uploaded_at' => now(),
            'admin_note' => null,
        ];

        if (isset($data['screenshot'])) {
            $updateData['screenshot'] = $data['screenshot'];
        }
        if (isset($data['transaction_id'])) {
            $updateData['transaction_id'] = $data['transaction_id'];
        }
        if (isset($data['payment_method'])) {
            $updateData['payment_method'] = $data['payment_method'];
        }
        if (isset($data['notes'])) {
            $updateData['notes'] = $data['notes'];
        }

        $payment->update($updateData);

        return $payment->load('plan', 'paymentAccount');
    }

    public function activatePremium(User $user, Plan $plan): void
    {
        $user->activatePremium($plan->duration_days);
    }

    public function getUserPaymentHistory(User $user, int $perPage = 15)
    {
        return SubscriptionPayment::with('plan', 'admin', 'paymentAccount')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate($perPage);
    }

    public function getPendingPayments()
    {
        return SubscriptionPayment::with('user', 'plan', 'paymentAccount')
            ->pending()
            ->latest()
            ->get();
    }

    public function getPaymentDetails(int $paymentId): SubscriptionPayment
    {
        return SubscriptionPayment::with([
            'user',
            'plan',
            'admin',
            'paymentAccount',
        ])->findOrFail($paymentId);
    }

    public function getReports(): array
    {
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $startOfYear = $now->copy()->startOfYear();

        $pendingCount = SubscriptionPayment::pending()->count();
        $approvedCount = SubscriptionPayment::approved()->count();
        $rejectedCount = SubscriptionPayment::rejected()->count();
        $reUploadCount = SubscriptionPayment::reUploadRequested()->count();

        $monthlyRevenue = SubscriptionPayment::approved()
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $yearlyRevenue = SubscriptionPayment::approved()
            ->whereBetween('created_at', [$startOfYear, $now])
            ->sum('amount');

        $totalRevenue = SubscriptionPayment::approved()->sum('amount');

        // Revenue by month (last 6 months)
        $byMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            $monthRevenue = SubscriptionPayment::approved()
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('amount');

            $monthApproved = SubscriptionPayment::approved()
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();

            $byMonth[] = [
                'month' => $month->format('M'),
                'year' => $month->year,
                'revenue' => round($monthRevenue, 2),
                'approved_count' => $monthApproved,
            ];
        }

        // Payment method distribution
        $paymentMethodDistribution = SubscriptionPayment::select('payment_method', DB::raw('count(*) as count'))
            ->whereNotNull('payment_method')
            ->groupBy('payment_method')
            ->get();

        // Popular plans
        $popularPlans = Plan::withCount('subscriptions')
            ->orderBy('subscriptions_count', 'desc')
            ->get()
            ->map(fn($plan) => [
                'id' => $plan->id,
                'name' => $plan->name,
                'subscriptions_count' => $plan->subscriptions_count,
            ]);

        $approvalRate = ($approvedCount + $rejectedCount) > 0
            ? round(($approvedCount / ($approvedCount + $rejectedCount)) * 100, 1)
            : 0;

        return [
            'summary' => [
                'pending_payments' => $pendingCount,
                'approved_payments' => $approvedCount,
                'rejected_payments' => $rejectedCount,
                're_upload_requested' => $reUploadCount,
                'monthly_revenue' => round($monthlyRevenue, 2),
                'yearly_revenue' => round($yearlyRevenue, 2),
                'total_revenue' => round($totalRevenue, 2),
                'approval_rate' => $approvalRate,
                'currency' => 'ETB',
            ],
            'by_month' => $byMonth,
            'payment_method_distribution' => $paymentMethodDistribution,
            'popular_plans' => $popularPlans,
        ];
    }
}
