<?php

namespace App\Services;

use App\Models\UserDailyAnalytics;
use App\Models\ReadingSession;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class StudentStudyAnalyticsService
{
    public function getAnalytics(int $userId, string $period = '30d'): array
    {
        $days = match ($period) {
            'today' => 1,
            '7d' => 7,
            '90d' => 90,
            default => 30,
        };

        $startDate = now()->subDays($days)->toDateString();

        // Study tracking was added after the original analytics table. Older
        // production databases must not turn an optional analytics panel into a 500.
        $dailyStats = collect();
        if (
            Schema::hasTable('user_daily_analytics')
            && Schema::hasColumn('user_daily_analytics', 'active_study_seconds')
            && Schema::hasColumn('user_daily_analytics', 'reading_sessions_count')
            && Schema::hasColumn('user_daily_analytics', 'short_notes_completed')
        ) {
            $dailyStats = UserDailyAnalytics::where('user_id', $userId)
                ->where('date', '>=', $startDate)
                ->orderBy('date', 'asc')
                ->get();
        }

        $totalActiveSeconds = (int) $dailyStats->sum('active_study_seconds');
        $totalSessions = (int) $dailyStats->sum('reading_sessions_count');
        $totalNotesCompleted = (int) $dailyStats->sum('short_notes_completed');

        $recentActivity = collect();
        if (
            Schema::hasTable('reading_sessions')
            && Schema::hasTable('study_materials')
            && Schema::hasColumn('reading_sessions', 'last_activity_at')
            && Schema::hasColumn('reading_sessions', 'active_seconds')
        ) {
            $recentActivity = ReadingSession::where('user_id', $userId)
                ->with('studyMaterial:id,title')
                ->latest('last_activity_at')
                ->take(5)
                ->get()
                ->map(fn ($session) => [
                    'material' => $session->studyMaterial->title ?? 'Unknown',
                    'active_seconds' => (int) $session->active_seconds,
                    'status' => $session->status,
                    'last_activity' => $session->last_activity_at,
                ])->values();
        }

        return [
            'summary' => [
                'total_active_seconds' => $totalActiveSeconds,
                'total_sessions' => $totalSessions,
                'total_notes_completed' => $totalNotesCompleted,
                'average_session_duration' => $totalSessions > 0 ? $totalActiveSeconds / $totalSessions : 0,
            ],
            'daily' => $dailyStats->map(fn ($day) => [
                'date' => $day->date ? $day->date->toDateString() : null,
                'active_seconds' => (int) $day->active_study_seconds,
            ])->values(),
            'recent_activity' => $recentActivity,
        ];
    }
}
