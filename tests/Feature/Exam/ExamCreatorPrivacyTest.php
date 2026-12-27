<?php

namespace Tests\Feature\Exam;

use App\Models\Exam;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Exam endpoints open to guests never show the account of the staff member who made the exam. */
class ExamCreatorPrivacyTest extends TestCase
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

    /** @dataProvider guestUrls */
    public function test_guests_never_see_the_creators_account(string $url): void
    {
        $this->withoutMiddleware(ThrottleRequests::class);
        $staff = User::factory()->create(['name' => 'Staff Member', 'email' => 'staff-private@example.com']);
        $category = DB::table('exam_categories')->insertGetId([
            'name' => 'Exit Exam', 'slug' => 'exit-exam', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $exam = Exam::create([
            'exam_title' => 'Privacy check exam', 'category_id' => $category, 'total_time' => 60, 'is_active' => true,
            'is_premium' => false, 'audience' => 'public', 'created_by' => $staff->id,
        ]);
        $question = Question::create([
            'question_text' => 'Which one?', 'question_type' => 'multiple_choice', 'created_by' => $staff->id, 'exam_id' => $exam->id,
        ]);
        foreach (['A' => true, 'B' => false] as $label => $correct) {
            $question->questionOptions()->create(['option_label' => $label, 'option_text' => $label, 'is_correct' => $correct]);
        }

        $response = $this->getJson(str_replace('{id}', (string) $exam->id, $url));

        $this->assertLessThan(500, $response->getStatusCode(), $response->getContent());
        $response->assertSee('Privacy check exam');
        $response->assertDontSee('staff-private@example.com');
        $response->assertDontSee('email_verified');
    }

    public static function guestUrls(): array
    {
        return array_map(fn (string $url) => [$url], [
            'one exam' => '/api/v1/exams/{id}',
            'exam list' => '/api/v1/exams',
            'public list' => '/api/v1/exams/public',
            'all exams' => '/api/v1/allexams',
            'questions, older route' => '/api/exams/{id}/questions',
            'full exam, older route' => '/api/exams/{id}/full',
        ]);
    }
}
