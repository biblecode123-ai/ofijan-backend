<?php

namespace App\Services\Diagnostic;

use App\Models\Blueprint;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\ExamMode;
use App\Models\Question;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class BlueprintDiagnosticService
{
    private ?bool $hasCurriculumMappings = null;

    /**
     * Diagnostic availability and question selection controls configured by
     * administrators in the CMS.
     */
    public function settings(): array
    {
        $manualMap = json_decode((string) SystemSetting::get('diagnostic_manual_question_map', '{}'), true);

        return [
            'enabled' => filter_var(SystemSetting::get('diagnostic_enabled', true), FILTER_VALIDATE_BOOLEAN),
            'selection_mode' => SystemSetting::get('diagnostic_selection_mode', 'random') === 'manual' ? 'manual' : 'random',
            'manual_question_map' => is_array($manualMap) ? $manualMap : [],
        ];
    }

    public function assertEnabled(): void
    {
        if (! $this->settings()['enabled']) {
            throw new RuntimeException('The first-registration diagnostic is temporarily disabled.');
        }
    }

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

        return DB::transaction(function () use ($user, $departmentId, $category) {
            // The category row serializes creation of the one shared internal
            // container per department, even when different students start
            // their first diagnostic at the same time.
            DB::table('exam_categories')->where('id', $category->id)->lockForUpdate()->first();
            DB::table('users')->where('id', $user->id)->lockForUpdate()->first();

            if ((bool) $category->fresh()->is_active) {
                $category->forceFill(['is_active' => false])->save();
            }

            $title = 'Ofijan Diagnostic Assessment - Department '.$departmentId;
            $exam = Exam::query()
                ->where('department_id', $departmentId)
                ->where('category_id', $category->id)
                ->where('exam_title', $title)
                ->first();

            $visibility = [
                'is_active' => true,
                'is_premium' => false,
                'audience' => 'specific',
                'is_public' => false,
                'is_featured' => false,
                'show_in_public_list' => false,
                'allow_student_access_without_login' => false,
                'require_admin_approval_for_public' => true,
            ];

            if (! $exam) {
                $exam = new Exam();
                $exam->forceFill($visibility + [
                    'exam_title' => $title,
                    'description' => 'Internal question pool for the first-registration blueprint diagnostic.',
                    'category_id' => $category->id,
                    'department_id' => $departmentId,
                    'total_time' => 10080,
                    'passing_percentage' => 50,
                    'created_by' => $user->id,
                ]);
                $exam->save();
            } else {
                // Enforce private visibility on legacy containers too.
                $exam->forceFill($visibility)->save();
            }

            $exam->audienceAssignments()->firstOrCreate(['user_id' => $user->id]);

            return $exam;
        });
    }

    /**
     * Return one random approved four-option MCQ per blueprint course.
     * Questions must have exactly one correct option. Missing courses are
     * reported explicitly and are never silently replaced by another course.
     */
    public function selectQuestions(Collection $courses): array
    {
        $settings = $this->settings();
        if (! $settings['enabled']) {
            throw new RuntimeException('The first-registration diagnostic is temporarily disabled.');
        }

        $selected = [];
        $coverage = [];
        $usedQuestionIds = [];

        if ($settings['selection_mode'] === 'manual') {
            // Manual mode is strict: an unmapped or invalid course is reported
            // as not tested. It never silently falls back to random selection.
            foreach ($courses as $course) {
                $manualQuestionId = $settings['manual_question_map'][(string) $course->id]
                    ?? $settings['manual_question_map'][(int) $course->id]
                    ?? null;

                $question = $manualQuestionId
                    ? $this->eligibleQuestionQuery()
                        ->whereKey((int) $manualQuestionId)
                        ->where('course_id', $course->id)
                        ->first()
                    : null;

                $coverage[] = [
                    'course_id' => (int) $course->id,
                    'course_name' => $course->name,
                    'question_id' => $question ? (int) $question->id : null,
                    'chapter_id' => $question ? $this->curriculumPlaceForCourse($question, (int) $course->id)['chapter_id'] : null,
                    'topic_id' => $question ? $this->curriculumPlaceForCourse($question, (int) $course->id)['topic_id'] : null,
                    'sub_topic_id' => $question ? $this->curriculumPlaceForCourse($question, (int) $course->id)['sub_topic_id'] : null,
                    'status' => $question ? 'tested' : 'not_tested',
                    'selection_mode' => 'manual',
                ];

                if ($question) {
                    $selected[] = $question;
                    $usedQuestionIds[] = (int) $question->id;
                }
            }
        } else {
            // Aim for 60% medium, 20% easy and 20% hard questions across the
            // assessment. For small blueprints, largest-remainder rounding
            // keeps the total exact. Missing difficulty levels fall back to
            // another available level without ever changing course coverage.
            $remainingTargets = $this->difficultyTargets($courses->count());
            $selectedByCourse = [];
            $randomCourseOrder = $courses->shuffle()->values();

            foreach ($randomCourseOrder as $course) {
                $question = null;
                $levels = collect($remainingTargets)
                    ->filter(fn ($count) => $count > 0)
                    ->sortDesc()
                    ->keys()
                    ->all();

                foreach ($levels as $level) {
                    $aliases = $this->difficultyAliases($level);
                    $placeholders = implode(',', array_fill(0, count($aliases), '?'));
                    $difficultyQuery = $this->eligibleQuestionQuery()->whereNotIn('questions.id', $usedQuestionIds);
                    $this->whereQuestionBelongsToCourse($difficultyQuery, (int) $course->id);
                    $question = $difficultyQuery
                        ->whereRaw('LOWER(difficulty) IN ('.$placeholders.')', $aliases)
                        ->inRandomOrder()
                        ->first();

                    if ($question) {
                        $remainingTargets[$level]--;
                        break;
                    }
                }

                // If this course has no question in any remaining target
                // bucket, use any eligible question for that same course.
                if (! $question) {
                    $fallbackQuery = $this->eligibleQuestionQuery()->whereNotIn('questions.id', $usedQuestionIds);
                    $this->whereQuestionBelongsToCourse($fallbackQuery, (int) $course->id);
                    $question = $fallbackQuery->inRandomOrder()->first();

                    $actualLevel = $question ? $this->normalizeDifficulty($question->difficulty) : null;
                    if ($actualLevel && ($remainingTargets[$actualLevel] ?? 0) > 0) {
                        $remainingTargets[$actualLevel]--;
                    }
                }

                if ($question) {
                    $selectedByCourse[(int) $course->id] = $question;
                    $usedQuestionIds[] = (int) $question->id;
                }
            }

            // Present questions in the official course order, not the random
            // order used internally to allocate difficulty targets.
            foreach ($courses as $course) {
                $question = $selectedByCourse[(int) $course->id] ?? null;
                $coverage[] = [
                    'course_id' => (int) $course->id,
                    'course_name' => $course->name,
                    'question_id' => $question ? (int) $question->id : null,
                    'chapter_id' => $question ? $this->curriculumPlaceForCourse($question, (int) $course->id)['chapter_id'] : null,
                    'topic_id' => $question ? $this->curriculumPlaceForCourse($question, (int) $course->id)['topic_id'] : null,
                    'sub_topic_id' => $question ? $this->curriculumPlaceForCourse($question, (int) $course->id)['sub_topic_id'] : null,
                    'status' => $question ? 'tested' : 'not_tested',
                    'selection_mode' => 'random',
                ];

                if ($question) {
                    $selected[] = $question;
                }
            }
        }

        $difficultyCounts = ['easy' => 0, 'medium' => 0, 'hard' => 0, 'unclassified' => 0];
        $bloomCounts = [];
        foreach ($selected as $question) {
            $level = $this->normalizeDifficulty($question->difficulty);
            $difficultyCounts[$level ?? 'unclassified']++;
            $bloom = trim((string) ($question->bloom_level ?? ''));
            $bloomKey = $bloom !== '' ? $bloom : 'Unassigned';
            $bloomCounts[$bloomKey] = ($bloomCounts[$bloomKey] ?? 0) + 1;
        }

        return [
            'questions' => collect($selected),
            'coverage' => [
                'total_courses' => count($coverage),
                'tested_courses' => collect($coverage)->where('status', 'tested')->count(),
                'untested_courses' => collect($coverage)->where('status', 'not_tested')->count(),
                'selection_mode' => $settings['selection_mode'],
                'difficulty_distribution' => $difficultyCounts,
                'bloom_distribution' => $bloomCounts,
                'courses' => $coverage,
            ],
        ];
    }

    /**
     * Largest-remainder allocation for the diagnostic's 20/60/20 difficulty
     * mix. Medium is prioritized when a small blueprint creates a tie.
     */
    private function difficultyTargets(int $courseCount): array
    {
        $weights = ['medium' => 60, 'easy' => 20, 'hard' => 20];
        $targets = [];
        $remainders = [];
        $allocated = 0;

        foreach ($weights as $level => $weight) {
            $raw = $courseCount * $weight / 100;
            $targets[$level] = (int) floor($raw);
            $remainders[$level] = $raw - $targets[$level];
            $allocated += $targets[$level];
        }

        $priority = ['medium' => 0, 'easy' => 1, 'hard' => 2];
        $levels = array_keys($weights);
        usort($levels, function ($a, $b) use ($remainders, $priority) {
            return ($remainders[$b] <=> $remainders[$a]) ?: ($priority[$a] <=> $priority[$b]);
        });

        for ($left = $courseCount - $allocated, $i = 0; $left > 0; $left--, $i++) {
            $targets[$levels[$i % count($levels)]]++;
        }

        return $targets;
    }

    private function difficultyAliases(string $level): array
    {
        return [
            'easy' => ['easy', 'basic', 'low'],
            'medium' => ['medium', 'moderate', 'intermediate'],
            'hard' => ['hard', 'difficult', 'advanced'],
        ][$level] ?? [$level];
    }

    private function normalizeDifficulty(?string $difficulty): ?string
    {
        $value = strtolower(trim((string) $difficulty));
        foreach ([
            'easy' => ['easy', 'basic', 'low'],
            'medium' => ['medium', 'moderate', 'intermediate'],
            'hard' => ['hard', 'difficult', 'advanced'],
        ] as $level => $aliases) {
            if (in_array($value, $aliases, true)) {
                return $level;
            }
        }

        return null;
    }

    /**
     * Resolve the curriculum path for the exact course this question represents
     * in the diagnostic. This matters when a question has approved secondary
     * mappings and its legacy primary course_id points elsewhere or is null.
     */
    private function curriculumPlaceForCourse(Question $question, int $courseId): array
    {
        if ((int) $question->course_id === $courseId) {
            return [
                'course_id' => $courseId,
                'chapter_id' => $question->chapter_id ? (int) $question->chapter_id : null,
                'topic_id' => $question->topic_id ? (int) $question->topic_id : null,
                'sub_topic_id' => $question->sub_topic_id ? (int) $question->sub_topic_id : null,
            ];
        }

        if ($this->hasCurriculumMappings()) {
            $mapping = DB::table('question_curriculum_mappings')
                ->where('question_id', $question->id)
                ->where('course_id', $courseId)
                ->where('status', 'approved')
                ->orderByRaw("CASE WHEN role = 'primary' THEN 0 ELSE 1 END")
                ->orderBy('id')
                ->first(['course_id', 'chapter_id', 'topic_id', 'sub_topic_id']);

            if ($mapping) {
                return [
                    'course_id' => (int) $mapping->course_id,
                    'chapter_id' => $mapping->chapter_id ? (int) $mapping->chapter_id : null,
                    'topic_id' => $mapping->topic_id ? (int) $mapping->topic_id : null,
                    'sub_topic_id' => $mapping->sub_topic_id ? (int) $mapping->sub_topic_id : null,
                ];
            }
        }

        return [
            'course_id' => $courseId,
            'chapter_id' => $question->chapter_id ? (int) $question->chapter_id : null,
            'topic_id' => $question->topic_id ? (int) $question->topic_id : null,
            'sub_topic_id' => $question->sub_topic_id ? (int) $question->sub_topic_id : null,
        ];
    }

    private function hasCurriculumMappings(): bool
    {
        if ($this->hasCurriculumMappings === null) {
            $this->hasCurriculumMappings = Schema::hasTable('question_curriculum_mappings');
        }

        return $this->hasCurriculumMappings;
    }

    /**
     * Match the direct primary course column and approved secondary curriculum
     * mappings. Legacy questions may have a null/stale course_id but a valid
     * approved mapping to the blueprint course.
     */
    private function whereQuestionBelongsToCourse($query, int $courseId): void
    {
        $query->where(function ($courseQuery) use ($courseId) {
            $courseQuery->where('questions.course_id', $courseId);

            if ($this->hasCurriculumMappings()) {
                $courseQuery->orWhereIn('questions.id', DB::table('question_curriculum_mappings')
                    ->select('question_id')
                    ->where('course_id', $courseId)
                    ->where('status', 'approved'));
            }
        });
    }

    /**
     * Shared eligibility contract for random and manual selection.
     * Every diagnostic question must be approved, active, four-option MCQ,
     * and have exactly one correct option.
     */
    private function eligibleQuestionQuery()
    {
        return Question::query()
            ->where('approved', true)
            ->whereNull('deleted_at')
            ->whereIn('question_type', ['multiple_choice', 'mcq'])
            ->select(['questions.id', 'questions.course_id', 'questions.chapter_id', 'questions.topic_id', 'questions.sub_topic_id', 'questions.difficulty', 'questions.bloom_level', 'questions.points'])
            ->withCount([
                'options',
                'options as correct_options_count' => fn ($query) => $query->where('is_correct', true),
            ])
            ->having('options_count', '=', 4)
            ->having('correct_options_count', '=', 1);
    }

    /**
     * Add the full eligible pool to the shared exam without removing questions
     * that may still belong to active attempts. The attempt itself gets only
     * its private selected ID allowlist.
     */
    public function attachQuestionPool(Exam $exam, Collection $courses): int
    {
        $courseIds = $courses->pluck('id')->map(fn ($id) => (int) $id)->all();

        return DB::transaction(function () use ($exam, $courseIds) {
            // Serialize pool updates per department so pivot order numbers do
            // not collide when two students start at the same time.
            DB::table('exams')->where('id', $exam->id)->lockForUpdate()->first();

            $order = (int) DB::table('exam_questions')
                ->where('exam_id', $exam->id)
                ->max('order_number');
            $now = now();
            $eligibleCount = 0;

            $poolQuery = $this->eligibleQuestionQuery();
            $poolQuery->where(function ($courseQuery) use ($courseIds) {
                $courseQuery->whereIn('questions.course_id', $courseIds);

                if (Schema::hasTable('question_curriculum_mappings')) {
                    $courseQuery->orWhereIn('questions.id', DB::table('question_curriculum_mappings')
                        ->select('question_id')
                        ->whereIn('course_id', $courseIds)
                        ->where('status', 'approved'));
                }
            });

            $poolQuery->chunkById(500, function ($questions) use ($exam, &$order, $now, &$eligibleCount) {
                    $eligibleCount += $questions->count();
                    $ids = $questions->pluck('id')->map(fn ($id) => (int) $id)->all();
                    $existing = DB::table('exam_questions')
                        ->where('exam_id', $exam->id)
                        ->whereIn('question_id', $ids)
                        ->pluck('question_id')
                        ->map(fn ($id) => (int) $id)
                        ->flip();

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
                }, 'id');

            return $eligibleCount;
        });
    }
}
