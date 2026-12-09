<?php

namespace App\Services\Invigilation;

use App\Models\DepartmentAppointment;
use App\Models\Exam;
use App\Models\ExamApproval;
use App\Models\ExamSection;
use App\Models\InvigilatorAssignment;
use App\Models\User;

/**
 * Single source of truth for invigilation / reporting authorization.
 *
 * Every check is a database lookup (appointments, assignments, ownership), so
 * hiding a button can never grant access. Controllers call these helpers; none
 * of them trusts a role name alone except the admin override.
 */
class InvigilationAccess
{
    /** Department ids where the user holds an effective appointment. */
    public function appointedDepartmentIds(User $user, string $position): array
    {
        return DepartmentAppointment::query()
            ->effective()
            ->where('user_id', $user->id)
            ->where('position', $position)
            ->pluck('department_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function isDepartmentHeadOf(User $user, ?int $departmentId): bool
    {
        if ($departmentId === null) {
            return false;
        }

        return DepartmentAppointment::query()
            ->effective()
            ->where('user_id', $user->id)
            ->where('department_id', $departmentId)
            ->where('position', DepartmentAppointment::POSITION_HEAD)
            ->exists();
    }

    public function isCommitteeMemberOf(User $user, ?int $departmentId): bool
    {
        if ($departmentId === null) {
            return false;
        }

        return DepartmentAppointment::query()
            ->effective()
            ->where('user_id', $user->id)
            ->where('department_id', $departmentId)
            ->where('position', DepartmentAppointment::POSITION_COMMITTEE)
            ->exists();
    }

    public function isAdmin(User $user): bool
    {
        return $user->hasAnyRole(['admin']);
    }

    /** Can this user submit the exam to its department committee? */
    public function canSubmitForApproval(User $user, Exam $exam): bool
    {
        if ($this->isAdmin($user)) {
            return true;
        }

        if ((int) $exam->created_by !== (int) $user->id) {
            return false;
        }

        return $exam->department_id !== null && $user->hasAnyRole(['teacher']);
    }

    /** Committee decision rights for this exam's department. */
    public function canDecideApproval(User $user, Exam $exam): bool
    {
        return $this->isAdmin($user)
            || $this->isCommitteeMemberOf($user, $exam->department_id !== null ? (int) $exam->department_id : null);
    }

    /** Only the Department Head of the exam's department assigns invigilators. */
    public function canManageInvigilators(User $user, Exam $exam): bool
    {
        if ($this->isAdmin($user)) {
            return true;
        }

        return $exam->department_id !== null
            && $this->isDepartmentHeadOf($user, (int) $exam->department_id);
    }

    /** Approval gate: assignments require an approved exam. */
    public function isApproved(Exam $exam): bool
    {
        return ExamApproval::where('exam_id', $exam->id)
            ->where('status', ExamApproval::STATUS_APPROVED)
            ->exists();
    }

    /** Does the user invigilate any live section of this exam? */
    public function isInvigilatorOf(User $user, Exam $exam): bool
    {
        return InvigilatorAssignment::query()
            ->active()
            ->where('exam_id', $exam->id)
            ->where('invigilator_id', $user->id)
            ->exists();
    }

    /** Section ids the user may supervise for this exam. */
    public function invigilatedSectionIds(User $user, Exam $exam): array
    {
        return InvigilatorAssignment::query()
            ->active()
            ->where('exam_id', $exam->id)
            ->where('invigilator_id', $user->id)
            ->pluck('exam_section_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    public function canInvigilateSection(User $user, Exam $exam, ExamSection $section): bool
    {
        return in_array((int) $section->id, $this->invigilatedSectionIds($user, $exam), true);
    }

    /** Who may read the reports of an examination. */
    public function canViewReports(User $user, Exam $exam): bool
    {
        if ($this->isAdmin($user)) {
            return true;
        }

        if ((int) $exam->created_by === (int) $user->id) {
            return true;
        }

        $departmentId = $exam->department_id !== null ? (int) $exam->department_id : null;

        if ($this->isDepartmentHeadOf($user, $departmentId)
            || $this->isCommitteeMemberOf($user, $departmentId)) {
            return true;
        }

        return $this->isInvigilatorOf($user, $exam);
    }

    /** Capacity string used in review history records. */
    public function reviewerCapacity(User $user, Exam $exam): string
    {
        if ($this->isAdmin($user)) {
            return 'admin';
        }

        $departmentId = $exam->department_id !== null ? (int) $exam->department_id : null;

        if ($this->isDepartmentHeadOf($user, $departmentId)) {
            return 'department_head';
        }

        if ($this->isCommitteeMemberOf($user, $departmentId)) {
            return 'exam_committee';
        }

        return 'teacher';
    }

    /** Department ids where the user may read reports (for scoped listings). */
    public function reportDepartmentIds(User $user): array
    {
        return array_values(array_unique(array_merge(
            $this->appointedDepartmentIds($user, DepartmentAppointment::POSITION_HEAD),
            $this->appointedDepartmentIds($user, DepartmentAppointment::POSITION_COMMITTEE),
        )));
    }
}
