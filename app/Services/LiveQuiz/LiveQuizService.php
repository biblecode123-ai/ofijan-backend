<?php

namespace App\Services\LiveQuiz;

use App\Models\LiveQuizAnswer;
use App\Models\LiveQuizPlayer;
use App\Models\LiveQuizSession;
use App\Models\StandaloneQuiz;
use App\Models\StandaloneQuizQuestion;
use App\Models\User;
use App\Models\XpAward;
use App\Services\Quiz\QuizRules;
use App\Services\Quiz\QuizService;
use App\Services\StandaloneQuiz\StandaloneQuizContent;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Runs a live quiz show (Kahoot-style) on top of a standalone quiz.
 *
 *  - The host moves the show on with one "next" action:
 *    lobby -> question -> reveal -> leaderboard -> next question ... -> ended.
 *  - When a question's time is up it is revealed on its own. With
 *    auto_advance on, reveal and leaderboard also move on by themselves, so
 *    a streamer can run the show hands-free. Transitions happen lazily when
 *    anyone reads the state; no scheduler or websocket is needed.
 *  - Points: up to 1000 x question points for a correct answer, falling to
 *    half for an answer at the buzzer, plus +100 per answer in a row (max +500).
 *  - Players answer on ofijan.com (signed in) or, with the TikTok bridge, by
 *    commenting a letter. TikTok viewers see the stream a few seconds late,
 *    so their window and response time are shifted by tiktok_delay_seconds.
 *  - At the end, signed-in players earn the usual quiz XP for each correct
 *    answer, and league points when they are members of the show's league.
 */
class LiveQuizService
{
    public const REVEAL_SECONDS = 6;
    public const LEADERBOARD_SECONDS = 6;
    public const LETTERS = ['A', 'B', 'C', 'D', 'E', 'F'];
    /** Question types a live show can run: one right option, picked by letter. */
    public const LIVE_TYPES = ['single_choice', 'true_false'];
    private const CODE_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    /** @var array<int, StandaloneQuizQuestion> */
    private array $questionCache = [];

    public function __construct(private QuizService $quiz) {}

    /* ------------------------------------------------------------------ */
    /* Pure helpers                                                        */
    /* ------------------------------------------------------------------ */

    /** Points for a correct answer given after $responseMs of a $limitMs window. */
    public static function points(float $questionPoints, int $responseMs, int $limitMs, int $streak): int
    {
        $limitMs = max(1, $limitMs);
        $ratio = min(1.0, max(0.0, $responseMs / $limitMs));
        $base = (int) round(1000 * max(0.01, $questionPoints) * (1 - $ratio / 2));

        return $base + min(500, 100 * max(0, $streak - 1));
    }

    /**
     * The option index a TikTok comment picks: "A", "b", "C!", "2" -> 0..5.
     * Only a letter or digit on its own counts, so "Abebe" or "100" do not.
     */
    public static function letterIndex(?string $comment): ?int
    {
        $text = mb_strtoupper(trim((string) $comment));
        if (! preg_match('/^([A-F]|[1-6])(?![\p{L}\p{N}])/u', $text, $m)) {
            return null;
        }

        return ctype_digit($m[1]) ? (int) $m[1] - 1 : ord($m[1]) - 65;
    }

    /* ------------------------------------------------------------------ */
    /* Host actions                                                        */
    /* ------------------------------------------------------------------ */

    /**
     * Create a show for a quiz. Returns the session, the TikTok bridge token
     * (shown once; only its hash is stored) and how many questions were left
     * out because a live show can't run them.
     */
    public function create(StandaloneQuiz $quiz, ?User $host, array $options = []): array
    {
        $questions = $quiz->questions()->with('options')->get();
        $usable = $questions->filter(fn ($q) => $this->isLiveReady($q))->values();

        if ($usable->isEmpty()) {
            throw ValidationException::withMessages([
                'quiz_id' => 'This quiz has no questions a live show can run. Add single-choice or true/false questions with 2 to 6 options.',
            ]);
        }

        $ids = $usable->pluck('id')->map(fn ($id) => (int) $id);
        if ($quiz->shuffle_questions) {
            $ids = $ids->shuffle();
        }

        $allowTiktok = (bool) ($options['allow_tiktok'] ?? false);
        $token = $allowTiktok ? Str::random(40) : null;

        $session = LiveQuizSession::create([
            'code' => $this->uniqueCode(),
            'quiz_id' => $quiz->id,
            'league_id' => array_key_exists('league_id', $options) ? $options['league_id'] : $quiz->league_id,
            'host_id' => $host?->id,
            'status' => LiveQuizSession::LOBBY,
            'question_ids' => $ids->values()->all(),
            'current_index' => -1,
            'phase_started_at' => now(),
            'default_seconds' => (int) ($options['default_seconds'] ?? 20),
            'auto_advance' => (bool) ($options['auto_advance'] ?? true),
            'allow_tiktok' => $allowTiktok,
            'tiktok_delay_seconds' => (int) ($options['tiktok_delay_seconds'] ?? 5),
            'bridge_token_hash' => $token ? hash('sha256', $token) : null,
        ]);

        return [$session, $token, $questions->count() - $usable->count()];
    }

    /** A fresh TikTok bridge token; the old one stops working. */
    public function rotateBridgeToken(LiveQuizSession $session): string
    {
        $token = Str::random(40);
        $session->update(['bridge_token_hash' => hash('sha256', $token), 'allow_tiktok' => true]);

        return $token;
    }

    public function bridgeTokenMatches(LiveQuizSession $session, ?string $token): bool
    {
        return $session->allow_tiktok
            && $session->bridge_token_hash
            && is_string($token) && $token !== ''
            && hash_equals($session->bridge_token_hash, hash('sha256', $token));
    }

    /** The one "next" button: start, reveal, show the board, next question, finish. */
    public function next(LiveQuizSession $session): LiveQuizSession
    {
        $session = DB::transaction(function () use ($session) {
            $s = LiveQuizSession::lockForUpdate()->findOrFail($session->id);
            $this->step($s);

            return $s;
        });

        $this->awardIfEnded($session);

        return $session->fresh();
    }

    public function end(LiveQuizSession $session): LiveQuizSession
    {
        $session = DB::transaction(function () use ($session) {
            $s = LiveQuizSession::lockForUpdate()->findOrFail($session->id);
            if ($s->status === LiveQuizSession::QUESTION) {
                $this->resetMissedStreaks($s);
            }
            if ($s->isOpen()) {
                $this->finish($s);
            }

            return $s;
        });

        $this->awardIfEnded($session);

        return $session->fresh();
    }

    /** Apply any transition whose time has come. Cheap when nothing is due. */
    public function tick(LiveQuizSession $session): LiveQuizSession
    {
        if (! $this->isDue($session)) {
            return $session;
        }

        $session = DB::transaction(function () use ($session) {
            $s = LiveQuizSession::lockForUpdate()->findOrFail($session->id);
            for ($i = 0; $i < 3 && $this->isDue($s); $i++) {
                $this->step($s);
            }

            return $s;
        });

        $this->awardIfEnded($session);

        return $session;
    }

    /* ------------------------------------------------------------------ */
    /* Players                                                             */
    /* ------------------------------------------------------------------ */

    public function joinWeb(LiveQuizSession $session, User $user): LiveQuizPlayer
    {
        $existing = LiveQuizPlayer::where('session_id', $session->id)->where('user_id', $user->id)->first();
        if ($existing) {
            return $existing;
        }

        try {
            return LiveQuizPlayer::create([
                'session_id' => $session->id,
                'user_id' => $user->id,
                'source' => LiveQuizPlayer::SOURCE_WEB,
                'display_name' => Str::limit(QuizRules::publicName($user->name), 60, ''),
            ]);
        } catch (QueryException $e) {
            return LiveQuizPlayer::where('session_id', $session->id)->where('user_id', $user->id)->firstOrFail();
        }
    }

    /**
     * A signed-in player's answer for the open question.
     *
     * @return array{accepted: bool, reason: ?string}
     */
    public function answerWeb(LiveQuizSession $session, User $user, int $questionId, int $optionId): array
    {
        $session = $this->tick($session);
        $nowMs = now()->valueOf();

        if ($session->status !== LiveQuizSession::QUESTION || $session->currentQuestionId() !== $questionId) {
            return ['accepted' => false, 'reason' => 'closed'];
        }
        // A one-second grace for the tap that left the phone at the buzzer.
        if ($nowMs > $session->question_ends_at->valueOf() + 1000) {
            return ['accepted' => false, 'reason' => 'closed'];
        }

        $question = $this->question($questionId);
        $option = $question->options->firstWhere('id', $optionId);
        if (! $option) {
            return ['accepted' => false, 'reason' => 'invalid_option'];
        }

        $player = $this->joinWeb($session, $user);

        return $this->record($session, $player, $question, $option, $nowMs, 0);
    }

    /**
     * A batch of comments from the TikTok bridge for the open question.
     * Each item: user_id, unique_id, nickname, comment, at (ms, optional).
     */
    public function answerTiktok(LiveQuizSession $session, array $items): array
    {
        $session = $this->tick($session);
        $result = ['status' => $session->status, 'accepted' => 0, 'ignored' => 0];

        if ($session->status !== LiveQuizSession::QUESTION) {
            $result['ignored'] = count($items);

            return $result;
        }

        $question = $this->question($session->currentQuestionId());
        $options = $this->orderedOptions($question);
        $nowMs = now()->valueOf();
        $startMs = $session->phase_started_at->valueOf();
        $delayMs = (int) $session->tiktok_delay_seconds * 1000;
        $deadlineMs = $session->question_ends_at->valueOf() + $delayMs;

        foreach ($items as $item) {
            $index = static::letterIndex($item['comment'] ?? null);
            $option = $index === null ? null : ($options[$index] ?? null);
            $tiktokId = trim((string) ($item['user_id'] ?? $item['unique_id'] ?? ''));
            $at = isset($item['at']) ? (int) $item['at'] : $nowMs;
            $at = max($startMs, min($nowMs, $at));

            if (! $option || $tiktokId === '' || $at > $deadlineMs) {
                $result['ignored']++;
                continue;
            }

            $player = $this->tiktokPlayer($session, $tiktokId, (string) ($item['nickname'] ?? $item['unique_id'] ?? 'TikTok viewer'));
            $outcome = $this->record($session, $player, $question, $option, $at, $delayMs);
            $outcome['accepted'] ? $result['accepted']++ : $result['ignored']++;
        }

        return $result;
    }

    /* ------------------------------------------------------------------ */
    /* Views                                                               */
    /* ------------------------------------------------------------------ */

    /** What the stage screen and every phone see. Never shows the answer before the reveal. */
    public function publicState(LiveQuizSession $session): array
    {
        $session->loadMissing('quiz:id,title', 'league:id,name,icon');
        $status = $session->status;
        $questionId = $session->currentQuestionId();
        $question = $questionId ? $this->question($questionId) : null;
        $revealed = in_array($status, [LiveQuizSession::REVEAL, LiveQuizSession::LEADERBOARD, LiveQuizSession::ENDED], true);
        $answered = $questionId ? LiveQuizAnswer::where('session_id', $session->id)->where('question_id', $questionId)->count() : 0;

        $nextAt = null;
        if ($session->auto_advance && $status === LiveQuizSession::REVEAL) {
            $nextAt = $session->phase_started_at->copy()->addSeconds(self::REVEAL_SECONDS);
        } elseif ($session->auto_advance && $status === LiveQuizSession::LEADERBOARD) {
            $nextAt = $session->phase_started_at->copy()->addSeconds(self::LEADERBOARD_SECONDS);
        }

        return [
            'code' => $session->code,
            'status' => $status,
            'auto_advance' => $session->auto_advance,
            'allow_tiktok' => $session->allow_tiktok,
            'tiktok_delay_seconds' => $session->tiktok_delay_seconds,
            'quiz' => ['id' => $session->quiz?->id, 'title' => $session->quiz?->title],
            'league' => $session->league ? [
                'id' => $session->league->id, 'name' => $session->league->name, 'icon' => $session->league->icon,
            ] : null,
            'question_index' => $session->current_index,
            'question_count' => $session->questionCount(),
            'question' => $question && $status !== LiveQuizSession::LOBBY ? $this->questionView($session, $question) : null,
            'reveal' => $question && $revealed && $status !== LiveQuizSession::ENDED ? $this->revealView($session, $question) : null,
            'leaderboard' => $status === LiveQuizSession::LOBBY ? [] : $this->leaderboard($session, $status === LiveQuizSession::ENDED ? 10 : 5),
            'players' => LiveQuizPlayer::where('session_id', $session->id)->count(),
            'answered' => $answered,
            'next_at' => $nextAt?->toIso8601String(),
            'join_path' => '/play/'.$session->code,
            'server_time' => now()->format('Y-m-d\TH:i:s.vP'),
            'refresh_ms' => 1000,
        ];
    }

    /** The host's extra view: the answer key and the live answer split. */
    public function hostState(LiveQuizSession $session): array
    {
        $state = $this->publicState($session);
        $questionId = $session->currentQuestionId();
        $question = $questionId ? $this->question($questionId) : null;
        $nextId = $session->question_ids[$session->current_index + 1] ?? null;

        $state['id'] = $session->id;
        $state['host'] = [
            'current_answer' => $question ? $this->answerKey($question) : null,
            'live_counts' => $question ? $this->counts($session, $question) : [],
            'next_question' => $nextId ? [
                'text' => Str::limit(strip_tags($this->question((int) $nextId)->question_text), 140),
            ] : null,
            'ended_at' => $session->ended_at?->toIso8601String(),
            'xp_awarded' => $session->xp_awarded_at !== null,
        ];

        return $state;
    }

    /** A player's own score, rank and answer to the current question. */
    public function playerView(LiveQuizSession $session, ?LiveQuizPlayer $player): array
    {
        if (! $player) {
            return ['joined' => false];
        }

        $player->refresh();
        $questionId = $session->currentQuestionId();
        $answer = $questionId
            ? LiveQuizAnswer::where('player_id', $player->id)->where('question_id', $questionId)->first()
            : null;
        $revealed = in_array($session->status, [LiveQuizSession::REVEAL, LiveQuizSession::LEADERBOARD, LiveQuizSession::ENDED], true);

        return [
            'joined' => true,
            'name' => $player->display_name,
            'score' => $player->score,
            'correct_count' => $player->correct_count,
            'answer_streak' => $player->answer_streak,
            'rank' => $this->rankOf($player),
            'answer' => $answer ? [
                'question_id' => $answer->question_id,
                'option_id' => $answer->option_id,
                'is_correct' => $revealed ? $answer->is_correct : null,
                'points' => $revealed ? $answer->points : null,
            ] : null,
        ];
    }

    public function leaderboard(LiveQuizSession $session, int $limit = 10): array
    {
        return LiveQuizPlayer::where('session_id', $session->id)
            ->where(fn ($q) => $q->where('score', '>', 0)->orWhere('correct_count', '>', 0))
            ->orderByDesc('score')->orderByDesc('correct_count')->orderBy('id')
            ->limit($limit)
            ->get()
            ->values()
            ->map(fn (LiveQuizPlayer $p, int $i) => [
                'rank' => $i + 1,
                'player_id' => $p->id,
                'name' => $p->display_name,
                'source' => $p->source,
                'score' => $p->score,
                'correct' => $p->correct_count,
                'streak' => $p->answer_streak,
            ])->all();
    }

    public function rankOf(LiveQuizPlayer $player): int
    {
        return 1 + LiveQuizPlayer::where('session_id', $player->session_id)
            ->where(function ($q) use ($player) {
                $q->where('score', '>', $player->score)
                    ->orWhere(fn ($q) => $q->where('score', $player->score)->where('correct_count', '>', $player->correct_count))
                    ->orWhere(fn ($q) => $q->where('score', $player->score)->where('correct_count', $player->correct_count)->where('id', '<', $player->id));
            })->count();
    }

    /* ------------------------------------------------------------------ */
    /* Internals                                                           */
    /* ------------------------------------------------------------------ */

    private function isLiveReady(StandaloneQuizQuestion $q): bool
    {
        $count = $q->options->count();

        return in_array($q->question_type, self::LIVE_TYPES, true)
            && $count >= 2 && $count <= count(self::LETTERS)
            && $q->options->where('is_correct', true)->count() >= 1;
    }

    private function isDue(LiveQuizSession $s): bool
    {
        $now = now();

        return match ($s->status) {
            LiveQuizSession::QUESTION => $s->question_ends_at && (
                $now->gte($s->question_ends_at->copy()->addSeconds($s->allow_tiktok ? $s->tiktok_delay_seconds : 0))
                || $this->everyoneAnswered($s)
            ),
            LiveQuizSession::REVEAL => $s->auto_advance && $now->gte($s->phase_started_at->copy()->addSeconds(self::REVEAL_SECONDS)),
            LiveQuizSession::LEADERBOARD => $s->auto_advance && $now->gte($s->phase_started_at->copy()->addSeconds(self::LEADERBOARD_SECONDS)),
            default => false,
        };
    }

    /** Only for web-only shows: TikTok viewers can't be counted ahead of time. */
    private function everyoneAnswered(LiveQuizSession $s): bool
    {
        if ($s->allow_tiktok) {
            return false;
        }
        $players = LiveQuizPlayer::where('session_id', $s->id)->count();

        return $players > 0
            && LiveQuizAnswer::where('session_id', $s->id)->where('question_id', $s->currentQuestionId())->count() >= $players;
    }

    /** One move forward from the current phase. Caller holds the row lock. */
    private function step(LiveQuizSession $s): void
    {
        switch ($s->status) {
            case LiveQuizSession::LOBBY:
                $this->openQuestion($s, 0);
                break;
            case LiveQuizSession::QUESTION:
                $this->resetMissedStreaks($s);
                $s->update(['status' => LiveQuizSession::REVEAL, 'phase_started_at' => now()]);
                break;
            case LiveQuizSession::REVEAL:
                $s->isLastQuestion()
                    ? $this->finish($s)
                    : $s->update(['status' => LiveQuizSession::LEADERBOARD, 'phase_started_at' => now()]);
                break;
            case LiveQuizSession::LEADERBOARD:
                $s->isLastQuestion() ? $this->finish($s) : $this->openQuestion($s, $s->current_index + 1);
                break;
        }
    }

    private function openQuestion(LiveQuizSession $s, int $index): void
    {
        $question = $this->question((int) $s->question_ids[$index]);
        $seconds = (int) ($question->time_limit_seconds ?: $s->default_seconds);
        $now = now();

        $s->update([
            'status' => LiveQuizSession::QUESTION,
            'current_index' => $index,
            'phase_started_at' => $now,
            'question_ends_at' => $now->copy()->addSeconds(max(5, $seconds)),
            'started_at' => $s->started_at ?? $now,
        ]);
    }

    private function finish(LiveQuizSession $s): void
    {
        $s->update(['status' => LiveQuizSession::ENDED, 'phase_started_at' => now(), 'ended_at' => now()]);
    }

    /** An answer streak needs an answer to every question. */
    private function resetMissedStreaks(LiveQuizSession $s): void
    {
        $answered = LiveQuizAnswer::where('session_id', $s->id)
            ->where('question_id', $s->currentQuestionId())
            ->pluck('player_id');

        LiveQuizPlayer::where('session_id', $s->id)
            ->whereNotIn('id', $answered)
            ->where('answer_streak', '>', 0)
            ->update(['answer_streak' => 0]);
    }

    private function record(LiveQuizSession $s, LiveQuizPlayer $player, StandaloneQuizQuestion $question, $option, int $atMs, int $delayMs): array
    {
        $limitMs = max(1, $s->question_ends_at->valueOf() - $s->phase_started_at->valueOf());
        $responseMs = max(0, min($limitMs, $atMs - $s->phase_started_at->valueOf() - $delayMs));

        try {
            return DB::transaction(function () use ($player, $question, $option, $s, $responseMs, $limitMs) {
                $p = LiveQuizPlayer::lockForUpdate()->findOrFail($player->id);
                if (LiveQuizAnswer::where('player_id', $p->id)->where('question_id', $question->id)->exists()) {
                    return ['accepted' => false, 'reason' => 'already_answered'];
                }

                $correct = (bool) $option->is_correct;
                $streak = $correct ? $p->answer_streak + 1 : 0;
                $points = $correct ? static::points((float) $question->points, $responseMs, $limitMs, $streak) : 0;

                LiveQuizAnswer::create([
                    'session_id' => $s->id,
                    'player_id' => $p->id,
                    'question_id' => $question->id,
                    'option_id' => $option->id,
                    'is_correct' => $correct,
                    'points' => $points,
                    'response_ms' => $responseMs,
                ]);

                $p->update([
                    'score' => $p->score + $points,
                    'correct_count' => $p->correct_count + ($correct ? 1 : 0),
                    'answer_streak' => $streak,
                ]);

                return ['accepted' => true, 'reason' => null];
            });
        } catch (QueryException $e) {
            // The unique (player, question) index caught a double tap.
            return ['accepted' => false, 'reason' => 'already_answered'];
        }
    }

    private function tiktokPlayer(LiveQuizSession $s, string $tiktokId, string $nickname): LiveQuizPlayer
    {
        $name = Str::limit(trim(strip_tags($nickname)) ?: 'TikTok viewer', 40, '');
        $existing = LiveQuizPlayer::where('session_id', $s->id)->where('tiktok_user_id', $tiktokId)->first();
        if ($existing) {
            return $existing;
        }

        try {
            return LiveQuizPlayer::create([
                'session_id' => $s->id,
                'tiktok_user_id' => Str::limit($tiktokId, 64, ''),
                'source' => LiveQuizPlayer::SOURCE_TIKTOK,
                'display_name' => $name,
            ]);
        } catch (QueryException $e) {
            return LiveQuizPlayer::where('session_id', $s->id)->where('tiktok_user_id', $tiktokId)->firstOrFail();
        }
    }

    private function question(int $id): StandaloneQuizQuestion
    {
        return $this->questionCache[$id] ??= StandaloneQuizQuestion::with('options')->findOrFail($id);
    }

    /** Options in their saved order, so letters match what the stage shows. */
    private function orderedOptions(StandaloneQuizQuestion $question): array
    {
        return $question->options->sortBy([['sort_order', 'asc'], ['id', 'asc']])->values()->all();
    }

    private function questionView(LiveQuizSession $s, StandaloneQuizQuestion $q): array
    {
        $rich = StandaloneQuizContent::supported();
        $options = [];
        foreach ($this->orderedOptions($q) as $i => $o) {
            $options[] = [
                'id' => $o->id,
                'letter' => self::LETTERS[$i] ?? (string) ($i + 1),
                'text' => $o->option_text,
                'image' => $rich ? StandaloneQuizContent::imageUrl($o->option_image) : null,
            ];
        }

        return [
            'id' => $q->id,
            'text' => $q->question_text,
            'type' => $q->question_type,
            'image' => $rich ? StandaloneQuizContent::imageUrl($q->question_image) : null,
            'media' => $rich ? ($q->media ?: null) : null,
            'points' => (float) $q->points,
            'options' => $options,
            'seconds' => (int) round(($s->question_ends_at->valueOf() - $s->phase_started_at->valueOf()) / 1000),
            'started_at' => $s->status === LiveQuizSession::QUESTION ? $s->phase_started_at->format('Y-m-d\TH:i:s.vP') : null,
            'ends_at' => $s->question_ends_at?->format('Y-m-d\TH:i:s.vP'),
        ];
    }

    private function revealView(LiveQuizSession $s, StandaloneQuizQuestion $q): array
    {
        $key = $this->answerKey($q);

        return [
            'correct_option_ids' => $key['option_ids'],
            'correct_letters' => $key['letters'],
            'counts' => $this->counts($s, $q),
            'correct_count' => LiveQuizAnswer::where('session_id', $s->id)->where('question_id', $q->id)->where('is_correct', true)->count(),
            'explanation' => $q->explanation,
        ];
    }

    private function answerKey(StandaloneQuizQuestion $q): array
    {
        $ids = [];
        $letters = [];
        foreach ($this->orderedOptions($q) as $i => $o) {
            if ($o->is_correct) {
                $ids[] = $o->id;
                $letters[] = self::LETTERS[$i] ?? (string) ($i + 1);
            }
        }

        return ['option_ids' => $ids, 'letters' => $letters];
    }

    /** Answers per option id, every option listed (0 when none). */
    private function counts(LiveQuizSession $s, StandaloneQuizQuestion $q): array
    {
        $rows = LiveQuizAnswer::where('session_id', $s->id)->where('question_id', $q->id)
            ->selectRaw('option_id, COUNT(*) as n')->groupBy('option_id')->pluck('n', 'option_id');

        $counts = [];
        foreach ($this->orderedOptions($q) as $o) {
            $counts[(string) $o->id] = (int) ($rows[$o->id] ?? 0);
        }

        return $counts;
    }

    private function uniqueCode(): string
    {
        for ($i = 0; $i < 20; $i++) {
            $code = '';
            for ($j = 0; $j < 6; $j++) {
                $code .= self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)];
            }
            if (! LiveQuizSession::where('code', $code)->exists()) {
                return $code;
            }
        }

        return strtoupper(Str::random(10));
    }

    private function awardIfEnded(LiveQuizSession $session): void
    {
        $session->refresh();
        if ($session->status === LiveQuizSession::ENDED && ! $session->xp_awarded_at) {
            $this->awardXp($session);
        }
    }

    /**
     * Usual quiz XP for each correct answer of every signed-in player, and
     * league points for members of the show's league. Idempotent per
     * session, question and student.
     */
    public function awardXp(LiveQuizSession $session): void
    {
        $claimed = LiveQuizSession::where('id', $session->id)->whereNull('xp_awarded_at')->update(['xp_awarded_at' => now()]);
        if (! $claimed) {
            return;
        }

        $session->loadMissing('quiz:id,title');
        $xpPerPoint = QuizRules::int('quiz_xp_per_correct_point');
        $points = StandaloneQuizQuestion::whereIn('id', $session->question_ids ?? [])->pluck('points', 'id');
        $title = $session->quiz?->title ?? 'live quiz';

        $players = LiveQuizPlayer::where('session_id', $session->id)->whereNotNull('user_id')->get();
        foreach ($players as $player) {
            try {
                DB::transaction(function () use ($player, $session, $xpPerPoint, $points, $title) {
                    $uid = (int) $player->user_id;
                    $correct = LiveQuizAnswer::where('player_id', $player->id)->where('is_correct', true)->pluck('question_id');
                    $answeredAny = LiveQuizAnswer::where('player_id', $player->id)->exists();
                    if (! $answeredAny) {
                        return;
                    }

                    $league = $this->quiz->activeLeagueFor($uid, $session->league_id);
                    $total = 0;
                    foreach ($correct as $questionId) {
                        $xp = max(1, (int) round((float) ($points[$questionId] ?? 1))) * $xpPerPoint;
                        $awarded = $this->quiz->awardXp([
                            'user_id' => $uid,
                            'source_type' => XpAward::SOURCE_QUESTION_CORRECT,
                            'source_id' => $questionId,
                            'xp_amount' => $xp,
                            'description' => 'Correct answer in the live quiz "'.$title.'"',
                            'league_id' => $league?->id,
                            'idempotency_key' => "live:{$session->id}:q:{$questionId}:u:{$uid}",
                        ]);
                        if ($awarded) {
                            $total += $xp;
                        }
                    }

                    // Playing counts for the daily streak, with its milestones.
                    $this->quiz->awardMilestone($uid, $this->quiz->recordParticipation($uid));
                    if ($league && $total > 0) {
                        $this->quiz->contributeToLeague($league, $uid, $total);
                    }
                });
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }
}
