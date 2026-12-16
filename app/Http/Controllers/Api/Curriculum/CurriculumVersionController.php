<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Exceptions\CurriculumImportException;
use App\Http\Controllers\Controller;
use App\Models\CurriculumVersion;
use App\Models\Department;
use App\Services\Curriculum\CurriculumTransferService;
use App\Services\Curriculum\CurriculumVersionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Curriculum versions for one department: list, read, save, compare.
 * Admin only (see routes/curriculum.php).
 */
class CurriculumVersionController extends Controller
{
    public function __construct(
        private CurriculumVersionService $versions,
        private CurriculumTransferService $transfer
    ) {
    }

    /** GET /curriculum/versions/department/{departmentId} */
    public function index(int $departmentId): JsonResponse
    {
        if ($response = $this->unavailable()) {
            return $response;
        }

        if (! Department::whereKey($departmentId)->exists()) {
            return response()->json(['success' => false, 'message' => 'Department not found.'], 404);
        }

        $rows = CurriculumVersion::where('department_id', $departmentId)
            ->with('creator:id,name')
            ->orderByDesc('version_number')
            ->get(['id', 'department_id', 'version_number', 'label', 'source', 'schema_version', 'checksum', 'counts', 'note', 'created_by', 'created_at']);

        return response()->json(['success' => true, 'data' => $rows]);
    }

    /** GET /curriculum/versions/{id}: one version with its full snapshot. */
    public function show(int $id): JsonResponse
    {
        if ($response = $this->unavailable()) {
            return $response;
        }

        $version = CurriculumVersion::with('creator:id,name')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $version->makeVisible('snapshot'),
        ]);
    }

    /** POST /curriculum/versions/department/{departmentId}: save the current curriculum as a version. */
    public function store(Request $request, int $departmentId): JsonResponse
    {
        if ($response = $this->unavailable()) {
            return $response;
        }

        $validated = $request->validate([
            'label' => 'nullable|string|max:80',
            'note' => 'nullable|string|max:2000',
        ]);

        try {
            $version = $this->versions->snapshot(
                $departmentId,
                'manual',
                $validated['label'] ?? null,
                $validated['note'] ?? null,
                auth()->id(),
                true
            );
        } catch (CurriculumImportException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], $e->status());
        }

        return response()->json(['success' => true, 'data' => $version], 201);
    }

    /**
     * GET /curriculum/versions/compare?from={id}&to={id|current}
     * Records added, removed and changed between two versions, or between a
     * version and the department's curriculum as it is now.
     */
    public function compare(Request $request): JsonResponse
    {
        if ($response = $this->unavailable()) {
            return $response;
        }

        $validated = $request->validate([
            'from' => 'required|integer|min:1',
            'to' => 'required|string|max:20',
        ]);

        $from = CurriculumVersion::findOrFail((int) $validated['from']);

        if ($validated['to'] === 'current') {
            try {
                $toDocument = $this->transfer->exportDocument(null, (int) $from->department_id);
            } catch (CurriculumImportException $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], $e->status());
            }
            $toMeta = ['id' => null, 'version_number' => null, 'label' => 'Current curriculum'];
        } else {
            if (! ctype_digit($validated['to'])) {
                return response()->json(['success' => false, 'message' => 'to must be a version id or "current".'], 422);
            }
            $to = CurriculumVersion::findOrFail((int) $validated['to']);
            if ((int) $to->department_id !== (int) $from->department_id) {
                return response()->json(['success' => false, 'message' => 'Both versions must belong to the same department.'], 422);
            }
            $toDocument = $to->snapshot ?? [];
            $toMeta = ['id' => $to->id, 'version_number' => $to->version_number, 'label' => $to->label];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'department_id' => (int) $from->department_id,
                'from' => ['id' => $from->id, 'version_number' => $from->version_number, 'label' => $from->label],
                'to' => $toMeta,
                'diff' => CurriculumVersionService::diff($from->snapshot ?? [], $toDocument),
            ],
        ]);
    }

    private function unavailable(): ?JsonResponse
    {
        if ($this->versions->available()) {
            return null;
        }

        return response()->json([
            'success' => false,
            'message' => 'Curriculum versions are not set up on this server yet (the curriculum_versions table is missing).',
        ], 503);
    }
}
