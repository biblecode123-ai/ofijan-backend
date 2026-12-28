<?php

namespace Tests\Feature;

use App\Models\PointsLedger;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use Tests\Traits\SkipsOnSqliteForeignKeys;

class MyReferralStatsApiTest extends TestCase
{
    use RefreshDatabase, SkipsOnSqliteForeignKeys {
        SkipsOnSqliteForeignKeys::refreshDatabase insteadof RefreshDatabase;
    }

    public function test_authenticated_student_receives_a_working_referral_link_and_stats(): void
    {
        config(['app.frontend_url' => 'https://ofijan.com']);
        $student = User::factory()->create(['referral_code' => 'STUDENT123']);
        $referred = User::factory()->create([
            'referred_by' => $student->id,
            'is_active' => true,
        ]);

        PointsLedger::create([
            'user_id' => $student->id,
            'points' => 100,
            'source_type' => 'referral_register',
            'source_id' => $referred->id,
            'meta' => ['referred_user_id' => $referred->id],
        ]);

        Sanctum::actingAs($student);

        $response = $this->getJson('/api/v1/referrals/me');

        $response->assertOk()
            ->assertJsonPath('data.referral_code', 'STUDENT123')
            ->assertJsonPath('data.referral_link', 'https://ofijan.com/register?ref=STUDENT123')
            ->assertJsonPath('data.total_referrals', 1)
            ->assertJsonPath('data.active_referrals', 1)
            ->assertJsonPath('data.points_from_referrals', 100);
    }

    public function test_guest_cannot_access_personal_referral_details(): void
    {
        $this->getJson('/api/v1/referrals/me')->assertUnauthorized();
    }
}
