<?php

namespace Tests\Feature\Ads;

use App\Models\AdEvent;
use App\Models\AdTitleSponsorship;
use App\Services\Ads\TitleSponsorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Exclusive title sponsor: admin lifecycle, exclusivity, publishing,
 * the public payload and its tracking.
 */
class TitleSponsorTest extends TestCase
{
    use RefreshDatabase;
    use AdsTestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAds();
    }

    private function day(int $offset = 0): string
    {
        return Carbon::now(TitleSponsorService::timezone())->addDays($offset)->toDateString();
    }

    private function createSponsor(array $overrides = []): array
    {
        $advertiser = $overrides['advertiser'] ?? $this->advertiser(['website_url' => 'https://acme.example']);
        unset($overrides['advertiser']);
        $res = $this->post('/api/v1/admin/title-sponsors', array_merge([
            'advertiser_id' => $advertiser->id,
            'sponsor_name' => 'Acme Bank',
            'description' => 'A bank for students.',
            'partnership_statement' => 'Proud to support Ethiopian students.',
            'website_url' => 'https://acme.example',
            'cta_text' => 'Visit Acme',
            'cta_url' => 'https://acme.example/students',
            'start_date' => $this->day(0),
            'end_date' => $this->day(364),
            'internal_notes' => 'SECRET: paid 1,000,000 ETB',
            'logo' => UploadedFile::fake()->image('logo.png', 400, 120),
        ], $overrides), ['Accept' => 'application/json']);

        return [$res, $advertiser];
    }

    public function test_admin_routes_need_an_admin(): void
    {
        $this->getJson('/api/v1/admin/title-sponsors')->assertStatus(401);
        $this->actingAs($this->student(), 'sanctum');
        $this->getJson('/api/v1/admin/title-sponsors')->assertStatus(403);
        $this->postJson('/api/v1/admin/title-sponsors/1/publish')->assertStatus(403);
    }

    public function test_create_publish_and_public_payload_hides_internal_notes(): void
    {
        $this->asAdmin();
        [$res] = $this->createSponsor();
        $res->assertCreated()
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.internal_notes', 'SECRET: paid 1,000,000 ETB')
            ->assertJsonPath('data.logo_width', 400);
        $id = $res->json('data.id');
        $this->assertCount(7, $res->json('data.placements'));

        // Draft: nothing public yet.
        $this->signOut();
        $this->getJson('/api/v1/title-sponsor')->assertOk()->assertJsonPath('data', null);

        $this->asAdmin();
        $this->postJson("/api/v1/admin/title-sponsors/{$id}/publish")
            ->assertOk()->assertJsonPath('data.status', 'active');

        $this->signOut();
        $public = $this->getJson('/api/v1/title-sponsor')->assertOk();
        $public->assertHeader('Cache-Control')
            ->assertJsonPath('data.sponsor_name', 'Acme Bank')
            ->assertJsonPath('data.label', 'Official Title Sponsor')
            ->assertJsonPath('data.cta.url', 'https://acme.example/students')
            ->assertJsonPath('data.placements.home.variant', 'homepage')
            ->assertJsonPath('data.placements.blueprint_department.variant', 'compact');
        $this->assertNotNull($public->json('data.tracking_token'));
        $this->assertNotNull($public->json('data.logo.url'));
        $body = $public->getContent();
        $this->assertStringNotContainsString('SECRET', $body);
        $this->assertStringNotContainsString('internal_notes', $body);
        $this->assertStringNotContainsString('advertiser_id', $body);
    }

    public function test_edits_stay_hidden_until_published_and_can_be_discarded(): void
    {
        $this->asAdmin();
        [$res] = $this->createSponsor();
        $id = $res->json('data.id');
        $this->postJson("/api/v1/admin/title-sponsors/{$id}/publish")->assertOk();

        $this->putJson("/api/v1/admin/title-sponsors/{$id}", ['sponsor_name' => 'Acme Bank PLC'])
            ->assertOk()
            ->assertJsonPath('data.has_unpublished_changes', true)
            ->assertJsonPath('data.preview.sponsor_name', 'Acme Bank PLC')
            ->assertJsonPath('data.published.sponsor_name', 'Acme Bank');
        $this->getJson('/api/v1/title-sponsor')->assertJsonPath('data.sponsor_name', 'Acme Bank');

        // Turn off the GAT page in the working copy only.
        $this->putJson("/api/v1/admin/title-sponsors/{$id}/placements", ['placements' => [
            ['page_key' => 'gat', 'is_enabled' => false, 'variant' => 'landing', 'display_message' => null, 'show_cta' => true],
        ]])->assertOk();
        $this->getJson('/api/v1/title-sponsor')->assertJsonPath('data.placements.gat.enabled', true);

        $this->postJson("/api/v1/admin/title-sponsors/{$id}/publish")->assertOk()
            ->assertJsonPath('data.has_unpublished_changes', false);
        $public = $this->getJson('/api/v1/title-sponsor');
        $public->assertJsonPath('data.sponsor_name', 'Acme Bank PLC');
        $this->assertArrayNotHasKey('gat', $public->json('data.placements'));

        // Edit then discard: back to the published copy.
        $this->putJson("/api/v1/admin/title-sponsors/{$id}", ['sponsor_name' => 'Typo'])->assertOk();
        $this->postJson("/api/v1/admin/title-sponsors/{$id}/discard-changes")->assertOk()
            ->assertJsonPath('data.sponsor_name', 'Acme Bank PLC')
            ->assertJsonPath('data.has_unpublished_changes', false);
        $this->assertSame(2, AdTitleSponsorship::find($id)->publish_count);
    }

    public function test_overlapping_periods_are_blocked_on_publish(): void
    {
        $this->asAdmin();
        [$first] = $this->createSponsor();
        $this->postJson('/api/v1/admin/title-sponsors/'.$first->json('data.id').'/publish')->assertOk();

        [$second] = $this->createSponsor(['sponsor_name' => 'Beta Telecom', 'start_date' => $this->day(100), 'end_date' => $this->day(400)]);
        $second->assertCreated();
        $this->assertNotEmpty($second->json('data.conflicts'));
        $this->postJson('/api/v1/admin/title-sponsors/'.$second->json('data.id').'/publish')
            ->assertStatus(422)->assertJsonValidationErrors('start_date');

        $this->getJson('/api/v1/admin/title-sponsors/check-dates?start_date='.$this->day(365).'&end_date='.$this->day(700))
            ->assertOk()->assertJsonPath('data.ok', true);

        // A following year that doesn't overlap can be scheduled.
        $this->putJson('/api/v1/admin/title-sponsors/'.$second->json('data.id'), [
            'start_date' => $this->day(365), 'end_date' => $this->day(729),
        ])->assertOk();
        $this->postJson('/api/v1/admin/title-sponsors/'.$second->json('data.id').'/publish')
            ->assertOk()->assertJsonPath('data.status', 'scheduled');
        $this->getJson('/api/v1/title-sponsor')->assertJsonPath('data.sponsor_name', 'Acme Bank');

        // The admin rule can be relaxed explicitly.
        config(['ads.title_sponsor.allow_overlap' => true]);
        [$third] = $this->createSponsor(['sponsor_name' => 'Gamma', 'start_date' => $this->day(10), 'end_date' => $this->day(20)]);
        $this->postJson('/api/v1/admin/title-sponsors/'.$third->json('data.id').'/publish')->assertOk();
    }

    public function test_scheduled_sponsor_starts_and_expires_on_its_dates(): void
    {
        $this->asAdmin();
        [$res] = $this->createSponsor(['start_date' => $this->day(2), 'end_date' => $this->day(5)]);
        $id = $res->json('data.id');
        $this->postJson("/api/v1/admin/title-sponsors/{$id}/publish")->assertOk()->assertJsonPath('data.status', 'scheduled');
        $this->getJson('/api/v1/title-sponsor')->assertJsonPath('data', null);

        $this->travel(2)->days();
        $this->getJson('/api/v1/title-sponsor')->assertJsonPath('data.id', $id);
        $this->getJson('/api/v1/admin/title-sponsors?status=active')->assertJsonPath('data.0.id', $id);

        $this->travel(4)->days();
        $this->getJson('/api/v1/title-sponsor')->assertJsonPath('data', null);
        $this->getJson("/api/v1/admin/title-sponsors/{$id}")->assertJsonPath('data.status', 'expired');
    }

    public function test_deactivation_removes_it_at_once_and_keeps_history(): void
    {
        $this->asAdmin();
        [$res] = $this->createSponsor();
        $id = $res->json('data.id');
        $this->postJson("/api/v1/admin/title-sponsors/{$id}/publish")->assertOk();
        $this->getJson('/api/v1/title-sponsor')->assertJsonPath('data.id', $id);

        $this->postJson("/api/v1/admin/title-sponsors/{$id}/deactivate", ['reason' => 'Contract ended early'])
            ->assertOk()->assertJsonPath('data.status', 'inactive')
            ->assertJsonPath('data.deactivation_reason', 'Contract ended early');
        $this->getJson('/api/v1/title-sponsor')->assertJsonPath('data', null);

        // Published sponsorships can't be deleted; history stays.
        $this->deleteJson("/api/v1/admin/title-sponsors/{$id}")->assertStatus(422);
        $this->assertDatabaseHas('ad_audit_logs', ['entity_type' => 'title_sponsorship', 'entity_id' => $id, 'action' => 'deactivated']);
        $this->getJson('/api/v1/admin/ad-audit-logs?entity_type=title_sponsorship')->assertOk();

        // Re-publishing makes it live again.
        $this->postJson("/api/v1/admin/title-sponsors/{$id}/publish")->assertOk()->assertJsonPath('data.status', 'active');
    }

    public function test_publish_requires_logo_name_dates_and_a_page(): void
    {
        $this->asAdmin();
        $advertiser = $this->advertiser();
        $res = $this->postJson('/api/v1/admin/title-sponsors', [
            'advertiser_id' => $advertiser->id,
            'start_date' => $this->day(0),
            'end_date' => $this->day(30),
            'cta_text' => 'Go',
        ])->assertCreated();
        $id = $res->json('data.id');
        $this->assertSame($advertiser->company_name, $res->json('data.sponsor_name'));
        $problems = $res->json('data.publish_problems');
        $this->assertArrayHasKey('logo', $problems);
        $this->assertArrayHasKey('cta_url', $problems);

        $this->postJson("/api/v1/admin/title-sponsors/{$id}/publish")->assertStatus(422)
            ->assertJsonValidationErrors(['logo', 'cta_url']);

        $rows = collect(TitleSponsorService::pageKeys())->map(fn ($k) => [
            'page_key' => $k, 'is_enabled' => false, 'variant' => 'compact', 'display_message' => null, 'show_cta' => false,
        ])->all();
        $this->putJson("/api/v1/admin/title-sponsors/{$id}/placements", ['placements' => $rows])->assertOk();
        $this->postJson("/api/v1/admin/title-sponsors/{$id}/publish")->assertStatus(422)
            ->assertJsonValidationErrors(['placements']);

        // A never-published draft can be deleted.
        $this->deleteJson("/api/v1/admin/title-sponsors/{$id}")->assertOk();
    }

    public function test_logo_and_url_validation(): void
    {
        $this->asAdmin();
        [$small] = $this->createSponsor(['logo' => UploadedFile::fake()->image('tiny.png', 50, 20)]);
        $small->assertStatus(422)->assertJsonValidationErrors('logo');

        [$svg] = $this->createSponsor(['logo' => UploadedFile::fake()->create('logo.svg', 10, 'image/svg+xml')]);
        $svg->assertStatus(422)->assertJsonValidationErrors('logo');

        [$http] = $this->createSponsor(['website_url' => 'http://insecure.example']);
        $http->assertStatus(422)->assertJsonValidationErrors('website_url');

        [$dates] = $this->createSponsor(['start_date' => $this->day(10), 'end_date' => $this->day(5)]);
        $dates->assertStatus(422)->assertJsonValidationErrors('end_date');

        $other = $this->advertiser();
        $agreement = $this->agreement($other);
        [$agr] = $this->createSponsor(['agreement_id' => $agreement->id]);
        $agr->assertStatus(422)->assertJsonValidationErrors('agreement_id');

        $this->assertSame(0, AdTitleSponsorship::count());
    }

    public function test_impressions_and_clicks_are_counted_separately_from_campaigns(): void
    {
        $this->asAdmin();
        [$res] = $this->createSponsor();
        $id = $res->json('data.id');
        $this->postJson("/api/v1/admin/title-sponsors/{$id}/publish")->assertOk();
        $this->signOut();

        $token = $this->getJson('/api/v1/title-sponsor')->json('data.tracking_token');
        $headers = ['X-Ad-Viewer' => 'viewer-one-1234567890'];

        $this->postJson('/api/v1/title-sponsor/impression', ['tracking_token' => $token, 'page_key' => 'home'], $headers)
            ->assertOk()->assertJsonPath('data.impression_recorded', true)->assertJsonPath('data.is_unique', true);
        // Same viewer, same page, soon after: not counted again.
        $this->postJson('/api/v1/title-sponsor/impression', ['tracking_token' => $token, 'page_key' => 'home'], $headers)
            ->assertOk()->assertJsonPath('data.duplicate', true);
        // Another page counts.
        $this->postJson('/api/v1/title-sponsor/impression', ['tracking_token' => $token, 'page_key' => 'gat'], $headers)
            ->assertOk()->assertJsonPath('data.impression_recorded', true)->assertJsonPath('data.is_unique', false);
        $this->postJson('/api/v1/title-sponsor/impression', ['tracking_token' => $token, 'page_key' => 'home'], ['X-Ad-Viewer' => 'viewer-two-1234567890'])
            ->assertOk()->assertJsonPath('data.impression_recorded', true);
        $this->postJson('/api/v1/title-sponsor/click', ['tracking_token' => $token, 'page_key' => 'home'], $headers)
            ->assertOk()->assertJsonPath('data.click_recorded', true);
        $this->postJson('/api/v1/title-sponsor/click', ['tracking_token' => $token, 'page_key' => 'home'], $headers)
            ->assertOk()->assertJsonPath('data.duplicate', true);

        // Bad token or unknown page.
        $this->postJson('/api/v1/title-sponsor/impression', ['tracking_token' => 'forged.token', 'page_key' => 'home'])->assertStatus(422);
        $this->postJson('/api/v1/title-sponsor/impression', ['tracking_token' => $token, 'page_key' => 'exam_room'])->assertStatus(422);

        $this->assertSame(3, AdEvent::where('title_sponsorship_id', $id)->where('event_type', 'impression')->count());
        $this->assertSame(0, AdEvent::whereNotNull('title_sponsorship_id')->whereNotNull('campaign_id')->count());
        $this->assertSame(0, (int) DB::table('ad_campaign_daily_statistics')->sum('impressions'));

        $this->asAdmin();
        $report = $this->getJson("/api/v1/admin/title-sponsors/{$id}/analytics")->assertOk();
        $report->assertJsonPath('data.totals.impressions', 3)
            ->assertJsonPath('data.totals.clicks', 1)
            ->assertJsonPath('data.totals.unique_impressions', 2)
            ->assertJsonPath('data.totals.unique_reach_estimated', 2)
            ->assertJsonPath('data.totals.ctr', 33.33);
        $home = collect($report->json('data.by_page'))->firstWhere('page_key', 'home');
        $this->assertSame(2, $home['impressions']);
        $this->assertSame(1, $home['clicks']);

        // Campaign dashboard is unchanged by title sponsor events.
        $this->getJson('/api/v1/admin/ad-analytics/dashboard')->assertOk();

        // After deactivation, events are no longer counted.
        $this->postJson("/api/v1/admin/title-sponsors/{$id}/deactivate")->assertOk();
        $this->signOut();
        $this->postJson('/api/v1/title-sponsor/impression', ['tracking_token' => $token, 'page_key' => 'blueprint'], $headers)
            ->assertOk()->assertJsonPath('data.impression_recorded', false);
    }

    public function test_list_filters_and_advertiser_delete_guard(): void
    {
        $this->asAdmin();
        [$res, $advertiser] = $this->createSponsor();
        $this->getJson('/api/v1/admin/title-sponsors?status=draft')->assertOk()->assertJsonPath('meta.pagination.total', 1);
        $this->getJson('/api/v1/admin/title-sponsors?status=active')->assertOk()->assertJsonPath('meta.pagination.total', 0);
        $this->getJson('/api/v1/admin/title-sponsors?search=Acme')->assertOk()->assertJsonPath('meta.pagination.total', 1);
        $this->getJson('/api/v1/admin/title-sponsors/pages')->assertOk()->assertJsonCount(7, 'data.pages');

        $this->deleteJson("/api/v1/admin/advertisers/{$advertiser->id}")->assertStatus(422);
    }
}
