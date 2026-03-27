<?php

namespace App\Http\Controllers;

use App\Http\Resources\QuestionResource;
use App\Models\Question;
use App\Models\QuestionImage;
use App\Models\Topic;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class QuestionController extends Controller
{
    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $questions = Question::with(['topic', 'options', 'createdBy'])->paginate(20);
        return QuestionResource::collection($questions);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question_text' => 'required|string',
            'question_image' => 'nullable|string',
            'question_type' => 'required|in:multiple_choice,true_false,matching,essay,blank',
            'topic_id' => 'nullable|exists:topics,id',
            'topic' => 'nullable|string',
            'answer' => 'nullable|string',
            'explanation' => 'nullable|string',
            'points' => 'nullable|integer|min:1',
            'created_by' => 'sometimes|nullable|exists:users,id',
            'approved' => 'nullable|boolean',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:5120|mimes:jpg,jpeg,png,gif,webp,svg',
        ]);

        if ($validator->fails()) {
            \Illuminate\Support\Facades\Log::error('VAL_FAIL QuestionController::store: ' . json_encode($validator->errors()));
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $questionData = $request->except(['images', 'topic']);

        // Auto-set created_by from the authenticated user if not provided
        if (empty($questionData['created_by']) && $request->user()) {
            $questionData['created_by'] = $request->user()->id;
        }

        // Auto-resolve or create topic by name if 'topic' text is provided without topic_id
        if (!isset($questionData['topic_id']) && $request->filled('topic')) {
            $topicName = trim($request->input('topic'));
            $topic = Topic::where('topic_name', $topicName)->first();
            if (!$topic) {
                $topic = Topic::create([
                    'topic_name' => $topicName,
                ]);
            }
            $questionData['topic_id'] = $topic->id;
        }

        // Handle base64 question_image
        if (isset($questionData['question_image']) && strpos($questionData['question_image'], 'data:image') === 0) {
            try {
                // Extract base64 encoded image
                $image_parts = explode(";base64,", $questionData['question_image']);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);
                
                // Generate a unique file name
                $fileName = 'questions/' . uniqid() . '.' . $image_type;
                
                // Save the image
                \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $image_base64);
                
                // Store the path in database
                $questionData['question_image'] = $fileName;
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to decode base64 image: ' . $e->getMessage());
                unset($questionData['question_image']);
            }
        }

        // Create the question
        $question = Question::create($questionData);

        // Update active milestones for the encoder
        Milestone::where('encoder_id', $question->created_by)
            ->where('target_type', 'questions')
            ->where('status', 'active')
            ->whereDate('period_start', '<=', now())
            ->whereDate('period_end', '>=', now())
            ->increment('current_count');

        // Handle multiple images
        if ($request->hasFile('images')) {
            $images = $request->file('images');
            foreach ($images as $index => $image) {
                if ($image instanceof \Illuminate\Http\UploadedFile) {
                    $path = $this->imageService->uploadQuestionImage($image, $question->id);
                    QuestionImage::create([
                        'question_id' => $question->id,
                        'image_url' => $path,
                        'sort_order' => $index,
                    ]);
                }
            }
        }

        // Load relationships for response
        $question->load(['topic', 'options', 'createdBy', 'images']);
        return new QuestionResource($question);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $question = Question::with(['topic', 'options', 'createdBy', 'images'])->findOrFail($id);
        return new QuestionResource($question);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'question_text' => 'sometimes|required|string',
            'question_image' => 'nullable|string',
            'question_type' => 'sometimes|required|in:multiple_choice,true_false,matching,essay',
            'topic_id' => 'sometimes|required|exists:topics,id',
            'approved' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $question = Question::findOrFail($id);
        $questionData = $request->all();

        // Handle base64 question_image
        if (isset($questionData['question_image']) && strpos($questionData['question_image'], 'data:image') === 0) {
            try {
                // Extract base64 encoded image
                $image_parts = explode(";base64,", $questionData['question_image']);
                $image_type_aux = explode("image/", $image_parts[0]);
                $image_type = $image_type_aux[1];
                $image_base64 = base64_decode($image_parts[1]);
                
                // Generate a unique file name
                $fileName = 'questions/' . uniqid() . '.' . $image_type;
                
                // Save the image
                \Illuminate\Support\Facades\Storage::disk('public')->put($fileName, $image_base64);
                
                // Store the path in database
                $questionData['question_image'] = $fileName;
                
                // Optionally delete old image if it exists and is not an external URL
                if ($question->question_image && !filter_var($question->question_image, FILTER_VALIDATE_URL)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($question->question_image);
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to decode base64 image on update: ' . $e->getMessage());
                unset($questionData['question_image']);
            }
        }

        $question->update($questionData);
        
        return new QuestionResource($question);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return response()->json(['message' => 'Question deleted successfully']);
    }

    /**
     * Get questions by topic.
     *
     * @param  int  $topicId
     * @return \Illuminate\Http\Response
     */
    public function getByTopic($topicId)
    {
        $validator = Validator::make(['topic_id' => $topicId], [
            'topic_id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $questions = Question::where('topic_id', $topicId)
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return QuestionResource::collection($questions);
    }

    /**
     * Get questions by type.
     *
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function getByType($type)
    {
        $validator = Validator::make(['question_type' => $type], [
            'question_type' => 'required|in:multiple_choice,true_false,essay',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $questions = Question::where('question_type', $type)
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return QuestionResource::collection($questions);
    }

    /**
     * Get approved questions.
     *
     * @return \Illuminate\Http\Response
     */
    public function getApproved()
    {
        $questions = Question::where('approved', true)
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return QuestionResource::collection($questions);
    }

    /**
     * Get pending questions.
     *
     * @return \Illuminate\Http\Response
     */
    public function getPending()
    {
        $questions = Question::where('approved', false)
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return QuestionResource::collection($questions);
    }

    /**
     * Get questions by creator.
     *
     * @param  int  $creatorId
     * @return \Illuminate\Http\Response
     */
    public function getByCreator($creatorId)
    {
        $validator = Validator::make(['created_by' => $creatorId], [
            'created_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $questions = Question::where('created_by', $creatorId)
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return QuestionResource::collection($questions);
    }

    /**
     * Search questions by text.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $questions = Question::where('question_text', 'like', '%' . $request->query . '%')
            ->with(['topic', 'options', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return QuestionResource::collection($questions);
    }

    /**
     * Get questions with options.
     *
     * @return \Illuminate\Http\Response
     */
    public function getWithOptions()
    {
        $questions = Question::with(['topic', 'options', 'createdBy'])
            ->whereHas('options')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return QuestionResource::collection($questions);
    }

    /**
     * Get questions without options.
     *
     * @return \Illuminate\Http\Response
     */
    public function getWithoutOptions()
    {
        $questions = Question::with(['topic', 'createdBy'])
            ->whereDoesntHave('options')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return QuestionResource::collection($questions);
    }

    /**
     * Get question statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getStatistics()
    {
        $totalQuestions = Question::count();
        $approvedQuestions = Question::where('approved', true)->count();
        $pendingQuestions = Question::where('approved', false)->count();
        
        $questionsByType = Question::select('question_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('question_type')
            ->get();

        $questionsByTopic = Question::select('topic_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['topic:id,subject,topic_name'])
            ->groupBy('topic_id')
            ->get();

        $questionsByCreator = Question::select('created_by')
            ->selectRaw('COUNT(*) as count')
            ->with(['creator:id,name'])
            ->groupBy('created_by')
            ->get();

        return response()->json([
            'total_questions' => $totalQuestions,
            'approved_questions' => $approvedQuestions,
            'pending_questions' => $pendingQuestions,
            'approval_rate' => $totalQuestions > 0 ? round(($approvedQuestions / $totalQuestions) * 100, 2) : 0,
            'questions_by_type' => $questionsByType,
            'questions_by_topic' => $questionsByTopic,
            'questions_by_creator' => $questionsByCreator,
        ]);
    }

    /**
     * Approve a question.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function approve($id)
    {
        $question = Question::findOrFail($id);
        $question->update(['approved' => true]);

        return new QuestionResource($question);
    }

    /**
     * Reject a question.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function reject($id)
    {
        $question = Question::findOrFail($id);
        $question->update(['approved' => false]);

        return new QuestionResource($question);
    }

    /**
     * Get random questions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getRandom(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'count' => 'nullable|integer|min:1|max:50',
            'topic_id' => 'nullable|exists:topics,id',
            'question_type' => 'nullable|in:multiple_choice,true_false,essay',
            'approved_only' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $count = $request->get('count', 10);
        $query = Question::with(['topic', 'options', 'createdBy']);

        if ($request->has('topic_id')) {
            $query->where('topic_id', $request->topic_id);
        }

        if ($request->has('question_type')) {
            $query->where('question_type', $request->question_type);
        }

        if ($request->get('approved_only', false)) {
            $query->where('approved', true);
        }

        $questions = $query->inRandomOrder()->limit($count)->get();

        return QuestionResource::collection($questions);
    }

    /**
     * Get questions for exam preparation.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getForExamPrep(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'topic_id' => 'required|exists:topics,id',
            'count' => 'nullable|integer|min:1|max:100',
            'difficulty' => 'nullable|in:easy,medium,hard',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $count = $request->get('count', 20);
        $query = Question::where('topic_id', $request->topic_id)
            ->where('approved', true)
            ->with(['topic', 'options', 'createdBy']);

        if ($request->has('difficulty')) {
            $query->where('topic_id', $request->topic_id); // Filter by topic for difficulty-based query
        }

        $questions = $query->inRandomOrder()->limit($count)->get();

        return QuestionResource::collection($questions);
    }

    /**
     * Bulk approve questions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function bulkApprove(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updatedCount = Question::whereIn('id', $request->question_ids)
            ->update(['approved' => true]);

        return response()->json([
            'message' => 'Questions approved successfully',
            'updated_count' => $updatedCount,
        ]);
    }

    /**
     * Bulk reject questions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function bulkReject(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updatedCount = Question::whereIn('id', $request->question_ids)
            ->update(['approved' => false]);

        return response()->json([
            'message' => 'Questions rejected successfully',
            'updated_count' => $updatedCount,
        ]);
    }

    /**
     * Get questions grouped by topic with analytics.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getQuestionsByTopicAnalytics(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'limit' => 'nullable|integer|min:1|max:100',
            'include_inactive' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $limit = $request->get('limit', 5);
        $includeInactive = $request->get('include_inactive', false);

        // Get topics with question counts and popularity metrics
        $topicsQuery = Topic::withCount(['questions' => function ($query) use ($includeInactive) {
            if (!$includeInactive) {
                $query->where('approved', true);
            }
        }])
        ->with(['category', 'questions' => function ($query) use ($includeInactive) {
            if (!$includeInactive) {
                $query->where('approved', true);
            }
            $query->with(['options', 'createdBy'])
                  ->latest();
        }]);

        if (!$includeInactive) {
            $topicsQuery->where('is_active', true);
        }

        // Calculate popularity score based on question frequency, exam usage, and metadata
        $topics = $topicsQuery->get()->map(function ($topic) {
            $questionCount = $topic->questions_count;
            
            // Base popularity from question count
            $popularityScore = $questionCount * 10;
            
            // Additional score from exam usage (if questions are used in exams)
            $examUsage = \App\Models\ExamQuestion::whereIn('question_id', $topic->questions->pluck('id'))->distinct('exam_id')->count('exam_id');
            $popularityScore += $examUsage * 5;
            
            // Additional score from topic metadata (tags, learning objectives)
            if (is_array($topic->tags)) {
                $popularityScore += count($topic->tags) * 2;
            }
            if (is_array($topic->learning_objectives)) {
                $popularityScore += count($topic->learning_objectives) * 3;
            }
            
            // Recent activity bonus
            $recentQuestions = $topic->questions->where('created_at', '>', now()->subDays(30))->count();
            $popularityScore += $recentQuestions * 15;

            return [
                'id' => $topic->id,
                'topic_name' => $topic->topic_name,
                'question_count' => $questionCount,
                'popularity_score' => $popularityScore,
                'category' => $topic->category ? [
                    'id' => $topic->category->id,
                    'category_name' => $topic->category->category_name
                ] : null,
                'tags' => $topic->tags,
                'learning_objectives_count' => is_array($topic->learning_objectives) ? count($topic->learning_objectives) : 0,
                'recent_activity' => $recentQuestions,
                'exam_usage_count' => $examUsage,
                'created_at' => $topic->created_at,
                'updated_at' => $topic->updated_at,
            ];
        });

        // Sort by popularity score and limit
        $sortedTopics = $topics->sortByDesc('popularity_score')->take($limit)->values();

        return response()->json([
            'success' => true,
            'data' => [
                'popular_topics' => $sortedTopics,
                'total_topics_analyzed' => $topics->count(),
                'parameters' => [
                    'limit' => $limit,
                    'include_inactive' => $includeInactive
                ]
            ]
        ]);
    }

    /**
     * Get questions for a specific topic.
     *
     * @param  int  $topicId
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTopicQuestions($topicId, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
            'include_unapproved' => 'nullable|boolean',
            'sort_by' => 'nullable|in:created_at,updated_at,points,question_text',
            'sort_order' => 'nullable|in:asc,desc',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        $includeUnapproved = $request->get('include_unapproved', false);
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $topic = Topic::find($topicId);
        if (!$topic) {
            return response()->json(['error' => 'Topic not found'], 404);
        }

        $questionsQuery = $topic->questions()->with(['options', 'createdBy', 'topic']);

        if (!$includeUnapproved) {
            $questionsQuery->where('approved', true);
        }

        // Apply sorting
        switch ($sortBy) {
            case 'points':
                $questionsQuery->orderBy('points', $sortOrder);
                break;
            case 'question_text':
                $questionsQuery->orderBy('question_text', $sortOrder);
                break;
            case 'updated_at':
                $questionsQuery->orderBy('updated_at', $sortOrder);
                break;
            default:
                $questionsQuery->orderBy('created_at', $sortOrder);
                break;
        }

        $questions = $questionsQuery->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => [
                'topic' => [
                    'id' => $topic->id,
                    'topic_name' => $topic->topic_name,
                    'category' => $topic->category ? [
                        'id' => $topic->category->id,
                        'category_name' => $topic->category->category_name
                    ] : null,
                    'is_active' => $topic->is_active,
                    'tags' => $topic->tags,
                    'learning_objectives' => $topic->learning_objectives,
                ],
                'questions' => QuestionResource::collection($questions),
                'pagination' => [
                    'current_page' => $questions->currentPage(),
                    'last_page' => $questions->lastPage(),
                    'per_page' => $questions->perPage(),
                    'total' => $questions->total(),
                    'from' => $questions->firstItem(),
                    'to' => $questions->lastItem(),
                ]
            ]
        ]);
    }

    /**
     * Create exam from a topic.
     *
     * @param  int  $topicId
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createExamFromTopic($topicId, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'exam_title' => 'required|string|max:255',
            'category_id' => 'required|exists:exam_categories,id',
            'exam_type' => 'required|in:practice,test,gaming,study',
            'total_time' => 'required|integer|min:1',
            'points_per_question' => 'nullable|integer|min:1',
            'use_all_questions' => 'nullable|boolean',
            'question_count' => 'nullable|integer|min:1',
            'randomize_questions' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::find($topicId);
        if (!$topic) {
            return response()->json(['error' => 'Topic not found'], 404);
        }

        // Get questions for the topic
        $questionsQuery = $topic->questions()->where('approved', true);
        $allQuestions = $questionsQuery->get();

        if ($allQuestions->isEmpty()) {
            return response()->json(['error' => 'No approved questions found for this topic'], 400);
        }

        // Determine which questions to use
        $useAllQuestions = $request->get('use_all_questions', true);
        $questionCount = $request->get('question_count');
        
        if ($useAllQuestions) {
            $selectedQuestions = $allQuestions;
        } elseif ($questionCount && $questionCount <= $allQuestions->count()) {
            $selectedQuestions = $request->get('randomize_questions', false) 
                ? $allQuestions->random($questionCount)
                : $allQuestions->take($questionCount);
        } else {
            $selectedQuestions = $allQuestions;
        }

        // Create the exam
        $exam = \App\Models\Exam::create([
            'exam_title' => $request->exam_title,
            'category_id' => $request->category_id,
            'exam_type' => $request->exam_type,
            'total_time' => $request->total_time,
            'points_per_question' => $request->get('points_per_question', 1),
            'created_by' => $request->user()->id,
            'is_active' => $request->get('is_active', true),
        ]);

        // Associate questions with the exam
        foreach ($selectedQuestions as $question) {
            \App\Models\ExamQuestion::create([
                'exam_id' => $exam->id,
                'question_id' => $question->id,
                'order' => $selectedQuestions->search($question) + 1,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Exam created successfully from topic',
            'data' => [
                'exam' => [
                    'id' => $exam->id,
                    'exam_title' => $exam->exam_title,
                    'category_id' => $exam->category_id,
                    'exam_type' => $exam->exam_type,
                    'total_time' => $exam->total_time,
                    'points_per_question' => $exam->points_per_question,
                    'is_active' => $exam->is_active,
                    'created_at' => $exam->created_at,
                ],
                'topic' => [
                    'id' => $topic->id,
                    'topic_name' => $topic->topic_name,
                ],
                'questions_used' => $selectedQuestions->count(),
                'total_questions_available' => $allQuestions->count(),
                'exam_questions' => $selectedQuestions->map(function ($question) {
                    return [
                        'id' => $question->id,
                        'question_text' => $question->question_text,
                        'question_type' => $question->question_type,
                        'points' => $question->points,
                    ];
                }),
            ]
        ]);
    }
}
