<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Student-owned Bloom insights, scoped to the authenticated student's department.
 * Every answer metric uses the latest valid answer for each distinct question.
 */
class StudentBloomInsightService
{
    public const LEVELS = ['Remember', 'Understand', 'Apply', 'Analyze', 'Evaluate', 'Create'];

    public function __construct(
        protected StudentMasteryInsightService $mastery,
        protected StudentDepartmentQuestionBankScope $departmentScope
    ) {
    }

    public function statusFor(int $available, int $answered, int $correct): string
    {
        if ($available <= 0) return 'No questions yet';
        if ($answered < 10) return 'Not enough data';

        $accuracy = ($correct / max(1, $answered)) * 100;
        if ($accuracy < 50) return 'Needs work';
        if ($accuracy < 70) return 'Fair';
        return 'Good';
    }

    public function accuracyFor(int $answered, int $correct): ?float
    {
        return $answered >= 10 ? round(($correct / max(1, $answered)) * 100, 1) : null;
    }

    public function practiceBalanceFor(int $answered, int $totalAnswered): float
    {
        return $totalAnswered > 0 ? round(($answered / $totalAnswered) * 100, 1) : 0.0;
    }

    /**
     * Backwards-compatible summary used by older consumers.
     */
    public function byBloom(int $studentId): array
    {
        $latest = $this->mastery->latestAnswersForStudent($studentId);
        $out = [];

        foreach ($latest->groupBy(fn ($row) => $row['bloom_level'] ?: 'Unassigned') as $level => $group) {
            $answered = $group->count();
            $correct = $group->where('is_correct', true)->count();
            $out[$level] = [
                'answered' => $answered,
                'correct' => $correct,
                'mastery' => $answered > 0 ? round(($correct / $answered) * 100, 2) : null,
            ];
        }

        return $out;
    }

    /**
     * @return array<string, mixed>
     */
    public function report(int $studentId, ?int $departmentId): array
    {
        $levels = self::LEVELS;
        $available = array_fill_keys($levels, 0);
        $unassignedAvailable = 0;
        $eligibleIds = collect();

        if ($departmentId) {
            $eligible = $this->departmentScope->eligibleForPractice($departmentId);
            $eligibleIds = (clone $eligible)->distinct()->pluck('q.id')->map(fn ($id) => (int) $id);
            $availableRows = (clone $eligible)
                ->selectRaw("CASE WHEN q.bloom_level IS NULL OR TRIM(q.bloom_level) = '' THEN 'Unassigned' ELSE q.bloom_level END AS bloom_level")
                ->selectRaw('COUNT(DISTINCT q.id) AS question_count')
                ->groupBy('bloom_level')
                ->get();

            foreach ($availableRows as $row) {
                if ($row->bloom_level === 'Unassigned') {
                    $unassignedAvailable = (int) $row->question_count;
                } elseif (array_key_exists($row->bloom_level, $available)) {
                    $available[$row->bloom_level] = (int) $row->question_count;
                }
            }
        }

        $eligibleLookup = array_fill_keys($eligibleIds->all(), true);
        $courseIdsByQuestion = collect();
        if ($departmentId) {
            $courseIdsByQuestion = $this->departmentScope->locationsForDepartment($departmentId)
                ->get()
                ->groupBy('question_id')
                ->map(fn (Collection $locations) => $locations->pluck('course_id')->filter()->map(fn ($id) => (int) $id)->unique()->values());
        }

        $latest = $this->mastery->latestAnswersForStudent($studentId)
            ->filter(fn ($answer) => isset($eligibleLookup[(int) ($answer['question_id'] ?? 0)]))
            ->filter(fn ($answer) => in_array($answer['bloom_level'] ?? null, $levels, true))
            ->values();

        $courseIds = $courseIdsByQuestion->flatten()->unique()->values();
        $courseNames = $courseIds->isEmpty()
            ? collect()
            : DB::table('courses')->whereIn('id', $courseIds)->pluck('name', 'id');

        $totalRatedAnswered = $latest->count();
        $results = [];

        foreach ($levels as $level) {
            $group = $latest->where('bloom_level', $level)->values();
            $answered = $group->count();
            $correct = $group->where('is_correct', true)->count();
            $accuracy = $answered > 0 ? round(($correct / $answered) * 100, 1) : null;
            $status = $this->statusFor($available[$level], $answered, $correct);

            $courseBuckets = [];
            foreach ($group as $answer) {
                $questionId = (int) ($answer['question_id'] ?? 0);
                $mappedCourseIds = $courseIdsByQuestion->get($questionId, collect());
                if ($mappedCourseIds->isEmpty()) $mappedCourseIds = collect([0]);
                foreach ($mappedCourseIds as $courseId) {
                    $courseBuckets[(int) $courseId][] = $answer;
                }
            }
            $byCourse = collect($courseBuckets)->map(function (array $courseRows, $courseId) use ($courseNames) {
                $courseAnswers = collect($courseRows);
                $courseAnswered = $courseAnswers->count();
                $courseCorrect = $courseAnswers->where('is_correct', true)->count();

                return [
                    'course_id' => $courseId > 0 ? (int) $courseId : null,
                    'course_name' => $courseNames[$courseId] ?? 'Unassigned course',
                    'answered' => $courseAnswered,
                    'correct' => $courseCorrect,
                    'accuracy' => round(($courseCorrect / max(1, $courseAnswered)) * 100, 1),
                ];
            })->values();

            $missed = $group->filter(fn ($answer) => !($answer['is_correct'] ?? false))
                ->sortByDesc('answered_at')
                ->pluck('question_id')->map(fn ($id) => (int) $id)->take(60)->values();

            $results[$level] = [
                'available' => $available[$level],
                'answered' => $answered,
                'correct' => $correct,
                'accuracy' => $this->accuracyFor($answered, $correct),
                'status' => $status,
                'enough_data' => $answered >= 10,
                'latest_answer_at' => $group->sortByDesc('answered_at')->first()['answered_at'] ?? null,
                'latest_answer_correct' => $group->isEmpty() ? null : (bool) $group->sortByDesc('answered_at')->first()['is_correct'],
                'practice_balance' => $totalRatedAnswered > 0
                    ? round(($answered / $totalRatedAnswered) * 100, 1)
                    : 0,
                'by_course' => $byCourse,
                'missed_question_ids' => $missed,
            ];
        }

        $trend = $latest->groupBy(function ($answer) {
            $date = $answer['answered_at'] ?? null;
            return $date ? \Illuminate\Support\Carbon::parse($date)->format('Y-m') : null;
        })->filter(fn ($group, $month) => $month !== null)
            ->map(function (Collection $monthAnswers, $month) use ($levels) {
                $row = ['month' => $month];
                foreach ($levels as $level) {
                    $group = $monthAnswers->where('bloom_level', $level);
                    $row[$level] = $group->isEmpty()
                        ? null
                        : round(($group->where('is_correct', true)->count() / $group->count()) * 100, 1);
                }
                return $row;
            })->sortKeys()->values();

        return [
            'levels' => $results,
            'monthly_trend' => $trend,
            'unassigned_available' => $unassignedAvailable,
            'unassigned_note' => $unassignedAvailable > 0
                ? $unassignedAvailable . ' available questions have no Bloom level and are excluded from these insights.'
                : null,
            'minimum_answers_for_status' => 10,
            'department_id' => $departmentId,
        ];
    }
}
