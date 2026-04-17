<?php

namespace App\Http\Controllers;

use App\Http\Resources\TopicResource;
use App\Models\Topic;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TopicController extends Controller
{
    /**
     * Get topics with many questions.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getTopicsWithManyQuestions(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $validator = Validator::make($request->all(), [
            'min_questions' => 'nullable|integer|min:1',
            'category_id' => 'nullable|integer|exists:exam_categories,id',
        ]);

        if ($validator->fails()) {
            return TopicResource::collection(collect([]));
        }

        $query = Topic::withCount('questions');

        // Filter by category if provided
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // Filter by minimum question count
        $minQuestions = $request->integer('min_questions', 5);
        $query->having('questions_count', '>=', $minQuestions);

        $topics = $query->with('category')
            ->orderBy('topic_name', 'asc')
            ->paginate(20);

        return TopicResource::collection($topics);
    }

    /**
     * Display a listing of the resource.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $includes = $request->query('include', '');
        $relations = [];
        
        // Backward compatibility: allow clients to include questions
        if (str_contains($includes, 'questions')) {
            $relations[] = 'questions';
        }
        
        $topics = !empty($relations) 
            ? Topic::has('questions')->with($relations)->orderBy('topic_name', 'asc')->paginate(15)
            : Topic::has('questions')->orderBy('topic_name', 'asc')->paginate(15);
            
        return TopicResource::collection($topics);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return TopicResource|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request): TopicResource|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'topic_name' => 'required|string|max:255|unique:topics,topic_name',
            'description' => 'nullable|string|max:1000',
            'difficulty_level' => 'nullable|in:beginner,intermediate,advanced',
            'estimated_hours' => 'nullable|integer|min:1|max:1000',
            'prerequisites' => 'nullable|array',
            'learning_objectives' => 'nullable|array',
            'tags' => 'nullable|array',
            'is_active' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::create($request->all());
        return new TopicResource($topic);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return TopicResource
     */
    public function show($id): TopicResource
    {
        $topic = Topic::with('questions')->findOrFail($id);
        return new TopicResource($topic);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return TopicResource|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id): TopicResource|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'topic_name' => 'sometimes|required|string|max:255|unique:topics,topic_name,' . $id,
            'description' => 'nullable|string|max:1000',
            'difficulty_level' => 'nullable|in:beginner,intermediate,advanced',
            'estimated_hours' => 'nullable|integer|min:1|max:1000',
            'prerequisites' => 'nullable|array',
            'learning_objectives' => 'nullable|array',
            'tags' => 'nullable|array',
            'is_active' => 'boolean',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::findOrFail($id);
        $topic->update($request->all());
        
        return new TopicResource($topic);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $topic = Topic::findOrFail($id);
        $topic->delete();

        return response()->json(['message' => 'Topic deleted successfully']);
    }

    /**
     * Get topics by category.
     *
     * @param  int  $categoryId
     * @return \Illuminate\Http\JsonResponse
     * @deprecated This method is deprecated as topics no longer belong to categories. Use topic filtering by other means.
     */
    public function getByCategory($categoryId): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['category_id' => $categoryId], [
            'category_id' => 'required|exists:exam_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Return empty collection as topics no longer have category_id
        // This maintains API compatibility while indicating the feature is deprecated
        return response()->json([
            'message' => 'Topics are no longer associated with categories. This endpoint is deprecated.',
            'data' => [],
            'deprecated' => true,
        ], 410);
    }

    /**
     * Get topics by difficulty level.
     *
     * @param  string  $difficulty
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getByDifficulty($difficulty): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['difficulty_level' => $difficulty], [
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topics = Topic::has('questions')
            ->where('difficulty_level', $difficulty)
            ->with('questions')
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Get active topics.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getActive(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $topics = Topic::has('questions')
            ->where('is_active', true)
            ->with('questions')
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Search topics.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function search(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topics = Topic::has('questions')
            ->where(function ($query) use ($request) {
                $query->where('topic_name', 'like', '%' . $request->query . '%')
                    ->orWhere('description', 'like', '%' . $request->query . '%');
            })
            ->with('questions')
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Get topic statistics.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStatistics(): \Illuminate\Http\JsonResponse
    {
        $totalTopics = Topic::count();
        $activeTopics = Topic::where('is_active', true)->count();
        $totalQuestions = Question::count();

        $topicsByDifficulty = Topic::select('difficulty_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('difficulty_level')
            ->get();

        $topicsBySubject = [];

        $recentTopics = Topic::with('questions')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'overview' => [
                'total_topics' => $totalTopics,
                'active_topics' => $activeTopics,
                'total_questions' => $totalQuestions,
            ],
            'topics_by_difficulty' => $topicsByDifficulty,
            'topics_by_subject' => $topicsBySubject,
            'recent_topics' => TopicResource::collection($recentTopics),
        ]);
    }

    /**
     * Get dashboard overview.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDashboardOverview(): \Illuminate\Http\JsonResponse
    {
        $totalTopics = Topic::count();
        $todayTopics = Topic::whereDate('created_at', today())->count();
        $activeTopics = Topic::where('is_active', true)->count();
        
        $topicsByDifficulty = Topic::select('difficulty_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('difficulty_level')
            ->get();

        $recentTopics = Topic::with(['questions'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $popularTopics = Topic::with('questions')
            ->withCount('questions')
            ->orderBy('questions_count', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'overview' => [
                'total_topics' => $totalTopics,
                'today_topics' => $todayTopics,
                'active_topics' => $activeTopics,
            ],
            'topics_by_difficulty' => $topicsByDifficulty,
            'recent_topics' => TopicResource::collection($recentTopics),
            'popular_topics' => TopicResource::collection($popularTopics),
        ]);
    }

    /**
     * Activate a topic.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function activate($id): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::findOrFail($id);
        $topic->is_active = true;
        $topic->save();

        return response()->json([
            'message' => 'Topic activated successfully',
            'topic' => new TopicResource($topic)
        ]);
    }

    /**
     * Deactivate a topic.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function deactivate($id): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::findOrFail($id);
        $topic->is_active = false;
        $topic->save();

        return response()->json([
            'message' => 'Topic deactivated successfully',
            'topic' => new TopicResource($topic)
        ]);
    }

    /**
     * Get topics overview for admin dashboard.
     * Returns topics with question and exam counts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAdminTopicsOverview(Request $request): \Illuminate\Http\JsonResponse
    {
        $search = $request->query('search', '');
        $perPage = $request->query('per_page', 15);

        // Get topics with question counts - only topics that HAVE questions
        $query = Topic::has('questions')
            ->withCount('questions')
            ->withCount(['questions as exams_count' => function ($query) {
                $query->select(\DB::raw('COUNT(DISTINCT exam_id)'));
            }]);

        if ($search) {
            $query->where('topic_name', 'like', '%' . $search . '%');
        }

        $topics = $query->orderBy('topic_name', 'asc')->paginate($perPage);

        // Format for admin dashboard table
        $formattedTopics = collect($topics->items())->map(function ($topic) {
            return [
                'id' => $topic->id,
                'topic_name' => $topic->topic_name,
                'questions_count' => $topic->questions_count,
                'exams_count' => $topic->exams_count ?? 0,
                'is_active' => $topic->is_active,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $formattedTopics,
            'pagination' => [
                'current_page' => $topics->currentPage(),
                'per_page' => $topics->perPage(),
                'total' => $topics->total(),
                'last_page' => $topics->lastPage(),
            ],
        ]);
    }

    /**
     * Get topics with questions count.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getWithQuestionsCount(Request $request): \Illuminate\Http\JsonResponse
    {
        $search = $request->query('search', '');
        $sortBy = $request->query('sort_by', 'questions_count');
        $sortOrder = $request->query('sort_order', 'desc');
        $perPage = $request->query('per_page', 15);

        // Get topics that have questions, with counts
        $query = Topic::has('questions')
            ->withCount('questions')
            ->withCount(['questions as exams_count' => function ($query) {
                // Count unique exams associated with questions in this topic
                $query->select(\DB::raw('COUNT(DISTINCT exam_id)'));
            }]);

        if ($search) {
            $query->where('topic_name', 'like', '%' . $search . '%');
        }

        $validSortColumns = ['questions_count', 'topic_name', 'created_at'];
        if (in_array($sortBy, $validSortColumns)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('questions_count', 'desc');
        }

        $topics = $query->paginate($perPage);

        // Format data for admin dashboard
        $formattedTopics = collect($topics->items())->map(function ($topic) {
            return [
                'id' => $topic->id,
                'topic_name' => $topic->topic_name,
                'questions_count' => $topic->questions_count ?? 0,
                'exams_count' => $topic->exams_count ?? 0,
                'is_active' => $topic->is_active,
                'created_at' => $topic->created_at,
            ];
        });

        return response()->json([
            'data' => $formattedTopics,
            'meta' => [
                'current_page' => $topics->currentPage(),
                'per_page' => $topics->perPage(),
                'total' => $topics->total(),
                'last_page' => $topics->lastPage(),
                'next_page_url' => $topics->nextPageUrl(),
                'prev_page_url' => $topics->previousPageUrl(),
            ],
        ]);
    }

    /**
     * Get topics by tags.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getByTags(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'tags' => 'required|array',
            'tags.*' => 'string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topics = Topic::has('questions')
            ->whereJsonContains('tags', $request->tags)
            ->with('questions')
            ->orderBy('topic_name', 'asc')
            ->get();

        return TopicResource::collection($topics);
    }

    /**
     * Get topic with detailed analytics.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getWithAnalytics($id): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['id' => $id], [
            'id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::with('questions')
            ->withCount('questions')
            ->findOrFail($id);

        // Get question difficulty distribution
        $questionDifficultyDistribution = Question::where('topic_id', $id)
            ->select('difficulty_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('difficulty_level')
            ->get();

        return response()->json([
            'topic' => new TopicResource($topic),
            'analytics' => [
                'question_count' => $topic->questions_count,
                'question_difficulty_distribution' => $questionDifficultyDistribution,
                'estimated_completion_time' => $topic->estimated_hours ?? 'Not specified',
                'difficulty_level' => $topic->difficulty_level ?? 'Not specified',
            ],
        ]);
    }

    /**
     * Get approved questions for a specific topic (for students).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getApprovedQuestions($id): \Illuminate\Http\JsonResponse
    {
        $topic = Topic::findOrFail($id);
        
        $questions = Question::where('topic_id', $id)
            ->where('approved', true)
            ->with(['options', 'topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'topic' => [
                'id' => $topic->id,
                'topic_name' => $topic->topic_name,
            ],
            'questions' => $questions,
            'question_count' => $questions->count(),
        ]);
    }

    /**
     * Get questions by topic and difficulty level.
     *
     * @param  int  $id
     * @param  string  $difficulty
     * @return \Illuminate\Http\JsonResponse
     */
    public function getQuestionsByDifficulty($id, $difficulty): \Illuminate\Http\JsonResponse
    {
        $topic = Topic::findOrFail($id);
        
        $validator = Validator::make(['difficulty' => $difficulty], [
            'difficulty' => 'required|in:beginner,intermediate,advanced',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $questions = Question::where('topic_id', $id)
            ->where('difficulty_level', $difficulty)
            ->with(['options', 'topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'topic' => [
                'id' => $topic->id,
                'topic_name' => $topic->topic_name,
            ],
            'difficulty' => $difficulty,
            'questions' => $questions,
            'question_count' => $questions->count(),
        ]);
    }

    /**
     * Get all questions for a specific topic.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getQuestions($id): \Illuminate\Http\JsonResponse
    {
        $topic = Topic::findOrFail($id);
        
        $questions = Question::where('topic_id', $id)
            ->with(['options', 'topic'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'topic' => [
                'id' => $topic->id,
                'topic_name' => $topic->topic_name,
            ],
            'questions' => $questions,
            'question_count' => $questions->count(),
        ]);
    }

    /**
     * Create an exam from a topic's questions.
     *
     * @param  int  $id
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createExamFromTopic($id, Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:exam_categories,id',
            'total_time' => 'required|integer|min:1',
            'passing_score' => 'nullable|integer|min:0|max:100',
            'is_active' => 'nullable|boolean',
            'question_count' => 'nullable|integer|min:1',
            'randomize_questions' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::findOrFail($id);
        $questions = $topic->questions()->where('approved', true)->get();

        if ($questions->isEmpty()) {
            return response()->json(['error' => 'No approved questions found for this topic'], 400);
        }

        $questionCount = $request->input('question_count', $questions->count());
        $randomize = $request->input('randomize_questions', false);

        if ($questionCount < $questions->count()) {
            $selectedQuestions = $randomize 
                ? $questions->random($questionCount) 
                : $questions->take($questionCount);
        } else {
            $selectedQuestions = $questions;
        }

        $exam = \App\Models\Exam::create([
            'exam_title' => $topic->topic_name . ' Assessment',
            'category_id' => $request->category_id,
            'total_time' => $request->total_time,
            'passing_score' => $request->input('passing_score', 50),
            'is_active' => $request->input('is_active', true),
            'questions_count' => $selectedQuestions->count(),
        ]);

        foreach ($selectedQuestions->pluck('id') as $index => $questionId) {
            \App\Models\ExamQuestion::create([
                'exam_id' => $exam->id,
                'question_id' => $questionId,
                'question_order' => $index + 1,
            ]);
        }

        return response()->json([
            'message' => 'Exam created successfully from topic',
            'exam' => $exam->load('examQuestions'),
            'questions_count' => $selectedQuestions->count(),
        ], 201);
    }
}
