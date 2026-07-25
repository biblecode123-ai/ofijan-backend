<?php

namespace App\Http\Controllers\Api\V1\Intelligence;

use App\Http\Controllers\Controller;
use App\Models\Intelligence\AIInsight;
use App\Models\Intelligence\Competitor;
use App\Models\Intelligence\CompetitorSocialAccount;
use App\Models\Intelligence\CrawlerSource;
use App\Models\Intelligence\CrawlResult;
use App\Models\Intelligence\DigitalChannel;
use App\Models\Intelligence\IntelligenceAlert;
use App\Models\Intelligence\IntelligenceConnection;
use App\Models\Intelligence\IntelligenceReport;
use App\Models\Intelligence\SocialMetric;
use App\Models\PointsSetting;
use App\Services\Intelligence\IntelligenceService;
use App\Services\IntelligenceEngineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IntelligenceController extends Controller
{
    public function __construct(
        protected IntelligenceService $service,
        protected IntelligenceEngineService $engineService
    ) {}

    /**
     * GET /intelligence/dashboard
     * GET /market-intelligence/dashboard
     */
    public function dashboard(): JsonResponse
    {
        return response()->json($this->service->getDashboardData());
    }

    /**
     * GET /market-intelligence/social
     * Returns social accounts across all competitors with channel names and metrics.
     */
    public function social(): JsonResponse
    {
        $accounts = CompetitorSocialAccount::with([
            'competitor:id,name',
            'channel:id,name,type',
            'metrics' => fn($q) => $q->latest('recorded_at')->limit(1),
        ])
            ->get()
            ->map(fn($account) => [
                'id' => $account->id,
                'competitor_id' => $account->competitor_id,
                'competitor_name' => $account->competitor?->name,
                'platform' => $account->channel?->name ?? 'Unknown',
                'channel_type' => $account->channel?->type,
                'handle' => $account->username ?? $account->account_name,
                'url' => $account->url,
                'followers' => (int) ($account->followers ?? 0),
                'following' => (int) ($account->following ?? 0),
                'verified' => (bool) ($account->verified ?? false),
                'engagement_rate' => $account->metrics->first()?->engagement_rate,
                'last_checked' => $account->last_checked?->toIso8601String(),
                'status' => $account->status,
            ]);

        return response()->json([
            'data' => $accounts,
            'total' => $accounts->count(),
            'total_followers' => $accounts->sum('followers'),
        ]);
    }

    /**
     * GET /market-intelligence/websites
     * Returns competitor website information and tracking metadata.
     */
    public function websites(): JsonResponse
    {
        $competitors = Competitor::select(['id', 'name', 'slug', 'website', 'country', 'city', 'status'])
            ->whereNotNull('website')
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'website' => $c->website,
                'country' => $c->country,
                'city' => $c->city,
                'status' => $c->status,
            ]);

        return response()->json([
            'data' => $competitors,
            'total' => $competitors->count(),
        ]);
    }

    /**
     * GET /market-intelligence/crawlers
     * Returns crawler source status and recent crawl results.
     */
    public function crawlers(): JsonResponse
    {
        $sources = CrawlerSource::withCount(['results'])
            ->with(['results' => fn($q) => $q->latest('crawled_at')->limit(1)])
            ->get()
            ->map(fn($source) => [
                'id' => $source->id,
                'name' => $source->name,
                'url' => $source->url,
                'crawl_frequency' => $source->crawl_frequency,
                'is_active' => (bool) ($source->is_active ?? false),
                'total_crawls' => $source->results_count,
                'last_crawled_at' => $source->results->first()?->crawled_at?->toIso8601String(),
                'last_result' => $source->results->first()?->data,
            ]);

        // Recent crawl results across all sources
        $recentCrawls = CrawlResult::with('source:id,name')
            ->latest('crawled_at')
            ->limit(20)
            ->get()
            ->map(fn($r) => [
                'id' => $r->id,
                'source_name' => $r->source?->name,
                'crawled_at' => $r->crawled_at?->toIso8601String(),
                'data_summary' => is_array($r->data) ? array_keys($r->data) : null,
            ]);

        return response()->json([
            'sources' => $sources,
            'recent_crawls' => $recentCrawls,
            'active_sources' => $sources->where('is_active', true)->count(),
            'total_sources' => $sources->count(),
        ]);
    }

    /**
     * POST /market-intelligence/crawlers/trigger
     */
    public function triggerCrawler(Request $request): JsonResponse
    {
        $competitorId = $request->input('competitor_id');
        $this->engineService->triggerCrawler($competitorId);
        return response()->json(['message' => 'Crawler triggered']);
    }

    /**
     * GET /market-intelligence/insights
     * Returns all AI-generated insights with competitor context.
     */
    public function insights(): JsonResponse
    {
        $insights = AIInsight::with('competitor:id,name')
            ->latest()
            ->limit(100)
            ->get()
            ->map(fn($insight) => [
                'id' => $insight->id,
                'competitor_id' => $insight->competitor_id,
                'competitor_name' => $insight->competitor?->name,
                'insight' => $insight->insight,
                'category' => $insight->category ?? 'General',
                'confidence_score' => $insight->confidence_score ?? $insight->ai_confidence_score ?? null,
                'source' => $insight->source ?? 'AI Engine',
                'created_at' => $insight->created_at?->toIso8601String(),
            ]);

        return response()->json([
            'data' => $insights,
            'total' => $insights->count(),
        ]);
    }

    /**
     * GET /market-intelligence/reports
     * Returns generated intelligence reports.
     */
    public function reports(): JsonResponse
    {
        $reports = IntelligenceReport::latest('generated_at')
            ->limit(50)
            ->get()
            ->map(fn($report) => [
                'id' => $report->id,
                'title' => $report->title,
                'summary' => $report->summary,
                'generated_at' => $report->generated_at instanceof \Carbon\Carbon
                    ? $report->generated_at->toIso8601String()
                    : $report->generated_at,
                'created_at' => $report->created_at?->toIso8601String(),
            ]);

        return response()->json([
            'data' => $reports,
            'total' => $reports->count(),
        ]);
    }

    /**
     * GET /market-intelligence/alerts
     * Returns intelligence alerts.
     */
    public function alerts(): JsonResponse
    {
        $alerts = IntelligenceAlert::latest()
            ->limit(100)
            ->get()
            ->map(fn($alert) => [
                'id' => $alert->id,
                'competitor_id' => $alert->competitor_id ?? null,
                'message' => $alert->message,
                'severity' => $alert->severity ?? 'medium',
                'category' => $alert->category ?? 'general',
                'is_read' => (bool) ($alert->is_read ?? false),
                'created_at' => $alert->created_at?->toIso8601String(),
            ]);

        return response()->json([
            'data' => $alerts,
            'total' => $alerts->count(),
            'unread_count' => $alerts->where('is_read', false)->count(),
        ]);
    }

    /**
     * GET /market-intelligence/settings
     * Returns intelligence-related system settings.
     */
    public function settings(): JsonResponse
    {
        $intelligenceSettings = PointsSetting::active()
            ->where(function ($q) {
                $q->where('group', 'intelligence')
                  ->orWhere('key', 'like', 'intelligence_%');
            })
            ->get()
            ->map(fn($s) => [
                'key' => $s->key,
                'value' => $s->value,
                'group' => $s->group,
                'description' => $s->description,
            ]);

        // Include crawl engine connection status
        $connection = IntelligenceConnection::where('status', 'ACTIVE')->first();

        return response()->json([
            'settings' => $intelligenceSettings,
            'connection' => $connection ? [
                'id' => $connection->id,
                'name' => $connection->name,
                'api_url' => $connection->api_url,
                'status' => $connection->status,
                'connected_at' => $connection->last_synced_at?->toIso8601String(),
            ] : null,
        ]);
    }

    /**
     * POST /market-intelligence/settings
     */
    public function updateSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'key' => 'required|string',
            'value' => 'required|string',
            'group' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        PointsSetting::updateOrCreate(
            ['key' => $validated['key']],
            [
                'value' => $validated['value'],
                'group' => $validated['group'] ?? 'intelligence',
                'description' => $validated['description'] ?? null,
                'is_active' => true,
            ]
        );

        return response()->json(['message' => 'Setting saved']);
    }
}
