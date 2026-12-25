<?php

namespace Tests\\Unit\\Affiliate;

use App\\Models\\Affiliate\\AffiliatePromoter;
use App\\Models\\Affiliate\\AffiliateReferralLink;
use App\\Models\\Affiliate\\AffiliateUserAttribution;
use App\\Models\\User;
use App\\Services\\Affiliate\\AttributionService;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Tests\\TestCase;

class AttributionServiceTest extends TestCase
{
    use RefreshDatabase, \\Tests\\Traits\\SkipsOnSqliteForeignKeys {
        \\Tests\\Traits\\SkipsOnSqliteForeignKeys::refreshDatabase insteadof RefreshDatabase;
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
