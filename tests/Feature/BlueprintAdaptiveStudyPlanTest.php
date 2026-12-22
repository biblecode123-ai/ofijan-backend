<?php

namespace Tests\Feature;

use App\Models\Blueprint;
use App\Models\BlueprintArea;
use App\Models\BlueprintCompetency;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\StudentTopicPerformance;
use App\Models\StudyPlan;
use App\Models\StudyPlanAvailability;
use App\Models\StudyPlanTarget;
use App\Models\Topic;
use App\Models\User;
use App\Services\AdaptiveStudyPlanService;
use App\Services\Curriculum\BlueprintStudyPlanGeneratorService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlueprintAdaptiveStudyPlanTest extends TestCase
{
    use RefreshDatabase;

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
            'order_index' => 1,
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

        $summary = app(AdaptiveStudyPlanService::class)->summary($plan->fresh());

        $this->assertSame(8, $summary['questions_attempted']);
        $this->assertSame(1, $summary['assessed_topics']);
        $this->assertSame(1, $summary['weak_topic_count']);
        $this->assertSame($topic->id, $summary['weak_topics'][0]['topic_id']);
        $this->assertSame('insufficient_evidence', $summary['readiness']['status']);
    }
}
