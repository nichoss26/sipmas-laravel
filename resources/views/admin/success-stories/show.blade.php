@extends('layouts.admin', [
    'active' => 'admin-success-stories',
    'page-title' => 'Detail Success Story',
    'page-description' => 'Lihat detail cerita sukses penyelesaian pengaduan'
])

@section('title', 'Detail Success Story - Admin SIPMAS')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header Card -->
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-{{ $successStory->color }}-500 to-{{ $successStory->color }}-600 px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="bg-white/20 p-3 rounded-xl">
                        <i class="{{ $successStory->icon }} text-white text-2xl"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white">{{ $successStory->judul }}</h1>
                </div>
                <span class="px-3 py-1 rounded-full text-sm font-medium bg-white/20 text-white border border-white/30">
                    {{ $successStory->is_active ? 'Aktif' : 'Tidak Aktif' }}
                </span>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-6">
            <!-- Informasi Utama -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Kategori</h3>
                        <p class="mt-1 text-slate-800">{{ ucfirst($successStory->kategori) }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Lokasi</h3>
                        <p class="mt-1 text-slate-800">{{ $successStory->lokasi }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Waktu Respon</h3>
                        <p class="mt-1 text-slate-800">{{ $successStory->response_time_days }} Hari</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Rating</h3>
                        <div class="flex items-center space-x-2 mt-1">
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= floor($successStory->rating) ? 'text-yellow-400' : 'text-slate-300' }} text-sm"></i>
                                @endfor
                            </div>
                            <span class="text-slate-800 font-semibold">{{ $successStory->rating }}/5</span>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Pelapor</h3>
                        <p class="mt-1 text-slate-800">{{ $successStory->pengaduan->user->name ?? '—' }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Tanggal Dibuat</h3>
                        <p class="mt-1 text-slate-800">{{ $successStory->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Deskripsi Success Story</h3>
                <div class="bg-slate-50 rounded-lg p-4 border border-slate-200">
                    <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $successStory->deskripsi }}</p>
                </div>
            </div>

            <!-- Info Pengaduan Asli -->
            <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                <h3 class="text-sm font-semibold text-blue-700 uppercase tracking-wide mb-2">Informasi Pengaduan Asli</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-blue-600">Judul Pengaduan:</p>
                        <p class="font-semibold text-slate-800">{{ $successStory->pengaduan->judul }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-blue-600">Status Pengaduan:</p>
                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800 border border-green-200">
                            Selesai
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-wrap gap-4 justify-between">
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('admin.success-stories.index') }}" 
               class="inline-flex items-center space-x-2 px-6 py-3 bg-slate-600 text-white rounded-xl font-semibold hover:bg-slate-700 transition-colors duration-200">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Daftar</span>
            </a>
            
            <a href="{{ route('admin.success-stories.edit', $successStory) }}" 
               class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                <i class="fas fa-edit"></i>
                <span>Edit Success Story</span>
            </a>
        </div>

        <div class="flex flex-wrap gap-4">
            <!-- Toggle Active -->
            <form action="{{ route('admin.success-stories.toggle-active', $successStory) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit" 
                        class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-yellow-500 to-amber-400 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                    <i class="fas fa-power-off"></i>
                    <span>{{ $successStory->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                </button>
            </form>
            
            <!-- Delete -->
            <form action="{{ route('admin.success-stories.destroy', $successStory) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        onclick="return confirm('Yakin ingin menghapus success story ini?')"
                        class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-red-500 to-pink-400 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                    <i class="fas fa-trash"></i>
                    <span>Hapus</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection