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
}
