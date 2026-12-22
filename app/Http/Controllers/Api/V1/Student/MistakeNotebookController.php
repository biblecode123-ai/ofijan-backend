<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\BaseController;
use App\Services\MistakeNotebookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MistakeNotebookController extends BaseController
{
    public function index(Request $request, MistakeNotebookService $notebook): JsonResponse
    {
        $validated = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
            'repeat_only' => ['sometimes', 'boolean'],
        ]);

        $data = $notebook->forStudent(
            (int) $request->user()->id,
            (int) ($validated['page'] ?? 1),
            (int) ($validated['per_page'] ?? 20),
            filter_var($validated['repeat_only'] ?? false, FILTER_VALIDATE_BOOLEAN),
        );

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
