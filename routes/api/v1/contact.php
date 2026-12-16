<?php

use App\Http\Controllers\Api\V1\Contact\ContactMessageController;
use Illuminate\Support\Facades\Route;

// ─── PUBLIC CONTACT FORM ────────────────────────────────
// No login needed. A Sanctum token, when sent, attaches the user id.
// Rate limits: see the "contact" limiter in RouteServiceProvider.
Route::post('/contact', [ContactMessageController::class, 'store'])
    ->middleware('throttle:contact');

// ─── ADMIN ──────────────────────────────────────────────
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin/contact-messages')->group(function () {
    Route::get('/', [ContactMessageController::class, 'index']);
    Route::post('/{id}/handled', [ContactMessageController::class, 'markHandled'])->whereNumber('id');
});
