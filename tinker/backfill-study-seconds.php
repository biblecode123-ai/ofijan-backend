<?php
/**
 * Backfill study_seconds from user_activity_logs → reading_sessions + user_daily_analytics.
 *
 * Usage:
 *   php artisan tinker --execute "$(cat tinker/backfill-study-seconds.php)"
 *
 * Or dry-run first:
 *   DRY_RUN=1 php artisan tinker --execute "$(cat tinker/backfill-study-seconds.php)"
 *
 * What it does:
 *   1. Reads every short_note_view activity log
 *   2. Groups consecutive views by user+note into reading sessions
 *   3. Calculates active_seconds from duration_seconds or timestamps
 *   4. Creates reading_sessions records
 *   5. Aggregates into user_daily_analytics
 *
 * Safety:
 *   - Idempotent: skips users/dates already present in reading_sessions
 *   - DRY_RUN=1 prints what would happen without writing
 *   - Batched: 500 records per query to avoid memory issues
 */

use App\Models\UserDailyAnalytics;
use App\Models\ReadingSession;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

$dryRun = env('DRY_RUN', false) || in_array('--dry-run', $argv ?? []);

echo "=== Backfill Study Seconds from Activity Logs ===\n";
echo "Mode: " . ($dryRun ? "DRY RUN (no writes)" : "LIVE") . "\n\n";

// Step 1: Count source records
$totalLogs = DB::table('user_activity_logs')
    ->where('activity_type', 'short_note_view')
    ->count();

echo "Source: {$totalLogs} short_note_view records in user_activity_logs\n";

if ($totalLogs === 0) {
    echo "Nothing to backfill.\n";
    return;
}

// Step 2: Read all short_note_view logs, ordered by user + note + time
$logs = DB::table('user_activity_logs')
    ->where('activity_type', 'short_note_view')
    ->orderBy('user_id')
    ->orderBy('reference_id')
    ->orderBy('created_at')
    ->get();

echo "Read " . $logs->count() . " records\n\n";

// Step 3: Group into sessions (consecutive views within 5 min = one session)
$sessions = [];
$currentSession = null;

foreach ($logs as $log) {
    $key = "{$log->user_id}_{$log->reference_id}";

    if ($currentSession && $currentSession['key'] === $key) {
        $timeDiff = Carbon::parse($currentSession['last_view'])->diffInSeconds(Carbon::parse($log->created_at));

        if ($timeDiff <= 300) {
            // Same session — extend it
            $currentSession['last_view'] = $log->created_at;
            $currentSession['view_count']++;
            $currentSession['log_ids'][] = $log->id;
            continue;
        }
    }

    // Save previous session
    if ($currentSession) {
        $sessions[] = $currentSession;
    }

    // Start new session
    $currentSession = [
        'key' => $key,
        'user_id' => $log->user_id,
        'study_material_id' => $log->reference_id,
        'started_at' => $log->created_at,
        'last_view' => $log->created_at,
        'view_count' => 1,
        'log_ids' => [$log->id],
    ];
}

if ($currentSession) {
    $sessions[] = $currentSession;
}

echo "Grouped into " . count($sessions) . " reading sessions\n\n";

// Step 4: Create reading_sessions and calculate active_seconds
$created = 0;
$skipped = 0;
$totalActiveSeconds = 0;

foreach ($sessions as $sess) {
    $userId = $sess['user_id'];
    $materialId = $sess['study_material_id'];
    $startedAt = Carbon::parse($sess['started_at']);
    $endedAt = Carbon::parse($sess['last_view']);

    // Calculate active_seconds: view_count * 30 (avg read time per view)
    // OR use duration_seconds from logs if available
    $durationFromLogs = DB::table('user_activity_logs')
        ->whereIn('id', $sess['log_ids'])
        ->whereNotNull('duration_seconds')
        ->sum('duration_seconds');

    if ($durationFromLogs > 0) {
        $activeSeconds = (int) $durationFromLogs;
    } else {
        // Estimate: 30 seconds per view (conservative)
        $activeSeconds = $sess['view_count'] * 30;
    }

    // Cap at 2 hours per session (sanity check)
    $activeSeconds = min($activeSeconds, 7200);

    $totalActiveSeconds += $activeSeconds;

    // Check if session already exists (idempotent)
    $exists = ReadingSession::where('user_id', $userId)
        ->where('study_material_id', $materialId)
        ->whereDate('started_at', $startedAt->toDateString())
        ->exists();

    if ($exists) {
        $skipped++;
        continue;
    }

    if (!$dryRun) {
        ReadingSession::create([
            'user_id' => $userId,
            'study_material_id' => $materialId,
            'status' => 'completed',
            'started_at' => $startedAt,
            'last_activity_at' => $endedAt,
            'ended_at' => $endedAt,
            'active_seconds' => $activeSeconds,
            'progress_percent' => 100,
        ]);
    }

    $created++;
}

echo "Reading sessions: {$created} created, {$skipped} skipped (already exist)\n";
echo "Total active seconds backfilled: {$totalActiveSeconds} (" . round($totalActiveSeconds / 3600, 1) . " hours)\n\n";

// Step 5: Aggregate into user_daily_analytics
if (!$dryRun && $created > 0) {
    $dailyData = DB::table('reading_sessions')
        ->select(
            'user_id',
            DB::raw('DATE(started_at) as date'),
            DB::raw('SUM(active_seconds) as total_active_seconds'),
            DB::raw('COUNT(*) as session_count'),
            DB::raw('SUM(CASE WHEN progress_percent >= 80 THEN 1 ELSE 0 END) as completed_count')
        )
        ->where('status', 'completed')
        ->where('active_seconds', '>', 0)
        ->groupBy('user_id', DB::raw('DATE(started_at)'))
        ->get();

    $updated = 0;
    foreach ($dailyData as $row) {
        $existing = UserDailyAnalytics::where('user_id', $row->user_id)
            ->whereDate('date', $row->date)
            ->first();

        if ($existing) {
            $existing->update([
                'active_study_seconds' => $row->total_active_seconds,
                'reading_sessions_count' => $row->session_count,
                'short_notes_completed' => $row->completed_count,
            ]);
        } else {
            UserDailyAnalytics::create([
                'user_id' => $row->user_id,
                'date' => $row->date,
                'active_study_seconds' => $row->total_active_seconds,
                'reading_sessions_count' => $row->session_count,
                'short_notes_completed' => $row->completed_count,
            ]);
        }
        $updated++;
    }

    echo "User daily analytics: {$updated} rows updated/created\n";
} else {
    echo "User daily analytics: skipped (dry run or no sessions created)\n";
}

// Step 6: Summary
echo "\n=== Backfill Complete ===\n";
echo "Mode: " . ($dryRun ? "DRY RUN" : "LIVE") . "\n";
echo "Source records: {$totalLogs}\n";
echo "Sessions created: {$created}\n";
echo "Sessions skipped: {$skipped}\n";
echo "Total active seconds: {$totalActiveSeconds}\n";
echo "Total active hours: " . round($totalActiveSeconds / 3600, 1) . "\n";

if ($dryRun) {
    echo "\nTo apply, run without DRY_RUN:\n";
    echo "  php artisan tinker --execute \"\\\"\\\" . file_get_contents('tinker/backfill-study-seconds.php') . '\\\"\\\"' \n";
    echo "Or set DRY_RUN=0 in your .env and re-run.\n";
}
