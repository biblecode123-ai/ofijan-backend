<?php

namespace App\Services\StudyPlan;

use App\Models\StudyPlanNotification;
use App\Models\StudyPlanNotificationPreference;
use App\Models\StudyPlanTask;
use Carbon\Carbon;

class MissedTaskService
{
    public function processMissedTasks(): int
    {
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $now = Carbon::now($timezone);

        $tasks = StudyPlanTask::with(['studyPlan.student'])
            ->whereIn('status', ['pending', 'in_progress'])
            ->where(function ($query) use ($now) {
                $query->whereDate('scheduled_date', '<', $now->toDateString())
                    ->orWhere(function ($today) use ($now) {
                        $today->whereDate('scheduled_date', $now->toDateString())
                            ->whereTime('end_time', '<', $now->toTimeString());
                    });
            })
            ->get();

        $count = 0;
        $preferences = [];
        foreach ($tasks as $task) {
            $studyPlan = $task->studyPlan;
            if (!$studyPlan || !$studyPlan->student) continue;

            $existingMissed = StudyPlanNotification::where('study_plan_task_id', $task->id)
                ->where('type', 'missed')
                ->exists();
            if ($existingMissed) continue;

            // Mark the task missed regardless of notification preferences so
            // progress and recovery logic remain accurate.
            $task->update(['status' => 'missed']);
            $userId = (int) $studyPlan->student_id;
            if (!array_key_exists($userId, $preferences)) {
                $preferences[$userId] = StudyPlanNotificationPreference::where('user_id', $userId)->first();
            }
            $preference = $preferences[$userId];

            if (!$preference || ($preference->in_app_enabled && $preference->missed_task_enabled)) {
                StudyPlanNotification::create([
                    'user_id' => $studyPlan->student_id,
                    'study_plan_id' => $studyPlan->id,
                    'study_plan_task_id' => $task->id,
                    'type' => 'missed',
                    'title' => 'Missed Study Task: ' . $task->title,
                    'message' => "You missed '{$task->title}'. Your study plan may need an adjustment.",
                    'is_read' => false,
                    'data' => [
                        'scheduled_date' => $task->scheduled_date?->toDateString(),
                        'end_time' => $task->end_time,
                        'suggested_action' => 'review_and_replan',
                    ],
                ]);

                StudyPlanNotification::create([
                    'user_id' => $studyPlan->student_id,
                    'study_plan_id' => $studyPlan->id,
                    'study_plan_task_id' => $task->id,
                    'type' => 'suggestion',
                    'title' => 'Review your study schedule',
                    'message' => "Review the remaining workload and reschedule '{$task->title}' if it is still important.",
                    'is_read' => false,
                    'data' => ['suggested_action' => 'review_and_replan'],
                ]);
            }

            $count++;
        }

        return $count;
    }
}
