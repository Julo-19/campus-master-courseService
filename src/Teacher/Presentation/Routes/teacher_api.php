
<?php

use Illuminate\Support\Facades\Route;
use Src\Teacher\Presentation\Controllers\Auth\TeacherAuthController;
use Src\Teacher\Presentation\Controllers\DashboardController;
use Src\Teacher\Presentation\Controllers\TeacherCourseController;
use Src\Teacher\Presentation\Controllers\ChapterController;
use Src\Teacher\Presentation\Controllers\ContentController;
use Src\Teacher\Presentation\Controllers\AssignmentController;
use Src\Teacher\Presentation\Middleware\TeacherApiAuth;

Route::prefix('teacher')->group(function () {

    //  Login enseignant
    Route::post('login', [TeacherAuthController::class, 'login']);

    //  Routes protégées
    Route::middleware(TeacherApiAuth::class)->group(function () {

        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('courses', [TeacherCourseController::class, 'index']);

        Route::post('chapters', [ChapterController::class, 'store']);
        Route::get('courses/{courseId}/chapters', [ChapterController::class, 'index']);

        Route::post('contents', [ContentController::class, 'store']);
        Route::get('chapters/{chapterId}/contents', [ContentController::class, 'index']);

        Route::post('assignments', [AssignmentController::class, 'store']);
        Route::get('chapters/{chapterId}/assignments', [AssignmentController::class, 'index']);
    });
});