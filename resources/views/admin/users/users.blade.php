@extends('layouts.app', ['active' => 'admin-users'])

@section('title', 'Kelola Users - Admin SIPMAS')

@section('styles')
<style>
    .user-table-row {
        transition: all 0.3s ease;
    }
    .user-table-row:hover {
        background-color: #f8fafc;
        transform: translateY(-1px);
    }
    .details-row {
        transition: all 0.3s ease;
    }
    .active-user {
        border-left: 4px solid #10b981;
    }
    .inactive-user {
        border-left: 4px solid #ef4444;
    }
</style>
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50/30 py-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-slate-800 to-blue-900 text-white py-16 mb-8">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 text-blue-200 mb-4">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2 text-blue-200 hover:text-white transition-colors">
                            <i class="fas fa-arrow-left"></i>
                            <span class="text-sm font-medium">Kembali ke Dashboard</span>
                        </a>
                        <span class="text-blue-300">•</span>
                        <span class="px-3 py-1 bg-white/10 rounded-full text-sm">Admin Panel</span>
                    </div>
                    
                    <h1 class="text-3xl md:text-4xl font-bold mb-4 text-white">
                        Kelola Pengguna
                    </h1>
                    <p class="text-xl text-blue-200 max-w-3xl">
                        Kelola semua user yang terdaftar di sistem SIPMAS
                    </p>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-4 mt-6 lg:mt-0 lg:ml-8">
                    <div class="text-center p-4 bg-white/10 rounded-xl backdrop-blur-sm">
                        <div class="text-2xl font-bold text-white">{{ $users->total() }}</div>
                        <div class="text-blue-200 text-sm">Total Users</div>
                    </div>
                    <div class="text-center p-4 bg-white/10 rounded-xl backdrop-blur-sm">
                        <div class="text-2xl font-bold text-white">{{ $users->where('email_verified_at', '!=', null)->count() }}</div>
                        <div class="text-green-400 text-sm">Terverifikasi</div>
                    </div>
                    <div class="text-center p-4 bg-white/10 rounded-xl backdrop-blur-sm">
                        <div class="text-2xl font-bold text-white">{{ $users->where('role', 'admin')->count() }}</div>
                        <div class="text-purple-400 text-sm">Admin</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6">
        <!-- Search and Filters -->
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <!-- Search Form -->
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex-1">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-slate-400"></i>
                        </div>
                        <input type="text" 
                               name="q" 
                               value="{{ request('q') }}"
                               placeholder="Cari user berdasarkan nama atau email..."
                               class="block w-full pl-10 pr-3 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                    </div>
                </form>

                <!-- Filter Buttons -->
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.users.index') }}" 
                       class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                              {{ !request('role') ? 'bg-blue-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Semua
                    </a>
                    <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" 
                       class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                              {{ request('role') == 'admin' ? 'bg-purple-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Admin
                    </a>
                    <a href="{{ route('admin.users.index', ['role' => 'user']) }}" 
                       class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                              {{ request('role') == 'user' ? 'bg-green-500 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        User
                    </a>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
            <!-- Section Header -->
            <div class="bg-gradient-to-r from-slate-800 via-slate-900 to-slate-800 px-6 py-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-white">Daftar Semua User</h3>
                    <span class="bg-purple-500/20 text-purple-300 px-3 py-1 rounded-full text-sm font-medium border border-purple-400/30">
                        {{ $users->total() }} total users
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
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($users as $index => $user)
                        <tr class="user-table-row {{ $user->is_active ? 'active-user' : 'inactive-user' }} cursor-pointer" 
                            onclick="toggleDetails('user-{{ $user->id }}')">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-800">
                                {{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                <!-- Verify button -->
                                @if(!$user->email_verified_at)
                                    <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                onclick="event.stopPropagation();"
                                                class="px-3 py-1 bg-green-500 text-white text-xs rounded-lg hover:bg-green-600 transition-colors">
                                            Verify
                                        </button>
                                    </form>
                                @endif

                                <!-- Toggle Active Status -->
                                <form action="{{ route('admin.users.toggle-active', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            onclick="event.stopPropagation();"
                                            class="px-3 py-1 {{ $user->is_active ? 'bg-orange-500 hover:bg-orange-600' : 'bg-blue-500 hover:bg-blue-600' }} text-white text-xs rounded-lg transition-colors">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <!-- Delete button -->
                                @if($user->role !== 'admin' || $users->where('role', 'admin')->count() > 1)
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

                                <!-- Detail button -->
                                <button onclick="event.stopPropagation(); toggleDetails('user-{{ $user->id }}')" 
                                        class="inline-flex items-center px-3 py-2 bg-gradient-to-r from-purple-500 to-indigo-400 text-white text-sm font-medium rounded-lg hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-purple-500/25">
                                    Detail
                                    <i class="fas fa-chevron-down ml-2 text-xs"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Expanded Details Row -->
                        <tr id="user-{{ $user->id }}" class="details-row hidden bg-slate-50/50">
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

            <!-- Pagination -->
            @if($users->hasPages())
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200">
                {{ $users->links() }}
            </div>
            @endif
        </div>

        <!-- Empty State -->
        @if($users->count() == 0)
        <div class="text-center py-12">
            <div class="w-24 h-24 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-users text-slate-400 text-3xl"></i>
            </div>
            <h3 class="text-2xl font-semibold text-slate-900 mb-3">Tidak Ada User Ditemukan</h3>
            <p class="text-slate-600 max-w-md mx-auto mb-8">
                @if(request('q') || request('role'))
                    Coba ubah pencarian atau filter Anda.
                @else
                    Belum ada user yang terdaftar di sistem.
                @endif
            </p>
            @if(request('q') || request('role'))
            <a href="{{ route('admin.users.index') }}" 
               class="inline-flex items-center space-x-2 px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition-colors duration-200">
                <i class="fas fa-refresh"></i>
                <span>Reset Pencarian</span>
            </a>
            @endif
        </div>
        @endif
    </div>
</div>

<script>
function toggleDetails(userId) {
    const element = document.getElementById(userId);
    if (element) {
        element.classList.toggle('hidden');
    }
}

// Close details when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('.user-table-row') && !event.target.closest('.details-row')) {
        document.querySelectorAll('.details-row').forEach(row => {
            row.classList.add('hidden');
        });
    }
});
</script>
@endsection