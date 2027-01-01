<?php

namespace App\Services\Performance;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\ExamAttempt;
use App\Models\StudyMaterial;
use App\Models\SubTopic;
use App\Models\Topic;
use App\Models\User;
use App\Services\ShortNote\ShortNoteFinder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AttemptPerformanceAnalyticsService
{
    public function getAttemptDetail(int $studentId, int $attemptId): ?array
    {
        $attempt = ExamAttempt::query()
            ->with(['exam:id,exam_title,passing_percentage,total_time', 'examMode:id,name'])
            ->where('id', $attemptId)
            ->where('user_id', $studentId)
            ->first();

        if (! $attempt) {
            return null;
        }

        $answers = DB::table('student_answers')
            ->where('attempt_id', $attempt->id)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get(['id', 'question_id', 'selected_option_id', 'selected_option', 'answer_text', 'is_correct', 'time_taken_seconds']);

        $snapshots = Schema::hasTable('exam_attempt_question_snapshots')
            ? DB::table('exam_attempt_question_snapshots')
                ->where('attempt_id', $attempt->id)
                ->orderBy('question_order')
                ->orderBy('question_id')
                ->get()
            : collect();

        // Legacy attempts have no immutable question set. Reconcile saved
        // answer rows with the completed attempt counters, then keep all
        // taxonomy buckets explicitly Unclassified rather than using today's
        // edited question metadata.
        $historicalMetadataAvailable = $snapshots->isNotEmpty();
        $latestAnswers = [];
        $timingAnswers = [];
        foreach ($answers as $answer) {
            $timingAnswers[(int) $answer->question_id] = $answer;
        }
        if (! $historicalMetadataAvailable) {
            $savedCorrect = 0;
            $savedIncorrect = 0;
            foreach ($answers as $answer) {
                $answerStatus = AttemptPerformanceMath::answerStatus($answer);
                if ($answerStatus === 'correct') $savedCorrect++;
                elseif ($answerStatus === 'incorrect') $savedIncorrect++;
            }

            $total = max(0, (int) $attempt->total_questions);
            if ($total === 0) {
                $total = (int) DB::table('exam_questions')->where('exam_id', $attempt->exam_id)->count();
            }
            $legacyCorrect = max($savedCorrect, (int) ($attempt->correct_answers ?? 0));
            $legacyIncorrect = max($savedIncorrect, (int) ($attempt->wrong_answers ?? 0));
            $legacyCorrect = min($total, $legacyCorrect);
            $legacyIncorrect = min(max(0, $total - $legacyCorrect), $legacyIncorrect);

            $snapshotIndexes = $total > 0 ? range(1, $total) : [];
            $snapshots = collect($snapshotIndexes)->map(fn ($index) => (object) [
                'question_id' => -1 * $index,
                'question_order' => $index,
                'points' => 1,
                'course_id' => null,
                'chapter_id' => null,
                'topic_id' => null,
                'sub_topic_id' => null,
                'bloom_level' => null,
                'difficulty' => null,
                'snapshot_source' => 'legacy_metadata_unavailable',
            ]);

            for ($index = 1; $index <= $legacyCorrect; $index++) {
                $latestAnswers[-1 * $index] = (object) [
                    'selected_option_id' => 1,
                    'selected_option' => null,
                    'answer_text' => null,
                    'is_correct' => true,
                ];
            }
            for ($index = $legacyCorrect + 1; $index <= $legacyCorrect + $legacyIncorrect; $index++) {
                $latestAnswers[-1 * $index] = (object) [
                    'selected_option_id' => 1,
                    'selected_option' => null,
                    'answer_text' => null,
                    'is_correct' => false,
                ];
            }
        } else {
            foreach ($answers as $answer) {
                $latestAnswers[(int) $answer->question_id] = $answer;
            }
        }

        $total = $snapshots->count();
        $correct = 0;
        $incorrect = 0;
        $skipped = 0;
        $bloom = [];
        $difficulty = [];
        $tree = [];
        $missedSubtopics = [];

        $ids = [
            'courses' => $snapshots->pluck('course_id')->filter()->unique()->values()->all(),
            'chapters' => $snapshots->pluck('chapter_id')->filter()->unique()->values()->all(),
            'topics' => $snapshots->pluck('topic_id')->filter()->unique()->values()->all(),
            'subtopics' => $snapshots->pluck('sub_topic_id')->filter()->unique()->values()->all(),
        ];
        $names = [
            'courses' => $ids['courses'] ? Course::whereIn('id', $ids['courses'])->pluck('name', 'id') : collect(),
            'chapters' => $ids['chapters'] ? Chapter::whereIn('id', $ids['chapters'])->pluck('name', 'id') : collect(),
            'topics' => $ids['topics'] ? Topic::whereIn('id', $ids['topics'])->pluck('topic_name', 'id') : collect(),
            'subtopics' => $ids['subtopics'] ? SubTopic::whereIn('id', $ids['subtopics'])->get(['id', 'name', 'title'])->mapWithKeys(fn ($row) => [$row->id => ($row->name ?: $row->title)]) : collect(),
        ];

        foreach ($snapshots as $snapshot) {
            $questionId = (int) $snapshot->question_id;
            $answer = $latestAnswers[$questionId] ?? null;
            $snapshotStatus = $snapshot->answer_status ?? null;
            $status = in_array($snapshotStatus, ['correct', 'incorrect', 'skipped'], true)
                ? $snapshotStatus
                : AttemptPerformanceMath::answerStatus($answer);

            if ($status === 'correct') $correct++;
            elseif ($status === 'incorrect') $incorrect++;
            else $skipped++;

            $bloomKey = trim((string) ($snapshot->bloom_level ?? '')) ?: 'Unclassified';
            $difficultyKey = trim((string) ($snapshot->difficulty ?? '')) ?: 'Unclassified';
            $this->incrementBucket($bloom, $bloomKey, $status);
            $this->incrementBucket($difficulty, $difficultyKey, $status);

            $courseId = $snapshot->course_id ?: 'unclassified';
            $chapterId = $snapshot->chapter_id ?: 'unclassified';
            $topicId = $snapshot->topic_id ?: 'unclassified';
            $subTopicId = $snapshot->sub_topic_id ?: 'unclassified';

            $courseName = $names['courses']->get($courseId, $courseId === 'unclassified' ? 'Unclassified' : 'Course');
            $chapterName = $names['chapters']->get($chapterId, $chapterId === 'unclassified' ? 'Unclassified' : 'Chapter');
            $topicName = $names['topics']->get($topicId, $topicId === 'unclassified' ? 'Unclassified' : 'Topic');
            $subTopicName = $names['subtopics']->get($subTopicId, $subTopicId === 'unclassified' ? 'Unclassified' : 'Subtopic');

            $courseKey = (string) $courseId;
            $chapterKey = (string) $chapterId;
            $topicKey = (string) $topicId;
            $subTopicKey = (string) $subTopicId;
            $this->ensureNode($tree, $courseKey, $courseId, $courseName);
            $this->ensureNode($tree[$courseKey]['children'], $chapterKey, $chapterId, $chapterName);
            $this->ensureNode($tree[$courseKey]['children'][$chapterKey]['children'], $topicKey, $topicId, $topicName);
            $this->ensureNode($tree[$courseKey]['children'][$chapterKey]['children'][$topicKey]['children'], $subTopicKey, $subTopicId, $subTopicName);

            $this->incrementNode($tree[$courseKey], $status);
            $this->incrementNode($tree[$courseKey]['children'][$chapterKey], $status);
            $this->incrementNode($tree[$courseKey]['children'][$chapterKey]['children'][$topicKey], $status);
            $this->incrementNode($tree[$courseKey]['children'][$chapterKey]['children'][$topicKey]['children'][$subTopicKey], $status);

            if ($status !== 'correct') {
                $missedSubtopics[$subTopicKey] ??= [
                    'sub_topic_id' => $snapshot->sub_topic_id ? (int) $snapshot->sub_topic_id : null,
                    'name' => $subTopicName,
                    'incorrect' => 0,
                    'skipped' => 0,
                    'missed' => 0,
                    'chapter_id' => $snapshot->chapter_id ? (int) $snapshot->chapter_id : null,
                ];
                $missedSubtopics[$subTopicKey][$status]++;
                $missedSubtopics[$subTopicKey]['missed']++;
            }
        }

        // Prefer persisted per-answer timing; use snapshot active time only as fallback.
        // Do not infer per-question time from the whole-exam wall clock.
        $timeTotals = [
            'correct' => ['seconds' => 0, 'count' => 0],
            'incorrect' => ['seconds' => 0, 'count' => 0],
        ];
        if (! $historicalMetadataAvailable) {
            // Older attempts may lack frozen metadata but still have real
            // answer-level timing. Use those saved rows without inventing taxonomy.
            foreach ($timingAnswers as $answer) {
                $status = AttemptPerformanceMath::answerStatus($answer);
                $seconds = max(0, (int) ($answer->time_taken_seconds ?? 0));
                if ($seconds > 0 && isset($timeTotals[$status])) {
                    $timeTotals[$status]['seconds'] += $seconds;
                    $timeTotals[$status]['count']++;
                }
            }
        } else {
            foreach ($snapshots as $snapshot) {
                $questionId = (int) $snapshot->question_id;
                $answer = $latestAnswers[$questionId] ?? null;
                $snapshotStatus = $snapshot->answer_status ?? null;
                $status = in_array($snapshotStatus, ['correct', 'incorrect', 'skipped'], true)
                    ? $snapshotStatus
                    : AttemptPerformanceMath::answerStatus($answer);
                $answerSeconds = (int) ($answer->time_taken_seconds ?? 0);
                $snapshotSeconds = (int) ($snapshot->time_spent_seconds ?? 0);
                $seconds = max(0, $answerSeconds > 0 ? $answerSeconds : $snapshotSeconds);
                if ($seconds > 0 && isset($timeTotals[$status])) {
                    $timeTotals[$status]['seconds'] += $seconds;
                    $timeTotals[$status]['count']++;
                }
            }
        }

        $allowedMinutes = max(0, (int) ($attempt->exam?->total_time ?? 0));
        $allowedSeconds = ($attempt->start_time && $attempt->expires_at)
            ? max(0, (int) $attempt->start_time->diffInSeconds($attempt->expires_at))
            : ($allowedMinutes * 60);
        $budgetQuestionCount = max(0, (int) ($attempt->original_exam_question_count ?: $total));
        $allocatedSeconds = $allowedSeconds > 0 && $budgetQuestionCount > 0
            ? round($allowedSeconds / $budgetQuestionCount, 1)
            : null;
        $averageCorrectSeconds = $timeTotals['correct']['count'] > 0
            ? round($timeTotals['correct']['seconds'] / $timeTotals['correct']['count'], 1)
            : null;
        $averageIncorrectSeconds = $timeTotals['incorrect']['count'] > 0
            ? round($timeTotals['incorrect']['seconds'] / $timeTotals['incorrect']['count'], 1)
            : null;
        $timeInsights = [];
        if ($timeTotals['incorrect']['count'] >= 3 && $allocatedSeconds !== null
            && $averageIncorrectSeconds !== null && $averageIncorrectSeconds < ($allocatedSeconds * 0.5)) {
            $timeInsights[] = [
                'type' => 'possible_rushing',
                'title' => 'Possible rushing pattern',
                'message' => 'Your incorrect answers were completed in less than half the allocated average time. Slow down, read the full question, and compare the answer choices before submitting.',
                'evidence' => $timeTotals['incorrect']['count'].' timed incorrect answers; average '.$averageIncorrectSeconds.' seconds versus '.$allocatedSeconds.' seconds allocated.',
            ];
        } elseif ($timeTotals['incorrect']['count'] >= 3 && $averageCorrectSeconds !== null
            && $averageIncorrectSeconds !== null && $averageIncorrectSeconds < ($averageCorrectSeconds * 0.6)) {
            $timeInsights[] = [
                'type' => 'answer_time_difference',
                'title' => 'Review your answering pace',
                'message' => 'Your incorrect answers were answered much faster than your correct answers. Take a moment to check the question wording and all available choices.',
                'evidence' => $timeTotals['incorrect']['count'].' timed incorrect answers; '.$averageIncorrectSeconds.' seconds average incorrect versus '.$averageCorrectSeconds.' seconds average correct.',
            ];
        }

        $timeAnalysis = [
            'available' => ($timeTotals['correct']['count'] + $timeTotals['incorrect']['count']) > 0,
            'correct' => [
                'timed_questions' => $timeTotals['correct']['count'],
                'average_seconds' => $averageCorrectSeconds,
            ],
            'incorrect' => [
                'timed_questions' => $timeTotals['incorrect']['count'],
                'average_seconds' => $averageIncorrectSeconds,
            ],
            'allocated_seconds_per_question' => $allocatedSeconds,
            'insights' => $timeInsights,
            'allocated_duration_minutes' => $allowedSeconds > 0 ? round($allowedSeconds / 60, 1) : null,
            'notice' => ($timeTotals['correct']['count'] + $timeTotals['incorrect']['count']) > 0
                ? null
                : 'Question-level timing was not saved for this attempt. Time averages are unavailable.',
        ];

        $answered = $correct + $incorrect;
        $percent = AttemptPerformanceMath::percent($correct, $total);
        $missed = $incorrect + $skipped;
        $historicalPatterns = $this->getHistoricalPatterns($studentId, (int) $attempt->id, $percent);

        $chapterIds = collect($missedSubtopics)->pluck('chapter_id')->filter()->unique()->values();
        $shortNotes = collect();
        if ($chapterIds->isNotEmpty()) {
            $student = User::find($studentId);
            $placeSets = [];
            foreach ($snapshots as $snapshot) {
                if (! $snapshot->chapter_id) continue;
                $chapterId = (int) $snapshot->chapter_id;
                $placeSets[$chapterId] ??= [[
                    'course_id' => $snapshot->course_id ? (int) $snapshot->course_id : null,
                    'chapter_id' => $chapterId,
                    'topic_id' => null,
                    'sub_topic_id' => null,
                ]];
            }

            // Reuse the canonical short-note matcher and its protection checks.
            $matchedNotes = app(ShortNoteFinder::class)->forPlaceSets($placeSets, $student, 10);
            $candidateIds = collect($matchedNotes)->flatten(1)->pluck('id')->unique()->values();
            $publishedIds = $candidateIds->isEmpty()
                ? collect()
                : StudyMaterial::query()
                    ->whereIn('id', $candidateIds)
                    ->where('status', 'published')
                    ->where('is_active', true)
                    ->pluck('id')
                    ->flip();

            foreach ($matchedNotes as $chapterId => $notes) {
                $shortNotes[$chapterId] = collect($notes)
                    ->filter(fn ($note) => ($note['match_level'] ?? null) === 'chapter'
                        && (int) ($note['chapter_id'] ?? 0) === (int) $chapterId
                        && $publishedIds->has((int) $note['id']))
                    ->map(fn ($note) => [
                        'id' => (int) $note['id'],
                        'title' => $note['title'],
                    ])
                    ->values();
            }
        }

        $chapterMisses = [];
        foreach ($missedSubtopics as $item) {
            if (! $item['chapter_id']) continue;
            $chapterId = $item['chapter_id'];
            $chapterMisses[$chapterId] = ($chapterMisses[$chapterId] ?? 0) + $item['missed'];
        }
        arsort($chapterMisses);
        $chapterRecommendations = [];
        foreach ($chapterMisses as $chapterId => $missedCount) {
            $notes = $shortNotes->get($chapterId, collect())->map(fn ($note) => [
                'id' => (int) ($note['id'] ?? 0),
                'title' => (string) ($note['title'] ?? ''),
            ])->filter(fn ($note) => $note['id'] > 0 && $note['title'] !== '')->values();
            $chapterRecommendations[] = [
                'chapter_id' => (int) $chapterId,
                'chapter_name' => $names['chapters']->get($chapterId, 'Chapter'),
                'missed_questions' => $missedCount,
                'short_notes' => $notes,
                'note_message' => $notes->isEmpty() ? 'No short note available yet' : null,
            ];
        }

        $missedSubtopics = array_values($missedSubtopics);
        usort($missedSubtopics, fn ($a, $b) => $b['missed'] <=> $a['missed']);

        // Surface only categories with enough answered questions to avoid
        // making strong claims from one or two mistakes.
        $classificationInsights = [];
        foreach (['bloom_level' => $bloom, 'difficulty' => $difficulty] as $dimension => $buckets) {
            foreach ($buckets as $name => $values) {
                if (trim((string) $name) === 'Unclassified') continue;
                $answeredInBucket = $values['correct'] + $values['incorrect'];
                if ($answeredInBucket < 3) continue;
                $accuracy = round(($values['correct'] / $answeredInBucket) * 100, 1);
                if ($accuracy >= 60) continue;
                $classificationInsights[] = [
                    'dimension' => $dimension,
                    'name' => (string) $name,
                    'answered' => $answeredInBucket,
                    'correct' => $values['correct'],
                    'incorrect' => $values['incorrect'],
                    'accuracy' => $accuracy,
                ];
            }
        }

        $walkCurriculum = function (array $nodes, int $depth = 0) use (&$walkCurriculum, &$classificationInsights) {
            $dimensions = ['course', 'chapter', 'topic', 'subtopic'];
            foreach ($nodes as $node) {
                $answeredInNode = (int) ($node['correct'] ?? 0) + (int) ($node['incorrect'] ?? 0);
                if ($answeredInNode >= 3 && ($node['name'] ?? null) !== 'Unclassified') {
                    $accuracy = round(($node['correct'] / $answeredInNode) * 100, 1);
                    if ($accuracy < 60) {
                        $classificationInsights[] = [
                            'dimension' => $dimensions[min($depth, 3)],
                            'name' => (string) $node['name'],
                            'answered' => $answeredInNode,
                            'correct' => (int) $node['correct'],
                            'incorrect' => (int) $node['incorrect'],
                            'accuracy' => $accuracy,
                        ];
                    }
                }
                $walkCurriculum($node['children'] ?? [], min($depth + 1, 3));
            }
        };
        $walkCurriculum($tree);
        usort($classificationInsights, fn ($a, $b) => $a['accuracy'] <=> $b['accuracy']);
        $classificationInsights = array_slice($classificationInsights, 0, 10);

        return [
            'attempt' => [
                'id' => (int) $attempt->id,
                'exam_id' => (int) $attempt->exam_id,
                'exam_title' => $attempt->exam?->exam_title,
                'type' => $attempt->examMode?->name ?: $attempt->mode,
                'status' => $attempt->status,
                'completed_at' => $attempt->completed_at ?: $attempt->end_time,
                'original_exam_question_count' => $attempt->original_exam_question_count !== null
                    ? (int) $attempt->original_exam_question_count
                    : null,
                'attempt_question_count' => $total,
            ],
            'summary' => [
                'total' => $total,
                'answered' => $answered,
                'correct' => $correct,
                'incorrect' => $incorrect,
                'skipped' => $skipped,
                'missed' => $missed,
                'percent' => $percent,
            ],
            'breakdowns' => [
                'bloom_level' => $this->formatBuckets($bloom),
                'difficulty' => $this->formatBuckets($difficulty),
            ],
            'curriculum_tree' => $this->normaliseTreeNodes($tree),
            'most_missed_subtopics' => $missedSubtopics,
            'chapter_short_notes' => $chapterRecommendations,
            'historical_metadata_available' => $historicalMetadataAvailable,
            'metadata_notice' => $historicalMetadataAvailable ? null : 'This older attempt has no saved question metadata snapshot. Curriculum and classification history cannot be verified.',
            'time_analysis' => $timeAnalysis,
            'classification_insights' => $classificationInsights,
            'historical_patterns' => $historicalPatterns,
            'comparison' => $this->getComparison($attempt, $studentId, $percent),
        ];
    }

    /**
     * Compare the current attempt with up to 30 previous completed attempts.
     * Taxonomy is read from immutable attempt snapshots, never current question rows.
     */
    private function getHistoricalPatterns(int $studentId, int $currentAttemptId, float $currentPercent): array
    {
        $priorAttempts = DB::table('exam_attempts')
            ->where('user_id', $studentId)
            ->where('id', '!=', $currentAttemptId)
            ->whereIn('status', ['completed', 'submitted', 'graded'])
            ->whereNull('deleted_at')
            ->orderByRaw('COALESCE(completed_at, end_time, created_at) DESC')
            ->limit(30)
            ->get(['id']);

        if ($priorAttempts->isEmpty()) {
            return [
                'available' => false,
                'previous_attempts' => 0,
                'previous_average_accuracy' => null,
                'latest_previous_accuracy' => null,
                'accuracy_change_points' => null,
                'average_correct_answer_seconds' => null,
                'average_incorrect_answer_seconds' => null,
                'timed_questions' => 0,
                'recurring_weak_areas' => [],
                'notice' => 'Complete more exams to unlock comparisons across your exam history.',
            ];
        }

        $attemptIds = $priorAttempts->pluck('id')->map(fn ($id) => (int) $id)->all();
        $snapshots = Schema::hasTable('exam_attempt_question_snapshots')
            ? DB::table('exam_attempt_question_snapshots')
                ->whereIn('attempt_id', $attemptIds)
                ->orderBy('id')
                ->get([
                    'attempt_id', 'question_id', 'course_id', 'chapter_id',
                    'topic_id', 'sub_topic_id', 'bloom_level', 'difficulty',
                    'answer_status', 'time_spent_seconds',
                ])
            : collect();
        $answers = DB::table('student_answers')
            ->whereIn('attempt_id', $attemptIds)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get([
                'id', 'attempt_id', 'question_id', 'selected_option_id',
                'selected_option', 'answer_text', 'is_correct', 'time_taken_seconds',
            ]);

        $latestAnswers = [];
        foreach ($answers as $answer) {
            $latestAnswers[(int) $answer->attempt_id][(int) $answer->question_id] = $answer;
        }

        $attemptScores = [];
        $timeTotals = [
            'correct' => ['seconds' => 0, 'count' => 0],
            'incorrect' => ['seconds' => 0, 'count' => 0],
            'skipped' => ['seconds' => 0, 'count' => 0],
        ];
        $areas = [];
        $dimensions = [
            'course' => 'course_id',
            'chapter' => 'chapter_id',
            'topic' => 'topic_id',
            'subtopic' => 'sub_topic_id',
            'bloom_level' => 'bloom_level',
            'difficulty' => 'difficulty',
        ];

        foreach ($snapshots as $snapshot) {
            $attemptId = (int) $snapshot->attempt_id;
            $questionId = (int) $snapshot->question_id;
            $answer = $latestAnswers[$attemptId][$questionId] ?? null;
            $snapshotStatus = $snapshot->answer_status ?? null;
            $status = in_array($snapshotStatus, ['correct', 'incorrect', 'skipped'], true)
                ? $snapshotStatus
                : AttemptPerformanceMath::answerStatus($answer);

            $attemptScores[$attemptId] ??= ['total' => 0, 'correct' => 0];
            $attemptScores[$attemptId]['total']++;
            if ($status === 'correct') $attemptScores[$attemptId]['correct']++;

            foreach ($dimensions as $dimension => $column) {
                $value = $snapshot->{$column} ?? null;
                if ($value === null || trim((string) $value) === '') continue;
                $key = $dimension . ':' . (string) $value;
                $areas[$key] ??= [
                    'dimension' => $dimension,
                    'value' => $value,
                    'attempt_ids' => [],
                    'answered' => 0,
                    'correct' => 0,
                ];
                if ($status === 'correct' || $status === 'incorrect') {
                    $areas[$key]['attempt_ids'][$attemptId] = true;
                    $areas[$key]['answered']++;
                    if ($status === 'correct') $areas[$key]['correct']++;
                }
            }
        }

        // Historical timing uses the same immutable answer classification
        // as historical accuracy. Some legacy answer rows have timing but no
        // selected_option_id, while their attempt snapshot still records that
        // the question was answered correctly or incorrectly.
        $snapshotByAttemptQuestion = [];
        foreach ($snapshots as $snapshot) {
            $snapshotByAttemptQuestion[(int) $snapshot->attempt_id][(int) $snapshot->question_id] = $snapshot;
        }

        foreach ($latestAnswers as $attemptId => $answersByAttempt) {
            foreach ($answersByAttempt as $questionId => $answer) {
                $snapshot = $snapshotByAttemptQuestion[(int) $attemptId][(int) $questionId] ?? null;
                $snapshotStatus = $snapshot->answer_status ?? null;
                $status = in_array($snapshotStatus, ['correct', 'incorrect', 'skipped'], true)
                    ? $snapshotStatus
                    : AttemptPerformanceMath::answerStatus($answer);
                $answerSeconds = max(0, (int) ($answer->time_taken_seconds ?? 0));
                $snapshotSeconds = max(0, (int) ($snapshot->time_spent_seconds ?? 0));
                $seconds = $answerSeconds > 0 ? $answerSeconds : $snapshotSeconds;

                if ($seconds > 0 && isset($timeTotals[$status])) {
                    $timeTotals[$status]['seconds'] += $seconds;
                    $timeTotals[$status]['count']++;
                }
            }
        }

        $attemptOrder = array_flip($attemptIds); // IDs are newest-first from the query.
        $perAttemptAccuracy = collect($attemptScores)
            ->filter(fn ($row) => $row['total'] > 0)
            ->sortBy(fn ($row, $id) => $attemptOrder[$id] ?? PHP_INT_MAX)
            ->map(fn ($row) => round(($row['correct'] / $row['total']) * 100, 2));
        $latestPreviousAccuracy = $perAttemptAccuracy->first();
        $previousAverageAccuracy = $perAttemptAccuracy->isNotEmpty()
            ? round($perAttemptAccuracy->avg(), 2)
            : null;

        $idsByDimension = [];
        foreach ($areas as $area) {
            if (is_numeric($area['value']) && in_array($area['dimension'], ['course', 'chapter', 'topic', 'subtopic'], true)) {
                $idsByDimension[$area['dimension']][] = (int) $area['value'];
            }
        }
        $names = [
            'course' => empty($idsByDimension['course']) ? collect() : Course::whereIn('id', array_unique($idsByDimension['course']))->pluck('name', 'id'),
            'chapter' => empty($idsByDimension['chapter']) ? collect() : Chapter::whereIn('id', array_unique($idsByDimension['chapter']))->pluck('name', 'id'),
            'topic' => empty($idsByDimension['topic']) ? collect() : Topic::whereIn('id', array_unique($idsByDimension['topic']))->pluck('topic_name', 'id'),
            'subtopic' => empty($idsByDimension['subtopic']) ? collect() : SubTopic::whereIn('id', array_unique($idsByDimension['subtopic']))->get(['id', 'name', 'title'])->mapWithKeys(fn ($row) => [$row->id => ($row->name ?: $row->title)]),
        ];

        $weakAreas = [];
        foreach ($areas as $area) {
            $attemptCount = count($area['attempt_ids']);
            if ($attemptCount < 2 || $area['answered'] < 3) continue;
            $accuracy = round(($area['correct'] / $area['answered']) * 100, 1);
            if ($accuracy >= 60) continue;
            $dimension = $area['dimension'];
            $value = $area['value'];
            $label = in_array($dimension, ['course', 'chapter', 'topic', 'subtopic'], true)
                ? (string) ($names[$dimension]->get((int) $value) ?? ucfirst($dimension))
                : (string) $value;
            $weakAreas[] = [
                'dimension' => $dimension,
                'name' => $label,
                'attempts' => $attemptCount,
                'answered' => $area['answered'],
                'correct' => $area['correct'],
                'incorrect' => $area['answered'] - $area['correct'],
                'accuracy' => $accuracy,
            ];
        }
        usort($weakAreas, fn ($a, $b) => $a['accuracy'] <=> $b['accuracy']);
        $weakAreas = array_slice($weakAreas, 0, 8);
        $timedCount = $timeTotals['correct']['count'] + $timeTotals['incorrect']['count'];

        return [
            'available' => $perAttemptAccuracy->isNotEmpty() || $timedCount > 0,
            'previous_attempts' => $priorAttempts->count(),
            'attempts_with_snapshot_data' => $perAttemptAccuracy->count(),
            'previous_average_accuracy' => $previousAverageAccuracy,
            'latest_previous_accuracy' => $latestPreviousAccuracy,
            'accuracy_change_points' => $previousAverageAccuracy !== null
                ? round($currentPercent - $previousAverageAccuracy, 1)
                : null,
            'average_correct_answer_seconds' => $timeTotals['correct']['count'] > 0
                ? round($timeTotals['correct']['seconds'] / $timeTotals['correct']['count'], 1)
                : null,
            'average_incorrect_answer_seconds' => $timeTotals['incorrect']['count'] > 0
                ? round($timeTotals['incorrect']['seconds'] / $timeTotals['incorrect']['count'], 1)
                : null,
            'timed_questions' => $timedCount,
            'recurring_weak_areas' => $weakAreas,
            'notice' => $perAttemptAccuracy->isEmpty() && $timedCount === 0
                ? 'Previous attempts exist, but saved question snapshots or question-level timing are unavailable for a reliable comparison.'
                : null,
        ];
    }

    /**
     * Anonymous comparison against each other student's first completed
     * attempt for this exam. Cohort rows are cached briefly and never expose
     * individual student records.
     */
    private function getComparison(ExamAttempt $attempt, int $studentId, float $studentPercent): array
    {
        $cohort = \Illuminate\Support\Facades\Cache::remember(
            'performance:first-completed-cohort:'.$attempt->exam_id,
            now()->addMinutes(5),
            function () use ($attempt) {
                $firstAttempts = DB::table('exam_attempts as ea')
                    ->join('users as cohort_user', 'cohort_user.id', '=', 'ea.user_id')
                    ->where('ea.exam_id', $attempt->exam_id)
                    ->where('ea.status', 'completed')
                    ->whereNotNull('ea.user_id')
                    ->whereNotNull('ea.completed_at')
                    ->whereNotExists(function ($query) {
                        $query->selectRaw('1')
                            ->from('exam_attempts as earlier')
                            ->whereColumn('earlier.exam_id', 'ea.exam_id')
                            ->whereColumn('earlier.user_id', 'ea.user_id')
                            ->where('earlier.status', 'completed')
                            ->whereNotNull('earlier.completed_at')
                            ->where(function ($earlier) {
                                $earlier->whereColumn('earlier.completed_at', '<', 'ea.completed_at')
                                    ->orWhere(function ($sameTime) {
                                        $sameTime->whereColumn('earlier.completed_at', '=', 'ea.completed_at')
                                            ->whereColumn('earlier.id', '<', 'ea.id');
                                    });
                            });
                    })
                    ->where('ea.total_questions', '>', 0)
                    ->get(['ea.id', 'ea.user_id', 'cohort_user.university_id', 'ea.correct_answers', 'ea.total_questions']);

                if ($firstAttempts->isEmpty()) {
                    return [];
                }

                $attemptIds = $firstAttempts->pluck('id')->all();
                $snapshotScores = Schema::hasTable('exam_attempt_question_snapshots')
                    ? DB::table('exam_attempt_question_snapshots as snapshots')
                        ->leftJoin('student_answers as answers', function ($join) {
                            $join->on('answers.attempt_id', '=', 'snapshots.attempt_id')
                                ->on('answers.question_id', '=', 'snapshots.question_id')
                                ->whereNull('answers.deleted_at');
                        })
                        ->whereIn('snapshots.attempt_id', $attemptIds)
                        ->groupBy('snapshots.attempt_id')
                        ->selectRaw("
                            snapshots.attempt_id,
                            COUNT(DISTINCT snapshots.id) AS total_questions,
                            SUM(
                                CASE
                                    WHEN snapshots.answer_status = 'correct' THEN 1
                                    WHEN snapshots.answer_status IS NULL
                                        AND answers.is_correct = 1
                                        AND (
                                            answers.selected_option_id IS NOT NULL
                                            OR TRIM(COALESCE(answers.selected_option, '')) NOT IN ('', '[]', '{}', 'null')
                                            OR TRIM(COALESCE(answers.answer_text, '')) NOT IN ('', '[]', '{}', 'null')
                                        )
                                        THEN 1
                                    ELSE 0
                                END
                            ) AS correct_answers
                        ")
                        ->get()
                        ->keyBy('attempt_id')
                    : collect();

                $legacyIds = $firstAttempts
                    ->reject(fn ($row) => $snapshotScores->has($row->id))
                    ->pluck('id')
                    ->all();
                $legacyAnswerCounts = empty($legacyIds) ? collect() : DB::table('student_answers')
                    ->whereIn('attempt_id', $legacyIds)
                    ->whereNull('deleted_at')
                    ->where('is_correct', true)
                    ->where(function ($query) {
                        $query->whereNotNull('selected_option_id')
                            ->orWhereRaw("TRIM(COALESCE(selected_option, '')) NOT IN ('', '[]', '{}', 'null')")
                            ->orWhereRaw("TRIM(COALESCE(answer_text, '')) NOT IN ('', '[]', '{}', 'null')");
                    })
                    ->groupBy('attempt_id')
                    ->selectRaw('attempt_id, COUNT(*) AS correct_answers')
                    ->get()
                    ->keyBy('attempt_id');

                return $firstAttempts->map(function ($row) use ($snapshotScores, $legacyAnswerCounts) {
                    $snapshot = $snapshotScores->get($row->id);
                    $total = $snapshot ? (int) $snapshot->total_questions : (int) $row->total_questions;
                    $savedCorrect = $snapshot
                        ? (int) $snapshot->correct_answers
                        : (int) ($legacyAnswerCounts->get($row->id)->correct_answers ?? 0);
                    $correct = min($total, max($savedCorrect, (int) $row->correct_answers));

                    if ($total <= 0) {
                        return null;
                    }

                    return [
                        'user_id' => (int) $row->user_id,
                        'university_id' => $row->university_id ? (int) $row->university_id : null,
                        'score' => round(($correct / $total) * 100, 2),
                    ];
                })->filter()->values()->all();
            }
        );

        $others = collect($cohort)->where('user_id', '!=', $studentId)->values();
        $universityId = DB::table('users')->where('id', $studentId)->value('university_id');
        $universityCohort = $universityId
            ? collect($cohort)->filter(fn ($row) => (int) ($row['university_id'] ?? 0) === (int) $universityId)->values()
            : collect();
        $universityOthers = $universityCohort->where('user_id', '!=', $studentId)->values();

        $currentCompletedAt = $attempt->completed_at ?: ($attempt->end_time ?: $attempt->created_at);
        $priorAttempts = ExamAttempt::query()
            ->where('exam_id', $attempt->exam_id)
            ->where('user_id', $studentId)
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->where(function ($query) use ($currentCompletedAt, $attempt) {
                $query->where('completed_at', '<', $currentCompletedAt)
                    ->orWhere(function ($sameTime) use ($currentCompletedAt, $attempt) {
                        $sameTime->where('completed_at', '=', $currentCompletedAt)
                            ->where('id', '<', $attempt->id);
                    });
            })
            ->exists();

        $available = AttemptPerformanceMath::comparisonAvailable($others->count());
        $universityAvailable = AttemptPerformanceMath::comparisonAvailable($universityOthers->count());
        $lower = $available ? $others->where('score', '<', $studentPercent)->count() : null;

        return [
            'is_retake' => $priorAttempts,
            'score_band' => $this->scoreBand($studentPercent),
            'overall' => $available ? [
                'students_count' => count($cohort),
                'other_students' => $others->count(),
                'average_percent' => round(collect($cohort)->avg('score'), 2),
                'students_scored_higher_than' => $lower,
                'percentile' => AttemptPerformanceMath::percentile($lower, $others->count()),
            ] : [
                'available' => false,
                'message' => 'Comparison is hidden until at least 10 other students have completed this exam.',
            ],
            'university' => $universityAvailable ? [
                'students_count' => $universityCohort->count(),
                'other_students' => $universityOthers->count(),
                'average_percent' => round($universityCohort->avg('score'), 2),
            ] : [
                'available' => false,
                'message' => 'University comparison is hidden until at least 10 other students from your university have completed this exam.',
            ],
        ];
    }

    private function scoreBand(float $score): string
    {
        return AttemptPerformanceMath::scoreBand($score);
    }

    private function hasAnswerText($value): bool
    {
        if ($value === null) return false;
        $text = trim((string) $value);
        return $text !== '' && ! in_array($text, ['[]', '{}', 'null'], true);
    }

    private function incrementBucket(array &$buckets, string $key, string $status): void
    {
        $buckets[$key] ??= ['total' => 0, 'correct' => 0, 'incorrect' => 0, 'skipped' => 0];
        $buckets[$key]['total']++;
        $buckets[$key][$status]++;
    }

    private function ensureNode(array &$children, string $key, $id, string $name): void
    {
        $children[$key] ??= [
            'id' => is_numeric($id) ? (int) $id : null,
            'name' => $name,
            'total' => 0,
            'correct' => 0,
            'incorrect' => 0,
            'skipped' => 0,
            'children' => [],
        ];
    }

    private function normaliseTreeNodes(array $nodes): array
    {
        $result = [];
        foreach ($nodes as $node) {
            $node['children'] = $this->normaliseTreeNodes($node['children'] ?? []);
            $answered = (int) ($node['correct'] ?? 0) + (int) ($node['incorrect'] ?? 0);
            $total = (int) ($node['total'] ?? 0);
            // Readiness uses all questions assigned to this area, so skipped
            // questions reduce the demonstrated score. The evidence threshold
            // still requires at least three answered questions.
            $accuracy = $total > 0
                ? round(((int) ($node['correct'] ?? 0) / $total) * 100, 1)
                : null;
            $answeredAccuracy = $answered > 0
                ? round(((int) ($node['correct'] ?? 0) / $answered) * 100, 1)
                : null;

            if (($node['name'] ?? null) === 'Unclassified') {
                $status = 'insufficient_data';
                $label = 'Curriculum not classified';
                $message = 'The questions in this group are not linked to a verified course or curriculum area, so readiness cannot be assigned.';
            } elseif ($answered < 3) {
                $status = 'insufficient_data';
                $label = 'Not enough evidence';
                $message = 'At least 3 answered questions in this area are needed for a meaningful readiness estimate.';
            } elseif ($accuracy >= 80) {
                $status = 'strong';
                $label = 'Strong in this exam';
                $message = 'You answered '.$node['correct'].' of '.$total.' questions correctly in this area in this exam.';
            } elseif ($accuracy >= 60) {
                $status = 'developing';
                $label = 'Developing';
                $message = 'You answered '.$node['correct'].' of '.$total.' questions correctly. Review the missed questions to improve.';
            } else {
                $status = 'needs_focus';
                $label = 'Needs attention';
                $message = 'You answered '.$node['correct'].' of '.$total.' questions correctly. Prioritise reviewing this area.';
            }

            $node['readiness'] = [
                'status' => $status,
                'label' => $label,
                'accuracy' => $accuracy,
                'answered_accuracy' => $answeredAccuracy,
                'answered' => $answered,
                'total' => $total,
                'skipped' => (int) ($node['skipped'] ?? 0),
                'message' => $message,
                'scope' => 'This exam only; based on questions mapped to this curriculum area.',
            ];
            $result[] = $node;
        }

        return $result;
    }

    private function incrementNode(array &$node, string $status): void
    {
        $node['total']++;
        $node[$status]++;
    }

    private function formatBuckets(array $buckets): array
    {
        $result = [];
        foreach ($buckets as $name => $values) {
            $result[] = ['name' => $name] + $values + [
                'answered' => $values['correct'] + $values['incorrect'],
                'missed' => $values['incorrect'] + $values['skipped'],
                'percent' => $values['total'] > 0 ? round(($values['correct'] / $values['total']) * 100, 2) : 0,
            ];
        }
        return $result;
    }
}
