@extends('layouts.app', ['active' => 'pengaduan'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Daftar Pengaduan Saya</h1>
        <p class="text-gray-600">Kelola dan pantau semua pengaduan yang telah Anda buat</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-600">
            <div class="text-2xl font-bold text-blue-600">{{ $stats['total'] ?? 0 }}</div>
            <div class="text-sm text-gray-500 uppercase tracking-wider">Total</div>
            <div class="mt-2 text-blue-500">
                <i class="fas fa-clipboard-list"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-yellow-500">
            <div class="text-2xl font-bold text-yellow-600">{{ $stats['menunggu'] ?? 0 }}</div>
            <div class="text-sm text-gray-500 uppercase tracking-wider">Menunggu</div>
            <div class="mt-2 text-yellow-500">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-cyan-500">
            <div class="text-2xl font-bold text-cyan-600">{{ $stats['diproses'] ?? 0 }}</div>
            <div class="text-sm text-gray-500 uppercase tracking-wider">Diproses</div>
            <div class="mt-2 text-cyan-500">
                <i class="fas fa-cogs"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <div class="text-2xl font-bold text-green-600">{{ $stats['selesai'] ?? 0 }}</div>
            <div class="text-sm text-gray-500 uppercase tracking-wider">Selesai</div>
            <div class="mt-2 text-green-500">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-red-500">
            <div class="text-2xl font-bold text-red-600">{{ $stats['ditolak'] ?? 0 }}</div>
            <div class="text-sm text-gray-500 uppercase tracking-wider">Ditolak</div>
            <div class="mt-2 text-red-500">
                <i class="fas fa-times-circle"></i>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-gray-500">
            <div class="text-2xl font-bold text-gray-600">
                {{ ($stats['total'] ?? 0) - (($stats['selesai'] ?? 0) + ($stats['ditolak'] ?? 0)) }}
            </div>
            <div class="text-sm text-gray-500 uppercase tracking-wider">Aktif</div>
            <div class="mt-2 text-gray-500">
                <i class="fas fa-hourglass-half"></i>
            </div>
        </div>
    </div>

    <!-- Action Button -->
    <div class="mb-6">
        <a href="{{ route('pengaduan.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all shadow-md hover:shadow-lg">
            <i class="fas fa-plus-circle mr-2"></i> Buat Pengaduan Baru
        </a>
    </div>

    <!-- Pengaduan List -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900 flex items-center">
                <i class="fas fa-stream mr-2"></i> Daftar Pengaduan
                <span class="ml-2 text-sm font-normal text-gray-500">
                    (Menampilkan {{ $pengaduan->firstItem() ?? 0 }} - {{ $pengaduan->lastItem() ?? 0 }} dari {{ $pengaduan->total() }} pengaduan)
                </span>
            </h2>
        </div>
        
        <div class="divide-y divide-gray-100">
            @if($pengaduan->count() > 0)
                @foreach($pengaduan as $p)
                    <div class="px-6 py-4 hover:bg-gray-50 transition-colors duration-200">
                        <div class="flex flex-col md:flex-row md:items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-start">
                                    <div class="flex-1">
                                        <h3 class="text-lg font-medium text-gray-900 mb-1">
                                            <a href="{{ route('pengaduan.show', $p->id) }}" 
                                               class="hover:text-blue-600 transition-colors">
                                                {{ $p->judul }}
                                            </a>
                                        </h3>
                                        <div class="flex flex-wrap items-center text-sm text-gray-500 mb-2">
                                            <span class="flex items-center mr-4">
                                                <i class="far fa-calendar mr-1"></i>
                                                {{ $p->created_at ? $p->created_at->format('d M Y') : 'Tanggal tidak tersedia' }}
                                            </span>
                                        </div>
                                        @if(isset($p->deskripsi) && !empty($p->deskripsi))
                                            <p class="text-gray-600 text-sm mb-2 line-clamp-2">
                                                {{ Str::limit($p->deskripsi, 150) }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-2 md:mt-0 md:ml-4 flex items-center">
                                <span class="status-badge px-3 py-1 rounded-full text-sm font-medium 
                                    @if($p->status == 'menunggu') bg-yellow-100 text-yellow-800
                                    @elseif($p->status == 'diproses') bg-cyan-100 text-cyan-800
                                    @elseif($p->status == 'selesai') bg-green-100 text-green-800
                                    @elseif($p->status == 'ditolak') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    <i class="fas 
                                        @if($p->status == 'menunggu') fa-clock 
                                        @elseif($p->status == 'diproses') fa-cogs 
                                        @elseif($p->status == 'selesai') fa-check-circle 
                                        @elseif($p->status == 'ditolak') fa-times-circle 
                                        @else fa-question-circle @endif mr-1">
                                    </i>
                                    {{ ucfirst($p->status) }}
                                </span>
                                
                                <a href="{{ route('pengaduan.show', $p->id) }}" 
                                   class="ml-3 inline-flex items-center px-3 py-1 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-eye mr-1"></i> Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="px-6 py-12 text-center">
                    <div class="mx-auto w-24 h-24 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                        <i class="fas fa-inbox text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada pengaduan</h3>
                    <p class="text-gray-500 mb-4">Anda belum membuat pengaduan apapun. Mulai buat pengaduan pertama Anda!</p>
                    <a href="{{ route('pengaduan.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all">
                        <i class="fas fa-plus-circle mr-2"></i> Buat Pengaduan Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Pagination -->
    @if($pengaduan->hasPages())
        <div class="bg-white rounded-lg shadow px-6 py-4">
            <div class="flex flex-col sm:flex-row items-center justify-between">
                <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                    Menampilkan {{ $pengaduan->firstItem() }} hingga {{ $pengaduan->lastItem() }} dari {{ $pengaduan->total() }} entri
                </div>
                
                <div class="flex space-x-1">
                    <!-- Previous Page Link -->
                    @if($pengaduan->onFirstPage())
                        <span class="px-3 py-2 text-gray-400 bg-gray-100 rounded-md cursor-not-allowed">
                            <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
                        </span>
                    @else
                        <a href="{{ $pengaduan->previousPageUrl() }}" 
                           class="px-3 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                            <i class="fas fa-chevron-left mr-1"></i> Sebelumnya
                        </a>
                    @endif

                    <!-- Page Numbers -->
                    @foreach($pengaduan->getUrlRange(1, $pengaduan->lastPage()) as $page => $url)
                        @if($page == $pengaduan->currentPage())
                            <span class="px-3 py-2 text-white bg-gradient-to-r from-blue-600 to-blue-700 rounded-md">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" 
                               class="px-3 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    <!-- Next Page Link -->
                    @if($pengaduan->hasMorePages())
                        <a href="{{ $pengaduan->nextPageUrl() }}" 
                           class="px-3 py-2 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                            Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                        </a>
                    @else
                        <span class="px-3 py-2 text-gray-400 bg-gray-100 rounded-md cursor-not-allowed">
                            Selanjutnya <i class="fas fa-chevron-right ml-1"></i>
                        </span>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .status-badge {
        white-space: nowrap;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection