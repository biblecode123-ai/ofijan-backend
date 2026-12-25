<?php

use App\Http\Controllers\Api\V1\ReferralController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Referral System Routes - V1
|--------------------------------------------------------------------------
|
| Module: Referral System, Points Ledger, Premium Control
| Prefix: /api/v1
|
| Student self-service referral details require authentication.
| Administrative reporting and management routes require admin access.
|
*/

// Authenticated student self-service referral details.
Route::middleware('auth:sanctum')->get('referrals/me', [ReferralController::class, 'myStats']);

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('referrals')->group(function () {
    // Overview dashboard
    Route::get('overview', [ReferralController::class, 'overview']);

    // Referred-student records and reward status
    Route::get('management', [ReferralController::class, 'management']);

    // Leaderboard
    Route::get('leaderboard', [ReferralController::class, 'leaderboard']);

    // Points transaction ledger
    Route::get('ledger', [ReferralController::class, 'ledger']);

    // Point system settings
    Route::get('settings', [ReferralController::class, 'getSettings']);
    Route::put('settings', [ReferralController::class, 'updateSettings']);

    // Premium users managed via referrals
    Route::get('premium', [ReferralController::class, 'premiumUsers']);
    Route::get('premium/audit', [ReferralController::class, 'premiumAudit']);
});
