<?php

namespace App\Services\Diagnostic;

use App\Models\Blueprint;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\ExamMode;
use App\Models\Question;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BlueprintDiagnosticService
{
    /**
     * Resolve the latest active official blueprint and merge its modern
     * course areas with legacy theme/course rows without double-counting.
     */
    public function blueprintCourses(int $departmentId): Collection
    {
        $blueprint = Blueprint::query()
            ->where('department_id', $departmentId)
            ->where('is_active', true)
            ->with(['areas.course', 'themes.courses.course'])
            ->latest('id')
            ->first();

        if (! $blueprint) {
            throw new RuntimeException('There is no active official exam blueprint for this department.');
        }

        $courseIds = collect()
            ->merge($blueprint->areas->where('is_active', true)->pluck('course_id'))
            ->merge($blueprint->themes->flatMap(fn ($theme) => $theme->courses->pluck('course_id')))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($courseIds->isEmpty()) {
            throw new RuntimeException('The active blueprint does not contain any linked courses.');
        }

        return Course::query()
            ->whereIn('id', $courseIds)
            ->whereHas('departments', fn ($query) => $query->where('departments.id', $departmentId))
            ->orderBy('name')
            ->get(['id', 'name', 'code']);
    }

    /**
     * A diagnostic exam is a private, free container for the approved question
     * pool. The shared exam-question pivot is additive only; per-student
     * selections live exclusively on their own exam_attempts row.
     */
    public function getOrCreatePrivateExam(User $user): Exam
    {
        $departmentId = (int) $user->department_id;
        $category = ExamCategory::query()->firstOrCreate(
            ['slug' => 'ofijan-diagnostic'],
            [
                'name' => 'Diagnostic Assessment',
                'description' => 'Private diagnostic assessment container. Not listed as a public mock exam.',
                'is_real_exam' => false,
                'is_active' => false,
            ]
        );

        // This category is infrastructure, not a student-facing exam category.
        if ((bool) $category->is_active) {
            $category->forceFill(['is_active' => false])->save();
        }

        $title = 'Ofijan Diagnostic Assessment - Department '.$departmentId;
        $exam = Exam::query()
            ->where('department_id', $departmentId)
            ->where('category_id', $category->id)
            ->where('exam_title', $title)
            ->first();

        if (! $exam) {
            $exam = new Exam();
            $exam->forceFill([
                'exam_title' => $title,
                'description' => 'Internal question pool for the first-registration blueprint diagnostic.',
                'category_id' => $category->id,
                'department_id' => $departmentId,
                'exam_type' => 'normal',
                'total_time' => 10080,
                'passing_percentage' => 50,
                'created_by' => $user->id,
                'is_active' => true,
                'is_premium' => false,
                'audience' => 'specific',
                'is_public' => false,
                'is_featured' => false,
                'show_in_public_list' => false,
                'allow_student_access_without_login' => false,
                'require_admin_approval_for_public' => true,
            ]);
            $exam->save();
        } else {
            // Enforce private visibility on legacy containers too.
            $exam->forceFill([
                'is_active' => true,
                'is_premium' => false,
                'audience' => 'specific',
                'is_public' => false,
                'is_featured' => false,
                'show_in_public_list' => false,
                'allow_student_access_without_login' => false,
                'require_admin_approval_for_public' => true,
            ])->save();
        }

        $exam->audienceAssignments()->firstOrCreate(['user_id' => $user->id]);

        return $exam;
    }

    /**
     * Return one random approved four-option MCQ per blueprint course.
     * Questions must have exactly one correct option. Missing courses are
     * reported explicitly and are never silently replaced by another course.
     */
    public function selectQuestions(Collection $courses): array
    {
        $courseIds = $courses->pluck('id')->map(fn ($id) => (int) $id)->all();
        // Fetch eligible candidates in one query. The former per-course query
        // loaded every eligible question repeatedly and became expensive for
        // departments with many blueprint courses.
        $candidatesByCourse = Question::query()
            ->where('approved', true)
            ->whereIn('course_id', $courseIds)
            ->whereNull('deleted_at')
            ->whereIn('question_type', ['multiple_choice', 'mcq'])
            ->withCount([
                'options',
                'options as correct_options_count' => fn ($query) => $query->where('is_correct', true),
            ])
            ->having('options_count', '=', 4)
            ->having('correct_options_count', '=', 1)
            ->get(['id', 'course_id', 'difficulty', 'bloom_level', 'points'])
            ->groupBy('course_id');

        $selected = [];
        $coverage = [];

        foreach ($courses as $course) {
            // Randomize within each course so every tested course contributes
            // exactly one question; no course can replace a missing course.
            $question = $candidatesByCourse->get($course->id, collect())->shuffle()->first();

            $coverage[] = [
                'course_id' => (int) $course->id,
                'course_name' => $course->name,
                'status' => $question ? 'tested' : 'not_tested',
            ];

            if ($question) {
                $selected[] = $question;
            }
        }

        return [
            'questions' => collect($selected),
            'coverage' => [
                'total_courses' => count($coverage),
                'tested_courses' => collect($coverage)->where('status', 'tested')->count(),
                'untested_courses' => collect($coverage)->where('status', 'not_tested')->count(),
                'courses' => $coverage,
            ],
        ];
    }

    /**
     * Add the full eligible pool to the shared exam without removing questions
     * that may still belong to active attempts. The attempt itself gets only
     * its private selected ID allowlist.
     */
    public function attachQuestionPool(Exam $exam, Collection $courses): int
    {
        $courseIds = $courses->pluck('id')->map(fn ($id) => (int) $id)->all();
        $questions = Question::query()
            ->where('approved', true)
            ->whereIn('course_id', $courseIds)
            ->whereNull('deleted_at')
            ->whereIn('question_type', ['multiple_choice', 'mcq'])
            ->withCount([
                'options',
                'options as correct_options_count' => fn ($query) => $query->where('is_correct', true),
            ])
            ->having('options_count', '=', 4)
            ->having('correct_options_count', '=', 1)
            ->get(['id', 'points']);

        $existing = DB::table('exam_questions')
            ->where('exam_id', $exam->id)
            ->pluck('question_id')
            ->map(fn ($id) => (int) $id)
            ->flip();

        $order = (int) DB::table('exam_questions')->where('exam_id', $exam->id)->max('order_number');
        $now = now();
        $rows = [];

        foreach ($questions as $question) {
            if ($existing->has((int) $question->id)) {
                continue;
            }
            $rows[] = [
                'exam_id' => $exam->id,
                'question_id' => $question->id,
                'order_number' => ++$order,
                'points' => max(1, (int) ($question->points ?? 1)),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('exam_questions')->insertOrIgnore($chunk);
        }

        return $questions->count();
    }
}
