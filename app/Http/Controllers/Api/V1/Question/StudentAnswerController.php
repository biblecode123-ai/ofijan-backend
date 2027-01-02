<?php

namespace App\Http\Controllers\Api\V1\Question;

use App\Http\Controllers\Api\V1\BaseController;
use App\Http\Resources\StudentAnswerResource;
use App\Models\StudentAnswer;
use App\Models\UserActivityLog;
use App\Models\User;
use App\Models\Question;
use App\Models\ExamAttempt;
use App\Services\AIAutoFillService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class StudentAnswerController extends BaseController
{
    protected AIAutoFillService $aiAutoFillService;

    public function __construct(AIAutoFillService $aiAutoFillService)
    {
        $this->aiAutoFillService = $aiAutoFillService;
    }

    /**
     * Submit an answer for an exam question.
     */
    public function submitAnswer(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'attempt_id' => 'required|exists:exam_attempts,id',
            'question_id' => 'required|exists:questions,id',
            'selected_option' => 'nullable|string|max:500',
            'selected_option_id' => 'nullable|integer',
            'answer_text' => 'nullable|string|max:10000',
            'client_request_id' => 'nullable|string|max:64',
            'is_first_attempt' => 'nullable|boolean',
            'answer_order' => 'nullable|integer|min:0',
            'time_taken_seconds' => 'nullable|integer|min:0|max:86400',
            'source' => 'nullable|string|max:32',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        if (!$request->has('selected_option') && !$request->has('answer_text') && !$request->has('selected_option_id')) {
            return $this->validationErrorResponse(['Either selected_option_id, selected_option or answer_text is required']);
        }

        try {
            $attempt = ExamAttempt::with('exam')->findOrFail($request->attempt_id);
        } catch (\Exception $e) {
            return $this->notFoundResponse('Exam attempt not found');
        }

        $user = auth()->user();
        if ($attempt->user_id !== $user->id) {
            return $this->forbiddenResponse('Unauthorized. You can only submit answers for your own exam attempts.');
        }

        // Diagnostic answers must not reveal correctness or explanations one
        // question at a time. They are saved through the batch endpoint and
        // graded only when the full diagnostic is submitted.
        if ($attempt->source === 'diagnostic') {
            return $this->errorResponse(
                'Diagnostic answers are reviewed only after you submit the full assessment.',
                403
            );
        }

        // SECURITY: no answers after the attempt is finished or expired.
        if (! in_array($attempt->status, ['started', 'in_progress'], true)) {
            return $this->errorResponse('This exam attempt is not active and cannot accept new answers.', 423);
        }
        if ($attempt->hasTimeExpired()) {
            return $this->errorResponse('The time limit for this attempt has expired.', 422);
        }

        // Idempotency: a retried request with the same client_request_id
        // must not create a duplicate or overwrite the recorded answer.
        if ($request->filled('client_request_id')) {
            $existing = StudentAnswer::where('client_request_id', $request->client_request_id)->first();
            if ($existing) {
                return $this->successResponse([
                    'answer_id' => $existing->id,
                ], 'Answer already recorded');
            }
        }

        try {
            $question = Question::with(['options', 'matchingPairs'])->findOrFail($request->question_id);
        } catch (\Exception $e) {
            return $this->notFoundResponse('Question not found');
        }

        // SECURITY: the answered question must belong to the attempt's exam.
        $belongsToExam = \App\Models\ExamQuestion::where('exam_id', $attempt->exam_id)
            ->where('question_id', $question->id)
            ->exists();
        if (! $belongsToExam) {
            return $this->errorResponse('This question is not part of the attempt\'s exam.', 422);
        }

        // A selected option must belong to the submitted question. Checking
        // only that the option ID exists would let clients submit an option
        // from another question and create misleading answer records.
        if ($request->filled('selected_option_id')) {
            $optionBelongsToQuestion = \App\Models\QuestionOption::where('id', (int) $request->input('selected_option_id'))
                ->where('question_id', $question->id)
                ->exists();

            if (! $optionBelongsToQuestion) {
                return $this->errorResponse('The selected option does not belong to this question.', 422);
            }
        }

        // Empty arrays are the established representation for uncapped
        // attempts. A non-empty array is the exact subset granted at start.
        $attemptAllowedIds = $attempt->access_question_ids;
        if (is_array($attemptAllowedIds) && count($attemptAllowedIds) > 0
            && ! in_array((int) $question->id, array_map('intval', $attemptAllowedIds), true)) {
            return $this->errorResponse('This question is locked for your current attempt.', 403);
        }

        // GAMING / QUIZ: the first answer to a question is final.
        if (\App\Services\ExamAttempt\GamingAnswerLock::applies($attempt)) {
            $locked = StudentAnswer::where('attempt_id', $attempt->id)
                ->where('question_id', $question->id)
                ->first();
            if ($locked && ($locked->selected_option_id !== null
                || ($locked->answer_text !== null && $locked->answer_text !== '')
                || ($locked->selected_option !== null && $locked->selected_option !== ''))) {
                return $this->successResponse([
                    'answer_id' => $locked->id,
                    'locked' => true,
                ], 'This answer is already locked in.');
            }
        }

        $isCorrect = false;
        $correctAnswer = null;
        $pointsEarned = 0;

        // The SPA study flow sends the chosen option's REAL id
        // (selected_option_id); older clients send a label/text via
        // selected_option or answer_text. Accept both shapes and grade
        // choice questions from the resolved option row. Includes the
        // 'multiple_choice' type the CMS actually stores.
        $selectedOptionId = $request->input('selected_option_id');
        $rawChoice = $request->input('selected_option') ?? $request->input('answer_text');
        $chosenOption = null;
        $selectedOption = null;
        $questionPoints = $question->points ?? 1;
        $pointsEarned = 0;

        if (in_array($question->question_type, ['multiple_choice', 'mcq', 'true_false'], true)) {
            $correctOptions = $question->options->where('is_correct', true)->values();
            $correctOption = $correctOptions->first();

            if ($correctOptions->count() > 1) {
                $correctAnswer = $correctOptions->pluck('option_text')->values()->all();
                $submittedIds = json_decode((string) $rawChoice, true);
                if (is_array($submittedIds)) {
                    $submittedIds = array_values(array_unique(array_map('intval', $submittedIds)));
                    $expectedIds = $correctOptions->pluck('id')->map(fn ($id) => (int) $id)->sort()->values()->all();
                    sort($submittedIds);
                    $isCorrect = $submittedIds === $expectedIds;
                    $selectedOption = json_encode($submittedIds);
                }
                $selectedOptionId = null;
            } else {
                if ($correctOption) {
                    $correctAnswer = $correctOption->option_text;
                }

                if ($selectedOptionId) {
                $chosenOption = $question->options->firstWhere('id', (int) $selectedOptionId);
            } elseif ($rawChoice !== null && $rawChoice !== '') {
                $chosenOption = $question->options->first(function ($option) use ($rawChoice) {
                    return (string) $option->option_text === (string) $rawChoice
                        || (string) ($option->option_label ?? '') === (string) $rawChoice;
                });
            }

            // An id/text that matches no option of THIS question grades
            // incorrect gracefully rather than erroring.
                $isCorrect = $chosenOption !== null && (bool) $chosenOption->is_correct;
                $selectedOptionId = $chosenOption?->id;
                $selectedOption = $chosenOption?->option_text;
            }
        } elseif ($question->question_type === 'blank' || $question->question_type === 'essay') {
            $correctAnswer = $question->answer;
            $studentAnswer = strtolower(trim($request->answer_text ?? ''));
            $selectedOption = $request->answer_text;
            $correct = strtolower(trim($question->answer ?? ''));
            
            if ($question->question_type === 'essay') {
                $isCorrect = null;
            } else {
                $isCorrect = ($studentAnswer === $correct);
            }
        } elseif ($question->question_type === 'matching') {
            $studentAnswer = (string) ($request->answer_text ?? '');
            $selectedOption = $studentAnswer;
            $submittedMatches = json_decode($studentAnswer, true);
            $pairs = $question->matchingPairs;
            if (is_array($submittedMatches) && $pairs->isNotEmpty()) {
                $correctAnswer = $pairs->mapWithKeys(fn ($pair) => [
                    trim($pair->left_item) => trim($pair->right_item),
                ])->all();
                $correctCount = 0;
                foreach ($pairs as $pair) {
                    $selectedText = $submittedMatches[trim($pair->left_item)] ?? null;
                    if ($selectedText !== null
                        && strtolower(trim((string) $selectedText)) === strtolower(trim((string) $pair->right_item))) {
                        $correctCount++;
                    }
                }
                $isCorrect = $correctCount === $pairs->count();
                $pointsEarned = $pairs->count() > 0
                    ? (int) round(($correctCount / $pairs->count()) * $questionPoints)
                    : 0;
            } elseif (is_array($submittedMatches) && is_array($question->matching_data)) {
                $leftItems = $question->matching_data['left_items'] ?? [];
                $rightOptions = collect($question->matching_data['right_options'] ?? [])
                    ->keyBy('id');
                $correctAnswer = [];
                $correctCount = 0;
                $totalItems = count($leftItems);
                foreach ($leftItems as $leftItem) {
                    $leftText = trim((string) ($leftItem['text'] ?? ''));
                    $correctOptionId = $leftItem['correct_option_id'] ?? null;
                    $rightText = $correctOptionId !== null
                        ? ($rightOptions->get($correctOptionId)['text'] ?? null)
                        : null;
                    if ($leftText !== '' && $rightText !== null) {
                        $correctAnswer[$leftText] = $rightText;
                        $selectedText = $submittedMatches[$leftText] ?? null;
                        if ($selectedText !== null
                            && strtolower(trim((string) $selectedText)) === strtolower(trim((string) $rightText))) {
                            $correctCount++;
                        }
                    }
                }
                $isCorrect = $totalItems > 0 && $correctCount === $totalItems;
                $pointsEarned = $totalItems > 0
                    ? (int) round(($correctCount / $totalItems) * $questionPoints)
                    : 0;
            } else {
                $correctAnswer = $question->answer;
                $isCorrect = ($studentAnswer === $question->answer);
            }
        }

        if ($isCorrect === true && $question->question_type !== 'matching') {
            $pointsEarned = $questionPoints;
        } elseif ($isCorrect === true && $question->question_type === 'matching') {
            $pointsEarned = $questionPoints;
        }

        // One row per (attempt, question): retries update the same row while
        // preserving the first answer timestamp and counting genuine changes.
        $existingAnswer = StudentAnswer::where('attempt_id', $request->attempt_id)
            ->where('question_id', $request->question_id)
            ->first();
        $now = now();
        $selectedValue = $request->selected_option ?? $request->answer_text;
        $changed = $existingAnswer && (
            (int) ($existingAnswer->selected_option_id ?? 0) !== (int) ($selectedOptionId ?? 0)
            || (string) ($existingAnswer->selected_option ?? '') !== (string) ($selectedValue ?? '')
            || (string) ($existingAnswer->answer_text ?? '') !== (string) ($request->answer_text ?? '')
        );
        $studentAnswer = StudentAnswer::updateOrCreate([
            'attempt_id' => $request->attempt_id,
            'question_id' => $request->question_id,
        ], [
            'selected_option' => $selectedValue,
            'selected_option_id' => $selectedOptionId,
            'answer_text' => $request->answer_text,
            'is_correct' => $isCorrect,
            'points' => $pointsEarned,
            'answered_at' => $now,
            'client_request_id' => $request->client_request_id,
            'is_first_attempt' => $request->has('is_first_attempt') ? (bool) $request->is_first_attempt : null,
            'answer_order' => $request->answer_order,
            'time_taken_seconds' => $request->time_taken_seconds ?? $request->input('time_taken_seconds') ?? $existingAnswer?->time_taken_seconds,
            'bloom_level' => $question->bloom_level ?? null,
            'difficulty_at_attempt' => $question->difficulty_level ?? $question->difficulty ?? null,
            'source' => $request->input('source', 'web'),
            'initial_selected_option_id' => $existingAnswer?->initial_selected_option_id ?? $existingAnswer?->selected_option_id ?? $selectedOptionId,
            'answer_change_count' => (int) ($existingAnswer?->answer_change_count ?? 0) + ($changed ? 1 : 0),
            'first_answered_at' => $existingAnswer?->first_answered_at ?? $existingAnswer?->answered_at ?? $now,
        ]);

        // Activity logging is secondary to saving the student's answer.
        // The canonical table is student_activity_logs (student_id), not the
        // legacy UserActivityLog model's nonexistent user_activity_logs table.
        // Never turn a successfully saved answer into an HTTP 500 because an
        // analytics/audit side effect failed.
        try {
            DB::table('student_activity_logs')->insert([
                'student_id' => $attempt->user_id,
                'activity_type' => 'question_answered',
                'description' => 'Answered question: ' . substr((string) $question->question_text, 0, 50) . '...',
                'reference_id' => $studentAnswer->id,
                'metadata' => json_encode([
                    'is_correct' => $isCorrect,
                    'points_earned' => $pointsEarned,
                    'question_type' => $question->question_type,
                    'exam_mode' => $attempt->mode,
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Student answer saved but activity logging failed', [
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'student_answer_id' => $studentAnswer->id,
                'error' => $e->getMessage(),
            ]);
        }

        // The exam_mode relationship is authoritative. Legacy attempts can
        // retain the database default in the mode column while exam_mode_id
        // correctly identifies Study.
        $attempt->loadMissing('examMode');
        $effectiveMode = \App\Models\Exam::normalizeModeName(
            $attempt->examMode?->name ?: $attempt->mode
        );

        if ($effectiveMode === 'study') {
            $selectedAnswer = $request->selected_option ?? $request->answer_text ?? '';
            $autoFill = $this->aiAutoFillService->getOrGenerateExplanation($question, $selectedAnswer);

            return $this->successResponse([
                'feedback' => [
                    'is_correct' => $isCorrect,
                    'correct_answer' => $correctAnswer,
                    'explanation' => $autoFill['explanation'],
                    'explanation_source' => $autoFill['source'],
                    'points_earned' => $pointsEarned,
                    'total_points' => $questionPoints,
                ],
                'answer' => new StudentAnswerResource($studentAnswer),
            ], 'Answer submitted successfully');
        } else {
            return $this->successResponse([
                'answer_id' => $studentAnswer->id,
            ], 'Answer submitted successfully');
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        if (! auth()->user()?->hasRole('admin')) {
            return $this->forbiddenResponse('Only administrators may list all student answers.');
        }

        $studentAnswers = StudentAnswer::with(['question', 'attempt.user'])->orderBy('created_at', 'desc')->paginate(10);
        return $this->paginatedResponse($studentAnswers, 'Student answers retrieved successfully');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        if (! $request->user()?->hasRole('admin')) {
            return $this->forbiddenResponse('Direct student-answer creation is restricted to administrators.');
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'question_id' => 'required|exists:questions,id',
            'attempt_id' => 'nullable|exists:exam_attempts,id',
            'selected_option_id' => 'nullable|exists:question_options,id',
            'answer_text' => 'nullable|string|max:1000',
            'is_correct' => 'nullable|boolean',
            'time_taken_seconds' => 'nullable|integer|min:0',
            'confidence_level' => 'nullable|integer|min:1|max:5',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        if (!$request->has('selected_option_id') && !$request->has('answer_text')) {
            return $this->validationErrorResponse(['Either selected_option_id or answer_text is required']);
        }

        $studentAnswer = StudentAnswer::create($request->all());
        return $this->createdResponse(new StudentAnswerResource($studentAnswer), 'Student answer created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        try {
            $studentAnswer = StudentAnswer::with(['user', 'question', 'attempt'])->findOrFail($id);

            $user = auth()->user();
            $attempt = $studentAnswer->attempt;

            if (! $user || ! $attempt) {
                return $this->notFoundResponse('Student answer not found');
            }

            $isAdmin = $user->hasRole('admin');
            $isOwner = (int) $attempt->user_id === (int) $user->id;
            $isAuthorizedTeacher = false;

            if ($user->hasRole('teacher') && $attempt->exam) {
                $isLinkedStudent = \App\Models\TeacherStudent::where('teacher_id', $user->id)
                    ->where('student_id', $attempt->user_id)
                    ->exists();
                $isAssignedExam = \App\Models\ExamStudent::where('exam_id', $attempt->exam_id)
                    ->where('student_id', $attempt->user_id)
                    ->where('is_active', true)
                    ->exists();
                $isTeacherOwnedExam = (int) $attempt->exam->created_by === (int) $user->id;

                $isAuthorizedTeacher = $isLinkedStudent && $isAssignedExam && $isTeacherOwnedExam;
            }

            if (! $isAdmin && ! $isOwner && ! $isAuthorizedTeacher) {
                return $this->forbiddenResponse('Unauthorized');
            }

            return $this->successResponse(new StudentAnswerResource($studentAnswer), 'Student answer retrieved successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Student answer not found');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): JsonResponse
    {
        if (! $request->user()?->hasRole('admin')) {
            return $this->forbiddenResponse('Only administrators may edit stored student answers.');
        }

        $validator = Validator::make($request->all(), [
            'selected_option_id' => 'nullable|exists:question_options,id',
            'answer_text' => 'nullable|string|max:1000',
            'is_correct' => 'nullable|boolean',
            'time_taken_seconds' => 'nullable|integer|min:0',
            'confidence_level' => 'nullable|integer|min:1|max:5',
            'metadata' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $studentAnswer = StudentAnswer::findOrFail($id);
            $studentAnswer->update($request->all());
            return $this->successResponse(new StudentAnswerResource($studentAnswer), 'Student answer updated successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Student answer not found');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): JsonResponse
    {
        if (! auth()->user()?->hasRole('admin')) {
            return $this->forbiddenResponse('Only administrators may delete stored student answers.');
        }

        try {
            $studentAnswer = StudentAnswer::findOrFail($id);
            $studentAnswer->delete();
            return $this->noContentResponse('Student answer deleted successfully');
        } catch (\Exception $e) {
            return $this->notFoundResponse('Student answer not found');
        }
    }

    /**
     * Get answers for a specific user.
     */
    public function getStudentAnswers($userId): JsonResponse
    {
        $validator = Validator::make(['user_id' => $userId], [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $user = auth()->user();
        if (! $user) {
            return $this->forbiddenResponse('Unauthenticated');
        }

        if ($user->hasRole('student')) {
            if ((int) $userId !== (int) $user->id) {
                return $this->forbiddenResponse('Unauthorized');
            }
        } elseif ($user->hasRole('teacher')) {
            $isLinked = \App\Models\TeacherStudent::where('teacher_id', $user->id)
                ->where('student_id', $userId)
                ->exists();
            if (! $isLinked) {
                return $this->forbiddenResponse('You may only view students assigned to you.');
            }
        } elseif (! $user->hasRole('admin')) {
            return $this->forbiddenResponse('Unauthorized');
        }

        $studentAnswers = StudentAnswer::whereHas('attempt', function ($query) use ($userId, $user) {
            $query->where('user_id', $userId);
            if ($user->hasRole('teacher')) {
                $query->whereHas('exam', function ($examQuery) use ($user) {
                    $examQuery->where('created_by', $user->id);
                })->whereExists(function ($assignment) {
                    $assignment->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('exam_students')
                        ->whereColumn('exam_students.student_id', 'exam_attempts.user_id')
                        ->whereColumn('exam_students.exam_id', 'exam_attempts.exam_id')
                        ->where('exam_students.is_active', true);
                });
            }
        })
            ->with(['attempt', 'question', 'attempt.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($studentAnswers, 'Student answers retrieved successfully');
    }

    /**
     * Get current authenticated user's answers.
     */
    public function getMyAnswers(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $studentAnswers = StudentAnswer::whereHas('attempt', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->with(['question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($studentAnswers, 'Your answers retrieved successfully');
    }

    /**
     * Get answers for a specific question.
     */
    public function getQuestionAnswers($questionId): JsonResponse
    {
        $validator = Validator::make(['question_id' => $questionId], [
            'question_id' => 'required|exists:questions,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        if (! auth()->user()?->hasRole('admin')) {
            return $this->forbiddenResponse('Only administrators may view cross-student answers for a question.');
        }

        $studentAnswers = StudentAnswer::where('question_id', $questionId)
            ->with(['user', 'question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($studentAnswers, 'Question answers retrieved successfully');
    }

    /**
     * Get answers for a specific exam attempt.
     */
    public function getExamAttemptAnswers($attemptId): JsonResponse
    {
        $validator = Validator::make(['attempt_id' => $attemptId], [
            'attempt_id' => 'required|exists:exam_attempts,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $attempt = ExamAttempt::findOrFail($attemptId);
        } catch (\Exception $e) {
            return $this->notFoundResponse('Exam attempt not found');
        }

        $user = auth()->user();
        $isOwner = $user && (int) $attempt->user_id === (int) $user->id;
        $isAdmin = $user && $user->hasRole('admin');
        $isAuthorizedTeacher = $user && $user->hasRole('teacher') && $this->teacherCanViewAttempt($user, $attempt);

        if (! $isOwner && ! $isAdmin && ! $isAuthorizedTeacher) {
            return $this->forbiddenResponse('Unauthorized');
        }

        $studentAnswers = StudentAnswer::where('attempt_id', $attemptId)
            ->with(['user', 'question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($studentAnswers, 'Exam attempt answers retrieved successfully');
    }

    /**
     * Get correct answers.
     */
    public function getCorrectAnswers(): JsonResponse
    {
        $studentAnswers = StudentAnswer::where('is_correct', true)
            ->with(['user', 'question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($studentAnswers, 'Correct answers retrieved successfully');
    }

    /**
     * Get incorrect answers.
     */
    public function getIncorrectAnswers(): JsonResponse
    {
        $studentAnswers = StudentAnswer::where('is_correct', false)
            ->with(['user', 'question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($studentAnswers, 'Incorrect answers retrieved successfully');
    }

    /**
     * Get answers by confidence level.
     */
    public function getByConfidenceLevel($confidenceLevel): JsonResponse
    {
        $validator = Validator::make(['confidence_level' => $confidenceLevel], [
            'confidence_level' => 'required|integer|min:1|max:5',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $studentAnswers = StudentAnswer::where('confidence_level', $confidenceLevel)
            ->with(['user', 'question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($studentAnswers, 'Answers retrieved successfully');
    }

    /**
     * Get answer statistics.
     */
    public function getStatistics(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $cacheKey = 'student_answer_stats_' . ($startDate ?? 'all') . '_' . ($endDate ?? 'all');

        $result = Cache::remember($cacheKey, 600, function () use ($startDate, $endDate) {
            $query = StudentAnswer::query();

            if ($startDate) {
                $query->where('created_at', '>=', $startDate);
            }

            if ($endDate) {
                $query->where('created_at', '<=', $endDate . ' 23:59:59');
            }

            $totalAnswers = $query->count();
            $correctAnswers = (clone $query)->where('is_correct', true)->count();
            $incorrectAnswers = (clone $query)->where('is_correct', false)->count();
            $accuracyRate = $totalAnswers > 0 ? round(($correctAnswers / $totalAnswers) * 100, 2) : 0;

            $answersByConfidence = (clone $query)->select('confidence_level')
                ->selectRaw('COUNT(*) as count')
                ->groupBy('confidence_level')
                ->paginate(10); // eager:ok

            $answersByUser = (clone $query)->select('user_id')
                ->selectRaw('COUNT(*) as count')
                ->with(['attempt.user:id,name'])
                ->groupBy('user_id')
                ->limit(10)
                ->paginate(10);

            $averageTimeTaken = (clone $query)->whereNotNull('time_taken_seconds')->avg('time_taken_seconds');
            $averageConfidence = (clone $query)->whereNotNull('confidence_level')->avg('confidence_level');

            return [
                'total_answers' => $totalAnswers,
                'correct_answers' => $correctAnswers,
                'incorrect_answers' => $incorrectAnswers,
                'accuracy_rate' => $accuracyRate,
                'answers_by_confidence' => $answersByConfidence,
                'top_users_by_answers' => $answersByUser,
                'performance_metrics' => [
                    'average_time_taken_seconds' => round($averageTimeTaken, 2),
                    'average_confidence_level' => round($averageConfidence, 2),
                    'average_time_formatted' => $this->formatDuration($averageTimeTaken),
                ],
            ];
        });

        return $this->successResponse($result, 'Statistics retrieved successfully');
    }

    /**
     * Get student performance summary.
     */
    public function getStudentPerformance($userId): JsonResponse
    {
        $validator = Validator::make(['user_id' => $userId], [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        try {
            $user = User::findOrFail($userId);
        } catch (\Exception $e) {
            return $this->notFoundResponse('User not found');
        }
        
        $totalAnswers = StudentAnswer::whereHas('attempt', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->count();
        
        $correctAnswers = StudentAnswer::whereHas('attempt', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('is_correct', true)->count();
        
        $incorrectAnswers = StudentAnswer::whereHas('attempt', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('is_correct', false)->count();
        
        $accuracyRate = $totalAnswers > 0 ? round(($correctAnswers / $totalAnswers) * 100, 2) : 0;

        $answersByConfidence = StudentAnswer::whereHas('attempt', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->select('confidence_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('confidence_level')
            ->paginate(10); // eager:ok

        $recentAnswers = StudentAnswer::whereHas('attempt', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->with(['question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->paginate(10);

        $averageTimeTaken = StudentAnswer::whereHas('attempt', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->whereNotNull('time_taken_seconds')
            ->avg('time_taken_seconds');

        $averageConfidence = StudentAnswer::whereHas('attempt', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->whereNotNull('confidence_level')
            ->avg('confidence_level');

        return $this->successResponse([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'performance_summary' => [
                'total_answers' => $totalAnswers,
                'correct_answers' => $correctAnswers,
                'incorrect_answers' => $incorrectAnswers,
                'accuracy_rate' => $accuracyRate,
                'performance_grade' => $this->getPerformanceGrade($accuracyRate),
            ],
            'confidence_distribution' => $answersByConfidence,
            'performance_metrics' => [
                'average_time_taken_seconds' => round($averageTimeTaken, 2),
                'average_confidence_level' => round($averageConfidence, 2),
                'average_time_formatted' => $this->formatDuration($averageTimeTaken),
            ],
            'recent_answers' => StudentAnswerResource::collection($recentAnswers),
        ], 'Student performance retrieved successfully');
    }

    /**
     * Get current authenticated user's performance summary.
     */
    public function getMyPerformance(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $totalAnswers = StudentAnswer::whereHas('attempt', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();
        
        $correctAnswers = StudentAnswer::whereHas('attempt', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('is_correct', true)->count();
        
        $incorrectAnswers = StudentAnswer::whereHas('attempt', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->where('is_correct', false)->count();
        
        $accuracyRate = $totalAnswers > 0 ? round(($correctAnswers / $totalAnswers) * 100, 2) : 0;

        $answersByConfidence = StudentAnswer::whereHas('attempt', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->select('confidence_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('confidence_level')
            ->paginate(10); // eager:ok

        $recentAnswers = StudentAnswer::whereHas('attempt', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->with(['question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->paginate(10);

        $averageTimeTaken = StudentAnswer::whereHas('attempt', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->whereNotNull('time_taken_seconds')
            ->avg('time_taken_seconds');

        $averageConfidence = StudentAnswer::whereHas('attempt', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->whereNotNull('confidence_level')
            ->avg('confidence_level');

        return $this->successResponse([
            'performance_summary' => [
                'total_answers' => $totalAnswers,
                'correct_answers' => $correctAnswers,
                'incorrect_answers' => $incorrectAnswers,
                'accuracy_rate' => $accuracyRate,
                'performance_grade' => $this->getPerformanceGrade($accuracyRate),
            ],
            'confidence_distribution' => $answersByConfidence,
            'performance_metrics' => [
                'average_time_taken_seconds' => round($averageTimeTaken, 2),
                'average_confidence_level' => round($averageConfidence, 2),
                'average_time_formatted' => $this->formatDuration($averageTimeTaken),
            ],
            'recent_answers' => StudentAnswerResource::collection($recentAnswers),
        ], 'Your performance retrieved successfully');
    }

    /**
     * Search student answers.
     */
    public function search(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $studentAnswers = StudentAnswer::whereHas('attempt.user', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->query . '%')
                    ->orWhere('email', 'like', '%' . $request->query . '%');
            })
            ->orWhereHas('question', function ($query) use ($request) {
                $query->where('question_text', 'like', '%' . $request->query . '%');
            })
            ->with(['user', 'question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($studentAnswers, 'Search results retrieved successfully');
    }

    /**
     * Get answers by date range.
     */
    public function getByDateRange(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return $this->validationErrorResponse($validator->errors()->toArray());
        }

        $studentAnswers = StudentAnswer::whereBetween('created_at', [
            $request->start_date,
            $request->end_date . ' 23:59:59'
        ])
            ->with(['user', 'question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->paginatedResponse($studentAnswers, 'Answers retrieved successfully');
    }

    /**
     * Get dashboard overview.
     */
    public function getDashboardOverview(): JsonResponse
    {
        $totalAnswers = StudentAnswer::count();
        $todayAnswers = StudentAnswer::whereDate('created_at', today())->count();
        $correctAnswers = StudentAnswer::where('is_correct', true)->count();
        $incorrectAnswers = StudentAnswer::where('is_correct', false)->count();
        $overallAccuracyRate = $totalAnswers > 0 ? round(($correctAnswers / $totalAnswers) * 100, 2) : 0;

        $answersByConfidence = StudentAnswer::select('confidence_level')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('confidence_level')
            ->paginate(10); // eager:ok

        $recentAnswers = StudentAnswer::with(['user', 'question', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->paginate(10);

        $activeUsersToday = StudentAnswer::whereDate('created_at', today())
            ->whereHas('attempt', function($query) {
                $query->whereNotNull('user_id');
            })
            ->count();

        return $this->successResponse([
            'overview' => [
                'total_answers' => $totalAnswers,
                'today_answers' => $todayAnswers,
                'correct_answers' => $correctAnswers,
                'incorrect_answers' => $incorrectAnswers,
                'overall_accuracy_rate' => $overallAccuracyRate,
                'active_users_today' => $activeUsersToday,
            ],
            'confidence_distribution' => $answersByConfidence,
            'recent_answers' => StudentAnswerResource::collection($recentAnswers),
        ], 'Dashboard overview retrieved successfully');
    }

    /**
     * Get performance grade based on accuracy.
     */
    private function getPerformanceGrade($accuracyRate): string
    {
        if ($accuracyRate >= 95) return 'A+';
        if ($accuracyRate >= 90) return 'A';
        if ($accuracyRate >= 85) return 'B+';
        if ($accuracyRate >= 80) return 'B';
        if ($accuracyRate >= 75) return 'C+';
        if ($accuracyRate >= 70) return 'C';
        if ($accuracyRate >= 65) return 'D+';
        if ($accuracyRate >= 60) return 'D';
        return 'F';
    }

    /**
     * Format duration in human readable format.
     */
    private function formatDuration($seconds): string
    {
        if (!$seconds) {
            return '0s';
        }

        if ($seconds < 60) {
            return round($seconds) . 's';
        } elseif ($seconds < 3600) {
            $minutes = floor($seconds / 60);
            $remainingSeconds = $seconds % 60;
            return $minutes . 'm ' . round($remainingSeconds) . 's';
        } else {
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            return $hours . 'h ' . $minutes . 'm';
        }
    }
}
