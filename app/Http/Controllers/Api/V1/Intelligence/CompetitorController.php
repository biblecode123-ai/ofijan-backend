<?php

namespace App\Http\Controllers\Api\V1\Intelligence;

use App\Http\Controllers\Controller;
use App\Http\Requests\Intelligence\StoreCompetitorRequest;
use App\Http\Requests\Intelligence\UpdateCompetitorRequest;
use App\Http\Resources\CompetitorResource;
use App\Models\Intelligence\AIInsight;
use App\Models\Intelligence\AppReview;
use App\Models\Intelligence\CompetitorCategory;
use App\Models\Intelligence\CompetitorContent;
use App\Models\Intelligence\CompetitorFeature;
use App\Models\Intelligence\CompetitorPricing;
use App\Models\Intelligence\CompetitorProduct;
use App\Models\Intelligence\CompetitorSocialAccount;
use App\Models\Intelligence\MarketingCampaign;
use App\Models\Intelligence\IntelligenceAlert;
use App\Services\Intelligence\CompetitorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class CompetitorController extends Controller
{
    public function __construct(
        protected CompetitorService $service
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return CompetitorResource::collection($this->service->getAll());
    }

    public function show(string $id): CompetitorResource
    {
        return new CompetitorResource($this->service->getById($id));
    }

    public function store(StoreCompetitorRequest $request): CompetitorResource
    {
        return new CompetitorResource($this->service->create($request->validated()));
    }

    public function update(UpdateCompetitorRequest $request, string $id): CompetitorResource
    {
        return new CompetitorResource($this->service->update($id, $request->validated()));
    }

    public function destroy(string $id): JsonResponse
    {
        $this->service->delete($id);
        return response()->json(['message' => 'Competitor deleted successfully.']);
    }

    public function categories(): JsonResponse
    {
        return response()->json(CompetitorCategory::all());
    }

    public function features(string $id): JsonResponse
    {
        return response()->json(CompetitorFeature::where('competitor_id', $id)->get());
    }

    public function allFeatures(): JsonResponse
    {
        return response()->json(CompetitorFeature::all());
    }

    public function pricing(string $id): JsonResponse
    {
        return response()->json(CompetitorPricing::where('competitor_id', $id)->get());
    }

    public function allPricing(): JsonResponse
    {
        return response()->json(CompetitorPricing::all());
    }

    public function products(string $id): JsonResponse
    {
        return response()->json(CompetitorProduct::where('competitor_id', $id)->get());
    }

    public function insights(string $id): JsonResponse
    {
        return response()->json(AIInsight::where('competitor_id', $id)->get());
    }

    public function allInsights(): JsonResponse
    {
        $insights = AIInsight::all()->map(function ($insight) {
            return [
                'id' => $insight->id,
                'competitor_id' => $insight->competitor_id,
                'title' => Str::limit($insight->insight ?? 'AI Insight', 80),
                'content' => $insight->insight ?? '',
                'insight_type' => $insight->category ?? 'General',
                'source' => 'AI Engine',
                'created_at' => $insight->created_at,
            ];
        });

        return response()->json($insights);
    }

    public function reviews(string $id): JsonResponse
    {
        return response()->json(AppReview::whereHas('app', fn($q) => $q->where('competitor_id', $id))->get());
    }

    public function allReviews(): JsonResponse
    {
        return response()->json(AppReview::with('app')->get());
    }

    public function socialAccounts(string $id): JsonResponse
    {
        return response()->json(CompetitorSocialAccount::where('competitor_id', $id)->get());
    }

    public function allSocialAccounts(): JsonResponse
    {
        $accounts = CompetitorSocialAccount::all()->map(function ($account) {
            return [
                'id' => $account->id,
                'competitor_id' => $account->competitor_id,
                'platform' => $account->channel_id ? 'Channel ' . $account->channel_id : 'Social',
                'handle' => $account->username ?? $account->account_name ?? 'Unknown',
                'url' => $account->url ?? '',
                'followers_count' => (int) ($account->followers ?? 0),
                'followers' => (int) ($account->followers ?? 0),
            ];
        });

        return response()->json($accounts);
    }

    public function contentItems(string $id): JsonResponse
    {
        return response()->json(CompetitorContent::where('competitor_id', $id)->get());
    }

    public function allContentItems(): JsonResponse
    {
        return response()->json(CompetitorContent::all());
    }

    public function campaigns(string $id): JsonResponse
    {
        return response()->json(MarketingCampaign::all());
    }

    public function allCampaigns(): JsonResponse
    {
        return response()->json(MarketingCampaign::all());
    }

    public function alerts(): JsonResponse
    {
        $alerts = IntelligenceAlert::all()->map(function ($alert) {
            return [
                'id' => $alert->id,
                'competitor_id' => null,
                'title' => $alert->message ?? 'Alert',
                'description' => $alert->message ?? '',
                'type' => 'intelligence',
                'severity' => $alert->severity ?? 'medium',
                'is_read' => (bool) ($alert->is_read ?? false),
                'created_at' => $alert->created_at,
            ];
        });

        return response()->json($alerts);
    }
}
