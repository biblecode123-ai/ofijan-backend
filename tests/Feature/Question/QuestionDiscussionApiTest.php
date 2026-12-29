<?php

namespace Tests\Feature\Question;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamMode;
use App\Models\Question;
use App\Models\QuestionDiscussion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QuestionDiscussionApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    }

    private function roleId(string $slug): int
    {
        return (int) DB::table('roles')->where('slug', $slug)->value('id');
    }

    private function student(array $attributes = []): User
    {
        return User::factory()->create(array_merge(['role_id' => $this->roleId('student')], $attributes));
    }

    private function admin(): User
    {
        return User::factory()->create(['role_id' => $this->roleId('admin')]);
    }

    private function question(): Question
    {
        return Question::factory()->create([
            'question_text' => 'Which option correctly describes the concept?',
            'approved' => true,
        ]);
    }

    private function examWithQuestion(Question $question): int
    {
        $exam = Exam::factory()->create([
            'is_premium' => false,
            'audience' => 'public',
        ]);
        $exam->questions()->attach($question->id, [
            'order_number' => 1,
            'points' => 1,
        ]);

        return (int) $exam->id;
    }

    public function test_any_authenticated_student_can_read_and_contribute_without_an_exam_attempt(): void
    {
        $question = $this->question();
        $author = $this->student(['name' => 'Student One', 'avatar' => 'https://cdn.example/avatar.png']);
        $reader = $this->student(['name' => 'Student Two']);

        $this->actingAs($author, 'sanctum')
            ->getJson("/api/v1/questions/{$question->id}/discussions")
            ->assertOk();

        $this->actingAs($author, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/discussions", [
                'body' => 'I solved it by comparing the two definitions.',
                'category' => 'explanation',
            ])
            ->assertCreated()
            ->assertJsonPath('data.author.name', 'Student One')
            ->assertJsonPath('data.author.avatar', 'https://cdn.example/avatar.png')
            ->assertJsonPath('data.category', 'explanation');

        $discussion = QuestionDiscussion::query()->firstOrFail();

        $this->actingAs($reader, 'sanctum')
            ->getJson("/api/v1/questions/{$question->id}/discussions")
            ->assertOk()
            ->assertJsonPath('meta.sort', 'helpful')
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.id', $discussion->id)
            ->assertJsonPath('data.0.author.name', 'Student One');

        $this->actingAs($reader, 'sanctum')
            ->postJson("/api/v1/question-discussions/{$discussion->id}/helpful")
            ->assertOk()
            ->assertJsonPath('data.is_liked', true)
            ->assertJsonPath('data.helpful_count', 1);

        $this->actingAs($reader, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/discussions", [
                'body' => 'Can you explain the second step?',
                'parent_id' => $discussion->id,
                'category' => 'clarification',
            ])
            ->assertCreated()
            ->assertJsonPath('data.parent_id', $discussion->id);

        $this->actingAs($reader, 'sanctum')
            ->getJson("/api/v1/question-discussions/{$discussion->id}/replies")
            ->assertOk()
            ->assertJsonPath('meta.total', 1);
    }

    public function test_exam_feed_shows_all_questions_in_that_exam_but_never_other_exams(): void
    {
        $questionOne = $this->question();
        $questionTwo = $this->question();
        $outsideQuestion = $this->question();
        $exam = Exam::factory()->create(['is_premium' => false, 'audience' => 'public']);
        $exam->questions()->attach($questionOne->id, ['order_number' => 1, 'points' => 1]);
        $exam->questions()->attach($questionTwo->id, ['order_number' => 2, 'points' => 1]);
        $otherExamId = $this->examWithQuestion($outsideQuestion);
        $student = $this->student();

        $this->actingAs($student, 'sanctum')->postJson("/api/v1/questions/{$questionOne->id}/discussions", ['body' => 'Comment on first question'])->assertCreated();
        $this->actingAs($student, 'sanctum')->postJson("/api/v1/questions/{$questionTwo->id}/discussions", ['body' => 'Comment on second question'])->assertCreated();
        $this->actingAs($student, 'sanctum')->postJson("/api/v1/questions/{$outsideQuestion->id}/discussions", ['body' => 'Comment from another exam'])->assertCreated();

        $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$exam->id}/discussions")
            ->assertOk()
            ->assertJsonPath('meta.total_comments', 2)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment(['question_id' => $questionOne->id, 'question_number' => 1])
            ->assertJsonFragment(['question_id' => $questionTwo->id, 'question_number' => 2])
            ->assertJsonMissing(['question_id' => $outsideQuestion->id]);

        $this->assertNotSame((int) $exam->id, $otherExamId);
    }

    public function test_guests_and_non_student_roles_cannot_use_student_discussion_routes(): void
    {
        $question = $this->question();

        $this->getJson("/api/v1/questions/{$question->id}/discussions")->assertUnauthorized();

        $this->actingAs($this->admin(), 'sanctum')
            ->getJson("/api/v1/questions/{$question->id}/discussions")
            ->assertForbidden();
    }

    public function test_students_cannot_edit_or_delete_another_students_discussion(): void
    {
        $question = $this->question();
        $author = $this->student();
        $other = $this->student();

        $this->actingAs($author, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/discussions", ['body' => 'Original explanation'])
            ->assertCreated();
        $discussion = QuestionDiscussion::query()->firstOrFail();

        $this->actingAs($other, 'sanctum')
            ->patchJson("/api/v1/question-discussions/{$discussion->id}", ['body' => 'Hijacked explanation'])
            ->assertForbidden();

        $this->actingAs($other, 'sanctum')
            ->deleteJson("/api/v1/question-discussions/{$discussion->id}")
            ->assertForbidden();

        $this->assertSame('Original explanation', $discussion->fresh()->body);
    }

    public function test_active_test_attempt_does_not_block_discussions(): void
    {
        $question = $this->question();
        $student = $this->student();
        $otherStudent = $this->student();
        $examId = $this->examWithQuestion($question);
        $mode = ExamMode::firstOrCreate(
            ['name' => 'test'],
            ['description' => 'Test mode']
        );

        ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'exam_id' => $examId,
            'exam_mode_id' => $mode->id,
            'mode' => 'test',
            'status' => 'started',
            'attempt_status' => 'active',
            'start_time' => now(),
            'end_time' => null,
            'completed_at' => null,
        ]);

        $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/questions/{$question->id}/discussions")
            ->assertOk();

        $created = $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/discussions", [
                'body' => 'I can discuss this question before finishing the exam.',
            ])
            ->assertCreated()
            ->assertJsonPath('data.question_id', $question->id);

        $discussionId = (int) $created->json('data.id');

        $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$examId}/discussions")
            ->assertOk()
            ->assertJsonPath('meta.total_comments', 1);

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/discussions", [
                'body' => 'A reply while the exam is still active.',
                'parent_id' => $discussionId,
            ])
            ->assertCreated()
            ->assertJsonPath('data.parent_id', $discussionId);

        $this->actingAs($otherStudent, 'sanctum')
            ->postJson("/api/v1/question-discussions/{$discussionId}/helpful")
            ->assertOk()
            ->assertJsonPath('data.is_liked', true);
    }

    public function test_legacy_study_attempt_with_test_default_does_not_lock_discussions(): void
    {
        $question = $this->question();
        $student = $this->student();
        $examId = $this->examWithQuestion($question);
        $studyMode = ExamMode::firstOrCreate(
            ['name' => 'study'],
            ['description' => 'Study mode']
        );

        // Regression: older attempt rows could retain mode='test' from the
        // database default while exam_mode_id correctly identified Study.
        $attempt = ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'exam_id' => $examId,
            'exam_mode_id' => $studyMode->id,
            'mode' => 'test',
            'status' => 'started',
            'attempt_status' => 'active',
            'start_time' => now(),
            'end_time' => null,
            'completed_at' => null,
        ]);


        $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/questions/{$question->id}/discussions")
            ->assertOk();

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/discussions", [
                'body' => 'Study discussions should remain available.',
            ])
            ->assertCreated();
    }

    public function test_student_cannot_like_own_discussion_or_set_moderator_flags(): void
    {
        $question = $this->question();
        $student = $this->student();

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/discussions", ['body' => 'My explanation'])
            ->assertCreated();

        $discussion = QuestionDiscussion::query()->firstOrFail();

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/question-discussions/{$discussion->id}/helpful")
            ->assertStatus(422);

        $this->assertFalse($discussion->fresh()->is_pinned);
        $this->assertFalse($discussion->fresh()->is_official_answer);
    }

    public function test_admin_can_moderate_but_students_cannot_access_admin_discussion_api(): void
    {
        $question = $this->question();
        $student = $this->student();

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/discussions", ['body' => 'Please review this explanation'])
            ->assertCreated();
        $discussion = QuestionDiscussion::query()->firstOrFail();

        $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/admin/question-discussions')
            ->assertForbidden();

        $this->actingAs($this->admin(), 'sanctum')
            ->patchJson("/api/v1/admin/question-discussions/{$discussion->id}", [
                'is_pinned' => true,
                'is_official_answer' => true,
            ])
            ->assertOk()
            ->assertJsonPath('data.is_pinned', true)
            ->assertJsonPath('data.is_official_answer', true);

        $this->assertDatabaseHas('question_discussions', [
            'id' => $discussion->id,
            'is_pinned' => 1,
            'is_official_answer' => 1,
        ]);
    }
}
