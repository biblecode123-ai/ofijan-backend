<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Http\Controllers\Controller;
use App\Services\Curriculum\BlueprintService;
use App\Models\Blueprint;
use App\Models\BlueprintArea;
use App\Models\BlueprintCompetency;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlueprintController extends Controller
{
    public function __construct(
        private BlueprintService $blueprintService
    ) {}

    public function index(int $departmentId): JsonResponse
    {
        $blueprints = Blueprint::where('department_id', $departmentId)
            ->with(['areas' => function ($q) {
                $q->withCount('questions');
            }])
            ->get();

        return response()->json(['data' => $blueprints]);
    }

    public function tree(int $departmentId): JsonResponse
    {
        return response()->json([
            'data' => $this->blueprintService->getBlueprintTree($departmentId),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $blueprint = $this->blueprintService->createBlueprint($validated);
        return response()->json(['data' => $blueprint], 201);
    }

    public function show(int $id): JsonResponse
    {
        $blueprint = Blueprint::with(['areas.competencies', 'areas.questions'])->findOrFail($id);
        return response()->json(['data' => $blueprint]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        return response()->json([
            'data' => $this->blueprintService->updateBlueprint($id, $validated),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->blueprintService->deleteBlueprint($id);
        return response()->json(['message' => 'Blueprint deleted']);
    }

    public function coverage(int $id): JsonResponse
    {
        return response()->json([
            'data' => $this->blueprintService->getBlueprintCoverage($id),
        ]);
    }

    public function availableQuestions(Request $request, int $id): JsonResponse
    {
        $courseId = $request->query('course_id');
        return response()->json([
            'data' => $this->blueprintService->getAvailableQuestionsForBlueprint($id, $courseId),
        ]);
    }

    public function storeArea(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'blueprint_id' => 'required|exists:blueprints,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight_percentage' => 'required|numeric|min:0|max:100',
            'order_index' => 'nullable|integer|min:0',
        ]);

        return response()->json(['data' => $this->blueprintService->createArea($validated)], 201);
    }

    public function updateArea(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'weight_percentage' => 'sometimes|numeric|min:0|max:100',
            'order_index' => 'nullable|integer|min:0',
        ]);

        return response()->json(['data' => $this->blueprintService->updateArea($id, $validated)]);
    }

    public function destroyArea(int $id): JsonResponse
    {
        $this->blueprintService->deleteArea($id);
        return response()->json(['message' => 'Blueprint area deleted']);
    }

    public function storeCompetency(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'blueprint_area_id' => 'required|exists:blueprint_areas,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order_index' => 'nullable|integer|min:0',
        ]);

        return response()->json(['data' => $this->blueprintService->createCompetency($validated)], 201);
    }

    public function updateCompetency(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'order_index' => 'nullable|integer|min:0',
        ]);

        return response()->json(['data' => $this->blueprintService->updateCompetency($id, $validated)]);
    }

    public function destroyCompetency(int $id): JsonResponse
    {
        $this->blueprintService->deleteCompetency($id);
        return response()->json(['message' => 'Competency deleted']);
    }

    public function linkQuestion(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'blueprint_area_id' => 'required|exists:blueprint_areas,id',
            'competency_id' => 'nullable|exists:blueprint_competencies,id',
            'weight' => 'nullable|numeric|min:0|max:1',
        ]);

        $this->blueprintService->linkQuestionToBlueprint(
            $validated['question_id'],
            $validated['blueprint_area_id'],
            $validated['competency_id'] ?? null,
            $validated['weight'] ?? 1.00
        );

        return response()->json(['message' => 'Question linked to blueprint']);
    }

    public function unlinkQuestion(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'blueprint_area_id' => 'required|exists:blueprint_areas,id',
        ]);

        $this->blueprintService->unlinkQuestionFromBlueprint(
            $validated['question_id'],
            $validated['blueprint_area_id']
        );

        return response()->json(['message' => 'Question unlinked from blueprint']);
    }
}
