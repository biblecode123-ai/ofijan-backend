<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Services\CurriculumMapping\CurriculumMappingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Admin API for question → curriculum mapping (see CurriculumMappingService).
 *
 *   GET  /api/v1/admin/question-mapping/departments/{department}/export
 *   POST /api/v1/admin/question-mapping/departments/{department}/validate   (dry run)
 *   POST /api/v1/admin/question-mapping/departments/{department}/apply
 *   GET  /api/v1/admin/question-mapping/batches?department_id=
 *   POST /api/v1/admin/question-mapping/batches/{batch}/revert
 *
 * validate/apply accept the mapping file as a multipart upload ("file") or
 * as the raw JSON request body.
 */
class QuestionCurriculumMappingController extends Controller
{
    /** Rows returned to the browser; the summary always counts all rows. */
    protected const MAX_ROWS_IN_RESPONSE = 500;

    public function __construct(protected CurriculumMappingService $service)
    {
    }

    public function export(Department $department)
    {
        $data = $this->service->export($department);
        $filename = 'department-'.$department->id.'-curriculum-mapping-'.now()->format('Ymd-His').'.json';

        return response()->json($data, 200, [
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function validateMapping(Request $request, Department $department): JsonResponse
    {
        [$payload, $fileName, $error] = $this->readPayload($request);
        if ($error) {
            return response()->json(['ok' => false, 'message' => $error, 'file_errors' => [$error]], 422);
        }

        $result = $this->service->validate($department, $payload);

        return response()->json($this->shape($result, $fileName), $result['ok'] ? 200 : 422);
    }

    public function apply(Request $request, Department $department): JsonResponse
    {
        [$payload, $fileName, $error] = $this->readPayload($request);
        if ($error) {
            return response()->json(['ok' => false, 'message' => $error, 'file_errors' => [$error]], 422);
        }

        $result = $this->service->apply($department, $payload, optional($request->user())->id, 'api', $fileName);

        return response()->json($this->shape($result, $fileName) + ['batch_id' => $result['batch_id'] ?? null], $result['ok'] ? 200 : 422);
    }

    public function batches(Request $request): JsonResponse
    {
        $deptId = $request->integer('department_id') ?: null;

        return response()->json(['ok' => true, 'data' => $this->service->batches($deptId)]);
    }

    public function revert(Request $request, int $batch): JsonResponse
    {
        try {
            $result = $this->service->revert($batch, optional($request->user())->id);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 404);
        }

        return response()->json(['ok' => true] + $result);
    }

    /** @return array{0: mixed, 1: ?string, 2: ?string} */
    protected function readPayload(Request $request): array
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            if (! $file->isValid()) {
                return [null, null, 'The upload failed. Please try again.'];
            }
            if ($file->getSize() > 50 * 1024 * 1024) {
                return [null, null, 'The file is larger than 50 MB.'];
            }
            $decoded = json_decode((string) file_get_contents($file->getRealPath()), true);
            if (! is_array($decoded)) {
                return [null, null, 'The file is not valid JSON: '.json_last_error_msg()];
            }

            return [$decoded, $file->getClientOriginalName(), null];
        }

        $decoded = $request->json()->all();
        if (! is_array($decoded) || $decoded === []) {
            return [null, null, 'Send the mapping file as "file" (upload) or as the JSON body.'];
        }

        return [$decoded, null, null];
    }

    protected function shape(array $result, ?string $fileName): array
    {
        $rows = $result['rows'] ?? [];
        // Errors first so they are always visible, then the rest.
        usort($rows, fn ($a, $b) => ($a['status'] === 'error' ? 0 : 1) <=> ($b['status'] === 'error' ? 0 : 1) ?: $a['row'] <=> $b['row']);

        return [
            'ok' => $result['ok'],
            // fetchApi in the CMS shows "message" when a request fails.
            'message' => $result['ok'] ? null : implode(' ', $result['file_errors'] ?? ['The file could not be read.']),
            'file_name' => $fileName,
            'file_errors' => $result['file_errors'] ?? [],
            'summary' => $result['summary'] ?? null,
            'rows' => array_slice($rows, 0, self::MAX_ROWS_IN_RESPONSE),
            'rows_truncated' => count($rows) > self::MAX_ROWS_IN_RESPONSE,
        ];
    }
}
