<?php

namespace App\Services\Curriculum;

use App\Exceptions\CurriculumImportException;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\Region;
use App\Models\SubTopic;
use App\Models\Topic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * JSON export / validation / transactional import for the
 * Course -> Chapter -> Topic -> Subtopic curriculum hierarchy.
 *
 * Field mapping against the live schema (see the debug report in the PR):
 *   courses   : code, name, slug, description, credit_hours, is_active,
 *               sort_order (exposed as order_index), region_id,
 *               department_ids (course_department pivot)
 *   chapters  : course_id, name, title, description, order_index,
 *               sort_order, learning_objectives, is_active
 *   topics    : chapter_id, topic_name (exposed as name), description,
 *               order_index, learning_objectives, is_active
 *   sub_topics: topic_id, name, title, description, content,
 *               sort_order (exposed as order_index), is_active,
 *               has_visualization, visualization_type, visualization_config
 *
 * Uploaded IDs are metadata only. Every relationship is rebuilt from the
 * new parent IDs created during the import.
 */
class CurriculumTransferService
{
    public const SCHEMA_TYPE = 'ofijan_curriculum';

    public const SCHEMA_VERSION = '1.0';

    /** Schema versions this importer accepts. */
    public const SUPPORTED_SCHEMA_VERSIONS = ['1.0'];

    /** Import strategies, in the order the CMS presents them. */
    public const STRATEGIES = ['create', 'skip', 'update'];

    /** Hard cap on the JSON body accepted by the validate/import endpoints (5 MB). */
    public const MAX_PAYLOAD_BYTES = 5 * 1024 * 1024;

    /** Maximum number of messages returned per bucket, so a broken file cannot flood the client. */
    private const MAX_MESSAGES = 500;

    /** Subtopics are inserted in chunks to keep the query count low on large files. */
    private const INSERT_CHUNK = 500;

    private const MAX_NAME_LENGTH = 191;

    private const MAX_CODE_LENGTH = 191;

    private const MAX_CREDIT_HOURS = 20;

    private ?array $departmentIdCache = null;

    private ?array $regionIdCache = null;

    // ---------------------------------------------------------------------
    // Export
    // ---------------------------------------------------------------------

    /**
     * Build a schema_version 1.0 document for the whole curriculum, one
     * course, or one department. Uses eager loading, so the query count stays
     * constant (one query per level) no matter how many courses exist.
     *
     * @throws CurriculumImportException when the requested course does not exist
     */
    public function exportDocument(?int $courseId = null, ?int $departmentId = null): array
    {
        if ($courseId !== null && $courseId <= 0) {
            throw new CurriculumImportException('Invalid course ID.', 422);
        }

        $department = null;
        if ($departmentId !== null) {
            if ($departmentId <= 0) {
                throw new CurriculumImportException('Invalid department ID.', 422);
            }

            $department = Department::find($departmentId);
            if (! $department) {
                throw new CurriculumImportException('Department not found.', 404);
            }
        }

        $query = Course::query()->with([
            'departments:id,name',
            'chapters' => fn ($chapters) => $chapters->orderBy('order_index')->orderBy('id'),
            'chapters.topics' => fn ($topics) => $topics->orderBy('order_index')->orderBy('id'),
            'chapters.topics.subtopics' => fn ($subtopics) => $subtopics->orderBy('sort_order')->orderBy('id'),
        ]);

        if ($courseId !== null) {
            $query->whereKey($courseId);
        }

        if ($departmentId !== null) {
            $query->whereHas('departments', fn ($departments) => $departments->where('departments.id', $departmentId));
        }

        $courses = $query->orderBy('sort_order')->orderBy('name')->get();

        if ($courseId !== null && $courses->isEmpty()) {
            throw new CurriculumImportException('Course not found.', 404);
        }

        $curriculum = $courses->map(fn (Course $course) => $this->serializeCourse($course))->values()->all();

        $document = [
            'schema_version' => self::SCHEMA_VERSION,
            'type' => self::SCHEMA_TYPE,
            'exported_at' => now()->utc()->format('Y-m-d\TH:i:s\Z'),
            'totals' => $this->countDocument($curriculum),
            'curriculum' => $curriculum,
        ];

        if ($courseId !== null) {
            $document['scope'] = ['course_id' => $courseId];
        } elseif ($departmentId !== null) {
            $document['scope'] = [
                'department_id' => (int) $department->id,
                'department_name' => $department->name,
            ];
            $document['department'] = [
                'id' => (int) $department->id,
                'name' => $department->name,
                'abbreviation' => $department->abbreviation,
                'college_id' => $department->college_id !== null ? (int) $department->college_id : null,
                'exam_category_id' => $department->exam_category_id !== null ? (int) $department->exam_category_id : null,
                'description' => $department->description,
            ];
        }

        return $document;
    }

    private function serializeCourse(Course $course): array
    {
        return [
            'course' => [
                'id' => (int) $course->id,
                'original_id' => (int) $course->id,
                'code' => $course->code,
                'name' => $course->name,
                'slug' => $course->slug,
                'description' => $course->description,
                'credit_hours' => $course->credit_hours !== null ? (int) $course->credit_hours : null,
                'is_active' => (bool) $course->is_active,
                'order_index' => (int) ($course->sort_order ?? 0),
                'department_ids' => $course->departments
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->values()
                    ->all(),
                'region_id' => $course->region_id !== null ? (int) $course->region_id : null,
            ],
            'chapters' => $course->chapters
                ->map(fn (Chapter $chapter) => $this->serializeChapter($chapter))
                ->values()
                ->all(),
        ];
    }

    private function serializeChapter(Chapter $chapter): array
    {
        return [
            'id' => (int) $chapter->id,
            'original_id' => (int) $chapter->id,
            'course_id' => (int) $chapter->course_id,
            'name' => $chapter->name,
            'title' => $chapter->title,
            'description' => $chapter->description,
            'order_index' => (int) ($chapter->order_index ?? 0),
            'learning_objectives' => $this->normaliseObjectives($chapter->learning_objectives),
            'is_active' => (bool) $chapter->is_active,
            'topics' => $chapter->topics
                ->map(fn (Topic $topic) => $this->serializeTopic($topic))
                ->values()
                ->all(),
        ];
    }

    private function serializeTopic(Topic $topic): array
    {
        return [
            'id' => (int) $topic->id,
            'original_id' => (int) $topic->id,
            'chapter_id' => (int) $topic->chapter_id,
            'name' => $topic->topic_name,
            'description' => $topic->description,
            'order_index' => (int) ($topic->order_index ?? 0),
            'learning_objectives' => $this->normaliseObjectives($topic->learning_objectives),
            'is_active' => (bool) $topic->is_active,
            'subtopics' => $topic->subtopics
                ->map(fn (SubTopic $subtopic) => $this->serializeSubtopic($subtopic))
                ->values()
                ->all(),
        ];
    }

    private function serializeSubtopic(SubTopic $subtopic): array
    {
        return [
            'id' => (int) $subtopic->id,
            'original_id' => (int) $subtopic->id,
            'topic_id' => (int) $subtopic->topic_id,
            'name' => $subtopic->name ?: $subtopic->title,
            'title' => $subtopic->title,
            'description' => $subtopic->description,
            'content' => $subtopic->content,
            'order_index' => (int) ($subtopic->sort_order ?? 0),
            'is_active' => (bool) $subtopic->is_active,
            'has_visualization' => (bool) $subtopic->has_visualization,
            'visualization_type' => $subtopic->visualization_type,
            'visualization_config' => $subtopic->visualization_config,
        ];
    }

    private function normaliseObjectives(mixed $objectives): ?array
    {
        if (!is_array($objectives) || $objectives === []) {
            return null;
        }

        return array_values($objectives);
    }

    private function countDocument(array $curriculum): array
    {
        $totals = self::emptyCounts();

        foreach ($curriculum as $entry) {
            $totals['courses'] += 1;
            foreach ($entry['chapters'] ?? [] as $chapter) {
                $totals['chapters'] += 1;
                foreach ($chapter['topics'] ?? [] as $topic) {
                    $totals['topics'] += 1;
                    $totals['subtopics'] += count($topic['subtopics'] ?? []);
                }
            }
        }

        return $totals;
    }

    // ---------------------------------------------------------------------
    // Validation / preview
    // ---------------------------------------------------------------------

    /**
     * Validate a decoded document without touching the database (apart from
     * read-only duplicate lookups) and return the preview report the CMS
     * shows before an import.
     *
     * Report shape (contract with src/lib/api.ts CurriculumValidationReport):
     *   valid, schema_version, totals, errors[], warnings[], duplicates[]
     * plus strategy_preview with per-strategy record projections.
     */
    public function buildValidationReport(mixed $payload): array
    {
        $errors = [];
        $warnings = [];
        $duplicates = [];
        $totals = self::emptyCounts();

        if (!is_array($payload) || $payload === [] || array_is_list($payload)) {
            $this->push($errors, '$', 'The uploaded file must contain a JSON object exported from Ofijan CMS (with "type" and "curriculum").');

            return $this->makeReport(false, null, $totals, $errors, $warnings, $duplicates);
        }

        $type = $payload['type'] ?? null;
        if (!is_string($type) || $type !== self::SCHEMA_TYPE) {
            $this->push($errors, 'type', 'Expected type "'.self::SCHEMA_TYPE.'". This file was not exported by Ofijan CMS.');
        }

        $version = $payload['schema_version'] ?? null;
        $schemaVersion = is_string($version) ? trim($version) : null;

        if ($schemaVersion === null || $schemaVersion === '') {
            $this->push($errors, 'schema_version', 'The schema_version field is required. Supported versions: '.implode(', ', self::SUPPORTED_SCHEMA_VERSIONS).'.');
        } elseif (!in_array($schemaVersion, self::SUPPORTED_SCHEMA_VERSIONS, true)) {
            $this->push($errors, 'schema_version', 'Unsupported schema version "'.$schemaVersion.'". Supported versions: '.implode(', ', self::SUPPORTED_SCHEMA_VERSIONS).'.');
        }

        $curriculum = $payload['curriculum'] ?? null;

        if (!is_array($curriculum) || !array_is_list($curriculum)) {
            $this->push($errors, 'curriculum', 'The curriculum field must be an array of { course, chapters } entries.');

            return $this->makeReport(false, $schemaVersion, $totals, $errors, $warnings, $duplicates);
        }

        if ($curriculum === []) {
            $this->push($warnings, 'curriculum', 'The file contains no courses.');
        }

        foreach ($curriculum as $index => $entry) {
            $this->validateEntry($entry, "curriculum[$index]", $errors, $warnings, $totals);
        }

        if ($errors === [] && $totals['courses'] > 0) {
            $duplicates = $this->detectDuplicates($curriculum);
        }

        $report = $this->makeReport($errors === [], $schemaVersion, $totals, $errors, $warnings, $duplicates);
        $report['strategy_preview'] = $this->buildStrategyPreview($totals, $duplicates);

        return $report;
    }

    private function validateEntry(mixed $entry, string $base, array &$errors, array &$warnings, array &$totals): void
    {
        if (!is_array($entry) || array_is_list($entry)) {
            $this->push($errors, $base, 'Each curriculum entry must be an object with a "course" object and an optional "chapters" array.');

            return;
        }

        $course = $entry['course'] ?? null;

        if (!is_array($course) || array_is_list($course)) {
            $this->push($errors, "$base.course", 'A course object is required.');

            return;
        }

        $this->validateCourse($course, "$base.course", $errors, $warnings);
        $totals['courses'] += 1;

        $chapters = $entry['chapters'] ?? [];

        if (!is_array($chapters) || !array_is_list($chapters)) {
            $this->push($errors, "$base.chapters", 'The chapters field must be an array.');

            return;
        }

        foreach ($chapters as $chapterIndex => $chapter) {
            $chapterPath = "$base.chapters[$chapterIndex]";

            if (!is_array($chapter) || array_is_list($chapter)) {
                $this->push($errors, $chapterPath, 'Each chapter must be an object.');

                continue;
            }

                            $this->validateChapter($chapter, $chapterPath, $errors);
            $totals['chapters'] += 1;

            $topics = $chapter['topics'] ?? [];

            if (!is_array($topics) || !array_is_list($topics)) {
                $this->push($errors, "$chapterPath.topics", 'The topics field must be an array.');

                continue;
            }

            foreach ($topics as $topicIndex => $topic) {
                $topicPath = "$chapterPath.topics[$topicIndex]";

                if (!is_array($topic) || array_is_list($topic)) {
                    $this->push($errors, $topicPath, 'Each topic must be an object.');

                    continue;
                }

                $this->validateTopic($topic, $topicPath, $errors);
                $totals['topics'] += 1;

                $subtopics = $topic['subtopics'] ?? [];

                if (!is_array($subtopics) || !array_is_list($subtopics)) {
                    $this->push($errors, "$topicPath.subtopics", 'The subtopics field must be an array.');

                    continue;
                }

                foreach ($subtopics as $subtopicIndex => $subtopic) {
                    $subtopicPath = "$topicPath.subtopics[$subtopicIndex]";

                    if (!is_array($subtopic) || array_is_list($subtopic)) {
                        $this->push($errors, $subtopicPath, 'Each subtopic must be an object.');

                        continue;
                    }

                    $this->validateSubtopic($subtopic, $subtopicPath, $errors);
                    $totals['subtopics'] += 1;
                }
            }
        }
    }

    private function validateCourse(array $node, string $path, array &$errors, array &$warnings): void
    {
        $this->validateName($node, $path, $errors, 'course');
        $this->validateOptionalString($node, 'code', $path, $errors, self::MAX_CODE_LENGTH);
        $this->validateOptionalString($node, 'slug', $path, $errors, self::MAX_NAME_LENGTH);
        $this->validateOptionalString($node, 'description', $path, $errors);
        $this->validateOptionalInteger($node, 'credit_hours', $path, $errors, 0, self::MAX_CREDIT_HOURS);
        $this->validateOptionalInteger($node, 'order_index', $path, $errors, 0);
        $this->validateOptionalInteger($node, 'region_id', $path, $errors, 1);
        $this->validateOptionalBoolean($node, 'is_active', $path, $errors);

        $code = $node['code'] ?? null;
        if (!is_string($code) || trim($code) === '') {
            $this->push($warnings, "$path.code", 'No course code provided; one will be derived from the course name.');
        }

        if (!array_key_exists('department_ids', $node) || $node['department_ids'] === null) {
            $this->push($warnings, "$path.department_ids", 'No department is set for this course; it will not appear under a department until one is assigned.');

            return;
        }

        if (!is_array($node['department_ids']) || !array_is_list($node['department_ids'])) {
            $this->push($errors, "$path.department_ids", 'The department_ids field must be an array of department IDs.');

            return;
        }

        if ($node['department_ids'] === []) {
            $this->push($warnings, "$path.department_ids", 'No department is set for this course; it will not appear under a department until one is assigned.');
        }

        $knownDepartments = $this->departmentIds();

        foreach ($node['department_ids'] as $index => $departmentId) {
            if (!$this->isInteger($departmentId)) {
                $this->push($errors, "$path.department_ids[$index]", 'Department IDs must be whole numbers.');

                continue;
            }

            if (!in_array((int) $departmentId, $knownDepartments, true)) {
                $this->push($warnings, "$path.department_ids[$index]", 'Department #'.(int) $departmentId.' does not exist in this database and will be ignored.');
            }
        }
    }

    private function validateChapter(array $node, string $path, array &$errors): void
    {
        $this->validateName($node, $path, $errors, 'chapter');
        $this->validateOptionalString($node, 'title', $path, $errors, self::MAX_NAME_LENGTH);
        $this->validateOptionalString($node, 'description', $path, $errors);
        $this->validateOptionalInteger($node, 'order_index', $path, $errors, 0);
        $this->validateOptionalBoolean($node, 'is_active', $path, $errors);
        $this->validateObjectives($node, $path, $errors);
    }

    private function validateTopic(array $node, string $path, array &$errors): void
    {
        $this->validateName($node, $path, $errors, 'topic');
        $this->validateOptionalString($node, 'description', $path, $errors);
        $this->validateOptionalInteger($node, 'order_index', $path, $errors, 0);
        $this->validateOptionalBoolean($node, 'is_active', $path, $errors);
        $this->validateObjectives($node, $path, $errors);
    }

    private function validateSubtopic(array $node, string $path, array &$errors): void
    {
        $this->validateName($node, $path, $errors, 'subtopic');
        $this->validateOptionalString($node, 'title', $path, $errors, self::MAX_NAME_LENGTH);
        $this->validateOptionalString($node, 'description', $path, $errors);
        $this->validateOptionalString($node, 'content', $path, $errors);
        $this->validateOptionalInteger($node, 'order_index', $path, $errors, 0);
        $this->validateOptionalBoolean($node, 'is_active', $path, $errors);
        $this->validateOptionalBoolean($node, 'has_visualization', $path, $errors);
        $this->validateOptionalString($node, 'visualization_type', $path, $errors, self::MAX_NAME_LENGTH);

        if (array_key_exists('visualization_config', $node) && $node['visualization_config'] !== null && !is_array($node['visualization_config'])) {
            $this->push($errors, "$path.visualization_config", 'The visualization_config field must be an object or null.');
        }
    }

    private function validateName(array $node, string $path, array &$errors, string $level): void
    {
        $name = $node['name'] ?? null;

        if (!is_string($name) || trim($name) === '') {
            $this->push($errors, "$path.name", 'The '.$level.' name is required.');

            return;
        }

        if (mb_strlen(trim($name)) > self::MAX_NAME_LENGTH) {
            $this->push($errors, "$path.name", 'The '.$level.' name may not be longer than '.self::MAX_NAME_LENGTH.' characters.');
        }
    }

    private function validateOptionalString(array $node, string $key, string $path, array &$errors, ?int $maxLength = null): void
    {
        if (!array_key_exists($key, $node) || $node[$key] === null) {
            return;
        }

        if (!is_string($node[$key])) {
            $this->push($errors, "$path.$key", 'The '.$key.' field must be a string.');

            return;
        }

        if ($maxLength !== null && mb_strlen($node[$key]) > $maxLength) {
            $this->push($errors, "$path.$key", 'The '.$key.' field may not be longer than '.$maxLength.' characters.');
        }
    }

    private function validateOptionalInteger(array $node, string $key, string $path, array &$errors, ?int $min = null, ?int $max = null): void
    {
        if (!array_key_exists($key, $node) || $node[$key] === null || $node[$key] === '') {
            return;
        }

        if (!$this->isInteger($node[$key])) {
            $this->push($errors, "$path.$key", 'The '.$key.' field must be a whole number.');

            return;
        }

        $value = (int) $node[$key];

        if ($min !== null && $value < $min) {
            $this->push($errors, "$path.$key", 'The '.$key.' field must be at least '.$min.'.');
        }

        if ($max !== null && $value > $max) {
            $this->push($errors, "$path.$key", 'The '.$key.' field may not be greater than '.$max.'.');
        }
    }

    private function validateOptionalBoolean(array $node, string $key, string $path, array &$errors): void
    {
        if (!array_key_exists($key, $node) || $node[$key] === null) {
            return;
        }

        if (!is_bool($node[$key]) && !in_array($node[$key], [0, 1, '0', '1'], true)) {
            $this->push($errors, "$path.$key", 'The '.$key.' field must be true or false.');
        }
    }

    private function validateObjectives(array $node, string $path, array &$errors): void
    {
        if (!array_key_exists('learning_objectives', $node) || $node['learning_objectives'] === null) {
            return;
        }

        if (!is_array($node['learning_objectives']) || !array_is_list($node['learning_objectives'])) {
            $this->push($errors, "$path.learning_objectives", 'The learning_objectives field must be an array of strings.');

            return;
        }

        foreach ($node['learning_objectives'] as $index => $objective) {
            if (!is_string($objective)) {
                $this->push($errors, "$path.learning_objectives[$index]", 'Each learning objective must be a string.');
            }
        }
    }

    // ---------------------------------------------------------------------
    // Duplicate detection (read-only, batched)
    // ---------------------------------------------------------------------

    /**
     * Find nodes that already exist in the database. Matching rules follow the
     * real schema, which has no unique index on any of these tables:
     *   course   -> code (preferred), then name
     *   chapter  -> name inside its matched course
     *   topic    -> name inside its matched chapter
     *   subtopic -> name inside its matched topic
     */
    private function detectDuplicates(array $curriculum): array
    {
        $duplicates = [];

        $byCode = [];
        $byName = [];

        foreach (Course::query()->get(['id', 'code', 'name']) as $course) {
            $code = $this->normalise($course->code);
            $name = $this->normalise($course->name);

            if ($code !== '' && !isset($byCode[$code])) {
                $byCode[$code] = (int) $course->id;
            }

            if ($name !== '' && !isset($byName[$name])) {
                $byName[$name] = (int) $course->id;
            }
        }

        /** @var array<int, array{id:int, match:string}> $courseMatches */
        $courseMatches = [];

        foreach ($curriculum as $index => $entry) {
            $node = $entry['course'] ?? null;

            if (!is_array($node)) {
                continue;
            }

            $code = $this->normalise($node['code'] ?? null);
            $name = $this->normalise($node['name'] ?? null);

            if ($code !== '' && isset($byCode[$code])) {
                $courseMatches[$index] = ['id' => $byCode[$code], 'match' => 'code'];
            } elseif ($name !== '' && isset($byName[$name])) {
                $courseMatches[$index] = ['id' => $byName[$name], 'match' => 'name'];
            }

            if (!isset($courseMatches[$index])) {
                continue;
            }

            $duplicates[] = [
                'path' => "curriculum[$index].course",
                'level' => 'course',
                'name' => (string) ($node['name'] ?? ''),
                'existing_id' => $courseMatches[$index]['id'],
                'match' => $courseMatches[$index]['match'],
            ];
        }

        if ($courseMatches === []) {
            return $duplicates;
        }

        $chaptersByCourse = $this->chapterIndex(array_values(array_unique(array_column($courseMatches, 'id'))));

        /** @var array<int, array{id:int, course:int}> $chapterMatches */
        $chapterMatches = [];

        foreach ($curriculum as $index => $entry) {
            if (!isset($courseMatches[$index])) {
                continue;
            }

            $courseId = $courseMatches[$index]['id'];

            foreach ($entry['chapters'] ?? [] as $chapterIndex => $chapter) {
                if (!is_array($chapter)) {
                    continue;
                }

                $name = $this->normalise($chapter['name'] ?? null);

                if ($name === '' || !isset($chaptersByCourse[$courseId.'|'.$name])) {
                    continue;
                }

                $chapterId = $chaptersByCourse[$courseId.'|'.$name];
                $chapterMatches[$index][] = ['id' => $chapterId, 'course' => $courseId];

                $duplicates[] = [
                    'path' => "curriculum[$index].chapters[$chapterIndex]",
                    'level' => 'chapter',
                    'name' => (string) ($chapter['name'] ?? ''),
                    'existing_id' => $chapterId,
                    'match' => 'name',
                ];
            }
        }

        if ($chapterMatches === []) {
            return $duplicates;
        }

        $chapterIds = [];
        foreach ($chapterMatches as $matchedChapters) {
            foreach ($matchedChapters as $matchedChapter) {
                $chapterIds[] = $matchedChapter['id'];
            }
        }

        $topicsByChapter = $this->topicIndex(array_values(array_unique($chapterIds)));
        $topicMatches = [];

        foreach ($curriculum as $index => $entry) {
            if (!isset($chapterMatches[$index])) {
                continue;
            }

            $matchedChapters = $chapterMatches[$index];

            foreach ($entry['chapters'] ?? [] as $chapterIndex => $chapter) {
                if (!is_array($chapter)) {
                    continue;
                }

                $chapterId = $matchedChapters[$chapterIndex]['id'] ?? null;

                if ($chapterId === null) {
                    continue;
                }

                foreach ($chapter['topics'] ?? [] as $topicIndex => $topic) {
                    if (!is_array($topic)) {
                        continue;
                    }

                    $name = $this->normalise($topic['name'] ?? null);

                    if ($name === '' || !isset($topicsByChapter[$chapterId.'|'.$name])) {
                        continue;
                    }

                    $topicId = $topicsByChapter[$chapterId.'|'.$name];
                    $topicMatches[$index][$chapterIndex][$topicIndex] = $topicId;

                    $duplicates[] = [
                        'path' => "curriculum[$index].chapters[$chapterIndex].topics[$topicIndex]",
                        'level' => 'topic',
                        'name' => (string) ($topic['name'] ?? ''),
                        'existing_id' => $topicId,
                        'match' => 'name',
                    ];
                }
            }
        }

        if ($topicMatches === []) {
            return $duplicates;
        }

        $topicIds = [];
        foreach ($topicMatches as $byChapter) {
            foreach ($byChapter as $byTopic) {
                foreach ($byTopic as $topicId) {
                    $topicIds[] = $topicId;
                }
            }
        }

        $subtopicsByTopic = $this->subtopicIndex(array_values(array_unique($topicIds)));

        foreach ($curriculum as $index => $entry) {
            foreach ($entry['chapters'] ?? [] as $chapterIndex => $chapter) {
                if (!is_array($chapter)) {
                    continue;
                }

                foreach ($chapter['topics'] ?? [] as $topicIndex => $topic) {
                    if (!is_array($topic)) {
                        continue;
                    }

                    $topicId = $topicMatches[$index][$chapterIndex][$topicIndex] ?? null;

                    if ($topicId === null) {
                        continue;
                    }

                    foreach ($topic['subtopics'] ?? [] as $subtopicIndex => $subtopic) {
                        if (!is_array($subtopic)) {
                            continue;
                        }

                        $name = $this->normalise($subtopic['name'] ?? $subtopic['title'] ?? null);

                        if ($name === '' || !isset($subtopicsByTopic[$topicId.'|'.$name])) {
                            continue;
                        }

                        $duplicates[] = [
                            'path' => "curriculum[$index].chapters[$chapterIndex].topics[$topicIndex].subtopics[$subtopicIndex]",
                            'level' => 'subtopic',
                            'name' => (string) ($subtopic['name'] ?? $subtopic['title'] ?? ''),
                            'existing_id' => $subtopicsByTopic[$topicId.'|'.$name],
                            'match' => 'name',
                        ];
                    }
                }
            }
        }

        return $duplicates;
    }

    private function chapterIndex(array $courseIds): array
    {
        if ($courseIds === []) {
            return [];
        }

        $index = [];

        foreach (Chapter::query()->whereIn('course_id', $courseIds)->get(['id', 'course_id', 'name', 'title']) as $chapter) {
            $key = (int) $chapter->course_id.'|'.$this->normalise($chapter->name ?: $chapter->title);

            if (!isset($index[$key])) {
                $index[$key] = (int) $chapter->id;
            }
        }

        return $index;
    }

    private function topicIndex(array $chapterIds): array
    {
        if ($chapterIds === []) {
            return [];
        }

        $index = [];

        foreach (Topic::query()->whereIn('chapter_id', $chapterIds)->get(['id', 'chapter_id', 'topic_name']) as $topic) {
            $key = (int) $topic->chapter_id.'|'.$this->normalise($topic->topic_name);

            if (!isset($index[$key])) {
                $index[$key] = (int) $topic->id;
            }
        }

        return $index;
    }

    private function subtopicIndex(array $topicIds): array
    {
        if ($topicIds === []) {
            return [];
        }

        $index = [];

        foreach (SubTopic::query()->whereIn('topic_id', $topicIds)->get(['id', 'topic_id', 'name', 'title']) as $subtopic) {
            $key = (int) $subtopic->topic_id.'|'.$this->normalise($subtopic->name ?: $subtopic->title);

            if (!isset($index[$key])) {
                $index[$key] = (int) $subtopic->id;
            }
        }

        return $index;
    }

    private function buildStrategyPreview(array $totals, array $duplicates): array
    {
        $matched = self::emptyCounts();

        foreach ($duplicates as $duplicate) {
            $key = $duplicate['level'].'s';

            if (isset($matched[$key])) {
                $matched[$key] += 1;
            }
        }

        $fresh = [];

        foreach ($totals as $key => $count) {
            $fresh[$key] = max(0, $count - $matched[$key]);
        }

        return [
            'create' => ['created' => $totals, 'updated' => self::emptyCounts(), 'skipped' => self::emptyCounts()],
            'skip' => ['created' => $fresh, 'updated' => self::emptyCounts(), 'skipped' => $matched],
            'update' => ['created' => $fresh, 'updated' => $matched, 'skipped' => self::emptyCounts()],
        ];
    }

    // ---------------------------------------------------------------------
    // Import
    // ---------------------------------------------------------------------

    /**
     * Validate and import a document in a single database transaction.
     * Any failure rolls the whole import back; IDs from the file are never
     * reused as foreign keys.
     *
     * @throws CurriculumImportException
     */
    public function import(mixed $payload, string $strategy): array
    {
        $strategy = strtolower(trim($strategy));

        if (!in_array($strategy, self::STRATEGIES, true)) {
            throw new CurriculumImportException('Unsupported import strategy "'.$strategy.'". Use create, skip or update.', 422);
        }

        $report = $this->buildValidationReport($payload);

        if (!$report['valid']) {
            $exception = new CurriculumImportException('The uploaded curriculum JSON is not valid. Fix the reported errors and try again.', 422);
            $exception->report = $report;

            throw $exception;
        }

        $curriculum = $payload['curriculum'];

        try {
            return DB::transaction(fn () => $this->runImport($curriculum, $strategy));
        } catch (CurriculumImportException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::error('Curriculum import failed and was rolled back', [
                'strategy' => $strategy,
                'courses_in_payload' => count($curriculum),
                'error' => $exception->getMessage(),
                'exception' => $exception,
            ]);

            throw new CurriculumImportException(
                'The import failed and nothing was saved: '.$exception->getMessage(),
                500,
                $exception
            );
        }
    }

    public function importForDepartment(mixed $payload, int $departmentId, string $strategy): array
    {
        $strategy = strtolower(trim($strategy));

        if (!in_array($strategy, self::STRATEGIES, true)) {
            throw new CurriculumImportException('Unsupported import strategy "'.$strategy.'". Use create, skip or update.', 422);
        }

        $report = $this->buildValidationReport($payload);

        if (!$report['valid']) {
            $exception = new CurriculumImportException('The uploaded curriculum JSON is not valid. Fix the reported errors and try again.', 422);
            $exception->report = $report;

            throw $exception;
        }

        $curriculum = $payload['curriculum'];
        $filteredCurriculum = array_values(array_filter($curriculum, function($entry) use ($departmentId) {
            return in_array($departmentId, $entry['course']['department_ids'] ?? [], true);
        }));

        if (empty($filteredCurriculum)) {
            throw new CurriculumImportException('No courses found for the specified department in the uploaded file.', 422);
        }

        try {
            return DB::transaction(fn () => $this->runImport($filteredCurriculum, $strategy));
        } catch (CurriculumImportException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::error('Curriculum department import failed and was rolled back', [
                'department_id' => $departmentId,
                'strategy' => $strategy,
                'error' => $exception->getMessage(),
                'exception' => $exception,
            ]);

            throw new CurriculumImportException(
                'The import failed and nothing was saved: '.$exception->getMessage(),
                500,
                $exception
            );
        }
    }

    private function runImport(array $curriculum, string $strategy): array
    {
        $created = self::emptyCounts();
        $updated = self::emptyCounts();
        $skipped = self::emptyCounts();

        $knownDepartments = $this->departmentIds();
        $knownRegions = $this->regionIds();
        $usedSlugs = $this->usedSlugs();
        
        // Handle department creation/identification
        $curriculum = $this->ensureDepartmentsExist($curriculum);
        
        $index = $strategy === 'create' ? null : $this->buildExistingIndex();

        $subtopicBuffer = [];
        $now = now();

        foreach ($curriculum as $entry) {
            $courseNode = $entry['course'];
            $existingCourse = $index !== null ? $this->matchCourse($index, $courseNode) : null;

            if ($existingCourse !== null && $strategy === 'skip') {
                $course = $existingCourse;
                $skipped['courses'] += 1;
            } elseif ($existingCourse !== null) {
                $course = $this->applyCourseUpdate($existingCourse, $courseNode, $knownDepartments, $knownRegions);
                $updated['courses'] += 1;
            } else {
                $course = $this->createCourse($courseNode, $knownDepartments, $knownRegions, $usedSlugs);
                $created['courses'] += 1;
            }

            if ($index !== null) {
                $this->rememberCourse($index, $course, $courseNode);
            }

            foreach ($entry['chapters'] ?? [] as $chapterNode) {
                $existingChapter = $index !== null ? $this->matchChapter($index, (int) $course->id, $chapterNode) : null;

                if ($existingChapter !== null && $strategy === 'skip') {
                    $chapter = $existingChapter;
                    $skipped['chapters'] += 1;
                } elseif ($existingChapter !== null) {
                    $chapter = $this->applyChapterUpdate($existingChapter, $chapterNode);
                    $updated['chapters'] += 1;
                } else {
                    $chapter = $this->createChapter((int) $course->id, $chapterNode);
                    $created['chapters'] += 1;
                }

                if ($index !== null) {
                    $this->rememberChapter($index, (int) $course->id, $chapter, $chapterNode);
                }

                foreach ($chapterNode['topics'] ?? [] as $topicNode) {
                    $existingTopic = $index !== null ? $this->matchTopic($index, (int) $chapter->id, $topicNode) : null;

                    if ($existingTopic !== null && $strategy === 'skip') {
                        $topic = $existingTopic;
                        $skipped['topics'] += 1;
                    } elseif ($existingTopic !== null) {
                        $topic = $this->applyTopicUpdate($existingTopic, $topicNode);
                        $updated['topics'] += 1;
                    } else {
                        $topic = $this->createTopic((int) $chapter->id, $topicNode);
                        $created['topics'] += 1;
                    }

                    if ($index !== null) {
                        $this->rememberTopic($index, (int) $chapter->id, $topic, $topicNode);
                    }

                    foreach ($topicNode['subtopics'] ?? [] as $subtopicNode) {
                        $existingSubtopic = $index !== null ? $this->matchSubtopic($index, (int) $topic->id, $subtopicNode) : null;

                        if ($existingSubtopic !== null && $strategy === 'skip') {
                            $skipped['subtopics'] += 1;

                            continue;
                        }

                        if ($existingSubtopic !== null) {
                            $this->applySubtopicUpdate($existingSubtopic, $subtopicNode);
                            $updated['subtopics'] += 1;

                            continue;
                        }

                        $subtopicBuffer[] = $this->subtopicRow((int) $topic->id, $subtopicNode, $now);
                        $created['subtopics'] += 1;

                        if (count($subtopicBuffer) >= self::INSERT_CHUNK) {
                            $this->flushSubtopics($subtopicBuffer);
                        }
                    }
                }
            }
        }

        $this->flushSubtopics($subtopicBuffer);

        return [
            'success' => true,
            'strategy' => $strategy,
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
        ];
    }

    private function buildExistingIndex(): array
    {
        $index = [
            'courses_by_code' => [],
            'courses_by_name' => [],
            'chapters' => [],
            'topics' => [],
            'subtopics' => [],
        ];

        foreach (Course::query()->get() as $course) {
            $code = $this->normalise($course->code);
            $name = $this->normalise($course->name);

            if ($code !== '' && !isset($index['courses_by_code'][$code])) {
                $index['courses_by_code'][$code] = $course;
            }

            if ($name !== '' && !isset($index['courses_by_name'][$name])) {
                $index['courses_by_name'][$name] = $course;
            }
        }

        foreach (Chapter::query()->get() as $chapter) {
            $key = (int) $chapter->course_id.'|'.$this->normalise($chapter->name ?: $chapter->title);

            if (!isset($index['chapters'][$key])) {
                $index['chapters'][$key] = $chapter;
            }
        }

        foreach (Topic::query()->get() as $topic) {
            $key = (int) $topic->chapter_id.'|'.$this->normalise($topic->topic_name);

            if (!isset($index['topics'][$key])) {
                $index['topics'][$key] = $topic;
            }
        }

        foreach (SubTopic::query()->get() as $subtopic) {
            $key = (int) $subtopic->topic_id.'|'.$this->normalise($subtopic->name ?: $subtopic->title);

            if (!isset($index['subtopics'][$key])) {
                $index['subtopics'][$key] = $subtopic;
            }
        }

        return $index;
    }

    private function matchCourse(array $index, array $node): ?Course
    {
        $code = $this->normalise($node['code'] ?? null);

        if ($code !== '' && isset($index['courses_by_code'][$code])) {
            return $index['courses_by_code'][$code];
        }

        $name = $this->normalise($node['name'] ?? null);

        if ($name !== '' && isset($index['courses_by_name'][$name])) {
            return $index['courses_by_name'][$name];
        }

        return null;
    }

    private function matchChapter(array $index, int $courseId, array $node): ?Chapter
    {
        $name = $this->normalise($node['name'] ?? null);

        return $name === '' ? null : ($index['chapters'][$courseId.'|'.$name] ?? null);
    }

    private function matchTopic(array $index, int $chapterId, array $node): ?Topic
    {
        $name = $this->normalise($node['name'] ?? null);

        return $name === '' ? null : ($index['topics'][$chapterId.'|'.$name] ?? null);
    }

    private function matchSubtopic(array $index, int $topicId, array $node): ?SubTopic
    {
        $name = $this->normalise($node['name'] ?? $node['title'] ?? null);

        return $name === '' ? null : ($index['subtopics'][$topicId.'|'.$name] ?? null);
    }

    private function rememberCourse(array &$index, Course $course, array $node): void
    {
        $code = $this->normalise($node['code'] ?? null);
        $name = $this->normalise($node['name'] ?? null);

        if ($code !== '') {
            $index['courses_by_code'][$code] ??= $course;
        }

        if ($name !== '') {
            $index['courses_by_name'][$name] ??= $course;
        }
    }

    private function rememberChapter(array &$index, int $courseId, Chapter $chapter, array $node): void
    {
        $name = $this->normalise($node['name'] ?? null);

        if ($name !== '') {
            $index['chapters'][$courseId.'|'.$name] ??= $chapter;
        }
    }

    private function rememberTopic(array &$index, int $chapterId, Topic $topic, array $node): void
    {
        $name = $this->normalise($node['name'] ?? null);

        if ($name !== '') {
            $index['topics'][$chapterId.'|'.$name] ??= $topic;
        }
    }

    private function createCourse(array $node, array $knownDepartments, array $knownRegions, array &$usedSlugs): Course
    {
        $name = trim((string) $node['name']);
        $code = trim((string) ($node['code'] ?? ''));

        $course = new Course();
        $course->code = $code !== '' ? $code : $this->deriveCode($name);
        $course->name = $name;
        $course->slug = $this->uniqueSlug($node['slug'] ?? $name, $usedSlugs);
        $course->description = $node['description'] ?? null;
        $course->credit_hours = isset($node['credit_hours']) ? (int) $node['credit_hours'] : 0;
        $course->is_active = $node['is_active'] ?? true;
        $course->sort_order = (int) ($node['order_index'] ?? 0);
        $course->region_id = $this->validRegionId($node['region_id'] ?? null, $knownRegions);
        $course->save();

        $this->syncDepartments($course, $node, $knownDepartments);

        return $course;
    }

    private function applyCourseUpdate(Course $course, array $node, array $knownDepartments, array $knownRegions): Course
    {
        if (array_key_exists('name', $node)) {
            $course->name = trim((string) $node['name']);
        }

        if (array_key_exists('code', $node) && trim((string) $node['code']) !== '') {
            $course->code = trim((string) $node['code']);
        }

        if (array_key_exists('description', $node)) {
            $course->description = $node['description'];
        }

        if (isset($node['credit_hours'])) {
            $course->credit_hours = (int) $node['credit_hours'];
        }

        if (array_key_exists('is_active', $node)) {
            $course->is_active = (bool) $node['is_active'];
        }

        if (array_key_exists('order_index', $node)) {
            $course->sort_order = (int) $node['order_index'];
        }

        if (array_key_exists('region_id', $node)) {
            $course->region_id = $this->validRegionId($node['region_id'], $knownRegions);
        }

        $course->save();

        if (array_key_exists('department_ids', $node)) {
            $this->syncDepartments($course, $node, $knownDepartments);
        }

        return $course;
    }

    private function syncDepartments(Course $course, array $node, array $knownDepartments): void
    {
        if (!array_key_exists('department_ids', $node) || !is_array($node['department_ids'])) {
            return;
        }

        $ids = [];

        foreach ($node['department_ids'] as $departmentId) {
            if ($this->isInteger($departmentId) && in_array((int) $departmentId, $knownDepartments, true)) {
                $ids[] = (int) $departmentId;
            }
        }

        if ($ids !== []) {
            $course->departments()->sync($ids);
        }
    }

    private function createChapter(int $courseId, array $node): Chapter
    {
        $chapter = new Chapter();
        $chapter->course_id = $courseId;
        $chapter->name = trim((string) $node['name']);
        $chapter->order_index = (int) ($node['order_index'] ?? 0);
        $chapter->sort_order = (int) ($node['order_index'] ?? 0);
        $chapter->description = $node['description'] ?? null;
        $chapter->is_active = $node['is_active'] ?? true;

        if (array_key_exists('title', $node) && $node['title'] !== null) {
            $chapter->title = trim((string) $node['title']);
        }

        if (!empty($node['learning_objectives'])) {
            $chapter->learning_objectives = array_values($node['learning_objectives']);
        }

        $chapter->save();

        return $chapter;
    }

    private function applyChapterUpdate(Chapter $chapter, array $node): Chapter
    {
        if (array_key_exists('name', $node)) {
            $chapter->name = trim((string) $node['name']);
        }

        if (array_key_exists('order_index', $node)) {
            $chapter->order_index = (int) $node['order_index'];
            $chapter->sort_order = (int) $node['order_index'];
        }

        if (array_key_exists('description', $node)) {
            $chapter->description = $node['description'];
        }

        if (array_key_exists('is_active', $node)) {
            $chapter->is_active = (bool) $node['is_active'];
        }

        if (array_key_exists('title', $node)) {
            $chapter->title = $node['title'] !== null ? trim((string) $node['title']) : null;
        }

        if (array_key_exists('learning_objectives', $node)) {
            $objectives = $node['learning_objectives'];
            $chapter->learning_objectives = is_array($objectives) && $objectives !== [] ? array_values($objectives) : null;
        }

        $chapter->save();

        return $chapter;
    }

    private function createTopic(int $chapterId, array $node): Topic
    {
        $topic = new Topic();
        $topic->chapter_id = $chapterId;
        $topic->topic_name = trim((string) $node['name']);
        $topic->order_index = (int) ($node['order_index'] ?? 0);
        $topic->description = $node['description'] ?? null;
        $topic->is_active = $node['is_active'] ?? true;

        if (!empty($node['learning_objectives'])) {
            $topic->learning_objectives = array_values($node['learning_objectives']);
        }

        $topic->save();

        return $topic;
    }

    private function applyTopicUpdate(Topic $topic, array $node): Topic
    {
        if (array_key_exists('name', $node)) {
            $topic->topic_name = trim((string) $node['name']);
        }

        if (array_key_exists('order_index', $node)) {
            $topic->order_index = (int) $node['order_index'];
        }

        if (array_key_exists('description', $node)) {
            $topic->description = $node['description'];
        }

        if (array_key_exists('is_active', $node)) {
            $topic->is_active = (bool) $node['is_active'];
        }

        if (array_key_exists('learning_objectives', $node)) {
            $objectives = $node['learning_objectives'];
            $topic->learning_objectives = is_array($objectives) && $objectives !== [] ? array_values($objectives) : null;
        }

        $topic->save();

        return $topic;
    }

    private function applySubtopicUpdate(SubTopic $subtopic, array $node): SubTopic
    {
        if (array_key_exists('name', $node)) {
            $subtopic->name = trim((string) $node['name']);
        }

        if (array_key_exists('title', $node)) {
            $subtopic->title = $node['title'] !== null ? trim((string) $node['title']) : null;
        }

        if (array_key_exists('description', $node)) {
            $subtopic->description = $node['description'];
        }

        if (array_key_exists('content', $node)) {
            $subtopic->content = $node['content'];
        }

        if (array_key_exists('order_index', $node)) {
            $subtopic->sort_order = (int) $node['order_index'];
        }

        if (array_key_exists('is_active', $node)) {
            $subtopic->is_active = (bool) $node['is_active'];
        }

        if (array_key_exists('has_visualization', $node) && $node['has_visualization'] !== null) {
            $subtopic->has_visualization = (bool) $node['has_visualization'];
        }

        if (array_key_exists('visualization_type', $node)) {
            $subtopic->visualization_type = $node['visualization_type'];
        }

        if (array_key_exists('visualization_config', $node)) {
            $subtopic->visualization_config = $node['visualization_config'];
        }

        $subtopic->save();

        return $subtopic;
    }

    private function subtopicRow(int $topicId, array $node, mixed $now): array
    {
        $visualizationConfig = $node['visualization_config'] ?? null;
        $hasVisualization = array_key_exists('has_visualization', $node) && $node['has_visualization'] !== null
            ? (bool) $node['has_visualization']
            : $visualizationConfig !== null;

        return [
            'topic_id' => $topicId,
            'name' => trim((string) ($node['name'] ?? $node['title'])),
            'title' => array_key_exists('title', $node) && $node['title'] !== null ? trim((string) $node['title']) : null,
            'description' => $node['description'] ?? null,
            'content' => $node['content'] ?? null,
            'sort_order' => (int) ($node['order_index'] ?? 0),
            'is_active' => $node['is_active'] ?? true,
            'has_visualization' => $hasVisualization,
            'visualization_type' => $node['visualization_type'] ?? null,
            'visualization_config' => $visualizationConfig !== null ? json_encode($visualizationConfig) : null,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    private function flushSubtopics(array &$buffer): void
    {
        if ($buffer === []) {
            return;
        }

        foreach (array_chunk($buffer, self::INSERT_CHUNK) as $chunk) {
            SubTopic::insert($chunk);
        }

        $buffer = [];
    }

    // ---------------------------------------------------------------------
    // Small helpers
    // ---------------------------------------------------------------------


    private function ensureDepartmentsExist(array $curriculum): array
    {
        foreach ($curriculum as &$entry) {
            if (isset($entry['department'])) {
                $deptData = $entry['department'];
                $dept = Department::firstOrCreate(
                    ['name' => $deptData['name']],
                    ['abbreviation' => $deptData['abbreviation'] ?? null, 'description' => $deptData['description'] ?? null]
                );
                
                // Add this ID to the course's department_ids if missing
                if (isset($entry['course'])) {
                    $entry['course']['department_ids'] = array_unique(
                        array_merge($entry['course']['department_ids'] ?? [], [$dept->id])
                    );
                }
            }
        }
        $this->departmentIdCache = null; // Reset cache
        return $curriculum;
    }

    private function departmentIds(): array
    {
        if ($this->departmentIdCache !== null) {
            return $this->departmentIdCache;
        }

        try {
            $this->departmentIdCache = Department::query()->pluck('id')->map(fn ($id) => (int) $id)->all();
        } catch (Throwable $exception) {
            Log::warning('Curriculum transfer: departments could not be read: '.$exception->getMessage());
            $this->departmentIdCache = [];
        }

        return $this->departmentIdCache;
    }

    private function regionIds(): array
    {
        if ($this->regionIdCache !== null) {
            return $this->regionIdCache;
        }

        try {
            $this->regionIdCache = Region::query()->pluck('id')->map(fn ($id) => (int) $id)->all();
        } catch (Throwable $exception) {
            Log::warning('Curriculum transfer: regions could not be read: '.$exception->getMessage());
            $this->regionIdCache = [];
        }

        return $this->regionIdCache;
    }

    private function validRegionId(mixed $regionId, array $knownRegions): ?int
    {
        if (!$this->isInteger($regionId)) {
            return null;
        }

        return in_array((int) $regionId, $knownRegions, true) ? (int) $regionId : null;
    }

    private function usedSlugs(): array
    {
        $used = [];

        foreach (Course::query()->pluck('slug') as $slug) {
            if (is_string($slug) && $slug !== '') {
                $used[Str::lower($slug)] = true;
            }
        }

        return $used;
    }

    private function uniqueSlug(mixed $source, array &$used): string
    {
        $base = Str::slug((string) $source);

        if ($base === '') {
            $base = Str::lower(Str::random(10));
        }

        $base = mb_substr($base, 0, self::MAX_NAME_LENGTH);
        $slug = $base;
        $suffix = 2;

        while (isset($used[$slug])) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        $used[$slug] = true;

        return $slug;
    }

    private function deriveCode(string $name): string
    {
        $code = Str::upper(Str::slug($name, '-'));

        if ($code === '') {
            $code = 'COURSE-'.Str::upper(Str::random(6));
        }

        return mb_substr($code, 0, self::MAX_CODE_LENGTH);
    }

    private function normalise(mixed $value): string
    {
        if (!is_string($value) && !is_numeric($value)) {
            return '';
        }

        $value = preg_replace('/\s+/u', ' ', trim((string) $value)) ?? '';

        return mb_strtolower($value);
    }

    private function isInteger(mixed $value): bool
    {
        if (is_int($value)) {
            return true;
        }

        if (is_string($value) && preg_match('/^-?\d+$/', $value) === 1) {
            return true;
        }

        return false;
    }

    private function push(array &$bucket, string $path, string $message): void
    {
        if (count($bucket) >= self::MAX_MESSAGES) {
            return;
        }

        $bucket[] = ['path' => $path, 'message' => $message];
    }

    private function makeReport(bool $valid, ?string $schemaVersion, array $totals, array $errors, array $warnings, array $duplicates): array
    {
        if (count($errors) >= self::MAX_MESSAGES) {
            $errors[] = ['path' => '$', 'message' => 'Showing the first '.self::MAX_MESSAGES.' errors only.'];
        }

        if (count($warnings) >= self::MAX_MESSAGES) {
            $warnings[] = ['path' => '$', 'message' => 'Showing the first '.self::MAX_MESSAGES.' warnings only.'];
        }

        return [
            'valid' => $valid,
            'schema_version' => $schemaVersion,
            'totals' => $totals,
            'errors' => $errors,
            'warnings' => $warnings,
            'duplicates' => $duplicates,
        ];
    }

    private static function emptyCounts(): array
    {
        return ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0];
    }
}
