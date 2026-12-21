<?php

namespace Tests\Feature\Ads;

use App\Models\AdCampaign;
use App\Models\AdCampaignCreative;
use App\Models\AdMedia;
use App\Models\Advertiser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * ads:import-legacy: dry run by default, idempotent with --apply, never
 * changes ads rows and never creates agreements or payments.
 */
class ImportLegacyAdsCommandTest extends TestCase
{
    use RefreshDatabase;
    use AdsTestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAds();
    }

    private function seedAds(): array
    {
        $running = $this->legacyAd(['placement' => 'header', 'is_slideshow' => true]);
        AdMedia::create(['ad_id' => $running->id, 'url' => 'ads/1.png', 'media_type' => 'image', 'sort_order' => 0]);
        AdMedia::create(['ad_id' => $running->id, 'url' => 'ads/2.mp4', 'media_type' => 'video', 'sort_order' => 1]);
        $paused = $this->legacyAd(['placement' => 'content', 'is_active' => false]);
        $expired = $this->legacyAd(['placement' => 'sidebar', 'start_date' => now()->subMonth()->toDateString(), 'expiration_date' => now()->subWeek()->toDateString()]);

        return [$running, $paused, $expired];
    }

    private function adsSnapshot(): array
    {
        return DB::table('ads')->orderBy('id')->get()->map(fn ($r) => (array) $r)->all();
    }

    public function test_dry_run_writes_nothing(): void
    {
        $this->seedAds();
        $before = $this->adsSnapshot();

        $this->artisan('ads:import-legacy')->assertExitCode(0);

        $this->assertSame(0, AdCampaign::count());
        $this->assertSame(0, Advertiser::count());
        $this->assertSame(0, AdCampaignCreative::count());
        $this->assertSame($before, $this->adsSnapshot());
    }

    public function test_apply_imports_once_and_never_invents_agreements_or_payments(): void
    {
        [$running, $paused, $expired] = $this->seedAds();
        $before = $this->adsSnapshot();
        $mediaBefore = DB::table('ad_media')->count();

        $this->artisan('ads:import-legacy', ['--apply' => true])->assertExitCode(0);

        $this->assertSame(2, AdCampaign::count()); // expired skipped by default
        $campaign = AdCampaign::where('legacy_ad_id', $running->id)->firstOrFail();
        $this->assertSame('running', $campaign->campaign_status);
        $this->assertTrue((bool) $campaign->is_legacy);
        $this->assertNull($campaign->agreement_id);
        $this->assertNotEmpty($campaign->agreement_exception_reason);
        $this->assertSame((int) config('ads.legacy_import_priority'), (int) $campaign->priority);
        $this->assertSame(['site_footer_banner'], $campaign->campaignPlacements()->with('placement')->get()->pluck('placement.placement_key')->all());
        $creative = $campaign->creatives()->firstOrFail();
        $this->assertSame('approved', $creative->creative_status);

        $pausedCampaign = AdCampaign::where('legacy_ad_id', $paused->id)->firstOrFail();
        $this->assertSame('paused', $pausedCampaign->campaign_status);
        $keys = $pausedCampaign->campaignPlacements()->with('placement')->get()->pluck('placement.placement_key')->sort()->values()->all();
        $this->assertSame(['site_floating', 'site_popup'], $keys);

        $this->assertSame(1, Advertiser::where('is_legacy', true)->count());
        $this->assertSame(0, DB::table('ad_agreements')->count());
        $this->assertSame(0, DB::table('ad_agreement_payments')->count());
        $this->assertSame($before, $this->adsSnapshot());
        $this->assertSame($mediaBefore, DB::table('ad_media')->count());

        // Second run: nothing new.
        $this->artisan('ads:import-legacy', ['--apply' => true])->assertExitCode(0);
        $this->assertSame(2, AdCampaign::count());
        $this->assertSame(2, AdCampaignCreative::count());

        // Expired ads only with --include-expired, as completed.
        $this->artisan('ads:import-legacy', ['--apply' => true, '--include-expired' => true])->assertExitCode(0);
        $this->assertSame('completed', AdCampaign::where('legacy_ad_id', $expired->id)->value('campaign_status'));
        $this->assertSame(3, AdCampaign::count());
        $this->assertSame($before, $this->adsSnapshot());
    }

    public function test_imported_ad_is_served_once_through_its_campaign(): void
    {
        [$running] = $this->seedAds();
        $this->artisan('ads:import-legacy', ['--apply' => true])->assertExitCode(0);

        $data = collect($this->getAds('header', ['limit' => 10])->assertOk()->json('data'));
        $this->assertCount(1, $data);
        $item = $data->first();
        $this->assertSame('campaign', $item['source']);
        $this->assertSame($running->id, $item['legacy_ad_id']);
        $this->assertSame(2, $item['media_count']);
        $this->assertNull($item['sponsor_name']);
    }
}
