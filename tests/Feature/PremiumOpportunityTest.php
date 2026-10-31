<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * GET /api/v1/premium/opportunity — personalized Premium value summary.
 *
 *   - counts ONLY the authenticated student's department
 *   - published + active + non-empty Premium exams only
 *   - additional questions = total − (5 × exam) preview
 *   - price comes from the configured plans
 *   - approved Premium students see full-access status (no price)
 *   - pending / rejected / expired payment states are reported
 *   - no question content is exposed
 */
class PremiumOpportunityTest extends TestCase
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
        } catch (QueryException $e) {
            $this->markTestSkipped('Migrations not compatible with ' . DB::getDriverName() . ': ' . $e->getMessage());
        } catch (\BadMethodCallException $e) {
            $this->markTestSkipped('SQLite cannot drop foreign keys during migrations — requires MySQL');
        }
    }

    private int $catId;
    private int $creatorId;
    private int $ownDeptId;
    private int $otherDeptId;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.premium.min_questions' => 1]);
        config(['services.exam_access.premium_preview_limit' => 5]);

        $this->catId = (int) DB::table('exam_categories')->insertGetId([
            'name' => 'Opportunity Cat', 'slug' => 'opportunity-' . uniqid(),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $collegeId = (int) DB::table('colleges')->insertGetId([
            'name' => 'Opportunity College', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->ownDeptId = (int) DB::table('departments')->insertGetId([
            'name' => 'Opportunity Own', 'college_id' => $collegeId,
            'exam_category_id' => $this->catId,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->otherDeptId = (int) DB::table('departments')->insertGetId([
            'name' => 'Opportunity Other', 'college_id' => $collegeId,
            'exam_category_id' => $this->catId,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->creatorId = (int) DB::table('users')->insertGetId([
            'name' => 'Creator', 'email' => 'opp-' . uniqid() . '@test.local',
            'password' => bcrypt('secret'), 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function makeExam(array $overrides = [], int $questionCount = 10): int
    {
        $examId = (int) DB::table('exams')->insertGetId(array_merge([
            'exam_title' => 'Opportunity Exam ' . uniqid(),
            'category_id' => $this->catId,
            'department_id' => $this->ownDeptId,
            'total_time' => 60, 'passing_percentage' => 50,
            'is_active' => 1, 'is_premium' => 1, 'audience' => 'premium',
            'lifecycle_status' => null,
            'created_by' => $this->creatorId,
            'created_at' => now(), 'updated_at' => now(),
        ], $overrides));

        for ($i = 1; $i <= $questionCount; $i++) {
            $qId = (int) DB::table('questions')->insertGetId([
                'question_text' => 'Secret premium question ' . $i . ' ' . uniqid(),
                'question_type' => 'multiple_choice',
                'answer' => 'A', 'points' => 1, 'approved' => 1,
                'created_by' => $this->creatorId,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('exam_questions')->insert([
                'exam_id' => $examId, 'question_id' => $qId,
                'order_number' => $i, 'points' => 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        return $examId;
    }

    private function student(int $deptId, array $overrides = []): User
    {
        return User::factory()->create($overrides + ['department_id' => $deptId]);
    }

    private function approvedPremium(int $deptId): User
    {
        $user = $this->student($deptId);
        $plan = $this->premiumPlan();
        Subscription::create([
            'user_id' => $user->id, 'plan_id' => $plan->id,
            'start_date' => now()->subDays(5), 'end_date' => now()->addMonths(11),
            'status' => 'active', 'source' => 'admin',
        ]);

        return $user;
    }

    private function premiumPlan(): Plan
    {
        return Plan::firstOrCreate(
            ['name' => 'Premium Yearly'],
            ['price' => '1200.00', 'duration_days' => 365, 'is_active' => true],
        );
    }

    private function payload(User $user): array
    {
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/premium/opportunity');
        $response->assertOk();

        return $response->json('data');
    }

    public function test_free_student_sees_own_department_counts_and_additional_questions(): void
    {
        $this->premiumPlan();

        // Counted: two Premium exams in the student's department (10 + 3 q).
        $this->makeExam([], 10);
        $this->makeExam([], 3);

        // Excluded: another department, inactive, draft, free, and empty.
        $this->makeExam(['department_id' => $this->otherDeptId], 20);
        $this->makeExam(['is_active' => 0], 5);
        $this->makeExam(['lifecycle_status' => 'draft'], 7);
        $this->makeExam(['is_premium' => 0, 'audience' => 'public'], 4);
        $this->makeExam([], 0);

        $data = $this->payload($this->student($this->ownDeptId));

        $this->assertSame(2, $data['exams_count']);
        $this->assertSame(13, $data['total_questions']);
        $this->assertSame(5, $data['preview_per_exam']);
        // 5 saved on the 10-question exam + all 3 on the small one.
        $this->assertSame(8, $data['preview_questions']);
        $this->assertSame(5, $data['additional_questions']);

        $this->assertFalse($data['premium_active']);
        $this->assertTrue($data['premium_available']);
        $this->assertSame($this->ownDeptId, $data['department']['id']);

        // Configured price, not a hardcoded number.
        $this->assertSame(1200.0, (float) $data['price']['amount']);
        $this->assertSame('ETB', $data['price']['currency']);
        $this->assertSame('Premium Yearly', $data['price']['name']);
    }

    public function test_payload_never_contains_question_content(): void
    {
        $this->makeExam([], 6);

        $response = $this->actingAs($this->student($this->ownDeptId), 'sanctum')
            ->getJson('/api/v1/premium/opportunity');

        $response->assertOk();
        $content = $response->getContent();

        $this->assertStringNotContainsString('Secret premium question', $content);
        $this->assertStringNotContainsString('question_text', $content);
        $this->assertStringNotContainsString('"answer"', $content);
        $this->assertStringNotContainsString('explanation', $content);
    }

    public function test_approved_premium_student_sees_full_access_and_no_price(): void
    {
        $this->premiumPlan();
        $this->makeExam([], 10);

        $data = $this->payload($this->approvedPremium($this->ownDeptId));

        $this->assertTrue($data['premium_active']);
        $this->assertSame(1, $data['exams_count']);
        $this->assertSame(10, $data['total_questions']);
        $this->assertNull($data['price'], 'no purchase promotion for an active subscriber');
    }

    public function test_pending_and_rejected_payments_do_not_grant_full_access(): void
    {
        $this->premiumPlan();
        $this->makeExam([], 10);

        $user = $this->student($this->ownDeptId);

        SubscriptionPayment::create([
            'user_id' => $user->id,
            'plan_id' => $this->premiumPlan()->id,
            'amount' => '1200.00',
            'transaction_id' => 'OPP-PENDING-' . uniqid(),
            'status' => 'pending',
        ]);

        $pending = $this->payload($user);
        $this->assertFalse($pending['premium_active']);
        $this->assertTrue($pending['payment']['pending']);
        $this->assertNotNull($pending['price']);

        $payment = SubscriptionPayment::where('user_id', $user->id)->first();
        $payment->update(['status' => 'rejected', 'rejection_reason' => 'unreadable receipt']);

        $rejected = $this->payload($user);
        $this->assertFalse($rejected['premium_active']);
        $this->assertFalse($rejected['payment']['pending']);
        $this->assertTrue($rejected['payment']['rejected']);
    }

    public function test_expired_premium_is_reported_as_expired_not_active(): void
    {
        $this->premiumPlan();
        $this->makeExam([], 4);

        $user = $this->student($this->ownDeptId, [
            'is_premium' => true,
            'premium_expires_at' => now()->subDays(2),
        ]);

        $data = $this->payload($user);

        $this->assertFalse($data['premium_active']);
        $this->assertTrue($data['payment']['expired']);
        $this->assertNotNull($data['price']);
        $this->assertSame(4, $data['total_questions']);
    }

    public function test_empty_department_reports_zero_without_fake_numbers(): void
    {
        $this->premiumPlan();

        $data = $this->payload($this->student($this->otherDeptId));

        $this->assertSame(0, $data['exams_count']);
        $this->assertSame(0, $data['total_questions']);
        $this->assertSame(0, $data['additional_questions']);
    }

    public function test_department_is_taken_from_the_authenticated_record_and_ignored_from_the_query(): void
    {
        $this->makeExam([], 10);
        $this->makeExam(['department_id' => $this->otherDeptId], 20);

        $user = $this->student($this->ownDeptId);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/premium/opportunity?department_id=' . $this->otherDeptId);

        $response->assertOk();
        $data = $response->json('data');

        $this->assertSame($this->ownDeptId, $data['department']['id']);
        $this->assertSame(1, $data['exams_count']);
        $this->assertSame(10, $data['total_questions']);
    }

    public function test_counts_follow_publication_and_deactivation_changes(): void
    {
        $this->premiumPlan();
        $first = $this->makeExam([], 6);
        $this->makeExam([], 6);

        $user = $this->student($this->ownDeptId);
        $this->assertSame(2, $this->payload($user)['exams_count']);

        DB::table('exams')->where('id', $first)->update(['is_active' => 0]);
        $this->assertSame(1, $this->payload($user->fresh())['exams_count']);

        DB::table('exams')->where('id', $first)->update(['is_active' => 1]);
        $this->assertSame(2, $this->payload($user->fresh())['exams_count']);
    }
}
