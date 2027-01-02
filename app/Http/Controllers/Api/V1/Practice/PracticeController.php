<?php

namespace App\Http\Controllers\Api\V1\Practice;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Services\Exam\ExamAccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Topic-level practice (mobile app).
 *
 * Blueprint course areas map to a Course. For any course we lazily assemble a
 * reusable "practice exam" (category slug `practice`) from the course's
 * approved multiple-choice questions and start an ExamAttempt against it, so
 * scoring/submission reuses the standard exam pipeline
 * (POST /exams/public/attempt/{id}/submit).
 *
 * Answer keys are only exposed for study-mode practice attempts — same
 * gating policy as the public exam questions endpoint.
 */
class PracticeController extends BaseController
{
    /** Max questions attached to one practice exam. */
    private const MAX_QUESTIONS = 60;

    /** Practice exam duration in minutes. */
    private const DURATION_MINUTES = 60;

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * Approved, option-bearing question counts per course.
     * GET /practice/courses/counts?ids=1,2,3
     */
    public function courseCounts(Request $request): JsonResponse
    {
        $ids = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn ($v) => (int) trim($v))
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return $this->successResponse(['counts' => []], 'No course ids provided');
        }

        $counts = Question::query()
            ->whereIn('course_id', $ids)
            ->where('approved', true)
            ->whereHas('options')
            ->groupBy('course_id')
            ->selectRaw('course_id, COUNT(*) as questions_count')
            ->pluck('questions_count', 'course_id');

        return $this->successResponse([
            'counts' => $counts,
        ], 'Practice question counts');
    }

    /**
     * Start (or reuse) the practice exam for a course and create an attempt.
     * POST /practice/course/{courseId}/start
     */
    public function start(Request $request, int $courseId): JsonResponse
    {
        $user = $request->user();
        $course = Course::find($courseId);

        if (! $course) {
            return $this->notFoundResponse('Course not found');
        }

        try {
            $questionIds = Question::query()
                ->where('course_id', $courseId)
                ->where('approved', true)
                ->whereHas('options')
                ->orderBy('topic_id')
                ->orderBy('id')
                ->limit(self::MAX_QUESTIONS)
                ->pluck('id');

            if ($questionIds->isEmpty()) {
                return $this->errorResponse(
                    'No practice questions are available for this course yet.',
                    404,
                    ['code' => 'NO_PRACTICE_QUESTIONS']
                );
            }

            $exam = DB::transaction(function () use ($course, $courseId, $user, $questionIds) {
                $category = ExamCategory::firstOrCreate(
                    ['slug' => 'practice'],
                    [
                        'name' => 'Topic Practice',
                        'description' => 'Auto-generated topic practice exams per course',
                    ]
                );

                $exam = Exam::firstOrCreate(
                    [
                        'course_id' => $courseId,
                        'category_id' => $category->id,
                    ],
                    [
                        'exam_title' => 'Practice: '.trim($course->name),
                        'description' => 'Topic practice assembled from approved '.$course->name.' questions.',
                        'department_id' => $course->department_id,
                        'total_time' => self::DURATION_MINUTES,
                        'created_by' => $user->id,
                        'is_active' => true,
                        'is_premium' => false,
                    ]
                );

                // Keep the question set fresh: re-sync only when it drifted.
                $currentCount = DB::table('exam_questions')->where('exam_id', $exam->id)->count();
                if ($currentCount !== $questionIds->count()) {
                    $sync = $questionIds->values()->mapWithKeys(fn ($id, $i) => [
                        $id => ['order_number' => $i + 1, 'points' => 1],
                    ])->all();
                    $exam->questions()->sync($sync);
                }

                return $exam->refresh();
            });

            $exam->loadCount('questions as total_questions_count');

            // Same access rule as every exam (question-count pricing): a course
            // practice set is an exam too, so a large one must not hand out
            // more than the free preview to a student without Premium.
            $accessQuestionIds = ExamAccessService::attemptQuestionIds($user, $exam);
            $decision = ExamAccessService::decideFor($user, $exam);
            $servedCount = $accessQuestionIds !== null ? count($accessQuestionIds) : $questionIds->count();

            $examModeName = $request->input('mode') === 'study' ? 'study' : 'test';
            $examMode = \App\Models\ExamMode::where('name', $examModeName)->first()
                ?? \App\Models\ExamMode::first();
            $examModeId = $examMode ? $examMode->id : 1;

            $attempt = ExamAttempt::create([
                'exam_id' => $exam->id,
                'start_time' => now(),
                'expires_at' => $exam->getExpiresAtFor(),
                'status' => 'started',
                'attempt_status' => 'active',
                'total_questions' => $servedCount,
                'access_question_ids' => $accessQuestionIds,
                'exam_mode_id' => $examModeId,
                'session_id' => null,
                'user_id' => $user->id,
            ]);

            $questions = Question::query()
                ->join('exam_questions', 'questions.id', '=', 'exam_questions.question_id')
                ->where('exam_questions.exam_id', $exam->id)
                ->select('questions.*', 'exam_questions.order_number', 'exam_questions.points')
                ->orderBy('exam_questions.order_number')
                ->when($accessQuestionIds !== null, fn ($q) => $q->whereIn('questions.id', $accessQuestionIds))
                ->with(['options', 'topic', 'passage'])
                ->get();

            return $this->successResponse([
                'attempt' => [
                    'id' => $attempt->id,
                    'exam_id' => $attempt->exam_id,
                    'total_questions' => $attempt->total_questions,
                    'status' => $attempt->status,
                    'exam_mode_id' => $attempt->exam_mode_id,
                    'mode' => $examModeName,
                    'start_time' => $attempt->start_time,
                    'expires_at' => $attempt->expires_at,
                ],
                'exam' => [
                    'id' => $exam->id,
                    'exam_title' => $exam->exam_title,
                    'total_time' => $exam->total_time,
                    'course' => [
                        'id' => $course->id,
                        'name' => $course->name,
                        'code' => $course->code,
                    ],
                    'category' => [
                        'name' => 'Topic Practice',
                        'slug' => 'practice',
                    ],
                ],
                'questions' => $questions->map(function ($question, $index) {

                    return [
                        'id' => $question->id,
                        'order_number' => $question->order_number ?? ($index + 1),
                        'points' => $question->points ?? 1,
                        'question' => [
                            'id' => $question->id,
                            'question_text' => $question->question_text,
                            'question_type' => $question->question_type,
                            // Answer and explanation are returned only after submission.
                            'topic' => $question->topic ? [
                                'id' => $question->topic->id,
                                'topic_name' => $question->topic->topic_name,
                            ] : null,
                            'passage' => $question->passage ? [
                                'id' => $question->passage->id,
                                'title' => $question->passage->title,
                                'content' => $question->passage->content,
                            ] : null,
                            'options' => $question->options->map(function ($option) {
                                $data = [
                                    'id' => $option->id,
                                    'option_text' => $option->option_text,
                                ];
                                return $data;
                            }),
                        ],
                    ];
                })->values(),
                'limit_info' => $accessQuestionIds !== null
                    ? ExamAccessService::limitInfo($decision, $accessQuestionIds, $questionIds->count())
                    : [
                        'question_limit' => -1,
                        'total_questions' => $questionIds->count(),
                        'showing_questions' => $questions->count(),
                        'has_limit' => false,
                        'message' => 'Practice mode — '.$questionIds->count().' questions from this course.',
                    ],
            ], 'Practice attempt started');

        } catch (\Illuminate\Database\QueryException $e) {
            Log::error('Practice start database error: '.$e->getMessage(), ['course_id' => $courseId]);

            return $this->serverErrorResponse('A database error occurred while starting practice. Please try again.');
        } catch (\Throwable $e) {
            Log::error('Practice start failed: '.$e->getMessage(), ['course_id' => $courseId]);

            return $this->serverErrorResponse('Failed to start practice. Please try again later.');
        }
    }
    /**
     * Start a private, targeted practice exam using question IDs returned by
     * the authenticated student's own difficulty report.
     *
     * POST /practice/questions/start
     */
    public function startSelectedQuestions(Request $request): JsonResponse
    {
        $data = $request->validate([
            'level' => ['required', 'in:Easy,Medium,Difficult'],
            'question_ids' => ['required', 'array', 'min:1', 'max:60'],
            'question_ids.*' => ['required', 'integer', 'distinct', 'exists:questions,id'],
        ]);

        $user = $request->user();
        $report = app(\App\Services\StudentDifficultyInsightService::class)->studentReport((int) $user->id);
        $level = $data['level'];
        $allowedIds = $level === 'Easy'
            ? collect($report['easy_missed']['question_ids'] ?? [])
            : collect($report['level_question_ids'][$level] ?? []);
        $requestedIds = collect($data['question_ids'])->map(fn ($id) => (int) $id)->unique()->values();

        if ($requestedIds->isEmpty() || $requestedIds->diff($allowedIds)->isNotEmpty()) {
            return $this->errorResponse('These questions are not available in your personal difficulty practice set.', 422);
        }

        $questions = Question::query()
            ->whereIn('id', $requestedIds)
            ->where('approved', true)
            ->whereHas('options')
            ->with('options')
            ->get();

        if ($questions->count() !== $requestedIds->count()) {
            return $this->errorResponse('Some questions are no longer available for practice.', 422);
        }

        try {
            $courseIds = $questions->pluck('course_id')->filter()->unique()->values();
            $courseId = $courseIds->count() === 1 ? (int) $courseIds->first() : null;
            $category = ExamCategory::firstOrCreate(
                ['slug' => 'practice'],
                ['name' => 'Targeted Practice', 'description' => 'Private student-targeted practice sets']
            );

            $exam = DB::transaction(function () use ($user, $questions, $courseId, $category, $level) {
                $exam = Exam::create([
                    'exam_title' => $level.' Difficulty Practice',
                    'description' => 'Personal practice set generated from your difficulty insights.',
                    'course_id' => $courseId,
                    'department_id' => $user->department_id,
                    'category_id' => $category->id,
                    'total_time' => max(10, (int) ceil($questions->count() * 2)),
                    'created_by' => $user->id,
                    'is_active' => true,
                    'is_premium' => false,
                ]);

                $sync = $questions->values()->mapWithKeys(fn ($question, $index) => [
                    $question->id => ['order_number' => $index + 1, 'points' => 1],
                ])->all();
                $exam->questions()->sync($sync);

                return $exam;
            });

            return $this->successResponse([
                'exam_id' => $exam->id,
                'question_count' => $questions->count(),
                'level' => $level,
                'url' => '/student/exam/'.$exam->id.'/study',
            ], 'Targeted practice set created');
        } catch (\Throwable $e) {
            Log::error('Targeted difficulty practice creation failed: '.$e->getMessage(), [
                'student_id' => $user->id,
                'level' => $level,
            ]);
            return $this->serverErrorResponse('Your practice set could not be created. Please try again.');
        }
    }

    /**
     * Create a private practice exam containing only eligible questions the
     * authenticated student has never answered.
     *
     * POST /practice/course/{courseId}/new/start
     */
    public function startNewQuestionsForCourse(Request $request, int $courseId): JsonResponse
    {
        $user = $request->user();
        if (! $user || ! $user->department_id) {
            return $this->forbiddenResponse('A department must be assigned before starting practice.');
        }

        $course = Course::query()->whereKey($courseId)->first();
        if (! $course) return $this->notFoundResponse('Course not found');

        try {
            $scope = app(\\App\\Services\\StudentDepartmentQuestionBankScope::class);
            $courseColumn = $scope->curriculumColumnExpression('course_id');
            $eligibleIds = $scope->eligibleForPractice((int) $user->department_id)
                ->whereRaw($courseColumn.' = ?', [$courseId])
                ->distinct()->pluck('q.id')->map(fn ($id) => (int) $id)->values();

            $answeredIds = app(\\App\\Services\\StudentMasteryInsightService::class)
                ->latestAnswersForStudent((int) $user->id)
                ->pluck('question_id')->map(fn ($id) => (int) $id)->all();
            $newIds = $eligibleIds->diff($answeredIds)->values();

            $questions = Question::query()
                ->whereIn('id', $newIds)
                ->where('approved', true)
                ->whereNull('deleted_at')
                ->whereHas('options')
                ->orderBy('id')
                ->limit(10)
                ->get();

            if ($questions->isEmpty()) {
                return $this->successResponse([
                    'available' => 0,
                    'url' => null,
                    'message' => 'You have answered all currently eligible questions in this course.',
                ], 'No new questions');
            }

            $category = ExamCategory::firstOrCreate(
                ['slug' => 'practice'],
                ['name' => 'Topic Practice', 'description' => 'Private new-question practice exams']
            );

            $exam = DB::transaction(function () use ($user, $course, $courseId, $category, $questions) {
                $exam = Exam::create([
                    'exam_title' => 'New questions: '.trim($course->name),
                    'description' => 'A private practice set of unanswered approved questions.',
                    'course_id' => $courseId,
                    'department_id' => (int) $user->department_id,
                    'category_id' => $category->id,
                    'total_time' => max(10, (int) ceil($questions->count() * 2)),
                    'created_by' => $user->id,
                    'is_active' => true,
                    'is_premium' => false,
                ]);
                $sync = $questions->values()->mapWithKeys(fn ($question, $index) => [
                    $question->id => ['order_number' => $index + 1, 'points' => 1],
                ])->all();
                $exam->questions()->sync($sync);
                return $exam;
            });

            return $this->successResponse([
                'available' => $questions->count(),
                'exam_id' => (int) $exam->id,
                'url' => '/student/exam/'.$exam->id.'/study',
            ], 'New-question practice exam created');
        } catch (\\Throwable $e) {
            Log::error('New-question course practice creation failed', [
                'student_id' => $user->id, 'course_id' => $courseId, 'error' => $e->getMessage(),
            ]);
            return $this->serverErrorResponse('Could not start new-question practice. Please try again.');
        }
    }

}
