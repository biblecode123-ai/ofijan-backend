<?php

namespace App\Http\Controllers\Api\V1\Exam;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Exam;
use App\Models\UserExamAttempt;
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
class QuizAttemptController extends BaseController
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
        $existingAttempt = UserExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $examId)
            ->first();

        if ($existingAttempt) {
            if ($existingAttempt->completed) {
                return response()->json([
                    'success' => false,
                    'message' => 'Quiz already attempted',
                    'error' => 'You can only attempt each quiz once.',
                    'data' => [
                        'attempted_at' => $existingAttempt->attempted_at,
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
                        'time_limit' => 1440, // 24 minutes in seconds
                        'time_remaining' => $existingAttempt->getRemainingTime(),
                        'total_questions' => $exam->questions()->count(),
                        'started_at' => $existingAttempt->attempted_at,
                    ]
                ]);
            }
        }

        // Create new attempt record
        try {
            DB::beginTransaction();

            // Create user exam attempt record (for single-attempt enforcement)
            $userAttempt = UserExamAttempt::create([
                'user_id' => $user->id,
                'exam_id' => $examId,
                'attempted_at' => now(),
                'completed' => false,
            ]);

            // Create exam attempt record (for detailed tracking)
            $examAttempt = ExamAttempt::create([
                'user_id' => $user->id,
                'exam_id' => $examId,
                'exam_mode_id' => 1, // quiz mode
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
                    'attempt_id' => $userAttempt->id,
                    'exam_attempt_id' => $examAttempt->id,
                    'exam_id' => $examId,
                    'exam_title' => $exam->exam_title,
                    'time_limit' => 1440, // 24 minutes in seconds
                    'time_remaining' => 1440,
                    'total_questions' => $exam->questions()->count(),
                    'started_at' => $userAttempt->attempted_at,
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

        // Get user's attempt record
        $userAttempt = UserExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $examId)
            ->first();

        if (!$userAttempt) {
            return response()->json([
                'success' => false,
                'message' => 'No active attempt found',
                'error' => 'Please start the quiz first.',
            ], 404);
        }

        if ($userAttempt->completed) {
            return response()->json([
                'success' => false,
                'message' => 'Quiz already submitted',
                'error' => 'You have already completed this quiz.',
            ], 403);
        }

        // Check time limit
        $timeExpired = $userAttempt->hasTimeExpired();
        $timeTaken = $userAttempt->getTimeElapsed();
        $remainingTime = $userAttempt->getRemainingTime();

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

            // Update user attempt record
            $userAttempt->markCompleted();

            // Update exam attempt record
            $examAttempt = ExamAttempt::where('user_id', $user->id)
                ->where('exam_id', $examId)
                ->where('status', 'in_progress')
                ->first();

            if ($examAttempt) {
                $examAttempt->update([
                    'end_time' => now(),
                    'score' => $scorePercentage,
                    'status' => 'completed',
                    'correct_answers' => $correctAnswers,
                    'wrong_answers' => $incorrectAnswers,
                    'time_taken' => $timeTaken,
                    'time_expired' => $timeExpired,
                ]);
            }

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

        $userAttempt = UserExamAttempt::where('user_id', $user->id)
            ->where('exam_id', $examId)
            ->first();

        if (!$userAttempt) {
            return response()->json([
                'success' => false,
                'message' => 'No active attempt',
            ], 404);
        }

        if ($userAttempt->completed) {
            return response()->json([
                'success' => false,
                'message' => 'Quiz already completed',
            ], 403);
        }

        $remainingTime = $userAttempt->getRemainingTime();
        $expired = $userAttempt->hasTimeExpired();

        // Auto-submit if time expired
        if ($expired && !$userAttempt->completed) {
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
        // Submit with empty answers (will count as 0 score)
        return $this->submitAttempt(
            new Request(['answers' => []]),
            $examId
        );
    }

    /**
     * Check if answer is correct
     */
    private function checkAnswer($question, $userAnswer): bool
    {
        switch ($question->question_type) {
            case 'multiple_choice':
                $correctOption = $question->options->firstWhere('is_correct', true);
                return $correctOption && $correctOption->id == $userAnswer;
                
            case 'true_false':
                return strtolower($userAnswer) === strtolower($question->correct_answer);
                
            case 'essay':
                // Essays require manual grading
                return false;
                
            default:
                return false;
        }
    }

    /**
     * Update leaderboard for all time periods
     */
    private function updateLeaderboard(int $userId, int $points, int $correct, int $incorrect): void
    {
        $today = today();
        
        // Daily leaderboard
        $this->updatePeriodLeaderboard($userId, $points, $correct, $incorrect, 'daily', $today, $today);
        
        // Weekly leaderboard
        $weekStart = $today->copy()->startOfWeek();
        $weekEnd = $today->copy()->endOfWeek();
        $this->updatePeriodLeaderboard($userId, $points, $correct, $incorrect, 'weekly', $weekStart, $weekEnd);
        
        // Monthly leaderboard
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();
        $this->updatePeriodLeaderboard($userId, $points, $correct, $incorrect, 'monthly', $monthStart, $monthEnd);
    }

    /**
     * Update leaderboard for a specific period
     */
    private function updatePeriodLeaderboard(int $userId, int $points, int $correct, int $incorrect, string $periodType, $startDate, $endDate): void
    {
        $leaderboard = QuizLeaderboard::firstOrCreate(
            [
                'user_id' => $userId,
                'period_type' => $periodType,
                'period_start' => $startDate,
            ],
            [
                'period_end' => $endDate,
                'total_points' => 0,
                'correct_answers' => 0,
                'incorrect_answers' => 0,
                'quizzes_attempted' => 0,
                'accuracy_rate' => 0,
            ]
        );

        $leaderboard->addPoints($points, $correct, $incorrect);

        // Recalculate ranks for this period
        QuizLeaderboard::recalculateRanks($periodType, $startDate);
    }

    /**
     * Get user's quiz history
     */
    public function getUserHistory(): JsonResponse
    {
        $user = Auth::user();

        $attempts = UserExamAttempt::with('exam')
            ->where('user_id', $user->id)
            ->where('completed', true)
            ->orderBy('completed_at', 'desc')
            ->get()
            ->map(function ($attempt) {
                return [
                    'exam_id' => $attempt->exam_id,
                    'exam_title' => $attempt->exam->exam_title,
                    'category' => $attempt->exam->category->name,
                    'attempted_at' => $attempt->attempted_at,
                    'completed_at' => $attempt->completed_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $attempts,
        ]);
    }
}
