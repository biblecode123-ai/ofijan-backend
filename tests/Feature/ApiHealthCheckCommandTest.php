<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Validates the api:health-check artisan command against faked responses.
 */
class ApiHealthCheckCommandTest extends TestCase
{
    private function fake(int $submitProofStatus): void
    {
        Http::fake(function ($request) use ($submitProofStatus) {
            $url = $request->url();

            if (str_contains($url, '/api/v1/exams/public')) {
                return Http::response(['data' => []], 200);
            }
            if (str_contains($url, '/api/v1/payments/submit-proof')) {
                return Http::response(['message' => 'status '.$submitProofStatus], $submitProofStatus);
            }

            return Http::response(['message' => 'unexpected route'], 404);
        });
    }

    /** @test */
    public function it_exits_zero_when_all_endpoints_respond_expectedly()
    {
        // No --token: the authed route returns 401, which proves it exists.
        $this->fake(401);

        $exitCode = Artisan::call('api:health-check', ['--base-url' => 'https://example.test']);
        $output = Artisan::output();

        $this->assertSame(0, $exitCode);
        $this->assertStringContainsString('All endpoints responded as expected.', $output);
        $this->assertStringContainsString('HTTP 401', $output);
    }

    /** @test */
    public function it_accepts_validation_errors_when_token_is_provided()
    {
        $this->fake(422);

        $exitCode = Artisan::call('api:health-check', ['--base-url' => 'https://example.test', '--token' => 'valid-token']);

        $this->assertSame(0, $exitCode);
    }

    /** @test */
    public function it_fails_when_token_is_provided_but_endpoint_returns_401()
    {
        // Token supplied but the API still says 401 -> token invalid -> FAIL.
        $this->fake(401);

        $exitCode = Artisan::call('api:health-check', ['--base-url' => 'https://example.test', '--token' => 'bad-token']);
        $output = Artisan::output();

        $this->assertSame(1, $exitCode);
        $this->assertStringContainsString('1 endpoint(s) failed', $output);
    }
}
