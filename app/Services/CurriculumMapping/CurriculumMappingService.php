<?php

namespace App\Services\CurriculumMapping;

use App\Models\Department;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Question → curriculum mapping, per department.
 *
 *  1. export()   one JSON file: the department's real curriculum (with IDs)
 *                and every question in the department, each with an empty
 *                "mapping" block to fill in.
 *  2. validate() checks a filled-in file (dry run, changes nothing).
 *  3. apply()    updates ONLY questions.course_id / chapter_id / topic_id /
 *                sub_topic_id for valid rows, and records old + new values.
 *                Question text, options, answers and explanations are never touched.
 *  4. revert()   restores the old values of an applied batch.
 */
class CurriculumMappingService
{
    public const FILE_TYPE = 'ofijan_question_curriculum_mapping';
    public const SCHEMA_VERSION = '1.0';

    /** Cached per request: which optional columns exist. */
    protected array $columnCache = [];

    // ─── Export ─────────────────────────────────────────────────────────────

    public function export(Department $department): array
    {
        $index = $this->curriculumIndex($department->id);
        $questionIds = $this->departmentQuestionIds($department->id);
        $examTitles = $this->examTitlesByQuestion($department->id);

        $questions = [];
        foreach (array_chunk($questionIds, 500) as $chunk) {
            $rows = Question::query()
                ->whereIn('id', $chunk)
                ->with(['options:id,question_id,option_text,is_correct'])
                ->get(['id', 'question_text', 'explanation', 'question_type', 'difficulty', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id']);

            foreach ($rows as $q) {
                $options = $q->options->sortBy('id')->values();
                $questions[] = [
                    'question_id' => $q->id,
                    'exams' => $examTitles[$q->id] ?? [],
                    'question_text' => $this->plain((string) $q->question_text),
                    'options' => $options->map(fn ($o) => $this->plain((string) $o->option_text))->all(),
                    'correct_answer' => optional($options->firstWhere('is_correct', true), fn ($o) => $this->plain((string) $o->option_text)),
                    'explanation' => $q->explanation ? mb_substr($this->plain((string) $q->explanation), 0, 600) : null,
                    'current' => [
                        'course_id' => $q->course_id,
                        'chapter_id' => $q->chapter_id,
                        'topic_id' => $q->topic_id,
                        'sub_topic_id' => $q->sub_topic_id,
                    ],
                    'mapping' => [
                        'course_id' => null,
                        'chapter_id' => null,
                        'topic_id' => null,
                        'sub_topic_id' => null,
                        'confidence' => null,
                        'note' => null,
                    ],
                ];
            }
        }

        usort($questions, fn ($a, $b) => $a['question_id'] <=> $b['question_id']);

        $mapped = count(array_filter($questions, fn ($q) => $q['current']['topic_id'] !== null));

        return [
            'type' => self::FILE_TYPE,
            'schema_version' => self::SCHEMA_VERSION,
            'exported_at' => now()->toIso8601String(),
            'department' => ['id' => $department->id, 'name' => $department->name],
            'instructions' => 'For each question, fill "mapping" with IDs from "curriculum" of THIS department only. '
                .'The lowest level is enough (a sub_topic_id or topic_id fills in its parents). '
                .'Optional: "confidence" (high/medium/low) and "note". Leave all IDs null to skip a question. '
                .'Only course_id, chapter_id, topic_id and sub_topic_id are imported; nothing else in the file changes the question.',
            'totals' => [
                'courses' => count($index['tree']),
                'chapters' => count($index['chapters']),
                'topics' => count($index['topics']),
                'sub_topics' => count($index['sub_topics']),
                'questions' => count($questions),
                'questions_with_topic' => $mapped,
                'questions_without_topic' => count($questions) - $mapped,
            ],
            'curriculum' => $index['tree'],
            'questions' => $questions,
        ];
    }

    // ─── Validate (dry run) ─────────────────────────────────────────────────

    /**
     * @return array{ok: bool, file_errors: array, summary: array, rows: array}
     */
    public function validate(Department $department, $payload): array
    {
        $fileErrors = $this->checkFile($department, $payload);
        if ($fileErrors) {
            return ['ok' => false, 'file_errors' => $fileErrors, 'summary' => null, 'rows' => []];
        }

        $validator = $this->makeValidator($department->id);
        $report = $validator->validate($payload['questions']);

        return ['ok' => true, 'file_errors' => [], 'summary' => $report['summary'], 'rows' => $report['rows']];
    }

    // ─── Apply ──────────────────────────────────────────────────────────────

    /**
     * Apply valid rows. Rows with errors are reported, never applied.
     *
     * @return array{ok: bool, file_errors: array, batch_id: ?int, summary: ?array, rows: array}
     */
    public function apply(Department $department, $payload, ?int $userId = null, string $source = 'api', ?string $fileName = null): array
    {
        $check = $this->validate($department, $payload);
        if (! $check['ok']) {
            return $check + ['batch_id' => null];
        }

        $toUpdate = array_values(array_filter($check['rows'], fn ($r) => $r['status'] === 'will_update'));
        $summary = $check['summary'];

        if (count($toUpdate) === 0) {
            return $check + ['batch_id' => null];
        }

        $batchId = DB::table('question_curriculum_mapping_batches')->insertGetId([
            'department_id' => $department->id,
            'source' => $source,
            'file_name' => $fileName ? mb_substr($fileName, 0, 255) : null,
            'status' => 'applied',
            'total_rows' => $summary['total'],
            'updated_count' => 0,
            'unchanged_count' => $summary['unchanged'],
            'skipped_count' => $summary['skipped'],
            'error_count' => $summary['errors'],
            'applied_by' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $updated = 0;
        foreach (array_chunk($toUpdate, 200) as $chunk) {
            DB::transaction(function () use ($chunk, $batchId, &$updated) {
                $ids = array_column($chunk, 'question_id');
                // Re-read inside the transaction so the audit log holds the true old values.
                $currentRows = DB::table('questions')->whereIn('id', $ids)->lockForUpdate()
                    ->get(['id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id'])->keyBy('id');

                $now = now();
                $logs = [];
                foreach ($chunk as $row) {
                    $cur = $currentRows[$row['question_id']] ?? null;
                    if (! $cur) {
                        continue;
                    }
                    $new = $row['new'];
                    DB::table('questions')->where('id', $row['question_id'])->update([
                        'course_id' => $new['course_id'],
                        'chapter_id' => $new['chapter_id'],
                        'topic_id' => $new['topic_id'],
                        'sub_topic_id' => $new['sub_topic_id'],
                        'updated_at' => $now,
                    ]);
                    $logs[] = [
                        'batch_id' => $batchId,
                        'question_id' => $row['question_id'],
                        'old_course_id' => $cur->course_id,
                        'old_chapter_id' => $cur->chapter_id,
                        'old_topic_id' => $cur->topic_id,
                        'old_sub_topic_id' => $cur->sub_topic_id,
                        'new_course_id' => $new['course_id'],
                        'new_chapter_id' => $new['chapter_id'],
                        'new_topic_id' => $new['topic_id'],
                        'new_sub_topic_id' => $new['sub_topic_id'],
                        'confidence' => $row['confidence'] ?? null,
                        'note' => $row['note'] ?? null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $updated++;
                }
                if ($logs) {
                    DB::table('question_curriculum_mapping_changes')->insert($logs);
                }
            });
        }

        DB::table('question_curriculum_mapping_batches')->where('id', $batchId)
            ->update(['updated_count' => $updated, 'updated_at' => now()]);

        // These updates bypass the Question model, so keep the primary rows in
        // question_curriculum_mappings in step here.
        app(\App\Services\Question\QuestionMappingService::class)
            ->syncPrimaryFromQuestions(array_column($toUpdate, 'question_id'), 'import', $userId, $batchId);

        $summary['updated'] = $updated;

        return ['ok' => true, 'file_errors' => [], 'batch_id' => $batchId, 'summary' => $summary, 'rows' => $check['rows']];
    }

    // ─── Revert ─────────────────────────────────────────────────────────────

    /**
     * Restore the old values of a batch. A question that was changed again
     * after this batch is left alone and reported as a conflict.
     *
     * @return array{reverted: int, conflicts: array<int>, already: int}
     */
    public function revert(int $batchId, ?int $userId = null): array
    {
        $batch = DB::table('question_curriculum_mapping_batches')->find($batchId);
        if (! $batch) {
            throw new \InvalidArgumentException("Mapping batch {$batchId} not found.");
        }

        $reverted = 0;
        $already = 0;
        $conflicts = [];
        $revertedIds = [];

        DB::table('question_curriculum_mapping_changes')->where('batch_id', $batchId)
            ->chunkById(200, function ($changes) use (&$reverted, &$already, &$conflicts, &$revertedIds) {
                DB::transaction(function () use ($changes, &$reverted, &$already, &$conflicts, &$revertedIds) {
                    $current = DB::table('questions')->whereIn('id', $changes->pluck('question_id'))->lockForUpdate()
                        ->get(['id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id'])->keyBy('id');
                    foreach ($changes as $c) {
                        if ($c->reverted_at) {
                            $already++;
                            continue;
                        }
                        $q = $current[$c->question_id] ?? null;
                        $stillOurs = $q
                            && (int) $q->course_id === (int) $c->new_course_id
                            && (int) $q->chapter_id === (int) $c->new_chapter_id
                            && (int) $q->topic_id === (int) $c->new_topic_id
                            && (int) $q->sub_topic_id === (int) $c->new_sub_topic_id;
                        if (! $stillOurs) {
                            $conflicts[] = (int) $c->question_id;
                            continue;
                        }
                        DB::table('questions')->where('id', $c->question_id)->update([
                            'course_id' => $c->old_course_id,
                            'chapter_id' => $c->old_chapter_id,
                            'topic_id' => $c->old_topic_id,
                            'sub_topic_id' => $c->old_sub_topic_id,
                            'updated_at' => now(),
                        ]);
                        DB::table('question_curriculum_mapping_changes')->where('id', $c->id)->update(['reverted_at' => now()]);
                        $revertedIds[] = (int) $c->question_id;
                        $reverted++;
                    }
                });
            });

        app(\App\Services\Question\QuestionMappingService::class)
            ->syncPrimaryFromQuestions($revertedIds, 'import', $userId, $batchId);

        DB::table('question_curriculum_mapping_batches')->where('id', $batchId)->update([
            'status' => count($conflicts) > 0 ? 'partially_reverted' : 'reverted',
            'reverted_at' => now(),
            'reverted_by' => $userId,
            'updated_at' => now(),
        ]);

        return ['reverted' => $reverted, 'conflicts' => $conflicts, 'already' => $already];
    }

    public function batches(?int $departmentId = null, int $limit = 50): array
    {
        return DB::table('question_curriculum_mapping_batches')
            ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
            ->orderByDesc('id')->limit($limit)->get()->map(fn ($b) => (array) $b)->all();
    }

    // ─── Internals ─────────────────────────────────────────────────────────

    protected function checkFile(Department $department, $payload): array
    {
        if (! is_array($payload)) {
            return ['The file is not valid JSON.'];
        }
        $errors = [];
        if (isset($payload['type']) && $payload['type'] !== self::FILE_TYPE) {
            $errors[] = 'This is not a question-curriculum mapping file (type is "'.$payload['type'].'").';
        }
        $fileDept = $payload['department']['id'] ?? null;
        if ($fileDept !== null && (int) $fileDept !== (int) $department->id) {
            $errors[] = "This file is for department {$fileDept}, not department {$department->id}.";
        }
        if (! isset($payload['questions']) || ! is_array($payload['questions'])) {
            $errors[] = 'The file has no "questions" list.';
        } elseif (count($payload['questions']) > 20000) {
            $errors[] = 'Too many questions in one file (max 20,000).';
        }

        return $errors;
    }

    protected function makeValidator(int $departmentId): CurriculumMappingValidator
    {
        $index = $this->curriculumIndex($departmentId);

        $current = [];
        foreach (array_chunk($this->departmentQuestionIds($departmentId), 1000) as $chunk) {
            foreach (DB::table('questions')->whereIn('id', $chunk)->get(['id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id']) as $q) {
                $current[(int) $q->id] = (array) $q;
            }
        }

        return new CurriculumMappingValidator(
            $index['courses'],
            $index['chapters'],
            $index['topics'],
            $index['sub_topics'],
            $current,
        );
    }

    /**
     * The department's real curriculum: course_department → chapters → topics → sub_topics.
     */
    public function curriculumIndex(int $departmentId): array
    {
        $courseRows = DB::table('courses')
            ->join('course_department', 'course_department.course_id', '=', 'courses.id')
            ->where('course_department.department_id', $departmentId)
            ->when($this->hasColumn('courses', 'deleted_at'), fn ($q) => $q->whereNull('courses.deleted_at'))
            ->orderBy('courses.name')
            ->get(['courses.id', 'courses.code', 'courses.name'])
            ->unique('id');

        $courseIds = $courseRows->pluck('id')->all();

        $chapterRows = DB::table('chapters')->whereIn('course_id', $courseIds ?: [0])
            ->when($this->hasColumn('chapters', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
            ->orderBy('course_id')->orderBy($this->hasColumn('chapters', 'order_index') ? 'order_index' : 'id')->orderBy('id')
            ->get(['id', 'course_id', 'name']);

        $topicNameCol = $this->hasColumn('topics', 'topic_name') ? 'topic_name' : 'name';
        $topicRows = DB::table('topics')->whereIn('chapter_id', $chapterRows->pluck('id')->all() ?: [0])
            ->when($this->hasColumn('topics', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
            ->orderBy('chapter_id')->orderBy($this->hasColumn('topics', 'order_index') ? 'order_index' : 'id')->orderBy('id')
            ->get(['id', 'chapter_id', $topicNameCol.' as name']);

        $subCols = ['id', 'topic_id'];
        if ($this->hasColumn('sub_topics', 'name')) {
            $subCols[] = 'name';
        }
        if ($this->hasColumn('sub_topics', 'title')) {
            $subCols[] = 'title';
        }
        $subRows = DB::table('sub_topics')->whereIn('topic_id', $topicRows->pluck('id')->all() ?: [0])
            ->when($this->hasColumn('sub_topics', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
            ->orderBy('topic_id')->orderBy('id')
            ->get($subCols);

        $courses = [];
        $chapters = [];
        $topics = [];
        $subTopics = [];
        foreach ($courseRows as $c) {
            $courses[(int) $c->id] = true;
        }
        foreach ($chapterRows as $ch) {
            $chapters[(int) $ch->id] = (int) $ch->course_id;
        }
        foreach ($topicRows as $t) {
            $topics[(int) $t->id] = (int) $t->chapter_id;
        }
        foreach ($subRows as $s) {
            $subTopics[(int) $s->id] = (int) $s->topic_id;
        }

        $subsByTopic = $subRows->groupBy('topic_id');
        $topicsByChapter = $topicRows->groupBy('chapter_id');
        $chaptersByCourse = $chapterRows->groupBy('course_id');

        $tree = $courseRows->map(fn ($c) => [
            'course_id' => (int) $c->id,
            'code' => $c->code,
            'name' => $c->name,
            'chapters' => ($chaptersByCourse[$c->id] ?? collect())->map(fn ($ch) => [
                'chapter_id' => (int) $ch->id,
                'name' => $ch->name,
                'topics' => ($topicsByChapter[$ch->id] ?? collect())->map(fn ($t) => [
                    'topic_id' => (int) $t->id,
                    'name' => $t->name,
                    'sub_topics' => ($subsByTopic[$t->id] ?? collect())->map(fn ($s) => [
                        'sub_topic_id' => (int) $s->id,
                        'name' => ($s->name ?? null) ?: ($s->title ?? null),
                    ])->values()->all(),
                ])->values()->all(),
            ])->values()->all(),
        ])->values()->all();

        return ['courses' => $courses, 'chapters' => $chapters, 'topics' => $topics, 'sub_topics' => $subTopics, 'tree' => $tree];
    }

    /**
     * Questions that belong to a department: those in the department's exams,
     * plus those already linked to one of the department's courses.
     *
     * @return array<int>
     */
    public function departmentQuestionIds(int $departmentId): array
    {
        $examIds = DB::table('exams')->where('department_id', $departmentId)
            ->when($this->hasColumn('exams', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
            ->pluck('id')->all();

        $fromExams = $examIds
            ? DB::table('exam_questions')->whereIn('exam_id', $examIds)->pluck('question_id')->all()
            : [];

        $courseIds = DB::table('course_department')->where('department_id', $departmentId)->pluck('course_id')->all();
        $fromCourses = $courseIds
            ? DB::table('questions')->whereIn('course_id', $courseIds)->pluck('id')->all()
            : [];

        $ids = array_values(array_unique(array_map('intval', array_merge($fromExams, $fromCourses))));
        sort($ids);

        // Drop links to questions that no longer exist (or are soft-deleted).
        $existing = [];
        foreach (array_chunk($ids, 1000) as $chunk) {
            $q = DB::table('questions')->whereIn('id', $chunk);
            if ($this->hasColumn('questions', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }
            $existing = array_merge($existing, $q->pluck('id')->map(fn ($v) => (int) $v)->all());
        }
        sort($existing);

        return $existing;
    }

    /** @return array<int, array<int, array{id:int,title:string}>> */
    protected function examTitlesByQuestion(int $departmentId): array
    {
        $rows = DB::table('exam_questions')
            ->join('exams', 'exams.id', '=', 'exam_questions.exam_id')
            ->where('exams.department_id', $departmentId)
            ->when($this->hasColumn('exams', 'deleted_at'), fn ($q) => $q->whereNull('exams.deleted_at'))
            ->get(['exam_questions.question_id', 'exams.id', 'exams.exam_title']);

        $out = [];
        foreach ($rows as $r) {
            $out[(int) $r->question_id][] = ['id' => (int) $r->id, 'title' => (string) $r->exam_title];
        }

        return $out;
    }

    protected function hasColumn(string $table, string $column): bool
    {
        $key = "{$table}.{$column}";

        return $this->columnCache[$key] ??= Schema::hasColumn($table, $column);
    }

    protected function plain(string $html): string
    {
        $s = preg_replace('/<br\s*\/?>/i', "\n", $html);
        $s = preg_replace('/<\/(p|div|li)>/i', "\n", $s);
        $s = strip_tags($s);
        $s = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $s = preg_replace("/[ \t]+/", ' ', $s);
        $s = preg_replace("/\n{3,}/", "\n\n", $s);

        return trim($s);
    }
}
