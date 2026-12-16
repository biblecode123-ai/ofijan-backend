<?php

namespace App\Http\Controllers\Api\V1\Invigilation;

use App\Models\DepartmentAppointment;
use App\Models\Exam;
use App\Models\ExamApproval;
use App\Models\ExaminationReport;
use App\Models\ExamSection;
use App\Models\ExamStudent;
use App\Models\InvigilatorAssignment;
use App\Models\InvigilatorAssignmentEvent;
use App\Models\User;
use App\Services\Invigilation\InvigilationAccess;
use App\Services\Invigilation\InvigilatorAssignmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Department Head: approved examinations, section assignment and history.
 */
class DepartmentInvigilatorController extends BaseInvigilationController
{
    public function __construct(
        InvigilationAccess $access,
        private InvigilatorAssignmentService $assignments,
    ) {
        parent::__construct($access);
    }

    /** Approved examinations of the acting head's department(s). */
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();
        $departmentIds = $this->headDepartmentIds($actor);

        if ($departmentIds === [] && ! $this->access->isAdmin($actor)) {
            return $this->forbiddenResponse('You are not an appointed Department Head.');
        }

        $validated = $this->validated($request, [
            'status' => ['nullable', 'in:not_assigned,partially_assigned,fully_assigned,assignment_updated'],
            'search' => ['nullable', 'string', 'max:150'],
            'department_id' => ['nullable', 'integer'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Exam::query()
            ->whereHas('approval', fn ($q) => $q->where('status', ExamApproval::STATUS_APPROVED))
            ->with(['category:id,name', 'course:id,name,code', 'department:id,name,abbreviation'])
            ->orderByDesc('active_from')
            ->orderByDesc('id');

        if ($this->access->isAdmin($actor)) {
            if (! empty($validated['department_id'])) {
                $query->where('department_id', $validated['department_id']);
            }
        } else {
            $query->whereIn('department_id', $departmentIds);
        }

        if (! empty($validated['search'])) {
            $term = '%'.$validated['search'].'%';
            $query->where(function ($q) use ($term) {
                $q->where('exam_title', 'like', $term)
                    ->orWhereHas('course', fn ($c) => $c->where('name', 'like', $term)->orWhere('code', 'like', $term));
            });
        }

        $rows = $query->get()
            ->map(function (Exam $exam) {
                $status = $this->assignments->statusFor($exam);

                return array_merge($this->examPayload($exam, $status), [
                    'assigned_invigilators' => InvigilatorAssignment::query()
                        ->active()
                        ->where('exam_id', $exam->id)
                        ->distinct('invigilator_id')
                        ->count('invigilator_id'),
                ]);
            });

        if (! empty($validated['status'])) {
            $rows = $rows->where('assignment_status.status', $validated['status'])->values();
        }

        $perPage = (int) ($validated['per_page'] ?? 20);
        $page = max(1, (int) $request->query('page', 1));
        $total = $rows->count();

        return $this->successResponse([
            'items' => $rows->forPage($page, $perPage)->values()->all(),
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => (int) ceil($total / $perPage),
            ],
        ]);
    }

    /** One examination: sections, live assignments, eligible teachers, history. */
    public function show(Request $request, int $examId): JsonResponse
    {
        $exam = Exam::find($examId);

        if (! $exam) {
            return $this->notFoundResponse('Examination not found.');
        }

        if (! $this->access->canManageInvigilators($request->user(), $exam)) {
            return $this->forbiddenResponse('Only the Department Head of this examination\'s department can manage its invigilators.');
        }

        $approved = $this->access->isApproved($exam);
        $students = ExamStudent::where('exam_id', $exam->id)->where('is_active', true)->count();

        $sections = ExamSection::where('exam_id', $exam->id)
            ->orderBy('order')
            ->get()
            ->map(function (ExamSection $section) use ($students, $exam) {
                $assignments = InvigilatorAssignment::query()
                    ->active()
                    ->where('exam_id', $exam->id)
                    ->where('exam_section_id', $section->id)
                    ->with(['invigilator:id,name,email'])
                    ->get();

                $reports = ExaminationReport::query()
                    ->current()
                    ->where('exam_id', $exam->id)
                    ->where('exam_section_id', $section->id)
                    ->get(['id', 'invigilator_id', 'status', 'submitted_at']);

                return array_merge($this->sectionPayload($section, $students), [
                    'assignments' => $assignments->map(fn (InvigilatorAssignment $a) => $this->assignmentPayload($a))->all(),
                    'invigilators' => $assignments->pluck('invigilator.name')->filter()->values()->all(),
                    'reports_count' => $reports->whereIn('status', [
                        ExaminationReport::STATUS_SUBMITTED,
                        ExaminationReport::STATUS_REVIEWED,
                        ExaminationReport::STATUS_CLARIFICATION,
                    ])->count(),
                    'is_assigned' => $assignments->isNotEmpty(),
                ]);
            });

        return $this->successResponse([
            'exam' => $this->examPayload($exam, $this->assignments->statusFor($exam)),
            'is_approved' => $approved,
            'approval' => ExamApproval::where('exam_id', $exam->id)->first(['status', 'submitted_at', 'decided_at', 'remarks']),
            'students_count' => $students,
            'sections' => $sections->all(),
            'eligible_teachers' => $this->eligibleTeacherList($exam),
            'history' => $this->historyPayload($exam),
        ]);
    }

    /** Searchable eligible-teacher list for the assignment dialog. */
    public function eligibleTeachers(Request $request, int $examId): JsonResponse
    {
        $exam = Exam::find($examId);

        if (! $exam) {
            return $this->notFoundResponse('Examination not found.');
        }

        if (! $this->access->canManageInvigilators($request->user(), $exam)) {
            return $this->forbiddenResponse('Only the Department Head of this examination\'s department can view eligible invigilators.');
        }

        $validated = $this->validated($request, [
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        return $this->successResponse($this->eligibleTeacherList($exam, $validated['search'] ?? null));
    }

    /** Assign one or more invigilators to a section. */
    public function assign(Request $request, int $examId, int $sectionId): JsonResponse
    {
        $exam = Exam::find($examId);

        if (! $exam) {
            return $this->notFoundResponse('Examination not found.');
        }

        $section = ExamSection::where('exam_id', $exam->id)->find($sectionId);

        if (! $section) {
            return $this->notFoundResponse('Section not found for this examination.');
        }

        $validated = $this->validated($request, [
            'invigilator_ids' => ['required', 'array', 'min:1'],
            'invigilator_ids.*' => ['integer', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'confirm' => ['accepted'],
        ]);

        // Department scope first so the error is 403 rather than 422.
        $this->assignments->assertManageable($request->user(), $exam);

        $created = $this->assignments->assign(
            $request->user(),
            $exam,
            $section,
            $validated['invigilator_ids'],
            $validated['notes'] ?? null,
        );

        return $this->successResponse([
            'assigned' => array_map(fn (InvigilatorAssignment $a) => $this->assignmentPayload($a), $created),
            'assignment_status' => $this->assignments->statusFor($exam),
        ], $created === []
            ? 'Those invigilators were already assigned to this section.'
            : 'Invigilators assigned and notified.');
    }

    /** Remove an assignment, recording the reason. */
    public function remove(Request $request, int $assignmentId): JsonResponse
    {
        $assignment = InvigilatorAssignment::active()->find($assignmentId);

        if (! $assignment) {
            return $this->notFoundResponse('Active assignment not found.');
        }

        $validated = $this->validated($request, [
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $this->assignments->assertManageable($request->user(), $assignment->exam);

        $removed = $this->assignments->remove($request->user(), $assignment, $validated['reason']);

        return $this->successResponse([
            'assignment_id' => $removed->id,
            'status' => InvigilatorAssignment::STATUS_REMOVED,
            'assignment_status' => $this->assignments->statusFor($assignment->exam),
        ], 'Invigilator removed. The reason was recorded.');
    }

    public function history(Request $request, int $examId): JsonResponse
    {
        $exam = Exam::find($examId);

        if (! $exam) {
            return $this->notFoundResponse('Examination not found.');
        }

        if (! $this->access->canManageInvigilators($request->user(), $exam)) {
            return $this->forbiddenResponse('Only the Department Head of this examination\'s department can view its assignment history.');
        }

        return $this->successResponse($this->historyPayload($exam));
    }

    /** @return int[] */
    private function headDepartmentIds(User $actor): array
    {
        return DepartmentAppointment::query()
            ->effective()
            ->where('user_id', $actor->id)
            ->where('position', DepartmentAppointment::POSITION_HEAD)
            ->pluck('department_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    private function eligibleTeacherList(Exam $exam, ?string $search = null): array
    {
        if (! $exam->department_id) {
            return [];
        }

        $query = User::query()
            ->where('department_id', $exam->department_id)
            ->where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('slug', 'teacher'))
            ->with('role:id,slug,name')
            ->orderBy('name');

        if ($search) {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('id', 'like', $term);
            });
        }

        return $query->get()->map(fn (User $teacher) => [
            'id' => $teacher->id,
            'name' => $teacher->name,
            'email' => $teacher->email,
            'staff_id' => $teacher->id,
            'existing_assignments' => InvigilatorAssignment::query()
                ->active()
                ->where('invigilator_id', $teacher->id)
                ->count(),
        ])->all();
    }

    private function historyPayload(Exam $exam): array
    {
        return InvigilatorAssignmentEvent::query()
            ->where('exam_id', $exam->id)
            ->with(['invigilator:id,name', 'actor:id,name'])
            ->orderByDesc('created_at')
            ->limit(100)
            ->get()
            ->map(fn (InvigilatorAssignmentEvent $event) => [
                'id' => $event->id,
                'action' => $event->action,
                'invigilator' => $event->invigilator?->name,
                'actor' => $event->actor?->name,
                'exam_section_id' => $event->exam_section_id,
                'reason' => $event->reason,
                'created_at' => optional($event->created_at)->toIso8601String(),
            ])->all();
    }
}
