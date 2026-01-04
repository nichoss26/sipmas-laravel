@extends('layouts.admin', [
    'active' => 'admin-pengaduan',
    'page-title' => 'Kelola Pengaduan',
    'page-description' => 'Kelola semua pengaduan dari masyarakat'
])

@section('title', 'Kelola Pengaduan - Admin SIPMAS')

@section('styles')
<style>
    .pengaduan-table-row {
        transition: all 0.3s ease;
    }
    .pengaduan-table-row:hover {
        background-color: #f8fafc;
        transform: translateY(-1px);
    }
    .status-menunggu { border-left: 4px solid #f59e0b; }
    .status-diproses { border-left: 4px solid #3b82f6; }
    .status-selesai { border-left: 4px solid #10b981; }
    .status-ditolak { border-left: 4px solid #ef4444; }
</style>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Total Pengaduan</p>
                    <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-blue-500/10 p-3 rounded-lg">
                    <i class="fas fa-clipboard-list text-blue-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Menunggu</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $stats['menunggu'] }}</p>
                </div>
                <div class="bg-yellow-500/10 p-3 rounded-lg">
                    <i class="fas fa-clock text-yellow-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Diproses</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">{{ $stats['diproses'] }}</p>
                </div>
                <div class="bg-blue-500/10 p-3 rounded-lg">
                    <i class="fas fa-cog text-blue-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Selesai</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">{{ $stats['selesai'] }}</p>
                </div>
                <div class="bg-green-500/10 p-3 rounded-lg">
                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Ditolak</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['ditolak'] }}</p>
                </div>
                <div class="bg-red-500/10 p-3 rounded-lg">
                    <i class="fas fa-times-circle text-red-500 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <!-- Search Form -->
            <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-slate-400"></i>
                    </div>
                    <input type="text" 
                           name="q" 
                           value="{{ request('q') }}"
                           placeholder="Cari pengaduan berdasarkan judul, deskripsi, atau lokasi..."
                           class="block w-full pl-10 pr-3 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                </div>
            </form>

            <!-- Filter Buttons -->
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.pengaduan.index') }}" 
                   class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                          {{ !request('status') ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua
                </a>
                <a href="{{ route('admin.pengaduan.index', ['status' => 'menunggu']) }}" 
                   class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                          {{ request('status') == 'menunggu' ? 'bg-yellow-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Menunggu
                </a>
                <a href="{{ route('admin.pengaduan.index', ['status' => 'diproses']) }}" 
                   class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                          {{ request('status') == 'diproses' ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Diproses
                </a>
                <a href="{{ route('admin.pengaduan.index', ['status' => 'selesai']) }}" 
                   class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                          {{ request('status') == 'selesai' ? 'bg-green-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Selesai
                </a>
            </div>
        </div>

        <!-- Kategori Filters -->
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('admin.pengaduan.index', array_merge(request()->query(), ['kategori' => null])) }}" 
               class="px-3 py-1 text-xs font-medium rounded-lg transition-all duration-300 
                      {{ !request('kategori') ? 'bg-purple-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Semua Kategori
            </a>
            @foreach(['infrastruktur', 'lingkungan', 'keamanan', 'kesehatan', 'lainnya'] as $kategori)
            <a href="{{ route('admin.pengaduan.index', array_merge(request()->query(), ['kategori' => $kategori])) }}" 
               class="px-3 py-1 text-xs font-medium rounded-lg transition-all duration-300 
                      {{ request('kategori') == $kategori ? 'bg-purple-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                {{ ucfirst($kategori) }}
            </a>
            @endforeach
        </div>
    </div>

    <!-- Pengaduan Table -->
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
        <!-- Section Header -->
        <div class="bg-gradient-to-r from-slate-800 via-slate-900 to-slate-800 px-6 py-4">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-white">Daftar Semua Pengaduan</h3>
                <span class="bg-green-500/20 text-green-300 px-3 py-1 rounded-full text-sm font-medium border border-green-400/30">
                    {{ $pengaduans->total() }} total pengaduan
                </span>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Pengaduan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach($pengaduans as $pengaduan)
                    <tr class="pengaduan-table-row status-{{ $pengaduan->status }} hover:bg-slate-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-800">
                            #{{ $pengaduan->id }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="max-w-xs">
                                <div class="font-semibold text-slate-900 text-sm">{{ Str::limit($pengaduan->judul, 60) }}</div>
                                <div class="text-xs text-slate-500 mt-1">{{ Str::limit($pengaduan->deskripsi, 80) }}</div>
                                <div class="text-xs text-slate-400 mt-1">
                                    <i class="fas fa-map-marker-alt mr-1"></i>{{ $pengaduan->lokasi }}
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-500 to-cyan-400 flex items-center justify-center text-white text-xs font-bold mr-2">
                                    {{ strtoupper(substr($pengaduan->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <span>{{ $pengaduan->user->name ?? '—' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                                {{ ucfirst($pengaduan->kategori) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-xs font-medium 
                                {{ $pengaduan->status == 'menunggu' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : '' }}
                                {{ $pengaduan->status == 'diproses' ? 'bg-blue-100 text-blue-800 border border-blue-200' : '' }}
                                {{ $pengaduan->status == 'selesai' ? 'bg-green-100 text-green-800 border border-green-200' : '' }}
                                {{ $pengaduan->status == 'ditolak' ? 'bg-red-100 text-red-800 border border-red-200' : '' }}">
                                {{ ucfirst($pengaduan->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            <div class="text-xs">
                                <div>{{ $pengaduan->created_at->format('d M Y') }}</div>
                                <div class="text-slate-400">{{ $pengaduan->created_at->format('H:i') }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                            <!-- View Button -->
                            <a href="{{ route('admin.pengaduan.show', $pengaduan) }}" 
                               class="inline-flex items-center px-3 py-2 bg-blue-500 text-white text-sm font-medium rounded-lg hover:bg-blue-600 transition-colors duration-200">
                                <i class="fas fa-eye mr-2 text-xs"></i>
                                Lihat
                            </a>

                         

                            <!-- Delete Button -->
                            <form action="{{ route('admin.pengaduan.destroy', $pengaduan) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Yakin ingin menghapus pengaduan ini?')"
                                        class="inline-flex items-center px-3 py-2 bg-red-500 text-white text-sm font-medium rounded-lg hover:bg-red-600 transition-colors duration-200">
                                    <i class="fas fa-trash mr-2 text-xs"></i>
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pengaduans->hasPages())
        <div class="bg-slate-50 px-6 py-4 border-t border-slate-200">
            {{ $pengaduans->links() }}
        </div>
        @endif
    </div>

    <!-- Empty State -->
    @if($pengaduans->count() == 0)
    <div class="text-center py-12">
        <div class="w-24 h-24 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-inbox text-slate-400 text-3xl"></i>
        </div>
        <h3 class="text-2xl font-semibold text-slate-900 mb-3">Tidak Ada Pengaduan Ditemukan</h3>
        <p class="text-slate-600 max-w-md mx-auto mb-8">
            @if(request('q') || request('status') || request('kategori'))
                Coba ubah pencarian atau filter Anda.
            @else
                Belum ada pengaduan yang masuk.
            @endif
        </p>
        @if(request('q') || request('status') || request('kategori'))
        <a href="{{ route('admin.pengaduan.index') }}" 
           class="inline-flex items-center space-x-2 px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition-colors duration-200">
            <i class="fas fa-refresh"></i>
            <span>Reset Pencarian</span>
        </a>
        @endif
    </div>
    @endif
</div>
@endsection