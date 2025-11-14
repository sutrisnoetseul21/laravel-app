<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Auto-finish expired test results setiap 5 menit
Schedule::command('tests:auto-finish-expired')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->runInBackground();
