<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

foreach (config('frontend.pages') as $name => $page) {
    Route::get($page[0], [FrontendController::class, 'page'])
        ->defaults('pageKey', $name)
        ->where('order', '[0-9]+')
        ->where('version', '[1-9][0-9]*')
        ->name($name);
}

Route::get('/login', fn () => redirect()->route('login'));
Route::get('/demo', [FrontendController::class, 'demo'])->name('demo');

foreach (['login', 'register', 'forgot', 'reset'] as $page) {
    Route::post(config('frontend.pages')[$page][0], [FrontendController::class, 'authPreview'])->defaults('pageKey', $page);
}
