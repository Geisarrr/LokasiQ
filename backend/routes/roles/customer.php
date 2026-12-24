<?php

use App\Http\Controllers\Customer\BriefController;
use App\Http\Controllers\Customer\ConversationController;
use App\Http\Controllers\Customer\CustomerPageController;
use App\Http\Controllers\Customer\MapExplorationController;
use App\Http\Controllers\Customer\OrderAreaController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PaymentController;
use App\Http\Controllers\Customer\ReportController;
use App\Http\Controllers\Customer\SupportRequestController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:customer'])->group(function (): void {
    foreach (config('frontend.pages') as $name => $page) {
        [$path, $title, $role] = $page;

        if ($role !== 'customer') {
            continue;
        }

        Route::get($path, [CustomerPageController::class, 'show'])
            ->defaults('pageKey', $name)
            ->where('order', '[0-9]+')
            ->where('version', '[1-9][0-9]*')
            ->name($name);
    }

    Route::post('/pelanggan/eksplorasi-peta/titik', [MapExplorationController::class, 'explorePoint'])
        ->middleware('throttle:60,1')
        ->name('customer.map.explore-point');
    Route::get('/pelanggan/eksplorasi-peta/grid', [MapExplorationController::class, 'mapGrid'])
        ->name('customer.map.grid');
    Route::get('/pelanggan/eksplorasi-peta/zona', [MapExplorationController::class, 'zones'])
        ->name('customer.map.zones');

    Route::post('/pelanggan/brief', [BriefController::class, 'storeDraft'])->name('customer.brief.store');
    Route::put('/pelanggan/brief/{brief}', [BriefController::class, 'updateDraft'])
        ->whereNumber('brief')
        ->name('customer.brief.update');
    Route::post('/pelanggan/brief/{brief}/kirim', [BriefController::class, 'submit'])
        ->whereNumber('brief')
        ->name('customer.brief.submit');

    Route::post('/pelanggan/pesanan', [OrderController::class, 'store'])->name('customer.orders.store');
    Route::post('/pelanggan/pesanan/{order}/bayar', [PaymentController::class, 'initiate'])
        ->whereNumber('order')
        ->name('customer.payment.initiate');

    Route::get('/pelanggan/pesanan/{order}/area', [OrderAreaController::class, 'index'])
        ->whereNumber('order')
        ->name('customer.orders.areas.index');
    Route::post('/pelanggan/pesanan/{order}/area/pilih', [OrderAreaController::class, 'select'])
        ->whereNumber('order')
        ->name('customer.orders.areas.select');

    Route::get('/pelanggan/pesanan/{order}/laporan/{version}/data', [ReportController::class, 'show'])
        ->whereNumber('order')
        ->where('version', '[1-9][0-9]*')
        ->name('customer.reports.data');
    Route::get('/pelanggan/pesanan/{order}/laporan/{version}/ekspor', [ReportController::class, 'export'])
        ->whereNumber('order')
        ->where('version', '[1-9][0-9]*')
        ->name('customer.reports.export');

    Route::get('/pelanggan/pesanan/{order}/percakapan/pesan', [ConversationController::class, 'index'])
        ->whereNumber('order')
        ->name('customer.orders.conversations.index');
    Route::post('/pelanggan/pesanan/{order}/percakapan/pesan', [ConversationController::class, 'store'])
        ->whereNumber('order')
        ->name('customer.orders.conversations.store');

    Route::post('/pelanggan/pesanan/{order}/layanan', [SupportRequestController::class, 'store'])
        ->whereNumber('order')
        ->name('customer.support-requests.store');
    Route::post('/pelanggan/pesanan/{order}/layanan/{supportRequest}/keputusan-keterlambatan', [SupportRequestController::class, 'decideLateDelivery'])
        ->whereNumber('order')
        ->whereNumber('supportRequest')
        ->name('customer.support-requests.late-decision');
});
