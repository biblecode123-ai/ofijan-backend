<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Curriculum\CurriculumController;
use App\Http\Controllers\Api\Curriculum\CurriculumTransferController;
use App\Http\Controllers\Api\Curriculum\CurriculumVersionController;
use App\Http\Controllers\Api\Curriculum\RegionController;
use App\Http\Controllers\Api\Curriculum\SubTopicController;

// REGIONS
Route::get('/regions', [RegionController::class, 'index']);

// CURRICULUM HIERARCHY ROUTES
// Read routes are public (the website reads the curriculum without a login).
// Every write route needs a signed-in admin, encoder or teacher, the same
// rule the /api/v1 curriculum writes use. Before this, anyone could create,
// change or delete curriculum records here because the file is mounted with
// only the 'api' middleware group (see RouteServiceProvider).
$curriculumWriters = ['auth:sanctum', 'roles:admin,encoder,teacher'];

// Course curriculum tree
Route::get('/courses/{courseId}/curriculum', [CurriculumController::class, 'courseTree']);

// Curriculum CRUD
Route::get('/curriculum/department/{departmentId}/courses', [CurriculumController::class, 'departmentCourses']);
Route::get('/curriculum/courses/{id}', [CurriculumController::class, 'showCourse']);
Route::post('/curriculum/courses', [CurriculumController::class, 'storeCourse'])
    ->middleware($curriculumWriters);
Route::put('/curriculum/courses/{id}', [CurriculumController::class, 'updateCourse'])
    ->middleware($curriculumWriters);
Route::delete('/curriculum/courses/{id}', [CurriculumController::class, 'destroyCourse'])
    ->middleware($curriculumWriters);

// Chapter CRUD
Route::get('/curriculum/chapters/course/{courseId}', [CurriculumController::class, 'chapters']);
Route::get('/curriculum/chapters/{id}', [CurriculumController::class, 'showChapter']);
Route::post('/curriculum/chapters', [CurriculumController::class, 'storeChapter'])
    ->middleware($curriculumWriters);
Route::put('/curriculum/chapters/{id}', [CurriculumController::class, 'updateChapter'])
    ->middleware($curriculumWriters);
Route::delete('/curriculum/chapters/{id}', [CurriculumController::class, 'destroyChapter'])
    ->middleware($curriculumWriters);

// Topic CRUD
Route::get('/curriculum/topics/chapter/{chapterId}', [CurriculumController::class, 'chapterTopics']);
Route::get('/curriculum/topics/{id}', [CurriculumController::class, 'showTopic']);
Route::post('/curriculum/topics', [CurriculumController::class, 'storeTopic'])
    ->middleware($curriculumWriters);
Route::put('/curriculum/topics/{id}', [CurriculumController::class, 'updateTopic'])
    ->middleware($curriculumWriters);
Route::delete('/curriculum/topics/{id}', [CurriculumController::class, 'destroyTopic'])
    ->middleware($curriculumWriters);

// SubTopic CRUD (CurriculumController)
Route::get('/curriculum/subtopics/topic/{topicId}', [CurriculumController::class, 'topicSubTopics']);
Route::get('/curriculum/subtopics/{id}', [CurriculumController::class, 'showSubTopic']);
Route::post('/curriculum/subtopics', [CurriculumController::class, 'storeSubTopic'])
    ->middleware($curriculumWriters);
Route::put('/curriculum/subtopics/{id}', [CurriculumController::class, 'updateSubTopic'])
    ->middleware($curriculumWriters);
Route::delete('/curriculum/subtopics/{id}', [CurriculumController::class, 'destroySubTopic'])
    ->middleware($curriculumWriters);

// SubTopic CRUD (SubTopicController - for general access)
Route::get('/subtopics', [SubTopicController::class, 'index']);
Route::get('/subtopics/{id}', [SubTopicController::class, 'show']);
Route::post('/subtopics', [SubTopicController::class, 'store'])
    ->middleware($curriculumWriters);
Route::put('/subtopics/{id}', [SubTopicController::class, 'update'])
    ->middleware($curriculumWriters);
Route::delete('/subtopics/{id}', [SubTopicController::class, 'destroy'])
    ->middleware($curriculumWriters);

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

// CURRICULUM VERSIONS (admin only): saved copies of a department's
// curriculum, saved automatically around each department import and on
// demand, so admins can list, read and compare them.
Route::middleware(['auth:sanctum', 'roles:admin'])->group(function () {
    Route::get('/curriculum/versions/compare', [CurriculumVersionController::class, 'compare']);
    Route::get('/curriculum/versions/department/{departmentId}', [CurriculumVersionController::class, 'index'])
        ->whereNumber('departmentId');
    Route::post('/curriculum/versions/department/{departmentId}', [CurriculumVersionController::class, 'store'])
        ->whereNumber('departmentId');
    Route::get('/curriculum/versions/{id}', [CurriculumVersionController::class, 'show'])
        ->whereNumber('id');
});
