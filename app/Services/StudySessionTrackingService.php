<?php

namespace App\Services;

use App\Models\StudySession;
use App\Models\StudyMaterial;
use App\Models\StudyPlanTask;
use App\Models\StudyTaskCompletionRequirement;
use Carbon\Carbon;

class StudySessionTrackingService
{
    /**
     * Start a new study session.
     *
     * @param int $userId
     * @param string $sessionType
     * @param array $data
     * @return StudySession
     */
    public function startSession(int $userId, string $sessionType, array $data = []): StudySession
    {
        return StudySession::create([
            'user_id' => $userId,
            'study_plan_task_id' => $data['study_plan_task_id'] ?? null,
            'study_material_id' => $data['study_material_id'] ?? null,
            'session_type' => $sessionType,
            'started_at' => now(),
            'metadata' => $data['metadata'] ?? null,
        ]);
    }

    /**
     * End a study session.
     *
     * @param StudySession $session
     * @param array $data
     * @return StudySession
     */
    public function endSession(StudySession $session, array $data = []): StudySession
    {
        $endedAt = $data['ended_at'] ?? now();
        $durationSeconds = $session->started_at ? $session->started_at->diffInSeconds($endedAt) : 0;
        
        $session->update([
            'ended_at' => $endedAt,
            'duration_seconds' => $durationSeconds,
            'completion_percentage' => $data['completion_percentage'] ?? 0,
        ]);

        // Update material total study time if applicable
        if ($session->study_material_id) {
            $material = StudyMaterial::find($session->study_material_id);
            if ($material) {
                $material->increment('total_study_time', $durationSeconds);
            }
        }

        return $session;
    }

    /**
     * Track a material view.
     *
     * @param int $userId
     * @param int $materialId
     * @param array $data
     * @return StudySession
     */
    public function trackMaterialView(int $userId, int $materialId, array $data = []): StudySession
    {
        $session = $this->startSession($userId, 'note_viewed', [
            'study_material_id' => $materialId,
            'study_plan_task_id' => $data['study_plan_task_id'] ?? null,
            'metadata' => $data['metadata'] ?? null,
        ]);

        // Update material view count
        $material = StudyMaterial::find($materialId);
        if ($material) {
            $material->increment('view_count');
        }

        return $session;
    }

    /**
     * Track a PDF open.
     *
     * @param int $userId
     * @param int $materialId
     * @param array $data
     * @return StudySession
     */
    public function trackPdfOpen(int $userId, int $materialId, array $data = []): StudySession
    {
        return $this->startSession($userId, 'pdf_opened', [
            'study_material_id' => $materialId,
            'study_plan_task_id' => $data['study_plan_task_id'] ?? null,
            'metadata' => $data['metadata'] ?? null,
        ]);
    }

    /**
     * Track a video view.
     *
     * @param int $userId
     * @param int $materialId
     * @param array $data
     * @return StudySession
     */
    public function trackVideoView(int $userId, int $materialId, array $data = []): StudySession
    {
        return $this->startSession($userId, 'video_viewed', [
            'study_material_id' => $materialId,
            'study_plan_task_id' => $data['study_plan_task_id'] ?? null,
            'metadata' => $data['metadata'] ?? null,
        ]);
    }

    /**
     * Track a practice session.
     *
     * @param int $userId
     * @param int $taskId
     * @param array $data
     * @return StudySession
     */
    public function trackPracticeSession(int $userId, int $taskId, array $data = []): StudySession
    {
        return $this->startSession($userId, 'practice_session', [
            'study_plan_task_id' => $taskId,
            'metadata' => $data['metadata'] ?? null,
        ]);
    }

    /**
     * Track a quiz session.
     *
     * @param int $userId
     * @param int $taskId
     * @param array $data
     * @return StudySession
     */
    public function trackQuizSession(int $userId, int $taskId, array $data = []): StudySession
    {
        return $this->startSession($userId, 'quiz_session', [
            'study_plan_task_id' => $taskId,
            'metadata' => $data['metadata'] ?? null,
        ]);
    }

    /**
     * Get user's study sessions.
     *
     * @param int $userId
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function getUserSessions(int $userId, array $filters = [], int $perPage = 20)
    {
        $query = StudySession::where('user_id', $userId);

        if (isset($filters['session_type'])) {
            $query->where('session_type', $filters['session_type']);
        }

        if (isset($filters['study_plan_task_id'])) {
            $query->where('study_plan_task_id', $filters['study_plan_task_id']);
        }

        if (isset($filters['study_material_id'])) {
            $query->where('study_material_id', $filters['study_material_id']);
        }

        if (isset($filters['date_from'])) {
            $query->where('started_at', '>=', Carbon::parse($filters['date_from']));
        }

        if (isset($filters['date_to'])) {
            $query->where('started_at', '<=', Carbon::parse($filters['date_to']));
        }

        return $query->with(['task', 'material'])
            ->orderBy('started_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get study statistics for a user.
     *
     * @param int $userId
     * @param array $filters
     * @return array
     */
    public function getUserStudyStatistics(int $userId, array $filters = []): array
    {
        $query = StudySession::where('user_id', $userId);

        if (isset($filters['date_from'])) {
            $query->where('started_at', '>=', Carbon::parse($filters['date_from']));
        }

        if (isset($filters['date_to'])) {
            $query->where('started_at', '<=', Carbon::parse($filters['date_to']));
        }

        $sessions = $query->get();

        return [
            'total_sessions' => $sessions->count(),
            'total_study_time_seconds' => $sessions->sum('duration_seconds'),
            'total_study_time_minutes' => round($sessions->sum('duration_seconds') / 60, 2),
            'total_study_time_hours' => round($sessions->sum('duration_seconds') / 3600, 2),
            'average_session_duration' => $sessions->count() > 0 
                ? round($sessions->sum('duration_seconds') / $sessions->count(), 2) 
                : 0,
            'sessions_by_type' => $sessions->groupBy('session_type')->map->count(),
            'materials_viewed' => $sessions->where('session_type', 'note_viewed')->count(),
            'pdfs_opened' => $sessions->where('session_type', 'pdf_opened')->count(),
            'videos_viewed' => $sessions->where('session_type', 'video_viewed')->count(),
            'practice_sessions' => $sessions->where('session_type', 'practice_session')->count(),
            'quiz_sessions' => $sessions->where('session_type', 'quiz_session')->count(),
        ];
    }

    /**
     * Get study statistics for a specific task.
     *
     * @param int $taskId
     * @return array
     */
    public function getTaskStudyStatistics(int $taskId): array
    {
        $sessions = StudySession::where('study_plan_task_id', $taskId)->get();

        return [
            'total_sessions' => $sessions->count(),
            'total_study_time_seconds' => $sessions->sum('duration_seconds'),
            'total_study_time_minutes' => round($sessions->sum('duration_seconds') / 60, 2),
            'average_completion_percentage' => $sessions->count() > 0
                ? round($sessions->avg('completion_percentage'), 2)
                : 0,
            'sessions_by_type' => $sessions->groupBy('session_type')->map->count(),
        ];
    }

    /**
     * Check if task completion requirements are met.
     *
     * @param StudyPlanTask $task
     * @return array
     */
    public function checkTaskCompletionRequirements(StudyPlanTask $task): array
    {
        $requirements = $task->completionRequirements;
        $sessions = $task->studySessions;
        $results = [];

        foreach ($requirements as $requirement) {
            $isMet = false;
            $details = [];

            switch ($requirement->requirement_type) {
                case 'read_notes':
                    $noteViewed = $sessions->where('session_type', 'note_viewed')->count();
                    $isMet = $noteViewed > 0;
                    $details = ['notes_viewed' => $noteViewed];
                    break;

                case 'open_material':
                    $materialOpened = $sessions->where('session_type', 'material_opened')->count();
                    $isMet = $materialOpened > 0;
                    $details = ['materials_opened' => $materialOpened];
                    break;

                case 'minimum_time':
                    $totalTime = $sessions->sum('duration_seconds');
                    $requiredTime = (int) $requirement->requirement_value * 60; // Convert minutes to seconds
                    $isMet = $totalTime >= $requiredTime;
                    $details = [
                        'total_time_seconds' => $totalTime,
                        'required_time_seconds' => $requiredTime,
                    ];
                    break;

                case 'complete_questions':
                    $practiceSessions = $sessions->where('session_type', 'practice_session')->count();
                    $isMet = $practiceSessions > 0;
                    $details = ['practice_sessions' => $practiceSessions];
                    break;

                case 'complete_quiz':
                    $quizSessions = $sessions->where('session_type', 'quiz_session')->count();
                    $isMet = $quizSessions > 0;
                    $details = ['quiz_sessions' => $quizSessions];
                    break;

                case 'view_video':
                    $videoViewed = $sessions->where('session_type', 'video_viewed')->count();
                    $isMet = $videoViewed > 0;
                    $details = ['videos_viewed' => $videoViewed];
                    break;

                case 'review_materials':
                    $totalSessions = $sessions->whereIn('session_type', ['note_viewed', 'material_opened', 'pdf_opened'])->count();
                    $isMet = $totalSessions > 0;
                    $details = ['review_sessions' => $totalSessions];
                    break;
            }

            $results[] = [
                'requirement_id' => $requirement->id,
                'requirement_type' => $requirement->requirement_type,
                'requirement_value' => $requirement->requirement_value,
                'is_met' => $isMet,
                'details' => $details,
            ];

            // Update requirement status
            $requirement->update([
                'is_completed' => $isMet,
                'completed_at' => $isMet ? now() : null,
            ]);
        }

        return $results;
    }

    /**
     * Check if all task requirements are met.
     *
     * @param StudyPlanTask $task
     * @return bool
     */
    public function areAllRequirementsMet(StudyPlanTask $task): bool
    {
        $requirements = $task->completionRequirements;
        
        if ($requirements->isEmpty()) {
            return false;
        }

        return $requirements->every('is_completed');
    }
}
