<?php

namespace App\Services\StudentManagement;

use App\Models\AcademicLevel;
use App\Models\AcademicProgram;
use App\Models\AcademicSection;
use App\Models\AdmissionBatch;
use App\Models\Department;
use App\Models\User;
use App\Services\StudentManagement\Concerns\RecordsStudentAudit;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentStructureService
{
    use RecordsStudentAudit;

    /**
     * The structure an admin picks from when registering or promoting students.
     */
    public function tree(?int $departmentId = null): array
    {
        return [
            'programs' => AcademicProgram::query()
                ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
                ->orderBy('name')
                ->get()
                ->map(fn (AcademicProgram $program) => [
                    'id' => $program->id,
                    'department_id' => $program->department_id,
                    'name' => $program->name,
                    'code' => $program->code,
                    'level_type' => $program->level_type,
                    'duration_years' => $program->duration_years,
                    'is_active' => $program->is_active,
                ])->all(),

            'levels' => AcademicLevel::query()
                ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
                ->with(['sections' => fn ($q) => $q->orderBy('name')])
                ->orderBy('display_order')
                ->orderBy('name')
                ->get()
                ->map(fn (AcademicLevel $level) => [
                    'id' => $level->id,
                    'department_id' => $level->department_id,
                    'name' => $level->name,
                    'level_type' => $level->level_type,
                    'program_type' => $level->program_type,
                    'display_order' => $level->display_order,
                    'is_active' => $level->is_active,
                    'sections' => $level->sections->map(fn (AcademicSection $section) => [
                        'id' => $section->id,
                        'name' => $section->name,
                        'capacity' => $section->capacity,
                        'is_active' => $section->is_active,
                        'enrolled' => $section->activeEnrollments()->count(),
                    ])->all(),
                ])->all(),

            'batches' => AdmissionBatch::query()
                ->orderByDesc('intake_year')
                ->orderBy('name')
                ->get()
                ->map(fn (AdmissionBatch $batch) => [
                    'id' => $batch->id,
                    'name' => $batch->name,
                    'academic_year' => $batch->academic_year,
                    'intake_year' => $batch->intake_year,
                    'is_active' => $batch->is_active,
                ])->all(),
        ];
    }

    public function createProgram(User $admin, array $data): AcademicProgram
    {
        $this->assertDepartment((int) $data['department_id']);

        $exists = AcademicProgram::query()
            ->where('department_id', $data['department_id'])
            ->whereRaw('LOWER(code) = ?', [mb_strtolower((string) $data['code'])])
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'code' => 'A program with this code already exists for the department.',
            ]);
        }

        $program = AcademicProgram::create([
            'department_id' => $data['department_id'],
            'name' => $data['name'],
            'code' => $data['code'],
            'level_type' => $data['level_type'] ?? null,
            'duration_years' => $data['duration_years'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        $this->audit($admin, 'academic_program.created', AcademicProgram::class, $program->id, null, [], [
            'department_id' => $program->department_id,
            'name' => $program->name,
            'code' => $program->code,
        ]);

        return $program;
    }

    public function createLevel(User $admin, array $data): AcademicLevel
    {
        $this->assertDepartment((int) $data['department_id']);

        $duplicate = AcademicLevel::query()
            ->where('department_id', $data['department_id'])
            ->whereRaw('LOWER(name) = ?', [mb_strtolower((string) $data['name'])])
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'name' => 'This level already exists for the department.',
            ]);
        }

        $level = AcademicLevel::create([
            'department_id' => $data['department_id'],
            'name' => $data['name'],
            'level_type' => $data['level_type'] ?? 'academic_level',
            'program_type' => $data['program_type'] ?? null,
            'display_order' => $data['display_order']
                ?? (int) AcademicLevel::where('department_id', $data['department_id'])->max('display_order') + 1,
            'is_active' => $data['is_active'] ?? true,
        ]);

        $this->audit($admin, 'academic_level.created', AcademicLevel::class, $level->id, null, [], [
            'department_id' => $level->department_id,
            'name' => $level->name,
        ]);

        return $level;
    }

    public function createSection(User $admin, array $data): AcademicSection
    {
        $level = AcademicLevel::find($data['academic_level_id']);

        if (! $level) {
            throw ValidationException::withMessages([
                'academic_level_id' => 'The selected level does not exist.',
            ]);
        }

        $duplicate = AcademicSection::query()
            ->where('academic_level_id', $level->id)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower((string) $data['name'])])
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'name' => 'This section already exists for the level.',
            ]);
        }

        $section = AcademicSection::create([
            'academic_level_id' => $level->id,
            'name' => $data['name'],
            'capacity' => $data['capacity'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        $this->audit($admin, 'academic_section.created', AcademicSection::class, $section->id, null, [], [
            'academic_level_id' => $section->academic_level_id,
            'name' => $section->name,
            'capacity' => $section->capacity,
        ]);

        return $section;
    }

    public function createBatch(User $admin, array $data): AdmissionBatch
    {
        if (AdmissionBatch::where('name', $data['name'])->exists()) {
            throw ValidationException::withMessages([
                'name' => 'An admission batch with this name already exists.',
            ]);
        }

        $batch = AdmissionBatch::create([
            'name' => $data['name'],
            'academic_year' => $data['academic_year'] ?? null,
            'intake_year' => $data['intake_year'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        $this->audit($admin, 'admission_batch.created', AdmissionBatch::class, $batch->id, null, [], [
            'name' => $batch->name,
            'academic_year' => $batch->academic_year,
        ]);

        return $batch;
    }

    /**
     * Validate a registration context (department/program/level/section/batch)
     * and return it normalized. Throws a 422 on the first broken reference.
     */
    public function validateContext(array $context): array
    {
        $departmentId = (int) ($context['department_id'] ?? 0);
        $this->assertDepartment($departmentId);

        $programId = isset($context['academic_program_id']) ? (int) $context['academic_program_id'] : null;
        if ($programId !== null && $programId > 0) {
            $program = AcademicProgram::find($programId);
            if (! $program || (int) $program->department_id !== $departmentId) {
                throw ValidationException::withMessages([
                    'context.academic_program_id' => 'The program does not belong to the selected department.',
                ]);
            }
        } else {
            $programId = null;
        }

        $levelId = isset($context['academic_level_id']) ? (int) $context['academic_level_id'] : null;
        if ($levelId !== null && $levelId > 0) {
            $level = AcademicLevel::find($levelId);
            if (! $level || (int) $level->department_id !== $departmentId) {
                throw ValidationException::withMessages([
                    'context.academic_level_id' => 'The level does not belong to the selected department.',
                ]);
            }
        } else {
            $levelId = null;
        }

        $sectionId = isset($context['academic_section_id']) ? (int) $context['academic_section_id'] : null;
        if ($sectionId !== null && $sectionId > 0) {
            $section = AcademicSection::find($sectionId);
            if (! $section || ($levelId !== null && (int) $section->academic_level_id !== $levelId)) {
                throw ValidationException::withMessages([
                    'context.academic_section_id' => 'The section does not belong to the selected level.',
                ]);
            }
        } else {
            $sectionId = null;
        }

        $batchId = isset($context['admission_batch_id']) ? (int) $context['admission_batch_id'] : null;
        if ($batchId !== null && $batchId > 0) {
            if (! AdmissionBatch::whereKey($batchId)->exists()) {
                throw ValidationException::withMessages([
                    'context.admission_batch_id' => 'The selected admission batch does not exist.',
                ]);
            }
        } else {
            $batchId = null;
        }

        return [
            'department_id' => $departmentId,
            'academic_program_id' => $programId,
            'academic_level_id' => $levelId,
            'academic_section_id' => $sectionId,
            'admission_batch_id' => $batchId,
            'academic_year' => $context['academic_year'] ?? null,
        ];
    }

    private function assertDepartment(int $departmentId): void
    {
        if ($departmentId <= 0 || ! Department::whereKey($departmentId)->exists()) {
            throw ValidationException::withMessages([
                'context.department_id' => 'The selected department does not exist.',
            ]);
        }
    }
}
