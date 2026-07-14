<?php

use App\Http\Controllers\Api\V1\Telegram\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Telegram Routes - V1
|--------------------------------------------------------------------------
*/

Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handleWebhook']);
Route::get('/telegram/set-webhook', [TelegramWebhookController::class, 'setWebhook']);
