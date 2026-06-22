<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\UserDailyAnalytics;
use App\Models\QuizLeaderboard;
use App\Models\SystemAnalytics;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Quiz Attempt Controller
 * 
 * Handles Daily Quiz category only (24-min time limit, single attempt, premium-only)
 * Other exam categories (Grade 6, 8, 12, COC, Exit, etc.) use regular exam system
 */
class QuizAttemptController extends Controller
{
    /**
     * Start a new Daily Quiz attempt
     * 
     * Rules enforced:
     * 1. User must be premium
     * 2. Exam must be in Daily Quiz category (or other quiz categories)
     * 3. User has not attempted before (single attempt only)
     * 4. Quiz has questions
     * 5. 24-minute time limit enforced
     */
    public function startAttempt(int $examId): JsonResponse
    {
        $user = Auth::user();
        
        // Check premium status
        if (!$user->isPremium()) {
            return response()->json([
                'success' => false,
                'message' => 'Premium subscription required',
                'error' => 'Daily Quiz is premium-only. Please upgrade your subscription.',
            ], 403);
        }

        // Get exam
        $exam = Exam::with('category')->find($examId);

        if (!$exam) {
            return response()->json([
                'success' => false,
                'message' => 'Quiz not found',
            ], 404);
        }

        // Verify exam is in Quiz category
        if (($exam->category->slug ?? '') !== 'quiz') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid quiz category',
                'error' => 'This endpoint is only for Quiz category exams.',
            ], 400);
        }

        // Check if quiz is premium-only
        if (!$exam->is_premium) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid quiz',
                'error' => 'This quiz is not available.',
            ], 400);
        }

        // Check if quiz has questions
        if ($exam->questions()->count() === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Quiz has no questions',
                'error' => 'This quiz is not ready yet.',
            ], 400);
        }

        // Check if user already attempted (single attempt rule)
        $existingAttempt = ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $examId)
            ->first();

        if ($existingAttempt) {
            if ($existingAttempt->status === 'completed') {
                return response()->json([
                    'success' => false,
                    'message' => 'Quiz already attempted',
                    'error' => 'You can only attempt each quiz once.',
                    'data' => [
                        'attempted_at' => $existingAttempt->start_time,
                        'completed' => true,
                    ]
                ], 403);
            } else {
                // Resume existing attempt
                return response()->json([
                    'success' => true,
                    'message' => 'Resuming quiz attempt',
                    'data' => [
                        'attempt_id' => $existingAttempt->id,
                        'exam_id' => $examId,
                        'exam_title' => $exam->exam_title,
                        'time_limit' => 1440,
                        'time_remaining' => $existingAttempt->getRemainingTime(),
                        'total_questions' => $exam->questions()->count(),
                        'started_at' => $existingAttempt->start_time,
                    ]
                ]);
            }
        }

        // Create new attempt record
        try {
            DB::beginTransaction();

            $examAttempt = ExamAttempt::create([
                'user_id' => $user->id,
                'exam_id' => $examId,
                'exam_mode_id' => 1,
                'start_time' => now(),
                'status' => 'in_progress',
                'total_questions' => $exam->questions()->count(),
            ]);

            // Track system analytics
            SystemAnalytics::incrementParticipants();
            SystemAnalytics::incrementAttempts(false);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Quiz attempt started',
                'data' => [
                    'attempt_id' => $examAttempt->id,
                    'exam_id' => $examId,
                    'exam_title' => $exam->exam_title,
                    'time_limit' => 1440,
                    'time_remaining' => 1440,
                    'total_questions' => $exam->questions()->count(),
                    'started_at' => $examAttempt->start_time,
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to start quiz',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Submit quiz answers
     * 
     * Rules enforced:
     * 1. Must have active attempt
     * 2. Time limit not exceeded (auto-submit if exceeded)
     * 3. Calculate score and points
     */
    public function submitAttempt(Request $request, int $examId): JsonResponse
    {
        $user = Auth::user();
        
        $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|integer',
            'answers.*.answer' => 'required',
        ]);

        // Get user's attempt record (single source: exam_attempts)
        $examAttempt = ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $examId)
            ->first();

        if (!$examAttempt) {
            return response()->json([
                'success' => false,
                'message' => 'No active attempt found',
                'error' => 'Please start the quiz first.',
            ], 404);
        }

        if ($examAttempt->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Quiz already submitted',
                'error' => 'You have already completed this quiz.',
            ], 403);
        }

        // Check time limit
        $timeExpired = $examAttempt->hasTimeExpired();
        $timeTaken = $examAttempt->getTimeElapsed();
        $remainingTime = $examAttempt->getRemainingTime();

        $exam = Exam::find($examId);
        $questions = $exam->questions()->with('options')->get();
        
        // Calculate score
        $correctAnswers = 0;
        $incorrectAnswers = 0;
        $totalQuestions = $questions->count();
        $processedAnswers = [];

        foreach ($request->answers as $answer) {
            $question = $questions->firstWhere('id', $answer['question_id']);
            
            if (!$question) {
                continue;
            }

            $isCorrect = $this->checkAnswer($question, $answer['answer']);
            
            if ($isCorrect) {
                $correctAnswers++;
            } else {
                $incorrectAnswers++;
            }

            $processedAnswers[] = [
                'question_id' => $question->id,
                'user_answer' => $answer['answer'],
                'is_correct' => $isCorrect,
            ];
        }

        // Calculate score percentage
        $scorePercentage = $totalQuestions > 0 
            ? ($correctAnswers / $totalQuestions) * 100 
            : 0;

        // Calculate points (10 points per quiz + 5 bonus for 90%+ score)
        $points = 10;
        if ($scorePercentage >= 90) {
            $points += 5;
        }

        // Calculate accuracy rate
        $accuracyRate = $totalQuestions > 0 
            ? ($correctAnswers / $totalQuestions) * 100 
            : 0;

        try {
            DB::beginTransaction();

            // Update exam attempt record
            $examAttempt->update([
                'end_time' => now(),
                'completed_at' => now(),
                'score' => $scorePercentage,
                'status' => 'completed',
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $incorrectAnswers,
                'time_taken' => $timeTaken,
                'time_expired' => $timeExpired,
            ]);

            // Record in user daily analytics
            UserDailyAnalytics::recordQuizAttempt(
                $user->id,
                $points,
                $correctAnswers,
                $incorrectAnswers,
                true
            );

            // Update leaderboard (daily, weekly, monthly)
            $this->updateLeaderboard($user->id, $points, $correctAnswers, $incorrectAnswers);

            // Update system analytics
            SystemAnalytics::incrementAttempts(true);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $timeExpired ? 'Quiz auto-submitted (time expired)' : 'Quiz submitted successfully',
                'data' => [
                    'score' => round($scorePercentage, 2),
                    'points_earned' => $points,
                    'correct_answers' => $correctAnswers,
                    'incorrect_answers' => $incorrectAnswers,
                    'total_questions' => $totalQuestions,
                    'accuracy_rate' => round($accuracyRate, 2) . '%',
                    'time_taken' => $timeTaken,
                    'time_expired' => $timeExpired,
                    'answers' => $processedAnswers,
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit quiz',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get quiz time remaining
     */
    public function getTimeRemaining(int $examId): JsonResponse
    {
        $user = Auth::user();

        $examAttempt = ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $examId)
            ->first();

        if (!$examAttempt) {
            return response()->json([
                'success' => false,
                'message' => 'No active attempt',
            ], 404);
        }

        if ($examAttempt->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Quiz already completed',
            ], 403);
        }

        $remainingTime = $examAttempt->getRemainingTime();
        $expired = $examAttempt->hasTimeExpired();

        // Auto-submit if time expired
        if ($expired) {
            return $this->autoSubmit($examId);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'time_remaining' => $remainingTime,
                'time_remaining_formatted' => sprintf('%02d:%02d', floor($remainingTime / 60), $remainingTime % 60),
                'total_time' => 1440,
                'expired' => $expired,
            ]
        ]);
    }

    /**
     * Auto-submit when time expires
     */
    private function autoSubmit(int $examId): JsonResponse
    {
        $user = Auth::user();
        
        $examAttempt = ExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $examId)
            ->where('status', '!=', 'completed')
            ->first();

        if (!$examAttempt) {
            return response()->json([
                'success' => false,
                'message' => 'No active attempt to auto-submit',
            ], 404);
        }

        $exam = Exam::find($examId);
        $questions = $exam->questions()->with('options')->get();
        $totalQuestions = $questions->count();
        $timeTaken = $examAttempt->getTimeElapsed();

        $examAttempt->update([
            'end_time' => now(),
            'completed_at' => now(),
            'score' => 0,
            'status' => 'completed',
            'correct_answers' => 0,
            'wrong_answers' => 0,
            'time_taken' => $timeTaken,
            'time_expired' => true,
        ]);

        UserDailyAnalytics::recordQuizAttempt($user->id, 0, 0, $totalQuestions, false);

        SystemAnalytics::incrementAttempts(true);

        return response()->json([
            'success' => true,
            'message' => 'Quiz auto-submitted (time expired)',
            'data' => [
                'score' => 0,
                'points_earned' => 0,
                'correct_answers' => 0,
                'incorrect_answers' => $totalQuestions,
                'total_questions' => $totalQuestions,
                'accuracy_rate' => '0%',
                'time_taken' => $timeTaken,
                'time_expired' => true,
                'answers' => [],
            ]
        ]);
    }

    /**
     * Check individual answer against question data
     */
    private function checkAnswer($question, $userAnswer): bool
    {
        $type = $question->question_type;
        
        if (in_array($type, ['multiple_choice', 'mcq'])) {
            // Check against options
            $correctOption = $question->options->firstWhere('is_correct', true);
            return $correctOption && (
                strtolower(trim((string)$userAnswer)) === strtolower(trim((string)$correctOption->option_text)) ||
                (isset($correctOption->option_label) && strtolower(trim((string)$userAnswer)) === strtolower(trim($correctOption->option_label)))
            );
        }

        if (in_array($type, ['true_false', 'blank', 'essay'])) {
            // Check against questions.answer
            return strtolower(trim((string)$userAnswer)) === strtolower(trim((string)$question->answer));
        }

        return false;
    }

    /**
     * Update leaderboard for daily, weekly, monthly periods
     */
    private function updateLeaderboard(int $userId, int $points, int $correct, int $incorrect): void
    {
        $periods = [
            ['daily', now()->startOfDay(), now()->endOfDay()],
            ['weekly', now()->startOfWeek(), now()->endOfWeek()],
            ['monthly', now()->startOfMonth(), now()->endOfMonth()],
        ];

        foreach ($periods as [$type, $start, $end]) {
            $leaderboard = QuizLeaderboard::firstOrCreate([
                'user_id' => $userId,
                'period_type' => $type,
                'period_start' => $start,
            ], [
                'period_end' => $end,
                'total_points' => 0,
                'correct_answers' => 0,
                'incorrect_answers' => 0,
                'quizzes_attempted' => 0,
                'accuracy_rate' => 0,
            ]);

            $leaderboard->addPoints($points, $correct, $incorrect);
        }

        QuizLeaderboard::recalculateRanks('daily', now()->startOfDay());
        QuizLeaderboard::recalculateRanks('weekly', now()->startOfWeek());
        QuizLeaderboard::recalculateRanks('monthly', now()->startOfMonth());
    }

    /**
     * Get user's quiz history
     */
    public function history(): JsonResponse
    {
        $user = Auth::user();

        $attempts = ExamAttempt::with('exam')
            ->where('user_id', $user->id)
            ->whereHas('exam.category', function ($q) {
                $q->where('slug', 'quiz');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $attempts->map(function ($attempt) {
                return [
                    'id' => $attempt->id,
                    'exam_id' => $attempt->exam_id,
                    'exam_title' => $attempt->exam->exam_title ?? 'Unknown',
                    'score' => $attempt->score,
                    'correct_answers' => $attempt->correct_answers,
                    'wrong_answers' => $attempt->wrong_answers,
                    'status' => $attempt->status,
                    'time_taken' => $attempt->time_taken,
                    'started_at' => $attempt->start_time,
                    'completed_at' => $attempt->completed_at,
                ];
            }),
            'meta' => [
                'current_page' => $attempts->currentPage(),
                'last_page' => $attempts->lastPage(),
                'total' => $attempts->total(),
            ],
        ]);
    }
}
