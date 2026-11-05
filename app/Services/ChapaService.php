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
        $this->secretKey = config('services.chapa.secret_key');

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
            $message = $data['message'] ?? 'Chapa could not initialize this payment.';

            if (is_array($message)) {
                $messages = [];
                array_walk_recursive($message, static function ($value) use (&$messages) {
                    if (is_scalar($value)) {
                        $messages[] = (string) $value;
                    }
                });
                $message = implode(' ', $messages);
            }

            if (!is_scalar($message) || trim((string) $message) === '') {
                $message = 'Chapa could not initialize this payment.';
            }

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
