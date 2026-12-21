<?php

namespace Tests\Feature\Ads;

use App\Models\AdAuditLog;
use App\Models\AdCampaign;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Live campaign statuses follow the schedule: ads:sync-campaign-statuses and
 * edits to the dates of a scheduled or running campaign.
 */
class AdCampaignStatusSyncTest extends TestCase
{
    use RefreshDatabase;
    use AdsTestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAds();
    }

    public function test_sync_starts_scheduled_campaigns_whose_start_passed(): void
    {
        [$started] = $this->liveCampaign(['campaign' => ['campaign_status' => 'scheduled', 'start_at' => now()->subMinutes(5)]]);
        [$future] = $this->liveCampaign(['campaign' => ['campaign_status' => 'scheduled', 'start_at' => now()->addHour()]]);

        $this->artisan('ads:sync-campaign-statuses')->assertExitCode(0);

        $this->assertSame('running', $started->fresh()->campaign_status);
        $this->assertSame('scheduled', $future->fresh()->campaign_status);
        $this->assertTrue(AdAuditLog::query()->where('entity_id', $started->id)->where('action', 'auto_started')->exists());
    }

    public function test_sync_completes_campaigns_whose_end_passed(): void
    {
        [$running] = $this->liveCampaign(['campaign' => ['start_at' => now()->subDays(10), 'end_at' => now()->subMinute()]]);
        [$scheduled] = $this->liveCampaign(['campaign' => ['campaign_status' => 'scheduled', 'start_at' => now()->subDays(10), 'end_at' => now()->subMinute()]]);
        [$paused] = $this->liveCampaign(['campaign' => ['campaign_status' => 'paused', 'start_at' => now()->subDays(10), 'end_at' => now()->subMinute()]]);
        [$live] = $this->liveCampaign();

        $this->artisan('ads:sync-campaign-statuses')->assertExitCode(0);

        $this->assertSame('completed', $running->fresh()->campaign_status);
        $this->assertNotNull($running->fresh()->completed_at);
        $this->assertSame('completed', $scheduled->fresh()->campaign_status);
        $this->assertSame('paused', $paused->fresh()->campaign_status, 'Paused campaigns are left for an admin.');
        $this->assertSame('running', $live->fresh()->campaign_status);
    }

    public function test_editing_the_start_of_a_live_campaign_updates_its_status(): void
    {
        $this->asAdmin();
        [$campaign] = $this->liveCampaign(['campaign' => ['campaign_status' => 'scheduled', 'start_at' => now()->addDay()]]);

        $this->putJson("/api/v1/admin/ad-campaigns/{$campaign->id}", ['start_at' => now()->subHour()->toIso8601String()])
            ->assertOk()
            ->assertJsonPath('data.campaign_status', 'running');

        $this->putJson("/api/v1/admin/ad-campaigns/{$campaign->id}", ['start_at' => now()->addDays(2)->toIso8601String()])
            ->assertOk()
            ->assertJsonPath('data.campaign_status', 'scheduled');
    }

    public function test_editing_an_approved_campaign_keeps_it_approved(): void
    {
        $this->asAdmin();
        [$campaign] = $this->liveCampaign(['campaign' => ['campaign_status' => 'approved', 'start_at' => now()->addDay()]]);

        $this->putJson("/api/v1/admin/ad-campaigns/{$campaign->id}", ['start_at' => now()->subHour()->toIso8601String()])
            ->assertOk()
            ->assertJsonPath('data.campaign_status', 'approved');
        $this->assertSame('approved', AdCampaign::find($campaign->id)->campaign_status);
    }
}
