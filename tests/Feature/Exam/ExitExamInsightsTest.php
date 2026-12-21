<?php

namespace Tests\Feature\Exam;

use App\Http\Controllers\Api\V1\Exam\ExitExamInsightsController as Insights;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * GET /api/v1/insights/exit-exam: aggregate practice results by department
 * and course. Groups under the minimum sample sizes are never published, and
 * nothing in the response identifies a student.
 */
class ExitExamInsightsTest extends TestCase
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

    private function ins(string $table, array $row): int
    {
        DB::table($table)->insert($row);
        return (int) DB::table($table)->max('id');
    }

    private array $now;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->withoutMiddleware(ThrottleRequests::class);
        $this->now = ['created_at' => now(), 'updated_at' => now()];
        if (! DB::table('exam_categories')->where('id', Insights::EXIT_EXAM_CATEGORY_ID)->exists()) {
            DB::table('exam_categories')->insert(['id' => Insights::EXIT_EXAM_CATEGORY_ID, 'name' => 'Exit Exam', 'slug' => 'exit-exam-test'] + $this->now);
        }
    }

    /**
     * One department with an exam; each student answers $perStudent questions
     * of the given course, $correctEvery-th answer wrong.
     */
    private function seedDepartment(string $name, array $courses, int $students): int
    {
        $college = $this->ins('colleges', ['name' => 'C ' . uniqid()] + $this->now);
        $dept = $this->ins('departments', ['name' => $name, 'college_id' => $college, 'exam_category_id' => Insights::EXIT_EXAM_CATEGORY_ID] + $this->now);
        $author = User::factory()->create()->id;
        $exam = $this->ins('exams', ['exam_title' => "{$name} exam", 'category_id' => Insights::EXIT_EXAM_CATEGORY_ID, 'department_id' => $dept, 'created_by' => $author] + $this->now);

        $questionsByCourse = [];
        foreach ($courses as $courseName => $spec) {
            $course = $this->ins('courses', ['code' => 'C' . uniqid(), 'name' => $courseName] + $this->now);
            $questionsByCourse[$courseName] = [];
            for ($i = 0; $i < $spec['questions']; $i++) {
                $questionsByCourse[$courseName][] = $this->ins('questions', ['question_text' => "Q{$i}", 'created_by' => $author, 'course_id' => $course] + $this->now);
            }
        }

        for ($s = 0; $s < $students; $s++) {
            $user = User::factory()->create()->id;
            $attempt = $this->ins('exam_attempts', ['user_id' => $user, 'exam_id' => $exam] + $this->now);
            foreach ($courses as $courseName => $spec) {
                foreach ($questionsByCourse[$courseName] as $i => $qid) {
                    $this->ins('student_answers', [
                        'attempt_id' => $attempt,
                        'question_id' => $qid,
                        'is_correct' => ($i % $spec['wrong_every']) !== 0,
                        'answered_at' => now(),
                    ]);
                }
            }
        }
        return $dept;
    }

    public function test_publishes_course_rates_above_the_thresholds_only(): void
    {
        // 12 students x 5 questions = 60 answers (published); 12 x 3 = 36 (too few).
        $dept = $this->seedDepartment('Insight CS', [
            'Compiler Design' => ['questions' => 5, 'wrong_every' => 2],  // 2 of 5 correct = 40%
            'Databases' => ['questions' => 3, 'wrong_every' => 3],        // too few answers
        ], 12);

        $res = $this->getJson('/api/v1/insights/exit-exam')->assertOk();
        $row = collect($res->json('data.departments'))->firstWhere('department_id', $dept);

        $this->assertNotNull($row);
        $this->assertSame(12, $row['students']);
        $this->assertSame(96, $row['answers']);
        $this->assertSame(['Compiler Design'], array_column($row['courses'], 'course_name'));
        $this->assertEquals(40.0, $row['courses'][0]['correct_rate']);
        $this->assertSame(60, $row['courses'][0]['answers']);

        // Nothing that identifies a student.
        $this->assertStringNotContainsString('user_id', $res->getContent());
        $this->assertStringNotContainsString('attempt_id', $res->getContent());
    }

    public function test_departments_with_too_few_students_are_left_out(): void
    {
        $small = $this->seedDepartment('Insight Small', ['Physics' => ['questions' => 20, 'wrong_every' => 2]], 5);
        $res = $this->getJson('/api/v1/insights/exit-exam')->assertOk();
        $this->assertNull(collect($res->json('data.departments'))->firstWhere('department_id', $small));
    }

    public function test_reports_thresholds(): void
    {
        $this->getJson('/api/v1/insights/exit-exam')
            ->assertOk()
            ->assertJsonPath('data.thresholds.min_course_answers', Insights::MIN_COURSE_ANSWERS)
            ->assertJsonPath('data.thresholds.min_course_students', Insights::MIN_COURSE_STUDENTS);
    }
}
