<?php

namespace App\Services;

use App\Models\StudyPlanTask;
use App\Services\StudentMasteryInsightService;
use App\Services\StudentMistakeInsightService;
use App\Services\StudentReadinessInsightService;
use Illuminate\Support\Collection;

/**
 * Produces up to 3 prioritised next actions for a student.
 */
class StudentRecommendationInsightService
{
    protected StudentMasteryInsightService $mastery;
    protected StudentMistakeInsightService $mistakes;
    protected StudentReadinessInsightService $readiness;

    public function __construct(
        StudentMasteryInsightService $mastery,
        StudentMistakeInsightService $mistakes,
        StudentReadinessInsightService $readiness
    ) {
        $this->mastery = $mastery;
        $this->mistakes = $mistakes;
        $this->readiness = $readiness;
    }

    /**
     * @return array<int, array{priority:int,type:string,reason:string,evidence:mixed,action:string}>
     */
    public function topActions(int $studentId): array
    {
        $actions = [];

        // 1. Overdue study plan tasks
        $overdue = StudyPlanTask::query()
            ->whereHas('studyPlan', fn ($q) => $q->where('student_id', $studentId))
            ->whereIn('status', ['pending', 'in_progress', 'missed'])
            ->whereDate('scheduled_date', '<', now()->toDateString())
            ->orderBy('scheduled_date')
            ->first();
        if ($overdue) {
            $actions[] = [
                'priority' => 1,
                'type' => 'overdue_task',
                'reason' => 'You have an overdue study task.',
                'evidence' => ['task_id' => $overdue->id, 'title' => $overdue->title],
                'action' => 'Complete the overdue task',
            ];
        }

        // 2. Repeated mistakes
        $repeated = $this->mistakes->repeatedMistakeQuestionIds($studentId);
        if ($repeated->isNotEmpty() && count($actions) < 3) {
            $actions[] = [
                'priority' => 2,
                'type' => 'repeated_mistake',
                'reason' => 'You have questions you have missed more than once.',
                'evidence' => ['question_ids' => $repeated->keys()->values()->all(), 'count' => $repeated->count()],
                'action' => 'Retry these questions',
            ];
        }

        // 3. Forgotten topics
        $forgotten = $this->mistakes->forgottenTopicIds($studentId);
        if ($forgotten->isNotEmpty() && count($actions) < 3) {
            $actions[] = [
                'priority' => 3,
                'type' => 'forgotten_topic',
                'reason' => 'You have not practiced these topics for 14 days or more.',
                'evidence' => ['topic_ids' => $forgotten->values()->all()],
                'action' => 'Revise these topics',
            ];
        }

        // 4. Heavily weighted weak topic (top 3 topics by (1-mastery)*weight)
        $r = $this->readiness->readinessForStudent($studentId);
        if ($r['available'] && count($actions) < 3) {
            $weakWeighted = collect($r['courses'])
                ->map(function ($c) {
                    $mastery = $c['mastery'] !== null ? (float) $c['mastery'] : 0.0;
                    return array_merge($c, ['priority_score' => (1 - $mastery / 100) * (float) $c['weight']]);
                })
                ->sortByDesc('priority_score')
                ->first();
            if ($weakWeighted && $weakWeighted['priority_score'] > 0) {
                $actions[] = [
                    'priority' => 4,
                    'type' => 'weak_weighted_topic',
                    'reason' => 'A high-weight course has low mastery.',
                    'evidence' => ['course_id' => $weakWeighted['course_id'], 'mastery' => $weakWeighted['mastery'], 'weight' => $weakWeighted['weight']],
                    'action' => 'Practice this course',
                ];
            }
        }

        // Trim to 3
        usort($actions, fn ($a, $b) => $a['priority'] <=> $b['priority']);
        return array_slice($actions, 0, (int) config('insights.thresholds.max_recommendations', 3));
    }
}
