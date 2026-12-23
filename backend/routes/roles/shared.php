<?php

use App\Http\Controllers\Shared\PrivateFileController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function (): void {
    Route::get('/berkas/{privateFile}', [PrivateFileController::class, 'download'])
        ->whereNumber('privateFile')
        ->name('files.download');
});
