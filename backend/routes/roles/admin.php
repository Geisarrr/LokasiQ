<?php

use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Admin\AreaCatalogController;
use App\Http\Controllers\Admin\ConversationController;
use App\Http\Controllers\Admin\OrderAreaController;
use App\Http\Controllers\Admin\OrderPropertyController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PartnerAccountController;
use App\Http\Controllers\Admin\PartnerAssignmentController;
use App\Http\Controllers\Admin\PropertyCatalogController;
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

    Route::post('/admin/area', [AreaCatalogController::class, 'store'])->name('admin.areas.store');
    Route::post('/admin/area/{area}/versi', [AreaCatalogController::class, 'storeVersion'])
        ->whereNumber('area')
        ->name('admin.areas.versions.store');
    Route::patch('/admin/area/{area}/arsip', [AreaCatalogController::class, 'archive'])
        ->whereNumber('area')
        ->name('admin.areas.archive');

    Route::post('/admin/pesanan/{order}/area/draf', [OrderAreaController::class, 'generateDrafts'])
        ->whereNumber('order')
        ->name('admin.orders.areas.drafts');
    Route::post('/admin/pesanan/{order}/area/kirim', [OrderAreaController::class, 'send'])
        ->whereNumber('order')
        ->name('admin.orders.areas.send');

    Route::post('/admin/properti', [PropertyCatalogController::class, 'store'])->name('admin.properties.store');
    Route::post('/admin/properti/{property}/listing', [PropertyCatalogController::class, 'attachListing'])
        ->whereNumber('property')
        ->name('admin.properties.listings.store');

    Route::post('/admin/pesanan/{order}/pencarian/mulai', [OrderPropertyController::class, 'startSearch'])
        ->whereNumber('order')
        ->name('admin.orders.search.start');
    Route::post('/admin/pesanan/{order}/properti', [OrderPropertyController::class, 'attach'])
        ->whereNumber('order')
        ->name('admin.orders.properties.attach');
    Route::post('/admin/pesanan/{order}/properti/{orderProperty}/verifikasi', [OrderPropertyController::class, 'recordVerification'])
        ->whereNumber('order')
        ->whereNumber('orderProperty')
        ->name('admin.orders.properties.verifications.store');

    Route::post('/admin/pesanan/{order}/tawaran-mitra', [PartnerAssignmentController::class, 'offer'])
        ->whereNumber('order')
        ->name('admin.orders.partner-offers.store');
    Route::patch('/admin/penugasan-mitra/{assignment}/cabut', [PartnerAssignmentController::class, 'revoke'])
        ->whereNumber('assignment')
        ->name('admin.partner-assignments.revoke');

    Route::get('/admin/pesanan/{order}/percakapan/{channel}', [ConversationController::class, 'index'])
        ->whereNumber('order')
        ->whereIn('channel', ['customer_admin', 'admin_partner'])
        ->name('admin.orders.conversations.index');
    Route::post('/admin/pesanan/{order}/percakapan/{channel}', [ConversationController::class, 'store'])
        ->whereNumber('order')
        ->whereIn('channel', ['customer_admin', 'admin_partner'])
        ->name('admin.orders.conversations.store');
    Route::post('/admin/pesanan/{order}/verifikasi/{verification}/berkas', [ConversationController::class, 'uploadVerificationEvidence'])
        ->whereNumber('order')
        ->whereNumber('verification')
        ->name('admin.orders.verifications.files.store');
});
