@extends('layouts.institution')

@section('title', 'Keamanan Akun')
@section('subtitle', 'Kelola keamanan dan password akun')

@section('actions')
<div class="flex items-center space-x-2">
    <a href="{{ route('institution.account.settings') }}" 
       class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 
              hover:bg-gray-50 inline-flex items-center">
        <i class="fas fa-arrow-left mr-2"></i> Kembali
    </a>
</div>
@endsection

@section('content')


<div class="max-w-2xl mx-auto">
    <!-- Security Card -->
    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-orange-50">
            <h3 class="text-lg font-bold text-gray-900">Keamanan Akun</h3>
            <p class="text-sm text-gray-600 mt-1">Kelola keamanan dan kata sandi akun Anda</p>
        </div>
        
        <div class="p-6 space-y-6">
            <!-- Change Password Form -->
            <div>
                <h4 class="text-lg font-medium text-gray-900 mb-4">Ganti Password</h4>
                
                <form method="POST" action="{{ route('institution.account.update.security') }}" 
                      class="space-y-6" id="securityForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-4">
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                                Password Saat Ini *
                            </label>
                            <input type="password" id="current_password" name="current_password" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm 
                                          focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('current_password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                Password Baru *
                            </label>
                            <input type="password" id="password" name="password" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm 
                                          focus:ring-blue-500 focus:border-blue-500"
                                   required
                                   minlength="8">
                            <div class="mt-2 space-y-1">
                                <p class="text-xs text-gray-600">Password harus memenuhi:</p>
                                <ul class="text-xs text-gray-500 list-disc pl-5 space-y-1">
                                    <li>Minimal 8 karakter</li>
                                    <li>Mengandung huruf dan angka</li>
                                </ul>
                            </div>
                            @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                Konfirmasi Password Baru *
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm 
                                          focus:ring-blue-500 focus:border-blue-500"
                                   required>
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t border-gray-200">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="logout_others" name="logout_others" type="checkbox" 
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" 
                                       checked>
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="logout_others" class="font-medium text-gray-700">
                                    Keluar dari semua perangkat lain
                                </label>
                                <p class="text-gray-500">
                                    Akun akan logout dari semua perangkat selain yang Anda gunakan saat ini.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pt-6 border-t border-gray-200">
                        <button type="submit" 
                                class="px-6 py-2.5 bg-red-600 text-white rounded-lg text-sm font-medium 
                                       hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 
                                       focus:ring-red-500 transition-colors flex items-center">
                            <i class="fas fa-key mr-2"></i> Ganti Password
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Security Tips -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-800 mb-2 flex items-center">
                    <i class="fas fa-lightbulb mr-2"></i> Tips Keamanan
                </h4>
                <ul class="text-sm text-blue-700 space-y-2">
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-0.5 mr-2"></i>
                        Gunakan password yang kuat dan unik
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-0.5 mr-2"></i>
                        Jangan gunakan password yang sama untuk banyak akun
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-0.5 mr-2"></i>
                        Ganti password secara berkala
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-0.5 mr-2"></i>
                        Jangan bagikan password Anda kepada siapapun
                    </li>
                </ul>
            </div>
            
            <!-- Session Management -->
            <div class="border-t border-gray-200 pt-6">
                <h4 class="text-lg font-medium text-gray-900 mb-4">Sesi Aktif</h4>
                
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900">Perangkat Saat Ini</p>
                            <p class="text-sm text-gray-600">Browser: {{ request()->header('User-Agent') }}</p>
                            <p class="text-xs text-gray-500 mt-1">IP: {{ request()->ip() }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                            Aktif
                        </span>
                    </div>
                </div>
                
                <div class="mt-4 text-center">
                    <form method="POST" action="{{ route('logout') }}" 
                          onsubmit="return confirm('Keluar dari semua perangkat?')">
                        @csrf
                        <button type="submit" 
                                class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium 
                                       text-gray-700 hover:bg-gray-50 inline-flex items-center">
                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar dari Semua Perangkat
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('securityForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');
    const currentPassword = document.getElementById('current_password');
    
    // Validate current password
    if (!currentPassword.value) {
        e.preventDefault();
        alert('Password saat ini harus diisi');
        currentPassword.focus();
        return false;
    }
    
    // Validate new password length
    if (password.value.length < 8) {
        e.preventDefault();
        alert('Password minimal 8 karakter');
        password.focus();
        return false;
    }
    
    // Validate password contains letters and numbers
    if (!/\d/.test(password.value) || !/[a-zA-Z]/.test(password.value)) {
        e.preventDefault();
        alert('Password harus mengandung huruf dan angka');
        password.focus();
        return false;
    }
    
    // Validate password confirmation
    if (password.value !== confirmPassword.value) {
        e.preventDefault();
        alert('Konfirmasi password tidak cocok');
        confirmPassword.focus();
        return false;
    }
    
    return true;
});

// Toggle password visibility (optional feature)
function setupPasswordToggles() {
    const passwordFields = ['current_password', 'password', 'password_confirmation'];
    
    passwordFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field) {
            const toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            toggleBtn.className = 'absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500';
            toggleBtn.innerHTML = '<i class="fas fa-eye"></i>';
            toggleBtn.onclick = function() {
                const type = field.getAttribute('type') === 'password' ? 'text' : 'password';
                field.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            };
            
            const container = field.parentNode;
            container.classList.add('relative');
            container.appendChild(toggleBtn);
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    setupPasswordToggles();
});
</script>

<style>
/* Password field container */
.relative input {
    padding-right: 40px;
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .max-w-2xl {
        max-width: 100%;
    }
}
</style>
@endsection