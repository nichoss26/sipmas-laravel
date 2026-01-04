@extends('layouts.admin', [
    'active' => 'admin-success-stories',
    'page-title' => 'Edit Success Story',
    'page-description' => 'Edit cerita sukses penyelesaian pengaduan'
])

@section('title', 'Edit Success Story - Admin SIPMAS')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-slate-800 via-slate-900 to-slate-800 px-6 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-white">Edit Success Story</h1>
                <a href="{{ route('admin.success-stories.index') }}" 
                   class="inline-flex items-center space-x-2 px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-600 transition-colors duration-200">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="p-6">
            <form method="POST" action="{{ route('admin.success-stories.update', $successStory) }}">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Pengaduan -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Pilih Pengaduan</label>
                            <select name="pengaduan_id" required
                                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300">
                                <option value="">-- Pilih Pengaduan --</option>
                                @foreach($pengaduans as $pengaduan)
                                <option value="{{ $pengaduan->id }}" {{ old('pengaduan_id', $successStory->pengaduan_id) == $pengaduan->id ? 'selected' : '' }}>
                                    #{{ $pengaduan->id }} - {{ $pengaduan->judul }} ({{ $pengaduan->user->name }})
                                </option>
                                @endforeach
                            </select>
                            @error('pengaduan_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Judul -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Judul Success Story</label>
                            <input type="text" name="judul" value="{{ old('judul', $successStory->judul) }}" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                                   placeholder="Contoh: Perbaikan Jalan Rusak di Desa Sukamaju">
                            @error('judul')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
                            <input type="text" name="kategori" value="{{ old('kategori', $successStory->kategori) }}" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                                   placeholder="Contoh: infrastruktur, lingkungan, keamanan">
                            @error('kategori')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Lokasi -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Lokasi</label>
                            <input type="text" name="lokasi" value="{{ old('lokasi', $successStory->lokasi) }}" required
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                                   placeholder="Contoh: Kota Surabaya, Desa Sukamaju">
                            @error('lokasi')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Response Time -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Waktu Respon (Hari)</label>
                            <input type="number" name="response_time_days" value="{{ old('response_time_days', $successStory->response_time_days) }}" required min="1"
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                                   placeholder="Contoh: 5">
                            @error('response_time_days')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Rating -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Rating (1-5)</label>
                            <input type="number" name="rating" value="{{ old('rating', $successStory->rating) }}" required min="1" max="5" step="0.1"
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                                   placeholder="Contoh: 4.5">
                            @error('rating')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Icon -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Icon</label>
                            <select name="icon" required
                                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300">
                                <option value="">-- Pilih Icon --</option>
                                @foreach($icons as $iconValue => $iconLabel)
                                <option value="{{ $iconValue }}" {{ old('icon', $successStory->icon) == $iconValue ? 'selected' : '' }}>
                                    {{ $iconLabel }} ({{ $iconValue }})
                                </option>
                                @endforeach
                            </select>
                            @error('icon')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Color -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Warna</label>
                            <select name="color" required
                                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300">
                                <option value="">-- Pilih Warna --</option>
                                @foreach($colors as $colorValue => $colorLabel)
                                <option value="{{ $colorValue }}" {{ old('color', $successStory->color) == $colorValue ? 'selected' : '' }}>
                                    {{ $colorLabel }}
                                </option>
                                @endforeach
                            </select>
                            @error('color')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Aktif -->
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $successStory->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 bg-slate-100 border-slate-300 rounded focus:ring-blue-500 focus:ring-2">
                            <label for="is_active" class="ml-2 text-sm font-medium text-slate-700">
                                Aktifkan Success Story
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mt-6">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="6" required
                              class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300"
                              placeholder="Tulis deskripsi lengkap tentang success story ini...">{{ old('deskripsi', $successStory->deskripsi) }}</textarea>
                    @error('deskripsi')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('admin.success-stories.index') }}" 
                       class="inline-flex items-center space-x-2 px-6 py-3 bg-slate-600 text-white rounded-xl font-semibold hover:bg-slate-700 transition-colors duration-200">
                        <i class="fas fa-times"></i>
                        <span>Batal</span>
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                        <i class="fas fa-save"></i>
                        <span>Update Success Story</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection