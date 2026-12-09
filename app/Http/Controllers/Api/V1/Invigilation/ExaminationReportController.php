<?php

namespace App\Http\Controllers\Api\V1\Invigilation;

use App\Models\DepartmentAppointment;
use App\Models\Exam;
use App\Models\ExaminationReport;
use App\Models\ExamSection;
use App\Models\InvigilatorAssignment;
use App\Services\Invigilation\ExaminationReportService;
use App\Services\Invigilation\InvigilationAccess;
use App\Services\Invigilation\InvigilationNotifier;
use App\Services\Invigilation\InvigilatorAssignmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Read + review access to invigilation reports.
 *
 * Scope: admin (all), Department Head & committee (their departments), the
 * examination's creating teacher (their own exams), invigilators (their own
 * reports). Every listing applies that scope in SQL, never after the fact.
 */
class ExaminationReportController extends BaseInvigilationController
{
    public function __construct(
        InvigilationAccess $access,
        private ExaminationReportService $reports,
        private InvigilatorAssignmentService $assignments,
        private InvigilationNotifier $notifier,
    ) {
        parent::__construct($access);
    }

    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();

        $validated = $this->validated($request, [
            'exam_id' => ['nullable', 'integer'],
            'course_id' => ['nullable', 'integer'],
            'section_id' => ['nullable', 'integer'],
            'invigilator_id' => ['nullable', 'integer'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'status' => ['nullable', 'in:draft,submitted,reviewed,clarification_requested,superseded'],
            'department_id' => ['nullable', 'integer'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = ExaminationReport::query()
            ->current()
            ->with([
                'exam:id,exam_title,active_from,active_until,created_by,department_id,course_id',
                'exam.course:id,name,code',
                'section:id,title,order',
                'invigilator:id,name,email',
            ])
            ->orderByDesc('submitted_at')
            ->orderByDesc('id');

        $this->applyScope($query, $actor, $validated['department_id'] ?? null);

        if (! empty($validated['exam_id'])) {
            $query->where('exam_id', $validated['exam_id']);
        }
        if (! empty($validated['section_id'])) {
            $query->where('exam_section_id', $validated['section_id']);
        }
        if (! empty($validated['invigilator_id'])) {
            $query->where('invigilator_id', $validated['invigilator_id']);
        }
        if (! empty($validated['course_id'])) {
            $query->whereHas('exam', fn ($q) => $q->where('course_id', $validated['course_id']));
        }
        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }
        if (! empty($validated['date_from'])) {
            $query->whereHas('exam', fn ($q) => $q->where('active_from', '>=', Carbon::parse($validated['date_from'])->startOfDay()));
        }
        if (! empty($validated['date_to'])) {
            $query->whereHas('exam', fn ($q) => $q->where('active_from', '<=', Carbon::parse($validated['date_to'])->endOfDay()));
        }

        $perPage = (int) ($validated['per_page'] ?? 20);
        $page = max(1, (int) $request->query('page', 1));
        $total = (clone $query)->count();

        $items = $query->forPage($page, $perPage)->get()->map(fn (ExaminationReport $report) => [
            'id' => $report->id,
            'status' => $report->status,
            'revision_number' => $report->revision_number,
            'exam' => [
                'id' => $report->exam_id,
                'exam_title' => $report->exam?->exam_title,
                'exam_date' => optional($report->exam?->active_from)->toDateString(),
                'course' => $report->exam?->course?->name,
                'course_code' => $report->exam?->course?->code,
            ],
            'section' => $report->section?->title,
            'invigilator' => [
                'id' => $report->invigilator_id,
                'name' => $report->invigilator?->name,
            ],
            'attendance' => [
                'registered' => $report->total_registered,
                'present' => $report->total_present,
                'absent' => $report->total_absent,
                'late' => $report->total_late,
            ],
            'incidents_count' => $report->incidents()->count(),
            'submitted_at' => optional($report->submitted_at)->toIso8601String(),
            'reviewed_at' => optional($report->reviewed_at)->toIso8601String(),
        ])->all();

        return $this->successResponse([
            'items' => $items,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => (int) ceil(max(1, $total) / $perPage),
            ],
        ]);
    }

    public function show(Request $request, int $reportId): JsonResponse
    {
        $report = ExaminationReport::find($reportId);

        if (! $report) {
            return $this->notFoundResponse('Report not found.');
        }

        if (! $this->access->canViewReports($request->user(), $report->exam)) {
            return $this->forbiddenResponse('You do not have access to this report.');
        }

        return $this->successResponse(array_merge($this->reportPayload($report), [
            'can_review' => $this->access->canManageInvigilators($request->user(), $report->exam),
            'can_comment' => true,
            'can_edit' => $this->reports->canEdit($request->user(), $report),
        ]));
    }

    /** Department Head review: comment / reviewed / clarification / correction. */
    public function review(Request $request, int $reportId): JsonResponse
    {
        $report = ExaminationReport::find($reportId);

        if (! $report) {
            return $this->notFoundResponse('Report not found.');
        }

        $validated = $this->validated($request, [
            'action' => ['required', 'in:reviewed,clarification_requested,correction_requested,comment'],
            'comments' => ['nullable', 'string', 'max:4000'],
        ]);

        $updated = $this->reports->review(
            $request->user(),
            $report,
            $validated['action'],
            $validated['comments'] ?? null,
        );

        return $this->successResponse($this->reportPayload($updated), 'Review recorded.');
    }

    /** Read-only comment from the creating teacher or committee. */
    public function comment(Request $request, int $reportId): JsonResponse
    {
        $report = ExaminationReport::find($reportId);

        if (! $report) {
            return $this->notFoundResponse('Report not found.');
        }

        $validated = $this->validated($request, [
            'comments' => ['required', 'string', 'max:4000'],
        ]);

        $review = $this->reports->comment($request->user(), $report, $validated['comments']);

        return $this->successResponse([
            'id' => $review->id,
            'capacity' => $review->reviewer_capacity,
            'comments' => $review->comments,
            'created_at' => optional($review->created_at)->toIso8601String(),
        ], 'Comment added.');
    }

    /** Dashboard cards for the acting Department Head (or admin). */
    public function summary(Request $request): JsonResponse
    {
        $actor = $request->user();

        $departmentIds = [];
        if (! $this->access->isAdmin($actor)) {
            $departmentIds = DepartmentAppointment::query()
                ->effective()
                ->where('user_id', $actor->id)
                ->where('position', DepartmentAppointment::POSITION_HEAD)
                ->pluck('department_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if ($departmentIds === []) {
                return $this->forbiddenResponse('You are not an appointed Department Head.');
            }
        }

        $examQuery = Exam::query()
            ->whereHas('approval', fn ($q) => $q->where('status', 'approved'));

        if ($departmentIds !== []) {
            $examQuery->whereIn('department_id', $departmentIds);
        }

        $examIds = $examQuery->pluck('id')->all();

        $assignments = InvigilatorAssignment::query()->active()->whereIn('exam_id', $examIds);
        $reports = ExaminationReport::query()->current()->whereIn('exam_id', $examIds);

        $expected = (clone $assignments)->count();
        $submitted = (clone $reports)->whereIn('status', ['submitted', 'reviewed', 'clarification_requested'])->count();

        return $this->successResponse([
            'examinations' => count($examIds),
            'assigned_invigilators' => (clone $assignments)->distinct('invigilator_id')->count('invigilator_id'),
            'reports_expected' => $expected,
            'reports_submitted' => $submitted,
            'reports_pending' => max(0, $expected - $submitted),
            'reports_reviewed' => (clone $reports)->where('status', 'reviewed')->count(),
            'clarifications_open' => (clone $reports)->where('status', 'clarification_requested')->count(),
            'incidents_reported' => \App\Models\ExaminationReportIncident::query()
                ->whereHas('report', fn ($q) => $q->current()->whereIn('exam_id', $examIds))
                ->count(),
        ]);
    }

    /** Sections with a live invigilator but no submitted report. */
    public function missing(Request $request): JsonResponse
    {
        $actor = $request->user();

        $examIds = $this->scopedExamIds($actor);

        $rows = InvigilatorAssignment::query()
            ->active()
            ->whereIn('exam_id', $examIds)
            ->with(['exam:id,exam_title,active_from', 'invigilator:id,name', 'section:id,title,order'])
            ->get()
            ->filter(function (InvigilatorAssignment $assignment) {
                return ! ExaminationReport::query()
                    ->current()
                    ->where('exam_id', $assignment->exam_id)
                    ->where('exam_section_id', $assignment->exam_section_id)
                    ->where('invigilator_id', $assignment->invigilator_id)
                    ->whereIn('status', ['submitted', 'reviewed', 'clarification_requested'])
                    ->exists();
            })
            ->map(fn (InvigilatorAssignment $assignment) => [
                'assignment_id' => $assignment->id,
                'exam_id' => $assignment->exam_id,
                'exam_title' => $assignment->exam?->exam_title,
                'exam_date' => optional($assignment->exam?->active_from)->toDateString(),
                'section' => $assignment->section?->title,
                'invigilator' => $assignment->invigilator?->name,
                'invigilator_id' => $assignment->invigilator_id,
            ])
            ->values();

        return $this->successResponse([
            'items' => $rows->all(),
            'count' => $rows->count(),
        ]);
    }

    /** Send the pending-report reminder to the acting Department Head. */
    public function remindPending(Request $request): JsonResponse
    {
        $validated = $this->validated($request, [
            'exam_id' => ['required', 'integer', 'exists:exams,id'],
        ]);

        $exam = Exam::find($validated['exam_id']);

        if (! $this->access->canManageInvigilators($request->user(), $exam)) {
            return $this->forbiddenResponse('Only the Department Head of this examination\'s department can request reminders.');
        }

        $pending = InvigilatorAssignment::query()
            ->active()
            ->where('exam_id', $exam->id)
            ->get()
            ->filter(fn (InvigilatorAssignment $assignment) => ! ExaminationReport::query()
                ->current()
                ->where('exam_id', $assignment->exam_id)
                ->where('exam_section_id', $assignment->exam_section_id)
                ->where('invigilator_id', $assignment->invigilator_id)
                ->whereIn('status', ['submitted', 'reviewed', 'clarification_requested'])
                ->exists())
            ->count();

        $this->notifier->pendingReportReminder($exam, $pending);

        return $this->successResponse(['pending' => $pending], 'Pending-report reminder sent.');
    }

    /** Printable / downloadable PDF of one report. */
    public function pdf(Request $request, int $reportId)
    {
        $report = ExaminationReport::find($reportId);

        if (! $report) {
            return $this->notFoundResponse('Report not found.');
        }

        if (! $this->access->canViewReports($request->user(), $report->exam)) {
            return $this->forbiddenResponse('You do not have access to this report.');
        }

        $payload = $this->reportPayload($report);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.examination-report', [
            'report' => $payload,
            'status' => $this->assignments->statusFor($report->exam),
            'generatedAt' => now()->toDateTimeString(),
        ])->setPaper('a4');

        return $pdf->download('invigilation-report-'.$report->id.'.pdf');
    }

    /**
     * Apply the caller's report scope.
     */
    private function applyScope($query, $actor, ?int $departmentId = null): void
    {
        if ($this->access->isAdmin($actor)) {
            if ($departmentId !== null) {
                $query->whereHas('exam', fn ($q) => $q->where('department_id', $departmentId));
            }

            return;
        }

        $departmentIds = $this->access->reportDepartmentIds($actor);

        $query->where(function ($q) use ($actor, $departmentIds, $departmentId) {
            // Invigilator: only their own reports.
            $q->where('invigilator_id', $actor->id);

            // Creating teacher: every report of an exam they created.
            $q->orWhereHas('exam', fn ($exam) => $exam->where('created_by', $actor->id));

            if ($departmentIds !== []) {
                $scoped = $departmentId !== null
                    ? array_values(array_intersect($departmentIds, [$departmentId]))
                    : $departmentIds;

                if ($scoped !== []) {
                    $q->orWhereHas('exam', fn ($exam) => $exam->whereIn('department_id', $scoped));
                }
            }
        });
    }

    /** @return int[] */
    private function scopedExamIds($actor): array
    {
        if ($this->access->isAdmin($actor)) {
            return Exam::query()->pluck('id')->all();
        }

        $query = Exam::query();
        $departmentIds = $this->access->reportDepartmentIds($actor);

        $query->where(function ($q) use ($actor, $departmentIds) {
            $q->where('created_by', $actor->id);

            if ($departmentIds !== []) {
                $q->orWhereIn('department_id', $departmentIds);
            }

            $q->orWhereIn('id', InvigilatorAssignment::query()
                ->active()
                ->where('invigilator_id', $actor->id)
                ->pluck('exam_id'));
        });

        return $query->pluck('id')->all();
    }
}
