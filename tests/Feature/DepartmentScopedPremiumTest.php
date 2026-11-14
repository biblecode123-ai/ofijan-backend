<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\UserReward;
use App\Models\Subscription;
use App\Services\SubscriptionPaymentService;
use App\Services\DepartmentPremiumService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DepartmentScopedPremiumTest extends TestCase
{
    use RefreshDatabase;

    private int $departmentA;
    private int $departmentB;

    protected function setUp(): void
    {
        parent::setUp();

        $categoryId = (int) DB::table('exam_categories')->insertGetId([
            'name' => 'Premium Scope Category',
            'slug' => 'premium-scope-' . uniqid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $collegeId = (int) DB::table('colleges')->insertGetId([
            'name' => 'Premium Scope College',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->departmentA = (int) DB::table('departments')->insertGetId([
            'name' => 'Premium Scope A',
            'college_id' => $collegeId,
            'exam_category_id' => $categoryId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->departmentB = (int) DB::table('departments')->insertGetId([
            'name' => 'Premium Scope B',
            'college_id' => $collegeId,
            'exam_category_id' => $categoryId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        SystemSetting::set('payments_enabled', true);
    }

    private function premiumPlan(): Plan
    {
        return Plan::create([
            'name' => 'Premium Annual ' . uniqid(),
            'price' => 250,
            'duration_days' => 365,
            'is_active' => true,
        ]);
    }

    public function test_public_exam_catalogue_uses_sanctum_bearer_identity_for_premium_audience(): void
    {
        $user = User::factory()->create([
            'department_id' => $this->departmentA,
        ]);
        $plan = $this->premiumPlan();

        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'department_id' => $this->departmentA,
            'start_date' => now()->subDay(),
            'end_date' => now()->addYear(),
            'status' => 'active',
            'source' => 'payment',
        ]);

        $category = ExamCategory::factory()->create();
        $exam = Exam::factory()->create([
            'category_id' => $category->id,
            'department_id' => $this->departmentA,
            'created_by' => $user->id,
            'is_premium' => true,
            'audience' => 'premium',
        ]);

        // Use a real bearer token instead of Sanctum::actingAs(): this proves
        // the public route explicitly resolves the Sanctum guard even though
        // the route itself intentionally has no auth:sanctum middleware.
        $token = $user->createToken('premium-catalogue-test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/exams/public?dept_id=' . $this->departmentA);

        $response->assertOk();
        $response->assertJsonFragment([
            'id' => $exam->id,
            'audience' => 'premium',
        ]);
    }

    public function test_paid_subscription_unlocks_only_its_recorded_department(): void
    {
        $user = User::factory()->create([
            'department_id' => $this->departmentA,
            'is_premium' => true,
            'premium_expires_at' => now()->addYear(),
        ]);
        $plan = $this->premiumPlan();

        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'department_id' => $this->departmentA,
            'start_date' => now()->subDay(),
            'end_date' => now()->addYear(),
            'status' => 'active',
            'source' => 'payment',
        ]);

        $this->assertTrue(DepartmentPremiumService::hasAccess($user, $this->departmentA));
        $this->assertTrue($user->isPremium());
        $this->assertFalse(DepartmentPremiumService::hasAccess($user, $this->departmentB));
    }

    public function test_legacy_global_premium_flag_and_unscoped_subscription_do_not_grant_paid_access(): void
    {
        $user = User::factory()->create([
            'department_id' => $this->departmentA,
            'is_premium' => true,
            'premium_expires_at' => now()->addYear(),
        ]);
        $plan = $this->premiumPlan();

        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'department_id' => null,
            'start_date' => now()->subDay(),
            'end_date' => now()->addYear(),
            'status' => 'active',
            'source' => 'payment',
        ]);

        $this->assertFalse(DepartmentPremiumService::hasAccess($user, $this->departmentA));
        $this->assertFalse($user->isPremium());
    }

    public function test_payment_department_snapshot_is_copied_to_subscription_and_not_transferred(): void
    {
        $user = User::factory()->create(['department_id' => $this->departmentA]);
        $plan = $this->premiumPlan();
        config(['services.premium.min_questions' => 0]);

        $payments = app(SubscriptionPaymentService::class);
        $payment = $payments->createPayment($user, ['plan_id' => $plan->id]);

        $this->assertSame($this->departmentA, (int) $payment->department_id);

        $payments->approvePayment($payment->id);

        $subscription = Subscription::where('subscription_payment_id', $payment->id)->firstOrFail();
        $this->assertSame($this->departmentA, (int) $subscription->department_id);
        $this->assertTrue(DepartmentPremiumService::hasAccess($user, $this->departmentA));

        // A later profile change must not rewrite the purchase snapshot or
        // make the old department subscription follow the student.
        $user->update(['department_id' => $this->departmentB]);
        $this->assertSame($this->departmentA, (int) $subscription->fresh()->department_id);
        $this->assertFalse(DepartmentPremiumService::hasAccess($user, $this->departmentA));
        $this->assertFalse(DepartmentPremiumService::hasAccess($user, $this->departmentB));
    }

    public function test_points_reward_unlocks_only_its_recorded_department(): void
    {
        $user = User::factory()->create(['department_id' => $this->departmentA]);

        UserReward::create([
            'user_id' => $user->id,
            'department_id' => $this->departmentA,
            'reward_type' => 'premium_30_days',
            'status' => 'active',
            'start_date' => now()->subDay(),
            'end_date' => now()->addDays(29),
            'source' => 'points_redemption',
            'meta' => ['duration_days' => 30],
        ]);

        $this->assertTrue(DepartmentPremiumService::hasAccess($user, $this->departmentA));
        $this->assertTrue($user->isPremium());
        $this->assertFalse(DepartmentPremiumService::hasAccess($user, $this->departmentB));
    }

    public function test_disabling_payments_never_grants_premium_entitlement(): void
    {
        $user = User::factory()->create(['department_id' => $this->departmentA]);
        SystemSetting::set('payments_enabled', false);

        $this->assertFalse(DepartmentPremiumService::isFreeLaunch());
        $this->assertFalse(DepartmentPremiumService::hasAccess($user, $this->departmentA));
        $this->assertFalse($user->fresh()->isPremium());
        $this->assertNull(DepartmentPremiumService::expiresAt($user, $this->departmentA));
    }

    public function test_payment_setting_does_not_remove_free_user_limits(): void
    {
        SystemSetting::set('payments_enabled', false);
        SystemSetting::set('non_premium_question_limit', 10);
        SystemSetting::set('non_premium_exam_limit_per_day', 5);

        $this->assertSame(10, SystemSetting::getNonPremiumQuestionLimit());
        $this->assertSame(5, SystemSetting::getNonPremiumExamLimitPerDay());
    }
}
