<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\ExamMode;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\PremiumEligibilityService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Question-count pricing (mobile launch, EXAM_FREE_MAX_QUESTIONS = 50):
 *
 *   | exam size | Premium | expected                                     |
 *   | < 50      | any     | every question, no lock, never asks to pay   |
 *   | >= 50     | no      | first 10 only (premium lock), 11+ never sent |
 *   | >= 50     | yes     | every question                               |
 *
 * The audience=premium tag and the department question threshold no longer
 * decide exam access while the rule is on; setting it to 0 restores them.
 */
class QuestionCountPricingTest extends TestCase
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

    private int $catId;
    private int $deptId;
    private int $creatorId;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.exam_access.free_exam_max_questions' => 50,
            'services.exam_access.premium_preview_limit' => 10,
            // Production default: a department needs 400 questions to sell
            // Premium — the rule must lower that so paywalled students can pay.
            'services.premium.min_questions' => 400,
        ]);
        SystemSetting::set('payments_enabled', true);
        foreach (['test', 'study'] as $mode) {
            ExamMode::firstOrCreate(['name' => $mode], ['description' => ucfirst($mode) . ' mode']);
        }
        Cache::flush();

        $this->catId = (int) DB::table('exam_categories')->insertGetId([
            'name' => 'Count Pricing Category', 'slug' => 'count-pricing-' . uniqid(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $collegeId = (int) DB::table('colleges')->insertGetId([
            'name' => 'Count Pricing College', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->deptId = (int) DB::table('departments')->insertGetId([
            'name' => 'Count Pricing Department', 'college_id' => $collegeId,
            'exam_category_id' => $this->catId,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->creatorId = (int) DB::table('users')->insertGetId([
            'name' => 'Count Pricing Creator', 'email' => 'count-' . uniqid() . '@test.local',
            'password' => bcrypt('secret'), 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    /* ── fixtures ────────────────────────────────────────────── */

    private function exam(int $questionCount, string $audience = 'public'): int
    {
        $examId = (int) DB::table('exams')->insertGetId([
            'exam_title' => "Count Pricing Exam {$questionCount} " . uniqid(),
            'category_id' => $this->catId,
            'department_id' => $this->deptId,
            'total_time' => 60, 'passing_percentage' => 50,
            'is_active' => 1,
            'is_premium' => $audience === 'premium' ? 1 : 0,
            'audience' => $audience,
            'created_by' => $this->creatorId,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        for ($i = 1; $i <= $questionCount; $i++) {
            $questionId = (int) DB::table('questions')->insertGetId([
                'question_text' => "Count Question {$i} " . uniqid(),
                'question_type' => 'multiple_choice',
                'answer' => 'A', 'points' => 1, 'approved' => 1,
                'created_by' => $this->creatorId,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('exam_questions')->insert([
                'exam_id' => $examId, 'question_id' => $questionId,
                'order_number' => $i, 'points' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        return $examId;
    }

    private function student(): User
    {
        return User::factory()->create(['department_id' => $this->deptId]);
    }

    private function premiumStudent(): User
    {
        $user = $this->student();
        $plan = Plan::create(['name' => 'Premium ' . uniqid(), 'price' => '400.00', 'duration_days' => 365, 'is_active' => true]);
        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'department_id' => $this->deptId,
            'start_date' => now()->subDay(),
            'end_date' => now()->addYear(),
            'status' => 'active',
            'source' => 'admin',
        ]);

        return $user;
    }

    private function questionCountServed($response): int
    {
        $json = $response->json();

        return count($json['data']['questions'] ?? $json['questions'] ?? []);
    }

    private function limitInfo($response): ?array
    {
        $json = $response->json();

        return $json['data']['limit_info'] ?? $json['limit_info'] ?? null;
    }

    /* ── small exams are free ───────────────────────────────── */

    public function test_exam_under_threshold_is_fully_free_even_when_tagged_premium(): void
    {
        $exam = $this->exam(49, 'premium');
        $student = $this->student();

        $response = $this->actingAs($student, 'sanctum')->getJson("/api/v1/exams/public/{$exam}/questions");

        $response->assertOk();
        $this->assertSame(49, $this->questionCountServed($response));
        $info = $this->limitInfo($response);
        $this->assertFalse((bool) ($info['has_limit'] ?? false), 'a small exam must never be capped');
        $this->assertFalse((bool) ($info['requires_upgrade'] ?? false), 'a small exam must never ask for payment');
    }

    public function test_small_exam_attempt_covers_every_question(): void
    {
        $exam = $this->exam(30);
        $student = $this->student();

        $start = $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/exams/public/{$exam}/start", ['mode' => 'test']);

        $start->assertOk();
        $attempt = ExamAttempt::find((int) $start->json('attempt.id'));
        $this->assertSame(30, (int) $attempt->total_questions);
    }

    /* ── large exams: first 10 free, rest needs Premium ─────── */

    public function test_exam_at_threshold_serves_first_ten_to_free_student_even_when_public(): void
    {
        $exam = $this->exam(50, 'public');
        $student = $this->student();

        $response = $this->actingAs($student, 'sanctum')->getJson("/api/v1/exams/public/{$exam}/questions");

        $response->assertOk();
        $this->assertSame(10, $this->questionCountServed($response));
        $info = $this->limitInfo($response);
        $this->assertTrue($info['has_limit']);
        $this->assertTrue($info['requires_upgrade']);
        $this->assertSame(10, $info['question_limit']);
        $this->assertSame(50, $info['total_questions']);
    }

    public function test_large_exam_attempt_is_capped_for_free_student(): void
    {
        $exam = $this->exam(60);
        $student = $this->student();

        $start = $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/exams/public/{$exam}/start", ['mode' => 'test']);

        $start->assertOk();
        $attempt = ExamAttempt::find((int) $start->json('attempt.id'));
        $this->assertSame(10, (int) $attempt->total_questions);
    }

    public function test_premium_student_gets_every_question_of_large_exam(): void
    {
        $exam = $this->exam(60);
        $student = $this->premiumStudent();

        $response = $this->actingAs($student, 'sanctum')->getJson("/api/v1/exams/public/{$exam}/questions");

        $response->assertOk();
        $this->assertSame(60, $this->questionCountServed($response));
        $this->assertFalse((bool) ($this->limitInfo($response)['has_limit'] ?? false));
    }

    /* ── checkout must be possible wherever the paywall shows ── */

    public function test_department_below_legacy_threshold_can_buy_once_it_has_a_large_exam(): void
    {
        $this->exam(60); // department pool: 60 questions (< legacy 400)
        $student = $this->student();

        $this->assertSame(50, PremiumEligibilityService::minQuestions());
        $this->assertTrue(PremiumEligibilityService::isEligible($this->deptId));
        $this->assertNull(PremiumEligibilityService::denial($student));
    }

    /* ── list flag for the client badge ─────────────────────── */

    public function test_exam_list_flags_small_exams_as_free(): void
    {
        $small = $this->exam(49);
        $large = $this->exam(50);
        $student = $this->student();

        $response = $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams?dept_id={$this->deptId}&per_page=50");

        $response->assertOk();
        $byId = collect($response->json('data'))->keyBy('id');
        $this->assertTrue($byId[$small]['free_by_size']);
        $this->assertFalse($byId[$large]['free_by_size']);
    }

    /* ── guests (mobile: browse before signing up) ───────────── */

    public function test_guest_can_list_a_departments_exams(): void
    {
        $exam = $this->exam(60, 'premium');

        $response = $this->getJson("/api/v1/exams?dept_id={$this->deptId}&per_page=50");

        $response->assertOk();
        $ids = collect($response->json('data'))->pluck('id')->all();
        $this->assertContains($exam, $ids, 'guests browsing a department see its exams, premium-tagged included');
    }

    public function test_free_student_still_sees_premium_tagged_large_exam_in_list(): void
    {
        $exam = $this->exam(60, 'premium');
        $student = $this->student();

        $response = $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams?dept_id={$this->deptId}&per_page=50");

        $response->assertOk();
        $this->assertContains($exam, collect($response->json('data'))->pluck('id')->all());
    }

    public function test_guest_previews_at_most_ten_questions(): void
    {
        $exam = $this->exam(60, 'premium');

        $this->getJson("/api/exams/public/{$exam}")->assertOk();
        $response = $this->getJson("/api/exams/public/{$exam}/questions");

        $response->assertOk();
        $this->assertLessThanOrEqual(10, $this->questionCountServed($response));
    }

    /* ── kill switch ────────────────────────────────────────── */

    public function test_rule_disabled_restores_tag_based_access(): void
    {
        config(['services.exam_access.free_exam_max_questions' => 0]);
        $exam = $this->exam(60, 'public'); // not tagged premium → legacy: free
        $student = $this->student();

        $response = $this->actingAs($student, 'sanctum')->getJson("/api/v1/exams/public/{$exam}/questions");

        $response->assertOk();
        $this->assertSame(60, $this->questionCountServed($response));
        $this->assertSame(400, PremiumEligibilityService::minQuestions());
    }
}
