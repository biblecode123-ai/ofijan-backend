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
 * Validates and imports department-based curriculum JSON documents.
 *
 * All operations are scoped strictly to a target department.
 * Validation never mutates state; import executes inside an atomic database transaction.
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

    private array $counts = [
        'created' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
        'updated' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
        'skipped' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
    ];

    /**
     * Validate the curriculum JSON structure, department existence, and detect duplicates.
     *
     * @return array{valid: bool, schema_version: string|null, department: array|null, target_department: array|null, totals: array, errors: array, warnings: array, duplicates: array}
     */
    public function validate(array $payload, ?int $targetDepartmentId = null): array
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
            $errors[] = $this->error('schema_version', 'Unsupported schema version "' . $version . '". Supported: '
                . implode(', ', CurriculumExportService::SUPPORTED_VERSIONS) . '.');
        }

        $type = $payload['type'] ?? null;
        $validTypes = [
            CurriculumExportService::TYPE_DEPARTMENT,
            CurriculumExportService::TYPE_BUNDLE,
            CurriculumExportService::TYPE_LEGACY,
        ];
        if (! in_array($type, $validTypes, true)) {
            $errors[] = $this->error('type', 'Unsupported document type "' . $type . '".');
        }

        // Normalize courses into a standardized department-course list
        $departmentEntries = $this->extractDepartmentEntries($payload);
        if (empty($departmentEntries)) {
            $errors[] = $this->error('curriculum', 'The file contains no department curriculum or courses.');
            return $this->report($version, null, null, $totals, $errors, $warnings, $duplicates);
        }

        $fileDepartment = $departmentEntries[0]['department'] ?? null;
        $resolvedTargetDept = $this->resolveDepartment($targetDepartmentId, $fileDepartment);

        if ($resolvedTargetDept === null) {
            $deptName = $fileDepartment['name'] ?? 'Unknown';
            $errors[] = $this->error('department', "Target department '{$deptName}' does not exist. Please select an existing department to map into.");
        }

        // If target department is resolved, build duplicate index specifically for this department
        if ($resolvedTargetDept !== null) {
            $this->buildDepartmentIndex($resolvedTargetDept->id);
        }

        foreach ($departmentEntries as $deptIndex => $deptEntry) {
            $courses = $deptEntry['courses'] ?? [];
            if (! is_array($courses) || empty($courses)) {
                $warnings[] = $this->error("departments[{$deptIndex}].courses", 'This department has no courses listed.');
                continue;
            }

            if (count($courses) > self::MAX_COURSES) {
                $errors[] = $this->error("departments[{$deptIndex}].courses", 'The department contains more than ' . self::MAX_COURSES . ' courses.');
            }

            $seenCourseNames = [];
            $seenCourseCodes = [];

            foreach ($courses as $courseIndex => $courseData) {
                $base = "departments[{$deptIndex}].courses[{$courseIndex}]";

                if (! is_array($courseData)) {
                    $errors[] = $this->error($base, 'Each course entry must be an object.');
                    continue;
                }

                $courseName = $this->text($courseData['name'] ?? null);
                $courseCode = $this->text($courseData['code'] ?? null);
                $courseMatch = null;

                if ($courseName === null) {
                    $errors[] = $this->error("{$base}.name", 'The course name is required.');
                } elseif (mb_strlen($courseName) > 255) {
                    $errors[] = $this->error("{$base}.name", 'The course name may not be greater than 255 characters.');
                } elseif (isset($seenCourseNames[$this->key($courseName)])) {
                    $warnings[] = $this->error("{$base}.name", "Duplicate course name '{$courseName}' inside the imported file.");
                }

                if ($courseName !== null) {
                    $seenCourseNames[$this->key($courseName)] = true;
                }

                if ($courseCode !== null) {
                    if (mb_strlen($courseCode) > 50) {
                        $errors[] = $this->error("{$base}.code", 'The course code may not be greater than 50 characters.');
                    } elseif (isset($seenCourseCodes[$this->key($courseCode)])) {
                        $warnings[] = $this->error("{$base}.code", "Duplicate course code '{$courseCode}' inside the imported file.");
                    }
                    $seenCourseCodes[$this->key($courseCode)] = true;
                }

                if (($courseData['credit_hours'] ?? null) !== null && ! is_numeric($courseData['credit_hours'])) {
                    $errors[] = $this->error("{$base}.credit_hours", 'The credit hours must be a number.');
                }

                $totals['courses']++;
                $nodes++;

                if ($resolvedTargetDept !== null && ($courseCode !== null || $courseName !== null)) {
                    $courseMatch = $this->matchCourse($courseCode, $courseName);
                    if ($courseMatch !== null) {
                        $duplicates[] = $this->duplicate($base, 'course', $courseName ?: $courseCode, $courseMatch);
                    }
                }

                $chapters = $courseData['chapters'] ?? [];
                if (! is_array($chapters)) {
                    $errors[] = $this->error("{$base}.chapters", 'The chapters field must be an array.');
                    continue;
                }

                if (empty($chapters)) {
                    $warnings[] = $this->error("{$base}.chapters", "Course '{$courseName}' has no chapters.");
                }

                $seenChapters = [];

                foreach ($chapters as $chapterIndex => $chapterData) {
                    $chapterBase = "{$base}.chapters[{$chapterIndex}]";

                    if (! is_array($chapterData)) {
                        $errors[] = $this->error($chapterBase, 'Each chapter must be an object.');
                        continue;
                    }

                    $chapterName = $this->text($chapterData['name'] ?? $chapterData['title'] ?? null);
                    if ($chapterName === null) {
                        $errors[] = $this->error("{$chapterBase}.name", 'The chapter name is required.');
                    } elseif (mb_strlen($chapterName) > 255) {
                        $errors[] = $this->error("{$chapterBase}.name", 'The chapter name may not be greater than 255 characters.');
                    } elseif (isset($seenChapters[$this->key($chapterName)])) {
                        $warnings[] = $this->error($chapterBase, "Duplicate chapter name '{$chapterName}' inside course.");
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

                    $topics = $chapterData['topics'] ?? [];
                    if (! is_array($topics)) {
                        $errors[] = $this->error("{$chapterBase}.topics", 'The topics field must be an array.');
                        continue;
                    }

                    $seenTopics = [];

                    foreach ($topics as $topicIndex => $topicData) {
                        $topicBase = "{$chapterBase}.topics[{$topicIndex}]";

                        if (! is_array($topicData)) {
                            $errors[] = $this->error($topicBase, 'Each topic must be an object.');
                            continue;
                        }

                        $topicName = $this->text($topicData['name'] ?? $topicData['topic_name'] ?? null);
                        if ($topicName === null) {
                            $errors[] = $this->error("{$topicBase}.name", 'The topic name is required.');
                        } elseif (mb_strlen($topicName) > 255) {
                            $errors[] = $this->error("{$topicBase}.name", 'The topic name may not be greater than 255 characters.');
                        } elseif (isset($seenTopics[$this->key($topicName)])) {
                            $warnings[] = $this->error($topicBase, "Duplicate topic name '{$topicName}' inside chapter.");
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

                        $subtopics = $topicData['subtopics'] ?? [];
                        if (! is_array($subtopics)) {
                            $errors[] = $this->error("{$topicBase}.subtopics", 'The subtopics field must be an array.');
                            continue;
                        }

                        $seenSubtopics = [];

                        foreach ($subtopics as $subtopicIndex => $subtopicData) {
                            $subtopicBase = "{$topicBase}.subtopics[{$subtopicIndex}]";

                            if (! is_array($subtopicData)) {
                                $errors[] = $this->error($subtopicBase, 'Each subtopic must be an object.');
                                continue;
                            }

                            $subtopicName = $this->text($subtopicData['name'] ?? $subtopicData['title'] ?? null);
                            if ($subtopicName === null) {
                                $errors[] = $this->error("{$subtopicBase}.name", 'The subtopic name is required.');
                            } elseif (mb_strlen($subtopicName) > 255) {
                                $errors[] = $this->error("{$subtopicBase}.name", 'The subtopic name may not be greater than 255 characters.');
                            } elseif (isset($seenSubtopics[$this->key($subtopicName)])) {
                                $warnings[] = $this->error($subtopicBase, "Duplicate subtopic name '{$subtopicName}' inside topic.");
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
        }

        if ($nodes > self::MAX_NODES) {
            $errors[] = $this->error('curriculum', 'The file contains more than ' . self::MAX_NODES . ' curriculum records.');
        }

        $targetDeptArray = $resolvedTargetDept ? [
            'id' => $resolvedTargetDept->id,
            'name' => $resolvedTargetDept->name,
            'abbreviation' => $resolvedTargetDept->abbreviation,
        ] : null;

        return $this->report($version, $fileDepartment, $targetDeptArray, $totals, $errors, $warnings, $duplicates);
    }

    /**
     * Atomically imports the curriculum into the target department.
     *
     * @return array{strategy: string, department: array, created: array, updated: array, skipped: array}
     */
    public function import(array $payload, string $strategy = 'create', ?int $targetDepartmentId = null): array
    {
        if (! in_array($strategy, self::STRATEGIES, true)) {
            throw new InvalidArgumentException('Unsupported import strategy "' . $strategy . '".');
        }

        return DB::transaction(function () use ($payload, $strategy, $targetDepartmentId) {
            $departmentEntries = $this->extractDepartmentEntries($payload);
            if (empty($departmentEntries)) {
                throw new InvalidArgumentException('The file contains no department curriculum records to import.');
            }

            $firstDept = $departmentEntries[0]['department'] ?? null;
            $targetDepartment = $this->resolveDepartment($targetDepartmentId, $firstDept);

            if ($targetDepartment === null) {
                throw new InvalidArgumentException('Target department could not be resolved. Please specify an existing department.');
            }

            $this->buildDepartmentIndex($targetDepartment->id);
            $this->resetCounts();

            foreach ($departmentEntries as $deptEntry) {
                // If importing a bundle and no explicit target department was set, resolve per department in bundle
                $deptToUse = ($targetDepartmentId !== null)
                    ? $targetDepartment
                    : ($this->resolveDepartment(null, $deptEntry['department'] ?? null) ?? $targetDepartment);

                if ($deptToUse->id !== $targetDepartment->id) {
                    $this->buildDepartmentIndex($deptToUse->id);
                }

                foreach ((array) ($deptEntry['courses'] ?? []) as $courseIndex => $courseData) {
                    if (! is_array($courseData)) {
                        continue;
                    }

                    $courseName = $this->text($courseData['name'] ?? null);
                    if ($courseName === null) {
                        continue;
                    }

                    $courseCode = $this->text($courseData['code'] ?? null);
                    $courseMatch = $this->matchCourse($courseCode, $courseName);

                    $course = $this->persistCourse(
                        $courseMatch,
                        $this->courseAttributes($courseData),
                        $deptToUse->id,
                        $strategy
                    );

                    if ($course === null) {
                        continue;
                    }

                    // Ensure course is attached to department in pivot table
                    $course->departments()->syncWithoutDetaching([$deptToUse->id]);

                    foreach ((array) ($courseData['chapters'] ?? []) as $chapterIndex => $chapterData) {
                        if (! is_array($chapterData)) {
                            continue;
                        }

                        $chapterName = $this->text($chapterData['name'] ?? $chapterData['title'] ?? null);
                        if ($chapterName === null) {
                            continue;
                        }

                        $chapterMatch = $this->matchChapter($course->id, $chapterName);

                        $chapter = $this->persistChapter(
                            $chapterMatch,
                            $this->chapterAttributes($course->id, $chapterData, $chapterName, (int) $chapterIndex),
                            $chapterName,
                            $strategy
                        );

                        if ($chapter === null) {
                            continue;
                        }

                        foreach ((array) ($chapterData['topics'] ?? []) as $topicIndex => $topicData) {
                            if (! is_array($topicData)) {
                                continue;
                            }

                            $topicName = $this->text($topicData['name'] ?? $topicData['topic_name'] ?? null);
                            if ($topicName === null) {
                                continue;
                            }

                            $topicMatch = $this->matchTopic($chapter->id, $topicName);

                            $topic = $this->persistTopic(
                                $topicMatch,
                                $this->topicAttributes($chapter->id, $topicData, $topicName, (int) $topicIndex),
                                $topicName,
                                $strategy
                            );

                            if ($topic === null) {
                                continue;
                            }

                            foreach ((array) ($topicData['subtopics'] ?? []) as $subtopicIndex => $subtopicData) {
                                if (! is_array($subtopicData)) {
                                    continue;
                                }

                                $subtopicName = $this->text($subtopicData['name'] ?? $subtopicData['title'] ?? null);
                                if ($subtopicName === null) {
                                    continue;
                                }

                                $subtopicMatch = $this->matchSubtopic($topic->id, $subtopicName);

                                $this->persistSubtopic(
                                    $subtopicMatch,
                                    $this->subtopicAttributes($topic->id, $subtopicData, $subtopicName, (int) $subtopicIndex),
                                    $subtopicName,
                                    $strategy
                                );
                            }
                        }
                    }
                }
            }

            return [
                'strategy' => $strategy,
                'department' => [
                    'id' => $targetDepartment->id,
                    'name' => $targetDepartment->name,
                    'abbreviation' => $targetDepartment->abbreviation,
                ],
                'created' => $this->counts['created'],
                'updated' => $this->counts['updated'],
                'skipped' => $this->counts['skipped'],
            ];
        });
    }

    private function resolveDepartment(?int $targetDepartmentId, ?array $fileDepartment): ?Department
    {
        if ($targetDepartmentId !== null && $targetDepartmentId > 0) {
            return Department::query()->find($targetDepartmentId);
        }

        if ($fileDepartment === null) {
            return null;
        }

        if (! empty($fileDepartment['id'])) {
            $dept = Department::query()->find((int) $fileDepartment['id']);
            if ($dept !== null) {
                return $dept;
            }
        }

        if (! empty($fileDepartment['name'])) {
            $dept = Department::query()->where('name', trim($fileDepartment['name']))->first();
            if ($dept !== null) {
                return $dept;
            }
        }

        if (! empty($fileDepartment['abbreviation'])) {
            $dept = Department::query()->where('abbreviation', trim($fileDepartment['abbreviation']))->first();
            if ($dept !== null) {
                return $dept;
            }
        }

        return null;
    }

    /**
     * Extracts uniform department -> courses arrays from any supported schema variant.
     */
    private function extractDepartmentEntries(array $payload): array
    {
        $type = $payload['type'] ?? null;

        if ($type === CurriculumExportService::TYPE_DEPARTMENT || isset($payload['department'])) {
            return [[
                'department' => $payload['department'] ?? null,
                'courses' => $payload['courses'] ?? [],
            ]];
        }

        if ($type === CurriculumExportService::TYPE_BUNDLE || isset($payload['departments'])) {
            $result = [];
            foreach ((array) ($payload['departments'] ?? []) as $entry) {
                if (is_array($entry)) {
                    $result[] = [
                        'department' => $entry['department'] ?? null,
                        'courses' => $entry['courses'] ?? [],
                    ];
                }
            }
            return $result;
        }

        // Legacy format: type 'ofijan_curriculum' with 'curriculum: [{ department, course, chapters }]'
        if (isset($payload['curriculum']) && is_array($payload['curriculum'])) {
            $groupedByDept = [];
            foreach ($payload['curriculum'] as $entry) {
                if (! is_array($entry) || ! isset($entry['course'])) {
                    continue;
                }
                $deptName = $entry['department']['name'] ?? 'General';
                $course = $entry['course'];
                $course['chapters'] = $entry['chapters'] ?? [];
                $groupedByDept[$deptName]['department'] = $entry['department'] ?? null;
                $groupedByDept[$deptName]['courses'][] = $course;
            }
            return array_values($groupedByDept);
        }

        return [];
    }

    private function persistCourse(?array $match, array $attributes, int $departmentId, string $strategy): ?Course
    {
        if ($match !== null && $strategy === 'skip') {
            $this->counts['skipped']['courses']++;
            return Course::query()->find($match['id']);
        }

        if ($match !== null && $strategy === 'update') {
            $course = Course::query()->find($match['id']);
            if ($course !== null) {
                $course->fill($attributes)->save();
                $this->counts['updated']['courses']++;
                return $course;
            }
        }

        $course = Course::query()->create($attributes);
        $this->registerCourse($course->id, $course->code, $course->name);
        $this->counts['created']['courses']++;
        return $course;
    }

    private function persistChapter(?array $match, array $attributes, string $name, string $strategy): ?Chapter
    {
        if ($match !== null && $strategy === 'skip') {
            $this->counts['skipped']['chapters']++;
            return Chapter::query()->find($match['id']);
        }

        if ($match !== null && $strategy === 'update') {
            $chapter = Chapter::query()->find($match['id']);
            if ($chapter !== null) {
                $chapter->fill($attributes)->save();
                $this->counts['updated']['chapters']++;
                return $chapter;
            }
        }

        $chapter = Chapter::query()->create($attributes);
        $this->registerChapter($chapter->course_id, $chapter->id, $name);
        $this->counts['created']['chapters']++;
        return $chapter;
    }

    private function persistTopic(?array $match, array $attributes, string $name, string $strategy): ?Topic
    {
        if ($match !== null && $strategy === 'skip') {
            $this->counts['skipped']['topics']++;
            return Topic::query()->find($match['id']);
        }

        if ($match !== null && $strategy === 'update') {
            $topic = Topic::query()->find($match['id']);
            if ($topic !== null) {
                $topic->fill($attributes)->save();
                $this->counts['updated']['topics']++;
                return $topic;
            }
        }

        $topic = Topic::query()->create($attributes);
        $this->registerTopic($topic->chapter_id, $topic->id, $name);
        $this->counts['created']['topics']++;
        return $topic;
    }

    private function persistSubtopic(?array $match, array $attributes, string $name, string $strategy): ?SubTopic
    {
        if ($match !== null && $strategy === 'skip') {
            $this->counts['skipped']['subtopics']++;
            return SubTopic::query()->find($match['id']);
        }

        if ($match !== null && $strategy === 'update') {
            $subtopic = SubTopic::query()->find($match['id']);
            if ($subtopic !== null) {
                $subtopic->fill($attributes)->save();
                $this->counts['updated']['subtopics']++;
                return $subtopic;
            }
        }

        $subtopic = SubTopic::query()->create($attributes);
        $this->registerSubtopic($subtopic->topic_id, $subtopic->id, $name);
        $this->counts['created']['subtopics']++;
        return $subtopic;
    }

    private function courseAttributes(array $data): array
    {
        $attributes = [
            'name' => $this->text($data['name'] ?? null),
            'code' => $this->text($data['code'] ?? null),
            'description' => $this->text($data['description'] ?? null),
            'credit_hours' => $this->integerOrNull($data['credit_hours'] ?? null),
            'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
        ];

        foreach (['ects', 'year_level', 'semester', 'category', 'lecture_hours', 'tutorial_hours', 'contact_hours', 'prerequisites', 'sort_order'] as $col) {
            if (array_key_exists($col, $data) && $this->hasColumn('courses', $col)) {
                $attributes[$col] = $data[$col];
            }
        }

        return $attributes;
    }

    private function chapterAttributes(int $courseId, array $data, string $name, int $position): array
    {
        $order = $this->integerOrNull($data['order_index'] ?? $data['sort_order'] ?? null) ?? ($position + 1);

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
        foreach (['source_number', 'source_label'] as $col) {
            if (array_key_exists($col, $data) && $this->hasColumn('chapters', $col)) {
                $attributes[$col] = $data[$col];
            }
        }

        return $attributes;
    }

    private function topicAttributes(int $chapterId, array $data, string $name, int $position): array
    {
        $order = $this->integerOrNull($data['order_index'] ?? $data['sort_order'] ?? null) ?? ($position + 1);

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
        $order = $this->integerOrNull($data['sort_order'] ?? $data['order_index'] ?? null) ?? ($position + 1);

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

    private function resetCounts(): void
    {
        $this->counts = [
            'created' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
            'updated' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
            'skipped' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
        ];
    }

    /**
     * Builds duplicate index scoped strictly to the courses of the given department.
     */
    private function buildDepartmentIndex(int $departmentId): void
    {
        $this->index = [
            'coursesByCode' => [],
            'coursesByName' => [],
            'chapters' => [],
            'topics' => [],
            'subtopics' => [],
        ];
        $this->resetCounts();

        $courses = Course::query()
            ->whereHas('departments', fn ($q) => $q->where('departments.id', $departmentId))
            ->with(['chapters.topics.subtopics'])
            ->get();

        foreach ($courses as $course) {
            $this->registerCourse($course->id, $course->code, $course->name);

            foreach ($course->chapters as $chapter) {
                $chapterName = $chapter->name ?: $chapter->getAttribute('title');
                $this->registerChapter($course->id, $chapter->id, $chapterName);

                foreach ($chapter->topics as $topic) {
                    $this->registerTopic($chapter->id, $topic->id, $topic->topic_name);

                    foreach ($topic->subtopics as $subtopic) {
                        $subtopicName = $subtopic->name ?: $subtopic->getAttribute('title');
                        $this->registerSubtopic($topic->id, $subtopic->id, $subtopicName);
                    }
                }
            }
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

    private function report($version, ?array $department, ?array $targetDepartment, array $totals, array $errors, array $warnings, array $duplicates): array
    {
        return [
            'valid' => empty($errors),
            'schema_version' => $version !== null && $version !== '' ? (string) $version : null,
            'department' => $department,
            'target_department' => $targetDepartment,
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
