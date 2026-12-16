<?php

namespace App\Services\StudentManagement;

use App\Models\AcademicSection;
use App\Models\EnrollmentHistory;
use App\Models\Role;
use App\Models\StudentEnrollment;
use App\Models\StudentImportBatch;
use App\Models\StudentImportRow;
use App\Models\User;
use App\Services\StudentManagement\Concerns\RecordsStudentAudit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StudentRegistrationService
{
    use RecordsStudentAudit;

    public function __construct(private readonly StudentStructureService $structure)
    {
    }

    /**
     * Stage rows for review. Every row is persisted with a valid/invalid status
     * and its per-field errors; nothing is written to users/enrollments yet.
     */
    public function preview(
        User $admin,
        array $context,
        array $rows,
        string $source = 'manual',
        ?string $filename = null,
    ): StudentImportBatch {
        $context = $this->structure->validateContext($context);

        if ($rows === []) {
            throw ValidationException::withMessages(['rows' => 'At least one row is required.']);
        }

        return DB::transaction(function () use ($admin, $context, $rows, $source, $filename) {
            $batch = StudentImportBatch::create([
                'admin_id' => $admin->id,
                'source' => $source,
                'original_filename' => $filename,
                'status' => 'previewed',
                'structure' => $context,
                'total_rows' => count($rows),
            ]);

            $seenStudentIds = [];
            $seenEmails = [];
            $sectionOccupancy = $this->sectionOccupancy($context['academic_section_id']);
            $valid = 0;
            $invalid = 0;

            foreach (array_values($rows) as $index => $row) {
                [$payload, $errors] = $this->validateRow((array) $row, $seenStudentIds, $seenEmails);

                if ($errors === [] && $payload['student_id'] !== null) {
                    $seenStudentIds[$payload['student_id']] = true;
                }
                if ($errors === [] && $payload['email'] !== null) {
                    $seenEmails[mb_strtolower($payload['email'])] = true;
                }

                if ($errors === [] && $context['academic_section_id'] !== null
                    && $this->sectionIsFull($context['academic_section_id'], $sectionOccupancy)) {
                    $errors['academic_section_id'] = ['The section is already at capacity.'];
                }

                if ($errors === []) {
                    $sectionOccupancy++;
                    $valid++;
                } else {
                    $invalid++;
                }

                StudentImportRow::create([
                    'student_import_batch_id' => $batch->id,
                    'row_number' => $index + 1,
                    'student_id' => $payload['student_id'],
                    'first_name' => $payload['first_name'],
                    'middle_name' => $payload['middle_name'],
                    'last_name' => $payload['last_name'],
                    'gender' => $payload['gender'],
                    'email' => $payload['email'],
                    'phone_number' => $payload['phone_number'],
                    'status' => $errors === [] ? 'valid' : 'invalid',
                    'errors' => $errors ?: null,
                    'payload' => $payload,
                ]);
            }

            $batch->update(['valid_rows' => $valid, 'invalid_rows' => $invalid]);

            $this->audit($admin, 'student_import.previewed', StudentImportBatch::class, $batch->id, null, [], [
                'total_rows' => count($rows),
                'valid_rows' => $valid,
                'invalid_rows' => $invalid,
            ]);

            return $batch->fresh('rows');
        });
    }

    /**
     * Create the users, enrollments and history for every valid row. The whole
     * batch is transactional: either every created student lands or none does.
     * Re-running a committed batch is refused, so the endpoint is idempotent.
     */
    public function commit(User $admin, StudentImportBatch $batch, ?string $reason = null): array
    {
        if ($batch->status === 'committed') {
            throw ValidationException::withMessages([
                'batch' => 'This import batch has already been committed.',
            ]);
        }

        $context = $this->structure->validateContext($batch->structure ?? []);
        $studentRoleId = Role::where('slug', 'student')->value('id');

        if (! $studentRoleId) {
            throw ValidationException::withMessages([
                'role' => 'The student role is missing; run the role seeder first.',
            ]);
        }

        return DB::transaction(function () use ($admin, $batch, $context, $studentRoleId, $reason) {
            $imported = 0;
            $failed = 0;
            $skipped = 0;

            foreach ($batch->rows()->orderBy('row_number')->get() as $row) {
                if ($row->status === 'imported') {
                    $imported++;

                    continue;
                }

                if ($row->status === 'invalid') {
                    $skipped++;

                    continue;
                }

                $payload = $row->payload ?? [];
                $errors = $this->commitRowErrors($payload);

                if ($errors !== []) {
                    $row->update(['status' => 'failed', 'errors' => $errors]);
                    $failed++;

                    continue;
                }

                $user = $this->createStudentUser($payload, $context, (int) $studentRoleId);

                $enrollment = StudentEnrollment::create([
                    'user_id' => $user->id,
                    'department_id' => $context['department_id'],
                    'academic_program_id' => $context['academic_program_id'],
                    'admission_batch_id' => $context['admission_batch_id'],
                    'academic_level_id' => $context['academic_level_id'],
                    'academic_section_id' => $context['academic_section_id'],
                    'academic_year' => $context['academic_year'],
                    'enrollment_status' => 'active',
                    'start_date' => now()->toDateString(),
                ]);

                EnrollmentHistory::create([
                    'user_id' => $user->id,
                    'to_department_id' => $context['department_id'],
                    'to_academic_level_id' => $context['academic_level_id'],
                    'to_academic_section_id' => $context['academic_section_id'],
                    'to_academic_year' => $context['academic_year'],
                    'action_type' => 'initial_enrollment',
                    'reason' => 'Bulk student registration.',
                    'effective_date' => now()->toDateString(),
                    'authorized_by' => $admin->id,
                ]);

                $row->update(['status' => 'imported', 'user_id' => $user->id]);

                $this->audit($admin, 'student.registered', User::class, $user->id, $user->id, [], [
                    'student_id' => $user->student_id,
                    'department_id' => $context['department_id'],
                    'enrollment_id' => $enrollment->id,
                ], $reason);

                $imported++;
            }

            $batch->update([
                'status' => $imported > 0 ? 'committed' : 'failed',
                'committed_at' => now(),
                'valid_rows' => $batch->rows()->where('status', 'valid')->count() + $imported,
                'invalid_rows' => $batch->rows()->whereIn('status', ['invalid', 'failed'])->count(),
            ]);

            $this->audit($admin, 'student_import.committed', StudentImportBatch::class, $batch->id, null, [], [
                'imported' => $imported,
                'failed' => $failed,
                'skipped' => $skipped,
            ], $reason);

            return [
                'imported' => $imported,
                'failed' => $failed,
                'skipped' => $skipped,
                'batch' => $batch->fresh('rows'),
            ];
        });
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<string, list<string>>}
     */
    private function validateRow(array $row, array $seenStudentIds, array $seenEmails): array
    {
        $payload = [
            'student_id' => $this->clean($row['student_id'] ?? null),
            'first_name' => $this->clean($row['first_name'] ?? null),
            'middle_name' => $this->clean($row['middle_name'] ?? null),
            'last_name' => $this->clean($row['last_name'] ?? null),
            'gender' => $this->clean($row['gender'] ?? null),
            'email' => $this->clean($row['email'] ?? null),
            'phone_number' => $this->clean($row['phone_number'] ?? null),
        ];

        $errors = [];

        if ($payload['first_name'] === null) {
            $errors['first_name'] = ['First name is required.'];
        }
        if ($payload['last_name'] === null) {
            $errors['last_name'] = ['Last name is required.'];
        }

        if ($payload['gender'] !== null) {
            $gender = mb_strtolower($payload['gender']);
            if (! in_array($gender, ['male', 'female'], true)) {
                $errors['gender'] = ['Gender must be male or female.'];
            } else {
                $payload['gender'] = $gender;
            }
        }

        if ($payload['student_id'] !== null) {
            if (isset($seenStudentIds[$payload['student_id']])) {
                $errors['student_id'] = ['Student ID is duplicated inside this file.'];
            } elseif (User::withTrashed()->where('student_id', $payload['student_id'])->exists()) {
                $errors['student_id'] = ['Student ID is already registered.'];
            }
        }

        if ($payload['email'] !== null) {
            if (! filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = ['Email is not valid.'];
            } elseif (isset($seenEmails[mb_strtolower($payload['email'])])) {
                $errors['email'] = ['Email is duplicated inside this file.'];
            } elseif (User::withTrashed()->whereRaw('LOWER(email) = ?', [mb_strtolower($payload['email'])])->exists()) {
                $errors['email'] = ['Email is already registered.'];
            }
        }

        return [$payload, $errors];
    }

    /**
     * Re-check uniqueness at commit time: the preview may be minutes old.
     *
     * @return array<string, list<string>>
     */
    private function commitRowErrors(array $payload): array
    {
        $errors = [];

        $studentId = $payload['student_id'] ?? null;
        if ($studentId !== null && User::withTrashed()->where('student_id', $studentId)->exists()) {
            $errors['student_id'] = ['Student ID is already registered.'];
        }

        $email = $payload['email'] ?? null;
        if ($email !== null && User::withTrashed()->whereRaw('LOWER(email) = ?', [mb_strtolower($email)])->exists()) {
            $errors['email'] = ['Email is already registered.'];
        }

        return $errors;
    }

    private function createStudentUser(array $payload, array $context, int $studentRoleId): User
    {
        $fullName = trim(implode(' ', array_filter([
            $payload['first_name'] ?? null,
            $payload['middle_name'] ?? null,
            $payload['last_name'] ?? null,
        ])));

        $studentId = $payload['student_id'] ?? null;

        return User::create([
            'name' => $fullName,
            'student_id' => $studentId ?? $this->nextStudentId($context['academic_year']),
            'email' => $payload['email'] ?? $this->placeholderEmail($studentId, $payload['first_name'] ?? 'student'),
            'password' => Hash::make(Str::random(24)),
            'role_id' => $studentRoleId,
            'department_id' => $context['department_id'],
            'gender' => $payload['gender'] ?? null,
            'phone_number' => $payload['phone_number'] ?? null,
            'registration_source' => 'bulk_import',
            'is_active' => true,
            'must_change_password' => true,
        ]);
    }

    private function nextStudentId(?string $academicYear): string
    {
        $year = $academicYear !== null && preg_match('/\d{4}/', $academicYear, $m) === 1
            ? $m[0]
            : now()->format('Y');

        do {
            $candidate = 'STU-' . $year . '-' . strtoupper(Str::random(5));
        } while (User::withTrashed()->where('student_id', $candidate)->exists());

        return $candidate;
    }

    private function placeholderEmail(?string $studentId, string $firstName): string
    {
        $base = Str::slug($studentId ?: $firstName) ?: 'student';

        do {
            $email = $base . '.' . Str::lower(Str::random(8)) . '@students.ofijan.local';
        } while (User::withTrashed()->where('email', $email)->exists());

        return $email;
    }

    private function clean(mixed $value): ?string
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function sectionOccupancy(?int $sectionId): int
    {
        if ($sectionId === null) {
            return 0;
        }

        return StudentEnrollment::where('academic_section_id', $sectionId)
            ->where('enrollment_status', 'active')
            ->count();
    }

    private function sectionIsFull(int $sectionId, int $occupancy): bool
    {
        $capacity = AcademicSection::whereKey($sectionId)->value('capacity');

        return $capacity !== null && $occupancy >= (int) $capacity;
    }
}
