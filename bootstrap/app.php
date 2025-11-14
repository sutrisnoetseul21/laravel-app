<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request; // <-- (PENTING) Baris Anda
use Illuminate\Console\Scheduling\Schedule; // <-- (BARU) 1. Tambahkan ini

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Mendaftarkan Middleware Alias 'isAdmin'
        $middleware->alias([
            'isAdmin' => \App\Http\Middleware\IsAdmin::class,
        ]);

        // =======================================================
        // == Logika untuk mengarahkan pengguna yang belum login
        // =======================================================
        $middleware->redirectGuestsTo(function (Request $request) {
            // Jika URL yang diakses adalah 'admin' atau di dalam 'admin/*'
            if ($request->is('admin') || $request->is('admin/*')) {
                // Arahkan ke route login admin
                return route('admin.login');
            }

            // Jika tidak, arahkan ke route login biasa
            return route('login');
        });

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->withSchedule(function (Schedule $schedule) { // <-- (BARU) 2. Tambahkan blok ini
        $schedule->command('exams:update-status')->everyMinute();
    })
    ->create();