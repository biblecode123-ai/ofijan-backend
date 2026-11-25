<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Services\DepartmentPremiumService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LegacySubscriptionTest extends TestCase
{
    use DatabaseTransactions;

    public function testLegacySubscriptionWithNullDepartmentGrantsAccess()
    {
        $user = User::factory()->create();
        $department = Department::factory()->create();
        $user->department_id = $department->id;
        $user->save();

        $plan = Plan::factory()->create(['price' => 100, 'name' => 'Premium Plan']);

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'department_id' => null, // Legacy subscription
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
            'status' => 'active',
            'source' => 'manual',
        ]);

        $this->assertTrue(DepartmentPremiumService::hasAccess($user, $department->id), 'Legacy subscription should grant access');
    }
}
