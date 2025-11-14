<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo(Request $request)
    {
        if (! $request->expectsJson()) {
            // Jika URL yang diakses berawalan 'admin/'
            if ($request->is('admin/*')) {
                // Arahkan ke route login admin
                return route('admin.login');
            }

            // Jika tidak, arahkan ke route login biasa
            return route('login');
        }
    }
}