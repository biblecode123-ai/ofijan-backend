<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Http\Controllers\Controller;
use App\Services\Curriculum\TestGeneratorService;
use App\Models\Blueprint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestGeneratorController extends Controller
{
    public function __construct(
        private TestGeneratorService $testGeneratorService
    ) {}

    public function fromBlueprint(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'blueprint_id' => 'required|exists:blueprints,id',
            'total_questions' => 'nullable|integer|min:10|max:200',
            'title' => 'nullable|string|max:255',
            'duration_minutes' => 'nullable|integer|min:30|max:480',
        ]);

        $exam = $this->testGeneratorService->generateFromBlueprint(
            $validated['blueprint_id'],
            $validated['total_questions'] ?? 50,
            $validated['title'] ?? null,
            auth()->id(),
            $validated['duration_minutes'] ?? 120
        );

        return response()->json(['data' => $exam], 201);
    }

    public function fromWeakness(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'weak_areas' => 'required|array|min:1',
            'weak_areas.*.type' => 'required|in:topic,chapter,course',
            'weak_areas.*.id' => 'required|integer',
            'weak_areas.*.count' => 'nullable|integer|min:1|max:20',
            'total_questions' => 'nullable|integer|min:5|max:100',
            'title' => 'nullable|string|max:255',
        ]);

        $exam = $this->testGeneratorService->generateWeaknessBasedExam(
            auth()->id(),
            $validated['weak_areas'],
            $validated['total_questions'] ?? 20,
            auth()->id(),
            $validated['title'] ?? null
        );

        if (!$exam) {
            return response()->json(['message' => 'No questions found for the selected weak areas'], 422);
        }

        return response()->json(['data' => $exam], 201);
    }
}
