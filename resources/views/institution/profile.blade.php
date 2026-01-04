@extends('layouts.institution')

@section('title', 'Profil Institusi')
@section('subtitle', 'Kelola informasi dan pengaturan institusi')

@section('actions')
<div class="flex items-center space-x-2">
    <a href="{{ route('institution.dashboard') }}" 
       class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 
              hover:bg-gray-50 inline-flex items-center">
        <i class="fas fa-arrow-left mr-2"></i> Kembali
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Institution Info & Form -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Profile Card -->
        <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Profil Institusi</h2>
                        <p class="text-sm text-gray-600 mt-1">Kelola informasi dan identitas institusi</p>
                    </div>
                    <span class="px-3 py-1 text-xs font-medium rounded-full 
                        {{ $institution->is_active ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200' }}">
                        {{ $institution->is_active ? '● Aktif' : '● Nonaktif' }}
                    </span>
                </div>
            </div>

            <!-- Profile Form -->
            <form method="POST" action="{{ route('institution.profile.update') }}" 
                  enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                
                <!-- Logo Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Logo Institusi</label>
                    <div class="flex items-center space-x-6">
                        <div class="relative">
                            <!-- Current Logo -->
                            @if($institution->logo)
                            <img id="logoPreview" 
                                 src="{{ asset('storage/' . $institution->logo) }}" 
                                 alt="{{ $institution->nama }}"
                                 class="h-24 w-24 rounded-lg border-4 border-white shadow-lg object-cover">
                            @else
                            <div id="logoPreview" 
                                 class="h-24 w-24 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg 
                                        flex items-center justify-center shadow-lg">
                                <i class="fas fa-building text-white text-3xl"></i>
                            </div>
                            @endif
                            
                            <!-- Upload Badge -->
                            <label for="logo" 
                                   class="absolute -bottom-2 -right-2 h-10 w-10 bg-blue-500 rounded-full 
                                          flex items-center justify-center shadow-lg cursor-pointer hover:bg-blue-600 
                                          transition-colors group">
                                <i class="fas fa-camera text-white text-sm"></i>
                                <span class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-gray-900 
                                       text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 
                                       transition-opacity whitespace-nowrap">
                                    Ganti Logo
                                </span>
                            </label>
                            
                            <input type="file" id="logo" name="logo" 
                                   class="hidden" accept="image/*" onchange="previewLogo(event)">
                        </div>
                        
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-2">
                                Unggah logo institusi Anda. Format yang didukung: JPG, PNG, GIF.
                            </p>
                            <p class="text-xs text-gray-500">
                                Maksimal ukuran: 2MB. Rekomendasi: 200×200 piksel.
                            </p>
                            @if($institution->logo)
                            <button type="button" onclick="removeLogo()" 
                                    class="mt-2 text-sm text-red-600 hover:text-red-700 inline-flex items-center">
                                <i class="fas fa-trash-alt mr-1"></i> Hapus logo
                            </button>
                            @endif
                        </div>
                    </div>
                    @error('logo')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Institution Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Institusi -->
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Institusi *
                        </label>
                        <input type="text" id="nama" name="nama" 
                               value="{{ old('nama', $institution->nama) }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm 
                                      focus:ring-blue-500 focus:border-blue-500"
                               required
                               placeholder="Masukkan nama institusi">
                        @error('nama')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Jenis Institusi -->
                    <div>
                        <label for="jenis" class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Institusi *
                        </label>
                        <select id="jenis" name="jenis" 
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm 
                                       focus:ring-blue-500 focus:border-blue-500"
                                required>
                            <option value="kementerian" {{ old('jenis', $institution->jenis) == 'kementerian' ? 'selected' : '' }}>
                                Kementerian
                            </option>
                            <option value="lembaga" {{ old('jenis', $institution->jenis) == 'lembaga' ? 'selected' : '' }}>
                                Lembaga
                            </option>
                            <option value="pemprov" {{ old('jenis', $institution->jenis) == 'pemprov' ? 'selected' : '' }}>
                                Pemerintah Provinsi
                            </option>
                            <option value="pemkab" {{ old('jenis', $institution->jenis) == 'pemkab' ? 'selected' : '' }}>
                                Pemerintah Kabupaten
                            </option>
                        </select>
                        @error('jenis')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Status Toggle -->
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status Institusi</label>
                            <p class="text-sm text-gray-600 mt-1">Aktifkan atau nonaktifkan institusi</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" 
                                   class="sr-only peer" 
                                   {{ old('is_active', $institution->is_active) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 
                                        peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full 
                                        peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] 
                                        after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full 
                                        after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                            </div>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500">
                        Institusi nonaktif tidak akan muncul dalam daftar pilihan pengadu.
                    </p>
                </div>

                <!-- Additional Information -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi Institusi (Opsional)
                    </label>
                    <textarea name="deskripsi" 
                              rows="4" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm 
                                     focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Deskripsi singkat tentang institusi Anda...">{{ old('deskripsi', $institution->deskripsi ?? '') }}</textarea>
                    <p class="text-xs text-gray-500 mt-2">
                        Deskripsi akan ditampilkan di halaman publik institusi.
                    </p>
                </div>

                <!-- Contact Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Kontak
                        </label>
                        <input type="email" id="email" name="email" 
                               value="{{ old('email', $institution->email ?? '') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm 
                                      focus:ring-blue-500 focus:border-blue-500"
                               placeholder="email@institusi.go.id">
                    </div>

                    <div>
                        <label for="telepon" class="block text-sm font-medium text-gray-700 mb-2">
                            Telepon Kontak
                        </label>
                        <input type="text" id="telepon" name="telepon" 
                               value="{{ old('telepon', $institution->telepon ?? '') }}"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm 
                                      focus:ring-blue-500 focus:border-blue-500"
                               placeholder="(021) 12345678">
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat Institusi
                    </label>
                    <textarea name="alamat" 
                              rows="3" 
                              class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm 
                                     focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Alamat lengkap institusi...">{{ old('alamat', $institution->alamat ?? '') }}</textarea>
                </div>

                <!-- Submit Button -->
                <div class="pt-6 border-t border-gray-200">
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="resetForm()" 
                                class="px-6 py-2.5 border border-gray-300 rounded-lg text-sm font-medium 
                                       text-gray-700 hover:bg-gray-50 transition-colors">
                            Reset
                        </button>
                        <button type="submit" 
                                class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium 
                                       hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 
                                       focus:ring-blue-500 transition-colors flex items-center">
                            <i class="fas fa-save mr-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Stats & Info -->
    <div class="space-y-6">
        <!-- Statistics Card -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-bar mr-2 text-blue-500"></i>
                Statistik Institusi
            </h3>
            
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-blue-50 rounded-lg">
                        <p class="text-2xl font-bold text-blue-700">
                            {{ $institution->response_count }}
                        </p>
                        <p class="text-xs text-blue-600 mt-1">Total Respon</p>
                    </div>
                    
                    <div class="text-center p-4 bg-green-50 rounded-lg">
                        <p class="text-2xl font-bold text-green-700">
                            {{ $institution->active_monthly }}
                        </p>
                        <p class="text-xs text-green-600 mt-1">Aktif Bulanan</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-purple-50 rounded-lg">
                        <p class="text-2xl font-bold text-purple-700">
                            {{ $institution->total_instances }}
                        </p>
                        <p class="text-xs text-purple-600 mt-1">Total Instansi</p>
                    </div>
                    
                    <div class="text-center p-4 bg-yellow-50 rounded-lg">
                        <p class="text-2xl font-bold text-yellow-700">
                            {{ \App\Models\Pengaduan::where('institution_id', $institution->id)->count() }}
                        </p>
                        <p class="text-xs text-yellow-600 mt-1">Total Pengaduan</p>
                    </div>
                </div>
                
                <!-- Performance Metrics -->
                <div class="pt-4 border-t border-gray-200">
                    <h4 class="text-sm font-medium text-gray-700 mb-3">Metrik Kinerja</h4>
                    @php
                        $totalPengaduan = \App\Models\Pengaduan::where('institution_id', $institution->id)->count();
                        $selesaiCount = \App\Models\Pengaduan::where('institution_id', $institution->id)
                            ->where('status', 'selesai')
                            ->count();
                        $completionRate = $totalPengaduan > 0 ? round(($selesaiCount / $totalPengaduan) * 100, 1) : 0;
                    @endphp
                    
                    <div class="mb-3">
                        <div class="flex justify-between mb-1">
                            <span class="text-sm text-gray-600">Tingkat Penyelesaian</span>
                            <span class="text-sm font-bold text-gray-900">{{ $completionRate }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $completionRate }}%"></div>
                        </div>
                    </div>
                    
                    <div class="text-center">
                        <p class="text-sm text-gray-600">
                            {{ $selesaiCount }} dari {{ $totalPengaduan }} pengaduan terselesaikan
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Information -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user-shield mr-2 text-blue-500"></i>
                Informasi Akun
            </h3>
            
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="h-12 w-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full 
                               flex items-center justify-center">
                        <i class="fas fa-user text-white text-lg"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-600">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Role</span>
                        <span class="text-sm font-medium text-gray-900">
                            Admin {{ $institution->nama }}
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Bergabung</span>
                        <span class="text-sm font-medium text-gray-900">
                            {{ Auth::user()->created_at->format('d/m/Y') }}
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Akses Terakhir</span>
                        <span class="text-sm font-medium text-gray-900">
                            {{ Auth::user()->last_login_at ? \Carbon\Carbon::parse(Auth::user()->last_login_at)->format('d/m/Y H:i') : 'Baru saja' }}
                        </span>
                    </div>
                </div>
                
                <div class="pt-3 border-t border-gray-200">
    <a href="{{ route('institution.account.settings') }}" 
       class="flex items-center justify-center space-x-2 px-4 py-2 bg-gray-100 text-gray-700 
              rounded-lg font-medium hover:bg-gray-200 transition-colors w-full">
        <i class="fas fa-user-cog"></i>
        <span>Pengaturan Akun</span>
    </a>
</div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-link mr-2 text-blue-500"></i>
                Tautan Cepat
            </h3>
            
            <div class="space-y-2">
                <a href="{{ route('institution.dashboard') }}" 
                   class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg 
                          hover:bg-gray-100 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tachometer-alt text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Dashboard</p>
                            <p class="text-sm text-gray-600">Ringkasan aktivitas</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                </a>
                
                <a href="{{ route('institution.pengaduan.index') }}" 
                   class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg 
                          hover:bg-gray-100 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-comment-dots text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Pengaduan</p>
                            <p class="text-sm text-gray-600">Kelola semua pengaduan</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                </a>
                
                <a href="{{ route('institution.export') }}" 
                   class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg 
                          hover:bg-gray-100 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-file-export text-purple-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Export Data</p>
                            <p class="text-sm text-gray-600">Laporan PDF/Excel</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function previewLogo(event) {
    const input = event.target;
    const preview = document.getElementById('logoPreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                // Replace div with img
                const img = document.createElement('img');
                img.id = 'logoPreview';
                img.src = e.target.result;
                img.className = 'h-24 w-24 rounded-lg border-4 border-white shadow-lg object-cover';
                preview.parentNode.replaceChild(img, preview);
            }
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

function removeLogo() {
    if (confirm('Apakah Anda yakin ingin menghapus logo?')) {
        const previewContainer = document.getElementById('logoPreview').parentNode;
        const input = document.getElementById('logo');
        
        // Create new div for preview
        const div = document.createElement('div');
        div.id = 'logoPreview';
        div.className = 'h-24 w-24 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-lg';
        div.innerHTML = '<i class="fas fa-building text-white text-3xl"></i>';
        
        previewContainer.replaceChild(div, document.getElementById('logoPreview'));
        input.value = '';
        
        // Add hidden input to indicate logo removal
        if (!document.getElementById('remove_logo')) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'remove_logo';
            hiddenInput.value = '1';
            hiddenInput.id = 'remove_logo';
            document.querySelector('form').appendChild(hiddenInput);
        }
    }
}

function resetForm() {
    if (confirm('Reset semua perubahan? Data yang belum disimpan akan hilang.')) {
        location.reload();
    }
}

// Auto-save indicator
let isFormDirty = false;
const form = document.querySelector('form');
const inputs = form.querySelectorAll('input, select, textarea');

inputs.forEach(input => {
    const originalValue = input.value;
    
    input.addEventListener('input', function() {
        isFormDirty = true;
        updateSaveIndicator();
    });
    
    input.addEventListener('change', function() {
        isFormDirty = input.value !== originalValue;
        updateSaveIndicator();
    });
});

function updateSaveIndicator() {
    const saveButton = form.querySelector('button[type="submit"]');
    
    if (isFormDirty) {
        saveButton.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i> Simpan Perubahan *';
        saveButton.classList.add('bg-yellow-600', 'hover:bg-yellow-700');
        saveButton.classList.remove('bg-blue-600', 'hover:bg-blue-700');
    } else {
        saveButton.innerHTML = '<i class="fas fa-save mr-2"></i> Simpan Perubahan';
        saveButton.classList.remove('bg-yellow-600', 'hover:bg-yellow-700');
        saveButton.classList.add('bg-blue-600', 'hover:bg-blue-700');
    }
}

// Warn before leaving if form is dirty
window.addEventListener('beforeunload', function(e) {
    if (isFormDirty) {
        e.preventDefault();
        e.returnValue = 'Perubahan yang belum disimpan akan hilang. Apakah Anda yakin ingin meninggalkan halaman?';
    }
});

// Auto-resize textareas
const textareas = document.querySelectorAll('textarea');
textareas.forEach(textarea => {
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
});
</script>

<style>
/* Custom file upload styling */
input[type="file"]::-webkit-file-upload-button {
    visibility: hidden;
}

/* Toggle switch animation */
input:checked + div {
    background-color: #2563eb;
}

input:checked + div:after {
    transform: translateX(1.5rem);
}

/* Logo upload hover effect */
#logoPreview {
    transition: transform 0.3s ease;
}

#logoPreview:hover {
    transform: scale(1.05);
}

/* Form field focus */
input:focus, select:focus, textarea:focus {
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .grid-cols-2 {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection