<?php

use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => response()->json([
    'message' => 'URL Shortener API',
    'status' => 'ok',
]));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [WebAuthController::class, 'createLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'storeLogin'])->name('login.store');
    Route::get('/register', [WebAuthController::class, 'createRegister'])->name('register');
    Route::post('/register', [WebAuthController::class, 'storeRegister'])->name('register.store');
    Route::get('/forgot-password', [WebAuthController::class, 'createForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [WebAuthController::class, 'storeForgotPassword'])->name('password.email');
    Route::get('/reset-password/{token}', [WebAuthController::class, 'createResetPassword'])->name('password.reset');
    Route::post('/reset-password', [WebAuthController::class, 'storeResetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::view('/dashboard', 'sections.dashboard')->name('dashboard');
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');
    Route::get('/email/verify', [WebAuthController::class, 'verifyNotice'])->name('verification.notice');
});

Route::get('/{shortCode}', RedirectController::class)
    ->where('shortCode', '[A-Za-z0-9]+')
    ->middleware('throttle:redirect');
