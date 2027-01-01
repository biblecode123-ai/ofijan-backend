<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\StudyPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudyPlanOwnershipAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (!DB::table('exam_categories')->exists()) {
            DB::table('exam_categories')->insert([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    }

    private function userWithRole(string $slug): User
    {
        $roleId = (int) DB::table('roles')->where('slug', $slug)->value('id');
        $this->assertGreaterThan(0, $roleId, "The {$slug} role must exist for this test.");

        return User::factory()->create(['role_id' => $roleId]);
    }

    public function test_teacher_cannot_read_or_mutate_another_students_study_plan(): void
    {
        $owner = $this->userWithRole('student');
        $teacher = $this->userWithRole('teacher');
        $department = Department::factory()->create();
        $plan = StudyPlan::factory()->create([
            'student_id' => $owner->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
        ]);

        $this->actingAs($teacher, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id)
            ->assertForbidden();

        $this->actingAs($teacher, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id.'/tasks')
            ->assertForbidden();

        $this->actingAs($teacher, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id.'/adaptive-summary')
            ->assertForbidden();

        $this->actingAs($teacher, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id.'/learning-evidence')
            ->assertForbidden();

        $this->actingAs($teacher, 'sanctum')
            ->deleteJson('/api/v1/study-plans/'.$plan->id)
            ->assertForbidden();

        $this->assertDatabaseHas('study_plans', ['id' => $plan->id]);
    }

    public function test_student_can_access_only_their_own_study_plan(): void
    {
        $owner = $this->userWithRole('student');
        $otherStudent = $this->userWithRole('student');
        $department = Department::factory()->create();
        $plan = StudyPlan::factory()->create([
            'student_id' => $owner->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
        ]);

        $this->actingAs($owner, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id)
            ->assertOk();

        $this->actingAs($owner, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id.'/learning-evidence')
            ->assertOk()
            ->assertJsonPath('data.available', true);

        $this->actingAs($otherStudent, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id)
            ->assertForbidden();

        $this->actingAs($otherStudent, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id.'/learning-evidence')
            ->assertForbidden();
    }


    public function test_teacher_cannot_access_another_students_plan_targets_or_availability(): void
    {
        $owner = $this->userWithRole('student');
        $teacher = $this->userWithRole('teacher');
        $department = Department::factory()->create();
        $course = Course::create(['code' => 'AUTH-PLAN-1', 'name' => 'Authorization Course']);
        $department->courses()->attach($course->id);
        $plan = StudyPlan::factory()->create([
            'student_id' => $owner->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
        ]);
        $target = $plan->targets()->create([
            'target_type' => 'course',
            'course_id' => $course->id,
        ]);
        $availability = $plan->availabilities()->create([
            'day_of_week' => 1,
            'start_time' => '08:00:00',
            'end_time' => '09:00:00',
        ]);

        $this->actingAs($teacher, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id.'/targets')
            ->assertForbidden();

        $this->actingAs($teacher, 'sanctum')
            ->deleteJson('/api/v1/study-plan-targets/'.$target->id)
            ->assertForbidden();

        $this->actingAs($teacher, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id.'/availabilities')
            ->assertForbidden();

        $this->actingAs($teacher, 'sanctum')
            ->deleteJson('/api/v1/study-plans/'.$plan->id.'/availabilities/'.$availability->id)
            ->assertForbidden();

        $this->assertDatabaseHas('study_plan_targets', ['id' => $target->id]);
        $this->assertDatabaseHas('study_plan_availabilities', ['id' => $availability->id]);
    }

    public function test_admin_can_access_another_students_study_plan(): void
    {
        $owner = $this->userWithRole('student');
        $admin = $this->userWithRole('admin');
        $department = Department::factory()->create();
        $plan = StudyPlan::factory()->create([
            'student_id' => $owner->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
        ]);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id)
            ->assertOk();
    }
}
