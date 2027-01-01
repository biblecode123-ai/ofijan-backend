<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\StudyQuiz;
use App\Models\StudyQuizAnswer;
use App\Models\Department;
use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Models\StudySession;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StudyPlanApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $student;
    protected Department $department;

    public function refreshDatabase(): void
    {
        // Fast path shared with the BI suite: BI_SKIP_MIGRATE=1 trusts the
        // pre-migrated shared test DB and wraps each test in a transaction
        // rolled back on teardown, so no suite can ever run migrate:fresh
        // against the shared database mid-run.
        if (env('BI_SKIP_MIGRATE')) {
            $database = $this->app->make('db');
            $database->connection()->beginTransaction();
            $this->beforeApplicationDestroyed(function () use ($database) {
                $database->connection()->rollBack();
            });
            return;
        }
        parent::refreshDatabase();
    }

    protected function setUp(): void
    {
        parent::setUp();
        // The DepartmentObserver falls back to the first exam_categories row
        // when a department has no explicit category — guarantee one exists in
        // the (schema-only) shared test database.
        if (!DB::table('exam_categories')->exists()) {
            DB::table('exam_categories')->insert([
                'name' => 'Exit Exam', 'slug' => 'exit-exam',
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        
        // Seed roles (schema-only shared DB has none) and resolve the student
        // role by slug instead of a hardcoded id — the roles table is not
        // guaranteed to assign 'student' id 3 in every environment.
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $studentRoleId = (int) DB::table('roles')->where('slug', 'student')->value('id');
        $this->student = User::factory()->create(['role_id' => $studentRoleId]);
        $this->department = Department::factory()->create();
    }

    public function test_student_can_load_dashboard_and_empty_study_plan_list(): void
    {
        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/study-plans/dashboard')
            ->assertOk()
            ->assertJsonPath('data.active_study_plans', 0)
            ->assertJsonPath('data.today_tasks', 0)
            ->assertJsonPath('data.unread_notifications', 0);

        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/study-plans')
            ->assertOk()
            ->assertJsonCount(0, 'data');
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

        $response = $this->actingAs($this->student, 'sanctum')->postJson('/api/v1/study-plans', $payload);

        $response->assertStatus(201)
                 ->assertJsonPath('data.purpose', 'entrance_exam')
                 ->assertJsonPath('data.stream', 'Natural Science')
                 ->assertJsonStructure([
                     'feasibility' => [
                         'status',
                         'message',
                         'curriculum_units_estimated',
                         'required_minutes_estimated',
                         'available_minutes',
                         'usable_minutes_after_buffer',
                         'capacity_ratio',
                         'recommendation',
                     ],
                 ]);

        $this->assertDatabaseHas('study_plans', [
            'student_id' => $this->student->id,
            'purpose' => 'entrance_exam',
            'stream' => 'Natural Science',
        ]);
        
        $this->assertDatabaseHas('study_plan_availabilities', [
            'day_of_week' => 1,
        ]);

        $planId = (int) $response->json('data.id');
        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$planId.'/feasibility')
            ->assertOk()
            ->assertJsonStructure([
                'success',
                'data' => [
                    'status',
                    'message',
                    'required_minutes_estimated',
                    'available_minutes',
                    'usable_minutes_after_buffer',
                    'capacity_ratio',
                ],
            ]);
    }

    public function test_requires_stream_for_entrance_exam()
    {
        $payload = [
            'department_id' => $this->department->id,
            'purpose' => 'entrance_exam',
            // 'stream' missing
        ];

        $response = $this->actingAs($this->student, 'sanctum')->postJson('/api/v1/study-plans', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['stream']);
    }

    public function test_can_create_exit_exam_study_plan_fetches_courses()
    {
        // Create courses for the department
        $c1 = (int) Course::create(['code' => 'CS1', 'name' => 'Course One'])->id;
        $c2 = (int) Course::create(['code' => 'CS2', 'name' => 'Course Two'])->id;
        $this->department->courses()->attach([$c1, $c2]);
        
        $payload = [
            'department_id' => $this->department->id,
            'purpose' => 'exit_exam',
        ];

        $response = $this->actingAs($this->student, 'sanctum')->postJson('/api/v1/study-plans', $payload);

        $response->assertStatus(201);
        
        // Assert targets are populated from courses
        $this->assertCount(2, $response->json('data.targets'));

        $planId = (int) $response->json('data.id');
        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$planId.'/adaptive-summary')
            ->assertOk()
            ->assertJsonPath('data.readiness.status', 'insufficient_evidence')
            ->assertJsonStructure([
                'data' => [
                    'readiness' => [
                        'status',
                        'label',
                        'score',
                        'coverage_percentage',
                        'assessed_topics',
                        'total_topics',
                        'questions_attempted',
                        'reason',
                    ],
                    'course_readiness',
                    'mock_exam_insights' => [
                        'status',
                        'label',
                        'attempt_count',
                        'average_score',
                        'latest_score',
                        'score_trend',
                        'timed_attempts',
                        'time_limit_adherence_percentage',
                        'average_time_used_percentage',
                        'course_performance',
                        'recent_attempts',
                        'reason',
                    ],
                ],
            ])
            ->assertJsonPath('data.mock_exam_insights.status', 'insufficient_evidence')
            ->assertJsonPath('data.mock_exam_insights.attempt_count', 0)
            ->assertJsonPath('data.revision_insights.status', 'insufficient_evidence')
            ->assertJsonPath('data.revision_insights.topics_with_practice_evidence', 0)
            ->assertJsonPath('data.revision_insights.topics_due', 0)
            ->assertJsonPath('data.revision_insights.is_forgetting_prediction', false);
    }

    public function test_adaptive_summary_uses_completed_timed_test_attempts_but_excludes_real_exams()
    {
        $course = Course::create(['code' => 'MOCK1', 'name' => 'Mock Course']);
        $this->department->courses()->attach([$course->id]);
        $plan = StudyPlan::factory()->create([
            'student_id' => $this->student->id,
            'department_id' => $this->department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
            'exam_date' => now()->addDays(30)->toDateString(),
        ]);
        $exam = Exam::factory()->create([
            'department_id' => $this->department->id,
            'course_id' => $course->id,
            'total_time' => 60,
        ]);

        foreach ([50, 55, 60, 70, 75, 80] as $index => $score) {
            $attempt = ExamAttempt::factory()->create([
                'user_id' => $this->student->id,
                'exam_id' => $exam->id,
                'score' => $score,
                'time_taken' => 3000,
                'completed_at' => now()->subDays(6 - $index),
            ]);
            $attempt->forceFill(['mode' => 'test'])->save();
        }

        $studyAttempt = ExamAttempt::factory()->create([
            'user_id' => $this->student->id,
            'exam_id' => $exam->id,
            'score' => 100,
            'time_taken' => 3000,
        ]);
        $studyAttempt->forceFill(['mode' => 'study'])->save();

        $realExam = Exam::factory()->create([
            'department_id' => $this->department->id,
            'course_id' => $course->id,
            'total_time' => 60,
        ]);
        $realExam->category()->update(['is_real_exam' => true]);
        $realAttempt = ExamAttempt::factory()->create([
            'user_id' => $this->student->id,
            'exam_id' => $realExam->id,
            'score' => 99,
            'time_taken' => 3000,
        ]);
        $realAttempt->forceFill(['mode' => 'test'])->save();

        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id.'/adaptive-summary')
            ->assertOk()
            ->assertJsonPath('data.mock_exam_insights.attempt_count', 6)
            ->assertJsonPath('data.mock_exam_insights.average_score', 65)
            ->assertJsonPath('data.mock_exam_insights.latest_score', 80)
            ->assertJsonPath('data.mock_exam_insights.score_trend', 'improving')
            ->assertJsonPath('data.mock_exam_insights.time_limit_adherence_percentage', 100);
    }


    public function test_learning_pace_reports_task_type_estimates_from_active_time(): void
    {
        $plan = StudyPlan::factory()->create([
            'student_id' => $this->student->id,
            'department_id' => $this->department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
            'exam_date' => now()->addDays(30)->toDateString(),
        ]);

        $course = Course::create(['code' => 'PACE1', 'name' => 'Pace Course']);
        $this->department->courses()->attach([$course->id]);
        $target = $plan->targets()->create(['target_type' => 'course', 'course_id' => $course->id]);

        foreach (['learn', 'practice', 'revision'] as $type) {
            for ($i = 0; $i < 3; $i++) {
                $task = StudyPlanTask::create([
                    'study_plan_id' => $plan->id,
                    'study_plan_target_id' => $target->id,
                    'title' => ucfirst($type).' task '.$i,
                    'task_type' => $type,
                    'scheduled_date' => now()->subDays(3 - $i)->toDateString(),
                    'start_time' => '18:00:00',
                    'end_time' => '18:30:00',
                    'status' => 'completed',
                    'completed_at' => now()->subDays(3 - $i),
                    'planned_minutes' => 30,
                    'baseline_planned_minutes' => 30,
                    'sort_order' => $i + 1,
                ]);

                StudySession::create([
                    'user_id' => $this->student->id,
                    'study_plan_task_id' => $task->id,
                    'session_type' => $type === 'learn' ? 'note_viewed' : ($type === 'practice' ? 'practice_session' : 'revision_session'),
                    'status' => 'completed',
                    'started_at' => now()->subMinutes(45),
                    'last_activity_at' => now()->subMinutes(2),
                    'ended_at' => now(),
                    'active_seconds' => 2700,
                ]);
            }
        }

        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id.'/adaptive-summary')
            ->assertOk()
            ->assertJsonPath('data.learning_pace.status', 'personalized')
            ->assertJsonPath('data.learning_pace.task_type_estimates.learn.sample_count', 3)
            ->assertJsonPath('data.learning_pace.task_type_estimates.learn.estimated_minutes_for_similar_task', 45)
            ->assertJsonPath('data.learning_pace.task_type_estimates.practice.estimated_minutes_for_similar_task', 45)
            ->assertJsonPath('data.learning_pace.task_type_estimates.revision.estimated_minutes_for_similar_task', 45);
    }


    public function test_revision_insights_uses_recent_topic_quiz_accuracy_and_marks_due_review(): void
    {
        $course = Course::create(['code' => 'REV1', 'name' => 'Revision Course']);
        $this->department->courses()->attach([$course->id]);
        $chapterId = DB::table('chapters')->insertGetId([
            'course_id' => $course->id,
            'name' => 'Revision Chapter',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $topicId = DB::table('topics')->insertGetId([
            'chapter_id' => $chapterId,
            'course_id' => $course->id,
            'topic_name' => 'Revision Topic',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $plan = StudyPlan::factory()->create([
            'student_id' => $this->student->id,
            'department_id' => $this->department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
            'exam_date' => now()->addDays(30)->toDateString(),
        ]);
        $target = $plan->targets()->create(['target_type' => 'topic', 'topic_id' => $topicId]);
        $task = StudyPlanTask::create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'title' => 'Topic practice',
            'task_type' => 'practice',
            'scheduled_date' => now()->subDays(10)->toDateString(),
            'start_time' => '18:00:00',
            'end_time' => '18:30:00',
            'status' => 'completed',
            'planned_minutes' => 30,
            'sort_order' => 1,
        ]);
        $exam = Exam::factory()->create([
            'department_id' => $this->department->id,
            'course_id' => $course->id,
        ]);

        $questions = [];
        for ($i = 0; $i < 5; $i++) {
            $questionId = DB::table('questions')->insertGetId([
                'exam_id' => $exam->id,
                'topic_id' => $topicId,
                'question_text' => 'Revision question '.$i,
                'question_type' => 'multiple_choice',
                'created_by' => $this->student->id,
                'approved' => true,
                'order_number' => $i,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $questions[] = (object) ['id' => $questionId];
        }

        foreach ([18, 15, 12, 10, 7, 4] as $daysAgo) {
            $quiz = StudyQuiz::create([
                'study_plan_task_id' => $task->id,
                'student_id' => $this->student->id,
                'size' => 5,
                'score' => $daysAgo >= 12 ? 4 : 2,
                'status' => 'completed',
            ]);
            DB::table('study_quizzes')->where('id', $quiz->id)->update([
                'created_at' => now()->subDays($daysAgo),
                'updated_at' => now()->subDays($daysAgo),
            ]);
            foreach ($questions as $index => $question) {
                StudyQuizAnswer::create([
                    'study_quiz_id' => $quiz->id,
                    'question_id' => $question->id,
                    'selected_option_id' => null,
                    'is_correct' => $index < ($daysAgo >= 12 ? 4 : 2),
                ]);
            }
        }

        // Simulate a retried answer submission; it must not inflate evidence.
        StudyQuizAnswer::create([
            'study_quiz_id' => $quiz->id,
            'question_id' => $questions[0]->id,
            'selected_option_id' => null,
            'is_correct' => true,
        ]);

        $unfinishedQuiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $this->student->id,
            'size' => 5,
            'score' => null,
            'status' => 'pending',
        ]);
        foreach ($questions as $question) {
            StudyQuizAnswer::create([
                'study_quiz_id' => $unfinishedQuiz->id,
                'question_id' => $question->id,
                'selected_option_id' => null,
                'is_correct' => false,
            ]);
        }

        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/study-plans/'.$plan->id.'/adaptive-summary')
            ->assertOk()
            ->assertJsonPath('data.revision_insights.status', 'building_evidence')
            ->assertJsonPath('data.revision_insights.topics_with_practice_evidence', 1)
            ->assertJsonPath('data.revision_insights.topics_due', 1)
            ->assertJsonPath('data.revision_insights.recommendations.0.topic_id', $topicId)
            ->assertJsonPath('data.revision_insights.recommendations.0.attempt_count', 6)
            ->assertJsonPath('data.revision_insights.recommendations.0.questions_attempted', 30)
            ->assertJsonPath('data.revision_insights.recommendations.0.latest_accuracy', 40)
            ->assertJsonPath('data.revision_insights.recommendations.0.recent_accuracy', 40)
            ->assertJsonPath('data.revision_insights.recommendations.0.accuracy_change', -40)
            ->assertJsonPath('data.revision_insights.recommendations.0.accuracy_trend', 'declining')
            ->assertJsonPath('data.revision_insights.recommendations.0.due', true);

        $plan->availabilities()->create([
            'day_of_week' => now()->addDay()->dayOfWeek,
            'start_time' => '18:00:00',
            'end_time' => '19:00:00',
        ]);

        $this->actingAs($this->student, 'sanctum')
            ->postJson('/api/v1/study-plans/'.$plan->id.'/replan')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('revision_tasks_added', 1);

        $this->assertDatabaseHas('study_plan_tasks', [
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'task_type' => 'revision',
            'title' => 'Spaced revision: Revision Topic',
        ]);

        $this->actingAs($this->student, 'sanctum')
            ->postJson('/api/v1/study-plans/'.$plan->id.'/replan')
            ->assertOk()
            ->assertJsonPath('revision_tasks_added', 0);

        $this->assertSame(1, StudyPlanTask::where('study_plan_id', $plan->id)
            ->where('study_plan_target_id', $target->id)
            ->where('task_type', 'revision')
            ->count());
    }

    public function test_adaptive_replan_handles_an_empty_task_list_without_overbooking()
    {
        $plan = StudyPlan::factory()->create([
            'student_id' => $this->student->id,
            'department_id' => $this->department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
            'exam_date' => now()->addDays(30)->toDateString(),
        ]);
        $plan->availabilities()->create([
            'day_of_week' => now()->dayOfWeek,
            'start_time' => '18:00:00',
            'end_time' => '20:00:00',
        ]);

        $this->actingAs($this->student, 'sanctum')
            ->postJson('/api/v1/study-plans/'.$plan->id.'/replan')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('rescheduled_tasks', 0)
            ->assertJsonPath('unplaced_tasks', 0);
    }

    public function test_can_create_final_exam_with_custom_targets()
    {
        $course = Course::create(['code' => 'FC'.uniqid(), 'name' => 'Final Course']);
        
        $payload = [
            'department_id' => $this->department->id,
            'purpose' => 'final_exam',
            'targets' => [
                ['target_type' => 'course', 'course_id' => $course->id]
            ]
        ];

        $response = $this->actingAs($this->student, 'sanctum')->postJson('/api/v1/study-plans', $payload);

        $response->assertStatus(201);
        $this->assertCount(1, $response->json('data.targets'));
        $this->assertEquals($course->id, $response->json('data.targets.0.course_id'));
    }

    public function test_can_get_study_plans()
    {
        StudyPlan::factory()->count(3)->create(['student_id' => $this->student->id]);

        $response = $this->actingAs($this->student, 'sanctum')->getJson('/api/v1/study-plans');

        $response->assertStatus(200)
                 ->assertJsonCount(3, 'data');
    }

    public function test_student_can_read_and_update_study_notification_preferences()
    {
        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/study-plan-notification-preferences')
            ->assertOk()
            ->assertJsonPath('data.reminders_enabled', true)
            ->assertJsonPath('data.reminder_lead_minutes', 15);

        $this->actingAs($this->student, 'sanctum')
            ->putJson('/api/v1/study-plan-notification-preferences', [
                'reminders_enabled' => false,
                'missed_task_enabled' => true,
                'reminder_lead_minutes' => 30,
                'quiet_hours_start' => '22:00',
                'quiet_hours_end' => '06:00',
            ])
            ->assertOk()
            ->assertJsonPath('data.reminders_enabled', false)
            ->assertJsonPath('data.reminder_lead_minutes', 30)
            ->assertJsonPath('data.quiet_hours_start', '22:00:00');

        $this->assertDatabaseHas('study_plan_notification_preferences', [
            'user_id' => $this->student->id,
            'reminders_enabled' => false,
            'reminder_lead_minutes' => 30,
        ]);
    }


    public function test_task_materials_endpoint_reports_only_quiz_eligible_practice_questions(): void
    {
        $course = Course::create(['code' => 'AVAIL1', 'name' => 'Availability Course']);
        $chapterId = DB::table('chapters')->insertGetId([
            'course_id' => $course->id,
            'name' => 'Availability Chapter',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $topicId = DB::table('topics')->insertGetId([
            'chapter_id' => $chapterId,
            'course_id' => $course->id,
            'topic_name' => 'Availability Topic',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $plan = StudyPlan::factory()->create([
            'student_id' => $this->student->id,
            'department_id' => $this->department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
        ]);
        $target = $plan->targets()->create([
            'target_type' => 'topic',
            'topic_id' => $topicId,
        ]);
        $task = StudyPlanTask::create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'title' => 'Learn availability topic',
            'task_type' => 'learn',
            'scheduled_date' => now()->toDateString(),
            'start_time' => '18:00:00',
            'end_time' => '18:30:00',
            'status' => 'pending',
            'planned_minutes' => 30,
            'sort_order' => 1,
        ]);

        $validQuestionId = DB::table('questions')->insertGetId([
            'topic_id' => $topicId,
            'question_text' => 'A valid approved practice question?',
            'question_type' => 'multiple_choice',
            'created_by' => $this->student->id,
            'approved' => true,
            'points' => 1,
            'order_number' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        foreach ([
            ['option_text' => 'Correct', 'is_correct' => true],
            ['option_text' => 'Incorrect', 'is_correct' => false],
        ] as $option) {
            DB::table('question_options')->insert([
                'question_id' => $validQuestionId,
                'option_text' => $option['option_text'],
                'is_correct' => $option['is_correct'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $invalidQuestionId = DB::table('questions')->insertGetId([
            'topic_id' => $topicId,
            'question_text' => 'An unapproved question',
            'question_type' => 'multiple_choice',
            'created_by' => $this->student->id,
            'approved' => false,
            'points' => 1,
            'order_number' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        foreach ([
            ['option_text' => 'First correct', 'is_correct' => true],
            ['option_text' => 'Second correct', 'is_correct' => true],
        ] as $option) {
            DB::table('question_options')->insert([
                'question_id' => $invalidQuestionId,
                'option_text' => $option['option_text'],
                'is_correct' => $option['is_correct'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $ambiguousQuestionId = DB::table('questions')->insertGetId([
            'topic_id' => $topicId,
            'question_text' => 'An approved question with ambiguous correct answers',
            'question_type' => 'multiple_choice',
            'created_by' => $this->student->id,
            'approved' => true,
            'points' => 1,
            'order_number' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        foreach ([
            ['option_text' => 'First correct', 'is_correct' => true],
            ['option_text' => 'Second correct', 'is_correct' => true],
        ] as $option) {
            DB::table('question_options')->insert([
                'question_id' => $ambiguousQuestionId,
                'option_text' => $option['option_text'],
                'is_correct' => $option['is_correct'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/study-plan-tasks/'.$task->id.'/materials')
            ->assertOk()
            ->assertJsonPath('content_availability.usable_materials_count', 0)
            ->assertJsonPath('content_availability.approved_practice_questions_count', 1)
            ->assertJsonPath('content_availability.learn_available', false)
            ->assertJsonPath('content_availability.practice_available', true);
    }



    public function test_feasibility_reports_content_readiness_without_excluding_curriculum_targets(): void
    {
        $course = Course::create(['code' => 'READY1', 'name' => 'Readiness Course']);
        $chapterId = DB::table('chapters')->insertGetId([
            'course_id' => $course->id,
            'name' => 'Readiness Chapter',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $topicId = DB::table('topics')->insertGetId([
            'chapter_id' => $chapterId,
            'course_id' => $course->id,
            'topic_name' => 'Readiness Topic',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $plan = StudyPlan::factory()->create([
            'student_id' => $this->student->id,
            'department_id' => $this->department->id,
            'purpose' => 'exit_exam',
            'status' => 'active',
        ]);
        $target = $plan->targets()->create([
            'target_type' => 'topic',
            'topic_id' => $topicId,
        ]);
        StudyPlanTask::create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'title' => 'Study readiness topic',
            'task_type' => 'learn',
            'scheduled_date' => now()->toDateString(),
            'start_time' => '18:00:00',
            'end_time' => '18:30:00',
            'status' => 'pending',
            'planned_minutes' => 30,
            'sort_order' => 1,
        ]);

        $questionId = DB::table('questions')->insertGetId([
            'topic_id' => $topicId,
            'question_text' => 'A valid readiness question?',
            'question_type' => 'multiple_choice',
            'created_by' => $this->student->id,
            'approved' => true,
            'points' => 1,
            'order_number' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        foreach ([
            ['option_text' => 'Correct', 'is_correct' => true],
            ['option_text' => 'Incorrect', 'is_correct' => false],
        ] as $option) {
            DB::table('question_options')->insert([
                'question_id' => $questionId,
                'option_text' => $option['option_text'],
                'is_correct' => $option['is_correct'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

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
