<?php

namespace Tests\Feature\Ads;

use App\Models\Ad;
use App\Models\AdAuditLog;
use App\Models\AdMedia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * The existing /ads admin CRUD used by the old CMS screens: route order,
 * video uploads, multipart updates, toggles and the public payload.
 */
class LegacyAdsCrudTest extends TestCase
{
    use RefreshDatabase;
    use AdsTestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAds();
    }

    private function payload(array $extra = []): array
    {
        return array_merge([
            'title' => 'Exam prep books',
            'description' => 'Get ready',
            'ad_type' => 'banner',
            'placement' => 'header',
            'start_date' => now()->toDateString(),
            'expiration_date' => now()->addWeek()->toDateString(),
        ], $extra);
    }

    public function test_legacy_admin_routes_need_an_admin(): void
    {
        $this->getJson('/api/v1/ads')->assertStatus(401);
        $this->actingAs($this->student(), 'sanctum');
        $this->getJson('/api/v1/ads')->assertStatus(403);
        $this->getJson('/api/v1/ads/statistics')->assertStatus(403);
    }

    public function test_statistics_route_is_not_swallowed_by_the_id_route(): void
    {
        $this->legacyAd();
        $this->legacyAd(['is_active' => false]);
        $this->asAdmin();

        $this->getJson('/api/v1/ads/statistics')->assertOk()
            ->assertJsonPath('data.total_ads', 2)
            ->assertJsonPath('data.inactive_ads', 1);
        $this->getJson('/api/ads/statistics')->assertOk()->assertJsonPath('data.total_ads', 2);
    }

    public function test_store_with_image_and_video_takes_creator_from_the_login(): void
    {
        $admin = $this->asAdmin();
        $other = $this->adminUser();

        $res = $this->post('/api/v1/ads', $this->payload([
            'created_by' => $other->id,
            'is_slideshow' => 'true',
            'media' => [
                UploadedFile::fake()->image('a.png', 800, 100),
                UploadedFile::fake()->create('clip.mp4', 30000, 'video/mp4'),
            ],
        ]), ['Accept' => 'application/json'])->assertStatus(201);

        $res->assertJsonPath('data.created_by', $admin->id)
            ->assertJsonPath('data.is_slideshow', true)
            ->assertJsonPath('data.media_count', 2)
            ->assertJsonPath('data.media.1.media_type', 'video');
        $this->assertArrayNotHasKey('email', $res->json('data.creator'));
        foreach (AdMedia::all() as $m) {
            Storage::disk('public')->assertExists($m->url);
        }
        $this->assertTrue(AdAuditLog::where('entity_type', 'legacy_ad')->where('action', 'created')->exists());
    }

    public function test_store_refuses_bad_files_and_dates(): void
    {
        $this->asAdmin();
        $this->post('/api/v1/ads', $this->payload([
            'media' => [UploadedFile::fake()->create('x.svg', 10, 'image/svg+xml')],
        ]), ['Accept' => 'application/json'])->assertStatus(422);
        $this->post('/api/v1/ads', $this->payload([
            'media' => [UploadedFile::fake()->create('big.png', 11000, 'image/png')],
        ]), ['Accept' => 'application/json'])->assertStatus(422);
        $this->post('/api/v1/ads', $this->payload([
            'media' => [UploadedFile::fake()->create('big.mp4', 52000, 'video/mp4')],
        ]), ['Accept' => 'application/json'])->assertStatus(422);
        $this->postJson('/api/v1/ads', $this->payload(['expiration_date' => now()->subDay()->toDateString()]))
            ->assertStatus(422)->assertJsonValidationErrors('expiration_date');
        // Same day start and end is fine.
        $this->postJson('/api/v1/ads', $this->payload(['expiration_date' => now()->toDateString()]))->assertStatus(201);
    }

    public function test_multipart_update_adds_and_removes_media(): void
    {
        $this->asAdmin();
        $ad = $this->legacyAd();
        $keep = AdMedia::create(['ad_id' => $ad->id, 'url' => 'ads/keep.png', 'media_type' => 'image', 'sort_order' => 0]);
        $drop = AdMedia::create(['ad_id' => $ad->id, 'url' => 'ads/drop.png', 'media_type' => 'image', 'sort_order' => 1]);
        Storage::disk('public')->put('ads/drop.png', 'x');

        $res = $this->post("/api/v1/ads/{$ad->id}", [
            '_method' => 'PUT',
            'title' => 'Renamed',
            'is_active' => '0',
            'slideshow_timer' => 7000,
            'media_to_delete' => [$drop->id],
            'media' => [UploadedFile::fake()->create('new.webm', 2000, 'video/webm')],
        ], ['Accept' => 'application/json'])->assertOk();

        $res->assertJsonPath('data.title', 'Renamed')
            ->assertJsonPath('data.is_active', false)
            ->assertJsonPath('data.slideshow_timer', 7000);
        $ids = collect($res->json('data.media'))->pluck('id');
        $this->assertTrue($ids->contains($keep->id));
        $this->assertFalse($ids->contains($drop->id));
        $this->assertCount(2, $ids);
        // Non-destructive: soft-deleted row, file kept.
        $this->assertSoftDeleted('ad_media', ['id' => $drop->id]);
        Storage::disk('public')->assertExists('ads/drop.png');

        // PUT JSON works too, and media of another ad can't be deleted through this one.
        $other = $this->legacyAd();
        $foreign = AdMedia::create(['ad_id' => $other->id, 'url' => 'ads/f.png', 'media_type' => 'image', 'sort_order' => 0]);
        $this->putJson("/api/v1/ads/{$ad->id}", ['media_to_delete' => [$foreign->id]])->assertOk();
        $this->assertNotSoftDeleted('ad_media', ['id' => $foreign->id]);
        $this->deleteJson("/api/v1/ads/{$ad->id}/media/{$foreign->id}")->assertStatus(404);
        $this->deleteJson("/api/v1/ads/{$ad->id}/media/{$keep->id}")->assertSuccessful();
    }

    public function test_toggle_routes_and_index_pagination(): void
    {
        $this->asAdmin();
        $ad = $this->legacyAd();
        $this->postJson("/api/v1/ads/{$ad->id}/toggle")->assertOk()->assertJsonPath('data.is_active', false);
        $this->postJson("/api/v1/ads/{$ad->id}/toggle-active")->assertOk()->assertJsonPath('data.is_active', true);
        $this->postJson("/api/ads/{$ad->id}/toggle-active")->assertOk()->assertJsonPath('data.is_active', false);

        for ($i = 0; $i < 3; $i++) {
            $this->legacyAd(['placement' => 'sidebar']);
        }
        $this->getJson('/api/v1/ads?per_page=2&placement=sidebar')->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.pagination.total', 3)
            ->assertJsonPath('meta.pagination.per_page', 2);
        $this->getJson('/api/v1/ads?status=inactive')->assertOk()->assertJsonPath('meta.pagination.total', 1);
    }

    public function test_toggling_turns_delivery_off_for_a_not_yet_imported_ad(): void
    {
        $ad = $this->legacyAd();
        $this->getAds('header')->assertJsonPath('data.0.id', $ad->id);
        $this->asAdmin();
        $this->postJson("/api/v1/ads/{$ad->id}/toggle")->assertOk();
        $this->signOut();
        $this->getAds('header')->assertJsonCount(0, 'data');
    }

    public function test_destroy_soft_deletes(): void
    {
        $this->asAdmin();
        $ad = $this->legacyAd();
        $this->deleteJson("/api/v1/ads/{$ad->id}")->assertSuccessful();
        $this->assertSoftDeleted('ads', ['id' => $ad->id]);
    }
}
