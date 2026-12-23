<?php

use App\Http\Controllers\Partner\AnalysisController;
use App\Http\Controllers\Partner\ConsultationController;
use App\Http\Controllers\Partner\ConversationController;
use App\Http\Controllers\Partner\PartnerOfferController;
use App\Http\Controllers\Partner\PartnerPageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:partner'])->group(function (): void {
    foreach (config('frontend.pages') as $name => $page) {
        [$path, $title, $role] = $page;

        if ($role !== 'partner') {
            continue;
        }

        Route::get($path, [PartnerPageController::class, 'show'])
            ->defaults('pageKey', $name)
            ->where('order', '[0-9]+')
            ->where('version', '[1-9][0-9]*')
            ->name($name);
    }

    Route::post('/mitra/tawaran/{offer}/terima', [PartnerOfferController::class, 'accept'])
        ->whereNumber('offer')
        ->name('partner.offers.accept');
    Route::post('/mitra/tawaran/{offer}/tolak', [PartnerOfferController::class, 'decline'])
        ->whereNumber('offer')
        ->name('partner.offers.decline');

    Route::post('/mitra/penugasan/{order}/analisis/kriteria', [AnalysisController::class, 'saveCriteria'])
        ->whereNumber('order')
        ->name('partner.analyses.criteria.store');
    Route::post('/mitra/penugasan/{order}/analisis/{analysis}/perbaikan', [AnalysisController::class, 'requestFix'])
        ->whereNumber('order')
        ->whereNumber('analysis')
        ->name('partner.analyses.request-fix');
    Route::post('/mitra/penugasan/{order}/analisis/{analysis}/nilai', [AnalysisController::class, 'evaluate'])
        ->whereNumber('order')
        ->whereNumber('analysis')
        ->name('partner.analyses.evaluate');
    Route::post('/mitra/penugasan/{order}/analisis/{analysis}/terbitkan', [AnalysisController::class, 'publish'])
        ->whereNumber('order')
        ->whereNumber('analysis')
        ->name('partner.analyses.publish');

    Route::get('/mitra/penugasan/{order}/catatan-internal', [ConversationController::class, 'index'])
        ->whereNumber('order')
        ->name('partner.orders.conversations.index');
    Route::post('/mitra/penugasan/{order}/catatan-internal', [ConversationController::class, 'store'])
        ->whereNumber('order')
        ->name('partner.orders.conversations.store');

    Route::post('/mitra/konsultasi/jadwal/{appointment}/selesai', [ConsultationController::class, 'complete'])
        ->whereNumber('appointment')
        ->name('partner.consultations.appointments.complete');
});
