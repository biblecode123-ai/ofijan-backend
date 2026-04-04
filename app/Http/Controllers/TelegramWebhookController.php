<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    protected $telegramService;

    public function __construct(TelegramService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    /**
     * Set the webhook URL for the Telegram Bot and return the response.
     */
    public function setWebhook(Request $request)
    {
        $secret = config('services.telegram.webhook_secret');
        
        if ($request->get('secret') !== $secret) {
            return response()->json([
                'message' => 'Unauthorized. Invalid secret token.',
            ], 401);
        }
        
        $url = config('app.url') . '/api/telegram/webhook';
        
        $response = $this->telegramService->setWebhook($url);

        return response()->json([
            'message' => 'Requested webhook setup',
            'status' => $response['ok'] ?? false,
        ]);
    }

    /**
     * Handle incoming webhooks from Telegram.
     */
    public function handleWebhook(Request $request)
    {
        $secret = config('services.telegram.webhook_secret');
        
        // SECURITY: Validate secret token from Telegram header to prevent spoofing
        if ($request->header('X-Telegram-Bot-Api-Secret-Token') !== $secret) {
            Log::warning('Unauthorized Telegram Webhook attempt from IP: ' . $request->ip());
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $update = $request->all();

        // Delegate all update processing to the TelegramService
        $this->telegramService->handleUpdate($update);

        // Always return 200 OK so Telegram stops retrying the webhook
        return response()->json(['status' => 'success'], 200);
    }
}
