<?php

namespace App\Http\Controllers\Api\V1\Invigilation;

use App\Models\Exam;
use App\Models\ExamApproval;
use App\Models\ExamApprovalEvent;
use App\Models\InvigilatorAssignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Departmental examination approval.
 *
 *   teacher submits → committee member approves/rejects
 *
 * Invigilator assignment is gated on the approved status written here.
 */
class ApprovalController extends BaseInvigilationController
{
    public function show(Request $request, int $examId): JsonResponse
    {
        $exam = Exam::find($examId);

        if (! $exam) {
            return $this->notFoundResponse('Examination not found.');
        }

        $actor = $request->user();

        if (! $this->access->canSubmitForApproval($actor, $exam)
            && ! $this->access->canDecideApproval($actor, $exam)) {
            return $this->forbiddenResponse('You cannot view this examination approval.');
        }

        $approval = ExamApproval::where('exam_id', $exam->id)->first();

        return $this->successResponse([
            'exam_id' => $exam->id,
            'exam_title' => $exam->exam_title,
            'department_id' => $exam->department_id,
            'status' => $approval?->status ?? 'not_submitted',
            'submitted_at' => optional($approval?->submitted_at)->toIso8601String(),
            'submitted_by' => $approval?->submitted_by,
            'decided_at' => optional($approval?->decided_at)->toIso8601String(),
            'decided_by' => $approval?->decided_by,
            'remarks' => $approval?->remarks,
            'history' => ExamApprovalEvent::where('exam_id', $exam->id)
                ->orderBy('created_at')
                ->get()
                ->map(fn (ExamApprovalEvent $event) => [
                    'id' => $event->id,
                    'action' => $event->action,
                    'actor_id' => $event->actor_id,
                    'from_status' => $event->from_status,
                    'to_status' => $event->to_status,
                    'remarks' => $event->remarks,
                    'created_at' => optional($event->created_at)->toIso8601String(),
                ])->all(),
        ]);
    }

    public function submit(Request $request, int $examId): JsonResponse
    {
        $exam = Exam::find($examId);

        if (! $exam) {
            return $this->notFoundResponse('Examination not found.');
        }

        $actor = $request->user();

        if (! $this->access->canSubmitForApproval($actor, $exam)) {
            return $this->forbiddenResponse('Only the teacher who created this examination can submit it for approval.');
        }

        if (! $exam->department_id) {
            return $this->validationErrorResponse([
                'department_id' => 'Assign this examination to a department before submitting it for approval.',
            ]);
        }

        $current = ExamApproval::where('exam_id', $exam->id)->first();

        if ($current && $current->status === ExamApproval::STATUS_APPROVED) {
            return $this->validationErrorResponse([
                'exam' => 'This examination is already approved.',
            ], 'This examination is already approved.');
        }

        $validated = $this->validated($request, [
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $approval = DB::transaction(function () use ($exam, $actor, $validated, $current) {
            $from = $current?->status;

            $approval = ExamApproval::updateOrCreate(
                ['exam_id' => $exam->id],
                [
                    'department_id' => $exam->department_id,
                    'status' => ExamApproval::STATUS_SUBMITTED,
                    'submitted_by' => $actor->id,
                    'submitted_at' => now(),
                    'decided_by' => null,
                    'decided_at' => null,
                    'remarks' => $validated['remarks'] ?? null,
                ],
            );

            ExamApprovalEvent::create([
                'exam_id' => $exam->id,
                'actor_id' => $actor->id,
                'action' => 'submitted',
                'from_status' => $from,
                'to_status' => ExamApproval::STATUS_SUBMITTED,
                'remarks' => $validated['remarks'] ?? null,
                'created_at' => now(),
            ]);

            return $approval;
        });

        return $this->successResponse([
            'exam_id' => $exam->id,
            'status' => $approval->status,
            'submitted_at' => optional($approval->submitted_at)->toIso8601String(),
        ], 'Examination submitted to the Department Examination Committee.');
    }

    public function approve(Request $request, int $examId): JsonResponse
    {
        return $this->decide($request, $examId, ExamApproval::STATUS_APPROVED);
    }

    public function reject(Request $request, int $examId): JsonResponse
    {
        return $this->decide($request, $examId, ExamApproval::STATUS_REJECTED);
    }

    /** Committee queue: submitted examinations awaiting a decision. */
    public function queue(Request $request): JsonResponse
    {
        $actor = $request->user();
        $departments = $this->access->reportDepartmentIds($actor);

        $query = ExamApproval::query()
            ->where('status', ExamApproval::STATUS_SUBMITTED)
            ->with(['exam:id,exam_title,department_id,active_from,active_until,created_by', 'submitter:id,name'])
            ->orderBy('submitted_at');

        if (! $this->access->isAdmin($actor)) {
            $query->whereIn('department_id', $departments);
        }

        $rows = $query->get()->map(fn (ExamApproval $approval) => [
            'exam_id' => $approval->exam_id,
            'exam_title' => $approval->exam?->exam_title,
            'department_id' => $approval->department_id,
            'submitted_by' => $approval->submitter?->name,
            'submitted_at' => optional($approval->submitted_at)->toIso8601String(),
            'status' => $approval->status,
        ])->all();

        return $this->successResponse($rows);
    }

    private function decide(Request $request, int $examId, string $status): JsonResponse
    {
        $exam = Exam::find($examId);

        if (! $exam) {
            return $this->notFoundResponse('Examination not found.');
        }

        $actor = $request->user();

        if (! $this->access->canDecideApproval($actor, $exam)) {
            return $this->forbiddenResponse('Only a Department Examination Committee member of this department can decide on this examination.');
        }

        $approval = ExamApproval::where('exam_id', $exam->id)->first();

        if (! $approval || $approval->status !== ExamApproval::STATUS_SUBMITTED) {
            return $this->validationErrorResponse([
                'exam' => 'No pending approval submission exists for this examination.',
            ]);
        }

        $validated = $this->validated($request, [
            'remarks' => [$status === ExamApproval::STATUS_REJECTED ? 'required' : 'nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($approval, $actor, $validated, $status) {
            $from = $approval->status;

            $approval->fill([
                'status' => $status,
                'decided_by' => $actor->id,
                'decided_at' => now(),
                'remarks' => $validated['remarks'] ?? $approval->remarks,
            ])->save();

            ExamApprovalEvent::create([
                'exam_id' => $approval->exam_id,
                'actor_id' => $actor->id,
                'action' => $status,
                'from_status' => $from,
                'to_status' => $status,
                'remarks' => $validated['remarks'] ?? null,
                'created_at' => now(),
            ]);
        });

        return $this->successResponse([
            'exam_id' => $exam->id,
            'status' => $approval->status,
            'decided_at' => optional($approval->decided_at)->toIso8601String(),
            'invigilation_unlocked' => $status === ExamApproval::STATUS_APPROVED,
            'assigned_sections' => InvigilatorAssignment::query()
                ->active()
                ->where('exam_id', $exam->id)
                ->distinct('exam_section_id')
                ->count('exam_section_id'),
        ], $status === ExamApproval::STATUS_APPROVED
            ? 'Examination approved. The Department Head can now assign invigilators.'
            : 'Examination rejected.');
    }
}
