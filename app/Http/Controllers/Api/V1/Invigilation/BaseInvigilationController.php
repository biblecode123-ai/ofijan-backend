<?php

namespace App\Http\Controllers\Api\V1\Invigilation;

use App\Exceptions\ApiValidationException;
use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Exam;
use App\Models\ExamSection;
use App\Models\ExaminationReport;
use App\Models\InvigilatorAssignment;
use App\Services\Invigilation\InvigilationAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Shared serialization + validation helpers for the invigilation module.
 */
abstract class BaseInvigilationController extends BaseController
{
    public function __construct(protected InvigilationAccess $access)
    {
    }

    /** Validated input, or a 422 in the API envelope. */
    protected function validated(Request $request, array $rules): array
    {
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            throw new ApiValidationException($validator);
        }

        return $validator->validated();
    }

    /** Examination summary shared by every dashboard. */
    protected function examPayload(Exam $exam, ?array $assignmentStatus = null, ?array $reportSummary = null): array
    {
        $exam->loadMissing(['category:id,name', 'course:id,name,code', 'department:id,name,abbreviation']);

        return [
            'id' => $exam->id,
            'exam_title' => $exam->exam_title,
            'exam_type' => $exam->category?->name,
            'course' => $exam->course ? [
                'id' => $exam->course->id,
                'name' => $exam->course->name,
                'code' => $exam->course->code,
            ] : null,
            'academic_year' => $exam->academic_year,
            'department' => $exam->department ? [
                'id' => $exam->department->id,
                'name' => $exam->department->name,
                'abbreviation' => $exam->department->abbreviation,
            ] : null,
            'lifecycle_status' => $exam->lifecycle_status,
            'exam_date' => optional($exam->active_from)->toDateString(),
            'start_time' => optional($exam->active_from)->format('H:i'),
            'end_time' => optional($exam->active_until)->format('H:i'),
            'starts_at' => optional($exam->active_from)->toIso8601String(),
            'ends_at' => optional($exam->active_until)->toIso8601String(),
            'instructions' => $exam->description,
            'sections_count' => ExamSection::where('exam_id', $exam->id)->count(),
            'assignment_status' => $assignmentStatus,
            'report_summary' => $reportSummary,
            'created_by' => $exam->created_by,
        ];
    }

    protected function sectionPayload(ExamSection $section, int $studentsInExam = 0): array
    {
        return [
            'id' => $section->id,
            'title' => $section->title,
            'heading' => $section->formatted_heading,
            'instructions' => $section->instructions,
            'order' => (int) $section->order,
            'students_count' => $studentsInExam,
        ];
    }

    protected function assignmentPayload(InvigilatorAssignment $assignment): array
    {
        $assignment->loadMissing(['invigilator:id,name,email', 'section:id,title,order']);

        return [
            'id' => $assignment->id,
            'exam_id' => $assignment->exam_id,
            'exam_section_id' => $assignment->exam_section_id,
            'section_title' => $assignment->section?->title,
            'invigilator' => $assignment->invigilator ? [
                'id' => $assignment->invigilator->id,
                'name' => $assignment->invigilator->name,
                'email' => $assignment->invigilator->email,
            ] : null,
            'assigned_by' => $assignment->assigned_by,
            'assigned_at' => optional($assignment->assigned_at)->toIso8601String(),
            'status' => $assignment->status,
            'notes' => $assignment->notes,
        ];
    }

    protected function reportPayload(ExaminationReport $report, bool $withIncidents = true): array
    {
        $report->loadMissing([
            'exam:id,exam_title,active_from,active_until,description,department_id,course_id',
            'exam.course:id,name,code',
            'section:id,title,order',
            'invigilator:id,name,email',
            'reviewer:id,name',
        ]);

        return [
            'id' => $report->id,
            'status' => $report->status,
            'revision_number' => $report->revision_number,
            'supersedes_report_id' => $report->supersedes_report_id,
            'exam' => [
                'id' => $report->exam_id,
                'exam_title' => $report->exam?->exam_title,
                'course' => $report->exam?->course ? [
                    'name' => $report->exam->course->name,
                    'code' => $report->exam->course->code,
                ] : null,
                'exam_date' => optional($report->exam?->active_from)->toDateString(),
                'start_time' => optional($report->exam?->active_from)->format('H:i'),
                'end_time' => optional($report->exam?->active_until)->format('H:i'),
                'instructions' => $report->exam?->description,
            ],
            'section' => [
                'id' => $report->exam_section_id,
                'title' => $report->section?->title,
            ],
            'invigilator' => [
                'id' => $report->invigilator_id,
                'name' => $report->invigilator?->name,
                'email' => $report->invigilator?->email,
            ],
            'attendance' => [
                'total_registered' => $report->total_registered,
                'total_present' => $report->total_present,
                'total_absent' => $report->total_absent,
                'total_late' => $report->total_late,
                'notes' => $report->attendance_notes,
            ],
            'supervision' => [
                'started_on_schedule' => $report->started_on_schedule,
                'finished_on_schedule' => $report->finished_on_schedule,
                'had_interruptions' => $report->had_interruptions,
                'interruptions_note' => $report->interruptions_note,
                'had_technical_problems' => $report->had_technical_problems,
                'technical_note' => $report->technical_note,
                'had_rule_violations' => $report->had_rule_violations,
                'violations_note' => $report->violations_note,
                'suspected_cheating' => $report->suspected_cheating,
                'cheating_note' => $report->cheating_note,
                'other_unusual_events' => $report->other_unusual_events,
                'unusual_note' => $report->unusual_note,
            ],
            'additional_observations' => $report->additional_observations,
            'submitted_at' => optional($report->submitted_at)->toIso8601String(),
            'reviewed_at' => optional($report->reviewed_at)->toIso8601String(),
            'reviewer' => $report->reviewer?->name,
            'review_comments' => $report->review_comments,
            'clarification_request' => $report->clarification_request,
            'clarification_requested_at' => optional($report->clarification_requested_at)->toIso8601String(),
            'reviews' => $report->reviews()
                ->with('reviewer:id,name')
                ->get()
                ->map(fn ($review) => [
                    'id' => $review->id,
                    'reviewer' => $review->reviewer?->name,
                    'capacity' => $review->reviewer_capacity,
                    'action' => $review->action,
                    'comments' => $review->comments,
                    'created_at' => optional($review->created_at)->toIso8601String(),
                ])
                ->all(),
            'incidents' => $withIncidents
                ? $report->incidents()->with('student:id,name')->get()->map(fn ($incident) => [
                    'id' => $incident->id,
                    'category' => $incident->category,
                    'student' => $incident->student ? ['id' => $incident->student->id, 'name' => $incident->student->name] : null,
                    'occurred_at' => optional($incident->occurred_at)->toIso8601String(),
                    'description' => $incident->description,
                    'action_taken' => $incident->action_taken,
                    'severity' => $incident->severity,
                    'is_allegation_only' => $incident->is_allegation_only,
                ])->all()
                : [],
            'attachments' => $report->attachments()->get()->map(fn ($file) => [
                'id' => $file->id,
                'name' => $file->original_name,
                'mime_type' => $file->mime_type,
                'size_bytes' => $file->size_bytes,
                'incident_id' => $file->incident_id,
            ])->all(),
            'revisions' => $report->revisions()->get()->map(fn ($revision) => [
                'id' => $revision->id,
                'revision_number' => $revision->revision_number,
                'created_at' => optional($revision->created_at)->toIso8601String(),
            ])->all(),
        ];
    }
}
