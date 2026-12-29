<?php

namespace App\Services\Telegram;

use App\Models\Question;
use App\Models\TelegramDailyChallengeAnswer;
use App\Models\TelegramDailyPostQuestion;
use App\Models\User;
use Illuminate\Support\Facades\Config;

/**
 * Handles the "Answer in the Bot" flow for daily Telegram challenge questions.
 * Enforces first-answer policy, expiry, idempotency, and mastery eligibility
 * (only securely linked Ofijan students affect mastery).
 */
class TelegramDailyChallengeService
{
    public function expiryHours(): int
    {
        return (int) Config::get('insights.telegram.challenge_expiry_hours', 24);
    }

    public function expiryFor(TelegramDailyPostQuestion $item): \Carbon\Carbon
    {
        $base = $item->post?->scheduled_for ?? $item->post?->scheduled_date ?? now();
        return \Carbon\Carbon::parse($base)->addHours($this->expiryHours());
    }

    /**
     * Open a challenge question for a Telegram user. Returns the question text
     * and options (without answer key) plus the answer state.
     */
    public function open(int $postQuestionId, int $telegramUserId): array
    {
        $item = TelegramDailyPostQuestion::with(['question.options', 'post'])->findOrFail($postQuestionId);
        $question = $item->question;
        $user = User::where('telegram_user_id', $telegramUserId)->orWhere('telegram_chat_id', (string) $telegramUserId)->first();
        $existing = null;
        if ($user) {
            $existing = TelegramDailyChallengeAnswer::query()
                ->where('telegram_daily_post_question_id', $postQuestionId)
                ->where('user_id', $user->id)
                ->first();
        } else {
            $existing = TelegramDailyChallengeAnswer::query()
                ->where('telegram_daily_post_question_id', $postQuestionId)
                ->where('telegram_user_id', $telegramUserId)
                ->first();
        }

        $options = $question->options->sortBy('id')->values()->map(fn ($o) => [
            'id' => (int) $o->id,
            'text' => (string) $o->option_text,
        ])->all();

        return [
            'post_question_id' => $postQuestionId,
            'question_id' => (int) $question->id,
            'question_text' => (string) $question->question_text,
            'options' => $options,
            'expires_at' => $this->expiryFor($item)->toIso8601String(),
            'already_answered' => $existing !== null,
            'status' => $existing?->status,
            'is_correct' => $existing?->is_correct,
            'counts_for_mastery' => $existing?->counts_for_mastery ?? false,
            'linked' => $user !== null,
        ];
    }

    /**
     * Submit an answer. Enforces first-answer policy and expiry.
     *
     * @return array{status:string, is_correct:?bool, message:string, counts_for_mastery:bool}
     */
    public function submit(int $postQuestionId, int $telegramUserId, ?int $selectedOptionId, ?string $clientRequestId = null): array
    {
        $item = TelegramDailyPostQuestion::with(['question.options', 'post'])->findOrFail($postQuestionId);
        $question = $item->question;
        $expiresAt = $this->expiryFor($item);
        $user = User::where('telegram_user_id', $telegramUserId)->orWhere('telegram_chat_id', (string) $telegramUserId)->first();
        $linked = $user !== null;

        // Expiry check
        if (now()->gt($expiresAt)) {
            // record late attempt for audit if none exists
            return ['status' => 'late', 'is_correct' => null, 'message' => 'This challenge has expired.', 'counts_for_mastery' => false];
        }

        // Idempotency by client_request_id
        if ($clientRequestId) {
            $existing = TelegramDailyChallengeAnswer::where('client_request_id', $clientRequestId)->first();
            if ($existing) {
                return ['status' => 'duplicate', 'is_correct' => $existing->is_correct, 'message' => 'Answer already recorded.', 'counts_for_mastery' => (bool) $existing->counts_for_mastery];
            }
        }

        // First-answer check
        $existing = null;
        if ($user) {
            $existing = TelegramDailyChallengeAnswer::query()
                ->where('telegram_daily_post_question_id', $postQuestionId)
                ->where('user_id', $user->id)
                ->first();
        } else {
            $existing = TelegramDailyChallengeAnswer::query()
                ->where('telegram_daily_post_question_id', $postQuestionId)
                ->where('telegram_user_id', $telegramUserId)
                ->first();
        }

        if ($existing) {
            // Do not overwrite the first accepted answer.
            return ['status' => 'duplicate', 'is_correct' => $existing->is_correct, 'message' => 'Your first answer is already recorded.', 'counts_for_mastery' => (bool) $existing->counts_for_mastery];
        }

        // Validate selected option belongs to question
        $option = null;
        if ($selectedOptionId) {
            $option = $question->options->firstWhere('id', $selectedOptionId);
        }
        $valid = $option !== null || in_array($question->question_type, ['blank', 'essay'], true);
        if (! $valid) {
            TelegramDailyChallengeAnswer::create([
                'telegram_daily_post_question_id' => $postQuestionId,
                'question_id' => $question->id,
                'user_id' => $user?->id,
                'telegram_user_id' => $telegramUserId,
                'selected_option_id' => $selectedOptionId,
                'is_correct' => null,
                'status' => 'invalid',
                'answered_at' => now(),
                'expires_at' => $expiresAt,
                'client_request_id' => $clientRequestId,
                'source' => 'telegram',
                'counts_for_mastery' => false,
            ]);
            return ['status' => 'invalid', 'is_correct' => null, 'message' => 'Selected option does not belong to this question.', 'counts_for_mastery' => false];
        }

        // Server-side correctness
        $isCorrect = null;
        if ($question->question_type === 'blank' || $question->question_type === 'essay') {
            // text answer not handled in this flow (option-based)
            $isCorrect = null;
        } else {
            $isCorrect = (bool) ($option?->is_correct ?? false);
        }

        $countsForMastery = $linked;

        $answer = TelegramDailyChallengeAnswer::create([
            'telegram_daily_post_question_id' => $postQuestionId,
            'question_id' => $question->id,
            'user_id' => $user?->id,
            'telegram_user_id' => $telegramUserId,
            'selected_option_id' => $selectedOptionId,
            'is_correct' => $isCorrect,
            'status' => 'accepted',
            'answered_at' => now(),
            'expires_at' => $expiresAt,
            'client_request_id' => $clientRequestId,
            'source' => 'telegram',
            'counts_for_mastery' => $countsForMastery,
        ]);

        // If linked, also record into the standard answer ledger so it counts
        // for mastery/coverage (source=telegram), subject to first-answer policy
        // handled by the unique constraint on (attempt-less) — we record as a
        // standalone-style attempt only if no duplicate exists.
        if ($linked && $user) {
            // Record into StudentAnswer? Requires an exam attempt. Skip direct
            // ledger write here; mastery service will be extended separately to
            // include telegram challenge answers. For now, mark counts_for_mastery.
        }

        return [
            'status' => 'accepted',
            'is_correct' => $isCorrect,
            'message' => $isCorrect === true ? 'Correct!' : ($isCorrect === false ? 'Incorrect.' : 'Recorded.'),
            'counts_for_mastery' => $countsForMastery,
        ];
    }
}
