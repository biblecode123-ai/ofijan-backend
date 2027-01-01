<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\StudyPlan;
use App\Models\StudyPlanAvailability;
use App\Models\StudyPlanTarget;
use App\Models\StudyPlanTask;
use App\Models\Topic;
use App\Models\User;
use App\Services\Curriculum\StudyPlanTaskGeneratorService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyPlanTaskGeneratorTest extends TestCase
{
    use RefreshDatabase;

    private StudyPlanTaskGeneratorService $service;
    private User $student;
    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        Carbon::setTestNow(Carbon::now($timezone)->startOfDay()->setTime(6, 0));

        $this->service    = app(StudyPlanTaskGeneratorService::class);
        $this->student    = User::factory()->create(['role_id' => 3]);
        $this->department = Department::factory()->create();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    // ------------------------------------------------------------------
    // Helper: build a plan with given targets and availability
    // ------------------------------------------------------------------

    private function makePlan(array $overrides = []): StudyPlan
    {
        return StudyPlan::factory()->create(array_merge([
            'student_id'    => $this->student->id,
            'department_id' => $this->department->id,
            'exam_date'     => Carbon::today()->addDays(14)->toDateString(),
            'status'        => 'active',
        ], $overrides));
    }

    private function addAvailability(StudyPlan $plan, int $dayOfWeek, string $start = '08:00', string $end = '10:00'): StudyPlanAvailability
    {
        return StudyPlanAvailability::factory()->create([
            'study_plan_id' => $plan->id,
            'day_of_week'   => $dayOfWeek,
            'start_time'    => $start,
            'end_time'      => $end,
        ]);
    }

    private function addTarget(StudyPlan $plan, array $attributes): StudyPlanTarget
    {
        return StudyPlanTarget::factory()->create(array_merge(
            ['study_plan_id' => $plan->id],
            $attributes
        ));
    }

    // ------------------------------------------------------------------
    // Test 1: Generates tasks from a course target
    // ------------------------------------------------------------------

    /** @test */
    public function it_generates_tasks_from_course_target(): void
    {
        $course  = Course::factory()->create(['department_id' => $this->department->id, 'is_active' => true]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        $plan = $this->makePlan();
        $this->addAvailability($plan, Carbon::today()->dayOfWeek);
        $target = $this->addTarget($plan, ['target_type' => 'course', 'course_id' => $course->id]);

        $tasks = $this->service->generate($plan->fresh());

        $this->assertNotEmpty($tasks);
        $this->assertDatabaseHas('study_plan_tasks', [
            'study_plan_id'        => $plan->id,
            'study_plan_target_id' => $target->id,
            'status'               => 'pending',
        ]);

        // Title should mention the chapter name
        $this->assertTrue($tasks->contains(fn ($t) => str_contains($t->title, $chapter->name)));
    }

    // ------------------------------------------------------------------
    // Test 2: Generates tasks from a chapter target
    // ------------------------------------------------------------------

    /** @test */
    public function it_generates_tasks_from_chapter_target(): void
    {
        $course  = Course::factory()->create(['department_id' => $this->department->id]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);
        $topic   = Topic::factory()->create(['chapter_id' => $chapter->id, 'is_active' => true]);

        $plan = $this->makePlan();
        $this->addAvailability($plan, Carbon::today()->dayOfWeek);
        $target = $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapter->id]);

        $tasks = $this->service->generate($plan->fresh());

        $this->assertNotEmpty($tasks);
        $this->assertTrue($tasks->contains(fn ($t) => str_contains($t->title, $topic->topic_name)));
    }

    // ------------------------------------------------------------------
    // Test 3: Generates tasks from a topic target
    // ------------------------------------------------------------------

    /** @test */
    public function it_generates_tasks_from_topic_target(): void
    {
        $course  = Course::factory()->create(['department_id' => $this->department->id]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id]);
        $topic   = Topic::factory()->create(['chapter_id' => $chapter->id, 'is_active' => true]);

        $plan = $this->makePlan();
        $this->addAvailability($plan, Carbon::today()->dayOfWeek);
        $target = $this->addTarget($plan, ['target_type' => 'topic', 'topic_id' => $topic->id]);

        $tasks = $this->service->generate($plan->fresh());

        $this->assertNotEmpty($tasks);
        $this->assertTrue($tasks->contains(fn ($t) => str_contains($t->title, $topic->topic_name)));
    }

    // ------------------------------------------------------------------
    // Test 4: Distributes targets evenly across slots (round-robin)
    // ------------------------------------------------------------------

    /** @test */
    public function it_distributes_multiple_targets_evenly_across_slots(): void
    {
        $course   = Course::factory()->create(['department_id' => $this->department->id]);
        $chapterA = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);
        $chapterB = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        $plan = $this->makePlan(['exam_date' => Carbon::today()->addDays(14)]);

        // Two slots on the same day-of-week = at least 2 availability windows
        $dow = Carbon::today()->dayOfWeek;
        $this->addAvailability($plan, $dow, '08:00', '10:00');
        $this->addAvailability($plan, ($dow + 1) % 7, '14:00', '16:00');

        // Two course-level targets → each expands to one chapter unit
        $targetA = $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapterA->id]);
        $targetB = $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapterB->id]);

        $tasks = $this->service->generate($plan->fresh());

        // Both targets should have tasks
        $this->assertTrue(StudyPlanTask::where('study_plan_target_id', $targetA->id)->exists());
        $this->assertTrue(StudyPlanTask::where('study_plan_target_id', $targetB->id)->exists());
    }

    // ------------------------------------------------------------------
    // Test 5: Multiple tasks in one availability window never overlap
    // ------------------------------------------------------------------

    /** @test */
    public function it_splits_one_availability_window_into_sequential_non_overlapping_tasks(): void
    {
        $course = Course::factory()->create([
            'department_id' => $this->department->id,
            'is_active' => true,
        ]);
        $chapter = Chapter::factory()->create([
            'course_id' => $course->id,
            'is_active' => true,
        ]);
        $topics = Topic::factory()->count(3)->create([
            'chapter_id' => $chapter->id,
            'is_active' => true,
        ]);

        $today = Carbon::now(config('study_plan.timezone', 'Africa/Addis_Ababa'));
        $plan = $this->makePlan([
            'exam_date' => $today->copy()->addDays(7)->toDateString(),
        ]);
        $this->addAvailability($plan, $today->dayOfWeek, '08:00', '10:00');
        $this->addTarget($plan, [
            'target_type' => 'chapter',
            'chapter_id' => $chapter->id,
        ]);

        $tasks = $this->service->generate($plan->fresh())
            ->sortBy('start_time')
            ->values();

        $this->assertCount(3, $tasks);
        $this->assertSame('08:00:00', $tasks[0]->start_time);
        $this->assertSame('10:00:00', $tasks[2]->end_time);

        for ($index = 1; $index < $tasks->count(); $index++) {
            $this->assertSame(
                $tasks[$index - 1]->end_time,
                $tasks[$index]->start_time,
                'Tasks in one availability window must be sequential and must not overlap.'
            );
        }

        foreach ($tasks as $task) {
            $this->assertGreaterThan(0, (int) $task->planned_minutes);
            $this->assertSame($today->toDateString(), $task->scheduled_date->toDateString());
        }
    }

    // ------------------------------------------------------------------
    // Test 6: Tasks are only scheduled on matching availability days
    // ------------------------------------------------------------------

    /** @test */
    public function it_only_creates_tasks_on_available_days(): void
    {
        $course  = Course::factory()->create(['department_id' => $this->department->id]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        $plan = $this->makePlan(['exam_date' => Carbon::today()->addDays(14)]);

        // Only available on Monday (day 1)
        $this->addAvailability($plan, 1, '09:00', '11:00');

        $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapter->id]);

        $tasks = $this->service->generate($plan->fresh());

        foreach ($tasks as $task) {
            $this->assertEquals(1, Carbon::parse($task->scheduled_date)->dayOfWeek, 'Tasks should only be on Mondays');
            $this->assertEquals('09:00:00', $task->start_time);
            $this->assertEquals('11:00:00', $task->end_time);
        }
    }

    // ------------------------------------------------------------------
    // Test 6: No tasks generated when no availability
    // ------------------------------------------------------------------

    /** @test */
    public function it_generates_no_tasks_when_no_availability_is_set(): void
    {
        $course  = Course::factory()->create(['department_id' => $this->department->id]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id]);
        $this->addTarget(
            $plan = $this->makePlan(),
            ['target_type' => 'chapter', 'chapter_id' => $chapter->id]
        );

        $tasks = $this->service->generate($plan->fresh());

        $this->assertEmpty($tasks);
        $this->assertDatabaseMissing('study_plan_tasks', ['study_plan_id' => $plan->id]);
    }

    // ------------------------------------------------------------------
    // Test 7: No tasks generated when no targets are set
    // ------------------------------------------------------------------

    /** @test */
    public function it_generates_no_tasks_when_no_targets_are_set(): void
    {
        $plan = $this->makePlan();
        $this->addAvailability($plan, Carbon::today()->dayOfWeek);

        $tasks = $this->service->generate($plan->fresh());

        $this->assertEmpty($tasks);
        $this->assertDatabaseMissing('study_plan_tasks', ['study_plan_id' => $plan->id]);
    }

    // ------------------------------------------------------------------
    // Test 8: Regenerate deletes pending tasks and recreates them
    // ------------------------------------------------------------------

    /** @test */
    public function it_deletes_pending_tasks_on_regenerate(): void
    {
        $course  = Course::factory()->create(['department_id' => $this->department->id]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        $plan   = $this->makePlan();
        $target = $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapter->id]);
        $this->addAvailability($plan, Carbon::today()->dayOfWeek);

        // Create an existing pending task manually
        StudyPlanTask::factory()->create([
            'study_plan_id'        => $plan->id,
            'study_plan_target_id' => $target->id,
            'status'               => 'pending',
        ]);

        // Create a completed task — should NOT be deleted
        $completedTask = StudyPlanTask::factory()->completed()->create([
            'study_plan_id'        => $plan->id,
            'study_plan_target_id' => $target->id,
        ]);

        $this->service->regenerate($plan->fresh());

        // Completed task still exists
        $this->assertDatabaseHas('study_plan_tasks', ['id' => $completedTask->id, 'status' => 'completed']);

        // All remaining pending tasks are new (not the old one we manually created)
        $this->assertDatabaseMissing('study_plan_tasks', ['id' => 1, 'status' => 'pending', 'study_plan_id' => $plan->id]);
    }

    // ------------------------------------------------------------------
    // Test 9: Tasks are not generated for past dates
    // ------------------------------------------------------------------

    /** @test */
    public function it_does_not_generate_tasks_for_past_dates(): void
    {
        $course  = Course::factory()->create(['department_id' => $this->department->id]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        // Exam date is in the past → no window to generate tasks
        $plan = $this->makePlan(['exam_date' => Carbon::yesterday()->toDateString()]);
        $this->addAvailability($plan, Carbon::today()->dayOfWeek);
        $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapter->id]);

        $tasks = $this->service->generate($plan->fresh());

        $this->assertEmpty($tasks);
    }

    // ------------------------------------------------------------------
    // Test 10: Multiple availability slots per day both get tasks
    // ------------------------------------------------------------------

    /** @test */
    public function it_handles_multiple_availability_slots_on_the_same_day(): void
    {
        $course   = Course::factory()->create(['department_id' => $this->department->id]);
        $chapterA = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);
        $chapterB = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        $plan = $this->makePlan(['exam_date' => Carbon::today()->addDays(7)]);

        // Two time slots on the same day of week (e.g. Monday morning and Monday afternoon)
        $dow = Carbon::today()->dayOfWeek;
        $this->addAvailability($plan, $dow, '08:00', '10:00');
        $this->addAvailability($plan, $dow, '14:00', '16:00');

        $targetA = $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapterA->id]);
        $targetB = $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapterB->id]);

        $tasks = $this->service->generate($plan->fresh());

        // We should have tasks with both time slots
        $times = $tasks->pluck('start_time')->unique()->values()->all();
        $this->assertContains('08:00:00', $times);
        $this->assertContains('14:00:00', $times);
    }

    // ------------------------------------------------------------------
    // Test 11: Fallback to 30-day window when no exam_date
    // ------------------------------------------------------------------

    /** @test */
    public function it_falls_back_to_30_days_when_exam_date_is_null(): void
    {
        $course  = Course::factory()->create(['department_id' => $this->department->id]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        $plan = $this->makePlan(['exam_date' => null]);
        $this->addAvailability($plan, Carbon::today()->dayOfWeek);
        $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapter->id]);

        $tasks = $this->service->generate($plan->fresh());

        $this->assertNotEmpty($tasks);

        // No task should be scheduled beyond 30 days
        foreach ($tasks as $task) {
            $this->assertTrue(
                Carbon::parse($task->scheduled_date)->lte(Carbon::today()->addDays(30)),
                'Task scheduled beyond 30-day fallback window'
            );
        }
    }

    // ------------------------------------------------------------------
    // Test 12: API — auto-generates tasks on plan store
    // ------------------------------------------------------------------

    /** @test */
    public function api_auto_generates_tasks_when_plan_is_created(): void
    {
        $this->actingAs($this->student, 'sanctum');

        $course  = Course::factory()->create(['department_id' => $this->department->id]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);
        Topic::factory()->create(['chapter_id' => $chapter->id, 'is_active' => true]);

        $dow = Carbon::today()->dayOfWeek;

        $payload = [
            'department_id' => $this->department->id,
            'purpose'       => 'final_exam',
            'exam_date'     => Carbon::today()->addDays(14)->toDateString(),
            'availabilities' => [
                ['day_of_week' => $dow, 'start_time' => '08:00', 'end_time' => '10:00'],
            ],
            'targets' => [
                ['target_type' => 'chapter', 'chapter_id' => $chapter->id],
            ],
        ];

        $response = $this->postJson('/api/study-plans', $payload);

        $response->assertStatus(201)->assertJson(['success' => true]);

        $planId = $response->json('data.id');

        $this->assertDatabaseHas('study_plan_tasks', [
            'study_plan_id' => $planId,
            'status'        => 'pending',
        ]);
    }

    // ------------------------------------------------------------------
    // Test 13: API — GET /study-plans/{id}/tasks returns tasks
    // ------------------------------------------------------------------

    /** @test */
    public function api_returns_tasks_for_study_plan(): void
    {
        $this->actingAs($this->student, 'sanctum');

        $course  = Course::factory()->create(['department_id' => $this->department->id]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);

        $plan   = $this->makePlan();
        $target = $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapter->id]);

        StudyPlanTask::factory()->create([
            'study_plan_id'        => $plan->id,
            'study_plan_target_id' => $target->id,
        ]);

        $response = $this->getJson("/api/study-plans/{$plan->id}/tasks");

        $response->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure(['data' => [['id', 'title', 'scheduled_date', 'start_time', 'end_time', 'status', 'order']]]);
    }

    // ------------------------------------------------------------------
    // Test 14: API — POST /study-plans/{id}/tasks/regenerate
    // ------------------------------------------------------------------

    /** @test */
    public function api_regenerates_tasks_for_study_plan(): void
    {
        $this->actingAs($this->student, 'sanctum');

        $course  = Course::factory()->create(['department_id' => $this->department->id]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id, 'is_active' => true]);
        Topic::factory()->create(['chapter_id' => $chapter->id, 'is_active' => true]);

        $plan = $this->makePlan();
        $this->addAvailability($plan, Carbon::today()->dayOfWeek);
        $target = $this->addTarget($plan, ['target_type' => 'chapter', 'chapter_id' => $chapter->id]);

        // Old pending task
        $old = StudyPlanTask::factory()->create([
            'study_plan_id'        => $plan->id,
            'study_plan_target_id' => $target->id,
            'status'               => 'pending',
        ]);

        $response = $this->postJson("/api/study-plans/{$plan->id}/tasks/regenerate");

        $response->assertStatus(200)->assertJson(['success' => true]);

        // Old pending task deleted
        $this->assertDatabaseMissing('study_plan_tasks', ['id' => $old->id]);
    }

    // ------------------------------------------------------------------
    // Test 15: Missed sessions cannot be marked complete without replanning
    // ------------------------------------------------------------------

    /** @test */
    public function api_rejects_direct_completion_of_a_missed_session(): void
    {
        $this->actingAs($this->student, 'sanctum');

        $plan = $this->makePlan();
        $course = Course::factory()->create(['is_active' => true]);
        $chapter = Chapter::factory()->create(['course_id' => $course->id]);
        $target = $this->addTarget($plan, [
            'target_type' => 'chapter',
            'chapter_id' => $chapter->id,
        ]);
        $task = StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'status' => 'missed',
        ]);

        $response = $this->postJson("/api/study-plan-tasks/{$task->id}/complete");

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'message' => 'This session was missed. Replan your study schedule before completing it.',
            ]);

        $this->assertDatabaseHas('study_plan_tasks', [
            'id' => $task->id,
            'status' => 'missed',
        ]);
    }

    // ------------------------------------------------------------------
    // Test 16: Unauthorized user cannot access another user's tasks
    // ------------------------------------------------------------------

    /** @test */
    public function api_blocks_unauthorized_access_to_tasks(): void
    {
        $other = User::factory()->create(['role_id' => 3]);
        $this->actingAs($other, 'sanctum');

        $plan = $this->makePlan(); // belongs to $this->student

        $response = $this->getJson("/api/study-plans/{$plan->id}/tasks");

        $response->assertStatus(403);
    }
}
