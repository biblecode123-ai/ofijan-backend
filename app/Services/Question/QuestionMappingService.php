<?php

namespace App\Services\Question;

use App\Models\Chapter;
use App\Models\Question;
use App\Models\QuestionCurriculumMapping as Mapping;
use App\Models\SubTopic;
use App\Models\Topic;
use App\Support\CurriculumHierarchy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

/**
 * Several curriculum places per question.
 *
 * The question's own course_id, chapter_id, topic_id and sub_topic_id columns
 * stay the "primary" place, so every existing page keeps working. This
 * service keeps an approved primary row in question_curriculum_mappings that
 * matches those columns, and adds secondary places beside it.
 *
 * Code that needs every place a question belongs to should call locations(),
 * which also falls back to the columns when a question has no rows yet.
 */
class QuestionMappingService
{
    private static ?bool $available = null;

    public function available(): bool
    {
        if (self::$available === null) {
            self::$available = Schema::hasTable('question_curriculum_mappings');
        }

        return self::$available;
    }

    public static function resetAvailability(): void
    {
        self::$available = null;
    }

    /**
     * Make sure each question's primary row matches its columns. A primary
     * place that changed is kept as a removed row, so the move stays visible.
     *
     * @param  iterable<int>  $questionIds
     */
    public function syncPrimaryFromQuestions(iterable $questionIds, string $source = 'legacy', ?int $userId = null, ?int $batchId = null): int
    {
        if (! $this->available()) {
            return 0;
        }

        $ids = collect($questionIds)->map(fn ($id) => (int) $id)->filter()->unique()->values();
        $synced = 0;

        foreach ($ids->chunk(200) as $chunk) {
            try {
                DB::transaction(function () use ($chunk, $source, $userId, $batchId, &$synced) {
                    $questions = DB::table('questions')->whereIn('id', $chunk->all())
                        ->get(['id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id']);
                    $now = now();

                    foreach ($questions as $q) {
                        $hasPlace = $q->course_id || $q->chapter_id || $q->topic_id || $q->sub_topic_id;
                        $key = Mapping::locationKey($q->course_id, $q->chapter_id, $q->topic_id, $q->sub_topic_id);

                        // Retire any other primary row for this question.
                        Mapping::where('question_id', $q->id)
                            ->where('role', Mapping::ROLE_PRIMARY)
                            ->where('location_key', '!=', $hasPlace ? $key : '')
                            ->where('status', Mapping::STATUS_APPROVED)
                            ->update([
                                'role' => Mapping::ROLE_SECONDARY,
                                'status' => Mapping::STATUS_REMOVED,
                                'note' => 'No longer the primary place',
                                'reviewed_by' => $userId,
                                'reviewed_at' => $now,
                                'updated_at' => $now,
                            ]);

                        if (! $hasPlace) {
                            continue;
                        }

                        $row = Mapping::firstOrNew(['question_id' => $q->id, 'location_key' => $key]);
                        $isNew = ! $row->exists;
                        $row->fill([
                            'course_id' => $q->course_id,
                            'chapter_id' => $q->chapter_id,
                            'topic_id' => $q->topic_id,
                            'sub_topic_id' => $q->sub_topic_id,
                            'role' => Mapping::ROLE_PRIMARY,
                            'status' => Mapping::STATUS_APPROVED,
                        ]);
                        if ($isNew) {
                            $row->source = mb_substr($source, 0, 12);
                            $row->batch_id = $batchId;
                            $row->created_by = $userId;
                            $row->department_id = $this->departmentFor((int) $q->id, $q->course_id ? (int) $q->course_id : null);
                        }
                        if ($row->isDirty()) {
                            $row->save();
                            $synced++;
                        }
                    }
                });
            } catch (\Throwable $e) {
                Log::warning('Could not sync primary curriculum mappings', ['error' => $e->getMessage(), 'ids' => $chunk->take(5)->all()]);
            }
        }

        return $synced;
    }

    /**
     * Every curriculum place a question belongs to: approved rows, primary
     * first. Falls back to the question's columns when there are no rows.
     *
     * @return array<int, array{course_id: ?int, chapter_id: ?int, topic_id: ?int, sub_topic_id: ?int, role: string}>
     */
    public function locations(int $questionId): array
    {
        return $this->locationsForQuestions([$questionId])[$questionId] ?? [];
    }

    /**
     * Same as locations() for many questions in two queries.
     *
     * @param  array<int>  $questionIds
     * @return array<int, array<int, array>>
     */
    public function locationsForQuestions(array $questionIds): array
    {
        $ids = array_values(array_unique(array_map('intval', $questionIds)));
        $out = [];
        if (! $ids) {
            return $out;
        }

        if ($this->available()) {
            $rows = DB::table('question_curriculum_mappings')
                ->whereIn('question_id', $ids)
                ->where('status', Mapping::STATUS_APPROVED)
                ->orderByRaw("CASE WHEN role = 'primary' THEN 0 ELSE 1 END")
                ->orderBy('id')
                ->get(['question_id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id', 'role']);
            foreach ($rows as $r) {
                $out[(int) $r->question_id][] = self::place($r, $r->role);
            }
        }

        $missing = array_values(array_filter($ids, fn ($id) => empty($out[$id])));
        if ($missing) {
            $cols = DB::table('questions')->whereIn('id', $missing)
                ->get(['id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id']);
            foreach ($cols as $q) {
                if ($q->course_id || $q->chapter_id || $q->topic_id || $q->sub_topic_id) {
                    $out[(int) $q->id][] = self::place($q, Mapping::ROLE_PRIMARY);
                }
            }
        }

        return $out;
    }

    private static function place(object $r, string $role): array
    {
        $n = fn ($v) => $v !== null ? (int) $v : null;

        return [
            'course_id' => $n($r->course_id),
            'chapter_id' => $n($r->chapter_id),
            'topic_id' => $n($r->topic_id),
            'sub_topic_id' => $n($r->sub_topic_id),
            'role' => $role,
        ];
    }

    /**
     * Add a place for a question. The chain is worked out from the deepest id
     * given and must belong to one of the question's departments.
     */
    public function add(Question $question, array $input, ?int $userId, string $source = 'manual', string $status = Mapping::STATUS_APPROVED, ?float $confidence = null, ?int $batchId = null, ?string $note = null): Mapping
    {
        $this->requireAvailable();
        $chain = $this->resolveChain($input);
        $this->assertInQuestionDepartments($question, $chain['course_id'], isset($input['department_id']) ? (int) $input['department_id'] : null);

        // Make sure the current primary is recorded before adding beside it.
        $this->syncPrimaryFromQuestions([$question->id], 'legacy', $userId);

        $key = Mapping::locationKey($chain['course_id'], $chain['chapter_id'], $chain['topic_id'], $chain['sub_topic_id']);

        return DB::transaction(function () use ($question, $chain, $key, $userId, $source, $status, $confidence, $batchId, $note, $input) {
            $row = Mapping::where('question_id', $question->id)->where('location_key', $key)->lockForUpdate()->first();
            if ($row && in_array($row->status, [Mapping::STATUS_APPROVED, Mapping::STATUS_SUGGESTED], true)) {
                throw ValidationException::withMessages(['topic_id' => ['This question is already linked to that place.']]);
            }

            $row ??= new Mapping(['question_id' => $question->id, 'location_key' => $key, 'created_by' => $userId]);
            $row->fill($chain + [
                'department_id' => isset($input['department_id']) ? (int) $input['department_id'] : $this->departmentFor((int) $question->id, $chain['course_id']),
                'role' => Mapping::ROLE_SECONDARY,
                'status' => $status,
                'source' => mb_substr($source, 0, 12),
                'confidence' => $confidence,
                'batch_id' => $batchId,
                'note' => $note !== null ? mb_substr($note, 0, 500) : null,
                'reviewed_by' => $status === Mapping::STATUS_APPROVED ? $userId : null,
                'reviewed_at' => $status === Mapping::STATUS_APPROVED ? now() : null,
            ]);
            $row->save();

            return $row;
        });
    }

    /**
     * Change a place's status or make it the primary. Making a place primary
     * also moves the question's own curriculum columns to it.
     */
    public function update(Mapping $mapping, array $changes, ?int $userId): Mapping
    {
        $this->requireAvailable();

        return DB::transaction(function () use ($mapping, $changes, $userId) {
            $mapping = Mapping::whereKey($mapping->id)->lockForUpdate()->firstOrFail();
            $status = $changes['status'] ?? $mapping->status;
            $makePrimary = ($changes['role'] ?? null) === Mapping::ROLE_PRIMARY;

            if ($mapping->role === Mapping::ROLE_PRIMARY && $status !== Mapping::STATUS_APPROVED) {
                throw ValidationException::withMessages(['status' => ['Make another place primary before removing the primary place.']]);
            }
            if ($makePrimary && $status !== Mapping::STATUS_APPROVED) {
                throw ValidationException::withMessages(['role' => ['Only an approved place can be primary.']]);
            }

            if (array_key_exists('note', $changes)) {
                $mapping->note = $changes['note'] !== null ? mb_substr((string) $changes['note'], 0, 500) : null;
            }
            if ($status !== $mapping->status) {
                $mapping->status = $status;
                $mapping->reviewed_by = $userId;
                $mapping->reviewed_at = now();
            }

            if ($makePrimary && $mapping->role !== Mapping::ROLE_PRIMARY) {
                Mapping::where('question_id', $mapping->question_id)
                    ->where('role', Mapping::ROLE_PRIMARY)
                    ->where('id', '!=', $mapping->id)
                    ->update(['role' => Mapping::ROLE_SECONDARY, 'updated_at' => now()]);
                $mapping->role = Mapping::ROLE_PRIMARY;
                DB::table('questions')->where('id', $mapping->question_id)->update([
                    'course_id' => $mapping->course_id,
                    'chapter_id' => $mapping->chapter_id,
                    'topic_id' => $mapping->topic_id,
                    'sub_topic_id' => $mapping->sub_topic_id,
                    'updated_at' => now(),
                ]);
            }

            $mapping->save();

            return $mapping;
        });
    }

    /**
     * Work out course, chapter, topic and optional subtopic from the deepest
     * id given, and check any other ids given against it.
     *
     * @return array{course_id: int, chapter_id: int, topic_id: int, sub_topic_id: ?int}
     */
    public function resolveChain(array $input): array
    {
        $given = fn ($k) => isset($input[$k]) && $input[$k] !== '' && $input[$k] !== null ? (int) $input[$k] : null;
        $subTopicId = $given('sub_topic_id');
        $topicId = $given('topic_id');

        if ($subTopicId) {
            $sub = SubTopic::find($subTopicId);
            if (! $sub) {
                throw ValidationException::withMessages(['sub_topic_id' => ['That subtopic does not exist.']]);
            }
            if ($topicId && $topicId !== (int) $sub->topic_id) {
                throw ValidationException::withMessages(['sub_topic_id' => ['The subtopic does not belong to the selected topic.']]);
            }
            $topicId = (int) $sub->topic_id;
        }
        if (! $topicId) {
            throw ValidationException::withMessages(['topic_id' => ['Choose a topic (and optionally a subtopic).']]);
        }

        $topic = Topic::find($topicId);
        $chapter = $topic ? Chapter::find($topic->chapter_id) : null;
        if (! $topic || ! $chapter || ! $chapter->course_id) {
            throw ValidationException::withMessages(['topic_id' => ['That topic is not part of a complete course and chapter.']]);
        }

        $chain = [
            'course_id' => (int) $chapter->course_id,
            'chapter_id' => (int) $chapter->id,
            'topic_id' => (int) $topic->id,
            'sub_topic_id' => $subTopicId,
        ];

        foreach (['chapter_id', 'course_id'] as $field) {
            if ($given($field) && $given($field) !== $chain[$field]) {
                throw ValidationException::withMessages([$field => ['This does not match the selected topic.']]);
            }
        }

        $check = CurriculumHierarchy::validate($chain['chapter_id'], $chain['topic_id'], $chain['sub_topic_id'], $chain['course_id'], $given('department_id'));
        if (! $check['ok']) {
            throw ValidationException::withMessages([$check['field'] => [$check['message']]]);
        }

        return $chain;
    }

    /**
     * Department ids a question belongs to: the departments of its exams and
     * of its primary course.
     *
     * @return array<int>
     */
    public function questionDepartmentIds(int $questionId): array
    {
        $fromExams = DB::table('exam_questions')
            ->join('exams', 'exams.id', '=', 'exam_questions.exam_id')
            ->where('exam_questions.question_id', $questionId)
            ->whereNotNull('exams.department_id')
            ->pluck('exams.department_id');

        $courseId = DB::table('questions')->where('id', $questionId)->value('course_id');
        $fromCourse = $courseId && Schema::hasTable('course_department')
            ? DB::table('course_department')->where('course_id', $courseId)->pluck('department_id')
            : collect();

        return $fromExams->merge($fromCourse)->map(fn ($id) => (int) $id)->unique()->values()->all();
    }

    private function assertInQuestionDepartments(Question $question, int $courseId, ?int $departmentId): void
    {
        $questionDepartments = $this->questionDepartmentIds((int) $question->id);
        $courseDepartments = Schema::hasTable('course_department')
            ? DB::table('course_department')->where('course_id', $courseId)->pluck('department_id')->map(fn ($id) => (int) $id)->all()
            : [];

        if ($departmentId !== null && ! in_array($departmentId, $courseDepartments, true)) {
            throw ValidationException::withMessages(['department_id' => ['That course is not part of the selected department.']]);
        }
        if ($questionDepartments && $courseDepartments && ! array_intersect($questionDepartments, $courseDepartments)) {
            throw ValidationException::withMessages(['course_id' => ['That course is not in any department this question belongs to.']]);
        }
    }

    /** The one department that fits a question and course, or null when unclear. */
    public function departmentFor(int $questionId, ?int $courseId): ?int
    {
        if (! $courseId || ! Schema::hasTable('course_department')) {
            return null;
        }
        $courseDepartments = DB::table('course_department')->where('course_id', $courseId)->pluck('department_id')->map(fn ($id) => (int) $id)->unique()->values()->all();
        if (count($courseDepartments) === 1) {
            return $courseDepartments[0];
        }
        $fromExams = DB::table('exam_questions')
            ->join('exams', 'exams.id', '=', 'exam_questions.exam_id')
            ->where('exam_questions.question_id', $questionId)
            ->pluck('exams.department_id')->map(fn ($id) => (int) $id)->all();
        $both = array_values(array_unique(array_intersect($courseDepartments, $fromExams)));

        return count($both) === 1 ? $both[0] : null;
    }

    private function requireAvailable(): void
    {
        if (! $this->available()) {
            throw new \RuntimeException('Curriculum mappings are not set up on this server yet (the question_curriculum_mappings table is missing).');
        }
    }
}
