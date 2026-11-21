<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseApiController;
use App\Http\Controllers\Api\CourseMaterialApiController;
use App\Http\Controllers\Api\CourseProviderController;
use App\Http\Controllers\Api\EdxCourseController;
use App\Http\Controllers\Api\EnrollmentApiController;
use App\Http\Controllers\Api\OpenEdXController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API Routes (no auth)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/courses/edx/search', [EdxCourseController::class, 'searchCourses']);

/*
|--------------------------------------------------------------------------
| Authenticated API Routes (Sanctum Bearer token)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Courses
    Route::get('/courses', [CourseApiController::class, 'index']);
    Route::post('/courses', [CourseApiController::class, 'store']);
    Route::get('/courses/{course}', [CourseApiController::class, 'show']);
    Route::put('/courses/{course}', [CourseApiController::class, 'update']);
    Route::patch('/courses/{course}', [CourseApiController::class, 'update']);
    Route::delete('/courses/{course}', [CourseApiController::class, 'destroy']);

    // Enrollments
    Route::get('/enrollments', [EnrollmentApiController::class, 'index']);
    Route::post('/courses/{course}/enroll', [EnrollmentApiController::class, 'store']);

    // Course materials
    Route::get('/courses/{course}/materials', [CourseMaterialApiController::class, 'index']);
    Route::post('/courses/{course}/materials', [CourseMaterialApiController::class, 'store']);
    Route::delete('/courses/{course}/materials/{material}', [CourseMaterialApiController::class, 'destroy']);

    // Admin user management
    Route::middleware('can:manage-users')->group(function () {
        Route::get('/users', [UserApiController::class, 'index']);
        Route::get('/users/{user}', [UserApiController::class, 'show']);
        Route::patch('/users/{user}/role', [UserApiController::class, 'updateRole']);
        Route::delete('/users/{user}', [UserApiController::class, 'destroy']);
    });

    // Course providers (YouTube / OpenEdX)
    Route::get('/courses/youtube', [CourseProviderController::class, 'getYouTubeCourse']);
    Route::get('/courses/openedx', [OpenEdXController::class, 'getCourses']);
    Route::get('/courses/openedx/{courseId}/integrity', [OpenEdXController::class, 'getIntegritySignature']);
});