<?php

namespace App\Services\ExamAttempt;

use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Models\Question;
use App\Models\StudentAnswer;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * "First answer is final" for gaming-mode attempts (and every Quiz attempt).
 *
 * The gaming player shows a verdict after each answer. Before this lock the
 * verdict came from the practice endpoint, which returns the correct answer
 * and never records anything, so a student could check every question and
 * then submit a perfect sheet (and farm Quiz XP).
 *
 * Now the verdict comes from check(), bound to the student's own attempt:
 *   - the FIRST answer given to a question is stored and can never change
 *     (later checks, autosaves and the final submit all keep it);
 *   - Quiz attempts get only right/wrong — the correct answer and the
 *     explanation stay hidden until the attempt is submitted;
 *   - other gaming attempts also get the correct option (already locked, so
 *     it can no longer change the score) and a saved explanation, never an
 *     AI call.
 */
class GamingAnswerLock
{
    /** Whether answers on this attempt lock on first answer. */
    public static function applies(ExamAttempt $attempt): bool
    {
        if ($attempt->mode === 'gaming' || $attempt->source === 'quiz') {
            return true;
        }

        $exam = $attempt->relationLoaded('exam') ? $attempt->exam : $attempt->exam()->with('category')->first();

        return (bool) ($exam && $exam->isQuiz());
    }

    /** Whether the attempt's exam is a Quiz (verdict only, no key reveal). */
    public static function isQuizAttempt(ExamAttempt $attempt): bool
    {
        $exam = $attempt->exam()->with('category')->first();

        return (bool) ($exam && $exam->isQuiz());
    }

    /**
     * Lock in the student's answer (if not answered yet) and return the
     * verdict for the answer that is on record.
     *
     * @param  array{selected_option_id?: int|null, answer_text?: string|null}  $input
     */
    public function check(ExamAttempt $attempt, Question $question, array $input): array
    {
        $question->loadMissing('options');

        $stored = StudentAnswer::where('attempt_id', $attempt->id)
            ->where('question_id', $question->id)
            ->first();

        $alreadyAnswered = $stored !== null && $this->hasValue($stored);

        if (! $alreadyAnswered) {
            try {
                $stored = DB::transaction(function () use ($attempt, $question, $input, $stored) {
                    [$optionId, $optionText] = $this->resolveChoice($question, $input);
                    $answerText = $input['answer_text'] ?? $optionText;

                    $answer = $stored ?? new StudentAnswer([
                        'attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                    ]);
                    $answer->fill([
                        'selected_option' => $optionText ?? $answerText,
                        'selected_option_id' => $optionId,
                        'answer_text' => $answerText,
                        'initial_selected_option_id' => $optionId,
                        'answer_change_count' => 0,
                        'first_answered_at' => now(),
                        'answered_at' => now(),
                    ]);
                    $answer->setRelation('attempt', $attempt);
                    $answer->setRelation('question', $question);
                    $answer->is_correct = $answer->evaluate();
                    $answer->points = $answer->calculatePoints();
                    $answer->save();

                    return $answer;
                });
            } catch (QueryException $e) {
                // A parallel check for the same question won the insert
                // (unique attempt_id + question_id): use the stored answer.
                $stored = StudentAnswer::where('attempt_id', $attempt->id)
                    ->where('question_id', $question->id)
                    ->first();
                if (! $stored) {
                    throw $e;
                }
                $alreadyAnswered = true;
            }
        }

        $gradable = ! in_array($question->question_type, ['essay', 'text'], true);
        $verdict = $gradable ? ($stored->is_correct ? 'correct' : 'wrong') : 'unknown';

        $payload = [
            'question_id' => $question->id,
            'locked' => true,
            'already_answered' => $alreadyAnswered,
            'selected_option_id' => $stored->selected_option_id,
            'selected_answer' => $stored->selected_option ?? $stored->answer_text,
            'verdict' => $verdict,
            'is_correct' => $gradable ? (bool) $stored->is_correct : null,
            'points_earned' => (int) ($stored->points ?? 0),
            'reveals_answer' => false,
            'correct_option_id' => null,
            'correct_answer' => null,
            'explanation' => null,
        ];

        // Quizzes: right/wrong only until the attempt is submitted.
        if (! self::isQuizAttempt($attempt)) {
            $correct = $question->options->firstWhere('is_correct', true);
            $payload['reveals_answer'] = true;
            $payload['correct_option_id'] = $correct?->id;
            $payload['correct_answer'] = $correct?->option_text ?? ($question->answer ?: null);
            $explanation = trim((string) ($question->explanation ?? ''));
            $payload['explanation'] = $explanation !== '' ? $explanation : null;
        }

        return $payload;
    }

    /**
     * Replace the client's answers with the stored ones for every question
     * already answered on this attempt, and add stored answers the client
     * left out. Questions answered for the first time pass through.
     */
    public function mergeStoredAnswers(ExamAttempt $attempt, array $answers): array
    {
        $stored = StudentAnswer::where('attempt_id', $attempt->id)->get()
            ->filter(fn (StudentAnswer $a) => $this->hasValue($a))
            ->keyBy('question_id');

        if ($stored->isEmpty()) {
            return $answers;
        }

        $merged = [];
        $seen = [];
        foreach ($answers as $answer) {
            $questionId = (int) ($answer['question_id'] ?? 0);
            if ($questionId && $stored->has($questionId)) {
                if (isset($seen[$questionId])) {
                    continue;
                }
                $merged[] = $this->asSubmission($stored[$questionId]);
            } else {
                $merged[] = $answer;
            }
            $seen[$questionId] = true;
        }

        foreach ($stored as $questionId => $answer) {
            if (! isset($seen[(int) $questionId])) {
                $merged[] = $this->asSubmission($answer);
            }
        }

        return $merged;
    }

    /** Question ids on this attempt whose answer is already locked. */
    public function lockedQuestionIds(ExamAttempt $attempt): array
    {
        return StudentAnswer::where('attempt_id', $attempt->id)->get()
            ->filter(fn (StudentAnswer $a) => $this->hasValue($a))
            ->pluck('question_id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    /**
     * Seconds after a Quiz attempt's deadline during which a submit still
     * counts the answers it carries (a client's auto-submit fires at the
     * deadline and lands a moment later).
     */
    public const LATE_SUBMIT_GRACE_SECONDS = 120;

    /**
     * Whether a Quiz attempt is being submitted after its deadline (the
     * attempt's own time limit or the Quiz's close time, whichever came
     * first) plus the grace period. Answers sent that late are not counted:
     * only answers locked in while the Quiz was open are graded, so nobody
     * can learn answers after the Quiz closes and hand them in late.
     */
    public static function isLateQuizSubmit(ExamAttempt $attempt): bool
    {
        if (! self::isQuizAttempt($attempt)) {
            return false;
        }

        $closesAt = $attempt->exam()->value('active_until');
        $deadlines = array_filter([
            $attempt->expires_at ? Carbon::parse($attempt->expires_at) : null,
            $closesAt ? Carbon::parse($closesAt) : null,
        ]);
        if (empty($deadlines)) {
            return false;
        }

        $deadline = collect($deadlines)->min();

        return now()->gt($deadline->copy()->addSeconds(self::LATE_SUBMIT_GRACE_SECONDS));
    }

    /** Whether the attempt's Quiz has passed its close time. */
    public static function quizHasClosed(ExamAttempt $attempt): bool
    {
        if (! self::isQuizAttempt($attempt)) {
            return false;
        }
        $until = $attempt->exam()->value('active_until');

        return $until !== null && now()->gt(Carbon::parse($until));
    }

    /**
     * The answers locked in on this attempt, as submission rows. Used for a
     * late Quiz submit, where answers sent with the submit are not counted.
     */
    public function storedAnswersOnly(ExamAttempt $attempt): array
    {
        return StudentAnswer::where('attempt_id', $attempt->id)->get()
            ->filter(fn (StudentAnswer $a) => $this->hasValue($a))
            ->map(fn (StudentAnswer $a) => $this->asSubmission($a))
            ->values()
            ->all();
    }

    /** Whether the question belongs to the attempt (and its allowed subset). */
    public static function questionInAttempt(ExamAttempt $attempt, int $questionId): bool
    {
        $inExam = ExamQuestion::where('exam_id', $attempt->exam_id)
            ->where('question_id', $questionId)
            ->exists();
        if (! $inExam) {
            return false;
        }

        $allowed = $attempt->access_question_ids;
        if (! empty($allowed) && is_array($allowed)) {
            return in_array($questionId, array_map('intval', $allowed), true);
        }

        return true;
    }

    private function asSubmission(StudentAnswer $answer): array
    {
        return array_filter([
            'question_id' => (int) $answer->question_id,
            'selected_option_id' => $answer->selected_option_id ? (int) $answer->selected_option_id : null,
            'selected_option' => $answer->selected_option,
            'answer_text' => $answer->answer_text,
        ], fn ($v) => $v !== null);
    }

    private function hasValue(StudentAnswer $answer): bool
    {
        return $answer->selected_option_id !== null
            || ($answer->answer_text !== null && $answer->answer_text !== '')
            || ($answer->selected_option !== null && $answer->selected_option !== '');
    }

    /**
     * Resolve the chosen option from an id (must belong to the question) or
     * from its text / label, like the submission pipeline does.
     *
     * @return array{0: int|null, 1: string|null}
     */
    private function resolveChoice(Question $question, array $input): array
    {
        $optionId = $input['selected_option_id'] ?? null;
        if ($optionId !== null) {
            $option = $question->options->firstWhere('id', (int) $optionId);
            if ($option) {
                return [(int) $option->id, $option->option_text];
            }
        }

        $raw = $input['answer_text'] ?? null;
        if ($raw !== null && $raw !== '') {
            $option = $question->options->first(function ($o) use ($raw) {
                return (string) $o->option_text === (string) $raw
                    || (string) ($o->option_label ?? '') === (string) $raw
                    || strcasecmp(trim((string) $o->option_text), trim((string) $raw)) === 0;
            });
            if ($option) {
                return [(int) $option->id, $option->option_text];
            }
        }

        return [null, null];
    }
}
