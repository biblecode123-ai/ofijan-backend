<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Http\Controllers\Controller;
use App\Services\Curriculum\CurriculumExportService;
use App\Services\Curriculum\CurriculumImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class CurriculumImportExportController extends Controller
{
    public const MAX_UPLOAD_BYTES = 5 * 1024 * 1024;

    public function __construct(
        private readonly CurriculumExportService $exporter,
        private readonly CurriculumImportService $importer
    ) {
    }

    /**
     * GET /api/v1/curriculum/export
     */
    public function export(Request $request): JsonResponse
    {
        $departmentId = $request->query('department_id');
        return response()->json($this->exporter->exportAll($departmentId));
    }

    /**
     * GET /api/v1/curriculum/export/{courseId}
     */
    public function exportCourse(int $courseId): JsonResponse
    {
        $document = $this->exporter->exportCourse($courseId);

        if (empty($document['curriculum'])) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found.',
            ], 404);
        }

        return response()->json($document);
    }

    /**
     * POST /api/v1/curriculum/import/validate
     * Read-only: never writes to the database.
     */
    public function validateImport(Request $request): JsonResponse
    {
        $payload = $this->payload($request, $error);

        if ($error !== null) {
            return $error;
        }

        return response()->json($this->importer->validate($payload));
    }

    /**
     * POST /api/v1/curriculum/import?strategy=create|skip|update
     */
    public function import(Request $request): JsonResponse
    {
        $strategy = (string) $request->query('strategy', 'create');

        if (! in_array($strategy, CurriculumImportService::STRATEGIES, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Unsupported import strategy.',
                'errors' => [[
                    'path' => 'strategy',
                    'message' => 'The strategy must be one of: ' . implode(', ', CurriculumImportService::STRATEGIES) . '.',
                ]],
            ], 422);
        }

        $payload = $this->payload($request, $error);

        if ($error !== null) {
            return $error;
        }

        $report = $this->importer->validate($payload);

        if (! $report['valid']) {
            return response()->json(['success' => false] + $report, 422);
        }

        try {
            $result = $this->importer->import($payload, $strategy);
        } catch (Throwable $exception) {
            Log::error('Curriculum import failed and was rolled back', [
                'user_id' => $request->user()?->id,
                'strategy' => $strategy,
                'exception' => $exception,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'The import failed and the transaction was rolled back. Nothing was saved.',
                'error' => config('app.debug') ? $exception->getMessage() : null,
            ], 500);
        }

        return response()->json(['success' => true] + $result);
    }

    /**
     * Reads and size-checks the raw JSON body. Returns an error response through
     * $error when the body cannot be processed.
     */
    private function payload(Request $request, ?JsonResponse &$error): array
    {
        $error = null;
        $raw = $request->getContent();

        if (strlen($raw) > self::MAX_UPLOAD_BYTES) {
            $error = response()->json([
                'success' => false,
                'message' => 'The uploaded file is larger than the 5 MB limit.',
                'errors' => [['path' => 'file', 'message' => 'Maximum upload size is 5 MB.']],
            ], 413);

            return [];
        }

        $decoded = json_decode($raw, true);

        if (! is_array($decoded)) {
            $error = response()->json([
                'success' => false,
                'message' => 'The uploaded content is not valid JSON.',
                'errors' => [['path' => 'file', 'message' => 'The file must contain a valid JSON object.']],
            ], 422);

            return [];
        }

        return $decoded;
    }
}
