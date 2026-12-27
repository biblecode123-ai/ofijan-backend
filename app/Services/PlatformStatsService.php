<?php

namespace App\Services;

use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * One canonical set of public platform counters for the homepage and API.
 */
class PlatformStatsService
{
    /** Backend exam_categories IDs shared with the frontend category contract. */
    private const EXIT_EXAM_CATEGORY_ID = 5;
    private const GAT_CATEGORY_ID = 7;

    /** @var list<string> */
    private const HIDDEN_CATEGORY_SLUGS = ['realexam', 'real-exam'];

    /**
     * @return array{
     *   total_exams: int,
     *   total_questions: int,
     *   total_categories: int,
     *   total_students: int,
     *   total_departments: int,
     *   exit_exam_departments: int,
     *   exit_exam_questions: int,
     *   gat_providers: int,
     *   gat_questions: int
     * }
     */
    public function getStats(): array
    {
        return Cache::remember('api_platform_stats_v3', 300, function () {
            $visibleExams = $this->visibleExamQuery();

            return [
                'total_exams' => (int) (clone $visibleExams)
                    ->distinct()
                    ->count('e.id'),
                'total_questions' => $this->countQuestionsForVisibleExams(),
                'total_categories' => (int) (clone $visibleExams)
                    ->distinct()
                    ->count('ec.id'),
                'total_students' => User::query()
                    ->where('is_active', true)
                    ->whereHas('role', function ($q) {
                        $q->where('slug', 'student');
                    })
                    ->count(),
                'total_departments' => Department::query()->count(),
                'exit_exam_departments' => (int) DB::table('departments as d')
                    ->joinSub($this->visibleExamQuery(), 'visible_exams', function ($join) {
                        $join->on('visible_exams.department_id', '=', 'd.id');
                    })
                    ->where('d.exam_category_id', self::EXIT_EXAM_CATEGORY_ID)
                    ->whereNull('d.deleted_at')
                    ->distinct()
                    ->count('d.id'),
                'exit_exam_questions' => $this->countQuestionsForCategory(self::EXIT_EXAM_CATEGORY_ID),
                // Backward-compatible API field: count departments with visible GAT exams.
                'gat_providers' => (int) DB::table('departments as d')
                    ->joinSub($this->visibleExamQuery(), 'visible_exams', function ($join) {
                        $join->on('visible_exams.department_id', '=', 'd.id');
                    })
                    ->where('d.exam_category_id', self::GAT_CATEGORY_ID)
                    ->whereNull('d.deleted_at')
                    ->distinct()
                    ->count('d.id'),
                'gat_questions' => $this->countQuestionsForCategory(self::GAT_CATEGORY_ID),
            ];
        });
    }

    /**
     * Visible public and premium exam counts keyed by department ID.
     * Shared with the homepage directory so SEO-facing department counts
     * use exactly the same visibility rules as the platform totals.
     *
     * @return array<int, int>
     */
    public function getVisibleExamCountsByDepartment(): array
    {
        return Cache::remember('api_visible_exam_counts_by_department_v1', 300, function () {
            return $this->visibleExamQuery()
                ->whereNotNull('e.department_id')
                ->select('e.department_id as department_id')
                ->selectRaw('COUNT(DISTINCT e.id) as exams_count')
                ->groupBy('e.department_id')
                ->pluck('exams_count', 'department_id')
                ->map(fn ($count) => (int) $count)
                ->all();
        });
    }

    /**
     * Exams that belong in public platform inventory counts.
     *
     * Public and premium exam-bank content is included. Tutorial-only and
     * individually assigned exams are excluded because they are not part of
     * the general platform catalogue. Question approval is intentionally not
     * used as a visibility rule: the student question API does not enforce it.
     */
    private function visibleExamQuery()
    {
        $now = now();

        return DB::table('exams as e')
            ->join('exam_categories as ec', 'ec.id', '=', 'e.category_id')
            ->select('e.id', 'e.department_id', 'e.category_id', 'ec.id as visible_category_id')
            ->whereNull('e.deleted_at')
            ->where('e.is_active', true)
            ->whereNull('ec.deleted_at')
            ->where('ec.is_active', true)
            ->where('ec.status', 'active')
            ->whereNotIn('ec.slug', self::HIDDEN_CATEGORY_SLUGS)
            ->where(function ($query) {
                $query->whereNull('ec.is_real_exam')
                    ->orWhere('ec.is_real_exam', false);
            })
            ->where(function ($query) {
                // Legacy records with a NULL audience are guest-visible in the
                // public exam feed and must be counted consistently.
                $query->whereNull('e.audience')->orWhereIn('e.audience', ['public', 'premium']);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('e.active_from')
                    ->orWhere('e.active_from', '<=', $now);
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('e.active_until')
                    ->orWhere('e.active_until', '>=', $now);
            });
    }

    private function countQuestionsForVisibleExams(): int
    {
        return (int) $this->visibleExamQuery()
            ->join('exam_questions as eq', 'eq.exam_id', '=', 'e.id')
            ->join('questions as q', 'q.id', '=', 'eq.question_id')
            ->distinct()
            ->count('q.id');
    }

    private function countQuestionsForCategory(int $categoryId): int
    {
        return (int) $this->visibleExamQuery()
            ->where('e.category_id', $categoryId)
            ->join('exam_questions as eq', 'eq.exam_id', '=', 'e.id')
            ->join('questions as q', 'q.id', '=', 'eq.question_id')
            ->distinct()
            ->count('q.id');
    }
}
