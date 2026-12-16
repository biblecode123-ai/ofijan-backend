<?php

namespace App\Services\Invigilation;

use App\Models\ExaminationReport;
use App\Models\ExaminationReportIncident;
use App\Models\ExaminationReportReview;
use App\Models\ExaminationReportRevision;
use App\Models\Exam;
use App\Models\ExamSection;
use App\Models\InvigilatorAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Invigilation report lifecycle.
 *
 * A report belongs to (exam, section, invigilator). Only the invigilator who
 * holds the live assignment can write it; submission is final and corrections
 * create a new revision instead of mutating the submitted record.
 */
class ExaminationReportService
{
    /** Fields that make up the report body (used for snapshots). */
    private const BODY_FIELDS = [
        'total_registered',
        'total_present',
        'total_absent',
        'total_late',
        'attendance_notes',
        'started_on_schedule',
        'finished_on_schedule',
        'had_interruptions',
        'interruptions_note',
        'had_technical_problems',
        'technical_note',
        'had_rule_violations',
        'violations_note',
        'suspected_cheating',
        'cheating_note',
        'other_unusual_events',
        'unusual_note',
        'additional_observations',
    ];

    public function __construct(
        private InvigilationAccess $access,
        private InvigilationNotifier $notifier,
    ) {
    }

    /** The live assignment authorising this invigilator for this section. */
    public function assignmentFor(User $user, Exam $exam, int $sectionId): ?InvigilatorAssignment
    {
        return InvigilatorAssignment::query()
            ->active()
            ->where('exam_id', $exam->id)
            ->where('exam_section_id', $sectionId)
            ->where('invigilator_id', $user->id)
            ->first();
    }

    /** Current (not superseded) report for the assignment, if any. */
    public function currentReport(InvigilatorAssignment $assignment): ?ExaminationReport
    {
        return ExaminationReport::query()
            ->current()
            ->where('exam_id', $assignment->exam_id)
            ->where('exam_section_id', $assignment->exam_section_id)
            ->where('invigilator_id', $assignment->invigilator_id)
            ->latest('revision_number')
            ->first();
    }

    /**
     * Create or update the draft report for an assignment.
     */
    public function saveDraft(User $actor, InvigilatorAssignment $assignment, array $data): ExaminationReport
    {
        [$exam, $section] = [$assignment->exam, $assignment->section];

        $this->assertAssigned($actor, $exam, $section);
        $this->validateBody($data);

        return DB::transaction(function () use ($actor, $assignment, $data) {
            $report = $this->currentReport($assignment);

            if ($report && ! $report->isDraft()) {
                throw ValidationException::withMessages([
                    'report' => 'This report has already been submitted. Use the revision flow to correct it.',
                ]);
            }

            if (! $report) {
                $report = new ExaminationReport([
                    'exam_id' => $assignment->exam_id,
                    'exam_section_id' => $assignment->exam_section_id,
                    'invigilator_id' => $assignment->invigilator_id,
                    'assignment_id' => $assignment->id,
                    'status' => ExaminationReport::STATUS_DRAFT,
                    'revision_number' => 1,
                ]);
            }

            $report->fill($this->bodyFrom($data));
            $report->save();

            return $report->fresh(['incidents']);
        });
    }

    /**
     * Submit the draft as the final report. Records the submission timestamp.
     */
    public function submit(User $actor, ExaminationReport $report, array $data = []): ExaminationReport
    {
        [$exam, $section] = [$report->exam, $report->section];

        $this->assertAssigned($actor, $exam, $section);

        if (! $report->isDraft()) {
            throw ValidationException::withMessages([
                'report' => 'This report was already submitted.',
            ]);
        }

        $merged = array_merge($report->only(self::BODY_FIELDS), $data);
        $this->validateBody($merged, submitting: true);

        return DB::transaction(function () use ($actor, $report, $merged, $exam, $section) {
            $report->fill($this->bodyFrom($merged));
            $report->status = ExaminationReport::STATUS_SUBMITTED;
            $report->submitted_at = now();
            $report->submitted_by = $actor->id;
            $report->save();

            $this->notifier->reportSubmitted($exam, $actor, (string) $section->title);

            return $report->fresh(['incidents', 'attachments']);
        });
    }

    /**
     * Submit a correction. The original report is preserved as a revision
     * snapshot and marked superseded; the new row carries revision_number + 1.
     */
    public function submitRevision(User $actor, ExaminationReport $report, array $data): ExaminationReport
    {
        [$exam, $section] = [$report->exam, $report->section];

        $this->assertAssigned($actor, $exam, $section);

        if ($report->isDraft()) {
            throw ValidationException::withMessages([
                'report' => 'Draft reports are edited directly; revisions apply to submitted reports.',
            ]);
        }

        $merged = array_merge($report->only(self::BODY_FIELDS), $data);
        $this->validateBody($merged, submitting: true);

        return DB::transaction(function () use ($actor, $report, $merged, $exam, $section) {
            ExaminationReportRevision::create([
                'report_id' => $report->id,
                'revision_number' => $report->revision_number,
                'snapshot' => $this->snapshot($report),
                'created_by' => $actor->id,
                'created_at' => now(),
            ]);

            $report->status = ExaminationReport::STATUS_SUPERSEDED;
            $report->save();

            $revision = new ExaminationReport([
                'exam_id' => $report->exam_id,
                'exam_section_id' => $report->exam_section_id,
                'invigilator_id' => $report->invigilator_id,
                'assignment_id' => $report->assignment_id,
                'status' => ExaminationReport::STATUS_SUBMITTED,
                'revision_number' => $report->revision_number + 1,
                'supersedes_report_id' => $report->id,
                'submitted_at' => now(),
                'submitted_by' => $actor->id,
            ]);
            $revision->fill($this->bodyFrom($merged));
            $revision->save();

            // Carry the incident log forward so reviewers see the full record.
            foreach ($report->incidents as $incident) {
                $copy = $incident->replicate(['created_at', 'updated_at']);
                $copy->report_id = $revision->id;
                $copy->save();
            }

            $this->notifier->reportSubmitted($exam, $actor, (string) $section->title);

            return $revision->fresh(['incidents', 'attachments']);
        });
    }

    /**
     * Department Head review action.
     *
     * @param  string  $action  comment|reviewed|clarification_requested|correction_requested
     */
    public function review(User $actor, ExaminationReport $report, string $action, ?string $comments): ExaminationReport
    {
        $exam = $report->exam;

        if (! $this->access->canManageInvigilators($actor, $exam)) {
            throw new \Illuminate\Auth\Access\AuthorizationException(
                'Only the Department Head of this examination\'s department can review its reports.',
            );
        }

        if ($report->isDraft() || $report->status === ExaminationReport::STATUS_SUPERSEDED) {
            throw ValidationException::withMessages([
                'report' => 'Only submitted reports can be reviewed.',
            ]);
        }

        if (in_array($action, ['clarification_requested', 'correction_requested'], true) && blank($comments)) {
            throw ValidationException::withMessages([
                'comments' => 'Explain what needs clarification or correction.',
            ]);
        }

        return DB::transaction(function () use ($actor, $report, $action, $comments, $exam) {
            ExaminationReportReview::create([
                'report_id' => $report->id,
                'reviewer_id' => $actor->id,
                'reviewer_capacity' => $this->access->reviewerCapacity($actor, $exam),
                'action' => $action,
                'comments' => $comments,
                'created_at' => now(),
            ]);

            if ($action === 'reviewed') {
                $report->status = ExaminationReport::STATUS_REVIEWED;
                $report->reviewed_by = $actor->id;
                $report->reviewed_at = now();
                $report->review_comments = $comments;
                $report->save();
                $this->notifier->reportReviewed($exam, $report->invigilator);
            } elseif (in_array($action, ['clarification_requested', 'correction_requested'], true)) {
                $report->status = ExaminationReport::STATUS_CLARIFICATION;
                $report->clarification_request = $comments;
                $report->clarification_requested_at = now();
                $report->save();
                $this->notifier->clarificationRequested(
                    $exam,
                    $report->invigilator,
                    (string) ($report->section->title ?? ''),
                );
            }

            return $report->fresh(['reviews', 'incidents']);
        });
    }

    /** Add a non-authoritative comment (teacher / committee / head). */
    public function comment(User $actor, ExaminationReport $report, string $comments): ExaminationReportReview
    {
        if (! $this->access->canViewReports($actor, $report->exam)) {
            throw new \Illuminate\Auth\Access\AuthorizationException('You cannot comment on this report.');
        }

        return ExaminationReportReview::create([
            'report_id' => $report->id,
            'reviewer_id' => $actor->id,
            'reviewer_capacity' => $this->access->reviewerCapacity($actor, $report->exam),
            'action' => 'comment',
            'comments' => $comments,
            'created_at' => now(),
        ]);
    }

    /** Replace the incident list of a draft/submitted report being written. */
    public function syncIncidents(User $actor, ExaminationReport $report, array $incidents): void
    {
        $this->assertAssigned($actor, $report->exam, $report->section);

        DB::transaction(function () use ($report, $incidents) {
            $report->incidents()->delete();

            foreach ($incidents as $incident) {
                $report->incidents()->create([
                    'category' => $incident['category'],
                    'student_id' => $incident['student_id'] ?? null,
                    'occurred_at' => $incident['occurred_at'] ?? null,
                    'description' => $incident['description'],
                    'action_taken' => $incident['action_taken'] ?? null,
                    'severity' => $incident['severity'] ?? 'medium',
                    'is_allegation_only' => true,
                ]);
            }
        });
    }

    /** Whether this invigilator may still edit the report body. */
    public function canEdit(User $actor, ExaminationReport $report): bool
    {
        return $report->invigilator_id === $actor->id
            && in_array($report->status, [
                ExaminationReport::STATUS_DRAFT,
                ExaminationReport::STATUS_CLARIFICATION,
            ], true);
    }

    public function assertAssigned(User $actor, Exam $exam, ?ExamSection $section): void
    {
        if (! $section || ! $this->access->canInvigilateSection($actor, $exam, $section)) {
            throw new \Illuminate\Auth\Access\AuthorizationException(
                'You are not assigned to invigilate this section.',
            );
        }
    }

    /** @return array<string, mixed> */
    private function bodyFrom(array $data): array
    {
        return array_intersect_key($data, array_flip(self::BODY_FIELDS));
    }

    /** @return array<string, mixed> */
    private function snapshot(ExaminationReport $report): array
    {
        return [
            'report_id' => $report->id,
            'revision_number' => $report->revision_number,
            'status' => $report->status,
            'body' => $report->only(self::BODY_FIELDS),
            'submitted_at' => optional($report->submitted_at)->toIso8601String(),
            'submitted_by' => $report->submitted_by,
            'review_comments' => $report->review_comments,
            'incidents' => $report->incidents()->get()->map(fn (ExaminationReportIncident $i) => $i->only([
                'category', 'student_id', 'occurred_at', 'description', 'action_taken', 'severity',
            ]))->all(),
            'captured_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Attendance consistency + required fields on submission.
     */
    private function validateBody(array $data, bool $submitting = false): void
    {
        $errors = [];

        foreach (['total_registered', 'total_present', 'total_absent', 'total_late'] as $field) {
            if (array_key_exists($field, $data) && $data[$field] !== null && (int) $data[$field] < 0) {
                $errors[$field] = 'Counts cannot be negative.';
            }
        }

        $registered = $data['total_registered'] ?? null;
        $present = $data['total_present'] ?? null;
        $absent = $data['total_absent'] ?? null;
        $late = $data['total_late'] ?? null;

        if ($registered !== null && $present !== null && $absent !== null
            && (int) $present + (int) $absent !== (int) $registered) {
            $errors['total_present'] = 'Present + absent must equal the total number of registered students.';
        }

        if ($registered !== null && $present !== null && (int) $present > (int) $registered) {
            $errors['total_present'] = 'Present students cannot exceed registered students.';
        }

        if ($late !== null && $present !== null && (int) $late > (int) $present) {
            $errors['total_late'] = 'Late students are counted within the students present.';
        }

        if ($submitting) {
            if ($registered === null) {
                $errors['total_registered'] = 'The number of registered students is required.';
            }
            if ($present === null) {
                $errors['total_present'] = 'The number of students present is required.';
            }
            if ($absent === null) {
                $errors['total_absent'] = 'The number of students absent is required.';
            }

            foreach ([
                'started_on_schedule',
                'finished_on_schedule',
                'had_interruptions',
                'had_technical_problems',
                'had_rule_violations',
                'suspected_cheating',
                'other_unusual_events',
            ] as $flag) {
                if (($data[$flag] ?? null) === null) {
                    $errors[$flag] = 'Answer every supervision question before submitting.';
                }
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }
}
