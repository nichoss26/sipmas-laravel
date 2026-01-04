@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <!-- Header Section -->
        <div class="text-center mb-10">
            <h1 class="text-4xl py-2 font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent mb-3">
                Buat Pengaduan Baru
            </h1>
            <p class="text-slate-600 max-w-md mx-auto">Laporkan masalah atau keluhan Anda dengan mengisi formulir di bawah ini</p>
            <div class="mt-4 flex justify-center">
                <div class="h-1 w-24 bg-gradient-to-r from-slate-700 to-slate-500 rounded-full"></div>
            </div>
        </div>

        <!-- Alert Messages -->
        <div class="space-y-4 mb-8">
            @if ($errors->any())
                <div class="rounded-xl bg-red-50 border-l-4 border-red-500 p-4 shadow-sm animate-fade-in">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Oops! Ada masalah dengan input Anda</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-xl bg-red-50 border-l-4 border-red-500 p-4 shadow-sm animate-fade-in">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="rounded-xl bg-green-50 border-l-4 border-green-500 p-4 shadow-sm animate-fade-in">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-200">
            <div class="bg-gradient-to-r from-slate-800 via-slate-700 to-slate-800 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">Formulir Pengaduan</h2>
            </div>
            
            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                @csrf
                
                <!-- Judul Field -->
                <div class="space-y-2">
                    <label for="judul" class="block text-sm font-medium text-slate-700 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Judul Pengaduan
                    </label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" name="judul" id="judul" value="{{ old('judul') }}" 
                               class="block w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition duration-150 ease-in-out" 
                               placeholder="Masukkan judul pengaduan" required>
                    </div>
                </div>

                <!-- Deskripsi Field -->
                <div class="space-y-2">
                    <label for="deskripsi" class="block text-sm font-medium text-slate-700 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Deskripsi Lengkap
                    </label>
                    <div class="mt-1">
                        <textarea name="deskripsi" id="deskripsi" rows="5" 
                                  class="block w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition duration-150 ease-in-out" 
                                  placeholder="Jelaskan secara detail masalah atau keluhan Anda" required>{{ old('deskripsi') }}</textarea>
                    </div>
                    <div class="flex justify-between text-xs text-slate-500">
                        <span>Jelaskan dengan jelas dan lengkap</span>
                        <span id="char-count">0 karakter</span>
                    </div>
                </div>

                <!-- Kategori Field -->
                <div class="space-y-2">
                    <label for="kategori" class="block text-sm font-medium text-slate-700 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        Kategori
                    </label>
                    <div class="mt-1">
                        <select name="kategori" id="kategori" 
                                class="block w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition duration-150 ease-in-out appearance-none bg-white" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $key => $value)
                                <option value="{{ $key }}" {{ old('kategori') == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Lokasi Field -->
                <div class="space-y-2">
                    <label for="lokasi" class="block text-sm font-medium text-slate-700 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Lokasi
                    </label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}" 
                               class="block w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition duration-150 ease-in-out" 
                               placeholder="Masukkan lokasi kejadian" required>
                    </div>
                </div>

                <!-- Institusi Tujuan Field -->
                <div class="space-y-2">
                    <label for="institution_id" class="block text-sm font-medium text-slate-700 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        Institusi Tujuan
                    </label>
                    <div class="mt-1">
                        <select name="institution_id" id="institution_id" 
                                class="block w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500 transition duration-150 ease-in-out appearance-none bg-white" required>
                            <option value="">-- Pilih Institusi --</option>
                            
                            @foreach($institutions as $jenis => $institutionsGroup)
                                <optgroup label="{{ 
                                    $jenis == 'kementerian' ? 'Kementerian' : 
                                    ($jenis == 'lembaga' ? 'Lembaga Negara' : 
                                    ($jenis == 'pemkab' ? 'Pemerintah Kabupaten' : 
                                    ($jenis == 'pemprov' ? 'Pemerintah Provinsi' : $jenis))) 
                                }}">
                                    @foreach($institutionsGroup as $institution)
                                        <option value="{{ $institution->id }}" {{ old('institution_id') == $institution->id ? 'selected' : '' }}>
                                            {{ $institution->nama }}
                                            @if($institution->response_count > 0)
                                                ({{ $institution->response_count }} respon)
                                            @endif
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <p class="text-xs text-slate-500">
                        Pilih institusi yang sesuai dengan jenis pengaduan Anda
                    </p>
                </div>

                <!-- Gambar Field -->
                <div class="space-y-2">
                    <label for="gambar" class="block text-sm font-medium text-slate-700 flex items-center">
                        <svg class="w-4 h-4 mr-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Upload Gambar (Opsional)
                    </label>
                    <div class="mt-1">
                        <div class="flex items-center justify-center w-full">
                            <label for="gambar" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-300 rounded-lg cursor-pointer bg-slate-50 hover:bg-slate-100 transition duration-150 ease-in-out">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-8 h-8 mb-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="mb-2 text-sm text-slate-500"><span class="font-semibold">Klik untuk upload</span> atau drag and drop</p>
                                    <p class="text-xs text-slate-500">PNG, JPG, JPEG (Maks. 5MB)</p>
                                </div>
                                <input id="gambar" name="gambar" type="file" class="hidden" accept="image/*">
                            </label>
                        </div>
                    </div>
                    <div id="file-name" class="text-sm text-slate-600 mt-2 hidden"></div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit" 
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-slate-700 to-slate-600 hover:from-slate-800 hover:to-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 transition duration-150 ease-in-out transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Kirim Pengaduan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Character counter for description
    document.addEventListener('DOMContentLoaded', function() {
        const textarea = document.getElementById('deskripsi');
        const charCount = document.getElementById('char-count');
        
        textarea.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = count + ' karakter';
            
            if (count > 500) {
                charCount.classList.add('text-red-500');
            } else {
                charCount.classList.remove('text-red-500');
            }
        });
        
        // Trigger initial count
        textarea.dispatchEvent(new Event('input'));
        
        // File upload display
        const fileInput = document.getElementById('gambar');
        const fileNameDisplay = document.getElementById('file-name');
        
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                fileNameDisplay.textContent = 'File terpilih: ' + this.files[0].name;
                fileNameDisplay.classList.remove('hidden');
            } else {
                fileNameDisplay.classList.add('hidden');
            }
        });
        
        // Add animation to form elements on focus
        const formInputs = document.querySelectorAll('input, textarea, select');
        formInputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-slate-300');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-slate-300');
            });
        });
        
        // Improve select styling
        const selects = document.querySelectorAll('select');
        selects.forEach(select => {
            select.addEventListener('change', function() {
                if (this.value) {
                    this.classList.add('text-slate-900');
                    this.classList.remove('text-slate-500');
                } else {
                    this.classList.remove('text-slate-900');
                    this.classList.add('text-slate-500');
                }
            });
            
            // Trigger on load
            select.dispatchEvent(new Event('change'));
        });
    });
</script>

<style>
    /* Custom styles for enhanced appearance */
    .animate-fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Custom select arrow */
    select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    /* Custom optgroup styling */
    optgroup {
        font-weight: 600;
        color: #4b5563;
        padding: 4px 0;
    }
    
    optgroup option {
        font-weight: normal;
        color: #1f2937;
        padding: 8px 12px;
    }
    
    optgroup option:hover {
        background-color: #f3f4f6;
    }
</style>
@endsection