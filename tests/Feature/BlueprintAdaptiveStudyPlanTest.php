<?php

namespace Tests\Feature;

use App\Models\Blueprint;
use App\Models\BlueprintArea;
use App\Models\BlueprintCompetency;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\StudentTopicPerformance;
use App\Models\StudyQuiz;
use App\Models\StudyQuizAnswer;
use App\Models\SubTopic;
use App\Models\StudyPlan;
use App\Models\StudyPlanAvailability;
use App\Models\StudyPlanTarget;
use App\Http\Resources\StudyPlanTaskResource;
use App\Models\StudyPlanTask;
use App\Models\Topic;
use App\Models\User;
use App\Services\AdaptiveStudyPlanService;
use App\Services\Curriculum\BlueprintStudyPlanGeneratorService;
use App\Services\PerformanceAggregationService;
use App\Services\StudentLearningInsightsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class BlueprintAdaptiveStudyPlanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // The DepartmentObserver requires a real exit-exam fallback category
        // when a test creates a department without an explicit category.
        ExamCategory::firstOrCreate(
            ['slug' => 'exit-exam'],
            ['name' => 'Exit Exam', 'description' => 'National exit examination']
        );
        Cache::forget('department_observer_fallback_category_id');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_exit_exam_schedule_uses_blueprint_competency_topics_and_task_types(): void
    {
        $student = User::factory()->create();
        $department = Department::factory()->create();
        $course = Course::create([
            'code' => 'ADAPT-' . uniqid(),
            'name' => 'Adaptive Study Test Course',
            'is_active' => true,
        ]);
        $department->courses()->attach($course->id);

        $chapter = Chapter::create([
            'course_id' => $course->id,
            'name' => 'Core Concepts',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $topic = Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => 'Foundational Principles',
            'order_index' => 1,
            'is_active' => true,
        ]);

        $blueprint = Blueprint::create([
            'department_id' => $department->id,
            'academic_year_ec' => '2018',
            'is_active' => true,
        ]);
        $area = BlueprintArea::create([
            'blueprint_id' => $blueprint->id,
            'course_id' => $course->id,
            'name' => 'Core Competencies',
            'weight_percentage' => 100,
            'order_index' => 1,
            'is_active' => true,
        ]);
        BlueprintCompetency::create([
            'blueprint_area_id' => $area->id,
            'chapter_id' => $chapter->id,
            'topic_id' => $topic->id,
            'name' => 'Apply foundational principles',
            'question_count' => 10,
            'learning_domain' => 'cognitive',
            'order_index' => 1,
        ]);

        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $today = Carbon::now($timezone)->startOfDay();
        Carbon::setTestNow($today->copy()->setTime(6, 0));
        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'exam_date' => $today->copy()->addDays(8)->toDateString(),
            'status' => 'active',
        ]);

        // Give the scheduler one slot on each of the next seven calendar days.
        for ($offset = 0; $offset < 7; $offset++) {
            $date = $today->copy()->addDays($offset);
            StudyPlanAvailability::create([
                'study_plan_id' => $plan->id,
                'day_of_week' => $date->dayOfWeek,
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
            ]);
        }

        $tasks = app(BlueprintStudyPlanGeneratorService::class)->generateForExitExam($plan->fresh());

        $topicTarget = StudyPlanTarget::where('study_plan_id', $plan->id)
            ->where('target_type', 'topic')
            ->where('topic_id', $topic->id)
            ->first();

        $this->assertNotNull($topicTarget);
        $this->assertNotEmpty($tasks);
        $this->assertTrue($tasks->every(fn ($task) => (int) $task->study_plan_target_id === (int) $topicTarget->id));
        $this->assertSame(['learn', 'practice', 'revision'], $tasks->pluck('task_type')->unique()->sort()->values()->all());
        $this->assertGreaterThan(0, (float) $tasks->first()->blueprint_weight);

        $firstDayTasks = $tasks->filter(
            fn ($task) => $task->scheduled_date?->toDateString() === $today->toDateString()
        )->sortBy('start_time')->values();
        $this->assertCount(2, $firstDayTasks, 'A two-hour availability window should become two focused study blocks.');
        $this->assertSame('08:00:00', $firstDayTasks[0]->start_time);
        $this->assertSame('08:50:00', $firstDayTasks[0]->end_time);
        $this->assertSame('09:00:00', $firstDayTasks[1]->start_time);
        $this->assertSame('09:50:00', $firstDayTasks[1]->end_time);

        foreach ($tasks->groupBy(fn ($task) => $task->scheduled_date->toDateString()) as $dayTasks) {
            $ordered = $dayTasks->sortBy('start_time')->values();
            for ($index = 1; $index < $ordered->count(); $index++) {
                $this->assertLessThanOrEqual(
                    $ordered[$index]->start_time,
                    $ordered[$index - 1]->end_time,
                    'Blueprint-generated study sessions must never overlap.'
                );
            }
        }
    }

    public function test_exit_exam_regeneration_keeps_completed_history_and_uses_blueprint_topics(): void
    {
        $student = User::factory()->create();
        $department = Department::factory()->create();
        $course = Course::create([
            'code' => 'REGEN-' . uniqid(),
            'name' => 'Regeneration Course',
            'is_active' => true,
        ]);
        $department->courses()->attach($course->id);

        $chapter = Chapter::create([
            'course_id' => $course->id,
            'name' => 'Regeneration Chapter',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $topic = Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => 'Regeneration Topic',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $blueprint = Blueprint::create([
            'department_id' => $department->id,
            'academic_year_ec' => '2018',
            'is_active' => true,
        ]);
        $area = BlueprintArea::create([
            'blueprint_id' => $blueprint->id,
            'course_id' => $course->id,
            'name' => 'Course Weight',
            'weight_percentage' => 100,
            'order_index' => 1,
            'is_active' => true,
        ]);
        BlueprintCompetency::create([
            'blueprint_area_id' => $area->id,
            'chapter_id' => $chapter->id,
            'topic_id' => $topic->id,
            'name' => 'Regeneration competency',
            'question_count' => 10,
            'learning_domain' => 'cognitive',
            'order_index' => 1,
        ]);

        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $today = Carbon::now($timezone)->startOfDay();
        Carbon::setTestNow($today->copy()->setTime(6, 0));

        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'exam_date' => $today->copy()->addDays(8)->toDateString(),
            'status' => 'active',
        ]);
        $courseTarget = StudyPlanTarget::create([
            'study_plan_id' => $plan->id,
            'target_type' => 'course',
            'course_id' => $course->id,
        ]);

        for ($offset = 0; $offset < 7; $offset++) {
            $date = $today->copy()->addDays($offset);
            StudyPlanAvailability::create([
                'study_plan_id' => $plan->id,
                'day_of_week' => $date->dayOfWeek,
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
            ]);
        }

        $completedTask = StudyPlanTask::factory()->completed()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $courseTarget->id,
            'title' => 'Previously completed course session',
        ]);
        $oldPendingTask = StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $courseTarget->id,
            'title' => 'Legacy pending course session',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($student, 'sanctum')
            ->postJson("/api/study-plans/{$plan->id}/generate-tasks");

        $response->assertStatus(200)->assertJson(['success' => true]);
        $topicResponseTask = collect($response->json('data'))->first(
            fn ($row) => ($row['target']['target_type'] ?? null) === 'topic'
                && ($row['target']['topic']['name'] ?? null) === 'Regeneration Topic'
        );
        $this->assertNotNull($topicResponseTask);
        $this->assertDatabaseHas('study_plan_tasks', [
            'id' => $completedTask->id,
            'status' => 'completed',
        ]);
        $this->assertDatabaseMissing('study_plan_tasks', ['id' => $oldPendingTask->id]);

        $generatedTopicTask = StudyPlanTask::where('study_plan_id', $plan->id)
            ->where('task_type', 'learn')
            ->whereHas('target', fn ($query) => $query
                ->where('target_type', 'topic')
                ->where('topic_id', $topic->id))
            ->first();

        $this->assertNotNull($generatedTopicTask);
        $this->assertGreaterThan(0, (float) $generatedTopicTask->blueprint_weight);
    }

    public function test_replan_moves_overdue_tasks_and_adds_revision_for_weak_topics(): void
    {
        $student = User::factory()->create();
        $department = Department::factory()->create();
        $course = Course::create([
            'code' => 'REPLAN-' . uniqid(),
            'name' => 'Replanning Course',
            'is_active' => true,
        ]);
        $department->courses()->attach($course->id);
        $chapter = Chapter::create([
            'course_id' => $course->id,
            'name' => 'Replanning Chapter',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $topic = Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => 'Weak Topic',
            'order_index' => 1,
            'is_active' => true,
        ]);

        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $today = Carbon::now($timezone)->startOfDay();
        // Freeze early morning so the test's 08:00 availability window is
        // genuinely in the future regardless of the machine's local clock.
        Carbon::setTestNow($today->copy()->setTime(6, 0));
        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'exam_date' => $today->copy()->addDays(2)->toDateString(),
            'status' => 'active',
        ]);
        $courseTarget = StudyPlanTarget::create([
            'study_plan_id' => $plan->id,
            'target_type' => 'course',
            'course_id' => $course->id,
        ]);
        $plan->availabilities()->delete();
        StudyPlanAvailability::create([
            'study_plan_id' => $plan->id,
            'day_of_week' => $today->dayOfWeek,
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
        ]);

        $overdueTask = StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $courseTarget->id,
            'title' => 'Overdue course session',
            'task_type' => 'learn',
            'scheduled_date' => $today->copy()->subDay()->toDateString(),
            'start_time' => '08:00:00',
            'end_time' => '09:00:00',
            'planned_minutes' => 60,
            'status' => 'pending',
        ]);
        StudentTopicPerformance::create([
            'student_id' => $student->id,
            'topic_id' => $topic->id,
            'total_questions' => 8,
            'correct_answers' => 3,
            'wrong_answers' => 5,
            'mastery_score' => 37.5,
        ]);

        // Exercise the legacy fallback only when canonical evidence is unavailable.
        $legacyInsights = \Mockery::mock(StudentLearningInsightsService::class);
        $legacyInsights->shouldReceive('getStudyPlanAdaptiveEvidence')
            ->once()
            ->with((int) $student->id, (int) $plan->id)
            ->andReturn(['available' => false]);
        $this->app->instance(StudentLearningInsightsService::class, $legacyInsights);

        $result = app(AdaptiveStudyPlanService::class)->replan($plan->fresh());

        $this->assertTrue($result['success']);
        $this->assertSame(1, $result['overdue_marked_missed']);
        $this->assertSame(1, $result['revision_tasks_added']);
        $this->assertSame(2, $result['rescheduled_tasks']);
        $this->assertSame(0, $result['unplaced_tasks']);
        $this->assertDatabaseHas('study_plan_tasks', [
            'id' => $overdueTask->id,
            'status' => 'pending',
        ]);

        $revisionTask = StudyPlanTask::where('study_plan_id', $plan->id)
            ->where('task_type', 'revision')
            ->whereHas('target', fn ($query) => $query->where('topic_id', $topic->id))
            ->first();

        $overdueTask->refresh();
        $this->assertNotNull($revisionTask);
        $this->assertSame('pending', $revisionTask->status);
        $this->assertGreaterThanOrEqual($today->toDateString(), $revisionTask->scheduled_date->toDateString());
        $revisionStart = Carbon::parse($revisionTask->scheduled_date->format('Y-m-d') . ' ' . $revisionTask->start_time, $timezone);
        $revisionEnd = Carbon::parse($revisionTask->scheduled_date->format('Y-m-d') . ' ' . $revisionTask->end_time, $timezone);
        $overdueStart = Carbon::parse($overdueTask->scheduled_date->format('Y-m-d') . ' ' . $overdueTask->start_time, $timezone);
        $overdueEnd = Carbon::parse($overdueTask->scheduled_date->format('Y-m-d') . ' ' . $overdueTask->end_time, $timezone);
        $this->assertTrue(
            $revisionEnd->lte($overdueStart) || $overdueEnd->lte($revisionStart),
            'Replanned tasks must not overlap, regardless of their priority order.'
        );
    }

    public function test_replan_adds_revision_for_canonical_learning_gaps(): void
    {
        $student = User::factory()->create();
        $department = Department::factory()->create();
        $course = Course::create([
            'code' => 'GAP-' . uniqid(),
            'name' => 'Learning Gap Course',
            'is_active' => true,
        ]);
        $department->courses()->attach($course->id);
        $chapter = Chapter::create([
            'course_id' => $course->id,
            'name' => 'Learning Gap Chapter',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $topic = Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => 'Evidence-backed Weak Topic',
            'order_index' => 1,
            'is_active' => true,
        ]);

        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $today = Carbon::now($timezone)->startOfDay();
        Carbon::setTestNow($today->copy()->setTime(6, 0));
        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'exam_date' => $today->copy()->addDays(3)->toDateString(),
            'status' => 'active',
        ]);
        $courseTarget = StudyPlanTarget::create([
            'study_plan_id' => $plan->id,
            'target_type' => 'course',
            'course_id' => $course->id,
        ]);
        StudyPlanAvailability::create([
            'study_plan_id' => $plan->id,
            'day_of_week' => $today->dayOfWeek,
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
        ]);
        StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $courseTarget->id,
            'title' => 'Existing course session',
            'task_type' => 'learn',
            'scheduled_date' => $today->toDateString(),
            'start_time' => '08:00:00',
            'end_time' => '09:00:00',
            'planned_minutes' => 60,
            'status' => 'pending',
        ]);

        $insights = \Mockery::mock(StudentLearningInsightsService::class);
        $insights->shouldReceive('getStudyPlanAdaptiveEvidence')->once()->with((int) $student->id, (int) $plan->id)->andReturn([
            'available' => true,
            'learning_gaps' => [
                'gaps' => [[
                    'objective_type' => 'topic',
                    'objective_id' => $topic->id,
                    'objective_name' => 'Evidence-backed Weak Topic',
                    'status' => 'found',
                    'evidence' => [
                        'detection_questions' => 5,
                        'detection_accuracy_percentage' => 40.0,
                    ],
                ]],
            ],
            'mastery' => ['by_topic' => [], 'by_subtopic' => []],
        ]);
        $this->app->instance(StudentLearningInsightsService::class, $insights);

        $result = app(AdaptiveStudyPlanService::class)->replan($plan->fresh());

        $this->assertTrue($result['success']);
        $this->assertSame(1, $result['learning_gap_tasks_added']);
        $this->assertDatabaseHas('study_plan_tasks', [
            'study_plan_id' => $plan->id,
            'title' => 'Close learning gap: Evidence-backed Weak Topic',
            'task_type' => 'revision',
        ]);
        $this->assertStringContainsString(
            '5 distinct graded question versions',
            StudyPlanTask::where('study_plan_id', $plan->id)
                ->where('title', 'Close learning gap: Evidence-backed Weak Topic')
                ->value('description')
        );
    }

    public function test_subtopic_quiz_answers_update_parent_topic_mastery(): void
    {
        $student = User::factory()->create();
        $course = Course::create([
            'code' => 'SUB-' . uniqid(),
            'name' => 'Subtopic Evidence Course',
            'is_active' => true,
        ]);
        $department = Department::factory()->create();
        $department->courses()->attach($course->id);

        $chapter = Chapter::create([
            'course_id' => $course->id,
            'name' => 'Subtopic Chapter',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $topic = Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => 'Parent Topic',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $subTopic = SubTopic::create([
            'topic_id' => $topic->id,
            'title' => 'Child Subtopic',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
        ]);
        $task = StudyPlanTask::factory()->create(['study_plan_id' => $plan->id]);
        $question = Question::factory()->create([
            'topic_id' => null,
            'sub_topic_id' => $subTopic->id,
            'approved' => true,
        ]);
        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 1,
            'score' => 1,
            'status' => 'completed',
        ]);
        StudyQuizAnswer::create([
            'study_quiz_id' => $quiz->id,
            'question_id' => $question->id,
            'selected_option_id' => null,
            'is_correct' => true,
        ]);

        app(PerformanceAggregationService::class)->updateFromQuiz($quiz);

        $this->assertDatabaseHas('student_topic_performance', [
            'student_id' => $student->id,
            'topic_id' => $topic->id,
            'total_questions' => 1,
            'correct_answers' => 1,
            'wrong_answers' => 0,
        ]);
    }

    public function test_adaptive_summary_only_flags_topics_with_enough_measured_questions(): void
    {
        $student = User::factory()->create();
        $department = Department::factory()->create();
        $course = Course::create([
            'code' => 'EVID-' . uniqid(),
            'name' => 'Evidence Course',
            'is_active' => true,
        ]);
        $department->courses()->attach($course->id);

        $chapter = Chapter::create([
            'course_id' => $course->id,
            'name' => 'Evidence Chapter',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $topic = Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => 'Evidence Topic',
            'order_index' => 1,
            'is_active' => true,
        ]);

        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'exam_date' => Carbon::now(config('study_plan.timezone', 'Africa/Addis_Ababa'))->addDays(20)->toDateString(),
            'status' => 'active',
        ]);
        StudyPlanTarget::create([
            'study_plan_id' => $plan->id,
            'target_type' => 'course',
            'course_id' => $course->id,
        ]);

        StudentTopicPerformance::create([
            'student_id' => $student->id,
            'topic_id' => $topic->id,
            'total_questions' => 8,
            'correct_answers' => 3,
            'wrong_answers' => 5,
            'mastery_score' => 37.5,
        ]);

        $legacyInsights = \Mockery::mock(StudentLearningInsightsService::class);
        $legacyInsights->shouldReceive('getStudyPlanAdaptiveEvidence')
            ->once()
            ->andReturn(['available' => false]);
        $this->app->instance(StudentLearningInsightsService::class, $legacyInsights);

        $summary = app(AdaptiveStudyPlanService::class)->summary($plan->fresh());

        $this->assertSame(8, $summary['questions_attempted']);
        $this->assertSame(1, $summary['assessed_topics']);
        $this->assertSame(1, $summary['weak_topic_count']);
        $this->assertSame($topic->id, $summary['weak_topics'][0]['topic_id']);
        $this->assertSame('insufficient_evidence', $summary['readiness']['status']);
        $this->assertFalse($summary['readiness']['evidence_sufficient']);
        $this->assertSame(30, $summary['readiness']['minimum_questions_required']);
        $this->assertSame(1, $summary['readiness']['minimum_assessed_topics_required']);
    }

    public function test_adaptive_summary_prefers_canonical_distinct_question_and_bloom_evidence(): void
    {
        $student = User::factory()->create();
        $department = Department::factory()->create();
        $course = Course::create([
            'code' => 'CANON-' . uniqid(),
            'name' => 'Canonical Evidence Course',
            'is_active' => true,
        ]);
        $department->courses()->attach($course->id);
        $chapter = Chapter::create([
            'course_id' => $course->id,
            'name' => 'Canonical Chapter',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $topic = Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => 'Canonical Topic',
            'order_index' => 1,
            'is_active' => true,
        ]);
        Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => 'Curriculum Topic Without Questions',
            'order_index' => 2,
            'is_active' => true,
        ]);
        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
        ]);
        StudyPlanTarget::create([
            'study_plan_id' => $plan->id,
            'target_type' => 'course',
            'course_id' => $course->id,
        ]);

        // Deliberately conflicting legacy aggregate: canonical evidence must win.
        StudentTopicPerformance::create([
            'student_id' => $student->id,
            'topic_id' => $topic->id,
            'total_questions' => 100,
            'correct_answers' => 95,
            'wrong_answers' => 5,
            'mastery_score' => 95,
        ]);

        $insights = \Mockery::mock(StudentLearningInsightsService::class);
        $insights->shouldReceive('getStudyPlanAdaptiveEvidence')
            ->once()
            ->andReturn([
                'available' => true,
                'data_quality' => ['distinct_questions_attempted' => 10],
                'mastery' => [
                    'by_topic' => [[
                        'id' => $topic->id,
                        'name' => 'Canonical Topic',
                        'available_questions' => 20,
                        'attempted_questions' => 10,
                        'correct_latest' => 4,
                        'accuracy_percentage' => 40.0,
                        'coverage_percentage' => 50.0,
                    ]],
                    'by_course' => [[
                        'id' => $course->id,
                        'name' => 'Canonical Evidence Course',
                        'available_questions' => 20,
                        'attempted_questions' => 10,
                        'correct_latest' => 4,
                        'accuracy_percentage' => 40.0,
                    ]],
                ],
                'readiness' => [
                    'status' => 'insufficient_evidence',
                    'score' => null,
                    'evidence_sufficient' => false,
                    'coverage_percentage' => 50.0,
                    'course_breakdown' => [[
                        'course_id' => $course->id,
                        'weight_percentage' => 100.0,
                        'evidence_status' => 'measured',
                    ]],
                    'reason' => 'More distinct question evidence is required.',
                ],
                'bloom' => [
                    'by_level' => [[
                        'level' => 'apply',
                        'attempted_questions' => 10,
                        'correct' => 4,
                        'accuracy_percentage' => 40.0,
                        'sample_status' => 'sufficient_data',
                    ]],
                    'by_course' => [],
                ],
                'next_actions' => [['topic_id' => $topic->id, 'reason' => 'Practise this topic.']],
            ]);
        $this->app->instance(StudentLearningInsightsService::class, $insights);

        $summary = app(AdaptiveStudyPlanService::class)->summary($plan->fresh());

        $this->assertSame(10, $summary['questions_attempted']);
        $this->assertSame(2, $summary['curriculum_topics']);
        $this->assertSame(1, $summary['assessed_topics']);
        $this->assertSame(50.0, $summary['readiness']['topic_assessment_coverage_percentage']);
        $this->assertSame(1, $summary['weak_topic_count']);
        $this->assertSame(40.0, $summary['weak_topics'][0]['accuracy']);
        $this->assertSame('insufficient_evidence', $summary['readiness']['status']);
        $this->assertSame('canonical_distinct_question_evidence', $summary['readiness_source']);
        $this->assertSame('apply', $summary['bloom_insights']['by_level'][0]['level']);
        $this->assertSame($topic->id, $summary['next_actions'][0]['topic_id']);
    }

    public function test_replan_marks_future_work_unscheduled_instead_of_missed_when_availability_is_insufficient(): void
    {
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        Carbon::setTestNow(Carbon::parse('2027-01-01 06:00:00', $timezone));

        $student = User::factory()->create();
        $department = Department::factory()->create();
        $course = Course::create([
            'code' => 'SCHED-' . uniqid(),
            'name' => 'Scheduling Course',
            'is_active' => true,
        ]);
        $department->courses()->attach($course->id);

        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'exam_date' => Carbon::now($timezone)->addDay()->toDateString(),
            'status' => 'active',
        ]);
        $target = StudyPlanTarget::create([
            'study_plan_id' => $plan->id,
            'target_type' => 'course',
            'course_id' => $course->id,
        ]);
        $plan->availabilities()->delete();
        StudyPlanAvailability::create([
            'study_plan_id' => $plan->id,
            'day_of_week' => Carbon::now($timezone)->dayOfWeek,
            'start_time' => '08:00:00',
            'end_time' => '09:00:00',
        ]);
        $this->assertCount(1, $plan->availabilities()->get());

        $first = StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'title' => 'First scheduled task',
            'status' => 'pending',
            'planned_minutes' => 60,
            'baseline_planned_minutes' => 60,
        ]);
        $second = StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'title' => 'Task without enough availability',
            'status' => 'pending',
            'planned_minutes' => 60,
            'baseline_planned_minutes' => 60,
        ]);

        $result = app(AdaptiveStudyPlanService::class)->replan($plan->fresh());

        $this->assertTrue($result['success']);
        $this->assertSame(1, $result['rescheduled_tasks']);
        $this->assertSame(1, $result['unplaced_tasks']);

        $this->assertSame(1, $plan->tasks()->where('status', 'pending')->count());
        $this->assertSame(1, $plan->tasks()->where('status', 'unscheduled')->count());

        $unscheduledTask = $plan->tasks()->where('status', 'unscheduled')->firstOrFail();
        // Required database columns retain historical coordinates; API resources
        // must not expose those coordinates as an active calendar schedule.
        $this->assertNotNull($unscheduledTask->scheduled_date);
        $this->assertNotNull($unscheduledTask->start_time);
        $this->assertNotNull($unscheduledTask->end_time);

        $resource = (new StudyPlanTaskResource($unscheduledTask))->resolve();
        $this->assertNull($resource['scheduled_date']);
        $this->assertNull($resource['start_time']);
        $this->assertNull($resource['end_time']);
    }




    public function test_feasibility_reports_missing_materials_without_dropping_practice_ready_topic(): void
    {
        $student = User::factory()->create();
        $department = Department::factory()->create();
        $course = Course::create([
            'code' => 'CONTENT-' . uniqid(),
            'name' => 'Content Readiness Course',
            'is_active' => true,
        ]);
        $department->courses()->attach($course->id);
        $chapter = Chapter::create([
            'course_id' => $course->id,
            'name' => 'Content Readiness Chapter',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $topic = Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => 'Content Readiness Topic',
            'order_index' => 1,
            'is_active' => true,
        ]);
        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
        ]);
        $target = StudyPlanTarget::create([
            'study_plan_id' => $plan->id,
            'target_type' => 'topic',
            'topic_id' => $topic->id,
        ]);
        StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'title' => 'Learn content readiness topic',
            'task_type' => 'learn',
            'status' => 'pending',
        ]);

        $question = Question::create([
            'topic_id' => $topic->id,
            'question_text' => 'A valid approved practice question?',
            'question_type' => 'multiple_choice',
            'created_by' => $student->id,
            'approved' => true,
            'points' => 1,
            'order_number' => 1,
        ]);
        DB::table('question_options')->insert([
            [
                'question_id' => $question->id,
                'option_text' => 'Correct',
                'is_correct' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question_id' => $question->id,
                'option_text' => 'Incorrect',
                'is_correct' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $assessment = app(\\App\\Services\\Curriculum\\StudyPlanFeasibilityService::class)->assess($plan->fresh());

        $this->assertSame('partial', $assessment['content_readiness']['status']);
        $this->assertSame(1, $assessment['content_readiness']['targets_assessed']);
        $this->assertSame(0, $assessment['content_readiness']['learn_ready_count']);
        $this->assertSame(1, $assessment['content_readiness']['practice_ready_count']);
        $this->assertSame(1, $assessment['content_readiness']['no_materials_count']);
        $this->assertSame(0, $assessment['content_readiness']['no_questions_count']);
        $this->assertSame(1, $plan->targets()->count());
        $this->assertSame(1, $plan->tasks()->count());
    }

}
