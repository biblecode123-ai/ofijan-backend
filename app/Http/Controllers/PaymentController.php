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
     * Upload payment proof/screenshot.
     * POST /api/payments/upload-proof
     */
    public function uploadProof(Request $request, TelegramService $telegramService)
    {
        $validator = Validator::make($request->all(), [
            'payment_id' => 'required|exists:subscription_payments,id',
            'screenshot' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $payment = SubscriptionPayment::where('id', $request->payment_id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $payment) {
            return response()->json(['error' => 'Payment not found'], 404);
        }

        if ($payment->status !== 'pending') {
            return response()->json(['error' => 'Payment already processed'], 400);
        }

        // Store the screenshot
        $path = $request->file('screenshot')->store('payments', 'public');

        $payment->update([
            'screenshot' => $path,
        ]);

        return response()->json([
            'message' => 'Payment proof uploaded successfully',
            'payment' => $payment,
        ]);

        // Notify admins
        $telegramService->notifyAdmins("💰 <b>New Payment Proof Uploaded!</b>\n\nUser: {$payment->user->name}\nAmount: {$payment->amount} ETB\nPlan: " . ($payment->plan->name ?? 'N/A') . "\n\nPlease review it in the Admin Panel.");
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

        return response()->json([
            'message' => 'Payment approved successfully',
            'payment' => $payment->fresh(),
            'subscription' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);

        // Notify admins of the success
        $telegramService->notifyAdmins("✅ <b>Payment Approved!</b>\n\nUser: {$user->name}\nPremium status activated until: " . $endDate->format('M d, Y'));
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
