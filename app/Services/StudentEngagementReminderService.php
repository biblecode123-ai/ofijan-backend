<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\StudentLearningProfile;
use App\Models\Streak;
use App\Models\User;
use App\Services\StudentMistakeInsightService;
use Carbon\Carbon;

class StudentEngagementReminderService
{
    protected StudentMistakeInsightService $mistakes;

    public function __construct(StudentMistakeInsightService $mistakes)
    {
        $this->mistakes = $mistakes;
    }

    protected function timezone(): string
    {
        return (string) config('insights.timezone', 'Africa/Addis_Ababa');
    }

    public function remindersPerDay(): int
    {
        return (int) config('insights.thresholds.reminders_per_day', 1);
    }

    public function dismissDays(): int
    {
        return (int) config('insights.thresholds.dismiss_reminder_days', 7);
    }

    /**
     * Forgotten topics needing a reminder for a student.
     */
    public function forgottenTopicReminders(int $studentId): array
    {
        $forgottenIds = $this->mistakes->forgottenTopicIds($studentId);
        $topics = \App\Models\Topic::whereIn('id', $forgottenIds)->get(['id', 'topic_name']);
        $byId = $topics->keyBy('id');
        $items = [];
        foreach ($forgottenIds as $tid) {
            $t = $byId->get($tid);
            $items[] = [
                'topic_id' => (int) $tid,
                'topic_name' => $t ? $t->topic_name : 'Topic',
                'reason' => 'No practice for ' . (int) config('insights.thresholds.forgotten_days', 14) . ' days.',
            ];
        }
        return $items;
    }

    /**
     * Students inactive for at least $days days.
     */
    public function inactiveStudents(int $days = 7): array
    {
        $cutoff = Carbon::now($this->timezone())->subDays($days);
        $students = User::query()
            ->whereHas('role', fn ($role) => $role->where('slug', 'student'))
            ->get();

        $inactive = [];
        foreach ($students as $u) {
            $lastActivity = null;
            $profile = StudentLearningProfile::where('student_id', $u->id)->orderByDesc('last_activity_at')->first();
            if ($profile && $profile->last_activity_at) {
                $lastActivity = $profile->last_activity_at;
            }
            $streak = Streak::where('user_id', $u->id)->first();
            if (! $lastActivity && $streak && $streak->last_active_date) {
                $lastActivity = Carbon::parse($streak->last_active_date, $this->timezone());
            }
            if (! $lastActivity) {
                // fall back to latest answer
                $latestAnswer = \App\Models\StudentAnswer::query()
                    ->whereHas('attempt', fn ($q) => $q->where('user_id', $u->id))
                    ->orderByDesc('answered_at')
                    ->value('answered_at');
                if ($latestAnswer) $lastActivity = Carbon::parse($latestAnswer, $this->timezone());
            }
            if (! $lastActivity || $lastActivity->lt($cutoff)) {
                $inactive[] = [
                    'student_id' => (int) $u->id,
                    'last_activity_at' => $lastActivity ? $lastActivity->toISOString() : null,
                    'days_inactive' => $lastActivity ? (int) $lastActivity->diffInDays(Carbon::now($this->timezone())) : null,
                ];
            }
        }
        return $inactive;
    }

    /**
     * Number of engagement reminders already sent today for a student.
     */
    public function remindersSentToday(int $studentId): int
    {
        $start = Carbon::now($this->timezone())->startOfDay();
        return Notification::where('user_id', $studentId)
            ->whereIn('type', ['forgotten_topic', 'inactive_resume', 'comeback'])
            ->where('created_at', '>=', $start)
            ->count();
    }

    /**
     * Create a reminder respecting the per-day limit. Returns true if created.
     */
    public function createReminder(int $studentId, string $type, string $title, string $message, array $data = []): bool
    {
        if ($this->remindersSentToday($studentId) >= $this->remindersPerDay()) {
            return false;
        }
        // dismiss window: don't re-send same type within dismiss days
        $cutoff = Carbon::now($this->timezone())->subDays($this->dismissDays());
        $recent = Notification::where('user_id', $studentId)
            ->where('type', $type)
            ->where('created_at', '>=', $cutoff)
            ->exists();
        if ($recent) {
            return false;
        }
        Notification::create([
            'user_id' => $studentId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'is_read' => false,
            'data' => $data,
        ]);
        return true;
    }

    /**
     * Process reminders for all students. Returns count created.
     */
    public function processReminders(): int
    {
        $count = 0;
        if (! app(\App\Services\Platform\FeatureSwitches::class)->enabled('engagement_reminders')) {
            return 0;
        }
        $inactiveById = collect($this->inactiveStudents(7))->keyBy('student_id');
        $students = User::query()->whereHas('role', fn ($role) => $role->where('slug', 'student'))->pluck('id');
        foreach ($students as $sid) {
            $sid = (int) $sid;

            // Forgotten topics
            $forgotten = $this->forgottenTopicReminders($sid);
            if (! empty($forgotten)) {
                $first = $forgotten[0];
                $created = $this->createReminder(
                    $sid,
                    'forgotten_topic',
                    'Forgotten topic: ' . $first['topic_name'],
                    'You have not practiced "' . $first['topic_name'] . '" for a while. Review it to keep it fresh.',
                    ['topic_ids' => array_column($forgotten, 'topic_id')]
                );
                if ($created) $count++;
            }

            // Inactive resume (7 days)
            $isInactive = $inactiveById->get($sid);
            if ($isInactive) {
                $created = $this->createReminder(
                    $sid,
                    'inactive_resume',
                    'Welcome back',
                    'You have been away for ' . ($isInactive['days_inactive'] ?? 7) . ' days. Resume your learning where you left off.',
                    ['days_inactive' => $isInactive['days_inactive']]
                );
                if ($created) $count++;
            }

            // Comeback reminder (103): 7 days inactive already covered; add explicit comeback type for 7+ days with last topic
            // (handled above as inactive_resume)
        }
        return $count;
    }
}
