<?php

namespace App\Services\ShortNote;

use App\Models\Department;
use App\Models\StudyMaterial;
use App\Models\StudyMaterialRevision as Revision;
use App\Services\QuestionReview\QuestionReviewImportService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Short Notes JSON export and import for one department.
 *
 * Import never publishes: new notes arrive as drafts, changes to drafts and
 * notes in review are applied, and changes to a published note are stored as
 * a proposed revision for an admin to apply. Re-importing the same file does
 * nothing the second time.
 */
class ShortNotePackageService
{
    public const SCHEMA = 'ofijan.short_notes.v1';
    public const MAX_NOTES = 500;
    public const MAX_CONTENT = 200000;

    public function __construct(private ShortNoteWorkflowService $workflow)
    {
    }

    public function export(Department $department, array $filters = []): array
    {
        $query = StudyMaterial::query()
            ->where('type', 'short_note')
            ->where('department_id', $department->id)
            ->when($filters['status'] ?? null, fn ($q, $s) => $s === ShortNoteWorkflowService::PUBLISHED
                ? $q->where(fn ($w) => $w->where('status', $s)->orWhereNull('status'))
                : $q->where('status', $s))
            ->when($filters['course_id'] ?? null, fn ($q, $c) => $q->where('course_id', $c))
            ->orderBy('id');

        $notes = [];
        foreach ($query->limit(2000)->get() as $note) {
            $snap = $this->workflow->snapshot($note);
            $notes[] = [
                'id' => (int) $note->id,
                'title' => $note->title,
                'description' => $note->description,
                'learning_objectives' => $note->learning_objectives,
                'content' => $note->content,
                'status' => $this->workflow->currentStatus($note),
                'revision_number' => (int) ($note->revision_number ?? 0),
                'content_hash' => ShortNoteWorkflowService::contentHash($snap),
                'has_file' => (bool) $note->file_path,
                'places' => array_map(fn ($p) => array_intersect_key($p, array_flip(['course_id', 'chapter_id', 'topic_id', 'sub_topic_id', 'role', 'label'])),
                    $this->workflow->placesFor($note)),
            ];
        }

        return [
            'schema' => self::SCHEMA,
            'exported_at' => now()->toIso8601String(),
            'department' => ['id' => (int) $department->id, 'name' => $department->name],
            'instructions' => 'Edit title, description, learning_objectives, content and places. Keep "id" to change an existing note; '
                . 'leave it out to add a new note. Places use ids from "curriculum". The first place, or the one with role "primary", '
                . 'is the main place. status, revision_number, content_hash and has_file are read-only. Importing never publishes a note.',
            'curriculum' => $this->curriculum($department),
            'notes' => $notes,
        ];
    }

    /** Courses › chapters › topics › subtopics of the department, ids and names only. */
    public function curriculum(Department $department): array
    {
        $courseIds = DB::table('course_department')->where('department_id', $department->id)->pluck('course_id');
        $courses = DB::table('courses')->whereIn('id', $courseIds)->orderBy('id')->get(['id', 'code', 'name']);
        $chapters = DB::table('chapters')->whereIn('course_id', $courseIds)->when($this->hasDeletedAt('chapters'), fn ($q) => $q->whereNull('deleted_at'))
            ->orderBy('id')->get(['id', 'course_id', 'name']);
        $topics = DB::table('topics')->whereIn('chapter_id', $chapters->pluck('id'))->when($this->hasDeletedAt('topics'), fn ($q) => $q->whereNull('deleted_at'))
            ->orderBy('id')->get(['id', 'chapter_id', 'topic_name']);
        $subs = DB::table('sub_topics')->whereIn('topic_id', $topics->pluck('id'))->when($this->hasDeletedAt('sub_topics'), fn ($q) => $q->whereNull('deleted_at'))
            ->orderBy('id')->get();

        $subsBy = $subs->groupBy('topic_id');
        $topicsBy = $topics->groupBy('chapter_id');
        $chaptersBy = $chapters->groupBy('course_id');

        return $courses->map(fn ($c) => [
            'id' => (int) $c->id, 'code' => $c->code, 'name' => $c->name,
            'chapters' => ($chaptersBy[$c->id] ?? collect())->map(fn ($ch) => [
                'id' => (int) $ch->id, 'name' => $ch->name,
                'topics' => ($topicsBy[$ch->id] ?? collect())->map(fn ($t) => [
                    'id' => (int) $t->id, 'name' => $t->topic_name,
                    'subtopics' => ($subsBy[$t->id] ?? collect())->map(fn ($s) => ['id' => (int) $s->id, 'name' => $s->name ?? $s->title ?? null])->values()->all(),
                ])->values()->all(),
            ])->values()->all(),
        ])->values()->all();
    }

    private function hasDeletedAt(string $table): bool
    {
        return \Illuminate\Support\Facades\Schema::hasColumn($table, 'deleted_at');
    }

    /**
     * Check an uploaded file row by row without changing anything.
     *
     * @return array{ok: bool, file_errors: array, summary: array, rows: array}
     */
    public function preview(Department $department, $payload): array
    {
        $fileErrors = [];
        if (! is_array($payload)) {
            return ['ok' => false, 'file_errors' => ['The file is not valid JSON.'], 'summary' => [], 'rows' => []];
        }
        if (($payload['schema'] ?? self::SCHEMA) !== self::SCHEMA) {
            $fileErrors[] = 'This is not a Short Notes file (schema should be ' . self::SCHEMA . ').';
        }
        $fileDept = $payload['department']['id'] ?? $payload['department_id'] ?? null;
        if ($fileDept !== null && (int) $fileDept !== (int) $department->id) {
            $fileErrors[] = 'This file was exported for another department.';
        }
        $notes = $payload['notes'] ?? null;
        if (! is_array($notes) || ! array_is_list($notes)) {
            $fileErrors[] = 'The file has no "notes" list.';
            $notes = [];
        } elseif (count($notes) > self::MAX_NOTES) {
            $fileErrors[] = 'A file can hold at most ' . self::MAX_NOTES . ' notes.';
            $notes = [];
        }

        $rows = [];
        $seenIds = [];
        foreach ($notes as $i => $raw) {
            $rows[] = $this->checkRow($department, $i, $raw, $seenIds);
        }

        $summary = ['total' => count($rows)];
        foreach (['create', 'update', 'propose', 'unchanged', 'error'] as $action) {
            $summary[$action] = count(array_filter($rows, fn ($r) => $r['action'] === $action));
        }

        return [
            'ok' => ! $fileErrors && $summary['error'] === 0 && $summary['total'] > 0,
            'file_errors' => $fileErrors,
            'summary' => $summary,
            'rows' => array_map(fn ($r) => array_diff_key($r, ['_data' => 1, '_note' => 1]), $rows),
            '_rows' => $rows,
        ];
    }

    private function checkRow(Department $department, int $i, $raw, array &$seenIds): array
    {
        $row = ['index' => $i, 'id' => null, 'title' => null, 'action' => 'error', 'errors' => [], 'warnings' => [], 'places' => []];
        if (! is_array($raw)) {
            $row['errors'][] = 'Each note must be an object.';

            return $row;
        }
        $row['title'] = is_string($raw['title'] ?? null) ? mb_substr($raw['title'], 0, 120) : null;

        $note = null;
        if (isset($raw['id']) && $raw['id'] !== null && $raw['id'] !== '') {
            $row['id'] = (int) $raw['id'];
            if (isset($seenIds[$row['id']])) {
                $row['errors'][] = "Note {$row['id']} appears more than once in the file.";
            }
            $seenIds[$row['id']] = true;
            $note = StudyMaterial::where('id', $row['id'])->where('type', 'short_note')->first();
            if (! $note || (int) $note->department_id !== (int) $department->id) {
                $row['errors'][] = "Note {$row['id']} is not a short note in this department.";
                $note = null;
            } elseif ($this->workflow->currentStatus($note) === ShortNoteWorkflowService::ARCHIVED) {
                $row['errors'][] = "Note {$row['id']} is archived. Restore it in the CMS before importing changes.";
            }
        }

        $text = fn ($k, $max) => array_key_exists($k, $raw) && $raw[$k] !== null ? (is_scalar($raw[$k]) ? mb_substr(trim((string) $raw[$k]), 0, $max + 1) : false) : null;
        $data = [
            'title' => $text('title', 255),
            'description' => $text('description', 5000),
            'learning_objectives' => $text('learning_objectives', 10000),
            'content' => $text('content', self::MAX_CONTENT),
        ];
        foreach ($data as $field => $value) {
            if ($value === false) {
                $row['errors'][] = "\"{$field}\" must be text.";
            }
        }
        if (! is_string($data['title']) || $data['title'] === '') {
            $row['errors'][] = 'Add a title.';
        } elseif (mb_strlen($data['title']) > 255) {
            $row['errors'][] = 'The title is longer than 255 characters.';
        }
        if ((! is_string($data['content']) || trim(strip_tags($data['content'])) === '') && ! ($note && $note->file_path)) {
            $row['errors'][] = 'Add the note text in "content".';
        } elseif (is_string($data['content']) && mb_strlen($data['content']) > self::MAX_CONTENT) {
            $row['errors'][] = 'The note text is too long.';
        }
        foreach (['title', 'description', 'learning_objectives', 'content'] as $field) {
            if (is_string($data[$field]) && QuestionReviewImportService::hasUnsafeMarkup($data[$field])) {
                $row['errors'][] = "\"{$field}\" contains script or embedded page markup, which is not allowed.";
            }
        }

        $places = $raw['places'] ?? null;
        if (! is_array($places) || ! $places) {
            $row['errors'][] = 'Add at least one curriculum place.';
        } else {
            try {
                $row['places'] = $this->workflow->withNames($this->workflow->normalisePlaces($places, (int) $department->id));
            } catch (ValidationException $e) {
                foreach ($e->errors() as $messages) {
                    $row['errors'][] = $messages[0];
                }
            }
        }

        if ($row['errors']) {
            return $row;
        }

        $snapshot = [
            'title' => $data['title'], 'description' => $data['description'] ?: null, 'content' => $data['content'] ?: null,
            'learning_objectives' => $data['learning_objectives'] ?: null,
            'places' => array_map(fn ($p) => array_intersect_key($p, array_flip(['course_id', 'chapter_id', 'topic_id', 'sub_topic_id', 'role'])), $row['places']),
        ];
        $row['_data'] = $snapshot;
        $row['_note'] = $note;

        if (! $note) {
            // A note added by an earlier import of the same file: don't add it twice.
            $hash = ShortNoteWorkflowService::contentHash($snapshot);
            $same = StudyMaterial::where('type', 'short_note')->where('department_id', $department->id)
                ->where('title', $data['title'])->limit(20)->get()
                ->first(fn ($n) => ShortNoteWorkflowService::contentHash($this->workflow->snapshot($n)) === $hash);
            if ($same) {
                $row['id'] = (int) $same->id;
                $row['action'] = 'unchanged';
                $row['warnings'][] = "This note is already here as note {$same->id}.";

                return $row;
            }
            $row['action'] = 'create';
        } elseif (ShortNoteWorkflowService::contentHash($snapshot) === ShortNoteWorkflowService::contentHash($this->workflow->snapshot($note))) {
            $row['action'] = 'unchanged';
        } elseif ($this->workflow->currentStatus($note) === ShortNoteWorkflowService::PUBLISHED) {
            $row['action'] = 'propose';
            $row['warnings'][] = 'This note is published, so the change waits for an admin to apply it.';
        } else {
            $row['action'] = 'update';
        }

        return $row;
    }

    /**
     * Apply a file that passed the preview. All rows or none.
     *
     * @return array{created: array, updated: array, proposed: array, unchanged: int}
     */
    public function import(Department $department, $payload, int $userId): array
    {
        $preview = $this->preview($department, $payload);
        if (! $preview['ok']) {
            throw ValidationException::withMessages(['file' => ['Fix the problems in the preview first.']]);
        }

        $result = ['created' => [], 'updated' => [], 'proposed' => [], 'unchanged' => 0];

        DB::transaction(function () use ($department, $preview, $userId, &$result) {
            foreach ($preview['_rows'] as $row) {
                $data = $row['_data'];
                switch ($row['action']) {
                    case 'unchanged':
                        $result['unchanged']++;
                        break;
                    case 'create':
                        $note = new StudyMaterial();
                        $note->forceFill([
                            'title' => $data['title'], 'description' => $data['description'], 'content' => $data['content'],
                            'learning_objectives' => $data['learning_objectives'], 'type' => 'short_note', 'material_type' => 'other',
                            'status' => ShortNoteWorkflowService::DRAFT, 'department_id' => $department->id, 'created_by' => $userId,
                            'is_active' => true, 'audience' => 'public',
                        ])->save();
                        $this->workflow->setPlaces($note, $data['places'], $userId, false);
                        $this->workflow->record($note->fresh(), 'import', 'Imported from a Short Notes file', $userId);
                        $result['created'][] = (int) $note->id;
                        break;
                    case 'update':
                        $note = $row['_note'];
                        $this->workflow->ensureBaseline($note, $userId);
                        $note->forceFill(array_intersect_key($data, array_flip(['title', 'description', 'content', 'learning_objectives'])))->save();
                        $this->workflow->setPlaces($note, $data['places'], $userId, false);
                        $this->workflow->record($note->fresh(), 'import', 'Changed by a Short Notes file', $userId);
                        $result['updated'][] = (int) $note->id;
                        break;
                    case 'propose':
                        $note = $row['_note'];
                        $this->workflow->ensureBaseline($note, $userId);
                        $rev = $this->workflow->propose($note, $data, 'import', 'Proposed by a Short Notes file', $userId);
                        $result['proposed'][] = ['note_id' => (int) $note->id, 'revision_id' => (int) $rev->id];
                        break;
                }
            }
        });

        return $result;
    }
}
