<?php

namespace App\Providers;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Leaderboard;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class CacheServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->registerCacheMacros();
    }

    /**
     * Register custom cache macros for reusable caching logic.
     */
    protected function registerCacheMacros(): void
    {
        $env = config('app.env', 'production');
        $prefix = 'ofijan_'.$env.'_';

        // Cache macro for exam listings with relationships
        Cache::macro('rememberExams', function ($categoryId = null, $type = null, $limit = 15, $ttl = 3600) use ($prefix) {
            $cacheKey = $prefix.'exams:'.($categoryId ?? 'all').':'.($type ?? 'all');

            return Cache::remember($cacheKey, $ttl, function () use ($categoryId, $type, $limit) {
                $query = Exam::with(['category', 'creator']);

                if ($categoryId) {
                    $query->where('category_id', $categoryId);
                }

                if ($type) {
                    $query->where('exam_type', $type);
                }

                return $query->orderBy('created_at', 'desc')
                    ->limit($limit)
                    ->get();
            });
        });

        // Cache macro for leaderboard data
        Cache::macro('rememberLeaderboard', function ($type = 'all_time', $limit = 100, $ttl = 1800) use ($prefix) {
            $cacheKey = $prefix."leaderboard:{$type}:{$limit}";

            return Cache::remember($cacheKey, $ttl, function () use ($type, $limit) {
                return Leaderboard::with(['student', 'exam'])
                    ->where('leaderboard_type', $type)
                    ->orderBy('score', 'desc')
                    ->orderBy('time_taken', 'asc')
                    ->limit($limit)
                    ->get();
            });
        });

        // Cache macro for dashboard statistics
        Cache::macro('rememberDashboardStats', function ($ttl = 600) use ($prefix) {
            return Cache::remember($prefix.'dashboard:stats', $ttl, function () {
                return [
                    'total_users' => User::count(),
                    'total_questions' => Question::count(),
                    'total_exams' => Exam::count(),
                    'total_categories' => ExamCategory::count(),
                    'active_students' => User::where('role', 'student')->count(),
                    'active_questions' => Question::where('approved', true)->count(),
                    'pending_questions' => Question::where('approved', false)->count(),
                ];
            });
        });

        // Cache macro for exam with questions (expensive query)
        Cache::macro('rememberExamWithQuestions', function ($examId, $ttl = 1800) use ($prefix) {
            $cacheKey = $prefix."exam:{$examId}:with_questions";

            return Cache::remember($cacheKey, $ttl, function () use ($examId) {
                return Exam::with([
                    'category',
                    'creator',
                    'examQuestions.question',
                    'examQuestions.question.questionOptions',
                ])->find($examId);
            });
        });

        // Invalidate cache when data changes
        Cache::macro('invalidateExamCache', function ($examId = null) use ($prefix) {
            // Clear all exam-related caches
            Cache::forget($prefix.'dashboard:stats');

            if ($examId) {
                Cache::forget($prefix."exam:{$examId}:with_questions");
            }

            // Clear exam listing caches
            Cache::forget($prefix.'exams:all:all');
            Cache::forget($prefix.'exams:1:all'); // Clear common category IDs
            Cache::forget($prefix.'exams:all:normal');
            Cache::forget($prefix.'exams:all:gaming');
        });

        Cache::macro('invalidateLeaderboardCache', function ($type = null) use ($prefix) {
            $types = $type ? [$type] : ['daily', 'weekly', 'monthly', 'all_time', 'exam_specific'];

            foreach ($types as $lbType) {
                foreach ([10, 50, 100] as $limit) {
                    Cache::forget($prefix."leaderboard:{$lbType}:{$limit}");
                }
            }
        });
    }
}
