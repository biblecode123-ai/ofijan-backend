<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Entry Point
|--------------------------------------------------------------------------
|
| This file serves as the single entry point for all API routes.
| - Versioned routes at /api/v1/ (new structure)
| - Backward-compatible routes at /api/ (legacy, preserved)
|
*/

// ---------- HEALTH CHECK (Always accessible) ----------
Route::get('/health', function () {
    $startTime = microtime(true);
    try {
        $dbHealth = app('db.health')->getHealthStatus();
        $responseTime = round((microtime(true) - $startTime) * 1000, 2);
        $response = [
            'status' => $dbHealth['connected'] ? 'ok' : 'degraded',
            'timestamp' => now()->toIso8601String(),
            'response_time_ms' => $responseTime,
            'database' => [
                'connected' => $dbHealth['connected'],
                'connection' => $dbHealth['connection'],
            ],
            'services' => [
                'api' => 'running',
                'database' => $dbHealth['connected'] ? 'connected' : 'disconnected',
            ],
        ];
        // Public health checks reveal availability only. Infrastructure
        // fingerprints (database version, table count, uptime) belong in
        // authenticated operational monitoring, not an unauthenticated API.
        $statusCode = $dbHealth['connected'] ? 200 : 503;
        return response()->json($response, $statusCode);
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Health check failed: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'timestamp' => now()->toIso8601String(),
            'message' => 'Health check failed',
            'error' => config('app.debug') ? $e->getMessage() : 'Internal error',
        ], 500);
    }
});

// ==============================================================
// VERSIONED API ROUTES
// ==============================================================

Route::prefix('v1')
    ->group(base_path('routes/api/v1.php'));

// ==============================================================
// BACKWARD-COMPATIBLE ROUTES (Legacy /api/ prefix)
// These ensure existing frontend clients continue to work.
// All routes point to the same V1 controllers.
// ==============================================================

require __DIR__ . '/api/legacy.php';
