<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Platform-wide counters shown on the public homepage hero stats.
 */
class PlatformStatsService
{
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
            $totalExams = Exam::query()
                ->whereNull('deleted_at')
                ->where('is_active', true)
                ->whereHas('category', function ($q) {
                    $q->whereNotIn('slug', self::HIDDEN_CATEGORY_SLUGS);
                })
                ->count();

            $totalCategories = ExamCategory::query()
                ->whereNotIn('slug', self::HIDDEN_CATEGORY_SLUGS)
                ->whereHas('exams', function ($q) {
                    $q->whereNull('deleted_at')->where('is_active', true);
                })
                ->count();

            $countQuestionsForCategories = function (array $slugs): int {
                return (int) DB::table('exam_questions')
                    ->join('exams', 'exam_questions.exam_id', '=', 'exams.id')
                    ->join('exam_categories', 'exams.category_id', '=', 'exam_categories.id')
                    ->whereNull('exams.deleted_at')
                    ->where('exams.is_active', true)
                    ->whereIn('exam_categories.slug', $slugs)
                    ->distinct()
                    ->count('exam_questions.question_id');
            };

            $countQuestionsForCategories = function (array $slugs): int {
                return (int) DB::table('exam_questions')
                    ->join('exams', 'exam_questions.exam_id', '=', 'exams.id')
                    ->join('exam_categories', 'exams.category_id', '=', 'exam_categories.id')
                    ->whereNull('exams.deleted_at')
                    ->where('exams.is_active', true)
                    ->whereIn('exam_categories.slug', $slugs)
                    ->distinct()
                    ->count('exam_questions.question_id');
            };

            $totalQuestions = (int) DB::table('exam_questions')
                ->join('exams', 'exam_questions.exam_id', '=', 'exams.id')
                ->join('exam_categories', 'exams.category_id', '=', 'exam_categories.id')
                ->whereNull('exams.deleted_at')
                ->where('exams.is_active', true)
                ->whereNotIn('exam_categories.slug', self::HIDDEN_CATEGORY_SLUGS)
                ->distinct()
                ->count('exam_questions.question_id');

            $exitExamQuestions = $countQuestionsForCategories(['exit-exam']);
            $gatQuestions = $countQuestionsForCategories(['ngatgat', 'ngat']);

            $exitExamQuestions = $countQuestionsForCategories(['exit-exam']);
            $gatQuestions = $countQuestionsForCategories(['ngatgat', 'ngat']);

            $totalStudents = User::query()
                ->where('is_active', true)
                ->whereHas('role', function ($q) {
                    $q->where('slug', 'student');
                })
                ->count();

            $totalDepartments = Department::query()->count();

            // Count departments that actually have active Exit Exam practice,
            // matching the public department directory rather than every
            // department merely assigned to the category.
            $exitExamDepartments = Department::query()
                ->whereHas('examCategory', function ($q) {
                    $q->where('slug', 'exit-exam');
                })
                ->whereHas('exams', function ($q) {
                    $q->where('is_active', true);
                })
                ->count();

            $gatProviders = Department::query()
                ->whereHas('examCategory', function ($q) {
                    $q->whereIn('slug', ['ngatgat', 'ngat']);
                })
                ->whereHas('exams', function ($q) {
                    $q->where('is_active', true);
                })
                ->count();

            $gatProviders = Department::query()
                ->whereHas('examCategory', function ($q) {
                    $q->whereIn('slug', ['ngatgat', 'ngat']);
                })
                ->whereHas('exams', function ($q) {
                    $q->where('is_active', true);
                })
                ->count();

            return [
                'total_exams' => $totalExams,
                'total_questions' => $totalQuestions,
                'total_categories' => $totalCategories,
                'total_students' => $totalStudents,
                'total_departments' => $totalDepartments,
                'exit_exam_departments' => $exitExamDepartments,
                'exit_exam_questions' => $exitExamQuestions,
                'gat_providers' => $gatProviders,
                'gat_questions' => $gatQuestions,
                'exit_exam_questions' => $exitExamQuestions,
                'gat_providers' => $gatProviders,
                'gat_questions' => $gatQuestions,
            ];
        });
    }
}
