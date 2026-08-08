<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\ExamQuestion;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuizEngine\League;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\QuizQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

/**
 * Admin completion endpoints: league CRUD (open-ended tiers) and quiz
 * get/update (draft-only editing). (MySQL, transactional rollback —
 * mirrors QuizEngineDesignV2Test.)
 */
class QuizEngineAdminCompletionTest extends BaseTestCase
{
    use \Tests\CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        parent::tearDown();
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    private function makeAdmin(): User
    {
        return User::factory()->admin()->create();
    }

    private function makeStudent(): User
    {
        return User::factory()->student()->create();
    }

    private function makeQuestion(): int
    {
        $question = Question::create([
            'question_text' => 'Completion Question ' . uniqid(),
            'question_type' => 'multiple_choice',
            'created_by' => $this->makeAdmin()->id,
            'approved' => true,
        ]);

        QuestionOption::create(['question_id' => $question->id, 'option_text' => 'Wrong', 'is_correct' => false]);
        QuestionOption::create(['question_id' => $question->id, 'option_text' => 'Right', 'is_correct' => true]);

        return $question->id;
    }

    private function makeExamWithPivot(array $pointsByQuestion): Exam
    {
        $category = ExamCategory::create([
            'name' => 'Cat ' . uniqid(),
            'slug' => 'cat-' . uniqid(),
        ]);
        $exam = Exam::create([
            'exam_title' => 'Completion Exam ' . uniqid(),
            'category_id' => $category->id,
            'created_by' => $this->makeAdmin()->id,
        ]);

        foreach (array_values($pointsByQuestion) as $order => $points) {
            $questionId = array_keys($pointsByQuestion)[$order];
            ExamQuestion::create([
                'exam_id' => $exam->id,
                'question_id' => $questionId,
                'order_number' => $order + 1,
                'points' => $points,
            ]);
        }

        return $exam;
    }

    private function makeDraftQuiz(Exam $exam, ?League $league = null): Quiz
    {
        $quiz = Quiz::create([
            'title' => 'Completion Quiz ' . uniqid(),
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => 30,
            'created_by' => $this->makeAdmin()->id,
            'league_id' => $league?->id,
            'source_exam_id' => $exam->id,
        ]);

        foreach (ExamQuestion::where('exam_id', $exam->id)->orderBy('order_number')->get() as $i => $eq) {
            QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question_id' => $eq->question_id,
                'position' => $eq->order_number ?? $i,
                'points' => $eq->points ?? 1,
            ]);
        }

        return $quiz;
    }

    // ------------------------------------------------------------------
    // Admin league CRUD
    // ------------------------------------------------------------------

    public function test_league_crud_full_cycle()
    {
        $admin = $this->makeAdmin();

        // Store — arbitrary league names must be supported.
        $store = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/quiz-engine/admin/leagues', [
            'name' => 'Football Fan League',
            'slug' => 'football-fan',
            'tier_order' => 5,
            'min_xp' => 500,
            'icon' => '⚽',
        ]);
        $store->assertStatus(201)->assertJsonPath('success', true);
        $leagueId = $store->json('data.id');

        // Index lists it ordered by tier.
        $index = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/quiz-engine/admin/leagues');
        $index->assertStatus(200)->assertJsonPath('data.0.name', 'Football Fan League');

        // Update.
        $update = $this->actingAs($admin, 'sanctum')->putJson("/api/v1/quiz-engine/admin/leagues/{$leagueId}", [
            'min_xp' => 750,
        ]);
        $update->assertStatus(200)->assertJsonPath('data.min_xp', 750);

        // Destroy succeeds when no quiz references the league.
        $destroy = $this->actingAs($admin, 'sanctum')->deleteJson("/api/v1/quiz-engine/admin/leagues/{$leagueId}");
        $destroy->assertStatus(200);
        $this->assertNull(League::find($leagueId));
    }

    public function test_league_store_validates_unique_slug()
    {
        $admin = $this->makeAdmin();
        League::create(['name' => 'Science', 'slug' => 'science', 'tier_order' => 1, 'min_xp' => 0]);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/quiz-engine/admin/leagues', [
            'name' => 'Science Dupe',
            'slug' => 'science',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['slug']]);
    }

    public function test_league_slug_normalized_before_uniqueness_check()
    {
        $admin = $this->makeAdmin();
        // Existing league whose slug is the normalized form.
        League::create(['name' => 'Football Fan', 'slug' => 'football-fan', 'tier_order' => 1, 'min_xp' => 0]);

        // Raw 'Football Fan' would pass a pre-normalization unique check but
        // collides once normalized — must be rejected, not 500 / duplicated.
        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/quiz-engine/admin/leagues', [
            'name' => 'Football Fan Dupe',
            'slug' => 'Football Fan',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['slug']]);
        $this->assertSame(1, League::where('slug', 'football-fan')->count(), 'No duplicate slug may be stored.');
    }

    public function test_league_destroy_blocked_when_quiz_references_it()
    {
        $admin = $this->makeAdmin();
        $league = League::create(['name' => 'Science', 'slug' => 'science', 'tier_order' => 1, 'min_xp' => 0]);
        $q1 = $this->makeQuestion();
        $quiz = $this->makeDraftQuiz($this->makeExamWithPivot([$q1 => 5]), $league);

        $this->assertEquals($league->id, $quiz->league_id);

        $response = $this->actingAs($admin, 'sanctum')->deleteJson("/api/v1/quiz-engine/admin/leagues/{$league->id}");

        $response->assertStatus(422)
            ->assertJsonPath('message', 'LEAGUE_HAS_QUIZZES');
        $this->assertNotNull(League::find($league->id), 'League must survive when quizzes reference it.');
    }

    public function test_league_crud_requires_admin_role()
    {
        $student = $this->makeStudent();

        $this->actingAs($student, 'sanctum')->getJson('/api/v1/quiz-engine/admin/leagues')->assertStatus(403);
        $this->actingAs($student, 'sanctum')->postJson('/api/v1/quiz-engine/admin/leagues', [
            'name' => 'Nope', 'slug' => 'nope',
        ])->assertStatus(403);
    }

    // ------------------------------------------------------------------
    // Admin quiz get / update
    // ------------------------------------------------------------------

    public function test_quiz_show_returns_full_configuration()
    {
        $admin = $this->makeAdmin();
        $league = League::create(['name' => 'Science', 'slug' => 'science', 'tier_order' => 1, 'min_xp' => 0]);
        $q1 = $this->makeQuestion();
        $q2 = $this->makeQuestion();
        $exam = $this->makeExamWithPivot([$q1 => 5, $q2 => 10]);
        $quiz = $this->makeDraftQuiz($exam, $league);

        $response = $this->actingAs($admin, 'sanctum')->getJson("/api/v1/quiz-engine/admin/quizzes/{$quiz->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $quiz->id)
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.league.slug', 'science')
            ->assertJsonPath('data.source_exam_id', $exam->id)
            ->assertJsonPath('data.attempts_count', 0)
            ->assertJsonCount(2, 'data.questions');
        $this->assertSame(5, $response->json('data.questions.0.points'));
        $this->assertSame(10, $response->json('data.questions.1.points'));
    }

    public function test_quiz_update_edits_draft_configuration()
    {
        $admin = $this->makeAdmin();
        $league = League::create(['name' => 'Science', 'slug' => 'science', 'tier_order' => 1, 'min_xp' => 0]);
        $football = League::create(['name' => 'Football Fan', 'slug' => 'football-fan', 'tier_order' => 2, 'min_xp' => 100]);
        $q1 = $this->makeQuestion();
        $quiz = $this->makeDraftQuiz($this->makeExamWithPivot([$q1 => 5]), $league);

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/v1/quiz-engine/admin/quizzes/{$quiz->id}", [
            'title' => 'Retitled',
            'duration_minutes' => 10,
            'league_id' => $football->id,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.title', 'Retitled')
            ->assertJsonPath('data.duration_minutes', 10)
            ->assertJsonPath('data.league_id', $football->id);

        $this->assertSame('Retitled', $quiz->fresh()->title);
        $this->assertSame($football->id, $quiz->fresh()->league_id, 'Explicit admin league assignment must persist.');
    }

    public function test_quiz_update_rejects_non_draft()
    {
        $admin = $this->makeAdmin();
        $q1 = $this->makeQuestion();
        $quiz = $this->makeDraftQuiz($this->makeExamWithPivot([$q1 => 5]));

        // Publish it (QuizEngineService is required for a consistent publish).
        $quiz = app(\App\Services\QuizEngine\QuizEngineService::class)->publish($quiz, $admin->id);

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/v1/quiz-engine/admin/quizzes/{$quiz->id}", [
            'title' => 'Too Late',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('message', 'QUIZ_NOT_PUBLISHABLE');
    }

    public function test_quiz_update_validates_duration_and_league()
    {
        $admin = $this->makeAdmin();
        $q1 = $this->makeQuestion();
        $quiz = $this->makeDraftQuiz($this->makeExamWithPivot([$q1 => 5]));

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/v1/quiz-engine/admin/quizzes/{$quiz->id}", [
            'duration_minutes' => 0,
            'league_id' => 999999,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['duration_minutes', 'league_id']]);
    }

    // ------------------------------------------------------------------
    // Admin quiz archive
    // ------------------------------------------------------------------

    public function test_quiz_archive_moves_published_quiz_to_archived()
    {
        $admin = $this->makeAdmin();
        $q1 = $this->makeQuestion();
        $quiz = $this->makeDraftQuiz($this->makeExamWithPivot([$q1 => 5]));

        $quiz = app(\App\Services\QuizEngine\QuizEngineService::class)->publish($quiz, $admin->id);
        $this->assertSame(Quiz::STATUS_PUBLISHED, $quiz->status);

        $response = $this->actingAs($admin, 'sanctum')->postJson("/api/v1/quiz-engine/admin/quizzes/{$quiz->id}/archive");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', Quiz::STATUS_ARCHIVED);
        $this->assertSame(Quiz::STATUS_ARCHIVED, $quiz->fresh()->status);
    }

    public function test_quiz_archive_rejects_draft()
    {
        $admin = $this->makeAdmin();
        $q1 = $this->makeQuestion();
        $quiz = $this->makeDraftQuiz($this->makeExamWithPivot([$q1 => 5]));
        $this->assertSame(Quiz::STATUS_DRAFT, $quiz->status);

        $response = $this->actingAs($admin, 'sanctum')->postJson("/api/v1/quiz-engine/admin/quizzes/{$quiz->id}/archive");

        $response->assertStatus(422)
            ->assertJsonPath('message', 'QUIZ_NOT_PUBLISHABLE');
        $this->assertSame(Quiz::STATUS_DRAFT, $quiz->fresh()->status, 'Draft must remain editable/deletable, not archived.');
    }

    public function test_quiz_archive_is_idempotent()
    {
        $admin = $this->makeAdmin();
        $q1 = $this->makeQuestion();
        $quiz = $this->makeDraftQuiz($this->makeExamWithPivot([$q1 => 5]));
        $quiz = app(\App\Services\QuizEngine\QuizEngineService::class)->publish($quiz, $admin->id);

        $this->actingAs($admin, 'sanctum')->postJson("/api/v1/quiz-engine/admin/quizzes/{$quiz->id}/archive")
            ->assertStatus(200)->assertJsonPath('data.status', Quiz::STATUS_ARCHIVED);

        // A retry must be a successful no-op, not a 422.
        $this->actingAs($admin, 'sanctum')->postJson("/api/v1/quiz-engine/admin/quizzes/{$quiz->id}/archive")
            ->assertStatus(200)->assertJsonPath('data.status', Quiz::STATUS_ARCHIVED);
        $this->assertSame(Quiz::STATUS_ARCHIVED, $quiz->fresh()->status);
    }

    public function test_archived_quiz_is_hidden_from_students()
    {
        $admin = $this->makeAdmin();
        $q1 = $this->makeQuestion();
        $quiz = $this->makeDraftQuiz($this->makeExamWithPivot([$q1 => 5]));
        $quiz = app(\App\Services\QuizEngine\QuizEngineService::class)->publish($quiz, $admin->id);

        // Visible while published.
        $this->getJson('/api/v1/quiz-engine/quizzes')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $this->actingAs($admin, 'sanctum')->postJson("/api/v1/quiz-engine/admin/quizzes/{$quiz->id}/archive")
            ->assertStatus(200);

        // Hidden once archived (public list only returns status=published).
        $this->getJson('/api/v1/quiz-engine/quizzes')
            ->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }
}
