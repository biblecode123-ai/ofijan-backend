<?php

namespace App\Http\Controllers;

use App\Http\Resources\ExamCategoryResource;
use App\Models\ExamCategory;
use App\Models\Exam;
use App\Models\Question;
use App\Models\ExamQuestion;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ExamCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $categories = ExamCategory::with(['topics', 'exams'])->get();
            
            $categories->each(function ($category) {
                $category->exam_count = $category->exams?->count() ?? 0;
                $category->active_exams = $category->exams?->where('is_active', true)->count() ?? 0;
                
                // Safely count questions
                try {
                    $category->question_count = \DB::table('exam_questions')
                        ->join('exams', 'exam_questions.exam_id', '=', 'exams.id')
                        ->where('exams.category_id', $category->id)
                        ->count(\DB::raw('DISTINCT exam_questions.question_id'));
                } catch (\Exception $e) {
                    $category->question_count = 0;
                }
            });
            
            return ExamCategoryResource::collection($categories);
        } catch (\Exception $e) {
            \Log::error('ExamCategoryController::index error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load exam categories',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error',
                'data' => []
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return ExamCategoryResource|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request): ExamCategoryResource|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $category = ExamCategory::create($request->only(['name', 'description']));
        return new ExamCategoryResource($category);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return ExamCategoryResource
     */
    public function show($id): ExamCategoryResource
    {
        $category = ExamCategory::with(['topics', 'exams'])->findOrFail($id);
        return new ExamCategoryResource($category);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return ExamCategoryResource|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id): ExamCategoryResource|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $category = ExamCategory::findOrFail($id);
        $category->update($request->only(['name', 'description']));
        
        return new ExamCategoryResource($category);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $category = ExamCategory::findOrFail($id);
        $category->delete();

        return response()->json(['message' => 'Exam category deleted successfully']);
    }

    /**
     * Get categories with statistics.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getWithStatistics(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $categories = ExamCategory::withCount(['topics', 'exams'])
            ->with(['topics' => function ($query) {
                $query->withCount('questions');
            }])
            ->with(['exams' => function ($query) {
                $query->withCount('questions');
            }])
            ->get();

        return ExamCategoryResource::collection($categories);
    }

    /**
     * Get category by name.
     *
     * @param  string  $name
     * @return ExamCategoryResource
     */
    public function getByName($name): ExamCategoryResource
    {
        $category = ExamCategory::where('name', 'like', '%' . $name . '%')
            ->with(['topics', 'exams'])
            ->firstOrFail();

        return new ExamCategoryResource($category);
    }

    /**
     * Get categories with their topics and question counts.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getWithTopicsAndQuestions(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $categories = ExamCategory::with(['topics' => function ($query) {
            $query->withCount('questions')
                  ->with(['questions' => function ($subQuery) {
                      $subQuery->select('id', 'question_text', 'topic_id', 'question_type');
                  }]);
        }])
        ->get();

        return ExamCategoryResource::collection($categories);
    }

    /**
     * Get categories with their exams and exam question counts.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getWithExamsAndQuestions(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $categories = ExamCategory::with(['exams' => function ($query) {
            $query->withCount('questions')
                  ->with(['questions' => function ($subQuery) {
                      $subQuery->select('id', 'exam_id', 'question_text', 'order_number');
                  }]);
        }])
        ->get();

        return ExamCategoryResource::collection($categories);
    }

    /**
     * Get category overview for dashboard.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDashboardOverview(): JsonResponse
    {
        $totalCategories = ExamCategory::count();
        $categoriesWithTopics = ExamCategory::has('topics')->count();
        $categoriesWithExams = ExamCategory::has('exams')->count();
        
        $categories = ExamCategory::select('id', 'name', 'description')
            ->withCount(['topics', 'exams'])
            ->orderBy('exams_count', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'total_categories' => $totalCategories,
            'categories_with_topics' => $categoriesWithTopics,
            'categories_with_exams' => $categoriesWithExams,
            'top_categories' => $categories,
        ]);
    }

    /**
     * Search categories by name or description.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function search(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $categories = ExamCategory::where('name', 'like', '%' . $request->query . '%')
            ->orWhere('description', 'like', '%' . $request->query . '%')
            ->with(['topics', 'exams'])
            ->get();

        return ExamCategoryResource::collection($categories);
    }

    /**
     * Get categories that have available exams.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getWithAvailableExams(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $categories = ExamCategory::whereHas('exams')
            ->with(['exams' => function ($query) {
                $query->whereNull('deleted_at')
                      ->withCount('questions');
            }])
            ->get();

        return ExamCategoryResource::collection($categories);
    }

    /**
     * Get category performance statistics.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPerformanceStatistics($id): JsonResponse
    {
        $category = ExamCategory::findOrFail($id);
        
        $totalExams = $category->exams()->count();
        $totalTopics = $category->topics()->count();
        $totalQuestions = $category->topics()->withCount('questions')->get()->sum('questions_count');
        
        $examAttempts = \App\Models\ExamAttempt::whereHas('exam', function ($query) use ($id) {
            $query->where('category_id', $id);
        })->count();

        return response()->json([
            'category' => new ExamCategoryResource($category),
            'total_exams' => $totalExams,
            'total_topics' => $totalTopics,
            'total_questions' => $totalQuestions,
            'exam_attempts' => $examAttempts,
            'average_questions_per_topic' => $totalTopics > 0 ? round($totalQuestions / $totalTopics, 2) : 0,
            'average_questions_per_exam' => $totalExams > 0 ? round($totalQuestions / $totalExams, 2) : 0,
        ]);
    }

    /**
     * Test endpoint to verify database connection and data
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function testEndpoint()
    {
        try {
            \Log::info('testEndpoint called');
            
            // Test basic database connection
            $categoryCount = ExamCategory::count();
            $examCount = Exam::count();
            $questionCount = Question::count();
            $examQuestionCount = ExamQuestion::count();
            
            \Log::info("Database counts: categories={$categoryCount}, exams={$examCount}, questions={$questionCount}, exam_questions={$examQuestionCount}");
            
            return response()->json([
                'success' => true,
                'message' => 'Database connection successful',
                'data' => [
                    'categories' => $categoryCount,
                    'exams' => $examCount,
                    'questions' => $questionCount,
                    'exam_questions' => $examQuestionCount,
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('testEndpoint error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get per-category distribution: exam count + total question count.
     * Used by the Admin Dashboard "Exam & Question Distribution" table.
     * Includes nested exams for the expanded view.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCategoryDistribution(): JsonResponse
    {
        try {
            $categories = ExamCategory::select('id', 'category_name', 'name')
                ->withCount('exams')
                ->with(['exams' => function ($query) {
                    $query->withCount('questions');
                }])
                ->get();
            
            // Return empty array if no categories exist
            if ($categories->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'data'    => [],
                    'message' => 'No categories found'
                ]);
            }

            $result = $categories->map(function ($category) {
                try {
                    // Get all exam IDs in this category
                    $examIds = \DB::table('exams')
                        ->where('category_id', $category->id)
                        ->pluck('id');
                    
                    // Count questions through exam_questions pivot table
                    $totalQuestionCount = 0;
                    if ($examIds->isNotEmpty()) {
                        $totalQuestionCount = \DB::table('exam_questions')
                            ->whereIn('exam_id', $examIds)
                            ->distinct('question_id')
                            ->count('question_id');
                    }

                    return [
                        'id'              => $category->id,
                        'name'            => $category->category_name ?? $category->name ?? 'Unnamed',
                        'exam_count'      => $category->exams_count ?? 0,
                        'question_count'  => $totalQuestionCount,
                        'resource_status' => 'Expanding',
                        'exams'           => $category->exams?->map(function ($exam) {
                            return [
                                'id'             => $exam->id,
                                'exam_title'     => $exam->exam_title ?? 'Unnamed Exam',
                                'question_count' => $exam->questions_count ?? 0,
                            ];
                        })->toArray() ?? [],
                    ];
                } catch (\Exception $e) {
                    \Log::warning("Error processing category {$category->id}: " . $e->getMessage());
                    return [
                        'id'              => $category->id,
                        'name'            => $category->category_name ?? $category->name ?? 'Unnamed',
                        'exam_count'      => 0,
                        'question_count'  => 0,
                        'resource_status' => 'Error',
                        'exams'           => [],
                    ];
                }
            });

            return response()->json([
                'success' => true,
                'data'    => $result,
            ]);
        } catch (\Exception $e) {
            \Log::error('getCategoryDistribution error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load category distribution',
                'error'   => config('app.debug') ? $e->getMessage() : 'Server error',
                'data'    => []
            ], 500);
        }
    }

    /**
     * Get all categories with total exam counts and total question counts.
     *
     * @return JsonResponse
     */
    public function getSummary(): JsonResponse
    {
        $categories = ExamCategory::with(['exams'])
            ->withCount(['exams'])
            ->get();

        $categoriesWithCounts = $categories->map(function ($category) {
            // Count total questions for all exams in this category
            $totalQuestions = DB::table('exam_questions')
                ->join('exams', 'exam_questions.exam_id', '=', 'exams.id')
                ->where('exams.category_id', $category->id)
                ->count(DB::raw('DISTINCT exam_questions.question_id'));

            return [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
                'total_exams' => $category->exams_count,
                'total_questions' => $totalQuestions,
            ];
        });

        return response()->json($categoriesWithCounts);
    }

    /**
     * Get exams by category ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getExams($id): \Illuminate\Http\JsonResponse
    {
        try {
            $validator = Validator::make(['id' => $id], [
                'id' => 'required|integer|min:1|exists:exam_categories,id',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid category ID',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $category = ExamCategory::findOrFail($id);

            $exams = Exam::where('category_id', $id)
                ->with(['category', 'createdBy'])
                ->withCount('questions')
                ->orderBy('exam_title', 'asc')
                ->paginate(20);

            return response()->json([
                'success' => true,
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                ],
                'data' => $exams->items(),
                'meta' => [
                    'current_page' => $exams->currentPage(),
                    'last_page' => $exams->lastPage(),
                    'per_page' => $exams->perPage(),
                    'total' => $exams->total(),
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('ExamCategoryController::getExams error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load exams for category',
                'error' => config('app.debug') ? $e->getMessage() : 'Server error',
                'data' => [],
            ], 500);
        }
    }
}
