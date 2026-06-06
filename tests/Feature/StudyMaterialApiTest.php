<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\StudyPlan;
use App\Models\StudyPlanTarget;
use App\Models\StudyPlanTask;
use App\Models\StudyMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyMaterialApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $student;
    protected StudyPlan $studyPlan;
    protected StudyPlanTask $task;
    protected StudyPlanTarget $target;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->student = User::factory()->create(['role_id' => 3]);
        $department = Department::factory()->create();

        $this->studyPlan = StudyPlan::factory()->create([
            'student_id' => $this->student->id,
            'department_id' => $department->id,
        ]);

        $this->target = StudyPlanTarget::create([
            'study_plan_id' => $this->studyPlan->id,
            'target_type' => 'course',
            'course_id' => 1,
            'chapter_id' => 2,
        ]);

        $this->task = StudyPlanTask::create([
            'study_plan_id' => $this->studyPlan->id,
            'study_plan_target_id' => $this->target->id,
            'title' => 'Read Chapter',
            'scheduled_date' => now()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'status' => 'pending',
            'order' => 1,
        ]);
    }

    public function test_can_get_materials_for_task()
    {
        StudyMaterial::create([
            'title' => 'PDF Material',
            'type' => 'other',
            'file_path' => 'materials/test.pdf',
            'file_extension' => 'pdf',
            'course_id' => 1,
            'chapter_id' => 2,
            'created_by' => $this->student->id,
            'is_active' => true,
        ]);
        
        StudyMaterial::create([
            'title' => 'Wrong Material',
            'type' => 'other',
            'file_path' => 'materials/wrong.pdf',
            'file_extension' => 'pdf',
            'course_id' => 99, // Should not match
            'created_by' => $this->student->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->student)
                         ->getJson("/api/study-plan-tasks/{$this->task->id}/materials");

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.title', 'PDF Material');
    }

    public function test_unauthorized_user_cannot_get_materials()
    {
        $otherUser = User::factory()->create(['role_id' => 3]);

        $response = $this->actingAs($otherUser)
                         ->getJson("/api/study-plan-tasks/{$this->task->id}/materials");

        $response->assertStatus(403);
    }
}
