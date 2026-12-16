<?php

namespace App\Services\Question;

use App\Models\Question;
use App\Models\QuestionRevision;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Keeps a full history of each question's content.
 *
 * Typical use around an edit:
 *   $revisions->captureOriginal($question);   // before changing anything
 *   ... change the question ...
 *   $revisions->recordApproved($question->fresh(), 'manual', $userId);
 *
 * captureOriginal saves the question as it is now as revision 1 the first
 * time a question is changed. recordApproved saves the new content and points
 * questions.current_revision_id at it, unless the content did not really
 * change. Student answers pick up current_revision_id when they are saved
 * (see StudentAnswer::booted), so results can show the version a student saw.
 */
class QuestionRevisionService
{
    /** Content fields compared to decide whether a revision is a real change. */
    public const CONTENT_FIELDS = [
        'question_text', 'question_type', 'question_image', 'explanation', 'answer',
        'options', 'matching_pairs', 'matching_data', 'blank_answer', 'essay_reference',
        'difficulty', 'domain', 'bloom_level', 'points', 'passage_id', 'group_id',
    ];

    private static ?bool $available = null;

    public function available(): bool
    {
        if (self::$available === null) {
            self::$available = Schema::hasTable('question_revisions')
                && Schema::hasColumn('questions', 'current_revision_id');
        }

        return self::$available;
    }

    /** For tests that create or drop the tables. */
    public static function resetAvailability(): void
    {
        self::$available = null;
    }

    /**
     * The content of a question as a plain array (decrypted). Option ids are
     * kept so old answers that point at a since-deleted option can still be
     * shown with the right text.
     */
    public function snapshot(Question $question): array
    {
        $question->loadMissing(['options', 'matchingPairs', 'blankAnswer', 'essayAnswer']);

        return [
            'question_id' => (int) $question->id,
            'question_text' => $question->question_text,
            'question_type' => $question->question_type,
            'question_image' => $question->question_image,
            'explanation' => $question->explanation,
            'answer' => $question->answer,
            'options' => $question->options
                ->sortBy('id')
                ->values()
                ->map(fn ($o) => [
                    'id' => (int) $o->id,
                    'label' => $o->option_label ?? null,
                    'text' => $o->option_text,
                    'is_correct' => (bool) $o->is_correct,
                ])->all(),
            'matching_pairs' => $question->matchingPairs
                ->sortBy('id')
                ->values()
                ->map(fn ($p) => ['left' => $p->left_item, 'right' => $p->right_item])
                ->all(),
            'matching_data' => $question->matching_data,
            'blank_answer' => $question->blankAnswer?->correct_answer,
            'essay_reference' => $question->essayAnswer?->reference_answer,
            'difficulty' => $question->difficulty,
            'domain' => $question->domain,
            'bloom_level' => $question->bloom_level,
            'points' => $question->points !== null ? (int) $question->points : null,
            'passage_id' => $question->passage_id !== null ? (int) $question->passage_id : null,
            'group_id' => $question->group_id !== null ? (int) $question->group_id : null,
            'curriculum' => [
                'course_id' => $question->course_id !== null ? (int) $question->course_id : null,
                'chapter_id' => $question->chapter_id !== null ? (int) $question->chapter_id : null,
                'topic_id' => $question->topic_id !== null ? (int) $question->topic_id : null,
                'sub_topic_id' => $question->sub_topic_id !== null ? (int) $question->sub_topic_id : null,
            ],
        ];
    }

    /**
     * The parts of a snapshot that count as content, normalised so that
     * option ids, ordering noise and whitespace do not register as changes.
     */
    public static function normalisedContent(array $snapshot): array
    {
        $text = fn ($v) => $v === null ? null : preg_replace('/\s+/u', ' ', trim((string) $v));

        $content = [];
        foreach (self::CONTENT_FIELDS as $field) {
            $value = $snapshot[$field] ?? null;
            if ($field === 'options') {
                $value = array_map(fn ($o) => [
                    'text' => $text($o['text'] ?? null),
                    'is_correct' => (bool) ($o['is_correct'] ?? false),
                ], is_array($value) ? $value : []);
            } elseif ($field === 'matching_pairs') {
                $value = array_map(fn ($p) => [
                    'left' => $text($p['left'] ?? null),
                    'right' => $text($p['right'] ?? null),
                ], is_array($value) ? $value : []);
            } elseif (is_string($value)) {
                $value = $text($value);
            }
            $content[$field] = $value;
        }

        return $content;
    }

    public static function contentHash(array $snapshot): string
    {
        return hash('sha256', json_encode(self::normalisedContent($snapshot), JSON_UNESCAPED_UNICODE));
    }

    /** Names of the content fields that differ between two snapshots. */
    public static function changedFields(array $before, array $after): array
    {
        $a = self::normalisedContent($before);
        $b = self::normalisedContent($after);
        $changed = [];
        foreach (self::CONTENT_FIELDS as $field) {
            if (json_encode($a[$field] ?? null) !== json_encode($b[$field] ?? null)) {
                $changed[] = $field;
            }
        }

        return $changed;
    }

    /**
     * Save the question as it is now as its "original" revision, if it has no
     * revisions yet. Safe to call before every edit.
     */
    public function captureOriginal(Question $question, ?int $userId = null): ?QuestionRevision
    {
        if (! $this->available()) {
            return null;
        }

        try {
            return DB::transaction(function () use ($question, $userId) {
                $exists = QuestionRevision::where('question_id', $question->id)->lockForUpdate()->exists();
                if ($exists) {
                    return null;
                }
                $snapshot = $this->snapshot($question);
                $revision = QuestionRevision::create([
                    'question_id' => $question->id,
                    'revision_number' => 1,
                    'status' => QuestionRevision::STATUS_ORIGINAL,
                    'source' => 'system',
                    'reason' => 'Saved before the first change',
                    'content_hash' => self::contentHash($snapshot),
                    'snapshot' => $snapshot,
                    'submitted_by' => $userId,
                ]);
                DB::table('questions')->where('id', $question->id)->whereNull('current_revision_id')
                    ->update(['current_revision_id' => $revision->id]);
                \App\Models\StudentAnswer::forgetRevisionCache((int) $question->id);

                return $revision;
            });
        } catch (\Throwable $e) {
            // History must never block an edit. Log and carry on.
            Log::warning('Could not save the original question revision', ['question_id' => $question->id, 'error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Save the question's current content as an approved revision and make it
     * current. Returns null when nothing changed since the current revision.
     */
    public function recordApproved(
        Question $question,
        string $source = 'manual',
        ?int $userId = null,
        ?string $reason = null,
        ?int $batchId = null
    ): ?QuestionRevision {
        if (! $this->available()) {
            return null;
        }

        try {
            return DB::transaction(function () use ($question, $source, $userId, $reason, $batchId) {
                $latest = QuestionRevision::where('question_id', $question->id)
                    ->lockForUpdate()
                    ->orderByDesc('revision_number')
                    ->first();

                $fresh = $question->fresh() ?? $question;
                $fresh->unsetRelation('options')->unsetRelation('matchingPairs')
                    ->unsetRelation('blankAnswer')->unsetRelation('essayAnswer');
                $snapshot = $this->snapshot($fresh);
                $hash = self::contentHash($snapshot);

                $currentId = DB::table('questions')->where('id', $question->id)->value('current_revision_id');
                $current = $currentId ? QuestionRevision::find($currentId) : null;
                $current ??= $latest;

                if ($current && $current->content_hash === $hash) {
                    return null;
                }

                $revision = QuestionRevision::create([
                    'question_id' => $question->id,
                    'revision_number' => ($latest?->revision_number ?? 0) + 1,
                    'status' => QuestionRevision::STATUS_APPROVED,
                    'source' => mb_substr($source, 0, 12),
                    'batch_id' => $batchId,
                    'reason' => $reason !== null ? mb_substr($reason, 0, 500) : null,
                    'content_hash' => $hash,
                    'snapshot' => $snapshot,
                    'changed_fields' => $current ? self::changedFields($current->snapshot ?? [], $snapshot) : null,
                    'submitted_by' => $userId,
                    'reviewed_by' => $userId,
                    'reviewed_at' => now(),
                ]);

                DB::table('questions')->where('id', $question->id)->update(['current_revision_id' => $revision->id]);
                \App\Models\StudentAnswer::forgetRevisionCache((int) $question->id);

                return $revision;
            });
        } catch (\Throwable $e) {
            Log::warning('Could not save a question revision', ['question_id' => $question->id, 'error' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Store suggested content as a "proposed" revision. It does not change
     * the question; approveProposed() does that after an administrator says yes.
     */
    public function createProposed(
        Question $question,
        array $snapshot,
        array $changedFields,
        string $source,
        ?int $batchId,
        ?int $userId,
        ?string $reason = null
    ): QuestionRevision {
        $this->captureOriginal($question, $userId);

        return DB::transaction(function () use ($question, $snapshot, $changedFields, $source, $batchId, $userId, $reason) {
            $latest = QuestionRevision::where('question_id', $question->id)
                ->lockForUpdate()
                ->max('revision_number');

            return QuestionRevision::create([
                'question_id' => $question->id,
                'revision_number' => ((int) $latest) + 1,
                'status' => QuestionRevision::STATUS_PROPOSED,
                'source' => mb_substr($source, 0, 12),
                'batch_id' => $batchId,
                'reason' => $reason !== null ? mb_substr($reason, 0, 500) : null,
                'content_hash' => self::contentHash($snapshot),
                'snapshot' => $snapshot,
                'changed_fields' => $changedFields,
                'submitted_by' => $userId,
            ]);
        });
    }

    /**
     * After a proposed revision's content has been written to the question,
     * turn it into the approved, current revision. The stored snapshot is
     * replaced with the question as it now really is.
     */
    public function markProposedApproved(QuestionRevision $revision, Question $question, ?int $userId): QuestionRevision
    {
        $fresh = $question->fresh() ?? $question;
        $fresh->unsetRelation('options')->unsetRelation('matchingPairs')
            ->unsetRelation('blankAnswer')->unsetRelation('essayAnswer');
        $snapshot = $this->snapshot($fresh);

        $currentId = DB::table('questions')->where('id', $question->id)->value('current_revision_id');
        $current = $currentId && (int) $currentId !== (int) $revision->id ? QuestionRevision::find($currentId) : null;

        $revision->forceFill([
            'status' => QuestionRevision::STATUS_APPROVED,
            'snapshot' => $snapshot,
            'content_hash' => self::contentHash($snapshot),
            'changed_fields' => $current ? self::changedFields($current->snapshot ?? [], $snapshot) : $revision->changed_fields,
            'reviewed_by' => $userId,
            'reviewed_at' => now(),
        ])->save();

        DB::table('questions')->where('id', $question->id)->update(['current_revision_id' => $revision->id]);
        \App\Models\StudentAnswer::forgetRevisionCache((int) $question->id);

        return $revision;
    }

    /** Close a proposed revision without applying it. */
    public function closeProposed(QuestionRevision $revision, string $status, ?int $userId): void
    {
        if ($revision->status !== QuestionRevision::STATUS_PROPOSED) {
            return;
        }
        $revision->forceFill(['status' => $status, 'reviewed_by' => $userId, 'reviewed_at' => now()])->save();
    }

    /**
     * The revision an answer was given against: the stored one, or for older
     * answers (null) the question's original revision.
     */
    public function revisionForAnswer(int $questionId, ?int $questionRevisionId): ?QuestionRevision
    {
        if (! $this->available()) {
            return null;
        }
        if ($questionRevisionId) {
            return QuestionRevision::find($questionRevisionId);
        }

        return QuestionRevision::where('question_id', $questionId)->orderBy('revision_number')->first();
    }
}
