<?php

namespace Tests\Feature\Exam;

use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** php artisan exams:scan-content: reports suspect questions, changes nothing. */
class ScanExamContentTest extends TestCase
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
    private int $networking;
    private int $marketing;
    private string $csv;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userId = User::factory()->create()->id;
        $now = ['created_at' => now(), 'updated_at' => now()];
        $this->category = (int) DB::table('exam_categories')->insertGetId(['name' => 'Exit Exam', 'slug' => 'exit-' . uniqid()] + $now);
        $college = (int) DB::table('colleges')->insertGetId(['name' => 'College'] + $now);
        foreach (['networking', 'marketing'] as $name) {
            $this->{$name} = (int) DB::table('departments')->insertGetId([
                'name' => ucfirst($name), 'college_id' => $college, 'exam_category_id' => $this->category,
            ] + $now);
        }
        $this->csv = tempnam(sys_get_temp_dir(), 'scan');
    }

    protected function tearDown(): void
    {
        @unlink($this->csv);
        parent::tearDown();
    }

    private function exam(int $department, array $questions, array $attrs = []): Exam
    {
        $exam = Exam::create($attrs + [
            'exam_title' => 'Exam ' . uniqid(), 'category_id' => $this->category, 'department_id' => $department,
            'total_time' => 60, 'is_active' => true, 'is_premium' => false, 'audience' => 'public', 'created_by' => $this->userId,
        ]);
        foreach ($questions as [$text, $options, $correct]) {
            $q = Question::create(['question_text' => $text, 'question_type' => 'multiple_choice', 'created_by' => $this->userId, 'exam_id' => $exam->id]);
            foreach ($options as $i => $option) {
                $q->questionOptions()->create(['option_label' => chr(65 + $i), 'option_text' => $option, 'is_correct' => in_array($i, $correct, true)]);
            }
        }

        return $exam;
    }

    public function test_it_lists_wrong_questions_and_changes_nothing(): void
    {
        $this->exam($this->networking, array_fill(0, 12, ['Which network topology connects every computer to one cable?', ['Bus', 'Ring', 'Star', 'Tree'], [0]]));
        $this->exam($this->marketing, array_fill(0, 12, ['Which product stage aims to expand the market and create awareness?', ['Introduction', 'Growth', 'Maturity', 'Decline'], [0]]));
        $wrong = $this->exam($this->networking, [
            ['The product stage that aims to expand the market and create awareness', ['Bus', 'Ring', 'Star', 'Tree'], [0]],
            ['Which cable joins a computer network?', ['Copper', 'Fibre'], []],
        ], ['total_time' => 7200]);
        $this->exam($this->networking, [['Hidden question about a network?', ['One', 'One'], [0]]], ['is_active' => false]);
        $before = $this->contents();

        $this->artisan('exams:scan-content', ['--output' => $this->csv])
            ->expectsOutputToContain('Checked 3 exams and 26 exam questions. 1 exams have')
            ->assertSuccessful();

        $csv = file_get_contents($this->csv);
        $this->assertSame(4, count(file($this->csv)), $csv);
        $this->assertStringContainsString("{$wrong->id},", $csv);
        $this->assertStringContainsString('question sounds like Marketing, options sound like Networking', $csv);
        $this->assertStringContainsString('No right answer marked', $csv);
        $this->assertStringContainsString('Time limit is 7200 minutes', $csv);
        $this->assertStringNotContainsString('Hidden question', $csv);
        $this->assertSame($before, $this->contents());
    }

    private function contents(): string
    {
        return md5(collect(['exams', 'questions', 'question_options', 'exam_questions'])
            ->map(fn (string $table) => DB::table($table)->orderBy('id')->get()->toJson())->implode(''));
    }
}
