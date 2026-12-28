<?php

namespace Tests\Feature;

use App\Models\PointsLedger;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use Tests\Traits\SkipsOnSqliteForeignKeys;

class ReferralManagementApiTest extends TestCase
{
    use RefreshDatabase, SkipsOnSqliteForeignKeys {
        SkipsOnSqliteForeignKeys::refreshDatabase insteadof RefreshDatabase;
    }

    public function test_admin_can_view_real_referred_student_and_reward_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $referrer = User::factory()->create(['referral_code' => 'REALREF123']);
        $referred = User::factory()->create(['referred_by' => $referrer->id]);

        PointsLedger::create([
            'user_id' => $referrer->id,
            'points' => 100,
            'source_type' => 'referral_register',
            'source_id' => $referred->id,
            'meta' => ['referred_user_id' => $referred->id],
        ]);

        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/v1/referrals/management?status=completed');

        $response->assertOk()
            ->assertJsonPath('data.data.0.referrer_id', $referrer->id)
            ->assertJsonPath('data.data.0.referred_user_id', $referred->id)
            ->assertJsonPath('data.data.0.referral_code', 'REALREF123')
            ->assertJsonPath('data.data.0.points_awarded', 100)
            ->assertJsonPath('data.data.0.status', 'completed');
    }
}
