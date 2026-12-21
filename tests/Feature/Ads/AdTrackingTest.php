<?php

namespace Tests\Feature\Ads;

use App\Models\AdEvent;
use App\Models\AdImpression;
use App\Services\Ads\AdTrackingToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Impression / click / dismiss / batch tracking: signed tokens, dedupe,
 * stored click destinations and legacy compatibility.
 */
class AdTrackingTest extends TestCase
{
    use RefreshDatabase;
    use AdsTestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAds();
    }

    private function headers(): array
    {
        return ['X-Ad-Viewer' => 'viewer-'.$this->viewerId()];
    }

    private function served(array $opts = []): array
    {
        [$campaign, $creative] = $this->liveCampaign($opts);
        $item = $this->getAds('site_footer_banner')->assertJsonCount(1, 'data')->json('data.0');

        return [$campaign, $creative, $item];
    }

    public function test_campaign_items_need_a_valid_token(): void
    {
        [, , $item] = $this->served();

        $this->postJson('/api/v1/ads/'.$item['id'].'/impression', [], $this->headers())
            ->assertStatus(422)->assertJsonValidationErrors('tracking_token');
        $this->postJson('/api/v1/ads/'.$item['id'].'/impression', ['tracking_token' => 'abc.def'], $this->headers())
            ->assertStatus(422);
        // Tampered payload: signature no longer matches.
        [$payload, $sig] = explode('.', $item['tracking_token']);
        $this->postJson('/api/v1/ads/'.$item['id'].'/impression', ['tracking_token' => $payload.'x.'.$sig], $this->headers())
            ->assertStatus(422);
        // A token for another creative is refused.
        [, $other] = $this->liveCampaign();
        $this->postJson('/api/v1/ads/c'.$other->id.'/impression', ['tracking_token' => $item['tracking_token']], $this->headers())
            ->assertStatus(422);
        $this->postJson('/api/v1/ads/c999999/impression', ['tracking_token' => $item['tracking_token']], $this->headers())
            ->assertStatus(422);
        $this->postJson('/api/v1/ads/999999/impression')->assertStatus(404);
        $this->assertTrue($this->postJson('/api/v1/ads/x1/impression')->isClientError());

        $this->assertSame(0, AdEvent::count());
    }

    public function test_expired_token_is_refused(): void
    {
        [, , $item] = $this->served();
        $this->travel(config('ads.token_ttl_seconds') + 60)->seconds();
        $this->postJson('/api/v1/ads/'.$item['id'].'/impression', ['tracking_token' => $item['tracking_token']], $this->headers())
            ->assertStatus(422);
    }

    public function test_impression_is_idempotent_per_token_and_counted_once(): void
    {
        [$campaign, $creative, $item] = $this->served();
        $url = '/api/v1/ads/'.$item['id'].'/impression';

        $this->postJson($url, ['tracking_token' => $item['tracking_token']], $this->headers())->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.impression_recorded', true)
            ->assertJsonPath('data.is_unique', true)
            ->assertJsonPath('data.duplicate', false);
        $this->postJson($url, ['tracking_token' => $item['tracking_token']], $this->headers())->assertOk()
            ->assertJsonPath('data.impression_recorded', false)
            ->assertJsonPath('data.duplicate', true);
        // A new client key does not let the same serve count twice.
        $this->postJson($url, ['tracking_token' => $item['tracking_token'], 'idempotency_key' => 'retry-key-0001'], $this->headers())
            ->assertJsonPath('data.duplicate', true);

        $this->assertSame(1, AdEvent::where('event_type', 'impression')->count());
        $event = AdEvent::first();
        $this->assertSame($campaign->id, $event->campaign_id);
        $this->assertSame($creative->id, $event->creative_id);
        $this->assertSame('website', $event->channel);
        $this->assertNotNull($event->ip_hash);
        $this->assertNotSame('127.0.0.1', $event->ip_hash);

        $row = DB::table('ad_campaign_daily_statistics')->where('campaign_id', $campaign->id)->first();
        $this->assertSame(1, (int) $row->impressions);
        $this->assertSame(1, (int) $row->unique_impressions);

        // Second serve for the same viewer: counted, but not unique.
        $item2 = $this->getAds('site_footer_banner')->json('data.0');
        $this->postJson($url, ['tracking_token' => $item2['tracking_token']], $this->headers())
            ->assertJsonPath('data.impression_recorded', true)->assertJsonPath('data.is_unique', false);
        $row = DB::table('ad_campaign_daily_statistics')->where('campaign_id', $campaign->id)->first();
        $this->assertSame(2, (int) $row->impressions);
        $this->assertSame(1, (int) $row->unique_impressions);
    }

    public function test_click_destination_comes_only_from_the_stored_url(): void
    {
        [$campaign, $creative, $item] = $this->served();
        $url = '/api/v1/ads/'.$item['id'].'/click';

        $this->postJson($url, [
            'tracking_token' => $item['tracking_token'],
            'destination' => 'https://evil.example.net',
            'click_url' => 'https://evil.example.net',
        ], $this->headers())->assertOk()
            ->assertJsonPath('data.click_recorded', true)
            ->assertJsonPath('data.destination', 'https://sponsor.example.com/landing');
        // Duplicate click: not counted, destination still returned.
        $this->postJson($url, ['tracking_token' => $item['tracking_token']], $this->headers())
            ->assertJsonPath('data.duplicate', true)
            ->assertJsonPath('data.destination', 'https://sponsor.example.com/landing');

        $this->assertSame(1, AdEvent::where('event_type', 'click')->count());
        $this->assertSame(1, (int) DB::table('ad_campaign_daily_statistics')->where('campaign_id', $campaign->id)->value('clicks'));

        // A non-https stored URL is never handed out.
        $creative->forceFill(['click_url' => 'javascript:alert(1)'])->saveQuietly();
        \App\Services\Ads\AdCache::bump();
        $item = $this->getAds('site_footer_banner')->json('data.0');
        $this->assertNull($item['click_url']);
        $this->postJson($url, ['tracking_token' => $item['tracking_token']], $this->headers())
            ->assertJsonPath('data.destination', null);
    }

    public function test_dismiss_is_recorded(): void
    {
        [$campaign, , $item] = $this->served();
        $this->postJson('/api/v1/ads/'.$item['id'].'/dismiss', ['tracking_token' => $item['tracking_token']], $this->headers())
            ->assertOk()->assertJsonPath('data.dismiss_recorded', true);
        $this->assertSame(1, (int) DB::table('ad_campaign_daily_statistics')->where('campaign_id', $campaign->id)->value('dismissals'));
    }

    public function test_batch_events_are_processed_independently_and_idempotently(): void
    {
        [, , $item] = $this->served();
        $legacy = $this->legacyAd();
        // The offline queue is flushed later; occurred_at after the serve is kept.
        $this->travel(10)->minutes();
        $events = [
            ['type' => 'impression', 'id' => $item['id'], 'tracking_token' => $item['tracking_token'], 'idempotency_key' => 'android-evt-0001', 'occurred_at' => now()->subMinutes(3)->toIso8601String(), 'channel' => 'android'],
            ['type' => 'click', 'id' => $item['id'], 'tracking_token' => $item['tracking_token'], 'idempotency_key' => 'android-evt-0002'],
            ['type' => 'impression', 'id' => (string) $legacy->id, 'idempotency_key' => 'android-evt-0003', 'placement' => 'header'],
            ['type' => 'bogus', 'id' => $item['id'], 'idempotency_key' => 'android-evt-0004'],
            ['type' => 'impression', 'id' => $item['id'], 'tracking_token' => $item['tracking_token']],
        ];

        $res = $this->postJson('/api/v1/ads/events', ['events' => $events], $this->headers())->assertOk();
        $results = $res->json('data.results');
        $this->assertCount(5, $results);
        $this->assertTrue($results[0]['recorded']);
        $this->assertTrue($results[1]['recorded']);
        $this->assertSame('https://sponsor.example.com/landing', $results[1]['destination']);
        $this->assertTrue($results[2]['recorded']);
        $this->assertArrayHasKey('error', $results[3]);
        $this->assertArrayHasKey('error', $results[4]);

        // Replaying the queue records nothing new.
        $again = $this->postJson('/api/v1/ads/events', ['events' => array_slice($events, 0, 3)], $this->headers())->json('data.results');
        $this->assertSame([true, true, true], array_column($again, 'duplicate'));
        $this->assertSame(3, AdEvent::count());

        // occurred_at within the token window is kept.
        $first = AdEvent::where('event_type', 'impression')->whereNotNull('campaign_id')->first();
        $this->assertTrue($first->occurred_at->lt(now()->subMinutes(2)));

        $this->postJson('/api/v1/ads/events', ['events' => []])->assertStatus(422);
        $this->postJson('/api/v1/ads/events', ['events' => array_fill(0, 51, $events[0])])->assertStatus(422);
    }

    public function test_legacy_impression_needs_no_token_and_fills_the_old_table(): void
    {
        $ad = $this->legacyAd();
        $this->postJson('/api/v1/ads/'.$ad->id.'/impression', ['placement' => 'header'], $this->headers())
            ->assertOk()->assertJsonPath('data.impression_recorded', true);

        $this->assertSame(1, AdImpression::where('ad_id', $ad->id)->count());
        $this->assertNotSame('127.0.0.1', AdImpression::first()->ip_address);
        $event = AdEvent::first();
        $this->assertSame($ad->id, $event->legacy_ad_id);
        $this->assertNull($event->campaign_id);

        $this->postJson('/api/v1/ads/'.$ad->id.'/click', [], $this->headers())->assertOk()
            ->assertJsonPath('data.destination', null);
    }

    public function test_token_round_trip(): void
    {
        $token = AdTrackingToken::issue(['creative_id' => 5, 'campaign_id' => 6]);
        $claims = AdTrackingToken::verify($token);
        $this->assertSame(5, $claims['creative_id']);
        $this->assertNull(AdTrackingToken::verify($token.'a'));
    }
}
