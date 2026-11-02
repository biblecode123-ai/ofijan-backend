<?php

namespace App\Http\Controllers\Api\V1\Teacher;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\DocxImport;
use App\Models\DocxImportQuestion;
use App\Models\Exam;
use App\Services\DocxImport\DocxImportException;
use App\Services\DocxImport\DocxImportService;
use App\Services\DocxImport\DocxTemplateBuilder;
use App\Services\DocxImport\InvalidDocxException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpWord\IOFactory;

/**
 * DOCX question import for one examination.
 *
 * Every endpoint is scoped to an examination the acting teacher owns (admins
 * pass the ownership check for every examination), so a draft can never be
 * imported into somebody else's paper. Nothing is written to the examination
 * until POST /import.
 */
class TeacherDocxImportController extends BaseController
{
    public function __construct(
        private readonly DocxImportService $imports,
        private readonly DocxTemplateBuilder $template,
    ) {
    }

    /** GET /v1/teacher/real-exams/{examId}/docx-imports — upload history. */
    public function index(Request $request, int $examId): JsonResponse
    {
        $exam = $this->findExam($request, $examId);
        if (! $exam) {
            return $this->notFoundResponse('Examination not found.');
        }

        $imports = DocxImport::with('uploader:id,name')
            ->where('exam_id', $exam->id)
            ->latest('id')
            ->limit(50)
            ->get()
            ->map(fn (DocxImport $import) => [
                'id' => $import->id,
                'original_filename' => $import->original_filename,
                'size' => $import->size,
                'status' => $import->status,
                'stats' => $import->stats,
                'error' => $import->error,
                'uploaded_by' => $import->uploader?->name,
                'created_at' => $import->created_at,
                'imported_at' => $import->imported_at,
            ]);

        return $this->successResponse(['items' => $imports], 'Import history retrieved successfully.');
    }

    /** POST /v1/teacher/real-exams/{examId}/docx-imports — upload + extract. */
    public function store(Request $request, int $examId): JsonResponse
    {
        $exam = $this->findExam($request, $examId);
        if (! $exam) {
            return $this->notFoundResponse('Examination not found.');
        }

        $request->validate([
            'file' => 'required|file|max:' . DocxImportService::MAX_SIZE_KB,
            'force' => 'sometimes|boolean',
            'topic_id' => 'sometimes|nullable|integer|exists:topics,id',
            'create_sections' => 'sometimes|boolean',
        ]);

        try {
            $import = $this->imports->upload($exam, $request->user(), $request->file('file'), [
                'force' => $request->boolean('force'),
                'topic_id' => $request->input('topic_id'),
                'create_sections' => $request->boolean('create_sections', true),
            ]);

            return $this->createdResponse(
                $this->imports->present($import),
                $import->status === DocxImport::STATUS_FAILED
                    ? 'The document was uploaded but could not be read.'
                    : 'Document extracted. Review the questions before importing.',
            );
        } catch (InvalidDocxException $e) {
            return $this->errorResponse($e->getMessage(), 422);
        } catch (\Throwable $e) {
            Log::error('DOCX upload failed', ['exam_id' => $exam->id, 'exception' => $e]);

            return $this->serverErrorResponse('The document could not be processed.', $e);
        }
    }

    /** GET /v1/teacher/docx-imports/{id} — import with its drafts. */
    public function show(Request $request, int $id): JsonResponse
    {
        $import = $this->findImport($request, $id);
        if (! $import) {
            return $this->notFoundResponse('Import not found.');
        }

        return $this->successResponse($this->imports->present($import), 'Import retrieved successfully.');
    }

    /** POST /v1/teacher/docx-imports/{id}/extract — re-run extraction. */
    public function extract(Request $request, int $id): JsonResponse
    {
        $import = $this->findImport($request, $id);
        if (! $import) {
            return $this->notFoundResponse('Import not found.');
        }

        if ($import->questions()->where('status', DocxImportQuestion::STATUS_IMPORTED)->exists()) {
            return $this->errorResponse('Questions from this document have already been imported.', 409);
        }

        $import = $this->imports->extract($import);

        if ($import->status === DocxImport::STATUS_FAILED) {
            return $this->errorResponse($import->error ?: 'The document could not be read.', 422);
        }

        return $this->successResponse($this->imports->present($import), 'Document extracted again.');
    }

    /** PATCH /v1/teacher/docx-imports/{id}/questions/{questionId} — edit a draft. */
    public function updateQuestion(Request $request, int $id, int $questionId): JsonResponse
    {
        $row = $this->findDraft($request, $id, $questionId);
        if (! $row) {
            return $this->notFoundResponse('Question draft not found.');
        }

        try {
            $row = $this->imports->updateDraft($row, $request->all());

            return $this->successResponse($this->imports->presentDraft($row), 'Question updated.');
        } catch (DocxImportException $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
    }

    /** POST .../questions/{questionId}/skip — keep the draft but leave it out. */
    public function skipQuestion(Request $request, int $id, int $questionId): JsonResponse
    {
        return $this->toggleSkip($request, $id, $questionId, true);
    }

    /** POST .../questions/{questionId}/restore — bring a skipped draft back. */
    public function restoreQuestion(Request $request, int $id, int $questionId): JsonResponse
    {
        return $this->toggleSkip($request, $id, $questionId, false);
    }

    /** POST /v1/teacher/docx-imports/{id}/import — write approved drafts. */
    public function import(Request $request, int $id): JsonResponse
    {
        $import = $this->findImport($request, $id);
        if (! $import) {
            return $this->notFoundResponse('Import not found.');
        }

        $request->validate([
            'question_ids' => 'sometimes|array',
            'question_ids.*' => 'integer',
            'approve' => 'sometimes|boolean',
            'create_sections' => 'sometimes|boolean',
            'topic_id' => 'sometimes|nullable|integer|exists:topics,id',
        ]);

        try {
            $result = $this->imports->import(
                $import,
                $request->user(),
                array_map('intval', $request->input('question_ids', [])),
                [
                    'approve' => $request->boolean('approve'),
                    'create_sections' => $request->boolean('create_sections', true),
                    'topic_id' => $request->input('topic_id'),
                ],
            );

            $message = $result['summary']['imported'] > 0
                ? $result['summary']['imported'] . ' question' . ($result['summary']['imported'] === 1 ? '' : 's') . ' imported.'
                : 'No question could be imported.';

            return $this->successResponse($result, $message);
        } catch (DocxImportException $e) {
            return $this->errorResponse($e->getMessage(), 422);
        } catch (\Throwable $e) {
            Log::error('DOCX import failed', ['docx_import_id' => $import->id, 'exception' => $e]);

            return $this->serverErrorResponse('The import failed. No question was saved.', $e);
        }
    }

    /** DELETE /v1/teacher/docx-imports/{id} — remove an unimported upload. */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $import = $this->findImport($request, $id);
        if (! $import) {
            return $this->notFoundResponse('Import not found.');
        }

        try {
            $this->imports->delete($import);

            return $this->noContentResponse('Upload removed.');
        } catch (DocxImportException $e) {
            return $this->errorResponse($e->getMessage(), 409);
        }
    }

    /** GET /v1/teacher/docx-imports/template — the official Word template. */
    public function template()
    {
        $word = $this->template->build();
        $path = tempnam(sys_get_temp_dir(), 'ofijan-template-') . '.docx';

        IOFactory::createWriter($word, 'Word2007')->save($path);

        return response()->download($path, DocxTemplateBuilder::FILENAME, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    private function toggleSkip(Request $request, int $id, int $questionId, bool $skipped): JsonResponse
    {
        $row = $this->findDraft($request, $id, $questionId);
        if (! $row) {
            return $this->notFoundResponse('Question draft not found.');
        }

        try {
            $row = $this->imports->setSkipped($row, $skipped);

            return $this->successResponse($this->imports->presentDraft($row), $skipped ? 'Question skipped.' : 'Question restored.');
        } catch (DocxImportException $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
    }

    /**
     * An examination the acting teacher may manage. Admins manage every exam;
     * teachers only their own.
     */
    private function findExam(Request $request, int $id): ?Exam
    {
        $user = $request->user();

        $query = Exam::whereKey($id);
        if (! $user->hasAnyRole(['admin'])) {
            $query->where('created_by', $user->id);
        }

        return $query->first();
    }

    private function findImport(Request $request, int $id): ?DocxImport
    {
        $import = DocxImport::with('exam')->find($id);
        if (! $import) {
            return null;
        }

        $exam = $this->findExam($request, $import->exam_id);

        return $exam ? $import : null;
    }

    private function findDraft(Request $request, int $importId, int $questionId): ?DocxImportQuestion
    {
        $import = $this->findImport($request, $importId);
        if (! $import) {
            return null;
        }

        return DocxImportQuestion::where('docx_import_id', $import->id)->find($questionId);
    }
}
