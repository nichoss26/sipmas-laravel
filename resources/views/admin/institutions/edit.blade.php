@extends('layouts.admin', [
    'active' => 'admin-institutions',
    'page-title' => 'Edit Institusi',
    'page-description' => 'Edit data institusi mitra'
])

@section('title', 'Edit Institusi - Admin SIPMAS')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-slate-800 via-slate-900 to-slate-800 px-6 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-white">Edit Institusi</h1>
                <a href="{{ route('admin.institutions.index') }}" 
                   class="inline-flex items-center space-x-2 px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-600 transition-colors duration-200">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="p-6">
            <form method="POST" action="{{ route('admin.institutions.update', $institution) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Nama Institusi -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Nama Institusi</label>
                            <input type="text" name="nama" value="{{ old('nama', $institution->nama) }}" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                                   placeholder="Contoh: Kementerian Pekerjaan Umum">
                            @error('nama')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jenis Institusi -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Institusi</label>
                            <select name="jenis" required
                                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300">
                                <option value="">-- Pilih Jenis Institusi --</option>
                                @foreach($jenisOptions as $value => $label)
                                <option value="{{ $value }}" {{ old('jenis', $institution->jenis) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                            @error('jenis')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Logo -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Logo Institusi</label>
                            
                            <!-- Current Logo Preview -->
                            @if($institution->logo)
                            <div class="mb-3">
                                <p class="text-sm text-slate-600 mb-2">Logo Saat Ini:</p>
                                <div class="w-20 h-20 bg-slate-100 rounded-lg flex items-center justify-center">
                                    <img src="{{ asset('storage/' . $institution->logo) }}" 
                                         alt="{{ $institution->nama }}" 
                                         class="w-16 h-16 object-contain">
                                </div>
                            </div>
                            @endif

                            <input type="file" name="logo" 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                                   accept="image/*">
                            <p class="text-xs text-slate-500 mt-1">Format: JPEG, PNG, JPG, GIF, SVG (Maks: 2MB)</p>
                            @error('logo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Response Count -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Jumlah Respon</label>
                            <input type="number" name="response_count" value="{{ old('response_count', $institution->response_count) }}" required min="0"
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300">
                            @error('response_count')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Active Monthly -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Aktif Bulanan</label>
                            <input type="number" name="active_monthly" value="{{ old('active_monthly', $institution->active_monthly) }}" required min="0"
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300">
                            @error('active_monthly')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Total Instances -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Total Instansi</label>
                            <input type="number" name="total_instances" value="{{ old('total_instances', $institution->total_instances) }}" required min="0"
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300">
                            @error('total_instances')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Aktif -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $institution->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 bg-slate-100 border-slate-300 rounded focus:ring-blue-500 focus:ring-2">
                            <label for="is_active" class="ml-2 text-sm font-medium text-slate-700">
                                Aktifkan Institusi
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('admin.institutions.index') }}" 
                       class="inline-flex items-center space-x-2 px-6 py-3 bg-slate-600 text-white rounded-xl font-semibold hover:bg-slate-700 transition-colors duration-200">
                        <i class="fas fa-times"></i>
                        <span>Batal</span>
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                        <i class="fas fa-save"></i>
                        <span>Update Institusi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection