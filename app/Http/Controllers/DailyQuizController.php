<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\ApiResponseTrait;
use App\Models\DailyQuiz;
use App\Models\DailyQuizAnswer;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DailyQuizController extends Controller
{
    use ApiResponseTrait;

    /**
     * Get statistics for daily quizzes (admin).
     */
    public function getStatistics()
    {
        try {
            $totalQuizzes = DailyQuiz::count();
            $quizzesToday = DailyQuiz::whereDate('quiz_date', Carbon::today())->count();
            
            // Average participation
            $avgParticipation = DailyQuizAnswer::select('daily_quiz_id', DB::raw('count(distinct student_id) as student_count'))
                ->groupBy('daily_quiz_id')
                ->get()
                ->avg('student_count') ?? 0;

            // Success rate
            $totalAnswers = DailyQuizAnswer::count();
            $correctAnswers = DailyQuizAnswer::where('is_correct', true)->count();
            $successRate = $totalAnswers > 0 ? round(($correctAnswers / $totalAnswers) * 100, 2) : 0;

            return $this->successResponse([
                'total_quizzes' => $totalQuizzes,
                'quizzes_today' => $quizzesToday,
                'avg_participation' => round($avgParticipation, 2),
                'success_rate' => $successRate,
            ], 'Daily quiz statistics retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to load quiz statistics', $e, 'DailyQuizController::getStatistics');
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
                ->get();

            return $this->successResponse($quizzes, 'Today\'s quizzes retrieved successfully');
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to load today\'s quizzes', $e, 'DailyQuizController::getTodayQuizzes');
        }
    }
}
