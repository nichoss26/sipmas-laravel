@extends('layouts.institution')

@section('title', 'Pengaduan')
@section('subtitle', 'Kelola semua pengaduan untuk ' . ($institution->nama ?? 'institusi'))

@section('actions')
<div class="flex items-center space-x-2">
    <!-- Filter Toggle -->
    <button @click="showFilters = !showFilters" 
            x-data="{ showFilters: false }"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 
                   hover:bg-gray-50 inline-flex items-center">
        <i class="fas fa-filter mr-2"></i> Filter
    </button>
    
    <!-- Export Button -->
    <a href="{{ route('institution.export') }}" 
       class="px-3 py-2 border border-green-300 bg-green-50 text-green-700 rounded-lg text-sm 
              font-medium hover:bg-green-100 inline-flex items-center">
        <i class="fas fa-file-export mr-2"></i> Export
    </a>
</div>
@endsection

@section('content')
<div x-data="pengaduanFilters()" class="space-y-6">
    <!-- Filter Section -->
    <div x-show="showFilters" x-cloak 
         class="bg-white rounded-xl shadow border border-gray-200 p-6 transition-all duration-300">
        <div class="flex items-center justify-between mb-4">
            <h4 class="font-medium text-gray-900">Filter Pengaduan</h4>
            <button @click="clearFilters()" type="button" 
                    class="text-sm text-gray-500 hover:text-gray-700">
                <i class="fas fa-times mr-1"></i> Hapus Filter
            </button>
        </div>
        
        <form method="GET" action="{{ route('institution.pengaduan.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm 
                        focus:ring-blue-500 focus:border-blue-500">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                
                <!-- Kategori Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="kategori" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm 
                        focus:ring-blue-500 focus:border-blue-500">
                        <option value="all" {{ request('kategori') == 'all' ? 'selected' : '' }}>Semua Kategori</option>
                        <option value="infrastruktur" {{ request('kategori') == 'infrastruktur' ? 'selected' : '' }}>Infrastruktur</option>
                        <option value="lingkungan" {{ request('kategori') == 'lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                        <option value="keamanan" {{ request('kategori') == 'keamanan' ? 'selected' : '' }}>Keamanan</option>
                        <option value="kesehatan" {{ request('kategori') == 'kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                        <option value="lainnya" {{ request('kategori') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>
                
                <!-- Tanggal Mulai -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm 
                                  focus:ring-blue-500 focus:border-blue-500" 
                           value="{{ request('start_date') }}">
                </div>
                
                <!-- Tanggal Akhir -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm 
                                  focus:ring-blue-500 focus:border-blue-500" 
                           value="{{ request('end_date') }}">
                </div>
            </div>
            
            <!-- Sort Options -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-gray-200">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutkan Berdasarkan</label>
                    <select name="sort_by" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm 
                        focus:ring-blue-500 focus:border-blue-500">
                        <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Tanggal Dibuat</option>
                        <option value="updated_at" {{ request('sort_by') == 'updated_at' ? 'selected' : '' }}>Tanggal Diperbarui</option>
                        <option value="judul" {{ request('sort_by') == 'judul' ? 'selected' : '' }}>Judul</option>
                        <option value="status" {{ request('sort_by') == 'status' ? 'selected' : '' }}>Status</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                    <select name="sort_order" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm 
                        focus:ring-blue-500 focus:border-blue-500">
                        <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Terbaru ke Terlama</option>
                        <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Terlama ke Terbaru</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Items per Halaman</label>
                    <select name="per_page" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm 
                        focus:ring-blue-500 focus:border-blue-500">
                        <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10 per halaman</option>
                        <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25 per halaman</option>
                        <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50 per halaman</option>
                        <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100 per halaman</option>
                    </select>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                <button type="button" onclick="clearFilters()" 
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium 
                               text-gray-700 hover:bg-gray-50">
                    Reset
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium 
                               hover:bg-blue-700">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-xl shadow border border-gray-200 p-4">
        <form method="GET" action="{{ route('institution.pengaduan.index') }}" class="flex space-x-2">
            <div class="flex-1 relative">
                <input type="text" name="search" 
                       value="{{ request('search') }}"
                       placeholder="Cari berdasarkan judul, deskripsi, lokasi, atau nama pengadu..." 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 pl-10 text-sm 
                              focus:ring-blue-500 focus:border-blue-500">
                <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            <button type="submit" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium 
                           hover:bg-blue-700">
                Cari
            </button>
        </form>
    </div>

    <!-- Stats Summary -->
    @php
        // Hitung statistik untuk halaman ini
        $totalCount = \App\Models\Pengaduan::where('institution_id', $institution->id)->count();
        $menungguCount = \App\Models\Pengaduan::where('institution_id', $institution->id)
            ->where('status', 'menunggu')
            ->count();
        $selesaiCount = \App\Models\Pengaduan::where('institution_id', $institution->id)
            ->where('status', 'selesai')
            ->count();
        $diprosesCount = \App\Models\Pengaduan::where('institution_id', $institution->id)
            ->where('status', 'diproses')
            ->count();
    @endphp
    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl p-5 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium">Total Pengaduan</p>
                    <p class="text-2xl font-bold mt-1">{{ $totalCount }}</p>
                </div>
                <i class="fas fa-inbox text-2xl opacity-80"></i>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-xl p-5 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium">Menunggu</p>
                    <p class="text-2xl font-bold mt-1">{{ $menungguCount }}</p>
                </div>
                <i class="fas fa-clock text-2xl opacity-80"></i>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl p-5 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium">Selesai</p>
                    <p class="text-2xl font-bold mt-1">{{ $selesaiCount }}</p>
                </div>
                <i class="fas fa-check-circle text-2xl opacity-80"></i>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl p-5 shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium">Dalam Proses</p>
                    <p class="text-2xl font-bold mt-1">{{ $diprosesCount }}</p>
                </div>
                <i class="fas fa-sync-alt text-2xl opacity-80"></i>
            </div>
        </div>
    </div>

    <!-- Pengaduan Table -->
    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
        <!-- Table Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-bold text-gray-900">Daftar Pengaduan</h3>
            <div class="text-sm text-gray-600">
                Menampilkan {{ $pengaduan->firstItem() ?? 0 }}-{{ $pengaduan->lastItem() ?? 0 }} dari {{ $pengaduan->total() }} pengaduan
            </div>
        </div>
        
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            ID / Tanggal
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Pengaduan
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Pengadu
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pengaduan as $item)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">#{{ $item->id }}</div>
                            <div class="text-xs text-gray-500">
                                {{ $item->created_at->format('d/m/Y H:i') }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <div class="font-medium text-gray-900 mb-1">{{ $item->judul }}</div>
                                <div class="text-sm text-gray-600 mb-2 truncate-2-lines max-w-md">
                                    {{ Str::limit($item->deskripsi, 100) }}
                                </div>
                                <div class="flex items-center space-x-2 text-xs">
                                    <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded">
                                        {{ ucfirst($item->kategori) }}
                                    </span>
                                    <span class="text-gray-500">
                                        <i class="fas fa-map-marker-alt mr-1"></i> {{ $item->lokasi }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-8 w-8 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-user text-gray-600 text-sm"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $item->user->name }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $item->user->email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                {{ $item->status == 'menunggu' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : 
                                   ($item->status == 'diproses' ? 'bg-blue-100 text-blue-800 border border-blue-200' : 
                                   ($item->status == 'selesai' ? 'bg-green-100 text-green-800 border border-green-200' : 
                                   ($item->status == 'ditolak' ? 'bg-red-100 text-red-800 border border-red-200' : 
                                   'bg-gray-100 text-gray-800 border border-gray-200'))) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                            @if($item->ditanggapi_pada)
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $item->ditanggapi_pada->format('d/m/Y') }}
                            </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('institution.pengaduan.show', $item->id) }}" 
                                   class="text-blue-600 hover:text-blue-900" 
                                   title="Lihat detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($item->status == 'menunggu')
                                <form method="POST" action="{{ route('institution.pengaduan.update-status', $item->id) }}" 
                                      class="inline" onsubmit="return confirm('Tandai sebagai diproses?')">
                                    @csrf
                                    <input type="hidden" name="status" value="diproses">
                                    <button type="submit" class="text-green-600 hover:text-green-900" 
                                            title="Tandai diproses">
                                        <i class="fas fa-play-circle"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="h-16 w-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fas fa-inbox text-gray-400 text-2xl"></i>
                                </div>
                                <h4 class="text-lg font-medium text-gray-900 mb-2">Belum ada pengaduan</h4>
                                <p class="text-gray-600 mb-4">Tidak ada pengaduan yang sesuai dengan filter Anda.</p>
                                @if(request()->hasAny(['status', 'search', 'kategori']))
                                <a href="{{ route('institution.pengaduan.index') }}" 
                                   class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                                    Tampilkan semua pengaduan
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($pengaduan->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $pengaduan->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<script>
function pengaduanFilters() {
    return {
        showFilters: {{ request()->hasAny(['status', 'kategori', 'start_date', 'end_date', 'sort_by']) ? 'true' : 'false' }},
        filters: {
            status: '{{ request('status', 'all') }}',
            kategori: '{{ request('kategori', 'all') }}',
            start_date: '{{ request('start_date') }}',
            end_date: '{{ request('end_date') }}',
            sort_by: '{{ request('sort_by', 'created_at') }}',
            sort_order: '{{ request('sort_order', 'desc') }}',
            per_page: '{{ request('per_page', '10') }}'
        },
        clearFilters() {
            window.location.href = '{{ route('institution.pengaduan.index') }}';
        }
    };
}

function clearFilters() {
    window.location.href = '{{ route('institution.pengaduan.index') }}';
}
</script>

<style>
.truncate-2-lines {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.pagination {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
}

.pagination li {
    margin: 0 2px;
}

.pagination li a,
.pagination li span {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 14px;
}

.pagination li.active span {
    background-color: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.pagination li a {
    color: #6b7280;
    border: 1px solid #d1d5db;
    text-decoration: none;
}

.pagination li a:hover {
    background-color: #f3f4f6;
    border-color: #9ca3af;
}

.pagination li.disabled span {
    color: #9ca3af;
    cursor: not-allowed;
}
</style>
@endsection