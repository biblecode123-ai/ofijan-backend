<?php

namespace Tests\Unit\Affiliate;

use App\Models\Affiliate\AffiliatePromoter;
use App\Models\Affiliate\AffiliateSetting;
use App\Models\Affiliate\AffiliateWallet;
use App\Models\Affiliate\AffiliateWithdrawal;
use App\Models\User;
use App\Services\Affiliate\WithdrawalService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class WithdrawalServiceTest extends TestCase
{
    use RefreshDatabase;

    protected WithdrawalService $withdrawalService;
    protected AffiliatePromoter $promoter;
    protected AffiliateWallet $wallet;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withdrawalService = app(WithdrawalService::class);
        $this->admin = User::factory()->admin()->create();
        $this->promoter = AffiliatePromoter::factory()->create();
        $this->wallet = app(\App\Services\Affiliate\WalletService::class)
            ->getOrCreate($this->promoter->id);

        AffiliateSetting::create([
            'key' => 'minimum_withdrawal',
            'value' => '100',
            'type' => 'integer',
            'is_active' => true,
            'created_by' => $this->admin->id,
        ]);
    }

    private function createWithdrawal(string $status, float $amount = 100): AffiliateWithdrawal
    {
        return AffiliateWithdrawal::create([
            'promoter_id' => $this->promoter->id,
            'transaction_reference' => 'WTH-' . Str::upper(Str::random(12)),
            'amount' => $amount,
            'fee' => 0,
            'net_amount' => $amount,
            'payment_method' => 'bank',
            'payment_details' => ['account' => 'test'],
            'status' => $status,
        ]);
    }

    /** @test */
    public function promoter_withdrawal_pagination_is_clamped_to_safe_bounds()
    {
        $this->assertSame(100, $this->withdrawalService
            ->getByPromoter($this->promoter->id, ['per_page' => 500])
            ->perPage());

        $this->assertSame(1, $this->withdrawalService
            ->getByPromoter($this->promoter->id, ['per_page' => 0])
            ->perPage());
    }

    /** @test */
    public function admin_withdrawal_pagination_is_clamped_to_safe_bounds()
    {
        $this->assertSame(100, $this->withdrawalService
            ->getAll(['per_page' => 500])
            ->perPage());

        $this->assertSame(1, $this->withdrawalService
            ->getAll(['per_page' => -5])
            ->perPage());
    }

    /** @test */
    public function repeated_withdrawal_payment_moves_wallet_balance_only_once()
    {
        $this->wallet->update(['approved_balance' => 100]);
        $withdrawal = $this->createWithdrawal('approved');

        $this->withdrawalService->markAsPaid($withdrawal->id, 'BANK-TXN-1');
        $this->withdrawalService->markAsPaid($withdrawal->id, 'BANK-TXN-1');

        $this->wallet->refresh();
        $this->assertSame('paid', $withdrawal->fresh()->status);
        $this->assertEquals(0, $this->wallet->approved_balance);
        $this->assertEquals(100, $this->wallet->paid_balance);
        $this->assertEquals(100, $this->wallet->lifetime_paid);
    }

    /** @test */
    public function withdrawal_request_respects_amount_already_reserved_by_open_withdrawals()
    {
        $this->wallet->update(['approved_balance' => 150]);
        $this->createWithdrawal('pending', 100);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Insufficient withdrawable balance');

        $this->withdrawalService->request($this->promoter->id, [
            'amount' => 100,
            'payment_method' => 'bank',
            'payment_details' => ['account' => 'test'],
        ]);
    }

    /** @test */
    public function repeated_approval_and_rejection_do_not_change_withdrawal_twice()
    {
        $pending = $this->createWithdrawal('pending');
        $this->withdrawalService->approve($pending->id, $this->admin->id);
        $this->withdrawalService->approve($pending->id, $this->admin->id);
        $this->assertSame('approved', $pending->fresh()->status);

        $rejected = $this->createWithdrawal('pending');
        $this->withdrawalService->reject($rejected->id, 'Invalid details', $this->admin->id);
        $this->withdrawalService->reject($rejected->id, 'Retry', $this->admin->id);
        $this->assertSame('rejected', $rejected->fresh()->status);
    }
}
