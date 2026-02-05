<?php

use Illuminate\Support\Facades\Route;
use Src\Presentation\Controllers\AdminCourseController;
use Src\Presentation\Controllers\TeacherCourseController;
use Src\Infrastructure\Models\CourseModel;


Route::get('api/courses/count', function () {
    // Renvoie le nombre total de cours
    return ['count' => CourseModel::count()];
});

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('admin')->group(function () {
        Route::post('/courses', [AdminCourseController::class, 'store']);
        Route::put('/courses/{id}/assign-teacher', [AdminCourseController::class, 'assignTeacher']);
    });

    Route::prefix('teacher')->group(function () {
        Route::get('/courses', [TeacherCourseController::class, 'myCourses']);
    });

});
