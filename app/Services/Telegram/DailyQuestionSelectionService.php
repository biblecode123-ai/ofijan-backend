<?php

namespace App\Services\Telegram;

use App\Models\Question;
use App\Models\TelegramDailyPost;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Selects eligible daily-quiz questions for one department.
 *
 * Department routing follows the authoritative curriculum chain:
 * questions.topic_id -> topics.chapter_id -> chapters.course_id
 *   -> course_department pivot -> departments.
 *
 * Eligibility: questions.approved = true (the publication lifecycle column —
 * the questions table has NO is_active column; the original implementation
 * filtered on it and would have failed at runtime).
 *
 * Duplicate avoidance is recency-scoped (configurable window, default 7
 * days) and query-based: exclusion by join instead of loading every historic
 * post's questions into memory.
 */
class DailyQuestionSelectionService
{
    /** How many days of sent-question history to exclude, per department. */
    protected int $recentDays;

    public function __construct(?int $recentDays = null)
    {
        $this->recentDays = max(1, $recentDays ?? (int) config('services.telegram.daily_quiz_recent_days', 7));
    }

    /**
     * Questions that can be shown whole and marked: at least two options, one
     * right answer, and no picture or passage, which a poll cannot show.
     */
    private function onlyComplete($query): void
    {
        $query->has('options', '>=', 2)
            ->whereHas('options', fn ($o) => $o->where('is_correct', true), '=', 1)
            ->whereNull('questions.passage_id')
            ->where(fn ($q) => $q->whereNull('questions.question_image')->orWhere('questions.question_image', ''));
    }

    public function selectQuestions($department, int $count, string $selectionMode = 'blueprint'): Collection
    {
        $cutoff = Carbon::now($department->telegramSetting->timezone ?? config('app.timezone'))
            ->subDays($this->recentDays)
            ->startOfDay();

        // Previously-sent question ids within the recency window (query-based,
        // no collection loading of historic posts).
        $recentlySent = DB::table('telegram_daily_post_questions as tdpq')
            ->join('telegram_daily_posts as tdp', 'tdp.id', '=', 'tdpq.telegram_daily_post_id')
            ->where('tdp.department_id', $department->id)
            ->where('tdp.scheduled_for', '>=', $cutoff)
            ->pluck('tdpq.question_id')
            ->unique();

        // Department scoping via the curriculum chain: question -> topic ->
        // chapter -> course -> course_department pivot -> this department.
        $deptId = $department->id;
        $eligible = Question::query()
            ->select('questions.*')
            ->whereHas('topic.chapter.course.departments', fn ($d) => $d->where('departments.id', $deptId))
            ->where('approved', true)
            ->tap(fn ($q) => $this->onlyComplete($q))
            ->when($recentlySent->isNotEmpty(), fn ($q) => $q->whereNotIn('questions.id', $recentlySent->all()));

        // Rotation: questions this department has NEVER received come first.
        // (Previously anything older than the recency window was back in the
        // random pool, so repeats happened even when unsent questions existed.)
        $everSent = DB::table('telegram_daily_post_questions as tdpq')
            ->join('telegram_daily_posts as tdp', 'tdp.id', '=', 'tdpq.telegram_daily_post_id')
            ->where('tdp.department_id', $department->id)
            ->pluck('tdpq.question_id')
            ->unique();

        $questions = (clone $eligible)
            ->when($everSent->isNotEmpty(), fn ($q) => $q->whereNotIn('questions.id', $everSent->all()))
            ->inRandomOrder()
            ->limit($count)
            ->get();

        // Then questions sent before but outside the recency window, at random.
        if ($questions->count() < $count) {
            $questions = $questions->merge(
                (clone $eligible)
                    ->whereNotIn('questions.id', $questions->pluck('id')->all() ?: [0])
                    ->inRandomOrder()
                    ->limit($count - $questions->count())
                    ->get()
            );
        }

        // Small-pool fallback: top up with recently-sent questions, the ones
        // sent longest ago first, when the fresh pool cannot fill the request.
        if ($questions->count() < $count && $recentlySent->isNotEmpty()) {
            $needed = $count - $questions->count();
            $existing = $questions->pluck('id')->all();

            $lastSent = DB::table('telegram_daily_post_questions as tdpq')
                ->join('telegram_daily_posts as tdp', 'tdp.id', '=', 'tdpq.telegram_daily_post_id')
                ->where('tdp.department_id', $department->id)
                ->groupBy('tdpq.question_id')
                ->select('tdpq.question_id', DB::raw('MAX(tdp.scheduled_for) as last_sent'))
                ->pluck('last_sent', 'tdpq.question_id');

            $fallback = Question::query()
                ->select('questions.*')
                ->whereHas('topic.chapter.course.departments', fn ($d) => $d->where('departments.id', $deptId))
                ->where('approved', true)
                ->tap(fn ($q) => $this->onlyComplete($q))
                ->whereIn('questions.id', $recentlySent->all())
                ->whereNotIn('questions.id', $existing ?: [0])
                ->get()
                ->sortBy(fn ($q) => (string) ($lastSent[$q->id] ?? ''))
                ->take($needed);

            $questions = $questions->merge($fallback);
        }

        if ($questions->isNotEmpty() && $questions->count() < $count) {
            Log::info('Daily quiz: department pool smaller than requested count', [
                'department_id' => $department->id,
                'requested' => $count,
                'selected' => $questions->count(),
            ]);
        }

        return $questions->take($count)->values();
    }
}
