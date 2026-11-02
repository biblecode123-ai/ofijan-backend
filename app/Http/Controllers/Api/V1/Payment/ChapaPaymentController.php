<?php

namespace App\Http\Controllers\Api\V1\Payment;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Plan;
use App\Models\SubscriptionPayment;
use App\Services\Payment\ChapaService;
use App\Services\SubscriptionPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class ChapaPaymentController extends BaseController
{
    public function __construct(
        protected ChapaService $chapaService,
        protected SubscriptionPaymentService $paymentService
    ) {}

    public function initiate(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'plan_id' => 'required|exists:plans,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $user = $request->user();
        $plan = Plan::findOrFail($request->plan_id);

        if ((float) $plan->price <= 0) {
            return $this->errorResponse('Cannot initiate payment for a free plan', 400);
        }

        if ($user && ! $user->department_id) {
            return response()->json([
                'success' => false,
                'message' => 'Select your department before upgrading to Premium.',
                'error_code' => 'DEPARTMENT_REQUIRED',
            ], 422);
        }

        // Create pending payment record
        $payment = $this->paymentService->createPayment($user, [
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'payment_method' => 'chapa',
        ]);

        $txRef = 'OFIJAN-' . $payment->id . '-' . bin2hex(random_bytes(8));
        $payment->update(['transaction_id' => $txRef]);

        $chapaData = [
            'amount' => $plan->price,
            'currency' => Config::get('services.chapa.currency'),
            'email' => $user->email,
            'first_name' => $user->name,
            'tx_ref' => $txRef,
            'callback_url' => url('/api/v1/payments/chapa/verify/' . $txRef),
            'return_url' => url('/student/premium'),
        ];

        $response = $this->chapaService->initialize($chapaData);

        if (isset($response['status']) && $response['status'] === 'success') {
            return $this->successResponse([
                'checkout_url' => $response['data']['checkout_url'],
            ]);
        }

        \Log::error('Chapa initialization failed', ['response' => $response]);
        return $this->errorResponse('Failed to initiate Chapa payment.', 500);
    }

    public function verify(Request $request, string $txRef)
    {
        $response = $this->chapaService->verify($txRef);

        if (isset($response['status']) && $response['status'] === 'success') {
            $data = $response['data'];
            
            // Extract payment ID from tx_ref (e.g. OFIJAN-{id}-...)
            $parts = explode('-', $txRef);
            $paymentId = $parts[1] ?? null;

            if (!$paymentId) {
                return $this->errorResponse('Invalid transaction reference.', 400);
            }

            $payment = SubscriptionPayment::with('user')->findOrFail($paymentId);

            // Check department
            if ($payment->user && ! $payment->user->department_id) {
                return $this->errorResponse('Department not set.', 400);
            }

            if ($payment->status === 'approved') {
                return $this->successResponse(['status' => 'already_approved']);
            }

            // Verify amount and currency
            if ((float)$data['amount'] !== (float)$payment->amount || $data['currency'] !== Config::get('services.chapa.currency')) {
                \Log::error('Chapa verification mismatch', ['payment_id' => $paymentId, 'data' => $data]);
                return $this->errorResponse('Payment verification failed: amount or currency mismatch.', 400);
            }

            $this->paymentService->approvePayment($paymentId, null);

            return $this->successResponse(['status' => 'success']);
        }

        \Log::error('Chapa verification failed', ['tx_ref' => $txRef, 'response' => $response]);
        return $this->errorResponse('Payment verification failed.', 400);
    }

    public function webhook(Request $request)
    {
        $signature = $request->header('Chapa-Signature');
        
        if (!$signature) {
            return response()->json(['message' => 'No signature provided'], 401);
        }

        // Validate signature using ChapaService
        if (!$this->chapaService->verifySignature($request->getContent(), $signature)) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $event = $request->all();
        $txRef = $event['data']['tx_ref'] ?? null;
        
        if (!$txRef) {
            return response()->json(['message' => 'No transaction reference'], 400);
        }

        // Handle success
        if (($event['event'] ?? '') === 'charge.success') {
            return $this->verify($request, $txRef);
        }

        return response()->json(['message' => 'Event not handled'], 200);
    }

}
