<?php

use App\Http\Controllers\Api\V1\Media\StudyMaterialController;
use App\Http\Controllers\Api\V1\Media\TemplateController;
use App\Http\Controllers\Api\V1\Media\TemplateCategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Media Routes - V1
|--------------------------------------------------------------------------
*/

// ---------- STUDY MATERIALS (Public Read) ----------
Route::get('/study-materials', [StudyMaterialController::class, 'index']);
Route::get('/study-materials/short-notes', [StudyMaterialController::class, 'shortNotes']);
Route::get('/short-notes', [StudyMaterialController::class, 'shortNotes']);
Route::get('/study-materials/{studyMaterial}', [StudyMaterialController::class, 'show']);
Route::get('/short-notes/{studyMaterial}', [StudyMaterialController::class, 'show']);

// ---------- STUDY MATERIALS (Auth Write) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/study-materials/{studyMaterial}/download', [StudyMaterialController::class, 'download']);
});

Route::middleware(['auth:sanctum', 'roles:admin,encoder,teacher'])->group(function () {
    Route::post('/study-materials', [StudyMaterialController::class, 'store']);
    Route::post('/study-materials/upload', [StudyMaterialController::class, 'store']);
    Route::post('/study-materials/media', [StudyMaterialController::class, 'uploadLessonMedia']);
    Route::put('/study-materials/{studyMaterial}', [StudyMaterialController::class, 'update']);
    Route::delete('/study-materials/{studyMaterial}', [StudyMaterialController::class, 'destroy']);
});

// ---------- TEMPLATES (Public Read) ----------
Route::get('/template-categories', [TemplateCategoryController::class, 'index']);
Route::get('/template-categories/{id}', [TemplateCategoryController::class, 'show']);
Route::get('/templates', [TemplateController::class, 'index']);
Route::get('/templates/{id}', [TemplateController::class, 'show']);
Route::get('/templates/category/{categoryId}', [TemplateController::class, 'getByCategory']);

// ---------- TEMPLATES (Auth Download) ----------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/templates/{id}/download', [TemplateController::class, 'download']);
    Route::get('/templates/{id}/download-file', [TemplateController::class, 'downloadFile'])->name('templates.download.file');
    Route::get('/my-template-downloads', [TemplateController::class, 'getUserDownloads']);
});
