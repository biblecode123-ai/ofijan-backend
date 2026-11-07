<?php

namespace App\Http\Controllers\Api\V1\Payment;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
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
        $user = $request->user();

        // Check if student already has a pending payment proof under review
        $existingPending = SubscriptionPayment::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($existingPending) {
            return $this->errorResponse(
                'You already have a payment proof pending admin review. Please wait for the current payment to be processed before submitting another.',
                409
            );
        }

        \Log::info('Payment proof submission attempt', [
            'user_id' => $user->id,
            'request_data' => $request->except(['screenshot']),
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
            'screenshot' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            \Log::error('Payment proof validation failed', [
                'errors' => $validator->errors()->toArray(),
                'request_data' => $request->except(['screenshot']),
            ]);
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $transactionId = $request->transaction_id ?? 'MANUAL-' . $user->id . '-' . now()->timestamp;
        $paymentMethod = $request->payment_method ?? 'Manual';

        try {
            $path = $request->file('screenshot')->store('payments/proofs', 'public');
        } catch (\Exception $e) {
            \Log::error('Failed to store payment proof screenshot: ' . $e->getMessage(), ['exception' => $e]);
            return $this->errorResponse('Failed to upload receipt file. Please check file format and try again.', 500);
        }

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

    public function show($id)
    {
        $payment = SubscriptionPayment::with(['user.department', 'plan', 'admin'])->findOrFail($id);

        $screenshotUrl = null;
        if ($payment->screenshot) {
            $screenshotUrl = \Storage::disk('public')->url($payment->screenshot);
            if (!str_starts_with($screenshotUrl, 'http')) {
                $screenshotUrl = url($screenshotUrl);
            }
        }

        return response()->json([
            'success' => true,
            'student' => [
                'id' => $payment->user?->id,
                'name' => $payment->user?->name,
                'email' => $payment->user?->email,
                'department' => $payment->user?->department?->name ?? null,
            ],
            'plan' => [
                'id' => $payment->plan?->id,
                'name' => $payment->plan?->name,
                'price' => (float) ($payment->plan?->price ?? 0),
                'duration_days' => $payment->plan?->duration_days ?? 30,
                'currency' => 'ETB',
            ],
            'payment' => [
                'id' => $payment->id,
                'status' => $payment->status,
                'status_label' => ucfirst($payment->status),
                'amount' => (float) $payment->amount,
                'payment_method' => $payment->payment_method,
                'transaction_id' => $payment->transaction_id,
                'notes' => $payment->notes,
                'admin_note' => $payment->notes,
                'submitted_at' => $payment->created_at?->toIso8601String(),
                'receipt_uploaded_at' => $payment->created_at?->toIso8601String(),
            ],
            'receipt' => [
                'screenshot_url' => $screenshotUrl,
            ],
            'admin_action' => $payment->admin ? [
                'admin_id' => $payment->admin->id,
                'admin_name' => $payment->admin->name,
                'approved_at' => $payment->approved_at?->toIso8601String() ?? $payment->updated_at?->toIso8601String(),
            ] : null,
            'data' => $payment,
        ]);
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
            'premium_started_at' => $startDate,
            'premium_expires_at' => $endDate,
        ]);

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
