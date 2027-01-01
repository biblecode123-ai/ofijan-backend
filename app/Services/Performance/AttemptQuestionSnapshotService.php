<?php

namespace App\Services\Performance;

use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionRevision;
use App\Services\Question\QuestionRevisionService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AttemptQuestionSnapshotService
{
    /**
     * Freeze the full accessible question set and its taxonomy at attempt start.
     * Existing snapshots are never overwritten.
     */
    public function captureForAttempt(ExamAttempt $attempt): int
    {
        $allowedIds = $attempt->access_question_ids;
        $query = DB::table('exam_questions')
            ->where('exam_id', $attempt->exam_id)
            ->orderBy('order_number')
            ->orderBy('question_id');

        if (is_array($allowedIds) && count($allowedIds) > 0) {
            $query->whereIn('question_id', array_map('intval', $allowedIds));
        }

        $pivotRows = $query->get(['question_id', 'order_number', 'points']);
        if ($pivotRows->isEmpty()) {
            return 0;
        }

        $questionIds = $pivotRows->pluck('question_id')->map(fn ($id) => (int) $id)->all();
        $hasQuestionStats = Schema::hasTable('question_stats');
        $questionQuery = Question::query()->whereIn('id', $questionIds);
        if ($hasQuestionStats) {
            $questionQuery->with('questionStats');
        }
        $questions = $questionQuery->get()->keyBy('id');

        // A diagnostic question may be linked to the blueprint course by
        // an approved secondary curriculum mapping while questions.course_id
        // still points elsewhere (or is null). Freeze the exact course that
        // this student's diagnostic measured.
        $diagnosticPlaces = [];
        if ($attempt->source === 'diagnostic') {
            $coverage = $attempt->diagnostic_course_coverage;
            foreach (($coverage['courses'] ?? []) as $courseCoverage) {
                $questionId = (int) ($courseCoverage['question_id'] ?? 0);
                if ($questionId > 0 && ($courseCoverage['status'] ?? null) === 'tested') {
                    $diagnosticPlaces[$questionId] = [
                        'course_id' => (int) ($courseCoverage['course_id'] ?? 0) ?: null,
                        'chapter_id' => isset($courseCoverage['chapter_id']) ? (int) $courseCoverage['chapter_id'] : null,
                        'topic_id' => isset($courseCoverage['topic_id']) ? (int) $courseCoverage['topic_id'] : null,
                        'sub_topic_id' => isset($courseCoverage['sub_topic_id']) ? (int) $courseCoverage['sub_topic_id'] : null,
                    ];
                }
            }
        }

        $revisionIds = $questions->pluck('current_revision_id')->filter()->unique()->values();
        $revisions = $revisionIds->isEmpty()
            ? collect()
            : QuestionRevision::query()->whereIn('id', $revisionIds)->get()->keyBy('id');

        $hasRevisionColumn = Schema::hasColumn('questions', 'current_revision_id');
        $rows = [];
        $revisionService = app(QuestionRevisionService::class);
        foreach ($pivotRows as $pivot) {
            $questionId = (int) $pivot->question_id;
            $question = $questions->get($questionId);
            if (! $question) {
                continue;
            }

            $revisionId = $hasRevisionColumn && $question->current_revision_id
                ? (int) $question->current_revision_id
                : null;
            $revision = $revisionId ? $revisions->get($revisionId) : null;
            $revisionSnapshot = $revision?->snapshot ?? [];
            $curriculum = is_array($revisionSnapshot['curriculum'] ?? null)
                ? $revisionSnapshot['curriculum']
                : [];
            $contentSnapshot = $revisionSnapshot ?: $revisionService->snapshot($question);

            $diagnosticPlace = $diagnosticPlaces[$questionId] ?? [];

            $rows[] = [
                'attempt_id' => (int) $attempt->id,
                'question_id' => $questionId,
                'question_revision_id' => $revisionId,
                'question_order' => $pivot->order_number !== null ? (int) $pivot->order_number : null,
                'points' => max(1, (int) ($pivot->points ?? $question->points ?? 1)),
                'course_id' => $diagnosticPlace['course_id'] ?? ($curriculum['course_id'] ?? $question->course_id),
                'chapter_id' => $diagnosticPlace['chapter_id'] ?? ($curriculum['chapter_id'] ?? $question->chapter_id),
                'topic_id' => $diagnosticPlace['topic_id'] ?? ($curriculum['topic_id'] ?? $question->topic_id),
                'sub_topic_id' => $diagnosticPlace['sub_topic_id'] ?? ($curriculum['sub_topic_id'] ?? $question->sub_topic_id),
                'bloom_level' => $revisionSnapshot['bloom_level'] ?? $question->bloom_level,
                'difficulty' => $this->difficultyAtAttempt($revisionSnapshot, $question, $hasQuestionStats),
                'snapshot_source' => $revision ? 'question_revision' : 'at_attempt_start',
                'content_snapshot' => Crypt::encryptString(json_encode($contentSnapshot, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)),
                'time_spent_seconds' => 0,
                'time_tracking_updated_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('exam_attempt_question_snapshots')->insertOrIgnore($chunk);
        }

        return count($rows);
    }
    private function difficultyAtAttempt(array $revisionSnapshot, Question $question, bool $hasQuestionStats): ?string
    {
        $value = $revisionSnapshot['difficulty'] ?? $question->difficulty;
        $value = is_string($value) ? trim($value) : null;

        if ($value === null || $value === '' || strtolower($value) === 'unknown') {
            $value = $hasQuestionStats ? $question->difficulty_level : null;
        }

        $value = is_string($value) ? trim($value) : null;

        return $value !== null && $value !== '' && strtolower($value) !== 'unknown'
            ? $value
            : null;
    }

}
