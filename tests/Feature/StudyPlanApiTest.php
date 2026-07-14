<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\StudyPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StudyPlanApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $student;
    protected Department $department;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->student = User::factory()->create(['role_id' => 3]); // Assuming 3 is student
        $this->department = Department::factory()->create();
    }

    public function test_can_create_entrance_exam_study_plan_with_stream()
    {
        $payload = [
            'department_id' => $this->department->id,
            'purpose' => 'entrance_exam',
            'stream' => 'Natural Science',
            'availabilities' => [
                ['day_of_week' => 1, 'start_time' => '14:00', 'end_time' => '16:00']
            ]
        ];

        $response = $this->actingAs($this->student)->postJson('/api/study-plans', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.purpose', 'entrance_exam')
                 ->assertJsonPath('data.stream', 'Natural Science');

        $this->assertDatabaseHas('study_plans', [
            'student_id' => $this->student->id,
            'purpose' => 'entrance_exam',
            'stream' => 'Natural Science',
        ]);
        
        $this->assertDatabaseHas('study_plan_availabilities', [
            'day_of_week' => 1,
        ]);
    }

    public function test_requires_stream_for_entrance_exam()
    {
        $payload = [
            'department_id' => $this->department->id,
            'purpose' => 'entrance_exam',
            // 'stream' missing
        ];

        $response = $this->actingAs($this->student)->postJson('/api/study-plans', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['stream']);
    }

    public function test_can_create_exit_exam_study_plan_fetches_courses()
    {
        // Create courses for the department
        Course::factory()->count(2)->create(['department_id' => $this->department->id]);
        
        $payload = [
            'department_id' => $this->department->id,
            'purpose' => 'exit_exam',
        ];

        $response = $this->actingAs($this->student)->postJson('/api/study-plans', $payload);

        $response->assertStatus(201);
        
        // Assert targets are populated from courses
        $this->assertCount(2, $response->json('data.targets'));
    }

    public function test_can_create_final_exam_with_custom_targets()
    {
        $course = Course::factory()->create();
        
        $payload = [
            'department_id' => $this->department->id,
            'purpose' => 'final_exam',
            'targets' => [
                ['target_type' => 'course', 'course_id' => $course->id]
            ]
        ];

        $response = $this->actingAs($this->student)->postJson('/api/study-plans', $payload);

        $response->assertStatus(201);
        $this->assertCount(1, $response->json('data.targets'));
        $this->assertEquals($course->id, $response->json('data.targets.0.course_id'));
    }

    public function test_can_get_study_plans()
    {
        StudyPlan::factory()->count(3)->create(['student_id' => $this->student->id]);

        $response = $this->actingAs($this->student)->getJson('/api/study-plans');

        $response->assertStatus(200)
                 ->assertJsonCount(3, 'data');
    }
}
