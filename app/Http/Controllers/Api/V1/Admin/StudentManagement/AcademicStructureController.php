<?php

namespace App\Http\Controllers\Api\V1\Admin\StudentManagement;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\StudentManagement\StudentStructureService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AcademicStructureController extends BaseController
{
    public function __construct(private readonly StudentStructureService $structure)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'department_id' => 'nullable|integer|exists:departments,id',
        ]);

        return $this->successResponse(
            $this->structure->tree(isset($data['department_id']) ? (int) $data['department_id'] : null),
            'Academic structure retrieved.',
        );
    }

    public function storeProgram(Request $request): JsonResponse
    {
        $data = $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
            'name' => 'required|string|max:150',
            'code' => 'required|string|max:30',
            'level_type' => 'nullable|string|max:50',
            'duration_years' => 'nullable|integer|min:1|max:10',
            'is_active' => 'nullable|boolean',
        ]);

        $program = $this->structure->createProgram($request->user(), $data);

        return $this->createdResponse($program, 'Program created.');
    }

    public function storeLevel(Request $request): JsonResponse
    {
        $data = $request->validate([
            'department_id' => 'required|integer|exists:departments,id',
            'name' => 'required|string|max:100',
            'level_type' => 'nullable|string|max:50',
            'program_type' => 'nullable|string|max:50',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $level = $this->structure->createLevel($request->user(), $data);

        return $this->createdResponse($level, 'Academic level created.');
    }

    public function storeSection(Request $request): JsonResponse
    {
        $data = $request->validate([
            'academic_level_id' => 'required|integer|exists:academic_levels,id',
            'name' => 'required|string|max:100',
            'capacity' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $section = $this->structure->createSection($request->user(), $data);

        return $this->createdResponse($section, 'Section created.');
    }

    public function storeBatch(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'academic_year' => 'nullable|string|max:20',
            'intake_year' => 'nullable|integer|min:1990|max:2100',
            'is_active' => 'nullable|boolean',
        ]);

        $batch = $this->structure->createBatch($request->user(), $data);

        return $this->createdResponse($batch, 'Admission batch created.');
    }
}
