<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Exceptions\CurriculumImportException;
use App\Http\Controllers\Controller;
use App\Services\Curriculum\CurriculumTransferService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use JsonException;
use Throwable;

/**
 * JSON export / validate / import for the curriculum hierarchy.
 *
 * Registered twice, mirroring the rest of the API:
 *   /api/v1/curriculum/...  (what the CMS calls)
 *   /api/curriculum/...     (legacy mirror)
 *
 * Both are restricted to authenticated admins.
 */
class CurriculumTransferController extends Controller
{
    public function __construct(private CurriculumTransferService $service)
    {
    }

    public function exportAll(): JsonResponse
    {
        try {
            $document = $this->service->exportDocument();

            return $this->download($document, 'ofijan-curriculum-'.now()->format('Y-m-d').'.json');
        } catch (Throwable $e) {
            Log::error('Curriculum export all failed: '.$e->getMessage(), [
                'exception' => $e,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An unexpected server error occurred during export.',
            ], 500);
        }
    }

    public function exportCourse(mixed $courseId): JsonResponse
    {
        if (!is_numeric($courseId) || (int) $courseId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid course ID.',
            ], 422);
        }

        $courseId = (int) $courseId;

        try {
            $document = $this->service->exportDocument($courseId);
            $courseName = $document['curriculum'][0]['course']['name'] ?? 'course-'.$courseId;
            $slug = Str::slug($courseName);
            $filename = 'ofijan-curriculum-course-'.$slug.'-'.$courseId.'-'.now()->format('Y-m-d').'.json';

            return $this->download($document, $filename);
        } catch (CurriculumImportException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], $exception->status());
        } catch (Throwable $e) {
            Log::error('Curriculum course export failed: '.$e->getMessage(), [
                'course_id' => $courseId,
                'exception' => $e,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An unexpected server error occurred during export.',
            ], 500);
        }
    }

    public function exportDepartment(mixed $departmentId): JsonResponse
    {
        if (!is_numeric($departmentId) || (int) $departmentId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid department ID.',
            ], 422);
        }

        $departmentId = (int) $departmentId;

        try {
            $document = $this->service->exportDocument(null, $departmentId);
            $deptName = $document['department']['name'] ?? 'department-'.$departmentId;
            $slug = Str::slug($deptName);
            $filename = 'ofijan-curriculum-'.$slug.'-'.$departmentId.'-'.now()->format('Y-m-d').'.json';

            return $this->download($document, $filename);
        } catch (CurriculumImportException $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], $exception->status());
        } catch (Throwable $e) {
            Log::error('Curriculum department export failed: '.$e->getMessage(), [
                'department_id' => $departmentId,
                'exception' => $e,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An unexpected server error occurred during export.',
            ], 500);
        }
    }

    /**
     * Dry run. Never writes; always answers 200 with a report the CMS renders
     * (errors, warnings, duplicates, per-strategy projections).
     */
    public function validateImport(Request $request): JsonResponse
    {
        $payload = $this->decodePayload($request);

        if ($payload instanceof JsonResponse) {
            return $payload;
        }

        $targetDeptId = $request->query('department_id') ?? $request->input('department_id');
        $targetDeptId = is_numeric($targetDeptId) && (int) $targetDeptId > 0 ? (int) $targetDeptId : null;

        return response()->json($this->service->buildValidationReport($payload, $targetDeptId));
    }

    /**
     * Validate and import inside one transaction. An invalid document answers
     * 422 with the same report the preview shows; a failed write answers 500
     * and leaves the database untouched.
     */
    public function import(Request $request): JsonResponse
    {
        $payload = $this->decodePayload($request);

        if ($payload instanceof JsonResponse) {
            return $payload;
        }

        $strategy = (string) ($request->query('strategy') ?? $request->input('strategy', 'create'));
        $targetDeptId = $request->query('department_id') ?? $request->input('department_id');
        $targetDeptId = is_numeric($targetDeptId) && (int) $targetDeptId > 0 ? (int) $targetDeptId : null;

        try {
            return response()->json($this->service->import($payload, $strategy, $targetDeptId));
        } catch (CurriculumImportException $exception) {
            return $this->handleImportException($exception);
        } catch (Throwable $exception) {
            Log::error('Curriculum import failed and was rolled back', [
                'strategy' => $strategy,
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

    public function importDepartment(Request $request, mixed $departmentId): JsonResponse
    {
        if (!is_numeric($departmentId) || (int) $departmentId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid department ID.',
            ], 422);
        }

        $payload = $this->decodePayload($request);

        if ($payload instanceof JsonResponse) {
            return $payload;
        }

        $strategy = (string) ($request->query('strategy') ?? $request->input('strategy', 'create'));

        try {
            return response()->json($this->service->importForDepartment($payload, (int)$departmentId, $strategy));
        } catch (CurriculumImportException $exception) {
            return $this->handleImportException($exception);
        } catch (Throwable $exception) {
            Log::error('Curriculum department import failed and was rolled back', [
                'department_id' => $departmentId,
                'strategy' => $strategy,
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

    private function handleImportException(CurriculumImportException $exception): JsonResponse
    {
        $body = [
            'success' => false,
            'message' => $exception->getMessage(),
        ];

        if ($exception->report !== null) {
            $body += [
                'valid' => (bool) ($exception->report['valid'] ?? false),
                'schema_version' => $exception->report['schema_version'] ?? null,
                'totals' => $exception->report['totals'] ?? [],
                'errors' => $exception->report['errors'] ?? [],
                'warnings' => $exception->report['warnings'] ?? [],
                'duplicates' => $exception->report['duplicates'] ?? [],
            ];
        } else {
            $body['errors'] = [['path' => '$', 'message' => $exception->getMessage()]];
        }

        return response()->json($body, $exception->status());
    }

    private function download(array $document, string $filename): JsonResponse
    {
        return response()
            ->json($document)
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }

    /**
     * @return array<string, mixed>|JsonResponse
     */
    private function decodePayload(Request $request): array|JsonResponse
    {
        $content = $request->getContent();

        if ($content === '') {
            return $this->invalidPayload('The request body is empty. Upload a curriculum JSON document.');
        }

        if (strlen($content) > CurriculumTransferService::MAX_PAYLOAD_BYTES) {
            return response()->json([
                'success' => false,
                'valid' => false,
                'message' => 'The uploaded file is larger than the 10 MB import limit.',
                'schema_version' => null,
                'totals' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
                'errors' => [['path' => '$', 'message' => 'The uploaded file is larger than the 10 MB import limit.']],
                'warnings' => [],
                'duplicates' => [],
            ], 413);
        }

        try {
            $decoded = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            return $this->invalidPayload('The uploaded file is not valid JSON: '.$exception->getMessage());
        }

        if (!is_array($decoded)) {
            return $this->invalidPayload('The uploaded file must contain a single JSON object.');
        }

        return $decoded;
    }

    private function invalidPayload(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'valid' => false,
            'message' => $message,
            'schema_version' => null,
            'totals' => ['courses' => 0, 'chapters' => 0, 'topics' => 0, 'subtopics' => 0],
            'errors' => [['path' => '$', 'message' => $message]],
            'warnings' => [],
            'duplicates' => [],
        ], 422);
    }
}
