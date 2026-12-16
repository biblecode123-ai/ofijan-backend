<?php

namespace App\Http\Controllers\Api\V1\Admin\StudentManagement;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\StudentImportBatch;
use App\Services\StudentManagement\StudentRegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentImportController extends BaseController
{
    public function __construct(private readonly StudentRegistrationService $registration)
    {
    }

    public function preview(Request $request): JsonResponse
    {
        $data = $request->validate([
            'source' => 'nullable|in:csv,xlsx,manual',
            'original_filename' => 'nullable|string|max:255',
            'context' => 'required|array',
            'context.department_id' => 'required|integer|exists:departments,id',
            'context.academic_program_id' => 'nullable|integer|exists:academic_programs,id',
            'context.academic_level_id' => 'nullable|integer|exists:academic_levels,id',
            'context.academic_section_id' => 'nullable|integer|exists:academic_sections,id',
            'context.admission_batch_id' => 'nullable|integer|exists:admission_batches,id',
            'context.academic_year' => 'nullable|string|max:20',
            'rows' => 'required|array|min:1',
            'rows.*' => 'array',
        ]);

        $batch = $this->registration->preview(
            $request->user(),
            $data['context'],
            $data['rows'],
            $data['source'] ?? 'manual',
            $data['original_filename'] ?? null,
        );

        return $this->createdResponse($this->batchPayload($batch), 'Import preview created.');
    }

    public function commit(Request $request, int $batch): JsonResponse
    {
        $data = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $model = StudentImportBatch::find($batch);

        if (! $model) {
            return $this->notFoundResponse('Import batch not found.');
        }

        $result = $this->registration->commit($request->user(), $model, $data['reason'] ?? null);

        return $this->successResponse([
            'imported' => $result['imported'],
            'failed' => $result['failed'],
            'skipped' => $result['skipped'],
            'batch' => $this->batchPayload($result['batch']),
        ], 'Import committed.');
    }

    public function show(int $batch): JsonResponse
    {
        $model = StudentImportBatch::with('rows')->find($batch);

        if (! $model) {
            return $this->notFoundResponse('Import batch not found.');
        }

        return $this->successResponse($this->batchPayload($model), 'Import batch retrieved.');
    }

    private function batchPayload(StudentImportBatch $batch): array
    {
        $rows = $batch->relationLoaded('rows')
            ? $batch->rows->sortBy('row_number')->values()
            : $batch->rows()->orderBy('row_number')->get();

        return [
            'id' => $batch->id,
            'source' => $batch->source,
            'original_filename' => $batch->original_filename,
            'status' => $batch->status,
            'total_rows' => $batch->total_rows,
            'valid_rows' => $batch->valid_rows,
            'invalid_rows' => $batch->invalid_rows,
            'structure' => $batch->structure,
            'committed_at' => $batch->committed_at?->toIso8601String(),
            'rows' => $rows->map(fn ($row) => [
                'row_number' => $row->row_number,
                'student_id' => $row->student_id,
                'name' => trim(implode(' ', array_filter([$row->first_name, $row->middle_name, $row->last_name]))),
                'email' => $row->email,
                'status' => $row->status,
                'errors' => $row->errors,
                'user_id' => $row->user_id,
            ])->all(),
        ];
    }
}
