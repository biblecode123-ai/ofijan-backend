<?php

namespace Tests\Feature\Exam;

use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * GET /api/v1/exams/{id}/sample-questions: the first few questions of a FREE
 * exam, with question text and choices only, for guests and search engines.
 *
 *  - free (active, public, not premium, no password, not a real exam): up to 5;
 *  - every other exam: 404, nothing leaked;
 *  - questions that can't stand alone (no text, <2 options, not exactly one
 *    correct option) are skipped, not shown broken.
 */
class ExamSampleQuestionsTest extends TestCase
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

    private int $userId;
    private int $category;
    private int $realCategory;

    private function ins(string $table, array $row): int
    {
        DB::table($table)->insert($row);
        return (int) DB::table($table)->max('id');
    }

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->withoutMiddleware(ThrottleRequests::class);
        $this->userId = User::factory()->create()->id;
        $now = ['created_at' => now(), 'updated_at' => now()];
        $this->category = $this->ins('exam_categories', ['name' => 'Exit Exam', 'slug' => 'exit-' . uniqid()] + $now);
        $this->realCategory = $this->ins('exam_categories', ['name' => 'Real Exam', 'slug' => 'real-' . uniqid(), 'is_real_exam' => 1] + $now);
    }

    private function exam(array $attrs = [], int $questions = 7): Exam
    {
        $exam = Exam::create(array_merge([
            'exam_title' => 'Sample exam ' . uniqid(),
            'category_id' => $this->category,
            'total_time' => 60,
            'is_active' => true,
            'is_premium' => false,
            'audience' => 'public',
            'created_by' => $this->userId,
        ], $attrs));
        for ($i = 1; $i <= $questions; $i++) {
            $this->question($exam, "Question {$i}?", ['A' => true, 'B' => false, 'C' => false], "Because {$i}.");
        }
        return $exam;
    }

    public function test_a_withheld_exam_has_no_public_sample(): void
    {
        $exam = $this->exam();
        $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")->assertOk();

        config(['exam_samples.withheld_exam_ids' => [$exam->id]]);
        $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")
            ->assertNotFound()
            ->assertExactJson(['message' => 'No public sample for this exam.']);
    }

    private function question(Exam $exam, string $text, array $options, ?string $explanation = null): Question
    {
        $q = Question::create([
            'question_text' => $text,
            'question_type' => 'multiple_choice',
            'explanation' => $explanation,
            'created_by' => $this->userId,
            'exam_id' => $exam->id,
        ]);
        foreach ($options as $label => $correct) {
            $q->questionOptions()->create(['option_label' => $label, 'option_text' => "Option {$label}", 'is_correct' => $correct]);
        }
        return $q;
    }

    public function test_free_exam_returns_five_keyless_questions(): void
    {
        $exam = $this->exam();
        $res = $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")->assertOk();
        $res->assertJsonPath('data.total_questions', 7)
            ->assertJsonPath('data.sample_size', 5)
            ->assertJsonCount(5, 'data.questions')
            ->assertJsonPath('data.questions.0.question', 'Question 1?')
            ->assertJsonPath('data.questions.0.options.0.text', 'Option A')
            ->assertJsonMissingPath('data.questions.0.explanation')
            ->assertJsonMissingPath('data.questions.0.answer')
            ->assertJsonMissingPath('data.questions.0.options.0.is_correct')
            ->assertJsonMissingPath('data.questions.0.options.1.is_correct');
        $this->assertStringNotContainsString('Question 6?', $res->getContent());
    }

    public static function lockedExams(): array
    {
        return [
            'premium' => [['is_premium' => true]],
            'inactive' => [['is_active' => false]],
            'password protected' => [['password' => 'secret']],
            'specific students only' => [['audience' => 'specific']],
            'premium audience' => [['audience' => 'premium']],
        ];
    }

    /** @dataProvider lockedExams */
    public function test_locked_exams_return_nothing(array $attrs): void
    {
        $exam = $this->exam($attrs);
        $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")
            ->assertNotFound()
            ->assertJsonMissingPath('data');
    }

    public function test_real_exam_category_returns_nothing(): void
    {
        $exam = $this->exam(['category_id' => $this->realCategory]);
        $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")->assertNotFound();
    }

    public function test_unknown_exam_returns_404(): void
    {
        $this->getJson('/api/v1/exams/999999999/sample-questions')->assertNotFound();
    }

    public function test_questions_that_cannot_stand_alone_are_skipped(): void
    {
        $exam = $this->exam([], 0);
        $this->question($exam, 'Two correct?', ['A' => true, 'B' => true]);
        $this->question($exam, 'One option?', ['A' => true]);
        $this->question($exam, 'Good one?', ['A' => false, 'B' => true]);
        $res = $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")->assertOk();
        $res->assertJsonCount(1, 'data.questions')
            ->assertJsonPath('data.questions.0.question', 'Good one?')
            ->assertJsonPath('data.questions.0.number', 1);
    }

    public function test_old_cached_answer_key_payload_is_not_reused_after_security_version_bump(): void
    {
        $exam = $this->exam();
        $version = $exam->updated_at?->format('YmdHis.u') ?? 'unknown';
        Cache::put("exam-sample:v2:{$exam->id}:{$version}", [
            'questions' => [[
                'question' => 'stale cached question',
                'explanation' => 'stale secret',
                'options' => [['text' => 'A', 'is_correct' => true]],
            ]],
        ], 3600);

        $res = $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")->assertOk();
        $this->assertStringNotContainsString('stale secret', $res->getContent());
        $res->assertJsonMissingPath('data.questions.0.options.0.is_correct')
            ->assertJsonMissingPath('data.questions.0.explanation');
    }

    public function test_cached_sample_is_not_served_after_exam_becomes_premium(): void
    {
        $exam = $this->exam();

        $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")
            ->assertOk()
            ->assertJsonPath('data.sample_size', 5);

        $exam->is_premium = true;
        $exam->save();

        $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")
            ->assertNotFound()
            ->assertJsonMissingPath('data');
    }

    public function test_finds_usable_questions_after_the_first_ten_records(): void
    {
        $exam = $this->exam([], 0);

        for ($i = 1; $i <= 10; $i++) {
            $this->question($exam, "Invalid question {$i}?", ['A' => true, 'B' => true]);
        }
        $this->question($exam, 'Usable question after invalid records?', ['A' => true, 'B' => false]);

        $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")
            ->assertOk()
            ->assertJsonPath('data.total_questions', 11)
            ->assertJsonPath('data.sample_size', 1)
            ->assertJsonPath('data.questions.0.question', 'Usable question after invalid records?');
    }

    public function test_exam_without_usable_questions_returns_404(): void
    {
        $exam = $this->exam([], 0);
        $this->question($exam, 'Two correct?', ['A' => true, 'B' => true]);
        $this->getJson("/api/v1/exams/{$exam->id}/sample-questions")->assertNotFound();
    }
}
