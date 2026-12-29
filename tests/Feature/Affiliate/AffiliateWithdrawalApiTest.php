<?php

namespace Tests\Feature\Affiliate;

use App\Models\Affiliate\AffiliatePromoter;
use App\Models\Affiliate\AffiliateWithdrawal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AffiliateWithdrawalApiTest extends TestCase
{
    use RefreshDatabase, \Tests\Traits\SkipsOnSqliteForeignKeys {
        \Tests\Traits\SkipsOnSqliteForeignKeys::refreshDatabase insteadof RefreshDatabase;
    }

    protected User $admin;
    protected AffiliatePromoter $promoter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->promoter = AffiliatePromoter::factory()->create();
    }

    /** @test */
    public function admin_can_list_withdrawals()
    {
        AffiliateWithdrawal::create([
            'promoter_id' => $this->promoter->id,
            'transaction_reference' => 'TEST-WTH-' . uniqid(),
            'amount' => 100.00,
            'fee' => 0,
            'net_amount' => 100.00,
            'payment_method' => 'telebirr',
            'payment_details' => ['phone' => '+251911223344'],
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->getJson('/api/v1/admin/affiliate/withdrawals');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.payment_details.phone', '+251911223344')
            ->assertJsonMissingPath('data.0.promoter.user.password')
            ->assertJsonMissingPath('data.0.promoter.user.email');
    }

    /** @test */
    public function admin_can_approve_withdrawal()
    {
        $withdrawal = AffiliateWithdrawal::create([
            'promoter_id' => $this->promoter->id,
            'transaction_reference' => 'TEST-WTH-' . uniqid(),
            'amount' => 100.00,
            'fee' => 0,
            'net_amount' => 100.00,
            'payment_method' => 'telebirr',
            'payment_phone' => '+251911223344',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/affiliate/withdrawals/{$withdrawal->id}/approve");

        $response->assertStatus(200);
        $this->assertEquals('approved', $withdrawal->fresh()->status);
    }

    /** @test */
    public function admin_can_mark_withdrawal_paid()
    {
        $withdrawal = AffiliateWithdrawal::create([
            'promoter_id' => $this->promoter->id,
            'transaction_reference' => 'TEST-WTH-' . uniqid(),
            'amount' => 100.00,
            'fee' => 0,
            'net_amount' => 100.00,
            'payment_method' => 'telebirr',
            'payment_phone' => '+251911223344',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/affiliate/withdrawals/{$withdrawal->id}/mark-paid", [
                'transaction_reference' => 'TXN-99999',
            ]);

        $response->assertStatus(200);
        $this->assertEquals('paid', $withdrawal->fresh()->status);
    }

    /** @test */
    public function admin_cannot_mark_withdrawal_paid_without_a_payment_reference()
    {
        $withdrawal = AffiliateWithdrawal::create([
            'promoter_id' => $this->promoter->id,
            'transaction_reference' => 'TEST-WTH-' . uniqid(),
            'amount' => 100.00,
            'fee' => 0,
            'net_amount' => 100.00,
            'payment_method' => 'telebirr',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/affiliate/withdrawals/{$withdrawal->id}/mark-paid");

        $response->assertStatus(422)
            ->assertJsonValidationErrors('transaction_reference');
        $this->assertEquals('approved', $withdrawal->fresh()->status);
    }

    /** @test */
    public function admin_can_reject_withdrawal()
    {
        $withdrawal = AffiliateWithdrawal::create([
            'promoter_id' => $this->promoter->id,
            'transaction_reference' => 'TEST-WTH-' . uniqid(),
            'amount' => 100.00,
            'fee' => 0,
            'net_amount' => 100.00,
            'payment_method' => 'telebirr',
            'payment_phone' => '+251911223344',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/v1/admin/affiliate/withdrawals/{$withdrawal->id}/reject", [
                'reason' => 'Insufficient balance',
            ]);

        $response->assertStatus(200);
        $this->assertEquals('rejected', $withdrawal->fresh()->status);
    }
}
