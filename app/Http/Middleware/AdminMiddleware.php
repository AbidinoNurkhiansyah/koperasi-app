<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     * Only admin users are allowed to access the system.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->isAdmin()) {
            Auth::logout();
            return redirect()->route('login')
                ->with('swal_error', 'Akses ditolak! Hanya admin yang diizinkan masuk ke sistem.');
        }

        return $next($request);
    }
}
