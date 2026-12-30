<?php

namespace App\Services\Analytics;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * The one definition of an answer that counts for student results.
 *
 * Counts: a graded answer with something chosen or written, to an approved
 * question that can be scored, from an exam, a study quiz, or a challenge
 * answered in the bot by a linked student.
 * Does not count: skipped, ungraded, deleted and view-only questions, channel
 * polls (anonymous), and late challenge answers.
 *
 * Standalone quiz questions belong to no course or topic, and their ids overlap
 * with exam question ids, so they are activity (see quizActivity), not mastery.
 */
class ValidAnswers
{
    /** Raise this when a rule changes, so old reports show what they were based on. */
    public const CALCULATION_VERSION = 1;

    public const VIEW_ONLY = ['image', 'view_only', 'view-only'];

    /** @return Collection<int, object> oldest first */
    public function forStudent(int $studentId, ?Carbon $from = null, ?Carbon $to = null): Collection
    {
        return collect($this->sources())
            ->flatMap(fn ($source) => DB::query()->fromSub($source, 'answers')
                ->where('user_id', $studentId)
                ->when($from, fn ($q) => $q->where('answered_at', '>=', $from->copy()->utc()))
                ->when($to, fn ($q) => $q->where('answered_at', '<=', $to->copy()->utc()))
                ->get())
            ->sortBy([['answered_at', 'asc'], ['id', 'asc']])
            ->map(function ($answer) {
                $answer->is_correct = (bool) $answer->is_correct;
                $answer->answered_at = Carbon::parse($answer->answered_at, 'UTC');

                return $answer;
            })
            ->values();
    }

    /** The newest answer to each question. */
    public function latestForStudent(int $studentId): Collection
    {
        return $this->forStudent($studentId)->keyBy('question_id')->values();
    }

    /** Students with at least one valid answer or quiz answer in the period. */
    public function activeStudentIds(Carbon $from, Carbon $to): Collection
    {
        $range = [$from->copy()->utc(), $to->copy()->utc()];

        return collect($this->sources())
            ->flatMap(fn ($source) => DB::query()->fromSub($source, 'answers')->whereBetween('answered_at', $range)->distinct()->pluck('user_id'))
            ->merge($this->quizAnswers()->whereBetween('answer.answered_at', $range)->distinct()->pluck('attempt.user_id'))
            ->map(fn ($id) => (int) $id)->unique()->values();
    }

    /** Standalone quiz answers in a period: counted as practice, without mastery. */
    public function quizActivity(int $studentId, Carbon $from, Carbon $to): Collection
    {
        return $this->quizAnswers()
            ->where('attempt.user_id', $studentId)
            ->whereBetween('answer.answered_at', [$from->copy()->utc(), $to->copy()->utc()])
            ->get(['answer.is_correct', 'answer.answered_at', 'answer.time_taken_seconds'])
            ->map(function ($answer) {
                $answer->is_correct = (bool) $answer->is_correct;
                $answer->answered_at = Carbon::parse($answer->answered_at, 'UTC');

                return $answer;
            });
    }

    /**
     * First answers per question from different students.
     *
     * @return Collection<int, object{question_id:int,students:int,correct:int}>
     */
    public function firstAnswerTotals(?array $questionIds = null): Collection
    {
        $all = collect($this->sources())->reduce(fn ($carry, $source) => $carry ? $carry->unionAll($source) : $source);
        $ranked = DB::query()->fromSub($all, 'answers')
            ->when($questionIds !== null, fn ($q) => $q->whereIn('question_id', $questionIds))
            ->selectRaw('question_id, is_correct, ROW_NUMBER() OVER (PARTITION BY user_id, question_id ORDER BY answered_at, id) AS place');

        return DB::query()->fromSub($ranked, 'ranked')->where('place', 1)
            ->groupBy('question_id')
            ->selectRaw('question_id, COUNT(*) AS students, SUM(is_correct) AS correct')
            ->get();
    }

    private function sources(): array
    {
        $columns = ['question.course_id', 'question.chapter_id', 'question.topic_id', 'question.sub_topic_id', 'question.bloom_level', 'question.difficulty'];

        $exams = DB::table('student_answers as answer')
            ->join('exam_attempts as attempt', 'attempt.id', '=', 'answer.attempt_id')
            ->join('questions as question', 'question.id', '=', 'answer.question_id')
            ->whereNull('answer.deleted_at')
            ->whereNull('attempt.deleted_at')
            ->whereNotNull('attempt.user_id')
            ->whereNotNull('answer.is_correct')
            ->where(fn ($q) => $q->whereNotNull('answer.selected_option_id')
                ->orWhere('answer.selected_option', '!=', '')
                ->orWhere('answer.answer_text', '!=', ''))
            ->select(array_merge(['answer.id', 'attempt.user_id', 'answer.question_id', 'answer.is_correct', 'answer.time_taken_seconds'], $columns))
            ->selectRaw("COALESCE(answer.answered_at, answer.first_answered_at, attempt.start_time, attempt.created_at) AS answered_at, 'exam' AS source");

        $studyQuizzes = DB::table('study_quiz_answers as answer')
            ->join('study_quizzes as quiz', 'quiz.id', '=', 'answer.study_quiz_id')
            ->join('questions as question', 'question.id', '=', 'answer.question_id')
            ->whereNotNull('answer.is_correct')
            ->whereNotNull('answer.selected_option_id')
            ->select(['answer.id', 'quiz.student_id as user_id', 'answer.question_id', 'answer.is_correct', DB::raw('NULL AS time_taken_seconds')])
            ->addSelect($columns)
            ->selectRaw("answer.created_at AS answered_at, 'study_quiz' AS source");

        $challenges = DB::table('telegram_daily_challenge_answers as answer')
            ->join('telegram_daily_post_questions as posted', 'posted.id', '=', 'answer.telegram_daily_post_question_id')
            ->join('questions as question', 'question.id', '=', 'answer.question_id')
            ->where('posted.mode', 'bot')
            ->where('answer.status', 'accepted')
            ->where('answer.counts_for_mastery', true)
            ->whereNotNull('answer.user_id')
            ->whereNotNull('answer.is_correct')
            ->select(['answer.id', 'answer.user_id', 'answer.question_id', 'answer.is_correct', DB::raw('NULL AS time_taken_seconds')])
            ->addSelect($columns)
            ->selectRaw("answer.answered_at, 'telegram' AS source");

        return array_map(fn ($query) => $query
            ->where('question.approved', true)
            ->whereNull('question.deleted_at')
            ->where(fn ($q) => $q->whereNull('question.question_type')->orWhereNotIn('question.question_type', self::VIEW_ONLY))
            ->where(fn ($q) => $q->whereNull('question.visualization_type')->orWhereNotIn('question.visualization_type', self::VIEW_ONLY)),
            [$exams, $studyQuizzes, $challenges]);
    }

    private function quizAnswers()
    {
        return DB::table('standalone_quiz_answers as answer')
            ->join('standalone_quiz_attempts as attempt', 'attempt.id', '=', 'answer.attempt_id')
            ->whereNotNull('attempt.user_id')
            ->whereNotNull('answer.is_correct');
    }
}
