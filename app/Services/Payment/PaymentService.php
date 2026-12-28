<?php

namespace App\Services\Payment;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Services\SubscriptionPaymentService;
use App\Services\TelegramService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PaymentService
{
    protected TelegramService $telegramService;

    public function __construct(
        TelegramService $telegramService,
        protected SubscriptionPaymentService $subscriptionPaymentService
    ) {
        $this->telegramService = $telegramService;
    }

    public function myPayments(User $user, int $perPage = 10): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $user->subscriptionPayments()->with('plan')->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function initiate(int $planId, User $user): array
    {
        $plan = Plan::findOrFail($planId);

        // Delegate through the shared, race-safe flow (row lock + partial
        // unique index on open requests) so this class can never create a
        // duplicate open request or trip the unique index with a 500.
        $payment = $this->subscriptionPaymentService->initiatePayment($user, $plan->id);

        return [
            'payment' => $payment,
            'plan' => $plan,
        ];
    }

    public function submitPaymentProof(User $user, array $data, $screenshotFile): array
    {
        $transactionId = $data['transaction_id'] ?? 'MANUAL-' . $user->id . '-' . now()->timestamp;
        $paymentMethod = $data['payment_method'] ?? 'Manual';

        $path = $screenshotFile->store('payments/proofs', 'public');
        if (!is_string($path) || $path === '') {
            throw new \\RuntimeException('The payment receipt could not be stored.');
        }

        // Delegate the whole reuse-or-create flow (row lock + partial unique
        // index) to the shared service instead of a blind insert, so this
        // surface can never bypass the duplicate-open invariant either.
        try {
            $payment = $this->subscriptionPaymentService->submitPaymentProof($user, [
                'plan_id'        => $data['plan_id'],
                'amount'         => $data['amount'],
                'transaction_id' => $transactionId,
                'payment_method' => $paymentMethod,
                'notes'          => $data['notes'] ?? null,
            ], $path);
        } catch (\\Throwable $e) {
            // The DB transaction cannot roll back a public-disk upload.
            Storage::disk('public')->delete($path);
            throw $e;
        }

        try {
            $this->telegramService->notifyAdmins(
                "💰 <b>New Manual Payment Proof</b>\n\n" .
                "User: {$user->name}\n" .
                "Email: {$user->email}\n" .
                "Amount: {$data['amount']} ETB\n" .
                "Method: {$paymentMethod}\n" .
                "TX ID: {$transactionId}\n\n" .
                "Please review in Admin Panel."
            );
        } catch (\Exception $e) {
            Log::error("Telegram notification failed: " . $e->getMessage());
        }

        return ['payment' => $payment];
    }

    public function getPaginated(int $perPage = 10): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return SubscriptionPayment::with(['user', 'plan'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getPending(int $perPage = 10): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return SubscriptionPayment::with(['user', 'plan'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->paginate($perPage);
    }

    public function approve(SubscriptionPayment $payment, User $admin): SubscriptionPayment
    {
        // Use the single approval authority so every payment path copies the
        // immutable department snapshot and receives the same idempotency guards.
        return $this->subscriptionPaymentService->approvePayment($payment->id, $admin);
    }

    public function reject(SubscriptionPayment $payment, User $admin): SubscriptionPayment
    {
        // Keep every legacy caller on the same guarded workflow as the V1 API:
        // Chapa must be provider-verified, and audit + student notification
        // must not be skipped by this compatibility service.
        return $this->subscriptionPaymentService->rejectPayment(
            (int) $payment->id,
            $admin
        );
    }
}
