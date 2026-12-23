<?php

use App\Http\Controllers\Customer\CustomerPageController;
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
});
