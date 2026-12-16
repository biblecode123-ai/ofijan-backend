<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CurriculumDepartmentExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_a_department_curriculum(): void
    {
        // Departments need an exam category, and admin users need the seeded roles.
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $categoryId = DB::table('exam_categories')->insertGetId([
            'name' => 'Curriculum Export Test',
            'slug' => 'curriculum-export-test-'.uniqid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = User::factory()->admin()->create();
        $department = Department::factory()->create(['exam_category_id' => $categoryId]);

        $courseId = DB::table('courses')->insertGetId([
            'code' => 'EXPORT-TEST-101',
            'name' => 'Export Test Course',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('course_department')->insert([
            'course_id' => $courseId,
            'department_id' => $department->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $chapterId = DB::table('chapters')->insertGetId([
            'course_id' => $courseId,
            'name' => 'Chapter One',
            'order_index' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $topicId = DB::table('topics')->insertGetId([
            'chapter_id' => $chapterId,
            'topic_name' => 'Introduction',
            'order_index' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('sub_topics')->insert([
            'topic_id' => $topicId,
            'name' => 'First concept',
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin, 'sanctum')
            ->getJson("/api/curriculum/export/department/{$department->id}")
            ->assertOk()
            ->assertJsonPath('totals.courses', 1)
            ->assertJsonPath('totals.chapters', 1)
            ->assertJsonPath('totals.topics', 1)
            ->assertJsonPath('totals.subtopics', 1);
    }

    public function test_invalid_curriculum_import_answers_422_with_the_report(): void
    {
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/curriculum/import?strategy=create', ['curriculum' => [['course' => []]]])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('valid', false);

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/curriculum/import?strategy=nonsense', ['curriculum' => []])
            ->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_students_cannot_export_or_import_curriculum(): void
    {
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $student = User::factory()->create();

        $this->actingAs($student, 'sanctum')->getJson('/api/curriculum/export')->assertForbidden();
        $this->actingAs($student, 'sanctum')->postJson('/api/curriculum/import', [])->assertForbidden();
    }
}
