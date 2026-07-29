<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts/enhance', function () {
    return view('posts.enhance');
})->middleware(['auth', 'roles:admin,encoder']);

Route::get('/admin/payments', function () {
    try {
        $user = auth()->user();
        if (!$user || !$user->hasAnyRole(['admin', 'encoder'])) {
            abort(403, 'Unauthorized');
        }
        return view('admin.payments');
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Payments dashboard error: ' . $e->getMessage());
        return view('admin.payments');
    }
})->middleware(['auth']);

Route::get('/admin/revenue', function () {
    try {
        // Restrict to admins and encoders
        $user = auth()->user();
        if (!$user || !$user->hasAnyRole(['admin', 'encoder'])) {
            abort(403, 'Unauthorized');
        }
        $service = app(\App\Services\AdminBiDashboardService::class);
        $data = $service->getRevenueAnalytics();
        return view('admin.revenue', ['revenueData' => $data]);
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Revenue dashboard error: ' . $e->getMessage());
        return view('admin.revenue', ['revenueData' => []]);
    }
})->middleware(['auth']);

Route::fallback(function () {
    return view('welcome');
});
