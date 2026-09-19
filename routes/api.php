
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\SchoolController;
use App\Http\Controllers\Api\FeatureController;
use App\Http\Controllers\Api\WhyChooseUsController;
use App\Http\Controllers\Api\SchoolSliderController;
use App\Http\Controllers\Api\AcademicStageController;
use App\Http\Controllers\Api\EducationalStageController;
use App\Http\Controllers\Api\StudentActivityController;
use App\Http\Controllers\Api\LmsSystemSectionController;
use App\Http\Controllers\Api\DemoRequestController;
use App\Http\Controllers\Api\CompanyVisionController;
use App\Http\Controllers\Api\MissionController;
use App\Http\Controllers\Api\OnlineClassController;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\VisionMissionController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RecordedVideoController;
use App\Http\Controllers\CourseController;


// =========================
// Schools
// =========================

Route::get('/schools', [SchoolController::class, 'index']);
Route::post('/schools', [SchoolController::class, 'store']);
Route::get('/schools/{id}', [SchoolController::class, 'show']);
Route::put('/schools/{id}', [SchoolController::class, 'update']);
Route::delete('/schools/{id}', [SchoolController::class, 'destroy']);


// =========================
// Other APIs
// =========================

Route::get('/features', [FeatureController::class, 'index']);

Route::get('/why-choose-us', [WhyChooseUsController::class, 'index']);

Route::get('/school-slider', [SchoolSliderController::class, 'index']);

Route::post('/demo-request', [DemoRequestController::class, 'store']);
Route::get('/demo-request', [DemoRequestController::class, 'index']);

Route::get('/academic-stages', [AcademicStageController::class, 'index']);

Route::get('/educational-stages', [EducationalStageController::class, 'index']);

Route::get('/student-activities', [StudentActivityController::class, 'index']);

Route::get('/lms-system-sections', [LmsSystemSectionController::class, 'index']);

Route::get('/company-vision', [CompanyVisionController::class, 'index']);

Route::get('/mission', [MissionController::class, 'index']);


// =========================
// Courses
// =========================

Route::get('/courses', [CourseController::class, 'index']);
Route::get('/courses/{id}', [CourseController::class, 'show']);
Route::post('/courses', [CourseController::class, 'store']);
Route::put('/courses/{id}', [CourseController::class, 'update']);
Route::delete('/courses/{id}', [CourseController::class, 'destroy']);


// =========================
// Online Classes
// =========================

Route::prefix('online-classes')->group(function () {

    // جميع المحاضرات
    Route::get('/', [
        OnlineClassController::class,
        'index',
    ]);

    // إنشاء محاضرة
    Route::post('/', [
        OnlineClassController::class,
        'store',
    ]);

    // حفظ تسجيل المحاضرة
    Route::post('/{id}/recording', [
        OnlineClassController::class,
        'saveRecording',
    ]);

    // بدء المحاضرة
    Route::post('/{id}/start', [
        OnlineClassController::class,
        'start',
    ]);

    // إنهاء المحاضرة
    Route::post('/{id}/end', [
        OnlineClassController::class,
        'end',
    ]);

    // حضور الطالب
    Route::post('/{id}/attend', [
        OnlineClassController::class,
        'attend',
    ]);

    // مغادرة الطالب
    Route::post('/{id}/leave', [
        OnlineClassController::class,
        'leave',
    ]);

    // الطلاب الحاضرين
    Route::get('/{id}/attendees', [
        OnlineClassController::class,
        'attendees',
    ]);

    // تعديل محاضرة
    Route::put('/{id}', [
        OnlineClassController::class,
        'update',
    ]);

    // محاضرة واحدة
    Route::get('/{id}', [
        OnlineClassController::class,
        'show',
    ]);
});


// =========================
// Recorded Videos
// =========================

Route::prefix('recorded-videos')->group(function () {

    // جميع الفيديوهات
    Route::get('/', [
        RecordedVideoController::class,
        'index',
    ]);

    // إنشاء فيديو
    Route::post('/', [
        RecordedVideoController::class,
        'store',
    ]);

    // تعديل فيديو
    Route::put('/{id}', [
        RecordedVideoController::class,
        'update',
    ]);

    // حذف فيديو
    Route::delete('/{id}', [
        RecordedVideoController::class,
        'destroy',
    ]);

    // فيديو واحد
    Route::get('/{id}', [
        RecordedVideoController::class,
        'show',
    ]);
});


// =========================
// Articles
// =========================

Route::get('/articles', [
    ArticleController::class,
    'index',
]);

Route::get('/articles/{id}', [
    ArticleController::class,
    'show',
]);


// =========================
// Vision & Mission
// =========================

Route::get('/vision-mission', [
    VisionMissionController::class,
    'index',
]);


// =========================
// Authentication
// =========================

Route::post('/login', [
    AuthController::class,
    'login',
]);


// =========================
// Protected Authentication Routes
// =========================

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', [
        AuthController::class,
        'user',
    ]);

    Route::post('/logout', [
        AuthController::class,
        'logout',
    ]);
});

