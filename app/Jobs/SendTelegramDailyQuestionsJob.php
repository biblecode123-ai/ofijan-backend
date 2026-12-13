<?php

namespace App\Jobs;

use App\Models\TelegramDailyPost;
use App\Services\Telegram\DailyQuizSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Sends one daily post (header + one quiz poll per question).
 *
 * The scheduler command runs this synchronously (dispatchSync), so delivery
 * does NOT depend on a queue worker. On shared hosting without a running
 * worker, queued jobs never ran and the day's post stayed "pending" forever.
 * Retries are handled by the command, which re-sends only the questions that
 * are still missing (per-question sent_at), within the day's catch-up window.
 */
class SendTelegramDailyQuestionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 1;
    public $timeout = 300;

    public function __construct(protected TelegramDailyPost $post)
    {
    }

    public function handle(DailyQuizSender $sender): void
    {
        $sender->send($this->post->fresh() ?? $this->post);
    }
}
