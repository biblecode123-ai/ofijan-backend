<?php

namespace App\Services\StudentManagement;

use App\Models\AcademicSection;
use App\Models\EnrollmentHistory;
use App\Models\StudentEnrollment;
use App\Models\User;
use App\Services\StudentManagement\Concerns\RecordsStudentAudit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentSectionService
{
    use RecordsStudentAudit;

    /**
     * Move students into a section in bulk. Capacity is enforced per seat, a
     * student already in the section is skipped (idempotent), and every real
     * change writes an enrollment-history row plus an audit row.
     */
    public function assign(User $admin, int $sectionId, array $userIds, ?string $reason = null): array
    {
        $section = AcademicSection::with('level')->find($sectionId);

        if (! $section) {
            throw ValidationException::withMessages([
                'section' => 'The selected section does not exist.',
            ]);
        }

        $userIds = array_values(array_unique(array_map('intval', $userIds)));

        if ($userIds === []) {
            throw ValidationException::withMessages([
                'user_ids' => 'At least one student is required.',
            ]);
        }

        return DB::transaction(function () use ($admin, $section, $userIds, $reason) {
            $assigned = 0;
            $already = 0;
            $skipped = [];
            $occupancy = $section->activeEnrollments()->count();

            foreach ($userIds as $userId) {
                $enrollment = StudentEnrollment::where('user_id', $userId)
                    ->where('enrollment_status', 'active')
                    ->orderByDesc('id')
                    ->first();

                if (! $enrollment) {
                    $skipped[] = ['user_id' => $userId, 'reason' => 'No active enrollment.'];

                    continue;
                }

                if ((int) $enrollment->academic_section_id === (int) $section->id) {
                    $already++;

                    continue;
                }

                if ($section->capacity !== null && $occupancy >= (int) $section->capacity) {
                    $skipped[] = ['user_id' => $userId, 'reason' => 'Section is at capacity.'];

                    continue;
                }

                $before = [
                    'academic_level_id' => $enrollment->academic_level_id,
                    'academic_section_id' => $enrollment->academic_section_id,
                ];

                $enrollment->update([
                    'academic_level_id' => $section->academic_level_id,
                    'academic_section_id' => $section->id,
                ]);

                EnrollmentHistory::create([
                    'user_id' => $userId,
                    'from_academic_level_id' => $before['academic_level_id'],
                    'from_academic_section_id' => $before['academic_section_id'],
                    'from_academic_year' => $enrollment->academic_year,
                    'to_department_id' => $enrollment->department_id,
                    'to_academic_level_id' => $section->academic_level_id,
                    'to_academic_section_id' => $section->id,
                    'to_academic_year' => $enrollment->academic_year,
                    'action_type' => 'section_transfer',
                    'reason' => $reason,
                    'effective_date' => now()->toDateString(),
                    'authorized_by' => $admin->id,
                ]);

                $this->audit($admin, 'student.section_assigned', AcademicSection::class, $section->id, $userId, $before, [
                    'academic_level_id' => $section->academic_level_id,
                    'academic_section_id' => $section->id,
                ], $reason);

                $assigned++;
                $occupancy++;
            }

            return [
                'assigned' => $assigned,
                'already_in_section' => $already,
                'skipped' => $skipped,
            ];
        });
    }

    /**
     * The students currently occupying a section.
     */
    public function roster(int $sectionId): array
    {
        $section = AcademicSection::with('level')->find($sectionId);

        if (! $section) {
            throw ValidationException::withMessages([
                'section' => 'The selected section does not exist.',
            ]);
        }

        $students = StudentEnrollment::with('user')
            ->where('academic_section_id', $sectionId)
            ->where('enrollment_status', 'active')
            ->orderBy('id')
            ->get()
            ->map(fn (StudentEnrollment $enrollment) => [
                'enrollment_id' => $enrollment->id,
                'user_id' => $enrollment->user_id,
                'name' => $enrollment->user?->name,
                'student_id' => $enrollment->user?->student_id,
                'email' => $enrollment->user?->email,
                'academic_level_id' => $enrollment->academic_level_id,
                'academic_section_id' => $enrollment->academic_section_id,
                'academic_year' => $enrollment->academic_year,
            ])->all();

        return [
            'section' => [
                'id' => $section->id,
                'name' => $section->name,
                'capacity' => $section->capacity,
                'academic_level_id' => $section->academic_level_id,
                'level' => $section->level?->name,
            ],
            'enrolled' => count($students),
            'students' => $students,
        ];
    }
}
