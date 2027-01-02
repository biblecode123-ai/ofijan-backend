<?php

namespace Tests\Feature;

use App\Models\College;
use App\Models\Course;
use App\Models\Department;
use App\Models\ExamCategory;
use App\Models\StudyPlan;
use App\Models\StudyPlanTarget;
use App\Models\StudyPlanTask;
use App\Models\StudyMaterial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudyMaterialApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $student;
    protected StudyPlan $studyPlan;
    protected StudyPlanTask $task;
    protected StudyPlanTarget $target;
    protected Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        // DepartmentObserver requires a canonical fallback exam category.
        ExamCategory::factory()->create([
            'name' => 'Exit Exam',
            'slug' => 'exit-exam',
            'is_real_exam' => true,
        ]);

        $this->student = User::factory()->create();

        $college = College::create(['name' => 'Test College']);
        $department = Department::create(['name' => 'Test Department', 'college_id' => $college->id]);
        $this->student->update(['department_id' => $department->id]);

        $this->studyPlan = StudyPlan::factory()->create([
            'student_id' => $this->student->id,
            'department_id' => $department->id,
        ]);

        $this->course = Course::create(['code' => 'TPC-101', 'name' => 'Test Course', 'is_active' => true]);
        $this->course->departments()->attach($department->id);

        $this->target = StudyPlanTarget::create([
            'study_plan_id' => $this->studyPlan->id,
            'target_type' => 'course',
            'course_id' => $this->course->id,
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
        Storage::fake('public');
        Storage::disk('public')->put('materials/test.pdf', 'test pdf content');

        StudyMaterial::create([
            'title' => 'PDF Material',
            'type' => 'other',
            'file_path' => 'materials/test.pdf',
            'file_extension' => 'pdf',
            'course_id' => $this->course->id,
            'created_by' => $this->student->id,
            'is_active' => true,
        ]);

        $otherCourse = Course::create(['code' => 'TPC-999', 'name' => 'Unrelated Course', 'is_active' => true]);
        StudyMaterial::create([
            'title' => 'Wrong Material',
            'type' => 'other',
            'file_path' => 'materials/wrong.pdf',
            'file_extension' => 'pdf',
            'course_id' => $otherCourse->id, // Should not match
            'created_by' => $this->student->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->student, 'sanctum')
                         ->getJson("/api/study-plan-tasks/{$this->task->id}/materials");

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.title', 'PDF Material')
                 ->assertJsonPath('data.0.open_url', Storage::disk('public')->url('materials/test.pdf'));
    }

    public function test_student_task_materials_hide_restricted_notes_and_protected_content(): void
    {
        $publicNote = StudyMaterial::create([
            'title' => 'Published public note',
            'description' => 'A short description of the learning material.',
            'type' => 'short_note',
            'level' => 'course',
            'status' => 'published',
            'material_type' => 'pdf',
            'file_path' => 'study_materials/private-public-note.pdf',
            'file_extension' => 'pdf',
            'content' => '<p>PRIVATE_NOTE_BODY_MUST_NEVER_APPEAR_HERE</p>',
            'course_id' => $this->course->id,
            'created_by' => $this->student->id,
            'is_active' => true,
            'audience' => 'public',
        ]);

        StudyMaterial::create([
            'title' => 'Premium-only note',
            'type' => 'short_note',
            'level' => 'course',
            'status' => 'published',
            'material_type' => 'pdf',
            'file_path' => 'study_materials/premium-note.pdf',
            'course_id' => $this->course->id,
            'created_by' => $this->student->id,
            'is_active' => true,
            'audience' => 'premium',
        ]);

        StudyMaterial::create([
            'title' => 'Assigned to another student',
            'type' => 'short_note',
            'level' => 'course',
            'status' => 'published',
            'material_type' => 'pdf',
            'file_path' => 'study_materials/assigned-note.pdf',
            'course_id' => $this->course->id,
            'created_by' => $this->student->id,
            'is_active' => true,
            'audience' => 'specific',
        ])->syncAudienceUsers([User::factory()->create()->id]);

        StudyMaterial::create([
            'title' => 'Draft note',
            'type' => 'short_note',
            'level' => 'course',
            'status' => 'draft',
            'material_type' => 'pdf',
            'file_path' => 'study_materials/draft-note.pdf',
            'course_id' => $this->course->id,
            'created_by' => $this->student->id,
            'is_active' => true,
            'audience' => 'public',
        ]);

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson("/api/study-plan-tasks/{$this->task->id}/materials");

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $publicNote->id)
            ->assertJsonPath('data.0.title', 'Published public note')
            ->assertJsonPath('data.0.open_url', '/short-notes/' . $publicNote->id);

        $payload = $response->json();
        $this->assertStringNotContainsString('PRIVATE_NOTE_BODY_MUST_NEVER_APPEAR_HERE', json_encode($payload));
        $this->assertArrayNotHasKey('content', $payload['data'][0]);
        $this->assertArrayNotHasKey('extracted_content', $payload['data'][0]);
        $this->assertArrayNotHasKey('cleaned_content', $payload['data'][0]);
        $this->assertArrayNotHasKey('file_path', $payload['data'][0]);
    }

    public function test_unauthorized_user_cannot_get_materials()
    {
        $otherUser = User::factory()->create();

        $response = $this->actingAs($otherUser, 'sanctum')
                         ->getJson("/api/study-plan-tasks/{$this->task->id}/materials");

        $response->assertStatus(403);
    }
}
