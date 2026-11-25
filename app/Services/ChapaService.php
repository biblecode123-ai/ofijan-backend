<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ChapaService
{
    private string $baseUrl;
    private ?string $secretKey;

    public function __construct()
    {
        $configuredBaseUrl = trim((string) config('services.chapa.base_url', 'https://api.chapa.co/v1'));
        $this->baseUrl = rtrim($configuredBaseUrl !== '' ? $configuredBaseUrl : 'https://api.chapa.co/v1', '/');
        $this->secretKey = is_string(config('services.chapa.secret_key'))
            ? trim((string) config('services.chapa.secret_key'))
            : null;

        $environment = strtolower(trim((string) config('services.chapa.environment')));
        if ($environment !== '' && !in_array($environment, ['test', 'live'], true)) {
            throw new RuntimeException('CHAPA_ENVIRONMENT must be either test or live.');
        }

        if ($environment !== '' && $this->secretKey !== null && $this->secretKey !== '') {
            $isTestKey = str_starts_with($this->secretKey, 'CHASECK_TEST-');
            $isLiveKey = str_starts_with($this->secretKey, 'CHASECK-') && !$isTestKey;

            if (($environment === 'test' && !$isTestKey)
                || ($environment === 'live' && !$isLiveKey)) {
                throw new RuntimeException('The configured Chapa secret key prefix does not match CHAPA_ENVIRONMENT.');
            }
        }

        $parts = parse_url($this->baseUrl);
        $allowedHosts = ['api.chapa.co'];
        if (!is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || !in_array(strtolower((string) ($parts['host'] ?? '')), $allowedHosts, true)) {
            throw new RuntimeException('Chapa base URL must use HTTPS and an official Chapa API host.');
        }
    }

    public function initialize(array $payload): array
    {
        if (!$this->secretKey) {
            throw new RuntimeException('Chapa is not configured. Set CHAPA_SECRET_KEY.');
        }

        $response = Http::acceptJson()
            ->withToken($this->secretKey)
            ->connectTimeout(5)
            ->timeout(20)
            ->post($this->baseUrl . '/transaction/initialize', $payload);

        $data = $response->json();

        if (!$response->successful() || ($data['status'] ?? null) !== 'success' || empty($data['data']['checkout_url'])) {
            Log::warning('Chapa initialization rejected', [
                'http_status' => $response->status(),
                'tx_ref' => $payload['tx_ref'] ?? null,
                'provider_message' => is_scalar($data['message'] ?? null) ? substr((string) $data['message'], 0, 300) : null,
            ]);
            throw new RuntimeException('Chapa could not initialize this payment. Please try again.');
        }

        return $data['data'];
    }

    public function verify(string $transactionReference): array
    {
        if (!$this->secretKey) {
            throw new RuntimeException('Chapa is not configured. Set CHAPA_SECRET_KEY.');
        }

        $response = Http::acceptJson()
            ->withToken($this->secretKey)
            ->connectTimeout(5)
            ->timeout(20)
            ->get($this->baseUrl . '/transaction/verify/' . rawurlencode($transactionReference));

        $data = $response->json();

        // Chapa documents two different 404 outcomes: a legitimate checkout
        // that has not been paid yet, and an invalid/unknown transaction ref.
        // Only the explicit unpaid response is a pending state; treating every
        // 404 as pending would hide wrong refs and cross-environment mistakes.
        if ($response->status() === 404) {
            $providerMessage = strtolower(trim((string) ($data['message'] ?? '')));

            if (str_contains($providerMessage, 'payment not paid yet')) {
                return [
                    'tx_ref' => $transactionReference,
                    'status' => 'pending',
                ];
            }

            Log::warning('Chapa verification reference was not found', [
                'http_status' => 404,
                'tx_ref' => $transactionReference,
                'provider_message' => is_scalar($data['message'] ?? null)
                    ? substr((string) $data['message'], 0, 300)
                    : null,
            ]);

            throw new RuntimeException('Chapa could not find this transaction reference.');
        }

        if (!$response->successful() || ($data['status'] ?? null) !== 'success' || !is_array($data['data'] ?? null)) {
            Log::warning('Chapa verification request failed', [
                'http_status' => $response->status(),
                'tx_ref' => $transactionReference,
                'provider_message' => is_scalar($data['message'] ?? null) ? substr((string) $data['message'], 0, 300) : null,
            ]);
            throw new RuntimeException('Unable to verify this Chapa transaction.');
        }

        return $data['data'];
    }
}
