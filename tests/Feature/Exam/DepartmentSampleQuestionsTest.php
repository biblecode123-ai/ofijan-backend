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
 * GET /api/v1/departments/{id}/sample-questions: up to 10 questions from ONE
 * premium exam, only for departments with no free exam sample.
 */
class DepartmentSampleQuestionsTest extends TestCase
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
    private int $department;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->withoutMiddleware(ThrottleRequests::class);
        $this->userId = User::factory()->create()->id;
        $now = ['created_at' => now(), 'updated_at' => now()];
        $this->category = (int) DB::table('exam_categories')->insertGetId(['name' => 'Exit Exam', 'slug' => 'exit-' . uniqid()] + $now);
        $this->realCategory = (int) DB::table('exam_categories')->insertGetId(['name' => 'Real Exam', 'slug' => 'real-' . uniqid(), 'is_real_exam' => 1] + $now);
        $college = (int) DB::table('colleges')->insertGetId(['name' => 'Sample College'] + $now);
        $this->department = (int) DB::table('departments')->insertGetId([
            'name' => 'Sample Department',
            'college_id' => $college,
            'exam_category_id' => $this->category,
        ] + $now);
    }

    private function exam(array $attrs = [], int $questions = 12): Exam
    {
        $exam = Exam::create(array_merge([
            'exam_title' => 'Department exam ' . uniqid(),
            'category_id' => $this->category,
            'department_id' => $this->department,
            'total_time' => 60,
            'is_active' => true,
            'is_premium' => true,
            'audience' => 'public',
            'created_by' => $this->userId,
        ], $attrs));
        for ($i = 1; $i <= $questions; $i++) {
            $q = Question::create([
                'question_text' => "Exam {$exam->id} question {$i}?",
                'question_type' => 'multiple_choice',
                'explanation' => "Because {$i}.",
                'created_by' => $this->userId,
                'exam_id' => $exam->id,
            ]);
            foreach (['A' => true, 'B' => false, 'C' => false] as $label => $correct) {
                $q->questionOptions()->create(['option_label' => $label, 'option_text' => "Option {$label}", 'is_correct' => $correct]);
            }
        }
        return $exam;
    }

    private function url(?int $department = null): string
    {
        return '/api/v1/departments/' . ($department ?? $this->department) . '/sample-questions';
    }

    public function test_department_without_free_exams_gets_ten_questions_from_one_premium_exam(): void
    {
        $first = $this->exam();
        $second = $this->exam();

        $res = $this->getJson($this->url())->assertOk()
            ->assertJsonPath('data.exam_id', $first->id)
            ->assertJsonPath('data.department_id', $this->department)
            ->assertJsonPath('data.is_premium', true)
            ->assertJsonPath('data.total_questions', 12)
            ->assertJsonPath('data.sample_size', 10)
            ->assertJsonCount(10, 'data.questions')
            ->assertJsonPath('data.questions.0.options.0.text', 'Option A')
            ->assertJsonMissingPath('data.questions.0.explanation')
            ->assertJsonMissingPath('data.questions.0.options.0.is_correct');
        $this->assertStringNotContainsString("Exam {$first->id} question 11?", $res->getContent());
        $this->assertStringNotContainsString("Exam {$second->id} question", $res->getContent());
    }

    public function test_old_cached_department_answer_key_payload_is_not_reused(): void
    {
        $exam = $this->exam();
        $version = $exam->updated_at?->format('YmdHis.u') ?? 'unknown';
        Cache::put("department-premium-sample:v2:{$exam->id}:{$version}", [
            'questions' => [[
                'question' => 'stale cached department question',
                'explanation' => 'stale secret',
                'options' => [['text' => 'A', 'is_correct' => true]],
            ]],
        ], 3600);

        $res = $this->getJson($this->url())->assertOk();
        $this->assertStringNotContainsString('stale secret', $res->getContent());
        $res->assertJsonMissingPath('data.questions.0.options.0.is_correct')
            ->assertJsonMissingPath('data.questions.0.explanation');
    }

    public function test_department_with_a_free_exam_sample_gets_nothing(): void
    {
        $this->exam();
        $this->exam(['is_premium' => false]);

        $this->getJson($this->url())->assertNotFound()->assertJsonMissingPath('data');
    }

    public function test_holding_back_a_free_exam_does_not_open_premium_questions(): void
    {
        $this->exam();
        $free = $this->exam(['is_premium' => false]);
        config(['exam_samples.withheld_exam_ids' => [$free->id]]);

        $this->getJson($this->url())->assertNotFound()->assertJsonMissingPath('data');
    }

    public function test_department_says_which_exams_need_a_password_without_showing_it(): void
    {
        $locked = $this->exam(['is_premium' => false, 'password' => 'secret-pass'], 0);
        $open = $this->exam(['is_premium' => false], 0);

        $res = $this->getJson('/api/v1/departments/' . $this->department)->assertOk();
        $flags = collect($res->json('data.exams'))->pluck('has_password', 'id');
        $this->assertTrue($flags[$locked->id]);
        $this->assertFalse($flags[$open->id]);
        $this->assertStringNotContainsString('secret-pass', $res->getContent());
        $this->assertStringNotContainsString($locked->fresh()->password, $res->getContent());
    }

    public function test_a_withheld_premium_exam_is_skipped(): void
    {
        $wrong = $this->exam();
        $next = $this->exam();
        config(['exam_samples.withheld_exam_ids' => [$wrong->id]]);

        $this->getJson($this->url())->assertOk()->assertJsonPath('data.exam_id', $next->id);
    }

    public function test_free_exam_without_usable_questions_does_not_block_the_premium_sample(): void
    {
        $this->exam(['is_premium' => false], 0);
        $premium = $this->exam();

        $this->getJson($this->url())->assertOk()->assertJsonPath('data.exam_id', $premium->id);
    }

    public static function hiddenExams(): array
    {
        return [
            'inactive' => [['is_active' => false]],
            'password protected' => [['password' => 'secret']],
            'specific students only' => [['audience' => 'specific']],
            'tutorial audience' => [['audience' => 'tutorial']],
        ];
    }

    /** @dataProvider hiddenExams */
    public function test_hidden_premium_exams_are_never_sampled(array $attrs): void
    {
        $this->exam($attrs);
        $this->getJson($this->url())->assertNotFound()->assertJsonMissingPath('data');
    }

    public function test_real_exam_category_is_never_sampled(): void
    {
        $this->exam(['category_id' => $this->realCategory]);
        $this->getJson($this->url())->assertNotFound();
    }

    public function test_unknown_department_returns_404(): void
    {
        $this->getJson($this->url(999999999))->assertNotFound();
    }

    public function test_sample_stops_once_the_department_gets_a_free_exam(): void
    {
        $this->exam();
        $this->getJson($this->url())->assertOk();

        $this->exam(['is_premium' => false]);
        $this->getJson($this->url())->assertNotFound();
    }
}
