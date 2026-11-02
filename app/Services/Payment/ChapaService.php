<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;

class ChapaService
{
    protected string $secretKey;
    protected string $baseUrl = 'https://api.chapa.co';

    public function __construct()
    {
        $this->secretKey = Config::get('services.chapa.secret_key');
    }

    public function verifySignature(string $payload, string $signature): bool
    {
        $webhookSecret = Config::get('services.chapa.webhook_secret');
        if (!$webhookSecret) {
            return false;
        }

        $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);
        return hash_equals($expectedSignature, $signature);
    }

    public function initialize(array $data)
    {
        $response = Http::withToken($this->secretKey)
            ->post($this->baseUrl . '/' . Config::get('services.chapa.api_version') . '/transaction/initialize', $data);

        return $response->json();
    }

    public function verify(string $txRef)
    {
        $response = Http::withToken($this->secretKey)
            ->get($this->baseUrl . '/' . Config::get('services.chapa.api_version') . '/transaction/verify/' . $txRef);

        return $response->json();
    }
}
