<?php

namespace App\Services;

use App\Http\Resources\ExamCategoryResource;
use App\Http\Resources\StudentTestimonialResource;
use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\StudentTestimonial;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Builds the public homepage payload in one cached query batch
 * (replaces six separate API calls from the Next.js frontend).
 */
class HomepageService
{
    private PlatformStatsService $platformStats;

    public function __construct(PlatformStatsService $platformStats)
    {
        $this->platformStats = $platformStats;
    }

    public function getBundle(): array
    {
        return Cache::remember(StudentTestimonial::HOMEPAGE_CACHE_KEY, 60, function () {
            return [
                'stats' => $this->platformStats->getStats(),
                'categories' => $this->getCategories(),
                'exams' => $this->getPublicExams(),
                'most_attempted_exams' => $this->getMostAttemptedExams(),
                'testimonials' => $this->getPublishedTestimonials(),
                'departments' => $this->getDepartments(),
            ];
        });
    }

    /**
     * Top exams by real completed-attempt count for the "Most Attempted"
     * homepage section. Attempts are counted from exam_attempts (completed
     * only, soft-delete aware), so the ranking reflects what students actually
     * attempt — never the API's newest-first order.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMostAttemptedExams(int $limit = 5): array
    {
        $limit = max(1, min(20, $limit));

        return Cache::remember('homepage_most_attempted_exams_v1_' . $limit, 60, function () use ($limit) {
            return $this->buildMostAttemptedExams($limit);
        });
    }

    /** @return array<int, array<string, mixed>> */
    private function buildMostAttemptedExams(int $limit): array
    {
        // Filter + rank in PHP after the aggregate so the query never depends
        // on HAVING against a withCount alias (fragile across MySQL modes).
        // A few hundred active exams max — negligible cost.
        $exams = Exam::query()
            ->with(['category:id,name,slug,time_limit_minutes,time_limit_unit_seconds'])
            ->withCount('questions')
            ->whereHas('category', function ($query) {
                $query->whereNotIn('slug', ['realexam', 'real-exam']);
            })
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('audience')->orWhereIn('audience', ['public', 'premium']);
            })
            ->where(function ($query) {
                $query->whereNull('password')->orWhere('password', '');
            })
            ->withCount(['examAttempts as attempts_count' => function ($query) {
                $query->where('status', 'completed')
                    ->whereNull('deleted_at');
            }])
            ->orderByDesc('created_at')
            ->limit(300)
            ->get()
            ->filter(fn (Exam $exam) => $exam->attempts_count > 0)
            ->sortByDesc('attempts_count')
            ->take($limit)
            ->values();

        return $exams->map(function (Exam $exam) {
            return [
                'id' => $exam->id,
                'name' => $exam->exam_title,
                'exam_title' => $exam->exam_title,
                'total_time' => $exam->total_time,
                'duration' => $exam->total_time,
                'category' => $exam->category ? [
                    'id' => $exam->category->id,
                    'name' => $exam->category->name,
                    'category_name' => $exam->category->name,
                    'slug' => $exam->category->slug,
                    'time_limit_minutes' => $exam->category->time_limit_minutes,
                    'time_limit_unit_seconds' => (bool) $exam->category->time_limit_unit_seconds,
                ] : null,
                'category_name' => $exam->category?->name,
                'attempt_count' => $exam->attempts_count,
                'question_count' => $exam->questions_count,
                'total_questions' => $exam->questions_count,
                'is_premium' => (bool) $exam->is_premium,
                'audience' => $exam->audience ?? 'public',
            ];
        })->values()->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getCategories(): array
    {
        $categories = ExamCategory::query()
            ->whereNotIn('slug', ['realexam', 'real-exam'])
            ->whereHas('exams', function ($query) {
                $query->whereNull('deleted_at')
                    ->where('is_active', true);
            })
            ->withCount([
                'exams as exams_count' => function ($query) {
                    $query->whereNull('deleted_at')
                        ->where('is_active', true);
                },
                'exams as active_exams' => function ($query) {
                    $query->whereNull('deleted_at')
                        ->where('is_active', true);
                },
            ])
            ->orderByDesc('exams_count')
            ->limit(12)
            ->get();

        $questionCounts = Cache::remember('category_question_counts', 300, function () {
            return DB::table('exam_questions')
                ->join('exams', 'exam_questions.exam_id', '=', 'exams.id')
                ->whereNull('exams.deleted_at')
                ->where('exams.is_active', true)
                ->select('exams.category_id', DB::raw('count(DISTINCT exam_questions.question_id) as total'))
                ->groupBy('exams.category_id')
                ->pluck('total', 'exams.category_id');
        });

        $categories->each(function ($category) use ($questionCounts) {
            $category->exam_count = $category->exams_count;
            $category->question_count = $questionCounts[$category->id] ?? 0;
            $category->total_questions = $category->question_count;
        });

        return ExamCategoryResource::collection($categories)->resolve();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getPublicExams(): array
    {
        $exams = Exam::query()
            ->with(['category:id,name,slug,time_limit_minutes,time_limit_unit_seconds'])
            ->withCount('questions')
            ->whereHas('category', function ($query) {
                $query->whereNotIn('slug', ['realexam', 'real-exam']);
            })
            ->whereNull('deleted_at')
            ->where('is_active', true)
            // Only guest-visible audiences belong in the public homepage feed.
            ->where(function ($query) {
                $query->whereNull('audience')->orWhereIn('audience', ['public', 'premium']);
            })
            ->where(function ($query) {
                $query->whereNull('password')->orWhere('password', '');
            })
            ->orderByDesc('created_at')
            ->limit(100)
            ->get();

        return $exams->map(function (Exam $exam) {
            return [
                'id' => $exam->id,
                'name' => $exam->exam_title,
                'exam_title' => $exam->exam_title,
                'total_time' => $exam->total_time,
                'duration' => $exam->total_time,
                'category' => $exam->category ? [
                    'id' => $exam->category->id,
                    'name' => $exam->category->name,
                    'category_name' => $exam->category->name,
                    'slug' => $exam->category->slug,
                    'time_limit_minutes' => $exam->category->time_limit_minutes,
                    'time_limit_unit_seconds' => (bool) $exam->category->time_limit_unit_seconds,
                ] : null,
                'category_name' => $exam->category?->name,
                'question_count' => $exam->questions_count,
                'total_questions' => $exam->questions_count,
                'total_questions_count' => $exam->questions_count,
                'has_gaming_mode' => $exam->category && $exam->category->slug === 'quiz',
                'is_premium' => (bool) $exam->is_premium,
                'audience' => $exam->audience ?? 'public',
                'created_at' => $exam->created_at,
            ];
        })->values()->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getPublishedTestimonials(): array
    {
        // Approved only, featured first, then other approved reviews; Exit
        // Exam and GAT only; at most 3. Admins pick featured ones in the CMS.
        $testimonials = StudentTestimonial::homepageSelection();

        return StudentTestimonialResource::collection($testimonials)->resolve();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPublicDepartments(): array
    {
        return Cache::remember('homepage_public_departments_v1', 60, function () {
            return $this->buildPublicDepartments();
        });
    }

    /** @return array<int, array<string, mixed>> */
    private function getDepartments(): array
    {
        return $this->getPublicDepartments();
    }

    /** @return array<int, array<string, mixed>> */
    private function buildPublicDepartments(): array
    {
        // The department directory feeds the homepage, Exit Exam hub and
        // dynamic department URLs. Its counts must match the public inventory
        // rules used by PlatformStatsService; a broad withCount('exams') also
        // counted inactive, scheduled, expired and assigned-only exams.
        $visibleExamCounts = $this->platformStats->getVisibleExamCountsByDepartment();

        return Department::query()
            ->with(['college:id,name'])
            ->orderBy('name')
            ->get()
            ->map(function (Department $dept) use ($visibleExamCounts) {
                return [
                    'id' => $dept->id,
                    'name' => $dept->name,
                    'college_id' => $dept->college_id,
                    'college' => $dept->college ? ['id' => $dept->college->id, 'name' => $dept->college->name] : null,
                    'exam_category_id' => $dept->exam_category_id,
                    'category_id' => $dept->exam_category_id,
                    'exams_count' => $visibleExamCounts[$dept->id] ?? 0,
                ];
            })
            ->values()
            ->all();
    }
}
