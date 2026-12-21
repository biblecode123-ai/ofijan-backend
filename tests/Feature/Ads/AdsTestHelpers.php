<?php

namespace Tests\Feature\Ads;

use App\Models\Ad;
use App\Models\AdAgreement;
use App\Models\AdCampaign;
use App\Models\AdCampaignCreative;
use App\Models\AdPlacement;
use App\Models\Advertiser;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Services\Ads\AdCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Shared setup for the sponsorship ads feature tests.
 */
trait AdsTestHelpers
{
    protected function setUpAds(): void
    {
        // Telescope's query watcher looks up monitored tags right after the
        // first query of an authenticated user. With actingAs() that query
        // can be an INSERT, and the lookup resets PDO::lastInsertId() to 0.
        if (class_exists(\Laravel\Telescope\Telescope::class)) {
            \Laravel\Telescope\Telescope::stopRecording();
        }
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $this->artisan('ads:seed-placements')->assertExitCode(0);
        Storage::fake('public');
        Storage::fake('local');
        Cache::flush();
    }

    protected function roleId(string $slug): int
    {
        return (int) DB::table('roles')->where('slug', $slug)->value('id');
    }

    protected function adminUser(): User
    {
        return User::factory()->create(['role_id' => $this->roleId('admin')]);
    }

    protected function student(array $attrs = []): User
    {
        return User::factory()->create(array_merge(['role_id' => $this->roleId('student')], $attrs));
    }

    protected function asAdmin(): User
    {
        $admin = $this->adminUser();
        $this->actingAs($admin, 'sanctum');

        return $admin;
    }

    protected function signOut(): void
    {
        $this->app['auth']->forgetGuards();
    }

    protected function placement(string $key): AdPlacement
    {
        return AdPlacement::where('placement_key', $key)->firstOrFail();
    }

    protected function department(?int $categoryId = null): int
    {
        $collegeId = (int) DB::table('colleges')->insertGetId(['name' => 'Ads College '.uniqid(), 'created_at' => now(), 'updated_at' => now()]);

        return (int) DB::table('departments')->insertGetId([
            'name' => 'Ads Dept '.uniqid(),
            'college_id' => $collegeId,
            'exam_category_id' => $categoryId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function category(string $slug): int
    {
        return (int) DB::table('exam_categories')->insertGetId([
            'name' => ucfirst($slug).' '.uniqid(),
            'slug' => $slug.'-'.uniqid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function premiumStudent(): User
    {
        $dept = $this->department();
        $user = $this->student(['department_id' => $dept, 'is_premium' => true, 'premium_expires_at' => now()->addYear()]);
        $plan = Plan::create(['name' => 'Premium Ads Test '.uniqid(), 'price' => 250, 'duration_days' => 365, 'is_active' => true]);
        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'department_id' => $dept,
            'start_date' => now()->subDay(),
            'end_date' => now()->addYear(),
            'status' => 'active',
            'source' => 'payment',
        ]);

        return $user;
    }

    protected function advertiser(array $attrs = []): Advertiser
    {
        return Advertiser::create(array_merge(['company_name' => 'Acme '.uniqid(), 'status' => 'active'], $attrs));
    }

    /**
     * A running campaign with one approved image creative.
     *
     * @return array{0: AdCampaign, 1: AdCampaignCreative}
     */
    protected function liveCampaign(array $opts = []): array
    {
        $advertiser = $opts['advertiser'] ?? $this->advertiser();
        $agreement = $opts['agreement'] ?? null;
        $campaign = AdCampaign::create(array_merge([
            'advertiser_id' => $advertiser->id,
            'agreement_id' => $agreement?->id,
            'agreement_exception_reason' => $agreement ? null : 'Test exception',
            'campaign_name' => 'Campaign '.uniqid(),
            'start_at' => now()->subDay(),
            'end_at' => now()->addDays(10),
            'campaign_status' => 'running',
            'priority' => 50,
            'approved_at' => now(),
        ], $opts['campaign'] ?? []));
        foreach ($opts['placements'] ?? [['site_footer_banner', 'website']] as [$key, $channel]) {
            $campaign->campaignPlacements()->create(['placement_id' => $this->placement($key)->id, 'channel' => $channel, 'status' => 'active']);
        }
        foreach ($opts['targeting'] ?? [] as [$type, $value, $mode]) {
            $campaign->targeting()->create(['rule_type' => $type, 'value' => $value, 'mode' => $mode]);
        }
        $creative = AdCampaignCreative::create(array_merge([
            'campaign_id' => $campaign->id,
            'title' => 'Creative '.uniqid(),
            'media_type' => 'image',
            'media_path' => 'ads/campaigns/'.$campaign->id.'/banner.png',
            'click_url' => 'https://sponsor.example.com/landing',
            'call_to_action' => 'Visit',
            'creative_status' => 'approved',
            'approved_at' => now(),
        ], $opts['creative'] ?? []));
        AdCache::bump();

        return [$campaign, $creative];
    }

    protected function legacyAd(array $attrs = []): Ad
    {
        $creator = $attrs['created_by'] ?? $this->adminUser()->id;
        $ad = Ad::create(array_merge([
            'title' => 'Legacy '.uniqid(),
            'description' => 'Old ad',
            'ad_type' => 'banner',
            'placement' => 'header',
            'start_date' => now()->subDays(2)->toDateString(),
            'expiration_date' => now()->addDays(5)->toDateString(),
            'created_by' => $creator,
            'is_active' => true,
        ], $attrs));
        AdCache::bump();

        return $ad;
    }

    protected function agreement(Advertiser $advertiser, array $attrs = []): AdAgreement
    {
        return AdAgreement::create(array_merge([
            'advertiser_id' => $advertiser->id,
            'agreement_number' => 'T-'.uniqid(),
            'title' => 'Agreement',
            'total_amount' => 1000,
            'currency' => 'ETB',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addMonth()->toDateString(),
            'agreement_status' => 'approved',
            'payment_status' => 'paid',
        ], $attrs));
    }

    protected function getAds(string $placement, array $query = [], array $headers = [])
    {
        $qs = $query ? '?'.http_build_query($query) : '';

        return $this->getJson('/api/v1/ads/active/'.$placement.$qs, array_merge(['X-Ad-Viewer' => 'viewer-'.$this->viewerId()], $headers));
    }

    protected string $viewer = '';

    protected function viewerId(): string
    {
        if ($this->viewer === '') {
            $this->viewer = substr(md5(uniqid('', true)), 0, 16);
        }

        return $this->viewer;
    }

    protected function newViewer(): void
    {
        $this->viewer = '';
    }
}
