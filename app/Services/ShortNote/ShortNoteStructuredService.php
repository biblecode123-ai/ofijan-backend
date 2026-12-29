<?php

namespace App\Services\ShortNote;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\ShortNoteEvent;
use App\Models\ShortNoteSection;
use App\Models\StudyMaterial;
use App\Models\SubTopic;
use App\Models\Topic;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShortNoteStructuredService
{
    public const SCHEMA_VERSION = 1;
    public const VALID_BLOCK_TYPES = ['paragraph', 'list', 'example', 'callout', 'table', 'chart', 'diagram', 'image', 'code', 'formula'];
    public const VALID_SECTION_TYPES = ['overview', 'topic', 'subtopic', 'summary'];
    public const VALID_CHART_TYPES = ['bar', 'line', 'pie'];
    public const MAX_IMAGE_BYTES = 500 * 1024;
    public const ALLOWED_IMAGE_MIMES = ['image/png', 'image/jpeg', 'image/webp'];

    /**
     * Validate a decoded template payload against curriculum. Returns array of errors (empty = ok) and warnings.
     *
     * @return array{errors:array, warnings:array}
     */
    public function validate(array $payload, ?array $imageFiles = null): array
    {
        $errors = [];
        $warnings = [];

        if (($payload['schema_version'] ?? null) !== self::SCHEMA_VERSION) {
            $errors[] = 'Wrong schema_version; expected ' . self::SCHEMA_VERSION . '.';
        }
        $chapterId = $payload['chapter_id'] ?? null;
        $courseId = $payload['course_id'] ?? null;
        if (! is_int($chapterId) && ! ctype_digit((string) $chapterId)) {
            $errors[] = 'chapter_id is required.';
        }
        if (! is_int($courseId) && ! ctype_digit((string) $courseId)) {
            $errors[] = 'course_id is required.';
        }

        $chapter = $chapterId ? Chapter::find((int) $chapterId) : null;
        if ($chapterId && ! $chapter) {
            $errors[] = "Unknown chapter_id {$chapterId}.";
        }
        if ($chapter && $courseId && (int) $chapter->course_id !== (int) $courseId) {
            $errors[] = 'chapter does not belong to course.';
        }

        // overview blocks
        $overview = $payload['overview'] ?? [];
        if (! is_array($overview)) $errors[] = 'overview must be an array.';
        else $this->validateBlocks($overview, 'overview', $errors);

        $summary = $payload['summary'] ?? [];
        if (! is_array($summary)) $errors[] = 'summary must be an array.';
        else $this->validateBlocks($summary, 'summary', $errors);

        $topics = $payload['topics'] ?? [];
        if (! is_array($topics)) {
            $errors[] = 'topics must be an array.';
            $topics = [];
        }

        $topicIdsInChapter = $chapter ? Topic::where('chapter_id', $chapter->id)->pluck('id')->all() : [];
        $topicIdSet = array_flip($topicIdsInChapter);

        $seenSections = [];
        $coveredTopicIds = [];
        $coveredSubtopicIds = [];

        foreach ($topics as $ti => $topic) {
            if (! is_array($topic)) { $errors[] = "topics[{$ti}] must be an object."; continue; }
            $tid = $topic['topic_id'] ?? null;
            if (! $tid || ! isset($topicIdSet[(int) $tid])) {
                $errors[] = "topics[{$ti}].topic_id unknown or not in chapter.";
                continue;
            }
            $coveredTopicIds[] = (int) $tid;
            $blocks = $topic['blocks'] ?? [];
            if (! is_array($blocks)) $errors[] = "topics[{$ti}].blocks must be an array.";
            else $this->validateBlocks($blocks, "topics[{$ti}]", $errors);
            $this->checkDuplicateSection($seenSections, (int) $chapterId, (int) $tid, null, 'topic', $errors);

            $subtopics = $topic['subtopics'] ?? [];
            if (! is_array($subtopics)) { $errors[] = "topics[{$ti}].subtopics must be an array."; $subtopics = []; }
            $subtopicIdsInTopic = SubTopic::where('topic_id', (int) $tid)->pluck('id')->all();
            $subtopicIdSet = array_flip($subtopicIdsInTopic);
            foreach ($subtopics as $si => $sub) {
                if (! is_array($sub)) { $errors[] = "subtopics[{$si}] must be an object."; continue; }
                $sid = $sub['subtopic_id'] ?? null;
                if (! $sid || ! isset($subtopicIdSet[(int) $sid])) {
                    $errors[] = "topics[{$ti}].subtopics[{$si}].subtopic_id unknown or not in topic.";
                    continue;
                }
                $coveredSubtopicIds[] = (int) $sid;
                $sblocks = $sub['blocks'] ?? [];
                if (! is_array($sblocks)) $errors[] = "subtopics[{$si}].blocks must be an array.";
                else $this->validateBlocks($sblocks, "topics[{$ti}].subtopics[{$si}]", $errors);
                $this->checkDuplicateSection($seenSections, (int) $chapterId, (int) $tid, (int) $sid, 'subtopic', $errors);

                // quick_check
                $this->validateQuickCheck($sub['quick_check'] ?? [], "topics[{$ti}].subtopics[{$si}]", $errors);
            }

            $this->validateQuickCheck($topic['quick_check'] ?? [], "topics[{$ti}]", $errors);
        }

        // warnings: topics/subtopics with no note
        if ($chapter) {
            $allTopicIds = $topicIdsInChapter;
            foreach (array_diff($allTopicIds, $coveredTopicIds) as $missingTid) {
                $warnings[] = "Topic {$missingTid} has no note (blocks).";
            }
            foreach ($topics as $topic) {
                if (! is_array($topic)) continue;
                $tid = $topic['topic_id'] ?? null;
                if (! $tid) continue;
                $subtopicIdsInTopic = SubTopic::where('topic_id', (int) $tid)->pluck('id')->all();
                $coveredForTopic = array_filter($coveredSubtopicIds, fn ($sid) => in_array($sid, $subtopicIdsInTopic));
                foreach (array_diff($subtopicIdsInTopic, $coveredForTopic) as $missingSid) {
                    $warnings[] = "Subtopic {$missingSid} has no note (blocks).";
                }
            }
        }

        // image references (if ZIP provided)
        if (is_array($imageFiles)) {
            $this->validateImages($payload, $imageFiles, $errors);
        }

        return ['errors' => $errors, 'warnings' => $warnings];
    }

    protected function validateBlocks(array $blocks, string $ctx, array &$errors): void
    {
        foreach ($blocks as $bi => $block) {
            if (! is_array($block)) { $errors[] = "{$ctx}.blocks[{$bi}] must be an object."; continue; }
            $type = $block['type'] ?? null;
            if (! in_array($type, self::VALID_BLOCK_TYPES, true)) {
                $errors[] = "{$ctx}.blocks[{$bi}] unknown block type '{$type}'.";
                continue;
            }
            switch ($type) {
                case 'list':
                    if (! isset($block['items']) || ! is_array($block['items'])) $errors[] = "{$ctx}.blocks[{$bi}] list missing items.";
                    break;
                case 'table':
                    if (! isset($block['columns']) || ! is_array($block['columns'])) $errors[] = "{$ctx}.blocks[{$bi}] table missing columns.";
                    if (! isset($block['rows']) || ! is_array($block['rows'])) $errors[] = "{$ctx}.blocks[{$bi}] table missing rows.";
                    if (isset($block['columns'], $block['rows']) && is_array($block['columns']) && is_array($block['rows'])) {
                        $ncol = count($block['columns']);
                        foreach ($block['rows'] as $ri => $row) {
                            if (! is_array($row) || count($row) !== $ncol) {
                                $errors[] = "{$ctx}.blocks[{$bi}].rows[{$ri}] column count mismatch.";
                            }
                        }
                    }
                    break;
                case 'chart':
                    if (! in_array($block['chart_type'] ?? '', self::VALID_CHART_TYPES, true)) $errors[] = "{$ctx}.blocks[{$bi}] invalid chart_type.";
                    $labels = $block['labels'] ?? [];
                    $series = $block['series'] ?? [];
                    if (! is_array($labels) || ! is_array($series)) $errors[] = "{$ctx}.blocks[{$bi}] chart labels/series invalid.";
                    foreach ($series as $si => $ser) {
                        if (! is_array($ser) || ! isset($ser['values']) || ! is_array($ser['values'])) {
                            $errors[] = "{$ctx}.blocks[{$bi}].series[{$si}] invalid.";
                            continue;
                        }
                        if (count($ser['values']) !== count($labels)) {
                            $errors[] = "{$ctx}.blocks[{$bi}].series[{$si}] values count mismatch labels.";
                        }
                    }
                    break;
                case 'diagram':
                    if (($block['format'] ?? '') !== 'mermaid') $errors[] = "{$ctx}.blocks[{$bi}] diagram format must be mermaid.";
                    if (! isset($block['code'])) $errors[] = "{$ctx}.blocks[{$bi}] diagram missing code.";
                    break;
                case 'image':
                    if (! isset($block['file']) || ! is_string($block['file'])) $errors[] = "{$ctx}.blocks[{$bi}] image missing file.";
                    if (! isset($block['alt']) || ! is_string($block['alt'])) $errors[] = "{$ctx}.blocks[{$bi}] image missing alt.";
                    break;
                case 'code':
                    if (! isset($block['code'])) $errors[] = "{$ctx}.blocks[{$bi}] code missing code.";
                    break;
                case 'formula':
                    if (! isset($block['latex'])) $errors[] = "{$ctx}.blocks[{$bi}] formula missing latex.";
                    if (! isset($block['alt'])) $errors[] = "{$ctx}.blocks[{$bi}] formula missing alt.";
                    break;
            }
        }
    }

    protected function validateQuickCheck(array $qc, string $ctx, array &$errors): void
    {
        if (! is_array($qc)) { $errors[] = "{$ctx}.quick_check must be an array."; return; }
        foreach ($qc as $qi => $q) {
            if (! is_array($q)) { $errors[] = "{$ctx}.quick_check[{$qi}] must be an object."; continue; }
            if (! isset($q['question']) || ! is_string($q['question'])) $errors[] = "{$ctx}.quick_check[{$qi}] missing question.";
            if (! isset($q['options']) || ! is_array($q['options'])) $errors[] = "{$ctx}.quick_check[{$qi}] missing options.";
            if (! isset($q['answer_index']) || ! is_int($q['answer_index'])) $errors[] = "{$ctx}.quick_check[{$qi}] missing answer_index.";
            if (isset($q['options'], $q['answer_index']) && is_array($q['options']) && is_int($q['answer_index'])) {
                if ($q['answer_index'] < 0 || $q['answer_index'] >= count($q['options'])) {
                    $errors[] = "{$ctx}.quick_check[{$qi}] answer_index out of range.";
                }
            }
        }
    }

    protected function checkDuplicateSection(array &$seen, int $chapterId, ?int $topicId, ?int $subtopicId, string $type, array &$errors): void
    {
        $key = $chapterId . ':' . ($topicId ?? 'null') . ':' . ($subtopicId ?? 'null') . ':' . $type;
        if (isset($seen[$key])) {
            $errors[] = "Duplicate section: chapter {$chapterId}, topic " . ($topicId ?? 'null') . ", subtopic " . ($subtopicId ?? 'null') . ", type {$type}.";
        }
        $seen[$key] = true;
    }

    protected function validateImages(array $payload, array $imageFiles, array &$errors): void
    {
        // collect image file refs
        $refs = [];
        $collect = function ($blocks) use (&$refs) {
            foreach ($blocks as $b) {
                if (is_array($b) && ($b['type'] ?? '') === 'image' && isset($b['file'])) {
                    $refs[] = (string) $b['file'];
                }
            }
        };
        $collect($payload['overview'] ?? []);
        $collect($payload['summary'] ?? []);
        foreach (($payload['topics'] ?? []) as $t) {
            if (! is_array($t)) continue;
            $collect($t['blocks'] ?? []);
            foreach (($t['subtopics'] ?? []) as $s) {
                if (is_array($s)) $collect($s['blocks'] ?? []);
            }
        }
        foreach ($refs as $ref) {
            // ignore folder paths in names: basename
            $name = basename(str_replace('\\', '/', $ref));
            if (! isset($imageFiles[$name])) {
                $errors[] = "Missing image: {$ref}.";
                continue;
            }
            $info = $imageFiles[$name];
            if (($info['size'] ?? 0) > self::MAX_IMAGE_BYTES) {
                $errors[] = "Image too large (>500KB): {$ref}.";
            }
            if (! in_array($info['mime'] ?? '', self::ALLOWED_IMAGE_MIMES, true)) {
                $errors[] = "Unsupported image format: {$ref}.";
            }
        }
        // check zip size limit handled by controller
    }

    /**
     * Import a validated template payload. Creates a draft StudyMaterial container (if none) and sections.
     * Re-upload creates a new draft version; published version stays until approval.
     *
     * @return array{study_material_id:int, sections_created:int, version:int}
     */
    public function import(array $payload, int $userId, ?array $imageFiles = null, ?int $existingMaterialId = null): array
    {
        $chapterId = (int) $payload['chapter_id'];
        $courseId = (int) $payload['course_id'];

        return DB::transaction(function () use ($payload, $userId, $chapterId, $courseId, $existingMaterialId) {
            if ($existingMaterialId) {
                $material = StudyMaterial::findOrFail($existingMaterialId);
            } else {
                $material = new StudyMaterial();
                $material->forceFill([
                    'title' => $payload['chapter_title'] ?? ('Chapter ' . $chapterId),
                    'description' => null,
                    'type' => 'short_note',
                    'material_type' => 'other',
                    'status' => 'draft',
                    'department_id' => null,
                    'course_id' => $courseId,
                    'chapter_id' => $chapterId,
                    'created_by' => $userId,
                    'is_active' => true,
                    'audience' => 'public',
                ])->save();
            }

            // Determine version: max existing version + 1 for this material
            $maxVer = ShortNoteSection::where('study_material_id', $material->id)->max('version') ?? 0;
            $version = $maxVer + 1;

            // Remove any prior draft sections of this version? We create new draft; keep published.
            // Delete existing draft sections for this material to replace with new upload.
            ShortNoteSection::where('study_material_id', $material->id)->where('status', 'draft')->delete();

            $sectionsCreated = 0;
            $position = 0;

            // overview section
            if (! empty($payload['overview']) && is_array($payload['overview'])) {
                ShortNoteSection::create([
                    'study_material_id' => $material->id,
                    'chapter_id' => $chapterId,
                    'topic_id' => null,
                    'subtopic_id' => null,
                    'section_type' => 'overview',
                    'position' => $position++,
                    'content' => $payload['overview'],
                    'status' => 'draft',
                    'version' => $version,
                    'created_by' => $userId,
                ]);
                $sectionsCreated++;
            }

            foreach (($payload['topics'] ?? []) as $topic) {
                if (! is_array($topic)) continue;
                $tid = (int) $topic['topic_id'];

                // topic section (blocks)
                if (! empty($topic['blocks']) && is_array($topic['blocks'])) {
                    ShortNoteSection::create([
                        'study_material_id' => $material->id,
                        'chapter_id' => $chapterId,
                        'topic_id' => $tid,
                        'subtopic_id' => null,
                        'section_type' => 'topic',
                        'position' => $position++,
                        'content' => array_merge($topic['blocks'], ! empty($topic['quick_check']) ? [['type' => 'quick_check', 'items' => $topic['quick_check']]] : []),
                        'status' => 'draft',
                        'version' => $version,
                        'created_by' => $userId,
                    ]);
                    $sectionsCreated++;
                }

                foreach (($topic['subtopics'] ?? []) as $sub) {
                    if (! is_array($sub)) continue;
                    $sid = (int) $sub['subtopic_id'];
                    if (! empty($sub['blocks']) && is_array($sub['blocks'])) {
                        ShortNoteSection::create([
                            'study_material_id' => $material->id,
                            'chapter_id' => $chapterId,
                            'topic_id' => $tid,
                            'subtopic_id' => $sid,
                            'section_type' => 'subtopic',
                            'position' => $position++,
                            'content' => array_merge($sub['blocks'], ! empty($sub['quick_check']) ? [['type' => 'quick_check', 'items' => $sub['quick_check']]] : []),
                            'status' => 'draft',
                            'version' => $version,
                            'created_by' => $userId,
                        ]);
                        $sectionsCreated++;
                    }
                }
            }

            // summary section
            if (! empty($payload['summary']) && is_array($payload['summary'])) {
                ShortNoteSection::create([
                    'study_material_id' => $material->id,
                    'chapter_id' => $chapterId,
                    'topic_id' => null,
                    'subtopic_id' => null,
                    'section_type' => 'summary',
                    'position' => $position++,
                    'content' => $payload['summary'],
                    'status' => 'draft',
                    'version' => $version,
                    'created_by' => $userId,
                ]);
                $sectionsCreated++;
            }

            return [
                'study_material_id' => (int) $material->id,
                'sections_created' => $sectionsCreated,
                'version' => $version,
            ];
        });
    }

    /**
     * Fetch published sections for a chapter in order.
     */
    public function publishedSections(int $chapterId): \Illuminate\Support\Collection
    {
        return ShortNoteSection::query()
            ->where('chapter_id', $chapterId)
            ->where('status', 'published')
            ->orderBy('position')
            ->get();
    }

    /**
     * Export a chapter's curriculum with IDs (for starting file).
     */
    public function exportCurriculum(int $courseId): array
    {
        $course = Course::findOrFail($courseId);
        $chapters = Chapter::where('course_id', $courseId)->orderBy('id')->get();
        $out = [];
        foreach ($chapters as $ch) {
            $topics = Topic::where('chapter_id', $ch->id)->orderBy('id')->get();
            $topicList = [];
            foreach ($topics as $t) {
                $subs = SubTopic::where('topic_id', $t->id)->orderBy('id')->get();
                $topicList[] = [
                    'topic_id' => (int) $t->id,
                    'title' => $t->topic_name,
                    'subtopics' => $subs->map(fn ($s) => ['subtopic_id' => (int) $s->id, 'title' => $s->name ?? $s->title ?? null])->values()->all(),
                ];
            }
            $out[] = [
                'chapter_id' => (int) $ch->id,
                'chapter_title' => $ch->name,
                'topics' => $topicList,
            ];
        }
        return ['course_id' => $courseId, 'course_name' => $course->name, 'chapters' => $out];
    }

    public function recordEvent(int $userId, ?int $studyMaterialId, ?int $chapterId, ?int $topicId, string $eventType, ?int $progress = null, ?array $meta = null): void
    {
        ShortNoteEvent::create([
            'user_id' => $userId,
            'study_material_id' => $studyMaterialId,
            'chapter_id' => $chapterId,
            'topic_id' => $topicId,
            'event_type' => $eventType,
            'progress_percent' => $progress,
            'meta' => $meta,
            'occurred_at' => now(),
        ]);
    }
}
