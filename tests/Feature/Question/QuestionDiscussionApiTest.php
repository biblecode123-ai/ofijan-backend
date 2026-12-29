<?php

namespace Tests\Feature\Question;

use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionDiscussion;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QuestionDiscussionApiTest extends TestCase
{
    use RefreshDatabase;

    public function refreshDatabase(): void
    {
        if (env('BI_SKIP_MIGRATE')) {
            $database = $this->app->make('db');
            $database->connection()->beginTransaction();
            $this->beforeApplicationDestroyed(function () use ($database) {
                $database->connection()->rollBack();
            });
            return;
        }

        try {
            $this->beforeRefreshingDatabase();
            $this->usingInMemoryDatabase()
                ? $this->refreshInMemoryDatabase()
                : $this->refreshTestDatabase();
            $this->afterRefreshingDatabase();
        } catch (QueryException) {
            $this->markTestSkipped('Migrations not compatible with ' . DB::getDriverName() . ' — requires MySQL');
        } catch (\BadMethodCallException) {
            $this->markTestSkipped('SQLite cannot drop foreign keys during migrations — requires MySQL');
        }
    }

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
        $creator = $this->admin();
        $id = DB::table('questions')->insertGetId([
            'question_text' => 'Which option correctly describes the concept?',
            'question_type' => 'multiple_choice',
            'created_by' => $creator->id,
            'approved' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return Question::query()->findOrFail($id);
    }

    private function examWithQuestion(Question $question): int
    {
        $creator = $this->admin();
        $categoryId = DB::table('exam_categories')->insertGetId([
            'name' => 'Discussion Test Category',
            'slug' => 'discussion-test-' . uniqid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $examId = DB::table('exams')->insertGetId([
            'exam_title' => 'Discussion Test Exam',
            'category_id' => $categoryId,
            'total_time' => 60,
            'passing_percentage' => 50,
            'is_active' => 1,
            'audience' => 'public',
            'created_by' => $creator->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('exam_questions')->insert([
            'exam_id' => $examId,
            'question_id' => $question->id,
            'order_number' => 1,
            'points' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return (int) $examId;
    }

    public function test_any_authenticated_student_can_read_and_contribute_without_an_exam_attempt(): void
    {
        $question = $this->question();
        $author = $this->student(['name' => 'Student One', 'avatar' => 'https://cdn.example/avatar.png']);
        $reader = $this->student(['name' => 'Student Two']);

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

    public function test_active_test_attempt_locks_discussions_until_attempt_is_completed(): void
    {
        $question = $this->question();
        $student = $this->student();
        $examId = $this->examWithQuestion($question);
        $modeId = DB::table('exam_modes')->where('name', 'test')->value('id');
        if (! $modeId) {
            $modeId = DB::table('exam_modes')->insertGetId([
                'name' => 'test',
                'description' => 'Test mode',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $attempt = ExamAttempt::create([
            'user_id' => $student->id,
            'exam_id' => $examId,
            'exam_mode_id' => $modeId,
            'status' => 'started',
            'start_time' => now(),
        ]);

        $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/questions/{$question->id}/discussions")
            ->assertStatus(423)
            ->assertJsonPath('code', 'DISCUSSIONS_LOCKED_DURING_TEST');

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/discussions", ['body' => 'This must be blocked'])
            ->assertStatus(423);

        $attempt->update(['status' => 'completed', 'completed_at' => now()]);

        $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/questions/{$question->id}/discussions")
            ->assertOk();

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/questions/{$question->id}/discussions", ['body' => 'Now the discussion is unlocked'])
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
