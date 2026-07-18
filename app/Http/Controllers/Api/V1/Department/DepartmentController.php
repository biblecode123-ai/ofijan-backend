<?php

namespace App\Http\Controllers\Api\V1\Department;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DepartmentController extends BaseController
{
    /**
     * Get all departments for dropdowns (unpaginated).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function listAll(): JsonResponse
    {
        try {
            $departments = Department::with('examCategory')->orderBy('name', 'asc')->get();
            return $this->successResponse($departments, 'Departments retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to load departments list');
        }
    }

    /**
     * Get a paginated list of all departments.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $departments = Department::with(['college', 'examCategory'])->withCount('exams')->paginate(10);
            return $this->paginatedResponse($departments, 'Departments retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to load departments');
        }
    }

    /**
     * Get a paginated list of departments filtered by college.
     *
     * @param  int  $collegeId
     * @return \Illuminate\Http\JsonResponse
     */
    public function indexByCollege($collegeId): JsonResponse
    {
        try {
            $departments = Department::where('college_id', $collegeId)
                ->with('examCategory')
                ->withCount('exams')
                ->paginate(10);
            return $this->paginatedResponse($departments, 'Departments retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to load departments');
        }
    }

    /**
     * Get a single department by ID with its college and exams.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id): JsonResponse
    {
        try {
            $department = Department::with(['college', 'examCategory', 'exams'])->findOrFail($id);
            return $this->successResponse($department, 'Department retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Department not found');
        }
    }

    /**
     * Create a new department.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'college_id' => 'required|exists:colleges,id',
            'name' => 'required|string|max:255',
            'exam_category_id' => 'sometimes|nullable|exists:exam_categories,id',
        ]);

        try {
            $department = Department::create($request->only(['name', 'abbreviation', 'college_id', 'exam_category_id']));
            return $this->createdResponse($department, 'Department created successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to create department');
        }
    }

    /**
     * Update an existing department.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'college_id' => 'sometimes|required|exists:colleges,id',
            'name' => 'sometimes|required|string|max:255',
            'exam_category_id' => 'sometimes|nullable|exists:exam_categories,id',
        ]);

        try {
            $department = Department::findOrFail($id);
            $department->update($request->only(['name', 'abbreviation', 'college_id', 'exam_category_id']));
            $department->refresh();
            return $this->successResponse($department, 'Department updated successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to update department');
        }
    }

    /**
     * Delete a department.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        try {
            $department = Department::findOrFail($id);
            $department->delete();
            return $this->noContentResponse('Department deleted successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to delete department');
        }
    }
}
