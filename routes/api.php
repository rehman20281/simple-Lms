<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;

Route::post('/login', [ApiController::class, 'login']);
Route::get('/courses', [ApiController::class, 'courses']);
Route::get('/courses/{id}', [ApiController::class, 'course']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiController::class, 'logout']);
    Route::post('/courses/{courseId}/enroll', [ApiController::class, 'enroll']);
    Route::get('/my-enrollments', [ApiController::class, 'myEnrollments']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});