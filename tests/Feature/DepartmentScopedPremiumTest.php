<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\UserReward;
use App\Models\Subscription;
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
        $this->assertFalse(DepartmentPremiumService::hasAccess($user, $this->departmentB));
    }

    public function test_free_launch_keeps_global_access_while_payments_are_disabled(): void
    {
        $user = User::factory()->create(['department_id' => null]);
        SystemSetting::set('payments_enabled', false);

        $this->assertTrue(DepartmentPremiumService::hasAccess($user, $this->departmentA));
        $this->assertTrue(DepartmentPremiumService::hasAccess($user, null));
    }
}
