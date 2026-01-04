<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // cek apakah user login dan role = admin
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // kalau bukan admin, tolak
        abort(403, 'Unauthorized');
    }
}
