<?php

namespace App\Http\Controllers;

use App\Http\Resources\ExamResource;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\Milestone;
use App\Models\Question;
use App\Models\Topic;
use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $includes = $request->query('include', '');
        $relations = ['category', 'creator'];

        // Backward compatibility: allow clients to include examQuestions
        if (str_contains($includes, 'examQuestions')) {
            $relations[] = 'examQuestions';
        }

        // Only return active exams for students
        $exams = Exam::active()->with($relations)->paginate(15);
        return ExamResource::collection($exams);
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
            'exam_title' => 'required|string|max:255',
            'exam_type' => 'required|in:normal,gaming,daily_quiz',
            'total_time' => 'required|integer|min:1',
            'points_per_question' => 'nullable|integer|min:1',
            'category_id' => 'required|exists:exam_categories,id',
            'created_by' => 'nullable|exists:users,id',
            'is_daily_quiz' => 'nullable|boolean',
            'quiz_date' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $data = $validator->validated();

            // If created_by is not provided or is empty/null, use authenticated user ID
            if (empty($data['created_by']) && auth()->check()) {
                $data['created_by'] = auth()->id();
            }

            // Auto-set is_daily_quiz if exam_type is daily_quiz
            if (($data['exam_type'] ?? '') === 'daily_quiz') {
                $data['is_daily_quiz'] = true;
            }

            // Set is_active to true by default if not provided
            if (!isset($data['is_active'])) {
                $data['is_active'] = true;
            }

            $exam = Exam::create($data);

            // Update milestone progress if the creator is an encoder
            if ($exam->created_by) {
                Milestone::where('encoder_id', $exam->created_by)
                    ->where('target_type', 'exams')
                    ->where('status', 'active')
                    ->whereDate('period_start', '<=', now())
                    ->whereDate('period_end', '>=', now())
                    ->increment('current_count');
            }

            return new ExamResource($exam->load(['category', 'creator']));
        }
        catch (\Exception $e) {
            return response()->json([
                'error' => 'Server Error: ' . $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id, Request $request)
    {
        $includes = $request->query('include', '');
        $relations = ['category', 'creator'];

        // Backward compatibility: allow clients to include examQuestions
        if (str_contains($includes, 'examQuestions')) {
            $relations[] = 'examQuestions';
        }

        $exam = Exam::with($relations)->findOrFail($id);
        return new ExamResource($exam);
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
            'exam_title' => 'sometimes|required|string|max:255',
            'exam_type' => 'sometimes|required|in:normal,gaming,daily_quiz',
            'total_time' => 'sometimes|required|integer|min:1',
            'points_per_question' => 'sometimes|nullable|integer|min:1',
            'category_id' => 'sometimes|required|exists:exam_categories,id',
            'is_daily_quiz' => 'sometimes|boolean',
            'quiz_date' => 'nullable|date',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exam = Exam::findOrFail($id);
        $data = $request->all();

        // Auto-set is_daily_quiz if exam_type changes to daily_quiz
        if (($data['exam_type'] ?? '') === 'daily_quiz') {
            $data['is_daily_quiz'] = true;
        }

        $exam->update($data);

        return new ExamResource($exam);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->delete();

        return response()->json(['message' => 'Exam deleted successfully']);
    }

    /**
     * Get exams by category.
     *
     * @param  int  $categoryId
     * @return \Illuminate\Http\Response
     */
    public function getByCategory($categoryId, Request $request)
    {
        $validator = Validator::make(['category_id' => $categoryId], [
            'category_id' => 'required|exists:exam_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $includes = $request->query('include', '');
        $relations = ['category', 'creator'];

        // Backward compatibility: allow clients to include examQuestions
        if (str_contains($includes, 'examQuestions')) {
            $relations[] = 'examQuestions';
        }

        $exams = Exam::where('category_id', $categoryId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return ExamResource::collection($exams);
    }

    /**
     * Get exams by type.
     *
     * @param  string  $type
     * @return \Illuminate\Http\Response
     */
    public function getByType($type, Request $request)
    {
        $validator = Validator::make(['exam_type' => $type], [
            'exam_type' => 'required|in:normal,gaming,daily_quiz',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $includes = $request->query('include', '');
        $relations = ['category', 'creator'];

        // Backward compatibility: allow clients to include examQuestions
        if (str_contains($includes, 'examQuestions')) {
            $relations[] = 'examQuestions';
        }

        $exams = Exam::where('exam_type', $type)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return ExamResource::collection($exams);
    }

    /**
     * Get exams with statistics.
     *
     * @return \Illuminate\Http\Response
     */
    public function getWithStatistics()
    {
        $exams = Exam::withCount(['examQuestions', 'examAttempts'])
            ->with(['category', 'creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ExamResource::collection($exams);
    }

    /**
     * Search exams by title.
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

        $includes = $request->query('include', '');
        $relations = ['category', 'creator'];

        // Backward compatibility: allow clients to include examQuestions
        if (str_contains($includes, 'examQuestions')) {
            $relations[] = 'examQuestions';
        }

        $exams = Exam::where('exam_title', 'like', '%' . $request->query . '%')
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return ExamResource::collection($exams);
    }

    /**
     * Get exams with full details including questions.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getWithQuestions($id)
    {
        $exam = Exam::with([
            'category',
            'creator',
            'examQuestions.question',
            'examQuestions.question.options',
            'examQuestions.question.topic',
            'examQuestions.question.images'
        ])->findOrFail($id);

        return new ExamResource($exam);
    }

    /**
     * Get available exams for students.
     *
     * @return \Illuminate\Http\Response
     */
    public function getAvailableExams(Request $request)
    {
        $includes = $request->query('include', '');
        $relations = ['category', 'creator'];

        // Backward compatibility: allow clients to include examQuestions
        if (str_contains($includes, 'examQuestions')) {
            $relations[] = 'examQuestions';
        }

        // Only return active exams for students
        $exams = Exam::active()
            ->with($relations)
            ->withCount(['examQuestions'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return ExamResource::collection($exams);
    }

    /**
     * Get exam dashboard overview.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDashboardOverview()
    {
        $totalExams = Exam::count();
        $examsByType = Exam::select('exam_type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('exam_type')
            ->get();

        $examsByCategory = Exam::select('category_id')
            ->selectRaw('COUNT(*) as count')
            ->with(['category:id,name'])
            ->groupBy('category_id')
            ->get();

        $recentExams = Exam::with(['category', 'creator'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $popularExams = Exam::withCount(['examAttempts'])
            ->with(['category', 'creator'])
            ->orderBy('exam_attempts_count', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'total_exams' => $totalExams,
            'exams_by_type' => $examsByType,
            'exams_by_category' => $examsByCategory,
            'recent_exams' => ExamResource::collection($recentExams),
            'popular_exams' => ExamResource::collection($popularExams),
        ]);
    }

    /**
     * Get exam performance statistics.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getPerformanceStatistics($id)
    {
        $exam = Exam::findOrFail($id);

        $totalAttempts = \App\Models\ExamAttempt::where('exam_id', $id)->count();
        $averageScore = \App\Models\ExamAttempt::where('exam_id', $id)->avg('score');
        $averageTime = \App\Models\ExamAttempt::where('exam_id', $id)->avg('time_taken');

        return response()->json([
            'exam' => new ExamResource($exam),
            'total_attempts' => $totalAttempts,
            'average_score' => round($averageScore ?? 0, 2),
            'average_time' => round($averageTime ?? 0, 2),
        ]);
    }

    /**
     * Get exams created by a specific user.
     *
     * @param  int  $userId
     * @return \Illuminate\Http\Response
     */
    public function getByCreator($userId, Request $request)
    {
        $validator = Validator::make(['created_by' => $userId], [
            'created_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $includes = $request->query('include', '');
        $relations = ['category', 'creator'];

        // Backward compatibility: allow clients to include examQuestions
        if (str_contains($includes, 'examQuestions')) {
            $relations[] = 'examQuestions';
        }

        $exams = Exam::where('created_by', $userId)
            ->with($relations)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return ExamResource::collection($exams);
    }

    /**
     * Get all daily quiz exams.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDailyQuizzes(Request $request)
    {
        $includes = $request->query('include', '');
        $relations = ['category', 'creator'];

        if (str_contains($includes, 'examQuestions')) {
            $relations[] = 'examQuestions';
        }

        $exams = Exam::dailyQuiz()
            ->with($relations)
            ->orderBy('quiz_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return ExamResource::collection($exams);
    }

    /**
     * Get exams with question count filtering.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getByQuestionCount(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'min_questions' => 'nullable|integer|min:0',
            'max_questions' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $includes = $request->query('include', '');
        $relations = ['category', 'creator'];

        // Backward compatibility: allow clients to include examQuestions
        if (str_contains($includes, 'examQuestions')) {
            $relations[] = 'examQuestions';
        }

        $query = Exam::with($relations)
            ->withCount('examQuestions');

        if ($request->has('min_questions')) {
            $query->having('exam_questions_count', '>=', $request->min_questions);
        }

        if ($request->has('max_questions')) {
            $query->having('exam_questions_count', '<=', $request->max_questions);
        }

        $exams = $query->orderBy('exam_questions_count', 'desc')->paginate(15);

        return ExamResource::collection($exams);
    }

    /**
     * Get questions with similar topic across exams in the same category.
     *
     * @param  int  $topicId
     * @param  int  $categoryId
     * @return \Illuminate\Http\Response
     */
    public function getQuestionsByTopicAndCategory($topicId, $categoryId)
    {
        $validator = Validator::make(
        ['topic_id' => $topicId, 'category_id' => $categoryId],
        ['topic_id' => 'required|exists:topics,id', 'category_id' => 'required|exists:exam_categories,id']
        );

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $topic = Topic::findOrFail($topicId);

        // Get all exams in the same category
        $exams = Exam::where('category_id', $categoryId)
            ->with(['examQuestions.question', 'examQuestions.question.topic'])
            ->get();

        // Filter questions by topic
        $questions = [];
        $examTitles = [];

        foreach ($exams as $exam) {
            $examTitles[] = $exam->exam_title;
            foreach ($exam->examQuestions as $examQuestion) {
                if ($examQuestion->question && $examQuestion->question->topic_id == $topicId) {
                    $questions[] = [
                        'question_id' => $examQuestion->question->id,
                        'question_text' => $examQuestion->question->question_text,
                        'question_type' => $examQuestion->question->question_type,
                        'difficulty_level' => $examQuestion->question->difficulty_level,
                        'exam_title' => $exam->exam_title,
                        'exam_id' => $exam->id,
                        'points' => $examQuestion->points ?? 1,
                    ];
                }
            }
        }

        return response()->json([
            'topic' => [
                'id' => $topic->id,
                'topic_name' => $topic->topic_name,
            ],
            'category_id' => $categoryId,
            'exam_titles' => array_unique($examTitles),
            'total_questions' => count($questions),
            'questions' => $questions,
        ]);
    }

    /**
     * Get all questions from a specific exam title.
     *
     * @param  string  $title
     * @return \Illuminate\Http\Response
     */
    public function getQuestionsByExamTitle($title)
    {
        $exams = Exam::where('exam_title', 'like', '%' . $title . '%')
            ->with(['examQuestions.question', 'examQuestions.question.topic', 'category'])
            ->get();

        $allQuestions = [];

        foreach ($exams as $exam) {
            foreach ($exam->examQuestions as $examQuestion) {
                if ($examQuestion->question) {
                    $allQuestions[] = [
                        'question_id' => $examQuestion->question->id,
                        'question_text' => $examQuestion->question->question_text,
                        'question_type' => $examQuestion->question->question_type,
                        'difficulty_level' => $examQuestion->question->difficulty_level,
                        'topic' => $examQuestion->question->topic ? [
                            'id' => $examQuestion->question->topic->id,
                            'topic_name' => $examQuestion->question->topic->topic_name,
                        ] : null,
                        'exam_id' => $exam->id,
                        'exam_title' => $exam->exam_title,
                        'category' => $exam->category ? $exam->category->name : null,
                        'points' => $examQuestion->points ?? 1,
                    ];
                }
            }
        }

        return response()->json([
            'search_title' => $title,
            'matching_exams' => $exams->count(),
            'total_questions' => count($allQuestions),
            'questions' => $allQuestions,
        ]);
    }

    /**
     * Get total questions count grouped by topic for a specific exam.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Response
     */
    public function getQuestionsByTopicForExam($examId)
    {
        $exam = Exam::with(['category'])
            ->findOrFail($examId);

        $topicStats = ExamQuestion::where('exam_id', $examId)
            ->join('questions', 'exam_questions.question_id', '=', 'questions.id')
            ->join('topics', 'questions.topic_id', '=', 'topics.id')
            ->select('topics.id as topic_id', 'topics.topic_name')
            ->selectRaw('COUNT(exam_questions.id) as question_count')
            ->groupBy('topics.id', 'topics.topic_name')
            ->orderBy('question_count', 'desc')
            ->get();

        $totalQuestions = $topicStats->sum('question_count');

        return response()->json([
            'exam' => [
                'id' => $exam->id,
                'exam_title' => $exam->exam_title,
                'category' => $exam->category ? $exam->category->name : null,
            ],
            'total_questions' => $totalQuestions,
            'topics' => $topicStats,
        ]);
    }

    /**
     * Get top topics (with most questions) for each exam title in a category.
     *
     * @param  int  $categoryId
     * @return \Illuminate\Http\Response
     */
    public function getTopTopicsByCategory($categoryId)
    {
        $validator = Validator::make(['category_id' => $categoryId], [
            'category_id' => 'required|exists:exam_categories,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Get all exams in the category
        $exams = Exam::where('category_id', $categoryId)
            ->with(['category'])
            ->get();

        $result = [];

        foreach ($exams as $exam) {
            $topicStats = ExamQuestion::where('exam_id', $exam->id)
                ->join('questions', 'exam_questions.question_id', '=', 'questions.id')
                ->join('topics', 'questions.topic_id', '=', 'topics.id')
                ->select('topics.id as topic_id', 'topics.topic_name')
                ->selectRaw('COUNT(exam_questions.id) as question_count')
                ->groupBy('topics.id', 'topics.topic_name')
                ->orderBy('question_count', 'desc')
                ->limit(5) // Top 5 topics per exam
                ->get();

            $result[] = [
                'exam_id' => $exam->id,
                'exam_title' => $exam->exam_title,
                'total_questions' => $topicStats->sum('question_count'),
                'top_topics' => $topicStats,
            ];
        }

        // Sort by total questions descending
        usort($result, function ($a, $b) {
            return $b['total_questions'] - $a['total_questions'];
        });

        return response()->json([
            'category_id' => $categoryId,
            'exams' => $result,
        ]);
    }

    /**
     * Send exam quiz via Telegram.
     */
    public function sendViaTelegram(Request $request, $id, TelegramService $telegramService)
    {
        $exam = Exam::with(['category', 'examQuestions.question'])
            ->findOrFail($id);

        $userIds = $request->input('user_ids');

        $this->sendTelegramNotification($exam, $telegramService, $userIds);

        return response()->json([
            'message' => 'Telegram notification process initiated for Exam',
        ]);
    }

    /**
     * Send Telegram notification for an Exam to premium students.
     */
    private function sendTelegramNotification($exam, TelegramService $telegramService, $userIds = null)
    {
        // Filter: Active premium users with a registered telegram_chat_id
        $query = User::where('is_premium', true)
            ->where(function ($query) {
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
            Log::info('No premium users with telegram_chat_id found for exam broadcast.');
            return;
        }

        $message = "<b>🚀 New Quiz Available!</b>\n\n";
        $message .= "📝 <b>Exam Title:</b> " . $exam->exam_title . "\n";
        if ($exam->quiz_date) {
            $message .= "📅 <b>Date:</b> " . \Carbon\Carbon::parse($exam->quiz_date)->format('Y-m-d') . "\n";
        }
        $message .= "❓ <b>Questions:</b> " . $exam->examQuestions()->count() . "\n";
        if ($exam->total_time) {
            $message .= "⏱ <b>Time Limit:</b> " . $exam->total_time . " minutes\n";
        }
        $message .= "📚 <b>Category:</b> " . ($exam->category ? ($exam->category->name ?? $exam->category->category_name) : 'N/A') . "\n\n";
        $message .= "<i>Get ahead with our premium challenges!</i>\n";

        // Add link if frontend URL is configured
        $appUrl = config('app.frontend_url') ?? env('NEXT_PUBLIC_FRONTEND_URL') ?? 'https://ofijan.com';
        $message .= "\n<a href=\"{$appUrl}/client/exams/{$exam->id}\">Start Exam Now</a>";

        $successCount = 0;
        foreach ($users as $user) {
            $personalizedMessage = "Hello <b>" . ($user->name ?? 'Premium Student') . "</b>,\n\n" . $message;
            if ($telegramService->sendMessage($user->telegram_chat_id, $personalizedMessage)) {
                $successCount++;
            }
        }

        Log::info("Telegram broadcast sent to {$successCount} premium users for exam #{$exam->id}.");
    }

    /**
     * Activate an exam.
     */
    public function activate($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->update(['is_active' => true]);

        return response()->json([
            'message' => 'Exam activated successfully',
            'exam' => new ExamResource($exam),
        ]);
    }

    /**
     * Deactivate an exam.
     */
    public function deactivate($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->update(['is_active' => false]);

        return response()->json([
            'message' => 'Exam deactivated successfully',
            'exam' => new ExamResource($exam),
        ]);
    }

    /**
     * Toggle exam active status.
     */
    public function toggleStatus($id)
    {
        $exam = Exam::findOrFail($id);
        $newStatus = !$exam->is_active;
        $exam->update(['is_active' => $newStatus]);

        return response()->json([
            'message' => $newStatus ? 'Exam activated successfully' : 'Exam deactivated successfully',
            'is_active' => $newStatus,
            'exam' => new ExamResource($exam),
        ]);
    }
}
