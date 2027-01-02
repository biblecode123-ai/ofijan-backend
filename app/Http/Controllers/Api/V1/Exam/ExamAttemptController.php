<?php

namespace App\Http\Controllers\Api\V1\Exam;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Resources\ExamAttemptResource;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamMode;
use App\Models\Leaderboard;
use App\Models\OptionStatistic;
use App\Models\QuestionFlag;
use App\Models\QuestionStat;
use App\Models\Question;
use App\Models\StudentAnswer;
use App\Models\User;
use App\Models\UserActivityLog;
use App\Services\DepartmentPremiumService;
use App\Services\ExamAttempt\GamingAnswerLock;
use App\Services\ExamSubmissionService;
use App\Services\Performance\ValidPerformanceAnswers;
use App\Services\StudentDepartmentQuestionBankScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;

class ExamAttemptController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $query = ExamAttempt::with(['user', 'exam', 'exam.category']);
        $this->limitToOwnAttemptsUnlessStaff($query);
        $attempts = $query->paginate(10);

        return ExamAttemptResource::collection($attempts);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return ExamAttemptResource|\Illuminate\Http\JsonResponse
     */
    public function store(Request $request): ExamAttemptResource|\Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        if (! $user || (! $user->hasRole('admin'))) {
            return response()->json(['message' => 'Only authorized staff may create attempts manually.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:users,id',
            'exam_id' => 'required|exists:exams,id',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after:start_time',
            'score' => 'nullable|integer|min:0',
            'total_questions' => 'required|integer|min:1',
            'correct_answers' => 'nullable|integer|min:0',
            'status' => 'required|in:started,in_progress,completed,expired,abandoned',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['user_id'] = $data['student_id'];
        unset($data['student_id']);
        $attempt = ExamAttempt::create($data);

        return new ExamAttemptResource($attempt);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return ExamAttemptResource
     */
    public function show($id): \Illuminate\Http\JsonResponse
    {
        $user = auth()->user();
        if (! $user) {
            abort(401, 'Authentication required.');
        }

        $attempt = ExamAttempt::with(['user', 'exam', 'exam.category', 'studentAnswers'])
            ->findOrFail($id);

        $isOwner = (int) $attempt->user_id === (int) $user->id;
        if (! $user->hasRole('admin') && ! $isOwner
            && (! $user->hasRole('teacher') || ! $this->teacherCanViewAttempt($user, $attempt))) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $recommendationService = app(\App\Services\Exam\ExamAttemptShortNoteRecommendationService::class);
        $recommendedNotes = $attempt->status === 'completed' ? $recommendationService->getRecommendations($attempt->id) : [];

        return response()->json([
            'data' => new ExamAttemptResource($attempt),
            'recommended_short_notes' => $recommendedNotes
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return ExamAttemptResource|\Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id): ExamAttemptResource|\Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        if (! $user || (! $user->hasRole('admin'))) {
            return response()->json(['message' => 'Only authorized staff may modify attempt records.'], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'sometimes|required|exists:users,id',
            'exam_id' => 'sometimes|required|exists:exams,id',
            'start_time' => 'sometimes|required|date',
            'end_time' => 'nullable|date|after:start_time',
            'score' => 'nullable|integer|min:0',
            'total_questions' => 'sometimes|required|integer|min:1',
            'correct_answers' => 'nullable|integer|min:0',
            'status' => 'sometimes|required|in:started,in_progress,completed,expired,abandoned',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::findOrFail($id);
        $attempt->update($validator->validated());

        return new ExamAttemptResource($attempt);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): \Illuminate\Http\JsonResponse
    {
        $user = request()->user();
        if (! $user || (! $user->hasRole('admin'))) {
            return response()->json(['message' => 'Only authorized staff may delete attempt records.'], 403);
        }

        $attempt = ExamAttempt::findOrFail($id);
        $attempt->delete();

        return response()->json(['message' => 'Exam attempt deleted successfully']);
    }

    /**
     * Get exam attempts for a specific student.
     *
     * @param  int  $userId
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function studentAttempts($userId): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['user_id' => $userId], [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = auth()->user();
        if (! $user) {
            return response()->json(['message' => 'Authentication required.'], 401);
        }
        if (! $user->hasRole('admin') && (int) $user->id !== (int) $userId) {
            return response()->json(['message' => 'You may only view your own exam attempts.'], 403);
        }

        $attempts = ExamAttempt::where('user_id', $userId)
            ->with(['exam', 'exam.category', 'examMode'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return ExamAttemptResource::collection($attempts);
    }

    /**
     * Return a student's own attempt-level analytics.
     */
    public function getAttemptPerformanceDetail(Request $request, int $attemptId): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Authentication required.'], 401);
        }

        try {
            $data = app(\App\Services\Performance\AttemptPerformanceAnalyticsService::class)
                ->getAttemptDetail((int) $user->id, $attemptId);

            if ($data === null) {
                return response()->json(['message' => 'Attempt not found.'], 404);
            }

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Throwable $exception) {
            \Illuminate\Support\Facades\Log::error('Student attempt performance detail failed', [
                'attempt_id' => $attemptId,
                'student_id' => (int) $user->id,
                'exception' => get_class($exception),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'The attempt performance report could not be loaded. Please try again.',
            ], 500);
        }
    }

    /**
     * Get current authenticated user's exam attempts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMyAttempts(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        
        // Include the persisted answer records so the history API can report
        // real correct / incorrect / unanswered counts instead of stale summary
        // columns on older attempts. Bound page size to keep this endpoint safe.
        $perPage = min(100, max(1, (int) $request->query('per_page', 10)));

        $hasResponse = function ($query) {
            $query->whereNotNull('selected_option_id')
                ->orWhereRaw("TRIM(COALESCE(selected_option, '')) NOT IN ('', '[]', '{}', 'null')")
                ->orWhereRaw("TRIM(COALESCE(answer_text, '')) NOT IN ('', '[]', '{}', 'null')");
        };

        $attempts = ExamAttempt::where('user_id', $user->id)
            ->with([
                'exam',
                'exam.category',
                'examMode',
            ])
            ->withCount([
                'studentAnswers as answer_rows_count',
                'studentAnswers as answered_answer_rows_count' => fn ($query) => $query->where($hasResponse),
                'studentAnswers as correct_answer_rows_count' => fn ($query) => $query->where('is_correct', true)->where($hasResponse),
                'studentAnswers as incorrect_answer_rows_count' => fn ($query) => $query->where('is_correct', false)->where($hasResponse),
            ])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => ExamAttemptResource::collection($attempts)->resolve(),
            'meta' => [
                'current_page' => $attempts->currentPage(),
                'last_page' => $attempts->lastPage(),
                'per_page' => $attempts->perPage(),
                'total' => $attempts->total(),
            ],
            'message' => 'Your exam attempts retrieved successfully'
        ]);
    }

    /**
     * Get exam attempts for a specific exam.
     *
     * @param  int  $examId
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
     */
    public function examAttempts($examId): \Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $query = ExamAttempt::where('exam_id', $examId)
            ->with(['user', 'exam.category'])
            ->orderBy('created_at', 'desc');
        $this->limitToOwnAttemptsUnlessStaff($query);
        $attempts = $query->paginate(10);

        return ExamAttemptResource::collection($attempts);
    }

    public function startExam(Request $request, $examId = null): ExamAttemptResource|\Illuminate\Http\JsonResponse
    {
        // The exam id may arrive through the URL ({examId}) or the request
        // body (exam_id). Accept either so clients that only send the mode
        // (mirroring the public exam start contract) do not fail validation.
        $resolvedExamId = $request->route('examId') ?? $examId ?? $request->input('exam_id');
        if ($resolvedExamId !== null) {
            $request->merge(['exam_id' => $resolvedExamId]);
        }

        // Normalise common mode aliases and default to 'test' when omitted.
        if (! $request->filled('mode')) {
            foreach (['exam_mode', 'examMode', 'mode_name', 'attempt_mode'] as $alias) {
                if ($request->filled($alias)) {
                    $request->merge(['mode' => $request->input($alias)]);
                    break;
                }
            }
        }
        if (! $request->filled('mode')) {
            $request->merge(['mode' => 'test']);
        }

        // Get user_id from authenticated user
        $userId = $request->user()->id;

        $validator = Validator::make($request->all(), [
            'exam_id' => 'required|exists:exams,id',
            'mode' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $exam = Exam::with(['category', 'allowedModes'])->findOrFail($request->exam_id);
        $category = $exam->category;

        // Internal diagnostic containers are not normal student exams. They
        // are served only through the per-attempt endpoint that enforces the
        // student's saved one-question-per-course allowlist.
        if ($category?->slug === 'ofijan-diagnostic') {
            return response()->json([
                'success' => false,
                'message' => 'Open your diagnostic from the student diagnostic page.',
                'error_code' => 'DIAGNOSTIC_ROUTE_REQUIRED',
            ], 403);
        }

        // Normalize any client alias (real-exam / real_exam / real_state ...) to
        // the canonical catalog name, then resolve the catalog row. The mode
        // column on attempts is the exam_mode_id FK — it must be persisted,
        // otherwise mode-based analytics silently lose every attempt.
        $modeName = Exam::normalizeModeName($request->mode);
        $examMode = $modeName ? ExamMode::where('name', $modeName)->first() : null;

        // Fall back gracefully instead of 422 when the requested mode is not
        // present in the catalog, so a client that sends a slightly off mode
        // name can still start the exam.
        if (!$examMode) {
            foreach (['test', 'study'] as $fallback) {
                $examMode = ExamMode::where('name', $fallback)->first();
                if ($examMode) {
                    $modeName = $fallback;
                    break;
                }
            }
        }
        if (!$examMode) {
            $examMode = ExamMode::first();
            $modeName = $examMode ? $examMode->name : 'test';
        }

        // ── ACCESS: department ownership + Premium preview decided by the one
        // authority (ExamAccessService). A non-Premium student in a Premium-
        // eligible department MAY start: the attempt is capped to the first N
        // questions they are allowed to see (questions 11+ stay locked).
        $access = \App\Services\Exam\ExamAccessService::decideFor($request->user(), $exam);

        if (! $access->allowed) {
            return response()->json([
                'success' => false,
                'message' => $access->message,
                'error_code' => $access->code,
            ], 403);
        }

        // Per-exam mode enforcement (explicit configuration, falling back to
        // category defaults). The frontend list is advisory only — never trust it.
        $allowedModes = $exam->getAllowedModeNames();
        if (!in_array($modeName, $allowedModes, true) && !empty($allowedModes)) {
            $modeName = $allowedModes[0];
            $examMode = ExamMode::where('name', $modeName)->first() ?: $examMode;
        }

        // SaaS Rule: Game Mode requires Premium.
        if ($request->mode === 'gaming') {
            $user = User::findOrFail($userId);
            if (!(DepartmentPremiumService::hasAccess($user, $exam->department_id ?: $user->department_id) || $user->isTutorial())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Game Mode requires a premium subscription.',
                    'premium_required' => true,
                ], 403);
            }
        }

        // Get the effective time limit before the resume path, because resumed
        // attempts return the same exam metadata as newly created attempts.
        $effectiveTimeLimit = $exam->getEffectiveTimeLimit();

        // Resume an active attempt when it already belongs to the requested
        // mode. Older study attempts may have a legacy mode='test' value while
        // exam_mode_id correctly points to Study; the FK-backed relation is the
        // authoritative mode in that case.
        $ongoingAttempt = ExamAttempt::with('examMode')
            ->where('user_id', $userId)
            ->where('exam_id', $request->exam_id)
            ->whereIn('status', ['started', 'in_progress'])
            ->latest('id')
            ->first();

        if ($ongoingAttempt) {
            $ongoingMode = Exam::normalizeModeName(
                $ongoingAttempt->examMode?->name ?: $ongoingAttempt->mode
            );

            if ($ongoingMode === $modeName) {
                return response()->json([
                    'attempt' => new ExamAttemptResource($ongoingAttempt),
                    'exam' => [
                        'id' => $exam->id,
                        'title' => $exam->exam_title,
                        'effective_time_limit' => $effectiveTimeLimit,
                    ],
                    'resumed' => true,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'You already have an active ' . ($ongoingMode ?: 'exam') . ' attempt for this exam. Resume or submit that attempt before starting another mode.',
                'error_code' => 'ONGOING_ATTEMPT_EXISTS',
                'attempt' => new ExamAttemptResource($ongoingAttempt),
                'active_mode' => $ongoingMode,
                'requested_mode' => $modeName,
            ], 422);
        }

        $accessQuestionIds = \App\Services\Exam\ExamAccessService::attemptQuestionIds($request->user(), $exam);
        $questionCount = $accessQuestionIds ? count($accessQuestionIds) : $exam->questions()->count();

        $attempt = ExamAttempt::create([
            'user_id' => $userId,
            'exam_id' => $request->exam_id,
            'exam_mode_id' => $examMode->id,
            // exam_attempts.mode is enum('study','test','gaming','real_exam')
            // and defaults to 'test' — keep it in sync with exam_mode_id or
            // every non-test attempt (study/gaming/real) is recorded as 'test',
            // breaking mode-based analytics and the answer-key security gates.
            'mode' => $modeName === 'real_state' ? 'real_exam' : $modeName,
            'source' => $request->header('X-Source') ?? $request->get('source_context'),
            'start_time' => now(),
            'expires_at' => $this->expiresAtFor($exam),
            'status' => 'started',
            'attempt_status' => 'active',
            'total_questions' => $questionCount,
            'original_exam_question_count' => (int) DB::table('exam_questions')
                ->where('exam_id', $exam->id)
                ->count(),
            'access_question_ids' => $accessQuestionIds,
            'time_taken' => 0,
        ]);

        try {
            app(\App\Services\Performance\AttemptQuestionSnapshotService::class)
                ->captureForAttempt($attempt);
        } catch (\Throwable $exception) {
            \Illuminate\Support\Facades\Log::error('Could not capture attempt question metadata', [
                'attempt_id' => $attempt->id,
                'error' => $exception->getMessage(),
            ]);
        }

        UserActivityLog::create([
            'user_id' => $userId,
            'activity_type' => 'exam_started',
            'description' => 'Started exam: '.$exam->exam_title,
            'reference_id' => $attempt->id,
            'metadata' => [
                'exam_category' => $exam->category->name,
                'time_limit_minutes' => $effectiveTimeLimit,
            ],
        ]);

        return response()->json([
            'attempt' => new ExamAttemptResource($attempt),
            'exam' => [
                'id' => $exam->id,
                'title' => $exam->exam_title,
                'effective_time_limit' => $effectiveTimeLimit,
            ],
        ]);
    }

    /**
     * Submit/complete an exam attempt.
     */
    public function submitExam(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|integer|exists:questions,id',
            'answers.*.selected_option_id' => 'nullable|integer|exists:question_options,id',
            'answers.*.answer_text' => 'nullable|string',
            'answers.*.time_taken_seconds' => 'nullable|integer|min:0|max:86400',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::findOrFail($id);

        $userId = $request->user()->id; // never trust a client-sent user_id
        if ((int) $attempt->user_id !== (int) $userId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (! in_array($attempt->status, ['started', 'in_progress'], true)) {
            return response()->json([
                'message' => 'This exam attempt is not active and cannot be submitted.',
                'status' => $attempt->status,
            ], 423);
        }

        $exam = Exam::findOrFail($attempt->exam_id);

        // Validate the complete submitted payload before grading or persisting
        // anything. The final-submit endpoint must enforce the same exam,
        // Premium subset, and option/question relationship as autosave.
        $submittedAnswers = collect($request->input('answers', []))->values();
        $examQuestionIds = DB::table('exam_questions')
            ->where('exam_id', $attempt->exam_id)
            ->pluck('question_id')
            ->map(fn ($questionId) => (int) $questionId)
            ->all();
        $examQuestionLookup = array_flip($examQuestionIds);

        // Ignore answers for questions outside this exam. They must never be
        // persisted or graded, but should not invalidate legitimate answers
        // submitted in the same payload.
        $submittedAnswers = $submittedAnswers
            ->filter(fn ($answer) => isset($examQuestionLookup[(int) $answer['question_id']]))
            ->values();

        $allowedQuestionIds = $attempt->access_question_ids;
        if (is_array($allowedQuestionIds) && count($allowedQuestionIds) > 0) {
            $allowedLookup = array_flip(array_map('intval', $allowedQuestionIds));
            $lockedQuestionIds = $submittedAnswers
                ->pluck('question_id')
                ->map(fn ($questionId) => (int) $questionId)
                ->filter(fn ($questionId) => ! isset($allowedLookup[$questionId]))
                ->unique()
                ->values();

            if ($lockedQuestionIds->isNotEmpty()) {
                return response()->json([
                    'message' => 'Some submitted questions are locked for this attempt.',
                    'locked_question_ids' => $lockedQuestionIds,
                ], 403);
            }
        }

        $submittedOptions = $submittedAnswers
            ->filter(fn ($answer) => ! empty($answer['selected_option_id']))
            ->values();

        if ($submittedOptions->isNotEmpty()) {
            $optionQuestionIds = DB::table('question_options')
                ->whereIn('id', $submittedOptions->pluck('selected_option_id')->unique())
                ->pluck('question_id', 'id');

            $mismatchedOptionIds = $submittedOptions
                ->filter(fn ($answer) => (int) $optionQuestionIds->get((int) $answer['selected_option_id']) !== (int) $answer['question_id'])
                ->pluck('selected_option_id')
                ->unique()
                ->values();

            if ($mismatchedOptionIds->isNotEmpty()) {
                return response()->json([
                    'message' => 'One or more selected options do not belong to their questions.',
                    'invalid_option_ids' => $mismatchedOptionIds,
                ], 422);
            }
        }

        // ── ACCESS: the attempt must still be allowed under the CURRENT rules
        // (the same decision that capped it at start).
        $access = \App\Services\Exam\ExamAccessService::decideFor($request->user(), $exam);
        if (! $access->allowed) {
            return response()->json([
                'success' => false,
                'message' => $access->message,
                'error_code' => $access->code,
            ], 403);
        }

        // Auto-submit if time has expired (server-side enforcement)
        $timeExpired = $attempt->hasTimeExpired();
        if ($timeExpired) {
            $attempt->update(['time_expired' => true]);
        }

        // GAMING: the first answer given to a question is final. The stored
        // answers replace whatever the client sends for those questions, so
        // answers can't be swapped after a verdict was shown.
        $answers = $submittedAnswers->all();
        if (GamingAnswerLock::applies($attempt)) {
            $answers = app(GamingAnswerLock::class)->mergeStoredAnswers($attempt, $answers);
        }

        // Process the exam completion
        $result = app(ExamSubmissionService::class)->processSubmission($attempt, $answers);

        return response()->json([
            'message' => $timeExpired ? 'Time expired. Exam auto-submitted.' : 'Exam completed successfully',
            'time_expired' => $timeExpired,
            'score' => $attempt->fresh()->score,
            'correct_answers' => $result['correct_answers'],
            'wrong_answers' => $result['wrong_answers'],
            'skipped_answers' => $result['skipped_answers'],
            'total_questions' => $result['total_questions'],
            'attempt' => new ExamAttemptResource($attempt->fresh()),
        ]);
    }

    /** Expiry for a new attempt. */
    private function expiresAtFor(Exam $exam): \Illuminate\Support\Carbon
    {
        return $exam->getExpiresAtFor();
    }

    /**
     * POST /student/exams/attempts/{attemptId}/check-answer
     *
     * Verdict for one answer in a gaming attempt. The first answer to a
     * question is stored and final; asking again returns the verdict for the
     * stored answer, never for a new one.
     */
    public function checkGamingAnswer(Request $request, $attemptId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'question_id' => 'required|integer',
            'selected_option_id' => 'nullable|integer',
            'answer_text' => 'nullable|string|max:10000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if ($request->input('selected_option_id') === null
            && ($request->input('answer_text') === null || $request->input('answer_text') === '')) {
            return response()->json(['message' => 'Send selected_option_id or answer_text.'], 422);
        }

        $attempt = ExamAttempt::find($attemptId);
        if (! $attempt) {
            return response()->json(['message' => 'Exam attempt not found.'], 404);
        }

        if ((int) $attempt->user_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (! GamingAnswerLock::applies($attempt)) {
            return response()->json([
                'message' => 'Answer checks are only available in Game Mode.',
                'error_code' => 'NOT_A_GAMING_ATTEMPT',
            ], 422);
        }

        if (! in_array($attempt->status, ['started', 'in_progress'], true)) {
            return response()->json([
                'message' => 'This attempt is not active.',
                'status' => $attempt->status,
            ], 423);
        }

        if ($attempt->hasTimeExpired()) {
            return response()->json([
                'message' => 'The time limit for this attempt has expired.',
                'time_expired' => true,
            ], 423);
        }

        $questionId = (int) $request->input('question_id');
        if (! GamingAnswerLock::questionInAttempt($attempt, $questionId)) {
            return response()->json(['message' => 'This question is not part of this attempt.'], 422);
        }

        $question = Question::with('options')->find($questionId);
        if (! $question) {
            return response()->json(['message' => 'Question not found.'], 404);
        }

        $result = app(GamingAnswerLock::class)->check($attempt, $question, [
            'selected_option_id' => $request->input('selected_option_id'),
            'answer_text' => $request->input('answer_text'),
        ]);

        if ($attempt->status === 'started') {
            $attempt->update(['status' => 'in_progress']);
        }

        return response()->json(['success' => true, 'data' => $result]);
    }

    /**
     * POST /student/exams/attempts/{attemptId}/answers/batch
     * Batch save answers with version tracking (idempotent upsert).
     */
    public function batchSaveAnswers(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'answers' => 'required|array|max:200',
            'answers.*.question_id' => 'required|integer|exists:questions,id',
            'answers.*.selected_option_id' => 'nullable|integer|exists:question_options,id',
            'answers.*.answer_text' => 'nullable|string|max:10000',
            'answers.*.version' => 'nullable|integer|min:1',
            'answers.*.is_skipped' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::findOrFail($id);

        // Authorization check
        $userId = $request->user()->id;
        if ($attempt->user_id != $userId) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check if attempt is still active
        if (!in_array($attempt->status, ['started', 'in_progress'])) {
            return response()->json([
                'message' => 'This exam attempt is not active and cannot accept new answers.',
                'status' => $attempt->status,
            ], 423);
        }

        // Auto-submit if time has expired
        if ($attempt->hasTimeExpired()) {
            $attempt->update(['time_expired' => true]);
            return response()->json([
                'message' => 'Time expired. Exam has been auto-submitted.',
                'time_expired' => true,
            ], 423);
        }

        // Verify all questions belong to this exam
        $exam = Exam::findOrFail($attempt->exam_id);
        $questionIds = $exam->questions()->pluck('questions.id')->toArray();
        $invalidQuestions = collect($request->answers)
            ->pluck('question_id')
            ->diff($questionIds);

        if ($invalidQuestions->isNotEmpty()) {
            return response()->json([
                'message' => 'Some questions do not belong to this exam.',
                'invalid_question_ids' => $invalidQuestions->values(),
            ], 422);
        }

        // Enforce the exact question subset granted when this attempt began.
        // Batch writes must not bypass the Premium preview cap.
        $allowedQuestionIds = $attempt->access_question_ids;
        if (is_array($allowedQuestionIds) && count($allowedQuestionIds) > 0) {
            $allowedLookup = array_flip(array_map('intval', $allowedQuestionIds));
            $lockedQuestionIds = collect($request->answers)
                ->pluck('question_id')
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($questionId) => ! isset($allowedLookup[$questionId]))
                ->values();

            if ($lockedQuestionIds->isNotEmpty()) {
                return response()->json([
                    'message' => 'Some questions are locked for this attempt.',
                    'locked_question_ids' => $lockedQuestionIds,
                ], 403);
            }
        }

        // Every selected option must belong to the question in the same
        // batch item. Global option existence validation alone is not enough.
        $submittedOptions = collect($request->answers)
            ->filter(fn ($answer) => ! empty($answer['selected_option_id']))
            ->values();

        if ($submittedOptions->isNotEmpty()) {
            $optionQuestionIds = DB::table('question_options')
                ->whereIn('id', $submittedOptions->pluck('selected_option_id')->unique())
                ->pluck('question_id', 'id');

            $mismatchedOptionIds = $submittedOptions
                ->filter(fn ($answer) => (int) $optionQuestionIds->get((int) $answer['selected_option_id']) !== (int) $answer['question_id'])
                ->pluck('selected_option_id')
                ->unique()
                ->values();

            if ($mismatchedOptionIds->isNotEmpty()) {
                return response()->json([
                    'message' => 'One or more selected options do not belong to their questions.',
                    'invalid_option_ids' => $mismatchedOptionIds,
                ], 422);
            }
        }

        // GAMING: an answer already on record is final.
        $lockedIds = GamingAnswerLock::applies($attempt)
            ? array_flip(app(GamingAnswerLock::class)->lockedQuestionIds($attempt))
            : [];

        DB::beginTransaction();
        try {
            $savedAnswers = [];
            $skippedAnswers = [];
            $lockedAnswers = [];

            foreach ($request->answers as $answerData) {
                $questionId = $answerData['question_id'];
                $optionId = $answerData['selected_option_id'] ?? null;
                $answerText = $answerData['answer_text'] ?? null;
                $clientVersion = $answerData['version'] ?? 1;
                $isExplicitDiagnosticSkip = $attempt->source === 'diagnostic'
                    && filter_var($answerData['is_skipped'] ?? false, FILTER_VALIDATE_BOOLEAN);

                if (isset($lockedIds[(int) $questionId])) {
                    $lockedAnswers[] = $questionId;
                    continue;
                }

                // Skip if no value provided
                if ($optionId === null && $answerText === null && ! $isExplicitDiagnosticSkip) {
                    $skippedAnswers[] = $questionId;
                    continue;
                }

                // Check existing answer
                $existingAnswer = StudentAnswer::where('attempt_id', $attempt->id)
                    ->where('question_id', $questionId)
                    ->lockForUpdate()
                    ->first();

                // Version conflict check
                if ($existingAnswer && $existingAnswer->version > $clientVersion) {
                    // Server version is newer - skip this answer
                    $skippedAnswers[] = $questionId;
                    continue;
                }

                // Upsert with version increment
                $newVersion = $existingAnswer ? $existingAnswer->version + 1 : 1;

                StudentAnswer::updateOrCreate(
                    [
                        'attempt_id' => $attempt->id,
                        'question_id' => $questionId,
                    ],
                    [
                        'selected_option_id' => $optionId,
                        'answer_text' => $answerText,
                        'version' => $newVersion,
                        'last_synced_at' => now(),
                        'answered_at' => $existingAnswer?->answered_at ?? now(),
                    ]
                );

                $savedAnswers[] = [
                    'question_id' => $questionId,
                    'version' => $newVersion,
                ];
            }

            DB::commit();

            return response()->json([
                'message' => 'Answers saved successfully.',
                'saved_count' => count($savedAnswers),
                'skipped_count' => count($skippedAnswers),
                'saved_answers' => $savedAnswers,
                'skipped_question_ids' => $skippedAnswers,
                'locked_question_ids' => $lockedAnswers,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Batch save answers failed: ' . $e->getMessage(), [
                'attempt_id' => $attempt->id,
                'user_id' => $userId,
            ]);

            return response()->json([
                'message' => 'Failed to save answers.',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }

    /**
     * Get exam statistics
     *
     * @param  int  $examId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getExamStatistics($examId): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $totalAttempts = ExamAttempt::where('exam_id', $examId)->count();
        $uniqueStudents = ExamAttempt::where('exam_id', $examId)->distinct('user_id')->count('user_id');
        $completedAttempts = ExamAttempt::where('exam_id', $examId)->where('status', 'completed')->count();
        $averageScore = ExamAttempt::where('exam_id', $examId)->where('status', 'completed')->avg('score');
        $averageTime = ExamAttempt::where('exam_id', $examId)->where('status', 'completed')->avg('time_taken');

        $attemptsByStatus = ExamAttempt::where('exam_id', $examId)
            ->select('status')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('status')
            ->paginate(10);

        $topPerformers = ExamAttempt::where('exam_id', $examId)
            ->where('status', 'completed')
            ->with(['user:id,name,email'])
            ->orderBy('score', 'desc')
            ->limit(10)
            ->paginate(10);

        return response()->json([
            'total_attempts' => $totalAttempts,
            'unique_students' => $uniqueStudents,
            'completed_attempts' => $completedAttempts,
            'average_score' => round($averageScore ?? 0, 2),
            'average_time' => round($averageTime ?? 0, 2),
            'attempts_by_status' => $attemptsByStatus,
            'top_performers' => $topPerformers,
        ]);
    }

    /**
     * Get performance for a specific student.
     *
     * @param  int  $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStudentPerformance($userId): \Illuminate\Http\JsonResponse
    {
        $validator = Validator::make(['user_id' => $userId], [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $totalAttempts = ExamAttempt::where('user_id', $userId)->count();
        $completedAttempts = ExamAttempt::where('user_id', $userId)->where('status', 'completed')->count();
        $averageScore = ExamAttempt::where('user_id', $userId)->where('status', 'completed')->avg('score');
        $averageTime = ExamAttempt::where('user_id', $userId)->where('status', 'completed')->avg('time_taken');

        $recentAttempts = ExamAttempt::where('user_id', $userId)
            ->with(['exam', 'exam.category', 'examMode'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->paginate(10);

        $performanceByExam = ExamAttempt::where('user_id', $userId)
            ->where('status', 'completed')
            ->join('exams', 'exam_attempts.exam_id', '=', 'exams.id')
            ->join('exam_categories', 'exams.category_id', '=', 'exam_categories.id')
            ->select('exams.exam_title', 'exam_categories.name as category_name')
            ->selectRaw('AVG(exam_attempts.score) as avg_score')
            ->selectRaw('COUNT(*) as attempts')
            ->groupBy('exams.id', 'exams.exam_title', 'exam_categories.name')
            ->paginate(10);

        return response()->json([
            'total_attempts' => $totalAttempts,
            'completed_attempts' => $completedAttempts,
            'completion_rate' => $totalAttempts > 0 ? round(($completedAttempts / $totalAttempts) * 100, 2) : 0,
            'average_score' => round($averageScore ?? 0, 2),
            'average_time' => round($averageTime ?? 0, 2),
            'recent_attempts' => ExamAttemptResource::collection($recentAttempts),
            'performance_by_exam' => $performanceByExam,
        ]);
    }

    /**
     * Get ongoing exam attempts.
     */
    public function getOngoingAttempts()
    {
        $ongoingAttempts = ExamAttempt::whereIn('status', ['started', 'in_progress'])
            ->with(['user', 'exam', 'exam.category'])
            ->orderBy('start_time', 'asc')
            ->paginate(10);

        return ExamAttemptResource::collection($ongoingAttempts);
    }

    /**
     * Abandon an exam attempt.
     */
    public function abandonAttempt($id)
    {
        $attempt = ExamAttempt::findOrFail($id);

        // SECURITY: Authorize access to prevent IDOR
        $user = auth()->user();
        if ($user && $user->hasRole('student') && $attempt->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($attempt->status === 'completed') {
            return response()->json(['message' => 'Cannot abandon a completed exam attempt'], 422);
        }

        $attempt->update([
            'end_time' => now(),
            'status' => 'abandoned',
        ]);

        UserActivityLog::create([
            'user_id' => $attempt->user_id,
            'activity_type' => 'exam_abandoned',
            'description' => 'Abandoned exam attempt',
            'reference_id' => $attempt->id,
        ]);

        return new ExamAttemptResource($attempt);
    }

    /**
     * Get the result of an exam attempt.
     */
    public function getResult($id)
    {
        $attempt = ExamAttempt::with(['exam'])->findOrFail($id);

        // SECURITY: Authorize access to prevent IDOR
        $user = auth()->user();
        if ($user && $user->hasRole('student') && $attempt->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Audience entitlement: only reveal results while the user holds the plan
        if ($attempt->exam) {
            $student = $user ?? ($attempt->user_id ? \App\Models\User::find($attempt->user_id) : null);
            if (! \App\Services\EntitlementService::canAccess($student, $attempt->exam->audience ?? 'public', $attempt->exam)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your current subscription plan does not include access to this exam.',
                    'error_code' => 'INSUFFICIENT_ENTITLEMENT',
                ], 403);
            }
        }

        if ($attempt->status !== 'completed') {
            return response()->json(['message' => 'This exam attempt is not yet completed'], 422);
        }

        return response()->json([
            'score' => $attempt->score,
            'correct_answers' => $attempt->correct_answers ?? 0,
            'wrong_answers' => $attempt->wrong_answers ?? 0,
            'skipped' => $attempt->skipped_answers ?? 0,
            'total_questions' => $attempt->total_questions ?? 0,
            'exam_title' => $attempt->exam->exam_title ?? null,
            'completed_at' => $attempt->end_time,
        ]);
    }

    /**
     * Get question analytics for an exam.
     */
    public function getQuestionAnalytics($examId)
    {
        $validator = Validator::make(['exam_id' => $examId], [
            'exam_id' => 'required|exists:exams,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = request()->user();
        $exam = Exam::findOrFail($examId);
        if (! $user || (! $user->hasRole('admin')
            && (! $user->hasRole('teacher') || (int) $exam->created_by !== (int) $user->id))) {
            return response()->json(['message' => 'You may only view analytics for exams you own.'], 403);
        }

        $statistics = QuestionStat::where('exam_id', $examId)
            ->with(['question:id,question_text,question_type'])
            ->paginate(10);

        $analytics = $statistics->map(function ($stat) {
            return [
                'question_id' => $stat->question_id,
                'question_text' => $stat->question->question_text ?? null,
                'question_type' => $stat->question->question_type ?? null,
                'total_attempts' => $stat->total_attempts,
                'unique_users_count' => $stat->unique_users_count,
                'correct_answers' => $stat->correct_answers,
                'wrong_answers' => $stat->wrong_answers,
                'skipped_answers' => $stat->skipped_answers,
                'difficulty_index' => round($stat->difficulty_index, 4),
                'difficulty_classification' => ExamSubmissionService::getDifficultyClassification($stat->difficulty_index),
            ];
        });

        return response()->json([
            'exam_id' => $examId,
            'questions' => $analytics,
        ]);
    }

    /**
     * Get option statistics for a specific question.
     */
    public function getOptionAnalytics($questionId)
    {
        $validator = Validator::make(['question_id' => $questionId], [
            'question_id' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = request()->user();
        if (! $user || ! $user->hasRole('admin')) {
            return response()->json(['message' => 'Only administrators may view cross-exam option analytics.'], 403);
        }

        $optionStats = OptionStatistic::where('question_id', $questionId)
            ->with(['option:id,option_text,is_correct'])
            ->paginate(10);

        $analytics = $optionStats->map(function ($stat) {
            return [
                'option_id' => $stat->option_id,
                'option_text' => $stat->option->option_text ?? null,
                'is_correct' => $stat->option->is_correct ?? false,
                'selected_count' => $stat->selected_count,
            ];
        });

        return response()->json([
            'question_id' => $questionId,
            'options' => $analytics,
        ]);
    }
    /**
     * Get exam attempts count by day of week.
     */
    public function getByDayOfWeek()
    {
        try {
            $query = ExamAttempt::select(
                DB::raw('DAYNAME(created_at) as day'),
                DB::raw('COUNT(*) as count')
            )->where('created_at', '>=', now()->subDays(30));

            // Students see only their own activity; teachers see only their
            // linked students' attempts for exams they own and assigned.
            $this->limitToOwnAttemptsUnlessStaff($query);

            $data = $query
                ->groupBy('day')
                ->orderBy(DB::raw('DAYOFWEEK(created_at)'))
                ->get();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve analytics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Flag a question during an exam attempt for review.
     */
    public function flagQuestion(Request $request, $attemptId)
    {
        $validator = Validator::make($request->all(), [
            'question_id' => 'required|integer|exists:questions,id',
            'flag_type' => 'nullable|string|in:review,unclear,incorrect,other',
            'note' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::findOrFail($attemptId);
        $user = $request->user();

        if ($attempt->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $flag = QuestionFlag::updateOrCreate(
            [
                'attempt_id' => $attemptId,
                'question_id' => $request->question_id,
                'user_id' => $user->id,
            ],
            [
                'flag_type' => $request->input('flag_type', 'review'),
                'note' => $request->input('note'),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Question flagged successfully',
            'flag' => $flag,
        ]);
    }

    /**
     * Get all flags for an attempt.
     */
    public function getFlags(Request $request, $attemptId)
    {
        $attempt = ExamAttempt::findOrFail($attemptId);
        $user = $request->user();

        $isOwner = (int) $attempt->user_id === (int) $user->id;
        $isAdmin = $user->hasRole('admin');
        $isAuthorizedTeacher = $user->hasRole('teacher') && $this->teacherCanViewAttempt($user, $attempt);

        if (! $isOwner && ! $isAdmin && ! $isAuthorizedTeacher) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $flags = QuestionFlag::where('attempt_id', $attemptId)
            ->with('question:id,question_text,question_type')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $flags,
        ]);
    }

    /**
     * Extend time for an exam attempt (admin only).
     */
    public function extendTime(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'additional_minutes' => 'required|integer|min:1|max:120',
            'reason' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::findOrFail($id);

        if ($attempt->status === 'completed') {
            return response()->json(['message' => 'Cannot extend time for a completed attempt'], 422);
        }

        $additionalSeconds = $request->additional_minutes * 60;
        $newExtraTime = ($attempt->extra_time_used ?? 0) + $additionalSeconds;

        $attempt->update([
            'extra_time_used' => $newExtraTime,
            'expires_at' => $attempt->expires_at ? $attempt->expires_at->copy()->addSeconds($additionalSeconds) : now()->addMinutes((int) $request->additional_minutes),
        ]);

        UserActivityLog::create([
            'user_id' => auth()->id(),
            'activity_type' => 'exam_time_extended',
            'description' => "Extended time by {$request->additional_minutes} minutes",
            'reference_id' => $attempt->id,
            'metadata' => [
                'additional_minutes' => $request->additional_minutes,
                'reason' => $request->reason,
                'total_extra_time' => $newExtraTime,
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => "Time extended by {$request->additional_minutes} minutes",
            'extra_time_used' => $newExtraTime,
            'expires_at' => $attempt->fresh()->expires_at,
            'remaining_time' => $attempt->fresh()->getRemainingTime(),
        ]);
    }

    /**
     * Manually grade an essay/matching question (admin/teacher only).
     *
     * The change is audited through the existing user_activity_logs table:
     * the original value, the updated value, the reason, the responsible
     * administrator and the timestamp are all recorded. The attempt score,
     * pass mark and pass/fail verdict are recalculated with the same rule the
     * server used when it graded the attempt, so the official result never
     * drifts away from the awarded marks.
     */
    public function manualGrade(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'question_id' => 'required|integer|exists:questions,id',
            'is_correct' => 'required|boolean',
            'points' => 'required|integer|min:0',
            'feedback' => 'nullable|string|max:1000',
            'reason' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::findOrFail($id);

        if ($attempt->status !== 'completed') {
            return response()->json(['message' => 'Can only grade completed attempts'], 422);
        }

        $studentAnswer = StudentAnswer::where('attempt_id', $id)
            ->where('question_id', $request->question_id)
            ->first();

        if (!$studentAnswer) {
            return response()->json(['message' => 'No answer found for this question'], 404);
        }

        $originalPoints = $studentAnswer->points;
        $originalIsCorrect = (bool) $studentAnswer->is_correct;

        $metadata = is_array($studentAnswer->metadata) ? $studentAnswer->metadata : [];
        if (! empty($request->feedback)) {
            $metadata['grading_notes'] = $request->feedback;
        }

        $studentAnswer->update([
            'is_correct' => $request->is_correct,
            'points' => $request->points,
            'graded_at' => now(),
            'graded_by' => $request->user()->id,
            'metadata' => $metadata ?: null,
        ]);

        // Recalculate attempt score
        $totalScore = StudentAnswer::where('attempt_id', $id)->sum('points');
        $maxPoints = $this->maxPointsForAttempt($attempt);
        $percentageScore = $maxPoints > 0 ? round(($totalScore / $maxPoints) * 100, 2) : 0;

        $correctAnswers = StudentAnswer::where('attempt_id', $id)->where('is_correct', true)->count();
        $wrongAnswers = StudentAnswer::where('attempt_id', $id)->where('is_correct', false)->count();

        $exam = $attempt->exam ?? \App\Models\Exam::find($attempt->exam_id);
        $passMark = (int) ($attempt->pass_mark ?? $exam?->passing_percentage ?? 50);
        $passed = (float) $percentageScore >= (float) $passMark;

        $attempt->update([
            'score' => $percentageScore,
            'correct_answers' => $correctAnswers,
            'wrong_answers' => $wrongAnswers,
            'pass_mark' => $passMark,
            'passed' => $passed,
        ]);

        // The attempt is fully evaluated once no answered manual question is
        // waiting for a grader.
        if ($this->hasPendingManualGrading($attempt->id)) {
            $attempt->forceFill(['attempt_status' => 'submitted'])->save();
        } else {
            $attempt->forceFill(['attempt_status' => 'graded'])->save();
        }

        UserActivityLog::create([
            'user_id' => $request->user()->id,
            'activity_type' => 'exam_attempt_graded',
            'reference_id' => (int) $attempt->id,
            'description' => "Graded question #{$request->question_id} on attempt #{$attempt->id}",
            'metadata' => [
                'question_id' => (int) $request->question_id,
                'attempt_id' => (int) $attempt->id,
                'original_points' => $originalPoints,
                'new_points' => (int) $request->points,
                'original_is_correct' => $originalIsCorrect,
                'new_is_correct' => (bool) $request->is_correct,
                'original_score' => $attempt->getOriginal('score'),
                'new_score' => $percentageScore,
                'reason' => $request->reason ?? null,
                'feedback' => $request->feedback ?? null,
                'graded_by' => $request->user()->id,
                'graded_at' => now()->toDateTimeString(),
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Answer graded successfully',
            'updated_score' => $percentageScore,
            'correct_answers' => $correctAnswers,
            'wrong_answers' => $wrongAnswers,
            'pass_mark' => $passMark,
            'passed' => $passed,
            'grading_status' => $this->hasPendingManualGrading($attempt->id)
                ? \App\Services\AdminResultsService::GRADING_PENDING
                : \App\Services\AdminResultsService::GRADING_REVIEWED,
        ]);
    }

    /**
     * The maximum marks an attempt can earn (a capped attempt never covers
     * the whole exam).
     */
    private function maxPointsForAttempt(ExamAttempt $attempt): float
    {
        $questions = DB::table('exam_questions')
            ->where('exam_id', $attempt->exam_id)
            ->get(['question_id', 'points']);

        $questions = $this->onlyAllowedQuestions($attempt, $questions);

        return (float) $questions->sum(fn ($q) => $q->points ?? 1);
    }

    /**
     * Keep only the exam_questions rows a capped attempt was allowed to see.
     * An attempt with no cap (access_question_ids NULL or empty) keeps all.
     *
     * @param  \Illuminate\Support\Collection  $examQuestions  rows with question_id
     */
    private function onlyAllowedQuestions(ExamAttempt $attempt, \Illuminate\Support\Collection $examQuestions): \Illuminate\Support\Collection
    {
        $allowed = $attempt->access_question_ids;
        // Empty arrays are the established representation for uncapped attempts.
        if (empty($allowed) || ! is_array($allowed)) {
            return $examQuestions;
        }

        $allowed = array_flip(array_map('intval', $allowed));

        return $examQuestions->filter(
            fn ($q) => isset($allowed[(int) $q->question_id])
        )->values();
    }

    /**
     * Whether an attempt still holds an answered manual-grading question
     * that no grader has reviewed yet.
     */
    private function hasPendingManualGrading(int $attemptId): bool
    {
        return DB::table('student_answers as sa')
            ->join('questions as q', 'q.id', '=', 'sa.question_id')
            ->where('sa.attempt_id', $attemptId)
            ->whereIn('q.question_type', \App\Services\AdminResultsService::MANUAL_QUESTION_TYPES)
            ->whereNull('sa.graded_at')
            ->exists();
    }

    /**
     * Teacher-scoped time extension for Real Exam attempts.
     *
     * Only the teacher who created the exam may extend time for attempts
     * on that exam. Supports both targeted (single attempt) and whole-exam
     * (all active attempts) extension via the `attempt_id` / `all_active`
     * flags. Idempotent: repeated calls accumulate the configured minutes.
     */
    public function teacherExtendTime(Request $request, $examId)
    {
        $teacher = $request->user();

        $validated = $request->validate([
            'additional_minutes' => 'required|integer|min:1|max:120',
            'reason' => 'nullable|string|max:255',
            'attempt_id' => 'nullable|integer|exists:exam_attempts,id',
            'all_active' => 'nullable|boolean',
        ]);

        $exam = Exam::where('id', $examId)
            ->where('created_by', $teacher->id)
            ->first();

        if (! $exam) {
            return response()->json(['message' => 'Exam not found or not owned by you'], 404);
        }

        if (! \App\Services\RealExam\RealExamService::isRealExam($exam)) {
            return response()->json(['message' => 'Time extension is only available for Real Exams'], 422);
        }

        $additionalSeconds = $validated['additional_minutes'] * 60;

        // Whole-exam extension: apply to every active attempt on this exam.
        if (!empty($validated['all_active'])) {
            $activeAttempts = ExamAttempt::where('exam_id', $exam->id)
                ->where('attempt_status', 'active')
                ->get();

            if ($activeAttempts->isEmpty()) {
                return response()->json(['message' => 'No active attempts found for this exam'], 422);
            }

            $updated = 0;
            foreach ($activeAttempts as $attempt) {
                $this->applyTimeExtension($attempt, $validated, $additionalSeconds);
                $updated++;
            }

            return response()->json([
                'success' => true,
                'message' => "Time extended by {$validated['additional_minutes']} minutes for {$updated} active attempt(s)",
                'extended_count' => $updated,
                'additional_minutes' => $validated['additional_minutes'],
                'reason' => $validated['reason'] ?? null,
            ]);
        }

        // Targeted single-attempt extension.
        $attempt = ExamAttempt::where('id', $validated['attempt_id'])
            ->where('exam_id', $exam->id)
            ->first();

        if (! $attempt) {
            return response()->json(['message' => 'Attempt not found for this exam'], 404);
        }

        if ($attempt->attempt_status !== 'active') {
            return response()->json(['message' => 'Can only extend time for active attempts'], 422);
        }

        $this->applyTimeExtension($attempt, $validated, $additionalSeconds);

        return response()->json([
            'success' => true,
            'message' => "Time extended by {$validated['additional_minutes']} minutes",
            'attempt_id' => $attempt->id,
            'extra_time_used' => $attempt->fresh()->extra_time_used,
            'expires_at' => $attempt->fresh()->expires_at,
            'remaining_time' => $attempt->fresh()->getRemainingTime(),
            'additional_minutes' => $validated['additional_minutes'],
            'reason' => $validated['reason'] ?? null,
        ]);
    }

    /**
     * Persist a time extension on a single attempt and audit-log it.
     */
    private function applyTimeExtension(ExamAttempt $attempt, array $validated, int $additionalSeconds): void
    {
        $newExtraTime = ($attempt->extra_time_used ?? 0) + $additionalSeconds;

        $attempt->update([
            'extra_time_used' => $newExtraTime,
            'expires_at' => $attempt->expires_at
                ? $attempt->expires_at->copy()->addSeconds($additionalSeconds)
                : now()->addSeconds($additionalSeconds),
        ]);

        UserActivityLog::create([
            'user_id' => auth()->id(),
            'activity_type' => 'exam_time_extended',
            'description' => "Extended time by {$validated['additional_minutes']} minutes",
            'reference_id' => $attempt->id,
            'metadata' => [
                'additional_minutes' => $validated['additional_minutes'],
                'reason' => $validated['reason'] ?? null,
                'total_extra_time' => $newExtraTime,
                'scope' => !empty($validated['all_active']) ? 'whole_exam' : 'single_attempt',
            ],
        ]);
    }

    /**
     * Auto-submit all expired in-progress attempts (admin/cron only).
     */
    public function autoSubmitExpired()
    {
        $attemptService = app(\App\Services\ExamAttempt\ExamAttemptService::class);
        $count = $attemptService->autoSubmitExpiredAttempts();

        return response()->json([
            'success' => true,
            'message' => "{$count} expired attempts auto-submitted",
            'auto_submitted_count' => $count,
        ]);
    }

    /**
     * Get detailed attempt result with question review.
     *
     * Returns the complete attempt details including each question,
     * student answers, correct answers, and explanations.
     *
     * @param int $attemptId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAttemptResult($attemptId)
    {
        $attempt = ExamAttempt::with([
            'exam',
            'exam.category',
            'exam.course',
            'exam.department',
            'examMode',
        ])->find($attemptId);

        if (!$attempt) {
            return response()->json(['message' => 'Attempt not found'], 404);
        }

        // Authorization check
        $user = auth()->user();
        if ($user->hasRole('student') && $attempt->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Only completed attempts can show results
        if ($attempt->status !== 'completed') {
            return response()->json([
                'message' => 'Attempt not yet completed',
                'status' => $attempt->status,
            ], 422);
        }

        // Get all questions for this exam via pivot table
        $examQuestions = DB::table('exam_questions')
            ->where('exam_id', $attempt->exam_id)
            ->orderBy('order_number')
            ->get();

        // ACCESS: a capped attempt (a non-Premium student on a Premium exam)
        // only covered the questions it was allowed to see. The review must
        // not return the rest, because it carries their correct answers and
        // explanations. Same rule as grading (ExamSubmissionService) and
        // maxPointsForAttempt().
        $examQuestions = $this->onlyAllowedQuestions($attempt, $examQuestions);

        $questionIds = $examQuestions->pluck('question_id')->toArray();

        // Get questions with their options and academic metadata
        $questions = \App\Models\Question::with([
            'options',
            'topic',
            'subTopic',
            'course',
            'chapter',
        ])->whereIn('id', $questionIds)
          ->get()
          ->keyBy('id');

        // Get student answers for this attempt
        $studentAnswers = StudentAnswer::with([
            'selectedOption',
            'question',
        ])->where('attempt_id', $attemptId)
          ->get()
          ->keyBy('question_id');

        $diagnosticCourseByQuestion = [];
        if ($attempt->source === 'diagnostic') {
            foreach (($attempt->diagnostic_course_coverage['courses'] ?? []) as $courseCoverage) {
                $questionId = (int) ($courseCoverage['question_id'] ?? 0);
                if ($questionId > 0 && ($courseCoverage['status'] ?? null) === 'tested') {
                    $diagnosticCourseByQuestion[$questionId] = $courseCoverage;
                }
            }
        }

        // Version answered, every curriculum place, and related published
        // notes, per question. Never blocks the review if it fails.
        $reviewExtra = [];
        try {
            $reviewExtra = app(\App\Services\Exam\AttemptReviewEnricher::class)
                ->enrich($questionIds, $studentAnswers, \App\Models\User::find($attempt->user_id));
        } catch (\Throwable $e) {
            report($e);
        }

        // Build detailed question review
        $questionReview = [];
        $correctCount = 0;
        $incorrectCount = 0;
        $skippedCount = 0;
        $totalTimeSpent = 0;

        foreach ($examQuestions as $eq) {
            $questionId = $eq->question_id;
            $question = $questions->get($questionId);
            $studentAnswer = $studentAnswers->get($questionId);

            if (!$question) {
                continue; // Skip if question was deleted
            }

            $more = $reviewExtra[(int) $questionId] ?? ['answered_version' => null, 'places' => [], 'related_notes' => []];
            $version = $more['answered_version'];
            // The options as the student saw them: the saved version when the
            // question has been edited since, otherwise the live options.
            $shownOptions = $version
                ? collect($version['options'])->map(fn ($o) => (object) ['id' => $o['id'], 'option_text' => $o['text'], 'is_correct' => $o['is_correct']])
                : $question->options;

            // Find correct option
            $correctOption = $shownOptions->firstWhere('is_correct', true);

            // Determine answer status
            $answerStatus = 'unanswered';
            $isCorrect = false;
            $selectedOptionId = null;
            $selectedOptionText = null;
            $answerText = null;
            $timeSpent = 0;

            // A saved row with nothing chosen and no text (an empty autosave)
            // is unanswered, never incorrect.
            if ($studentAnswer && \App\Services\Performance\LatestAnswerSelector::isUnanswered($studentAnswer)) {
                $timeSpent = $studentAnswer->time_taken_seconds ?? 0;
                $totalTimeSpent += $timeSpent;
                $studentAnswer = null;
            }

            if ($studentAnswer) {
                $selectedOptionId = $studentAnswer->selected_option_id;
                $answerText = $studentAnswer->answer_text;
                $isCorrect = $studentAnswer->is_correct;
                $timeSpent = $studentAnswer->time_taken_seconds ?? 0;
                $totalTimeSpent += $timeSpent;

                if ($studentAnswer->selected_option_id) {
                    $selectedOption = $shownOptions->firstWhere('id', $studentAnswer->selected_option_id);
                    $selectedOptionText = $selectedOption?->option_text;
                }

                if ($isCorrect) {
                    $answerStatus = 'correct';
                    $correctCount++;
                } else {
                    $answerStatus = 'incorrect';
                    $incorrectCount++;
                }
            } else {
                $skippedCount++;
            }

            // Build question data with academic metadata
            $questionData = [
                'question_id' => $questionId,
                'question_number' => $eq->order_number,
                'question_text' => $version ? $version['question_text'] : $question->question_text,
                'question_type' => $question->question_type,
                'question_image' => $version ? $version['question_image'] : $question->question_image,
                'points' => $eq->points ?? $question->points ?? 1,
                'version' => $version ? ['revision_number' => $version['revision_number'], 'changed_since_answered' => true] : null,

                // Student's answer
                'student_answer' => [
                    'selected_option_id' => $selectedOptionId,
                    'selected_option_text' => $selectedOptionText,
                    'answer_text' => $answerText,
                    'is_correct' => $isCorrect,
                    'time_spent_seconds' => $timeSpent,
                    'answer_status' => $answerStatus,
                    'answer_change_count' => $studentAnswer?->answer_change_count ?? 0,
                    'initial_selected_option_id' => $studentAnswer?->initial_selected_option_id,
                    'initial_selected_option_text' => $studentAnswer?->initial_selected_option_id 
                        ? ($shownOptions->firstWhere('id', $studentAnswer->initial_selected_option_id)?->option_text)
                        : null,
                    'first_answered_at' => $studentAnswer?->first_answered_at,
                    'confidence_level' => $studentAnswer?->confidence_level,
                ],

                // Correct answer (revealed after submission)
                'correct_answer' => [
                    'option_id' => $correctOption?->id,
                    'option_text' => $correctOption?->option_text,
                ],

                // All options for reference
                'options' => $shownOptions->map(function ($opt) {
                    return [
                        'id' => $opt->id,
                        'text' => $opt->option_text,
                        'is_correct' => $opt->is_correct,
                    ];
                })->values(),

                // Explanation if available
                'explanation' => $version ? $version['explanation'] : $question->explanation,

                // Every approved curriculum place (main first) and the
                // published notes this student can open for them.
                'places' => $more['places'],
                'related_notes' => $more['related_notes'],

                // Academic context
                'academic_alignment' => [
                    'course_id' => $diagnosticCourseByQuestion[$questionId]['course_id'] ?? $question->course_id,
                    'course_name' => $diagnosticCourseByQuestion[$questionId]['course_name'] ?? $question->course?->name,
                    'chapter_id' => $diagnosticCourseByQuestion[$questionId]['chapter_id'] ?? $question->chapter_id,
                    'chapter_name' => $question->chapter?->name,
                    'topic_id' => $diagnosticCourseByQuestion[$questionId]['topic_id'] ?? $question->topic_id,
                    'topic_name' => $question->topic?->name ?? $question->topic?->topic_name,
                    'subtopic_id' => $diagnosticCourseByQuestion[$questionId]['sub_topic_id'] ?? $question->sub_topic_id,
                    'subtopic_name' => $question->subTopic?->name,
                ],

                // Question metadata
                'metadata' => [
                    'difficulty' => $question->difficulty,
                    'domain' => $question->domain,
                    'bloom_level' => $question->bloom_level,
                ],
            ];

            $questionReview[] = $questionData;
        }

        // Calculate summary statistics
        $totalQuestions = count($examQuestions);
        $percentage = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100, 2) : 0;
        // Per-answer times are the primary source; when they're absent (older
        // attempts submitted in bulk without time_taken_seconds) fall back
        // to the attempt's wall-clock duration so the metric isn't a bare 0s.
        if ($totalTimeSpent > 0) {
            $averageTimePerQuestion = $totalQuestions > 0 ? round($totalTimeSpent / $totalQuestions, 2) : 0;
        } else {
            $wallClockSeconds = ($attempt->start_time && $attempt->completed_at)
                ? max(0, (int) $attempt->start_time->diffInSeconds($attempt->completed_at))
                : (int) ($attempt->time_taken ?? 0);
            $averageTimePerQuestion = ($totalQuestions > 0 && $wallClockSeconds > 0)
                ? round($wallClockSeconds / $totalQuestions, 2)
                : 0;
        }

        return response()->json([
            'success' => true,
            'data' => [
                // Attempt summary
                'attempt' => [
                    'id' => $attempt->id,
                    'exam_id' => $attempt->exam_id,
                    'source' => $attempt->source,
                    'coverage' => $attempt->source === 'diagnostic' ? $attempt->diagnostic_course_coverage : null,
                    'exam_title' => $attempt->exam->exam_title,
                    'category' => $attempt->exam->category?->name,
                    'mode' => $attempt->examMode?->name,
                    'status' => $attempt->status,
                    'score' => $attempt->score,
                    'total_questions' => $totalQuestions,
                    'correct_answers' => $correctCount,
                    'incorrect_answers' => $incorrectCount,
                    'skipped_answers' => $skippedCount,
                    'time_taken' => $attempt->time_taken,
                    'total_time' => $attempt->exam->total_time,
                    'start_time' => $attempt->start_time,
                'expires_at' => $attempt->expires_at,
                    'end_time' => $attempt->end_time,
                    'completed_at' => $attempt->completed_at,
                ],

                // Performance summary
                'performance' => [
                    'percentage' => $percentage,
                    'correct_count' => $correctCount,
                    'incorrect_count' => $incorrectCount,
                    'skipped_count' => $skippedCount,
                    'total_time_spent_seconds' => $totalTimeSpent,
                    'average_time_per_question' => $averageTimePerQuestion,
                    'passed' => $attempt->getEffectivePassed(),
                    'passing_percentage' => $attempt->getEffectivePassMark(),
                ],

                // Question-by-question review
                'question_review' => $questionReview,

                // Academic breakdown
                'academic_breakdown' => $this->calculateAcademicBreakdown($questionReview),
            ],
        ]);
    }

    /**
     * Calculate academic breakdown from question review.
     */
    private function calculateAcademicBreakdown(array $questionReview): array
    {
        $byCourse = [];
        $byTopic = [];
        $byBloom = [];
        $byDifficulty = [];
        $byDomain = [];

        foreach ($questionReview as $qr) {
            $isCorrect = $qr['student_answer']['is_correct'];
            $courseName = $qr['academic_alignment']['course_name'] ?? 'Unknown';
            $topicName = $qr['academic_alignment']['topic_name'] ?? 'Unknown';
            $bloomLevel = $qr['metadata']['bloom_level'] ?? 'Unknown';
            $difficulty = $qr['metadata']['difficulty'] ?? 'Unknown';
            $domain = $qr['metadata']['domain'] ?? 'Unknown';

            // By course
            if (!isset($byCourse[$courseName])) {
                $byCourse[$courseName] = ['total' => 0, 'correct' => 0];
            }
            $byCourse[$courseName]['total']++;
            if ($isCorrect) $byCourse[$courseName]['correct']++;

            // By topic
            if (!isset($byTopic[$topicName])) {
                $byTopic[$topicName] = ['total' => 0, 'correct' => 0];
            }
            $byTopic[$topicName]['total']++;
            if ($isCorrect) $byTopic[$topicName]['correct']++;

            // By bloom level
            if (!isset($byBloom[$bloomLevel])) {
                $byBloom[$bloomLevel] = ['total' => 0, 'correct' => 0];
            }
            $byBloom[$bloomLevel]['total']++;
            if ($isCorrect) $byBloom[$bloomLevel]['correct']++;

            // By difficulty
            if (!isset($byDifficulty[$difficulty])) {
                $byDifficulty[$difficulty] = ['total' => 0, 'correct' => 0];
            }
            $byDifficulty[$difficulty]['total']++;
            if ($isCorrect) $byDifficulty[$difficulty]['correct']++;

            // By domain
            if (!isset($byDomain[$domain])) {
                $byDomain[$domain] = ['total' => 0, 'correct' => 0];
            }
            $byDomain[$domain]['total']++;
            if ($isCorrect) $byDomain[$domain]['correct']++;
        }

        // Convert to percentage
        $formatBreakdown = function ($data) {
            return array_map(function ($item) {
                return [
                    'total' => $item['total'],
                    'correct' => $item['correct'],
                    'accuracy' => $item['total'] > 0 ? round(($item['correct'] / $item['total']) * 100, 2) : 0,
                ];
            }, $data);
        };

        return [
            'by_course' => $formatBreakdown($byCourse),
            'by_topic' => $formatBreakdown($byTopic),
            'by_bloom_level' => $formatBreakdown($byBloom),
            'by_difficulty' => $formatBreakdown($byDifficulty),
            'by_domain' => $formatBreakdown($byDomain),
        ];
    }

    /**
     * Get comprehensive student performance overview.
     *
     * Aggregates performance across all exam attempts by:
     * - Course
     * - Topic
     * - Bloom level
     * - Difficulty
     * - Knowledge domain
     * - Time trends
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStudentPerformanceOverview(Request $request)
    {
        $userId = auth()->id();

        // Get all completed attempts for this student
        $attempts = ExamAttempt::where('user_id', $userId)
            ->where('status', 'completed')
            ->with(['exam', 'exam.category', 'examMode']);

        // Optional category scope (slug) limits the whole overview
        // (including recent_activity) to that exam category.
        $categorySlug = $request->query('category');
        if ($categorySlug) {
            $attempts->whereHas('exam.category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $attempts = $attempts->get();

        if ($attempts->isEmpty()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'overview' => [
                        'total_attempts' => 0,
                        'total_questions_attempted' => 0,
                        'overall_accuracy' => 0,
                    ],
                    'by_course' => [],
                    'by_topic' => [],
                    'by_bloom_level' => [],
                    'by_difficulty' => [],
                    'recent_activity' => [],
                ],
            ]);
        }

        // Get all student answers with question metadata
        $attemptIds = $attempts->pluck('id')->toArray();
        $allAnswers = StudentAnswer::with([
            'question.course',
            'question.chapter',
            'question.topic',
            'question.subTopic',
        ])->whereIn('attempt_id', $attemptIds)
          ->get();

        // Aggregate by course
        $byCourse = [];
        $byTopic = [];
        $byChapter = [];
        $byBloom = [];
        $byDifficulty = [];
        $byDomain = [];
        $byQuestionType = [];

        $totalCorrect = 0;
        $totalQuestions = 0;
        $totalTimeSpent = 0;
        $totalTimeWithAnswers = 0;
        $totalWallClockSeconds = 0;

        // Completed-attempt level aggregates (pass/fail, by-mode, best/lowest)
        $examsPassed = 0;
        $examsFailed = 0;
        $scores = [];
        $byMode = [];

        foreach ($attempts as $attempt) {
            $score = (float) ($attempt->score ?? 0);
            $passMark = $attempt->getEffectivePassMark();
            $passed = $attempt->getEffectivePassed();
            if ($passed) {
                $examsPassed++;
            } else {
                $examsFailed++;
            }
            $scores[] = $score;

            $modeName = $attempt->examMode?->name ?? 'Not Specified';
            if (!isset($byMode[$modeName])) {
                $byMode[$modeName] = [
                    'mode' => $modeName,
                    'attempts' => 0,
                    'score_sum' => 0.0,
                    'questions' => 0,
                    'correct' => 0,
                ];
            }
            $byMode[$modeName]['attempts']++;
            $byMode[$modeName]['score_sum'] += $score;
            $byMode[$modeName]['questions'] += (int) ($attempt->total_questions ?? 0);
            $byMode[$modeName]['correct'] += (int) ($attempt->correct_answers ?? 0);

            // Wall-clock duration per attempt — the fallback time source when
            // per-answer times are missing (bulk-graded attempts).
            if ($attempt->start_time && $attempt->completed_at) {
                $totalWallClockSeconds += max(0, (int) $attempt->start_time->diffInSeconds($attempt->completed_at));
            }
        }

        // Time is spent on every answer, retries included.
        foreach ($allAnswers as $answer) {
            $timeSpent = (int) ($answer->time_taken_seconds ?? 0);
            $totalTimeSpent += $timeSpent;
            if ($timeSpent > 0) $totalTimeWithAnswers++;
        }

        // Accuracy counts each question once: a question answered again on a
        // retry uses the latest answer, and a question the student never
        // answered is "unanswered", not incorrect. Before this, every retry
        // added the same question again.
        $attemptOrder = $attempts->mapWithKeys(fn ($a) => [
            $a->id => $a->completed_at ?? $a->end_time ?? $a->created_at,
        ])->all();
        $selection = \App\Services\Performance\LatestAnswerSelector::select($allAnswers, $attemptOrder);
        $answerRowCount = $selection['answer_rows'];

        foreach ($selection['latest'] as $answer) {
            $question = $answer->question;
            if (!$question) continue;

            $isCorrect = $answer->is_correct;
            $timeSpent = $answer->time_taken_seconds ?? 0;
            $courseName = $question->course?->name ?? 'Not Specified';
            $topicName = $question->topic?->topic_name ?? $question->topic?->name ?? 'Not Specified';
            $chapterName = $question->chapter?->name ?? 'Not Specified';
            $bloomLevel = $question->bloom_level ?? 'Not Specified';
            $difficulty = $question->difficulty ?? 'Not Specified';
            $domain = $question->domain ?? 'Not Specified';
            $questionType = $question->question_type ?? 'unknown';

            $totalQuestions++;
            if ($isCorrect) $totalCorrect++;

            // By course
            if (!isset($byCourse[$courseName])) {
                $byCourse[$courseName] = ['total' => 0, 'correct' => 0, 'time_spent' => 0];
            }
            $byCourse[$courseName]['total']++;
            if ($isCorrect) $byCourse[$courseName]['correct']++;
            $byCourse[$courseName]['time_spent'] += $timeSpent;

            // By topic
            // Keyed by id so two topics with the same name stay apart.
            $topicKey = ($question->course_id ?? 0) . ':' . ($question->topic_id ?? 0);
            if (!isset($byTopic[$topicKey])) {
                $byTopic[$topicKey] = ['total' => 0, 'correct' => 0, 'course' => $courseName, 'topic' => $topicName];
            }
            $byTopic[$topicKey]['total']++;
            if ($isCorrect) $byTopic[$topicKey]['correct']++;

            // By chapter
            $chapterKey = ($question->course_id ?? 0) . ':' . ($question->chapter_id ?? 0);
            if (!isset($byChapter[$chapterKey])) {
                $byChapter[$chapterKey] = ['total' => 0, 'correct' => 0, 'course' => $courseName, 'chapter' => $chapterName];
            }
            $byChapter[$chapterKey]['total']++;
            if ($isCorrect) $byChapter[$chapterKey]['correct']++;

            // By bloom level
            if (!isset($byBloom[$bloomLevel])) {
                $byBloom[$bloomLevel] = ['total' => 0, 'correct' => 0];
            }
            $byBloom[$bloomLevel]['total']++;
            if ($isCorrect) $byBloom[$bloomLevel]['correct']++;

            // By difficulty
            if (!isset($byDifficulty[$difficulty])) {
                $byDifficulty[$difficulty] = ['total' => 0, 'correct' => 0];
            }
            $byDifficulty[$difficulty]['total']++;
            if ($isCorrect) $byDifficulty[$difficulty]['correct']++;

            // By domain
            if (!isset($byDomain[$domain])) {
                $byDomain[$domain] = ['total' => 0, 'correct' => 0];
            }
            $byDomain[$domain]['total']++;
            if ($isCorrect) $byDomain[$domain]['correct']++;

            // By question type
            if (!isset($byQuestionType[$questionType])) {
                $byQuestionType[$questionType] = ['total' => 0, 'correct' => 0];
            }
            $byQuestionType[$questionType]['total']++;
            if ($isCorrect) $byQuestionType[$questionType]['correct']++;
        }

        // Format helper
        $formatBreakdown = function ($data, $includeTime = false) {
            return array_map(function ($item) use ($includeTime) {
                $result = [
                    'total' => $item['total'],
                    'correct' => $item['correct'],
                    'incorrect' => $item['total'] - $item['correct'],
                    'accuracy' => $item['total'] > 0 ? round(($item['correct'] / $item['total']) * 100, 2) : 0,
                ];
                if ($includeTime && isset($item['time_spent'])) {
                    $result['avg_time_seconds'] = $item['total'] > 0 ? round($item['time_spent'] / $item['total'], 2) : 0;
                }
                return $result;
            }, $data);
        };

        // Sort by accuracy (descending)
        $sortByAccuracy = function ($data) {
            uasort($data, fn($a, $b) => $b['accuracy'] <=> $a['accuracy']);
            return $data;
        };

        // Calculate mastery levels
        $calculateMastery = function ($accuracy) {
            if ($accuracy >= 90) return 'mastery';
            if ($accuracy >= 75) return 'proficient';
            if ($accuracy >= 50) return 'developing';
            if ($accuracy >= 25) return 'emerging';
            return 'insufficient';
        };

        // Format course breakdown with mastery
        $courseFormatted = $formatBreakdown($byCourse, true);
        foreach ($courseFormatted as &$course) {
            $course['mastery'] = $calculateMastery($course['accuracy']);
        }
        unset($course);

        // Format topic breakdown
        $topicFormatted = array_map(function ($item) use ($calculateMastery) {
            return [
                'course' => $item['course'],
                'topic' => $item['topic'],
                'total' => $item['total'],
                'correct' => $item['correct'],
                'accuracy' => $item['total'] > 0 ? round(($item['correct'] / $item['total']) * 100, 2) : 0,
                'mastery' => $calculateMastery($item['total'] > 0 ? ($item['correct'] / $item['total']) * 100 : 0),
            ];
        }, $byTopic);

        // Sort topics by accuracy
        uasort($topicFormatted, fn($a, $b) => $b['accuracy'] <=> $a['accuracy']);

        // Performance trend (last 10 attempts)
        $recentAttempts = $attempts->sortBy('created_at')->take(10)->map(function ($attempt) {
            return [
                'date' => $attempt->created_at->format('Y-m-d'),
                'exam_title' => $attempt->exam->exam_title,
                'category' => $attempt->exam->category?->name,
                'mode' => $attempt->examMode?->name,
                'score' => $attempt->score,
                'passed' => $attempt->getEffectivePassed(),
                'correct' => $attempt->correct_answers,
                'total' => $attempt->total_questions,
            ];
        })->toArray();

        // Identify weak and strong areas
        $courseAccuracies = array_column($courseFormatted, 'accuracy', null);
        $weakCourses = array_filter($courseFormatted, fn($c) => $c['accuracy'] < 50);
        $strongCourses = array_filter($courseFormatted, fn($c) => $c['accuracy'] >= 75);

        $weakTopics = array_filter($topicFormatted, fn($t) => $t['accuracy'] < 50);
        $strongTopics = array_filter($topicFormatted, fn($t) => $t['accuracy'] >= 75);

        return response()->json([
            'success' => true,
            'data' => [
                // Overall summary
                'overview' => [
                    'total_attempts' => $attempts->count(),
                    'exams_passed' => $examsPassed,
                    'exams_failed' => $examsFailed,
                    'pass_rate' => $attempts->count() > 0 ? round(($examsPassed / $attempts->count()) * 100, 2) : 0,
                    'average_score' => count($scores) > 0 ? round(array_sum($scores) / count($scores), 2) : 0,
                    'best_score' => count($scores) > 0 ? round(max($scores), 2) : 0,
                    'lowest_score' => count($scores) > 0 ? round(min($scores), 2) : 0,
                    'total_questions_attempted' => $totalQuestions,
                    'total_correct' => $totalCorrect,
                    'total_incorrect' => $totalQuestions - $totalCorrect,
                    'overall_accuracy' => $totalQuestions > 0 ? round(($totalCorrect / $totalQuestions) * 100, 2) : 0,
                    // Per-answer times preferred; wall-clock fallback keeps the
                    // metric meaningful for bulk-graded attempts.
                    // Counted per answer given (retries included), since
                    // time is spent on every answer.
                    'average_time_per_question' => $totalTimeSpent > 0
                        ? ($answerRowCount > 0 ? round($totalTimeSpent / $answerRowCount, 2) : 0)
                        : ($answerRowCount > 0 && $totalWallClockSeconds > 0 ? round($totalWallClockSeconds / $answerRowCount, 2) : 0),
                    // total_questions_attempted, total_correct, total_incorrect
                    // and overall_accuracy count each question once (latest
                    // answer). These show the rest of the picture.
                    'total_answers_given' => $selection['answered_rows'],
                    'questions_retried' => $selection['retried_questions'],
                    'total_unanswered' => $selection['unanswered_questions'],
                    'total_study_time_seconds' => $totalTimeSpent,
                    'mastery' => $calculateMastery($totalQuestions > 0 ? ($totalCorrect / $totalQuestions) * 100 : 0),
                ],

                // Performance by dimension
                'by_course' => $sortByAccuracy($courseFormatted),
                'by_topic' => array_values($topicFormatted),
                'by_bloom_level' => $sortByAccuracy($formatBreakdown($byBloom)),
                'by_difficulty' => $sortByAccuracy($formatBreakdown($byDifficulty)),
                'by_domain' => $sortByAccuracy($formatBreakdown($byDomain)),
                'by_question_type' => $sortByAccuracy($formatBreakdown($byQuestionType)),
                'by_mode' => array_values(array_map(function ($m) {
                    return [
                        'mode' => $m['mode'],
                        'attempts' => $m['attempts'],
                        'avg_score' => $m['attempts'] > 0 ? round($m['score_sum'] / $m['attempts'], 2) : 0,
                        'accuracy' => $m['questions'] > 0 ? round(($m['correct'] / $m['questions']) * 100, 2) : 0,
                    ];
                }, $byMode)),

                // Insights
                'insights' => [
                    'weak_courses' => array_values($weakCourses),
                    'strong_courses' => array_values($strongCourses),
                    'weak_topics' => array_values(array_slice($weakTopics, 0, 10, true)),
                    'strong_topics' => array_values(array_slice($strongTopics, 0, 10, true)),
                ],

                // Recent activity trend
                'recent_activity' => array_values($recentAttempts),

                // Recommendations
                'recommendations' => $this->generateRecommendations($weakCourses, $weakTopics, $byBloom, $byDifficulty),
            ],
        ]);
    }

    /**
     * Generate study recommendations based on performance.
     */
    private function generateRecommendations(array $weakCourses, array $weakTopics, array $byBloom, array $byDifficulty): array
    {
        $recommendations = [];

        // Weak courses recommendations
        foreach (array_slice($weakCourses, 0, 3, true) as $course => $data) {
            $recommendations[] = [
                'type' => 'course',
                'priority' => 'high',
                'message' => "Focus on {$course} - currently at {$data['accuracy']}% accuracy",
                'metric' => $data['accuracy'],
                'target' => 'course',
                'target_name' => $course,
            ];
        }

        // Weak bloom levels
        foreach ($byBloom as $level => $data) {
            if ($level !== 'Unknown' && $level !== 'Unspecified' && $data['total'] > 0) {
                $accuracy = ($data['correct'] / $data['total']) * 100;
                if ($accuracy < 50) {
                    $recommendations[] = [
                        'type' => 'cognitive',
                        'priority' => 'medium',
                        'message' => "Practice more {$level} level questions - currently at " . round($accuracy, 1) . '% accuracy',
                        'metric' => round($accuracy, 2),
                        'target' => 'bloom_level',
                        'target_name' => $level,
                    ];
                }
            }
        }

        // Difficulty recommendations
        foreach ($byDifficulty as $level => $data) {
            if ($level !== 'Unknown' && $level !== 'Unspecified' && $data['total'] > 0) {
                $accuracy = ($data['correct'] / $data['total']) * 100;
                if ($accuracy < 40) {
                    $recommendations[] = [
                        'type' => 'difficulty',
                        'priority' => 'medium',
                        'message' => "Work on {$level} difficulty questions - currently at " . round($accuracy, 1) . '% accuracy',
                        'metric' => round($accuracy, 2),
                        'target' => 'difficulty',
                        'target_name' => $level,
                    ];
                }
            }
        }

        return $recommendations;
    }

    /**
     * Get historical performance trends for a student.
     *
     * Returns month-by-month performance data showing improvement or decline.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPerformanceTrends(Request $request)
    {
        $userId = (int) auth()->id();

        // Get all completed attempts grouped by month
        $attempts = ExamAttempt::where('user_id', $userId)
            ->whereNull('deleted_at')
            ->where('status', 'completed')
            ->whereNotNull('completed_at');

        // Optional category scope (slug) — same semantics as the overview.
        $categorySlug = $request->query('category');
        if ($categorySlug) {
            $attempts->whereHas('exam.category', fn ($q) => $q->where('slug', $categorySlug));
        }

        $attempts = $attempts->orderBy('completed_at')->get();

        if ($attempts->isEmpty()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'trends' => [],
                    'summary' => [
                        'improving' => false,
                        'overall_change' => 0,
                    ],
                ],
            ]);
        }

        // Same valid-answer rules and department scope as the overview.
        $answerTotals = $this->validAnswerTotalsByAttempt($userId, $attempts->pluck('id')->all());

        // Group by month
        $monthlyData = [];
        foreach ($attempts as $attempt) {
            $month = $attempt->completed_at->format('Y-m');
            if (!isset($monthlyData[$month])) {
                $monthlyData[$month] = [
                    'month' => $month,
                    'month_label' => $attempt->completed_at->format('M Y'),
                    'total_attempts' => 0,
                    'total_questions' => 0,
                    'total_correct' => 0,
                    'scores' => [],
                ];
            }
            $totals = $answerTotals->get((int) $attempt->id);
            $monthlyData[$month]['total_attempts']++;
            $monthlyData[$month]['total_questions'] += (int) ($totals->total ?? 0);
            $monthlyData[$month]['total_correct'] += (int) ($totals->correct ?? 0);
            $monthlyData[$month]['scores'][] = $attempt->score ?? 0;
        }

        // Calculate monthly averages
        $trends = array_map(function ($data) {
            $avgScore = count($data['scores']) > 0 
                ? round(array_sum($data['scores']) / count($data['scores']), 2) 
                : 0;
            $accuracy = $data['total_questions'] > 0 
                ? round(($data['total_correct'] / $data['total_questions']) * 100, 2) 
                : 0;

            return [
                'month' => $data['month'],
                'month_label' => $data['month_label'],
                'total_attempts' => $data['total_attempts'],
                'total_questions' => $data['total_questions'],
                'total_correct' => $data['total_correct'],
                'average_score' => $avgScore,
                'accuracy' => $accuracy,
            ];
        }, $monthlyData);

        // Sort by month
        usort($trends, fn($a, $b) => strcmp($a['month'], $b['month']));

        // Calculate improvement trend
        $improving = false;
        $overallChange = 0;
        if (count($trends) >= 2) {
            $firstMonth = $trends[0]['accuracy'];
            $lastMonth = end($trends)['accuracy'];
            $overallChange = round($lastMonth - $firstMonth, 2);
            $improving = $overallChange > 0;
        }

        // Calculate weekly trend (last 4 weeks)
        $weeklyTrends = [];
        $now = now();
        for ($i = 3; $i >= 0; $i--) {
            $weekStart = $now->copy()->subWeeks($i)->startOfWeek();
            $weekEnd = $now->copy()->subWeeks($i)->endOfWeek();

            $weekAttempts = $attempts->filter(function ($attempt) use ($weekStart, $weekEnd) {
                return $attempt->completed_at->between($weekStart, $weekEnd);
            });

            $weekQuestions = 0;
            $weekCorrect = 0;
            foreach ($weekAttempts as $attempt) {
                $totals = $answerTotals->get((int) $attempt->id);
                $weekQuestions += (int) ($totals->total ?? 0);
                $weekCorrect += (int) ($totals->correct ?? 0);
            }

            $weeklyTrends[] = [
                'week' => $weekStart->format('M d'),
                'week_end' => $weekEnd->format('M d'),
                'total_attempts' => $weekAttempts->count(),
                'accuracy' => $weekQuestions > 0 ? round(($weekCorrect / $weekQuestions) * 100, 2) : 0,
            ];
        }

        // Subject trends (last 3 months by course), valid answers only.
        $threeMonthsAgo = now()->subMonths(3);
        $recentAttemptIds = $attempts
            ->filter(fn ($attempt) => $attempt->completed_at->greaterThanOrEqualTo($threeMonthsAgo))
            ->pluck('id')
            ->all();
        $subjectTrends = $this->subjectTrendsForAttempts($userId, $recentAttemptIds);

        return response()->json([
            'success' => true,
            'data' => [
                'trends' => $trends,
                'weekly_trends' => $weeklyTrends,
                'subject_trends' => $subjectTrends,
                'summary' => [
                    'improving' => $improving,
                    'overall_change' => $overallChange,
                    'total_months' => count($trends),
                    'current_streak' => $this->calculateStreak($trends),
                ],
            ],
        ]);
    }

    /**
     * Valid graded answers per attempt (same rules as the overview).
     */
    private function validAnswerTotalsByAttempt(int $userId, array $attemptIds)
    {
        if (empty($attemptIds)) {
            return collect();
        }

        $query = ValidPerformanceAnswers::query($userId)
            ->whereIn('ea.id', $attemptIds);

        $departmentId = $this->studentDepartmentId($userId);
        if ($departmentId > 0) {
            $query->whereIn(
                'sa.question_id',
                app(StudentDepartmentQuestionBankScope::class)
                    ->forDepartment($departmentId)
                    ->select('q.id')
                    ->distinct()
            );
        }

        return $query
            ->groupBy('ea.id')
            ->selectRaw(
                'ea.id as attempt_id, COUNT(*) as total, ' .
                'SUM(CASE WHEN sa.is_correct = 1 THEN 1 ELSE 0 END) as correct'
            )
            ->get()
            ->keyBy(fn ($row) => (int) $row->attempt_id);
    }

    /**
     * Subject accuracy for the given attempts, with department curriculum attribution.
     */
    private function subjectTrendsForAttempts(int $userId, array $attemptIds): array
    {
        if (empty($attemptIds)) {
            return [];
        }

        $departmentId = $this->studentDepartmentId($userId);
        $scope = app(StudentDepartmentQuestionBankScope::class);

        $query = ValidPerformanceAnswers::query($userId)
            ->whereIn('ea.id', $attemptIds);

        $courseAttribution = 'q.course_id';
        $courseLocations = null;

        if ($departmentId > 0) {
            $query->whereIn(
                'sa.question_id',
                $scope->forDepartment($departmentId)->select('q.id')->distinct()
            );

            if (Schema::hasTable('question_curriculum_mappings')) {
                $locations = $scope->locationsForDepartment($departmentId);
                $courseLocations = DB::query()
                    ->fromSub(clone $locations, 'locations')
                    ->select('question_id', 'course_id')
                    ->distinct();
                $courseAttribution = 'department_mapping.course_id';
            }
        }

        $answerRows = (clone $query)
            ->when($courseLocations !== null, fn ($q) => $q->leftJoinSub($courseLocations, 'department_mapping', function ($join) {
                $join->on('department_mapping.question_id', '=', 'sa.question_id');
            }))
            ->selectRaw('sa.id as answer_id, ' . $courseAttribution . ' as course_id, sa.is_correct')
            ->distinct();

        $rows = DB::query()
            ->fromSub($answerRows, 'answer_course_rows')
            ->leftJoin('courses as c', 'c.id', '=', 'answer_course_rows.course_id')
            ->selectRaw(
                "COALESCE(c.name, 'Unknown') as course_name, COUNT(*) as total, " .
                'SUM(CASE WHEN answer_course_rows.is_correct = 1 THEN 1 ELSE 0 END) as correct'
            )
            ->groupBy('answer_course_rows.course_id', 'c.id', 'c.name')
            ->get();

        $subjectTrends = [];
        foreach ($rows as $row) {
            $total = (int) $row->total;
            $correct = (int) $row->correct;
            $subjectTrends[$row->course_name] = [
                'total' => $total,
                'correct' => $correct,
                'accuracy' => $total > 0 ? round(($correct / $total) * 100, 2) : 0,
            ];
        }

        return $subjectTrends;
    }

    private function studentDepartmentId(int $userId): int
    {
        return (int) (DB::table('users')->where('id', $userId)->value('department_id') ?? 0);
    }

    /**
     * Attempt list for one month (Y-m) — powers trend drill-down.
     * Same category-scoping semantics as overview/trends.
     */
    public function getAttemptsByMonth(Request $request)
    {
        $request->validate(['month' => ['required', 'date_format:Y-m']]);

        $userId = (int) auth()->id();

        $attempts = ExamAttempt::where('user_id', $userId)
            ->whereNull('deleted_at')
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->whereRaw("DATE_FORMAT(completed_at, '%Y-%m') = ?", [$request->query('month')])
            ->with(['exam:id,exam_title,passing_percentage,category_id', 'exam.category:id,name,slug', 'examMode:id,name'])
            ->orderByDesc('completed_at')
            ->get();

        // Optional category scope (slug) — same semantics as the overview.
        $categorySlug = $request->query('category');
        if ($categorySlug) {
            $attempts = $attempts->filter(fn ($a) => $a->exam?->category?->slug === $categorySlug)->values();
        }

        // Same valid-answer rules and department scope as the overview.
        $answerTotals = $this->validAnswerTotalsByAttempt($userId, $attempts->pluck('id')->all());

        return response()->json([
            'success' => true,
            'data' => [
                'month' => $request->query('month'),
                'total_attempts' => $attempts->count(),
                'attempts' => $attempts->map(function ($attempt) use ($answerTotals) {
                    $totals = $answerTotals->get((int) $attempt->id);

                    return [
                        'attempt_id' => $attempt->id,
                        'date' => $attempt->completed_at->format('Y-m-d'),
                        'exam_title' => $attempt->exam->exam_title ?? 'Unknown exam',
                        'category' => $attempt->exam->category?->name,
                        'mode' => $attempt->examMode?->name,
                        'score' => $attempt->score,
                        'passed' => $attempt->getEffectivePassed(),
                        'correct' => (int) ($totals->correct ?? 0),
                        'total' => (int) ($totals->total ?? 0),
                    ];
                }),
            ],
        ]);
    }

    /**
     * Calculate current improvement streak.
     */
    private function calculateStreak(array $trends): int
    {
        if (count($trends) < 2) return 0;

        $streak = 0;
        for ($i = count($trends) - 1; $i > 0; $i--) {
            if ($trends[$i]['accuracy'] >= $trends[$i - 1]['accuracy']) {
                $streak++;
            } else {
                break;
            }
        }

        return $streak;
    }

    /**
     * Students may only list their own attempts. Admins and teachers see all.
     * (Before this, GET /exam-attempts/exam/{id} showed every student's
     * attempts at that exam to any logged-in student.)
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     */
    private function limitToOwnAttemptsUnlessStaff($query): void
    {
        $user = auth()->user();
        if (! $user) {
            $query->whereRaw('1 = 0');

            return;
        }
        if ($user->hasRole('admin')) {
            return;
        }

        if ($user->hasRole('teacher')) {
            // A teacher may see only their linked students' attempts for
            // exams they created and actively assigned to those students.
            $query->whereHas('exam', fn ($examQuery) => $examQuery->where('created_by', $user->id))
                ->whereExists(function ($subquery) use ($user) {
                    $subquery->select(DB::raw(1))
                        ->from('teacher_students')
                        ->whereColumn('teacher_students.student_id', 'exam_attempts.user_id')
                        ->where('teacher_students.teacher_id', $user->id);
                })
                ->whereExists(function ($subquery) {
                    $subquery->select(DB::raw(1))
                        ->from('exam_students')
                        ->whereColumn('exam_students.student_id', 'exam_attempts.user_id')
                        ->whereColumn('exam_students.exam_id', 'exam_attempts.exam_id')
                        ->where('exam_students.is_active', true);
                });

            return;
        }

        $query->where('user_id', $user->id);
    }

    /**
     * Teacher detail access must match the same student link, exam ownership,
     * and active exam assignment used by teacher attempt listings.
     */
    private function teacherCanViewAttempt(User $teacher, ExamAttempt $attempt): bool
    {
        if (! $attempt->exam || (int) $attempt->exam->created_by !== (int) $teacher->id) {
            return false;
        }

        $isLinkedStudent = DB::table('teacher_students')
            ->where('teacher_id', $teacher->id)
            ->where('student_id', $attempt->user_id)
            ->exists();

        $isAssignedExam = DB::table('exam_students')
            ->where('exam_id', $attempt->exam_id)
            ->where('student_id', $attempt->user_id)
            ->where('is_active', true)
            ->exists();

        return $isLinkedStudent && $isAssignedExam;
    }
}
