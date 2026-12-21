<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Resources\V1\UniversityProgramResource;
use App\Models\University;
use App\Models\UniversityProgram;
use App\Services\UniversityImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * JSON import / export of university profile pages, and the programs list.
 *
 *   POST /universities/import            (admin, encoder)  body: JSON  ?dry_run=1
 *   GET  /universities/{id}/export       (admin, encoder)
 *   GET  /universities/{id}/programs     (public)
 *   PUT  /universities/{id}/programs     (admin, encoder)  body: {"programs": [...]}
 */
class UniversityImportController extends BaseController
{
    public function __construct(private UniversityImportService $service)
    {
    }

    public function import(Request $request)
    {
        // Accept a raw JSON body, or multipart with a `file` (.json) field.
        $payload = null;
        if ($request->hasFile('file')) {
            $request->validate(['file' => 'file|max:5120']);
            $payload = json_decode((string) file_get_contents($request->file('file')->getRealPath()), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return $this->errorResponse('The uploaded file is not valid JSON: '.json_last_error_msg(), 422);
            }
        } else {
            $payload = $request->json()->all();
            // { "data": ..., "dry_run": true } wrapper used by the CMS.
            if (isset($payload['data']) && is_array($payload['data'])) {
                $payload = $payload['data'];
            }
        }

        $dryRun = $request->boolean('dry_run') || (bool) $request->json('dry_run');

        $result = $this->service->import($this->service->extractItems($payload), $dryRun);

        if (! $result['ok']) {
            return response()->json([
                'success' => false,
                'message' => 'Nothing was imported. Fix the errors below and try again.',
                'data' => $result,
            ], 422);
        }

        $message = $dryRun
            ? 'Check passed. Nothing was saved (dry run).'
            : "Imported {$result['summary']['total']} universit".($result['summary']['total'] === 1 ? 'y' : 'ies').'.';

        return $this->successResponse($result, $message);
    }

    public function export(string $id)
    {
        $university = $this->find($id, withTrashed: false);
        if (! $university) {
            return $this->errorResponse('University not found', 404);
        }

        return $this->successResponse($this->service->export($university));
    }

    public function programs(Request $request, string $id)
    {
        $university = $this->find($id);
        if (! $university) {
            return $this->errorResponse('University not found', 404);
        }

        $query = UniversityProgram::with('campus')
            ->where('university_id', $university->id)
            ->orderBy('sort_order')->orderBy('id');

        $user = auth('sanctum')->user();
        $isStaff = $user && method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['admin', 'encoder']);
        if (! ($isStaff && $request->boolean('include_inactive'))) {
            $query->where('is_active', true);
        }

        return $this->successResponse(UniversityProgramResource::collection($query->get()));
    }

    /** Replaces the programs list (rows matched by name + degree level keep their ids). */
    public function syncPrograms(Request $request, string $id)
    {
        $university = $this->find($id);
        if (! $university) {
            return $this->errorResponse('University not found', 404);
        }

        $request->validate(['programs' => 'present|array']);

        [$programs, $errors] = $this->service->prepareProgramsOnly($university, $request->input('programs', []));
        if ($errors) {
            return $this->validationErrorResponse(['programs' => array_values(array_unique($errors))]);
        }

        $summary = DB::transaction(fn () => $this->service->syncPrograms($university, $programs));

        $saved = UniversityProgram::with('campus')
            ->where('university_id', $university->id)
            ->orderBy('sort_order')->orderBy('id')->get();

        return $this->successResponse([
            'summary' => $summary,
            'programs' => UniversityProgramResource::collection($saved),
        ], 'Programs saved');
    }

    private function find(string $id, bool $withTrashed = false): ?University
    {
        $query = $withTrashed ? University::withTrashed() : University::query();

        return is_numeric($id)
            ? $query->where('id', (int) $id)->first()
            : $query->where('slug', $id)->first();
    }
}
