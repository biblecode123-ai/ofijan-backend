<?php

namespace App\Services\Performance;

use App\Models\ExamAttempt;
use App\Models\StudentWeeklyReport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class WeeklyPerformanceReportCalculator
{
    public function calculate(int $studentId, Carbon $periodStart, Carbon $periodEnd): array
    {
        $startUtc = $periodStart->copy()->startOfDay()->timezone('Africa/Addis_Ababa')->utc();
        $endUtc = $periodEnd->copy()->endOfDay()->timezone('Africa/Addis_Ababa')->utc();

        $attempts = ExamAttempt::query()
            ->with('exam:id,exam_title')
            ->where('user_id', $studentId)
            ->where('status', 'completed')
            ->whereRaw('COALESCE(completed_at, end_time, updated_at) BETWEEN ? AND ?', [
                $startUtc->toDateTimeString(), $endUtc->toDateTimeString(),
            ])
            ->orderByRaw('COALESCE(completed_at, end_time, updated_at)')
            ->orderBy('id')
            ->get();

        $firstAttempts = [];
        $retakes = [];
        foreach ($attempts as $attempt) {
            $completedAt = $attempt->completed_at ?: ($attempt->end_time ?: $attempt->updated_at);
            $hasEarlier = ExamAttempt::query()
                ->where('user_id', $studentId)
                ->where('exam_id', $attempt->exam_id)
                ->where('status', 'completed')
                ->where(function ($query) use ($completedAt, $attempt) {
                    $query->whereRaw('COALESCE(completed_at, end_time, updated_at) < ?', [$completedAt])
                        ->orWhere(function ($sameTime) use ($completedAt, $attempt) {
                            $sameTime->whereRaw('COALESCE(completed_at, end_time, updated_at) = ?', [$completedAt])
                                ->where('id', '<', $attempt->id);
                        });
                })->exists();

            if ($hasEarlier || isset($firstAttempts[$attempt->exam_id])) {
                $retakes[] = $attempt;
            } else {
                $firstAttempts[$attempt->exam_id] = $attempt;
            }
        }

        $examRows = [];
        $appendix = [];
        $dimensions = [
            'course' => 'course_id',
            'chapter' => 'chapter_id',
            'topic' => 'topic_id',
            'subtopic' => 'sub_topic_id',
            'bloom' => 'bloom_level',
            'difficulty' => 'difficulty',
        ];
        $breakdown = array_fill_keys(array_keys($dimensions), []);
        $totalShown = $answered = $correct = $incorrect = $unanswered = $activeSeconds = 0;
        $attemptedExamCount = 0;

        foreach ($firstAttempts as $attempt) {
            $allSnapshotRows = DB::table('exam_attempt_question_snapshots')
                ->where('attempt_id', $attempt->id)
                ->orderBy('question_order')
                ->orderBy('id')
                ->get();

            $answers = DB::table('student_answers')
                ->where('attempt_id', $attempt->id)
                ->whereNull('deleted_at')
                ->get()
                ->keyBy('question_id');

            $hasExposureTracking = $allSnapshotRows->contains(fn ($row) => ! empty($row->shown_at));
            $snapshotRows = $hasExposureTracking
                ? $allSnapshotRows->filter(fn ($row) => ! empty($row->shown_at) || $answers->has($row->question_id))->values()
                : collect();

            $examCounts = ['questions' => 0, 'answered' => 0, 'correct' => 0, 'incorrect' => 0, 'unanswered' => 0];
            $examSeconds = 0;

            foreach ($snapshotRows as $snapshot) {
                $answer = $answers->get($snapshot->question_id);
                $frozenStatus = strtolower((string) ($snapshot->answer_status ?? ''));
                $isAnswered = $answer !== null || in_array($frozenStatus, ['correct', 'incorrect'], true);
                $isCorrect = $answer !== null ? (bool) $answer->is_correct : $frozenStatus === 'correct';
                $result = ! $isAnswered ? 'unanswered' : ($isCorrect ? 'correct' : 'incorrect');
                $seconds = max(0, (int) ($snapshot->time_spent_seconds ?? 0));
                $examSeconds += $seconds;

                $totalShown++;
                $examCounts['questions']++;
                if ($isAnswered) {
                    $answered++;
                    $examCounts['answered']++;
                    if ($isCorrect) {
                        $correct++;
                        $examCounts['correct']++;
                    } else {
                        $incorrect++;
                        $examCounts['incorrect']++;
                    }
                } else {
                    $unanswered++;
                    $examCounts['unanswered']++;
                }

                foreach ($dimensions as $dimension => $field) {
                    $raw = $snapshot->{$field} ?? null;
                    $key = $raw === null || $raw === '' ? 'unclassified' : (string) $raw;
                    if (! isset($breakdown[$dimension][$key])) {
                        $breakdown[$dimension][$key] = [
                            'id' => is_numeric($key) ? (int) $key : null,
                            'label' => $key === 'unclassified' ? 'Unclassified' : $key,
                            'total' => 0, 'answered' => 0, 'correct' => 0,
                            'incorrect' => 0, 'unanswered' => 0, 'score' => null,
                            'change_vs_previous' => null,
                        ];
                    }
                    $breakdown[$dimension][$key]['total']++;
                    $breakdown[$dimension][$key][$result]++;
                    if ($isAnswered) $breakdown[$dimension][$key]['answered']++;
                }

                $content = null;
                if (! empty($snapshot->content_snapshot)) {
                    try {
                        $decoded = json_decode(Crypt::decryptString($snapshot->content_snapshot), true);
                        $content = is_array($decoded) ? $decoded : null;
                    } catch (\Throwable $e) {
                        $content = null;
                    }
                }

                $appendix[] = [
                    'attempt_id' => (int) $attempt->id,
                    'exam_name' => $attempt->exam->exam_title ?? 'Exam',
                    'attempted_at' => $attempt->completed_at ?: $attempt->end_time,
                    'question_id' => (int) $snapshot->question_id,
                    'question_order' => (int) ($snapshot->question_order ?? 0),
                    'question_text' => $content['question_text'] ?? null,
                    'question_snapshot' => $content,
                    'result' => $result,
                    'time_spent_seconds' => $seconds,
                    'tags' => [
                        'course_id' => $snapshot->course_id,
                        'chapter_id' => $snapshot->chapter_id,
                        'topic_id' => $snapshot->topic_id,
                        'sub_topic_id' => $snapshot->sub_topic_id,
                        'bloom_level' => $snapshot->bloom_level,
                        'difficulty' => $snapshot->difficulty,
                    ],
                ];
            }

            if (! $hasExposureTracking) {
                // Legacy attempt: preserve the saved aggregate counters, but do not
                // fabricate per-question tags or appendix rows.
                $legacyTotal = max(0, (int) $attempt->total_questions);
                $legacyCorrect = max(0, (int) $attempt->correct_answers);
                $legacyIncorrect = max(0, (int) $attempt->wrong_answers);
                $legacyUnanswered = max(0, (int) $attempt->skipped_answers);
                $totalShown += $legacyTotal;
                $correct += $legacyCorrect;
                $incorrect += $legacyIncorrect;
                $unanswered += $legacyUnanswered;
                $answered += $legacyCorrect + $legacyIncorrect;
                $examCounts = [
                    'questions' => $legacyTotal,
                    'answered' => $legacyCorrect + $legacyIncorrect,
                    'correct' => $legacyCorrect,
                    'incorrect' => $legacyIncorrect,
                    'unanswered' => $legacyUnanswered,
                ];
            }

            $activeSeconds += $examSeconds;
            $attemptedExamCount++;
            $examRows[] = [
                'attempt_id' => (int) $attempt->id,
                'exam_id' => (int) $attempt->exam_id,
                'name' => $attempt->exam->exam_title ?? 'Exam',
                'date' => ($attempt->completed_at ?: $attempt->end_time)?->toDateString(),
                'questions' => $examCounts['questions'],
                'answered' => $examCounts['answered'],
                'correct' => $examCounts['correct'],
                'incorrect' => $examCounts['incorrect'],
                'unanswered' => $examCounts['unanswered'],
                'score' => $examCounts['questions'] > 0
                    ? round($examCounts['correct'] / $examCounts['questions'] * 100, 2)
                    : null,
                'historical_question_detail_available' => $snapshotRows->isNotEmpty(),
                'question_exposure_tracking_available' => $hasExposureTracking,
                'active_seconds' => $examSeconds,
            ];
        }

        $lookupConfig = [
            'course' => ['courses', 'name'],
            'chapter' => ['chapters', 'name'],
            'topic' => ['topics', 'topic_name'],
            'subtopic' => ['sub_topics', 'name'],
        ];
        foreach ($lookupConfig as $dimension => [$table, $column]) {
            $ids = collect($breakdown[$dimension] ?? [])->keys()
                ->filter(fn ($id) => is_numeric($id))->map(fn ($id) => (int) $id)->values();
            if ($ids->isEmpty()) continue;
            $labels = $dimension === 'subtopic'
                ? DB::table($table)->whereIn('id', $ids)->select('id')->selectRaw('COALESCE(NULLIF(name, ""), title) as label')->pluck('label', 'id')
                : DB::table($table)->whereIn('id', $ids)->pluck($column, 'id');
            foreach ($breakdown[$dimension] as $key => &$row) {
                if (is_numeric($key) && $labels->has((int) $key)) {
                    $row['label'] = (string) $labels->get((int) $key);
                }
            }
            unset($row);
        }

        foreach ($breakdown as $dimension => &$groups) {
            foreach ($groups as &$group) {
                $group['score'] = $group['total'] > 0
                    ? round($group['correct'] / $group['total'] * 100, 2)
                    : null;
            }
            unset($group);
        }
        unset($groups);

        $weakestChapters = collect($breakdown['chapter'])
            ->filter(fn ($row) => $row['total'] >= 5 && $row['id'] !== null)
            ->sortBy('score')->take(3)->values()->all();

        $retakeRows = collect($retakes)->map(function ($attempt) {
            $total = max(0, (int) $attempt->total_questions);
            $correctCount = max(0, (int) $attempt->correct_answers);
            return [
                'attempt_id' => (int) $attempt->id,
                'exam_id' => (int) $attempt->exam_id,
                'name' => $attempt->exam->exam_title ?? 'Exam',
                'date' => ($attempt->completed_at ?: $attempt->end_time)?->toDateString(),
                'questions' => $total,
                'correct' => $correctCount,
                'score' => $total > 0 ? round($correctCount / $total * 100, 2) : null,
            ];
        })->values()->all();

        $user = DB::table('users')->where('id', $studentId)->first(['department_id', 'university_id']);
        $percentiles = [];
        foreach ($firstAttempts as $examId => $attempt) {
            $cohort = DB::table('exam_attempts as a')
                ->join('users as u', 'u.id', '=', 'a.user_id')
                ->where('a.exam_id', $examId)
                ->where('a.status', 'completed')
                ->whereRaw('COALESCE(a.completed_at, a.end_time, a.updated_at) IS NOT NULL')
                ->whereNotExists(function ($query) {
                    $query->selectRaw('1')->from('exam_attempts as earlier')
                        ->whereColumn('earlier.user_id', 'a.user_id')
                        ->whereColumn('earlier.exam_id', 'a.exam_id')
                        ->where('earlier.status', 'completed')
                        ->whereRaw('COALESCE(earlier.completed_at, earlier.end_time, earlier.updated_at) IS NOT NULL')
                        ->whereRaw('(COALESCE(earlier.completed_at, earlier.end_time, earlier.updated_at) < COALESCE(a.completed_at, a.end_time, a.updated_at) OR (COALESCE(earlier.completed_at, earlier.end_time, earlier.updated_at) = COALESCE(a.completed_at, a.end_time, a.updated_at) AND earlier.id < a.id))');
                })
                ->get(['a.user_id', 'a.correct_answers', 'a.total_questions', 'a.id', 'u.department_id', 'u.university_id']);

            $cohortSnapshotStats = DB::table('exam_attempt_question_snapshots as snapshot')
                ->leftJoin('student_answers as answer', function ($join) {
                    $join->on('answer.attempt_id', '=', 'snapshot.attempt_id')
                        ->on('answer.question_id', '=', 'snapshot.question_id')
                        ->whereNull('answer.deleted_at');
                })
                ->whereIn('snapshot.attempt_id', $cohort->pluck('id'))
                ->groupBy('snapshot.attempt_id')
                ->get([
                    'snapshot.attempt_id',
                    DB::raw('SUM(CASE WHEN snapshot.shown_at IS NOT NULL THEN 1 ELSE 0 END) as exposure_rows'),
                    DB::raw('COUNT(DISTINCT CASE WHEN snapshot.shown_at IS NOT NULL OR answer.id IS NOT NULL THEN snapshot.question_id END) as shown_count'),
                    DB::raw('COUNT(DISTINCT CASE WHEN answer.is_correct = 1 AND (snapshot.shown_at IS NOT NULL OR answer.id IS NOT NULL) THEN snapshot.question_id END) as correct_count'),
                ])->keyBy('attempt_id');

            $scoreForAttempt = function ($row) use ($cohortSnapshotStats) {
                $snapshotStats = $cohortSnapshotStats->get($row->id);
                if ($snapshotStats && (int) $snapshotStats->exposure_rows > 0) {
                    $total = (int) $snapshotStats->shown_count;
                    $correctCount = (int) $snapshotStats->correct_count;
                } else {
                    $total = max(0, (int) $row->total_questions);
                    $correctCount = max(0, (int) $row->correct_answers);
                }

                return $total > 0 ? ($correctCount / $total) * 100 : null;
            };

            $ownExam = collect($examRows)->firstWhere('exam_id', (int) $examId);
            $ownTotal = max(0, (int) ($ownExam['questions'] ?? $attempt->total_questions ?? 0));
            $ownCorrect = max(0, (int) ($ownExam['correct'] ?? $attempt->correct_answers ?? 0));
            $ownScore = $ownTotal > 0 ? ($ownCorrect / $ownTotal) * 100 : null;
            $percentiles[$examId] = [];
            foreach (['department', 'university', 'system'] as $scope) {
                $peers = $cohort->filter(function ($row) use ($scope, $user, $studentId, $scoreForAttempt) {
                    if ((int) $row->user_id === $studentId || $scoreForAttempt($row) === null) return false;
                    if ($scope === 'system') return true;
                    return $scope === 'department'
                        ? ($user && $user->department_id && (int) $row->department_id === (int) $user->department_id)
                        : ($user && $user->university_id && (int) $row->university_id === (int) $user->university_id);
                });
                $count = $peers->count();
                if ($count < 10 || $ownScore === null) {
                    $percentiles[$examId][$scope] = ['available' => false, 'label' => 'Not enough data', 'other_students' => $count];
                    continue;
                }
                $lower = $peers->filter(fn ($row) => $scoreForAttempt($row) < $ownScore)->count();
                $percentiles[$examId][$scope] = [
                    'available' => true,
                    'percentile' => round(($lower / $count) * 100, 2),
                    'other_students' => $count,
                ];
            }
        }

        $weighted = [];
        foreach (['department', 'university', 'system'] as $scope) {
            $sum = $weight = 0;
            foreach ($percentiles as $examId => $examScopes) {
                $value = $examScopes[$scope]['percentile'] ?? null;
                if ($value === null || ! is_numeric($value)) continue;
                $exam = collect($examRows)->firstWhere('exam_id', (int) $examId);
                $w = (int) ($exam['questions'] ?? 0);
                $sum += $value * $w;
                $weight += $w;
            }
            $weighted[$scope] = $weight > 0
                ? ['available' => true, 'percentile' => round($sum / $weight, 2)]
                : ['available' => false, 'label' => 'Not enough data'];
        }

        $studySessionSeconds = DB::getSchemaBuilder()->hasTable('study_sessions')
            ? (int) DB::table('study_sessions')->where('user_id', $studentId)
                ->whereBetween('started_at', [$startUtc->toDateTimeString(), $endUtc->toDateTimeString()])
                ->sum('active_seconds')
            : 0;

        $previous = StudentWeeklyReport::query()->where('student_id', $studentId)
            ->where('period_start', $periodStart->copy()->subWeek()->toDateString())->first();
        $previousSummary = $previous?->payload['performance_report']['summary'] ?? null;
        $previousBreakdown = $previous?->payload['performance_report']['breakdown'] ?? [];
        foreach ($breakdown as $dimension => &$groups) {
            foreach ($groups as &$group) {
                $oldGroups = collect($previousBreakdown[$dimension] ?? []);
                $old = in_array($dimension, ['bloom', 'difficulty'], true)
                    ? $oldGroups->firstWhere('label', $group['label'])
                    : $oldGroups->firstWhere('id', $group['id']);
                $group['change_vs_previous'] = $old && is_numeric($old['score'] ?? null) && is_numeric($group['score'])
                    ? round((float) $group['score'] - (float) $old['score'], 2)
                    : 'New';
                $group['previous_total'] = (int) ($old['total'] ?? 0);
            }
            unset($group);
        }
        unset($groups);

        return [
            'summary' => [
                'exams_attempted' => $attemptedExamCount,
                'retakes_excluded' => count($retakes),
                'questions_shown' => $totalShown,
                'answered' => $answered,
                'correct' => $correct,
                'incorrect' => $incorrect,
                'unanswered' => $unanswered,
                'score' => $totalShown > 0 ? round($correct / $totalShown * 100, 2) : null,
                'active_seconds' => $activeSeconds,
                'study_session_seconds' => $studySessionSeconds,
                'total_study_seconds' => $activeSeconds + $studySessionSeconds,
                'previous_week' => $previousSummary,
                'change' => $previousSummary ? [
                    'questions_shown' => $totalShown - (int) ($previousSummary['questions_shown'] ?? 0),
                    'score_points' => $totalShown > 0 && isset($previousSummary['score'])
                        ? round(($correct / $totalShown * 100) - (float) $previousSummary['score'], 2) : null,
                ] : ['label' => 'New'],
            ],
            'percentiles' => [
                'by_exam' => $percentiles,
                'weekly_weighted' => $weighted,
            ],
            'exams' => $examRows,
            'retakes' => $retakeRows,
            'breakdown' => $breakdown,
            'weakest_chapters' => $weakestChapters,
            'question_appendix' => $appendix,
            'data_quality' => [
                'attempts_without_question_snapshots' => collect($examRows)->where('historical_question_detail_available', false)->count(),
                'attempts_without_question_exposure_tracking' => collect($examRows)->where('question_exposure_tracking_available', false)->count(),
                'active_time_source' => 'attempt_question_snapshot_heartbeat',
                'note' => 'Legacy attempts without immutable question snapshots can only use saved attempt counters; they cannot provide a question-level appendix.',
            ],
        ];
    }
}
