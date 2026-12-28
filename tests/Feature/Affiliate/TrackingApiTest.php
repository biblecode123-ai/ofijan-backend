<?php

namespace Tests\Feature\Affiliate;

use App\Jobs\Affiliate\DetectFraud;
use App\Models\Affiliate\AffiliateClick;
use App\Models\Affiliate\AffiliatePromoter;
use App\Models\Affiliate\AffiliateReferralLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TrackingApiTest extends TestCase
{
    use RefreshDatabase, \Tests\Traits\SkipsOnSqliteForeignKeys {
        \Tests\Traits\SkipsOnSqliteForeignKeys::refreshDatabase insteadof RefreshDatabase;
    }

    /** @test */
    public function it_tracks_a_click_with_valid_referral_code()
    {
        $promoter = AffiliatePromoter::factory()->create();
        $link = AffiliateReferralLink::factory()->create([
            'promoter_id' => $promoter->id,
            'code' => 'TEST123',
        ]);

        $response = $this->postJson('/api/v1/affiliate/track-click', [
            'code' => 'TEST123',
            'ip_address' => '192.168.1.1',
            'user_agent' => 'Mozilla/5.0 Test',
            'landing_page' => '/register',
        ]);

        $response->assertStatus(200);
    }

    /** @test */
    public function tracked_click_queues_targeted_fraud_evaluation(): void
    {
        Queue::fake();

        $promoter = AffiliatePromoter::factory()->create();
        AffiliateReferralLink::factory()->create([
            'promoter_id' => $promoter->id,
            'code' => 'FRAUDCHECK123',
        ]);

        $this->postJson('/api/v1/affiliate/track-click', [
            'code' => 'FRAUDCHECK123',
            'ip_address' => '203.0.113.12',
            'user_agent' => 'Mozilla/5.0',
        ])->assertOk();

        $click = AffiliateClick::query()->where('promoter_id', $promoter->id)->firstOrFail();

        Queue::assertPushed(DetectFraud::class, function (DetectFraud $job) use ($click) {
            return $job->clickId === $click->id;
        });
    }

    /** @test */
    public function it_tracks_click_without_referral_link()
    {
        $response = $this->postJson('/api/v1/affiliate/track-click', [
            'code' => 'INVALID-CODE',
            'ip_address' => '192.168.1.1',
        ]);

        $response->assertStatus(200);
    }

    /** @test */
    public function it_requires_code_for_tracking()
    {
        $response = $this->postJson('/api/v1/affiliate/track-click', []);

        $response->assertStatus(422);
    }
    /** @test */
    public function it_preserves_the_first_party_visitor_id_for_signup_attribution(): void
    {
        $promoter = AffiliatePromoter::factory()->create();
        AffiliateReferralLink::factory()->create([
            'promoter_id' => $promoter->id,
            'code' => 'VISITOR123',
        ]);

        $visitorId = '8f8b7f4a-9d62-4e0d-a9c2-7b3e4d9f1234';

        $this->postJson('/api/v1/affiliate/track-click', [
            'code' => 'VISITOR123',
            'visitor_id' => $visitorId,
            'landing_page' => '/register',
        ])->assertOk();

        $this->assertDatabaseHas('affiliate_clicks', [
            'visitor_id' => $visitorId,
        ]);

        $this->assertDatabaseHas('affiliate_visitors', [
            'visitor_id' => $visitorId,
            'promoter_id' => $promoter->id,
        ]);
    }

}
