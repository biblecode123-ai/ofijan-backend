<?php

namespace App\Http\Controllers\Api\V1\Teacher;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\ExamStudent;
use App\Models\Question;
use App\Models\Role;
use App\Models\StudentAnswer;
use App\Models\User;
use App\Services\RealExam\RealExamPasswordService;
use App\Services\RealExam\RealExamService;
use App\Services\RealExam\RealExamSettings;
use App\Support\ExamLifecycle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Teacher-controlled Real Exam workflow (versioned API).
 *
 * Lifecycle: draft → ready → started → completed (ready → draft pre-start).
 * The exam is always in the real-exam category, password-protected through
 * RealExamPasswordService, and restricted to explicitly assigned students.
 * Lifecycle fields are NEVER mass-assignable — only the dedicated
 * transition endpoints below write them.
 */
class TeacherRealExamController extends BaseController
{
    /* ── helpers ─────────────────────────────────────────────── */

    private function isStaff(User $user): bool
    {
        return $user->hasAnyRole(['admin']);
    }

    /** Resolve the canonical real-exam category id (slug first, flag fallback). */
    private function realExamCategoryId(): ?int
    {
        $bySlug = ExamCategory::where('slug', 'real-exam')->value('id');
        if ($bySlug) {
            return (int) $bySlug;
        }

        try {
            return (int) (ExamCategory::where('is_real_exam', true)->value('id') ?: 0) ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Fetch an exam the acting teacher/admin is authorized to manage,
     * ensuring it is a teacher-governed REAL exam.
     */
    private function findGovernedExam(Request $request, int $id): Exam
    {
        $user = $request->user();

        $query = Exam::whereKey($id);
        if (! $this->isStaff($user)) {
            $query->where('created_by', $user->id);
        }

        $exam = $query->first();

        if (! $exam) {
            return null;
        }

        if (! RealExamService::isRealExam($exam) || ! ExamLifecycle::isGoverned($exam)) {
            return null;
        }

        return $exam;
    }

    private function notFound(): JsonResponse
    {
        return $this->errorResponse('Real exam not found.', 404);
    }

    private function decorate(Exam $exam): array
    {
        $exam->loadMissing('category:id,name,slug');

        return [
            'id' => $exam->id,
            'exam_title' => $exam->exam_title,
            'description' => $exam->description,
            'category' => $exam->category ? ['id' => $exam->category->id, 'name' => $exam->category->name, 'slug' => $exam->category->slug] : null,
            'department_id' => $exam->department_id,
            'total_time' => $exam->total_time,
            'passing_percentage' => $exam->passing_percentage,
            'lifecycle_status' => $exam->lifecycle_status,
            'is_active' => (bool) $exam->is_active,
            'has_password' => RealExamPasswordService::requiresPassword($exam),
            'started_at' => $exam->started_at ?? null,
            'completed_at' => $exam->completed_at ?? null,
            'active_from' => $exam->active_from ?? null,
            'active_until' => $exam->active_until ?? null,
            'created_by' => $exam->created_by,
            'questions_count' => $exam->questions()->count(),
            'assigned_count' => ExamStudent::where('exam_id', $exam->id)->where('is_active', true)->count(),
            'ongoing_attempts' => ExamAttempt::where('exam_id', $exam->id)->where('attempt_status', 'active')->count(),
            'completed_attempts' => ExamAttempt::where('exam_id', $exam->id)->whereIn('attempt_status', ['submitted', 'completed', 'graded'])->count(),
            'settings' => (new RealExamSettings($exam))->toPublicArray(),
        ];
    }

    /** Guard: config is immutable once the exam has been started. */
    private function assertNotStarted(Exam $exam): ?JsonResponse
    {
        if (in_array($exam->lifecycle_status, [ExamLifecycle::STARTED, ExamLifecycle::COMPLETED], true)) {
            return $this->errorResponse(
                'This exam has already been started. Questions, duration, password and assignments are now locked.',
                409
            );
        }

        return null;
    }

    /* ── CRUD ────────────────────────────────────────────────── */

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Exam::query()
            ->whereNotNull('lifecycle_status')
            ->whereHas('category', function ($q) {
                $q->where('slug', 'real-exam')
                    ->orWhere('is_real_exam', true);
            })
            ->with('category:id,name,slug')
            ->orderByDesc('created_at');

        if (! $this->isStaff($user)) {
            $query->where('created_by', $user->id);
        }

        if ($request->filled('status') && in_array($request->query('status'), ExamLifecycle::ALL, true)) {
            $query->where('lifecycle_status', $request->query('status'));
        }

        $exams = $query->paginate(min(max((int) $request->query('per_page', 10), 1), 100));

        $exams->getCollection()->transform(fn (Exam $exam) => $this->decorate($exam));

        return $this->successResponse($exams);
    }

    public function store(Request $request): JsonResponse
    {
        $realCategoryId = $this->realExamCategoryId();
        if (! $realCategoryId) {
            return $this->serverErrorResponse('The Real Exam category is not configured. Seed exam categories first.');
        }

        $validated = $request->validate([
            'exam_title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'instructions' => 'nullable|string|max:50000',
            'department_id' => 'nullable|exists:departments,id',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'integer|exists:departments,id',
            'category_id' => 'nullable|exists:exam_categories,id',
            'total_time' => 'required|integer|min:1|max:480',
            'passing_percentage' => 'nullable|integer|min:0|max:100',
            'exam_password' => 'required|string|min:4|max:100',
            'question_ids' => 'nullable|array|max:500',
            'question_ids.*' => 'integer|exists:questions,id',
            'settings' => 'nullable|array',
        ]);

        $deptId = $validated['department_id'] ?? ($validated['department_ids'][0] ?? null);
        if (! $deptId) {
            return $this->validationErrorResponse([
                'department_id' => ['A department must be selected for this examination.'],
            ]);
        }

        // Teachers may ONLY create Real Exams through this workflow.
        if (isset($validated['category_id']) && (int) $validated['category_id'] !== $realCategoryId) {
            return $this->validationErrorResponse([
                'category_id' => ['Only the Real Exam category is allowed in the teacher examination workflow.'],
            ]);
        }

        if (isset($validated['settings'])) {
            [$ok, $errors] = RealExamSettings::validate($validated['settings']);
            if (! $ok) {
                return $this->validationErrorResponse($errors);
            }
        }

        $user = $request->user();

                $exam = DB::transaction(function () use ($validated, $user, $realCategoryId, $deptId) {
            $exam = Exam::create([
                'exam_title' => $validated['exam_title'],
                'description' => $validated['description'] ?? null,
                'category_id' => $realCategoryId,
                'department_id' => $deptId,
                'total_time' => $validated['total_time'],
                'passing_percentage' => $validated['passing_percentage'] ?? 50,
                'created_by' => $user->id,
                'is_active' => false, // draft: invisible to students
                'is_premium' => false,
                'audience' => 'specific',
            ]);

            // Lifecycle is NOT mass-assignable — write it explicitly.
            $exam->forceFill(['lifecycle_status' => ExamLifecycle::DRAFT])->save();

            RealExamPasswordService::setPassword($exam, $validated['exam_password']);

            if (! empty($validated['settings'])) {
                $exam->forceFill([
                    'real_exam_settings' => RealExamSettings::sanitize($validated['settings']),
                ])->save();
            }

            if (! empty($validated['instructions'])) {
                \App\Services\Exam\ExamStructureService::setGeneralInstructions($exam, $validated['instructions']);
            }

            $this->syncQuestions($exam, $validated['question_ids'] ?? []);

            return $exam;
        });

        return $this->createdResponse($this->decorate($exam->fresh()), 'Real exam created as a draft.');
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        $payload = $this->decorate($exam);
        $payload['assigned_students'] = ExamStudent::where('exam_id', $exam->id)
            ->where('is_active', true)
            ->with('student:id,name,email,is_active')
            ->limit(50)
            ->get()
            ->pluck('student')
            ->filter()
            ->values();

        return $this->successResponse($payload);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        if ($guard = $this->assertNotStarted($exam)) {
            return $guard;
        }

        $validated = $request->validate([
            'exam_title' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:5000',
            'department_id' => 'sometimes|exists:departments,id',
            'total_time' => 'sometimes|integer|min:1|max:480',
            'passing_percentage' => 'nullable|integer|min:0|max:100',
            'question_ids' => 'sometimes|array|max:500',
            'question_ids.*' => 'integer|exists:questions,id',
            'settings' => 'nullable|array',
        ]);

        if (isset($validated['settings'])) {
            [$ok, $errors] = RealExamSettings::validate($validated['settings']);
            if (! $ok) {
                return $this->validationErrorResponse($errors);
            }
        }

        DB::transaction(function () use ($exam, $validated) {
            $exam->update(collect($validated)->except(['question_ids', 'settings'])->all());

            if (array_key_exists('question_ids', $validated)) {
                $this->syncQuestions($exam, $validated['question_ids']);
            }

            if (isset($validated['settings'])) {
                $exam->forceFill([
                    'real_exam_settings' => RealExamSettings::sanitize($validated['settings']),
                ])->save();
            }
        });

        return $this->successResponse($this->decorate($exam->fresh()), 'Exam updated.');
    }

    /** Replace the exam's question set (ordered, from the existing bank). */
    private function syncQuestions(Exam $exam, array $questionIds): void
    {
        $ordered = array_values(array_unique(array_map('intval', $questionIds)));

        $exam->questions()->detach();

        foreach ($ordered as $index => $questionId) {
            $points = Question::whereKey($questionId)->value('points') ?: 1;
            $exam->questions()->attach($questionId, [
                'order_number' => $index + 1,
                'points' => $points,
            ]);
        }
    }

    /* ── lifecycle transitions ──────────────────────────────── */

    public function setReady(Request $request, int $id): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        if ($exam->lifecycle_status !== ExamLifecycle::DRAFT) {
            return $this->errorResponse('Only a Draft exam can be marked Ready.', 409);
        }

        $blockers = ExamLifecycle::readyBlockers($exam);
        if ($blockers !== []) {
            return $this->validationErrorResponse(
                ['exam' => $blockers],
                'The exam is not ready yet.'
            );
        }

        $exam->forceFill(['lifecycle_status' => ExamLifecycle::READY])->save();

        return $this->successResponse($this->decorate($exam->fresh()), 'Exam is now Ready: assigned students can see it, but nobody can start it yet.');
    }

    public function start(Request $request, int $id): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        if ($exam->lifecycle_status !== ExamLifecycle::READY) {
            return $this->errorResponse('Only a Ready exam can be started.', 409);
        }

        $blockers = ExamLifecycle::readyBlockers($exam);
        if ($blockers !== []) {
            return $this->validationErrorResponse(['exam' => $blockers], 'The exam cannot be started yet.');
        }

        $exam->forceFill([
            'lifecycle_status' => ExamLifecycle::STARTED,
            'started_at' => now(),
            'started_by' => $request->user()->id,
            'is_active' => true, // existing student gates now apply
        ])->save();

        return $this->successResponse(
            $this->decorate($exam->fresh()),
            'Exam started. Assigned students can now enter with the exam password. Each student\'s countdown begins when THEY start their attempt.'
        );
    }

    public function complete(Request $request, int $id): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        if ($exam->lifecycle_status !== ExamLifecycle::STARTED) {
            return $this->errorResponse('Only a Started exam can be completed.', 409);
        }

        // Finalize every ongoing attempt exactly once (existing race-safe path).
        $finalized = 0;
        ExamAttempt::where('exam_id', $exam->id)
            ->where('attempt_status', 'active')
            ->orderBy('id')
            ->get()
            ->each(function (ExamAttempt $attempt) use (&$finalized) {
                RealExamService::finalizeExpired($attempt); // preserves answers + grades once
                $finalized++;
            });

        $exam->forceFill([
            'lifecycle_status' => ExamLifecycle::COMPLETED,
            'completed_at' => now(),
            'active_until' => now(),
            'is_active' => false, // no new attempts
        ])->save();

        return $this->successResponse(
            $this->decorate($exam->fresh()) + ['finalized_attempts' => $finalized],
            'Exam completed. Ongoing attempts were finalized and no new attempts can begin.'
        );
    }

    public function revertToDraft(Request $request, int $id): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        if ($exam->lifecycle_status !== ExamLifecycle::READY) {
            return $this->errorResponse('Only a Ready exam (with no attempts) can be returned to Draft.', 409);
        }

        if (ExamAttempt::where('exam_id', $exam->id)->exists()) {
            return $this->errorResponse('This exam already has attempts and cannot return to Draft.', 409);
        }

        $exam->forceFill(['lifecycle_status' => ExamLifecycle::DRAFT])->save();

        return $this->successResponse($this->decorate($exam->fresh()), 'Exam returned to Draft.');
    }

    /* ── password ────────────────────────────────────────────── */

    public function setPassword(Request $request, int $id): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        if ($guard = $this->assertNotStarted($exam)) {
            return $guard;
        }

        $validated = $request->validate([
            'exam_password' => 'required|string|min:4|max:100',
        ]);

        RealExamPasswordService::setPassword($exam, $validated['exam_password']);

        return $this->successResponse(
            ['has_password' => true],
            'Exam password updated. It is stored as a one-way hash and never returned by any API.'
        );
    }

    /* ── monitoring ──────────────────────────────────────────── */

    public function attempts(Request $request, int $id): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        $filter = $request->query('filter', 'all');

        $query = ExamAttempt::where('exam_id', $exam->id)
            ->with('user:id,name,email')
            ->orderByDesc('start_time');

        if ($filter === 'ongoing') {
            $query->where('attempt_status', 'active');
        } elseif ($filter === 'completed') {
            $query->whereIn('attempt_status', ['submitted', 'completed', 'graded']);
        }

        $attempts = $query->paginate(min(max((int) $request->query('per_page', 20), 1), 100));

        $attempts->getCollection()->transform(function (ExamAttempt $attempt) {
            return [
                'id' => $attempt->id,
                'student' => $attempt->user ? [
                    'id' => $attempt->user->id,
                    'name' => $attempt->user->name,
                    'email' => $attempt->user->email,
                ] : null,
                'attempt_number' => $attempt->attempt_number ?? 1,
                'status' => $attempt->attempt_status ?? $attempt->status,
                'score' => $attempt->score,
                'total_questions' => $attempt->total_questions,
                'correct_answers' => $attempt->correct_answers,
                'violation_score' => $attempt->violation_score ?? 0,
                'start_time' => $attempt->start_time ?? null,
                'expires_at' => $attempt->expires_at ?? null,
                'end_time' => $attempt->end_time ?? null,
                'is_ongoing' => ($attempt->attempt_status ?? '') === 'active',
            ];
        });

        return $this->successResponse($attempts);
    }

    /* ── assignment (department-based) ────────────────────────── */

    public function assignStudents(Request $request, int $id): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        if ($guard = $this->assertNotStarted($exam)) {
            return $guard;
        }

        $validated = $request->validate([
            'student_ids' => 'required|array|min:1|max:1000',
            'student_ids.*' => 'integer|exists:users,id',
        ]);

        $teacher = $request->user();
        $examDepartmentId = $exam->department_id;

        if (! $examDepartmentId) {
            return $this->errorResponse('This exam has no target department. Assign students after setting a department.', 400);
        }

        // Fetch all students in the target department for validation
        $departmentStudents = User::where('role_id', Role::where('slug', 'student')->value('id'))
            ->where('department_id', $examDepartmentId)
            ->where('is_active', true)
            ->pluck('id')
            ->flip();

        $assigned = [];
        $skipped = [];

        foreach (array_unique(array_map('intval', $validated['student_ids'])) as $studentId) {
            // Validate student belongs to the exam's target department
            if (! isset($departmentStudents[$studentId])) {
                $student = User::find($studentId);
                $reason = $student 
                    ? ($student->department_id !== $examDepartmentId 
                        ? 'Student is not in the exam\'s target department.' 
                        : 'Student is not active or is not a student role.')
                    : 'Student not found.';
                $skipped[] = ['student_id' => $studentId, 'reason' => $reason];
                continue;
            }

            $existing = ExamStudent::where('exam_id', $exam->id)->where('student_id', $studentId)->first();

            if ($existing) {
                if (! $existing->is_active) {
                    $existing->update(['is_active' => true]);
                    $assigned[] = $studentId;
                } else {
                    $skipped[] = ['student_id' => $studentId, 'reason' => 'Already assigned.'];
                }
                continue;
            }

            ExamStudent::create([
                'exam_id' => $exam->id,
                'student_id' => $studentId,
                'assigned_by' => $teacher->id,
                'is_active' => true,
            ]);
            $assigned[] = $studentId;
        }

        $this->mirrorAudience($exam);

        return $this->successResponse([
            'assigned' => $assigned,
            'skipped' => $skipped,
            'total_assigned' => ExamStudent::where('exam_id', $exam->id)->where('is_active', true)->count(),
        ], 'Assignment completed.');
    }

    public function unassignStudent(Request $request, int $id, int $studentId): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        if ($guard = $this->assertNotStarted($exam)) {
            return $guard;
        }

        $assignment = ExamStudent::where('exam_id', $exam->id)
            ->where('student_id', $studentId)
            ->first();

        if (! $assignment) {
            return $this->errorResponse('Student is not assigned to this exam.', 404);
        }

        $assignment->update(['is_active' => false]);
        $this->mirrorAudience($exam);

        return $this->successResponse(null, 'Student unassigned.');
    }

    public function assignedStudents(Request $request, int $id): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $id);

        if (! $exam) {
            return $this->notFound();
        }

        $assignments = ExamStudent::where('exam_id', $exam->id)
            ->where('is_active', true)
            ->with('student:id,name,email,department_id,is_active')
            ->paginate(min(max((int) $request->query('per_page', 20), 1), 100));

        return $this->successResponse($assignments);
    }

    /**
     * Department student picker for exam assignment.
     *
     * Returns a paginated list of students belonging to a specific department,
     * searchable by name or email. This enables teachers to select students
     * from the exam's target department for assignment.
     */
    public function departmentStudents(Request $request, int $departmentId): JsonResponse
    {
        $department = Department::find($departmentId);

        if (! $department) {
            return $this->errorResponse('Department not found.', 404);
        }

        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $studentRoleId = Role::where('slug', 'student')->value('id');

        $query = User::where('role_id', $studentRoleId)
            ->where('department_id', $departmentId)
            ->where('is_active', true)
            ->select('id', 'name', 'email', 'department_id', 'is_active');

        // Search by name or email if provided
        if (! empty($validated['search'])) {
            $searchTerm = trim($validated['search']);
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        $perPage = (int) ($validated['per_page'] ?? 20);
        $perPage = min(max($perPage, 1), 100);

        $students = $query->orderBy('name')->paginate($perPage);

        return $this->successResponse($students);
    }

    /**
     * Grade an essay/matching question for a teacher-owned exam.
     *
     * Teachers can only grade attempts on exams they created. This endpoint
     * accepts grading data for individual questions and recalculates the attempt
     * score accordingly.
     */
    public function gradeAttempt(Request $request, int $examId, int $attemptId): JsonResponse
    {
        $exam = $this->findGovernedExam($request, $examId);

        if (! $exam) {
            return $this->notFound();
        }

        $attempt = ExamAttempt::where('id', $attemptId)
            ->where('exam_id', $examId)
            ->first();

        if (! $attempt) {
            return $this->errorResponse('Attempt not found for this exam.', 404);
        }

        $gradableStatuses = ['completed', 'submitted', 'graded'];
        $currentStatus = $attempt->attempt_status ?? $attempt->status ?? '';
        if (!in_array($currentStatus, $gradableStatuses, true)) {
            return $this->errorResponse(
                'Can only grade completed or submitted attempts. Current status: ' . $currentStatus,
                422
            );
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
            'answers' => 'required|array|max:100',
            'answers.*.question_id' => 'required|integer|exists:questions,id',
            'answers.*.is_correct' => 'required|boolean',
            'answers.*.points' => 'required|integer|min:0',
            'answers.*.grading_notes' => 'nullable|string|max:1000',
        ]);

        $examQuestionPoints = DB::table('exam_questions')
            ->where('exam_id', $examId)
            ->pluck('points', 'question_id')
            ->all();

        // Enforce: Awarded points never exceed the question's maximum
        foreach ($validated['answers'] as $answerData) {
            $qMax = $examQuestionPoints[$answerData['question_id']]
                ?? DB::table('questions')->where('id', $answerData['question_id'])->value('points')
                ?? 1;
            if ($answerData['points'] > $qMax) {
                return $this->errorResponse(
                    "Awarded points ({$answerData['points']}) exceed maximum ({$qMax}) for question #{$answerData['question_id']}.",
                    422
                );
            }
        }

        $graded = [];
        $skipped = [];

        foreach ($validated['answers'] as $answerData) {
            $studentAnswer = StudentAnswer::where('attempt_id', $attemptId)
                ->where('question_id', $answerData['question_id'])
                ->first();

            if (! $studentAnswer) {
                $skipped[] = ['question_id' => $answerData['question_id'], 'reason' => 'No answer found for this question.'];
                continue;
            }

            $studentAnswer->update([
                'is_correct' => $answerData['is_correct'],
                'points' => $answerData['points'],
                'graded_at' => now(),
                'graded_by' => $request->user()->id,
                'metadata' => array_filter(array_merge(
                    is_array($studentAnswer->metadata) ? $studentAnswer->metadata : [],
                    isset($answerData['grading_notes'])
                        ? ['grading_notes' => $answerData['grading_notes']]
                        : []
                )) ?: null,
            ]);

            $graded[] = $answerData['question_id'];
        }

        // Recalculate attempt score
        $totalScore = StudentAnswer::where('attempt_id', $attemptId)->sum('points');
        $maxPoints = DB::table('exam_questions')
            ->where('exam_id', $examId)
            ->sum('points');
        $percentageScore = $maxPoints > 0 ? round(($totalScore / $maxPoints) * 100, 2) : 0;

        $correctAnswers = StudentAnswer::where('attempt_id', $attemptId)->where('is_correct', true)->count();
        $wrongAnswers = StudentAnswer::where('attempt_id', $attemptId)->where('is_correct', false)->count();

        $passMark = (int) ($attempt->pass_mark ?? $exam->passing_percentage ?? 50);
        $passed = (float) $percentageScore >= (float) $passMark;

        $attempt->update([
            'score' => $percentageScore,
            'correct_answers' => $correctAnswers,
            'wrong_answers' => $wrongAnswers,
            'pass_mark' => $passMark,
            'passed' => $passed,
            'attempt_status' => 'graded',
        ]);

        // Audit trail: original value, updated value, reason, grader, timestamp.
        \App\Models\UserActivityLog::create([
            'user_id' => $request->user()->id,
            'activity_type' => 'exam_attempt_graded',
            'reference_id' => (int) $attempt->id,
            'description' => "Graded attempt #{$attempt->id} on exam #{$examId}",
            'metadata' => [
                'attempt_id' => (int) $attempt->id,
                'exam_id' => (int) $examId,
                'question_ids' => $graded,
                'original_score' => $attempt->getOriginal('score'),
                'new_score' => $percentageScore,
                'reason' => $validated['reason'] ?? null,
                'graded_by' => $request->user()->id,
                'graded_at' => now()->toDateTimeString(),
            ],
        ]);

        return $this->successResponse([
            'graded' => $graded,
            'skipped' => $skipped,
            'updated_score' => $percentageScore,
            'correct_answers' => $correctAnswers,
            'wrong_answers' => $wrongAnswers,
            'total_points' => $totalScore,
            'max_points' => $maxPoints,
            'pass_mark' => $passMark,
            'passed' => $passed,
        ], 'Grading completed.');
    }

    /**
     * Keep the catalogue entitlement (audience=specific + audience_assignments)
     * in sync with the exam_students roster so assigned students can SEE the
     * exam in their portal while everyone else never sees it.
     */
    private function mirrorAudience(Exam $exam): void
    {
        $activeIds = ExamStudent::where('exam_id', $exam->id)
            ->where('is_active', true)
            ->pluck('student_id')
            ->map(fn ($v) => (int) $v)
            ->all();

        $exam->audience = 'specific';
        $exam->syncAudienceUsers($activeIds);
    }
}
