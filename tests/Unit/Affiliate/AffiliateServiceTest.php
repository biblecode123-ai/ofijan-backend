<?php

namespace Tests\Unit\Affiliate;

use App\Models\Affiliate\AffiliatePromoter;
use App\Models\Affiliate\AffiliateWallet;
use App\Models\User;
use App\Services\Affiliate\AffiliateService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AffiliateServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AffiliateService $affiliateService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->affiliateService = app(AffiliateService::class);
    }

    /** @test */
    public function it_creates_a_promoter_with_wallet()
    {
        $user = User::factory()->create();

        $promoter = $this->affiliateService->create([
            'user_id' => $user->id,
            'payment_email' => 'promoter@example.com',
        ], $user);

        $this->assertDatabaseHas('affiliate_promoters', [
            'id' => $promoter->id,
            'user_id' => $user->id,
            'promoter_code' => $promoter->promoter_code,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('affiliate_wallets', [
            'promoter_id' => $promoter->id,
        ]);

        $this->assertNotEmpty($promoter->promoter_code);
        $this->assertEquals('pending', $promoter->status);
    }

    /** @test */
    public function it_bounds_pagination_and_ignores_unapproved_sort_parameters()
    {
        AffiliatePromoter::factory()->create();

        $paginator = $this->affiliateService->getPaginated([
            'per_page' => 5000,
            'sort_by' => 'not_a_real_column',
            'sort_dir' => 'sideways',
        ]);

        $this->assertSame(100, $paginator->perPage());
        $this->assertSame(1, $paginator->total());
    }

    /** @test */
    public function it_can_suspend_a_promoter()
    {
        $promoter = AffiliatePromoter::factory()->create(['status' => 'active']);

        $this->affiliateService->suspend($promoter->id);

        $this->assertEquals('suspended', $promoter->fresh()->status);
    }

    /** @test */
    public function it_can_activate_a_promoter()
    {
        $promoter = AffiliatePromoter::factory()->suspended()->create();

        $this->affiliateService->activate($promoter->id, User::factory()->create());

        $this->assertEquals('active', $promoter->fresh()->status);
    }

    /** @test */
    public function it_can_soft_delete_and_restore_a_promoter()
    {
        $promoter = AffiliatePromoter::factory()->create();

        $this->affiliateService->delete($promoter->id);
        $this->assertSoftDeleted('affiliate_promoters', ['id' => $promoter->id]);

        $this->affiliateService->restore($promoter->id);
        $this->assertDatabaseHas('affiliate_promoters', [
            'id' => $promoter->id,
            'deleted_at' => null,
        ]);
    }

    /** @test */
    public function it_finds_promoter_by_user_id()
    {
        $user = User::factory()->create();
        $promoter = AffiliatePromoter::factory()->create(['user_id' => $user->id]);

        $found = $this->affiliateService->findByUser($user->id);

        $this->assertEquals($promoter->id, $found->id);
    }

    /** @test */
    public function it_throws_when_duplicate_user()
    {
        $user = User::factory()->create();
        AffiliatePromoter::factory()->create(['user_id' => $user->id]);

        $this->expectException(\InvalidArgumentException::class);

        $this->affiliateService->create([
            'user_id' => $user->id,
        ], $user);
    }
}
