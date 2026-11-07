<?php

use App\Http\Controllers\Api\V1\Payment\PaymentController;
use App\Http\Controllers\Api\V1\Payment\PaymentAccountController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Payment Routes - V1
|--------------------------------------------------------------------------
*/

// ---------- PUBLIC ----------
Route::get('/payment-accounts', [PaymentAccountController::class, 'index']);
Route::get('/payment-accounts/{id}', [PaymentAccountController::class, 'show']);

// ---------- CHAPA GATEWAY (Temporarily disabled in production for maintenance) ----------
Route::any('/payments/chapa/initiate', function () {
    return response()->json([
        'success' => false,
        'message' => 'Online checkout via Chapa is temporarily undergoing scheduled maintenance. Please use Manual Payment (Telebirr/CBE) to complete your subscription.',
        'error_code' => 'CHAPA_TEMPORARILY_DISABLED',
    ], 503);
});
Route::any('/payments/chapa/verify/{txRef?}', function () {
    return response()->json([
        'success' => false,
        'message' => 'Online checkout via Chapa is temporarily undergoing scheduled maintenance.',
        'error_code' => 'CHAPA_TEMPORARILY_DISABLED',
    ], 503);
});

// ---------- USER PAYMENT ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/payments/initialize', [PaymentController::class, 'initialize']);
    Route::get('/user/payments', [PaymentController::class, 'userPayments']);
    Route::post('/payments/initiate', [PaymentController::class, 'initiate']);
    Route::post('/payments/upload-proof', [PaymentController::class, 'uploadProof']);
    Route::post('/payments/submit-proof', [PaymentController::class, 'submitPaymentProof']);
    Route::get('/payments/my', [PaymentController::class, 'myPayments']);
});

// ---------- ADMIN PAYMENT ----------
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/payments', [PaymentController::class, 'index']);
    Route::get('/admin/payments/pending', [PaymentController::class, 'pending']);
    Route::get('/admin/payments/{id}', [PaymentController::class, 'show']);
    Route::get('/admin/payments/{id}/details', [PaymentController::class, 'show']);
    Route::post('/admin/payments/{id}/approve', [PaymentController::class, 'approve']);
    Route::post('/admin/payments/{id}/reject', [PaymentController::class, 'reject']);

    // Payment Accounts
    Route::get('/admin/payment-accounts', [PaymentAccountController::class, 'adminIndex']);
    Route::post('/admin/payment-accounts', [PaymentAccountController::class, 'store']);
    Route::put('/admin/payment-accounts/{id}', [PaymentAccountController::class, 'update']);
    Route::delete('/admin/payment-accounts/{id}', [PaymentAccountController::class, 'destroy']);
});
