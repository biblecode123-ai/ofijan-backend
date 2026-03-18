<?php

namespace App\Http\Controllers;

use App\Helpers\CacheHelper;
use App\Jobs\ProcessPaymentJob;
use App\Jobs\SendEmailJob;
use App\Jobs\SendNotificationJob;
use App\Mail\PaymentConfirmationMail;
use App\Models\Payment;
use App\Models\PaymentSetting;
use App\Models\User;
use App\Services\ChapaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    protected ChapaService $chapaService;

    public function __construct(ChapaService $chapaService)
    {
        $this->chapaService = $chapaService;
    }

    /**
     * Get Chapa public key for checkout.
     * GET /api/payments/public-key
     */
    public function getPublicKey()
    {
        try {
            $publicKey = $this->chapaService->getPublicKey();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'public_key' => $publicKey,
                ],
                'message' => 'Public key retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            \Log::error('PaymentController getPublicKey error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving public key'
            ], 500);
        }
    }

    /**
     * Initialize a payment.
     * Only authenticated users can initiate payment.
     *
     * POST /api/payments/initialize
     */
    public function initialize(Request $request)
    {
        // Validate authenticated user
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required. Please log in to make a payment.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'service_name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Get payment setting for the service
        $paymentSetting = PaymentSetting::where('service_name', $request->service_name)
            ->where('status', 'active')
            ->first();

        if (! $paymentSetting) {
            return response()->json([
                'success' => false,
                'message' => 'Payment service not found or inactive. Please contact support.',
            ], 404);
        }

        // Generate unique transaction reference
        $txRef = 'tx_'.Str::uuid()->toString();

        // Prepare user data
        $firstName = $user->name ?? 'Customer';
        $lastName = '';
        $email = $user->email;

        // Initialize payment with Chapa
        $chapaResponse = $this->chapaService->initializePayment(
            amount: (string) $paymentSetting->amount,
            currency: $paymentSetting->currency,
            email: $email,
            firstName: $firstName,
            lastName: $lastName,
            txRef: $txRef,
            additionalData: [
                'callback_url' => url('/api/payments/callback?tx_ref='.$txRef),
                'return_url' => url('/payment/success?tx_ref='.$txRef),
            ]
        );

        if (! $chapaResponse['success']) {
            return response()->json([
                'success' => false,
                'message' => $chapaResponse['message'],
            ], 500);
        }

        // Store payment record in database with pending status
        $payment = Payment::create([
            'user_id' => $user->id,
            'service_name' => $paymentSetting->service_name,
            'amount' => $paymentSetting->amount,
            'currency' => $paymentSetting->currency,
            'transaction_reference' => $txRef,
            'payment_status' => 'pending',
        ]);

        // Return checkout URL to the client
        $checkoutUrl = $this->chapaService->getCheckoutUrl($txRef);

        return response()->json([
            'success' => true,
            'message' => 'Payment initialized successfully',
            'data' => [
                'payment_id' => $payment->id,
                'transaction_reference' => $txRef,
                'checkout_url' => $checkoutUrl,
                'amount' => $paymentSetting->amount,
                'currency' => $paymentSetting->currency,
                'service_name' => $paymentSetting->service_name,
            ],
        ], 200);
    }

    /**
     * Verify a payment by transaction reference.
     * Only the payment owner can verify their payment.
     *
     * GET /api/payments/verify/{reference}
     */
    public function verify(Request $request, string $reference)
    {
        // Validate authenticated user
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
            ], 401);
        }

        // Find payment by transaction reference
        $payment = Payment::where('transaction_reference', $reference)->first();

        if (! $payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found',
            ], 404);
        }

        // Security: Verify ownership (IDOR prevention)
        if ($payment->user_id !== $user->id) {
            \Log::warning('IDOR attempt: User ' . $user->id . ' tried to access payment ' . $payment->id);
            return response()->json([
                'success' => false,
                'message' => 'Payment not found',
            ], 404);
        }

        // If already completed, return success
        if ($payment->isCompleted()) {
            return response()->json([
                'success' => true,
                'message' => 'Payment already verified',
                'data' => [
                    'payment_id' => $payment->id,
                    'transaction_reference' => $payment->transaction_reference,
                    'status' => $payment->payment_status,
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                    'service_name' => $payment->service_name,
                    'paid_at' => $payment->paid_at,
                ],
            ], 200);
        }

        // Verify with Chapa
        $chapaResponse = $this->chapaService->verifyPayment($reference);

        if (! $chapaResponse['success']) {
            return response()->json([
                'success' => false,
                'message' => $chapaResponse['message'],
            ], 500);
        }

        // Check payment status from Chapa response
        $chapaData = $chapaResponse['data'];
        $chapaStatus = $chapaData['status'] ?? 'failed';

        // Update payment status based on Chapa response
        if ($chapaStatus === 'success' || $chapaStatus === 'completed') {
            $payment->markAsCompleted($chapaData['tx_id'] ?? null);

            // Grant access to the service after successful payment
            $this->grantServiceAccess($payment);

            return response()->json([
                'success' => true,
                'message' => 'Payment verified successfully',
                'data' => [
                    'payment_id' => $payment->id,
                    'transaction_reference' => $payment->transaction_reference,
                    'status' => $payment->payment_status,
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                    'service_name' => $payment->service_name,
                    'paid_at' => $payment->paid_at,
                    'access_granted' => true,
                ],
            ], 200);
        } elseif ($chapaStatus === 'failed' || $chapaStatus === 'cancelled') {
            $payment->markAsFailed();

            return response()->json([
                'success' => false,
                'message' => 'Payment failed or cancelled',
                'data' => [
                    'payment_id' => $payment->id,
                    'transaction_reference' => $payment->transaction_reference,
                    'status' => $payment->payment_status,
                ],
            ], 400);
        }

        // Payment still pending
        return response()->json([
            'success' => true,
            'message' => 'Payment is still being processed',
            'data' => [
                'payment_id' => $payment->id,
                'transaction_reference' => $payment->transaction_reference,
                'status' => $payment->payment_status,
            ],
        ], 200);
    }

    /**
     * Get user's payment history.
     * Uses caching for improved performance.
     *
     * GET /api/user/payments
     */
    public function userPayments(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
            ], 401);
        }

        $perPage = min((int) ($request->per_page ?? 15), 100);
        $page = (int) ($request->page ?? 1);

        // Generate cache key based on user, page, and perPage
        $cacheKey = CacheHelper::paginatedKey(
            'user_payments',
            $page,
            $perPage,
            ['user_id' => $user->id]
        );

        // Use cached result if available (TTL: 5 minutes for payments)
        $payments = CacheHelper::remember($cacheKey, function () use ($user, $perPage) {
            return Payment::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
        }, 5);

        return response()->json([
            'success' => true,
            'data' => $payments->items(),
            'pagination' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
                'next_page_url' => $payments->nextPageUrl(),
                'prev_page_url' => $payments->previousPageUrl(),
            ],
        ], 200);
    }

    /**
     * Get all payment settings (admin only).
     * Uses caching for improved performance.
     *
     * GET /api/admin/payment-settings
     */
    public function getSettings(Request $request)
    {
        // Cache payment settings for 30 minutes
        $settings = CacheHelper::remember('payment_settings_all', function () {
            return PaymentSetting::orderBy('service_name')->get();
        }, 30);

        return response()->json([
            'success' => true,
            'data' => $settings,
        ], 200);
    }

    /**
     * Create or update payment setting (admin only).
     * Invalidates cache after modification.
     *
     * POST /api/admin/payment-settings
     */
    public function storeSetting(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_name' => 'required|string|max:255|unique:payment_settings,service_name',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'status' => 'nullable|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $setting = PaymentSetting::create([
            'service_name' => $request->service_name,
            'description' => $request->description,
            'amount' => $request->amount,
            'currency' => $request->currency ?? 'ETB',
            'status' => $request->status ?? 'active',
        ]);

        // Invalidate payment settings cache
        CacheHelper::invalidate('PaymentSetting');

        return response()->json([
            'success' => true,
            'message' => 'Payment setting created successfully',
            'data' => $setting,
        ], 201);
    }

    /**
     * Update payment setting (admin only).
     * Invalidates cache after modification.
     *
     * PUT /api/admin/payment-settings/{id}
     */
    public function updateSetting(Request $request, int $id)
    {
        $setting = PaymentSetting::find($id);

        if (! $setting) {
            return response()->json([
                'success' => false,
                'message' => 'Payment setting not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'service_name' => 'sometimes|string|max:255|unique:payment_settings,service_name,'.$id,
            'description' => 'nullable|string',
            'amount' => 'sometimes|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'status' => 'nullable|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $setting->update($request->only([
            'service_name',
            'description',
            'amount',
            'currency',
            'status',
        ]));

        // Invalidate payment settings cache
        CacheHelper::invalidate('PaymentSetting');

        return response()->json([
            'success' => true,
            'message' => 'Payment setting updated successfully',
            'data' => $setting,
        ], 200);
    }

    /**
     * Delete payment setting (admin only).
     * Invalidates cache after deletion.
     *
     * DELETE /api/admin/payment-settings/{id}
     */
    public function deleteSetting(Request $request, int $id)
    {
        $setting = PaymentSetting::find($id);

        if (! $setting) {
            return response()->json([
                'success' => false,
                'message' => 'Payment setting not found',
            ], 404);
        }

        $setting->delete();

        // Invalidate payment settings cache
        CacheHelper::invalidate('PaymentSetting');

        return response()->json([
            'success' => true,
            'message' => 'Payment setting deleted successfully',
        ], 200);
    }

    /**
     * Grant access to the purchased service after successful payment.
     * Sends email and notification asynchronously.
     */
    private function grantServiceAccess(Payment $payment): void
    {
        $user = User::find($payment->user_id);
        
        if (!$user) {
            \Log::error('Payment grant access failed: User not found', [
                'payment_id' => $payment->id,
                'user_id' => $payment->user_id,
            ]);
            return;
        }

        // Map service names to feature names
        $serviceFeatureMap = [
            'premium_subscription' => 'premium',
            'premium_monthly' => 'premium',
            'premium_yearly' => 'premium',
        ];

        $serviceName = $payment->service_name;
        
        // Check if this is a premium subscription payment
        if (isset($serviceFeatureMap[$serviceName]) || 
            stripos($serviceName, 'premium') !== false ||
            stripos($serviceName, 'subscription') !== false) {
            // Grant premium access - extend by 30 days for each payment
            $currentExpiry = $user->premium_expires_at;
            $newExpiry = now()->addDays(30);
            
            // If user already has premium and not expired, extend from current expiry
            if ($currentExpiry && $currentExpiry->isFuture()) {
                $newExpiry = $currentExpiry->addDays(30);
            }
            
            $user->update([
                'is_premium' => true,
                'premium_expires_at' => $newExpiry,
            ]);
            
            \Log::info('Premium access granted', [
                'user_id' => $user->id,
                'payment_id' => $payment->id,
                'expires_at' => $newExpiry,
            ]);
        }
        
        // Invalidate user cache after payment
        CacheHelper::invalidate('User', $user->id);
        CacheHelper::invalidate('Payment', $payment->id);

        // Dispatch notification job asynchronously
        SendNotificationJob::dispatch(
            $user->id,
            'payment_success',
            'Payment Successful',
            "Your payment of {$payment->currency} {$payment->amount} for {$payment->service_name} has been processed successfully.",
            [
                'payment_id' => $payment->id,
                'service_name' => $payment->service_name,
                'amount' => $payment->amount,
            ]
        )->onQueue('notifications');

        // Dispatch confirmation email asynchronously
        SendEmailJob::dispatch(
            $user->email,
            'Payment Confirmed - Thank You!',
            ['view' => 'emails.payment-confirmation', 'data' => ['payment' => $payment]]
        )->onQueue('emails');

        \Log::info('Service access processed', [
            'user_id' => $payment->user_id,
            'service_name' => $payment->service_name,
            'payment_id' => $payment->id,
        ]);
    }

    /**
     * Handle Chapa webhook for real-time payment notifications.
     * POST /api/payments/webhook
     */
    public function webhook(Request $request)
    {
        // Verify webhook signature from Chapa
        $signature = $request->header('x-chapa-signature');
        $payload = $request->getContent();
        
        if (empty($signature)) {
            \Log::warning('Chapa webhook: No signature provided', [
                'ip' => $request->ip(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'No signature provided',
            ], 401);
        }
        
        // Verify signature using HMAC-SHA256
        $expectedSignature = hash_hmac('sha256', $payload, config('services.chapa.secret_key', ''));
        
        if (!hash_equals($expectedSignature, $signature)) {
            \Log::warning('Chapa webhook: Invalid signature', [
                'ip' => $request->ip(),
                'received' => $signature,
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Invalid signature',
            ], 401);
        }
        
        // Log the webhook for debugging
        \Log::info('Chapa webhook received', [
            'data' => $request->all(),
        ]);

        // Parse webhook data
        $webhookData = $request->all();

        // Extract transaction reference from webhook
        $txRef = $webhookData['tx_ref'] ?? $webhookData['transaction_ref'] ?? null;
        
        if (!$txRef) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction reference not found',
            ], 400);
        }

        // Find the payment
        $payment = Payment::where('transaction_reference', $txRef)->first();
        
        if (!$payment) {
            \Log::error('Chapa webhook: Payment not found', [
                'tx_ref' => $txRef,
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Payment not found',
            ], 404);
        }

        // If already processed, return success
        if ($payment->isCompleted()) {
            return response()->json([
                'success' => true,
                'message' => 'Payment already processed',
            ], 200);
        }

        // Get payment status from webhook
        $status = $webhookData['status'] ?? $webhookData['payment_status'] ?? 'failed';

        // Update payment status based on webhook
        if ($status === 'success' || $status === 'completed') {
            $payment->markAsCompleted($webhookData['tx_id'] ?? null);
            $this->grantServiceAccess($payment);
            
            \Log::info('Payment completed via webhook', [
                'payment_id' => $payment->id,
                'tx_ref' => $txRef,
            ]);
        } elseif ($status === 'failed' || $status === 'cancelled') {
            $payment->markAsFailed();
            
            \Log::info('Payment failed via webhook', [
                'payment_id' => $payment->id,
                'tx_ref' => $txRef,
                'status' => $status,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Webhook processed successfully',
        ], 200);
    }
}
