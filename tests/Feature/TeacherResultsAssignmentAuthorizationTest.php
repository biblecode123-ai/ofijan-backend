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

class TeacherResultsAssignmentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $teacher;
    private User $assignedStudent;
    private User $unassignedStudent;
    private Exam $exam;

    protected function setUp(): void
    {
        parent::setUp();

        $teacherRole = Role::firstOrCreate(
            ['slug' => 'teacher'],
            ['name' => 'Teacher', 'description' => 'Teacher'],
        );
        $studentRole = Role::firstOrCreate(
            ['slug' => 'student'],
            ['name' => 'Student', 'description' => 'Student'],
        );

        $this->teacher = User::factory()->create(['role_id' => $teacherRole->id]);
        $department = Department::factory()->create();

        $this->assignedStudent = User::factory()->create([
            'role_id' => $studentRole->id,
            'department_id' => $department->id,
        ]);
        $this->unassignedStudent = User::factory()->create([
            'role_id' => $studentRole->id,
            'department_id' => $department->id,
        ]);

        TeacherStudent::create([
            'teacher_id' => $this->teacher->id,
            'student_id' => $this->assignedStudent->id,
        ]);

        $category = ExamCategory::factory()->create();
        $this->exam = Exam::factory()->create([
            'created_by' => $this->teacher->id,
            'category_id' => $category->id,
            'department_id' => $department->id,
        ]);

        ExamStudent::create([
            'exam_id' => $this->exam->id,
            'student_id' => $this->assignedStudent->id,
            'assigned_by' => $this->teacher->id,
            'is_active' => true,
        ]);

        ExamAttempt::factory()->create([
            'exam_id' => $this->exam->id,
            'user_id' => $this->assignedStudent->id,
            'status' => 'completed',
        ]);
        ExamAttempt::factory()->create([
            'exam_id' => $this->exam->id,
            'user_id' => $this->unassignedStudent->id,
            'status' => 'completed',
        ]);
    }

    public function test_teacher_exam_results_include_only_students_assigned_to_that_exam(): void
    {
        $response = $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/teacher/exams/'.$this->exam->id.'/results');

        $response->assertOk();
        $ids = collect($response->json('results.data'))->pluck('student_id')->map(fn ($id) => (int) $id)->all();

        $this->assertContains($this->assignedStudent->id, $ids);
        $this->assertNotContains($this->unassignedStudent->id, $ids);
        $this->assertSame(1, $response->json('summary.total_completed'));
    }

    public function test_teacher_cannot_read_an_unassigned_students_exam_result(): void
    {
        $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/teacher/exams/'.$this->exam->id.'/students/'.$this->unassignedStudent->id.'/result')
            ->assertNotFound();
    }

    public function test_teacher_can_read_an_assigned_students_exam_result(): void
    {
        $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/teacher/exams/'.$this->exam->id.'/students/'.$this->assignedStudent->id.'/result')
            ->assertOk();
    }

    public function test_teacher_cannot_read_unassigned_student_performance(): void
    {
        $this->actingAs($this->teacher, 'sanctum')
            ->getJson('/api/v1/performance/student/'.$this->unassignedStudent->id)
            ->assertForbidden();
    }

}
