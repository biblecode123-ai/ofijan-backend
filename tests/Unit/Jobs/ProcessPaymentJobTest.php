<?php

namespace Tests\Unit\Jobs;

use App\Jobs\ProcessPaymentJob;
use App\Jobs\SendNotificationJob;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class ProcessPaymentJobTest extends TestCase
{
    use RefreshDatabase;

    private function createPendingPayment(array $overrides = []): Payment
    {
        $user = User::factory()->create();

        return Payment::create(array_merge([
            'user_id' => $user->id,
            'service_name' => 'Premium',
            'amount' => 200,
            'currency' => 'ETB',
            'transaction_reference' => 'OFJ-TEST-REFERENCE',
            'payment_status' => 'pending',
        ], $overrides));
    }

    public function test_unknown_provider_fails_closed_without_completing_payment(): void
    {
        $payment = $this->createPendingPayment();

        try {
            (new ProcessPaymentJob($payment->id, 'unknown-provider'))->handle();
            $this->fail('Unsupported providers must not be treated as successful payments.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Unsupported payment provider', $exception->getMessage());
        }

        $this->assertSame('pending', $payment->fresh()->payment_status);
        $this->assertNull($payment->fresh()->paid_at);
    }

    public function test_paystack_success_requires_matching_reference_amount_and_currency(): void
    {
        config([
            'services.paystack.secret_key' => 'test-secret',
            'services.paystack.api_url' => 'https://api.paystack.co',
        ]);

        $payment = $this->createPendingPayment();
        Bus::fake();

        Http::fake([
            'https://api.paystack.co/transaction/verify/OFJ-TEST-REFERENCE' => Http::response([
                'status' => true,
                'data' => [
                    'status' => 'success',
                    'reference' => 'OFJ-TEST-REFERENCE',
                    'amount' => 20000,
                    'currency' => 'ETB',
                ],
            ], 200),
        ]);

        (new ProcessPaymentJob($payment->id, 'paystack'))->handle();

        $this->assertSame('completed', $payment->fresh()->payment_status);
        $this->assertNotNull($payment->fresh()->paid_at);
        Bus::assertDispatched(SendNotificationJob::class);
    }

    public function test_paystack_amount_mismatch_never_completes_payment(): void
    {
        config([
            'services.paystack.secret_key' => 'test-secret',
            'services.paystack.api_url' => 'https://api.paystack.co',
        ]);

        $payment = $this->createPendingPayment();

        Http::fake([
            'https://api.paystack.co/transaction/verify/OFJ-TEST-REFERENCE' => Http::response([
                'status' => true,
                'data' => [
                    'status' => 'success',
                    'reference' => 'OFJ-TEST-REFERENCE',
                    'amount' => 10000,
                    'currency' => 'ETB',
                ],
            ], 200),
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('amount or currency does not match');

        try {
            (new ProcessPaymentJob($payment->id, 'paystack'))->handle();
        } finally {
            $this->assertSame('pending', $payment->fresh()->payment_status);
            $this->assertNull($payment->fresh()->paid_at);
        }
    }

    public function test_job_cannot_substitute_another_transaction_reference(): void
    {
        config([
            'services.paystack.secret_key' => 'test-secret',
            'services.paystack.api_url' => 'https://api.paystack.co',
        ]);

        $payment = $this->createPendingPayment();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('does not match the payment record');

        (new ProcessPaymentJob($payment->id, 'paystack', 'SOMEONE-ELSES-REFERENCE'))->handle();
    }

    public function test_paystack_pending_status_is_not_marked_as_failed(): void
    {
        config([
            'services.paystack.secret_key' => 'test-secret',
            'services.paystack.api_url' => 'https://api.paystack.co',
        ]);

        $payment = $this->createPendingPayment();

        Http::fake([
            'https://api.paystack.co/transaction/verify/OFJ-TEST-REFERENCE' => Http::response([
                'status' => true,
                'data' => [
                    'status' => 'pending',
                    'reference' => 'OFJ-TEST-REFERENCE',
                    'amount' => 20000,
                    'currency' => 'ETB',
                ],
            ], 200),
        ]);

        try {
            (new ProcessPaymentJob($payment->id, 'paystack'))->handle();
            $this->fail('An unsettled payment should be retried, not finalized.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('not returned a final successful', $exception->getMessage());
        }

        $this->assertSame('pending', $payment->fresh()->payment_status);
    }

}
