<?php

namespace Tests\Feature\Ads;

use App\Models\AdEvent;
use App\Models\AdMedia;
use App\Services\Ads\AdViewer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * GET /api/v1/ads/active/{placement}: eligibility, targeting, Premium,
 * legacy names, one item per advertiser and frequency caps.
 */
class AdDeliveryTest extends TestCase
{
    use RefreshDatabase;
    use AdsTestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAds();
    }

    public function test_running_campaign_is_served_with_contract_shape_and_no_internal_fields(): void
    {
        [$campaign, $creative] = $this->liveCampaign();

        $res = $this->getAds('site_footer_banner')->assertOk();
        $res->assertJsonPath('meta.placement', 'site_footer_banner')
            ->assertJsonPath('meta.ad_free', false)
            ->assertJsonPath('data.0.id', 'c'.$creative->id)
            ->assertJsonPath('data.0.source', 'campaign')
            ->assertJsonPath('data.0.campaign_id', $campaign->id)
            ->assertJsonPath('data.0.placement', 'header')
            ->assertJsonPath('data.0.placement_key', 'site_footer_banner')
            ->assertJsonPath('data.0.click_url', 'https://sponsor.example.com/landing')
            ->assertJsonPath('data.0.sponsor_name', $campaign->advertiser->company_name)
            ->assertJsonPath('data.0.display.aspect_ratio', '8:1');
        $item = $res->json('data.0');
        $this->assertNotEmpty($item['tracking_token']);
        $this->assertStringStartsWith('http', $item['media_url']);
        foreach (['creator', 'created_by', 'email', 'internal_notes', 'payment_status', 'agreement'] as $hidden) {
            $this->assertArrayNotHasKey($hidden, $item);
        }
        // Served is counted in the daily rollup.
        $this->assertSame(1, (int) DB::table('ad_campaign_daily_statistics')->where('campaign_id', $campaign->id)->value('served'));
    }

    public function test_premium_user_always_gets_an_empty_ad_free_list(): void
    {
        $this->liveCampaign();
        $this->legacyAd();
        $premium = $this->premiumStudent();
        $this->actingAs($premium, 'sanctum');

        $this->getAds('site_footer_banner')->assertOk()
            ->assertJsonPath('meta.ad_free', true)
            ->assertJsonCount(0, 'data');
        // A client header cannot turn a free user into Premium or back.
        $this->getAds('header', [], ['X-Premium' => '0'])->assertJsonPath('meta.ad_free', true)->assertJsonCount(0, 'data');
    }

    public function test_audience_targeting_guest_vs_registered_free(): void
    {
        [, $guestOnly] = $this->liveCampaign(['targeting' => [['audience', 'guest', 'include']]]);
        [, $membersOnly] = $this->liveCampaign(['targeting' => [['audience', 'registered_free', 'include']]]);

        $ids = collect($this->getAds('site_footer_banner')->json('data'))->pluck('id');
        $this->assertTrue($ids->contains('c'.$guestOnly->id));
        $this->assertFalse($ids->contains('c'.$membersOnly->id));

        $this->actingAs($this->student(), 'sanctum');
        $ids = collect($this->getAds('site_footer_banner')->json('data'))->pluck('id');
        $this->assertFalse($ids->contains('c'.$guestOnly->id));
        $this->assertTrue($ids->contains('c'.$membersOnly->id));
    }

    public function test_department_targeting_uses_the_user_record_not_the_query_for_logged_in_users(): void
    {
        $deptA = $this->department();
        $deptB = $this->department();
        [, $creative] = $this->liveCampaign(['targeting' => [['department', (string) $deptA, 'include']]]);

        // Guest: the page's department_id may be used for targeting.
        $this->getAds('site_footer_banner', ['department_id' => $deptA])->assertJsonPath('data.0.id', 'c'.$creative->id);
        $this->getAds('site_footer_banner', ['department_id' => $deptB])->assertJsonCount(0, 'data');

        // Logged in: the user's own department decides; the param is ignored.
        $this->actingAs($this->student(['department_id' => $deptB]), 'sanctum');
        $this->getAds('site_footer_banner', ['department_id' => $deptA])->assertJsonCount(0, 'data');
    }

    public function test_category_targeting_by_slug_and_by_id_and_exclusion(): void
    {
        $catId = $this->category('exit-exam');
        $slug = DB::table('exam_categories')->where('id', $catId)->value('slug');
        [, $included] = $this->liveCampaign(['targeting' => [['category', $slug, 'include']]]);
        [, $excluded] = $this->liveCampaign(['targeting' => [['category', $slug, 'exclude']]]);

        $ids = collect($this->getAds('site_footer_banner', ['category' => $slug, 'limit' => 10])->json('data'))->pluck('id');
        $this->assertTrue($ids->contains('c'.$included->id));
        $this->assertFalse($ids->contains('c'.$excluded->id));

        $this->newViewer();
        $ids = collect($this->getAds('site_footer_banner', ['category' => (string) $catId, 'limit' => 10])->json('data'))->pluck('id');
        $this->assertTrue($ids->contains('c'.$included->id));

        $this->newViewer();
        $ids = collect($this->getAds('site_footer_banner', ['category' => 'gat', 'limit' => 10])->json('data'))->pluck('id');
        $this->assertFalse($ids->contains('c'.$included->id));
        $this->assertTrue($ids->contains('c'.$excluded->id));
    }

    public function test_inactive_expired_unapproved_and_wrong_channel_items_are_excluded(): void
    {
        $this->liveCampaign(['campaign' => ['campaign_status' => 'paused']]);
        $this->liveCampaign(['campaign' => ['end_at' => now()->subHour()]]);
        $this->liveCampaign(['campaign' => ['start_at' => now()->addDay(), 'campaign_status' => 'scheduled']]);
        $this->liveCampaign(['creative' => ['creative_status' => 'pending_review']]);
        $this->liveCampaign(['advertiser' => $this->advertiser(['status' => 'archived'])]);
        $this->liveCampaign(['placements' => [['exit_exam_banner', 'android']]]);
        $this->legacyAd(['is_active' => false]);
        $this->legacyAd(['expiration_date' => now()->subDay()->toDateString()]);

        $this->getAds('site_footer_banner')->assertOk()->assertJsonCount(0, 'data');
        $this->getAds('exit_exam_banner', ['channel' => 'website'])->assertJsonCount(0, 'data');
        $this->getAds('exit_exam_banner', ['channel' => 'android'])->assertJsonCount(1, 'data');

        // Inactive placement: nothing, even with a live campaign in it.
        $this->liveCampaign();
        $this->placement('site_footer_banner')->update(['is_active' => false]);
        \App\Services\Ads\AdCache::bump();
        $this->getAds('site_footer_banner')->assertJsonCount(0, 'data');
    }

    public function test_legacy_ad_expiring_today_still_serves_until_end_of_day(): void
    {
        $ad = $this->legacyAd(['expiration_date' => now()->toDateString()]);
        AdMedia::create(['ad_id' => $ad->id, 'url' => 'ads/'.$ad->id.'/a.png', 'media_type' => 'image', 'sort_order' => 0]);
        \App\Services\Ads\AdCache::bump();

        $res = $this->getAds('header')->assertOk();
        $res->assertJsonPath('meta.placement', 'site_footer_banner')
            ->assertJsonPath('data.0.id', $ad->id)
            ->assertJsonPath('data.0.source', 'legacy')
            ->assertJsonPath('data.0.legacy_ad_id', $ad->id)
            ->assertJsonPath('data.0.placement', 'header')
            ->assertJsonPath('data.0.media_count', 1);
        $this->assertArrayNotHasKey('creator', $res->json('data.0'));
    }

    public function test_legacy_placement_names_map_to_keys_and_content_returns_popup_and_floating(): void
    {
        [, $popup] = $this->liveCampaign(['placements' => [['site_popup', 'website']]]);
        [, $floating] = $this->liveCampaign(['placements' => [['site_floating', 'website']]]);
        $legacyContent = $this->legacyAd(['placement' => 'content']);
        $sidebar = $this->legacyAd(['placement' => 'sidebar']);

        $res = $this->getAds('content')->assertOk()->assertJsonPath('meta.placement', 'content');
        $byKey = collect($res->json('data'))->groupBy('placement_key');
        $this->assertSame('c'.$popup->id, $byKey['site_popup'][0]['id']);
        $this->assertSame('c'.$floating->id, $byKey['site_floating'][0]['id']);
        // The legacy content ad is not repeated across the two keys.
        $this->assertLessThanOrEqual(1, collect($res->json('data'))->where('id', $legacyContent->id)->count());

        $this->getAds('sidebar')->assertJsonPath('meta.placement', 'blog_sidebar')->assertJsonPath('data.0.id', $sidebar->id);
        $this->getAds('nope')->assertStatus(422);
    }

    public function test_one_item_per_advertiser_unless_agreement_allows_exclusive(): void
    {
        $adv = $this->advertiser();
        $this->liveCampaign(['advertiser' => $adv]);
        $this->liveCampaign(['advertiser' => $adv]);
        $other = $this->liveCampaign()[1];

        $data = collect($this->getAds('site_footer_banner', ['limit' => 5])->json('data'));
        $this->assertCount(2, $data);
        $this->assertTrue($data->pluck('id')->contains('c'.$other->id));

        $exclusive = $this->advertiser();
        $agreement = $this->agreement($exclusive, ['allow_exclusive' => true]);
        $this->liveCampaign(['advertiser' => $exclusive, 'agreement' => $agreement]);
        $this->liveCampaign(['advertiser' => $exclusive, 'agreement' => $agreement]);
        $this->newViewer();
        $data = collect($this->getAds('site_footer_banner', ['limit' => 10])->json('data'));
        $this->assertSame(2, $data->where('sponsor_name', $exclusive->company_name)->count());
    }

    public function test_frequency_cap_and_placement_popup_cap_use_recorded_impressions(): void
    {
        [$campaign, $creative] = $this->liveCampaign(['campaign' => ['frequency_cap_daily' => 1]]);
        $item = $this->getAds('site_footer_banner')->assertJsonCount(1, 'data')->json('data.0');
        $this->postJson('/api/v1/ads/'.$item['id'].'/impression', ['tracking_token' => $item['tracking_token']], ['X-Ad-Viewer' => 'viewer-'.$this->viewerId()])
            ->assertOk();
        $this->getAds('site_footer_banner')->assertJsonCount(0, 'data');
        // Another viewer still sees it.
        $this->newViewer();
        $this->getAds('site_footer_banner')->assertJsonCount(1, 'data');

        // Popup placement: 1 per viewer per day, whatever the campaign.
        $this->liveCampaign(['placements' => [['site_popup', 'website']]]);
        $this->liveCampaign(['placements' => [['site_popup', 'website']]]);
        $popup = $this->getAds('site_popup')->assertJsonCount(1, 'data')->json('data.0');
        $this->postJson('/api/v1/ads/'.$popup['id'].'/impression', ['tracking_token' => $popup['tracking_token']], ['X-Ad-Viewer' => 'viewer-'.$this->viewerId()])
            ->assertOk();
        $this->getAds('site_popup')->assertJsonCount(0, 'data');
        $this->assertSame(2, AdEvent::where('event_type', 'impression')->count());
    }

    public function test_excluded_paths_return_nothing(): void
    {
        $this->liveCampaign();
        $this->getAds('site_footer_banner', ['path' => '/exam/123/take'])->assertOk()->assertJsonCount(0, 'data')
            ->assertJsonPath('meta.excluded_path', true);
        $this->getAds('site_footer_banner', ['path' => '/past-papers/some-paper'])->assertJsonCount(0, 'data');
        $this->getAds('site_footer_banner', ['path' => '/exams/exit-exam'])->assertJsonCount(1, 'data');
    }

    public function test_cache_is_invalidated_by_admin_writes(): void
    {
        [$campaign] = $this->liveCampaign();
        $this->getAds('site_footer_banner')->assertJsonCount(1, 'data');

        $this->asAdmin();
        $this->postJson("/api/v1/admin/ad-campaigns/{$campaign->id}/pause")->assertOk();
        $this->signOut();
        $this->getAds('site_footer_banner')->assertJsonCount(0, 'data');
    }

    public function test_viewer_hash_is_not_the_raw_header(): void
    {
        $this->assertNotSame('viewer-abc12345', AdViewer::hmac('v:viewer-abc12345'));
        $this->assertSame(40, strlen(AdViewer::hmac('v:viewer-abc12345')));
    }
}
