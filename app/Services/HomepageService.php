<?php

namespace App\Services;

use App\Http\Resources\ExamCategoryResource;
use App\Http\Resources\ScholarshipResource;
use App\Http\Resources\StudentTestimonialResource;
use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Post;
use App\Models\Scholarship;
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
        return Cache::remember('api_homepage_bundle', 60, function () {
            return [
                'stats' => $this->platformStats->getStats(),
                'categories' => $this->getCategories(),
                'exams' => $this->getPublicExams(),
                'posts' => $this->getFeaturedPosts(),
                'scholarships' => $this->getActiveScholarships(),
                'testimonials' => $this->getPublishedTestimonials(),
                'departments' => $this->getDepartments(),
            ];
        });
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getCategories(): array
    {
        $categories = ExamCategory::query()
            ->whereNotIn('slug', ['quiz', 'realexam', 'real-exam', 'daily-quiz'])
            ->whereHas('exams', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->withCount(['exams', 'exams as active_exams' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderByDesc('exams_count')
            ->limit(12)
            ->get();

        $questionCounts = Cache::remember('category_question_counts', 300, function () {
            return DB::table('exam_questions')
                ->join('exams', 'exam_questions.exam_id', '=', 'exams.id')
                ->whereNull('exams.deleted_at')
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
            ->with(['category:id,name,slug'])
            ->withCount(['questions', 'questionsLegacy'])
            ->whereHas('category', function ($q) {
                $q->whereNotIn('slug', ['quiz', 'daily-quiz']);
            })
            ->whereNull('deleted_at')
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
                ] : null,
                'category_name' => $exam->category?->name,
                'question_count' => $exam->total_questions_count,
                'total_questions' => $exam->total_questions_count,
                'total_questions_count' => $exam->total_questions_count,
                'has_gaming_mode' => $exam->category && $exam->category->slug === 'quiz',
                'is_premium' => false,
                'created_at' => $exam->created_at,
            ];
        })->values()->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getFeaturedPosts(): array
    {
        $posts = Post::query()
            ->with(['author:id,name,avatar'])
            ->published()
            ->featured()
            ->orderByDesc('published_at')
            ->limit(6)
            ->get();

        return $posts->map(function (Post $post) {
            return [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'excerpt' => $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags((string) $post->body), 160),
                'featured_image' => $post->featured_image,
                'published_at' => $post->published_at,
                'author' => $post->author?->name,
            ];
        })->values()->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getActiveScholarships(): array
    {
        $scholarships = Scholarship::query()
            ->with(['scholarshipType'])
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return ScholarshipResource::collection($scholarships)->resolve();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getPublishedTestimonials(): array
    {
        $testimonials = StudentTestimonial::query()
            ->with(['student:id,name,avatar'])
            ->approved()
            ->orderByDesc('is_featured')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return StudentTestimonialResource::collection($testimonials)->resolve();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getDepartments(): array
    {
        return Department::query()
            ->with(['college:id,name'])
            ->withCount('exams')
            ->orderBy('name')
            ->get()
            ->map(function (Department $dept) {
                return [
                    'id' => $dept->id,
                    'name' => $dept->name,
                    'college_id' => $dept->college_id,
                    'college' => $dept->college ? ['id' => $dept->college->id, 'name' => $dept->college->name] : null,
                    'exams_count' => $dept->exams_count,
                ];
            })
            ->values()
            ->all();
    }
}
