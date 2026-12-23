<?php

namespace App\Services;

use App\Models\StudentMasteryProfile;
use App\Models\StudentTopicPerformance;
use App\Models\StudyQuiz;
use App\Models\StudySession;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class StudentAnalyticsService
{
    private const MIN_TOPIC_EVIDENCE = 5;
    private const WEAK_MASTERY_THRESHOLD = 65;
    private const STRONG_MASTERY_THRESHOLD = 80;

    /**
     * Get comprehensive analytics for a student.
     */
    public function getStudentAnalytics(int $studentId): array
    {
        return [
            'quiz_summary' => $this->getQuizSummary($studentId),
            'study_summary' => $this->getStudySummary($studentId),
            'topic_mastery' => $this->getTopicMasterySummary($studentId),
            'weak_areas' => $this->getWeakAreas($studentId),
            'strong_areas' => $this->getStrongAreas($studentId),
            'study_streak' => $this->getStudyStreak($studentId),
            'weekly_activity' => $this->getWeeklyActivity($studentId),
            'recent_quizzes' => $this->getRecentQuizzes($studentId, 5),
            'improvement_trend' => $this->getImprovementTrend($studentId),
        ];
    }

    /**
     * Get quiz summary stats.
     */
    public function getQuizSummary(int $studentId): array
    {
        $quizzes = StudyQuiz::where('student_id', $studentId)
            ->where('status', 'completed')
            ->get();

        $totalQuizzes = $quizzes->count();
        $totalQuestions = $quizzes->sum('size');
        $totalCorrect = $quizzes->sum('score');
        $averageScore = $totalQuestions > 0 ? round(($totalCorrect / $totalQuestions) * 100, 2) : 0;

        return [
            'total_quizzes' => $totalQuizzes,
            'total_questions_attempted' => $totalQuestions,
            'total_correct' => $totalCorrect,
            'average_score' => $averageScore,
            'best_score' => $quizzes->max('score'),
            'worst_score' => $quizzes->min('score'),
        ];
    }

    /**
     * Get study session summary.
     */
    public function getStudySummary(int $studentId): array
    {
        $sessions = StudySession::where('user_id', $studentId)
            ->get(['started_at', 'ended_at', 'active_seconds']);

        $totalSessions = $sessions->count();
        $totalActiveSeconds = (int) $sessions->sum(function ($session) {
            if ((int) $session->active_seconds > 0) {
                return (int) $session->active_seconds;
            }

            // Older sessions may not have active-time tracking. Use elapsed
            // time only for completed sessions as a documented fallback.
            if ($session->started_at && $session->ended_at) {
                return max(0, $session->started_at->diffInSeconds($session->ended_at));
            }

            return 0;
        });

        $totalMinutes = round($totalActiveSeconds / 60, 1);

        return [
            'total_sessions' => $totalSessions,
            'total_minutes' => $totalMinutes,
            'total_hours' => round($totalActiveSeconds / 3600, 2),
            'avg_session_minutes' => $totalSessions > 0
                ? round(($totalActiveSeconds / 60) / $totalSessions, 1)
                : 0,
        ];
    }

    /**
     * Get topic mastery summary.
     */
    public function getTopicMasterySummary(int $studentId): array
    {
        $performances = StudentTopicPerformance::where('student_id', $studentId)
            ->where('total_questions', '>', 0)
            ->get();

        if ($performances->isEmpty()) {
            return ['average_mastery' => 0, 'topics_attempted' => 0, 'breakdown' => []];
        }

        $breakdown = $performances->map(fn($p) => [
            'topic_id' => $p->topic_id,
            'topic_name' => $p->topic?->topic_name ?? $p->topic?->name,
            'total_questions' => $p->total_questions,
            'correct_answers' => $p->correct_answers,
            'mastery_score' => $p->total_questions > 0
                ? round(($p->correct_answers / $p->total_questions) * 100, 2)
                : 0,
        ])->toArray();

        // Overall mastery is weighted by actual question volume. A topic
        // with two questions must not count as much as a topic with fifty.
        $totalQuestions = (int) $performances->sum('total_questions');
        $totalCorrect = (int) $performances->sum('correct_answers');
        $averageMastery = $totalQuestions > 0
            ? ($totalCorrect / $totalQuestions) * 100
            : 0;

        return [
            'average_mastery' => round($averageMastery, 2),
            'topics_attempted' => $performances->count(),
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Get weak areas (topics below 50% mastery).
     */
    public function getWeakAreas(int $studentId): array
    {
        return StudentTopicPerformance::where('student_id', $studentId)
            ->where('total_questions', '>=', self::MIN_TOPIC_EVIDENCE)
            ->get()
            ->filter(fn ($performance) =>
                ($performance->correct_answers / max(1, $performance->total_questions)) * 100
                    < self::WEAK_MASTERY_THRESHOLD
            )
            ->map(fn ($performance) => [
                'topic_id' => $performance->topic_id,
                'topic_name' => $performance->topic?->topic_name ?? $performance->topic?->name,
                'mastery_score' => round(($performance->correct_answers / max(1, $performance->total_questions)) * 100, 2),
                'total_questions' => $performance->total_questions,
                'wrong_answers' => $performance->wrong_answers,
            ])
            ->sortBy('mastery_score')
            ->values()
            ->toArray();
    }

    /**
     * Get strong areas (topics above 80% mastery).
     */
    public function getStrongAreas(int $studentId): array
    {
        return StudentTopicPerformance::where('student_id', $studentId)
            ->where('total_questions', '>=', self::MIN_TOPIC_EVIDENCE)
            ->get()
            ->filter(fn ($performance) =>
                ($performance->correct_answers / max(1, $performance->total_questions)) * 100
                    >= self::STRONG_MASTERY_THRESHOLD
            )
            ->map(fn ($performance) => [
                'topic_id' => $performance->topic_id,
                'topic_name' => $performance->topic?->topic_name ?? $performance->topic?->name,
                'mastery_score' => round(($performance->correct_answers / max(1, $performance->total_questions)) * 100, 2),
                'total_questions' => $performance->total_questions,
                'correct_answers' => $performance->correct_answers,
            ])
            ->sortByDesc('mastery_score')
            ->values()
            ->toArray();
    }

    /**
     * Get current study streak (consecutive days with study activity).
     */
    public function getStudyStreak(int $studentId): array
    {
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $dates = StudySession::where('user_id', $studentId)
            ->whereNotNull('started_at')
            ->selectRaw('DATE(started_at) as study_date')
            ->distinct()
            ->orderBy('study_date')
            ->pluck('study_date')
            ->map(fn ($value) => Carbon::parse($value, $timezone)->toDateString())
            ->values();

        if ($dates->isEmpty()) {
            return ['current_streak' => 0, 'longest_streak' => 0];
        }

        $today = Carbon::now($timezone)->startOfDay();
        $latestDate = Carbon::parse($dates->last(), $timezone)->startOfDay();
        $currentStreak = 0;

        // A streak remains current when the latest activity was today or
        // yesterday. Requiring activity today incorrectly reset students'
        // streaks before they had a chance to study that day.
        if ($latestDate->greaterThanOrEqualTo($today->copy()->subDay())) {
            $expectedDate = $latestDate->copy();
            foreach ($dates->reverse() as $date) {
                $activityDate = Carbon::parse($date, $timezone)->startOfDay();
                if ($activityDate->equalTo($expectedDate)) {
                    $currentStreak++;
                    $expectedDate->subDay();
                } elseif ($activityDate->lessThan($expectedDate)) {
                    break;
                }
            }
        }

        $longestStreak = 0;
        $streak = 0;
        $previousDate = null;
        foreach ($dates as $date) {
            $activityDate = Carbon::parse($date, $timezone)->startOfDay();
            if ($previousDate && $previousDate->diffInDays($activityDate) === 1) {
                $streak++;
            } else {
                $streak = 1;
            }
            $longestStreak = max($longestStreak, $streak);
            $previousDate = $activityDate;
        }

        return [
            'current_streak' => $currentStreak,
            'longest_streak' => $longestStreak,
        ];
    }

    /**
     * Get activity for the last 7 days.
     */
    public function getWeeklyActivity(int $studentId): array
    {
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $today = Carbon::now($timezone)->startOfDay();
        $start = $today->copy()->subDays(6);
        $end = $today->copy()->endOfDay();

        // Fetch the week's sessions once, then group them in memory. The old
        // implementation issued two queries per day (14 queries per student).
        $sessions = StudySession::where('user_id', $studentId)
            ->whereBetween('started_at', [$start, $end])
            ->get(['started_at', 'ended_at', 'active_seconds'])
            ->groupBy(fn ($session) => Carbon::parse($session->started_at, $timezone)->toDateString());

        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $daySessions = $sessions->get($date->toDateString(), collect());
            $activeSeconds = (int) $daySessions->sum(function ($session) {
                if ((int) $session->active_seconds > 0) {
                    return (int) $session->active_seconds;
                }
                if ($session->started_at && $session->ended_at) {
                    return max(0, $session->started_at->diffInSeconds($session->ended_at));
                }
                return 0;
            });

            $days[] = [
                'date' => $date->toDateString(),
                'sessions' => $daySessions->count(),
                'minutes' => round($activeSeconds / 60, 1),
            ];
        }

        return $days;
    }

    /**
     * Get recent quizzes.
     */
    public function getRecentQuizzes(int $studentId, int $limit = 5): array
    {
        return StudyQuiz::where('student_id', $studentId)
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(fn($q) => [
                'id' => $q->id,
                'score' => $q->score,
                'total' => $q->size,
                'percentage' => $q->size > 0 ? round(($q->score / $q->size) * 100, 2) : 0,
                'created_at' => $q->created_at,
            ])
            ->toArray();
    }

    /**
     * Get improvement trend: weekly average scores over the last 8 weeks.
     */
    public function getImprovementTrend(int $studentId): array
    {
        $weeks = [];
        for ($i = 7; $i >= 0; $i--) {
            $weekStart = Carbon::now()->subWeeks($i)->startOfWeek();
            $weekEnd = Carbon::now()->subWeeks($i)->endOfWeek();

            $weekQuizzes = StudyQuiz::where('student_id', $studentId)
                ->where('status', 'completed')
                ->whereBetween('created_at', [$weekStart, $weekEnd])
                ->get();

            $avgScore = 0;
            if ($weekQuizzes->isNotEmpty()) {
                $avgScore = $weekQuizzes->avg(fn($q) => $q->size > 0 ? ($q->score / $q->size) * 100 : 0);
            }

            $weeks[] = [
                'week_start' => $weekStart->toDateString(),
                'quizzes_taken' => $weekQuizzes->count(),
                'average_score' => round($avgScore, 2),
            ];
        }

        return $weeks;
    }
}
