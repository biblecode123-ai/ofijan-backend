<?php

namespace App\Services\Telegram;

use App\Models\TelegramDailyPost;
use App\Models\TelegramDailyPostQuestion;
use Illuminate\Support\Facades\Log;

/**
 * Delivers one daily post to its Telegram group.
 *
 * Previously the whole day's questions went out as ONE text message with no
 * answers. Above 4,096 characters Telegram rejects it and nothing is posted.
 * Now: a short header message, then one native quiz poll per question
 * (students tap an answer and Telegram reveals the right one). Questions that
 * can't be a poll (too long, fewer than 2 options, no correct option) are
 * sent as text with the answer hidden in a spoiler.
 *
 * Each question records its own sent_at, so a retry only sends what is
 * missing and never re-posts questions that already went out.
 */
class DailyQuizSender
{
    public const POLL_QUESTION_MAX = 300;
    public const POLL_OPTION_MAX = 100;
    public const POLL_EXPLANATION_MAX = 200;
    public const MESSAGE_MAX = 4096;

    public function __construct(protected TelegramService $telegram)
    {
    }

    /**
     * @return array{sent:int, failed:int, total:int, error:?string}
     */
    public function send(TelegramDailyPost $post): array
    {
        $post->loadMissing(['questions.question.options', 'department']);
        $items = $post->questions->sortBy('question_order')->values();
        $total = $items->count();
        $delayMs = (int) config('services.telegram.daily_quiz_message_delay_ms', 3500);

        $post->update(['status' => 'sending', 'attempts' => (int) $post->attempts + 1]);

        $chatId = $this->resolveChatId((string) $post->chat_id);
        if ($chatId['error'] !== null) {
            return $this->finish($post, 0, $total, $chatId['error']);
        }
        $chat = $chatId['chat_id'];

        // Header once per post (skipped on retries that already sent it).
        if (! $post->telegram_message_id) {
            $deptName = $post->department->name ?? 'Department';
            $date = optional($post->scheduled_for)->format('F j, Y') ?? now()->format('F j, Y');
            $header = "📚 <b>OFIJAN DAILY QUESTIONS</b>\n🎓 ".self::e($deptName)."\n📅 {$date}\n\n"
                ."{$total} question".($total === 1 ? '' : 's')." for today — tap an answer to check yourself. Good luck!";
            $res = $this->telegram->call('sendMessage', [
                'chat_id' => $chat, 'text' => $header, 'parse_mode' => 'HTML', 'disable_web_page_preview' => true,
            ], $chat);
            if (! $res['success']) {
                return $this->finish($post, 0, $total, $res['error']);
            }
            $post->update(['telegram_message_id' => (string) $res['message_id']]);
        }

        $lastError = null;
        foreach ($items as $i => $item) {
            if ($item->sent_at) {
                continue; // already delivered on an earlier attempt
            }
            if ($delayMs > 0) {
                usleep($delayMs * 1000); // stay under Telegram's ~20 messages/minute per group
            }

            $res = $this->sendQuestion($chat, $item, $i + 1, $total);
            if ($res['success']) {
                $item->update(['sent_at' => now(), 'telegram_message_id' => (string) $res['message_id']]);
                continue;
            }

            $lastError = $res['error'];
            if (! empty($res['retry_after'])) {
                // Rate limited: wait as asked, then try this question once more.
                usleep(min(60, (int) $res['retry_after']) * 1_000_000);
                $res = $this->sendQuestion($chat, $item, $i + 1, $total);
                if ($res['success']) {
                    $item->update(['sent_at' => now(), 'telegram_message_id' => (string) $res['message_id']]);
                    $lastError = null;
                    continue;
                }
                $lastError = $res['error'];
            }
        }

        $sent = $post->questions()->whereNotNull('sent_at')->count();

        return $this->finish($post, $sent, $total, $lastError);
    }

    protected function finish(TelegramDailyPost $post, int $sent, int $total, ?string $error): array
    {
        $allSent = $total > 0 && $sent >= $total;
        $post->update([
            'status' => $allSent ? 'sent' : 'failed',
            'sent_at' => $allSent ? now() : $post->sent_at,
            'error_message' => $allSent ? null : ($error ?: 'Not all questions were delivered'),
        ]);
        if ($allSent) {
            $post->setting?->update(['last_successful_sent_at' => now()]);
        } else {
            Log::error('Daily Telegram quiz not fully delivered', [
                'post_id' => $post->id, 'sent' => $sent, 'total' => $total, 'error' => $error,
            ]);
        }

        return ['sent' => $sent, 'failed' => $total - $sent, 'total' => $total, 'error' => $allSent ? null : $error];
    }

    /**
     * Find a chat ID form Telegram accepts. Group IDs are sometimes stored
     * without the "-100" supergroup prefix (or without the minus sign).
     */
    protected function resolveChatId(string $chatId): array
    {
        $chatId = trim($chatId);
        if ($chatId === '') {
            return ['chat_id' => null, 'error' => 'No chat ID configured for this department'];
        }

        $candidates = [$chatId];
        if (str_starts_with($chatId, '-') && ! str_starts_with($chatId, '-100') && strlen($chatId) >= 8) {
            $candidates[] = '-100'.substr($chatId, 1);
        } elseif (preg_match('/^\d{8,}$/', $chatId)) {
            $candidates[] = '-100'.$chatId;
            $candidates[] = '-'.$chatId;
        }

        if (count($candidates) === 1) {
            return ['chat_id' => $chatId, 'error' => null];
        }

        $lastError = null;
        foreach ($candidates as $candidate) {
            $res = $this->telegram->call('getChat', ['chat_id' => $candidate], $candidate);
            if ($res['success']) {
                return ['chat_id' => $candidate, 'error' => null];
            }
            $lastError = $res['error'];
        }

        return ['chat_id' => null, 'error' => $lastError ?: 'Chat not found'];
    }

    protected function sendQuestion(string $chat, TelegramDailyPostQuestion $item, int $number, int $total): array
    {
        $question = $item->question;
        if (! $question) {
            return ['success' => false, 'error' => "Question {$item->question_id} no longer exists", 'message_id' => null];
        }

        $payload = self::buildQuestionPayload(
            (string) $question->question_text,
            $question->options->sortBy('id')->map(fn ($o) => [
                'text' => (string) $o->option_text,
                'is_correct' => (bool) $o->is_correct,
            ])->values()->all(),
            $question->explanation !== null ? (string) $question->explanation : null,
            $number,
            $total
        );

        $res = null;
        if ($payload['type'] === 'poll') {
            $res = $this->telegram->sendQuizPoll($chat, $payload['question'], $payload['options'], $payload['correct_option_id'], $payload['explanation']);
            if (! $res['success'] && empty($res['retry_after'])) {
                // Poll rejected for another reason: fall back to text below.
                $payload = self::buildQuestionPayload(
                    (string) $question->question_text,
                    $question->options->sortBy('id')->map(fn ($o) => ['text' => (string) $o->option_text, 'is_correct' => (bool) $o->is_correct])->values()->all(),
                    $question->explanation !== null ? (string) $question->explanation : null,
                    $number,
                    $total,
                    true
                );
                $res = $this->telegram->call('sendMessage', [
                    'chat_id' => $chat,
                    'text' => $payload['text'],
                    'parse_mode' => 'HTML',
                    'disable_web_page_preview' => true,
                ], $chat);
            }
        } else {
            $res = $this->telegram->call('sendMessage', [
                'chat_id' => $chat,
                'text' => $payload['text'],
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
            ], $chat);
        }

        // Companion message with "Answer in the Bot" button for every question.
        if (! empty($res['success'])) {
            $this->telegram->call('sendMessage', [
                'chat_id' => $chat,
                'text' => 'Tap to answer in the Ofijan bot (counts for your mastery if your account is linked).',
                'reply_markup' => [
                    'inline_keyboard' => [[
                        ['text' => 'Answer in the Bot', 'callback_data' => 'challenge_open:' . $item->id],
                    ]],
                ],
            ], $chat);
        }

        return $res;
    }

    /**
     * Pure function (unit-tested): decide poll vs text and build the content.
     *
     * @param  array<int, array{text:string, is_correct:bool}>  $options
     */
    public static function buildQuestionPayload(string $questionText, array $options, ?string $explanation, int $number, int $total, bool $forceText = false): array
    {
        $q = self::plain($questionText);
        $opts = array_values(array_filter(array_map(fn ($o) => [
            'text' => self::plain($o['text'] ?? ''),
            'is_correct' => (bool) ($o['is_correct'] ?? false),
        ], $options), fn ($o) => $o['text'] !== ''));
        $correctIdx = null;
        foreach ($opts as $idx => $o) {
            if ($o['is_correct']) {
                $correctIdx = $idx;
                break;
            }
        }
        $explanationText = $explanation !== null ? self::plain($explanation) : '';
        $prefix = $total > 1 ? "[{$number}/{$total}] " : '';

        $optionTexts = array_map(fn ($o) => $o['text'], $opts);
        $canPoll = ! $forceText
            && count($opts) >= 2 && count($opts) <= 10
            && $correctIdx !== null
            && mb_strlen($prefix.$q) <= self::POLL_QUESTION_MAX
            && max(array_map('mb_strlen', $optionTexts) ?: [0]) <= self::POLL_OPTION_MAX
            && count(array_unique($optionTexts)) === count($optionTexts);

        if ($canPoll) {
            return [
                'type' => 'poll',
                'question' => $prefix.$q,
                'options' => $optionTexts,
                'correct_option_id' => $correctIdx,
                'explanation' => $explanationText !== '' ? self::truncate($explanationText, self::POLL_EXPLANATION_MAX) : null,
            ];
        }

        $labels = range('A', 'J');
        $text = '<b>'.($total > 1 ? "Question {$number}/{$total}" : 'Question')."</b>\n\n".self::e($q)."\n\n";
        foreach ($opts as $idx => $o) {
            $text .= ($labels[$idx] ?? ($idx + 1)).'. '.self::e($o['text'])."\n";
        }
        if ($correctIdx !== null) {
            $answer = ($labels[$correctIdx] ?? ($correctIdx + 1)).'. '.$opts[$correctIdx]['text'];
            $text .= "\n✅ Answer: <tg-spoiler>".self::e($answer).'</tg-spoiler>';
        }
        if ($explanationText !== '') {
            $text .= "\n📖 <tg-spoiler>".self::e(self::truncate($explanationText, 1500)).'</tg-spoiler>';
        }

        return ['type' => 'text', 'text' => self::truncateHtmlSafe($text)];
    }

    /** Strip HTML from stored rich text and decode entities. */
    public static function plain(string $html): string
    {
        $s = preg_replace('/<br\s*\/?>/i', "\n", $html);
        $s = preg_replace('/<\/(p|div|li)>/i', "\n", $s);
        $s = strip_tags($s);
        $s = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $s = preg_replace("/[ \t]+/", ' ', $s);
        $s = preg_replace("/\n{3,}/", "\n\n", $s);

        return trim($s);
    }

    public static function e(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    public static function truncate(string $s, int $max): string
    {
        return mb_strlen($s) <= $max ? $s : mb_substr($s, 0, $max - 1).'…';
    }

    /** Keep a text message within Telegram's limit without cutting an HTML tag open. */
    protected static function truncateHtmlSafe(string $html): string
    {
        if (mb_strlen($html) <= self::MESSAGE_MAX) {
            return $html;
        }

        return self::truncate(strip_tags($html), self::MESSAGE_MAX);
    }
}
