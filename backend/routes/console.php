<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Tahap 8 — Penjadwalan otomatis LokasiQ (Queue + Scheduler)
Schedule::command('lokasiq:process-partner-offers')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->onOneServer();

Schedule::command('lokasiq:process-area-deadlines')
    ->everyTenMinutes()
    ->withoutOverlapping()
    ->onOneServer();

Schedule::command('lokasiq:monitor-sla')
    ->everyFifteenMinutes()
    ->withoutOverlapping()
    ->onOneServer();

Schedule::command('lokasiq:send-consultation-reminders')
    ->everyTenMinutes()
    ->withoutOverlapping()
    ->onOneServer();
