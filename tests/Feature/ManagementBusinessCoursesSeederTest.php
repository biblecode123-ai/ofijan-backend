<?php

namespace Tests\Feature;

class ManagementBusinessCoursesSeederTest extends \Tests\TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Ensure department exists for seeding
        \App\Models\Department::create([
            'name' => 'Management || Business Administration || Business Management',
            'code' => 'MGMT',
            'college_id' => 1,
            'is_active' => true,
        ]);
    }

    /** @test */
    public function it_seeds_management_business_courses_successfully(): void
    {
        $this->artisan('db:seed', ['--class' => 'ManagementBusinessCoursesSeeder'])
            ->assertExitCode(0);

        $this->assertDatabaseHas('courses', ['code' => 'MGMT-101', 'name' => 'Introduction to Management']);
        $this->assertDatabaseHas('courses', ['code' => 'MGMT 2121', 'name' => 'Principles of Marketing']);
        $this->assertDatabaseHas('courses', ['code' => 'MGMT-103', 'name' => 'International Marketing']);

        $course = \App\Models\Course::where('code', 'MGMT-103')->first();
        $this->assertNotNull($course);
        $this->assertGreaterThan(0, $course->chapters()->count());
    }

    /** @test */
    public function it_is_idempotent_when_rerun(): void
    {
        $this->artisan('db:seed', ['--class' => 'ManagementBusinessCoursesSeeder']);
        $chapterCountBefore = \App\Models\Chapter::count();
        $topicCountBefore = \App\Models\Topic::count();
        $subtopicCountBefore = \App\Models\SubTopic::count();

        $this->artisan('db:seed', ['--class' => 'ManagementBusinessCoursesSeeder'])
            ->assertExitCode(0);

        $this->assertSame($chapterCountBefore, \App\Models\Chapter::count());
        $this->assertSame($topicCountBefore, \App\Models\Topic::count());
        $this->assertSame($subtopicCountBefore, \App\Models\SubTopic::count());
    }

    /** @test */
    public function it_reuses_generic_placeholders_safely(): void
    {
        $department = \App\Models\Department::first();
        $course = \App\Models\Course::create([
            'code' => 'MGMT-103',
            'name' => 'International Marketing',
            'is_active' => true,
        ]);
        $department->courses()->syncWithoutDetaching([$course->id]);

        $chapter = \App\Models\Chapter::create([
            'course_id' => $course->id,
            'name' => 'Chapter 1',
            'title' => 'Chapter 1',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $topic = \App\Models\Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => 'Topic 1',
            'order_index' => 1,
            'is_active' => true,
        ]);
        \App\Models\SubTopic::create([
            'topic_id' => $topic->id,
            'name' => 'Subtopic 1',
            'title' => 'Subtopic 1',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->artisan('db:seed', ['--class' => 'ManagementBusinessCoursesSeeder'])
            ->assertExitCode(0);

        $this->assertDatabaseHas('chapters', ['id' => $chapter->id, 'name' => 'Foundations of International Marketing']);
        $this->assertDatabaseHas('topics', ['id' => $topic->id, 'topic_name' => 'Meaning and Scope of International Marketing']);
    }

    /** @test */
    public function it_preserves_meaningful_existing_curriculum(): void
    {
        $department = \App\Models\Department::first();
        $course = \App\Models\Course::create([
            'code' => 'MGMT-103',
            'name' => 'International Marketing',
            'is_active' => true,
        ]);
        $department->courses()->syncWithoutDetaching([$course->id]);

        $chapter = \App\Models\Chapter::create([
            'course_id' => $course->id,
            'name' => 'Custom Meaningful Chapter',
            'title' => 'Custom Meaningful Chapter',
            'order_index' => 1,
            'is_active' => true,
        ]);

        $this->artisan('db:seed', ['--class' => 'ManagementBusinessCoursesSeeder'])
            ->assertExitCode(0);

        $this->assertDatabaseHas('chapters', ['id' => $chapter->id, 'name' => 'Custom Meaningful Chapter']);
        $this->assertDatabaseHas('chapters', ['name' => 'Foundations of International Marketing']);
    }

    /** @test */
    public function it_restores_soft_deleted_curriculum(): void
    {
        $department = \App\Models\Department::first();
        $course = \App\Models\Course::create([
            'code' => 'MGMT-103',
            'name' => 'International Marketing',
            'is_active' => true,
        ]);
        $department->courses()->syncWithoutDetaching([$course->id]);

        $chapter = \App\Models\Chapter::create([
            'course_id' => $course->id,
            'name' => 'Foundations of International Marketing',
            'title' => 'Foundations of International Marketing',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $chapter->delete();

        $this->assertTrue($chapter->trashed());

        $this->artisan('db:seed', ['--class' => 'ManagementBusinessCoursesSeeder'])
            ->assertExitCode(0);

        $chapter->refresh();
        $this->assertFalse($chapter->trashed());
    }
}
