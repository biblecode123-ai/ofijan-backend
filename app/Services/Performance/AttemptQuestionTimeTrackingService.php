<?php

namespace App\Services\Performance;

use App\Models\ExamAttempt;
use Illuminate\Support\Facades\DB;

class AttemptQuestionTimeTrackingService
{
    /**
     * Record one active-time heartbeat for a question already frozen on the attempt.
     * Only short server-observed heartbeat gaps are credited; hidden/idle clients
     * must send active=false, which closes the current interval.
     */
    public function record(int $studentId, int $attemptId, int $questionId, bool $active): int
    {
        return DB::transaction(function () use ($studentId, $attemptId, $questionId, $active) {
            ExamAttempt::query()
                ->whereKey($attemptId)
                ->where('user_id', $studentId)
                ->firstOrFail();

            $snapshot = DB::table('exam_attempt_question_snapshots')
                ->where('attempt_id', $attemptId)
                ->where('question_id', $questionId)
                ->lockForUpdate()
                ->first();

            abort_if(!$snapshot, 404, 'Question is not part of this attempt.');

            $now = now();
            $credited = 0;

            if ($active) {
                if ($snapshot->time_tracking_updated_at) {
                    $last = \Illuminate\Support\Carbon::parse($snapshot->time_tracking_updated_at);
                    $gap = $last->diffInSeconds($now, false);
                    // A gap over 25 seconds is treated as a missed heartbeat, not activity.
                    if ($gap > 0 && $gap <= 25) {
                        $credited = min(20, $gap);
                    }
                }

                DB::table('exam_attempt_question_snapshots')
                    ->where('id', $snapshot->id)
                    ->update([
                        'time_spent_seconds' => (int) $snapshot->time_spent_seconds + $credited,
                        'time_tracking_updated_at' => $now,
                        'shown_at' => $snapshot->shown_at ?: $now,
                        'updated_at' => $now,
                    ]);
            } else {
                if ($snapshot->time_tracking_updated_at) {
                    $last = \\Illuminate\\Support\\Carbon::parse($snapshot->time_tracking_updated_at);
                    $gap = $last->diffInSeconds($now, false);
                    if ($gap > 0 && $gap <= 25) {
                        $credited = min(20, $gap);
                    }
                }
                DB::table('exam_attempt_question_snapshots')
                    ->where('id', $snapshot->id)
                    ->update([
                        'time_spent_seconds' => (int) $snapshot->time_spent_seconds + $credited,
                        'time_tracking_updated_at' => null,
                        'updated_at' => $now,
                    ]);
            }

            return $credited;
        });
    }
}
