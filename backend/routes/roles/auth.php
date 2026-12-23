<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Public\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/login', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function (): void {
    foreach (config('frontend.pages') as $name => $page) {
        [$path, $title, $role, $template] = $page;

        if ($role !== 'public' || $template !== 'auth') {
            continue;
        }

        Route::get($path, [PublicPageController::class, 'show'])
            ->defaults('pageKey', $name)
            ->name($name);
    }

    Route::get('/reset-password/{token}', [PublicPageController::class, 'show'])
        ->defaults('pageKey', 'reset')
        ->name('password.reset');

    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
});
