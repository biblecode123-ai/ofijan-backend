<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CurriculumDepartmentExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_department_when_subtopics_have_no_order_index_column(): void
    {
        // The repository's fresh-install migrations create sort_order but do
        // not create sub_topics.order_index. The export must support that schema.
        $this->assertFalse(Schema::hasColumn('sub_topics', 'order_index'));

        $admin = User::factory()->admin()->create();
        $department = Department::factory()->create();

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
            'course_id' => $courseId,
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

        $this->actingAs($admin)
            ->getJson("/api/v1/curriculum/export/department/{$department->id}")
            ->assertOk()
            ->assertJsonPath('data.counts.courses', 1)
            ->assertJsonPath('data.counts.chapters', 1)
            ->assertJsonPath('data.counts.topics', 1)
            ->assertJsonPath('data.counts.subtopics', 1);
    }
}
