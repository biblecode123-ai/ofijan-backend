<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChapaService
{
    private string $baseUrl;

    private ?string $secretKey;

    private ?string $publicKey;

    public function __construct()
    {
        // Get Chapa configuration from environment
        $this->baseUrl = config('services.chapa.base_url', 'https://api.chapa.co/v1');
        $this->secretKey = config('services.chapa.secret_key', env('CHAPA_SECRET_KEY', ''));
        $this->publicKey = config('services.chapa.public_key', env('CHAPA_PUBLIC_KEY', ''));
    }

    /**
     * Get the public key.
     */
    public function getPublicKey(): string
    {
        return $this->publicKey;
    }

    /**
     * Initialize a payment with Chapa.
     *
     * @param  string  $amount Amount to charge
     * @param  string  $currency Currency code (default: ETB)
     * @param  string  $email Customer email
     * @param  string  $firstName Customer first name
     * @param  string  $lastName Customer last name
     * @param  string  $txRef Unique transaction reference
     * @param  array  $additionalData Additional payment data
     */
    public function initializePayment(
        string $amount,
        string $currency,
        string $email,
        string $firstName,
        string $lastName,
        string $txRef,
        array $additionalData = []
    ): array {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->secretKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl.'/checkout', [
                'amount' => $amount,
                'currency' => $currency,
                'email' => $email,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'tx_ref' => $txRef,
                'callback_url' => $additionalData['callback_url'] ?? null,
                'return_url' => $additionalData['return_url'] ?? null,
                'customization' => $additionalData['customization'] ?? null,
            ]);

            $data = $response->json();

            if ($response->successful() && isset($data['status']) && $data['status'] === 'success') {
                return [
                    'success' => true,
                    'data' => $data['data'] ?? null,
                    'message' => $data['message'] ?? 'Payment initialized successfully',
                ];
            }

            Log::error('Chapa initialization failed', [
                'tx_ref' => $txRef,
                'response' => $data,
            ]);

            return [
                'success' => false,
                'message' => $data['message'] ?? 'Failed to initialize payment',
                'error' => $data,
            ];
        } catch (\Exception $e) {
            Log::error('Chapa initialization exception', [
                'tx_ref' => $txRef,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Payment initialization failed: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Verify a payment with Chapa.
     *
     * @param  string  $txRef Transaction reference
     */
    public function verifyPayment(string $txRef): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->secretKey,
            ])->get($this->baseUrl.'/verify/'.$txRef);

            $data = $response->json();

            if ($response->successful() && isset($data['status']) && $data['status'] === 'success') {
                return [
                    'success' => true,
                    'data' => $data['data'] ?? null,
                    'message' => $data['message'] ?? 'Payment verified successfully',
                ];
            }

            Log::error('Chapa verification failed', [
                'tx_ref' => $txRef,
                'response' => $data,
            ]);

            return [
                'success' => false,
                'message' => $data['message'] ?? 'Failed to verify payment',
                'error' => $data,
            ];
        } catch (\Exception $e) {
            Log::error('Chapa verification exception', [
                'tx_ref' => $txRef,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => 'Payment verification failed: '.$e->getMessage(),
            ];
        }
    }

    /**
     * Get the payment checkout URL.
     *
     * @param  string  $txRef Transaction reference
     */
    public function getCheckoutUrl(string $txRef): ?string
    {
        return $this->baseUrl.'/checkout/'.$txRef;
    }
}
