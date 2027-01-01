<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\StudyPlan;
use App\Models\StudyPlanTarget;
use App\Models\StudyPlanTask;
use App\Models\StudyQuiz;
use App\Models\SubTopic;
use App\Models\Topic;
use App\Models\User;
use App\Services\StudentLearningInsightsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudyQuizApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    }

    public function test_can_generate_quiz_from_task_target()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $plan = StudyPlan::factory()->create(['student_id' => $student->id]);
        $topic = \App\Models\Topic::factory()->create();
        $target = StudyPlanTarget::factory()->create([
            'study_plan_id' => $plan->id,
            'target_type' => 'topic',
            'course_id' => null,
            'topic_id' => $topic->id,
        ]);

        $task = StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'study_plan_target_id' => $target->id,
            'status' => 'pending',
        ]);

        // Create some matching questions.
        // NOTE: questions anchor on topic_id/sub_topic_id only — the
        // course_id/chapter_id columns were removed from the questions table.
        for ($i = 0; $i < 6; $i++) {
            $q = Question::factory()->create([
                'topic_id' => $topic->id,
                'approved' => true,
            ]);
            QuestionOption::factory()->create([
                'question_id' => $q->id,
                'is_correct' => true,
                'option_label' => 'A',
            ]);
            QuestionOption::factory()->count(3)->create([
                'question_id' => $q->id,
                'is_correct' => false,
            ]);
        }

        $response = $this->actingAs($student, 'sanctum')->postJson("/api/study-plan-tasks/{$task->id}/generate-quiz", [
            'size' => 5
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'quiz' => ['id', 'size', 'status'],
                         'questions'
                     ]
                 ]);

        $this->assertCount(5, $response->json('data.questions'));
        $generatedQuiz = StudyQuiz::findOrFail($response->json('data.quiz.id'));
        $this->assertCount(5, $generatedQuiz->question_ids);
        $response->assertJsonMissingPath('data.questions.0.options.0.is_correct');
        $response->assertJsonMissingPath('data.questions.0.options.0.answer');
    }

    public function test_study_quiz_prioritizes_the_weakest_measured_bloom_level_for_its_course(): void
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $course = \\App\\Models\\Course::factory()->create();
        $chapter = \\App\\Models\\Chapter::factory()->create(['course_id' => $course->id]);
        $topic = Topic::factory()->create(['chapter_id' => $chapter->id]);
        $plan = StudyPlan::factory()->create([
            'student_id' => $student->id,
            'purpose' => 'exit_exam',
        ]);
        $target = StudyPlanTarget::factory()->create([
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
            'status' => 'pending',
        ]);

        $analysisQuestions = collect();
        foreach (['analysis', 'analysis', 'analysis', 'analysis', 'analysis', 'remembering', 'remembering'] as $level) {
            $question = Question::factory()->create([
                'topic_id' => $topic->id,
                'bloom_level' => $level,
                'approved' => true,
            ]);
            QuestionOption::factory()->create(['question_id' => $question->id, 'is_correct' => true]);
            QuestionOption::factory()->count(3)->create(['question_id' => $question->id, 'is_correct' => false]);
            if ($level === 'analysis') {
                $analysisQuestions->push($question->id);
            }
        }

        $insights = \\Mockery::mock(StudentLearningInsightsService::class);
        $insights->shouldReceive('getStudyPlanAdaptiveEvidence')
            ->once()
            ->with((int) $student->id, (int) $plan->id)
            ->andReturn([
                'available' => true,
                'bloom' => [
                    'by_course' => [[
                        'course_id' => $course->id,
                        'levels' => [
                            ['level' => 'analyze', 'attempted_questions' => 12, 'accuracy_percentage' => 40.0, 'sample_status' => 'sufficient_data'],
                            ['level' => 'remember', 'attempted_questions' => 12, 'accuracy_percentage' => 90.0, 'sample_status' => 'sufficient_data'],
                        ],
                    ]],
                ],
            ]);
        $this->app->instance(StudentLearningInsightsService::class, $insights);

        $response = $this->actingAs($student, 'sanctum')->postJson(
            "/api/study-plan-tasks/{$task->id}/generate-quiz",
            ['size' => 5]
        );

        $response->assertCreated()
            ->assertJsonPath('data.selection.bloom_focus', 'analyze')
            ->assertJsonPath('data.selection.bloom_focus_accuracy', 40)
            ->assertJsonPath('data.selection.bloom_focus_questions', 5);

        $selectedIds = collect($response->json('data.questions'))->pluck('id')->all();
        $this->assertCount(5, $selectedIds);
        $this->assertEqualsCanonicalizing($analysisQuestions->all(), $selectedIds);
    }

    public function test_topic_quiz_includes_questions_mapped_only_to_child_subtopics()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $plan = StudyPlan::factory()->create(['student_id' => $student->id]);
        $topic = Topic::factory()->create();
        $subTopic = SubTopic::create([
            'topic_id' => $topic->id,
            'name' => 'Child subtopic',
            'is_active' => true,
        ]);
        $target = StudyPlanTarget::factory()->create([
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
            'status' => 'pending',
        ]);

        $question = Question::factory()->create([
            'topic_id' => null,
            'sub_topic_id' => $subTopic->id,
            'approved' => true,
        ]);
        QuestionOption::factory()->create([
            'question_id' => $question->id,
            'is_correct' => true,
        ]);
        QuestionOption::factory()->count(3)->create([
            'question_id' => $question->id,
            'is_correct' => false,
        ]);

        $response = $this->actingAs($student, 'sanctum')->postJson(
            "/api/study-plan-tasks/{$task->id}/generate-quiz",
            ['size' => 5]
        );

        $response->assertStatus(201);
        $this->assertSame(
            [$question->id],
            collect($response->json('data.questions'))->pluck('id')->all()
        );
    }

    public function test_can_submit_quiz_and_calculate_score()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $plan = StudyPlan::factory()->create(['student_id' => $student->id]);
        $task = StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'status' => 'pending',
        ]);

        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 2,
            'status' => 'pending',
        ]);

        $q1 = Question::factory()->create(['approved' => true]);
        $q1Correct = QuestionOption::factory()->create(['question_id' => $q1->id, 'is_correct' => true]);
        $q1Wrong = QuestionOption::factory()->create(['question_id' => $q1->id, 'is_correct' => false]);

        $q2 = Question::factory()->create(['approved' => true]);
        $q2Correct = QuestionOption::factory()->create(['question_id' => $q2->id, 'is_correct' => true]);
        $q2Wrong = QuestionOption::factory()->create(['question_id' => $q2->id, 'is_correct' => false]);
        $quiz->update(['question_ids' => [$q1->id, $q2->id]]);

        $answers = [
            ['question_id' => $q1->id, 'selected_option_id' => $q1Correct->id], // correct
            ['question_id' => $q2->id, 'selected_option_id' => $q2Wrong->id], // wrong
        ];

        $response = $this->actingAs($student, 'sanctum')->postJson("/api/study-quizzes/{$quiz->id}/submit", [
            'answers' => $answers
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data' => [
                         'score' => 1,
                         'total' => 2,
                     ]
                 ]);

        $this->assertDatabaseHas('study_quizzes', [
            'id' => $quiz->id,
            'score' => 1,
            'status' => 'completed',
        ]);

        $this->assertDatabaseHas('study_quiz_answers', [
            'study_quiz_id' => $quiz->id,
            'question_id' => $q1->id,
            'is_correct' => 1,
        ]);
        
        $this->assertDatabaseHas('study_plan_tasks', [
            'id' => $task->id,
            'status' => 'completed',
        ]);

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/study-quizzes/{$quiz->id}/submit", ['answers' => $answers])
            ->assertStatus(409);

        $this->assertDatabaseCount('study_quiz_answers', 2);
    }

    public function test_legacy_pending_quiz_can_be_submitted_after_curriculum_verification()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $plan = StudyPlan::factory()->create(['student_id' => $student->id]);
        $topic = Topic::factory()->create();
        $target = StudyPlanTarget::factory()->create([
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
            'status' => 'pending',
        ]);
        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 1,
            'question_ids' => null,
            'status' => 'pending',
        ]);

        $question = Question::factory()->create([
            'topic_id' => $topic->id,
            'approved' => true,
        ]);
        $correctOption = QuestionOption::factory()->create([
            'question_id' => $question->id,
            'is_correct' => true,
        ]);
        QuestionOption::factory()->count(3)->create([
            'question_id' => $question->id,
            'is_correct' => false,
        ]);

        $response = $this->actingAs($student, 'sanctum')->postJson(
            "/api/study-quizzes/{$quiz->id}/submit",
            [
                'answers' => [
                    ['question_id' => $question->id, 'selected_option_id' => $correctOption->id],
                ],
            ]
        );

        $response->assertStatus(200)->assertJsonPath('data.score', 1);
        $this->assertDatabaseHas('study_quizzes', [
            'id' => $quiz->id,
            'status' => 'completed',
        ]);
        $this->assertSame([$question->id], $quiz->fresh()->question_ids);
    }

    public function test_rejects_questions_not_assigned_to_the_quiz()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $plan = StudyPlan::factory()->create(['student_id' => $student->id]);
        $task = StudyPlanTask::factory()->create(['study_plan_id' => $plan->id]);
        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 1,
            'question_ids' => [],
            'status' => 'pending',
        ]);

        $assigned = Question::factory()->create(['approved' => true]);
        $unassigned = Question::factory()->create(['approved' => true]);
        QuestionOption::factory()->create(['question_id' => $assigned->id, 'is_correct' => true]);
        $unassignedOption = QuestionOption::factory()->create(['question_id' => $unassigned->id, 'is_correct' => true]);
        $quiz->update(['question_ids' => [$assigned->id]]);

        $response = $this->actingAs($student, 'sanctum')->postJson("/api/study-quizzes/{$quiz->id}/submit", [
            'answers' => [
                ['question_id' => $unassigned->id, 'selected_option_id' => $unassignedOption->id],
            ],
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('study_quiz_answers', 0);
        $this->assertDatabaseHas('study_quizzes', ['id' => $quiz->id, 'status' => 'pending']);
    }

    public function test_rejects_an_option_that_belongs_to_a_different_question()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $plan = StudyPlan::factory()->create(['student_id' => $student->id]);
        $task = StudyPlanTask::factory()->create(['study_plan_id' => $plan->id]);
        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 1,
            'status' => 'pending',
        ]);

        $question = Question::factory()->create(['approved' => true]);
        $otherQuestion = Question::factory()->create(['approved' => true]);
        $foreignOption = QuestionOption::factory()->create([
            'question_id' => $otherQuestion->id,
            'is_correct' => true,
        ]);
        $quiz->update(['question_ids' => [$question->id]]);

        $response = $this->actingAs($student, 'sanctum')->postJson("/api/study-quizzes/{$quiz->id}/submit", [
            'answers' => [
                ['question_id' => $question->id, 'selected_option_id' => $foreignOption->id],
            ],
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('study_quiz_answers', 0);
        $this->assertDatabaseHas('study_quizzes', ['id' => $quiz->id, 'status' => 'pending']);
    }

    public function test_can_get_quiz_result()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $plan = StudyPlan::factory()->create(['student_id' => $student->id]);
        $task = StudyPlanTask::factory()->create(['study_plan_id' => $plan->id]);
        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 1,
            'score' => 1,
            'status' => 'completed',
        ]);

        $q1 = Question::factory()->create(['approved' => true]);
        $q1Correct = QuestionOption::factory()->create(['question_id' => $q1->id, 'is_correct' => true]);

        \App\Models\StudyQuizAnswer::create([
            'study_quiz_id' => $quiz->id,
            'question_id' => $q1->id,
            'selected_option_id' => $q1Correct->id,
            'is_correct' => true,
        ]);

        $response = $this->actingAs($student, 'sanctum')->getJson("/api/study-quizzes/{$quiz->id}/result");

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'quiz' => ['id', 'score', 'total', 'percentage'],
                         'details' => [
                             '*' => ['question_id', 'is_correct', 'correct_option_id', 'options']
                         ]
                     ]
                 ]);
    }

    public function test_student_cannot_submit_or_read_another_students_quiz(): void
    {
        $owner = User::factory()->create();
        $otherStudent = User::factory()->create();
        $plan = StudyPlan::factory()->create(['student_id' => $owner->id]);
        $task = StudyPlanTask::factory()->create(['study_plan_id' => $plan->id]);
        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $owner->id,
            'size' => 1,
            'question_ids' => [],
            'status' => 'completed',
            'score' => 1,
        ]);

        $this->actingAs($otherStudent, 'sanctum')
            ->postJson("/api/study-quizzes/{$quiz->id}/submit", [
                'answers' => [['question_id' => 1, 'selected_option_id' => 1]],
            ])->assertForbidden();

        $this->actingAs($otherStudent, 'sanctum')
            ->getJson("/api/study-quizzes/{$quiz->id}/result")
            ->assertForbidden();
    }

    public function test_quiz_cannot_be_submitted_or_read_when_its_task_belongs_to_another_student(): void
    {
        $taskOwner = User::factory()->create();
        $quizOwner = User::factory()->create();
        $plan = StudyPlan::factory()->create(['student_id' => $taskOwner->id]);
        $task = StudyPlanTask::factory()->create(['study_plan_id' => $plan->id]);
        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $quizOwner->id,
            'size' => 1,
            'question_ids' => [],
            'status' => 'completed',
            'score' => 1,
        ]);

        $this->actingAs($quizOwner, 'sanctum')
            ->postJson("/api/study-quizzes/{$quiz->id}/submit", [
                'answers' => [['question_id' => 1, 'selected_option_id' => 1]],
            ])->assertStatus(409);

        $this->actingAs($quizOwner, 'sanctum')
            ->getJson("/api/study-quizzes/{$quiz->id}/result")
            ->assertStatus(409);
    }

    public function test_question_revoked_after_quiz_generation_cannot_be_scored(): void
    {
        $student = User::factory()->create();
        $plan = StudyPlan::factory()->create(['student_id' => $student->id]);
        $task = StudyPlanTask::factory()->create(['study_plan_id' => $plan->id]);
        $question = Question::factory()->create(['approved' => true]);
        $correctOption = QuestionOption::factory()->create([
            'question_id' => $question->id,
            'is_correct' => true,
        ]);
        QuestionOption::factory()->create([
            'question_id' => $question->id,
            'is_correct' => false,
        ]);
        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 1,
            'question_ids' => [$question->id],
            'status' => 'pending',
        ]);

        $question->update(['approved' => false]);

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/study-quizzes/{$quiz->id}/submit", [
                'answers' => [['question_id' => $question->id, 'selected_option_id' => $correctOption->id]],
            ])->assertStatus(409);

        $this->assertDatabaseCount('study_quiz_answers', 0);
        $this->assertDatabaseHas('study_quizzes', ['id' => $quiz->id, 'status' => 'pending']);
    }

    public function test_blank_answer_is_recorded_as_incorrect_instead_of_rejecting_the_submission(): void
    {
        $student = User::factory()->create();
        $plan = StudyPlan::factory()->create(['student_id' => $student->id]);
        $task = StudyPlanTask::factory()->create(['study_plan_id' => $plan->id]);
        $question = Question::factory()->create(['approved' => true]);
        QuestionOption::factory()->create(['question_id' => $question->id, 'is_correct' => true]);
        QuestionOption::factory()->create(['question_id' => $question->id, 'is_correct' => false]);
        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 1,
            'question_ids' => [$question->id],
            'status' => 'pending',
        ]);

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/study-quizzes/{$quiz->id}/submit", [
                'answers' => [['question_id' => $question->id, 'selected_option_id' => null]],
            ])->assertOk()->assertJsonPath('data.score', 0);

        $this->assertDatabaseHas('study_quiz_answers', [
            'study_quiz_id' => $quiz->id,
            'question_id' => $question->id,
            'selected_option_id' => null,
            'is_correct' => 0,
        ]);
    }


    public function test_student_cannot_generate_a_quiz_from_another_students_task(): void
    {
        $owner = User::factory()->create();
        $otherStudent = User::factory()->create();
        $plan = StudyPlan::factory()->create(['student_id' => $owner->id]);
        $task = StudyPlanTask::factory()->create(['study_plan_id' => $plan->id]);

        $this->actingAs($otherStudent, 'sanctum')
            ->postJson("/api/study-plan-tasks/{$task->id}/generate-quiz", ['size' => 5])
            ->assertForbidden();

        $this->assertDatabaseCount('study_quizzes', 0);
    }

}
