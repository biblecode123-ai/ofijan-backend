<?php

namespace App\Services\Performance;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\ExamAttempt;
use App\Models\StudyMaterial;
use App\Models\SubTopic;
use App\Models\Topic;
use Illuminate\Support\Facades\DB;

class AttemptPerformanceAnalyticsService
{
    public function getAttemptDetail(int $studentId, int $attemptId): ?array
    {
        $attempt = ExamAttempt::query()
            ->with(['exam:id,exam_title,passing_percentage', 'examMode:id,name'])
            ->where('id', $attemptId)
            ->where('user_id', $studentId)
            ->first();

        if (! $attempt) {
            return null;
        }

        $snapshots = DB::table('exam_attempt_question_snapshots')
            ->where('attempt_id', $attempt->id)
            ->orderBy('question_order')
            ->orderBy('question_id')
            ->get();

        // Legacy attempts without snapshots must not be silently reclassified
        // using today's edited question metadata.
        $historicalMetadataAvailable = $snapshots->isNotEmpty();
        if (! $historicalMetadataAvailable) {
            $questionIds = is_array($attempt->access_question_ids) && count($attempt->access_question_ids)
                ? array_map('intval', $attempt->access_question_ids)
                : DB::table('exam_questions')->where('exam_id', $attempt->exam_id)->pluck('question_id')->map(fn ($id) => (int) $id)->all();
            $snapshots = collect($questionIds)->unique()->values()->map(fn ($id, $index) => (object) [
                'question_id' => $id,
                'question_order' => $index + 1,
                'points' => 1,
                'course_id' => null,
                'chapter_id' => null,
                'topic_id' => null,
                'sub_topic_id' => null,
                'bloom_level' => null,
                'difficulty' => null,
                'snapshot_source' => 'legacy_metadata_unavailable',
            ]);
        }

        $answers = DB::table('student_answers')
            ->where('attempt_id', $attempt->id)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get(['id', 'question_id', 'selected_option_id', 'selected_option', 'answer_text', 'is_correct']);

        $latestAnswers = [];
        foreach ($answers as $answer) {
            $latestAnswers[(int) $answer->question_id] = $answer;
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
            $isAnswered = $answer && (
                ! empty($answer->selected_option_id)
                || trim((string) ($answer->selected_option ?? '')) !== ''
                || $this->hasAnswerText($answer->answer_text ?? null)
            );
            $status = ! $isAnswered ? 'skipped' : ((bool) $answer->is_correct ? 'correct' : 'incorrect');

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

        $answered = $correct + $incorrect;
        $percent = $total > 0 ? round(($correct / $total) * 100, 2) : 0.0;
        $missed = $incorrect + $skipped;

        $chapterIds = collect($missedSubtopics)->pluck('chapter_id')->filter()->unique()->values();
        $shortNotes = $chapterIds->isEmpty() ? collect() : StudyMaterial::query()
            ->where('type', 'short_note')
            ->where('status', 'published')
            ->where('is_active', true)
            ->whereIn('chapter_id', $chapterIds)
            ->get(['id', 'title', 'chapter_id', 'level', 'audience'])
            ->groupBy('chapter_id');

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
                'id' => (int) $note->id,
                'title' => $note->title,
            ])->values();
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

        return [
            'attempt' => [
                'id' => (int) $attempt->id,
                'exam_id' => (int) $attempt->exam_id,
                'exam_title' => $attempt->exam?->exam_title,
                'type' => $attempt->examMode?->name ?: $attempt->mode,
                'status' => $attempt->status,
                'completed_at' => $attempt->completed_at ?: $attempt->end_time,
                'original_exam_question_count' => (int) DB::table('exam_questions')->where('exam_id', $attempt->exam_id)->count(),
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
            'curriculum_tree' => array_values($tree),
            'most_missed_subtopics' => $missedSubtopics,
            'chapter_short_notes' => $chapterRecommendations,
            'historical_metadata_available' => $historicalMetadataAvailable,
            'metadata_notice' => $historicalMetadataAvailable ? null : 'This older attempt has no saved question metadata snapshot. Curriculum and classification history cannot be verified.',
        ];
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
