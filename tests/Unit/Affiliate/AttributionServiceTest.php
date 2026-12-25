<?php

namespace Tests\Unit\Affiliate;

use App\Models\Affiliate\AffiliatePromoter;
use App\Models\Affiliate\AffiliateReferralLink;
use App\Models\Affiliate\AffiliateUserAttribution;
use App\Models\User;
use App\Services\Affiliate\AttributionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttributionServiceTest extends TestCase
{
    use RefreshDatabase, \Tests\Traits\SkipsOnSqliteForeignKeys {
        \Tests\Traits\SkipsOnSqliteForeignKeys::refreshDatabase insteadof RefreshDatabase;
    }

    public function test_a_promoter_cannot_receive_credit_for_their_own_link(): void
    {
        $user = User::factory()->create();
        $promoter = AffiliatePromoter::factory()->create(['user_id' => $user->id]);
        AffiliateReferralLink::factory()->create([
            'promoter_id' => $promoter->id,
            'code' => 'SELFATTRIB',
            'is_active' => true,
        ]);

        $result = app(AttributionService::class)->attributeUser($user, 'SELFATTRIB');

        $this->assertNull($result);
        $this->assertDatabaseMissing('affiliate_user_attributions', [
            'user_id' => $user->id,
        ]);
    }

    public function test_explicit_student_referral_code_does_not_fall_back_to_an_old_affiliate_click(): void
    {
        $promoterUser = User::factory()->create();
        $promoter = AffiliatePromoter::factory()->create(['user_id' => $promoterUser->id]);
        $link = AffiliateReferralLink::factory()->create(['promoter_id' => $promoter->id]);
        $visitorId = '8f8b7f4a-9d62-4e0d-a9c2-7b3e4d9f1234';

        \App\Models\Affiliate\AffiliateClick::create([
            'referral_link_id' => $link->id,
            'promoter_id' => $promoter->id,
            'visitor_id' => $visitorId,
            'ip_address' => '192.0.2.10',
            'user_agent' => 'Test browser',
            'clicked_at' => now(),
        ]);

        $student = User::factory()->create();
        $result = app(AttributionService::class)->attributeUser($student, 'STUDENTREF', $visitorId);

        $this->assertNull($result);
        $this->assertDatabaseMissing('affiliate_user_attributions', [
            'user_id' => $student->id,
        ]);
    }

    public function test_a_valid_affiliate_link_is_attributed_to_another_student(): void
    {
        $promoterUser = User::factory()->create();
        $student = User::factory()->create();
        $promoter = AffiliatePromoter::factory()->create(['user_id' => $promoterUser->id]);
        $link = AffiliateReferralLink::factory()->create([
            'promoter_id' => $promoter->id,
            'code' => 'VALIDATTRIB',
            'is_active' => true,
        ]);

        $result = app(AttributionService::class)->attributeUser($student, 'VALIDATTRIB');

        $this->assertNotNull($result);
        $this->assertSame($promoter->id, $result->promoter_id);
        $this->assertSame($link->id, $result->referral_link_id);
        $this->assertSame('referral_link', $result->source);
    }
}
