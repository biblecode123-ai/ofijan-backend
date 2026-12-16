<?php

namespace App\Services\ShortNote;

use App\Models\StudyMaterial;
use App\Models\StudyMaterialPlace as Place;
use App\Models\StudyMaterialRevision as Revision;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

/**
 * Short note workflow: the curriculum places a note covers, its revision
 * history, and the draft → in review → published → archived states.
 *
 * Only an admin publishes. A published note's text changes only through an
 * admin (direct edit or applying a proposed revision), so students never see
 * content nobody approved.
 */
class ShortNoteWorkflowService
{
    public const DRAFT = 'draft';
    public const IN_REVIEW = 'in_review';
    public const PUBLISHED = 'published';
    public const ARCHIVED = 'archived';

    public const STATUSES = [self::DRAFT, self::IN_REVIEW, self::PUBLISHED, self::ARCHIVED];

    private static ?bool $available = null;
    private static array $softDeletes = [];

    public function available(): bool
    {
        if (self::$available === null) {
            self::$available = Schema::hasTable('study_material_places')
                && Schema::hasTable('study_material_revisions')
                && Schema::hasColumn('study_materials', 'revision_number');
        }

        return self::$available;
    }

    public static function resetAvailability(): void
    {
        self::$available = null;
        self::$softDeletes = [];
    }

    // ------------------------------------------------------------------
    // Curriculum places
    // ------------------------------------------------------------------

    /**
     * Check one place and fill in the parents from the deepest id given.
     * A note may sit on a course, a chapter, a topic or a subtopic.
     *
     * @return array{course_id:int, chapter_id:?int, topic_id:?int, sub_topic_id:?int}
     */
    public function resolvePlace(array $input, ?int $departmentId): array
    {
        $given = fn ($k) => isset($input[$k]) && $input[$k] !== '' && $input[$k] !== null ? (int) $input[$k] : null;

        $sub = $given('sub_topic_id');
        $topic = $given('topic_id');
        $chapter = $given('chapter_id');
        $course = $given('course_id');

        if ($sub) {
            $row = $this->row('sub_topics', $sub);
            if (! $row) {
                throw ValidationException::withMessages(['sub_topic_id' => ["Subtopic {$sub} does not exist."]]);
            }
            if ($topic && $topic !== (int) $row->topic_id) {
                throw ValidationException::withMessages(['sub_topic_id' => ["Subtopic {$sub} is not in topic {$topic}."]]);
            }
            $topic = (int) $row->topic_id;
        }
        if ($topic) {
            $row = $this->row('topics', $topic);
            if (! $row) {
                throw ValidationException::withMessages(['topic_id' => ["Topic {$topic} does not exist."]]);
            }
            if ($chapter && $chapter !== (int) $row->chapter_id) {
                throw ValidationException::withMessages(['topic_id' => ["Topic {$topic} is not in chapter {$chapter}."]]);
            }
            $chapter = (int) $row->chapter_id;
        }
        if ($chapter) {
            $row = $this->row('chapters', $chapter);
            if (! $row || ! $row->course_id) {
                throw ValidationException::withMessages(['chapter_id' => ["Chapter {$chapter} does not exist."]]);
            }
            if ($course && $course !== (int) $row->course_id) {
                throw ValidationException::withMessages(['chapter_id' => ["Chapter {$chapter} is not in course {$course}."]]);
            }
            $course = (int) $row->course_id;
        }
        if (! $course || ! DB::table('courses')->where('id', $course)->exists()) {
            throw ValidationException::withMessages(['course_id' => ['Choose a course, chapter, topic or subtopic that exists.']]);
        }

        if ($departmentId !== null && Schema::hasTable('course_department')
            && ! DB::table('course_department')->where('course_id', $course)->where('department_id', $departmentId)->exists()) {
            throw ValidationException::withMessages(['course_id' => ["Course {$course} is not part of this note's department."]]);
        }

        return ['course_id' => $course, 'chapter_id' => $chapter, 'topic_id' => $topic, 'sub_topic_id' => $sub];
    }

    private function row(string $table, int $id): ?object
    {
        if (! array_key_exists($table, self::$softDeletes)) {
            self::$softDeletes[$table] = Schema::hasColumn($table, 'deleted_at');
        }
        $q = DB::table($table)->where('id', $id);
        if (self::$softDeletes[$table]) {
            $q->whereNull('deleted_at');
        }

        return $q->first();
    }

    /**
     * The note's places with names. Before any place is saved, the note's own
     * course/chapter/topic/subtopic columns are its one place.
     */
    public function placesFor(StudyMaterial $material): array
    {
        $rows = $this->available()
            ? Place::where('study_material_id', $material->id)->orderByRaw("role = 'primary' desc")->orderBy('id')->get()
                ->map(fn ($p) => ['course_id' => (int) $p->course_id, 'chapter_id' => $p->chapter_id ? (int) $p->chapter_id : null,
                    'topic_id' => $p->topic_id ? (int) $p->topic_id : null, 'sub_topic_id' => $p->sub_topic_id ? (int) $p->sub_topic_id : null,
                    'role' => $p->role])->all()
            : [];

        if (! $rows && $material->course_id) {
            $rows[] = ['course_id' => (int) $material->course_id, 'chapter_id' => $material->chapter_id ? (int) $material->chapter_id : null,
                'topic_id' => $material->topic_id ? (int) $material->topic_id : null, 'sub_topic_id' => $material->sub_topic_id ? (int) $material->sub_topic_id : null,
                'role' => Place::ROLE_PRIMARY];
        }

        return $this->withNames($rows);
    }

    /** Add course/chapter/topic/subtopic names and a readable label to place rows. */
    public function withNames(array $rows): array
    {
        if (! $rows) {
            return [];
        }
        $ids = fn ($k) => array_values(array_unique(array_filter(array_column($rows, $k))));
        $courses = DB::table('courses')->whereIn('id', $ids('course_id'))->get()->keyBy('id');
        $chapters = DB::table('chapters')->whereIn('id', $ids('chapter_id'))->pluck('name', 'id');
        $topics = DB::table('topics')->whereIn('id', $ids('topic_id'))->pluck('topic_name', 'id');
        $subs = DB::table('sub_topics')->whereIn('id', $ids('sub_topic_id'))->get()->keyBy('id');

        return array_map(function ($r) use ($courses, $chapters, $topics, $subs) {
            $course = $courses[$r['course_id']] ?? null;
            $sub = $r['sub_topic_id'] ? ($subs[$r['sub_topic_id']] ?? null) : null;
            $r['course_name'] = $course->name ?? null;
            $r['course_code'] = $course->code ?? null;
            $r['chapter_name'] = $r['chapter_id'] ? ($chapters[$r['chapter_id']] ?? null) : null;
            $r['topic_name'] = $r['topic_id'] ? ($topics[$r['topic_id']] ?? null) : null;
            $r['sub_topic_name'] = $sub ? ($sub->name ?? $sub->title ?? null) : null;
            $r['label'] = implode(' › ', array_filter([$r['course_name'], $r['chapter_name'], $r['topic_name'], $r['sub_topic_name']]));

            return $r;
        }, $rows);
    }

    /**
     * Check and normalise a list of places: each one valid and inside the
     * department, no repeats, exactly one primary (the first unless marked).
     */
    public function normalisePlaces(array $places, ?int $departmentId): array
    {
        if (count($places) > 30) {
            throw ValidationException::withMessages(['places' => ['A note can cover at most 30 places.']]);
        }
        $out = [];
        $primarySeen = false;
        foreach (array_values($places) as $i => $input) {
            if (! is_array($input)) {
                throw ValidationException::withMessages(["places.{$i}" => ['Each place must be an object.']]);
            }
            try {
                $chain = $this->resolvePlace($input, $departmentId);
            } catch (ValidationException $e) {
                $first = collect($e->errors())->flatten()->first();
                throw ValidationException::withMessages(["places.{$i}" => [$first]]);
            }
            $key = Place::keyFor($chain['course_id'], $chain['chapter_id'], $chain['topic_id'], $chain['sub_topic_id']);
            if (isset($out[$key])) {
                continue;
            }
            $isPrimary = ($input['role'] ?? null) === Place::ROLE_PRIMARY && ! $primarySeen;
            $primarySeen = $primarySeen || $isPrimary;
            $out[$key] = $chain + ['role' => $isPrimary ? Place::ROLE_PRIMARY : Place::ROLE_SECONDARY, 'location_key' => $key];
        }
        if ($out && ! $primarySeen) {
            $firstKey = array_key_first($out);
            $out[$firstKey]['role'] = Place::ROLE_PRIMARY;
        }
        // Primary first.
        uasort($out, fn ($a, $b) => ($b['role'] === Place::ROLE_PRIMARY) <=> ($a['role'] === Place::ROLE_PRIMARY));

        return array_values($out);
    }

    /**
     * Replace the note's places. The primary place is copied to the note's own
     * columns so the existing screens and student filters keep working.
     */
    public function setPlaces(StudyMaterial $material, array $places, ?int $userId, bool $recordRevision = true): array
    {
        $this->requireAvailable();
        $places = $this->normalisePlaces($places, $material->department_id ? (int) $material->department_id : null);
        if (! $places) {
            throw ValidationException::withMessages(['places' => ['Choose at least one curriculum place.']]);
        }

        DB::transaction(function () use ($material, $places, $userId, $recordRevision) {
            if ($recordRevision) {
                $this->ensureBaseline($material, $userId);
            }
            Place::where('study_material_id', $material->id)->delete();
            $now = now();
            foreach ($places as $p) {
                Place::insert([
                    'study_material_id' => $material->id,
                    'department_id' => $material->department_id,
                    'course_id' => $p['course_id'], 'chapter_id' => $p['chapter_id'], 'topic_id' => $p['topic_id'], 'sub_topic_id' => $p['sub_topic_id'],
                    'location_key' => $p['location_key'], 'role' => $p['role'], 'created_by' => $userId,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
            $primary = $places[0];
            $material->forceFill([
                'course_id' => $primary['course_id'], 'chapter_id' => $primary['chapter_id'],
                'topic_id' => $primary['topic_id'], 'sub_topic_id' => $primary['sub_topic_id'],
                'level' => $primary['sub_topic_id'] ? 'sub_topic' : ($primary['topic_id'] ? 'topic' : ($primary['chapter_id'] ? 'chapter' : 'course')),
            ])->save();
            if ($recordRevision) {
                $this->record($material, 'manual', 'Curriculum places changed', $userId);
            }
        });

        return $this->placesFor($material->fresh());
    }

    /**
     * After an edit through the older note form, keep the primary place in step
     * with the note's own columns. Secondary places are left alone.
     */
    public function syncPrimaryFromColumns(StudyMaterial $material, ?int $userId): void
    {
        if (! $this->available() || ! $material->course_id) {
            return;
        }
        $key = Place::keyFor((int) $material->course_id, $material->chapter_id ? (int) $material->chapter_id : null,
            $material->topic_id ? (int) $material->topic_id : null, $material->sub_topic_id ? (int) $material->sub_topic_id : null);
        $primary = Place::where('study_material_id', $material->id)->where('role', Place::ROLE_PRIMARY)->first();
        if ($primary && $primary->location_key === $key) {
            return;
        }
        DB::transaction(function () use ($material, $key, $primary, $userId) {
            Place::where('study_material_id', $material->id)->where('location_key', $key)->delete();
            $values = [
                'department_id' => $material->department_id, 'course_id' => $material->course_id, 'chapter_id' => $material->chapter_id,
                'topic_id' => $material->topic_id, 'sub_topic_id' => $material->sub_topic_id, 'location_key' => $key,
            ];
            if ($primary) {
                $primary->fill($values)->save();
            } else {
                Place::create($values + ['study_material_id' => $material->id, 'role' => Place::ROLE_PRIMARY, 'created_by' => $userId]);
            }
        });
    }

    // ------------------------------------------------------------------
    // Revisions
    // ------------------------------------------------------------------

    public function snapshot(StudyMaterial $material): array
    {
        $places = array_map(fn ($p) => array_intersect_key($p, array_flip(['course_id', 'chapter_id', 'topic_id', 'sub_topic_id', 'role'])), $this->placesFor($material));

        return [
            'title' => (string) $material->title,
            'description' => $material->description,
            'content' => $material->content,
            'learning_objectives' => $material->learning_objectives,
            'places' => $places,
        ];
    }

    public static function contentHash(array $snapshot): string
    {
        $places = array_map(fn ($p) => Place::keyFor((int) $p['course_id'], $p['chapter_id'] ?? null, $p['topic_id'] ?? null, $p['sub_topic_id'] ?? null) . ':' . ($p['role'] ?? ''), $snapshot['places'] ?? []);
        sort($places);
        $norm = fn ($v) => trim(preg_replace('/\s+/u', ' ', (string) $v));

        return hash('sha256', json_encode([
            $norm($snapshot['title'] ?? ''), $norm($snapshot['description'] ?? ''), $norm($snapshot['content'] ?? ''),
            $norm($snapshot['learning_objectives'] ?? ''), $places,
        ]));
    }

    /** Save the note as it was before its first tracked change. */
    public function ensureBaseline(StudyMaterial $material, ?int $userId): void
    {
        if ($this->available() && ! Revision::where('study_material_id', $material->id)->exists()) {
            $this->record($material, 'original', 'Note as it was before tracked changes', $userId);
        }
    }

    /** Record the note's current state, unless it matches the latest saved version. */
    public function record(StudyMaterial $material, string $source, ?string $reason, ?int $userId): ?Revision
    {
        if (! $this->available()) {
            return null;
        }
        $snap = $this->snapshot($material);
        $hash = self::contentHash($snap);
        $latest = Revision::where('study_material_id', $material->id)->where('status', Revision::STATUS_APPLIED)
            ->orderByDesc('revision_number')->first();
        if ($latest && $latest->content_hash === $hash) {
            return null;
        }

        return $this->insertRevision($material, $snap, $hash, Revision::STATUS_APPLIED, $source, $reason, $userId);
    }

    /** Store a change that waits for an admin, leaving the note itself unchanged. */
    public function propose(StudyMaterial $material, array $snapshot, string $source, ?string $reason, ?int $userId): Revision
    {
        $this->requireAvailable();
        $hash = self::contentHash($snapshot);
        // One open proposal per note from the same content.
        $open = Revision::where('study_material_id', $material->id)->where('status', Revision::STATUS_PROPOSED)
            ->where('content_hash', $hash)->first();
        if ($open) {
            return $open;
        }

        return $this->insertRevision($material, $snapshot, $hash, Revision::STATUS_PROPOSED, $source, $reason, $userId);
    }

    private function insertRevision(StudyMaterial $material, array $snap, string $hash, string $status, string $source, ?string $reason, ?int $userId): Revision
    {
        return DB::transaction(function () use ($material, $snap, $hash, $status, $source, $reason, $userId) {
            $number = (int) Revision::where('study_material_id', $material->id)->lockForUpdate()->max('revision_number') + 1;
            $revision = Revision::create([
                'study_material_id' => $material->id, 'revision_number' => $number, 'status' => $status,
                'note_status' => $material->status, 'title' => $snap['title'] ?? null, 'description' => $snap['description'] ?? null,
                'content' => $snap['content'] ?? null, 'learning_objectives' => $snap['learning_objectives'] ?? null,
                'places' => $snap['places'] ?? [], 'content_hash' => $hash, 'source' => $source,
                'reason' => $reason ? mb_substr($reason, 0, 250) : null, 'created_by' => $userId,
            ]);
            if ($status === Revision::STATUS_APPLIED) {
                DB::table('study_materials')->where('id', $material->id)->update(['revision_number' => $number]);
                $material->revision_number = $number;
            }

            return $revision;
        });
    }

    /**
     * Apply a proposed revision, or bring back an older one. The note's status
     * does not change; on a published note the admin applying it is the review.
     */
    public function applyRevision(StudyMaterial $material, Revision $revision, int $userId): StudyMaterial
    {
        $this->requireAvailable();
        if ($revision->status === Revision::STATUS_REJECTED) {
            throw ValidationException::withMessages(['revision' => ['That revision was turned down. Restore an applied revision instead.']]);
        }

        DB::transaction(function () use ($material, $revision, $userId) {
            $this->ensureBaseline($material, $userId);
            $material->forceFill([
                'title' => $revision->title ?: $material->title,
                'description' => $revision->description,
                'content' => $revision->content,
                'learning_objectives' => $revision->learning_objectives,
            ]);
            if ($material->status === self::PUBLISHED) {
                $material->forceFill(['reviewed_by' => $userId, 'reviewed_at' => now()]);
            }
            $material->save();
            if (! empty($revision->places)) {
                $this->setPlaces($material, $revision->places, $userId, false);
            }
            if ($revision->status === Revision::STATUS_PROPOSED) {
                $revision->forceFill(['status' => Revision::STATUS_ACCEPTED, 'decided_by' => $userId, 'decided_at' => now()])->save();
                $this->record($material->fresh(), $revision->source, "Applied proposed revision {$revision->revision_number}", $userId);
            } else {
                $this->record($material->fresh(), 'restore', "Restored revision {$revision->revision_number}", $userId);
            }
        });

        return $material->fresh();
    }

    public function rejectRevision(Revision $revision, int $userId, ?string $note = null): Revision
    {
        if ($revision->status !== Revision::STATUS_PROPOSED) {
            throw ValidationException::withMessages(['revision' => ['Only a proposed revision can be turned down.']]);
        }
        $revision->forceFill(['status' => Revision::STATUS_REJECTED, 'decided_by' => $userId, 'decided_at' => now(),
            'reason' => $note ? mb_substr($note, 0, 250) : $revision->reason])->save();

        return $revision;
    }

    // ------------------------------------------------------------------
    // Status changes
    // ------------------------------------------------------------------

    public function currentStatus(StudyMaterial $material): string
    {
        $status = (string) ($material->status ?? '');

        return in_array($status, self::STATUSES, true) ? $status : self::PUBLISHED;
    }

    /** Send a draft for review. */
    public function submit(StudyMaterial $material, int $userId, ?string $note = null): StudyMaterial
    {
        $this->requireStatus($material, [self::DRAFT], 'Only a draft can be sent for review.');
        $this->requireReady($material);
        $material->forceFill(['status' => self::IN_REVIEW, 'submitted_by' => $userId, 'submitted_at' => now(),
            'review_note' => $note ?: $material->review_note])->save();
        $this->record($material, 'workflow', 'Sent for review', $userId);

        return $material->fresh();
    }

    /** Admin: publish a draft or a note in review. */
    public function publish(StudyMaterial $material, int $userId, ?string $note = null): StudyMaterial
    {
        $this->requireStatus($material, [self::DRAFT, self::IN_REVIEW, self::ARCHIVED], 'This note is already published.');
        $this->requireReady($material);
        $this->ensureBaseline($material, $userId);
        $material->forceFill(['status' => self::PUBLISHED, 'is_active' => true, 'reviewed_by' => $userId, 'reviewed_at' => now(),
            'review_note' => $note])->save();
        $this->record($material, 'workflow', 'Published', $userId);

        return $material->fresh();
    }

    /** Admin: send a note in review back to its author with a note. */
    public function returnForChanges(StudyMaterial $material, int $userId, string $note): StudyMaterial
    {
        $this->requireStatus($material, [self::IN_REVIEW], 'Only a note in review can be sent back.');
        $material->forceFill(['status' => self::DRAFT, 'reviewed_by' => $userId, 'reviewed_at' => now(), 'review_note' => $note])->save();

        return $material->fresh();
    }

    /** Admin: take a note out of use. Students stop seeing it at once. */
    public function archive(StudyMaterial $material, int $userId, ?string $note = null): StudyMaterial
    {
        $this->requireStatus($material, [self::DRAFT, self::IN_REVIEW, self::PUBLISHED], 'This note is already archived.');
        $this->ensureBaseline($material, $userId);
        $material->forceFill(['status' => self::ARCHIVED, 'review_note' => $note ?: $material->review_note])->save();

        return $material->fresh();
    }

    private function requireStatus(StudyMaterial $material, array $allowed, string $message): void
    {
        $this->requireAvailable();
        if ((string) $material->type !== 'short_note') {
            throw ValidationException::withMessages(['type' => ['Only short notes use this review workflow.']]);
        }
        if (! in_array($this->currentStatus($material), $allowed, true)) {
            throw ValidationException::withMessages(['status' => [$message]]);
        }
    }

    private function requireReady(StudyMaterial $material): void
    {
        $errors = [];
        if (trim((string) $material->title) === '') {
            $errors['title'] = ['Add a title.'];
        }
        if (trim(strip_tags((string) $material->content)) === '' && ! $material->file_path) {
            $errors['content'] = ['Add the note text or a file.'];
        }
        if (! $this->placesFor($material)) {
            $errors['places'] = ['Choose at least one curriculum place.'];
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function requireAvailable(): void
    {
        if (! $this->available()) {
            throw ValidationException::withMessages(['setup' => ['The short note review tables are not set up yet.']]);
        }
    }
}
