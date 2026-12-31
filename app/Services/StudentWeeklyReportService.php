<?php

namespace App\Services;

use App\Models\StudentWeeklyReport;
use App\Models\ExamAttempt;
use App\Jobs\GenerateStudentWeeklyReportJob;
use App\Models\StudentWeeklyReportQuestion;
use App\Services\Performance\WeeklyPerformanceReportCalculator;
use Illuminate\Support\Facades\DB;
use App\Models\StudyPlanTask;
use App\Services\Analytics\ValidAnswers;
use App\Services\StudentMasteryInsightService;
use App\Services\StudentCoverageInsightService;
use App\Services\StudentReadinessInsightService;
use App\Services\StudentMistakeInsightService;
use App\Services\StudentRecommendationInsightService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class StudentWeeklyReportService
{
    private const MIN_COURSE_ANSWERS = 5;
    private const MIN_FOR_TREND = 10;

    /** @var array<int, int> */
    private array $failures = [];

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
        if ($existing && $existing->generation_status === 'completed') {
            return $existing;
        }
        if ($existing) {
            $existing->update(['generation_status' => 'generating', 'generation_error' => null]);
        }

        $payload = $this->buildPayload($studentId, $periodStart, $periodEnd);
        $performance = app(WeeklyPerformanceReportCalculator::class)
            ->calculate($studentId, $periodStart, $periodEnd);
        $startUtc = $periodStart->copy()->timezone($this->tz())->startOfDay()->utc();
        $endUtc = $periodEnd->copy()->timezone($this->tz())->endOfDay()->utc();
        $practice = app(ValidAnswers::class)->quizActivity($studentId, $startUtc, $endUtc);
        $studyQuizAnswers = DB::table('study_quiz_answers as answer')
            ->join('study_quizzes as quiz', 'quiz.id', '=', 'answer.study_quiz_id')
            ->where('quiz.student_id', $studentId)
            ->whereBetween('answer.created_at', [$startUtc->toDateTimeString(), $endUtc->toDateTimeString()])
            ->get(['answer.is_correct', 'answer.time_taken_seconds']);
        $standaloneAnswered = $practice->count();
        $studyPlanAnswered = $studyQuizAnswers->count();
        $practiceAnswered = $standaloneAnswered + $studyPlanAnswered;
        $practiceCorrect = $practice->where('is_correct', true)->count()
            + $studyQuizAnswers->where('is_correct', true)->count();
        $performance['practice_activity'] = [
            'questions_answered' => $practiceAnswered,
            'correct' => $practiceCorrect,
            'incorrect' => $practiceAnswered - $practiceCorrect,
            'accuracy' => $practiceAnswered > 0 ? round($practiceCorrect / $practiceAnswered * 100, 2) : null,
            'standalone_quiz_questions_answered' => $standaloneAnswered,
            'study_plan_quiz_questions_answered' => $studyPlanAnswered,
            'recorded_answer_seconds' => (int) $practice->sum('time_taken_seconds') + (int) $studyQuizAnswers->sum('time_taken_seconds'),
            'percentile_included' => false,
            'note' => 'Standalone and study-plan quiz activity is reported separately and is not included in formal exam scores or percentiles.',
        ];
        $performance['summary']['practice_answer_seconds'] = $performance['practice_activity']['recorded_answer_seconds'];
        $performance['summary']['total_study_seconds'] = (int) ($performance['summary']['active_seconds'] ?? 0)
            + (int) ($performance['summary']['study_session_seconds'] ?? 0)
            + (int) $performance['practice_activity']['recorded_answer_seconds'];
        $appendix = $performance['question_appendix'] ?? [];
        unset($performance['question_appendix']);
        $payload['performance_report'] = $performance;

        return DB::transaction(function () use ($studentId, $periodStart, $periodEnd, $payload, $performance, $appendix) {
            $report = StudentWeeklyReport::query()
                ->where('student_id', $studentId)
                ->where('period_start', $periodStart->toDateString())
                ->lockForUpdate()
                ->first();

            $attributes = [
                'period_end' => $periodEnd->toDateString(),
                'payload' => $payload,
                'generated_at' => now(),
                'generation_status' => 'completed',
                'generation_error' => null,
                'pdf_path' => null,
                'pdf_status' => 'pending',
                'pdf_generated_at' => null,
                'calculation_version' => 'weekly-performance-v1',
            ];

            if ($report) {
                $report->update($attributes);
                $report->questions()->delete();
            } else {
                $report = StudentWeeklyReport::create(array_merge($attributes, [
                    'student_id' => $studentId,
                    'period_start' => $periodStart->toDateString(),
                ]));
            }

            foreach ($appendix as $row) {
                StudentWeeklyReportQuestion::create([
                    'weekly_report_id' => $report->id,
                    'attempt_id' => $row['attempt_id'],
                    'question_id' => $row['question_id'],
                    'question_order' => $row['question_order'],
                    'exam_name' => $row['exam_name'],
                    'attempted_at' => $row['attempted_at'],
                    'result' => $row['result'],
                    'time_spent_seconds' => $row['time_spent_seconds'],
                    'tags' => $row['tags'],
                    'question_snapshot' => $row['question_snapshot'] ?? ['question_text' => $row['question_text']],
                ]);
            }

            return $report;
        });
    }

    protected function buildPayload(int $studentId, Carbon $periodStart, Carbon $periodEnd): array
    {
        $tz = $this->tz();
        $startUtc = $periodStart->copy()->timezone($tz)->startOfDay()->timezone('UTC');
        $endUtc = $periodEnd->copy()->timezone($tz)->endOfDay()->timezone('UTC');

        $answers = app(ValidAnswers::class);
        $graded = $answers->forStudent($studentId, $startUtc, $endUtc);
        $all = $graded->concat($answers->quizActivity($studentId, $startUtc, $endUtc));

        $attempted = $all->count();
        $correct = $all->where('is_correct', true)->count();
        $incorrect = $attempted - $correct;
        $accuracy = $attempted > 0 ? round(($correct / $attempted) * 100, 2) : null;
        $studySeconds = (int) $all->sum('time_taken_seconds');
        $activeDays = $all->map(fn ($r) => $r->answered_at->copy()->timezone($tz)->toDateString())->unique()->count();

        // Strongest and weakest course, only among courses with enough answers.
        $courses = $graded->whereNotNull('course_id')->groupBy('course_id')
            ->filter(fn ($group) => $group->count() >= self::MIN_COURSE_ANSWERS)
            ->map(fn ($group) => $group->where('is_correct', true)->count() / $group->count());
        $strongestCourse = $courses->isNotEmpty() ? $courses->sortDesc()->keys()->first() : null;
        $weakestCourse = $courses->count() > 1 ? $courses->sort()->keys()->first() : null;

        // Weakest topics (bottom 3 by accuracy, min 3 answers)
        $byTopic = $graded->whereNotNull('topic_id')->groupBy('topic_id');
        $topicStats = [];
        foreach ($byTopic as $topicId => $group) {
            $c = $group->count();
            if ($c < 3) continue;
            $corr = $group->where('is_correct', true)->count();
            $topicStats[$topicId] = $c > 0 ? round(($corr / $c) * 100, 2) : 0.0;
        }
        asort($topicStats);
        $weakestTopics = array_slice(array_keys($topicStats), 0, 3);

        // Repeated mistakes attempted this period
        $repeated = $this->mistakes->repeatedMistakeQuestionIds($studentId);
        $repeatedThisPeriod = $repeated->keys()->intersect($graded->pluck('question_id'))->values()->all();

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
        $prevAttempted = (int) ($prevReport->payload['questions_attempted'] ?? 0);
        // A change means nothing when either week had only a few answers.
        $comparable = $prevAccuracy !== null && $accuracy !== null && min($attempted, $prevAttempted) >= self::MIN_FOR_TREND;
        $improvement = $comparable ? round($accuracy - (float) $prevAccuracy, 2) : null;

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
            'calculation_version' => ValidAnswers::CALCULATION_VERSION,
            'enough_activity' => $attempted >= self::MIN_FOR_TREND,
            'topics_to_revise' => $this->mistakes->topicsToRevise($studentId)->take(5)->all(),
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
     * Queue one unique report job per active student and reporting week.
     */
    public function dispatchForAll(Carbon $periodStart, Carbon $periodEnd): int
    {
        $tz = $this->tz();
        $startUtc = $periodStart->copy()->timezone($tz)->startOfDay()->utc();
        $endUtc = $periodEnd->copy()->timezone($tz)->endOfDay()->utc();

        $studentIds = app(ValidAnswers::class)->activeStudentIds($startUtc, $endUtc)
            ->merge(ExamAttempt::query()
                ->where('status', 'completed')
                ->whereRaw('COALESCE(completed_at, end_time, updated_at) BETWEEN ? AND ?', [
                    $startUtc->toDateTimeString(), $endUtc->toDateTimeString(),
                ])
                ->distinct()->pluck('user_id'))
            ->merge(DB::table('study_quiz_answers as answer')
                ->join('study_quizzes as quiz', 'quiz.id', '=', 'answer.study_quiz_id')
                ->whereBetween('answer.created_at', [$startUtc->toDateTimeString(), $endUtc->toDateTimeString()])
                ->distinct()->pluck('quiz.student_id'))
            ->filter()->map(fn ($id) => (int) $id)->unique()->values();

        foreach ($studentIds as $studentId) {
            $report = StudentWeeklyReport::query()->firstOrCreate(
                ['student_id' => $studentId, 'period_start' => $periodStart->toDateString()],
                [
                    'period_end' => $periodEnd->toDateString(),
                    'payload' => [],
                    'generation_status' => 'queued',
                    'pdf_status' => 'pending',
                ]
            );

            if ($report->generation_status === 'completed') {
                continue;
            }

            $report->update([
                'period_end' => $periodEnd->toDateString(),
                'generation_status' => 'queued',
                'generation_error' => null,
            ]);

            GenerateStudentWeeklyReportJob::dispatch(
                $studentId,
                $periodStart->toDateString(),
                $periodEnd->toDateString()
            );
        }

        return $studentIds->count();
    }

    /**
     * Generate reports for all students active in the period.
     */
    public function generateForAll(Carbon $periodStart, Carbon $periodEnd): int
    {
        $this->failures = [];
        $count = 0;
        foreach (app(ValidAnswers::class)->activeStudentIds($periodStart, $periodEnd) as $studentId) {
            try {
                $this->generateForStudent($studentId, $periodStart, $periodEnd);
                $count++;
            } catch (\Throwable $e) {
                // One student's problem must not stop the others, but it must be seen.
                $this->failures[] = $studentId;
                Log::error('Weekly report failed', ['student_id' => $studentId, 'error' => $e->getMessage()]);
            }
        }

        return $count;
    }

    /** @return array<int, int> students whose report failed in the last generateForAll */
    public function failures(): array
    {
        return $this->failures;
    }
}
