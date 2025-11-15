<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user belum login ATAU bukan admin → tendang keluar
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            Auth::logout(); // Security: matikan sesi user biasa
            return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Jika admin → lanjutkan request
        return $next($request);
    }
}
