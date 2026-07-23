<?php

namespace App\Http\Controllers\Api;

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
        return response()->json(AIInsight::all());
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
        return response()->json(CompetitorSocialAccount::all());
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
        return response()->json(IntelligenceAlert::all());
    }
}
