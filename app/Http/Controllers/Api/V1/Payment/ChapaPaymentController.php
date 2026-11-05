<?php

namespace App\Http\Controllers\Api\V1\Payment;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Plan;
use App\Models\PaymentAuditLog;
use App\Models\SubscriptionPayment;
use App\Services\ChapaService;
use App\Services\PremiumEligibilityService;
use App\Services\SubscriptionPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class ChapaPaymentController extends BaseController
{
    public function __construct(
        protected ChapaService $chapa,
        protected SubscriptionPaymentService $payments
    ) {}

    /**
     * POST /api/v1/payments/chapa/initiate
     * The amount and plan are always resolved server-side; clients cannot set a charge amount.
     */
    public function initiate(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'plan_id' => 'required|integer|exists:plans,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $user = $request->user();
        if (!$user->department_id) {
            return response()->json([
                'success' => false,
                'message' => 'Select your department before upgrading to Premium.',
                'error_code' => 'DEPARTMENT_REQUIRED',
            ], 422);
        }

        $denial = PremiumEligibilityService::denial($user);
        if ($denial !== null) {
            return response()->json($denial, 422);
        }

        $plan = Plan::where('is_active', true)->find($request->integer('plan_id'));
        if (!$plan || (float) $plan->price <= 0) {
            return $this->errorResponse('The selected plan is not available for paid checkout.', 422);
        }

        // The existing open-request invariant is shared by manual and online
        // payments: a student cannot create two simultaneous requests for one plan.
        $existing = SubscriptionPayment::where('user_id', $user->id)
            ->where('plan_id', $plan->id)
            ->whereIn('status', ['pending', 're_upload_requested'])
            ->first();

        if ($existing) {
            return $this->errorResponse(
                'You already have an open payment request for this plan. Complete or resolve it before starting another payment.',
                409
            );
        }

        $nameParts = preg_split('/\s+/', trim((string) $user->name), 2);
        $txRef = 'OFJ' . strtoupper(Str::random(16));

        try {
            $payment = DB::transaction(function () use ($user, $plan, $txRef) {
                return SubscriptionPayment::create([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'plan_name' => $plan->name,
                    'plan_price' => $plan->price,
                    'amount' => $plan->price,
                    'transaction_id' => $txRef,
                    'payment_method' => 'Chapa',
                    'status' => 'pending',
                    'notes' => 'Chapa online checkout initiated.',
                ]);
            });

            $returnUrl = config('services.chapa.return_url') ?: rtrim(config('app.frontend_url'), '/') . '/payment/result';
            $checkout = $this->chapa->initialize([
                'amount' => (string) $plan->price,
                'currency' => 'ETB',
                'email' => $user->email,
                'first_name' => $nameParts[0] ?? 'Student',
                'last_name' => $nameParts[1] ?? 'Ofijan',
                'tx_ref' => $txRef,
                'callback_url' => url('/api/v1/payments/chapa/callback'),
                'return_url' => rtrim($returnUrl, '/') . '?tx_ref=' . urlencode($txRef),
                'customization' => [
                    'title' => 'Ofijan Premium',
                    'description' => 'Premium subscription: ' . $plan->name,
                ],
            ]);

            if (empty($checkout['checkout_url'])) {
                throw new \RuntimeException('Chapa did not return a checkout URL.');
            }

            $payment->update([
                'gateway_reference' => $checkout['ref_id'] ?? $checkout['reference'] ?? null,
                'gateway_checkout_url' => $checkout['checkout_url'],
            ]);

            return $this->createdResponse([
                'payment_id' => $payment->id,
                'tx_ref' => $txRef,
                'checkout_url' => $checkout['checkout_url'],
                'amount' => (float) $plan->price,
                'currency' => 'ETB',
                'payment_method' => 'Chapa',
            ], 'Chapa checkout initialized successfully.');
        } catch (Throwable $e) {
            if (isset($payment)) {
                $payment->update([
                    'status' => 'rejected',
                    'admin_note' => 'Chapa checkout initialization failed.',
                ]);
            }

            \Log::error('Chapa checkout initialization failed', [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'tx_ref' => $txRef,
                'error' => $e->getMessage(),
            ]);

            return $this->errorResponse('Unable to start Chapa checkout. Please try again or choose Manual Payment.', 502);
        }
    }

    /**
     * Chapa redirects/calls this URL after checkout. Query parameters are
     * treated only as a lookup hint: payment is fulfilled only after a fresh
     * server-to-server verification with Chapa.
     */
    public function callback(Request $request)
    {
        $txRef = (string) ($request->query('trx_ref') ?: $request->query('tx_ref') ?: $request->input('trx_ref') ?: $request->input('tx_ref'));

        if ($txRef === '') {
            return $this->redirectToFrontend('failed', null);
        }

        $payment = SubscriptionPayment::where('transaction_id', $txRef)
            ->where('payment_method', 'Chapa')
            ->first();

        if (!$payment) {
            return $this->redirectToFrontend('not_found', $txRef);
        }

        try {
            $verified = $this->chapa->verify($txRef);
            $verifiedRef = (string) ($verified['tx_ref'] ?? '');
            $verifiedStatus = strtolower((string) ($verified['status'] ?? ''));
            $verifiedAmount = (float) ($verified['amount'] ?? 0);
            $verifiedCurrency = strtoupper((string) ($verified['currency'] ?? ''));

            if ($verifiedRef !== $txRef
                || $verifiedStatus !== 'success'
                || abs($verifiedAmount - (float) $payment->amount) > 0.009
                || $verifiedCurrency !== 'ETB') {
                return $this->redirectToFrontend('pending', $txRef);
            }

            if ($payment->status !== 'approved') {
                $this->payments->approvePayment($payment->id, null);
            }

            return $this->redirectToFrontend('success', $txRef);
        } catch (Throwable $e) {
            if ($payment->fresh()?->status === 'approved') {
                return $this->redirectToFrontend('success', $txRef);
            }

            \Log::error('Chapa callback verification failed', [
                'payment_id' => $payment->id,
                'tx_ref' => $txRef,
                'error' => $e->getMessage(),
            ]);

            return $this->redirectToFrontend('pending', $txRef);
        }
    }

    /**
     * Authenticated status refresh for a student returning to the app.
     */
    public function verify(Request $request, ?string $txRef = null)
    {
        $reference = $txRef ?: $request->input('tx_ref') ?: $request->query('tx_ref');
        if (!$reference) {
            return $this->validationErrorResponse(['tx_ref' => ['The tx_ref field is required.']]);
        }

        $payment = SubscriptionPayment::where('transaction_id', $reference)
            ->where('payment_method', 'Chapa')
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$payment) {
            return $this->notFoundResponse('Chapa payment not found.');
        }

        if ($payment->status === 'approved') {
            return $this->successResponse(['status' => 'success', 'payment' => $payment], 'Payment already verified.');
        }

        try {
            $verified = $this->chapa->verify($payment->transaction_id);
            $verifiedStatus = strtolower((string) ($verified['status'] ?? ''));
            $verifiedAmount = (float) ($verified['amount'] ?? 0);
            $verifiedCurrency = strtoupper((string) ($verified['currency'] ?? ''));

            if (($verified['tx_ref'] ?? null) !== $payment->transaction_id
                || $verifiedStatus !== 'success'
                || abs($verifiedAmount - (float) $payment->amount) > 0.009
                || $verifiedCurrency !== 'ETB') {
                return $this->successResponse(['status' => 'pending', 'payment' => $payment], 'Chapa has not confirmed this payment yet.');
            }

            $payment = $this->payments->approvePayment($payment->id, null);
            return $this->successResponse(['status' => 'success', 'payment' => $payment], 'Payment verified and Premium activated.');
        } catch (Throwable $e) {
            \Log::error('Student Chapa verification failed', ['payment_id' => $payment->id, 'error' => $e->getMessage()]);
            return $this->errorResponse('Unable to verify payment right now. Please try again.', 502);
        }
    }

    public function webhook(Request $request)
    {
        $signature = $request->header('Chapa-Signature');
        $secret = config('services.chapa.webhook_secret');

        // Security: If a webhook secret is configured, require a valid signature.
        if ($secret) {
            if (!$signature) {
                \Log::warning('Chapa webhook received without signature.');
                return response()->json(['message' => 'Signature missing'], 401);
            }

            $computed = hash_hmac('sha256', $request->getContent(), $secret);
            if (!hash_equals($computed, $signature)) {
                \Log::warning('Chapa webhook invalid signature.');
                return response()->json(['message' => 'Invalid signature'], 401);
            }
        }

        $event = $request->all();
        $txRef = $event['data']['tx_ref'] ?? $event['tx_ref'] ?? null;
        if (!$txRef) {
            return response()->json(['message' => 'No transaction reference'], 400);
        }

        $payment = SubscriptionPayment::where('transaction_id', $txRef)->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        if ($payment->status === 'approved') {
            return response()->json(['status' => 'already_approved'], 200);
        }

        try {
            $verified = $this->chapa->verify($txRef);
            if (($verified['status'] ?? '') === 'success' && abs((float)($verified['amount'] ?? 0) - (float)$payment->amount) <= 0.009) {
                $this->payments->approvePayment($payment->id, null);
                return response()->json(['status' => 'approved'], 200);
            }
        } catch (Throwable $e) {
            \Log::error('Chapa webhook handling failed', ['error' => $e->getMessage()]);
        }

        return response()->json(['status' => 'received'], 200);
    }

    private function redirectToFrontend(string $status, ?string $txRef)
    {
        $url = rtrim(config('services.chapa.return_url') ?: rtrim(config('app.frontend_url'), '/') . '/payment/result', '/');
        return redirect()->away($url . '?' . http_build_query(array_filter([
            'status' => $status,
            'tx_ref' => $txRef,
        ], fn ($value) => $value !== null)));
    }
}
