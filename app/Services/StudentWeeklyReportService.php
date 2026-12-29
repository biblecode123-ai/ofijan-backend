<?php

namespace App\Services;

use App\Models\StudentAnswer;
use App\Models\StandaloneQuizAnswer;
use App\Models\StudentWeeklyReport;
use App\Models\StudyPlanTask;
use App\Services\StudentMasteryInsightService;
use App\Services\StudentCoverageInsightService;
use App\Services\StudentReadinessInsightService;
use App\Services\StudentMistakeInsightService;
use App\Services\StudentRecommendationInsightService;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class StudentWeeklyReportService
{
    protected StudentMasteryInsightService $mastery;
    protected StudentCoverageInsightService $coverage;
    protected StudentReadinessInsightService $readiness;
    protected StudentMistakeInsightService $mistakes;
    protected StudentRecommendationInsightService $recommendations;

    public function __construct(
        StudentMasteryInsightService $mastery,
        StudentCoverageInsightService $coverage,
        StudentReadinessInsightService $readiness,
        StudentMistakeInsightService $mistakes,
        StudentRecommendationInsightService $recommendations
    ) {
        $this->mastery = $mastery;
        $this->coverage = $coverage;
        $this->readiness = $readiness;
        $this->mistakes = $mistakes;
        $this->recommendations = $recommendations;
    }

    protected function tz(): string
    {
        return (string) config('insights.timezone', 'Africa/Addis_Ababa');
    }

    /**
     * Monday..Sunday period containing the given date.
     * @return array{0:Carbon,1:Carbon}
     */
    public function periodFor(Carbon $date): array
    {
        $tz = $this->tz();
        $d = $date->copy()->timezone($tz);
        $start = $d->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $end = $start->copy()->addDays(6)->endOfDay();
        return [$start, $end];
    }

    /**
     * Generate (or return existing) weekly report snapshot for a student/period.
     */
    public function generateForStudent(int $studentId, Carbon $periodStart, Carbon $periodEnd): StudentWeeklyReport
    {
        $existing = StudentWeeklyReport::query()
            ->where('student_id', $studentId)
            ->where('period_start', $periodStart->toDateString())
            ->first();
        if ($existing) {
            return $existing;
        }

        $payload = $this->buildPayload($studentId, $periodStart, $periodEnd);

        return StudentWeeklyReport::create([
            'student_id' => $studentId,
            'period_start' => $periodStart->toDateString(),
            'period_end' => $periodEnd->toDateString(),
            'payload' => $payload,
            'generated_at' => now(),
        ]);
    }

    protected function buildPayload(int $studentId, Carbon $periodStart, Carbon $periodEnd): array
    {
        $tz = $this->tz();
        $startUtc = $periodStart->copy()->timezone($tz)->startOfDay()->timezone('UTC');
        $endUtc = $periodEnd->copy()->timezone($tz)->endOfDay()->timezone('UTC');

        // Collect answer rows in period from both pipelines
        $exam = StudentAnswer::query()
            ->whereHas('attempt', fn ($q) => $q->where('user_id', $studentId))
            ->whereBetween('answered_at', [$startUtc, $endUtc])
            ->with('question:id,course_id,topic_id')
            ->get();

        $standalone = StandaloneQuizAnswer::query()
            ->whereHas('attempt', fn ($q) => $q->where('user_id', $studentId))
            ->whereBetween('answered_at', [$startUtc, $endUtc])
            ->with('question:id,course_id,topic_id')
            ->get();

        $all = $exam->concat($standalone);

        $attempted = $all->count();
        $correct = $all->where('is_correct', true)->count();
        $incorrect = $attempted - $correct;
        $accuracy = $attempted > 0 ? round(($correct / $attempted) * 100, 2) : 0.0;
        $studySeconds = (int) $all->sum('time_taken_seconds');

        $activeDays = $all->map(fn ($r) => $r->answered_at ? $r->answered_at->timezone($tz)->toDateString() : null)
            ->filter()->unique()->count();

        // Strongest / weakest course
        $byCourse = $all->groupBy(fn ($r) => $r->question?->course_id);
        $courseStats = [];
        foreach ($byCourse as $courseId => $group) {
            if ($courseId === null) continue;
            $c = $group->count();
            $corr = $group->where('is_correct', true)->count();
            $courseStats[$courseId] = [
                'answered' => $c,
                'accuracy' => $c > 0 ? round(($corr / $c) * 100, 2) : 0.0,
            ];
        }
        $strongestCourse = null;
        $weakestCourse = null;
        if (! empty($courseStats)) {
            arsort($courseStats);
            $strongestCourse = array_key_first($courseStats);
            asort($courseStats);
            $weakestCourse = array_key_first($courseStats);
        }

        // Weakest topics (bottom 3 by accuracy, min 3 answers)
        $byTopic = $all->groupBy(fn ($r) => $r->question?->topic_id);
        $topicStats = [];
        foreach ($byTopic as $topicId => $group) {
            if ($topicId === null) continue;
            $c = $group->count();
            if ($c < 3) continue;
            $corr = $group->where('is_correct', true)->count();
            $topicStats[$topicId] = $c > 0 ? round(($corr / $c) * 100, 2) : 0.0;
        }
        asort($topicStats);
        $weakestTopics = array_slice(array_keys($topicStats), 0, 3, true);

        // Repeated mistakes attempted this period
        $repeated = $this->mistakes->repeatedMistakeQuestionIds($studentId);
        $repeatedThisPeriod = $repeated->keys()->intersect($all->pluck('question_id'))->values()->all();

        // Coverage + readiness (current)
        $coverage = $this->coverage->coverageForStudent($studentId);
        $readiness = $this->readiness->readinessForStudent($studentId);

        // Plan completion in period
        $planTasks = StudyPlanTask::query()
            ->whereHas('studyPlan', fn ($q) => $q->where('student_id', $studentId))
            ->whereBetween('scheduled_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->get();
        $planTotal = $planTasks->count();
        $planDone = $planTasks->where('status', 'completed')->count();

        // Previous period comparison
        $prevStart = $periodStart->copy()->subWeek();
        $prevEnd = $periodEnd->copy()->subWeek();
        $prevReport = StudentWeeklyReport::query()
            ->where('student_id', $studentId)
            ->where('period_start', $prevStart->toDateString())
            ->first();
        $prevAccuracy = $prevReport ? ($prevReport->payload['accuracy'] ?? null) : null;
        $improvement = ($prevAccuracy !== null) ? round($accuracy - (float) $prevAccuracy, 2) : null;

        // Achievements (basic)
        $achievements = [];
        if ($attempted >= 100) $achievements[] = '100 questions attempted';
        if ($activeDays >= 5) $achievements[] = 'Studied 5+ days';
        if ($accuracy >= 80 && $attempted >= 10) $achievements[] = 'High accuracy week';

        $recommendations = $this->recommendations->topActions($studentId);
        $nextAction = ! empty($recommendations) ? $recommendations[0]['action'] : 'Take a quiz';

        return [
            'period_start' => $periodStart->toDateString(),
            'period_end' => $periodEnd->toDateString(),
            'questions_attempted' => $attempted,
            'correct' => $correct,
            'incorrect' => $incorrect,
            'accuracy' => $accuracy,
            'study_time_seconds' => $studySeconds,
            'active_days' => $activeDays,
            'improvement_vs_previous' => $improvement,
            'strongest_course_id' => $strongestCourse,
            'weakest_course_id' => $weakestCourse,
            'weakest_topic_ids' => $weakestTopics,
            'repeated_mistake_question_ids' => $repeatedThisPeriod,
            'coverage' => $coverage['coverage'] ?? null,
            'readiness' => $readiness['readiness'] ?? null,
            'plan_tasks_total' => $planTotal,
            'plan_tasks_done' => $planDone,
            'achievements' => $achievements,
            'recommendations' => $recommendations,
            'next_action' => $nextAction,
        ];
    }

    /**
     * Generate reports for all students active in the period.
     */
    public function generateForAll(Carbon $periodStart, Carbon $periodEnd): int
    {
        $studentIds = StudentAnswer::query()
            ->join('exam_attempts', 'exam_attempts.id', '=', 'student_answers.attempt_id')
            ->whereBetween('student_answers.answered_at', [$periodStart->copy()->timezone('UTC'), $periodEnd->copy()->timezone('UTC')])
            ->distinct()->pluck('exam_attempts.user_id')
            ->merge(
                StandaloneQuizAnswer::query()
                    ->join('standalone_quiz_attempts', 'standalone_quiz_attempts.id', '=', 'standalone_quiz_answers.attempt_id')
                    ->whereBetween('standalone_quiz_answers.answered_at', [$periodStart->copy()->timezone('UTC'), $periodEnd->copy()->timezone('UTC')])
                    ->distinct()->pluck('standalone_quiz_attempts.user_id')
            )
            ->unique()->values();

        $count = 0;
        foreach ($studentIds as $sid) {
            try {
                $this->generateForStudent((int) $sid, $periodStart, $periodEnd);
                $count++;
            } catch (\Throwable $e) {
                // skip
            }
        }
        return $count;
    }
}
