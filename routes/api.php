<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SchoolController;
use App\Http\Controllers\Api\FeatureController;
// use App\Http\Controllers\WhyChooseUsController;
use App\Http\Controllers\Api\WhyChooseUsController;
use App\Http\Controllers\Api\SchoolSliderController;
use App\Http\Controllers\Api\AcademicStageController;
use App\Http\Controllers\Api\EducationalStageController;
use App\Http\Controllers\Api\StudentActivityController;
use App\Http\Controllers\Api\LmsSystemSectionController;
Route::get('/schools', [SchoolController::class, 'index']);
Route::get('/features', [FeatureController::class, 'index']);
use App\Http\Controllers\Api\DemoRequestController;
use App\Http\Controllers\Api\CompanyVisionController;
use App\Http\Controllers\Api\MissionController;
use App\Http\Controllers\Api\OnlineClassController;// <-- أضيفي \Api هنا
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\VisionMissionController;



// Route::get('/why-choose-us', [WhyChooseUsController::class, 'index']);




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

Route::get(
    '/online-classes',
    [OnlineClassController::class,'index']
);


Route::get(
    '/online-classes/{id}',
    [OnlineClassController::class,'show']
);


Route::post(
    '/online-classes/{id}/attend',
    [OnlineClassController::class,'attend']
);


Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/{id}', [ArticleController::class, 'show']);

Route::get('/vision-mission', [VisionMissionController::class, 'index']);