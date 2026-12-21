<?php

namespace Tests\Feature\Ads;

use App\Models\AdAgreement;
use App\Models\AdCampaign;
use App\Models\AdCampaignCreative;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Admin flow: advertiser -> agreement -> payment -> campaign -> creative ->
 * approval -> activation, with the approval rules.
 */
class AdAdminWorkflowTest extends TestCase
{
    use RefreshDatabase;
    use AdsTestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpAds();
    }

    public function test_admin_routes_need_an_admin(): void
    {
        $this->getJson('/api/v1/admin/advertisers')->assertStatus(401);
        $this->actingAs($this->student(), 'sanctum');
        $this->getJson('/api/v1/admin/advertisers')->assertStatus(403);
        $this->getJson('/api/v1/admin/ad-campaigns')->assertStatus(403);
    }

    public function test_full_workflow_from_advertiser_to_live_ad(): void
    {
        $this->asAdmin();

        // Advertiser with a logo.
        $adv = $this->post('/api/v1/admin/advertisers', [
            'company_name' => 'Abyssinia Books',
            'email' => 'ads@abyssinia.example',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
        ], ['Accept' => 'application/json'])->assertStatus(201)
            ->assertJsonPath('data.company_name', 'Abyssinia Books')
            ->assertJsonPath('data.status', 'active')
            ->json('data');
        $this->assertNotEmpty($adv['logo_url']);
        $this->getJson('/api/v1/admin/advertisers?search=Abyssinia')->assertOk()
            ->assertJsonPath('meta.pagination.total', 1);

        // Agreement: number generated, ETB by default, unpaid.
        $agreement = $this->postJson('/api/v1/admin/ad-agreements', [
            'advertiser_id' => $adv['id'],
            'title' => 'Exit exam season',
            'total_amount' => 30000,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'channels' => ['website'],
        ])->assertStatus(201)
            ->assertJsonPath('data.currency', 'ETB')
            ->assertJsonPath('data.agreement_status', 'draft')
            ->assertJsonPath('data.payment_status', 'unpaid')
            ->json('data');
        $this->assertSame('OFJ-AD-'.now()->year.'-0001', $agreement['agreement_number']);
        $second = $this->postJson('/api/v1/admin/ad-agreements', [
            'advertiser_id' => $adv['id'], 'title' => 'Second', 'total_amount' => 0,
            'start_date' => now()->toDateString(), 'end_date' => now()->addDay()->toDateString(),
        ])->assertStatus(201)->json('data');
        $this->assertSame('OFJ-AD-'.now()->year.'-0002', $second['agreement_number']);
        $this->postJson('/api/v1/admin/ad-agreements', [
            'advertiser_id' => $adv['id'], 'title' => 'Bad dates', 'total_amount' => 10,
            'start_date' => now()->toDateString(), 'end_date' => now()->subDay()->toDateString(),
        ])->assertStatus(422)->assertJsonValidationErrors('end_date');

        // Contract (private disk) and approval.
        $this->post("/api/v1/admin/ad-agreements/{$agreement['id']}/contract", [
            'contract' => UploadedFile::fake()->create('contract.pdf', 300, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('data.has_contract', true);
        $path = AdAgreement::find($agreement['id'])->contract_path;
        Storage::disk('local')->assertExists($path);
        Storage::disk('public')->assertMissing($path);
        $this->get("/api/v1/admin/ad-agreements/{$agreement['id']}/contract")->assertOk();
        $this->postJson("/api/v1/admin/ad-agreements/{$agreement['id']}/approve")->assertOk()
            ->assertJsonPath('data.agreement_status', 'approved');

        // Payments: partial, then paid.
        $this->post("/api/v1/admin/ad-agreements/{$agreement['id']}/payments", [
            'amount_paid' => 10000, 'payment_date' => now()->toDateString(), 'payment_method' => 'bank_transfer',
            'receipt' => UploadedFile::fake()->create('receipt.jpg', 100, 'image/jpeg'),
        ], ['Accept' => 'application/json'])->assertStatus(201)->assertJsonPath('data.currency', 'ETB');
        $this->assertSame('partially_paid', AdAgreement::find($agreement['id'])->payment_status);

        // Campaign with placements and targeting.
        $campaign = $this->postJson('/api/v1/admin/ad-campaigns', [
            'advertiser_id' => $adv['id'],
            'agreement_id' => $agreement['id'],
            'campaign_name' => 'Exit exam banner',
            'start_at' => now()->subMinute()->toIso8601String(),
            'end_at' => now()->addWeeks(2)->toIso8601String(),
            'priority' => 50,
            'placements' => [['placement_key' => 'site_footer_banner', 'channel' => 'website']],
            'targeting' => [['rule_type' => 'audience', 'value' => 'guest', 'mode' => 'include']],
        ])->assertStatus(201)->assertJsonPath('data.campaign_status', 'draft')->json('data');
        $this->assertSame('site_footer_banner', $campaign['placements'][0]['placement_key']);

        // Creative: wrong type, too big and http click URL are refused.
        $cid = $campaign['id'];
        $this->post("/api/v1/admin/ad-campaigns/{$cid}/creatives", [
            'title' => 'Banner', 'media_type' => 'image',
            'media' => UploadedFile::fake()->create('banner.mp4', 100, 'video/mp4'),
        ], ['Accept' => 'application/json'])->assertStatus(422)->assertJsonValidationErrors('media');
        $this->post("/api/v1/admin/ad-campaigns/{$cid}/creatives", [
            'title' => 'Banner', 'media_type' => 'image',
            'media' => UploadedFile::fake()->create('banner.png', 6000, 'image/png'),
        ], ['Accept' => 'application/json'])->assertStatus(422)->assertJsonValidationErrors('media');
        $this->post("/api/v1/admin/ad-campaigns/{$cid}/creatives", [
            'title' => 'Banner', 'media_type' => 'image', 'click_url' => 'http://abyssinia.example',
            'media' => UploadedFile::fake()->image('banner.png', 1200, 150),
        ], ['Accept' => 'application/json'])->assertStatus(422)->assertJsonValidationErrors('click_url');

        $creative = $this->post("/api/v1/admin/ad-campaigns/{$cid}/creatives", [
            'title' => 'Banner', 'media_type' => 'image', 'click_url' => 'https://abyssinia.example/exit',
            'call_to_action' => 'Shop now',
            'media' => UploadedFile::fake()->image('banner.png', 1200, 150),
        ], ['Accept' => 'application/json'])->assertStatus(201)->assertJsonPath('data.creative_status', 'draft')->json('data');
        Storage::disk('public')->assertExists(AdCampaignCreative::find($creative['id'])->media_path);

        // Video creative up to 50 MB is accepted.
        $this->post("/api/v1/admin/ad-campaigns/{$cid}/creatives", [
            'title' => 'Video', 'media_type' => 'video',
            'media' => UploadedFile::fake()->create('clip.mp4', 40000, 'video/mp4'),
        ], ['Accept' => 'application/json'])->assertStatus(201);
        $this->post("/api/v1/admin/ad-campaigns/{$cid}/creatives", [
            'title' => 'Too big', 'media_type' => 'video',
            'media' => UploadedFile::fake()->create('clip.mp4', 52000, 'video/mp4'),
        ], ['Accept' => 'application/json'])->assertStatus(422);

        // Activation before approval is refused.
        $this->postJson("/api/v1/admin/ad-campaigns/{$cid}/activate")->assertStatus(422);
        $this->postJson("/api/v1/admin/ad-campaigns/{$cid}/approve")->assertStatus(422); // still draft

        $this->postJson("/api/v1/admin/ad-campaigns/{$cid}/submit")->assertOk()->assertJsonPath('data.campaign_status', 'pending_approval');
        // Partly paid: approval needs a payment override reason.
        $this->postJson("/api/v1/admin/ad-campaigns/{$cid}/approve")->assertStatus(422)
            ->assertJsonValidationErrors('payment_override_reason');
        $this->postJson("/api/v1/admin/ad-campaigns/{$cid}/approve", ['payment_override_reason' => 'Balance due on 30 Dec per CEO'])
            ->assertOk()->assertJsonPath('data.campaign_status', 'approved');
        $this->assertSame('Balance due on 30 Dec per CEO', AdCampaign::find($cid)->payment_override_reason);

        // Locked after approval.
        $this->putJson("/api/v1/admin/ad-campaigns/{$cid}", ['agreement_id' => $second['id']])->assertStatus(422);

        // No approved creative yet: activation refused, eligibility says why.
        $this->postJson("/api/v1/admin/ad-campaigns/{$cid}/activate")->assertStatus(422)->assertJsonValidationErrors('creatives');
        $checks = collect($this->getJson("/api/v1/admin/ad-campaigns/{$cid}/eligibility")->assertOk()->json('data.checks'))->keyBy('key');
        $this->assertFalse($checks['creatives']['passed']);
        $this->assertTrue($checks['placements']['passed']);

        $this->postJson("/api/v1/admin/ad-creatives/{$creative['id']}/approve")->assertOk()->assertJsonPath('data.creative_status', 'approved');
        $this->getJson("/api/v1/admin/ad-campaigns/{$cid}/eligibility")->assertJsonPath('data.eligible', true);
        $this->postJson("/api/v1/admin/ad-campaigns/{$cid}/activate")->assertOk()->assertJsonPath('data.campaign_status', 'running');

        // It now serves to guests.
        $this->signOut();
        $this->getAds('site_footer_banner')->assertJsonPath('data.0.id', 'c'.$creative['id'])
            ->assertJsonPath('data.0.click_url', 'https://abyssinia.example/exit')
            ->assertJsonPath('data.0.sponsor_name', 'Abyssinia Books');
    }

    public function test_approval_rules_for_agreement_exceptions_and_placements(): void
    {
        $this->asAdmin();
        $adv = $this->advertiser();
        $base = [
            'advertiser_id' => $adv->id,
            'campaign_name' => 'No agreement',
            'start_at' => now()->toIso8601String(),
            'end_at' => now()->addWeek()->toIso8601String(),
            'placements' => [['placement_key' => 'blog_sidebar', 'channel' => 'website']],
        ];

        // No agreement and no exception reason: refused at create (contract).
        $this->postJson('/api/v1/admin/ad-campaigns', $base)->assertStatus(422)->assertJsonValidationErrors('agreement_id');

        // Exception reason cleared later: approval refuses it.
        $id = $this->postJson('/api/v1/admin/ad-campaigns', $base + ['agreement_exception_reason' => 'Temp'])->assertStatus(201)->json('data.id');
        AdCampaign::whereKey($id)->update(['agreement_exception_reason' => null]);
        $this->postJson("/api/v1/admin/ad-campaigns/{$id}/submit")->assertOk();
        $this->postJson("/api/v1/admin/ad-campaigns/{$id}/approve")->assertStatus(422)->assertJsonValidationErrors('agreement_id');
        $this->postJson("/api/v1/admin/ad-campaigns/{$id}/reject", ['reason' => 'No paperwork'])->assertOk()
            ->assertJsonPath('data.campaign_status', 'rejected');

        // With an exception reason and no agreement: no payment override needed.
        $id = $this->postJson('/api/v1/admin/ad-campaigns', $base + ['agreement_exception_reason' => 'Free partner slot'])->json('data.id');
        $this->postJson("/api/v1/admin/ad-campaigns/{$id}/submit")->assertOk();
        $this->postJson("/api/v1/admin/ad-campaigns/{$id}/approve")->assertOk();

        // No placements: refused.
        $noPlacement = array_merge($base, ['placements' => [], 'agreement_exception_reason' => 'Partner']);
        $id = $this->postJson('/api/v1/admin/ad-campaigns', $noPlacement)->json('data.id');
        $this->postJson("/api/v1/admin/ad-campaigns/{$id}/submit")->assertOk();
        $this->postJson("/api/v1/admin/ad-campaigns/{$id}/approve")->assertStatus(422)->assertJsonValidationErrors('placements');

        // Draft agreement: needs an exception; paid agreement needs no override.
        $draft = $this->agreement($adv, ['agreement_status' => 'draft', 'payment_status' => 'paid']);
        $id = $this->postJson('/api/v1/admin/ad-campaigns', $base + ['agreement_id' => $draft->id])->json('data.id');
        $this->postJson("/api/v1/admin/ad-campaigns/{$id}/submit")->assertOk();
        $this->postJson("/api/v1/admin/ad-campaigns/{$id}/approve")->assertStatus(422)->assertJsonValidationErrors('agreement_id');

        // Agreement of another advertiser is refused at create.
        $foreign = $this->agreement($this->advertiser());
        $this->postJson('/api/v1/admin/ad-campaigns', $base + ['agreement_id' => $foreign->id])->assertStatus(422)
            ->assertJsonValidationErrors('agreement_id');
        // End before start is refused.
        $this->postJson('/api/v1/admin/ad-campaigns', array_merge($base, ['end_at' => now()->subDay()->toIso8601String()]))
            ->assertStatus(422);
    }

    public function test_approved_creative_is_immutable_and_replacement_archives_it_on_approval(): void
    {
        [$campaign, $creative] = $this->liveCampaign();
        $this->asAdmin();

        $this->post("/api/v1/admin/ad-creatives/{$creative->id}", [
            '_method' => 'PUT', 'title' => 'Changed',
        ], ['Accept' => 'application/json'])->assertStatus(422);
        $this->assertNotSame('Changed', $creative->fresh()->title);

        $replacement = $this->post("/api/v1/admin/ad-creatives/{$creative->id}/replace", [
            'title' => 'New banner', 'media' => UploadedFile::fake()->image('new.png', 1200, 150),
        ], ['Accept' => 'application/json'])->assertStatus(201)
            ->assertJsonPath('data.creative_status', 'pending_review')
            ->assertJsonPath('data.replaces_creative_id', $creative->id)
            ->json('data');

        // The old one keeps serving until the replacement is approved.
        $this->assertSame('approved', $creative->fresh()->creative_status);
        $this->postJson("/api/v1/admin/ad-creatives/{$replacement['id']}/approve")->assertOk();
        $this->assertSame('archived', $creative->fresh()->creative_status);

        $this->signOut();
        $this->getAds('site_footer_banner')->assertJsonPath('data.0.id', 'c'.$replacement['id']);

        // Rejecting needs notes; editing a rejected creative puts it back to draft.
        $this->asAdmin();
        $draft = $this->post("/api/v1/admin/ad-campaigns/{$campaign->id}/creatives", [
            'title' => 'Text ad', 'media_type' => 'text', 'description' => 'Hello',
        ], ['Accept' => 'application/json'])->assertStatus(201)->json('data');
        $this->postJson("/api/v1/admin/ad-creatives/{$draft['id']}/reject")->assertStatus(422);
        $this->postJson("/api/v1/admin/ad-creatives/{$draft['id']}/reject", ['notes' => 'Typo in copy'])->assertOk();
        $this->putJson("/api/v1/admin/ad-creatives/{$draft['id']}", ['description' => 'Hello there'])->assertOk()
            ->assertJsonPath('data.creative_status', 'draft');
    }

    public function test_placements_and_audiences_lists(): void
    {
        $this->asAdmin();
        $placements = collect($this->getJson('/api/v1/admin/ad-placements')->assertOk()->json('data'));
        $this->assertTrue($placements->pluck('placement_key')->contains('site_popup'));
        $this->assertCount(count(config('ads.placements')), $placements);

        $popup = $placements->firstWhere('placement_key', 'site_popup');
        $this->putJson("/api/v1/admin/ad-placements/{$popup['id']}", ['is_active' => false])->assertOk()
            ->assertJsonPath('data.is_active', false);

        $this->getJson('/api/v1/admin/ad-audiences')->assertOk();
    }

    public function test_advertiser_archive_and_delete_rules(): void
    {
        $this->asAdmin();
        $adv = $this->advertiser();
        $this->agreement($adv);
        $this->deleteJson("/api/v1/admin/advertisers/{$adv->id}")->assertStatus(422);
        $this->postJson("/api/v1/admin/advertisers/{$adv->id}/archive")->assertOk()->assertJsonPath('data.status', 'archived');
        $this->postJson('/api/v1/admin/ad-agreements', [
            'advertiser_id' => $adv->id, 'title' => 'x', 'total_amount' => 1,
            'start_date' => now()->toDateString(), 'end_date' => now()->addDay()->toDateString(),
        ])->assertStatus(422);

        $empty = $this->advertiser();
        $this->deleteJson("/api/v1/admin/advertisers/{$empty->id}")->assertSuccessful();
        $this->assertSoftDeleted('advertisers', ['id' => $empty->id]);
    }
}
