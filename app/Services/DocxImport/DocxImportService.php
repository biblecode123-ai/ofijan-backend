<?php

namespace App\Services\DocxImport;

use App\Models\DocxImport;
use App\Models\DocxImportQuestion;
use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Orchestrates the DOCX workflow for one examination.
 *
 *   upload()   validate + store the package, then extract into reviewable drafts
 *   extract()  re-run extraction without touching the examination
 *   update()   let the teacher correct a draft (and re-check it)
 *   import()   write the selected drafts through DocxQuestionImporter
 *
 * The examination is never modified until import(): extraction is repeatable
 * and side-effect free as far as examination content is concerned.
 */
class DocxImportService
{
    /** Hard limit on the uploaded package (KB). */
    public const MAX_SIZE_KB = 20480;

    public const EXTENSION = 'docx';

    public function __construct(
        private readonly DocxExtractionService $extraction,
        private readonly DocxDraftFactory $drafts,
        private readonly DocxQuestionImporter $importer,
    ) {
    }

    /**
     * Store and extract an uploaded document.
     *
     * A document with the same checksum that was already imported into this exam
     * is NOT silently imported again: the existing import is returned so the
     * caller can tell the teacher it is a repeat.
     *
     * @param  array<string, mixed>  $options  force (re-import identical file)
     */
    public function upload(Exam $exam, User $actor, UploadedFile $file, array $options = []): DocxImport
    {
        $this->assertSupported($file);

        $checksum = hash_file('sha256', $file->getRealPath());
        $existing = DocxImport::where('exam_id', $exam->id)
            ->where('checksum', $checksum)
            ->whereIn('status', [DocxImport::STATUS_IMPORTED, DocxImport::STATUS_PARTIAL])
            ->latest('id')
            ->first();

        if ($existing && empty($options['force'])) {
            $existing->setAttribute('repeat_upload', true);

            return $existing;
        }

        $path = $file->storeAs(
            'docx-imports/' . $exam->id,
            Str::uuid()->toString() . '.' . self::EXTENSION,
            'local',
        );

        $import = DocxImport::create([
            'exam_id' => $exam->id,
            'user_id' => $actor->id,
            'original_filename' => $file->getClientOriginalName() ?: 'questions.docx',
            'stored_path' => $path,
            'checksum' => $checksum,
            'size' => (int) $file->getSize(),
            'status' => DocxImport::STATUS_UPLOADED,
            'settings' => array_filter([
                'topic_id' => $options['topic_id'] ?? null,
                'create_sections' => $options['create_sections'] ?? true,
            ], fn ($value) => $value !== null),
        ]);

        return $this->extract($import);
    }

    /**
     * Extract the stored package into draft rows. Replaces earlier drafts that
     * were never imported, so a teacher can retry after a backend update.
     */
    public function extract(DocxImport $import): DocxImport
    {
        $absolute = Storage::disk('local')->path($import->stored_path);

        $publicRoot = Storage::disk('public')->path('');
        $mediaDirectory = Storage::disk('public')->path('docx-imports/' . $import->id . '/media');

        try {
            $result = $this->extraction->extract($absolute, $mediaDirectory);
        } catch (InvalidDocxException $e) {
            $import->update([
                'status' => DocxImport::STATUS_FAILED,
                'error' => $e->getMessage(),
            ]);

            return $import->fresh();
        }

        $drafts = $this->drafts->build($result, rtrim($publicRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR);

        DB::transaction(function () use ($import, $drafts, $result) {
            $import->questions()
                ->whereIn('status', [DocxImportQuestion::STATUS_DRAFT, DocxImportQuestion::STATUS_FAILED])
                ->delete();

            foreach ($drafts as $index => $draft) {
                $import->questions()->create([
                    'position' => $index + 1,
                    'status' => DocxImportQuestion::STATUS_DRAFT,
                    'payload' => $draft,
                    'problems' => $draft['problems'],
                ]);
            }

            $import->update([
                'status' => DocxImport::STATUS_EXTRACTED,
                'stats' => $this->stats($import, $result['summary'] ?? [], $result['document'] ?? []),
                'warnings' => array_values($result['warnings'] ?? []),
                'error' => null,
            ]);
        });

        return $import->fresh(['questions']);
    }

    /**
     * Apply a teacher's corrections to one draft and re-check it.
     *
     * @param  array<string, mixed>  $changes
     */
    public function updateDraft(DocxImportQuestion $row, array $changes): DocxImportQuestion
    {
        if ($row->status === DocxImportQuestion::STATUS_IMPORTED) {
            throw new DocxImportException('Imported questions can no longer be changed here.');
        }

        $payload = array_merge($row->payload ?? [], array_intersect_key(
            $changes,
            array_flip([
                'question_text', 'question_type', 'options', 'answer', 'blank_answers',
                'explanation', 'expected_answer', 'points', 'difficulty', 'section',
                'matching', 'images', 'passage',
            ]),
        ));

        $payload['section'] = $this->normaliseSection($payload['section'] ?? null);
        $payload['points'] = max(1, (int) ($payload['points'] ?? 1));
        $payload['difficulty'] = in_array($payload['difficulty'] ?? null, DocxDraftFactory::DIFFICULTIES, true)
            ? $payload['difficulty']
            : null;

        try {
            $validated = $this->importer->validate($payload);
            $payload = array_merge($payload, $validated);
            $problems = [];
        } catch (DocxImportException $e) {
            $problems = array_map(
                fn (string $message) => ['code' => 'invalid_structure', 'message' => $message],
                $e->problems() ?: [$e->getMessage()],
            );
        }

        $row->update([
            'payload' => $payload,
            'problems' => $problems,
            'status' => DocxImportQuestion::STATUS_DRAFT,
            'error' => null,
        ]);

        return $row->fresh();
    }

    /**
     * Mark drafts as skipped (kept for the report) or restore them.
     */
    public function setSkipped(DocxImportQuestion $row, bool $skipped): DocxImportQuestion
    {
        if ($row->status === DocxImportQuestion::STATUS_IMPORTED) {
            throw new DocxImportException('Imported questions cannot be skipped.');
        }

        $row->update(['status' => $skipped ? DocxImportQuestion::STATUS_SKIPPED : DocxImportQuestion::STATUS_DRAFT]);

        return $row->fresh();
    }

    /**
     * Import the selected drafts, one transaction per question.
     *
     * A failing question never rolls back the ones already written; the report
     * says exactly which rows were imported, skipped or still need work.
     *
     * @param  array<int, int>  $ids  draft row ids (empty = every importable draft)
     * @param  array<string, mixed>  $options  approve, create_sections, topic_id
     * @return array<string, mixed>
     */
    public function import(DocxImport $import, User $actor, array $ids = [], array $options = []): array
    {
        $import->refresh();

        if (in_array($import->status, [DocxImport::STATUS_IMPORTING], true)) {
            throw new DocxImportException('This document is already being imported.');
        }

        $rows = $import->questions()
            ->when($ids !== [], fn ($query) => $query->whereIn('id', $ids))
            ->get();

        if ($rows->isEmpty()) {
            throw new DocxImportException('There are no question drafts to import.');
        }

        $options = array_merge($import->settings ?? [], $options);
        $existing = $this->fingerprintsFor($import->exam);

        $report = [
            'imported' => [],
            'skipped' => [],
            'failed' => [],
        ];

        $import->update(['status' => DocxImport::STATUS_IMPORTING, 'error' => null]);

        foreach ($rows as $row) {
            if ($row->status === DocxImportQuestion::STATUS_IMPORTED) {
                $report['skipped'][] = ['id' => $row->id, 'reason' => 'Already imported.'];
                continue;
            }

            if ($row->status === DocxImportQuestion::STATUS_SKIPPED) {
                $report['skipped'][] = ['id' => $row->id, 'reason' => 'Skipped during review.'];
                continue;
            }

            try {
                $question = $this->importer->import($import, $row->payload, $actor, $options, $existing);
                $existing[$this->importer->fingerprint($question->question_text)] = true;

                $row->update([
                    'status' => DocxImportQuestion::STATUS_IMPORTED,
                    'question_id' => $question->id,
                    'imported_at' => now(),
                    'error' => null,
                ]);

                $report['imported'][] = [
                    'id' => $row->id,
                    'question_id' => $question->id,
                    'position' => $row->position,
                ];
            } catch (DocxImportException $e) {
                if ($e->isDuplicate()) {
                    $row->update([
                        'status' => DocxImportQuestion::STATUS_SKIPPED,
                        'error' => $e->getMessage(),
                    ]);
                    $report['skipped'][] = ['id' => $row->id, 'reason' => $e->getMessage()];
                    continue;
                }

                $row->update(['error' => $e->getMessage()]);
                $report['failed'][] = [
                    'id' => $row->id,
                    'reason' => $e->getMessage(),
                    'problems' => $e->problems(),
                ];
            } catch (Throwable $e) {
                Log::error('DOCX question import failed', [
                    'docx_import_id' => $import->id,
                    'docx_import_question_id' => $row->id,
                    'exception' => $e,
                ]);
                $row->update(['error' => 'The question could not be saved.']);
                $report['failed'][] = ['id' => $row->id, 'reason' => 'The question could not be saved.'];
            }
        }

        if ($report['imported'] !== []) {
            $this->importer->resequence($import->exam);
        }

        $import->refresh();
        $total = $import->questions()->count();
        $importedCount = $import->questions()->where('status', DocxImportQuestion::STATUS_IMPORTED)->count();

        $status = match (true) {
            $importedCount === 0 => DocxImport::STATUS_FAILED,
            $importedCount < $total => DocxImport::STATUS_PARTIAL,
            default => DocxImport::STATUS_IMPORTED,
        };

        $import->update([
            'status' => $status,
            'imported_at' => $importedCount > 0 ? now() : $import->imported_at,
            'stats' => array_merge($import->stats ?? [], [
                'imported' => $importedCount,
                'remaining' => $total - $importedCount,
            ]),
            'error' => $status === DocxImport::STATUS_FAILED
                ? ($report['failed'][0]['reason'] ?? 'No question could be imported.')
                : null,
        ]);

        return [
            'import' => $this->present($import->fresh(['questions'])),
            'report' => $report,
            'summary' => [
                'detected' => $total,
                'imported' => $importedCount,
                'skipped' => count($report['skipped']),
                'failed' => count($report['failed']),
                'remaining' => $total - $importedCount,
            ],
        ];
    }

    /**
     * Remove an upload that was never imported (imported history is preserved).
     */
    public function delete(DocxImport $import): void
    {
        if ($import->questions()->where('status', DocxImportQuestion::STATUS_IMPORTED)->exists()) {
            throw new DocxImportException('This document has imported questions; the history is kept.');
        }

        Storage::disk('local')->delete($import->stored_path);
        Storage::disk('public')->deleteDirectory('docx-imports/' . $import->id);
        $import->delete();
    }

    /**
     * @return array<string, mixed>
     */
    public function present(DocxImport $import): array
    {
        $import->loadMissing(['questions', 'exam:id,exam_title', 'uploader:id,name,email']);

        return [
            'id' => $import->id,
            'exam_id' => $import->exam_id,
            'exam_title' => $import->exam?->exam_title,
            'uploaded_by' => $import->uploader ? [
                'id' => $import->uploader->id,
                'name' => $import->uploader->name,
            ] : null,
            'original_filename' => $import->original_filename,
            'size' => $import->size,
            'status' => $import->status,
            'stats' => $import->stats,
            'warnings' => $import->warnings ?? [],
            'error' => $import->error,
            'repeat_upload' => (bool) $import->getAttribute('repeat_upload'),
            'created_at' => $import->created_at,
            'imported_at' => $import->imported_at,
            'settings' => $import->settings,
            'questions' => $import->questions->map(fn (DocxImportQuestion $row) => $this->presentDraft($row)),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function presentDraft(DocxImportQuestion $row): array
    {
        $payload = $row->payload ?? [];

        return [
            'id' => $row->id,
            'position' => $row->position,
            'status' => $row->status,
            'question_id' => $row->question_id,
            'error' => $row->error,
            'imported_at' => $row->imported_at,
            'problems' => $row->problems ?? [],
            'payload' => $this->withPreviewUrls($payload),
            'can_import' => $row->isImportable(),
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function withPreviewUrls(array $payload): array
    {
        $decorate = function (array $images): array {
            return array_map(function (array $image) {
                $source = $image['source'] ?? null;
                $image['preview_url'] = $source && Storage::disk('public')->exists($source)
                    ? Storage::disk('public')->url($source)
                    : null;

                return $image;
            }, $images);
        };

        $payload['images'] = $decorate($payload['images'] ?? []);
        if (isset($payload['passage']['images'])) {
            $payload['passage']['images'] = $decorate($payload['passage']['images']);
        }

        return $payload;
    }

    private function assertSupported(UploadedFile $file): void
    {
        if (! $file->isValid()) {
            throw new InvalidDocxException('The upload did not complete; please try again.');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if ($extension !== self::EXTENSION) {
            throw new InvalidDocxException('Only .docx Word documents can be imported.');
        }

        if ($file->getSize() > self::MAX_SIZE_KB * 1024) {
            throw new InvalidDocxException('The document is larger than the ' . (int) (self::MAX_SIZE_KB / 1024) . ' MB limit.');
        }
    }

    /**
     * @param  array<string, mixed>  $extractionSummary
     * @param  array<string, mixed>  $document
     * @return array<string, mixed>
     */
    private function stats(DocxImport $import, array $extractionSummary, array $document): array
    {
        $byStatus = $extractionSummary['by_status'] ?? [];

        return [
            'detected' => (int) ($extractionSummary['total_questions'] ?? 0),
            'valid' => (int) ($extractionSummary['valid'] ?? 0),
            'needs_review' => (int) ($byStatus['needs_review'] ?? 0),
            'missing_answers' => (int) ($extractionSummary['missing_answers'] ?? 0),
            'invalid_structures' => (int) ($extractionSummary['invalid_structures'] ?? 0),
            'possible_duplicates' => (int) ($extractionSummary['possible_duplicates'] ?? 0),
            'missing_media' => (int) ($byStatus['missing_media'] ?? 0),
            'total_points' => (float) ($extractionSummary['total_points'] ?? 0),
            'passages' => (int) ($extractionSummary['passages'] ?? 0),
            'sections' => (int) ($extractionSummary['sections'] ?? 0),
            'images' => (int) ($extractionSummary['images'] ?? 0),
            'tables' => (int) ($extractionSummary['tables'] ?? 0),
            'by_type' => $extractionSummary['by_type'] ?? [],
            'media_extracted' => (int) ($document['media_extracted'] ?? 0),
        ];
    }

    /**
     * @return array<string, bool>
     */
    private function fingerprintsFor(Exam $exam): array
    {
        $fingerprints = [];

        $questions = Question::whereHas('exams', fn ($query) => $query->where('exams.id', $exam->id))
            ->select('id', 'question_text')
            ->get();

        foreach ($questions as $question) {
            $fingerprint = $this->importer->fingerprint((string) $question->question_text);
            if ($fingerprint !== '') {
                $fingerprints[$fingerprint] = true;
            }
        }

        return $fingerprints;
    }

    /**
     * @return array{title: string}|null
     */
    private function normaliseSection(mixed $section): ?array
    {
        if (is_string($section)) {
            $section = ['title' => $section];
        }
        if (! is_array($section)) {
            return null;
        }

        $title = trim((string) ($section['title'] ?? ''));

        return $title === '' ? null : ['title' => $title];
    }
}
