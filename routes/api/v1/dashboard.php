<?php

use App\Http\Controllers\Api\V1\Dashboard\AdminController;
use App\Http\Controllers\Api\V1\Dashboard\AnalyticsController;
use App\Http\Controllers\Api\V1\Dashboard\AdminAnalyticsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dashboard Routes - V1
|--------------------------------------------------------------------------
*/

// ---------- ADMIN DASHBOARD ----------
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/stats', [AdminController::class, 'getDashboardStats']);
    Route::get('/admin/detailed-analytics', [AdminController::class, 'getDetailedAnalytics']);
    Route::get('/admin/premium-users', [AdminController::class, 'getPremiumUsers']);

    // Admin User Management
    Route::get('/admin/users', [AdminController::class, 'getAllUsers']);
    Route::get('/admin/users/stats', [AdminController::class, 'userStatistics']);

    // Analytics
    Route::get('/admin/analytics/users', [AnalyticsController::class, 'getUserAnalytics']);
    Route::get('/admin/analytics/exams', [AnalyticsController::class, 'getExamAnalytics']);
    Route::get('/admin/analytics/topics', [AnalyticsController::class, 'getTopicAnalytics']);
    Route::get('/admin/analytics/questions', [AnalyticsController::class, 'getQuestionAnalytics']);
    Route::get('/admin/analytics/dashboard', [AnalyticsController::class, 'getDashboard']);
    Route::get('/admin/analytics/revenue', [AnalyticsController::class, 'getRevenueAnalytics']);

    // New Analytics
    Route::get('/admin/exam-categories/analytics', [AdminAnalyticsController::class, 'getCategoryAnalytics']);
    Route::get('/admin/exams/analytics', [AdminAnalyticsController::class, 'getExamAnalytics']);
    Route::get('/admin/dashboard/stats', [AdminAnalyticsController::class, 'getDashboardStats']);

    // Reports
    Route::get('/reports/performance', [AdminController::class, 'getDashboardStats']);
});

// ---------- ENCODER DASHBOARD ----------
Route::middleware(['auth:sanctum', 'roles:admin,encoder'])->group(function () {
    Route::get('/encoder/dashboard', [\App\Http\Controllers\Api\V1\Common\UserController::class, 'encoderDashboard']);
});
