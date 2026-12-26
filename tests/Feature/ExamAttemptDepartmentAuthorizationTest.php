<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\ExamStudent;
use App\Models\Role;
use App\Models\TeacherStudent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamAttemptDepartmentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $teacher;
    private User $assignedStudent;
    private Department $assignedDepartment;
    private Department $otherDepartment;

    protected function setUp(): void
    {
        parent::setUp();

        $teacherRole = Role::firstOrCreate(['slug' => 'teacher'], ['name' => 'Teacher', 'description' => 'Teacher']);
        $studentRole = Role::firstOrCreate(['slug' => 'student'], ['name' => 'Student', 'description' => 'Student']);

        $this->teacher = User::factory()->create(['role_id' => $teacherRole->id]);
        $this->assignedDepartment = Department::factory()->create();
        $this->otherDepartment = Department::factory()->create();

        $this->assignedStudent = User::factory()->create([
            'role_id' => $studentRole->id,
            'department_id' => $this->assignedDepartment->id,
        ]);

        TeacherStudent::create([
            'teacher_id' => $this->teacher->id,
            'student_id' => $this->assignedStudent->id,
        ]);
    }

    private function attemptForStudent(User $student, Department $department, bool $assignToExam = true, ?int $createdBy = null): ExamAttempt
    {
        $category = ExamCategory::factory()->create();
        $exam = Exam::factory()->create([
            'category_id' => $category->id,
            'department_id' => $department->id,
            'created_by' => $createdBy ?? $this->teacher->id,
        ]);

        if ($assignToExam) {
            ExamStudent::create([
                'exam_id' => $exam->id,
                'student_id' => $student->id,
                'assigned_by' => $this->teacher->id,
                'is_active' => true,
            ]);
        }

        return ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
        ]);
    }

    public function test_teacher_attempt_listing_contains_only_their_students_with_active_exam_assignments(): void
    {
        $assignedAttempt = $this->attemptForStudent($this->assignedStudent, $this->assignedDepartment);

        $otherStudent = User::factory()->create([
            'role_id' => Role::where('slug', 'student')->value('id'),
            'department_id' => $this->otherDepartment->id,
        ]);
        // Even an active exam assignment is insufficient if the student is
        // not linked to this teacher.
        $otherAttempt = $this->attemptForStudent($otherStudent, $this->otherDepartment);

        $response = $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/exam-attempts');

        $response->assertOk();
        $ids = collect($response->json('data'))->pluck('id')->map(fn ($id) => (int) $id)->all();

        $this->assertContains($assignedAttempt->id, $ids);
        $this->assertNotContains($otherAttempt->id, $ids);
    }

    public function test_teacher_cannot_open_an_attempt_for_a_student_not_linked_to_them(): void
    {
        $otherStudent = User::factory()->create([
            'role_id' => Role::where('slug', 'student')->value('id'),
            'department_id' => $this->otherDepartment->id,
        ]);
        $foreignAttempt = $this->attemptForStudent($otherStudent, $this->otherDepartment);

        $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/exam-attempts/'.$foreignAttempt->id)
            ->assertForbidden();
    }

    public function test_teacher_cannot_open_an_attempt_without_an_active_exam_assignment(): void
    {
        $attempt = $this->attemptForStudent($this->assignedStudent, $this->assignedDepartment, false);

        $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/exam-attempts/'.$attempt->id)
            ->assertForbidden();
    }

    public function test_teacher_can_open_an_attempt_for_their_student_when_assigned_to_the_exam(): void
    {
        $attempt = $this->attemptForStudent($this->assignedStudent, $this->assignedDepartment);

        $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/exam-attempts/'.$attempt->id)
            ->assertOk();
    }

    public function test_teacher_cannot_open_an_attempt_for_another_teachers_exam(): void
    {
        $otherTeacher = User::factory()->create([
            'role_id' => Role::where('slug', 'teacher')->value('id'),
        ]);
        $attempt = $this->attemptForStudent($this->assignedStudent, $this->assignedDepartment, true, $otherTeacher->id);

        $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/exam-attempts/'.$attempt->id)
            ->assertForbidden();
    }

}
