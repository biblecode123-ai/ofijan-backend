<?php

namespace App\Http\Controllers\Api\V1\Payment;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Plan;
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

        // Existing requests take priority over today's plan/department rules:
        // a student must be able to resume a checkout they already started.
        $existing = SubscriptionPayment::where('user_id', $user->id)
            ->where('plan_id', $request->integer('plan_id'))
            ->whereIn('status', ['pending', 're_upload_requested'])
            ->latest('id')
            ->first();

        if ($existing) {
            return $this->existingPaymentResponse($existing);
        }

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

        // Fail before inserting a payment if deployment credentials are missing.
        if (trim((string) config('services.chapa.secret_key')) === '') {
            return $this->errorResponse('Chapa checkout is temporarily unavailable because payment credentials are not configured.', 503);
        }

        $nameParts = preg_split('/\\s+/', trim((string) $user->name), 2);
        $txRef = 'OFJ' . strtoupper(Str::random(16));

        try {
            $creation = DB::transaction(function () use ($user, $plan, $txRef) {
                // Serialize checkout creation per student. Two simultaneous
                // requests must not both pass the earlier open-payment check.
                $user->newQuery()
                    ->whereKey($user->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $existing = SubscriptionPayment::where('user_id', $user->id)
                    ->where('plan_id', $plan->id)
                    ->whereIn('status', ['pending', 're_upload_requested'])
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

                if ($existing) {
                    return ['existing' => $existing];
                }

                $paymentData = [
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'plan_name' => $plan->name,
                    'plan_price' => $plan->price,
                    'amount' => $plan->price,
                    'transaction_id' => $txRef,
                    'payment_method' => 'Chapa',
                    'status' => 'pending',
                    'notes' => 'Chapa online checkout initiated.',
                ];

                if (\Illuminate\Support\Facades\Schema::hasColumn('subscription_payments', 'department_id')) {
                    $paymentData['department_id'] = $user->department_id;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('subscription_payments', 'plan_duration_days')) {
                    $paymentData['plan_duration_days'] = $plan->duration_days;
                }

                return ['payment' => SubscriptionPayment::create($paymentData)];
            });

            if (isset($creation['existing'])) {
                return $this->existingPaymentResponse($creation['existing']);
            }

            $payment = $creation['payment'];

            $returnUrl = config('services.chapa.return_url') ?: rtrim(config('app.frontend_url'), '/') . '/payment/result';
            $fallbackEmail = $this->fallbackChapaEmail($user);
            $checkoutPayload = [
                'amount' => (string) $plan->price,
                'currency' => 'ETB',
                'email' => $this->chapaEmail($user),
                'first_name' => $this->chapaName($nameParts[0] ?? null, 'Student'),
                'last_name' => $this->chapaName($nameParts[1] ?? null, 'Ofijan'),
                'tx_ref' => $txRef,
                'callback_url' => url('/api/v1/payments/chapa/callback'),
                'return_url' => rtrim($returnUrl, '/') . '?tx_ref=' . urlencode($txRef),
                'customization' => [
                    'title' => 'Ofijan Premium',
                    'description' => trim(preg_replace(
                        '/[^A-Za-z0-9 _.-]/',
                        '',
                        'Premium subscription: ' . (string) $plan->name
                    )) ?: 'Premium subscription',
                ],
            ];

            try {
                $checkout = $this->chapa->initialize($checkoutPayload);
            } catch (\RuntimeException $e) {
                // Chapa validates the customer email. Students often register
                // with made-up addresses, so retry once with an address on our
                // own domain. A rejected initialization creates no transaction,
                // so reusing the same tx_ref is safe.
                if (!in_array($e->getCode(), [400, 422], true) || $checkoutPayload['email'] === $fallbackEmail) {
                    throw $e;
                }
                $checkoutPayload['email'] = $fallbackEmail;
                $checkoutPayload['first_name'] = 'Student';
                $checkoutPayload['last_name'] = 'Ofijan';
                $checkout = $this->chapa->initialize($checkoutPayload);
            }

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
            // The database partial-unique index is the final protection against
            // simultaneous initiation requests. If another request won that
            // race, return its checkout/reference instead of a misleading 502.
            if (!isset($payment)) {
                $racedPayment = SubscriptionPayment::where('user_id', $user->id)
                    ->where('plan_id', $plan->id)
                    ->whereIn('status', ['pending', 're_upload_requested'])
                    ->latest('id')
                    ->first();

                if ($racedPayment && strcasecmp(trim((string) $racedPayment->payment_method), 'Chapa') === 0) {
                    if ($racedPayment->gateway_checkout_url) {
                        return $this->successResponse([
                            'payment_id' => $racedPayment->id,
                            'tx_ref' => $racedPayment->transaction_id,
                            'checkout_url' => $racedPayment->gateway_checkout_url,
                            'amount' => (float) $racedPayment->amount,
                            'currency' => 'ETB',
                            'payment_method' => 'Chapa',
                            'resumed' => true,
                        ], 'Your existing Chapa checkout is ready to continue.');
                    }

                    return response()->json([
                        'success' => false,
                        'message' => 'A Chapa checkout is already being initialized. Verify this transaction before trying again.',
                        'data' => [
                            'payment_id' => $racedPayment->id,
                            'tx_ref' => $racedPayment->transaction_id,
                            'status' => $racedPayment->status,
                            'requires_verification' => true,
                        ],
                    ], 409);
                }
            }

            // Chapa answered and refused (validation error): no transaction
            // exists, so close the request instead of leaving it "uncertain",
            // which would block every later attempt.
            if (isset($payment) && in_array($e->getCode(), [400, 422], true)) {
                $payment->update([
                    'status' => 'rejected',
                    'admin_note' => 'Chapa rejected the checkout request (HTTP ' . $e->getCode() . '). No transaction was created.',
                ]);
                \Log::error('Chapa rejected checkout initialization', [
                    'user_id' => $user->id,
                    'payment_id' => $payment->id,
                    'tx_ref' => $txRef,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Chapa could not start this payment. You were not charged. Please try again later or contact support.',
                    'error_code' => 'CHAPA_REJECTED',
                ], 422);
            }

            if (isset($payment)) {
                $payment->update([
                    'admin_note' => 'Chapa initialization outcome is uncertain. Verify this transaction before retrying.',
                ]);
            }

            \Log::error('Chapa checkout initialization did not complete', [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'tx_ref' => $txRef,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'We could not confirm whether Chapa created this checkout. Do not start another payment; verify this transaction first.',
                'data' => isset($payment) ? [
                    'payment_id' => $payment->id,
                    'tx_ref' => $payment->transaction_id,
                    'status' => $payment->status,
                    'requires_verification' => true,
                ] : null,
            ], 502);
        }
    }

    /**
     * Reuse an existing open request instead of creating another charge.
     */
    private function existingPaymentResponse(SubscriptionPayment $existing)
    {
        if (strcasecmp(trim((string) $existing->payment_method), 'Chapa') === 0) {
            if ($existing->gateway_checkout_url) {
                return $this->successResponse([
                    'payment_id' => $existing->id,
                    'tx_ref' => $existing->transaction_id,
                    'checkout_url' => $existing->gateway_checkout_url,
                    'amount' => (float) $existing->amount,
                    'currency' => 'ETB',
                    'payment_method' => 'Chapa',
                    'resumed' => true,
                ], 'Your existing Chapa checkout is ready to continue.');
            }

            return response()->json([
                'success' => false,
                'message' => 'A previous Chapa checkout has an uncertain initialization result. Verify this transaction before trying again.',
                'data' => [
                    'payment_id' => $existing->id,
                    'tx_ref' => $existing->transaction_id,
                    'status' => $existing->status,
                    'requires_verification' => true,
                ],
            ], 409);
        }

        return $this->errorResponse(
            'You already have an open payment request for this plan. Complete or resolve it before starting another payment.',
            409
        );
    }

    /**
     * Chapa redirects/calls this URL after checkout. Query parameters are
     * treated only as a lookup hint: payment is fulfilled only after a fresh
     * server-to-server verification with Chapa.
     */
    public function callback(Request $request)
    {
        $txRef = (string) ($request->query('trx_ref') ?: $request->query('tx_ref') ?: $request->input('trx_ref') ?: $request->input('tx_ref'));

        if ($txRef === '' || strlen($txRef) > 100) {
            return $this->redirectToFrontend('failed', null);
        }

        $payment = SubscriptionPayment::where('transaction_id', $txRef)
            ->where('payment_method', 'Chapa')
            ->first();

        if (!$payment) {
            return $this->redirectToFrontend('not_found', $txRef);
        }

        if (in_array($payment->status, ['refunded', 'reversed'], true)) {
            return $this->redirectToFrontend($payment->status, $txRef);
        }

        try {
            $verified = $this->chapa->verify($txRef);
            $verifiedRef = (string) ($verified['tx_ref'] ?? '');
            $verifiedStatus = strtolower((string) ($verified['status'] ?? ''));
            $verifiedAmount = (float) ($verified['amount'] ?? 0);
            $verifiedCurrency = strtoupper((string) ($verified['currency'] ?? ''));

            if (!$this->matchesConfiguredEnvironment($verified) || $verifiedRef !== $txRef) {
                \Log::warning('Chapa verification reference or environment mismatch', [
                    'payment_id' => $payment->id,
                    'tx_ref' => $txRef,
                    'verified_ref' => $verifiedRef,
                ]);
                return $this->redirectToFrontend('pending', $txRef);
            }

            if (in_array($verifiedStatus, ['refunded', 'reversed'], true)) {
                if (abs($verifiedAmount - (float) $payment->amount) > 0.009 || $verifiedCurrency !== 'ETB') {
                    return $this->redirectToFrontend('pending', $txRef);
                }
                $this->payments->reverseChapaPayment($payment->id, $verifiedStatus, true);
                return $this->redirectToFrontend($verifiedStatus, $txRef);
            }

            if (in_array($verifiedStatus, ['failed', 'cancelled', 'canceled', 'failed/cancelled', 'incomplete', 'blocked'], true)) {
                $this->recordFailedCheckoutAttempt($payment, $verifiedStatus);
                return $this->redirectToFrontend($payment->fresh()?->status === 'approved' ? 'success' : 'failed', $txRef);
            }

            if ($verifiedStatus !== 'success') {
                return $this->redirectToFrontend('pending', $txRef);
            }

            if (abs($verifiedAmount - (float) $payment->amount) > 0.009 || $verifiedCurrency !== 'ETB') {
                \Log::warning('Chapa success response amount or currency mismatch', ['payment_id' => $payment->id, 'tx_ref' => $txRef]);
                return $this->redirectToFrontend('pending', $txRef);
            }

            if ($payment->status !== 'approved') {
                $this->payments->approvePayment($payment->id, null, true);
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
    public function verify(Request $request)
    {
        $validator = \Validator::make($request->all(), ['tx_ref' => 'required|string|max:100']);
        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $payment = SubscriptionPayment::where('transaction_id', $request->input('tx_ref'))
            ->where('payment_method', 'Chapa')
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$payment) {
            return $this->notFoundResponse('Chapa payment not found.');
        }

        if (in_array($payment->status, ['refunded', 'reversed'], true)) {
            return $this->successResponse(['status' => $payment->status, 'payment' => $payment], 'This Chapa payment was refunded or reversed.');
        }

        // Even locally approved transactions are re-verified on an explicit
        // status refresh so a later provider refund/reversal can be reconciled.
        try {
            $verified = $this->chapa->verify($payment->transaction_id);
            $verifiedStatus = strtolower((string) ($verified['status'] ?? ''));
            $verifiedAmount = (float) ($verified['amount'] ?? 0);
            $verifiedCurrency = strtoupper((string) ($verified['currency'] ?? ''));

            if (!$this->matchesConfiguredEnvironment($verified)
                || ($verified['tx_ref'] ?? null) !== $payment->transaction_id) {
                \Log::warning('Chapa student verification reference or environment mismatch', ['payment_id' => $payment->id]);
                return $this->successResponse(['status' => 'pending', 'payment' => $payment], 'Chapa has not confirmed this payment yet.');
            }

            if (in_array($verifiedStatus, ['refunded', 'reversed'], true)) {
                if (abs($verifiedAmount - (float) $payment->amount) > 0.009 || $verifiedCurrency !== 'ETB') {
                    return $this->successResponse(['status' => 'pending', 'payment' => $payment], 'Chapa has not confirmed this payment yet.');
                }
                $payment = $this->payments->reverseChapaPayment($payment->id, $verifiedStatus, true);
                return $this->successResponse(['status' => $verifiedStatus, 'payment' => $payment], 'Chapa confirmed that this payment was ' . $verifiedStatus . '.');
            }

            if (in_array($verifiedStatus, ['failed', 'cancelled', 'canceled', 'failed/cancelled', 'incomplete', 'blocked'], true)) {
                $retryAvailable = $this->recordFailedCheckoutAttempt($payment, $verifiedStatus);
                return $this->successResponse([
                    'status' => 'failed',
                    'retry_available' => $retryAvailable,
                    'payment' => $payment->fresh(),
                ], $retryAvailable
                    ? 'Chapa reports a failed attempt. You can retry using the same checkout.'
                    : 'Chapa reports that this payment failed and its retry window has ended.');
            }

            if ($verifiedStatus !== 'success') {
                return $this->successResponse(['status' => 'pending', 'payment' => $payment], 'Chapa has not confirmed this payment yet.');
            }

            if (abs($verifiedAmount - (float) $payment->amount) > 0.009 || $verifiedCurrency !== 'ETB') {
                \Log::warning('Chapa student verification amount or currency mismatch', ['payment_id' => $payment->id]);
                return $this->successResponse(['status' => 'pending', 'payment' => $payment], 'Chapa has not confirmed this payment yet.');
            }

            $payment = $this->payments->approvePayment($payment->id, null, true);
            return $this->successResponse(['status' => 'success', 'payment' => $payment], 'Payment verified and Premium activated.');
        } catch (Throwable $e) {
            // Chapa never created this checkout (its initialization was
            // rejected), so the student cannot have paid it. Close it so the
            // student can start a new payment instead of looping on 409/502.
            if ($e->getCode() === ChapaService::NOT_FOUND) {
                $closed = SubscriptionPayment::whereKey($payment->id)
                    ->where('status', 'pending')
                    ->whereNull('gateway_checkout_url')
                    ->update([
                        'status' => 'rejected',
                        'admin_note' => 'Closed automatically: Chapa never created this checkout. The student can start a new payment.',
                    ]);
                if ($closed) {
                    \Log::warning('Closed a Chapa payment whose checkout was never created', ['payment_id' => $payment->id]);
                    return $this->successResponse([
                        'status' => 'failed',
                        'retry_available' => false,
                        'payment' => $payment->fresh(),
                    ], 'This payment was never started at Chapa, and you were not charged. Start a new payment.');
                }
            }

            // Another callback or verification request may have completed the
            // same payment while this request was waiting on Chapa.
            $payment = $payment->fresh();
            if ($payment && $payment->status === 'approved') {
                return $this->successResponse(
                    ['status' => 'success', 'payment' => $payment],
                    'Payment already verified and Premium activated.'
                );
            }

            \Log::error('Student Chapa verification failed', ['payment_id' => $payment?->id, 'error' => $e->getMessage()]);
            return $this->errorResponse('Unable to verify payment right now. Please try again.', 502);
        }
    }

    /**
     * POST /api/v1/payments/chapa/webhook
     * Chapa's notification is only a trigger: authenticate its raw body, then
     * independently verify the transaction with Chapa before fulfillment.
     */
    public function webhook(Request $request)
    {
        $secret = (string) config('services.chapa.webhook_secret');
        $payloadSignature = (string) $request->header('x-chapa-signature', '');
        $secretSignature = (string) $request->header('chapa-signature', '');
        $rawBody = $request->getContent();

        if (strlen($rawBody) > 65536) {
            return response()->json(['message' => 'Webhook payload is too large.'], 413);
        }

        if ($secret === '') {
            return response()->json(['message' => 'Webhook verification is not configured.'], 503);
        }

        try {
            $event = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            return response()->json(['message' => 'Invalid webhook payload.'], 400);
        }

        if (!is_array($event)) {
            return response()->json(['message' => 'Invalid webhook payload.'], 400);
        }

        // Chapa sends x-chapa-signature as HMAC(raw event payload, secret).
        // Its legacy chapa-signature header is HMAC(secret, secret). Accept
        // either valid header, as required by Chapa's standard webhook docs.
        $canonicalBody = json_encode($event, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $validPayloadSignature = $payloadSignature !== ''
            && preg_match('/^[a-f0-9]{64}$/i', $payloadSignature)
            && (
                hash_equals(strtolower(hash_hmac('sha256', $rawBody, $secret)), strtolower($payloadSignature))
                || (is_string($canonicalBody)
                    && hash_equals(strtolower(hash_hmac('sha256', $canonicalBody, $secret)), strtolower($payloadSignature)))
            );

        $validSecretSignature = $secretSignature !== ''
            && preg_match('/^[a-f0-9]{64}$/i', $secretSignature)
            && hash_equals(
                strtolower(hash_hmac('sha256', $secret, $secret)),
                strtolower($secretSignature)
            );

        if (!$validPayloadSignature && !$validSecretSignature) {
            return response()->json(['message' => 'Invalid webhook signature.'], 401);
        }

        $txRef = (string) ($event['tx_ref'] ?? $event['trx_ref'] ?? '');
        if ($txRef === '' || strlen($txRef) > 100) {
            return response()->json(['message' => 'Missing or invalid transaction reference.'], 422);
        }

        $payment = SubscriptionPayment::where('transaction_id', $txRef)
            ->where('payment_method', 'Chapa')
            ->first();

        // Unknown references are acknowledged to prevent endless provider retries.
        if (!$payment) {
            \Log::warning('Chapa webhook referenced an unknown transaction.', ['tx_ref' => $txRef]);
            return response()->json(['received' => true], 200);
        }

        if (in_array($payment->status, ['refunded', 'reversed'], true)) {
            return response()->json(['received' => true], 200);
        }

        try {
            $verified = $this->chapa->verify($txRef);
            $verifiedRef = (string) ($verified['tx_ref'] ?? '');
            $verifiedStatus = strtolower((string) ($verified['status'] ?? ''));
            $verifiedAmount = (float) ($verified['amount'] ?? 0);
            $verifiedCurrency = strtoupper((string) ($verified['currency'] ?? ''));

            if (!$this->matchesConfiguredEnvironment($verified) || $verifiedRef !== $txRef) {
                \Log::warning('Chapa webhook reference or environment mismatch.', ['payment_id' => $payment->id, 'tx_ref' => $txRef]);
                return response()->json(['message' => 'Payment verification mismatch.'], 409);
            }

            $eventType = strtolower((string) ($event['event'] ?? ''));
            $eventStatus = strtolower((string) ($event['status'] ?? ''));
            $expectedEnvironment = strtolower(trim((string) config('services.chapa.environment')));
            $eventEnvironment = strtolower(trim((string) ($event['mode'] ?? '')));

            if ($expectedEnvironment !== '' && $eventEnvironment !== ''
                && !hash_equals($expectedEnvironment, $eventEnvironment)) {
                \Log::warning('Chapa webhook event environment mismatch.', ['payment_id' => $payment->id, 'tx_ref' => $txRef]);
                return response()->json(['message' => 'Webhook environment mismatch.'], 409);
            }

            $reversalStatus = null;

            if (in_array($eventType, ['charge.refunded', 'charge.reversed'], true)
                || in_array($eventStatus, ['refunded', 'reversed'], true)
                || in_array($verifiedStatus, ['refunded', 'reversed'], true)) {
                $reversalStatus = (str_contains($eventType, 'reversed')
                    || $eventStatus === 'reversed'
                    || $verifiedStatus === 'reversed') ? 'reversed' : 'refunded';
            }

            if ($reversalStatus !== null) {
                // A signed event is a notification, not the financial source
                // of truth. Require the server-to-server verification endpoint
                // to confirm the reversal before removing entitlement.
                if (!in_array($verifiedStatus, ['refunded', 'reversed'], true)) {
                    return response()->json(['message' => 'Chapa reversal is not yet confirmed by verification.'], 503);
                }

                $reversalStatus = $verifiedStatus;
                $eventAmount = isset($event['amount']) ? (float) $event['amount'] : (float) $verifiedAmount;
                $eventCurrency = strtoupper((string) ($event['currency'] ?? $verifiedCurrency));
                if (abs($verifiedAmount - (float) $payment->amount) > 0.009
                    || $verifiedCurrency !== 'ETB'
                    || abs($eventAmount - (float) $payment->amount) > 0.009
                    || $eventCurrency !== 'ETB') {
                    \Log::warning('Chapa reversal event amount or currency mismatch.', ['payment_id' => $payment->id, 'tx_ref' => $txRef]);
                    return response()->json(['message' => 'Payment verification mismatch.'], 409);
                }

                $this->payments->reverseChapaPayment($payment->id, $reversalStatus, true);
                return response()->json(['received' => true], 200);
            }

            if (in_array($verifiedStatus, ['failed', 'cancelled', 'canceled', 'failed/cancelled', 'incomplete', 'blocked'], true)) {
                $this->recordFailedCheckoutAttempt($payment, $verifiedStatus);
                return response()->json(['received' => true], 200);
            }

            if ($verifiedStatus !== 'success') {
                if ($eventType === 'charge.success' || $eventStatus === 'success') {
                    // Ask Chapa to retry while its verification API is still
                    // reporting pending; never acknowledge a success event
                    // before we can independently confirm it.
                    return response()->json(['message' => 'Chapa verification is not final yet.'], 503);
                }

                return response()->json(['received' => true], 200);
            }

            if (abs($verifiedAmount - (float) $payment->amount) > 0.009 || $verifiedCurrency !== 'ETB') {
                \Log::warning('Chapa webhook amount or currency mismatch.', ['payment_id' => $payment->id, 'tx_ref' => $txRef]);
                return response()->json(['message' => 'Payment verification mismatch.'], 409);
            }

            if ($verifiedStatus === 'success') {
                $this->payments->approvePayment($payment->id, null, true);
            }

            return response()->json(['received' => true], 200);
        } catch (Throwable $e) {
            \Log::error('Chapa webhook processing failed.', [
                'payment_id' => $payment->id,
                'tx_ref' => $txRef,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Webhook processing failed.'], 500);
        }
    }

    /**
     * Chapa allows retries against the same checkout for a merchant-configured
     * window. Keep the request open during that period so a student cannot
     * accidentally start a second charge while retrying the original checkout.
     */
    private function recordFailedCheckoutAttempt(SubscriptionPayment $payment, string $providerStatus): bool
    {
        return DB::transaction(function () use ($payment, $providerStatus): bool {
            $lockedPayment = SubscriptionPayment::whereKey($payment->id)
                ->lockForUpdate()
                ->first();

            if (!$lockedPayment || in_array($lockedPayment->status, ['approved', 'refunded', 'reversed'], true)) {
                return false;
            }

            // A delayed failure notification must not reopen an old checkout
            // when a newer payment for this same plan is already in progress.
            $newerOpenPaymentExists = SubscriptionPayment::where('user_id', $lockedPayment->user_id)
                ->where('plan_id', $lockedPayment->plan_id)
                ->where('id', '>', $lockedPayment->id)
                ->whereIn('status', ['pending', 're_upload_requested'])
                ->exists();

            if ($newerOpenPaymentExists) {
                return false;
            }

            $retryWindow = max(0, (int) config('services.chapa.retry_window_minutes', 60));
            $retryAvailable = strtolower($providerStatus) !== 'blocked'
                && $retryWindow > 0
                && $lockedPayment->created_at !== null
                && $lockedPayment->created_at->gt(now()->subMinutes($retryWindow));

            $lockedPayment->update([
                'status' => $retryAvailable ? 'pending' : 'rejected',
                'admin_note' => $retryAvailable
                    ? "Chapa reported {$providerStatus}. Retry the existing checkout within {$retryWindow} minutes of its creation."
                    : "Chapa reported {$providerStatus}; the configured checkout retry window has ended.",
            ]);

            return $retryAvailable;
        });
    }

    /**
     * The student's email when it looks deliverable (valid syntax and a domain
     * that resolves), otherwise an address on our own domain. Chapa rejects
     * checkouts whose customer email fails its validation.
     */
    private function chapaEmail($user): string
    {
        $email = strtolower(trim((string) $user->email));
        if ($email !== '' && strlen($email) <= 100 && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $domain = substr((string) strrchr($email, '@'), 1);
            $resolves = !function_exists('checkdnsrr')
                || checkdnsrr($domain . '.', 'MX')
                || checkdnsrr($domain . '.', 'A');
            if ($domain !== '' && $resolves) {
                return $email;
            }
        }

        return $this->fallbackChapaEmail($user);
    }

    private function fallbackChapaEmail($user): string
    {
        return 'student' . $user->id . '@ofijan.com';
    }

    /** Letters, spaces, apostrophes and hyphens only; Chapa rejects other characters in names. */
    private function chapaName(?string $value, string $fallback): string
    {
        $clean = trim((string) preg_replace("/[^\\p{L} '\\-]/u", '', (string) $value));
        return $clean !== '' ? mb_substr($clean, 0, 50) : $fallback;
    }

    /**
     * If an environment is explicitly configured, require Chapa's verified
     * response to identify the same environment (test or live).
     */
    private function matchesConfiguredEnvironment(array $verified): bool
    {
        $expected = strtolower(trim((string) config('services.chapa.environment')));
        if ($expected === '') {
            return true;
        }

        $actual = strtolower(trim((string) ($verified['mode'] ?? '')));
        return $actual !== '' && hash_equals($expected, $actual);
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
