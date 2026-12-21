<?php

namespace Tests\Feature\Ads;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Rate limits on the public ad endpoints and the TRUSTED_PROXIES switch.
 */
class AdInfrastructureTest extends TestCase
{
    use RefreshDatabase;
    use AdsTestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAds();
    }

    public function test_delivery_is_rate_limited_per_viewer(): void
    {
        config(['ads.rate_limits.delivery_per_minute' => 2]);
        $this->getAds('site_footer_banner')->assertOk();
        $this->getAds('site_footer_banner')->assertOk();
        $this->getAds('site_footer_banner')->assertStatus(429);
        $this->newViewer();
        $this->getAds('site_footer_banner')->assertOk();
    }

    public function test_trusted_proxies_default_keeps_the_socket_ip(): void
    {
        Route::get('/__ads_ip', fn () => response()->json(['ip' => request()->ip()]));
        config(['ads.trusted_proxies' => null]);
        $this->getJson('/__ads_ip', ['X-Forwarded-For' => '203.0.113.9'])->assertJsonPath('ip', '127.0.0.1');
    }

    public function test_trusted_proxies_from_config_reads_forwarded_for(): void
    {
        Route::get('/__ads_ip', fn () => response()->json(['ip' => request()->ip()]));
        config(['ads.trusted_proxies' => '127.0.0.1, 10.0.0.0/8']);
        $this->getJson('/__ads_ip', ['X-Forwarded-For' => '203.0.113.9'])->assertJsonPath('ip', '203.0.113.9');
    }
}
