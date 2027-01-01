<?php

namespace App\Http\Resources;

use App\Models\StudyQuiz;
use App\Models\StudySession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyPlanResource extends JsonResource
{
    public function toArray($request): array
    {
        $student = $this->relationLoaded('student') ? $this->student : $this->student;
        $department = $this->relationLoaded('department') ? $this->department : $this->department;
        $tasks = $this->relationLoaded('tasks') ? $this->tasks : collect();
        $targets = $this->relationLoaded('targets') ? $this->targets : collect();
        $availabilities = $this->relationLoaded('availabilities') ? $this->availabilities : collect();

        // Calculate progress
        $totalTasks = $tasks ? $tasks->count() : 0;
        $completedTasks = $tasks ? $tasks->where('status', 'completed')->count() : 0;
        $pendingTasks = $tasks ? $tasks->whereIn('status', ['pending', 'in_progress'])->count() : 0;
        $missedTasks = $tasks ? $tasks->where('status', 'missed')->count() : 0;
        $unscheduledTasks = $tasks ? $tasks->where('status', 'unscheduled')->count() : 0;
        $skippedTasks = $tasks ? $tasks->where('status', 'skipped')->count() : 0;
        $remainingTasks = $tasks ? $tasks->whereIn('status', ['pending', 'in_progress', 'missed', 'unscheduled'])->count() : 0;
        $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0;

        // Only report a duration when the student supplied an exam date.
        $duration = ($this->created_at && $this->exam_date)
            ? (int) $this->created_at->diffInDays($this->exam_date)
            : null;

        // Derive the average available session length from saved availability.
        // Do not invent a default daily study goal when no schedule exists.
        $dailyStudyGoal = null;
        if ($availabilities && $availabilities->isNotEmpty()) {
            $totalAvailMins = 0;
            foreach ($availabilities as $avail) {
                if (!empty($avail->start_time) && !empty($avail->end_time)) {
                    $start = Carbon::parse($avail->start_time);
                    $end = Carbon::parse($avail->end_time);
                    $totalAvailMins += max(0, $start->diffInMinutes($end));
                }
            }
            if ($totalAvailMins > 0) {
                $dailyStudyGoal = (int) round($totalAvailMins / max(1, $availabilities->count()));
            }
        }

        // Selected courses list
        $selectedCourses = [];
        if ($targets && $targets->isNotEmpty()) {
            foreach ($targets as $target) {
                if ($target->target_type === 'course' && $target->course) {
                    $selectedCourses[] = $target->course->name;
                }
            }
        }
        if (empty($selectedCourses) && $tasks && $tasks->isNotEmpty()) {
            foreach ($tasks as $task) {
                if ($task->target && $task->target->course && !in_array($task->target->course->name, $selectedCourses)) {
                    $selectedCourses[] = $task->target->course->name;
                }
            }
        }
        // Topic/chapter coverage is based on real curriculum targets and
        // completed target IDs, not total task count.
        $topicTargets = $targets ? $targets->whereIn('target_type', ['topic', 'sub_topic', 'chapter']) : collect();
        $totalTopics = $topicTargets->count();
        $topicTargetIds = $topicTargets->pluck('id')->map(fn ($id) => (int) $id)->all();
        $topicsCompleted = $tasks
            ? $tasks->groupBy('study_plan_target_id')
                ->filter(fn ($targetTasks) => $targetTasks->isNotEmpty()
                    && $targetTasks->every(fn ($task) => $task->status === 'completed'))
                ->keys()
                ->map(fn ($id) => (int) $id)
                ->intersect($topicTargetIds)
                ->count()
            : 0;
        $topicsRemaining = max(0, $totalTopics - $topicsCompleted);

        // Fetch sessions and quizzes only when this resource actually has
        // tasks. Empty plan lists should not query analytics tables at all.
        $taskIds = $tasks ? $tasks->pluck('id') : collect();
        $studySessions = $taskIds->isNotEmpty()
            ? StudySession::whereIn('study_plan_task_id', $taskIds)->get()
            : collect();

        $totalStudyMinutes = 0;
        foreach ($studySessions as $session) {
            if ($session->actual_minutes !== null) {
                $totalStudyMinutes += max(0, (int) $session->actual_minutes);
            } elseif ($session->started_at && $session->ended_at) {
                $totalStudyMinutes += max(0, (int) $session->started_at->diffInMinutes($session->ended_at));
            } elseif ($session->duration_seconds) {
                $totalStudyMinutes += max(0, (int) round($session->duration_seconds / 60));
            }
        }

        // Accuracy is only reported from completed quiz attempts attached to
        // these tasks. A completed timetable session is not quiz evidence.
        $quizzes = $taskIds->isNotEmpty()
            ? StudyQuiz::whereIn('study_plan_task_id', $taskIds)
                ->where('student_id', $this->student_id)
                ->where('status', 'completed')
                ->get()
            : collect();

        $questionsAnswered = (int) $quizzes->sum('size');
        $questionsCorrect = (int) $quizzes->sum('score');
        $averageScore = $questionsAnswered > 0
            ? round(($questionsCorrect / $questionsAnswered) * 100, 1)
            : null;

        // Current streak is based only on recorded sessions for this plan.
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $today = Carbon::now($timezone)->startOfDay();
        $sessionDates = $studySessions
            ->filter(fn ($session) => !empty($session->started_at))
            ->map(fn ($session) => Carbon::parse($session->started_at, $timezone)->toDateString())
            ->unique()
            ->sortDesc()
            ->values();

        $currentStreak = 0;
        if ($sessionDates->isNotEmpty()) {
            $expectedDate = Carbon::parse($sessionDates->first(), $timezone)->startOfDay();
            if ($expectedDate->lt($today->copy()->subDay())) {
                $expectedDate = null;
            } else {
                foreach ($sessionDates as $sessionDate) {
                    if (!$expectedDate || $sessionDate !== $expectedDate->toDateString()) {
                        break;
                    }
                    $currentStreak++;
                    $expectedDate->subDay();
                }
            }
        }

        // Leave missing profile relations empty instead of inventing an institution.
        $departmentName = $department?->name ?? $student?->department?->name;
        $institutionName = $student?->university?->name_en ?? $student?->university?->name;

        // Last activity details
        $latestCompletedTask = $tasks
            ? $tasks->where('status', 'completed')->sortByDesc('updated_at')->first()
            : null;
        $lastTopicStudied = $latestCompletedTask?->title;

        $latestQuiz = $quizzes->sortByDesc('created_at')->first();
        $lastQuestionAttempted = $latestQuiz
            ? "Quiz #{$latestQuiz->id} ({$latestQuiz->score}/{$latestQuiz->size} correct)"
            : null;

        // Profile update timestamps are not reliable login timestamps.
        $lastLogin = null;

        $lastStudySession = null;
        $latestSession = null;
        if ($studySessions->isNotEmpty()) {
            $latestSession = $studySessions->sortByDesc('started_at')->first();
            $lastStudySession = $latestSession->started_at ? $latestSession->started_at->format('Y-m-d H:i:s') : null;
        }

        // Report the latest recorded study activity rather than the plan's
        // updated_at timestamp, which can change for administrative edits.
        $lastActivityAt = collect([
            $latestCompletedTask?->updated_at,
            $latestQuiz?->created_at,
            $latestSession?->started_at,
        ])->filter()
            ->map(fn ($timestamp) => Carbon::parse($timestamp))
            ->sort()
            ->last();

        // Learning timeline
        $timeline = [];
        if ($tasks && $tasks->isNotEmpty()) {
            foreach ($tasks->take(5) as $t) {
                $timeline[] = [
                    'id' => $t->id,
                    'title' => $t->title,
                    'status' => $t->status,
                    'scheduled_date' => $t->status === 'unscheduled' ? null : ($t->scheduled_date ? Carbon::parse($t->scheduled_date)->format('Y-m-d') : null),
                    'completed_at' => $t->completed_at ? Carbon::parse($t->completed_at)->format('Y-m-d H:i:s') : null,
                ];
            }
        }

        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'student_name' => $student ? $student->name : null,
            'student_email' => $student ? $student->email : null,
            'department' => $departmentName,
            'department_id' => $this->department_id,
            'department_name' => $departmentName,
            'institution' => $institutionName,
            'university_name' => $institutionName,
            'purpose' => $this->purpose,
            'purpose_label' => $this->getPurposeLabel($this->purpose),
            'exam_type' => $this->getPurposeLabel($this->purpose),
            'stream' => $this->stream,
            'exam_date' => $this->exam_date ? $this->exam_date->format('Y-m-d') : null,
            'start_date' => $this->created_at ? $this->created_at->format('Y-m-d') : null,
            'status' => $this->status,
            'status_label' => $this->getStatusLabel($this->status),
            
            // Metrics & Goals
            'target_study_days' => $duration,
            'duration_days' => $duration,
            'daily_study_goal' => $dailyStudyGoal,
            'daily_goal_minutes' => $dailyStudyGoal,
            'selected_courses' => $selectedCourses,
            'selected_courses_text' => implode(', ', $selectedCourses),
            
            // Progress & Analytics
            'overall_progress' => $progress,
            'progress' => $progress,
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'remaining_tasks' => $remainingTasks,
            'pending_tasks' => $pendingTasks,
            'missed_tasks' => $missedTasks,
            'unscheduled_tasks' => $unscheduledTasks,
            'skipped_tasks' => $skippedTasks,
            'topics_completed' => $topicsCompleted,
            'topics_remaining' => $topicsRemaining,
            'total_topics' => $totalTopics,
            'questions_answered' => $questionsAnswered,
            'questions_correct' => $questionsCorrect,
            'average_score' => $averageScore,
            'overall_accuracy' => $averageScore,
            'accuracy' => $averageScore,
            
            // Time & Streak (Ensuring total_study_time is ALWAYS an integer)
            'total_study_time' => (int) $totalStudyMinutes,
            'total_study_minutes' => (int) $totalStudyMinutes,
            'total_study_hours' => round($totalStudyMinutes / 60, 1),
            'current_streak' => (int) $currentStreak,
            'est_completion' => $this->exam_date ? $this->exam_date->format('Y-m-d') : null,
            
            // Recent Activity
            'last_activity' => $lastActivityAt ? $lastActivityAt->format('Y-m-d H:i:s') : null,
            'recent_activity' => [
                'last_topic_studied' => $lastTopicStudied,
                'last_question_attempted' => $lastQuestionAttempted,
                'last_login' => $lastLogin,
                'last_study_session' => $lastStudySession,
            ],
            'learning_timeline' => $timeline,

            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updated_at ? $this->updated_at->format('Y-m-d H:i:s') : null,
            'targets' => $targets ? StudyPlanTargetResource::collection($targets) : [],
            'availabilities' => $availabilities ? StudyPlanAvailabilityResource::collection($availabilities) : [],
            'tasks' => $tasks ? StudyPlanTaskResource::collection($tasks) : [],
        ];
    }

    private function getPurposeLabel($purpose): string
    {
        return match($purpose) {
            'exit_exam' => 'Exit Exam',
            'entrance_exam' => 'Entrance Exam',
            'mid_exam' => 'Mid Exam',
            'final_exam' => 'Final Exam',
            'other' => 'Other',
            default => ucfirst(str_replace('_', ' ', (string) $purpose)),
        };
    }

    private function getStatusLabel($status): string
    {
        return match($status) {
            'active' => 'Active',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'paused' => 'Paused',
            default => ucfirst((string) $status),
        };
    }
}
