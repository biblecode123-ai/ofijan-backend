<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PremiumAccessAuditTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_valid_legacy_premium_entitlement_cannot_be_revoked_by_the_audit(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create([
            'is_premium' => true,
            'premium_expires_at' => now()->addDays(30),
        ]);

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/premium-audit/users/{$user->id}/revoke", [
                'reason' => 'Legacy entitlement requires manual verification.',
                'confirmation' => 'REVOKE_PREMIUM',
            ])
            ->assertStatus(422);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_premium' => true,
        ]);

        $this->assertDatabaseMissing('premium_access_audit_logs', [
            'user_id' => $user->id,
            'action' => 'revoked',
        ]);
    }

    /** @test */
    public function an_active_payment_subscription_cannot_be_revoked_without_a_payment_record(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => null,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDays(30),
            'status' => 'active',
            'source' => 'payment',
        ]);

        $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/premium-audit/users/{$user->id}/revoke", [
                'reason' => 'Active subscription needs payment reconciliation.',
                'confirmation' => 'REVOKE_PREMIUM',
            ])
            ->assertStatus(422);

        $this->assertDatabaseHas('subscriptions', [
            'id' => $subscription->id,
            'status' => 'active',
        ]);
    }
}
