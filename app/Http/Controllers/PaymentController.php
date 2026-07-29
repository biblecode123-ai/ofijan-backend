<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    /**
     * Get current user's payments.
     * GET /api/payments/my
     */
    public function myPayments(Request $request)
    {
        $user = $request->user();
        $payments = $user->subscriptionPayments()->with('plan')->orderBy('created_at', 'desc')->paginate(10);

        return response()->json(['payments' => $payments]);
    }

    /**
     * Alias for myPayments — used by the legacy /user/payments route.
     * GET /api/user/payments
     */
    public function userPayments(Request $request)
    {
        return $this->myPayments($request);
    }

    /**
     * Initiate a payment.
     * POST /api/payments/initiate
     */
    public function initiate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $plan = Plan::findOrFail($request->plan_id);
        $user = $request->user();

        $payment = SubscriptionPayment::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Payment initiated successfully',
            'payment' => $payment,
            'plan' => $plan,
        ], 201);
    }

    /**
     * Submit payment proof with additional details.
     * POST /api/payments/submit-proof
     */
    public function submitPaymentProof(Request $request, TelegramService $telegramService)
    {
        \Log::info('Payment proof submission attempt', [
            'request_data' => $request->all(),
            'has_file' => $request->hasFile('screenshot'),
            'file_info' => $request->hasFile('screenshot') ? [
                'name' => $request->file('screenshot')->getClientOriginalName(),
                'size' => $request->file('screenshot')->getSize(),
                'mime' => $request->file('screenshot')->getMimeType(),
            ] : null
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
                'request_data' => $request->all()
            ]);
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        // Auto-generate transaction_id if not provided
        $transactionId = $request->transaction_id ?? 'MANUAL-' . $user->id . '-' . now()->timestamp;

        // Default payment method to "Manual" if not provided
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

        return response()->json([
            'success' => true,
            'message' => 'Payment proof submitted successfully and is pending review.',
            'payment' => $payment
        ], 201);
    }

    /**
     * List all payments (admin).
     * GET /api/admin/payments
     */
    public function index()
    {
        $payments = SubscriptionPayment::with(['user', 'plan'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json(['payments' => $payments]);
    }

    /**
     * List pending payments (admin).
     * GET /api/admin/payments/pending
     */
    public function pending()
    {
        $payments = SubscriptionPayment::with(['user', 'plan'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return response()->json(['payments' => $payments]);
    }

    /**
     * Approve a payment (admin).
     * POST /api/admin/payments/{id}/approve
     */
    public function approve(Request $request, $id, TelegramService $telegramService)
    {
        $payment = SubscriptionPayment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return response()->json(['error' => 'Payment is not pending'], 400);
        }

        $admin = $request->user();

        // Update payment status
        $payment->update([
            'status' => 'approved',
            'admin_id' => $admin->id,
            'approved_at' => now(),
        ]);

        $plan = $payment->plan;
        $user = $payment->user;

        // Calculate subscription dates
        $startDate = now();
        $endDate = now()->addDays($plan->duration_days);

        // Create subscription
        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
            'source' => 'payment',
            'created_by' => $admin->id,
        ]);

        // Update user premium status
        $user->update([
            'is_premium' => true,
            'premium_expires_at' => $endDate,
        ]);

        // Notify admins of the success
        try {
            $telegramService->notifyAdmins("✅ <b>Payment Approved!</b>\n\nUser: {$user->name}\nPremium status activated until: " . $endDate->format('M d, Y'));
        } catch (\Exception $e) {
            \Log::error("Telegram notification failed: " . $e->getMessage());
        }

        return response()->json([
            'message' => 'Payment approved successfully',
            'payment' => $payment->fresh(),
            'subscription' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Reject a payment (admin).
     * POST /api/admin/payments/{id}/reject
     */
    public function reject(Request $request, $id)
    {
        $payment = SubscriptionPayment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return response()->json(['error' => 'Payment is not pending'], 400);
        }

        $admin = $request->user();

        $payment->update([
            'status' => 'rejected',
            'admin_id' => $admin->id,
        ]);

        return response()->json([
            'message' => 'Payment rejected successfully',
            'payment' => $payment->fresh(),
        ]);
    }
}
