<?php

namespace App\Http\Controllers\Api\V1\Invigilation;

use App\Models\Exam;
use App\Models\ExaminationReport;
use App\Models\ExamStudent;
use App\Models\InvigilatorAssignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Invigilator view: an invigilator is a teacher holding an assignment, not a
 * separate role. Every read is scoped by the acting user's live assignments.
 */
class MyInvigilationController extends BaseInvigilationController
{
    /** Assigned examinations with sections, student counts and report status. */
    public function index(Request $request): JsonResponse
    {
        $actor = $request->user();

        $assignments = InvigilatorAssignment::query()
            ->active()
            ->where('invigilator_id', $actor->id)
            ->with([
                'exam:id,exam_title,active_from,active_until,description,department_id,course_id,academic_year,lifecycle_status,category_id',
                'exam.course:id,name,code',
                'exam.department:id,name,abbreviation',
                'exam.category:id,name',
                'section:id,title,order,instructions',
            ])
            ->get();

        $grouped = $assignments->groupBy('exam_id')->map(function ($rows) {
            /** @var InvigilatorAssignment $first */
            $first = $rows->first();
            $exam = $first->exam;
            $students = ExamStudent::where('exam_id', $exam->id)->where('is_active', true)->count();

            $sections = $rows->map(function (InvigilatorAssignment $assignment) use ($students) {
                $report = ExaminationReport::query()
                    ->current()
                    ->where('exam_section_id', $assignment->exam_section_id)
                    ->where('invigilator_id', $assignment->invigilator_id)
                    ->first(['id', 'status', 'submitted_at']);

                return array_merge($this->sectionPayload($assignment->section, $students), [
                    'assignment_id' => $assignment->id,
                    'assigned_at' => optional($assignment->assigned_at)->toIso8601String(),
                    'report' => $report ? [
                        'id' => $report->id,
                        'status' => $report->status,
                        'submitted_at' => optional($report->submitted_at)->toIso8601String(),
                    ] : null,
                    'report_status' => $report?->status ?? 'not_started',
                ]);
            })->values();

            return array_merge($this->examPayload($exam), [
                'assigned_sections' => $sections->all(),
                'students_count' => $students,
                'exam_status' => $exam->lifecycle_status,
                'reports_pending' => $sections->filter(fn ($s) => $s['report'] === null)->count(),
            ]);
        })->values();

        return $this->successResponse([
            'items' => $grouped->all(),
            'summary' => [
                'examinations' => $grouped->count(),
                'sections' => $assignments->count(),
                'reports_pending' => $grouped->sum('reports_pending'),
            ],
        ]);
    }

    /** One assigned examination; 403 when the teacher invigilates none of it. */
    public function show(Request $request, int $examId): JsonResponse
    {
        $actor = $request->user();
        $exam = Exam::find($examId);

        if (! $exam) {
            return $this->notFoundResponse('Examination not found.');
        }

        $sectionIds = $this->access->invigilatedSectionIds($actor, $exam);

        if ($sectionIds === []) {
            return $this->forbiddenResponse('You are not assigned to invigilate this examination.');
        }

        $students = ExamStudent::where('exam_id', $exam->id)->where('is_active', true)->count();

        $sections = $exam->sections()
            ->whereIn('id', $sectionIds)
            ->with(['invigilatorAssignments' => fn ($q) => $q->active()->with('invigilator:id,name')])
            ->get()
            ->map(function ($section) use ($exam, $students, $actor) {
                $mine = InvigilatorAssignment::query()
                    ->active()
                    ->where('exam_id', $exam->id)
                    ->where('exam_section_id', $section->id)
                    ->where('invigilator_id', $actor->id)
                    ->first();

                $report = ExaminationReport::query()
                    ->current()
                    ->where('exam_section_id', $section->id)
                    ->where('invigilator_id', $actor->id)
                    ->first();

                return array_merge($this->sectionPayload($section, $students), [
                    'assignment_id' => $mine?->id,
                    'co_invigilators' => $section->invigilatorAssignments
                        ->where('invigilator_id', '!=', $actor->id)
                        ->pluck('invigilator.name')
                        ->filter()
                        ->values()
                        ->all(),
                    'report' => $report ? $this->reportPayload($report, false) : null,
                ]);
            });

        return $this->successResponse([
            'exam' => $this->examPayload($exam),
            'students_count' => $students,
            'sections' => $sections->all(),
        ]);
    }
}
