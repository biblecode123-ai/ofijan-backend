<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class StudentLearningInsightsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        Cache::flush();
    }

    public function test_learning_insights_requires_student_authentication(): void
    {
        $this->getJson('/api/v1/student/learning-insights')->assertUnauthorized();
    }

    public function test_student_can_load_empty_insights_without_division_by_zero(): void
    {
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/student/learning-insights');

        $response->assertOk()
            ->assertJsonPath('data.timezone', 'Africa/Addis_Ababa')
            ->assertJsonPath('data.coverage.question_bank.available_questions', 0)
            ->assertJsonPath('data.coverage.question_bank.coverage_percentage', null)
            ->assertJsonPath('data.study_plan.status', 'no_active_plan')
            ->assertJsonPath('data.data_quality.distinct_questions_attempted', 0);
    }

    public function test_non_student_role_cannot_load_student_learning_insights(): void
    {
        $teacher = User::factory()->teacher()->create();

        $this->actingAs($teacher, 'sanctum')
            ->getJson('/api/v1/student/learning-insights')
            ->assertForbidden();
    }
}
