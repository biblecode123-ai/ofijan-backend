<?php

use App\Http\Controllers\Api\V1\Tutor\TutorController;
use App\Http\Controllers\Api\V1\TutorMarketplace\TutorApplicationController;
use App\Http\Controllers\Api\V1\TutorMarketplace\TutorRequestController;
use App\Http\Controllers\Api\V1\TutorMarketplace\AdminTutorController;
use App\Http\Controllers\Api\V1\TutorMarketplace\AdminAssignmentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tutor Routes - V1
|--------------------------------------------------------------------------
|
| Module: Tutor Marketplace
| Prefix: /api/v1
|
| Organized by access level:
| 1. PUBLIC - Tutor directory, request a tutor
| 2. AUTHENTICATED - Tutor applications, own profile
| 3. ADMIN - Full management
|
*/

// ==============================================================
// 1. PUBLIC ROUTES
// ==============================================================

// Tutor Directory (public)
Route::get('/tutors/marketplace', [TutorController::class, 'getMarketplace']);
Route::get('/tutors', [TutorController::class, 'getTutors']);

// Subjects tutors have registered, optionally filtered by grade (public)
Route::get('/tutors/subjects', [TutorController::class, 'getSubjects']);

// Workflow B: Request a Tutor (no auth required)
Route::post('/tutor-requests', [TutorRequestController::class, 'store']);
Route::get('/tutor-requests/{id}', [TutorRequestController::class, 'show']);
Route::post('/tutor-requests/{id}/preferred-tutors', [TutorRequestController::class, 'selectPreferredTutors']);
Route::get('/tutor-requests/{id}/recommendations', [TutorRequestController::class, 'recommendations']);

// ==============================================================
// 2. AUTHENTICATED USER ROUTES
// ==============================================================

Route::middleware('auth:sanctum')->group(function () {
    // Workflow A: Become a Tutor
    Route::post('/tutor-applications', [TutorApplicationController::class, 'apply']);
    Route::get('/tutor-applications/status', [TutorApplicationController::class, 'status']);
    Route::get('/tutor-applications/mine', [TutorApplicationController::class, 'myApplication']);
    Route::post('/tutor-applications/{id}/documents', [TutorApplicationController::class, 'uploadDocument']);
});

// ==============================================================
// 3. ADMIN ROUTES
// ==============================================================

Route::middleware(['auth:sanctum', 'role:admin,super_admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/tutor-marketplace/dashboard', [AdminTutorController::class, 'dashboard']);

    // Tutor Applications
    Route::get('/tutor-applications', [AdminTutorController::class, 'listApplications']);
    Route::get('/tutor-applications/{id}', [AdminTutorController::class, 'showApplication']);
    Route::post('/tutor-applications/{id}/approve', [AdminTutorController::class, 'approveApplication']);
    Route::post('/tutor-applications/{id}/reject', [AdminTutorController::class, 'rejectApplication']);

    // Approved Tutors
    Route::get('/tutors', [AdminTutorController::class, 'listApprovedTutors']);
    Route::get('/tutors/{id}', [AdminTutorController::class, 'showTutor']);
    Route::post('/tutors/{id}/deactivate', [AdminTutorController::class, 'deactivateTutor']);
    Route::post('/tutors/{id}/reactivate', [AdminTutorController::class, 'reactivateTutor']);

    // Tutor Requests (Admin view)
    Route::get('/tutor-requests', [AdminTutorController::class, 'listRequests']);
    Route::get('/tutor-requests/{id}', [AdminTutorController::class, 'showRequest']);
    Route::get('/tutor-requests/{id}/matching', [AdminAssignmentController::class, 'matchingResults']);

    // Assignments
    Route::get('/tutor-assignments', [AdminTutorController::class, 'listAssignments']);
    Route::get('/tutor-assignments/{id}', [AdminTutorController::class, 'showAssignment']);
    Route::post('/tutor-assignments', [AdminAssignmentController::class, 'assign']);
    Route::post('/tutor-assignments/{id}/reassign', [AdminAssignmentController::class, 'reassign']);
    Route::post('/tutor-assignments/{id}/cancel', [AdminAssignmentController::class, 'cancel']);
    Route::post('/tutor-assignments/{id}/complete', [AdminAssignmentController::class, 'complete']);
});

// ---------- STUDENT (Legacy) ----------
Route::middleware(['auth:sanctum', 'role:student'])->group(function () {
    Route::post('/tutors/profile', [TutorController::class, 'createProfile']);
    Route::get('/tutors/profile/{studentId}', [TutorController::class, 'getProfile']);
    Route::get('/messages/conversations', [TutorController::class, 'getConversations']);
    Route::get('/messages', [TutorController::class, 'getMyMessages']);
    Route::post('/messages/send', [TutorController::class, 'sendMessage']);
    Route::put('/messages/{id}/read', [TutorController::class, 'markMessageAsRead']);
});
