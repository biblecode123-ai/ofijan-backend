<?php

namespace App\Jobs;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * Verifies a legacy payments-table transaction.
 *
 * The payments table uses payment_status / transaction_reference / paid_at.
 * Do not use the similarly named subscription_payments columns here.
 */
class ProcessPaymentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 120;
    public int $timeout = 300;

    protected int $paymentId;
    protected string $provider;
    protected ?string $transactionRef;

    public function __construct(int $paymentId, string $provider, ?string $transactionRef = null)
    {
        $this->paymentId = $paymentId;
        $this->provider = strtolower(trim($provider));
        $this->transactionRef = $transactionRef;
    }

    public function handle(): void
    {
        $payment = Payment::find($this->paymentId);

        if (!$payment) {
            Log::warning('Payment not found for processing', ['payment_id' => $this->paymentId]);
            return;
        }

        if ($payment->payment_status === 'completed') {
            Log::info('Payment already completed; duplicate job ignored', ['payment_id' => $this->paymentId]);
            return;
        }

        if ($payment->payment_status !== 'pending') {
            Log::warning('Payment is not eligible for processing', [
                'payment_id' => $this->paymentId,
                'payment_status' => $payment->payment_status,
            ]);
            return;
        }

        try {
            $verified = $this->verifyWithProvider($payment);

            if (!$verified) {
                Payment::whereKey($payment->id)
                    ->where('payment_status', 'pending')
                    ->update(['payment_status' => 'failed']);

                Log::warning('Payment provider reported an unsuccessful transaction', [
                    'payment_id' => $this->paymentId,
                    'provider' => $this->provider,
                ]);
                return;
            }

            // Provider verification happens outside the DB transaction. Lock
            // and re-check before committing so duplicate jobs cannot trigger
            // duplicate completion notifications.
            $completedNow = DB::transaction(function () use ($payment) {
                $locked = Payment::whereKey($payment->id)->lockForUpdate()->first();

                if (!$locked || $locked->payment_status !== 'pending') {
                    return false;
                }

                $locked->update([
                    'payment_status' => 'completed',
                    'paid_at' => now(),
                ]);

                return true;
            });

            if ($completedNow) {
                Log::info('Payment processed successfully', [
                    'payment_id' => $this->paymentId,
                    'transaction_reference' => $payment->transaction_reference,
                ]);

                $this->sendPaymentNotification($payment);
            }
        } catch (Throwable $e) {
            Log::error('Payment processing failed; job will retry', [
                'payment_id' => $this->paymentId,
                'provider' => $this->provider,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    protected function verifyWithProvider(Payment $payment): bool
    {
        return match ($this->provider) {
            'paystack' => $this->verifyPaystackPayment($payment),
            default => throw new RuntimeException("Unsupported payment provider: {$this->provider}"),
        };
    }

    protected function verifyPaystackPayment(Payment $payment): bool
    {
        $secret = trim((string) config('services.paystack.secret_key'));
        $baseUrl = rtrim(trim((string) config('services.paystack.api_url', 'https://api.paystack.co')), '/');
        $storedReference = trim((string) $payment->transaction_reference);
        $requestedReference = trim((string) ($this->transactionRef ?? ''));

        if ($secret === '' || $storedReference === '') {
            throw new RuntimeException('Paystack credentials or transaction reference are missing.');
        }

        // A queued job may not substitute a different provider reference for
        // the one persisted on this payment row.
        if ($requestedReference !== '' && !hash_equals($storedReference, $requestedReference)) {
            throw new RuntimeException('Job transaction reference does not match the payment record.');
        }

        $reference = $storedReference;

        $response = Http::acceptJson()
            ->withToken($secret)
            ->connectTimeout(5)
            ->timeout(20)
            ->get($baseUrl . '/transaction/verify/' . rawurlencode($reference));

        if (!$response->successful()) {
            throw new RuntimeException('Paystack verification request failed with HTTP ' . $response->status() . '.');
        }

        $payload = $response->json();
        $data = is_array($payload) ? ($payload['data'] ?? null) : null;

        if (($payload['status'] ?? false) !== true || !is_array($data)) {
            throw new RuntimeException('Paystack returned an invalid verification response.');
        }

        $providerStatus = strtolower((string) ($data['status'] ?? ''));

        if (in_array($providerStatus, ['failed', 'abandoned', 'reversed'], true)) {
            return false;
        }

        if ($providerStatus !== 'success') {
            // Pending/unknown is not proof of failure. Leave the payment
            // pending and let the queue retry rather than closing a live charge.
            throw new RuntimeException('Paystack has not returned a final successful payment status.');
        }

        $verifiedReference = (string) ($data['reference'] ?? '');
        $verifiedAmount = (int) ($data['amount'] ?? -1);
        $verifiedCurrency = strtoupper((string) ($data['currency'] ?? ''));

        if ($verifiedReference !== $reference) {
            throw new RuntimeException('Paystack transaction reference does not match the payment record.');
        }

        $expectedAmount = (int) round(((float) $payment->amount) * 100);
        if ($verifiedAmount !== $expectedAmount
            || $verifiedCurrency !== strtoupper((string) $payment->currency)) {
            throw new RuntimeException('Paystack verified amount or currency does not match the payment record.');
        }

        return true;
    }

    protected function sendPaymentNotification(Payment $payment): void
    {
        SendNotificationJob::dispatch(
            $payment->user_id,
            'payment_success',
            'Payment Successful',
            "Your payment of {$payment->amount} has been processed successfully.",
            ['payment_id' => $payment->id]
        )->onQueue('notifications');
    }

    public function failed(Throwable $exception): void
    {
        Log::error('ProcessPaymentJob failed permanently', [
            'payment_id' => $this->paymentId,
            'provider' => $this->provider,
            'error' => $exception->getMessage(),
        ]);

        Payment::where('id', $this->paymentId)
            ->where('payment_status', 'pending')
            ->update(['payment_status' => 'failed']);
    }

    public function tags(): array
    {
        return [
            'payment',
            'provider:' . $this->provider,
            'payment_id:' . $this->paymentId,
        ];
    }
}
