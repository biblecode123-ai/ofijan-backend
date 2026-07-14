<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionPaymentRequest;
use App\Http\Resources\SubscriptionPaymentResource;
use App\Models\SubscriptionPayment;
use App\Services\SubscriptionPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class SubscriptionPaymentController extends Controller
{
    public function __construct(
        private SubscriptionPaymentService $paymentService
    ) {}

    /**
     * Submit a payment proof.
     */
    public function store(StoreSubscriptionPaymentRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Handle screenshot upload
        if ($request->hasFile('screenshot')) {
            $screenshot = $request->file('screenshot');
            $path = $screenshot->store('payment-proofs', 'public');
            $data['screenshot'] = $path;
        }

        $payment = $this->paymentService->createPayment(auth()->user(), $data);

        return response()->json([
            'success' => true,
            'message' => 'Payment proof submitted successfully. Waiting for admin approval.',
            'data' => new SubscriptionPaymentResource($payment->load('plan')),
        ], 201);
    }

    /**
     * Get authenticated user's payment history.
     */
    public function myPayments(): JsonResponse
    {
        $payments = $this->paymentService->getUserPaymentHistory(auth()->user());

        return response()->json([
            'success' => true,
            'data' => SubscriptionPaymentResource::collection($payments),
        ]);
    }
}
