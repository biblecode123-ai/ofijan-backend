<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    public function curricula(int $departmentId): JsonResponse
    {
        return response()->json(['data' => []]);
    }

    public function showCurriculum(int $id): JsonResponse
    {
        return response()->json(['data' => null]);
    }

    public function storeCurriculum(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function updateCurriculum(Request $request, int $id): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function destroyCurriculum(int $id): JsonResponse
    {
        return response()->json(['message' => 'Not implemented'], 501);
    }

    public function courses(int $curriculumId): JsonResponse
    {
        return response()->json(['data' => []]);
    }

    public function courseAnalytics(int $courseId): JsonResponse
    {
        return response()->json(['data' => []]);
    }

    public function tree(int $departmentId): JsonResponse
    {
        $courses = Course::whereHas('departments', fn($q) => $q->where('departments.id', $departmentId))
            ->with(['chapters' => fn($q) => $q->with('topics')->orderBy('order_index')])
            ->get();

        return response()->json(['data' => $courses]);
    }

    public function showCourse(int $id): JsonResponse
    {
        $course = Course::with([
            'chapters' => fn($q) => $q->withCount(['topics', 'questions'])->orderBy('order_index'),
            'departments.college',
        ])->findOrFail($id);

        $dept = $course->departments->first();
        $data = [
            'id' => $course->id,
            'name' => $course->name,
            'code' => $course->code,
            'college_id' => $dept?->college?->id,
            'college_name' => $dept?->college?->name,
            'department_id' => $dept?->id,
            'department_name' => $dept?->name,
            'description' => $course->description ?? '',
            'credits' => $course->credit_hours ?? 0,
            'credit_hours' => $course->credit_hours ?? 0,
            'is_active' => $course->is_active,
            'created_at' => $course->created_at,
            'updated_at' => $course->updated_at,
            'chapters' => $course->chapters,
        ];

        return response()->json(['data' => ['data' => $data]]);
    }

    public function storeCourse(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:20',
            'name' => 'required|string|max:255',
            'credit_hours' => 'nullable|integer|min:1|max:20',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $course = Course::create($validated);

        if ($request->has('department_ids')) {
            $course->departments()->sync($request->department_ids);
        } elseif ($request->has('department_id')) {
            $course->departments()->sync([$request->department_id]);
        }

        return response()->json(['data' => $course, 'success' => true], 201);
    }

    public function updateCourse(Request $request, int $id): JsonResponse
    {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'code' => 'nullable|string|max:20',
            'name' => 'sometimes|string|max:255',
            'credit_hours' => 'nullable|integer|min:1|max:20',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $course->update($validated);

        if ($request->has('department_ids')) {
            $course->departments()->sync($request->department_ids);
        } elseif ($request->has('department_id')) {
            $course->departments()->sync([$request->department_id]);
        }

        return response()->json(['data' => $course, 'success' => true]);
    }

    public function destroyCourse(int $id): JsonResponse
    {
        Course::findOrFail($id)->delete();
        return response()->json(['message' => 'Course deleted', 'success' => true]);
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
        $chapter = Chapter::with([
            'topics' => fn($q) => $q->withCount('questions'),
            'course',
        ])->findOrFail($id);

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

        $chapter = Chapter::create($validated);
        return response()->json(['data' => $chapter], 201);
    }

    public function updateChapter(Request $request, int $id): JsonResponse
    {
        $chapter = Chapter::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'order_index' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'learning_objectives' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $chapter->update($validated);
        return response()->json(['data' => $chapter]);
    }

    public function destroyChapter(int $id): JsonResponse
    {
        Chapter::findOrFail($id)->delete();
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

    public function departmentCourses(int $departmentId): JsonResponse
    {
        $courses = Course::whereHas('departments', fn($q) => $q->where('departments.id', $departmentId))
            ->with(['chapters', 'departments.college'])
            ->get()
            ->map(function ($course) {
                $dept = $course->departments->first();
                return [
                    'id' => $course->id,
                    'name' => $course->name,
                    'code' => $course->code,
                    'college_id' => $dept?->college?->id,
                    'college_name' => $dept?->college?->name,
                    'department_id' => $dept?->id,
                    'department_name' => $dept?->name,
                    'description' => $course->description ?? '',
                    'credits' => $course->credit_hours ?? 0,
                    'credit_hours' => $course->credit_hours ?? 0,
                    'is_active' => $course->is_active,
                    'created_at' => $course->created_at,
                    'updated_at' => $course->updated_at,
                ];
            });

        return response()->json(['data' => $courses]);
    }
}
