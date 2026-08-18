<?php

namespace App\Http\Controllers\Api\V1\Quiz;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Streak;
use App\Models\StreakMilestone;
use App\Services\EntitlementService;
use App\Services\Quiz\QuizService;
use Illuminate\Http\Request;

/**
 * Student-facing Quiz API.
 *
 * Quiz is an Exam Category ('quiz'); the controller adds the quiz-specific
 * availability/league/XP surface on top of the existing exam system. Every
 * correctness/scoring decision lives server-side in QuizService.
 */
class QuizController extends BaseController
{
    public function __construct(private QuizService $quiz)
    {
    }

    /**
     * List quiz-category exams visible to the user, with availability status
     * and the user's attempt state. Supports ?status=upcoming|active|expired.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $status = $request->query('status');

        $query = Exam::with('category', 'league')
            ->withCount('questions')
            ->whereHas('category', fn ($q) => $q->where('slug', ExamCategory::QUIZ_SLUG))
            ->where('is_active', true);

        EntitlementService::applyAudienceFilter($query, $user);

        $quizzes = $query->orderByDesc('active_from')->paginate((int) $request->get('per_page', 20));

        $quizzes->getCollection()->transform(function (Exam $exam) use ($user) {
            $availability = $this->quiz->availabilityStatus($exam);
            $myAttempt = $user ? $exam->getUserAttempt($user->id) : null;

            return [
                'id' => $exam->id,
                'exam_title' => $exam->exam_title,
                'description' => $exam->description,
                'total_time' => (int) $exam->total_time,
                'questions_count' => (int) $exam->questions_count,
                'active_from' => $exam->active_from,
                'active_until' => $exam->active_until,
                'availability' => $availability,
                'league' => $exam->league ? ['id' => $exam->league->id, 'name' => $exam->league->name] : null,
                'my_attempt' => $myAttempt ? [
                    'id' => $myAttempt->id,
                    'status' => $myAttempt->status,
                    'score' => $myAttempt->score,
                ] : null,
            ];
        });

        return response()->json(['success' => true, 'data' => $quizzes]);
    }

    /** Quiz details including availability and the user's attempt state. */
    public function show(Request $request, $id)
    {
        $exam = Exam::with('category', 'league')->withCount('questions')->findOrFail($id);

        if (! $exam->isQuiz()) {
            return response()->json(['success' => false, 'message' => 'Not a Quiz.'], 422);
        }

        $user = $request->user();
        $myAttempt = $user ? $exam->getUserAttempt($user->id) : null;

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $exam->id,
                'exam_title' => $exam->exam_title,
                'description' => $exam->description,
                'total_time' => (int) $exam->total_time,
                'questions_count' => (int) $exam->questions_count,
                'active_from' => $exam->active_from,
                'active_until' => $exam->active_until,
                'availability' => $this->quiz->availabilityStatus($exam),
                'league' => $exam->league ? ['id' => $exam->league->id, 'name' => $exam->league->name] : null,
                'my_attempt' => $myAttempt ? [
                    'id' => $myAttempt->id,
                    'status' => $myAttempt->status,
                    'score' => $myAttempt->score,
                ] : null,
            ],
        ]);
    }

    /**
     * Start (or resume) a quiz. Server validates the availability window,
     * entitlement and attempt rules before creating the attempt.
     */
    public function start(Request $request, $id)
    {
        $exam = Exam::with('category')->findOrFail($id);

        $result = $this->quiz->start($request->user(), $exam);

        if (! $result['ok']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Cannot start this Quiz.',
                'error_code' => $result['code'] ?? null,
            ], 422);
        }

        return response()->json([
            'success' => true,
            'resumed' => $result['resumed'],
            'attempt' => $this->attemptPayload($result['attempt']),
            'questions' => $this->quiz->questionsPayload($exam),
        ]);
    }

    /** Resume a started attempt with the safe question payload. */
    public function attempt(Request $request, $attemptId)
    {
        $attempt = ExamAttempt::with('exam.category')->findOrFail($attemptId);

        if ($attempt->user_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        if (! in_array($attempt->status, ['started', 'in_progress'])) {
            return response()->json(['success' => false, 'message' => 'This attempt is not in progress.'], 422);
        }

        // Server-side enforcement: if the window has elapsed, finalize now.
        if ($attempt->hasTimeExpired()) {
            $result = $this->quiz->finalize($attempt, [], auto: true);

            return response()->json(['success' => true, 'data' => $result]);
        }

        return response()->json([
            'success' => true,
            'attempt' => $this->attemptPayload($attempt),
            'questions' => $this->quiz->questionsPayload($attempt->exam),
        ]);
    }

    /**
     * Submit answers (manual) or finalize an expired attempt. Manual and
     * automatic submission share the same QuizService::finalize pipeline.
     */
    public function submit(Request $request, $attemptId)
    {
        $request->validate([
            'answers' => 'nullable|array',
            'answers.*.question_id' => 'required|integer',
            'answers.*.selected_option_id' => 'nullable|integer',
            'answers.*.answer_text' => 'nullable|string',
        ]);

        $attempt = ExamAttempt::with('exam')->findOrFail($attemptId);

        if ($attempt->user_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        // Only active or already-completed attempts can be submitted. An
        // abandoned (or legacy-expired) attempt must not be resurrected and
        // graded.
        if (! in_array($attempt->status, ['started', 'in_progress', 'completed'])) {
            return response()->json(['success' => false, 'message' => 'This attempt cannot be submitted.'], 422);
        }

        $result = $this->quiz->finalize($attempt, $request->input('answers', []), auto: false);

        return response()->json(['success' => true, 'data' => $result]);
    }

    /** Full result for a completed attempt (XP, streak, league, ranks). */
    public function result(Request $request, $attemptId)
    {
        $attempt = ExamAttempt::with('exam')->findOrFail($attemptId);

        if ($attempt->user_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        if ($attempt->status !== 'completed') {
            return response()->json(['success' => false, 'message' => 'This attempt is not completed yet.'], 422);
        }

        return response()->json(['success' => true, 'data' => $this->quiz->buildResult($attempt)]);
    }

    public function myStreak(Request $request)
    {
        $streak = Streak::firstOrCreate(['user_id' => $request->user()->id]);

        // Smallest active milestone above the current streak — the next goal
        // the student can hit. Null when every milestone is already earned.
        $nextMilestone = StreakMilestone::where('is_active', true)
            ->where('required_days', '>', (int) $streak->current_streak)
            ->orderBy('required_days')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'current_streak' => (int) $streak->current_streak,
                'longest_streak' => (int) $streak->longest_streak,
                'last_active_date' => $streak->last_active_date ? $streak->last_active_date->toDateString() : null,
                'next_milestone' => $nextMilestone ? [
                    'day' => (int) $nextMilestone->required_days,
                    'bonus_xp' => (int) $nextMilestone->reward_xp,
                    'name' => $nextMilestone->name,
                ] : null,
            ],
        ]);
    }

    public function xpHistory(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $this->quiz->xpHistory($request->user()->id, (int) $request->get('limit', 50)),
        ]);
    }

    public function myXpRank(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_xp' => $this->quiz->totalXp($request->user()->id),
                'rank_all_time' => $this->quiz->generalRank($request->user()->id, 'all_time'),
                'rank_daily' => $this->quiz->generalRank($request->user()->id, 'daily'),
            ],
        ]);
    }

    /** General XP leaderboard (separate from League leaderboards). */
    public function xpLeaderboard(Request $request)
    {
        $period = $request->query('period', 'all_time');

        if (! in_array($period, QuizService::GENERAL_PERIODS, true)) {
            return response()->json(['success' => false, 'message' => 'Invalid period.'], 422);
        }

        return response()->json([
            'success' => true,
            'data' => $this->quiz->generalLeaderboard($period, (int) $request->get('limit', 50)),
        ]);
    }

    private function attemptPayload(ExamAttempt $attempt): array
    {
        return [
            'id' => $attempt->id,
            'exam_id' => $attempt->exam_id,
            'status' => $attempt->status,
            'start_time' => $attempt->start_time,
            'time_limit_seconds' => (int) ($attempt->exam->total_time ?? 1440),
            'remaining_seconds' => $attempt->getRemainingTime(),
            'total_questions' => (int) $attempt->total_questions,
        ];
    }
}
