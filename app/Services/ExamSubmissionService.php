<?php

namespace App\Services;

use App\Models\ExamAttempt;
use App\Models\OptionStatistic;
use App\Models\Question;
use App\Models\StudentAnswer;
use App\Events\ExamSubmitted;
use Illuminate\Support\Facades\DB;

class ExamSubmissionService
{
    /**
     * Process exam submission with all answers and update analytics.
     *
     * @return array
     */
    public function processSubmission(ExamAttempt $attempt, array $answers)
    {
        $result = DB::transaction(function () use ($attempt, $answers) {
            // Prefer the immutable question set captured when this attempt
            // started. Fall back to the live exam pivot only for legacy attempts.
            $examQuestionIds = DB::table('exam_attempt_question_snapshots')
                ->where('attempt_id', $attempt->id)
                ->orderBy('question_order')
                ->pluck('question_id')
                ->map(fn ($id) => (int) $id)
                ->toArray();

            if (empty($examQuestionIds)) {
                $examQuestionIds = DB::table('exam_questions')
                    ->where('exam_id', $attempt->exam_id)
                    ->pluck('question_id')
                    ->toArray();
            }

            // ACCESS: a capped attempt (non-Premium student on a Premium exam
            // in an eligible department) only covers the questions the student
            // was allowed to see. Grading counts exactly that subset — the
            // questions past the lock were never served, so they must not be
            // counted as skipped either.
            $attemptAllowedIds = $attempt->access_question_ids;
            if (! empty($attemptAllowedIds) && is_array($attemptAllowedIds)) {
                $allowed = array_flip(array_map('intval', $attemptAllowedIds));
                $examQuestionIds = array_values(array_filter(
                    $examQuestionIds,
                    fn ($questionId) => isset($allowed[(int) $questionId])
                ));
            }

            $totalQuestions = count($examQuestionIds);
            $snapshotPoints = DB::table('exam_attempt_question_snapshots')
                ->where('attempt_id', $attempt->id)
                ->pluck('points', 'question_id')
                ->mapWithKeys(fn ($points, $questionId) => [(int) $questionId => (int) $points])
                ->all();
            $correctAnswers = 0;
            $wrongAnswers = 0;
            $skippedAnswers = 0;
            $totalScore = 0;

            // Create a map of questions in this attempt for validation
            $validQuestionIds = array_flip($examQuestionIds);

            // Keep one answer per question (the last one sent). Without this,
            // sending the same correct answer many times counted it many
            // times and could push a score past 100%.
            $answers = $this->oneAnswerPerQuestion($answers);

            // Process each answer
            foreach ($answers as $answerData) {
                $questionId = $answerData['question_id'] ?? null;

                // Skip if question is not part of this exam
                if (! $questionId || ! isset($validQuestionIds[$questionId])) {
                    continue;
                }

                // Check if student skipped this question
                $isSkipped = $this->isSkippedAnswerData($answerData);

                // Store the answer
                $studentAnswer = $this->storeAnswer($attempt->id, $questionId, $answerData);

                if ($studentAnswer) {
                    // Evaluate the answer
                    $isCorrect = $studentAnswer->evaluate();
                    $studentAnswer->is_correct = $isCorrect;
                    $studentAnswer->points = $studentAnswer->calculatePoints(
                        array_key_exists((int) $questionId, $snapshotPoints)
                            ? $snapshotPoints[(int) $questionId]
                            : null
                    );
                    $studentAnswer->save();

                    // Update option statistics for MCQ questions
                    if ($studentAnswer->selected_option_id && ! $isSkipped) {
                        $this->updateOptionStatistics($questionId, $studentAnswer->selected_option_id);
                    }

                    // NOTE: per-question QuestionStat + StudentQuestionAnalytics
                    // updates happen exactly once, in the ExamSubmitted listener
                    // (UpdateQuestionStatistics -> QuestionStatisticsService).
                    // This method used to also call updateQuestionStatistics()
                    // here, double-counting every answer in question_stats.

                    if ($isSkipped) {
                        $skippedAnswers++;
                    } elseif ($isCorrect) {
                        $correctAnswers++;
                        $totalScore += $studentAnswer->points;
                    } else {
                        $wrongAnswers++;
                    }
                }
            }

            // Count questions that weren't answered as skipped. Their
            // question_stats entries are recorded by the listener, which
            // derives the same unanswered set (see QuestionStatisticsService).
            $answeredQuestionIds = array_column($answers, 'question_id');
            foreach ($examQuestionIds as $qId) {
                if (! in_array($qId, $answeredQuestionIds)) {
                    $skippedAnswers++;
                }
            }

            // Freeze each question's final answer state so later question or
            // answer-row edits/deletions cannot rewrite historical performance.
            $this->freezeAttemptQuestionStatuses($attempt);

            // Update the exam attempt with final score
            $this->updateAttemptScore($attempt, $totalScore, $correctAnswers, $wrongAnswers, $skippedAnswers, $totalQuestions);

            return [
                'score' => $totalScore,
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $wrongAnswers,
                'skipped_answers' => $skippedAnswers,
                'total_questions' => $totalQuestions,
            ];
        });

        // The completed first-attempt cohort changed; discard its cached aggregate.
        \Illuminate\Support\Facades\Cache::forget('performance:first-completed-cohort:'.$attempt->exam_id);

        // Dispatch event after transaction commits (for statistics engine)
        ExamSubmitted::dispatch($attempt->fresh(), $answers);

        return [
            'score' => $attempt->fresh()->score,
            'correct_answers' => $attempt->fresh()->correct_answers,
            'wrong_answers' => $attempt->fresh()->wrong_answers,
            'skipped_answers' => $attempt->fresh()->skipped_answers,
            'total_questions' => $attempt->fresh()->total_questions,
        ];
    }

    /**
     * Store a student answer.
     *
     * @param  int  $attemptId
     * @param  int  $questionId
     * @param  array  $answerData
     * @return StudentAnswer|null
     */
    private function storeAnswer($attemptId, $questionId, $answerData)
    {
        // Check if there's an existing answer for this question (answer change tracking)
        // withTrashed: the (attempt_id, question_id) unique index also
        // covers soft-deleted rows, so a trashed row would block the insert.
        $existingAnswer = StudentAnswer::withTrashed()
            ->where('attempt_id', $attemptId)
            ->where('question_id', $questionId)
            ->first();

        $changeCount = 0;
        $initialOptionId = null;
        $firstAnsweredAt = now();

        if ($existingAnswer) {
            // Student is changing their answer
            $changeCount = ($existingAnswer->answer_change_count ?? 0) + 1;
            $initialOptionId = $existingAnswer->initial_selected_option_id ?? $existingAnswer->selected_option_id;
            $firstAnsweredAt = $existingAnswer->first_answered_at ?? $existingAnswer->answered_at;
            
            // Remove the old row and create a new one. A soft delete would
            // leave the row in the unique index and the insert below would
            // fail with a duplicate key, so the old row is removed for good
            // (its first answer and change count are carried over above).
            $existingAnswer->forceDelete();
        }

        // Create question snapshot for historical accuracy
        $question = \App\Models\Question::with('options')->find($questionId);
        $questionSnapshot = null;

        // Some clients (notably the study-mode completion payload) identify the
        // chosen option by its text/label only. evaluate() scores multiple
        // choice and true/false answers from selected_option_id, so without
        // resolving it here the student's real choice is recorded as incorrect.
        $selectedOptionId = $answerData['selected_option_id'] ?? null;
        $selectedOption = $answerData['selected_option'] ?? null;
        $answerText = $answerData['answer_text'] ?? null;

        if (! $selectedOptionId && $question) {
            $rawChoice = $selectedOption ?? $answerText;
            if ($rawChoice !== null && $rawChoice !== '') {
                $matchedOption = $question->options->first(function ($option) use ($rawChoice) {
                    return (string) $option->id === (string) $rawChoice
                        || (string) $option->option_text === (string) $rawChoice
                        || (string) ($option->option_label ?? '') === (string) $rawChoice;
                });

                if ($matchedOption) {
                    $selectedOptionId = $matchedOption->id;
                    $selectedOption = $matchedOption->option_text;
                }
            }
        }

        if ($question) {
            $questionSnapshot = [
                'question_text' => $question->question_text,
                'question_type' => $question->question_type,
                'options' => $question->options->map(fn($opt) => [
                    'id' => $opt->id,
                    'text' => $opt->option_text,
                    'is_correct' => $opt->is_correct,
                ])->toArray(),
                'snapshot_at' => now()->toISOString(),
            ];
        }

        $answer = StudentAnswer::create([
            'attempt_id' => $attemptId,
            'question_id' => $questionId,
            'selected_option' => $selectedOption,
            'selected_option_id' => $selectedOptionId,
            'answer_text' => $answerText,
            'time_taken_seconds' => $answerData['time_taken_seconds'] ?? $answerData['time_spent'] ?? null,
            'confidence_level' => $answerData['confidence_level'] ?? null,
            'metadata' => $answerData['metadata'] ?? null,
            'initial_selected_option_id' => $initialOptionId,
            'answer_change_count' => $changeCount,
            'first_answered_at' => $firstAnsweredAt,
            'question_snapshot' => $questionSnapshot,
            'answered_at' => now(),
        ]);

        return $answer;
    }

    /**
     * Update option statistics when an option is selected.
     *
     * @param  int  $questionId
     * @param  int  $optionId
     * @return void
     */
    private function updateOptionStatistics($questionId, $optionId)
    {
        $stat = OptionStatistic::firstOrNew([
            'question_id' => $questionId,
            'option_id' => $optionId,
        ]);

        $stat->selected_count = ($stat->selected_count ?? 0) + 1;
        $stat->save();
    }

    /**
     * Update the exam attempt with final score.
     *
     * @param  int  $score
     * @param  int  $correctAnswers
     * @param  int  $wrongAnswers
     * @param  int  $skippedAnswers
     * @param  int  $totalQuestions
     * @return void
     */
    private function updateAttemptScore(
        ExamAttempt $attempt,
        $score,
        $correctAnswers,
        $wrongAnswers,
        $skippedAnswers,
        $totalQuestions
    ) {
        // Use the frozen point values for new attempts. Legacy attempts fall
        // back to the exam pivot and access subset.
        $snapshotCount = DB::table('exam_attempt_question_snapshots')
            ->where('attempt_id', $attempt->id)
            ->count();
        if ($snapshotCount > 0) {
            $maxPoints = (float) DB::table('exam_attempt_question_snapshots')
                ->where('attempt_id', $attempt->id)
                ->sum('points');
        } else {
            $examQuestionsData = DB::table('exam_questions')
                ->where('exam_id', $attempt->exam_id)
                ->get();
            $attemptAllowedIds = $attempt->access_question_ids;
            if (! empty($attemptAllowedIds) && is_array($attemptAllowedIds)) {
                $allowed = array_flip(array_map('intval', $attemptAllowedIds));
                $examQuestionsData = $examQuestionsData->filter(
                    fn ($q) => isset($allowed[(int) $q->question_id])
                )->values();
            }
            $maxPoints = $examQuestionsData->sum(fn ($q) => $q->points ?? 1);
        }

        // Calculate percentage score
        $percentageScore = $maxPoints > 0
            ? round(($score / $maxPoints) * 100, 2)
            : 0;

        $exam = $attempt->exam ?? \App\Models\Exam::find($attempt->exam_id);
        $passMark = (int) ($exam?->passing_percentage ?? 50);
        $passed = (float) $percentageScore >= (float) $passMark;

        $attempt->update([
            'score' => $percentageScore,
            'correct_answers' => $correctAnswers,
            'wrong_answers' => $wrongAnswers,
            'skipped_answers' => $skippedAnswers,
            'total_questions' => $totalQuestions,
            'pass_mark' => $passMark,
            'passed' => $passed,
            'end_time' => now(),
            // Trends / attempts-by-month / month-streak queries read
            // completed_at — without it every submitted attempt looked
            // "unfinished" to them even though status was completed.
            'completed_at' => $attempt->completed_at ?? now(),
            'status' => 'completed',
        ]);
    }

    /**
     * Get the difficulty classification based on difficulty index.
     *
     * @param  float  $difficultyIndex
     * @return string
     */
    public static function getDifficultyClassification($difficultyIndex)
    {
        if ($difficultyIndex >= 0.80) {
            return 'very easy';
        } elseif ($difficultyIndex >= 0.60) {
            return 'easy';
        } elseif ($difficultyIndex >= 0.40) {
            return 'medium';
        } elseif ($difficultyIndex >= 0.20) {
            return 'difficult';
        } else {
            return 'very difficult';
        }
    }

    private function freezeAttemptQuestionStatuses(ExamAttempt $attempt): void
    {
        DB::table('exam_attempt_question_snapshots as snapshots')
            ->leftJoin('student_answers as answers', function ($join) {
                $join->on('answers.attempt_id', '=', 'snapshots.attempt_id')
                    ->on('answers.question_id', '=', 'snapshots.question_id')
                    ->whereNull('answers.deleted_at');
            })
            ->where('snapshots.attempt_id', $attempt->id)
            ->update([
                'snapshots.answer_status' => DB::raw("
                    CASE
                        WHEN answers.id IS NULL
                            OR (
                                answers.selected_option_id IS NULL
                                AND TRIM(COALESCE(answers.selected_option, '')) IN ('', '[]', '{}', 'null')
                                AND TRIM(COALESCE(answers.answer_text, '')) IN ('', '[]', '{}', 'null')
                            )
                            THEN 'skipped'
                        WHEN answers.is_correct = 1 THEN 'correct'
                        ELSE 'incorrect'
                    END
                "),
                'snapshots.updated_at' => now(),
            ]);
    }

    /**
     * Treat empty autosaves and blank text payloads as skipped, not incorrect.
     */
    private function isSkippedAnswerData(array $answerData): bool
    {
        if (! empty($answerData['selected_option_id'])) {
            return false;
        }

        if (isset($answerData['selected_option']) && trim((string) $answerData['selected_option']) !== '') {
            return false;
        }

        $text = trim((string) ($answerData['answer_text'] ?? ''));

        return $text === '' || in_array($text, ['[]', '{}', 'null'], true);
    }

    /**
     * Collapse a submission to one answer per question, keeping the last
     * answer sent for each question and the order questions first appeared.
     *
     * @param  array<int, mixed>  $answers
     * @return array<int, array<string, mixed>>
     */
    private function oneAnswerPerQuestion(array $answers): array
    {
        $byQuestion = [];
        foreach ($answers as $answerData) {
            if (! is_array($answerData)) {
                continue;
            }
            $questionId = $answerData['question_id'] ?? null;
            if ($questionId === null || $questionId === '') {
                continue;
            }
            $byQuestion[(string) $questionId] = $answerData;
        }

        return array_values($byQuestion);
    }
}
