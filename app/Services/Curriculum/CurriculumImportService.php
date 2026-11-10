<?php

namespace App\Services\Curriculum;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\SubTopic;
use App\Models\Topic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;

/**
 * Validates and imports the versioned curriculum JSON document.
 *
 * Validation never touches the database beyond reading the current curriculum
 * for duplicate detection; import always runs inside a single transaction and
 * never reuses ids from the uploaded file.
 */
class CurriculumImportService
{
    public const STRATEGIES = ['create', 'skip', 'update'];
    public const MAX_COURSES = 500;
    public const MAX_NODES = 20000;

    /** @var array<string, bool> */
    private static array $columnCache = [];

    private array $index = [
        'coursesByCode' => [],
        'coursesByName' => [],
        'chapters' => [],
        'topics' => [],
        'subtopics' => [],
    ];

    /** @var array<string, int> */
    private array $departmentIdsByName = [];

    /**
     * @return array{valid: bool, schema_version: string|null, totals: array, errors: array, warnings: array, duplicates: array}
     */
    public function validate(array $payload): array
    {
        $errors = [];
        $warnings = [];
        $duplicates = [];
        $totals = ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0];
        $nodes = 0;

        $version = $payload['schema_version'] ?? null;
        if ($version === null || $version === '') {
            $errors[] = $this->error('schema_version', 'The schema_version field is required.');
        } elseif (! in_array((string) $version, CurriculumExportService::SUPPORTED_VERSIONS, true)) {
            $errors[] = $this->error('schema_version', 'Unsupported schema version "' . $version . '". Supported versions: '
                . implode(', ', CurriculumExportService::SUPPORTED_VERSIONS) . '.');
        }

        if (($payload['type'] ?? null) !== CurriculumExportService::TYPE) {
            $errors[] = $this->error('type', 'The type must be "' . CurriculumExportService::TYPE . '".');
        }

        $curriculum = $payload['curriculum'] ?? null;
        if (! is_array($curriculum) || $curriculum === []) {
            $errors[] = $this->error('curriculum', 'The curriculum must be a non-empty array of courses.');

            return $this->report($version, $totals, $errors, $warnings, $duplicates);
        }

        if (count($curriculum) > self::MAX_COURSES) {
            $errors[] = $this->error('curriculum', 'The file contains more than ' . self::MAX_COURSES . ' courses.');
        }

        $this->buildIndex();

        foreach ($curriculum as $coursePosition => $entry) {
            $base = "curriculum[{$coursePosition}]";

            if (! is_array($entry) || ! isset($entry['course']) || ! is_array($entry['course'])) {
                $errors[] = $this->error($base, 'Each curriculum entry must contain a course object.');
                continue;
            }

            $courseData = $entry['course'];
            $courseName = $this->text($courseData['name'] ?? null);
            $courseMatch = null;

            if ($courseName === null) {
                $errors[] = $this->error("{$base}.course.name", 'The course name is required.');
            } elseif (mb_strlen($courseName) > 255) {
                $errors[] = $this->error("{$base}.course.name", 'The course name may not be greater than 255 characters.');
            }

            $code = $this->text($courseData['code'] ?? null);
            if ($code !== null && mb_strlen($code) > 50) {
                $errors[] = $this->error("{$base}.course.code", 'The course code may not be greater than 50 characters.');
            }

            if (($courseData['credit_hours'] ?? null) !== null && ! is_numeric($courseData['credit_hours'])) {
                $errors[] = $this->error("{$base}.course.credit_hours", 'The credit hours must be a number.');
            }

            $totals['courses']++;
            $nodes++;

            if ($courseName !== null) {
                $courseMatch = $this->matchCourse($code, $courseName);
                if ($courseMatch !== null) {
                    $duplicates[] = $this->duplicate("{$base}.course", 'course', $courseName, $courseMatch);
                }
            }

            $chapters = $entry['chapters'] ?? [];
            if (! is_array($chapters)) {
                $errors[] = $this->error("{$base}.chapters", 'The chapters field must be an array.');
                continue;
            }

            if ($chapters === []) {
                $warnings[] = $this->error("{$base}.chapters", 'This course has no chapters.');
            }

            $seenChapters = [];

            foreach ($chapters as $chapterPosition => $chapterEntry) {
                $chapterBase = "{$base}.chapters[{$chapterPosition}]";

                if (! is_array($chapterEntry)) {
                    $errors[] = $this->error($chapterBase, 'Each chapter must be an object.');
                    continue;
                }

                $chapterName = $this->text($chapterEntry['name'] ?? $chapterEntry['title'] ?? null);
                if ($chapterName === null) {
                    $errors[] = $this->error("{$chapterBase}.name", 'The chapter name is required.');
                } elseif (mb_strlen($chapterName) > 255) {
                    $errors[] = $this->error("{$chapterBase}.name", 'The chapter name may not be greater than 255 characters.');
                } elseif (isset($seenChapters[$this->key($chapterName)])) {
                    $warnings[] = $this->error($chapterBase, 'Duplicate chapter name inside the same course.');
                }

                if ($chapterName !== null) {
                    $seenChapters[$this->key($chapterName)] = true;
                }

                $totals['chapters']++;
                $nodes++;

                $chapterMatch = ($courseMatch !== null && $chapterName !== null)
                    ? $this->matchChapter($courseMatch['id'], $chapterName)
                    : null;

                if ($chapterMatch !== null) {
                    $duplicates[] = $this->duplicate($chapterBase, 'chapter', $chapterName, $chapterMatch);
                }

                $topics = $chapterEntry['topics'] ?? [];
                if (! is_array($topics)) {
                    $errors[] = $this->error("{$chapterBase}.topics", 'The topics field must be an array.');
                    continue;
                }

                $seenTopics = [];

                foreach ($topics as $topicPosition => $topicEntry) {
                    $topicBase = "{$chapterBase}.topics[{$topicPosition}]";

                    if (! is_array($topicEntry)) {
                        $errors[] = $this->error($topicBase, 'Each topic must be an object.');
                        continue;
                    }

                    $topicName = $this->text($topicEntry['name'] ?? $topicEntry['topic_name'] ?? null);
                    if ($topicName === null) {
                        $errors[] = $this->error("{$topicBase}.name", 'The topic name is required.');
                    } elseif (mb_strlen($topicName) > 255) {
                        $errors[] = $this->error("{$topicBase}.name", 'The topic name may not be greater than 255 characters.');
                    } elseif (isset($seenTopics[$this->key($topicName)])) {
                        $warnings[] = $this->error($topicBase, 'Duplicate topic name inside the same chapter.');
                    }

                    if ($topicName !== null) {
                        $seenTopics[$this->key($topicName)] = true;
                    }

                    $totals['topics']++;
                    $nodes++;

                    $topicMatch = ($chapterMatch !== null && $topicName !== null)
                        ? $this->matchTopic($chapterMatch['id'], $topicName)
                        : null;

                    if ($topicMatch !== null) {
                        $duplicates[] = $this->duplicate($topicBase, 'topic', $topicName, $topicMatch);
                    }

                    $subtopics = $topicEntry['subtopics'] ?? [];
                    if (! is_array($subtopics)) {
                        $errors[] = $this->error("{$topicBase}.subtopics", 'The subtopics field must be an array.');
                        continue;
                    }

                    $seenSubtopics = [];

                    foreach ($subtopics as $subtopicPosition => $subtopicEntry) {
                        $subtopicBase = "{$topicBase}.subtopics[{$subtopicPosition}]";

                        if (! is_array($subtopicEntry)) {
                            $errors[] = $this->error($subtopicBase, 'Each subtopic must be an object.');
                            continue;
                        }

                        $subtopicName = $this->text($subtopicEntry['name'] ?? $subtopicEntry['title'] ?? null);
                        if ($subtopicName === null) {
                            $errors[] = $this->error("{$subtopicBase}.name", 'The subtopic name is required.');
                        } elseif (mb_strlen($subtopicName) > 255) {
                            $errors[] = $this->error("{$subtopicBase}.name", 'The subtopic name may not be greater than 255 characters.');
                        } elseif (isset($seenSubtopics[$this->key($subtopicName)])) {
                            $warnings[] = $this->error($subtopicBase, 'Duplicate subtopic name inside the same topic.');
                        }

                        if ($subtopicName !== null) {
                            $seenSubtopics[$this->key($subtopicName)] = true;
                        }

                        $totals['subtopics']++;
                        $nodes++;

                        if ($topicMatch !== null && $subtopicName !== null) {
                            $subtopicMatch = $this->matchSubtopic($topicMatch['id'], $subtopicName);
                            if ($subtopicMatch !== null) {
                                $duplicates[] = $this->duplicate($subtopicBase, 'subtopic', $subtopicName, $subtopicMatch);
                            }
                        }
                    }
                }
            }
        }

        if ($nodes > self::MAX_NODES) {
            $errors[] = $this->error('curriculum', 'The file contains more than ' . self::MAX_NODES . ' curriculum records.');
        }

        return $this->report($version, $totals, $errors, $warnings, $duplicates);
    }

    /**
     * Creates/updates the whole hierarchy inside one transaction.
     *
     * Inside a course, an existing node is still walked so missing children can
     * be added under it (skip) or updated in place (update); "create" always
     * inserts a new record.
     *
     * @return array{strategy: string, created: array, updated: array, skipped: array}
     */
    public function import(array $payload, string $strategy): array
    {
        if (! in_array($strategy, self::STRATEGIES, true)) {
            throw new InvalidArgumentException('Unsupported import strategy.');
        }

        return DB::transaction(function () use ($payload, $strategy) {
            $this->buildIndex();
            $this->departmentIdsByName = [];

            foreach (Department::query()->get(['id', 'name']) as $department) {
                $this->departmentIdsByName[$this->key((string) $department->name)] = $department->id;
            }

            foreach ((array) ($payload['curriculum'] ?? []) as $entry) {
                if (! is_array($entry) || ! is_array($entry['course'] ?? null)) {
                    continue;
                }

                $courseData = $entry['course'];
                $courseName = $this->text($courseData['name'] ?? null);
                if ($courseName === null) {
                    continue;
                }

                $code = $this->text($courseData['code'] ?? null);
                $departmentName = $this->text($entry['department']['name'] ?? null);
                $departmentId = $departmentName !== null
                    ? ($this->departmentIdsByName[$this->key($departmentName)] ?? null)
                    : null;

                $course = $this->persistCourse($this->matchCourse($code, $courseName), $this->courseAttributes($courseData, $departmentId), $strategy);
                if ($course === null) {
                    continue;
                }

                if ($departmentId !== null) {
                    $course->departments()->syncWithoutDetaching([$departmentId]);
                }

                foreach ((array) ($entry['chapters'] ?? []) as $chapterPosition => $chapterData) {
                    if (! is_array($chapterData)) {
                        continue;
                    }

                    $chapterName = $this->text($chapterData['name'] ?? $chapterData['title'] ?? null);
                    if ($chapterName === null) {
                        continue;
                    }

                    $chapter = $this->persistChapter(
                        $this->matchChapter($course->id, $chapterName),
                        $this->chapterAttributes($course->id, $chapterData, $chapterName, (int) $chapterPosition),
                        $chapterName,
                        $strategy
                    );
                    if ($chapter === null) {
                        continue;
                    }

                    foreach ((array) ($chapterData['topics'] ?? []) as $topicPosition => $topicData) {
                        if (! is_array($topicData)) {
                            continue;
                        }

                        $topicName = $this->text($topicData['name'] ?? $topicData['topic_name'] ?? null);
                        if ($topicName === null) {
                            continue;
                        }

                        $topic = $this->persistTopic(
                            $this->matchTopic($chapter->id, $topicName),
                            $this->topicAttributes($chapter->id, $topicData, $topicName, (int) $topicPosition),
                            $topicName,
                            $strategy
                        );
                        if ($topic === null) {
                            continue;
                        }

                        foreach ((array) ($topicData['subtopics'] ?? []) as $subtopicPosition => $subtopicData) {
                            if (! is_array($subtopicData)) {
                                continue;
                            }

                            $subtopicName = $this->text($subtopicData['name'] ?? $subtopicData['title'] ?? null);
                            if ($subtopicName === null) {
                                continue;
                            }

                            $this->persistSubtopic(
                                $this->matchSubtopic($topic->id, $subtopicName),
                                $this->subtopicAttributes($topic->id, $subtopicData, $subtopicName, (int) $subtopicPosition),
                                $subtopicName,
                                $strategy
                            );
                        }
                    }
                }
            }

            return ['strategy' => $strategy] + $this->counts;
        });
    }

    private function persistCourse(?array $match, array $attributes, string $strategy): ?Course
    {
        $result = null;

        if ($match !== null && $strategy === 'skip') {
            $this->counts['skipped']['courses'] = ($this->counts['skipped']['courses'] ?? 0) + 1;
            $result = Course::query()->find($match['id']);
        } elseif ($match !== null && $strategy === 'update') {
            $result = Course::query()->find($match['id']);
            if ($result !== null) {
                $result->fill($attributes)->save();
                $this->counts['updated']['courses'] = ($this->counts['updated']['courses'] ?? 0) + 1;
            }
        } else {
            $result = Course::query()->create($attributes);
            $this->registerCourse($result->id, $result->code, $result->name);
            $this->counts['created']['courses'] = ($this->counts['created']['courses'] ?? 0) + 1;
        }

        return $result;
    }

    private function persistChapter(?array $match, array $attributes, string $name, string $strategy): ?Chapter
    {
        $chapter = null;

        if ($match !== null && $strategy === 'skip') {
            $chapter = Chapter::query()->find($match['id']);
            $this->counts['skipped']['chapters'] = ($this->counts['skipped']['chapters'] ?? 0) + 1;
        } elseif ($match !== null && $strategy === 'update') {
            $chapter = Chapter::query()->find($match['id']);
            if ($chapter !== null) {
                $chapter->fill($attributes)->save();
                $this->counts['updated']['chapters'] = ($this->counts['updated']['chapters'] ?? 0) + 1;
            }
        } else {
            $chapter = Chapter::query()->create($attributes);
            $this->registerChapter($chapter->course_id, $chapter->id, $name);
            $this->counts['created']['chapters'] = ($this->counts['created']['chapters'] ?? 0) + 1;
        }

        return $chapter;
    }

    private function persistTopic(?array $match, array $attributes, string $name, string $strategy): ?Topic
    {
        $topic = null;

        if ($match !== null && $strategy === 'skip') {
            $topic = Topic::query()->find($match['id']);
            $this->counts['skipped']['topics'] = ($this->counts['skipped']['topics'] ?? 0) + 1;
        } elseif ($match !== null && $strategy === 'update') {
            $topic = Topic::query()->find($match['id']);
            if ($topic !== null) {
                $topic->fill($attributes)->save();
                $this->counts['updated']['topics'] = ($this->counts['updated']['topics'] ?? 0) + 1;
            }
        } else {
            $topic = Topic::query()->create($attributes);
            $this->registerTopic($topic->chapter_id, $topic->id, $name);
            $this->counts['created']['topics'] = ($this->counts['created']['topics'] ?? 0) + 1;
        }

        return $topic;
    }

    private function persistSubtopic(?array $match, array $attributes, string $name, string $strategy): ?SubTopic
    {
        $subtopic = null;

        if ($match !== null && $strategy === 'skip') {
            $subtopic = SubTopic::query()->find($match['id']);
            $this->counts['skipped']['subtopics'] = ($this->counts['skipped']['subtopics'] ?? 0) + 1;
        } elseif ($match !== null && $strategy === 'update') {
            $subtopic = SubTopic::query()->find($match['id']);
            if ($subtopic !== null) {
                $subtopic->fill($attributes)->save();
                $this->counts['updated']['subtopics'] = ($this->counts['updated']['subtopics'] ?? 0) + 1;
            }
        } else {
            $subtopic = SubTopic::query()->create($attributes);
            $this->registerSubtopic($subtopic->topic_id, $subtopic->id, $name);
            $this->counts['created']['subtopics'] = ($this->counts['created']['subtopics'] ?? 0) + 1;
        }

        return $subtopic;
    }

    private function courseAttributes(array $data, ?int $departmentId): array
    {
        $attributes = [
            'name' => $this->text($data['name'] ?? null),
            'code' => $this->text($data['code'] ?? null),
            'description' => $this->text($data['description'] ?? null),
            'credit_hours' => $this->integerOrNull($data['credit_hours'] ?? null),
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
        ];

        if ($departmentId !== null) {
            $attributes['department_id'] = $departmentId;
        }

        foreach (['ects', 'year_level', 'semester', 'category', 'lecture_hours', 'tutorial_hours', 'contact_hours', 'prerequisites', 'sort_order'] as $column) {
            if (array_key_exists($column, $data) && $this->hasColumn('courses', $column)) {
                $attributes[$column] = $data[$column];
            }
        }

        return $attributes;
    }

    private function chapterAttributes(int $courseId, array $data, string $name, int $position): array
    {
        $order = $this->integerOrNull($data['order_index'] ?? null) ?? ($position + 1);

        $attributes = [
            'course_id' => $courseId,
            'description' => $this->text($data['description'] ?? null),
            'learning_objectives' => is_array($data['learning_objectives'] ?? null) ? $data['learning_objectives'] : null,
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
        ];

        if ($this->hasColumn('chapters', 'name')) {
            $attributes['name'] = $name;
        }
        if ($this->hasColumn('chapters', 'title')) {
            $attributes['title'] = $name;
        }
        if ($this->hasColumn('chapters', 'order_index')) {
            $attributes['order_index'] = $order;
        }
        if ($this->hasColumn('chapters', 'sort_order')) {
            $attributes['sort_order'] = $this->integerOrNull($data['sort_order'] ?? null) ?? $order;
        }
        foreach (['source_number', 'source_label'] as $column) {
            if (array_key_exists($column, $data) && $this->hasColumn('chapters', $column)) {
                $attributes[$column] = $data[$column];
            }
        }

        return $attributes;
    }

    private function topicAttributes(int $chapterId, array $data, string $name, int $position): array
    {
        $order = $this->integerOrNull($data['order_index'] ?? null) ?? ($position + 1);

        $attributes = [
            'chapter_id' => $chapterId,
            'topic_name' => $name,
            'description' => $this->text($data['description'] ?? null),
            'learning_objectives' => is_array($data['learning_objectives'] ?? null) ? $data['learning_objectives'] : null,
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
        ];

        if ($this->hasColumn('topics', 'order_index')) {
            $attributes['order_index'] = $order;
        }
        if ($this->hasColumn('topics', 'sort_order')) {
            $attributes['sort_order'] = $this->integerOrNull($data['sort_order'] ?? null) ?? $order;
        }
        if (array_key_exists('source_number', $data) && $this->hasColumn('topics', 'source_number')) {
            $attributes['source_number'] = $data['source_number'];
        }

        return $attributes;
    }

    private function subtopicAttributes(int $topicId, array $data, string $name, int $position): array
    {
        $order = $this->integerOrNull($data['sort_order'] ?? null)
            ?? $this->integerOrNull($data['order_index'] ?? null)
            ?? ($position + 1);

        $attributes = [
            'topic_id' => $topicId,
            'title' => $name,
            'content' => $this->text($data['content'] ?? null),
            'description' => $this->text($data['description'] ?? null),
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
        ];

        if ($this->hasColumn('sub_topics', 'name')) {
            $attributes['name'] = $name;
        }
        if ($this->hasColumn('sub_topics', 'sort_order')) {
            $attributes['sort_order'] = $order;
        }
        if ($this->hasColumn('sub_topics', 'order_index')) {
            $attributes['order_index'] = $order;
        }
        if (array_key_exists('source_number', $data) && $this->hasColumn('sub_topics', 'source_number')) {
            $attributes['source_number'] = $data['source_number'];
        }

        return $attributes;
    }

    private array $counts = [
        'created' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
        'updated' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
        'skipped' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
    ];

    private function buildIndex(): void
    {
        $this->index = [
            'coursesByCode' => [],
            'coursesByName' => [],
            'chapters' => [],
            'topics' => [],
            'subtopics' => [],
        ];
        $this->counts = [
            'created' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
            'updated' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
            'skipped' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
        ];

        foreach (Course::query()->get(['id', 'code', 'name']) as $course) {
            $this->registerCourse($course->id, $course->code, $course->name);
        }

        foreach (Chapter::query()->get() as $chapter) {
            $this->registerChapter($chapter->course_id, $chapter->id, $chapter->name ?: $chapter->getAttribute('title'));
        }

        foreach (Topic::query()->get() as $topic) {
            $this->registerTopic($topic->chapter_id, $topic->id, $topic->topic_name);
        }

        foreach (SubTopic::query()->get() as $subtopic) {
            $this->registerSubtopic($subtopic->topic_id, $subtopic->id, $subtopic->name ?: $subtopic->getAttribute('title'));
        }
    }

    private function registerCourse(int $id, ?string $code, ?string $name): void
    {
        if ($code !== null && trim($code) !== '') {
            $this->index['coursesByCode'][$this->key($code)] = ['id' => $id, 'by' => 'code'];
        }
        if ($name !== null && trim($name) !== '') {
            $this->index['coursesByName'][$this->key($name)] = ['id' => $id, 'by' => 'name'];
        }
    }

    private function registerChapter(int $courseId, int $id, ?string $name): void
    {
        if ($name === null || trim($name) === '') {
            return;
        }
        $this->index['chapters'][$courseId][$this->key($name)] = ['id' => $id, 'by' => 'name'];
    }

    private function registerTopic(int $chapterId, int $id, ?string $name): void
    {
        if ($name === null || trim($name) === '') {
            return;
        }
        $this->index['topics'][$chapterId][$this->key($name)] = ['id' => $id, 'by' => 'name'];
    }

    private function registerSubtopic(int $topicId, int $id, ?string $name): void
    {
        if ($name === null || trim($name) === '') {
            return;
        }
        $this->index['subtopics'][$topicId][$this->key($name)] = ['id' => $id, 'by' => 'name'];
    }

    private function matchCourse(?string $code, ?string $name): ?array
    {
        if ($code !== null && isset($this->index['coursesByCode'][$this->key($code)])) {
            return $this->index['coursesByCode'][$this->key($code)];
        }
        if ($name !== null && isset($this->index['coursesByName'][$this->key($name)])) {
            return $this->index['coursesByName'][$this->key($name)];
        }

        return null;
    }

    private function matchChapter(int $courseId, string $name): ?array
    {
        return $this->index['chapters'][$courseId][$this->key($name)] ?? null;
    }

    private function matchTopic(int $chapterId, string $name): ?array
    {
        return $this->index['topics'][$chapterId][$this->key($name)] ?? null;
    }

    private function matchSubtopic(int $topicId, string $name): ?array
    {
        return $this->index['subtopics'][$topicId][$this->key($name)] ?? null;
    }

    private function report($version, array $totals, array $errors, array $warnings, array $duplicates): array
    {
        return [
            'valid' => $errors === [],
            'schema_version' => $version !== null && $version !== '' ? (string) $version : null,
            'totals' => $totals,
            'errors' => $errors,
            'warnings' => $warnings,
            'duplicates' => $duplicates,
        ];
    }

    private function duplicate(string $path, string $level, string $name, array $match): array
    {
        return [
            'path' => $path,
            'level' => $level,
            'name' => $name,
            'existing_id' => $match['id'],
            'match' => $match['by'] ?? 'name',
        ];
    }

    private function error(string $path, string $message): array
    {
        return ['path' => $path, 'message' => $message];
    }

    private function text($value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }

    private function integerOrNull($value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }

    private function key(string $value): string
    {
        return mb_strtolower(trim($value));
    }

    private function hasColumn(string $table, string $column): bool
    {
        $key = $table . '.' . $column;

        if (! array_key_exists($key, self::$columnCache)) {
            self::$columnCache[$key] = Schema::hasColumn($table, $column);
        }

        return self::$columnCache[$key];
    }
}
