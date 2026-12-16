<?php

namespace App\Services\Invigilation;

use App\Models\Exam;
use App\Models\ExamSection;
use App\Models\InvigilatorAssignment;
use App\Models\InvigilatorAssignmentEvent;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Business rules for assigning invigilators.
 *
 * Every mutating call re-checks the approval gate and department scope inside
 * a transaction, so the rules hold even if the caller skipped a UI guard.
 */
class InvigilatorAssignmentService
{
    public const STATUS_NOT_ASSIGNED = 'not_assigned';
    public const STATUS_PARTIAL = 'partially_assigned';
    public const STATUS_FULL = 'fully_assigned';
    public const STATUS_UPDATED = 'assignment_updated';

    public function __construct(
        private InvigilationAccess $access,
        private InvigilationNotifier $notifier,
    ) {
    }

    /** Start/end of an examination, from its scheduled window. */
    public function examWindow(Exam $exam): array
    {
        $start = $exam->active_from ? $exam->active_from->copy() : null;

        if (! $start) {
            return [null, null];
        }

        if ($exam->active_until) {
            $end = $exam->active_until->copy();
        } else {
            $end = $start->copy()->addSeconds(max(1, (int) $exam->getDurationSeconds()));
        }

        return [$start, $end];
    }

    /**
     * Whether assigning $invigilator to $section would double-book them.
     *
     * Overlap is computed against the examination window. When the window is
     * unknown the exam is treated as a point in time: an invigilator may then
     * hold many sections of the same exam but not of two different exams.
     *
     * @return array{exam_id:int, exam_title:string}|null The conflicting exam.
     */
    public function findConflict(Exam $exam, ExamSection $section, User $invigilator): ?array
    {
        [$start, $end] = $this->examWindow($exam);

        $others = InvigilatorAssignment::query()
            ->active()
            ->where('invigilator_id', $invigilator->id)
            ->where('exam_id', '!=', $exam->id)
            ->with(['exam' => fn ($q) => $q->select('id', 'exam_title', 'active_from', 'active_until', 'total_time')])
            ->get();

        foreach ($others as $assignment) {
            $other = $assignment->exam;
            if (! $other) {
                continue;
            }

            if ($start === null || $end === null) {
                return ['exam_id' => (int) $other->id, 'exam_title' => (string) $other->exam_title];
            }

            [$otherStart, $otherEnd] = $this->examWindow($other);

            if ($otherStart === null) {
                return ['exam_id' => (int) $other->id, 'exam_title' => (string) $other->exam_title];
            }

            $overlaps = $start->lt($otherEnd ?? $otherStart) && $end->gt($otherStart);

            if ($overlaps) {
                return ['exam_id' => (int) $other->id, 'exam_title' => (string) $other->exam_title];
            }
        }

        return null;
    }

    /**
     * Assign invigilators to one section.
     *
     * @param  int[]  $invigilatorIds
     * @return InvigilatorAssignment[]
     */
    public function assign(User $actor, Exam $exam, ExamSection $section, array $invigilatorIds, ?string $notes = null): array
    {
        $this->assertManageable($actor, $exam);
        $this->assertApproved($exam);
        $this->assertSectionBelongs($exam, $section);

        $ids = array_values(array_unique(array_map('intval', $invigilatorIds)));

        if ($ids === []) {
            throw ValidationException::withMessages([
                'invigilator_ids' => 'Select at least one invigilator.',
            ]);
        }

        $teachers = User::query()
            ->whereIn('id', $ids)
            ->where('is_active', true)
            ->whereHas('role', fn ($q) => $q->whereIn('slug', ['teacher']))
            ->get()
            ->keyBy('id');

        if ($teachers->count() !== count($ids)) {
            throw ValidationException::withMessages([
                'invigilator_ids' => 'Only active teachers can be assigned as invigilators.',
            ]);
        }

        foreach ($teachers as $teacher) {
            $conflict = $this->findConflict($exam, $section, $teacher);

            if ($conflict !== null) {
                throw ValidationException::withMessages([
                    'invigilator_ids' => sprintf(
                        '%s is already invigilating "%s", whose schedule overlaps this examination.',
                        $teacher->name,
                        $conflict['exam_title'],
                    ),
                ]);
            }
        }

        return DB::transaction(function () use ($actor, $exam, $section, $teachers, $notes) {
            $created = [];

            foreach ($teachers as $teacher) {
                $existing = InvigilatorAssignment::withTrashed()
                    ->where('exam_id', $exam->id)
                    ->where('exam_section_id', $section->id)
                    ->where('invigilator_id', $teacher->id)
                    ->first();

                if ($existing && ! $existing->trashed() && $existing->status === InvigilatorAssignment::STATUS_ACTIVE) {
                    continue; // Duplicate assignment — silently skipped.
                }

                if ($existing) {
                    // Reinstate the historical row so the trail stays in one place.
                    $existing->restore();
                    $existing->fill([
                        'status' => InvigilatorAssignment::STATUS_ACTIVE,
                        'assigned_by' => $actor->id,
                        'assigned_at' => now(),
                        'removal_reason' => null,
                        'removed_by' => null,
                        'removed_at' => null,
                        'notes' => $notes,
                    ])->save();
                    $assignment = $existing;
                } else {
                    $assignment = InvigilatorAssignment::create([
                        'exam_id' => $exam->id,
                        'exam_section_id' => $section->id,
                        'invigilator_id' => $teacher->id,
                        'assigned_by' => $actor->id,
                        'assigned_at' => now(),
                        'status' => InvigilatorAssignment::STATUS_ACTIVE,
                        'notes' => $notes,
                    ]);
                }

                InvigilatorAssignmentEvent::create([
                    'assignment_id' => $assignment->id,
                    'exam_id' => $exam->id,
                    'exam_section_id' => $section->id,
                    'invigilator_id' => $teacher->id,
                    'actor_id' => $actor->id,
                    'action' => 'assigned',
                    'reason' => $notes,
                    'meta' => ['section_title' => $section->title],
                    'created_at' => now(),
                ]);

                $this->notifier->assigned($exam, $teacher, (string) $section->title, $actor);

                $created[] = $assignment;
            }

            return $created;
        });
    }

    /** Remove one live assignment, recording who removed it and why. */
    public function remove(User $actor, InvigilatorAssignment $assignment, string $reason): InvigilatorAssignment
    {
        $exam = $assignment->exam;

        $this->assertManageable($actor, $exam);
        $this->assertApproved($exam);

        if ($assignment->status !== InvigilatorAssignment::STATUS_ACTIVE) {
            throw ValidationException::withMessages([
                'assignment' => 'This assignment is already removed.',
            ]);
        }

        return DB::transaction(function () use ($actor, $assignment, $reason) {
            $assignment->fill([
                'status' => InvigilatorAssignment::STATUS_REMOVED,
                'removal_reason' => $reason,
                'removed_by' => $actor->id,
                'removed_at' => now(),
            ])->save();

            InvigilatorAssignmentEvent::create([
                'assignment_id' => $assignment->id,
                'exam_id' => $assignment->exam_id,
                'exam_section_id' => $assignment->exam_section_id,
                'invigilator_id' => $assignment->invigilator_id,
                'actor_id' => $actor->id,
                'action' => 'removed',
                'reason' => $reason,
                'meta' => null,
                'created_at' => now(),
            ]);

            $assignment->delete(); // Soft delete: the row and its history survive.

            $invigilator = $assignment->invigilator;
            if ($invigilator) {
                $this->notifier->assignmentChanged(
                    $assignment->exam,
                    $invigilator,
                    'you were removed from section "'.($assignment->section->title ?? '').'": '.$reason,
                    $actor,
                );
            }

            return $assignment;
        });
    }

    /**
     * Assignment status for an examination.
     *
     * @return array{status:string, label:string, sections:int, assigned_sections:int, missing_sections:int}
     */
    public function statusFor(Exam $exam): array
    {
        $sections = ExamSection::where('exam_id', $exam->id)->pluck('id')->all();
        $total = count($sections);

        $live = InvigilatorAssignment::query()
            ->active()
            ->where('exam_id', $exam->id)
            ->get(['exam_section_id']);

        $covered = $live->pluck('exam_section_id')->map(fn ($id) => (int) $id)->unique()->all();
        $assignedSections = count(array_intersect($sections, $covered));

        $hasHistory = InvigilatorAssignmentEvent::where('exam_id', $exam->id)
            ->whereIn('action', ['removed', 'reassigned'])
            ->exists();

        if ($total > 0 && $assignedSections === 0) {
            $status = self::STATUS_NOT_ASSIGNED;
        } elseif ($assignedSections < $total) {
            $status = self::STATUS_PARTIAL;
        } elseif ($hasHistory) {
            $status = self::STATUS_UPDATED;
        } else {
            $status = self::STATUS_FULL;
        }

        return [
            'status' => $status,
            'label' => match ($status) {
                self::STATUS_NOT_ASSIGNED => 'Not Assigned',
                self::STATUS_PARTIAL => 'Partially Assigned',
                self::STATUS_UPDATED => 'Assignment Updated',
                default => 'Fully Assigned',
            },
            'sections' => $total,
            'assigned_sections' => $assignedSections,
            'missing_sections' => max(0, $total - $assignedSections),
        ];
    }

    public function assertManageable(User $actor, Exam $exam): void
    {
        if (! $this->access->canManageInvigilators($actor, $exam)) {
            throw new \Illuminate\Auth\Access\AuthorizationException(
                'Only the Department Head of this examination\'s department can manage invigilators.',
            );
        }
    }

    public function assertApproved(Exam $exam): void
    {
        if (! $this->access->isApproved($exam)) {
            throw ValidationException::withMessages([
                'exam' => 'Invigilators can only be assigned after the Department Examination Committee approves this examination.',
            ]);
        }
    }

    private function assertSectionBelongs(Exam $exam, ExamSection $section): void
    {
        if ((int) $section->exam_id !== (int) $exam->id) {
            throw ValidationException::withMessages([
                'exam_section_id' => 'The selected section does not belong to this examination.',
            ]);
        }
    }
}
