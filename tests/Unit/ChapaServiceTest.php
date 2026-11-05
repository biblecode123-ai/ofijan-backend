<?php

namespace Tests\Unit;

use App\Services\ChapaService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChapaServiceTest extends TestCase
{
    public function test_it_initializes_a_v1_hosted_checkout_with_the_secret_key(): void
    {
        config([
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
        ]);

        Http::fake([
            'api.chapa.co/v1/transaction/initialize' => Http::response([
                'status' => 'success',
                'data' => ['checkout_url' => 'https://checkout.chapa.co/pay/test-ref'],
            ], 200),
        ]);

        $result = app(ChapaService::class)->initialize([
            'amount' => '200.00',
            'currency' => 'ETB',
            'email' => 'student@ofijan.com',
            'tx_ref' => 'OFJTESTREFERENCE123',
        ]);

        $this->assertSame('https://checkout.chapa.co/pay/test-ref', $result['checkout_url']);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.chapa.co/v1/transaction/initialize'
                && $request->method() === 'POST'
                && $request->hasHeader('Authorization', 'Bearer CHASECK_TEST-example')
                && $request['tx_ref'] === 'OFJTESTREFERENCE123';
        });
    }

    public function test_it_rejects_a_test_secret_key_when_live_mode_is_configured(): void
    {
        config([
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
            'services.chapa.environment' => 'live',
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('does not match CHAPA_ENVIRONMENT');

        app(ChapaService::class);
    }

    public function test_it_rejects_non_official_or_insecure_api_hosts(): void
    {
        config([
            'services.chapa.base_url' => 'http://attacker.example/v1',
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('official Chapa API host');

        app(ChapaService::class);
    }

    public function test_it_treats_only_the_explicit_unpaid_404_as_pending(): void
    {
        config([
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
            'services.chapa.environment' => 'test',
        ]);

        Http::fake([
            'api.chapa.co/v1/transaction/verify/unpaid-ref' => Http::response([
                'status' => null,
                'message' => 'Payment not paid yet',
                'data' => null,
            ], 404),
            'api.chapa.co/v1/transaction/verify/unknown-ref' => Http::response([
                'status' => 'failed',
                'message' => 'Invalid transaction or Transaction not found',
                'data' => null,
            ], 404),
        ]);

        $service = app(ChapaService::class);

        $this->assertSame([
            'tx_ref' => 'unpaid-ref',
            'status' => 'pending',
        ], $service->verify('unpaid-ref'));

        $this->expectException(\\RuntimeException::class);
        $this->expectExceptionMessage('could not find this transaction reference');
        $service->verify('unknown-ref');
    }

    public function test_it_verifies_a_transaction_using_the_merchant_reference(): void
    {
        config([
            'services.chapa.base_url' => 'https://api.chapa.co/v1',
            'services.chapa.secret_key' => 'CHASECK_TEST-example',
        ]);

        Http::fake([
            'api.chapa.co/v1/transaction/verify/OFJTESTREFERENCE123' => Http::response([
                'status' => 'success',
                'data' => [
                    'tx_ref' => 'OFJTESTREFERENCE123',
                    'amount' => '200.00',
                    'currency' => 'ETB',
                    'status' => 'success',
                ],
            ], 200),
        ]);

        $result = app(ChapaService::class)->verify('OFJTESTREFERENCE123');

        $this->assertSame('success', $result['status']);
        $this->assertSame('OFJTESTREFERENCE123', $result['tx_ref']);
        Http::assertSent(fn ($request) => $request->method() === 'GET'
            && $request->hasHeader('Authorization', 'Bearer CHASECK_TEST-example'));
    }
}
