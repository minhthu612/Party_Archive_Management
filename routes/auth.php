<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use Illuminate\Support\Facades\Route;

// Các chức năng dành cho người chưa đăng nhập
Route::middleware('guest')->group(function () {

    // Đăng nhập
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

    // Quên mật khẩu (gửi link qua email)
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    // Đặt lại mật khẩu (từ link trong email)
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

// Các chức năng dành cho người đã đăng nhập
Route::middleware('auth')->group(function () {

    // Đổi mật khẩu
    Route::put('/password', [PasswordController::class, 'update'])
        ->name('password.update');

    // Đăng xuất
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});