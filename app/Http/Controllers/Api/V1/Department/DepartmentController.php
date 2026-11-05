<?php

namespace App\Http\Controllers\Api\V1\Department;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Department;
use App\Services\PremiumEligibilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DepartmentController extends BaseController
{
    /**
     * Export department curriculum as JSON.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function export($id): JsonResponse
    {
        $department = Department::with([
            'courses.chapters.topics.subtopics'
        ])->findOrFail($id);

        $data = [
            "schema_version" => "1.0",
            "export_type" => "department_curriculum",
            "exported_at" => now()->toIso8601String(),
            "source" => "Ofijan CMS",
            "department" => [
                "id" => $department->id,
                "name" => $department->name,
                "description" => $department->description,
                "code" => $department->abbreviation,
            ],
            "curriculum" => $department->courses->map(function ($course) {
                return [
                    "id" => $course->id,
                    "name" => $course->name,
                    "description" => $course->description,
                    "chapters" => $course->chapters->map(function ($chapter) {
                        return [
                            "id" => $chapter->id,
                            "name" => $chapter->name,
                            "description" => $chapter->description,
                            "topics" => $chapter->topics->map(function ($topic) {
                                return [
                                    "id" => $topic->id,
                                    "name" => $topic->topic_name,
                                    "description" => $topic->description,
                                    "subtopics" => $topic->subtopics->map(function ($subtopic) {
                                        return [
                                            "id" => $subtopic->id,
                                            "name" => $subtopic->name,
                                            "description" => $subtopic->description,
                                        ];
                                    }),
                                ];
                            }),
                        ];
                    }),
                ];
            }),
        ];

        return response()->json($data);
    }

    /**
     * Get all departments for dropdowns (unpaginated).
     * Supports ?search= query parameter and ?category_id= filter.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function listAll(Request $request): JsonResponse
    {
        try {
            $query = Department::with('examCategory')->orderBy('name', 'asc');

            if ($request->has('search') && $request->search !== '') {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('abbreviation', 'like', "%{$search}%");
                });
            }

            if ($request->has('category_id') && $request->category_id !== '') {
                $query->where('exam_category_id', $request->category_id);
            }

            $departments = $query->get();

            // Add category_label for frontend display
            $departments->transform(function ($dept) {
                $dept->category_label = $dept->examCategory?->slug === 'coc' ? 'COC' : null;
                return $dept;
            });

            return $this->successResponse($departments, 'Departments retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to load departments list');
        }
    }

    /**
     * Correlated subquery: distinct questions across this
     * department's non-deleted exams (the exam_questions pivot - the same
     * basis the student-facing exam listing uses, so the numbers reconcile).
     */
    private function questionsCountSql(): string
    {
        return '(select count(distinct `exam_questions`.`question_id`) from `exam_questions` inner join `exams` on `exams`.`id` = `exam_questions`.`exam_id`'
            . ' where `exams`.`department_id` = `departments`.`id` and `exams`.`deleted_at` is null)';
    }

    /**
     * Return compact SQL aggregates for CMS department and exam metadata.
     * One row per exam; question/option records are never serialized.
     */
    public function statistics(): JsonResponse
    {
        try {
            $passageCondition = Schema::hasColumn('questions', 'passage_id') ? 'q.passage_id IS NOT NULL' : '0 = 1';
            $rows = DB::table('exams as e')
                ->leftJoin('exam_questions as eq', 'eq.exam_id', '=', 'e.id')
                ->leftJoin('questions as q', 'q.id', '=', 'eq.question_id')
                ->whereNull('e.deleted_at')
                ->select(['e.department_id', 'e.id as exam_id', 'e.exam_title'])
                ->selectRaw('COUNT(DISTINCT q.id) as total')
                ->selectRaw("COUNT(DISTINCT CASE WHEN q.explanation IS NOT NULL AND TRIM(CAST(q.explanation AS CHAR)) <> '' THEN q.id END) as withExplanation")
                ->selectRaw("COUNT(DISTINCT CASE WHEN q.explanation IS NULL OR TRIM(CAST(q.explanation AS CHAR)) = '' THEN q.id END) as withoutExplanation")
                ->selectRaw("COUNT(DISTINCT CASE WHEN (q.answer IS NOT NULL AND TRIM(CAST(q.answer AS CHAR)) <> '') OR EXISTS (SELECT 1 FROM question_options qo WHERE qo.question_id = q.id AND qo.is_correct = 1) THEN q.id END) as withAnswer")
                ->selectRaw("COUNT(DISTINCT CASE WHEN EXISTS (SELECT 1 FROM question_options qo WHERE qo.question_id = q.id) THEN q.id END) as withOptions")
                ->selectRaw('COUNT(DISTINCT CASE WHEN q.topic_id IS NOT NULL THEN q.id END) as withTopic')
                ->selectRaw('COUNT(DISTINCT CASE WHEN q.sub_topic_id IS NOT NULL THEN q.id END) as withSubTopic')
                ->selectRaw("COUNT(DISTINCT CASE WHEN q.difficulty IS NOT NULL AND q.difficulty <> '' THEN q.id END) as withDifficulty")
                ->selectRaw("COUNT(DISTINCT CASE WHEN q.domain IS NOT NULL AND q.domain <> '' THEN q.id END) as withKnowledgeDomain")
                ->selectRaw("COUNT(DISTINCT CASE WHEN q.bloom_level IS NOT NULL AND q.bloom_level <> '' THEN q.id END) as withBloomLevel")
                ->selectRaw("COUNT(DISTINCT CASE WHEN (q.question_image IS NOT NULL AND q.question_image <> '') OR EXISTS (SELECT 1 FROM question_images qi WHERE qi.question_id = q.id) THEN q.id END) as withImage")
                ->selectRaw('COUNT(DISTINCT CASE WHEN ' . $passageCondition . ' THEN q.id END) as withPassage')
                ->selectRaw("COUNT(DISTINCT CASE WHEN q.topic_id IS NOT NULL OR q.sub_topic_id IS NOT NULL OR (q.difficulty IS NOT NULL AND q.difficulty <> '') OR (q.domain IS NOT NULL AND q.domain <> '') OR (q.bloom_level IS NOT NULL AND q.bloom_level <> '') OR (" . $passageCondition . ") OR (q.question_image IS NOT NULL AND q.question_image <> '') OR q.group_id IS NOT NULL OR EXISTS (SELECT 1 FROM question_images qi WHERE qi.question_id = q.id) THEN q.id END) as withOtherMetadata")
                ->groupBy('e.department_id', 'e.id', 'e.exam_title')
                ->orderBy('e.department_id')
                ->orderBy('e.exam_title')
                ->get();

            $keys = [
                'total', 'withExplanation', 'withoutExplanation', 'withAnswer',
                'withOptions', 'withTopic', 'withSubTopic', 'withDifficulty',
                'withKnowledgeDomain', 'withBloomLevel', 'withImage',
                'withPassage', 'withOtherMetadata',
            ];
            $summaries = [];

            foreach ($rows as $row) {
                $departmentId = (int) $row->department_id;
                $stats = [];
                foreach ($keys as $key) {
                    $stats[$key] = (int) ($row->{$key} ?? 0);
                }

                if (! isset($summaries[$departmentId])) {
                    $summaries[$departmentId] = [
                        'department_id' => $departmentId,
                        'exams_count' => 0,
                        'total_questions' => 0,
                        'questions' => array_fill_keys($keys, 0),
                        'exams' => [],
                    ];
                }

                $summaries[$departmentId]['exams'][] = [
                    'exam_id' => (int) $row->exam_id,
                    'exam_title' => $row->exam_title,
                    'questions' => $stats,
                ];
                $summaries[$departmentId]['exams_count']++;
                $summaries[$departmentId]['total_questions'] += $stats['total'];
                foreach ($keys as $key) {
                    $summaries[$departmentId]['questions'][$key] += $stats[$key];
                }
            }

            return $this->successResponse(array_values($summaries), 'Department statistics retrieved successfully');
        } catch (\Throwable $e) {
            report($e);
            return $this->serverErrorResponse('Failed to load department statistics');
        }
    }

    /**
     * GET /api/v1/departments/{id}/premium-eligibility
     *
     * Dynamic Premium availability for one department: how many AVAILABLE
     * (published, usable, assigned) questions it has, the configured
     * threshold, and the exact student-facing message when it is not there
     * yet. Nothing is hardcoded — both numbers come from config + database.
     */
    public function premiumEligibility($id): JsonResponse
    {
        $department = Department::find($id);

        if (! $department) {
            return $this->notFoundResponse('Department not found');
        }

        return $this->successResponse(
            PremiumEligibilityService::payload($department->id),
            'Premium eligibility retrieved successfully'
        );
    }

    /**
     * Get a paginated list of all departments.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = min(max((int) $request->query('per_page', 50), 1), 100);
            $departments = Department::query()
                ->select('departments.*')
                ->selectRaw($this->questionsCountSql() . ' as questions_count')
                ->with(['college', 'examCategory'])
                ->withCount('exams')
                ->paginate($perPage);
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
    public function indexByCollege(Request $request, $collegeId): JsonResponse
    {
        try {
            $perPage = min(max((int) $request->query('per_page', 50), 1), 100);
            $departments = Department::query()
                ->select('departments.*')
                ->selectRaw($this->questionsCountSql() . ' as questions_count')
                ->where('college_id', $collegeId)
                ->with('examCategory')
                ->withCount('exams')
                ->paginate($perPage);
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
            // Department isolation: a signed-in student may only open their
            // OWN department's page (and therefore its exam list). Staff keep
            // full access, guests keep the public catalogue.
            $user = request()->user() ?? auth('sanctum')->user();
            if ($user && ! \App\Services\EntitlementService::isStaff($user)
                && $user->department_id && (int) $user->department_id !== (int) $id) {
                return response()->json([
                    'success' => false,
                    'message' => "This is not your department's exam.",
                    'code' => 'DEPARTMENT_ACCESS_DENIED',
                    'error_code' => 'DEPARTMENT_ACCESS_DENIED',
                ], 403);
            }

            $department = Department::query()
                ->select('departments.*')
                ->selectRaw($this->questionsCountSql() . ' as questions_count')
                ->with(['college', 'examCategory', 'exams'])
                ->withCount('exams')
                ->findOrFail($id);

            // Premium eligibility (dynamic): distinct available questions,
            // configured threshold, and the eligibility flag + message the
            // frontend uses to hide/disable the upgrade option.
            $premium = PremiumEligibilityService::payload($department->id);
            $department->premium_eligible = $premium['eligible'];
            $department->premium_available_questions = $premium['available_questions'];
            $department->premium_min_questions = $premium['min_questions'];
            $department->premium_message = $premium['message'];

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
            // Required on create: departments are always categorized (the
            // observer enforces the same invariant for non-HTTP writers).
            'exam_category_id' => 'required|integer|exists:exam_categories,id',
            'category_id' => 'sometimes|nullable|exists:exam_categories,id',
            'description' => 'sometimes|nullable|string',
        ]);

        try {
            $department = Department::create($this->departmentPayload($request));
            return $this->createdResponse($department->load('examCategory'), 'Department created successfully');
        } catch (ValidationException $e) {
            // The observer's invariant guard must surface as a 422, not a 500.
            throw $e;
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to create department');
        }
    }

    /**
     * Normalize the write payload: accept exam_category_id (canonical) with
     * category_id as an alias, and carry description where provided.
     */
    private function departmentPayload(Request $request): array
    {
        $data = $request->only(['name', 'abbreviation', 'college_id', 'exam_category_id', 'description']);

        if (!array_key_exists('exam_category_id', $data) || $data['exam_category_id'] === null) {
            if ($request->filled('category_id')) {
                $data['exam_category_id'] = $request->integer('category_id');
            }
        }

        // Explicit null clears the assignment; absent key leaves it untouched.
        if ($request->exists('exam_category_id') && $request->input('exam_category_id') === null && !$request->filled('category_id')) {
            $data['exam_category_id'] = null;
        }

        return $data;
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
            // Required on update only when changing the category (an existing
            // department already has one); explicit null would strip the
            // category, which the invariant forbids. If provided it must be a
            // real category.
            'exam_category_id' => [
                $request->exists('exam_category_id') ? 'required' : 'sometimes',
                'nullable',
                'integer',
                'exists:exam_categories,id',
            ],
            'category_id' => 'sometimes|nullable|exists:exam_categories,id',
            'description' => 'sometimes|nullable|string',
        ]);

        try {
            $department = Department::findOrFail($id);
            $department->update($this->departmentPayload($request));
            $department->refresh()->load('examCategory');
            return $this->successResponse($department, 'Department updated successfully');
        } catch (ValidationException $e) {
            // The observer's invariant guard must surface as a 422, not a 500.
            throw $e;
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
