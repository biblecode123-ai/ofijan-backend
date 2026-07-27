<?php

namespace App\Services;

use App\Models\SubscriptionPayment;
use App\Models\Subscription;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubscriptionPaymentService
{
    /**
     * Create a new subscription payment.
     *
     * @param  User  $user
     * @param  array  $data
     * @return SubscriptionPayment
     */
    public function createPayment(User $user, array $data): SubscriptionPayment
    {
        $plan = Plan::findOrFail($data['plan_id']);

        return SubscriptionPayment::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'amount' => $data['amount'] ?? $plan->price,
            'payment_method' => $data['payment_method'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'screenshot' => $data['screenshot'] ?? null,
            'status' => 'pending',
        ]);
    }

    /**
     * Approve a subscription payment and activate premium.
     *
     * @param  int  $paymentId
     * @param  User  $admin
     * @return SubscriptionPayment
     */
    public function approvePayment(int $paymentId, User $admin): SubscriptionPayment
    {
        DB::beginTransaction();
        try {
            $payment = SubscriptionPayment::with('plan', 'user')->findOrFail($paymentId);

            if ($payment->status !== 'pending') {
                throw new \Exception('Payment can only be approved if status is pending.');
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

            return $payment->load('user', 'plan', 'admin');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Reject a subscription payment.
     *
     * @param  int  $paymentId
     * @param  User  $admin
     * @param  string|null  $reason
     * @return SubscriptionPayment
     */
    public function rejectPayment(int $paymentId, User $admin, ?string $reason = null): SubscriptionPayment
    {
        $payment = SubscriptionPayment::findOrFail($paymentId);

        if ($payment->status !== 'pending') {
            throw new \Exception('Payment can only be rejected if status is pending.');
        }

        $payment->update([
            'status' => 'rejected',
            'admin_id' => $admin->id,
            'notes' => $reason,
        ]);

        return $payment->load('user', 'plan', 'admin');
    }

    /**
     * Activate premium for a user.
     *
     * @param  User  $user
     * @param  Plan  $plan
     * @return void
     */
    public function activatePremium(User $user, Plan $plan): void
    {
        $user->activatePremium($plan->duration_days);
    }

    /**
     * Get user's payment history.
     *
     * @param  User  $user
     * @param  int  $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getUserPaymentHistory(User $user, int $perPage = 15)
    {
        return SubscriptionPayment::with('plan', 'admin')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get pending payments for admin review.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getPendingPayments()
    {
        return SubscriptionPayment::with('user', 'plan')
            ->pending()
            ->latest()
            ->get();
    }
}
