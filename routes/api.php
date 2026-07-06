<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UrlController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:auth');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:auth');
    Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:auth');
    Route::post('/auth/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:auth');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/profile', [AuthController::class, 'profile']);
        Route::put('/auth/password', [AuthController::class, 'updatePassword']);
        Route::post('/auth/email/verification-notification', [AuthController::class, 'sendEmailVerificationNotification']);

        Route::apiResource('urls', UrlController::class);
        Route::post('urls/{url}/archive', [UrlController::class, 'archive']);
        Route::post('urls/{url}/restore', [UrlController::class, 'restore']);
        Route::post('urls/{url}/expire', [UrlController::class, 'expire']);
    });
});
