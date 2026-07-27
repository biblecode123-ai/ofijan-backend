<?php

namespace App\Http\Controllers\Api\V1\Payment;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Jobs\Affiliate\ProcessPremiumCommission;
use App\Services\TelegramService;
use App\Services\SubscriptionPaymentService;
use Illuminate\Http\Request;

class PaymentController extends BaseController
{
    public function __construct(
        protected SubscriptionPaymentService $paymentService
    ) {}

    public function myPayments(Request $request)
    {
        $payments = $this->paymentService->getUserPaymentHistory($request->user());

        return $this->paginatedResponse($payments);
    }

    public function initiate(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $plan = Plan::findOrFail($request->plan_id);

        // Block payment initiation for free/zero-cost plans
        if ((float) $plan->price <= 0) {
            return $this->errorResponse('Cannot initiate payment for a free plan', 400);
        }

        $user = $request->user();

        $payment = $this->paymentService->createPayment($user, [
            'plan_id' => $plan->id,
            'payment_account_id' => $request->payment_account_id,
        ]);

        return $this->createdResponse([
            'payment' => $payment,
            'plan' => $plan,
        ], 'Payment initiated successfully');
    }

    public function submitPaymentProof(Request $request, TelegramService $telegramService)
    {
        $validator = \Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
            'amount' => 'required|numeric|min:0',
            'payment_account_id' => 'nullable|exists:payment_accounts,id',
            'transaction_id' => 'nullable|string|unique:subscription_payments,transaction_id',
            'payment_method' => 'nullable|string',
            'screenshot' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $user = $request->user();
        $plan = Plan::findOrFail($request->plan_id);

        // Prevent duplicate pending requests for the same plan
        $existingPending = SubscriptionPayment::where('user_id', $user->id)
            ->where('plan_id', $plan->id)
            ->whereIn('status', ['pending', 're_upload_requested'])
            ->exists();

        if ($existingPending) {
            return $this->errorResponse('You already have a pending payment request for this plan. Please wait for it to be processed.', 409);
        }

        $transactionId = $request->transaction_id ?? 'MANUAL-' . $user->id . '-' . now()->timestamp;
        $paymentMethod = $request->payment_method ?? 'Manual';

        $path = $request->file('screenshot')->store('payments/proofs', 'public');

        $payment = $this->paymentService->createPayment($user, [
            'plan_id' => $plan->id,
            'payment_account_id' => $request->payment_account_id,
            'amount' => $request->amount,
            'transaction_id' => $transactionId,
            'payment_method' => $paymentMethod,
            'screenshot' => $path,
            'notes' => $request->notes,
        ]);

        try {
            $telegramService->notifyAdmins(
                "💰 <b>New Manual Payment Proof</b>\n\n" .
                "User: {$user->name}\n" .
                "Email: {$user->email}\n" .
                "Plan: {$plan->name}\n" .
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
        ], 'Payment proof submitted successfully. Our finance team will verify your payment.');
    }

    public function reUploadReceipt(Request $request, int $id)
    {
        $validator = \Validator::make($request->all(), [
            'screenshot' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
            'transaction_id' => 'nullable|string|unique:subscription_payments,transaction_id,' . $id,
            'payment_method' => 'nullable|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $user = $request->user();
        $path = $request->file('screenshot')->store('payments/proofs', 'public');

        $payment = $this->paymentService->reUploadPayment($id, $user, [
            'screenshot' => $path,
            'transaction_id' => $request->transaction_id,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
        ]);

        return $this->successResponse($payment, 'Receipt re-uploaded successfully. Awaiting verification.');
    }

    public function index()
    {
        $payments = SubscriptionPayment::with(['user', 'plan', 'paymentAccount'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($payments);
    }

    public function pending()
    {
        $payments = SubscriptionPayment::with(['user', 'plan', 'paymentAccount'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return $this->paginatedResponse($payments);
    }

    public function details(int $id)
    {
        $payment = $this->paymentService->getPaymentDetails($id);

        return $this->successResponse($payment);
    }

    public function approve(Request $request, $id, TelegramService $telegramService)
    {
        $payment = SubscriptionPayment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return $this->errorResponse('Payment is not pending', 400);
        }

        $admin = $request->user();

        $payment = $this->paymentService->approvePayment($id, $admin);

        try {
            $telegramService->notifyAdmins("✅ <b>Payment Approved!</b>\n\nUser: {$payment->user->name}\nPremium activated until: " . $payment->approved_at->addDays($payment->plan->duration_days)->format('M d, Y'));
        } catch (\Exception $e) {
            \Log::error("Telegram notification failed: " . $e->getMessage());
        }

        return $this->successResponse([
            'payment' => $payment,
        ], 'Payment approved successfully');
    }

    public function reject(Request $request, $id)
    {
        $validator = \Validator::make($request->all(), [
            'admin_note' => 'required|string|min:3|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $payment = $this->paymentService->rejectPayment($id, $request->user(), $request->admin_note);

        return $this->successResponse($payment, 'Payment rejected');
    }

    public function requestReUpload(Request $request, int $id)
    {
        $validator = \Validator::make($request->all(), [
            'admin_note' => 'required|string|min:3|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $payment = $this->paymentService->requestReUpload($id, $request->user(), $request->admin_note);

        return $this->successResponse($payment, 'Re-upload requested successfully');
    }

    public function reports()
    {
        $reports = $this->paymentService->getReports();

        return $this->successResponse($reports);
    }
}
