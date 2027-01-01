<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Topic;
use App\Models\ExamCategory;
use App\Models\Department;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\StudyPlan;
use App\Models\StudyPlanTarget;
use App\Models\StudyPlanTask;
use App\Models\StudyQuiz;
use App\Models\StudyQuizAnswer;
use App\Models\QuestionOption;
use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\BlueprintCourse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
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
            ->assertJsonPath('data.readiness.status', 'unavailable')
            ->assertJsonPath('data.revision.topics', [])
            ->assertJsonPath('data.data_quality.distinct_questions_attempted', 0);
    }

    public function test_non_student_role_cannot_load_student_learning_insights(): void
    {
        $teacher = User::factory()->teacher()->create();

        $this->actingAs($teacher, 'sanctum')
            ->getJson('/api/v1/student/learning-insights')
            ->assertForbidden();
    }

    public function test_mastery_uses_latest_answer_per_distinct_question_and_coverage_counts_distinct_questions(): void
    {
        $student = User::factory()->student()->create();
        $creator = User::factory()->admin()->create();
        $exam = Exam::factory()->create(['created_by' => $creator->id]);
        $topic = Topic::factory()->create(['topic_name' => 'Foundations']);

        $firstAttempt = ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
        ]);

        $questionIds = [];
        for ($i = 0; $i < 10; $i++) {
            $questionId = (int) DB::table('questions')->insertGetId([
                'topic_id' => $topic->id,
                'question_text' => 'Learning insight question ' . $i,
                'question_type' => 'multiple_choice',
                'created_by' => $creator->id,
                'approved' => true,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $questionIds[] = $questionId;
            DB::table('student_answers')->insert([
                'attempt_id' => $firstAttempt->id,
                'question_id' => $questionId,
                'is_correct' => true,
                'answered_at' => now()->subMinutes(10),
                'first_answered_at' => now()->subMinutes(10),
                'time_taken_seconds' => 20,
            ]);
        }

        $retryAttempt = ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
        ]);
        DB::table('student_answers')->insert([
            'attempt_id' => $retryAttempt->id,
            'question_id' => $questionIds[0],
            'is_correct' => false,
            'answered_at' => now(),
            'first_answered_at' => now(),
            'time_taken_seconds' => 25,
        ]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/student/learning-insights');

        $response->assertOk()
            ->assertJsonPath('data.data_quality.graded_answer_events', 11)
            ->assertJsonPath('data.data_quality.distinct_questions_attempted', 10)
            ->assertJsonPath('data.coverage.question_bank.attempted_questions', 10)
            ->assertJsonPath('data.coverage.question_bank.available_questions', 10)
            ->assertJsonPath('data.mastery.by_topic.0.attempted_questions', 10)
            ->assertJsonPath('data.mastery.by_topic.0.correct_latest', 9)
            ->assertJsonPath('data.mastery.by_topic.0.accuracy_percentage', 90)
            ->assertJsonPath('data.mastery.by_topic.0.mastery_status', 'strong');
    }


    public function test_revision_date_uses_addis_local_date_for_utc_answer_timestamp(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-27 01:00:00', 'Africa/Addis_Ababa'));

        try {
            $student = User::factory()->student()->create();
            $creator = User::factory()->admin()->create();
            $exam = Exam::factory()->create(['created_by' => $creator->id]);
            $topic = Topic::factory()->create(['topic_name' => 'Timezone boundary']);

            $questionId = (int) DB::table('questions')->insertGetId([
                'topic_id' => $topic->id,
                'question_text' => 'Timezone boundary question',
                'question_type' => 'multiple_choice',
                'created_by' => $creator->id,
                'approved' => true,
                'points' => 1,
                'created_at' => '2026-12-26 21:30:00',
                'updated_at' => '2026-12-26 21:30:00',
            ]);

            $attempt = ExamAttempt::factory()->create([
                'user_id' => $student->id,
                'exam_id' => $exam->id,
            ]);

            DB::table('student_answers')->insert([
                'attempt_id' => $attempt->id,
                'question_id' => $questionId,
                'is_correct' => true,
                'answered_at' => '2026-12-26 21:30:00',
                'first_answered_at' => '2026-12-26 21:30:00',
                'time_taken_seconds' => 20,
            ]);

            $this->actingAs($student, 'sanctum')
                ->getJson('/api/v1/student/learning-insights')
                ->assertOk()
                ->assertJsonPath('data.timezone', 'Africa/Addis_Ababa')
                ->assertJsonPath('data.revision.topics.0.next_revision_date', '2026-12-28');
        } finally {
            Carbon::setTestNow();
        }
    }


    public function test_mock_breakdown_uses_only_completed_test_mode_non_real_exam_attempts(): void
    {
        $student = User::factory()->student()->create();
        $creator = User::factory()->admin()->create();
        $category = ExamCategory::factory()->create(['is_real_exam' => false, 'name' => 'Mock Tests']);
        DB::table('exam_modes')->insertOrIgnore(['name' => 'test', 'description' => 'Timed mock test mode']);
        $modeId = (int) DB::table('exam_modes')->where('name', 'test')->value('id');
        $courseId = (int) DB::table('courses')->insertGetId([
            'code' => 'MOCK-101',
            'name' => 'Mock Course',
            'slug' => 'mock-course',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $exam = Exam::factory()->create([
            'created_by' => $creator->id,
            'category_id' => $category->id,
            'course_id' => $courseId,
        ]);
        $attempt = ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
            'exam_mode_id' => $modeId,
            'status' => 'completed',
            'total_questions' => 1,
            'completed_at' => now(),
        ]);
        $questionId = (int) DB::table('questions')->insertGetId([
            'course_id' => $courseId,
            'question_text' => 'Mock breakdown question',
            'question_type' => 'multiple_choice',
            'bloom_level' => 'remember',
            'created_by' => $creator->id,
            'approved' => true,
            'points' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('student_answers')->insert([
            'attempt_id' => $attempt->id,
            'question_id' => $questionId,
            'is_correct' => true,
            'answered_at' => now(),
            'first_answered_at' => now(),
            'time_taken_seconds' => 30,
        ]);

        $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/student/learning-insights')
            ->assertOk()
            ->assertJsonPath('data.mock_exams.status', 'available')
            ->assertJsonPath('data.mock_exams.attempts_count', 1)
            ->assertJsonPath('data.mock_exams.attempts.0.by_course.0.course_name', 'Mock Course')
            ->assertJsonPath('data.mock_exams.attempts.0.by_bloom_level.0.level', 'remember');
    }
    public function test_unpractised_plan_targets_are_not_reported_as_zero_mastery_and_skipped_tasks_are_not_reordered(): void
    {
        $student = User::factory()->student()->create();
        $creator = User::factory()->admin()->create();
        $department = Department::factory()->create();
        $course = Course::factory()->create();
        $department->courses()->attach($course->id);
        $chapter = \App\Models\Chapter::factory()->create(['course_id' => $course->id]);
        $topic = Topic::factory()->create(['chapter_id' => $chapter->id]);

        $questionId = (int) DB::table('questions')->insertGetId([
            'course_id' => $course->id,
            'chapter_id' => $chapter->id,
            'topic_id' => $topic->id,
            'question_text' => 'Unpractised study plan question',
            'question_type' => 'multiple_choice',
            'created_by' => $creator->id,
            'approved' => true,
            'points' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
            'exam_date' => now()->addDays(20)->toDateString(),
        ]);
        $target = StudyPlanTarget::create([
            'study_plan_id' => $plan->id,
            'target_type' => 'topic',
            'course_id' => null,
            'chapter_id' => null,
            'topic_id' => $topic->id,
            'sub_topic_id' => null,
        ]);
        StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'title' => 'Learn the unpractised topic',
            'status' => 'pending',
            'blueprint_weight' => 10,
        ]);
        StudyPlanTask::factory()->skipped()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'title' => 'Student skipped this task',
            'blueprint_weight' => 10,
        ]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/student/learning-insights');

        $response->assertOk()
            ->assertJsonPath('data.study_plan.plan_reorder.0.mastery_percentage', null)
            ->assertJsonPath('data.study_plan.plan_reorder.0.evidence_status', 'not_practised')
            ->assertJsonPath('data.study_plan.plan_reorder.0.attempted_questions', 0)
            ->assertJsonPath('data.study_plan.plan_reorder.0.available_questions', 1)
            ->assertJsonPath('data.study_plan.plan_reorder.0.priority_reason', 'This area has available questions but has not been practised yet. Start with learning and an initial assessment.');

        $this->assertCount(1, $response->json('data.study_plan.plan_reorder'));

        $planEvidence = app(\App\Services\StudentLearningInsightsService::class)
            ->getStudyPlanAdaptiveEvidence((int) $student->id, (int) $plan->id);
        $this->assertTrue($planEvidence['available']);
        $this->assertSame('not_practised', $planEvidence['study_plan']['plan_reorder'][0]['evidence_status']);
        $this->assertNull($planEvidence['study_plan']['plan_reorder'][0]['mastery_percentage']);
    }

    public function test_learning_insights_exclude_unanswered_and_uncompleted_study_quiz_answers(): void
    {
        $student = User::factory()->student()->create();
        $creator = User::factory()->admin()->create();
        $department = Department::factory()->create();
        $course = Course::factory()->create();
        $department->courses()->attach($course->id);
        $chapter = \App\Models\Chapter::factory()->create(['course_id' => $course->id]);
        $topic = Topic::factory()->create(['chapter_id' => $chapter->id]);

        $questionIds = [];
        foreach (['answered', 'skipped'] as $label) {
            $questionIds[] = (int) DB::table('questions')->insertGetId([
                'course_id' => $course->id,
                'chapter_id' => $chapter->id,
                'topic_id' => $topic->id,
                'question_text' => 'Study quiz ' . $label . ' question',
                'question_type' => 'multiple_choice',
                'created_by' => $creator->id,
                'approved' => true,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
        ]);
        $target = StudyPlanTarget::create([
            'study_plan_id' => $plan->id,
            'target_type' => 'topic',
            'course_id' => null,
            'chapter_id' => null,
            'topic_id' => $topic->id,
            'sub_topic_id' => null,
        ]);
        $task = StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
        ]);

        $validOption = QuestionOption::factory()->create([
            'question_id' => $questionIds[0],
            'is_correct' => true,
        ]);
        $completedQuiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 2,
            'question_ids' => $questionIds,
            'score' => 1,
            'status' => 'completed',
        ]);
        StudyQuizAnswer::create([
            'study_quiz_id' => $completedQuiz->id,
            'question_id' => $questionIds[0],
            'selected_option_id' => $validOption->id,
            'is_correct' => true,
        ]);
        StudyQuizAnswer::create([
            'study_quiz_id' => $completedQuiz->id,
            'question_id' => $questionIds[1],
            'selected_option_id' => null,
            'is_correct' => false,
        ]);

        $pendingQuiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 1,
            'question_ids' => [$questionIds[0]],
            'status' => 'pending',
        ]);
        StudyQuizAnswer::create([
            'study_quiz_id' => $pendingQuiz->id,
            'question_id' => $questionIds[0],
            'selected_option_id' => $validOption->id,
            'is_correct' => true,
        ]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/student/learning-insights');

        $response->assertOk()
            ->assertJsonPath('data.data_quality.graded_answer_events', 1)
            ->assertJsonPath('data.data_quality.distinct_questions_attempted', 1)
            ->assertJsonPath('data.mastery.by_topic.0.attempted_questions', 1);
    }

    public function test_blueprint_readiness_withholds_score_when_a_weighted_course_has_insufficient_distinct_evidence(): void
    {
        $student = User::factory()->student()->create();
        $creator = User::factory()->admin()->create();
        $department = Department::factory()->create();
        $course = Course::factory()->create();
        $department->courses()->attach($course->id);
        $chapter = \App\Models\Chapter::factory()->create(['course_id' => $course->id]);
        $topic = Topic::factory()->create(['chapter_id' => $chapter->id]);

        $blueprint = Blueprint::create([
            'department_id' => $department->id,
            'name' => 'Readiness evidence test blueprint',
            'academic_year_ec' => '2018',
            'published_date' => now()->toDateString(),
            'compiled_by' => $creator->id,
            'is_active' => true,
        ]);
        $theme = BlueprintTheme::create([
            'blueprint_id' => $blueprint->id,
            'name' => 'Test theme',
            'theme_share_percentage' => 100,
        ]);
        BlueprintCourse::create([
            'blueprint_theme_id' => $theme->id,
            'course_id' => $course->id,
            'weight_percentage' => 100,
        ]);

        Question::factory()->create([
            'course_id' => $course->id,
            'chapter_id' => $chapter->id,
            'topic_id' => $topic->id,
            'created_by' => $creator->id,
            'approved' => true,
        ]);

        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'department_id' => $department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
        ]);

        $evidence = app(\App\Services\StudentLearningInsightsService::class)
            ->getStudyPlanAdaptiveEvidence((int) $student->id, (int) $plan->id);

        $this->assertSame('insufficient_evidence', $evidence['readiness']['status']);
        $this->assertNull($evidence['readiness']['score']);
        $this->assertNull($evidence['readiness']['course_breakdown'][0]['mastery_percentage']);
        $this->assertSame('not_practised', $evidence['readiness']['course_breakdown'][0]['evidence_status']);
        $this->assertSame(0, $evidence['readiness']['assessed_courses']);
        $this->assertSame(1, $evidence['readiness']['total_courses']);
        $this->assertSame(0.0, $evidence['readiness']['assessed_blueprint_weight_percentage']);
    }


}
