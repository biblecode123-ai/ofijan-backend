<?php

namespace App\Services\StandaloneQuiz;

use App\Models\StandaloneQuiz;
use App\Models\StandaloneQuizAttempt;
use App\Models\StandaloneQuizAnswer;
use App\Models\StandaloneQuizXpLedger;
use App\Models\StandaloneQuizStreak;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StandaloneQuizService
{
    public function __construct(private ?StandaloneQuizRewards $rewards = null)
    {
        $this->rewards ??= app(StandaloneQuizRewards::class);
    }

    public function start(StandaloneQuiz $quiz, int $userId): StandaloneQuizAttempt
    {
        return DB::transaction(function () use ($quiz, $userId) {
            // Serialize starts for the same Quiz row so parallel requests cannot
            // bypass max_attempts or create duplicate active attempts.
            $lockedQuiz = StandaloneQuiz::whereKey($quiz->id)->lockForUpdate()->firstOrFail();
            if (! $lockedQuiz->isAvailable()) {
                throw ValidationException::withMessages(['quiz' => 'This Quiz is not currently available.']);
            }

            $existing = StandaloneQuizAttempt::where('quiz_id', $lockedQuiz->id)
                ->where('user_id', $userId)->where('status', 'in_progress')->first();
            if ($existing) return $existing;

            $completedCount = StandaloneQuizAttempt::where('quiz_id', $lockedQuiz->id)
                ->where('user_id', $userId)->where('status', 'completed')->count();
            if ($lockedQuiz->max_attempts !== null && $completedCount >= $lockedQuiz->max_attempts) {
                throw ValidationException::withMessages(['attempt' => 'You have reached the attempt limit for this Quiz.']);
            }

            $questions = $lockedQuiz->questions()->with('options')->get();
            if ($questions->isEmpty()) {
                throw ValidationException::withMessages(['quiz' => 'This Quiz does not have any questions yet.']);
            }

            return StandaloneQuizAttempt::create([
                'quiz_id' => $lockedQuiz->id,
                'user_id' => $userId,
                'attempt_number' => $completedCount + 1,
                'status' => 'in_progress',
                'started_at' => now(),
                'max_score' => $questions->sum(fn ($q) => (float) $q->points),
                'total_questions' => $questions->count(),
            ]);
        });
    }

    public function questionPayload(StandaloneQuiz $quiz): array
    {
        $questions = $quiz->questions()->with('options')->get();
        if ($quiz->shuffle_questions) $questions = $questions->shuffle();

        return $questions->values()->map(function ($question) use ($quiz) {
            $options = $question->options;
            if ($quiz->shuffle_options) $options = $options->shuffle();

            // Never includes which option is correct or the accepted answers.
            return array_merge([
                'id' => $question->id,
                'question_text' => $question->question_text,
                'question_type' => $question->question_type,
                'points' => (float) $question->points,
                'time_limit_seconds' => $question->time_limit_seconds,
            ], $this->richFields($question), [
                'options' => $question->question_type === 'fill_blank' ? [] : $this->optionsPayload($options),
            ]);
        })->all();
    }


    /** Image, passage, chart and table of a question, as the player shows them. */
    private function richFields($question): array
    {
        if (! StandaloneQuizContent::supported()) return [];

        return [
            'question_image' => StandaloneQuizContent::imageUrl($question->question_image),
            'passage_title' => $question->passage_title,
            'passage' => $question->passage,
            'media' => $question->media ?: null,
        ];
    }

    private function optionsPayload($options): array
    {
        $rich = StandaloneQuizContent::supported();

        return $options->values()->map(fn ($option) => array_merge(
            ['id' => $option->id, 'text' => $option->option_text],
            $rich ? ['image' => StandaloneQuizContent::imageUrl($option->option_image)] : []
        ))->all();
    }

    public function saveAnswer(StandaloneQuizAttempt $attempt, int $questionId, array $selectedOptionIds, ?string $answerText = null): void
    {
        DB::transaction(function () use ($attempt, $questionId, $selectedOptionIds, $answerText) {
            $lockedAttempt = StandaloneQuizAttempt::whereKey($attempt->id)->lockForUpdate()->firstOrFail();
            if ($lockedAttempt->status !== 'in_progress') {
                throw ValidationException::withMessages(['attempt' => 'This attempt is no longer accepting answers.']);
            }

            $quiz = $lockedAttempt->quiz()->with('questions.options')->firstOrFail();
            $question = $quiz->questions->firstWhere('id', $questionId);
            if (! $question) {
                throw ValidationException::withMessages(['question_id' => 'This question does not belong to this Quiz.']);
            }

            $selected = array_values(array_unique(array_map('intval', $selectedOptionIds)));
            $validIds = $question->options->pluck('id')->map(fn ($id) => (int) $id)->all();
            if ($question->question_type === 'fill_blank') $selected = [];
            if (array_diff($selected, $validIds)) {
                throw ValidationException::withMessages(['selected_option_ids' => 'One or more selected options do not belong to this question.']);
            }

            StandaloneQuizAnswer::updateOrCreate(
                ['attempt_id' => $lockedAttempt->id, 'question_id' => $question->id],
                [
                    'selected_option_ids' => $question->question_type === 'fill_blank' ? [] : $selected,
                    'answer_text' => $question->question_type === 'fill_blank' ? $this->cleanText($answerText) : null,
                    'answered_at' => now(),
                ]
            );
        });
    }

    private function cleanText(?string $text): ?string
    {
        $text = $text === null ? '' : trim(mb_substr($text, 0, 500));

        return $text === '' ? null : $text;
    }

    public function submit(StandaloneQuizAttempt $attempt, array $answers): array
    {
        return DB::transaction(function () use ($attempt, $answers) {
            $attempt = StandaloneQuizAttempt::whereKey($attempt->id)->lockForUpdate()->firstOrFail();
            if ($attempt->status !== 'in_progress') {
                throw ValidationException::withMessages(['attempt' => 'This attempt has already been submitted.']);
            }
            $quiz = $attempt->quiz()->with('questions.options')->firstOrFail();

            $score = 0.0;
            $correctCount = 0;
            $answerRows = [];

            $seenQuestionIds = [];
            foreach ($answers as $answer) {
                $question = $quiz->questions->firstWhere('id', (int) ($answer['question_id'] ?? 0));
                if (! $question) {
                    throw ValidationException::withMessages(['answers' => 'An answer references a question outside this Quiz.']);
                }

                if (in_array($question->id, $seenQuestionIds, true)) {
                    throw ValidationException::withMessages(['answers' => 'Each question can only be answered once per submission.']);
                }
                $seenQuestionIds[] = $question->id;
                $selected = array_values(array_unique(array_map('intval', $answer['selected_option_ids'] ?? [])));
                $validOptionIds = $question->options->pluck('id')->map(fn ($id) => (int) $id)->all();
                if ($question->question_type === 'fill_blank') $selected = [];
                if (array_diff($selected, $validOptionIds)) {
                    throw ValidationException::withMessages(['answers' => 'An answer contains an option that does not belong to its question.']);
                }

                $answerText = null;
                if ($question->question_type === 'fill_blank') {
                    $selected = [];
                    $answerText = $this->cleanText($answer['answer_text'] ?? null);
                    $isCorrect = StandaloneQuizContent::answerMatches($answerText, (array) ($question->accepted_answers ?? []));
                } else {
                    $correct = $question->options->where('is_correct', true)->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();
                    sort($selected);
                    $isCorrect = count($correct) > 0 && $selected === $correct;
                }
                $points = $isCorrect ? (float) $question->points : 0.0;
                $score += $points;
                if ($isCorrect) $correctCount++;

                $answerRows[] = [
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'selected_option_ids' => $selected,
                    'answer_text' => $answerText,
                    'is_correct' => $isCorrect,
                    'points_awarded' => $points,
                    'answered_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            foreach ($answerRows as $row) {
                StandaloneQuizAnswer::updateOrCreate(
                    ['attempt_id' => $row['attempt_id'], 'question_id' => $row['question_id']],
                    collect($row)->except(['attempt_id', 'question_id', 'created_at', 'updated_at'])->all()
                );
            }

            $attempt->update([
                'status' => 'completed',
                'submitted_at' => now(),
                'duration_seconds' => max(0, $attempt->started_at->diffInSeconds(now())),
                'score' => $score,
                'correct_count' => $correctCount,
            ]);

            $completedAttempt = $attempt->fresh();
            $gamification = $this->applyGamification($completedAttempt, $quiz);

            return array_merge($this->resultPayload($completedAttempt, $quiz), ['gamification' => $gamification]);
        });
    }


    private function applyGamification(StandaloneQuizAttempt $attempt, StandaloneQuiz $quiz): array
    {
        $xpReward = (int) ($quiz->xp_reward ?? 0);
        $xpEarned = 0;
        if ($xpReward > 0) {
            $ledger = StandaloneQuizXpLedger::firstOrCreate(
                ['idempotency_key' => 'standalone-quiz-user:'.$attempt->user_id.':quiz:'.$quiz->id.':completion'],
                [
                    'user_id' => $attempt->user_id,
                    'quiz_id' => $quiz->id,
                    'attempt_id' => $attempt->id,
                    'event_type' => 'quiz_completion',
                    'points' => $xpReward,
                    'metadata' => ['score' => (float) $attempt->score, 'max_score' => (float) $attempt->max_score],
                ]
            );
            $xpEarned = $ledger->wasRecentlyCreated ? $xpReward : 0;
        }

        StandaloneQuizStreak::firstOrCreate(['user_id' => $attempt->user_id]);
        $streak = StandaloneQuizStreak::where('user_id', $attempt->user_id)->lockForUpdate()->firstOrFail();

        // Ofijan daily participation is measured in Ethiopia's local calendar day.
        $today = Carbon::now('Africa/Addis_Ababa')->toDateString();
        $lastDay = $streak->last_participation_date?->format('Y-m-d');
        if ($lastDay !== $today) {
            $yesterday = Carbon::now('Africa/Addis_Ababa')->subDay()->toDateString();
            $streak->daily_participation_current = $lastDay === $yesterday
                ? $streak->daily_participation_current + 1
                : 1;
            $streak->daily_participation_best = max(
                $streak->daily_participation_best,
                $streak->daily_participation_current
            );
            $streak->last_participation_date = $today;
        }

        $answersByQuestion = $attempt->answers()->get()->keyBy('question_id');
        $questionIds = $quiz->questions()->orderBy('sort_order')->pluck('id');
        foreach ($questionIds as $questionId) {
            $answer = $answersByQuestion->get($questionId);
            if ($answer && $answer->is_correct) {
                $streak->consecutive_correct_current++;
                $streak->consecutive_correct_best = max(
                    $streak->consecutive_correct_best,
                    $streak->consecutive_correct_current
                );
            } else {
                $streak->consecutive_correct_current = 0;
            }
        }

        $streak->save();

        $result = [
            'xp_earned' => $xpEarned,
            'daily_participation_current' => (int) $streak->daily_participation_current,
            'consecutive_correct_current' => (int) $streak->consecutive_correct_current,
        ];

        // Shared XP ledger, daily streak and league boards (one XP total and
        // one streak across every kind of quiz). The standalone ledger above
        // stays as the module's own record of its completion reward.
        $shared = $this->rewards->award($attempt, $quiz);
        if ($shared['linked'] ?? false) {
            $result = array_merge($result, $shared, [
                'xp_earned' => (int) $shared['total_xp_this_quiz'],
                'daily_participation_current' => (int) ($shared['streak']['current_streak'] ?? $result['daily_participation_current']),
            ]);
        }

        return $result;
    }

    public function resultPayload(StandaloneQuizAttempt $attempt, StandaloneQuiz $quiz): array
    {
        $attempt->load('answers.question.options');
        $details = [];
        foreach ($attempt->answers as $answer) {
            $question = $answer->question;
            $row = array_merge([
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'question_type' => $question->question_type,
                'selected_option_ids' => $answer->selected_option_ids ?? [],
                'answer_text' => $answer->answer_text,
                'is_correct' => (bool) $answer->is_correct,
                'points_awarded' => (float) $answer->points_awarded,
            ], $this->richFields($question), [
                'options' => $question->question_type === 'fill_blank' ? [] : $this->optionsPayload($question->options),
            ]);
            if ($quiz->show_correct_answers) {
                $row['correct_option_ids'] = $question->options->where('is_correct', true)->pluck('id')->values();
                if ($question->question_type === 'fill_blank') {
                    $row['accepted_answers'] = array_values((array) ($question->accepted_answers ?? []));
                }
            }
            if ($quiz->show_explanations) $row['explanation'] = $question->explanation;
            $details[] = $row;
        }

        return [
            'attempt_id' => $attempt->id,
            'quiz_id' => (int) $quiz->id,
            'league_id' => $quiz->league_id ? (int) $quiz->league_id : null,
            'status' => $attempt->status,
            'score' => (float) $attempt->score,
            'max_score' => (float) $attempt->max_score,
            'correct_count' => (int) $attempt->correct_count,
            'total_questions' => (int) $attempt->total_questions,
            'duration_seconds' => (int) $attempt->duration_seconds,
            'answers' => $details,
        ];
    }
}
