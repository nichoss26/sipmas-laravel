@extends('layouts.auth')

@section('title', 'Login - SIPMAS')
@section('page-title', 'Masuk ke Akun')
@section('page-subtitle', 'Masukkan kredensial Anda untuk mengakses sistem')

@section('content')
<form class="mt-8 space-y-6" action="{{ route('login') }}" method="POST">
    @csrf
    
    <div class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
            <input id="email" name="email" type="email" required 
                   class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                   placeholder="email@contoh.com"
                   value="{{ old('email') }}">
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password" required 
                   class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                   placeholder="Masukkan password">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <input id="remember" name="remember" type="checkbox" 
                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="remember" class="ml-2 block text-sm text-gray-700">
                    Ingat saya
                </label>
            </div>

            <a href="#" class="text-sm text-blue-600 hover:text-blue-500">
                Lupa password?
            </a>
        </div>
    </div>

    <div>
        <button type="submit" 
                class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-700 hover:to-cyan-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
            <i class="fas fa-sign-in-alt mr-2"></i>
            Masuk ke Akun
        </button>
    </div>
</form>
@endsection

@section('auth-links')
    Belum punya akun? 
    <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
        Daftar di sini
    </a>
@endsection