@extends('layouts.admin', [
    'active' => 'admin-dashboard',
    'page-title' => 'Admin Dashboard',
    'page-description' => 'Overview sistem pengaduan masyarakat'
])

@section('title', 'Admin Dashboard - SIPMAS')
@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-800">Admin Dashboard</h1>
            <p class="text-slate-600 mt-2">Overview sistem pengaduan masyarakat</p>
        </div>

        <!-- Statistics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
            <!-- Total Pengaduan -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Total Pengaduan</p>
                        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $total_pengaduan }}</p>
                    </div>
                    <div class="bg-blue-500/10 p-3 rounded-lg">
                        <i class="fas fa-clipboard-list text-blue-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Menunggu -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Menunggu</p>
                        <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $pengaduan_menunggu }}</p>
                    </div>
                    <div class="bg-yellow-500/10 p-3 rounded-lg">
                        <i class="fas fa-clock text-yellow-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Diproses -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Diproses</p>
                        <p class="text-2xl font-bold text-blue-600 mt-1">{{ $pengaduan_diproses }}</p>
                    </div>
                    <div class="bg-blue-500/10 p-3 rounded-lg">
                        <i class="fas fa-cog text-blue-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Selesai -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Selesai</p>
                        <p class="text-2xl font-bold text-green-600 mt-1">{{ $pengaduan_selesai }}</p>
                    </div>
                    <div class="bg-green-500/10 p-3 rounded-lg">
                        <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Users -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Total Users</p>
                        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $total_users }}</p>
                    </div>
                    <div class="bg-purple-500/10 p-3 rounded-lg">
                        <i class="fas fa-users text-purple-500 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Active Institutions -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Active Institutions</p>
                        <p class="text-2xl font-bold text-slate-800 mt-1">{{ $active_institutions }}</p>
                    </div>
                    <div class="bg-cyan-500/10 p-3 rounded-lg">
                        <i class="fas fa-building text-cyan-500 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Pengaduan Section -->
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden mb-8">
            <!-- Section Header -->
            <div class="bg-gradient-to-r from-slate-800 via-slate-900 to-slate-800 px-6 py-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white">Pengaduan Terbaru</h3>
                    <span class="bg-blue-500/20 text-blue-300 px-3 py-1 rounded-full text-sm font-medium border border-blue-400/30">
                        {{ $recent_pengaduan->total() }} total items
                    </span>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($recent_pengaduan as $p)
                        <tr class="hover:bg-slate-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-800">
                                {{ $p->id }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700">
                                <div class="max-w-xs" title="{{ $p->judul }}">
                                    <div class="font-medium text-slate-900">{{ Str::limit($p->judul, 50) }}</div>
                                    <div class="text-xs text-slate-500 mt-1">{{ Str::limit($p->deskripsi, 70) }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700">
                                {{ $p->user->name ?? '—' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-xs font-medium 
                                    {{ $p->status == 'menunggu' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : '' }}
                                    {{ $p->status == 'diproses' ? 'bg-blue-100 text-blue-800 border border-blue-200' : '' }}
                                    {{ $p->status == 'selesai' ? 'bg-green-100 text-green-800 border border-green-200' : '' }}
                                    {{ $p->status == 'ditolak' ? 'bg-red-100 text-red-800 border border-red-200' : '' }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                {{ $p->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <a href="{{ route('admin.pengaduan.show', $p) }}" 
                                   class="inline-flex items-center px-3 py-2 bg-gradient-to-r from-blue-500 to-cyan-400 text-white text-sm font-medium rounded-lg hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-blue-500/25">
                                    Lihat
                                    <i class="fas fa-arrow-right ml-2 text-xs"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <i class="fas fa-inbox text-slate-300 text-4xl mb-4"></i>
                                <p class="text-slate-500 text-lg">Belum ada pengaduan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($recent_pengaduan->hasPages())
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200">
                <div class="flex items-center justify-between">
                    <!-- Showing info -->
                    <div class="text-sm text-slate-600">
                        Menampilkan 
                        <span class="font-semibold">{{ $recent_pengaduan->firstItem() ?? 0 }}</span>
                        - 
                        <span class="font-semibold">{{ $recent_pengaduan->lastItem() ?? 0 }}</span>
                        dari 
                        <span class="font-semibold">{{ $recent_pengaduan->total() }}</span>
                        hasil
                    </div>

                    <!-- Pagination Links -->
                    <div class="flex items-center space-x-1">
                        <!-- Previous Page Link -->
                        @if($recent_pengaduan->onFirstPage())
                            <span class="px-3 py-2 text-slate-400 border border-slate-300 rounded-lg cursor-not-allowed">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </span>
                        @else
                            <a href="{{ $recent_pengaduan->previousPageUrl() }}" 
                               class="px-3 py-2 text-slate-700 border border-slate-300 rounded-lg hover:bg-white hover:shadow-sm transition-all duration-200">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </a>
                        @endif

                        <!-- Page Numbers -->
                        @foreach($recent_pengaduan->getUrlRange(1, $recent_pengaduan->lastPage()) as $page => $url)
                            @if($page == $recent_pengaduan->currentPage())
                                <span class="px-3 py-2 bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-medium rounded-lg shadow-sm">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" 
                                   class="px-3 py-2 text-slate-700 border border-slate-300 rounded-lg hover:bg-white hover:shadow-sm transition-all duration-200">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        <!-- Next Page Link -->
                        @if($recent_pengaduan->hasMorePages())
                            <a href="{{ $recent_pengaduan->nextPageUrl() }}" 
                               class="px-3 py-2 text-slate-700 border border-slate-300 rounded-lg hover:bg-white hover:shadow-sm transition-all duration-200">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </a>
                        @else
                            <span class="px-3 py-2 text-slate-400 border border-slate-300 rounded-lg cursor-not-allowed">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Users Section -->
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
            <!-- Section Header -->
            <div class="bg-gradient-to-r from-slate-800 via-slate-900 to-slate-800 px-6 py-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white">Daftar Semua User</h3>
                    <span class="bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full text-sm font-medium border border-purple-400/30">
                        {{ $all_users->total() }} total users
                    </span>
                </div>
            </div>

            <!-- Users Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($all_users as $index => $user)
                        <tr class="hover:bg-slate-50 transition-colors duration-200 cursor-pointer" onclick="toggleDetails('user-{{ $user->id }}')">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-800">
                                {{ ($all_users->currentPage() - 1) * $all_users->perPage() + $index + 1 }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0">
                                        <img class="h-10 w-10 rounded-full object-cover border border-slate-200" 
                                             src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&color=7C3AED&background=EDE9FE' }}" 
                                             alt="{{ $user->name }}">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-slate-900">{{ $user->name }}</div>
                                        <div class="text-xs text-slate-500">ID: {{ $user->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700">
                                {{ $user->email }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-medium rounded-full 
                                    {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-800 border border-purple-200' : 'bg-blue-100 text-blue-800 border border-blue-200' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700">
                                {{ $user->phone ?? '—' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-medium rounded-full 
                                    {{ $user->email_verified_at ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-yellow-100 text-yellow-800 border border-yellow-200' }}">
                                    {{ $user->email_verified_at ? 'Verified' : 'Pending' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                {{-- Verify button --}}
                                @if(!$user->email_verified_at)
                                    <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="px-3 py-1 bg-green-500 text-white text-xs rounded-lg hover:bg-green-600 transition-colors">
                                            Verify
                                        </button>
                                    </form>
                                @endif

                               {{-- Delete button --}}
@if($user->role !== 'admin' || $all_users->where('role', 'admin')->count() > 1)
<form action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="inline">
    @csrf
    @method('DELETE')
    <button type="submit" 
            onclick="event.stopPropagation(); return confirm('Yakin ingin menghapus user {{ $user->name }}?')"
            class="px-3 py-1 bg-red-500 text-white text-xs rounded-lg hover:bg-red-600 transition-colors">
        Hapus
    </button>
</form>
@endif


                                {{-- Detail button --}}
                                <button onclick="event.stopPropagation(); toggleDetails('user-{{ $user->id }}')" 
                                        class="inline-flex items-center px-3 py-2 bg-gradient-to-r from-purple-500 to-indigo-400 text-white text-sm font-medium rounded-lg hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-purple-500/25 ml-1">
                                    Detail
                                    <i class="fas fa-chevron-down ml-2 text-xs"></i>
                                </button>
                            </td>

                        </tr>
                        <!-- Expanded Details Row -->
                        <tr id="user-{{ $user->id }}" class="hidden bg-slate-50/50">
                            <td colspan="7" class="px-6 py-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                    <!-- Personal Info -->
                                    <div class="bg-white rounded-lg p-4 shadow-sm border border-slate-200">
                                        <h4 class="text-sm font-semibold text-slate-700 mb-3 flex items-center">
                                            <i class="fas fa-user-circle text-purple-500 mr-2"></i>
                                            Informasi Pribadi
                                        </h4>
                                        <div class="space-y-2 text-sm">
                                            <div class="flex justify-between">
                                                <span class="text-slate-600">Nama Lengkap:</span>
                                                <span class="font-medium text-slate-800">{{ $user->name }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-slate-600">Email:</span>
                                                <span class="font-medium text-slate-800">{{ $user->email }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-slate-600">Telepon:</span>
                                                <span class="font-medium text-slate-800">{{ $user->phone ?? '—' }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Account Info -->
                                    <div class="bg-white rounded-lg p-4 shadow-sm border border-slate-200">
                                        <h4 class="text-sm font-semibold text-slate-700 mb-3 flex items-center">
                                            <i class="fas fa-shield-alt text-blue-500 mr-2"></i>
                                            Informasi Akun
                                        </h4>
                                        <div class="space-y-2 text-sm">
                                            <div class="flex justify-between">
                                                <span class="text-slate-600">Role:</span>
                                                <span class="font-medium text-slate-800 capitalize">{{ $user->role }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-slate-600">Status:</span>
                                                <span class="font-medium {{ $user->email_verified_at ? 'text-green-600' : 'text-yellow-600' }}">
                                                    {{ $user->email_verified_at ? 'Terverifikasi' : 'Menunggu Verifikasi' }}
                                                </span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-slate-600">Bergabung:</span>
                                                <span class="font-medium text-slate-800">{{ $user->created_at->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Additional Info -->
                                    <div class="bg-white rounded-lg p-4 shadow-sm border border-slate-200">
                                        <h4 class="text-sm font-semibold text-slate-700 mb-3 flex items-center">
                                            <i class="fas fa-info-circle text-cyan-500 mr-2"></i>
                                            Informasi Tambahan
                                        </h4>
                                        <div class="space-y-2 text-sm">
                                            <div class="flex justify-between">
                                                <span class="text-slate-600">Alamat:</span>
                                                <span class="font-medium text-slate-800 text-right">{{ $user->address ?? '—' }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-slate-600">Terakhir Update:</span>
                                                <span class="font-medium text-slate-800">{{ $user->updated_at->format('d M Y H:i') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Users Pagination -->
            @if($all_users->hasPages())
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200">
                <div class="flex items-center justify-between">
                    <!-- Showing info -->
                    <div class="text-sm text-slate-600">
                        Menampilkan 
                        <span class="font-semibold">{{ $all_users->firstItem() ?? 0 }}</span>
                        - 
                        <span class="font-semibold">{{ $all_users->lastItem() ?? 0 }}</span>
                        dari 
                        <span class="font-semibold">{{ $all_users->total() }}</span>
                        users
                    </div>

                    <!-- Pagination Links -->
                    <div class="flex items-center space-x-1">
                        <!-- Previous Page Link -->
                        @if($all_users->onFirstPage())
                            <span class="px-3 py-2 text-slate-400 border border-slate-300 rounded-lg cursor-not-allowed">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </span>
                        @else
                            <a href="{{ $all_users->previousPageUrl() }}" 
                               class="px-3 py-2 text-slate-700 border border-slate-300 rounded-lg hover:bg-white hover:shadow-sm transition-all duration-200">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </a>
                        @endif

                        <!-- Page Numbers -->
                        @foreach($all_users->getUrlRange(1, $all_users->lastPage()) as $page => $url)
                            @if($page == $all_users->currentPage())
                                <span class="px-3 py-2 bg-gradient-to-r from-purple-500 to-indigo-400 text-white font-medium rounded-lg shadow-sm">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" 
                                   class="px-3 py-2 text-slate-700 border border-slate-300 rounded-lg hover:bg-white hover:shadow-sm transition-all duration-200">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        <!-- Next Page Link -->
                        @if($all_users->hasMorePages())
                            <a href="{{ $all_users->nextPageUrl() }}" 
                               class="px-3 py-2 text-slate-700 border border-slate-300 rounded-lg hover:bg-white hover:shadow-sm transition-all duration-200">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </a>
                        @else
                            <span class="px-3 py-2 text-slate-400 border border-slate-300 rounded-lg cursor-not-allowed">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function toggleDetails(id) {
    const row = document.getElementById(id);
    if (row.classList.contains('hidden')) {
        row.classList.remove('hidden');
    } else {
        row.classList.add('hidden');
    }
}
</script>

<style>
.hidden {
    display: none;
}

tr {
    transition: all 0.3s ease;
}

/* Smooth animation for the expanded row */
tr[id^="user-"] {
    transition: all 0.3s ease-in-out;
}
</style>
@endsection