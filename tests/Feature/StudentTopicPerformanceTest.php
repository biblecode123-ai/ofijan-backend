<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\StudentAnswer;
use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Models\StudyQuiz;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTopicPerformanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    }

    public function test_submitting_quiz_updates_topic_performance()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $topic1 = Topic::factory()->create();
        $topic2 = Topic::factory()->create();

        $plan = StudyPlan::factory()->create(['student_id' => $student->id]);
        $task = StudyPlanTask::factory()->create([
            'study_plan_id' => $plan->id,
            'status' => 'pending',
        ]);

        $quiz = StudyQuiz::create([
            'study_plan_task_id' => $task->id,
            'student_id' => $student->id,
            'size' => 3,
            'status' => 'pending',
        ]);

        // Questions for topic 1
        $q1 = Question::factory()->create(['topic_id' => $topic1->id, 'approved' => true]);
        $q1Correct = QuestionOption::factory()->create(['question_id' => $q1->id, 'is_correct' => true]);
        
        $q2 = Question::factory()->create(['topic_id' => $topic1->id, 'approved' => true]);
        $q2Correct = QuestionOption::factory()->create(['question_id' => $q2->id, 'is_correct' => true]);

        // Question for topic 2
        $q3 = Question::factory()->create(['topic_id' => $topic2->id, 'approved' => true]);
        $q3Correct = QuestionOption::factory()->create(['question_id' => $q3->id, 'is_correct' => true]);

        $answers = [
            ['question_id' => $q1->id, 'selected_option_id' => $q1Correct->id], // Topic 1: Correct
            ['question_id' => $q2->id, 'selected_option_id' => null], // Topic 1: Wrong
            ['question_id' => $q3->id, 'selected_option_id' => $q3Correct->id], // Topic 2: Correct
        ];

        $response = $this->actingAs($student, 'sanctum')->postJson("/api/study-quizzes/{$quiz->id}/submit", [
            'answers' => $answers
        ]);

        $response->assertStatus(200);

        // Assert performance for Topic 1
        $this->assertDatabaseHas('student_topic_performance', [
            'student_id' => $student->id,
            'topic_id' => $topic1->id,
            'total_questions' => 2,
            'correct_answers' => 1,
            'wrong_answers' => 1,
            'mastery_score' => 50.00,
        ]);

        // Assert performance for Topic 2
        $this->assertDatabaseHas('student_topic_performance', [
            'student_id' => $student->id,
            'topic_id' => $topic2->id,
            'total_questions' => 1,
            'correct_answers' => 1,
            'wrong_answers' => 0,
            'mastery_score' => 100.00,
        ]);
    }

    public function test_can_fetch_performance_overview_and_topics()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $topic = Topic::factory()->create(['topic_name' => 'Math']);
        $attempt = ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'status' => 'completed',
        ]);

        $questions = collect(range(1, 3))->map(fn () => Question::factory()->create([
            'topic_id' => $topic->id,
            'approved' => true,
        ]));

        StudentAnswer::create([
            'attempt_id' => $attempt->id,
            'question_id' => $questions[0]->id,
            'selected_option' => 'A',
            'is_correct' => true,
            'answered_at' => now(),
        ]);
        StudentAnswer::create([
            'attempt_id' => $attempt->id,
            'question_id' => $questions[1]->id,
            'selected_option' => 'B',
            'is_correct' => true,
            'answered_at' => now(),
        ]);
        StudentAnswer::create([
            'attempt_id' => $attempt->id,
            'question_id' => $questions[2]->id,
            'selected_option' => 'C',
            'is_correct' => false,
            'answered_at' => now(),
        ]);

        $responseOverview = $this->actingAs($student, 'sanctum')->getJson('/api/student/performance');
        $responseOverview->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'total_questions' => 3,
                    'correct_answers' => 2,
                    'wrong_answers' => 1,
                    'mastery_score' => 66.7,
                ]
            ]);

        // The legacy path and the v1 path must report the same data.
        $v1Overview = $this->actingAs($student, 'sanctum')->getJson('/api/v1/student/performance');
        $v1Overview->assertOk()
            ->assertJsonPath('data.overall_performance.total_questions_attempted', 3)
            ->assertJsonPath('data.overall_performance.correct_answers', 2)
            ->assertJsonPath('data.overall_performance.wrong_answers', 1);

        $responseTopics = $this->actingAs($student, 'sanctum')->getJson('/api/student/performance/topics');
        $responseTopics->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => [
                        'topic_id',
                        'total_questions',
                        'correct_answers',
                        'wrong_answers',
                        'mastery_score',
                        'topic' => [
                            'id',
                            'topic_name'
                        ]
                    ]
                ]
            ])
            ->assertJsonPath('data.0.topic_id', $topic->id)
            ->assertJsonPath('data.0.total_questions', 3)
            ->assertJsonPath('data.0.correct_answers', 2)
            ->assertJsonPath('data.0.topic.topic_name', 'Math');
    }

}
