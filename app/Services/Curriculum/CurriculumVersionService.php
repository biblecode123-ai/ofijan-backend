<?php

namespace App\Services\Curriculum;

use App\Models\CurriculumVersion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Saved copies ("versions") of a department's curriculum.
 *
 * The curriculum tables are edited in place, so a version is a frozen copy of
 * the department export at one moment. Versions let admins list what the
 * curriculum looked like before and after an import, compare any two, and
 * export with a stated curriculum version. Nothing here edits curriculum.
 */
class CurriculumVersionService
{
    public const SOURCES = ['manual', 'before_import', 'import'];

    public function __construct(private CurriculumTransferService $transfer)
    {
    }

    /** False until the curriculum_versions table has been created on this server. */
    public function available(): bool
    {
        return Schema::hasTable('curriculum_versions');
    }

    /**
     * Save a copy of the department's current curriculum.
     *
     * When the curriculum is unchanged since the latest version, that version
     * is returned and nothing new is stored, unless $force is set (an admin
     * saving a named version by hand).
     */
    public function snapshot(
        int $departmentId,
        string $source = 'manual',
        ?string $label = null,
        ?string $note = null,
        ?int $userId = null,
        bool $force = false
    ): CurriculumVersion {
        if (! in_array($source, self::SOURCES, true)) {
            $source = 'manual';
        }

        $document = $this->transfer->exportDocument(null, $departmentId);
        $checksum = self::checksum($document['curriculum'] ?? []);

        return DB::transaction(function () use ($departmentId, $source, $label, $note, $userId, $force, $document, $checksum) {
            $latest = CurriculumVersion::where('department_id', $departmentId)
                ->orderByDesc('version_number')
                ->lockForUpdate()
                ->first();

            if (! $force && $latest !== null && $latest->checksum === $checksum) {
                return $latest;
            }

            return CurriculumVersion::create([
                'department_id' => $departmentId,
                'version_number' => ($latest?->version_number ?? 0) + 1,
                'label' => $label !== null ? Str::limit(trim($label), 80, '') : null,
                'source' => $source,
                'schema_version' => (string) ($document['schema_version'] ?? CurriculumTransferService::SCHEMA_VERSION),
                'checksum' => $checksum,
                'counts' => $document['totals'] ?? null,
                'snapshot' => $document,
                'note' => $note,
                'created_by' => $userId,
            ]);
        });
    }

    public function latest(int $departmentId): ?CurriculumVersion
    {
        if (! $this->available()) {
            return null;
        }

        return CurriculumVersion::where('department_id', $departmentId)
            ->orderByDesc('version_number')
            ->first();
    }

    /**
     * A manifest describing an export: what it is, which department and
     * curriculum version it came from, how many records and a checksum.
     */
    public function manifest(array $document, ?int $departmentId): array
    {
        $checksum = self::checksum($document['curriculum'] ?? []);
        $latest = $departmentId !== null ? $this->latest($departmentId) : null;
        $matchesLatest = $latest !== null && $latest->checksum === $checksum;

        return [
            'type' => 'ofijan_curriculum_manifest',
            'schema_version' => (string) ($document['schema_version'] ?? CurriculumTransferService::SCHEMA_VERSION),
            'export_id' => (string) Str::uuid(),
            'exported_at' => $document['exported_at'] ?? now()->toIso8601String(),
            'scope' => $document['scope'] ?? null,
            'department' => isset($document['department'])
                ? ['id' => $document['department']['id'] ?? null, 'name' => $document['department']['name'] ?? null]
                : null,
            // The saved version this export matches, or null when the
            // curriculum changed after the latest saved version.
            'curriculum_version' => $matchesLatest ? [
                'id' => (int) $latest->id,
                'version_number' => (int) $latest->version_number,
                'label' => $latest->label,
            ] : null,
            'record_counts' => $document['totals'] ?? null,
            'checksum' => ['algorithm' => 'sha256', 'of' => 'curriculum', 'value' => $checksum],
        ];
    }

    /** Stable sha256 of the curriculum tree (key order does not matter). */
    public static function checksum(array $curriculum): string
    {
        return hash('sha256', json_encode(self::sortKeys($curriculum), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Record-level differences between two curriculum documents (exports or
     * version snapshots). Records are matched by id at each level.
     *
     * @return array{summary: array, added: array, removed: array, changed: array}
     */
    public static function diff(array $from, array $to): array
    {
        $a = self::flatten($from['curriculum'] ?? []);
        $b = self::flatten($to['curriculum'] ?? []);

        $added = [];
        $removed = [];
        $changed = [];

        foreach ($b as $key => $record) {
            if (! isset($a[$key])) {
                $added[] = self::describe($record);
            }
        }

        foreach ($a as $key => $record) {
            if (! isset($b[$key])) {
                $removed[] = self::describe($record);

                continue;
            }

            $fields = [];
            foreach ($record['fields'] as $field => $value) {
                $next = $b[$key]['fields'][$field] ?? null;
                if ($value !== $next) {
                    $fields[$field] = ['from' => $value, 'to' => $next];
                }
            }

            if ($fields !== []) {
                $changed[] = self::describe($b[$key]) + ['fields' => $fields];
            }
        }

        $summary = [];
        foreach (['course', 'chapter', 'topic', 'subtopic'] as $level) {
            $summary[$level] = [
                'added' => count(array_filter($added, fn ($r) => $r['level'] === $level)),
                'removed' => count(array_filter($removed, fn ($r) => $r['level'] === $level)),
                'changed' => count(array_filter($changed, fn ($r) => $r['level'] === $level)),
            ];
        }

        return compact('summary', 'added', 'removed', 'changed');
    }

    /** @return array<string, array{level: string, id: int, parent_id: ?int, fields: array}> */
    private static function flatten(array $curriculum): array
    {
        $out = [];

        foreach ($curriculum as $entry) {
            $course = $entry['course'] ?? [];
            $courseId = (int) ($course['id'] ?? 0);
            $out['course:'.$courseId] = [
                'level' => 'course',
                'id' => $courseId,
                'parent_id' => null,
                'fields' => [
                    'code' => $course['code'] ?? null,
                    'name' => $course['name'] ?? null,
                    'description' => $course['description'] ?? null,
                    'credit_hours' => $course['credit_hours'] ?? null,
                    'order_index' => $course['order_index'] ?? null,
                    'is_active' => $course['is_active'] ?? null,
                ],
            ];

            foreach ($entry['chapters'] ?? [] as $chapter) {
                $chapterId = (int) ($chapter['id'] ?? 0);
                $out['chapter:'.$chapterId] = [
                    'level' => 'chapter',
                    'id' => $chapterId,
                    'parent_id' => $courseId,
                    'fields' => [
                        'course_id' => $courseId,
                        'name' => $chapter['name'] ?? ($chapter['title'] ?? null),
                        'description' => $chapter['description'] ?? null,
                        'order_index' => $chapter['order_index'] ?? null,
                        'is_active' => $chapter['is_active'] ?? null,
                    ],
                ];

                foreach ($chapter['topics'] ?? [] as $topic) {
                    $topicId = (int) ($topic['id'] ?? 0);
                    $out['topic:'.$topicId] = [
                        'level' => 'topic',
                        'id' => $topicId,
                        'parent_id' => $chapterId,
                        'fields' => [
                            'chapter_id' => $chapterId,
                            'name' => $topic['name'] ?? null,
                            'description' => $topic['description'] ?? null,
                            'order_index' => $topic['order_index'] ?? null,
                            'is_active' => $topic['is_active'] ?? null,
                        ],
                    ];

                    foreach ($topic['subtopics'] ?? [] as $subtopic) {
                        $subtopicId = (int) ($subtopic['id'] ?? 0);
                        $out['subtopic:'.$subtopicId] = [
                            'level' => 'subtopic',
                            'id' => $subtopicId,
                            'parent_id' => $topicId,
                            'fields' => [
                                'topic_id' => $topicId,
                                'name' => $subtopic['name'] ?? ($subtopic['title'] ?? null),
                                'description' => $subtopic['description'] ?? null,
                                'order_index' => $subtopic['order_index'] ?? null,
                                'is_active' => $subtopic['is_active'] ?? null,
                            ],
                        ];
                    }
                }
            }
        }

        return $out;
    }

    private static function describe(array $record): array
    {
        return [
            'level' => $record['level'],
            'id' => $record['id'],
            'parent_id' => $record['parent_id'],
            'name' => $record['fields']['name'] ?? null,
        ];
    }

    private static function sortKeys(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        if (array_is_list($value)) {
            return array_map([self::class, 'sortKeys'], $value);
        }

        ksort($value);

        return array_map([self::class, 'sortKeys'], $value);
    }
}
