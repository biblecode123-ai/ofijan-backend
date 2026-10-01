<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\ExamMode;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Premium exam gate: a free student must receive 403 INSUFFICIENT_ENTITLEMENT
 * on every content-bearing and attempt-creating exam endpoint.
 *
 * Mirrors the live incident where the SPA rendered an "Exam Error" crash:
 * the backend must never leak premium exam content (detail, question list)
 * nor let a free student create an attempt, regardless of which URL family
 * the client uses:
 *
 *   GET  /api/v1/exams/{id}                     (authed detail, audience middleware)
 *   GET  /api/v1/exams/{id}/questions           (authed questions, audience middleware)
 *   GET  /api/v1/exams/public/{id}              (public detail, audience middleware)
 *   GET  /api/v1/exams/public/{id}/questions    (public questions, audience middleware)
 *   POST /api/v1/student/exams/{id}/start       (student start, inline EntitlementService check)
 *   POST /api/v1/exams/public/{id}/start        (guest-capable start, audience middleware)
 */
class PremiumExamGateTest extends TestCase
{
    use RefreshDatabase;

    public function refreshDatabase(): void
    {
        // Fast path for slow local environments: BI_SKIP_MIGRATE=1 skips the
        // full re-migration and trusts an already-migrated test DB. Fixtures
        // are transaction-isolated and rolled back on teardown. CI and normal
        // runs never set this and take the standard RefreshDatabase path.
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
        // The student start route resolves `mode` against the exam_modes
        // catalog BEFORE the entitlement check — without a matching row the
        // request 422s on "Unknown exam mode" instead of reaching the gate.
        foreach (['test', 'study'] as $mode) {
            ExamMode::firstOrCreate(['name' => $mode], ['description' => ucfirst($mode) . ' mode']);
        }
        Cache::flush();
    }

    /* ── fixtures ────────────────────────────────────────────── */

    private function premiumExam(): Exam
    {
        $category = ExamCategory::create(['name' => 'Gate Test Category', 'slug' => 'gate-test-cat-' . uniqid()]);
        $creator = User::factory()->create();

        return Exam::create([
            'exam_title' => 'Gate Test Premium Exam ' . uniqid(),
            'category_id' => $category->id,
            'exam_type' => 'normal',
            'total_time' => 60,
            'created_by' => $creator->id,
            'is_active' => true,
            'audience' => 'premium',
        ]);
    }

    private function freeStudent(): User
    {
        $user = User::factory()->create();

        // An ACTIVE FREE subscription — proves the gate is about the plan,
        // not about subscription presence or expiry edge cases.
        $freePlan = Plan::create(['name' => 'Free ' . uniqid(), 'price' => '0.00', 'duration_days' => 365, 'is_active' => true]);
        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $freePlan->id,
            'start_date' => now()->subDays(10),
            'end_date' => now()->addMonths(11),
            'status' => 'active',
            'source' => 'admin',
        ]);

        return $user;
    }

    /* ── tests ───────────────────────────────────────────────── */

    public function test_free_student_gets_403_on_premium_exam_detail(): void
    {
        $exam = $this->premiumExam();
        $student = $this->freeStudent();

        $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$exam->id}")
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'INSUFFICIENT_ENTITLEMENT');
    }

    public function test_free_student_gets_403_on_premium_exam_questions(): void
    {
        $exam = $this->premiumExam();
        $student = $this->freeStudent();

        $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/{$exam->id}/questions")
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'INSUFFICIENT_ENTITLEMENT');
    }

    public function test_free_student_gets_403_on_public_detail_endpoint(): void
    {
        $exam = $this->premiumExam();
        $student = $this->freeStudent();

        $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/public/{$exam->id}")
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'INSUFFICIENT_ENTITLEMENT');
    }

    public function test_free_student_gets_403_on_public_questions_endpoint(): void
    {
        $exam = $this->premiumExam();
        $student = $this->freeStudent();

        $this->actingAs($student, 'sanctum')
            ->getJson("/api/v1/exams/public/{$exam->id}/questions")
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'INSUFFICIENT_ENTITLEMENT');
    }

    public function test_free_student_gets_403_starting_premium_exam_via_student_route(): void
    {
        $exam = $this->premiumExam();
        $student = $this->freeStudent();

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/student/exams/{$exam->id}/start", [
                'exam_id' => $exam->id,
                'mode' => 'test',
            ])
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'INSUFFICIENT_ENTITLEMENT');

        // Gate means GATE: no attempt row may have been created.
        $this->assertDatabaseMissing('exam_attempts', ['exam_id' => $exam->id]);
    }

    public function test_free_student_gets_403_starting_premium_exam_via_public_route(): void
    {
        $exam = $this->premiumExam();
        $student = $this->freeStudent();

        $this->actingAs($student, 'sanctum')
            ->postJson("/api/v1/exams/public/{$exam->id}/start", ['mode' => 'test'])
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'INSUFFICIENT_ENTITLEMENT');

        $this->assertDatabaseMissing('exam_attempts', ['exam_id' => $exam->id]);
    }

    public function test_premium_student_can_still_open_the_same_exam(): void
    {
        $exam = $this->premiumExam();

        // Same shape as AudienceAccessTest::makeUser('premium'): active
        // Premium subscription.
        $premium = User::factory()->create();
        $premiumPlan = Plan::create(['name' => 'Premium ' . uniqid(), 'price' => '200.00', 'duration_days' => 365, 'is_active' => true]);
        Subscription::create([
            'user_id' => $premium->id,
            'plan_id' => $premiumPlan->id,
            'start_date' => now()->subDays(10),
            'end_date' => now()->addMonths(11),
            'status' => 'active',
            'source' => 'admin',
        ]);

        $this->actingAs($premium, 'sanctum')
            ->getJson("/api/v1/exams/public/{$exam->id}")
            ->assertOk();
    }
}
