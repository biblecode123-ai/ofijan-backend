<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Http\Controllers\Controller;
use App\Services\Curriculum\CurriculumService;
use App\Models\Curriculum;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    public function __construct(
        private CurriculumService $curriculumService
    ) {}

    public function tree(int $departmentId): JsonResponse
    {
        return response()->json([
            'data' => $this->curriculumService->getCurriculumTree($departmentId),
        ]);
    }

    public function curricula(int $departmentId): JsonResponse
    {
        $curricula = Curriculum::where('department_id', $departmentId)
            ->withCount('courses')
            ->get();

        return response()->json(['data' => $curricula]);
    }

    public function storeCurriculum(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'version' => 'nullable|string|max:50',
            'academic_year' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $curriculum = $this->curriculumService->createCurriculum($validated);
        return response()->json(['data' => $curriculum], 201);
    }

    public function showCurriculum(int $id): JsonResponse
    {
        $curriculum = Curriculum::with(['courses.chapters.topics'])->findOrFail($id);
        return response()->json(['data' => $curriculum]);
    }

    public function updateCurriculum(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'version' => 'nullable|string|max:50',
            'academic_year' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $curriculum = $this->curriculumService->updateCurriculum($id, $validated);
        return response()->json(['data' => $curriculum]);
    }

    public function destroyCurriculum(int $id): JsonResponse
    {
        $this->curriculumService->deleteCurriculum($id);
        return response()->json(['message' => 'Curriculum deleted']);
    }

    public function courses(int $curriculumId): JsonResponse
    {
        $courses = Course::where('curriculum_id', $curriculumId)
            ->with('departments')
            ->withCount(['chapters', 'topics', 'questions'])
            ->get();

        return response()->json(['data' => $courses]);
    }

    public function showCourse(int $id): JsonResponse
    {
        $course = Course::with(['chapters' => function ($q) {
            $q->withCount(['topics', 'questions']);
        }, 'curriculum', 'departments'])->findOrFail($id);

        return response()->json(['data' => $course]);
    }

    public function storeCourse(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'curriculum_id' => 'required|exists:curricula,id',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'integer|exists:departments,id',
            'code' => 'nullable|string|max:20',
            'name' => 'required|string|max:255',
            'credit_hours' => 'nullable|integer|min:1|max:20',
            'year_level' => 'nullable|integer',
            'semester' => 'nullable|integer',
            'description' => 'nullable|string',
            'learning_objectives' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $course = $this->curriculumService->createCourse($validated);
        return response()->json(['data' => $course], 201);
    }

    public function updateCourse(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:20',
            'name' => 'sometimes|string|max:255',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'integer|exists:departments,id',
            'credit_hours' => 'nullable|integer|min:1|max:20',
            'year_level' => 'nullable|integer',
            'semester' => 'nullable|integer',
            'description' => 'nullable|string',
            'learning_objectives' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $course = $this->curriculumService->updateCourse($id, $validated);
        return response()->json(['data' => $course]);
    }

    public function destroyCourse(int $id): JsonResponse
    {
        $this->curriculumService->deleteCourse($id);
        return response()->json(['message' => 'Course deleted']);
    }

    public function chapters(int $courseId): JsonResponse
    {
        $chapters = Chapter::where('course_id', $courseId)
            ->withCount(['topics', 'questions'])
            ->orderBy('order_index')
            ->get();

        return response()->json(['data' => $chapters]);
    }

    public function showChapter(int $id): JsonResponse
    {
        $chapter = Chapter::with(['topics' => function ($q) {
            $q->withCount('questions');
        }, 'course'])->findOrFail($id);

        return response()->json(['data' => $chapter]);
    }

    public function storeChapter(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'name' => 'required|string|max:255',
            'order_index' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'learning_objectives' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $chapter = $this->curriculumService->createChapter($validated);
        return response()->json(['data' => $chapter], 201);
    }

    public function updateChapter(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'order_index' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'learning_objectives' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $chapter = $this->curriculumService->updateChapter($id, $validated);
        return response()->json(['data' => $chapter]);
    }

    public function destroyChapter(int $id): JsonResponse
    {
        $this->curriculumService->deleteChapter($id);
        return response()->json(['message' => 'Chapter deleted']);
    }

    public function chapterTopics(int $chapterId): JsonResponse
    {
        $topics = Topic::where('chapter_id', $chapterId)
            ->withCount('questions')
            ->orderBy('topic_name')
            ->get();

        return response()->json(['data' => $topics]);
    }

    public function courseAnalytics(int $courseId): JsonResponse
    {
        return response()->json([
            'data' => $this->curriculumService->getCourseAnalytics($courseId),
        ]);
    }

    public function departmentCourses(int $departmentId): JsonResponse
    {
        $courses = Course::whereHas('departments', fn($q) => $q->where('departments.id', $departmentId))
            ->with(['curriculum', 'chapters', 'departments'])
            ->get();

        return response()->json(['data' => $courses]);
    }
}
