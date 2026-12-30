<?php

namespace App\Console\Commands;

use App\Models\DepartmentTelegramSetting;
use App\Models\TelegramDailyPost;
use App\Services\Telegram\DailyQuestionSelectionService;
use App\Services\Telegram\DailyQuizSchedule;
use App\Services\Telegram\DailyQuizSender;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * Scheduler entry point for the Daily Department Quiz (Workflow A).
 *
 * Runs every minute (Kernel). For each enabled department:
 *  1. Due from its send_time until the catch-up window closes (default 3 h).
 *     Previously only the exact minute matched, so a late scheduler run meant
 *     no quiz that day.
 *  2. One post per department per local day (DB unique constraint).
 *  3. Sent synchronously — no queue worker needed on shared hosting.
 *  4. A partially failed post is retried (only the missing questions) up to
 *     max_attempts times while the window is open.
 */
class SendDailyTelegramQuestions extends Command
{
    protected $signature = 'telegram:send-daily-questions
        {--dry-run : Show what would be sent, without sending}
        {--department= : Only process this department ID}
        {--force : Ignore the send time (still once per day)}';

    protected $description = 'Send daily quiz questions to each department\'s Telegram group';

    public function handle(DailyQuestionSelectionService $selectionService, DailyQuizSender $sender): int
    {
        if (! config('services.telegram.bot_token')) {
            $this->error('Telegram bot token is not configured (TELEGRAM_BOT_TOKEN).');

            return self::FAILURE;
        }

        if (! app(\App\Services\Platform\FeatureSwitches::class)->enabled('challenge_publishing')) {
            $this->line('The daily challenge is switched off (switch challenge_publishing, or TELEGRAM_DAILY_QUESTIONS_ENABLED=true).');

            return self::SUCCESS;
        }

        $catchUp = (int) config('services.telegram.daily_quiz_catch_up_minutes', 180);
        $maxAttempts = (int) config('services.telegram.daily_quiz_max_attempts', 3);
        $maxQuestions = (int) config('services.telegram.daily_quiz_max_questions', 20);

        $settings = DepartmentTelegramSetting::with('department')
            ->where('enabled', true)
            ->where('daily_quiz_enabled', true)
            ->when($this->option('department'), fn ($q, $id) => $q->where('department_id', $id))
            ->get();

        foreach ($settings as $setting) {
            $deptName = $setting->department->name ?? "Department #{$setting->department_id}";

            if (! $setting->department) {
                continue;
            }
            if (! trim((string) $setting->chat_id)) {
                $this->warn("{$deptName}: no chat ID configured — skipped.");
                continue;
            }

            $timezone = $this->validTimezone($setting->timezone);
            $now = Carbon::now($timezone);
            $today = $now->toDateString();

            if (! $this->option('force') && ! DailyQuizSchedule::isDue($setting->send_time, $now, $catchUp)) {
                continue;
            }

            // Cheap check first: is today's post already there?
            $existing = TelegramDailyPost::where('department_id', $setting->department_id)
                ->where('scheduled_date', $today)
                ->first();

            if ($existing) {
                $this->retryIfNeeded($existing, $sender, $maxAttempts, $deptName);
                continue;
            }

            $count = DailyQuizSchedule::clampCount($setting->questions_per_day, $maxQuestions);
            $questions = $selectionService->selectQuestions($setting->department, $count);

            if ($questions->isEmpty()) {
                $this->warn("{$deptName}: no approved questions found — skipped.");
                continue;
            }

            if ($this->option('dry-run')) {
                $this->info("[dry-run] {$deptName}: would send {$questions->count()} question(s) to {$setting->chat_id}.");
                continue;
            }

            try {
                $post = TelegramDailyPost::create([
                    'department_id' => $setting->department_id,
                    'telegram_setting_id' => $setting->id,
                    'chat_id' => $setting->chat_id,
                    'scheduled_for' => $now,
                    'scheduled_date' => $today,
                    'status' => 'pending',
                    'message_text' => $this->summary($deptName, $questions, $now),
                    'question_count' => $questions->count(),
                ]);
            } catch (\Throwable $e) {
                // Another run created today's post at the same moment.
                Log::info('Daily post already exists (unique constraint hit)', [
                    'department_id' => $setting->department_id,
                    'scheduled_date' => $today,
                ]);
                continue;
            }

            foreach ($questions->values() as $index => $question) {
                $post->questions()->create([
                    'question_id' => $question->id,
                    'question_revision_id' => $question->current_revision_id,
                    'question_order' => $index + 1,
                ]);
            }

            $result = $sender->send($post);
            $this->reportResult($deptName, $result);
        }

        return self::SUCCESS;
    }

    protected function retryIfNeeded(TelegramDailyPost $post, DailyQuizSender $sender, int $maxAttempts, string $deptName): void
    {
        if ($post->status === 'sent') {
            return;
        }

        // A run that crashed mid-send leaves "sending"; give it 15 minutes.
        if ($post->status === 'sending' && $post->updated_at && $post->updated_at->gt(now()->subMinutes(15))) {
            return;
        }

        if ((int) $post->attempts >= $maxAttempts) {
            return;
        }

        if ($this->option('dry-run')) {
            $this->info("[dry-run] {$deptName}: would retry today's post #{$post->id}.");

            return;
        }

        $this->line("{$deptName}: retrying today's post #{$post->id} (attempt ".((int) $post->attempts + 1).").");
        $this->reportResult($deptName, $sender->send($post));
    }

    protected function reportResult(string $deptName, array $result): void
    {
        if ($result['error'] === null) {
            $this->info("{$deptName}: sent {$result['sent']}/{$result['total']} question(s).");
        } else {
            $this->error("{$deptName}: sent {$result['sent']}/{$result['total']} — {$result['error']}");
        }
    }

    protected function validTimezone(?string $tz): string
    {
        $tz = $tz ?: config('app.timezone');
        try {
            new \DateTimeZone($tz);

            return $tz;
        } catch (\Throwable $e) {
            return 'Africa/Addis_Ababa';
        }
    }

    /** Plain-text record of the day's questions (stored on the post for the admin view). */
    protected function summary(string $departmentName, $questions, Carbon $now): string
    {
        $lines = ["Daily questions — {$departmentName} — ".$now->format('F j, Y')];
        foreach ($questions->values() as $i => $question) {
            $lines[] = ($i + 1).'. '.DailyQuizSender::truncate(DailyQuizSender::plain((string) $question->question_text), 200);
        }

        return implode("\n", $lines);
    }
}
