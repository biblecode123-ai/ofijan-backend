<?php

namespace App\Services\StudyPlan;

use App\Models\StudyPlanNotification;
use App\Models\StudyPlanNotificationPreference;
use App\Models\StudyPlanTask;
use Carbon\Carbon;

class TaskReminderService
{
    public function processReminders(): int
    {
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $now = Carbon::now($timezone);
        $lookAhead = $now->copy()->addMinutes(120);

        $tasks = StudyPlanTask::with(['studyPlan.student'])
            ->whereIn('status', ['pending', 'in_progress'])
            ->where(function ($query) use ($now, $lookAhead) {
                $query->where(function ($today) use ($now) {
                    $today->whereDate('scheduled_date', $now->toDateString())
                        ->whereTime('start_time', '>=', $now->toTimeString());
                });
                if (!$lookAhead->isSameDay($now)) {
                    $query->orWhere(function ($tomorrow) use ($lookAhead) {
                        $tomorrow->whereDate('scheduled_date', $lookAhead->toDateString())
                            ->whereTime('start_time', '<=', $lookAhead->toTimeString());
                    });
                } else {
                    $query->whereTime('start_time', '<=', $lookAhead->toTimeString());
                }
            })
            ->get();

        $count = 0;
        $preferences = [];
        foreach ($tasks as $task) {
            $studyPlan = $task->studyPlan;
            if (!$studyPlan || !$studyPlan->student) continue;

            $userId = (int) $studyPlan->student_id;
            if (!array_key_exists($userId, $preferences)) {
                $preferences[$userId] = StudyPlanNotificationPreference::where('user_id', $userId)->first();
            }
            $preference = $preferences[$userId];
            if ($preference && (!$preference->in_app_enabled || !$preference->reminders_enabled)) continue;
            if ($this->isQuietTime($now, $preference?->quiet_hours_start, $preference?->quiet_hours_end)) continue;

            $leadMinutes = max(5, min(120, (int) ($preference?->reminder_lead_minutes ?? 15)));
            $scheduledAt = Carbon::parse(
                $task->scheduled_date->format('Y-m-d') . ' ' . $task->start_time,
                $timezone
            );
            $minutesUntilStart = $now->diffInMinutes($scheduledAt, false);
            if ($minutesUntilStart < 0 || $minutesUntilStart > $leadMinutes) continue;

            $exists = StudyPlanNotification::where('study_plan_task_id', $task->id)
                ->where('type', 'reminder')
                ->exists();
            if ($exists) continue;

            StudyPlanNotification::create([
                'user_id' => $studyPlan->student_id,
                'study_plan_id' => $studyPlan->id,
                'study_plan_task_id' => $task->id,
                'type' => 'reminder',
                'title' => 'Reminder: ' . $task->title,
                'message' => "Your study session '{$task->title}' starts in about {$minutesUntilStart} minutes.",
                'is_read' => false,
                'data' => [
                    'scheduled_date' => $task->scheduled_date->toDateString(),
                    'start_time' => $task->start_time,
                    'minutes_until_start' => $minutesUntilStart,
                ],
            ]);
            $count++;
        }

        return $count;
    }

    private function isQuietTime(Carbon $now, ?string $start, ?string $end): bool
    {
        if (!$start || !$end) return false;
        $time = $now->format('H:i:s');
        $start = strlen($start) === 5 ? $start . ':00' : $start;
        $end = strlen($end) === 5 ? $end . ':00' : $end;
        if ($start === $end) return false;

        return $start < $end
            ? ($time >= $start && $time < $end)
            : ($time >= $start || $time < $end);
    }
}
