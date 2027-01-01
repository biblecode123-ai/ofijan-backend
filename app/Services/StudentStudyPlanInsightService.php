<?php

namespace App\Services;

use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Models\User;
use Carbon\Carbon;

class StudentStudyPlanInsightService
{
    protected function timezone(): string
    {
        return (string) config('insights.timezone', config('study_plan.timezone', 'Africa/Addis_Ababa'));
    }

    protected function activePlan(int $studentId, ?int $planId = null): ?StudyPlan
    {
        $query = StudyPlan::query()->where('student_id', $studentId);
        if ($planId !== null) {
            $query->where('id', $planId);
        } else {
            $query->where('status', 'active')->orderByDesc('id');
        }
        return $query->first();
    }

    public function planProgress(int $studentId, ?int $planId = null): array
    {
        $plan = $this->activePlan($studentId, $planId);
        if (! $plan) {
            return ['available' => false, 'reason' => 'No study plan found', 'plan_id' => null];
        }

        $tz = $this->timezone();
        $now = Carbon::now($tz)->startOfDay();
        $tasks = $plan->tasks()->get();

        $total = $tasks->count();
        $completed = $tasks->where('status', 'completed')->count();
        $pending = $tasks->where('status', 'pending')->count();
        $inProgress = $tasks->where('status', 'in_progress')->count();
        $missed = $tasks->where('status', 'missed')->count();
        $skipped = $tasks->where('status', 'skipped')->count();

        $completionPercentage = $total > 0 ? round(($completed / $total) * 100, 2) : 0.0;

        // Overdue = pending/in_progress with scheduled_date < today
        $overdue = $tasks->filter(function ($t) use ($now) {
            if (! in_array($t->status, ['pending', 'in_progress'], true)) return false;
            if (! $t->scheduled_date) return false;
            return Carbon::parse($t->scheduled_date->format('Y-m-d'), $this->timezone())->lt($now);
        })->count();

        // Expected completed by today (tasks scheduled <= today)
        $expectedByToday = $tasks->filter(function ($t) use ($now) {
            if (! $t->scheduled_date) return false;
            if (in_array($t->status, ['skipped', 'unscheduled'], true)) return false;
            return Carbon::parse($t->scheduled_date->format('Y-m-d'), $this->timezone())->lte($now);
        })->count();
        $aheadOrBehindDays = $completed - $expectedByToday;

        // Daily target: remaining planned minutes / days left
        $daysLeft = null;
        if ($plan->exam_date) {
            $examDate = Carbon::parse($plan->exam_date->format('Y-m-d'), $tz)->startOfDay();
            $daysLeft = max(1, (int) $now->diffInDays($examDate, false));
            if ($daysLeft < 1) $daysLeft = 1;
        }
        $remainingMinutes = (int) $tasks->whereIn('status', ['pending', 'in_progress', 'missed', 'unscheduled'])->sum('planned_minutes');
        $dailyTargetMinutes = $daysLeft ? (int) ceil($remainingMinutes / $daysLeft) : $remainingMinutes;
        $remainingTasks = $tasks->whereIn('status', ['pending', 'in_progress', 'missed', 'unscheduled'])->count();
        $dailyTargetTasks = $daysLeft ? (int) ceil($remainingTasks / $daysLeft) : $remainingTasks;

        // Projected finish date based on recent completion rate
        $projectedFinish = null;
        $completedTasks = $tasks->where('status', 'completed')->sortBy('completed_at');
        $firstCompleted = $completedTasks->first();
        if ($completed > 0 && $remainingTasks > 0) {
            $start = $firstCompleted && $firstCompleted->completed_at
                ? Carbon::parse($firstCompleted->completed_at, $tz)->startOfDay()
                : $now->copy()->subDays(7);
            $daysElapsed = max(1, (int) $start->diffInDays($now));
            $rate = $completed / $daysElapsed; // tasks per day
            if ($rate > 0) {
                $daysNeeded = (int) ceil($remainingTasks / $rate);
                $projectedFinish = $now->copy()->addDays($daysNeeded)->toDateString();
            }
        }

        // Goal progress: pace vs target (daily study time)
        $avgMinutesPerDay = 0.0;
        if ($completed > 0 && $firstCompleted && $firstCompleted->completed_at) {
            $start = Carbon::parse($firstCompleted->completed_at, $tz)->startOfDay();
            $daysElapsed = max(1, (int) $start->diffInDays($now));
            $totalPlannedCompleted = (int) $tasks->where('status', 'completed')->sum('planned_minutes');
            $avgMinutesPerDay = round($totalPlannedCompleted / $daysElapsed, 1);
        }

        return [
            'available' => true,
            'plan_id' => (int) $plan->id,
            'status' => $plan->status,
            'purpose' => $plan->purpose,
            'exam_date' => $plan->exam_date ? $plan->exam_date->toDateString() : null,
            'days_until_exam' => $daysLeft,
            'tasks' => [
                'total' => $total,
                'completed' => $completed,
                'pending' => $pending,
                'in_progress' => $inProgress,
                'missed' => $missed,
                'unscheduled' => $tasks->where('status', 'unscheduled')->count(),
                'skipped' => $skipped,
                'overdue' => $overdue,
            ],
            'completion_percentage' => $completionPercentage,
            'ahead_or_behind_days' => $aheadOrBehindDays,
            'daily_target_minutes' => $dailyTargetMinutes,
            'daily_target_tasks' => $dailyTargetTasks,
            'remaining_minutes' => $remainingMinutes,
            'remaining_tasks' => $remainingTasks,
            'projected_finish_date' => $projectedFinish,
            'avg_minutes_per_day' => $avgMinutesPerDay,
            'goal_progress' => [
                'on_track' => $aheadOrBehindDays >= 0,
                'pace_status' => $aheadOrBehindDays >= 0 ? 'on_track' : 'behind',
                'message' => $aheadOrBehindDays >= 0
                    ? 'You are on track with your study plan.'
                    : 'You are ' . abs($aheadOrBehindDays) . ' task(s) behind schedule.',
            ],
        ];
    }

    public function reorderRecommendations(int $studentId, ?int $planId = null): array
    {
        $plan = $this->activePlan($studentId, $planId);
        if (! $plan) {
            return ['available' => false, 'reason' => 'No study plan found', 'recommendations' => []];
        }

        $tz = $this->timezone();
        $now = Carbon::now($tz)->startOfDay();
        $tasks = $plan->tasks()
            ->whereIn('status', ['pending', 'in_progress', 'missed', 'unscheduled'])
            ->with(['target.topic', 'target.subTopic.topic'])
            ->orderBy('scheduled_date')
            ->get();

        $recommendations = [];
        foreach ($tasks as $task) {
            $priority = 'normal';
            $reason = '';
            if ($task->status === 'unscheduled') {
                $priority = 'high';
                $reason = 'This task has no available time slot. Add study availability or extend the exam date, then replan.';
            } elseif ($task->status === 'missed') {
                $priority = 'high';
                $reason = 'Missed task; reschedule soon.';
            } elseif ($task->scheduled_date && Carbon::parse($task->scheduled_date->format('Y-m-d'), $tz)->lt($now)) {
                $priority = 'high';
                $reason = 'Overdue; complete or reschedule.';
            }
            $recommendations[] = [
                'task_id' => (int) $task->id,
                'title' => $task->title,
                'status' => $task->status,
                'scheduled_date' => $task->scheduled_date ? $task->scheduled_date->toDateString() : null,
                'priority' => $priority,
                'reason' => $reason,
            ];
        }

        // Sort high priority first
        usort($recommendations, function ($a, $b) {
            $rank = ['high' => 0, 'normal' => 1];
            $ra = $rank[$a['priority']] ?? 1;
            $rb = $rank[$b['priority']] ?? 1;
            if ($ra !== $rb) return $ra <=> $rb;
            return strcmp((string) $a['scheduled_date'], (string) $b['scheduled_date']);
        });

        return [
            'available' => true,
            'plan_id' => (int) $plan->id,
            'recommendations' => array_slice($recommendations, 0, 20),
        ];
    }

    public function examDateRecommendations(int $studentId, ?int $planId = null): array
    {
        $progress = $this->planProgress($studentId, $planId);
        if (! ($progress['available'] ?? false)) {
            return ['available' => false, 'reason' => $progress['reason'] ?? 'No study plan', 'recommendations' => []];
        }

        $recommendations = [];
        $daysLeft = $progress['days_until_exam'];
        $completion = $progress['completion_percentage'];
        $behind = $progress['ahead_or_behind_days'];

        if ($daysLeft !== null && $daysLeft <= 7 && $completion < 80) {
            $recommendations[] = [
                'type' => 'exam_soon',
                'message' => 'Exam is within 7 days and plan is ' . $completion . '% complete. Consider increasing daily study time or adjusting the exam date.',
            ];
        }
        if ($behind < 0) {
            $recommendations[] = [
                'type' => 'behind_schedule',
                'message' => 'You are ' . abs($behind) . ' task(s) behind. Add ' . $progress['daily_target_tasks'] . ' task(s) per day to catch up.',
            ];
        }
        if ($progress['daily_target_minutes'] > 180) {
            $recommendations[] = [
                'type' => 'overload',
                'message' => 'Daily target is ' . $progress['daily_target_minutes'] . ' minutes. Consider spreading work or extending the exam date.',
            ];
        }
        if (empty($recommendations)) {
            $recommendations[] = [
                'type' => 'on_track',
                'message' => 'Your plan is on track. Keep the current pace.',
            ];
        }

        return [
            'available' => true,
            'plan_id' => $progress['plan_id'],
            'days_until_exam' => $daysLeft,
            'completion_percentage' => $completion,
            'recommendations' => $recommendations,
        ];
    }

    public function goalProgress(int $studentId, ?int $planId = null): array
    {
        $progress = $this->planProgress($studentId, $planId);
        if (! ($progress['available'] ?? false)) {
            return ['available' => false, 'reason' => $progress['reason'] ?? 'No study plan'];
        }

        return [
            'available' => true,
            'plan_id' => $progress['plan_id'],
            'goal' => [
                'target_completion_date' => $progress['exam_date'],
                'days_remaining' => $progress['days_until_exam'],
                'completion_percentage' => $progress['completion_percentage'],
                'on_track' => $progress['goal_progress']['on_track'],
                'pace_status' => $progress['goal_progress']['pace_status'],
                'avg_minutes_per_day' => $progress['avg_minutes_per_day'],
                'daily_target_minutes' => $progress['daily_target_minutes'],
                'daily_target_tasks' => $progress['daily_target_tasks'],
                'projected_finish_date' => $progress['projected_finish_date'],
            ],
            'message' => $progress['goal_progress']['message'],
        ];
    }
}
