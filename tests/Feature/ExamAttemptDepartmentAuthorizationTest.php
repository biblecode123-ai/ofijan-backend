<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Role;
use App\Models\TeacherStudent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamAttemptDepartmentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $teacher;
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

        $assignedStudent = User::factory()->create([
            'role_id' => $studentRole->id,
            'department_id' => $this->assignedDepartment->id,
        ]);

        TeacherStudent::create([
            'teacher_id' => $this->teacher->id,
            'student_id' => $assignedStudent->id,
        ]);
    }

    private function attemptForDepartment(Department $department): ExamAttempt
    {
        $category = ExamCategory::factory()->create();

        $exam = Exam::factory()->create([
            'category_id' => $category->id,
            'department_id' => $department->id,
        ]);

        $student = User::factory()->create([
            'role_id' => Role::where('slug', 'student')->value('id'),
            'department_id' => $department->id,
        ]);

        return ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
        ]);
    }

    public function test_teacher_attempt_listing_is_limited_to_departments_of_assigned_students(): void
    {
        $assignedAttempt = $this->attemptForDepartment($this->assignedDepartment);
        $otherAttempt = $this->attemptForDepartment($this->otherDepartment);

        $response = $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/exam-attempts');

        $response->assertOk();
        $ids = collect($response->json('data'))->pluck('id')->map(fn ($id) => (int) $id)->all();

        $this->assertContains($assignedAttempt->id, $ids);
        $this->assertNotContains($otherAttempt->id, $ids);
    }

    public function test_teacher_cannot_open_an_attempt_from_an_unassigned_department(): void
    {
        $foreignAttempt = $this->attemptForDepartment($this->otherDepartment);

        $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/exam-attempts/'.$foreignAttempt->id)
            ->assertForbidden();
    }

    public function test_teacher_can_open_an_attempt_from_a_department_of_an_assigned_student(): void
    {
        $assignedAttempt = $this->attemptForDepartment($this->assignedDepartment);

        $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/exam-attempts/'.$assignedAttempt->id)
            ->assertOk();
    }
}
