<?php

namespace App\Http\Controllers\Api\V1\Payment;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Jobs\Affiliate\ProcessPremiumCommission;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends BaseController
{
    public function myPayments(Request $request)
    {
        $user = $request->user();
        $payments = $user->subscriptionPayments()->with('plan')->orderBy('created_at', 'desc')->paginate(10);

        return $this->paginatedResponse($payments);
    }

    public function initiate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $plan = Plan::findOrFail($request->plan_id);
        $user = $request->user();

        $payment = SubscriptionPayment::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'status' => 'pending',
        ]);

        return $this->createdResponse([
            'payment' => $payment,
            'plan' => $plan,
        ], 'Payment initiated successfully');
    }

    public function submitPaymentProof(Request $request, TelegramService $telegramService)
    {
        \Log::info('Payment proof submission attempt', [
            'request_data' => $request->all(),
            'has_file' => $request->hasFile('screenshot'),
            'file_info' => $request->hasFile('screenshot') ? [
                'name' => $request->file('screenshot')->getClientOriginalName(),
                'size' => $request->file('screenshot')->getSize(),
                'mime' => $request->file('screenshot')->getMimeType(),
            ] : null,
        ]);

        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
            'amount' => 'required|numeric|min:0',
            'transaction_id' => 'nullable|string|unique:subscription_payments,transaction_id',
            'payment_method' => 'nullable|string',
            'screenshot' => 'required|image|mimes:jpg,jpeg,png|max:4096',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            \Log::error('Payment proof validation failed', [
                'errors' => $validator->errors()->toArray(),
                'request_data' => $request->all(),
            ]);
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $user = $request->user();

        $transactionId = $request->transaction_id ?? 'MANUAL-' . $user->id . '-' . now()->timestamp;
        $paymentMethod = $request->payment_method ?? 'Manual';

        $path = $request->file('screenshot')->store('payments/proofs', 'public');

        $payment = SubscriptionPayment::create([
            'user_id' => $user->id,
            'plan_id' => $request->plan_id,
            'amount' => $request->amount,
            'transaction_id' => $transactionId,
            'payment_method' => $paymentMethod,
            'screenshot' => $path,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        try {
            $telegramService->notifyAdmins(
                "💰 <b>New Manual Payment Proof</b>\n\n" .
                "User: {$user->name}\n" .
                "Email: {$user->email}\n" .
                "Amount: {$request->amount} ETB\n" .
                "Method: {$paymentMethod}\n" .
                "TX ID: {$transactionId}\n\n" .
                "Please review in Admin Panel."
            );
        } catch (\Exception $e) {
            \Log::error("Telegram notification failed: " . $e->getMessage());
        }

        return $this->createdResponse([
            'payment' => $payment,
        ], 'Payment proof submitted successfully and is pending review.');
    }

    public function index()
    {
        $payments = SubscriptionPayment::with(['user', 'plan'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($payments);
    }

    public function pending()
    {
        $payments = SubscriptionPayment::with(['user', 'plan'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return $this->paginatedResponse($payments);
    }

    public function approve(Request $request, $id, TelegramService $telegramService)
    {
        $payment = SubscriptionPayment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return $this->errorResponse('Payment is not pending', 400);
        }

        $admin = $request->user();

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

        $user->update([
            'is_premium' => true,
            'premium_expires_at' => $endDate,
        ]);

        // Dispatch premium commission for affiliate promoters
        ProcessPremiumCommission::dispatch($payment->id);

        try {
            $telegramService->notifyAdmins("✅ <b>Payment Approved!</b>\n\nUser: {$user->name}\nPremium status activated until: " . $endDate->format('M d, Y'));
        } catch (\Exception $e) {
            \Log::error("Telegram notification failed: " . $e->getMessage());
        }

        return $this->successResponse([
            'payment' => $payment->fresh(),
            'subscription' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ], 'Payment approved successfully');
    }

    public function reject(Request $request, $id)
    {
        $payment = SubscriptionPayment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return $this->errorResponse('Payment is not pending', 400);
        }

        $admin = $request->user();

        $payment->update([
            'status' => 'rejected',
            'admin_id' => $admin->id,
        ]);

        return $this->successResponse([
            'payment' => $payment->fresh(),
        ], 'Payment rejected successfully');
    }
}
