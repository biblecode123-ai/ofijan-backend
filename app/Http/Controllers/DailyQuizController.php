<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\ApiResponseTrait;
use App\Models\DailyQuiz;
use App\Models\DailyQuizAnswer;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DailyQuizController extends Controller
{
    use ApiResponseTrait;
    
    /**
     * Display a listing of the daily quizzes.
     */
    public function index()
    {
        try {
            $quizzes = DailyQuiz::with(['category', 'topic', 'creator'])
                ->orderBy('quiz_date', 'desc')
                ->paginate(10);

            return $this->successResponse($quizzes, 'Daily quizzes retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to load daily quizzes', $e, 'DailyQuizController::index');
        }
    }

    /**
     * Get statistics for daily quizzes (admin).
     */
    public function getStatistics()
    {
        try {
            // Check if tables exist
            if (!Schema::hasTable('daily_quizzes')) {
                return $this->successResponse([
                    'total_quizzes' => 0,
                    'quizzes_today' => 0,
                    'avg_participation' => 0,
                    'success_rate' => 0,
                ], 'Daily quiz statistics retrieved successfully (no data yet)');
            }

            $totalQuizzes = DailyQuiz::count();
            $quizzesToday = DailyQuiz::whereDate('quiz_date', Carbon::today())->count();
            
            // Average participation - check if answers table exists
            $avgParticipation = 0;
            if (Schema::hasTable('daily_quiz_answers')) {
                $avgParticipation = DailyQuizAnswer::select('daily_quiz_id', DB::raw('count(distinct student_id) as student_count'))
                    ->groupBy('daily_quiz_id')
                    ->get()
                    ->avg('student_count') ?? 0;
            }

            // Success rate
            $successRate = 0;
            if (Schema::hasTable('daily_quiz_answers')) {
                $totalAnswers = DailyQuizAnswer::count();
                $correctAnswers = DailyQuizAnswer::where('is_correct', true)->count();
                $successRate = $totalAnswers > 0 ? round(($correctAnswers / $totalAnswers) * 100, 2) : 0;
            }

            return $this->successResponse([
                'total_quizzes' => $totalQuizzes,
                'quizzes_today' => $quizzesToday,
                'avg_participation' => round($avgParticipation, 2),
                'success_rate' => $successRate,
            ], 'Daily quiz statistics retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('DailyQuizController::getStatistics error: ' . $e->getMessage());
            return $this->successResponse([
                'total_quizzes' => 0,
                'quizzes_today' => 0,
                'avg_participation' => 0,
                'success_rate' => 0,
            ], 'Daily quiz statistics unavailable');
        }
    }

    /**
     * Get today's quizzes.
     */
    public function getTodayQuizzes()
    {
        try {
            $quizzes = DailyQuiz::with(['category', 'topic', 'creator'])
                ->whereDate('quiz_date', Carbon::today())
                ->paginate(10);

            return $this->successResponse($quizzes, 'Today\'s quizzes retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to load today\'s quizzes', $e, 'DailyQuizController::getTodayQuizzes');
        }
    }
}
