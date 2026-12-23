<?php

use App\Http\Controllers\Admin\PartnerAccountController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

foreach (config('frontend.pages') as $name => $page) {
    [$path, $title, $role, $template] = $page;

    $route = Route::get($path, [FrontendController::class, 'page'])
        ->defaults('pageKey', $name)
        ->where('order', '[0-9]+')
        ->where('version', '[1-9][0-9]*')
        ->name($name);

    if ($role !== 'public') {
        $route->middleware(['auth', 'role:'.$role]);
    } elseif ($template === 'auth') {
        $route->middleware('guest');
    }
}

Route::get('/login', fn () => redirect()->route('login'));
Route::get('/demo', [FrontendController::class, 'demo'])->name('demo');

Route::middleware('guest')->group(function (): void {
    Route::get('/reset-password/{token}', [FrontendController::class, 'page'])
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

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::post('/admin/mitra', [PartnerAccountController::class, 'store'])->name('admin.partners.store');
    Route::patch('/admin/mitra/{partner}/status', [PartnerAccountController::class, 'toggleStatus'])
        ->whereNumber('partner')
        ->name('admin.partners.toggle-status');
});
