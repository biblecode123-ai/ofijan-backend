<?php

namespace App\Http\Controllers\Api\V1\Admin\StudentManagement;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\StudentManagement\StudentProgressionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentProgressionController extends BaseController
{
    public function __construct(private readonly StudentProgressionService $progression)
    {
    }

    public function promote(Request $request): JsonResponse
    {
        $data = $request->validate([
            'from_level_id' => 'required|integer|exists:academic_levels,id',
            'to_level_id' => 'required|integer|exists:academic_levels,id',
            'section_id' => 'nullable|integer|exists:academic_sections,id',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'integer|exists:users,id',
            'academic_year' => 'nullable|string|max:20',
            'effective_date' => 'nullable|date',
            'reason' => 'nullable|string|max:500',
        ]);

        $result = $this->progression->promote($request->user(), $data);

        return $this->successResponse($result, 'Promotion processed.');
    }
}
