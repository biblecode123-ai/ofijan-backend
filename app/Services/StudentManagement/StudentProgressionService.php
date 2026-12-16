<?php

namespace App\Services\StudentManagement;

use App\Models\AcademicLevel;
use App\Models\AcademicSection;
use App\Models\EnrollmentHistory;
use App\Models\StudentEnrollment;
use App\Models\User;
use App\Services\StudentManagement\Concerns\RecordsStudentAudit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentProgressionService
{
    use RecordsStudentAudit;

    /**
     * Promote students from one level to the next (optionally into a section of
     * the target level and/or a new academic year). Students already at the
     * target level are skipped, so running the same promotion twice is a no-op.
     */
    public function promote(User $admin, array $data): array
    {
        $fromLevel = AcademicLevel::find($data['from_level_id'] ?? null);
        $toLevel = AcademicLevel::find($data['to_level_id'] ?? null);

        if (! $fromLevel || ! $toLevel) {
            throw ValidationException::withMessages([
                'from_level_id' => 'Both the source and target level must exist.',
            ]);
        }

        if ((int) $fromLevel->id === (int) $toLevel->id) {
            throw ValidationException::withMessages([
                'to_level_id' => 'The target level must differ from the source level.',
            ]);
        }

        if ((int) $fromLevel->department_id !== (int) $toLevel->department_id) {
            throw ValidationException::withMessages([
                'to_level_id' => 'Promotion must stay inside the same department.',
            ]);
        }

        $sectionId = isset($data['section_id']) ? (int) $data['section_id'] : null;
        $section = null;

        if ($sectionId !== null && $sectionId > 0) {
            $section = AcademicSection::find($sectionId);
            if (! $section || (int) $section->academic_level_id !== (int) $toLevel->id) {
                throw ValidationException::withMessages([
                    'section_id' => 'The section does not belong to the target level.',
                ]);
            }
        } else {
            $sectionId = null;
        }

        $academicYear = $data['academic_year'] ?? null;
        $reason = $data['reason'] ?? null;
        $effectiveDate = $data['effective_date'] ?? now()->toDateString();

        $query = StudentEnrollment::where('enrollment_status', 'active')
            ->where('academic_level_id', $fromLevel->id);

        if (! empty($data['user_ids'])) {
            $query->whereIn('user_id', array_map('intval', $data['user_ids']));
        }

        $enrollments = $query->orderBy('id')->get();

        if ($enrollments->isEmpty()) {
            if (! empty($data['user_ids'])) {
                throw ValidationException::withMessages([
                    'user_ids' => 'No active students were found at the source level.',
                ]);
            }

            // Nothing left to promote: the same request was already applied.
            return ['promoted' => 0, 'already_at_target' => 0, 'skipped' => []];
        }

        return DB::transaction(function () use (
            $admin, $enrollments, $fromLevel, $toLevel, $section, $academicYear, $reason, $effectiveDate
        ) {
            $promoted = 0;
            $already = 0;
            $skipped = [];
            $occupancy = $section !== null ? $section->activeEnrollments()->count() : 0;

            foreach ($enrollments as $enrollment) {
                if ((int) $enrollment->academic_level_id === (int) $toLevel->id) {
                    $already++;

                    continue;
                }

                if ($section !== null && $section->capacity !== null && $occupancy >= (int) $section->capacity) {
                    $skipped[] = ['user_id' => $enrollment->user_id, 'reason' => 'Target section is at capacity.'];

                    continue;
                }

                $before = [
                    'academic_level_id' => $enrollment->academic_level_id,
                    'academic_section_id' => $enrollment->academic_section_id,
                    'academic_year' => $enrollment->academic_year,
                ];

                $enrollment->update([
                    'academic_level_id' => $toLevel->id,
                    'academic_section_id' => $section?->id ?? $enrollment->academic_section_id,
                    'academic_year' => $academicYear ?? $enrollment->academic_year,
                ]);

                EnrollmentHistory::create([
                    'user_id' => $enrollment->user_id,
                    'from_department_id' => $enrollment->department_id,
                    'from_academic_level_id' => $before['academic_level_id'],
                    'from_academic_section_id' => $before['academic_section_id'],
                    'from_academic_year' => $before['academic_year'],
                    'to_department_id' => $enrollment->department_id,
                    'to_academic_level_id' => $toLevel->id,
                    'to_academic_section_id' => $enrollment->academic_section_id,
                    'to_academic_year' => $enrollment->academic_year,
                    'action_type' => 'promotion',
                    'reason' => $reason,
                    'effective_date' => $effectiveDate,
                    'authorized_by' => $admin->id,
                ]);

                $this->audit($admin, 'student.promoted', AcademicLevel::class, $toLevel->id, $enrollment->user_id, $before, [
                    'academic_level_id' => $toLevel->id,
                    'academic_section_id' => $enrollment->academic_section_id,
                    'academic_year' => $enrollment->academic_year,
                ], $reason);

                $promoted++;

                if ($section !== null) {
                    $occupancy++;
                }
            }

            return [
                'promoted' => $promoted,
                'already_at_target' => $already,
                'skipped' => $skipped,
            ];
        });
    }
}
