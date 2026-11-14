<?php

use App\Http\Controllers\Api\V1\Admin\PremiumAccessAuditController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin/premium-audit')->group(function () {
    Route::get('/summary', [PremiumAccessAuditController::class, 'summary']);
    Route::get('/users', [PremiumAccessAuditController::class, 'index']);
    Route::get('/users/{id}', [PremiumAccessAuditController::class, 'show']);
    Route::post('/users/{id}/revoke', [PremiumAccessAuditController::class, 'revoke']);
});
