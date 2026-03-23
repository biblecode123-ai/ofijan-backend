<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected $token;
    protected $baseUrl;

    public function __construct()
    {
        $this->token = config('services.telegram.bot_token');
        $this->baseUrl = "https://api.telegram.org/bot{$this->token}";
    }

    /**
     * Set the Webhook URL for Telegram to post updates to.
     *
     * @param string $url
     * @return array|bool
     */
    public function setWebhook($url)
    {
        if (empty($this->token)) {
            Log::error('Telegram Bot Token is missing. Please configure it in .env');
            return false;
        }

        try {
            $response = Http::get("{$this->baseUrl}/setWebhook", [
                'url' => $url
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Telegram Service Exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send a text message to a specific chat ID.
     *
     * @param string $chatId
     * @param string $text
     * @param array $options
     * @return bool
     */
    public function sendMessage($chatId, $text, $options = [])
    {
        if (empty($this->token)) {
            Log::error('Telegram Bot Token is missing. Please configure it in .env');
            return false;
        }

        try {
            $response = Http::post("{$this->baseUrl}/sendMessage", array_merge([
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ], $options));

            if ($response->successful()) {
                return true;
            }

            Log::error('Telegram API error: ' . $response->body());
            return false;
        } catch (\Exception $e) {
            Log::error('Telegram Service Exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send a formatted scholarship alert.
     */
    public function sendScholarshipAlert($chatId, $scholarship)
    {
        $deadline = $scholarship->deadline ? $scholarship->deadline->format('M d, Y') : 'Not specified';
        
        $text = "🎓 <b>New Scholarship Match!</b>\n\n";
        $text .= "<b>Title:</b> {$scholarship->title}\n";
        $text .= "<b>Type:</b> " . ($scholarship->scholarshipType->type_name ?? 'Scholarship') . "\n";
        $text .= "<b>Deadline:</b> {$deadline}\n\n";
        $text .= "Check it out here:\n<a href='{$scholarship->application_link}'>Apply Now</a>";

        return $this->sendMessage($chatId, $text);
    }


    /**
     * Notify all administrators via Telegram.
     */
    public function notifyAdmins($message)
    {
        $admins = User::where('role', 'admin')
            ->whereNotNull('telegram_chat_id')
            ->get();

        foreach ($admins as $admin) {
            $this->sendMessage($admin->telegram_chat_id, "🔔 <b>Admin Alert</b>\n\n{$message}");
        }
    }
}
