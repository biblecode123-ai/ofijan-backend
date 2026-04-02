<?php

namespace App\Http\Controllers;

use App\Http\Resources\DailyQuizResource;
use App\Models\DailyQuiz;
use App\Models\DailyQuizAnswer;
use App\Models\DailyQuizQuestion;
use App\Models\Exam;
use App\Models\Milestone;
use App\Models\Leaderboard;
use App\Models\Question;
use App\Models\Topic;
use App\Models\User;
use App\Models\StudentActivityLog;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DailyQuizController extends Controller
{
    protected $telegramService;

    public function __construct(TelegramService $telegramService)
    {
        $this->telegramService = $telegramService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $quizzes = DailyQuiz::with(['category', 'topic', 'creator', 'dailyQuizQuestions'])->get();

        return DailyQuizResource::collection($quizzes);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return DailyQuizResource|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request): DailyQuizResource|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'quiz_date' => 'required|date',
            'number_of_questions' => 'required|integer|min:1',
            'total_time' => 'nullable|integer|min:1',
            'category_id' => 'required|exists:exam_categories,id',
            'topic_id' => 'nullable|exists:topics,id',
            'source_type' => 'nullable|in:exam,topic,new_question,manual',
            'source_id' => 'nullable|integer',
            'is_published' => 'boolean',
            'send_telegram' => 'boolean',
            'created_by' => 'required|exists:users,id',
            'question_ids' => 'nullable|array',
            'question_ids.*' => 'exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quiz = DailyQuiz::create($request->all());

        // Update milestone progress if the creator is an encoder
        if ($quiz->created_by) {
            Milestone::where('encoder_id', $quiz->created_by)
                ->where('target_type', 'quizzes')
                ->where('status', 'active')
                ->whereDate('period_start', '<=', now())
                ->whereDate('period_end', '>=', now())
                ->increment('current_count');
        }

        // If source_type is specified, auto-populate questions
        if ($request->source_type && $request->source_id && $request->source_type !== 'manual') {
            $this->populateQuizQuestions($quiz, $request->source_type, $request->source_id, $request->number_of_questions);
        }

        // If manual question_ids are provided, add them
        if ($request->has('question_ids') && is_array($request->question_ids)) {
            $order = 1;
            foreach ($request->question_ids as $questionId) {
                DailyQuizQuestion::create([
                    'daily_quiz_id' => $quiz->id,
                    'question_id' => $questionId,
                    'order_number' => $order++,
                ]);
            }
        }

        // Send Telegram notification if requested
        if ($request->send_telegram) {
            $this->sendTelegramNotification($quiz);
        }

        return new DailyQuizResource($quiz->load(['dailyQuizQuestions', 'category', 'topic']));
    }

    /**
     * Populate quiz questions from source.
     */
    private function populateQuizQuestions($quiz, $sourceType, $sourceId, $numberOfQuestions)
    {
        $questions = [];

        if ($sourceType === 'exam') {
            $examQuestions = \App\Models\ExamQuestion::where('exam_id', $sourceId)
                ->with('question')
                ->inRandomOrder()
                ->limit($numberOfQuestions)
                ->get();

            $order = 1;
            foreach ($examQuestions as $eq) {
                if ($eq->question) {
                    $questions[] = [
                        'daily_quiz_id' => $quiz->id,
                        'question_id' => $eq->question->id,
                        'order_number' => $order++,
                    ];
                }
            }
        } elseif ($sourceType === 'topic') {
            $topicQuestions = Question::where('topic_id', $sourceId)
                ->inRandomOrder()
                ->limit($numberOfQuestions)
                ->get();

            $order = 1;
            foreach ($topicQuestions as $q) {
                $questions[] = [
                    'daily_quiz_id' => $quiz->id,
                    'question_id' => $q->id,
                    'order_number' => $order++,
                ];
            }
        }

        foreach ($questions as $q) {
            DailyQuizQuestion::create($q);
        }

        if (count($questions) > 0 && count($questions) != $numberOfQuestions) {
            $quiz->update(['number_of_questions' => count($questions)]);
        }
    }

    /**
     * Send Telegram notification to premium students.
     */
    private function sendTelegramNotification($quiz, $userIds = null)
    {
        // Filter: Active premium users with a registered telegram_chat_id
        $query = User::where('is_premium', true)
            ->where(function($query) {
                $query->whereNull('premium_expires_at')
                      ->orWhere('premium_expires_at', '>', now());
            })
            ->whereNotNull('telegram_chat_id')
            ->where('telegram_chat_id', '!=', '');

        // If specific user IDs are provided, filter the query further
        if ($userIds && is_array($userIds)) {
            $query->whereIn('id', $userIds);
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            Log::info('No premium users with telegram_chat_id found for broadcast.');
            return;
        }

        $message = "<b>🚀 New Daily Quiz Available!</b>\n\n";
        $message .= "📝 <b>Quiz Date:</b> " . $quiz->quiz_date->format('Y-m-d') . "\n";
        $message .= "❓ <b>Questions:</b> " . $quiz->number_of_questions . "\n";
        if ($quiz->total_time) {
            $message .= "⏱ <b>Time Limit:</b> " . $quiz->total_time . " minutes\n";
        }
        $message .= "📚 <b>Category:</b> " . ($quiz->category ? $quiz->category->name : 'N/A') . "\n\n";
        $message .= "<i>Get ahead with our premium daily challenge!</i>\n";
        
        // Add link if frontend URL is configured
        $appUrl = config('app.frontend_url') ?? env('NEXT_PUBLIC_FRONTEND_URL') ?? 'https://ofijan.com';
        $message .= "\n<a href=\"{$appUrl}/quizzes\">Start Quiz Now</a>";

        $successCount = 0;
        foreach ($users as $user) {
            $personalizedMessage = "Hello <b>" . ($user->name ?? 'Premium Student') . "</b>,\n\n" . $message;
            if ($this->telegramService->sendMessage($user->telegram_chat_id, $personalizedMessage)) {
                $successCount++;
            }
        }

        Log::info("Telegram broadcast sent to {$successCount} premium users for quiz #{$quiz->id}.");

        $quiz->update([
            'telegram_sent_at' => now(),
        ]);
    }

    /**
     * Create quiz from exam.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return DailyQuizResource|\Illuminate\Http\JsonResponse
     */
    public function createFromExam(Request $request): DailyQuizResource|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'exam_id' => 'required|exists:exams,id',
            'quiz_date' => 'required|date',
            'total_time' => 'nullable|integer|min:1',
            'send_telegram' => 'boolean',
            'created_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exam = Exam::with('examQuestions.question')->findOrFail($request->exam_id);

        $quiz = DailyQuiz::create([
            'category_id' => $exam->category_id,
            'quiz_date' => $request->quiz_date,
            'number_of_questions' => $exam->examQuestions->count(),
            'total_time' => $request->total_time,
            'source_type' => 'exam',
            'source_id' => $exam->id,
            'created_by' => $request->created_by,
        ]);

        // Update milestone progress if the creator is an encoder
        if ($quiz->created_by) {
            Milestone::where('encoder_id', $quiz->created_by)
                ->where('target_type', 'quizzes')
                ->where('status', 'active')
                ->whereDate('period_start', '<=', now())
                ->whereDate('period_end', '>=', now())
                ->increment('current_count');
        }

        $order = 1;
        foreach ($exam->examQuestions as $eq) {
            if ($eq->question) {
                DailyQuizQuestion::create([
                    'daily_quiz_id' => $quiz->id,
                    'question_id' => $eq->question->id,
                    'order_number' => $order++,
                ]);
            }
        }

        if ($request->send_telegram) {
            $this->sendTelegramNotification($quiz);
        }

        return new DailyQuizResource($quiz->load(['dailyQuizQuestions', 'category', 'topic']));
    }

    /**
     * Create quiz from topic.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return DailyQuizResource|\Illuminate\Http\JsonResponse
     */
    public function createFromTopic(Request $request): DailyQuizResource|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'topic_id' => 'required|exists:topics,id',
            'number_of_questions' => 'required|integer|min:1',
            'quiz_date' => 'required|date',
            'total_time' => 'nullable|integer|min:1',
            'category_id' => 'required|exists:exam_categories,id',
            'send_telegram' => 'boolean',
            'created_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::findOrFail($request->topic_id);
        $questions = Question::where('topic_id', $request->topic_id)
            ->inRandomOrder()
            ->limit($request->number_of_questions)
            ->get();

        // Validate category_id from request or fail if not provided
        $categoryId = $request->category_id;
        if (!$categoryId) {
            return response()->json([
                'message' => 'Category ID is required. Please provide a category_id.',
            ], 422);
        }

        // Verify category exists
        $category = \App\Models\ExamCategory::find($categoryId);
        if (!$category) {
            return response()->json([
                'message' => 'The specified category does not exist.',
            ], 422);
        }

        $quiz = DailyQuiz::create([
            'category_id' => $categoryId,
            'topic_id' => $topic->id,
            'quiz_date' => $request->quiz_date,
            'number_of_questions' => $questions->count(),
            'total_time' => $request->total_time,
            'source_type' => 'topic',
            'source_id' => $topic->id,
            'created_by' => $request->created_by,
        ]);

        // Update milestone progress if the creator is an encoder
        if ($quiz->created_by) {
            Milestone::where('encoder_id', $quiz->created_by)
                ->where('target_type', 'quizzes')
                ->where('status', 'active')
                ->whereDate('period_start', '<=', now())
                ->whereDate('period_end', '>=', now())
                ->increment('current_count');
        }

        $order = 1;
        foreach ($questions as $q) {
            DailyQuizQuestion::create([
                'daily_quiz_id' => $quiz->id,
                'question_id' => $q->id,
                'order_number' => $order++,
            ]);
        }

        if ($request->send_telegram) {
            $this->sendTelegramNotification($quiz);
        }

        return new DailyQuizResource($quiz->load(['dailyQuizQuestions', 'category', 'topic']));
    }

    /**
     * Publish quiz.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function publish($id): \Illuminate\Http\JsonResponse
    {
        $quiz = DailyQuiz::findOrFail($id);
        $quiz->update(['is_published' => true]);

        return response()->json([
            'message' => 'Quiz published successfully',
            'quiz' => new DailyQuizResource($quiz),
        ]);
    }

    /**
     * Send quiz via Telegram.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendViaTelegram(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $quiz = DailyQuiz::with(['category', 'dailyQuizQuestions.question'])
            ->findOrFail($id);

        $userIds = $request->input('user_ids');

        $this->sendTelegramNotification($quiz, $userIds);

        return response()->json([
            'message' => 'Telegram notification process initiated',
        ]);
    }

    /**
     * Get available questions for quiz (from exam or topic).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailableQuestions(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'source_type' => 'required|in:exam,topic',
            'source_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $questions = [];

        if ($request->source_type === 'exam') {
            $exam = Exam::with('examQuestions.question.topic')->findOrFail($request->source_id);
            $questions = $exam->examQuestions->map(function ($eq) {
                return [
                    'id' => $eq->question->id,
                    'question_text' => $eq->question->question_text,
                    'question_type' => $eq->question->question_type,
                    'topic' => $eq->question->topic ? $eq->question->topic->topic_name : null,
                ];
            });
        } elseif ($request->source_type === 'topic') {
            $topic = Topic::findOrFail($request->source_id);
            $questions = Question::where('topic_id', $request->source_id)
                ->select('id', 'question_text', 'question_type')
                ->get()
                ->map(function ($q) use ($topic) {
                    return [
                        'id' => $q->id,
                        'question_text' => $q->question_text,
                        'question_type' => $q->question_type,
                        'topic' => $topic->topic_name,
                    ];
                });
        }

        return response()->json([
            'source_type' => $request->source_type,
            'available_questions' => $questions,
            'total' => $questions->count(),
        ]);
    }

    /**
     * Create new questions specifically for daily quiz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createQuizQuestions(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'quiz_id' => 'required|exists:daily_quizzes,id',
            'questions' => 'required|array|min:1',
            'questions.*.question_text' => 'required|string',
            'questions.*.question_type' => 'required|in:multiple_choice,true_false,matching,essay',
            'questions.*.topic_id' => 'nullable|exists:topics,id',
            'questions.*.options' => 'required_if:questions.*.question_type,multiple_choice,true_false|array',
            'questions.*.options.*.option_text' => 'required_with:questions.*.options|string',
            'questions.*.options.*.is_correct' => 'required_with:questions.*.options|boolean',
            'questions.*.correct_answer' => 'required_if:questions.*.question_type,essay|string|nullable',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quiz = DailyQuiz::findOrFail($request->quiz_id);
        $createdQuestions = [];
        $order = $quiz->dailyQuizQuestions()->count() + 1;

        foreach ($request->questions as $qData) {
            // Create question
            $question = Question::create([
                'question_text' => $qData['question_text'],
                'question_type' => $qData['question_type'],
                'topic_id' => $qData['topic_id'] ?? null,
                'created_by' => $request->user()->id ?? $quiz->created_by,
                'approved' => true, // Auto-approve for daily quiz
            ]);

            // Create options for multiple choice/true-false
            if (in_array($qData['question_type'], ['multiple_choice', 'true_false']) && isset($qData['options'])) {
                foreach ($qData['options'] as $option) {
                    \App\Models\QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $option['option_text'],
                        'is_correct' => $option['is_correct'] ?? false,
                    ]);
                }
            }

            // Create essay answer if applicable
            if ($qData['question_type'] === 'essay' && isset($qData['correct_answer'])) {
                \App\Models\EssayAnswer::create([
                    'question_id' => $question->id,
                    'model_answer' => $qData['correct_answer'],
                ]);
            }

            // Add to quiz
            DailyQuizQuestion::create([
                'daily_quiz_id' => $quiz->id,
                'question_id' => $question->id,
                'order_number' => $order++,
            ]);

            $createdQuestions[] = $question;
        }

        // Update quiz question count
        $quiz->update([
            'number_of_questions' => $quiz->dailyQuizQuestions()->count(),
            'source_type' => 'new_question',
        ]);

        return response()->json([
            'message' => 'Questions created successfully for daily quiz',
            'quiz' => new DailyQuizResource($quiz->load(['dailyQuizQuestions', 'category', 'topic'])),
            'created_questions_count' => count($createdQuestions),
        ]);
    }

    /**
     * Add existing questions to quiz.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addQuestionsToQuiz(Request $request): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'quiz_id' => 'required|exists:daily_quizzes,id',
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quiz = DailyQuiz::findOrFail($request->quiz_id);
        $order = $quiz->dailyQuizQuestions()->count() + 1;
        $addedCount = 0;

        foreach ($request->question_ids as $questionId) {
            // Check if question already in quiz
            $exists = $quiz->dailyQuizQuestions()
                ->where('question_id', $questionId)
                ->exists();
            
            if (!$exists) {
                DailyQuizQuestion::create([
                    'daily_quiz_id' => $quiz->id,
                    'question_id' => $questionId,
                    'order_number' => $order++,
                ]);
                $addedCount++;
            }
        }

        // Update quiz question count
        $quiz->update([
            'number_of_questions' => $quiz->dailyQuizQuestions()->count(),
        ]);

        return response()->json([
            'message' => "Added {$addedCount} questions to quiz",
            'quiz' => new DailyQuizResource($quiz->load(['dailyQuizQuestions', 'category', 'topic'])),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return DailyQuizResource
     */
    public function show($id): DailyQuizResource
    {
        $quiz = DailyQuiz::with(['category', 'topic', 'creator', 'dailyQuizQuestions.question'])->findOrFail($id);

        return new DailyQuizResource($quiz);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return DailyQuizResource|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id): DailyQuizResource|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'quiz_date' => 'sometimes|required|date',
            'number_of_questions' => 'sometimes|required|integer|min:1',
            'total_time' => 'nullable|integer|min:1',
            'category_id' => 'sometimes|required|exists:exam_categories,id',
            'topic_id' => 'nullable|exists:topics,id',
            'is_published' => 'boolean',
            'send_telegram' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quiz = DailyQuiz::findOrFail($id);
        $quiz->update($request->all());

        // Send Telegram if requested and not already sent
        if ($request->send_telegram && ! $quiz->telegram_sent_at) {
            $this->sendTelegramNotification($quiz);
        }

        return new DailyQuizResource($quiz);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $quiz = DailyQuiz::findOrFail($id);
        $quiz->delete();

        return response()->json(['message' => 'Daily quiz deleted successfully']);
    }

    /**
     * Get active daily quizzes for today.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function getTodayQuizzes(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $today = now()->format('Y-m-d');
        $quizzes = DailyQuiz::where('quiz_date', $today)
            ->where('is_published', true)
            ->with(['category', 'topic', 'creator', 'dailyQuizQuestions'])
            ->get();

        return DailyQuizResource::collection($quizzes);
    }

    /**
     * Get quizzes by date range.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getQuizzesByDateRange(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quizzes = DailyQuiz::whereBetween('quiz_date', [$request->start_date, $request->end_date])
            ->with(['category', 'topic', 'creator', 'dailyQuizQuestions'])
            ->orderBy('quiz_date', 'desc')
            ->get();

        return DailyQuizResource::collection($quizzes);
    }

    /**
     * Get quizzes by category.
     *
     * @param  int  $categoryId
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getQuizzesByCategory($categoryId): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['category_id' => $categoryId], [
            'category_id' => 'required|exists:exam_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quizzes = DailyQuiz::where('category_id', $categoryId)
            ->with(['category', 'topic', 'creator', 'dailyQuizQuestions'])
            ->orderBy('quiz_date', 'desc')
            ->get();

        return DailyQuizResource::collection($quizzes);
    }

    /**
     * Get quizzes by topic.
     *
     * @param  int  $topicId
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function getQuizzesByTopic($topicId): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['topic_id' => $topicId], [
            'topic_id' => 'required|exists:topics,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $quizzes = DailyQuiz::where('topic_id', $topicId)
            ->with(['category', 'topic', 'creator', 'dailyQuizQuestions'])
            ->orderBy('quiz_date', 'desc')
            ->get();

        return DailyQuizResource::collection($quizzes);
    }

    /**
     * Get daily quiz statistics.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStatistics(): \Illuminate\Http\JsonResponse
    {
        $totalQuizzes = DailyQuiz::count();
        $todayQuizzes = DailyQuiz::where('quiz_date', now()->format('Y-m-d'))->count();
        $thisMonthQuizzes = DailyQuiz::whereMonth('quiz_date', now()->month)
            ->whereYear('quiz_date', now()->year)
            ->count();

        $quizzesByCategory = DailyQuiz::select('category_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['category:id,name'])
            ->groupBy('category_id')
            ->get();

        $recentQuizzes = DailyQuiz::orderBy('quiz_date', 'desc')
            ->with(['category', 'topic', 'creator'])
            ->limit(5)
            ->get();

        return response()->json([
            'total_quizzes' => $totalQuizzes,
            'today_quizzes' => $todayQuizzes,
            'this_month_quizzes' => $thisMonthQuizzes,
            'quizzes_by_category' => $quizzesByCategory,
            'recent_quizzes' => DailyQuizResource::collection($recentQuizzes),
        ]);
    }

    /**
     * Submit quiz answers and add to leaderboard.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $quizId
     * @return \Illuminate\Http\JsonResponse
     */
    public function submitQuiz(Request $request, $quizId): \Illuminate\Http\JsonResponse
    {
        // Validate authenticated user matches the student_id being submitted
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:users,id',
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.selected_option_id' => 'nullable|exists:question_options,id',
            'answers.*.answer_text' => 'nullable|string',
            'time_taken' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Verify the authenticated user matches the student_id
        if ($request->user()->id !== $request->student_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You can only submit your own quiz answers.',
            ], 403);
        }

        $quiz = DailyQuiz::with('dailyQuizQuestions')->findOrFail($quizId);
        $score = 0;
        $totalQuestions = $quiz->number_of_questions;

        $submittedAnswers = [];

        foreach ($request->answers as $answer) {
            $quizQuestion = $quiz->dailyQuizQuestions()
                ->where('question_id', $answer['question_id'])
                ->first();

            $isCorrect = false;
            if ($quizQuestion && $quizQuestion->question) {
                $question = $quizQuestion->question;
                if ($question->questionOptions) {
                    $correctOption = $question->questionOptions->where('is_correct', true)->first();
                    if ($correctOption && $correctOption->id == $answer['selected_option_id']) {
                        $isCorrect = true;
                        $score++;
                    }
                }
            }

            $answerData = [
                'daily_quiz_id' => $quizId,
                'student_id' => $request->student_id,
                'question_id' => $answer['question_id'],
                'selected_option_id' => $answer['selected_option_id'] ?? null,
                'answer_text' => $answer['answer_text'] ?? null,
                'is_correct' => $isCorrect,
                'time_taken' => $request->time_taken,
                'answered_at' => now(),
            ];

            $submittedAnswers[] = DailyQuizAnswer::create($answerData);
        }

        // Calculate percentage score
        $percentageScore = $totalQuestions > 0 ? ($score / $totalQuestions) * 100 : 0;

        // Add/Update to leaderboards (Daily, Weekly, Monthly)
        $this->updateAggregateLeaderboards($quizId, $request->student_id, $percentageScore, $score, $totalQuestions, $request->time_taken);

        // Log the activity
        StudentActivityLog::create([
            'student_id' => $request->student_id,
            'activity_type' => 'quiz_submit',
            'activity_details' => "Submitted quiz #{$quizId}. Score: {$percentageScore}%",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'message' => 'Quiz submitted successfully',
            'score' => $percentageScore,
            'correct_answers' => $score,
            'total_questions' => $totalQuestions,
            'answers' => $submittedAnswers,
        ]);
    }

    /**
     * Get quiz leaderboard.
     */
    public function getQuizLeaderboard($quizId)
    {
        $leaderboard = Leaderboard::where('quiz_id', $quizId)
            ->with('student:id,name,avatar')
            ->orderBy('score', 'desc')
            ->get();

        return response()->json([
            'quiz_id' => $quizId,
            'leaderboard' => $leaderboard,
        ]);
    }

    /**
     * Update aggregate leaderboards (daily, weekly, monthly).
     */
    private function updateAggregateLeaderboards($quizId, $studentId, $percentageScore, $correctAnswers, $totalQuestions, $timeTaken)
    {
        // 1. Always create the specific quiz entry first
        Leaderboard::create([
            'student_id' => $studentId,
            'quiz_id' => $quizId,
            'score' => $percentageScore,
            'correct_answers' => $correctAnswers,
            'total_questions' => $totalQuestions,
            'time_taken' => $timeTaken,
            'leaderboard_type' => 'quiz_specific',
            'mode' => 'study',
            'rank' => 0, // Rank will be calculated on retrieval or by a scheduled task
        ]);

        // 2. Update/Create Aggregate types: daily, weekly, monthly, all_time
        $periods = [
            'daily' => now()->startOfDay(),
            'weekly' => now()->startOfWeek(),
            'monthly' => now()->startOfMonth(),
            'all_time' => null
        ];

        foreach ($periods as $type => $startDate) {
            $entry = Leaderboard::where('student_id', $studentId)
                ->where('leaderboard_type', $type)
                ->when($startDate, function ($query) use ($startDate) {
                    return $query->where('created_at', '>=', $startDate);
                })
                ->first();

            if ($entry) {
                // Increment existing entry
                $entry->score += $percentageScore;
                $entry->correct_answers += $correctAnswers;
                $entry->total_questions += $totalQuestions;
                $entry->time_taken += $timeTaken;
                $entry->save();
            } else {
                // Create new aggregate entry
                Leaderboard::create([
                    'student_id' => $studentId,
                    'leaderboard_type' => $type,
                    'score' => $percentageScore,
                    'correct_answers' => $correctAnswers,
                    'total_questions' => $totalQuestions,
                    'time_taken' => $timeTaken,
                    'rank' => 0,
                    'mode' => 'study'
                ]);
            }
        }
    }
}
