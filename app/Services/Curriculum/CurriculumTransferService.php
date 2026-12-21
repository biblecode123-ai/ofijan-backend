<?php

namespace App\Services\Curriculum;

use App\Exceptions\CurriculumImportException;
use App\Models\Chapter;
use App\Models\College;
use App\Models\Course;
use App\Models\Department;
use App\Models\Region;
use App\Models\SubTopic;
use App\Models\Topic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

/**
 * JSON export / validation / transactional import for the
 * Course -> Chapter -> Topic -> Subtopic curriculum hierarchy.
 *
 * Supports Schema 1.0, Schema 2.0, and Ministry of Education Blueprint /
 * detailed instructional curriculum formats.
 *
 * Guaranteed Question Bank Protection:
 * Existing questions are never deleted, detached, or modified.
 * Matching records are updated in-place without changing primary keys.
 */
class CurriculumTransferService
{
    public const SCHEMA_TYPE = 'ofijan_curriculum';

    public const SCHEMA_VERSION = '1.0';

    /** Schema versions this importer accepts. */
    public const SUPPORTED_SCHEMA_VERSIONS = ['1.0', '2.0'];

    /** Import strategies, in the order the CMS presents them. */
    public const STRATEGIES = [
        'create',
        'create_only',
        'skip',
        'update',
        'update_existing',
        'preview',
        'preview_only',
    ];

    /** Hard cap on the JSON body accepted by the validate/import endpoints (10 MB). */
    public const MAX_PAYLOAD_BYTES = 10 * 1024 * 1024;

    /** Maximum number of messages returned per bucket, so a broken file cannot flood the client. */
    // Large departmental blueprints can legitimately produce hundreds of validation findings.
    // Keep the report bounded, but do not truncate common multi-course reports at 500 entries.
    private const MAX_MESSAGES = 5000;

    /** Subtopics are inserted in chunks to keep the query count low on large files. */
    private const INSERT_CHUNK = 500;

    private const MAX_NAME_LENGTH = 191;

    private const MAX_CODE_LENGTH = 191;

    private const MAX_CREDIT_HOURS = 30;

    private ?array $departmentIdCache = null;

    private ?array $regionIdCache = null;

    /** @var array<string, bool> table.column => exists */
    private array $columnCache = [];

    // ---------------------------------------------------------------------
    // Export
    // ---------------------------------------------------------------------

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
            $course = $query->find($courseId);
            if (! $course) {
                throw new CurriculumImportException("Course #{$courseId} does not exist.", 404);
            }
            $courses = collect([$course]);
        } elseif ($departmentId !== null) {
            $courses = $query->whereHas('departments', fn ($q) => $q->where('departments.id', $departmentId))
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
        } else {
            $courses = $query->orderBy('sort_order')->orderBy('name')->get();
        }

        $curriculum = $courses->map(fn (Course $course) => $this->serializeCourseEntry($course))->values()->all();

        $scope = ['type' => 'all'];
        if ($courseId !== null) {
            $scope = ['type' => 'course', 'course_id' => $courseId];
        } elseif ($departmentId !== null) {
            $scope = ['type' => 'department', 'department_id' => $departmentId];
        }

        $document = [
            'type' => self::SCHEMA_TYPE,
            'schema_version' => self::SCHEMA_VERSION,
            'exported_at' => now()->toIso8601String(),
            'scope' => $scope,
            'totals' => $this->countDocument($curriculum),
            'curriculum' => $curriculum,
        ];

        if ($department !== null) {
            $document['department'] = [
                'id' => (int) $department->id,
                'name' => $department->name,
                'code' => $department->abbreviation ?? '',
                'description' => $department->description ?? '',
            ];
        }

        return $document;
    }

    private function serializeCourseEntry(Course $course): array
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
    // Normalization & Payload Adaptation
    // ---------------------------------------------------------------------

    public function normalizePayload(mixed $payload, ?int $targetDepartmentId = null): array
    {
        if (!is_array($payload) || $payload === []) {
            return [
                'type' => self::SCHEMA_TYPE,
                'schema_version' => self::SCHEMA_VERSION,
                'detected_department' => null,
                'detected_curriculum' => null,
                'unsupported_fields' => [],
                'curriculum' => [],
                '_is_empty' => true,
            ];
        }

        $unsupported = $this->detectUnsupportedFields($payload);

        // 1. Resolve Department metadata
        $deptNode = $payload['department'] ?? null;
        $matchedDept = $this->resolveDepartmentMeta($deptNode, $targetDepartmentId);

        // 2. Resolve Curriculum / Degree / Program title
        $detectedCurriculum = null;
        if (isset($payload['curriculum_title']) && is_string($payload['curriculum_title'])) {
            $detectedCurriculum = trim($payload['curriculum_title']);
        } elseif (isset($payload['program']['name']) && is_string($payload['program']['name'])) {
            $detectedCurriculum = trim($payload['program']['name']);
        } elseif (isset($payload['document']['title']) && is_string($payload['document']['title'])) {
            $detectedCurriculum = trim($payload['document']['title']);
        } elseif (is_array($deptNode)) {
            $detectedCurriculum = $deptNode['curriculum_type']
                ?? $deptNode['degree_program']
                ?? $deptNode['program_level']
                ?? $deptNode['source_basis']
                ?? null;
        }

        // 3. Extract courses list from varying JSON shapes
        $rawEntries = [];

        if (isset($payload['curriculum']) && is_array($payload['curriculum']) && array_is_list($payload['curriculum'])) {
            // Schema 1.0 format
            $rawEntries = $payload['curriculum'];
        } elseif (isset($payload['courses']) && is_array($payload['courses']) && array_is_list($payload['courses'])) {
            // Schema 2.0 format
            foreach ($payload['courses'] as $c) {
                if (is_array($c)) {
                    $chapters = $c['chapters'] ?? [];
                    unset($c['chapters']);
                    $rawEntries[] = ['course' => $c, 'chapters' => $chapters];
                }
            }
        } elseif (is_array($deptNode)) {
            // Blueprint format with courses inside department
            $courseLists = [];
            if (!empty($deptNode['core_courses']) && is_array($deptNode['core_courses'])) {
                $courseLists[] = $deptNode['core_courses'];
            }
            if (!empty($deptNode['supporting_courses']) && is_array($deptNode['supporting_courses'])) {
                $courseLists[] = $deptNode['supporting_courses'];
            }
            if (!empty($deptNode['exit_exam_core_courses']) && is_array($deptNode['exit_exam_core_courses'])) {
                $courseLists[] = $deptNode['exit_exam_core_courses'];
            }
            if (!empty($deptNode['additional_supporting_courses']) && is_array($deptNode['additional_supporting_courses'])) {
                $courseLists[] = $deptNode['additional_supporting_courses'];
            }

            foreach ($courseLists as $list) {
                foreach ($list as $c) {
                    if (is_array($c)) {
                        $chapters = $c['chapters'] ?? [];
                        unset($c['chapters']);
                        $rawEntries[] = [
                            'course' => [
                                'code' => $c['course_code'] ?? $c['code'] ?? '',
                                'name' => $c['course_name'] ?? $c['name'] ?? '',
                                'credit_hours' => $c['credit_hours'] ?? null,
                                'description' => $c['description'] ?? ($c['course_category'] ?? null),
                                'order_index' => $c['order_index'] ?? 0,
                            ],
                            'chapters' => $chapters,
                        ];
                    }
                }
            }
        } elseif (array_is_list($payload)) {
            // Raw list of course entries
            foreach ($payload as $item) {
                if (is_array($item)) {
                    if (isset($item['course'])) {
                        $rawEntries[] = $item;
                    } elseif (isset($item['name']) || isset($item['course_name'])) {
                        $chapters = $item['chapters'] ?? [];
                        unset($item['chapters']);
                        $rawEntries[] = ['course' => $item, 'chapters' => $chapters];
                    }
                }
            }
        }

        // 4. Normalize course, chapter, topic, subtopic records
        $normalizedCurriculum = [];
        $deptIdToStamp = $matchedDept['id'] ?? $targetDepartmentId;

        foreach ($rawEntries as $cIdx => $entry) {
            if (!is_array($entry)) {
                $normalizedCurriculum[] = $entry;
                continue;
            }

            $rawCourse = $entry['course'] ?? $entry;
            if (!is_array($rawCourse)) {
                $normalizedCurriculum[] = $entry;
                continue;
            }

            $hasExplicitName = array_key_exists('name', $rawCourse) || array_key_exists('course_name', $rawCourse);
            $rawNameValue = $rawCourse['name'] ?? $rawCourse['course_name'] ?? null;
            $cName = is_string($rawNameValue) ? trim($rawNameValue) : ($hasExplicitName ? '' : null);

            $cCode = trim((string) ($rawCourse['code'] ?? $rawCourse['course_code'] ?? ''));

            $deptIds = $rawCourse['department_ids'] ?? [];
            if (!is_array($deptIds)) {
                $deptIds = is_numeric($deptIds) ? [(int) $deptIds] : [];
            }
            if ($deptIdToStamp !== null && !in_array((int) $deptIdToStamp, $deptIds, true)) {
                $deptIds[] = (int) $deptIdToStamp;
            }

            $normCourse = [
                'code' => $cCode !== '' ? $cCode : ($cName !== null && $cName !== '' ? $this->deriveCode($cName) : ''),
                'name' => $cName !== null ? $cName : ($cCode !== '' ? $cCode : ''),
                'slug' => $rawCourse['slug'] ?? null,
                'description' => $rawCourse['description'] ?? null,
                'credit_hours' => isset($rawCourse['credit_hours']) && is_numeric($rawCourse['credit_hours']) ? (int) $rawCourse['credit_hours'] : null,
                'is_active' => $rawCourse['is_active'] ?? true,
                'order_index' => (int) ($rawCourse['order_index'] ?? $rawCourse['sort_order'] ?? ($cIdx + 1)),
                'region_id' => isset($rawCourse['region_id']) && is_numeric($rawCourse['region_id']) ? (int) $rawCourse['region_id'] : null,
                'department_ids' => array_values(array_unique(array_filter($deptIds, fn ($id) => is_numeric($id)))),
            ];

            $normChapters = [];
            $rawChapters = $entry['chapters'] ?? $rawCourse['chapters'] ?? [];

            if (is_array($rawChapters)) {
                foreach ($rawChapters as $chIdx => $rawChapter) {
                    if (!is_array($rawChapter)) {
                        $normChapters[] = $rawChapter;
                        continue;
                    }

                    $hasChName = array_key_exists('name', $rawChapter) || array_key_exists('chapter_title', $rawChapter) || array_key_exists('title', $rawChapter);
                    $chNameRaw = $rawChapter['name'] ?? $rawChapter['chapter_title'] ?? $rawChapter['title'] ?? null;
                    $chName = is_string($chNameRaw) ? trim($chNameRaw) : ($hasChName ? '' : ('Chapter '.($chIdx + 1)));

                    $chTitle = trim((string) ($rawChapter['title'] ?? $rawChapter['chapter_title'] ?? $chName));
                    $chOrder = (int) ($rawChapter['order_index'] ?? $rawChapter['chapter_number'] ?? $rawChapter['source_number'] ?? ($chIdx + 1));

                    $normTopics = [];
                    $rawTopics = $rawChapter['topics'] ?? [];

                    if (is_array($rawTopics)) {
                        foreach ($rawTopics as $tIdx => $rawTopic) {
                            if (!is_array($rawTopic)) {
                                $normTopics[] = $rawTopic;
                                continue;
                            }

                            $hasTpName = array_key_exists('name', $rawTopic) || array_key_exists('topic_name', $rawTopic) || array_key_exists('topic_title', $rawTopic) || array_key_exists('title', $rawTopic);
                            $tpNameRaw = $rawTopic['name'] ?? $rawTopic['topic_name'] ?? $rawTopic['topic_title'] ?? $rawTopic['title'] ?? null;
                            $tpName = is_string($tpNameRaw) ? trim($tpNameRaw) : ($hasTpName ? '' : ('Topic '.($tIdx + 1)));

                            $tpOrder = (int) ($rawTopic['order_index'] ?? $rawTopic['source_number'] ?? ($tIdx + 1));

                            $normSubtopics = [];
                            $rawSubtopics = $rawTopic['subtopics'] ?? [];

                            if (is_array($rawSubtopics)) {
                                foreach ($rawSubtopics as $stIdx => $rawSubtopic) {
                                    if (is_string($rawSubtopic)) {
                                        $trimmed = trim($rawSubtopic);
                                        $normSubtopics[] = [
                                            'name' => $trimmed,
                                            'title' => $trimmed,
                                            'description' => null,
                                            'content' => null,
                                            'order_index' => $stIdx + 1,
                                            'is_active' => true,
                                            'has_visualization' => false,
                                            'visualization_type' => null,
                                            'visualization_config' => null,
                                        ];
                                    } elseif (is_array($rawSubtopic)) {
                                        $hasStName = array_key_exists('name', $rawSubtopic) || array_key_exists('title', $rawSubtopic);
                                        $stNameRaw = $rawSubtopic['name'] ?? $rawSubtopic['title'] ?? null;
                                        $stName = is_string($stNameRaw) ? trim($stNameRaw) : ($hasStName ? '' : ('Subtopic '.($stIdx + 1)));

                                        $normSubtopics[] = [
                                            'name' => $stName,
                                            'title' => array_key_exists('title', $rawSubtopic) && $rawSubtopic['title'] !== null ? trim((string) $rawSubtopic['title']) : $stName,
                                            'description' => $rawSubtopic['description'] ?? null,
                                            'content' => $rawSubtopic['content'] ?? null,
                                            'order_index' => (int) ($rawSubtopic['order_index'] ?? $rawSubtopic['sort_order'] ?? ($stIdx + 1)),
                                            'is_active' => $rawSubtopic['is_active'] ?? true,
                                            'has_visualization' => (bool) ($rawSubtopic['has_visualization'] ?? false),
                                            'visualization_type' => $rawSubtopic['visualization_type'] ?? null,
                                            'visualization_config' => $rawSubtopic['visualization_config'] ?? null,
                                        ];
                                    } else {
                                        $normSubtopics[] = $rawSubtopic;
                                    }
                                }
                            }

                            $normTopics[] = [
                                'name' => $tpName,
                                'description' => $rawTopic['description'] ?? null,
                                'order_index' => $tpOrder,
                                'learning_objectives' => $this->normaliseObjectives($rawTopic['learning_objectives'] ?? null),
                                'is_active' => $rawTopic['is_active'] ?? true,
                                'subtopics' => $normSubtopics,
                            ];
                        }
                    }

                    $normChapters[] = [
                        'name' => $chName,
                        'title' => $chTitle,
                        'description' => $rawChapter['description'] ?? null,
                        'order_index' => $chOrder,
                        'learning_objectives' => $this->normaliseObjectives($rawChapter['learning_objectives'] ?? null),
                        'is_active' => $rawChapter['is_active'] ?? true,
                        'topics' => $normTopics,
                    ];
                }
            }

            $normalizedCurriculum[] = [
                'course' => $normCourse,
                'chapters' => $normChapters,
            ];
        }

        $version = $payload['schema_version'] ?? '1.0';

        return [
            'type' => $payload['type'] ?? self::SCHEMA_TYPE,
            'schema_version' => (string) $version,
            'detected_department' => $matchedDept,
            'detected_curriculum' => $detectedCurriculum,
            'unsupported_fields' => $unsupported,
            'curriculum' => $normalizedCurriculum,
        ];
    }

    public function resolveDepartmentMeta(mixed $deptNode, ?int $targetDepartmentId = null): ?array
    {
        if ($targetDepartmentId !== null && $targetDepartmentId > 0) {
            $dept = Department::find($targetDepartmentId);
            if ($dept) {
                return [
                    'id' => (int) $dept->id,
                    'name' => $dept->name,
                    'abbreviation' => $dept->abbreviation,
                    'is_new' => false,
                ];
            }
        }

        if (empty($deptNode)) {
            return null;
        }

        if (is_numeric($deptNode)) {
            $dept = Department::find((int) $deptNode);
            if ($dept) {
                return [
                    'id' => (int) $dept->id,
                    'name' => $dept->name,
                    'abbreviation' => $dept->abbreviation,
                    'is_new' => false,
                ];
            }
        }

        $id = is_array($deptNode) ? ($deptNode['id'] ?? null) : null;
        if ($id && is_numeric($id)) {
            $dept = Department::find((int) $id);
            if ($dept) {
                return [
                    'id' => (int) $dept->id,
                    'name' => $dept->name,
                    'abbreviation' => $dept->abbreviation,
                    'is_new' => false,
                ];
            }
        }

        $abbr = is_array($deptNode) ? ($deptNode['abbreviation'] ?? $deptNode['code'] ?? null) : null;
        if ($abbr && is_string($abbr) && trim($abbr) !== '') {
            $dept = Department::whereRaw('LOWER(abbreviation) = ?', [strtolower(trim($abbr))])->first();
            if ($dept) {
                return [
                    'id' => (int) $dept->id,
                    'name' => $dept->name,
                    'abbreviation' => $dept->abbreviation,
                    'is_new' => false,
                ];
            }
        }

        $name = is_string($deptNode) ? $deptNode : ($deptNode['name'] ?? $deptNode['department_name'] ?? null);
        if ($name && is_string($name) && trim($name) !== '') {
            $trimmedName = trim($name);
            $lowerName = strtolower($trimmedName);

            // 1. Exact match
            $dept = Department::whereRaw('LOWER(name) = ?', [$lowerName])->first();
            if ($dept) {
                return [
                    'id' => (int) $dept->id,
                    'name' => $dept->name,
                    'abbreviation' => $dept->abbreviation,
                    'is_new' => false,
                ];
            }

            // 2. Token match (e.g. "Management" matches "Management || Business Administration || Business Management")
            $allDepts = Department::all(['id', 'name', 'abbreviation']);
            foreach ($allDepts as $d) {
                $tokens = array_map('trim', explode('||', $d->name));
                foreach ($tokens as $token) {
                    if (strcasecmp($token, $trimmedName) === 0) {
                        return [
                            'id' => (int) $d->id,
                            'name' => $d->name,
                            'abbreviation' => $d->abbreviation,
                            'is_new' => false,
                        ];
                    }
                }
            }

            // 3. Typo / similarity match (levenshtein distance <= 3)
            $bestMatch = null;
            $bestDist = 999;
            foreach ($allDepts as $d) {
                $dLower = strtolower($d->name);
                $dist = levenshtein($lowerName, $dLower);
                if ($dist < $bestDist && $dist <= 3) {
                    $bestDist = $dist;
                    $bestMatch = $d;
                }
            }
            if ($bestMatch) {
                return [
                    'id' => (int) $bestMatch->id,
                    'name' => $bestMatch->name,
                    'abbreviation' => $bestMatch->abbreviation,
                    'is_new' => false,
                ];
            }

            // 4. Substring match (e.g. "Accounting and Finance" contains "Accounting")
            foreach ($allDepts as $d) {
                if (strlen($d->name) >= 5 && stripos($trimmedName, $d->name) !== false) {
                    return [
                        'id' => (int) $d->id,
                        'name' => $d->name,
                        'abbreviation' => $d->abbreviation,
                        'is_new' => false,
                    ];
                }
            }

            return [
                'name' => $trimmedName,
                'abbreviation' => $abbr ? trim($abbr) : strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $trimmedName), 0, 4)),
                'description' => is_array($deptNode) ? ($deptNode['description'] ?? null) : null,
                'is_new' => true,
            ];
        }

        return null;
    }

    public function detectUnsupportedFields(array $payload): array
    {
        $unsupported = [];
        $knownDeptFields = ['id', 'name', 'abbreviation', 'code', 'description', 'college_id', 'created_at', 'updated_at'];

        if (isset($payload['department']) && is_array($payload['department'])) {
            foreach ($payload['department'] as $k => $v) {
                if (!in_array($k, $knownDeptFields, true) && !in_array($k, ['core_courses', 'supporting_courses', 'exit_exam_core_courses', 'additional_supporting_courses'], true)) {
                    $unsupported[] = [
                        'field' => $k,
                        'level' => 'department',
                        'sample_value' => is_scalar($v) ? (string) $v : json_encode($v),
                        'notes' => 'Metadata field not persisted in departments table.',
                    ];
                }
            }
        }

        foreach (['country', 'program_level', 'degree_program', 'curriculum_type', 'primary_reference', 'source_basis', 'verification_note', 'thematic_areas', 'question_mapping_recommendation', 'import_notes'] as $field) {
            if (isset($payload[$field])) {
                $unsupported[] = [
                    'field' => $field,
                    'level' => 'curriculum',
                    'sample_value' => is_scalar($payload[$field]) ? (string) $payload[$field] : json_encode($payload[$field]),
                    'notes' => 'Curriculum-level metadata not persisted in core tables.',
                ];
            }
        }

        $sampleCourse = null;
        if (!empty($payload['courses'][0])) {
            $sampleCourse = $payload['courses'][0];
        } elseif (!empty($payload['curriculum'][0]['course'])) {
            $sampleCourse = $payload['curriculum'][0]['course'];
        }

        if (is_array($sampleCourse)) {
            foreach (['ects', 'course_category', 'thematic_area', 'year_level', 'semester', 'prerequisites', 'lecture_hours', 'tutorial_hours', 'contact_hours', 'outline_status'] as $field) {
                if (isset($sampleCourse[$field])) {
                    $unsupported[] = [
                        'field' => $field,
                        'level' => 'course',
                        'sample_value' => is_scalar($sampleCourse[$field]) ? (string) $sampleCourse[$field] : json_encode($sampleCourse[$field]),
                        'notes' => 'Course attribute not stored in courses table (consider adding schema migration if needed).',
                    ];
                }
            }
        }

        return $unsupported;
    }

    // ---------------------------------------------------------------------
    // Validation / preview
    // ---------------------------------------------------------------------

    public function buildValidationReport(mixed $payload, ?int $targetDepartmentId = null): array
    {
        $errors = [];
        $warnings = [];
        $duplicates = [];
        $totals = self::emptyCounts();

        if (!is_array($payload) || $payload === [] || array_is_list($payload)) {
            $this->push($errors, '$', 'The uploaded file must contain a JSON object exported from Ofijan CMS (with "type" and "curriculum").');

            return $this->makeReport(false, null, $totals, $errors, $warnings, $duplicates);
        }

        // Strict envelope check for Ofijan export documents
        $isBlueprint = isset($payload['department']['core_courses'])
            || isset($payload['department']['supporting_courses'])
            || isset($payload['department']['exit_exam_core_courses'])
            || isset($payload['department']['additional_supporting_courses'])
            || isset($payload['courses']);
        $type = $payload['type'] ?? null;

        if (!$isBlueprint) {
            if (!is_string($type) || $type !== self::SCHEMA_TYPE) {
                $this->push($errors, 'type', 'Expected type "'.self::SCHEMA_TYPE.'". This file was not exported by Ofijan CMS.');
            }
        }

        $version = $payload['schema_version'] ?? ($isBlueprint ? '1.0' : null);
        $schemaVersion = is_string($version) ? trim($version) : (is_numeric($version) ? (string) $version : null);

        if ($schemaVersion === null || $schemaVersion === '') {
            $this->push($errors, 'schema_version', 'The schema_version field is required. Supported versions: '.implode(', ', self::SUPPORTED_SCHEMA_VERSIONS).'.');
        } elseif (!in_array($schemaVersion, self::SUPPORTED_SCHEMA_VERSIONS, true)) {
            $this->push($errors, 'schema_version', 'Unsupported schema version "'.$schemaVersion.'". Supported versions: '.implode(', ', self::SUPPORTED_SCHEMA_VERSIONS).'.');
        }

        // Normalize payload
        $normalized = $this->normalizePayload($payload, $targetDepartmentId);
        $curriculum = $normalized['curriculum'];
        $detectedDept = $normalized['detected_department'];
        $detectedCurriculum = $normalized['detected_curriculum'];
        $unsupportedFields = $normalized['unsupported_fields'];

        if (!isset($payload['curriculum']) && !isset($payload['courses']) && !is_array($payload['department'] ?? null)) {
            $this->push($errors, 'curriculum', 'The curriculum field must be an array of { course, chapters } entries.');

            return $this->makeReport(false, $schemaVersion, $totals, $errors, $warnings, $duplicates);
        }

        if ($curriculum === []) {
            $this->push($warnings, 'curriculum', 'The file contains no courses.');
        }

        if ($detectedDept && !empty($detectedDept['is_new'])) {
            $this->push($warnings, 'department', 'Department "'.$detectedDept['name'].'" does not exist yet. It will be created during import.');
        }

        if ($targetDepartmentId !== null) {
            $fileDept = $payload['department'] ?? null;
            $fileDeptId = is_numeric($fileDept)
                ? (int) $fileDept
                : (is_array($fileDept) && is_numeric($fileDept['id'] ?? null) ? (int) $fileDept['id'] : null);

            if ($fileDeptId !== null && $fileDeptId !== $targetDepartmentId) {
                $this->push($warnings, 'department', 'This file was exported from another department (ID '.$fileDeptId.'). It will be imported into this department only; the other department is not changed.');
            }
        }

        foreach ($curriculum as $index => $entry) {
            $this->validateEntry($entry, "curriculum[$index]", $errors, $warnings, $totals);
        }

        if ($errors === [] && $totals['courses'] > 0) {
            $duplicates = $this->detectDuplicates($curriculum, $targetDepartmentId);
        }

        $report = $this->makeReport($errors === [], $schemaVersion, $totals, $errors, $warnings, $duplicates);
        $report['detected_department'] = $detectedDept;
        $report['detected_curriculum'] = $detectedCurriculum;
        $report['unsupported_fields'] = $unsupportedFields;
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

    private function detectDuplicates(array $curriculum, ?int $departmentId = null): array
    {
        $duplicates = [];
        $byCode = [];
        $byName = [];

        foreach ($this->matchableCourses($departmentId, ['courses.id', 'courses.code', 'courses.name']) as $course) {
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

                $name = $this->normalise($chapter['name'] ?? $chapter['title'] ?? null);
                $orderIndex = (int) ($chapter['order_index'] ?? 0);

                $chapterId = null;
                $matchType = 'name';

                if ($orderIndex > 0 && isset($chaptersByCourse[$courseId.'#'.$orderIndex])) {
                    $chapterId = $chaptersByCourse[$courseId.'#'.$orderIndex];
                    $matchType = 'order';
                } elseif ($name !== '' && isset($chaptersByCourse[$courseId.'|'.$name])) {
                    $chapterId = $chaptersByCourse[$courseId.'|'.$name];
                    $matchType = 'name';
                }

                if ($chapterId !== null) {
                    $chapterMatches[$index][$chapterIndex] = ['id' => $chapterId, 'course' => $courseId];

                    $duplicates[] = [
                        'path' => "curriculum[$index].chapters[$chapterIndex]",
                        'level' => 'chapter',
                        'name' => (string) ($chapter['name'] ?? ''),
                        'existing_id' => $chapterId,
                        'match' => $matchType,
                    ];
                }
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
                    $orderIndex = (int) ($topic['order_index'] ?? 0);

                    $topicId = null;
                    $matchType = 'name';

                    if ($orderIndex > 0 && isset($topicsByChapter[$chapterId.'#'.$orderIndex])) {
                        $topicId = $topicsByChapter[$chapterId.'#'.$orderIndex];
                        $matchType = 'order';
                    } elseif ($name !== '' && isset($topicsByChapter[$chapterId.'|'.$name])) {
                        $topicId = $topicsByChapter[$chapterId.'|'.$name];
                        $matchType = 'name';
                    }

                    if ($topicId !== null) {
                        $topicMatches[$index][$chapterIndex][$topicIndex] = $topicId;

                        $duplicates[] = [
                            'path' => "curriculum[$index].chapters[$chapterIndex].topics[$topicIndex]",
                            'level' => 'topic',
                            'name' => (string) ($topic['name'] ?? ''),
                            'existing_id' => $topicId,
                            'match' => $matchType,
                        ];
                    }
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
                        $orderIndex = (int) ($subtopic['order_index'] ?? 0);

                        $subtopicId = null;
                        $matchType = 'name';

                        if ($orderIndex > 0 && isset($subtopicsByTopic[$topicId.'#'.$orderIndex])) {
                            $subtopicId = $subtopicsByTopic[$topicId.'#'.$orderIndex];
                            $matchType = 'order';
                        } elseif ($name !== '' && isset($subtopicsByTopic[$topicId.'|'.$name])) {
                            $subtopicId = $subtopicsByTopic[$topicId.'|'.$name];
                            $matchType = 'name';
                        }

                        if ($subtopicId !== null) {
                            $duplicates[] = [
                                'path' => "curriculum[$index].chapters[$chapterIndex].topics[$topicIndex].subtopics[$subtopicIndex]",
                                'level' => 'subtopic',
                                'name' => (string) ($subtopic['name'] ?? $subtopic['title'] ?? ''),
                                'existing_id' => $subtopicId,
                                'match' => $matchType,
                            ];
                        }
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

        foreach (Chapter::query()->whereIn('course_id', $courseIds)->get(['id', 'course_id', 'name', 'title', 'order_index']) as $chapter) {
            $name = $this->normalise($chapter->name ?: $chapter->title);
            if ($name !== '') {
                $index[(int) $chapter->course_id.'|'.$name] ??= (int) $chapter->id;
            }
            if ($chapter->order_index > 0) {
                $index[(int) $chapter->course_id.'#'.(int) $chapter->order_index] ??= (int) $chapter->id;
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

        foreach (Topic::query()->whereIn('chapter_id', $chapterIds)->get(['id', 'chapter_id', 'topic_name', 'order_index']) as $topic) {
            $name = $this->normalise($topic->topic_name);
            if ($name !== '') {
                $index[(int) $topic->chapter_id.'|'.$name] ??= (int) $topic->id;
            }
            if ($topic->order_index > 0) {
                $index[(int) $topic->chapter_id.'#'.(int) $topic->order_index] ??= (int) $topic->id;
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

        foreach (SubTopic::query()->whereIn('topic_id', $topicIds)->get(['id', 'topic_id', 'name', 'title', 'sort_order']) as $subtopic) {
            $name = $this->normalise($subtopic->name ?: $subtopic->title);
            if ($name !== '') {
                $index[(int) $subtopic->topic_id.'|'.$name] ??= (int) $subtopic->id;
            }
            if ($subtopic->sort_order > 0) {
                $index[(int) $subtopic->topic_id.'#'.(int) $subtopic->sort_order] ??= (int) $subtopic->id;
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
            'create_only' => ['created' => $fresh, 'updated' => self::emptyCounts(), 'skipped' => $matched],
            'skip' => ['created' => $fresh, 'updated' => self::emptyCounts(), 'skipped' => $matched],
            'update' => ['created' => $fresh, 'updated' => $matched, 'skipped' => self::emptyCounts()],
            'update_existing' => ['created' => $fresh, 'updated' => $matched, 'skipped' => self::emptyCounts()],
            'preview' => ['created' => $fresh, 'updated' => $matched, 'skipped' => self::emptyCounts()],
            'preview_only' => ['created' => $fresh, 'updated' => $matched, 'skipped' => self::emptyCounts()],
        ];
    }

    // ---------------------------------------------------------------------
    // Import
    // ---------------------------------------------------------------------

    public function import(mixed $payload, string $strategy = 'create', ?int $targetDepartmentId = null): array
    {
        $strategy = strtolower(trim($strategy));

        // Alias resolution
        if ($strategy === 'create_only') {
            $strategy = 'create';
        } elseif ($strategy === 'update_existing') {
            $strategy = 'update';
        } elseif ($strategy === 'preview_only') {
            $strategy = 'preview';
        }

        if (!in_array($strategy, self::STRATEGIES, true)) {
            throw new CurriculumImportException('Unsupported import strategy "'.$strategy.'". Use create, update or preview.', 422);
        }

        $report = $this->buildValidationReport($payload, $targetDepartmentId);

        if (!$report['valid']) {
            $exception = new CurriculumImportException('The uploaded curriculum JSON is not valid. Fix the reported errors and try again.', 422);
            $exception->report = $report;

            throw $exception;
        }

        // Preview Only mode: do not write to database
        if ($strategy === 'preview') {
            $previewProjection = $report['strategy_preview']['update'] ?? $report['strategy_preview']['create'];

            return [
                'success' => true,
                'preview_only' => true,
                'strategy' => 'preview',
                'detected_department' => $report['detected_department'] ?? null,
                'detected_curriculum' => $report['detected_curriculum'] ?? null,
                'unsupported_fields' => $report['unsupported_fields'] ?? [],
                'totals' => $report['totals'],
                'created' => $previewProjection['created'],
                'updated' => $previewProjection['updated'],
                'skipped' => $previewProjection['skipped'],
                'warnings' => $report['warnings'],
                'errors' => [],
            ];
        }

        $normalized = $this->normalizePayload($payload, $targetDepartmentId);
        $curriculum = $normalized['curriculum'];

        try {
            return DB::transaction(function () use ($curriculum, $strategy, $normalized, $targetDepartmentId) {
                // Ensure target department exists or is created
                $deptInfo = $normalized['detected_department'];
                $deptId = $targetDepartmentId;

                if ($deptInfo && !empty($deptInfo['is_new'])) {
                    $newDept = new Department();
                    $newDept->name = $deptInfo['name'];
                    $newDept->abbreviation = $deptInfo['abbreviation'] ?? null;
                    $newDept->description = $deptInfo['description'] ?? null;

                    if (Schema::hasColumn('departments', 'college_id')) {
                        $collegeId = DB::table('colleges')->value('id') ?? 1;
                        $newDept->college_id = $collegeId;
                    }

                    $newDept->save();
                    $deptId = (int) $newDept->id;
                    $deptInfo['id'] = $deptId;
                    $deptInfo['is_new'] = false;
                    $this->departmentIdCache = null;
                } elseif ($deptInfo && !empty($deptInfo['id'])) {
                    $deptId = (int) $deptInfo['id'];
                }

                $result = $this->runImport($curriculum, $strategy, $deptId);
                $result['detected_department'] = $deptInfo;
                $result['detected_curriculum'] = $normalized['detected_curriculum'];
                $result['unsupported_fields'] = $normalized['unsupported_fields'];
                $result['warnings'] = $normalized['warnings'] ?? [];

                return $result;
            });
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

    public function importForDepartment(mixed $payload, int $departmentId, string $strategy = 'create'): array
    {
        return $this->import($payload, $strategy, $departmentId);
    }

    private function runImport(array $curriculum, string $strategy, ?int $departmentId = null): array
    {
        $created = self::emptyCounts();
        $updated = self::emptyCounts();
        $skipped = self::emptyCounts();

        $knownDepartments = $this->departmentIds();
        $knownRegions = $this->regionIds();
        $usedSlugs = $this->usedSlugs();

        // Match existing courses only inside the target department, so an
        // import never renames or reuses another department's course.
        $index = $this->buildExistingIndex($departmentId);
        $subtopicBuffer = [];
        $now = now();

        foreach ($curriculum as $entry) {
            $courseNode = $entry['course'];

            // Link the course to the target department only. Department ids
            // written in the file (for example from another department's
            // export) must never link this department's courses elsewhere.
            if ($departmentId !== null) {
                $courseNode['department_ids'] = [$departmentId];
            }

            $existingCourse = $this->matchCourse($index, $courseNode);

            if ($existingCourse !== null && ($strategy === 'skip' || $strategy === 'create')) {
                // In skip or create mode: don't duplicate existing course, reuse it and preserve question links!
                $course = $existingCourse;
                if ($departmentId !== null) {
                    $this->syncDepartments($course, $courseNode, $knownDepartments);
                }
                $skipped['courses'] += 1;
            } elseif ($existingCourse !== null && $strategy === 'update') {
                $course = $this->applyCourseUpdate($existingCourse, $courseNode, $knownDepartments, $knownRegions);
                $updated['courses'] += 1;
            } else {
                $course = $this->createCourse($courseNode, $knownDepartments, $knownRegions, $usedSlugs);
                $created['courses'] += 1;
            }

            $this->rememberCourse($index, $course, $courseNode);

            foreach ($entry['chapters'] ?? [] as $chapterNode) {
                $existingChapter = $this->matchChapter($index, (int) $course->id, $chapterNode);

                if ($existingChapter !== null && ($strategy === 'skip' || $strategy === 'create')) {
                    $chapter = $existingChapter;
                    $skipped['chapters'] += 1;
                } elseif ($existingChapter !== null && $strategy === 'update') {
                    $chapter = $this->applyChapterUpdate($existingChapter, $chapterNode);
                    $updated['chapters'] += 1;
                } else {
                    $chapter = $this->createChapter((int) $course->id, $chapterNode);
                    $created['chapters'] += 1;
                }

                $this->rememberChapter($index, (int) $course->id, $chapter, $chapterNode);

                foreach ($chapterNode['topics'] ?? [] as $topicNode) {
                    $existingTopic = $this->matchTopic($index, (int) $chapter->id, $topicNode);

                    if ($existingTopic !== null && ($strategy === 'skip' || $strategy === 'create')) {
                        $topic = $existingTopic;
                        $skipped['topics'] += 1;
                    } elseif ($existingTopic !== null && $strategy === 'update') {
                        $topic = $this->applyTopicUpdate($existingTopic, $topicNode);
                        $updated['topics'] += 1;
                    } else {
                        $topic = $this->createTopic((int) $chapter->id, $topicNode);
                        $created['topics'] += 1;
                    }

                    $this->rememberTopic($index, (int) $chapter->id, $topic, $topicNode);

                    foreach ($topicNode['subtopics'] ?? [] as $subtopicNode) {
                        $existingSubtopic = $this->matchSubtopic($index, (int) $topic->id, $subtopicNode);

                        if ($existingSubtopic !== null && ($strategy === 'skip' || $strategy === 'create')) {
                            $skipped['subtopics'] += 1;

                            continue;
                        }

                        if ($existingSubtopic !== null && $strategy === 'update') {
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

    /**
     * Courses an import may match against. With a target department this is
     * only that department's courses; without one, every course.
     */
    private function matchableCourses(?int $departmentId, array $columns = ['*'])
    {
        $query = Course::query();

        if ($departmentId !== null) {
            $query->where(function ($q) use ($departmentId) {
                $q->whereHas('departments', fn ($d) => $d->where('departments.id', $departmentId));
                if (Schema::hasColumn('courses', 'department_id')) {
                    $q->orWhere('courses.department_id', $departmentId);
                }
            });
        }

        return $query->get($columns);
    }

    private function buildExistingIndex(?int $departmentId = null): array
    {
        $index = [
            'courses_by_code' => [],
            'courses_by_name' => [],
            'chapters' => [],
            'topics' => [],
            'subtopics' => [],
        ];

        foreach ($this->matchableCourses($departmentId) as $course) {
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
            $name = $this->normalise($chapter->name ?: $chapter->title);
            if ($name !== '') {
                $index['chapters'][(int) $chapter->course_id.'|'.$name] ??= $chapter;
            }
            if ($chapter->order_index > 0) {
                $index['chapters'][(int) $chapter->course_id.'#'.(int) $chapter->order_index] ??= $chapter;
            }
        }

        foreach (Topic::query()->get() as $topic) {
            $name = $this->normalise($topic->topic_name);
            if ($name !== '') {
                $index['topics'][(int) $topic->chapter_id.'|'.$name] ??= $topic;
            }
            if ($topic->order_index > 0) {
                $index['topics'][(int) $topic->chapter_id.'#'.(int) $topic->order_index] ??= $topic;
            }
        }

        foreach (SubTopic::query()->get() as $subtopic) {
            $name = $this->normalise($subtopic->name ?: $subtopic->title);
            if ($name !== '') {
                $index['subtopics'][(int) $subtopic->topic_id.'|'.$name] ??= $subtopic;
            }
            if ($subtopic->sort_order > 0) {
                $index['subtopics'][(int) $subtopic->topic_id.'#'.(int) $subtopic->sort_order] ??= $subtopic;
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
        $orderIndex = (int) ($node['order_index'] ?? 0);
        if ($orderIndex > 0 && isset($index['chapters'][$courseId.'#'.$orderIndex])) {
            return $index['chapters'][$courseId.'#'.$orderIndex];
        }

        $name = $this->normalise($node['name'] ?? $node['title'] ?? null);

        return $name === '' ? null : ($index['chapters'][$courseId.'|'.$name] ?? null);
    }

    private function matchTopic(array $index, int $chapterId, array $node): ?Topic
    {
        $orderIndex = (int) ($node['order_index'] ?? 0);
        if ($orderIndex > 0 && isset($index['topics'][$chapterId.'#'.$orderIndex])) {
            return $index['topics'][$chapterId.'#'.$orderIndex];
        }

        $name = $this->normalise($node['name'] ?? null);

        return $name === '' ? null : ($index['topics'][$chapterId.'|'.$name] ?? null);
    }

    private function matchSubtopic(array $index, int $topicId, array $node): ?SubTopic
    {
        $orderIndex = (int) ($node['order_index'] ?? 0);
        if ($orderIndex > 0 && isset($index['subtopics'][$topicId.'#'.$orderIndex])) {
            return $index['subtopics'][$topicId.'#'.$orderIndex];
        }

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
        $name = $this->normalise($node['name'] ?? $node['title'] ?? null);
        $orderIndex = (int) ($node['order_index'] ?? 0);

        if ($name !== '') {
            $index['chapters'][$courseId.'|'.$name] ??= $chapter;
        }
        if ($orderIndex > 0) {
            $index['chapters'][$courseId.'#'.$orderIndex] ??= $chapter;
        }
    }

    private function rememberTopic(array &$index, int $chapterId, Topic $topic, array $node): void
    {
        $name = $this->normalise($node['name'] ?? null);
        $orderIndex = (int) ($node['order_index'] ?? 0);

        if ($name !== '') {
            $index['topics'][$chapterId.'|'.$name] ??= $topic;
        }
        if ($orderIndex > 0) {
            $index['topics'][$chapterId.'#'.$orderIndex] ??= $topic;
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
        if (array_key_exists('name', $node) && trim((string) $node['name']) !== '') {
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
            $course->departments()->syncWithoutDetaching($ids);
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

        if (!empty($node['learning_objectives']) && $this->hasColumn('chapters', 'learning_objectives')) {
            $chapter->learning_objectives = array_values($node['learning_objectives']);
        }

        $chapter->save();

        return $chapter;
    }

    private function applyChapterUpdate(Chapter $chapter, array $node): Chapter
    {
        if (array_key_exists('name', $node) && trim((string) $node['name']) !== '') {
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

        if (array_key_exists('learning_objectives', $node) && $this->hasColumn('chapters', 'learning_objectives')) {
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

        if (!empty($node['learning_objectives']) && $this->hasColumn('topics', 'learning_objectives')) {
            $topic->learning_objectives = array_values($node['learning_objectives']);
        }

        $topic->save();

        return $topic;
    }

    private function applyTopicUpdate(Topic $topic, array $node): Topic
    {
        if (array_key_exists('name', $node) && trim((string) $node['name']) !== '') {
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

        if (array_key_exists('learning_objectives', $node) && $this->hasColumn('topics', 'learning_objectives')) {
            $objectives = $node['learning_objectives'];
            $topic->learning_objectives = is_array($objectives) && $objectives !== [] ? array_values($objectives) : null;
        }

        $topic->save();

        return $topic;
    }

    private function applySubtopicUpdate(SubTopic $subtopic, array $node): SubTopic
    {
        if (array_key_exists('name', $node) && trim((string) $node['name']) !== '') {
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
    // Cache & lookup helpers
    // ---------------------------------------------------------------------

    /**
     * Whether a curriculum table has a column. Older databases have no
     * chapters.learning_objectives column; writing it there failed the whole
     * import, so objectives are only saved where the column exists.
     */
    private function hasColumn(string $table, string $column): bool
    {
        $key = $table.'.'.$column;

        if (!array_key_exists($key, $this->columnCache)) {
            $this->columnCache[$key] = Schema::hasColumn($table, $column);
        }

        return $this->columnCache[$key];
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
