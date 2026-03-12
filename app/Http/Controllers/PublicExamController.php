<?php

namespace App\Http\Controllers;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\FeatureSetting;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\ExamSubmissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PublicExamController extends Controller
{
    /**
     * Determine the question limit based on user type and feature settings.
     *
     * @param  User|null  $user
     * @return int
     */
    private function getQuestionLimit($user)
    {
        // Check if user has unlimited questions feature
        $unlimitedAccess = FeatureSetting::isFeatureAccessible('unlimited_questions', $user);
        
        if ($unlimitedAccess['accessible']) {
            return -1; // Unlimited
        }

        if ($user === null) {
            // Guest user
            return SystemSetting::getGuestQuestionLimit();
        }

        if (! $user->isPremium()) {
            // Non-premium user
            return SystemSetting::getNonPremiumQuestionLimit();
        }

        // Premium user - no limit
        return -1; // -1 means unlimited
    }

    /**
     * Determine the exam attempt limit per day based on user type and feature settings.
     *
     * @param  User|null  $user
     * @return int
     */
    private function getExamAttemptLimit($user)
    {
        // Check if user has unlimited exams feature
        $unlimitedAccess = FeatureSetting::isFeatureAccessible('unlimited_exams', $user);
        
        if ($unlimitedAccess['accessible']) {
            return -1; // Unlimited
        }

        if ($user === null) {
            // Guest user
            return SystemSetting::getGuestExamLimitPerDay();
        }

        if (! $user->isPremium()) {
            // Non-premium user
            return SystemSetting::getNonPremiumExamLimitPerDay();
        }

        // Premium user - no limit
        return -1; // -1 means unlimited
    }

    /**
     * Check if user has exceeded their daily exam attempt limit.
     *
     * @param  User|null  $user
     * @return bool
     */
    private function hasExceededDailyLimit($user)
    {
        $limit = $this->getExamAttemptLimit($user);

        if ($limit === -1) {
            return false; // No limit for premium users
        }

        $todayAttempts = ExamAttempt::whereDate('start_time', today());

        if ($user !== null) {
            $todayAttempts->where('student_id', $user->id);
        } else {
            // For guests, check by session_id or IP
            $todayAttempts->where('session_id', request()->ip());
        }

        return $todayAttempts->count() >= $limit;
    }

    /**
     * Get remaining exam attempts for today.
     *
     * @param  User|null  $user
     * @return int
     */
    private function getRemainingAttempts($user)
    {
        $limit = $this->getExamAttemptLimit($user);

        if ($limit === -1) {
            return -1; // Unlimited
        }

        $todayAttempts = ExamAttempt::whereDate('start_time', today());

        if ($user !== null) {
            $todayAttempts->where('student_id', $user->id);
        } else {
            $todayAttempts->where('session_id', request()->ip());
        }

        return max(0, $limit - $todayAttempts->count());
    }

    /**
     * Display a listing of available exams (public endpoint).
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $exams = Exam::with(['category', 'createdBy'])
            ->withCount('examQuestions')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'exams' => $exams->map(function ($exam) {
                return [
                    'id' => $exam->id,
                    'exam_title' => $exam->exam_title,
                    'exam_type' => $exam->exam_type,
                    'total_time' => $exam->total_time,
                    'points_per_question' => $exam->points_per_question ?? 1,
                    'category' => $exam->category ? [
                        'id' => $exam->category->id,
                        'category_name' => $exam->category->name,
                    ] : null,
                    'createdBy' => $exam->createdBy ? [
                        'id' => $exam->createdBy->id,
                        'name' => $exam->createdBy->name,
                    ] : null,
                    'question_count' => $exam->exam_questions_count,
                    'created_at' => $exam->created_at,
                ];
            }),
        ]);
    }

    /**
     * Display the specified exam (public endpoint).
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $exam = Exam::with(['category', 'createdBy', 'examQuestions'])
            ->withCount('examQuestions')
            ->findOrFail($id);

        return response()->json([
            'id' => $exam->id,
            'exam_title' => $exam->exam_title,
            'exam_type' => $exam->exam_type,
            'total_time' => $exam->total_time,
            'points_per_question' => $exam->points_per_question ?? 1,
            'category' => $exam->category ? [
                'id' => $exam->category->id,
                'category_name' => $exam->category->name,
            ] : null,
            'question_count' => $exam->exam_questions_count,
            'created_at' => $exam->created_at,
        ]);
    }

    /**
     * Get exam questions with limit enforcement (public endpoint).
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getQuestions(Request $request, $id)
    {
        // Get user if authenticated, otherwise treat as guest
        $user = $request->user();

        // Load exam first to check type
        $exam = Exam::with([
            'examQuestions.question',
            'examQuestions.question.questionOptions',
            'examQuestions.question.topic',
        ])->findOrFail($id);

        // Check if exam is gaming type - requires login and premium
        // Use feature settings instead of hardcoded exam_type check
        $featureAccess = FeatureSetting::isFeatureAccessible('gaming_mode', $user);
        
        if ($exam->exam_type === 'gaming' && !$featureAccess['accessible']) {
            if ($featureAccess['requires_premium'] && !$user) {
                return response()->json([
                    'message' => 'Login required',
                    'error' => 'Gaming exams require authentication. Please log in to continue.',
                    'code' => 'GAMING_REQUIRES_LOGIN',
                    'require_login' => true,
                ], 401);
            }

            return response()->json([
                'message' => 'Premium required',
                'error' => 'Gaming exams require a premium subscription. Please upgrade to access.',
                'code' => 'GAMING_REQUIRES_PREMIUM',
                'require_premium' => true,
                'price' => $featureAccess['price'] ?? null,
            ], 403);
        }

        // Check daily attempt limit
        if ($this->hasExceededDailyLimit($user)) {
            $limit = $this->getExamAttemptLimit($user);

            return response()->json([
                'message' => 'Daily exam attempt limit exceeded',
                'limit' => $limit,
                'remaining_attempts' => 0,
            ], 403);
        }

        $exam = Exam::with([
            'examQuestions.question',
            'examQuestions.question.questionOptions',
            'examQuestions.question.topic',
        ])->findOrFail($id);

        $questionLimit = $this->getQuestionLimit($user);
        $totalQuestions = $exam->examQuestions->count();

        // Apply limit if user is not premium
        if ($questionLimit > 0 && $totalQuestions > $questionLimit) {
            $limitedQuestions = $exam->examQuestions->take($questionLimit);

            return response()->json([
                'exam' => [
                    'id' => $exam->id,
                    'exam_title' => $exam->exam_title,
                    'total_time' => $exam->total_time,
                    'points_per_question' => $exam->points_per_question ?? 1,
                ],
                'questions' => $limitedQuestions->map(function ($examQuestion) {
                    return [
                        'id' => $examQuestion->id,
                        'order_number' => $examQuestion->order_number,
                        'points' => $examQuestion->points,
                        'question' => [
                            'id' => $examQuestion->question->id,
                            'question_text' => $examQuestion->question->question_text,
                            'question_type' => $examQuestion->question->question_type,
                            'topic' => $examQuestion->question->topic ? [
                                'id' => $examQuestion->question->topic->id,
                                'topic_name' => $examQuestion->question->topic->topic_name,
                            ] : null,
                            'options' => $examQuestion->question->questionOptions->map(function ($option) {
                                return [
                                    'id' => $option->id,
                                    'option_text' => $option->option_text,
                                    'is_correct' => $option->is_correct,
                                ];
                            }),
                        ],
                    ];
                }),
                'limit_info' => [
                    'question_limit' => $questionLimit,
                    'total_questions' => $totalQuestions,
                    'showing_questions' => $questionLimit,
                    'has_limit' => true,
                    'message' => "Showing {$questionLimit} of {$totalQuestions} questions. ".
                        ($user === null ? 'Register' : 'Upgrade to premium').' to access all questions.',
                ],
                'remaining_attempts' => $this->getRemainingAttempts($user),
            ]);
        }

        // No limit or premium user - show all questions
        return response()->json([
            'exam' => [
                'id' => $exam->id,
                'exam_title' => $exam->exam_title,
                'total_time' => $exam->total_time,
                'points_per_question' => $exam->points_per_question ?? 1,
            ],
            'questions' => $exam->examQuestions->map(function ($examQuestion) {
                return [
                    'id' => $examQuestion->id,
                    'order_number' => $examQuestion->order_number,
                    'points' => $examQuestion->points,
                    'question' => [
                        'id' => $examQuestion->question->id,
                        'question_text' => $examQuestion->question->question_text,
                        'question_type' => $examQuestion->question->question_type,
                        'topic' => $examQuestion->question->topic ? [
                            'id' => $examQuestion->question->topic->id,
                            'topic_name' => $examQuestion->question->topic->topic_name,
                        ] : null,
                        'options' => $examQuestion->question->questionOptions->map(function ($option) {
                            return [
                                'id' => $option->id,
                                'option_text' => $option->option_text,
                                'is_correct' => $option->is_correct,
                            ];
                        }),
                    ],
                ];
            }),
            'limit_info' => [
                'question_limit' => $questionLimit,
                'total_questions' => $totalQuestions,
                'showing_questions' => $totalQuestions,
                'has_limit' => false,
                'message' => 'You have full access to all questions.',
            ],
            'remaining_attempts' => $this->getRemainingAttempts($user),
        ]);
    }

    /**
     * Start a guest exam attempt (public endpoint).
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function startAttempt(Request $request, $id)
    {
        // Get user if authenticated
        $user = $request->user();

        // Load exam first to check type
        $exam = Exam::findOrFail($id);

        // Check if exam is gaming type - requires login and premium
        // Use feature settings instead of hardcoded exam_type check
        $featureAccess = FeatureSetting::isFeatureAccessible('gaming_mode', $user);
        
        if ($exam->exam_type === 'gaming' && !$featureAccess['accessible']) {
            if ($featureAccess['requires_premium'] && !$user) {
                return response()->json([
                    'message' => 'Login required',
                    'error' => 'Gaming exams require authentication. Please log in to continue.',
                    'code' => 'GAMING_REQUIRES_LOGIN',
                    'require_login' => true,
                ], 401);
            }

            return response()->json([
                'message' => 'Premium required',
                'error' => 'Gaming exams require a premium subscription. Please upgrade to access.',
                'code' => 'GAMING_REQUIRES_PREMIUM',
                'require_premium' => true,
                'price' => $featureAccess['price'] ?? null,
            ], 403);
        }

        // Check daily attempt limit
        if ($this->hasExceededDailyLimit($user)) {
            $limit = $this->getExamAttemptLimit($user);

            return response()->json([
                'message' => 'Daily exam attempt limit exceeded',
                'limit' => $limit,
                'remaining_attempts' => 0,
            ], 403);
        }

        $exam = Exam::findOrFail($id);
        $questionLimit = $this->getQuestionLimit($user);
        $totalQuestions = $exam->examQuestions->count();

        // Determine how many questions to show
        $questionsToAttempt = $questionLimit > 0
            ? min($questionLimit, $totalQuestions)
            : $totalQuestions;

        // Create exam attempt
        // Determine mode - support both old and new values for backward compatibility
        $mode = $user === null ? 'study' : ($user->isPremium() ? 'gaming' : 'test');
        
        // Support backward compatibility for old client apps
        // Only allow mode override for guest users or valid mode values that user is entitled to
        $requestedMode = $request->input('mode');
        if ($requestedMode) {
            // For backward compatibility, map old client values
            $modeMap = [
                'guest' => 'study',
                'premium' => 'gaming',
                'standard' => 'test',
            ];
            
            if (isset($modeMap[$requestedMode])) {
                $mappedMode = $modeMap[$requestedMode];
                // Only apply mapped mode if user is entitled to it
                if ($user === null) {
                    // Guest users can only get study mode
                    $mode = 'study';
                } elseif ($mappedMode === 'gaming') {
                    // Only premium users can get gaming mode
                    $mode = $user->isPremium() ? 'gaming' : 'test';
                } else {
                    $mode = $mappedMode;
                }
            } elseif (in_array($requestedMode, ['study', 'gaming', 'test'])) {
                // Direct mode values - validate user entitlement
                if ($user === null) {
                    $mode = 'study'; // Guests can only use study mode
                } elseif ($requestedMode === 'gaming' && !$user->isPremium()) {
                    // Non-premium users cannot switch to gaming mode
                    $mode = 'test';
                } elseif ($requestedMode === 'gaming' && $user->isPremium()) {
                    $mode = 'gaming';
                } else {
                    $mode = $requestedMode;
                }
            }
        }

        $attemptData = [
            'exam_id' => $id,
            'start_time' => now(),
            'status' => 'started',
            'total_questions' => $questionsToAttempt,
            'mode' => $mode,
            'session_id' => $user === null ? $request->ip() : null,
            'student_id' => $user ? $user->id : null,
        ];

        $attempt = ExamAttempt::create($attemptData);

        return response()->json([
            'message' => 'Exam attempt started successfully',
            'attempt' => [
                'id' => $attempt->id,
                'exam_id' => $attempt->exam_id,
                'total_questions' => $attempt->total_questions,
                'status' => $attempt->status,
                'mode' => $attempt->mode,
                'start_time' => $attempt->start_time,
            ],
            'remaining_attempts' => $this->getRemainingAttempts($user) - 1,
            'access_info' => [
                'question_limit' => $questionLimit,
                'questions_accessible' => $questionsToAttempt,
                'total_questions' => $totalQuestions,
            ],
        ]);
    }

    /**
     * Submit exam attempt (public endpoint).
     * Uses server-side evaluation to prevent score manipulation.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function submitAttempt(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'answers' => 'nullable|array',
            'answers.*.question_id' => 'required|integer|exists:questions,id',
            'answers.*.selected_option_id' => 'nullable|integer|exists:question_options,id',
            'answers.*.answer_text' => 'nullable|string',
            'time_taken' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $attempt = ExamAttempt::findOrFail($id);

        if ($attempt->status === 'completed') {
            return response()->json(['message' => 'This exam attempt is already completed'], 422);
        }

        // Get user if authenticated
        $user = $request->user();

        // Verify the attempt belongs to this user/guest session
        if ($user && $attempt->student_id != $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$user && $attempt->session_id != $request->ip()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Process submission server-side using ExamSubmissionService
        $submissionService = new ExamSubmissionService();
        $result = $submissionService->processSubmission($attempt, $request->answers ?? []);

        $user = $request->user();

        return response()->json([
            'message' => 'Exam submitted successfully',
            'result' => [
                'score' => $attempt->refresh()->score,
                'correct_answers' => $result['correct_answers'],
                'wrong_answers' => $result['wrong_answers'],
                'skipped_answers' => $result['skipped_answers'],
                'total_questions' => $result['total_questions'],
            ],
            'remaining_attempts' => $this->getRemainingAttempts($user),
        ]);
    }

    /**
     * Get exam categories (public endpoint).
     *
     * @return \Illuminate\Http\Response
     */
    public function getCategories()
    {
        $categories = \App\Models\ExamCategory::withCount('topics')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'categories' => $categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'category_name' => $category->name,
                    'description' => $category->description,
                    'topic_count' => $category->topics_count,
                ];
            }),
        ]);
    }

    /**
     * Get exams by category (public endpoint).
     *
     * @param  int  $categoryId
     * @return \Illuminate\Http\Response
     */
    public function getByCategory($categoryId)
    {
        $exams = Exam::where('category_id', $categoryId)
            ->with(['category', 'createdBy'])
            ->withCount('examQuestions')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'exams' => $exams->map(function ($exam) {
                return [
                    'id' => $exam->id,
                    'exam_title' => $exam->exam_title,
                    'exam_type' => $exam->exam_type,
                    'total_time' => $exam->total_time,
                    'points_per_question' => $exam->points_per_question ?? 1,
                    'question_count' => $exam->exam_questions_count,
                    'created_at' => $exam->created_at,
                ];
            }),
        ]);
    }
}
