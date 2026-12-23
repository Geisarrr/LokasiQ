<?php

use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PartnerAccountController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    foreach (config('frontend.pages') as $name => $page) {
        [$path, $title, $role] = $page;

        if ($role !== 'admin') {
            continue;
        }

        Route::get($path, [AdminPageController::class, 'show'])
            ->defaults('pageKey', $name)
            ->where('order', '[0-9]+')
            ->where('version', '[1-9][0-9]*')
            ->name($name);
    }

    Route::post('/admin/mitra', [PartnerAccountController::class, 'store'])->name('admin.partners.store');
    Route::patch('/admin/mitra/{partner}/status', [PartnerAccountController::class, 'toggleStatus'])
        ->whereNumber('partner')
        ->name('admin.partners.toggle-status');

    Route::put('/admin/paket/{package}', [PackageController::class, 'update'])
        ->whereNumber('package')
        ->name('admin.package.update');
});
