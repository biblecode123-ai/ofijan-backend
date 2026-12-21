<?php

namespace App\Http\Controllers\Api\V1\Exam;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Aggregate exit exam practice results on Ofijan, by department and course:
 * how many answers students gave and what share were correct. Public and
 * aggregate only: no user, exam attempt or question is identifiable, and
 * groups below the minimum sample sizes are left out entirely.
 */
class ExitExamInsightsController extends Controller
{
    /** Backend exam_categories.id of the national exit exam (departments.exam_category_id). */
    public const EXIT_EXAM_CATEGORY_ID = 5;

    /** A course is published only with at least this many graded answers... */
    public const MIN_COURSE_ANSWERS = 50;

    /** ...from at least this many different students. */
    public const MIN_COURSE_STUDENTS = 10;

    /** A department needs this many students before anything about it is published. */
    public const MIN_DEPARTMENT_STUDENTS = 10;

    private const CACHE_SECONDS = 21600; // 6 hours

    public function index(): JsonResponse
    {
        $data = Cache::remember('exit-exam-insights:v1', self::CACHE_SECONDS, fn () => $this->build());

        return response()->json(['data' => $data])
            ->header('Cache-Control', 'public, max-age=3600');
    }

    private function build(): array
    {
        // Graded answers in exit exam practice, joined to the question's course
        // and the exam's department. Soft-deleted rows are left out.
        $base = DB::table('student_answers as sa')
            ->join('exam_attempts as ea', 'ea.id', '=', 'sa.attempt_id')
            ->join('exams as e', 'e.id', '=', 'ea.exam_id')
            ->join('departments as d', 'd.id', '=', 'e.department_id')
            ->join('questions as q', 'q.id', '=', 'sa.question_id')
            ->whereNull('sa.deleted_at')
            ->whereNull('ea.deleted_at')
            ->whereNull('e.deleted_at')
            ->whereNull('d.deleted_at')
            ->whereNotNull('sa.is_correct')
            ->where('d.exam_category_id', self::EXIT_EXAM_CATEGORY_ID);

        $departments = (clone $base)
            ->groupBy('d.id', 'd.name')
            ->select([
                'd.id as department_id',
                'd.name as department_name',
                DB::raw('COUNT(*) as answers'),
                DB::raw('SUM(CASE WHEN sa.is_correct = 1 THEN 1 ELSE 0 END) as correct'),
                DB::raw('COUNT(DISTINCT ea.user_id) as students'),
                DB::raw('COUNT(DISTINCT ea.id) as attempts'),
            ])
            ->havingRaw('COUNT(DISTINCT ea.user_id) >= ?', [self::MIN_DEPARTMENT_STUDENTS])
            ->get()
            ->keyBy('department_id');

        $courses = (clone $base)
            ->join('courses as c', 'c.id', '=', 'q.course_id')
            ->whereIn('d.id', $departments->keys()->all() ?: [0])
            ->groupBy('d.id', 'c.id', 'c.name')
            ->select([
                'd.id as department_id',
                'c.id as course_id',
                'c.name as course_name',
                DB::raw('COUNT(*) as answers'),
                DB::raw('SUM(CASE WHEN sa.is_correct = 1 THEN 1 ELSE 0 END) as correct'),
                DB::raw('COUNT(DISTINCT ea.user_id) as students'),
            ])
            ->havingRaw('COUNT(*) >= ? AND COUNT(DISTINCT ea.user_id) >= ?', [self::MIN_COURSE_ANSWERS, self::MIN_COURSE_STUDENTS])
            ->get()
            ->groupBy('department_id');

        $rate = fn ($correct, $answers) => $answers > 0 ? round(((int) $correct / (int) $answers) * 100, 1) : null;

        $out = [];
        foreach ($departments as $deptId => $d) {
            $deptCourses = ($courses[$deptId] ?? collect())
                ->map(fn ($c) => [
                    'course_id' => (int) $c->course_id,
                    'course_name' => trim((string) $c->course_name),
                    'answers' => (int) $c->answers,
                    'students' => (int) $c->students,
                    'correct_rate' => $rate($c->correct, $c->answers),
                ])
                ->sortBy([['correct_rate', 'asc'], ['course_name', 'asc']])
                ->values()
                ->all();

            $out[] = [
                'department_id' => (int) $deptId,
                'department_name' => trim((string) $d->department_name),
                'answers' => (int) $d->answers,
                'students' => (int) $d->students,
                'attempts' => (int) $d->attempts,
                'correct_rate' => $rate($d->correct, $d->answers),
                'courses' => $deptCourses,
            ];
        }

        usort($out, fn ($a, $b) => $b['answers'] <=> $a['answers'] ?: strcmp($a['department_name'], $b['department_name']));

        return [
            'generated_at' => now()->toIso8601String(),
            'thresholds' => [
                'min_course_answers' => self::MIN_COURSE_ANSWERS,
                'min_course_students' => self::MIN_COURSE_STUDENTS,
                'min_department_students' => self::MIN_DEPARTMENT_STUDENTS,
            ],
            'totals' => [
                'departments' => count($out),
                'answers' => array_sum(array_column($out, 'answers')),
                'students' => array_sum(array_column($out, 'students')),
            ],
            'departments' => $out,
        ];
    }
}
