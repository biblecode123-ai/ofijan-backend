<?php

namespace App\Services\Telegram;

use App\Models\TelegramDailyChallengeAnswer;
use App\Models\TelegramDailyPostQuestion;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;

/**
 * Answers to daily challenge questions given in the private bot chat.
 *
 * Only the first answer per person and question counts; two unique database
 * indexes enforce it. Only questions published in "bot" mode are accepted: a
 * channel poll shows the answer, so it can never count for a student.
 */
class TelegramDailyChallengeService
{
    public function __construct(private readonly TelegramLinkService $links) {}

    /** Start parameter for t.me links: only A-Z a-z 0-9 _ - and at most 64 characters. */
    public function tokenFor(int $postQuestionId): string
    {
        return "c{$postQuestionId}_" . $this->signature($postQuestionId);
    }

    public function idFromToken(string $token): ?int
    {
        if (! preg_match('/^c(\d{1,18})_([a-f0-9]{16})$/', $token, $match)) {
            return null;
        }

        return hash_equals($this->signature((int) $match[1]), $match[2]) ? (int) $match[1] : null;
    }

    public function expiryFor(TelegramDailyPostQuestion $item): Carbon
    {
        $published = $item->sent_at ?? $item->post?->scheduled_for ?? now();

        return Carbon::parse($published)->addHours((int) config('insights.telegram.challenge_expiry_hours', 24));
    }

    /** The question without its answer, or null when it cannot be answered in the bot. */
    public function open(int $postQuestionId, int $telegramUserId): ?array
    {
        $item = $this->find($postQuestionId);
        if (! $item) {
            return null;
        }

        return [
            'question_text' => DailyQuizSender::plain((string) $item->question->question_text),
            'options' => $item->question->options->sortBy('id')->values()->map(fn ($option) => [
                'id' => (int) $option->id,
                'text' => DailyQuizSender::plain((string) $option->option_text),
            ])->all(),
            'expires_at' => $this->expiryFor($item)->toIso8601String(),
            'already_answered' => $this->existingAnswer($postQuestionId, $telegramUserId) !== null,
        ];
    }

    /** @return array{status:string,is_correct:?bool,message:string,counts_for_mastery:bool} */
    public function submit(int $postQuestionId, int $telegramUserId, ?int $selectedOptionId): array
    {
        $item = $this->find($postQuestionId);
        $option = $item?->question->options->firstWhere('id', $selectedOptionId);
        if (! $option) {
            return $this->result('invalid', null, 'That answer does not belong to this question.');
        }

        if ($existing = $this->existingAnswer($postQuestionId, $telegramUserId)) {
            return $this->result('duplicate', $existing->is_correct, 'Your first answer is already recorded.', (bool) $existing->counts_for_mastery);
        }

        $isCorrect = (bool) $option->is_correct;
        $feedback = $isCorrect ? 'Correct!' : 'Not correct.';
        $expiresAt = $this->expiryFor($item);
        if (now()->gt($expiresAt)) {
            return $this->result('late', $isCorrect, "{$feedback} This challenge has ended, so the answer is not counted.");
        }

        $user = $this->links->userFor($telegramUserId);
        try {
            TelegramDailyChallengeAnswer::create([
                'telegram_daily_post_question_id' => $postQuestionId,
                'question_id' => $item->question_id,
                'user_id' => $user?->id,
                'telegram_user_id' => $telegramUserId,
                'selected_option_id' => $option->id,
                'is_correct' => $isCorrect,
                'status' => 'accepted',
                'answered_at' => now(),
                'expires_at' => $expiresAt,
                'source' => 'telegram',
                'counts_for_mastery' => $user !== null,
            ]);
        } catch (QueryException $e) {
            // Two quick taps: the database kept the first one.
            $existing = $this->existingAnswer($postQuestionId, $telegramUserId);
            if (! $existing) {
                throw $e;
            }

            return $this->result('duplicate', $existing->is_correct, 'Your first answer is already recorded.', (bool) $existing->counts_for_mastery);
        }

        return $this->result('accepted', $isCorrect, $feedback, $user !== null);
    }

    private function find(int $id): ?TelegramDailyPostQuestion
    {
        $item = TelegramDailyPostQuestion::with(['question.options', 'post'])->find($id);

        return $item && $item->mode === 'bot' && $item->question ? $item : null;
    }

    private function existingAnswer(int $postQuestionId, int $telegramUserId): ?TelegramDailyChallengeAnswer
    {
        $userId = $this->links->userFor($telegramUserId)?->id;

        return TelegramDailyChallengeAnswer::where('telegram_daily_post_question_id', $postQuestionId)
            ->where(fn ($q) => $q->where('telegram_user_id', $telegramUserId)
                ->when($userId, fn ($q) => $q->orWhere('user_id', $userId)))
            ->first();
    }

    private function signature(int $id): string
    {
        return substr(hash_hmac('sha256', "challenge:{$id}", (string) config('app.key')), 0, 16);
    }

    private function result(string $status, ?bool $isCorrect, string $message, bool $counts = false): array
    {
        return ['status' => $status, 'is_correct' => $isCorrect, 'message' => $message, 'counts_for_mastery' => $counts];
    }
}
