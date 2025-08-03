<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\CourseApiController;
use Laravel\Sanctum\HasApiTokens;
use App\Http\Controllers\Api\AuthController;
use App\Http\Middleware\VerifyApiKey;
//Route::get('/courses/search', [CourseApiController::class, 'search']);
//Route::post('courses/upload-files', [CourseApiController::class, 'uploadFiles']);
//Route::middleware('auth:sanctum')->post('/courses/upload-files', [CourseApiController::class, 'uploadFiles']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('courses/upload-files', [CourseApiController::class, 'uploadFiles']);
    Route::get('courses/search', [CourseApiController::class, 'search']);
});
Route::middleware([VerifyApiKey::class])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});
