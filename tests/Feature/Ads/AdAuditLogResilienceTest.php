<?php

namespace Tests\Feature\Ads;

use App\Models\Ad;
use App\Models\AdAuditLog;
use App\Services\Ads\AdAuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Writing the ads audit log must never fail the admin's action: a server
 * where the ads migrations have not run yet (no ad_audit_logs table) used to
 * answer every legacy ad create, edit, toggle and delete with a 500.
 */
class AdAuditLogResilienceTest extends TestCase
{
    use RefreshDatabase;
    use AdsTestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAds();
        AdAuditLogger::resetTableCheck();
    }

    protected function tearDown(): void
    {
        AdAuditLogger::resetTableCheck();
        parent::tearDown();
    }

    private function createAd(): \Illuminate\Testing\TestResponse
    {
        return $this->post('/api/v1/ads', [
            'title' => 'Mock exam Saturday',
            'description' => 'Free GAT mock exam.',
            'ad_type' => 'banner',
            'placement' => 'header',
            'start_date' => now()->toDateString(),
            'expiration_date' => now()->addMonth()->toDateString(),
            'is_active' => '1',
        ], ['Accept' => 'application/json']);
    }

    public function test_ads_are_saved_when_the_audit_table_is_missing(): void
    {
        $this->asAdmin();
        Schema::partialMock()->shouldReceive('hasTable')->with('ad_audit_logs')->andReturn(false);

        $this->createAd()->assertCreated();
        $ad = Ad::query()->latest('id')->firstOrFail();
        $this->postJson("/api/v1/ads/{$ad->id}/toggle-active")->assertOk();
        $this->deleteJson("/api/v1/ads/{$ad->id}")->assertOk();
        $this->assertSame(0, AdAuditLog::query()->count());
    }

    public function test_a_failing_audit_insert_does_not_fail_the_action(): void
    {
        $this->asAdmin();
        AdAuditLog::creating(function () {
            throw new \RuntimeException('audit insert failed');
        });

        $this->createAd()->assertCreated();
        $this->assertSame(1, Ad::query()->where('title', 'Mock exam Saturday')->count());
    }

    public function test_entries_are_still_written_normally(): void
    {
        $this->asAdmin();
        $this->createAd()->assertCreated();
        $this->assertTrue(AdAuditLog::query()->where('entity_type', 'legacy_ad')->where('action', 'created')->exists());
    }
}
