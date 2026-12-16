<?php

namespace App\Http\Controllers\Api\V1\Invigilation;

use App\Models\Exam;
use App\Models\ExaminationReport;
use App\Models\ExaminationReportAttachment;
use App\Models\ExamSection;
use App\Models\ExamStudent;
use App\Models\InvigilatorAssignment;
use App\Services\Invigilation\ExaminationReportService;
use App\Services\Invigilation\InvigilationAccess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * The invigilator's own report: draft, submit, correct, attach evidence.
 *
 * Writes are bound to the live assignment for (exam, section, invigilator), so
 * a teacher who is not assigned cannot create or modify a report at all.
 */
class InvigilatorReportController extends BaseInvigilationController
{
    private const MAX_ATTACHMENT_KB = 5120;

    private const ALLOWED_MIMES = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'image/webp',
        'text/plain',
    ];

    public function __construct(
        InvigilationAccess $access,
        private ExaminationReportService $reports,
    ) {
        parent::__construct($access);
    }

    /** Report form data for one assigned section (prefilled from the DB). */
    public function form(Request $request, int $examId, int $sectionId): JsonResponse
    {
        [$exam, $section, $assignment] = $this->resolveAssigned($request, $examId, $sectionId);

        if ($assignment instanceof JsonResponse) {
            return $assignment;
        }

        $students = ExamStudent::where('exam_id', $exam->id)->where('is_active', true)->count();
        $report = $this->reports->currentReport($assignment);

        return $this->successResponse([
            'exam' => $this->examPayload($exam),
            'section' => $this->sectionPayload($section, $students),
            'assignment' => $this->assignmentPayload($assignment),
            'prefill' => [
                'total_registered' => $report?->total_registered ?? $students,
            ],
            'report' => $report ? $this->reportPayload($report) : null,
            'students' => ExamStudent::where('exam_id', $exam->id)
                ->where('is_active', true)
                ->with('student:id,name,email')
                ->limit(500)
                ->get()
                ->map(fn ($row) => [
                    'id' => $row->student?->id,
                    'name' => $row->student?->name,
                    'email' => $row->student?->email,
                ])->filter(fn ($row) => $row['id'] !== null)->values()->all(),
            'can_submit' => $report === null || $report->isDraft(),
            'can_revise' => $report !== null && ! $report->isDraft() && $this->reports->canEdit($request->user(), $report) === false,
        ]);
    }

    /** Save (or update) the draft. */
    public function saveDraft(Request $request, int $examId, int $sectionId): JsonResponse
    {
        [$exam, $section, $assignment] = $this->resolveAssigned($request, $examId, $sectionId);

        if ($assignment instanceof JsonResponse) {
            return $assignment;
        }

        $data = $this->validated($request, $this->bodyRules());

        $report = $this->reports->saveDraft($request->user(), $assignment, $data);

        return $this->successResponse($this->reportPayload($report), 'Draft saved.');
    }

    /** Submit the final report (from a saved draft or with a complete payload). */
    public function submit(Request $request, int $examId, int $sectionId): JsonResponse
    {
        [$exam, $section, $assignment] = $this->resolveAssigned($request, $examId, $sectionId);

        if ($assignment instanceof JsonResponse) {
            return $assignment;
        }

        $data = $this->validated($request, $this->bodyRules());

        $report = $this->reports->currentReport($assignment);

        if ($report && ! $report->isDraft()) {
            return $this->validationErrorResponse([
                'report' => 'This report was already submitted. Submit a correction instead.',
            ], 'This report was already submitted.');
        }

        if (! $report) {
            $report = $this->reports->saveDraft($request->user(), $assignment, $data);
        }

        $report = $this->reports->submit($request->user(), $report, $data);

        return $this->successResponse($this->reportPayload($report), 'Report submitted.');
    }

    /** Controlled correction: supersedes the submitted report, keeps history. */
    public function revise(Request $request, int $reportId): JsonResponse
    {
        $report = ExaminationReport::find($reportId);

        if (! $report) {
            return $this->notFoundResponse('Report not found.');
        }

        if ((int) $report->invigilator_id !== (int) $request->user()->id) {
            return $this->forbiddenResponse('Only the invigilator who filed this report can revise it.');
        }

        $data = $this->validated($request, $this->bodyRules());

        $revision = $this->reports->submitRevision($request->user(), $report, $data);

        return $this->successResponse($this->reportPayload($revision), 'Correction submitted as revision '.$revision->revision_number.'.');
    }

    /** Replace the incident list while the report is still editable. */
    public function syncIncidents(Request $request, int $reportId): JsonResponse
    {
        $report = ExaminationReport::find($reportId);

        if (! $report) {
            return $this->notFoundResponse('Report not found.');
        }

        if ((int) $report->invigilator_id !== (int) $request->user()->id) {
            return $this->forbiddenResponse('Only the invigilator who filed this report can change its incidents.');
        }

        if (! $this->reports->canEdit($request->user(), $report)) {
            return $this->forbiddenResponse('Submitted reports are immutable; revise the report instead.');
        }

        $validated = $this->validated($request, [
            'incidents' => ['present', 'array', 'max:50'],
            'incidents.*.category' => ['required', 'in:late_arrival,unauthorized_material,communication,technology,disruption,misconduct_allegation,other'],
            'incidents.*.student_id' => ['nullable', 'integer', 'exists:exam_students,student_id'],
            'incidents.*.occurred_at' => ['nullable', 'date'],
            'incidents.*.description' => ['required', 'string', 'max:4000'],
            'incidents.*.action_taken' => ['nullable', 'string', 'max:2000'],
            'incidents.*.severity' => ['nullable', 'in:low,medium,high'],
        ]);

        $this->reports->syncIncidents($request->user(), $report, $validated['incidents']);

        return $this->successResponse($this->reportPayload($report->fresh()), 'Incidents saved.');
    }

    /** Upload supporting evidence for a report or one of its incidents. */
    public function uploadAttachment(Request $request, int $reportId): JsonResponse
    {
        $report = ExaminationReport::find($reportId);

        if (! $report) {
            return $this->notFoundResponse('Report not found.');
        }

        if ((int) $report->invigilator_id !== (int) $request->user()->id) {
            return $this->forbiddenResponse('Only the invigilator who filed this report can attach evidence.');
        }

        $validated = $this->validated($request, [
            'file' => [
                'required',
                'file',
                'max:'.self::MAX_ATTACHMENT_KB,
                'mimes:pdf,jpg,jpeg,png,webp,txt',
            ],
            'incident_id' => ['nullable', 'integer', 'exists:examination_report_incidents,id'],
        ]);

        $file = $request->file('file');
        $mime = (string) $file->getMimeType();

        if (! in_array($mime, self::ALLOWED_MIMES, true)) {
            return $this->validationErrorResponse([
                'file' => 'Unsupported file type. Allowed: PDF, JPEG, PNG, WEBP, TXT.',
            ]);
        }

        $path = $file->store('examination-reports/'.$report->id, 'local');

        $attachment = ExaminationReportAttachment::create([
            'report_id' => $report->id,
            'incident_id' => $validated['incident_id'] ?? null,
            'uploaded_by' => $request->user()->id,
            'original_name' => $file->getClientOriginalName(),
            'stored_path' => $path,
            'mime_type' => $mime,
            'size_bytes' => (int) $file->getSize(),
            'checksum' => hash_file('sha256', $file->getRealPath()) ?: null,
        ]);

        return $this->successResponse([
            'id' => $attachment->id,
            'name' => $attachment->original_name,
            'mime_type' => $attachment->mime_type,
            'size_bytes' => $attachment->size_bytes,
        ], 'Evidence uploaded.');
    }

    /** Stream an attachment to someone authorized to read the report. */
    public function downloadAttachment(Request $request, int $attachmentId)
    {
        $attachment = ExaminationReportAttachment::with('report')->find($attachmentId);

        if (! $attachment || ! $attachment->report) {
            return $this->notFoundResponse('Attachment not found.');
        }

        if (! $this->access->canViewReports($request->user(), $attachment->report->exam)) {
            return $this->forbiddenResponse('You cannot access this evidence.');
        }

        $disk = Storage::disk('local');

        if (! $disk->exists($attachment->stored_path)) {
            return $this->notFoundResponse('The stored file is missing.');
        }

        return $disk->download($attachment->stored_path, $attachment->original_name);
    }

    /**
     * @return array{0: Exam, 1: ExamSection, 2: InvigilatorAssignment|JsonResponse}
     */
    private function resolveAssigned(Request $request, int $examId, int $sectionId): array
    {
        $exam = Exam::find($examId);

        if (! $exam) {
            return [$exam, null, $this->notFoundResponse('Examination not found.')];
        }

        $section = ExamSection::where('exam_id', $exam->id)->find($sectionId);

        if (! $section) {
            return [$exam, null, $this->notFoundResponse('Section not found for this examination.')];
        }

        $assignment = $this->reports->assignmentFor($request->user(), $exam, $section->id);

        if (! $assignment) {
            return [$exam, $section, $this->forbiddenResponse('You are not assigned to invigilate this section.')];
        }

        return [$exam, $section, $assignment];
    }

    private function bodyRules(): array
    {
        return [
            'total_registered' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'total_present' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'total_absent' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'total_late' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'attendance_notes' => ['nullable', 'string', 'max:2000'],
            'started_on_schedule' => ['nullable', 'boolean'],
            'finished_on_schedule' => ['nullable', 'boolean'],
            'had_interruptions' => ['nullable', 'boolean'],
            'interruptions_note' => ['nullable', 'string', 'max:2000'],
            'had_technical_problems' => ['nullable', 'boolean'],
            'technical_note' => ['nullable', 'string', 'max:2000'],
            'had_rule_violations' => ['nullable', 'boolean'],
            'violations_note' => ['nullable', 'string', 'max:2000'],
            'suspected_cheating' => ['nullable', 'boolean'],
            'cheating_note' => ['nullable', 'string', 'max:2000'],
            'other_unusual_events' => ['nullable', 'boolean'],
            'unusual_note' => ['nullable', 'string', 'max:2000'],
            'additional_observations' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
