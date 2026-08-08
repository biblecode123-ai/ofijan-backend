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
use App\Models\QuizEngine\XpAward;
use App\Models\User;
use App\Services\QuizEngine\QuizEngineService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;

/**
 * Design v2: quizzes are sourced from existing exams (source_exam_id) and
 * carry per-question points copied from the exam_questions pivot. XP is
 * weighted by those points. (MySQL, transactional rollback.)
 */
class QuizEngineDesignV2Test extends BaseTestCase
{
    use \Tests\CreatesApplication;

    protected QuizEngineService $engine;

    protected function setUp(): void
    {
        parent::setUp();
        DB::beginTransaction();
        $this->engine = app(QuizEngineService::class);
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
            'question_text' => 'V2 Question ' . uniqid(),
            'question_type' => 'multiple_choice',
            'created_by' => $this->makeAdmin()->id,
            'approved' => true,
        ]);

        QuestionOption::create(['question_id' => $question->id, 'option_text' => 'Wrong', 'is_correct' => false]);
        QuestionOption::create(['question_id' => $question->id, 'option_text' => 'Right', 'is_correct' => true]);

        return $question->id;
    }

    /**
     * Build a real exam with exam_questions pivot rows carrying the given
     * [question_id => points] map (order_number = array position).
     */
    private function makeExamWithPivot(array $pointsByQuestion, string $title = 'V2 Exam'): Exam
    {
        $category = ExamCategory::create([
            'name' => 'Cat ' . uniqid(),
            'slug' => 'cat-' . uniqid(),
        ]);
        $exam = Exam::create([
            'exam_title' => $title . ' ' . uniqid(),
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

    private function correctOption(int $questionId): int
    {
        return QuestionOption::where('question_id', $questionId)->where('is_correct', true)->firstOrFail()->id;
    }

    private function completeAttempt(Quiz $quiz, User $student, array $questionIds): void
    {
        $attempt = $this->engine->startAttempt($quiz, $student->id);
        foreach ($questionIds as $questionId) {
            $this->engine->saveAnswer($attempt, $questionId, $this->correctOption($questionId), $student->id);
        }
        $this->engine->submitAttempt($attempt, $student->id);
    }

    /**
     * Builds a draft quiz the same way AdminQuizController::store does (from
     * the exam_questions pivot), then publishes it. Returns the published
     * instance — callers must use it, never the stale draft.
     */
    private function makePublishedQuizFromExam(Exam $exam, int $duration = 30, ?League $league = null, ?User $creator = null): Quiz
    {
        $admin = $creator ?? $this->makeAdmin();
        $quiz = Quiz::create([
            'title' => 'Exam Sourced ' . uniqid(),
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => $duration,
            'created_by' => $admin->id,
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

        return $this->engine->publish($quiz, $admin->id);
    }

    /**
     * Legacy manually-assembled quiz: no source exam, points column NULL.
     */
    private function makePublishedLegacyQuiz(array $questionIds): Quiz
    {
        $admin = $this->makeAdmin();
        $quiz = Quiz::create([
            'title' => 'Legacy Quiz ' . uniqid(),
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => 30,
            'created_by' => $admin->id,
        ]);

        foreach ($questionIds as $i => $questionId) {
            QuizQuestion::create(['quiz_id' => $quiz->id, 'question_id' => $questionId, 'position' => $i]);
        }

        return $this->engine->publish($quiz, $admin->id);
    }

    // ------------------------------------------------------------------
    // POST /quiz-engine/admin/quizzes — pivot-driven store
    // ------------------------------------------------------------------

    public function test_admin_store_copies_exam_pivot_questions_points_and_order()
    {
        $admin = $this->makeAdmin();
        $q1 = $this->makeQuestion();
        $q2 = $this->makeQuestion();
        $exam = $this->makeExamWithPivot([$q1 => 5, $q2 => 10]);
        $league = League::create(['name' => 'Bronze', 'slug' => 'bronze', 'tier_order' => 1, 'min_xp' => 0]);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/quiz-engine/admin/quizzes', [
            'title' => 'From Exam',
            'description' => 'built from pivot',
            'duration_minutes' => 30,
            'source_exam_id' => $exam->id,
            'league_id' => $league->id,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true);

        $quiz = Quiz::where('title', 'From Exam')->firstOrFail();

        // Provenance + league link persisted.
        $this->assertEquals($exam->id, $quiz->source_exam_id);
        $this->assertEquals($league->id, $quiz->league_id);
        $this->assertSame($exam->id, $quiz->sourceExam?->id, 'sourceExam relation must resolve.');

        // Question set + points + order copied from the pivot.
        $rows = $quiz->quizQuestions()->orderBy('position')->get();
        $this->assertCount(2, $rows);
        $this->assertEquals($q1, $rows[0]->question_id);
        $this->assertEquals($q2, $rows[1]->question_id);
        $this->assertSame(5, $rows[0]->points, 'Points must be copied from the exam_questions pivot.');
        $this->assertSame(10, $rows[1]->points);
        $this->assertSame(1, $rows[0]->position);
        $this->assertSame(2, $rows[1]->position);
    }

    public function test_admin_store_rejects_exam_without_questions()
    {
        $admin = $this->makeAdmin();
        $exam = $this->makeExamWithPivot([]);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/quiz-engine/admin/quizzes', [
            'title' => 'Empty',
            'duration_minutes' => 30,
            'source_exam_id' => $exam->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('message', 'QUIZ_HAS_NO_QUESTIONS');
    }

    public function test_admin_store_requires_source_exam_and_validates()
    {
        $admin = $this->makeAdmin();

        $missing = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/quiz-engine/admin/quizzes', [
            'title' => 'No Source',
            'duration_minutes' => 30,
        ]);
        $missing->assertStatus(422)
            ->assertJsonPath('message', 'Validation failed')
            ->assertJsonStructure(['errors' => ['source_exam_id']]);

        $badExam = $this->actingAs($admin, 'sanctum')->postJson('/api/v1/quiz-engine/admin/quizzes', [
            'title' => 'Bad Source',
            'duration_minutes' => 30,
            'source_exam_id' => 999999,
        ]);
        $badExam->assertStatus(422);
    }

    public function test_admin_store_requires_admin_role()
    {
        $student = $this->makeStudent();
        $q1 = $this->makeQuestion();
        $exam = $this->makeExamWithPivot([$q1 => 5]);

        $response = $this->actingAs($student, 'sanctum')->postJson('/api/v1/quiz-engine/admin/quizzes', [
            'title' => 'Nope',
            'duration_minutes' => 30,
            'source_exam_id' => $exam->id,
        ]);

        $response->assertStatus(403);
    }

    // ------------------------------------------------------------------
    // awardXp — points-weighted base XP (design v2)
    // ------------------------------------------------------------------

    public function test_award_xp_weights_base_by_per_question_points()
    {
        $q1 = $this->makeQuestion();
        $q2 = $this->makeQuestion();
        $exam = $this->makeExamWithPivot([$q1 => 5, $q2 => 10]);
        $student = $this->makeStudent();

        $quiz = $this->makePublishedQuizFromExam($exam);
        $this->completeAttempt($quiz, $student, [$q1, $q2]);

        $award = XpAward::where('quiz_id', $quiz->id)->firstOrFail();

        // base_xp = Σ points of correct answers = 5 + 10 = 15 (unknown diff → 1.0×).
        $this->assertSame(15, $award->base_xp, 'Base XP must equal the sum of per-question points.');
        $this->assertSame(0, $award->difficulty_bonus_xp);
        // completion 25 + accuracy >= 90% → +15.
        $this->assertSame(40, $award->completion_bonus_xp);
        $this->assertSame(55, $award->total_xp);
    }

    public function test_award_xp_falls_back_to_setting_when_points_null()
    {
        $q1 = $this->makeQuestion();
        $student = $this->makeStudent();

        $quiz = $this->makePublishedLegacyQuiz([$q1]);
        $this->completeAttempt($quiz, $student, [$q1]);

        $award = XpAward::where('quiz_id', $quiz->id)->firstOrFail();
        $this->assertSame(10, $award->base_xp, 'NULL points must fall back to xp_base_per_question (10).');
    }

    public function test_award_xp_explicit_zero_points_pays_no_base_xp()
    {
        $q1 = $this->makeQuestion();
        $q2 = $this->makeQuestion();
        // q1 intentionally worth 0 points — a correct answer must earn 0 base
        // XP for that question (only NULL falls back to the setting).
        $exam = $this->makeExamWithPivot([$q1 => 0, $q2 => 10]);
        $student = $this->makeStudent();

        $quiz = $this->makePublishedQuizFromExam($exam);
        $this->completeAttempt($quiz, $student, [$q1, $q2]);

        $award = XpAward::where('quiz_id', $quiz->id)->firstOrFail();
        $this->assertSame(10, $award->base_xp, 'Zero-point question must contribute 0 base XP.');
    }

    // ------------------------------------------------------------------
    // Automatic league assignment at publish
    // ------------------------------------------------------------------

    private function makeLeague(string $name, string $slug, int $tierOrder, int $minXp): League
    {
        return League::create([
            'name' => $name,
            'slug' => $slug,
            'tier_order' => $tierOrder,
            'min_xp' => $minXp,
            'is_active' => true,
        ]);
    }

    public function test_publish_auto_assigns_league_from_xp_weighted_difficulty()
    {
        $bronze = $this->makeLeague('Bronze', 'bronze', 1, 0);
        $silver = $this->makeLeague('Silver', 'silver', 2, 100);

        // Weight 15 (5 + 10) → Bronze (min_xp 0).
        $q1 = $this->makeQuestion();
        $q2 = $this->makeQuestion();
        $low = $this->makePublishedQuizFromExam($this->makeExamWithPivot([$q1 => 5, $q2 => 10]));
        $this->assertEquals($bronze->id, $low->league_id, 'Weight 15 must land in Bronze.');

        // Weight 120 (60 + 60) → Silver (min_xp 100).
        $q3 = $this->makeQuestion();
        $q4 = $this->makeQuestion();
        $high = $this->makePublishedQuizFromExam($this->makeExamWithPivot([$q3 => 60, $q4 => 60]));
        $this->assertEquals($silver->id, $high->league_id, 'Weight 120 must land in Silver.');
    }

    public function test_publish_keeps_explicit_league_id_over_auto_assignment()
    {
        $bronze = $this->makeLeague('Bronze', 'bronze', 1, 0);
        $silver = $this->makeLeague('Silver', 'silver', 2, 100);

        // Weight 120 would auto-assign Silver, but the explicit Bronze wins.
        $q1 = $this->makeQuestion();
        $q2 = $this->makeQuestion();
        $quiz = $this->makePublishedQuizFromExam(
            $this->makeExamWithPivot([$q1 => 60, $q2 => 60]),
            30,
            $bronze
        );

        $this->assertEquals($bronze->id, $quiz->league_id, 'Explicit league_id must be preserved.');
    }

    public function test_publish_falls_back_to_creator_league_when_weight_below_threshold()
    {
        // Only Silver exists (min_xp 100) — the quiz weight (15) satisfies no
        // league, so the creator's league (Silver, via lifetime XP) is used.
        $silver = $this->makeLeague('Silver', 'silver', 2, 100);
        $creator = $this->makeAdmin();

        // The creator earns 120 lifetime XP through a real attempt: points
        // 40+40 → base 80 + completion 25 + accuracy 15 = 120. Weight 80 is
        // still below Silver's 100 threshold, so the warm-up quiz itself gets
        // no auto league (falls back to the creator's then-empty league).
        $warmQ1 = $this->makeQuestion();
        $warmQ2 = $this->makeQuestion();
        $warm = $this->makePublishedQuizFromExam(
            $this->makeExamWithPivot([$warmQ1 => 40, $warmQ2 => 40]),
            30,
            null,
            $creator
        );
        $this->completeAttempt($warm, $creator, [$warmQ1, $warmQ2]);
        $this->assertSame(120, (int) XpAward::where('user_id', $creator->id)->sum('total_xp'));
        $this->assertEquals($silver->id, League::forStudent($creator)?->id);

        // Target quiz: weight 15, no league → falls back to creator's league.
        $q1 = $this->makeQuestion();
        $target = $this->makePublishedQuizFromExam(
            $this->makeExamWithPivot([$q1 => 15]),
            30,
            null,
            $creator
        );
        $this->assertEquals($silver->id, $target->league_id, 'Must fall back to the creator\'s league.');
    }

    public function test_publish_leaves_league_null_when_no_active_leagues_exist()
    {
        // No leagues seeded — auto-assign resolves to null, no crash.
        $admin = $this->makeAdmin();
        $q1 = $this->makeQuestion();
        $exam = $this->makeExamWithPivot([$q1 => 5]);

        $quiz = $this->makePublishedQuizFromExam($exam, 30, null, $admin);

        $this->assertNull($quiz->league_id, 'No leagues must leave league_id null.');
    }

    public function test_publish_response_exposes_auto_assigned_league()
    {
        $this->makeLeague('Bronze', 'bronze', 1, 0);
        $admin = $this->makeAdmin();
        $q1 = $this->makeQuestion();
        $exam = $this->makeExamWithPivot([$q1 => 5]);

        $quiz = Quiz::create([
            'title' => 'Payload Quiz',
            'status' => Quiz::STATUS_DRAFT,
            'duration_minutes' => 30,
            'created_by' => $admin->id,
            'source_exam_id' => $exam->id,
        ]);
        $eq = ExamQuestion::where('exam_id', $exam->id)->firstOrFail();
        QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question_id' => $eq->question_id,
            'position' => 1,
            'points' => 5,
        ]);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/quiz-engine/admin/quizzes/{$quiz->id}/publish");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.league_id', League::where('slug', 'bronze')->value('id'))
            ->assertJsonPath('data.league.slug', 'bronze');
    }
}
