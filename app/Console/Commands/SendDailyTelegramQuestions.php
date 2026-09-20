<?php

namespace App\Console\Commands;

use App\Models\DepartmentTelegramSetting;
use App\Models\TelegramDailyPost;
use App\Services\Telegram\DailyQuestionSelectionService;
use App\Jobs\SendTelegramDailyQuestionsJob;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendDailyTelegramQuestions extends Command
{
    protected $signature = 'telegram:send-daily-questions {--dry-run : Preview what would be sent}';
    protected $description = 'Send daily questions to configured department Telegram groups';

    public function handle(DailyQuestionSelectionService $selectionService)
    {
        if (!config('services.telegram.bot_token') || !env('TELEGRAM_DAILY_QUESTIONS_ENABLED', false)) {
            $this->error('Telegram automation is disabled or not configured.');
            return;
        }

        $settings = DepartmentTelegramSetting::where('enabled', true)->get();

        foreach ($settings as $setting) {
            $now = Carbon::now($setting->timezone);
            
            // Check if due (simple hourly check approach)
            if ($setting->send_time && Carbon::parse($setting->send_time)->format('H:i') !== $now->format('H:i')) {
                continue;
            }

            // Check if already sent today
            if (TelegramDailyPost::where('telegram_setting_id', $setting->id)
                ->whereDate('scheduled_for', $now->toDateString())
                ->exists()) {
                continue;
            }

            $questions = $selectionService->selectQuestions($setting->department, $setting->questions_per_day);

            if ($questions->count() < 3) {
                $this->warn("Insufficient questions for department: {$setting->department->name}");
                continue;
            }

            // Format message
            $message = "📚 OFIJAN DAILY QUESTIONS\n🩺 {$setting->department->name}\n\n" . $now->format('F j, Y') . "\n\nTest yourself...\n\n";
            // ... (formatting logic) ...

            if ($this->option('dry-run')) {
                $this->info("Dry run for {$setting->department->name}: Would send {$questions->count()} questions.");
                continue;
            }

            $post = TelegramDailyPost::create([
                'department_id' => $setting->department_id,
                'telegram_setting_id' => $setting->id,
                'chat_id' => $setting->chat_id,
                'scheduled_for' => $now,
                'message_text' => $message,
                'question_count' => $questions->count(),
            ]);

            foreach ($questions as $index => $question) {
                $post->questions()->create(['question_id' => $question->id, 'question_order' => $index + 1]);
            }

            SendTelegramDailyQuestionsJob::dispatch($post);
            $this->info("Dispatched daily post for {$setting->department->name}.");
        }
    }
}
