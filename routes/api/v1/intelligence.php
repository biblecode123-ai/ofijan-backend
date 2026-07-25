<?php

use App\Http\Controllers\Api\V1\Intelligence\CompetitorController;
use App\Http\Controllers\Api\V1\Intelligence\IntelligenceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->group(function () {
    Route::get('/competitors', [CompetitorController::class, 'index']);
    Route::get('/competitors/categories', [CompetitorController::class, 'categories']);
    Route::get('/competitors/alerts', [CompetitorController::class, 'alerts']);
    Route::get('/competitors/features', [CompetitorController::class, 'allFeatures']);
    Route::get('/competitors/pricing', [CompetitorController::class, 'allPricing']);
    Route::get('/competitors/insights', [CompetitorController::class, 'allInsights']);
    Route::get('/competitors/reviews', [CompetitorController::class, 'allReviews']);
    Route::get('/competitors/social', [CompetitorController::class, 'allSocialAccounts']);
    Route::get('/competitors/content', [CompetitorController::class, 'allContentItems']);
    Route::get('/competitors/campaigns', [CompetitorController::class, 'allCampaigns']);
    Route::get('/competitors/{id}', [CompetitorController::class, 'show']);
    Route::post('/competitors', [CompetitorController::class, 'store']);
    Route::put('/competitors/{id}', [CompetitorController::class, 'update']);
    Route::delete('/competitors/{id}', [CompetitorController::class, 'destroy']);
    Route::get('/competitors/{id}/features', [CompetitorController::class, 'features']);
    Route::get('/competitors/{id}/pricing', [CompetitorController::class, 'pricing']);
    Route::get('/competitors/{id}/products', [CompetitorController::class, 'products']);
    Route::get('/competitors/{id}/insights', [CompetitorController::class, 'insights']);
    Route::get('/competitors/{id}/reviews', [CompetitorController::class, 'reviews']);
    Route::get('/competitors/{id}/social', [CompetitorController::class, 'socialAccounts']);
    Route::get('/competitors/{id}/content', [CompetitorController::class, 'contentItems']);
    Route::get('/competitors/{id}/campaigns', [CompetitorController::class, 'campaigns']);

    Route::get('/intelligence/dashboard', [IntelligenceController::class, 'dashboard']);
});
