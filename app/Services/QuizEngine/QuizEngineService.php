<?php

namespace App\Services\QuizEngine;

use App\Models\QuizEngine\Answer;
use App\Models\QuizEngine\Attempt;
use App\Models\QuizEngine\AttemptQuestion;
use App\Models\QuizEngine\League;
use App\Models\QuizEngine\QuestionStats;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\Streak;
use App\Models\QuizEngine\XpAward;
use App\Models\QuestionOption;
use App\Models\UserDailyAnalytics;
use App\Services\PointService;
use App\Services\QuizEngine\Exceptions\QuizEngineException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Central authority for the Ofijan Quiz engine.
 *
 * The server owns every official timestamp. The client is never trusted for
 * time, correctness, or authorization.
 */
class QuizEngineService
{
    /**
     * Default availability window when a quiz has no explicit
     * availability_hours configured (mirrored by points_settings default).
     */
    public const PUBLISH_WINDOW_HOURS = 24;

    // ------------------------------------------------------------------
    // Quiz publication
    // ------------------------------------------------------------------

    /**
     * Publishes a quiz. The backend computes the availability window
     * server-side: expires_at = max(published_at, starts_at) + availability_hours
     * (availability_hours defaults to PUBLISH_WINDOW_HOURS when unset).
     * Client-supplied timestamps are ignored.
     */
    public function publish(Quiz $quiz, int $adminId): Quiz
    {
        if ($quiz->status !== Quiz::STATUS_DRAFT) {
            throw new QuizEngineException('QUIZ_NOT_PUBLISHABLE', 422);
        }

        if ($quiz->quizQuestions()->count() === 0) {
            throw new QuizEngineException('QUIZ_HAS_NO_QUESTIONS', 422);
        }

        return DB::transaction(function () use ($quiz, $adminId) {
            $locked = Quiz::query()->lockForUpdate()->findOrFail($quiz->id);
            if ($locked->status !== Quiz::STATUS_DRAFT) {
                throw new QuizEngineException('QUIZ_NOT_PUBLISHABLE', 422);
            }

            $publishedAt = now();
            $availabilityHours = $locked->availability_hours ?? self::PUBLISH_WINDOW_HOURS;

            // Effective start of the availability window: a future starts_at
            // postpones availability; otherwise the window opens immediately.
            $effectiveStart = $locked->starts_at !== null && $locked->starts_at->isFuture()
                ? $locked->starts_at->copy()
                : $publishedAt->copy();

            $updates = [
                'status' => Quiz::STATUS_PUBLISHED,
                'published_at' => $publishedAt,
                // Persist the resolved window so the field is authoritative
                // (legacy quizzes with NULL get the 24h default materialized).
                'availability_hours' => $availabilityHours,
                'expires_at' => $effectiveStart->addHours($availabilityHours),
            ];

            // Design v2: automatic league assignment. An explicit league_id
            // wins; otherwise derive from the quiz's XP-weighted difficulty,
            // falling back to the creator's league, and snapshot it here so
            // every XP award and leaderboard row shares one league.
            if ($locked->league_id === null) {
                $league = $this->resolveQuizLeague($locked);
                if ($league) {
                    $updates['league_id'] = $league->id;
                }
            }

            $locked->update($updates);

            // league was eager-loaded (Quiz $with = ['league']) before the
            // auto-assignment above; drop it so any caller re-reads the fresh
            // relation instead of a stale null.
            $locked->unsetRelation('league');

            Log::channel('daily')->info('quiz_published', [
                'quiz_id' => $locked->id,
                'admin_id' => $adminId,
                'published_at' => $publishedAt->toDateTimeString(),
                'starts_at' => $locked->starts_at?->toDateTimeString(),
                'availability_hours' => $availabilityHours,
                'expires_at' => $locked->expires_at->toDateTimeString(),
            ]);

            return $locked;
        });
    }

    /**
     * Reactivates an EXPIRED quiz with a fresh availability window.
     * Only an expired quiz may be reactivated (archived and draft are not
     * eligible). A quiz whose window has lapsed but the scheduler has not yet
     * flipped to EXPIRED is treated as expired (lazy expiry) so an admin can
     * reactivate immediately. History is preserved: existing attempts, XP
     * awards and leaderboard rows are never touched.
     */
    public function reactivate(Quiz $quiz, int $adminId): Quiz
    {
        if (! $this->isEffectivelyExpired($quiz)) {
            throw new QuizEngineException('QUIZ_NOT_REACTIVATABLE', 422);
        }

        return DB::transaction(function () use ($quiz, $adminId) {
            $locked = Quiz::query()->lockForUpdate()->findOrFail($quiz->id);
            if (! $this->isEffectivelyExpired($locked)) {
                throw new QuizEngineException('QUIZ_NOT_REACTIVATABLE', 422);
            }

            $publishedAt = now();
            $availabilityHours = $locked->availability_hours ?? self::PUBLISH_WINDOW_HOURS;

            $locked->update([
                'status' => Quiz::STATUS_PUBLISHED,
                'published_at' => $publishedAt,
                // A reactivated quiz opens a fresh window; a past starts_at
                // no longer gates it (only a future starts_at does).
                'availability_hours' => $availabilityHours,
                'expires_at' => $publishedAt->copy()->addHours($availabilityHours),
            ]);

            $locked->unsetRelation('league');

            Log::channel('daily')->info('quiz_reactivated', [
                'quiz_id' => $locked->id,
                'admin_id' => $adminId,
                'published_at' => $publishedAt->toDateTimeString(),
                'availability_hours' => $availabilityHours,
                'expires_at' => $locked->expires_at->toDateTimeString(),
            ]);

            return $locked;
        });
    }

    /**
     * A quiz is reactivatable when it is already marked EXPIRED, or when it
     * is still PUBLISHED but its availability window has passed (the 5-minute
     * ExpireQuizEngine pass has not run yet). Draft and archived are never
     * eligible.
     */
    private function isEffectivelyExpired(Quiz $quiz): bool
    {
        if ($quiz->status === Quiz::STATUS_EXPIRED) {
            return true;
        }

        return $quiz->status === Quiz::STATUS_PUBLISHED && $quiz->isExpired();
    }

    // ------------------------------------------------------------------
    // Quiz availability (single source of truth)
    // ------------------------------------------------------------------

    /**
     * A quiz is available when it is published, now() >= starts_at (if set),
     * and now() < expires_at.
     */
    public function assertQuizAvailable(Quiz $quiz): void
    {
        if ($quiz->status !== Quiz::STATUS_PUBLISHED) {
            if ($quiz->status === Quiz::STATUS_EXPIRED) {
                throw new QuizEngineException('QUIZ_EXPIRED', 403);
            }
            throw new QuizEngineException('QUIZ_NOT_PUBLISHED', 403);
        }

        if ($quiz->starts_at !== null && now()->lessThan($quiz->starts_at)) {
            throw new QuizEngineException('QUIZ_NOT_YET_AVAILABLE', 403);
        }

        if ($quiz->expires_at === null || now()->greaterThanOrEqualTo($quiz->expires_at)) {
            throw new QuizEngineException('QUIZ_EXPIRED', 403);
        }
    }

    // ------------------------------------------------------------------
    // Attempt lifecycle
    // ------------------------------------------------------------------

    /**
     * Creates (or resumes) an attempt. Attempt expiration is:
     *  expires_at = MIN(started_at + duration_minutes, quiz.expires_at)
     */
    public function startAttempt(Quiz $quiz, int $studentId): Attempt
    {
        $this->assertQuizAvailable($quiz);

        return DB::transaction(function () use ($quiz, $studentId) {
            // Serialize concurrent starts for this student+quiz.
            $quizLock = Quiz::whereKey($quiz->id)->lockForUpdate()->first();

            $existing = Attempt::where('quiz_id', $quiz->id)
                ->where('student_id', $studentId)
                ->orderByDesc('started_at')
                ->first();

            if ($existing) {
                if ($existing->status === Attempt::STATUS_IN_PROGRESS && !$existing->hasExpired()) {
                    // Idempotent resume: return the live attempt.
                    return $existing;
                }
                if ($existing->status === Attempt::STATUS_SUBMITTED) {
                    throw new QuizEngineException('ATTEMPT_ALREADY_EXISTS', 409);
                }
                // Expired attempts are stale; create a fresh one below.
            }

            $startedAt = now();

            $expiresAt = $startedAt->copy()->addMinutes($quiz->duration_minutes);
            if ($expiresAt->greaterThan($quiz->expires_at)) {
                $expiresAt = $quiz->expires_at->copy();
            }

            $attempt = Attempt::create([
                'quiz_id' => $quiz->id,
                'student_id' => $studentId,
                'started_at' => $startedAt,
                'expires_at' => $expiresAt,
                'status' => Attempt::STATUS_IN_PROGRESS,
            ]);

            // Persist the question set snapshot for this attempt.
            $quiz->quizQuestions()->orderBy('position')->get()
                ->each(function ($pq, $index) use ($attempt) {
                    AttemptQuestion::create([
                        'attempt_id' => $attempt->id,
                        'question_id' => $pq->question_id,
                        'position' => $index,
                    ]);
                });

            $attempt->update(['total_questions' => $attempt->attemptQuestions()->count()]);

            Log::channel('daily')->info('quiz_started', [
                'attempt_id' => $attempt->id,
                'quiz_id' => $quiz->id,
                'student_id' => $studentId,
                'started_at' => $startedAt->toDateTimeString(),
                'expires_at' => $expiresAt->toDateTimeString(),
            ]);

            return $attempt;
        });
    }

    /**
     * Guarantees the authenticated user owns the attempt.
     */
    public function assertOwnership(Attempt $attempt, ?int $userId): void
    {
        if ($userId === null || (int) $attempt->student_id !== (int) $userId) {
            throw new QuizEngineException('ATTEMPT_ACCESS_DENIED', 403);
        }
    }

    /**
     * Attempt view used by GET /attempts/{attempt}. Never trusts client time.
     */
    public function attemptView(Attempt $attempt): array
    {
        $attempt->load(['attemptQuestions.question.options', 'quiz']);

        return [
            'id' => $attempt->id,
            'quiz_id' => $attempt->quiz_id,
            'quiz_title' => $attempt->quiz?->title,
            'status' => $attempt->status,
            'started_at' => $attempt->started_at?->toIso8601String(),
            'expires_at' => $attempt->expires_at?->toIso8601String(),
            'server_time' => now()->toIso8601String(),
            'remaining_seconds' => $attempt->remainingSeconds(),
            'total_questions' => $attempt->total_questions,
            'questions' => $attempt->attemptQuestions->map(function ($aq) {
                return $this->serializeQuestion($aq);
            }),
        ];
    }

    /**
     * Stores a single answer. Verifies attempt state, expiration, question
     * membership and option ownership. Correctness is computed server-side.
     */
    public function saveAnswer(Attempt $attempt, int $questionId, int $selectedOptionId, int $studentId): Answer
    {
        $this->assertOwnership($attempt, $studentId);

        if ($attempt->status !== Attempt::STATUS_IN_PROGRESS) {
            if ($attempt->status === Attempt::STATUS_SUBMITTED) {
                throw new QuizEngineException('ATTEMPT_ALREADY_SUBMITTED', 403);
            }
            throw new QuizEngineException('ATTEMPT_EXPIRED', 403);
        }
        if ($attempt->hasExpired()) {
            $this->expireIfNecessary($attempt);
            throw new QuizEngineException('ATTEMPT_EXPIRED', 403);
        }

        $inAttempt = AttemptQuestion::where('attempt_id', $attempt->id)
            ->where('question_id', $questionId)
            ->exists();

        if (!$inAttempt) {
            throw new QuizEngineException('QUESTION_NOT_IN_ATTEMPT', 422);
        }

        $option = QuestionOption::where('id', $selectedOptionId)
            ->where('question_id', $questionId)
            ->first();

        if (!$option) {
            throw new QuizEngineException('INVALID_OPTION', 422);
        }

        return DB::transaction(function () use ($attempt, $questionId, $selectedOptionId, $option) {
            $answer = Answer::updateOrCreate(
                ['attempt_id' => $attempt->id, 'question_id' => $questionId],
                [
                    'selected_option_id' => $selectedOptionId,
                    'is_correct' => (bool) $option->is_correct,
                    'answered_at' => now(),
                ]
            );

            Log::channel('daily')->info('answer_submitted', [
                'attempt_id' => $attempt->id,
                'question_id' => $questionId,
                'student_id' => $attempt->student_id,
            ]);

            return $answer;
        });
    }

    /**
     * Finalizes an attempt. Idempotent: only the first call wins; statistics
     * are updated exactly once.
     */
    public function submitAttempt(Attempt $attempt, int $studentId): Attempt
    {
        $this->assertOwnership($attempt, $studentId);

        return DB::transaction(function () use ($attempt) {
            $locked = Attempt::whereKey($attempt->id)->lockForUpdate()->first();

            if ($locked->status === Attempt::STATUS_SUBMITTED) {
                Log::channel('daily')->info('duplicate_submission', [
                    'attempt_id' => $locked->id,
                    'student_id' => $locked->student_id,
                ]);
                return $locked;
            }
            if ($locked->status === Attempt::STATUS_EXPIRED) {
                throw new QuizEngineException('ATTEMPT_EXPIRED', 403);
            }
            if ($locked->status !== Attempt::STATUS_IN_PROGRESS) {
                throw new QuizEngineException('ATTEMPT_ALREADY_SUBMITTED', 403);
            }

            $expired = $locked->hasExpired();

            $locked->submitted_at = $expired ? now() : now();
            $locked->status = $expired ? Attempt::STATUS_EXPIRED : Attempt::STATUS_SUBMITTED;

            $this->finalizeAndUpdate($locked);
            $this->awardXp($locked);

            $locked->save();

            Log::channel('daily')->info('attempt_submitted', [
                'attempt_id' => $locked->id,
                'student_id' => $locked->student_id,
                'status' => $locked->status,
            ]);

            return $locked;
        });
    }

    /**
     * Marks an attempt expired if its time is up (real-time enforcement and
     * background cleanup path). Idempotent.
     */
    public function expireIfNecessary(Attempt $attempt): void
    {
        if ($attempt->status !== Attempt::STATUS_IN_PROGRESS || !$attempt->hasExpired()) {
            return;
        }

        DB::transaction(function () use ($attempt) {
            $locked = Attempt::whereKey($attempt->id)->lockForUpdate()->first();
            if ($locked->status !== Attempt::STATUS_IN_PROGRESS || !$locked->hasExpired()) {
                return;
            }

            $locked->submitted_at = now();
            $locked->status = Attempt::STATUS_EXPIRED;
            $this->finalizeAndUpdate($locked);
            $this->awardXp($locked);
            $locked->save();

            Log::channel('daily')->info('attempt_expired', [
                'attempt_id' => $locked->id,
                'student_id' => $locked->student_id,
                'expires_at' => $locked->expires_at->toDateTimeString(),
            ]);
        });
    }

    // ------------------------------------------------------------------
    // Scoring / finalization
    // ------------------------------------------------------------------

    /**
     * Recomputes performance from the persisted answers and refreshes
     * per-question statistics exactly once per finalization.
     */
    private function finalizeAndUpdate(Attempt $attempt): void
    {
        $answers = $attempt->answers()->get();

        $total = max(1, $attempt->total_questions ?? $attempt->attemptQuestions()->count());
        $correct = $answers->filter(fn ($a) => (bool) $a->is_correct)->count();
        $wrong = $answers->count() - $correct;

        $attempt->score = (float) $correct;
        $attempt->percentage = round((($correct / $total) * 100), 2);
        if ($attempt->total_questions === null) {
            $attempt->total_questions = $total;
        }

        foreach ($answers as $answer) {
            $stats = QuestionStats::firstOrCreate(
                ['quiz_id' => $attempt->quiz_id, 'question_id' => $answer->question_id],
                ['total_attempts' => 0, 'correct_answers' => 0, 'wrong_answers' => 0]
            );
            QuestionStats::whereKey($stats->id)->increment('total_attempts');
            QuestionStats::whereKey($stats->id)->increment(
                (bool) $answer->is_correct ? 'correct_answers' : 'wrong_answers'
            );
        }
    }

    // ------------------------------------------------------------------
    // Result
    // ------------------------------------------------------------------

    /**
     * Builds the public result payload (obviously-safe subset).
     */
    public function result(Attempt $attempt, int $studentId): array
    {
        $this->assertOwnership($attempt, $studentId);

        if ($attempt->status === Attempt::STATUS_IN_PROGRESS) {
            $this->expireIfNecessary($attempt);
        }

        if ($attempt->status === Attempt::STATUS_IN_PROGRESS) {
            throw new QuizEngineException('ATTEMPT_NOT_SUBMITTED', 409);
        }

        $answers = $attempt->answers()->get();
        $correct = $answers->filter(fn ($a) => (bool) $a->is_correct)->count();

        $total = $attempt->total_questions ?? $answers->count();
        $answered = $answers->count();
        $wrong = $answered - $correct;
        $unanswered = max(0, $total - $answered);

        $submittedAt = $attempt->submitted_at ?? now();

        $answersByQuestion = $answers->keyBy('question_id');
        $reviewQuestions = $attempt->attemptQuestions()->with(['question.options'])->get()->map(
            function ($aq) use ($answersByQuestion) {
                $question = $aq->question;
                $answer = $answersByQuestion->get($question->id);
                $selectedOptionId = $answer?->selected_option_id;

                return [
                    'question_id' => (int) $question->id,
                    'position' => (int) $aq->position,
                    'question_text' => $question->question_text,
                    'question_type' => $question->question_type,
                    'answered' => $answer !== null,
                    'is_correct' => $answer !== null && (bool) $answer->is_correct,
                    'selected_option_id' => $selectedOptionId !== null ? (int) $selectedOptionId : null,
                    'explanation' => $question->explanation,
                    'options' => $question->options->map(function ($o) use ($selectedOptionId) {
                        return [
                            'option_id' => (int) $o->id,
                            'option_text' => $o->option_text,
                            'is_correct' => (bool) $o->is_correct,
                            'selected' => $selectedOptionId !== null && (int) $o->id === (int) $selectedOptionId,
                        ];
                    })->values(),
                ];
            },
        )->values();

        // XP breakdown from the immutable award (present only after finalization).
        $award = XpAward::where('attempt_id', $attempt->id)->first();

        return [
            'attempt_id' => $attempt->id,
            'status' => $attempt->status,
            'total_questions' => $total,
            'answered_questions' => $answered,
            'correct_answers' => $correct,
            'wrong_answers' => $wrong,
            'unanswered_questions' => $unanswered,
            'score' => (float) $attempt->score,
            'percentage' => (float) $attempt->percentage,
            'started_at' => $attempt->started_at?->toIso8601String(),
            'submitted_at' => $submittedAt?->toIso8601String(),
            'time_used_seconds' => max(0, (int) $attempt->started_at->diffInSeconds($submittedAt)),
            'xp' => $award ? [
                'base_xp' => (int) $award->base_xp,
                'difficulty_bonus_xp' => (int) $award->difficulty_bonus_xp,
                'completion_bonus_xp' => (int) $award->completion_bonus_xp,
                'speed_bonus_xp' => (int) $award->speed_bonus_xp,
                'streak_bonus_xp' => (int) $award->streak_bonus_xp,
                'total_xp' => (int) $award->total_xp,
            ] : null,
            'league' => $attempt->quiz?->league ? [
                'id' => $attempt->quiz->league->id,
                'name' => $attempt->quiz->league->name,
                'slug' => $attempt->quiz->league->slug,
                'icon' => $attempt->quiz->league->icon,
            ] : null,
            'questions' => $reviewQuestions,
        ];
    }

    // ------------------------------------------------------------------
    // XP / gamification
    // ------------------------------------------------------------------

    /**
     * Difficulty multipliers per computed question difficulty level. Shared
     * by awardXp() and quizXpWeight() so XP earnings and league derivation
     * always agree on what a question is worth.
     */
    private function difficultyMultipliers(PointService $points): array
    {
        return [
            'easy' => (float) $points->getSetting('xp_difficulty_easy', 1.0),
            'medium' => (float) $points->getSetting('xp_difficulty_medium', 1.25),
            'hard' => (float) $points->getSetting('xp_difficulty_hard', 1.5),
            'unknown' => 1.0,
        ];
    }

    /**
     * The quiz's XP-weighted difficulty: Σ(points × difficulty multiplier)
     * across every question. Used to auto-assign a league at publish time
     * (points fall back to xp_base_per_question for legacy quizzes).
     */
    private function quizXpWeight(Quiz $quiz): int
    {
        $points = app(PointService::class);
        $basePerQuestion = (int) $points->getSetting('xp_base_per_question', 10);
        $multipliers = $this->difficultyMultipliers($points);

        $weight = 0;
        foreach ($quiz->quizQuestions()->with('question')->get() as $pq) {
            $level = $pq->question?->difficulty_level ?? 'unknown';
            $multiplier = $multipliers[$level] ?? 1.0;
            $questionPoints = $pq->points ?? $basePerQuestion;
            $weight += (int) round($questionPoints * $multiplier);
        }

        return $weight;
    }

    /**
     * The league a quiz belongs to when none was assigned explicitly: the
     * highest active league whose min_xp the quiz's XP-weighted difficulty
     * satisfies, falling back to the creator's league (derived from the
     * creator's lifetime XP). Null when neither resolves.
     */
    private function resolveQuizLeague(Quiz $quiz): ?League
    {
        $weight = $this->quizXpWeight($quiz);

        $league = League::where('is_active', true)
            ->where('min_xp', '<=', $weight)
            ->orderByDesc('tier_order')
            ->first();

        if ($league) {
            return $league;
        }

        $creator = $quiz->creator;
        return $creator ? League::forStudent($creator) : null;
    }

    /**
     * Awards XP for a finalized attempt. Idempotent: the UNIQUE constraint on
     * quiz_engine_xp_awards.attempt_id is the hard backstop; the exists()
     * check makes retries cheap instead of throwing a duplicate-key error.
     *
     * XP = Σ(correct answer × question points × difficulty multiplier)
     *      + completion bonus + accuracy bonus (>=90%) + streak milestone bonus.
     *
     * Question points come from quiz_engine_quiz_questions (design v2 — copied
     * from the source exam's exam_questions pivot at creation time). A NULL
     * points value falls back to xp_base_per_question so legacy quizzes keep
     * their behavior.
     *
     * Also updates the student's daily participation (user_daily_analytics)
     * and streak, all inside the caller's transaction.
     */
    public function awardXp(Attempt $attempt): ?XpAward
    {
        if (!in_array($attempt->status, [Attempt::STATUS_SUBMITTED, Attempt::STATUS_EXPIRED])) {
            return null;
        }

        // Idempotency guard (DB unique constraint is the hard guarantee).
        $existing = XpAward::where('attempt_id', $attempt->id)->first();
        if ($existing) {
            return $existing;
        }

        $points = app(PointService::class);

        // 1) Base XP: Σ correct answer × question points × difficulty multiplier.
        $basePerQuestion = (int) $points->getSetting('xp_base_per_question', 10);
        $difficultyMultipliers = $this->difficultyMultipliers($points);

        $answers = $attempt->answers()->with('question')->get();
        $correct = $answers->filter(fn ($a) => (bool) $a->is_correct);

        // Per-question point values (design v2), keyed by question_id.
        $pointsByQuestion = $attempt->quiz?->quizQuestions()
            ?->pluck('points', 'question_id') ?? collect();

        // Per-question speed eligibility (quiz-specific competitive config).
        $speedEnabledByQuestion = $attempt->quiz?->quizQuestions()
            ?->pluck('speed_xp_enabled', 'question_id') ?? collect();

        $baseXp = 0;
        $difficultyBonus = 0;
        foreach ($correct as $answer) {
            // Computed accessor — reads question_stats, never the raw column.
            $level = $answer->question?->difficulty_level ?? 'unknown';
            $multiplier = $difficultyMultipliers[$level] ?? 1.0;
            // Explicit 0 points pays 0 base XP (admin's design choice); only
            // NULL falls back to the configured base so legacy quizzes keep
            // their behavior.
            $questionPoints = (int) ($pointsByQuestion[$answer->question_id] ?? $basePerQuestion);
            $questionXp = (int) round($questionPoints * $multiplier);
            $baseXp += $questionPoints;
            $difficultyBonus += max(0, $questionXp - $questionPoints);
        }

        // 2) Speed XP: server-timestamped response time per CORRECT answer,
        //    respecting per-question speed_xp_enabled and system bands.
        $speedBonus = $this->calculateSpeedBonus($attempt, $points, $speedEnabledByQuestion);

        // 3) Completion + accuracy bonus.
        $completionBonus = (int) $points->getSetting('xp_completion_bonus', 25);
        $accuracyBonus = ((float) $attempt->percentage >= 90)
            ? (int) $points->getSetting('xp_accuracy_90_bonus', 15)
            : 0;

        // 4) Streak: advance only on the first completed attempt of the day,
        //    then apply the configured milestone bonus (any xp_streak_day_N).
        $streak = $this->updateStreak($attempt->student_id);
        $streakBonus = $this->streakMilestoneBonus($streak, $points);

        $totalXp = $baseXp + $difficultyBonus + $completionBonus + $accuracyBonus + $speedBonus + $streakBonus;

        // 5) Daily participation — reuses the existing table (streak driver).
        UserDailyAnalytics::recordQuizAttempt(
            $attempt->student_id,
            0, // points_earned is the legacy points currency; XP is separate
            $correct->count(),
            max(0, $answers->count() - $correct->count()),
            true
        );

        try {
            $award = XpAward::create([
                'user_id' => $attempt->student_id,
                'attempt_id' => $attempt->id,
                'quiz_id' => $attempt->quiz_id,
                'league_id' => $attempt->quiz?->league_id,
                'base_xp' => $baseXp,
                'difficulty_bonus_xp' => $difficultyBonus,
                'completion_bonus_xp' => $completionBonus + $accuracyBonus,
                'speed_bonus_xp' => $speedBonus,
                'streak_bonus_xp' => $streakBonus,
                'total_xp' => $totalXp,
                'awarded_at' => now(),
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Concurrent finalize raced us to the UNIQUE attempt_id — the
            // first award wins; this run is a no-op, not an error. Only the
            // duplicate-key case is recoverable; real DB errors propagate.
            $isDuplicate = ($e->errorInfo[0] ?? null) === '23000' || ($e->errorInfo[1] ?? null) === 1062;
            if (!$isDuplicate) {
                throw $e;
            }
            $award = XpAward::where('attempt_id', $attempt->id)->firstOrFail();
        }

        Log::channel('daily')->info('xp_awarded', [
            'attempt_id' => $attempt->id,
            'user_id' => $attempt->student_id,
            'total_xp' => $totalXp,
        ]);

        return $award;
    }

    /**
     * Lazily advances the consecutive-day streak. Only the first completed
     * attempt of a calendar day counts; a gap resets to 1.
     */
    private function updateStreak(int $studentId): Streak
    {
        $today = today()->toDateString();

        $streak = Streak::firstOrCreate(
            ['user_id' => $studentId],
            ['current_streak' => 0, 'longest_streak' => 0, 'last_active_date' => null]
        );

        $alreadyActiveToday = UserDailyAnalytics::where('user_id', $studentId)
            ->whereDate('date', $today)
            ->where('quizzes_completed', '>', 0)
            ->exists();

        if (!$alreadyActiveToday) {
            $yesterday = today()->subDay()->toDateString();
            $streak->current_streak = ($streak->last_active_date && $streak->last_active_date->toDateString() === $yesterday)
                ? $streak->current_streak + 1
                : 1;
            $streak->longest_streak = max($streak->longest_streak, $streak->current_streak);
            $streak->last_active_date = $today;
            $streak->save();
        }

        return $streak;
    }

    /**
     * XP bonus when the streak reaches a configured milestone day. Reads the
     * shared dynamic map — any points_settings key xp_streak_day_N works
     * (defaults 3/7/30 → 50/150/500), so a new milestone needs no code.
     */
    private function streakMilestoneBonus(Streak $streak, PointService $points): int
    {
        return (int) ($points->getStreakMilestones()[$streak->current_streak] ?? 0);
    }

    /**
     * Speed XP for a finalized attempt, computed entirely from SERVER
     * timestamps (started_at + each answer's answered_at). The client never
     * supplies time. Only CORRECT answers earn speed bonus, gated by the
     * per-question speed_xp_enabled flag and the system speed bands.
     *
     * Bands are configured in points_settings (xp_speed_band_N_seconds /
     * xp_speed_band_N_bonus), so the thresholds are never hardcoded.
     */
    private function calculateSpeedBonus(Attempt $attempt, PointService $points, $speedEnabledByQuestion): int
    {
        if (! (bool) $points->getSetting('xp_speed_enabled', true)) {
            return 0;
        }

        $bands = $this->speedBands($points);
        if (empty($bands)) {
            return 0;
        }

        // Answers ordered by answered_at; the first answer's response time is
        // measured from the attempt start, subsequent ones from the previous
        // answer — exactly the chain used by the speed leaderboard.
        $answers = $attempt->answers()
            ->orderBy('answered_at')
            ->get()
            ->values();

        $bonus = 0;
        $previousAt = $attempt->started_at;

        foreach ($answers as $answer) {
            $answeredAt = $answer->answered_at ?? $previousAt;
            $seconds = $previousAt ? $answeredAt->diffInSeconds($previousAt) : null;
            $previousAt = $answeredAt;

            if (! $answer->is_correct) {
                continue;
            }
            if (isset($speedEnabledByQuestion[$answer->question_id]) && ! (bool) $speedEnabledByQuestion[$answer->question_id]) {
                continue;
            }
            if ($seconds === null || $seconds < 0) {
                continue;
            }

            foreach ($bands as $band) {
                if ($seconds <= $band['max_seconds']) {
                    $bonus += $band['bonus'];
                    break;
                }
            }
        }

        return $bonus;
    }

    /**
     * Speed bonus bands from points_settings: each xp_speed_band_N_seconds
     * key maps to xp_speed_band_N_bonus. Bands are ordered by the fastest
     * threshold first, so a fast answer earns the best applicable bonus.
     *
     * @return array<int, array{max_seconds: int, bonus: int}>
     */
    private function speedBands(PointService $points): array
    {
        // Defaults mirror the documented 0–5s / 6–10s / 11–20s tiers.
        $defaults = [
            ['max_seconds' => 5, 'bonus' => 5],
            ['max_seconds' => 10, 'bonus' => 3],
            ['max_seconds' => 20, 'bonus' => 1],
        ];

        $bands = [];
        for ($i = 1; $i <= 10; $i++) {
            $seconds = $points->getSetting("xp_speed_band_{$i}_seconds");
            $bonus = $points->getSetting("xp_speed_band_{$i}_bonus");
            if ($seconds === null || $bonus === null) {
                continue;
            }
            $bands[] = [
                'max_seconds' => max(0, (int) $seconds),
                'bonus' => max(0, (int) $bonus),
            ];
        }

        if (empty($bands)) {
            return $defaults;
        }

        usort($bands, fn ($a, $b) => $a['max_seconds'] <=> $b['max_seconds']);

        return $bands;
    }

    // ------------------------------------------------------------------
    // Serialization helpers
    // ------------------------------------------------------------------

    private function serializeQuestion(AttemptQuestion $aq): array
    {
        $question = $aq->question;
        return [
            'question_id' => $question->id,
            'question_text' => $question->question_text,
            'question_type' => $question->question_type,
            'options' => ($question->options ?? collect())->map(fn ($o) => [
                'option_id' => $o->id,
                'option_text' => $o->option_text,
            ])->values(),
            'position' => $aq->position,
        ];
    }
}