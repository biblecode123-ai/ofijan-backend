<?php

use App\Http\Controllers\Api\V1\Ad\AdController;
use App\Http\Controllers\Api\V1\Ads\AdDeliveryController;
use App\Http\Controllers\Api\V1\Ads\Admin\AdvertiserController;
use App\Http\Controllers\Api\V1\Ads\Admin\AgreementController;
use App\Http\Controllers\Api\V1\Ads\Admin\AnalyticsController;
use App\Http\Controllers\Api\V1\Ads\Admin\AudienceController;
use App\Http\Controllers\Api\V1\Ads\Admin\AuditLogController;
use App\Http\Controllers\Api\V1\Ads\Admin\CampaignController;
use App\Http\Controllers\Api\V1\Ads\Admin\CreativeController;
use App\Http\Controllers\Api\V1\Ads\Admin\PlacementController;
use App\Http\Controllers\Api\V1\Ads\Admin\TitleSponsorController as AdminTitleSponsorController;
use App\Http\Controllers\Api\V1\Ads\TitleSponsorController;
use App\Http\Middleware\BumpAdCacheVersion;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Ad Routes - V1 (sponsorship ads, contract v1)
|--------------------------------------------------------------------------
*/

// ---------- Public delivery and tracking ----------
Route::get('/ads/active/{placement}', [AdDeliveryController::class, 'active'])
    ->where('placement', '[A-Za-z0-9_-]+')
    ->middleware('throttle:ad-delivery');

Route::middleware('throttle:ad-events')->group(function () {
    Route::post('/ads/events', [AdDeliveryController::class, 'batch']);
    Route::post('/ads/{id}/impression', [AdDeliveryController::class, 'impression'])->where('id', 'c?[0-9]+');
    Route::post('/ads/{id}/click', [AdDeliveryController::class, 'click'])->where('id', 'c?[0-9]+');
    Route::post('/ads/{id}/dismiss', [AdDeliveryController::class, 'dismiss'])->where('id', 'c?[0-9]+');
});

// ---------- Public title sponsor ----------
Route::get('/title-sponsor', [TitleSponsorController::class, 'show'])->middleware('throttle:ad-delivery');
Route::middleware('throttle:ad-events')->group(function () {
    Route::post('/title-sponsor/impression', [TitleSponsorController::class, 'impression']);
    Route::post('/title-sponsor/click', [TitleSponsorController::class, 'click']);
});

// ---------- Legacy ads admin CRUD (/ads) ----------
require __DIR__.'/../ads-legacy-admin.php';

// ---------- Sponsorship ads admin ----------
Route::prefix('admin')->middleware(['auth:sanctum', 'role:admin', BumpAdCacheVersion::class])->group(function () {
    // Advertisers
    Route::get('/advertisers', [AdvertiserController::class, 'index']);
    Route::post('/advertisers', [AdvertiserController::class, 'store']);
    Route::get('/advertisers/{id}', [AdvertiserController::class, 'show'])->whereNumber('id');
    Route::match(['put', 'patch'], '/advertisers/{id}', [AdvertiserController::class, 'update'])->whereNumber('id');
    Route::post('/advertisers/{id}', [AdvertiserController::class, 'update'])->whereNumber('id'); // multipart + _method=PUT
    Route::post('/advertisers/{id}/archive', [AdvertiserController::class, 'archive'])->whereNumber('id');
    Route::post('/advertisers/{id}/restore', [AdvertiserController::class, 'restore'])->whereNumber('id');
    Route::delete('/advertisers/{id}', [AdvertiserController::class, 'destroy'])->whereNumber('id');

    // Agreements, contracts and payments
    Route::get('/ad-agreements', [AgreementController::class, 'index']);
    Route::post('/ad-agreements', [AgreementController::class, 'store']);
    Route::get('/ad-agreements/{id}', [AgreementController::class, 'show'])->whereNumber('id');
    Route::match(['put', 'patch'], '/ad-agreements/{id}', [AgreementController::class, 'update'])->whereNumber('id');
    Route::post('/ad-agreements/{id}', [AgreementController::class, 'update'])->whereNumber('id');
    Route::post('/ad-agreements/{id}/approve', [AgreementController::class, 'approve'])->whereNumber('id');
    Route::post('/ad-agreements/{id}/status', [AgreementController::class, 'status'])->whereNumber('id');
    Route::post('/ad-agreements/{id}/contract', [AgreementController::class, 'uploadContract'])->whereNumber('id');
    Route::get('/ad-agreements/{id}/contract', [AgreementController::class, 'downloadContract'])->whereNumber('id');
    Route::get('/ad-agreements/{id}/payments', [AgreementController::class, 'payments'])->whereNumber('id');
    Route::post('/ad-agreements/{id}/payments', [AgreementController::class, 'storePayment'])->whereNumber('id');
    Route::get('/ad-payments/{payment}/receipt', [AgreementController::class, 'downloadReceipt'])->whereNumber('payment');

    // Campaigns
    Route::get('/ad-campaigns', [CampaignController::class, 'index']);
    Route::post('/ad-campaigns', [CampaignController::class, 'store']);
    Route::get('/ad-campaigns/{id}', [CampaignController::class, 'show'])->whereNumber('id');
    Route::match(['put', 'patch'], '/ad-campaigns/{id}', [CampaignController::class, 'update'])->whereNumber('id');
    Route::delete('/ad-campaigns/{id}', [CampaignController::class, 'destroy'])->whereNumber('id');
    Route::get('/ad-campaigns/{id}/eligibility', [CampaignController::class, 'eligibility'])->whereNumber('id');
    foreach (['submit', 'approve', 'reject', 'activate', 'pause', 'resume', 'cancel', 'complete'] as $action) {
        Route::post("/ad-campaigns/{id}/{$action}", [CampaignController::class, $action])->whereNumber('id');
    }
    Route::get('/ad-campaigns/{id}/creatives', [CreativeController::class, 'forCampaign'])->whereNumber('id');
    Route::post('/ad-campaigns/{id}/creatives', [CreativeController::class, 'store'])->whereNumber('id');

    // Creatives (review queue)
    Route::get('/ad-creatives', [CreativeController::class, 'index']);
    Route::get('/ad-creatives/{id}', [CreativeController::class, 'show'])->whereNumber('id');
    Route::match(['put', 'patch'], '/ad-creatives/{id}', [CreativeController::class, 'update'])->whereNumber('id');
    Route::post('/ad-creatives/{id}', [CreativeController::class, 'update'])->whereNumber('id'); // multipart + _method=PUT
    foreach (['submit', 'approve', 'reject', 'archive', 'replace'] as $action) {
        Route::post("/ad-creatives/{id}/{$action}", [CreativeController::class, $action])->whereNumber('id');
    }

    // Placements, audiences, analytics, audit log
    Route::get('/ad-placements', [PlacementController::class, 'index']);
    Route::match(['put', 'patch'], '/ad-placements/{id}', [PlacementController::class, 'update'])->whereNumber('id');
    Route::get('/ad-audiences', [AudienceController::class, 'index']);
    Route::get('/ad-analytics/dashboard', [AnalyticsController::class, 'dashboard']);
    Route::get('/ad-analytics/campaigns/{id}', [AnalyticsController::class, 'campaign'])->whereNumber('id');
    Route::get('/ad-analytics/export', [AnalyticsController::class, 'export']);
    Route::get('/ad-audit-logs', [AuditLogController::class, 'index']);

    // Exclusive title sponsor
    Route::get('/title-sponsors', [AdminTitleSponsorController::class, 'index']);
    Route::get('/title-sponsors/pages', [AdminTitleSponsorController::class, 'pages']);
    Route::get('/title-sponsors/check-dates', [AdminTitleSponsorController::class, 'checkDatesEndpoint']);
    Route::post('/title-sponsors', [AdminTitleSponsorController::class, 'store']);
    Route::get('/title-sponsors/{id}', [AdminTitleSponsorController::class, 'show'])->whereNumber('id');
    Route::match(['put', 'patch'], '/title-sponsors/{id}', [AdminTitleSponsorController::class, 'update'])->whereNumber('id');
    Route::post('/title-sponsors/{id}', [AdminTitleSponsorController::class, 'update'])->whereNumber('id'); // multipart + _method=PUT
    Route::delete('/title-sponsors/{id}', [AdminTitleSponsorController::class, 'destroy'])->whereNumber('id');
    Route::put('/title-sponsors/{id}/placements', [AdminTitleSponsorController::class, 'placements'])->whereNumber('id');
    Route::post('/title-sponsors/{id}/publish', [AdminTitleSponsorController::class, 'publish'])->whereNumber('id');
    Route::post('/title-sponsors/{id}/deactivate', [AdminTitleSponsorController::class, 'deactivate'])->whereNumber('id');
    Route::post('/title-sponsors/{id}/discard-changes', [AdminTitleSponsorController::class, 'discardChanges'])->whereNumber('id');
    Route::get('/title-sponsors/{id}/analytics', [AdminTitleSponsorController::class, 'analytics'])->whereNumber('id');
});
