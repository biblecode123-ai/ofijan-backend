<?php

namespace Tests\Unit\Affiliate;

use App\Models\Affiliate\AffiliateAdRevenue;
use App\Models\Affiliate\AffiliateCommission;
use App\Models\Affiliate\AffiliatePromoter;
use App\Models\Affiliate\AffiliateSetting;
use App\Models\User;
use App\Services\Affiliate\CommissionService;
use App\Services\Affiliate\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommissionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected CommissionService $commissionService;
    protected AffiliatePromoter $promoter;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->commissionService = app(CommissionService::class);
        $this->admin = User::factory()->admin()->create();
        $this->promoter = AffiliatePromoter::factory()->create();

        AffiliateSetting::create([
            'key' => 'holding_days', 'value' => '30', 'type' => 'integer',
            'is_active' => true, 'created_by' => $this->admin->id,
        ]);
    }

    /** @test */
    public function it_releases_commissions_past_holding_period()
    {
        // Create commission from 31 days ago (past the 30-day holding period)
        $commission = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 50.00, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending',
            'description' => 'Old commission',
        ]);
        $commission->forceFill(['created_at' => now()->subDays(31)])->save();

        $wallet = app(WalletService::class)->getOrCreate($this->promoter->id);
        $wallet->update(['pending_balance' => 50, 'lifetime_earnings' => 50]);

        $count = $this->commissionService->releasePending();
        $retryCount = $this->commissionService->releasePending();

        $this->assertEquals(1, $count);
        $this->assertEquals(0, $retryCount);
        $this->assertEquals('approved', $commission->fresh()->status);
        $this->assertNotNull($commission->fresh()->approved_at);
        $wallet->refresh();
        $this->assertEquals(0, $wallet->pending_balance);
        $this->assertEquals(50, $wallet->approved_balance);
    }

    /** @test */
    public function it_does_not_release_recent_commissions()
    {
        // Create commission from today (within holding period)
        $commission = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 50.00, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending',
            'description' => 'Recent commission',
        ]);

        $count = $this->commissionService->releasePending();

        $this->assertEquals(0, $count);
        $this->assertEquals('pending', $commission->fresh()->status);
    }

    /** @test */
    public function it_releases_only_pending_commissions()
    {
        // Create one old pending (should release)
        $oldPending = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 100, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending',
            'description' => 'Old pending',
        ]);
        $oldPending->forceFill(['created_at' => now()->subDays(31)])->save();

        // Create old approved (should NOT change)
        $approved = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 200, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'approved',
            'description' => 'Old approved',
        ]);
        $approved->forceFill(['created_at' => now()->subDays(31)])->save();

        $count = $this->commissionService->releasePending();

        $this->assertEquals(1, $count);
        $this->assertEquals('approved', $approved->fresh()->status); // Unchanged
    }

    /** @test */
    public function it_uses_settings_for_holding_days()
    {
        // Update through the settings service so the cache is invalidated
        // using the same supported path as production settings changes.
        $settings = app(\App\Services\Affiliate\SettingsService::class);
        $settings->set('holding_days', '7', 'integer');
        $this->assertSame(7, $settings->getHoldingDays());
        // Updating a setting must preserve its original creator.
        $this->assertSame($this->admin->id, AffiliateSetting::where('key', 'holding_days')->value('created_by'));

        // Commission from 10 days ago
        $commission = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 75.00, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending',
            'description' => '10 day old commission',
        ]);
        // created_at is guarded by the model, so set it explicitly for this test.
        $commission->forceFill(['created_at' => now()->subDays(10)])->save();

        $count = $this->commissionService->releasePending();

        $this->assertEquals(1, $count);
        $this->assertEquals('approved', $commission->fresh()->status);
    }

    /** @test */
    public function approve_commission_records_admin_and_timestamp()
    {
        $admin = User::factory()->create();
        $commission = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 100.00, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending', 'description' => 'Test',
        ]);

        $this->commissionService->approve($commission->id, $admin->id);

        $commission->refresh();
        $this->assertEquals('approved', $commission->status);
        $this->assertEquals($admin->id, $commission->approved_by);
        $this->assertNotNull($commission->approved_at);
    }

    /** @test */
    public function reject_commission_records_notes()
    {
        $admin = User::factory()->admin()->create();
        $commission = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 50.00, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending', 'description' => 'Test',
        ]);

        $this->commissionService->reject($commission->id, 'Fraudulent activity', $admin->id);

        $commission->refresh();
        $this->assertEquals('rejected', $commission->status);
        $this->assertEquals('Fraudulent activity', $commission->admin_notes);
    }

    /** @test */
    public function mark_as_paid_records_transaction_reference()
    {
        $commission = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 100.00, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'approved', 'description' => 'Test',
        ]);

        $this->commissionService->markAsPaid($commission->id, 'TXN-REF-001');

        $commission->refresh();
        $this->assertEquals('paid', $commission->status);
        $this->assertEquals('TXN-REF-001', $commission->transaction_reference);
        $this->assertNotNull($commission->paid_at);
    }

    /** @test */
    public function promoter_can_filter_commissions_by_type_and_status()
    {
        AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 30, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending', 'description' => 'Ad 1',
        ]);
        AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'bonus', 'amount' => 50, 'commission_rate' => 100,
            'currency' => 'ETB', 'status' => 'approved', 'description' => 'Bonus 1',
        ]);

        $results = $this->commissionService->getByPromoter(
            $this->promoter->id,
            ['type' => 'bonus', 'status' => 'approved']
        );

        $this->assertEquals(1, $results->total());
        $this->assertEquals('bonus', $results->first()->type);
    }

    /** @test */
    public function it_handles_multiple_wallet_movements()
    {
        // Simulate full lifecycle: pending → approved → paid with wallet tracking
        $wallet = app(WalletService::class)
            ->getOrCreate($this->promoter->id);
        $wallet->update(['pending_balance' => 100, 'lifetime_earnings' => 100]);

        $commission1 = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 40.00, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending', 'description' => 'Ad 1',
        ]);
        $commission2 = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 60.00, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending', 'description' => 'Ad 2',
        ]);

        // Approve both
        $this->commissionService->approve($commission1->id, $this->admin->id);
        $this->commissionService->approve($commission2->id, $this->admin->id);

        $wallet = $this->promoter->wallet->fresh();
        $this->assertEquals(0, $wallet->pending_balance);
        $this->assertEquals(100, $wallet->approved_balance);

        // Pay first one
        $this->commissionService->markAsPaid($commission1->id, 'TXN-1');

        $wallet = $this->promoter->wallet->fresh();
        $this->assertEquals(60, $wallet->approved_balance);
        $this->assertEquals(40, $wallet->paid_balance);
        $this->assertEquals(40, $wallet->lifetime_paid);
    }

    /** @test */
    public function repeated_approval_moves_wallet_balance_only_once()
    {
        $wallet = app(WalletService::class)->getOrCreate($this->promoter->id);
        $wallet->update(['pending_balance' => 100, 'lifetime_earnings' => 100]);

        $commission = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 100, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending', 'description' => 'Retry test',
        ]);

        $this->commissionService->approve($commission->id, $this->admin->id);
        $this->commissionService->approve($commission->id, $this->admin->id);

        $wallet->refresh();
        $this->assertSame('approved', $commission->fresh()->status);
        $this->assertEquals(0, $wallet->pending_balance);
        $this->assertEquals(100, $wallet->approved_balance);
    }

    /** @test */
    public function repeated_rejection_deducts_wallet_balance_only_once()
    {
        $wallet = app(WalletService::class)->getOrCreate($this->promoter->id);
        $wallet->update(['pending_balance' => 100, 'lifetime_earnings' => 100]);

        $commission = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 100, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'pending', 'description' => 'Retry test',
        ]);

        $this->commissionService->reject($commission->id, 'Rejected', $this->admin->id);
        $this->commissionService->reject($commission->id, 'Rejected again', $this->admin->id);

        $wallet->refresh();
        $this->assertSame('rejected', $commission->fresh()->status);
        $this->assertEquals(0, $wallet->pending_balance);
        $this->assertEquals(0, $wallet->lifetime_earnings);
    }

    /** @test */
    public function repeated_payment_confirmation_moves_wallet_balance_only_once()
    {
        $wallet = app(WalletService::class)->getOrCreate($this->promoter->id);
        $wallet->update(['approved_balance' => 100]);

        $commission = AffiliateCommission::create([
            'promoter_id' => $this->promoter->id,
            'type' => 'ad', 'amount' => 100, 'commission_rate' => 50,
            'currency' => 'ETB', 'status' => 'approved', 'description' => 'Retry test',
        ]);

        $this->commissionService->markAsPaid($commission->id, 'TXN-RETRY');
        $this->commissionService->markAsPaid($commission->id, 'TXN-RETRY');

        $wallet->refresh();
        $this->assertSame('paid', $commission->fresh()->status);
        $this->assertEquals(0, $wallet->approved_balance);
        $this->assertEquals(100, $wallet->paid_balance);
        $this->assertEquals(100, $wallet->lifetime_paid);
    }

    /** @test */
    public function creating_ad_commission_twice_credits_wallet_only_once()
    {
        $user = User::factory()->create();
        $revenue = AffiliateAdRevenue::create([
            'user_id' => $user->id,
            'promoter_id' => $this->promoter->id,
            'revenue_date' => now()->subDay()->toDateString(),
            'page_views' => 1000,
            'rpm' => 2.5,
            'estimated_revenue' => 2.5,
            'commission_rate' => 50,
            'commission_amount' => 1.25,
            'currency' => 'ETB',
        ]);

        $first = $this->commissionService->createFromAdRevenue($revenue);
        $second = $this->commissionService->createFromAdRevenue($revenue);

        $wallet = $this->promoter->wallet->fresh();
        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, AffiliateCommission::where('source_type', AffiliateAdRevenue::class)
            ->where('source_id', $revenue->id)->count());
        $this->assertEquals(1.25, $wallet->pending_balance);
        $this->assertEquals(1.25, $wallet->lifetime_earnings);
    }

    /** @test */
    public function creating_a_setting_without_an_authenticated_user_uses_null_creator()
    {
        $setting = app(\App\Services\Affiliate\SettingsService::class)
            ->set('system_created_setting', 'enabled', 'string');

        $this->assertNull($setting->created_by);
        $this->assertDatabaseHas('affiliate_settings', [
            'key' => 'system_created_setting',
            'created_by' => null,
        ]);
    }


}
