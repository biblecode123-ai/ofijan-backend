<?php

namespace App\Http\Controllers\Api\V1\Course;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $query = Course::with('departments.college');

        if ($request->has('department_id')) {
            $query->whereHas('departments', fn($q) => $q->where('departments.id', $request->department_id));
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $courses = $query->orderBy('name')
            ->paginate($request->get('per_page', 15));

        return $this->paginatedResponse($courses);
    }

    public function byDepartment(int $departmentId): JsonResponse
    {
        $courses = Course::whereHas('departments', fn($q) => $q->where('departments.id', $departmentId))
            ->with('departments.college')
            ->orderBy('name')
            ->get();

        return $this->successResponse($courses);
    }

    public function show(int $id): JsonResponse
    {
        $course = Course::with(['departments.college', 'chapters' => fn($q) => $q->orderBy('order_index')])
            ->find($id);

        if (!$course) {
            return $this->notFoundResponse('Course not found');
        }

        return $this->successResponse($course);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:20',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credit_hours' => 'nullable|integer|min:1|max:20',
            'is_active' => 'nullable|boolean',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'exists:departments,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $course = Course::create($validated);

        if (!empty($validated['department_ids'])) {
            $course->departments()->sync($validated['department_ids']);
        } elseif (!empty($validated['department_id'])) {
            $course->departments()->sync([$validated['department_id']]);
        }

        $course->load('departments');

        return $this->createdResponse($course);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $course = Course::find($id);

        if (!$course) {
            return $this->notFoundResponse('Course not found');
        }

        $validated = $request->validate([
            'code' => 'nullable|string|max:20',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'credit_hours' => 'nullable|integer|min:1|max:20',
            'is_active' => 'nullable|boolean',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'exists:departments,id',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $course->update($validated);

        if (!empty($validated['department_ids'])) {
            $course->departments()->sync($validated['department_ids']);
        } elseif (!empty($validated['department_id'])) {
            $course->departments()->sync([$validated['department_id']]);
        }

        $course->load('departments');

        return $this->successResponse($course);
    }

    public function destroy(int $id): JsonResponse
    {
        $course = Course::find($id);

        if (!$course) {
            return $this->notFoundResponse('Course not found');
        }

        $course->departments()->detach();
        $course->delete();

        return $this->noContentResponse();
    }
}
