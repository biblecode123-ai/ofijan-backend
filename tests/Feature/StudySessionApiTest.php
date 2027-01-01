<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Models\StudySession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudySessionApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $student;
    protected StudyPlan $studyPlan;
    protected StudyPlanTask $task;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->student = User::factory()->create(['role_id' => 3]);
        $department = Department::factory()->create();

        $this->studyPlan = StudyPlan::factory()->create([
            'student_id' => $this->student->id,
            'department_id' => $department->id,
        ]);

        $this->task = StudyPlanTask::create([
            'study_plan_id' => $this->studyPlan->id,
            'title' => 'Read Chapter 1',
            'scheduled_date' => now()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'status' => 'pending',
            'order' => 1,
        ]);
    }

    public function test_can_start_study_session()
    {
        $response = $this->actingAs($this->student)
                         ->postJson("/api/study-plan-tasks/{$this->task->id}/start");

        $response->assertStatus(200)
                 ->assertJsonPath('message', 'Task started successfully');

        $this->assertDatabaseHas('study_sessions', [
            'study_plan_task_id' => $this->task->id,
            'ended_at' => null,
        ]);

        $this->assertDatabaseHas('study_plan_tasks', [
            'id' => $this->task->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_cannot_start_already_in_progress_session()
    {
        $this->actingAs($this->student)
             ->postJson("/api/study-plan-tasks/{$this->task->id}/start");

        $response = $this->actingAs($this->student)
                         ->postJson("/api/study-plan-tasks/{$this->task->id}/start");

        $response->assertStatus(400)
                 ->assertJsonPath('message', 'Task is already in progress');
    }

    public function test_can_complete_study_session()
    {
        $this->actingAs($this->student)
             ->postJson("/api/study-plan-tasks/{$this->task->id}/start");

        // Fast forward 30 minutes
        $this->travel(30)->minutes();

        $response = $this->actingAs($this->student)
                         ->postJson("/api/study-plan-tasks/{$this->task->id}/complete");

        $response->assertStatus(200)
                 ->assertJsonPath('message', 'Task completed successfully');

        $this->assertDatabaseHas('study_plan_tasks', [
            'id' => $this->task->id,
            'status' => 'completed',
        ]);

        $this->assertDatabaseHas('study_sessions', [
            'study_plan_task_id' => $this->task->id,
            'actual_minutes' => 30,
        ]);
        
        $this->assertDatabaseMissing('study_sessions', [
            'study_plan_task_id' => $this->task->id,
            'ended_at' => null,
        ]);
    }


    public function test_cannot_start_a_session_for_another_students_task(): void
    {
        $otherStudent = User::factory()->create(['role_id' => 3]);
        $otherPlan = StudyPlan::factory()->create([
            'student_id' => $otherStudent->id,
            'department_id' => $this->studyPlan->department_id,
        ]);
        $otherTask = StudyPlanTask::create([
            'study_plan_id' => $otherPlan->id,
            'title' => 'Private task',
            'scheduled_date' => now()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'status' => 'pending',
            'order' => 1,
        ]);

        $response = $this->actingAs($this->student, 'sanctum')
            ->postJson('/api/study-sessions/start', [
                'session_type' => 'note_viewed',
                'study_plan_task_id' => $otherTask->id,
            ]);

        $response->assertForbidden();

        $this->assertDatabaseMissing('study_sessions', [
            'user_id' => $this->student->id,
            'study_plan_task_id' => $otherTask->id,
        ]);
    }

    public function test_cannot_end_another_students_study_session(): void
    {
        $otherStudent = User::factory()->create(['role_id' => 3]);
        $session = StudySession::create([
            'user_id' => $otherStudent->id,
            'session_type' => 'note_viewed',
            'status' => 'active',
            'started_at' => now()->subMinutes(2),
            'last_activity_at' => now()->subSeconds(30),
            'active_seconds' => 60,
        ]);

        $response = $this->actingAs($this->student, 'sanctum')
            ->postJson("/api/study-sessions/{$session->id}/end");

        $response->assertForbidden();

        $this->assertDatabaseHas('study_sessions', [
            'id' => $session->id,
            'user_id' => $otherStudent->id,
            'status' => 'active',
        ]);
    }

    public function test_unauthorized_user_cannot_start_task()
    {
        $otherUser = User::factory()->create(['role_id' => 3]);

        $response = $this->actingAs($otherUser)
                         ->postJson("/api/study-plan-tasks/{$this->task->id}/start");

        $response->assertStatus(403);
    }
}
