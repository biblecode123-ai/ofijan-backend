<?php

namespace App\Http\Controllers\Api\V1\Admin\StudentManagement;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\StudentManagement\StudentSectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentSectionController extends BaseController
{
    public function __construct(private readonly StudentSectionService $sections)
    {
    }

    public function roster(int $section): JsonResponse
    {
        return $this->successResponse($this->sections->roster($section), 'Section roster retrieved.');
    }

    public function assign(Request $request, int $section): JsonResponse
    {
        $data = $request->validate([
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'integer|exists:users,id',
            'reason' => 'nullable|string|max:500',
        ]);

        $result = $this->sections->assign(
            $request->user(),
            $section,
            $data['user_ids'],
            $data['reason'] ?? null,
        );

        return $this->successResponse($result, 'Section assignment processed.');
    }
}
