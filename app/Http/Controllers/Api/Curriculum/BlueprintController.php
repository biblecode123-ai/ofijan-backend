<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Http\Controllers\Controller;
use App\Services\Curriculum\BlueprintService;
use App\Models\Blueprint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlueprintController extends Controller
{
    public function __construct(
        private BlueprintService $blueprintService
    ) {}

    public function index(int $departmentId): JsonResponse
    {
        // dd(auth()->user()->role->slug);
        $blueprints = Blueprint::where('department_id', $departmentId)
            ->withCount('themes')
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
            'name' => 'nullable|string|max:255',
            'academic_year_ec' => 'required|string|max:255',
            'published_date' => 'nullable|string|max:255',
            'compiled_by' => 'nullable|string',
        ]);

        $blueprint = $this->blueprintService->createBlueprint($validated);
        return response()->json(['data' => $blueprint], 201);
    }

    public function show(int $id): JsonResponse
    {
        $blueprint = $this->blueprintService->getBlueprint($id);
        return response()->json(['data' => $blueprint]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'academic_year_ec' => 'sometimes|string|max:255',
            'published_date' => 'nullable|string|max:255',
            'compiled_by' => 'nullable|string',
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

    // Theme CRUD
    public function storeTheme(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'blueprint_id' => 'required|exists:blueprints,id',
            'name' => 'required|string|max:255',
            'theme_share_percentage' => 'required|numeric|min:0|max:100',
        ]);

        return response()->json(['data' => $this->blueprintService->createTheme($validated)], 201);
    }

    public function updateTheme(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'theme_share_percentage' => 'sometimes|numeric|min:0|max:100',
        ]);

        return response()->json(['data' => $this->blueprintService->updateTheme($id, $validated)]);
    }

    public function destroyTheme(int $id): JsonResponse
    {
        $this->blueprintService->deleteTheme($id);
        return response()->json(['message' => 'Theme deleted']);
    }

    // Blueprint Course CRUD
    public function storeCourse(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'blueprint_theme_id' => 'required|exists:blueprint_themes,id',
            'course_id' => 'required|exists:courses,id',
            'weight_percentage' => 'required|numeric|min:0|max:100',
            'general_objective' => 'nullable|string',
            'specific_objectives' => 'nullable|array',
            'credit_hours' => 'nullable|integer|min:1',
        ]);

        return response()->json(['data' => $this->blueprintService->createBlueprintCourse($validated)], 201);
    }

    public function updateCourse(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'sometimes|exists:courses,id',
            'weight_percentage' => 'sometimes|numeric|min:0|max:100',
            'general_objective' => 'nullable|string',
            'specific_objectives' => 'nullable|array',
            'credit_hours' => 'nullable|integer|min:1',
        ]);

        return response()->json(['data' => $this->blueprintService->updateBlueprintCourse($id, $validated)]);
    }

    public function destroyCourse(int $id): JsonResponse
    {
        $this->blueprintService->deleteBlueprintCourse($id);
        return response()->json(['message' => 'Blueprint course deleted']);
    }

    // Item Distribution
    public function upsertItemDistribution(Request $request, int $blueprintCourseId): JsonResponse
    {
        $validated = $request->validate([
            'cognitive_items' => 'required|integer|min:0',
            'affective_items' => 'required|integer|min:0',
            'psychomotor_items' => 'required|integer|min:0',
            'total_items' => 'required|integer|min:0',
        ]);

        return response()->json([
            'data' => $this->blueprintService->upsertItemDistribution($blueprintCourseId, $validated),
        ]);
    }

    // Outcome CRUD
    public function storeOutcome(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'blueprint_course_id' => 'required|exists:blueprint_courses,id',
            'chapter_id' => 'nullable|exists:chapters,id',
            'topic_id' => 'nullable|exists:topics,id',
            'subtopic_id' => 'nullable|exists:sub_topics,id',
            'objective_statement' => 'required|string',
            'outcome_share_percentage' => 'required|numeric|min:0|max:100',
        ]);

        return response()->json(['data' => $this->blueprintService->createOutcome($validated)], 201);
    }

    public function updateOutcome(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'chapter_id' => 'nullable|exists:chapters,id',
            'topic_id' => 'nullable|exists:topics,id',
            'subtopic_id' => 'nullable|exists:sub_topics,id',
            'objective_statement' => 'sometimes|string',
            'outcome_share_percentage' => 'sometimes|numeric|min:0|max:100',
        ]);

        return response()->json(['data' => $this->blueprintService->updateOutcome($id, $validated)]);
    }

    public function destroyOutcome(int $id): JsonResponse
    {
        $this->blueprintService->deleteOutcome($id);
        return response()->json(['message' => 'Outcome deleted']);
    }
}
