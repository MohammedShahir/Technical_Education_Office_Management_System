<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // auth routes
    Route::post('login', [App\Http\Controllers\Api\AuthController::class, 'login']);

    // protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);
        Route::apiResource('exams', App\Http\Controllers\Api\ExamController::class);
        Route::post('exam-results', [App\Http\Controllers\Api\ExamResultController::class, 'store']);
    });
});
