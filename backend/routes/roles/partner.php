<?php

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
});
