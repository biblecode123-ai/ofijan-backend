<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamCategory;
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
        return Cache::remember('api_platform_stats_v2', 300, function () {
            $visibleExams = Exam::query()
                ->whereNull('deleted_at')
                ->where('is_active', true)
                ->whereHas('category', function ($q) {
                    $q->whereNotIn('slug', self::HIDDEN_CATEGORY_SLUGS);
                });

            $totalExams = (clone $visibleExams)->count();

            $totalCategories = ExamCategory::query()
                ->whereNotIn('slug', self::HIDDEN_CATEGORY_SLUGS)
                ->whereHas('exams', function ($q) {
                    $q->whereNull('deleted_at')->where('is_active', true);
                })
                ->count();

            $totalQuestions = $this->countQuestionsForVisibleExams();
            $exitExamQuestions = $this->countQuestionsForCategory(self::EXIT_EXAM_CATEGORY_ID);
            $gatQuestions = $this->countQuestionsForCategory(self::GAT_CATEGORY_ID);

            $totalStudents = User::query()
                ->where('is_active', true)
                ->whereHas('role', function ($q) {
                    $q->where('slug', 'student');
                })
                ->count();

            return [
                'total_exams' => $totalExams,
                'total_questions' => $totalQuestions,
                'total_categories' => $totalCategories,
                'total_students' => $totalStudents,
                'total_departments' => Department::query()->count(),
                'exit_exam_departments' => (int) DB::table('departments as d')
                    ->join('exams as e', 'e.department_id', '=', 'd.id')
                    ->where('d.exam_category_id', self::EXIT_EXAM_CATEGORY_ID)
                    ->whereNull('d.deleted_at')
                    ->whereNull('e.deleted_at')
                    ->where('e.is_active', true)
                    ->distinct()
                    ->count('d.id'),
                'exit_exam_questions' => $exitExamQuestions,
                // Backward-compatible API field: this count is a department record, not exam cards.
                'gat_providers' => Department::query()
                    ->where('exam_category_id', self::GAT_CATEGORY_ID)
                    ->count(),
                'gat_questions' => $gatQuestions,
            ];
        });
    }

    private function countQuestionsForVisibleExams(): int
    {
        return (int) DB::table('exam_questions')
            ->join('exams', 'exam_questions.exam_id', '=', 'exams.id')
            ->join('exam_categories', 'exams.category_id', '=', 'exam_categories.id')
            ->join('questions', 'exam_questions.question_id', '=', 'questions.id')
            ->where('questions.approved', true)
            ->where(function ($query) {
                $query->whereNull('exam_categories.is_real_exam')
                    ->orWhere('exam_categories.is_real_exam', false);
            })
            ->whereNull('exams.deleted_at')
            ->where('exams.is_active', true)
            ->whereNotIn('exam_categories.slug', self::HIDDEN_CATEGORY_SLUGS)
            ->distinct()
            ->count('exam_questions.question_id');
    }

    private function countQuestionsForCategory(int $categoryId): int
    {
        return (int) DB::table('exam_questions')
            ->join('exams', 'exam_questions.exam_id', '=', 'exams.id')
            ->join('questions', 'exam_questions.question_id', '=', 'questions.id')
            ->where('questions.approved', true)
            ->whereNull('exams.deleted_at')
            ->where('exams.is_active', true)
            ->where('exams.category_id', $categoryId)
            ->distinct()
            ->count('exam_questions.question_id');
    }
}
