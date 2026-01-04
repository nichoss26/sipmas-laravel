<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstitutionAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $role = $user->role;

        // Cek apakah user adalah admin institusi
        // Admin institusi: role bukan 'admin' dan bukan 'user'
        if ($role !== 'admin' && $role !== 'user' && $role !== null) {
            return $next($request);
        }

        // Jika bukan admin institusi, redirect ke dashboard sesuai role
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak.');
        }

        return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke halaman institusi.');
    }
}