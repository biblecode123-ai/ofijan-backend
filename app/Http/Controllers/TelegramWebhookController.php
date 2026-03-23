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
        $update = $request->all();

        if (isset($update['message'])) {
            $message = $update['message'];
            $chatId = $message['chat']['id'] ?? null;
            $text = $message['text'] ?? '';
            $username = $message['from']['username'] ?? null;

            if ($chatId && $text === '/start') {
                $this->processStartCommand($chatId, $username);
            }
        }

        // Always return 200 OK so Telegram stops retrying the webhook
        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Process the /start command.
     */
    private function processStartCommand($chatId, $username)
    {
        if (!$username) {
            $this->telegramService->sendMessage(
                $chatId, 
                "⚠️ <b>Hello!</b>\n\nTo link your account, please ensure you have set a Telegram Username in your Telegram app settings, then try again."
            );
            return;
        }

        // Remove the '@' if it accidentally exists, though Telegram API usually returns it without '@'
        $cleanUsername = ltrim($username, '@');

        // Look for the user in the database
        $user = User::where('telegram_username', $cleanUsername)
                    ->orWhere('telegram_username', '@' . $cleanUsername)
                    ->first();

        if ($user) {
            // Update their chat ID
            $user->update(['telegram_chat_id' => (string) $chatId]);

            $this->telegramService->sendMessage(
                $chatId, 
                "🎉 <b>Welcome {$user->name}!</b>\n\nYour Ofijan account has been successfully linked to this Telegram bot. You will now receive important notifications and daily quizzes here."
            );
        } else {
            // User not found
            $this->telegramService->sendMessage(
                $chatId, 
                "❌ <b>Account Not Found</b>\n\nWe couldn't find an Ofijan account matching the Telegram username <b>@{$cleanUsername}</b>.\n\nPlease log in to your Ofijan profile on the website, update your Telegram username to match this one, and then send /start here again."
            );
        }
    }
}
