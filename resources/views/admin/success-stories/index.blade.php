@extends('layouts.admin', [
    'active' => 'admin-success-stories',
    'page-title' => 'Kelola Success Stories',
    'page-description' => 'Kelola cerita sukses penyelesaian pengaduan'
])

@section('title', 'Kelola Success Stories - Admin SIPMAS')

@section('styles')
<style>
    .story-card {
        transition: all 0.3s ease;
    }
    .story-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
</style>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Total Stories</p>
                    <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-blue-500/10 p-3 rounded-lg">
                    <i class="fas fa-trophy text-blue-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Aktif</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">{{ $stats['active'] }}</p>
                </div>
                <div class="bg-green-500/10 p-3 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Tidak Aktif</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['inactive'] }}</p>
                </div>
                <div class="bg-red-500/10 p-3 rounded-lg">
                    <i class="fas fa-times-circle text-red-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Rating Rata-rata</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-1">{{ number_format($stats['average_rating'], 1) }}</p>
                </div>
                <div class="bg-yellow-500/10 p-3 rounded-lg">
                    <i class="fas fa-star text-yellow-500 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Actions -->
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h3 class="text-xl font-bold text-slate-800">Daftar Success Stories</h3>
                <p class="text-slate-600 mt-1">Kelola semua cerita sukses penyelesaian pengaduan</p>
            </div>
            <a href="{{ route('admin.success-stories.create') }}" 
               class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-400 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                <i class="fas fa-plus"></i>
                <span>Tambah Success Story</span>
            </a>
        </div>
    </div>

    <!-- Success Stories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($successStories as $story)
        <div class="story-card bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
            <!-- Header dengan warna -->
            <div class="h-2 bg-gradient-to-r from-{{ $story->color }}-500 to-{{ $story->color }}-600"></div>
            
            <div class="p-6">
                <!-- Icon dan Judul -->
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="bg-{{ $story->color }}-100 p-3 rounded-xl">
                            <i class="{{ $story->icon }} text-{{ $story->color }}-600 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-lg">{{ Str::limit($story->judul, 40) }}</h4>
                            <span class="text-sm text-slate-500">{{ $story->kategori }}</span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-1">
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                        <span class="text-sm font-semibold text-slate-700">{{ $story->rating }}</span>
                    </div>
                </div>

                <!-- Deskripsi -->
                <p class="text-slate-600 text-sm mb-4 line-clamp-2">
                    {{ Str::limit($story->deskripsi, 100) }}
                </p>

                <!-- Info Stats -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-slate-800">{{ $story->response_time_days }}</div>
                        <div class="text-xs text-slate-500">Hari Respon</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-slate-800">{{ Str::limit($story->pengaduan->user->name ?? '—', 8) }}</div>
                        <div class="text-xs text-slate-500">Pelapor</div>
                    </div>
                </div>

                <!-- Status dan Actions -->
                <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                    <span class="px-3 py-1 rounded-full text-xs font-medium 
                        {{ $story->is_active ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200' }}">
                        {{ $story->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                    
                    <div class="flex items-center space-x-2">
                        <!-- View -->
                        <a href="{{ route('admin.success-stories.show', $story) }}" 
                           class="p-2 text-slate-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-eye text-sm"></i>
                        </a>
                        
                        <!-- Edit -->
                        <a href="{{ route('admin.success-stories.edit', $story) }}" 
                           class="p-2 text-slate-600 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-edit text-sm"></i>
                        </a>
                        
                        <!-- Toggle Active -->
                        <form action="{{ route('admin.success-stories.toggle-active', $story) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="p-2 text-slate-600 hover:text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors duration-200">
                                <i class="fas fa-power-off text-sm"></i>
                            </button>
                        </form>
                        
                        <!-- Delete -->
                        <form action="{{ route('admin.success-stories.destroy', $story) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Yakin ingin menghapus success story ini?')"
                                    class="p-2 text-slate-600 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($successStories->hasPages())
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
        {{ $successStories->links() }}
    </div>
    @endif

    <!-- Empty State -->
    @if($successStories->count() == 0)
    <div class="text-center py-12">
        <div class="w-24 h-24 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-trophy text-slate-400 text-3xl"></i>
        </div>
        <h3 class="text-2xl font-semibold text-slate-900 mb-3">Belum Ada Success Stories</h3>
        <p class="text-slate-600 max-w-md mx-auto mb-8">
            Mulai tambahkan success story untuk menampilkan cerita sukses penyelesaian pengaduan.
        </p>
        <a href="{{ route('admin.success-stories.create') }}" 
           class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-400 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
            <i class="fas fa-plus"></i>
            <span>Tambah Success Story Pertama</span>
        </a>
    </div>
    @endif
</div>
@endsection