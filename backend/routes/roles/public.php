<?php

use App\Http\Controllers\Public\PublicPageController;
use Illuminate\Support\Facades\Route;

foreach (config('frontend.pages') as $name => $page) {
    [$path, $title, $role, $template] = $page;

    if ($role !== 'public' || $template === 'auth') {
        continue;
    }

    Route::get($path, [PublicPageController::class, 'show'])
        ->defaults('pageKey', $name)
        ->name($name);
}

Route::get('/demo', [PublicPageController::class, 'demo'])->name('demo');
