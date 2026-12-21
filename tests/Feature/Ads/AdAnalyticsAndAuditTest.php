<?php

namespace Tests\Feature\Ads;

use App\Models\AdAuditLog;
use App\Services\Ads\AdAnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Analytics numbers (served, impressions, clicks, CTR), CSV export, audit
 * logs and event pruning.
 */
class AdAnalyticsAndAuditTest extends TestCase
{
    use RefreshDatabase;
    use AdsTestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAds();
    }

    /** Four viewers see the ad, one clicks. */
    private function traffic(): array
    {
        [$campaign, $creative] = $this->liveCampaign(['campaign' => ['total_impression_target' => 8]]);
        for ($i = 0; $i < 4; $i++) {
            $this->newViewer();
            $item = $this->getAds('site_footer_banner')->json('data.0');
            $headers = ['X-Ad-Viewer' => 'viewer-'.$this->viewerId()];
            $this->postJson('/api/v1/ads/'.$item['id'].'/impression', ['tracking_token' => $item['tracking_token']], $headers)->assertOk();
            if ($i === 0) {
                $this->postJson('/api/v1/ads/'.$item['id'].'/click', ['tracking_token' => $item['tracking_token']], $headers)->assertOk();
            }
        }
        // Served but never shown.
        $this->newViewer();
        $this->getAds('site_footer_banner')->assertJsonCount(1, 'data');

        return [$campaign, $creative];
    }

    public function test_ctr_helper(): void
    {
        $this->assertSame(25.0, AdAnalyticsService::ctr(1, 4));
        $this->assertSame(0.0, AdAnalyticsService::ctr(3, 0));
        $this->assertSame(33.33, AdAnalyticsService::ctr(1, 3));
    }

    public function test_campaign_analytics_numbers(): void
    {
        [$campaign, $creative] = $this->traffic();
        $this->asAdmin();

        $res = $this->getJson("/api/v1/admin/ad-analytics/campaigns/{$campaign->id}")->assertOk();
        $res->assertJsonPath('data.totals.served', 5)
            ->assertJsonPath('data.totals.impressions', 4)
            ->assertJsonPath('data.totals.clicks', 1)
            ->assertJsonPath('data.totals.ctr', 25)
            ->assertJsonPath('data.progress.impressions_target', 8)
            ->assertJsonPath('data.progress.impressions_pct', 50);
        $this->assertSame($creative->id, $res->json('data.by_creative.0.creative_id'));

        // Campaign list carries the same stats.
        $this->getJson("/api/v1/admin/ad-campaigns/{$campaign->id}")->assertOk()
            ->assertJsonPath('data.stats.impressions', 4)
            ->assertJsonPath('data.stats.clicks', 1);
    }

    public function test_dashboard_numbers(): void
    {
        $this->traffic();
        $this->legacyAd();
        $this->asAdmin();

        $res = $this->getJson('/api/v1/admin/ad-analytics/dashboard')->assertOk();
        $res->assertJsonPath('data.totals.impressions', 4)
            ->assertJsonPath('data.totals.clicks', 1)
            ->assertJsonPath('data.totals.ctr', 25)
            ->assertJsonPath('data.by_channel.0.channel', 'website')
            ->assertJsonPath('data.by_placement.0.placement_key', 'site_footer_banner');
        $res->assertJsonPath('data.totals.active_campaigns', 1)->assertJsonPath('data.totals.advertisers', 1);

        $this->getJson('/api/v1/admin/ad-analytics/dashboard?from=2020-01-01&to=2020-01-31')->assertOk()
            ->assertJsonPath('data.totals.impressions', 0);
    }

    public function test_csv_export_neutralises_formulas(): void
    {
        [$campaign] = $this->traffic();
        $campaign->update(['campaign_name' => '=HYPERLINK("http://x")']);
        $this->asAdmin();

        $res = $this->get('/api/v1/admin/ad-analytics/export');
        $res->assertOk();
        $this->assertStringContainsString('text/csv', $res->headers->get('Content-Type'));
        $csv = $res->streamedContent();
        $this->assertStringContainsString('campaign_id,campaign,advertiser', $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);

        $one = $this->get("/api/v1/admin/ad-analytics/export?scope=campaign&campaign_id={$campaign->id}")->assertOk()->streamedContent();
        $lines = array_values(array_filter(explode("\n", trim($one))));
        $this->assertStringStartsWith('date,placement,channel', $lines[0]);
        $this->assertStringContainsString(',4,', $lines[1]);
        $this->getJson('/api/v1/admin/ad-analytics/export?scope=campaign')->assertStatus(422);
    }

    public function test_admin_writes_are_audited_with_user_and_changes(): void
    {
        $admin = $this->asAdmin();
        $adv = $this->postJson('/api/v1/admin/advertisers', ['company_name' => 'Audit Co'])->assertStatus(201)->json('data');
        $this->putJson("/api/v1/admin/advertisers/{$adv['id']}", ['company_name' => 'Audit Co PLC'])->assertOk();

        $log = AdAuditLog::where('entity_type', 'advertiser')->where('action', 'updated')->firstOrFail();
        $this->assertSame($admin->id, (int) $log->user_id);
        $this->assertSame(['from' => 'Audit Co', 'to' => 'Audit Co PLC'], $log->changes['company_name']);

        $res = $this->getJson("/api/v1/admin/ad-audit-logs?entity_type=advertiser&entity_id={$adv['id']}")->assertOk();
        $this->assertSame(2, $res->json('meta.pagination.total'));
        $this->assertSame($admin->id, $res->json('data.0.user.id'));
        $this->assertArrayNotHasKey('email', $res->json('data.0.user'));
    }

    public function test_prune_removes_only_old_events(): void
    {
        $this->traffic();
        DB::table('ad_events')->limit(2)->update(['occurred_at' => now()->subDays(120)]);
        $total = DB::table('ad_events')->count();
        $statsBefore = DB::table('ad_campaign_daily_statistics')->sum('impressions');

        Artisan::call('ads:prune-events', ['--days' => 90]);

        $this->assertSame($total - 2, DB::table('ad_events')->count());
        $this->assertSame($statsBefore, DB::table('ad_campaign_daily_statistics')->sum('impressions'));
    }
}
