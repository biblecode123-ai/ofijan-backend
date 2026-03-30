<?php

namespace App\Services;

use App\Models\User;
use App\Models\Post;
use App\Models\Scholarship;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected $token;
    protected $baseUrl;

    public function __construct()
    {
        // Try to get token from database first, fallback to config
        $this->token = SystemSetting::get('telegram_bot_token', config('services.telegram.bot_token'));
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
                'disable_web_page_preview' => false,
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
     * Send a formatted scholarship alert to a specific chat (student).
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
     * Broadcast a blog post to its category channels.
     */
    public function sendBlogPostToChannels(Post $post)
    {
        $categories = $post->categories;
        $sentCount = 0;
        
        // Get default channel from settings (ID or Username)
        $defaultChannelId = SystemSetting::get('telegram_default_channel_id');
        $defaultChannelUser = SystemSetting::get('telegram_default_channel_username');
        
        $defaultChannel = $defaultChannelId ?: ($defaultChannelUser ? '@' . ltrim($defaultChannelUser, '@') : null);

        if ($categories->isEmpty() && $defaultChannel) {
            $text = "📝 <b>New Blog Post: {$post->title}</b>\n\n";
            if ($post->excerpt) {
                $text .= "<i>" . strip_tags($post->excerpt) . "</i>\n\n";
            }
            $url = config('app.frontend_url') . "/blog/{$post->slug}";
            $text .= "🔗 <a href='{$url}'>Read full article</a>";
            
            if ($this->sendMessage($defaultChannel, $text)) {
                $sentCount++;
            }
        } else {
            foreach ($categories as $category) {
                // Priority: Category ID > Category Username > Default ID > Default Username
                $channelId = $category->telegram_channel_id 
                    ?: ($category->telegram_channel_username ? '@' . ltrim($category->telegram_channel_username, '@') : $defaultChannel);
                
                if ($channelId) {
                    $text = "📝 <b>New Blog Post: {$post->title}</b>\n\n";
                    if ($post->excerpt) {
                        $text .= "<i>" . strip_tags($post->excerpt) . "</i>\n\n";
                    }
                    
                    $url = config('app.frontend_url') . "/blog/{$post->slug}";
                    $text .= "🔗 <a href='{$url}'>Read full article</a>\n\n";
                    $text .= "#" . str_replace(' ', '', $category->name);

                    if ($this->sendMessage($channelId, $text)) {
                        $sentCount++;
                    }
                }
            }
        }

        return $sentCount > 0;
    }

    /**
     * Broadcast a scholarship to its type channel.
     */
    public function sendScholarshipToChannel(Scholarship $scholarship)
    {
        $type = $scholarship->scholarshipType;
        
        // Get default channel from settings
        $defaultChannelId = SystemSetting::get('telegram_default_channel_id');
        $defaultChannelUser = SystemSetting::get('telegram_default_channel_username');
        $defaultChannel = $defaultChannelId ?: ($defaultChannelUser ? '@' . ltrim($defaultChannelUser, '@') : null);
        
        // Priority: Type ID > Type Username > Default ID > Default Username
        $channelId = ($type && $type->telegram_channel_id) 
            ? $type->telegram_channel_id 
            : (($type && $type->telegram_channel_username) ? '@' . ltrim($type->telegram_channel_username, '@') : $defaultChannel);
        
        if ($channelId) {
            $deadline = $scholarship->deadline ? $scholarship->deadline->format('M d, Y') : 'Not specified';
            
            $text = "🎓 <b>New Scholarship Opportunity!</b>\n\n";
            $text .= "<b>Title:</b> {$scholarship->title}\n";
            if ($scholarship->amount) {
                $text .= "<b>Amount:</b> {$scholarship->currency} " . number_format($scholarship->amount) . "\n";
            }
            $text .= "<b>Deadline:</b> {$deadline}\n\n";
            
            $url = config('app.frontend_url') . "/scholarships/{$scholarship->id}";
            $text .= "🔗 <a href='{$url}'>View Details & Apply</a>\n\n";
            if ($type) {
                $text .= "#" . str_replace(' ', '', $type->type_name);
            }

            return $this->sendMessage($channelId, $text);
        }

        return false;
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
