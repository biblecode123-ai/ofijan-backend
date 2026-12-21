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

        public function departmentsWithBlueprints(): JsonResponse
    {
        $departments = \App\Models\Department::whereHas('blueprints')
            ->with(['college', 'examCategory'])
            ->withCount('blueprints as blueprints_count')
            ->withCourseCount()
            ->orderBy('name')
            ->get();

        return response()->json(['data' => $departments]);
    }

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
            'is_active' => 'sometimes|boolean',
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

    /**
     * Pre-publish validation report: reference, hierarchy, duplicate, weight,
     * and structural problems across the whole areas/competencies tree.
     * (Named validationReport: `validate` is reserved by ValidatesRequests.)
     */
    public function validationReport(int $id): JsonResponse
    {
        return response()->json([
            'data' => $this->blueprintService->validateBlueprint($id),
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

        // Blueprint integrity: theme shares must not exceed 100% for a blueprint.
        // Epsilon guards against float rounding (e.g. 66.67 + 33.33 = 100.000…1).
        $currentShare = (float) \App\Models\BlueprintTheme::where('blueprint_id', $validated['blueprint_id'])
            ->sum('theme_share_percentage');
        if (round($currentShare + (float) $validated['theme_share_percentage'], 2) > 100.0) {
            return response()->json([
                'message' => 'Invalid blueprint distribution: theme shares exceed 100%.',
                'errors' => ['theme_share_percentage' => ['Total theme shares cannot exceed 100%.']],
            ], 422);
        }

        return response()->json(['data' => $this->blueprintService->createTheme($validated)], 201);
    }

    public function updateTheme(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'theme_share_percentage' => 'sometimes|numeric|min:0|max:100',
        ]);

        $theme = \App\Models\BlueprintTheme::findOrFail($id);
        if (isset($validated['theme_share_percentage'])) {
            $otherShare = (float) \App\Models\BlueprintTheme::where('blueprint_id', $theme->blueprint_id)
                ->where('id', '!=', $id)
                ->sum('theme_share_percentage');
            if (round($otherShare + (float) $validated['theme_share_percentage'], 2) > 100.0) {
                return response()->json([
                    'message' => 'Invalid blueprint distribution: theme shares exceed 100%.',
                    'errors' => ['theme_share_percentage' => ['Total theme shares cannot exceed 100%.']],
                ], 422);
            }
        }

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
        ]);

        if ($guard = $this->blueprintCourseGuard((int) $validated['blueprint_theme_id'], (int) $validated['course_id'])) {
            return $guard;
        }

        // Blueprint integrity: course weights within a theme must not exceed 100%.
        $themeWeight = (float) \App\Models\BlueprintCourse::where('blueprint_theme_id', $validated['blueprint_theme_id'])
            ->sum('weight_percentage');
        if (round($themeWeight + (float) $validated['weight_percentage'], 2) > 100.0) {
            return response()->json([
                'message' => 'Invalid blueprint distribution: course weights exceed 100%.',
                'errors' => ['weight_percentage' => ['Total course weights in a theme cannot exceed 100%.']],
            ], 422);
        }

        return response()->json(['data' => $this->blueprintService->createBlueprintCourse($validated)], 201);
    }

    public function updateCourse(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'sometimes|exists:courses,id',
            'weight_percentage' => 'sometimes|numeric|min:0|max:100',
            'general_objective' => 'nullable|string',
            'specific_objectives' => 'nullable|array',
        ]);

        $bc = \App\Models\BlueprintCourse::findOrFail($id);
        if (isset($validated['course_id']) && ($guard = $this->blueprintCourseGuard((int) $bc->blueprint_theme_id, (int) $validated['course_id'], $bc->id))) {
            return $guard;
        }
        if (isset($validated['weight_percentage'])) {
            $otherWeight = (float) \App\Models\BlueprintCourse::where('blueprint_theme_id', $bc->blueprint_theme_id)
                ->where('id', '!=', $id)
                ->sum('weight_percentage');
            if (round($otherWeight + (float) $validated['weight_percentage'], 2) > 100.0) {
                return response()->json([
                    'message' => 'Invalid blueprint distribution: course weights exceed 100%.',
                    'errors' => ['weight_percentage' => ['Total course weights in a theme cannot exceed 100%.']],
                ], 422);
            }
        }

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

        // Blueprint integrity: the item total must equal the sum of its parts.
        $parts = (int) $validated['cognitive_items'] + (int) $validated['affective_items'] + (int) $validated['psychomotor_items'];
        if ($parts !== (int) $validated['total_items']) {
            return response()->json([
                'message' => 'Invalid item distribution: total_items must equal cognitive + affective + psychomotor.',
                'errors' => ['total_items' => ['total_items must equal cognitive_items + affective_items + psychomotor_items.']],
            ], 422);
        }

        return response()->json([
            'data' => $this->blueprintService->upsertItemDistribution($blueprintCourseId, $validated),
        ]);
    }

    // Area CRUD (area = registered Course reference)
    public function storeArea(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'blueprint_id' => 'required|exists:blueprints,id',
            'course_id' => 'required|exists:courses,id',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'weight_percentage' => 'required|numeric|min:0|max:100',
            'order_index' => 'nullable|integer|min:0',
        ]);

        $blueprint = \App\Models\Blueprint::findOrFail($validated['blueprint_id']);

        // Hierarchy integrity: the referenced course must actually belong to
        // the blueprint's department (courses attach to departments via the
        // course_department pivot).
        $courseInDepartment = \App\Models\Course::whereKey($validated['course_id'])
            ->whereHas('departments', fn ($q) => $q->whereKey($blueprint->department_id))
            ->exists();
        if (! $courseInDepartment) {
            return response()->json([
                'message' => 'Invalid curriculum reference: the selected course does not belong to this blueprint\'s department.',
                'errors' => ['course_id' => ['The selected course does not belong to this department.']],
            ], 422);
        }

        // Default the display name from the registered course — the name
        // column stays as a human-readable mirror, never the reference itself.
        $course = \App\Models\Course::find($validated['course_id']);
        $validated['name'] = $validated['name'] ?? $course?->name;

        // Blueprint integrity: area weights must not exceed 100% per blueprint.
        $currentWeight = (float) \App\Models\BlueprintArea::where('blueprint_id', $validated['blueprint_id'])->sum('weight_percentage');
        if (round($currentWeight + (float) $validated['weight_percentage'], 2) > 100.0) {
            return response()->json([
                'message' => 'Invalid blueprint distribution: area weights exceed 100%.',
                'errors' => ['weight_percentage' => ['Total area weights cannot exceed 100%.']],
            ], 422);
        }

        // One area per course per blueprint.
        $duplicate = \App\Models\BlueprintArea::where('blueprint_id', $validated['blueprint_id'])
            ->where('course_id', $validated['course_id'])
            ->exists();
        if ($duplicate) {
            return response()->json([
                'message' => 'Duplicate blueprint area: this course is already mapped in this blueprint.',
                'errors' => ['course_id' => ['This course is already mapped in this blueprint.']],
            ], 422);
        }

        return response()->json(['data' => $this->blueprintService->createArea($validated)], 201);
    }

    public function updateArea(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'sometimes|exists:courses,id',
            'name' => 'sometimes|nullable|string|max:255',
            'description' => 'sometimes|nullable|string',
            'weight_percentage' => 'sometimes|numeric|min:0|max:100',
            'order_index' => 'sometimes|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        $area = \App\Models\BlueprintArea::findOrFail($id);

        if (isset($validated['course_id'])) {
            $blueprint = \App\Models\Blueprint::findOrFail($area->blueprint_id);
            $courseInDepartment = \App\Models\Course::whereKey($validated['course_id'])
                ->whereHas('departments', fn ($q) => $q->whereKey($blueprint->department_id))
                ->exists();
            if (! $courseInDepartment) {
                return response()->json([
                    'message' => 'Invalid curriculum reference: the selected course does not belong to this blueprint\'s department.',
                    'errors' => ['course_id' => ['The selected course does not belong to this department.']],
                ], 422);
            }
        }

        if (isset($validated['weight_percentage'])) {
            $otherWeight = (float) \App\Models\BlueprintArea::where('blueprint_id', $area->blueprint_id)
                ->where('id', '!=', $id)
                ->sum('weight_percentage');
            if (round($otherWeight + (float) $validated['weight_percentage'], 2) > 100.0) {
                return response()->json([
                    'message' => 'Invalid blueprint distribution: area weights exceed 100%.',
                    'errors' => ['weight_percentage' => ['Total area weights cannot exceed 100%.']],
                ], 422);
            }
        }

        return response()->json(['data' => $this->blueprintService->updateArea($id, $validated)]);
    }

    public function destroyArea(int $id): JsonResponse
    {
        $this->blueprintService->deleteArea($id);
        return response()->json(['message' => 'Blueprint area deleted']);
    }

    // Competency CRUD (curriculum reference: chapter, optionally topic/subtopic)
    public function storeCompetency(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'blueprint_area_id' => 'required|exists:blueprint_areas,id',
            'chapter_id' => 'required|exists:chapters,id',
            'topic_id' => 'nullable|exists:topics,id',
            'sub_topic_id' => 'nullable|exists:sub_topics,id',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'question_count' => 'required|integer|min:0',
            'learning_domain' => 'nullable|string|in:cognitive,affective,psychomotor',
            'order_index' => 'nullable|integer|min:0',
        ]);

        $area = \App\Models\BlueprintArea::with('blueprint')->findOrFail($validated['blueprint_area_id']);

        // Hierarchy integrity: chapter must belong to the area's course,
        // topic must belong to the chapter, subtopic must belong to the topic.
        $chapter = \App\Models\Chapter::find($validated['chapter_id']);
        $areaCourseId = $area->course_id ?? ($chapter->course_id ?? null);
        if ($area->course_id && $chapter && (int) $chapter->course_id !== (int) $area->course_id) {
            return response()->json([
                'message' => 'Invalid curriculum hierarchy: the selected chapter does not belong to the area\'s course.',
                'errors' => ['chapter_id' => ['The selected chapter does not belong to this course.']],
            ], 422);
        }

        if (! empty($validated['topic_id'])) {
            $topic = \App\Models\Topic::find($validated['topic_id']);
            if ($topic && (int) $topic->chapter_id !== (int) $validated['chapter_id']) {
                return response()->json([
                    'message' => 'Invalid curriculum hierarchy: the selected topic does not belong to the selected chapter.',
                    'errors' => ['topic_id' => ['The selected topic does not belong to this chapter.']],
                ], 422);
            }
        }

        if (! empty($validated['sub_topic_id'])) {
            $subtopic = \App\Models\SubTopic::find($validated['sub_topic_id']);
            if ($subtopic && (int) $subtopic->topic_id !== (int) $validated['topic_id']) {
                return response()->json([
                    'message' => 'Invalid curriculum hierarchy: the selected subtopic does not belong to the selected topic.',
                    'errors' => ['sub_topic_id' => ['The selected subtopic does not belong to this topic.']],
                ], 422);
            }
        }

        // Default the display name from the registered chapter.
        $validated['name'] = $validated['name'] ?? $chapter?->name;

        // One competency per chapter per area (subtopic granularity is additive,
        // so duplicates only block at chapter level).
        $duplicate = \App\Models\BlueprintCompetency::where('blueprint_area_id', $validated['blueprint_area_id'])
            ->where('chapter_id', $validated['chapter_id'])
            ->when(! empty($validated['topic_id']), fn ($q) => $q->where('topic_id', $validated['topic_id']))
            ->when(! empty($validated['sub_topic_id']), fn ($q) => $q->where('sub_topic_id', $validated['sub_topic_id']))
            ->exists();
        if ($duplicate) {
            return response()->json([
                'message' => 'Duplicate blueprint item: this curriculum target is already mapped in this area.',
                'errors' => ['chapter_id' => ['This curriculum target is already mapped in this area.']],
            ], 422);
        }

        return response()->json(['data' => $this->blueprintService->createCompetency($validated)], 201);
    }

    public function updateCompetency(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'blueprint_area_id' => 'sometimes|exists:blueprint_areas,id',
            'chapter_id' => 'sometimes|exists:chapters,id',
            'topic_id' => 'sometimes|nullable|exists:topics,id',
            'sub_topic_id' => 'sometimes|nullable|exists:sub_topics,id',
            'name' => 'sometimes|nullable|string|max:255',
            'description' => 'sometimes|nullable|string',
            'question_count' => 'sometimes|integer|min:0',
            'learning_domain' => 'sometimes|nullable|string|in:cognitive,affective,psychomotor',
            'order_index' => 'sometimes|integer|min:0',
        ]);

        $competency = \App\Models\BlueprintCompetency::findOrFail($id);

        if (isset($validated['blueprint_area_id'])) {
            $newArea = \App\Models\BlueprintArea::findOrFail($validated['blueprint_area_id']);
            if ((int) $newArea->blueprint_id !== (int) $competency->blueprintArea?->blueprint_id) {
                return response()->json([
                    'message' => 'Invalid blueprint area: it belongs to a different blueprint.',
                    'errors' => ['blueprint_area_id' => ['The target area belongs to a different blueprint.']],
                ], 422);
            }
        }

        if (isset($validated['chapter_id'])) {
            $areaId = $validated['blueprint_area_id'] ?? $competency->blueprint_area_id;
            $area = \App\Models\BlueprintArea::findOrFail($areaId);
            $chapter = \App\Models\Chapter::find($validated['chapter_id']);
            if ($area->course_id && $chapter && (int) $chapter->course_id !== (int) $area->course_id) {
                return response()->json([
                    'message' => 'Invalid curriculum hierarchy: the selected chapter does not belong to the area\'s course.',
                    'errors' => ['chapter_id' => ['The selected chapter does not belong to this course.']],
                ], 422);
            }
        }

        if (array_intersect_key($validated, array_flip(['chapter_id', 'topic_id', 'sub_topic_id', 'blueprint_area_id']))) {
            $area = \App\Models\BlueprintArea::findOrFail($validated['blueprint_area_id'] ?? $competency->blueprint_area_id);
            if ($guard = $this->curriculumTargetGuard(
                $area->course_id ? (int) $area->course_id : null,
                array_key_exists('chapter_id', $validated) ? $validated['chapter_id'] : $competency->chapter_id,
                array_key_exists('topic_id', $validated) ? $validated['topic_id'] : $competency->topic_id,
                array_key_exists('sub_topic_id', $validated) ? $validated['sub_topic_id'] : $competency->sub_topic_id
            )) {
                return $guard;
            }
        }

        return response()->json(['data' => $this->blueprintService->updateCompetency($id, $validated)]);
    }

    public function destroyCompetency(int $id): JsonResponse
    {
        $this->blueprintService->deleteCompetency($id);
        return response()->json(['message' => 'Blueprint competency deleted']);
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

        $bc = \App\Models\BlueprintCourse::findOrFail($validated['blueprint_course_id']);
        if ($guard = $this->curriculumTargetGuard(
            (int) $bc->course_id,
            $validated['chapter_id'] ?? null,
            $validated['topic_id'] ?? null,
            $validated['subtopic_id'] ?? null
        )) {
            return $guard;
        }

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

        $outcome = \App\Models\BlueprintOutcome::findOrFail($id);
        $bc = \App\Models\BlueprintCourse::findOrFail($outcome->blueprint_course_id);
        if ($guard = $this->curriculumTargetGuard(
            (int) $bc->course_id,
            array_key_exists('chapter_id', $validated) ? $validated['chapter_id'] : $outcome->chapter_id,
            array_key_exists('topic_id', $validated) ? $validated['topic_id'] : $outcome->topic_id,
            array_key_exists('subtopic_id', $validated) ? $validated['subtopic_id'] : $outcome->subtopic_id
        )) {
            return $guard;
        }

        return response()->json(['data' => $this->blueprintService->updateOutcome($id, $validated)]);
    }

    public function destroyOutcome(int $id): JsonResponse
    {
        $this->blueprintService->deleteOutcome($id);
        return response()->json(['message' => 'Outcome deleted']);
    }

    /**
     * Curriculum guard for theme → course rows: the course must be in the
     * blueprint department's curriculum and appear only once per blueprint.
     */
    private function blueprintCourseGuard(int $themeId, int $courseId, ?int $ignoreBlueprintCourseId = null): ?JsonResponse
    {
        $theme = \App\Models\BlueprintTheme::findOrFail($themeId);
        $blueprint = \App\Models\Blueprint::findOrFail($theme->blueprint_id);

        $alignment = new \App\Services\Curriculum\CurriculumAlignmentService();
        if (! $blueprint->department_id || ! $alignment->courseBelongsToDepartment($courseId, (int) $blueprint->department_id)) {
            return response()->json([
                'message' => 'Invalid curriculum reference: the selected course is not part of this blueprint department\'s curriculum.',
                'errors' => ['course_id' => ['The selected course does not belong to this department\'s curriculum.']],
            ], 422);
        }

        $duplicate = \App\Models\BlueprintCourse::where('course_id', $courseId)
            ->whereIn('blueprint_theme_id', \App\Models\BlueprintTheme::where('blueprint_id', $blueprint->id)->pluck('id'))
            ->when($ignoreBlueprintCourseId, fn ($q) => $q->where('id', '!=', $ignoreBlueprintCourseId))
            ->exists();
        if ($duplicate) {
            return response()->json([
                'message' => 'Duplicate blueprint course: this course is already in this blueprint.',
                'errors' => ['course_id' => ['This course is already in this blueprint.']],
            ], 422);
        }

        return null;
    }

    /**
     * Chapter/topic/subtopic of an outcome or competency must sit under $courseId.
     */
    private function curriculumTargetGuard(?int $courseId, ?int $chapterId, ?int $topicId, ?int $subTopicId): ?JsonResponse
    {
        if (! $chapterId && ! $topicId && ! $subTopicId) {
            return null;
        }
        $res = (new \App\Services\Curriculum\CurriculumAlignmentService())->resolveQuestion(
            ['course_id' => $courseId, 'chapter_id' => $chapterId, 'topic_id' => $topicId, 'sub_topic_id' => $subTopicId]
        );
        if ($res['errors']) {
            return response()->json([
                'message' => 'Invalid curriculum hierarchy: ' . implode(' ', $res['errors']),
                'errors' => ['curriculum' => $res['errors']],
            ], 422);
        }

        return null;
    }
}
