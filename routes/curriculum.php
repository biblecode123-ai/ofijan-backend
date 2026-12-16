<?php

use App\Http\Controllers\Api\Curriculum\CurriculumController;
use App\Http\Controllers\Api\Curriculum\CurriculumTransferController;
use App\Http\Controllers\Api\Curriculum\RegionController;
use App\Http\Controllers\Api\Curriculum\SubTopicController;
use Illuminate\Support\Facades\Route;

// REGIONS
Route::get('/regions', [RegionController::class, 'index']);

// CURRICULUM HIERARCHY ROUTES
// All routes are public - authentication is handled by the frontend proxy

// Course curriculum tree
Route::get('/courses/{courseId}/curriculum', [CurriculumController::class, 'tree']);

// Curriculum CRUD
Route::get('/curriculum/department/{departmentId}/courses', [CurriculumController::class, 'departmentCourses']);
Route::get('/curriculum/courses/{id}', [CurriculumController::class, 'showCourse']);
Route::post('/curriculum/courses', [CurriculumController::class, 'storeCourse']);
Route::put('/curriculum/courses/{id}', [CurriculumController::class, 'updateCourse']);
Route::delete('/curriculum/courses/{id}', [CurriculumController::class, 'destroyCourse']);

// Chapter CRUD
Route::get('/curriculum/chapters/course/{courseId}', [CurriculumController::class, 'chapters']);
Route::get('/curriculum/chapters/{id}', [CurriculumController::class, 'showChapter']);
Route::post('/curriculum/chapters', [CurriculumController::class, 'storeChapter']);
Route::put('/curriculum/chapters/{id}', [CurriculumController::class, 'updateChapter']);
Route::delete('/curriculum/chapters/{id}', [CurriculumController::class, 'destroyChapter']);

// Topic CRUD
Route::get('/curriculum/topics/chapter/{chapterId}', [CurriculumController::class, 'chapterTopics']);
Route::get('/curriculum/topics/{id}', [CurriculumController::class, 'showTopic']);
Route::post('/curriculum/topics', [CurriculumController::class, 'storeTopic']);
Route::put('/curriculum/topics/{id}', [CurriculumController::class, 'updateTopic']);
Route::delete('/curriculum/topics/{id}', [CurriculumController::class, 'destroyTopic']);

// SubTopic CRUD (CurriculumController)
Route::get('/curriculum/subtopics/topic/{topicId}', [CurriculumController::class, 'topicSubTopics']);
Route::get('/curriculum/subtopics/{id}', [CurriculumController::class, 'showSubTopic']);
Route::post('/curriculum/subtopics', [CurriculumController::class, 'storeSubTopic']);
Route::put('/curriculum/subtopics/{id}', [CurriculumController::class, 'updateSubTopic']);
Route::delete('/curriculum/subtopics/{id}', [CurriculumController::class, 'destroySubTopic']);

// SubTopic CRUD (SubTopicController - for general access)
Route::get('/subtopics', [SubTopicController::class, 'index']);
Route::get('/subtopics/{id}', [SubTopicController::class, 'show']);
Route::post('/subtopics', [SubTopicController::class, 'store']);
Route::put('/subtopics/{id}', [SubTopicController::class, 'update']);
Route::delete('/subtopics/{id}', [SubTopicController::class, 'destroy']);

// Curriculum tree view
Route::get('/curriculum/tree/{departmentId}', [CurriculumController::class, 'tree']);

// CURRICULUM JSON EXPORT / IMPORT
// Unlike the read routes above these are NOT public: a full export is a
// complete curriculum dump and the importer writes to every curriculum
// table. Admin only, enforced here (and mirrored in
// routes/api/v1/curriculum.php for the /api/v1 prefix).
Route::get('/curriculum/export', [CurriculumTransferController::class, 'exportAll'])
    ->middleware(['auth:sanctum', 'roles:admin']);
Route::get('/curriculum/export/department/{departmentId}', [CurriculumTransferController::class, 'exportDepartment'])
    ->middleware(['auth:sanctum', 'roles:admin']);
Route::get('/curriculum/export/{courseId}', [CurriculumTransferController::class, 'exportCourse'])
    ->middleware(['auth:sanctum', 'roles:admin']);

Route::post('/curriculum/import/validate', [CurriculumTransferController::class, 'validateImport'])
    ->middleware(['auth:sanctum', 'roles:admin']);
Route::post('/curriculum/import', [CurriculumTransferController::class, 'import'])
    ->middleware(['auth:sanctum', 'roles:admin']);

Route::post('/curriculum/import/department/{departmentId}', [CurriculumTransferController::class, 'importDepartment'])
    ->middleware(['auth:sanctum', 'roles:admin']);
