<?php

namespace Tests\Feature\StudentManagement;

use App\Models\Department;
use App\Models\EnrollmentHistory;
use App\Models\Role;
use App\Models\StudentAdminAudit;
use App\Models\StudentEnrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BulkStudentModuleTest extends TestCase
{
    use RefreshDatabase;

    private Department $department;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRoleId = Role::where('slug', 'admin')->value('id');
        if (! $adminRoleId) {
            $adminRoleId = Role::create(['name' => 'Admin', 'slug' => 'admin'])->id;
        }

        $this->admin = User::create([
            'name' => 'Bulk Students Admin',
            'email' => 'admin.' . Str::lower(Str::random(8)) . '@example.test',
            'password' => Hash::make('password'),
            'role_id' => $adminRoleId,
            'is_active' => true,
            'email_verified' => 1,
        ]);

        $this->department = Department::query()->firstOrFail();

        Sanctum::actingAs($this->admin);
    }

    private function url(string $path = ''): string
    {
        return '/api/v1/admin/student-management' . $path;
    }

    /**
     * @return array{program_id: int, level_id: int, section_id: int, batch_id: int}
     */
    private function createStructure(string $label, ?int $capacity = null, ?int $departmentId = null): array
    {
        $departmentId ??= $this->department->id;

        $program = $this->postJson($this->url('/programs'), [
            'department_id' => $departmentId,
            'name' => "Program {$label}",
            'code' => 'P' . Str::upper(Str::random(5)),
            'duration_years' => 4,
        ])->assertCreated()->json('data');

        $level = $this->postJson($this->url('/levels'), [
            'department_id' => $departmentId,
            'name' => "Level {$label}",
            'level_type' => 'academic_level',
        ])->assertCreated()->json('data');

        $section = $this->postJson($this->url('/sections'), [
            'academic_level_id' => $level['id'],
            'name' => "Section {$label}",
            'capacity' => $capacity,
        ])->assertCreated()->json('data');

        $batch = $this->postJson($this->url('/batches'), [
            'name' => 'Batch ' . $label,
            'academic_year' => '2018 E.C.',
            'intake_year' => 2026,
        ])->assertCreated()->json('data');

        return [
            'program_id' => $program['id'],
            'level_id' => $level['id'],
            'section_id' => $section['id'],
            'batch_id' => $batch['id'],
        ];
    }

    private function previewAndCommit(array $structure, array $rows): array
    {
        $preview = $this->postJson($this->url('/imports/preview'), [
            'source' => 'csv',
            'original_filename' => 'students.csv',
            'context' => [
                'department_id' => $this->department->id,
                'academic_program_id' => $structure['program_id'],
                'academic_level_id' => $structure['level_id'],
                'admission_batch_id' => $structure['batch_id'],
                'academic_year' => '2018 E.C.',
            ],
            'rows' => $rows,
        ])->assertCreated()->json('data');

        $commit = $this->postJson($this->url("/imports/{$preview['id']}/commit"), [])
            ->assertOk()
            ->json('data');

        return ['preview' => $preview, 'commit' => $commit];
    }

    private function studentRows(int $count): array
    {
        $rows = [];
        for ($i = 1; $i <= $count; $i++) {
            $rows[] = [
                'student_id' => 'TST-' . Str::upper(Str::random(8)),
                'first_name' => "Student{$i}",
                'middle_name' => 'Test',
                'last_name' => 'Candidate',
                'gender' => $i % 2 === 0 ? 'female' : 'male',
                'email' => 'student' . $i . '.' . Str::lower(Str::random(8)) . '@example.test',
                'phone_number' => '09110000' . $i,
            ];
        }

        return $rows;
    }

    public function test_admin_can_create_and_list_academic_structure(): void
    {
        $structure = $this->createStructure('List');

        $response = $this->getJson($this->url('/structure?department_id=' . $this->department->id))
            ->assertOk();

        $data = $response->json('data');

        $this->assertContains($structure['program_id'], array_column($data['programs'], 'id'));
        $this->assertContains($structure['level_id'], array_column($data['levels'], 'id'));
        $this->assertContains($structure['batch_id'], array_column($data['batches'], 'id'));
    }

    public function test_bulk_import_previews_valid_rows_and_commits_them(): void
    {
        $structure = $this->createStructure('Import');
        $rows = $this->studentRows(2);
        $rows[] = ['first_name' => 'Missing', 'last_name' => '']; // invalid: no last name

        $result = $this->previewAndCommit($structure, $rows);

        $this->assertSame(3, $result['preview']['total_rows']);
        $this->assertSame(2, $result['preview']['valid_rows']);
        $this->assertSame(1, $result['preview']['invalid_rows']);
        $this->assertSame(2, $result['commit']['imported']);
        $this->assertSame(0, $result['commit']['failed']);

        $studentRoleId = Role::where('slug', 'student')->value('id');

        foreach (array_slice($rows, 0, 2) as $row) {
            $user = User::where('student_id', $row['student_id'])->first();
            $this->assertNotNull($user, 'Imported student should exist.');
            $this->assertSame($studentRoleId, (int) $user->role_id);
            $this->assertSame('bulk_import', $user->registration_source);
            $this->assertSame((int) $this->department->id, (int) $user->department_id);

            $enrollment = StudentEnrollment::where('user_id', $user->id)
                ->where('enrollment_status', 'active')
                ->first();

            $this->assertNotNull($enrollment);
            $this->assertSame($structure['level_id'], (int) $enrollment->academic_level_id);
            $this->assertSame($structure['batch_id'], (int) $enrollment->admission_batch_id);
        }

        $this->assertSame(2, StudentAdminAudit::where('action', 'student.registered')->count());
        $this->assertSame(1, StudentAdminAudit::where('action', 'student_import.committed')->count());
        $this->assertSame(2, EnrollmentHistory::where('action_type', 'initial_enrollment')->count());

        // Replaying the commit must be refused, not duplicate the students.
        $this->postJson($this->url("/imports/{$result['preview']['id']}/commit"), [])
            ->assertStatus(422);

        $this->assertSame(2, User::whereIn('student_id', array_column(array_slice($rows, 0, 2), 'student_id'))->count());
    }

    public function test_duplicate_student_ids_inside_a_file_are_rejected(): void
    {
        $structure = $this->createStructure('Duplicates');
        $rows = $this->studentRows(2);
        $rows[1]['student_id'] = $rows[0]['student_id'];

        $preview = $this->postJson($this->url('/imports/preview'), [
            'context' => [
                'department_id' => $this->department->id,
                'academic_level_id' => $structure['level_id'],
            ],
            'rows' => $rows,
        ])->assertCreated()->json('data');

        $this->assertSame(1, $preview['valid_rows']);
        $this->assertSame(1, $preview['invalid_rows']);
        $this->assertStringContainsString('duplicated', json_encode($preview['rows'][1]['errors']));
    }

    public function test_section_assignment_enforces_capacity_and_is_idempotent(): void
    {
        $structure = $this->createStructure('Capacity');
        $rows = $this->studentRows(2);
        $this->previewAndCommit($structure, $rows);

        $userIds = User::whereIn('student_id', array_column($rows, 'student_id'))->pluck('id')->all();

        $smallSection = $this->postJson($this->url('/sections'), [
            'academic_level_id' => $structure['level_id'],
            'name' => 'Section Small ' . Str::random(4),
            'capacity' => 1,
        ])->assertCreated()->json('data');

        $first = $this->postJson($this->url("/sections/{$smallSection['id']}/assignments"), [
            'user_ids' => $userIds,
            'reason' => 'Sectioning',
        ])->assertOk()->json('data');

        $this->assertSame(1, $first['assigned']);
        $this->assertCount(1, $first['skipped']);

        // Assigning the same student again changes nothing.
        $assignedUserId = $userIds[0];
        $replay = $this->postJson($this->url("/sections/{$smallSection['id']}/assignments"), [
            'user_ids' => [$assignedUserId],
        ])->assertOk()->json('data');

        $this->assertSame(0, $replay['assigned']);
        $this->assertSame(1, $replay['already_in_section']);

        $roster = $this->getJson($this->url("/sections/{$smallSection['id']}/roster"))
            ->assertOk()
            ->json('data');

        $this->assertSame(1, $roster['enrolled']);
    }

    public function test_promotion_moves_enrollments_and_second_run_is_a_no_op(): void
    {
        $structure = $this->createStructure('Promotion');
        $rows = $this->studentRows(2);
        $this->previewAndCommit($structure, $rows);

        $nextLevel = $this->postJson($this->url('/levels'), [
            'department_id' => $this->department->id,
            'name' => 'Level Next ' . Str::random(4),
        ])->assertCreated()->json('data');

        $first = $this->postJson($this->url('/progression/promote'), [
            'from_level_id' => $structure['level_id'],
            'to_level_id' => $nextLevel['id'],
            'academic_year' => '2019 E.C.',
            'reason' => 'Annual promotion',
        ])->assertOk()->json('data');

        $this->assertSame(2, $first['promoted']);

        $userIds = User::whereIn('student_id', array_column($rows, 'student_id'))->pluck('id')->all();

        foreach ($userIds as $userId) {
            $this->assertDatabaseHas('student_enrollments', [
                'user_id' => $userId,
                'academic_level_id' => $nextLevel['id'],
                'academic_year' => '2019 E.C.',
                'enrollment_status' => 'active',
            ]);
        }

        $this->assertSame(2, EnrollmentHistory::where('action_type', 'promotion')->count());
        $this->assertSame(2, StudentAdminAudit::where('action', 'student.promoted')->count());

        $second = $this->postJson($this->url('/progression/promote'), [
            'from_level_id' => $structure['level_id'],
            'to_level_id' => $nextLevel['id'],
        ])->assertOk()->json('data');

        $this->assertSame(0, $second['promoted']);
        $this->assertSame(2, EnrollmentHistory::where('action_type', 'promotion')->count());
    }

    public function test_students_cannot_reach_admin_student_management(): void
    {
        $studentRoleId = Role::where('slug', 'student')->value('id')
            ?? Role::create(['name' => 'Student', 'slug' => 'student'])->id;

        $student = User::create([
            'name' => 'Plain Student',
            'email' => 'plain.' . Str::lower(Str::random(8)) . '@example.test',
            'password' => Hash::make('password'),
            'role_id' => $studentRoleId,
            'is_active' => true,
        ]);

        Sanctum::actingAs($student);

        $this->getJson($this->url('/structure'))->assertStatus(403);
        $this->postJson($this->url('/imports/preview'), [])->assertStatus(403);
    }
}
