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
}
