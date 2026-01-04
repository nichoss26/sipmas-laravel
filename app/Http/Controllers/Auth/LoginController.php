<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            $role = $user->role;
            
            // Hapus update last_login_at jika kolom tidak ada
            // $user->last_login_at = now();
            // $user->save();
            
            // Redirect berdasarkan role
            if ($role === 'admin') {
                return redirect()->intended('/admin/dashboard')->with('success', 'Login berhasil!');
            } 
            // Cek jika role bukan 'admin' dan bukan 'user' = institusi
            elseif ($role !== 'admin' && $role !== 'user' && $role !== null) {
                return redirect()->intended('/institution/dashboard')->with('success', 'Login berhasil!');
            }
            else {
                return redirect()->intended('/dashboard')->with('success', 'Login berhasil!');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logout berhasil!');
    }
}