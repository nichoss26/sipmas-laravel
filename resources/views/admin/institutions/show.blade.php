@extends('layouts.admin', [
    'active' => 'admin-institutions',
    'page-title' => 'Detail Institusi',
    'page-description' => 'Kelola detail dan akun admin institusi'
])

@section('title', 'Detail Institusi - Admin SIPMAS')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center space-x-4">
                @if($institution->logo)
                <div class="w-16 h-16 bg-slate-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <img src="{{ asset('storage/' . $institution->logo) }}" 
                         alt="{{ $institution->nama }}" 
                         class="w-12 h-12 object-contain">
                </div>
                @else
                <div class="w-16 h-16 bg-slate-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-building text-slate-400 text-2xl"></i>
                </div>
                @endif
                <div>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $institution->nama }}</h3>
                    <div class="flex items-center space-x-2 mt-1">
                        <span class="px-3 py-1 text-sm font-medium rounded-full 
                            {{ $institution->jenis == 'kementerian' ? 'bg-blue-100 text-blue-800 border border-blue-200' : '' }}
                            {{ $institution->jenis == 'lembaga' ? 'bg-purple-100 text-purple-800 border border-purple-200' : '' }}
                            {{ $institution->jenis == 'pemkab' ? 'bg-green-100 text-green-800 border border-green-200' : '' }}
                            {{ $institution->jenis == 'pemprov' ? 'bg-orange-100 text-orange-800 border border-orange-200' : '' }}">
                            @if($institution->jenis == 'kementerian') Kementerian
                            @elseif($institution->jenis == 'lembaga') Lembaga
                            @elseif($institution->jenis == 'pemkab') Pemkab
                            @elseif($institution->jenis == 'pemprov') Pemprov
                            @endif
                        </span>
                        <span class="px-3 py-1 text-sm font-medium rounded-full 
                            {{ $institution->is_active ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200' }}">
                            {{ $institution->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.institutions.index') }}" 
                   class="inline-flex items-center space-x-2 px-4 py-2 bg-slate-100 text-slate-700 rounded-lg font-medium hover:bg-slate-200 transition-colors duration-200">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Daftar</span>
                </a>
                <a href="{{ route('admin.institutions.edit', $institution) }}" 
                   class="inline-flex items-center space-x-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-lg font-medium hover:bg-blue-200 transition-colors duration-200">
                    <i class="fas fa-edit"></i>
                    <span>Edit Institusi</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Display Credentials Alert -->
    @if(session('admin_credentials'))
        @php $creds = session('admin_credentials'); @endphp
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-lg">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-key text-yellow-400 text-xl"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">
                        ✅ Informasi Login Admin
                    </h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <div class="space-y-2">
                            <p><span class="font-medium">Email:</span> <code class="bg-yellow-100 px-2 py-1 rounded">{{ $creds['email'] }}</code></p>
                            <p><span class="font-medium">Password:</span> <code class="bg-yellow-100 px-2 py-1 rounded">{{ $creds['password'] }}</code></p>
                            <p><span class="font-medium">Role:</span> {{ $creds['institution'] }}</p>
                            <p class="text-xs mt-2"><i class="fas fa-exclamation-triangle"></i> Simpan informasi ini! Password hanya ditampilkan sekali.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Institution Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 text-center">
                    <div class="text-3xl font-bold text-slate-800">{{ $institution->response_count }}</div>
                    <div class="text-sm text-slate-600 mt-1">Respon Total</div>
                    <div class="mt-2">
                        <i class="fas fa-reply text-blue-500"></i>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 text-center">
                    <div class="text-3xl font-bold text-slate-800">{{ $institution->active_monthly }}</div>
                    <div class="text-sm text-slate-600 mt-1">Aktif Bulanan</div>
                    <div class="mt-2">
                        <i class="fas fa-chart-line text-green-500"></i>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 text-center">
                    <div class="text-3xl font-bold text-slate-800">{{ $institution->total_instances }}</div>
                    <div class="text-sm text-slate-600 mt-1">Total Instansi</div>
                    <div class="mt-2">
                        <i class="fas fa-building text-purple-500"></i>
                    </div>
                </div>
            </div>

            <!-- Admin Account Section -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h4 class="text-lg font-bold text-slate-800">Akun Admin Institusi</h4>
                        <p class="text-slate-600 text-sm mt-1">Kelola akun administrator untuk {{ $institution->nama }}</p>
                    </div>
                </div>

                @if($hasAdmin && $adminUser)
                <div class="border border-slate-200 rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h5 class="font-bold text-slate-800">Akun Admin Tersedia</h5>
                            <p class="text-slate-600 text-sm">Akun sudah dibuat untuk institusi ini</p>
                        </div>
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                            <i class="fas fa-check-circle mr-1"></i> Sudah ada
                        </span>
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-500 mb-1">Nama Admin</label>
                            <p class="text-slate-800">{{ $adminUser->name }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-500 mb-1">Email</label>
                            <p class="text-slate-800">{{ $adminUser->email }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-500 mb-1">Role</label>
                            <p class="text-slate-800">{{ $adminUser->role }}</p>
                        </div>
                        
                        <div class="flex items-center space-x-3 pt-4">
                            <!-- Reset Password -->
                            <form action="{{ route('admin.institutions.reset-admin-password', $institution) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        onclick="return confirm('Reset password admin? Password baru akan ditampilkan.')"
                                        class="inline-flex items-center space-x-2 px-4 py-2 bg-yellow-100 text-yellow-700 rounded-lg font-medium hover:bg-yellow-200 transition-colors duration-200">
                                    <i class="fas fa-key"></i>
                                    <span>Reset Password</span>
                                </button>
                            </form>
                            
                            <!-- Delete Admin -->
                            <form action="{{ route('admin.institutions.delete-admin-account', $institution) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Yakin ingin menghapus akun admin ini?')"
                                        class="inline-flex items-center space-x-2 px-4 py-2 bg-red-100 text-red-700 rounded-lg font-medium hover:bg-red-200 transition-colors duration-200">
                                    <i class="fas fa-trash"></i>
                                    <span>Hapus Akun</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                <div class="border border-slate-200 rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h5 class="font-bold text-slate-800">Belum Ada Akun Admin</h5>
                            <p class="text-slate-600 text-sm">Buat akun administrator untuk institusi ini</p>
                        </div>
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-medium rounded-full">
                            <i class="fas fa-exclamation-circle mr-1"></i> Belum ada
                        </span>
                    </div>
                    
                    <p class="text-slate-600 mb-6">
                        Institusi ini belum memiliki akun administrator. 
                        Buat akun untuk memberikan akses login kepada admin {{ $institution->nama }}.
                    </p>
                    
                    <form action="{{ route('admin.institutions.create-admin', $institution) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-400 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300">
                            <i class="fas fa-user-plus"></i>
                            <span>Buat Akun Admin {{ $institution->nama }}</span>
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Side Info -->
        <div class="space-y-6">
            <!-- Institution Info -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
                <h4 class="text-lg font-bold text-slate-800 mb-4">Informasi Institusi</h4>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-500">Jenis Institusi</label>
                        <p class="text-slate-800 font-medium">
                            @if($institution->jenis == 'kementerian') Kementerian
                            @elseif($institution->jenis == 'lembaga') Lembaga
                            @elseif($institution->jenis == 'pemkab') Pemerintah Kabupaten
                            @elseif($institution->jenis == 'pemprov') Pemerintah Provinsi
                            @endif
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-500">Status</label>
                        <p class="text-slate-800 font-medium">
                            <span class="{{ $institution->is_active ? 'text-green-600' : 'text-red-600' }}">
                                {{ $institution->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-500">Status Akun Admin</label>
                        <p class="text-slate-800 font-medium">
                            @if($hasAdmin)
                                <span class="text-green-600">
                                    <i class="fas fa-check-circle"></i> Sudah dibuat
                                </span>
                            @else
                                <span class="text-yellow-600">
                                    <i class="fas fa-exclamation-circle"></i> Belum dibuat
                                </span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Additional Info -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
                <h4 class="text-lg font-bold text-slate-800 mb-4">Informasi Tambahan</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-600">Tanggal Dibuat</span>
                        <span class="text-sm text-slate-800 font-medium">{{ $institution->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-slate-600">Terakhir Diupdate</span>
                        <span class="text-sm text-slate-800 font-medium">{{ $institution->updated_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
                <h4 class="text-lg font-bold text-slate-800 mb-4">Aksi Institusi</h4>
                <div class="space-y-3">
                    <!-- Toggle Active -->
                    <form action="{{ route('admin.institutions.toggle-active', $institution) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="w-full flex items-center justify-center space-x-2 px-4 py-3 {{ $institution->is_active ? 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }} rounded-lg font-medium transition-colors duration-200">
                            <i class="fas fa-power-off"></i>
                            <span>{{ $institution->is_active ? 'Nonaktifkan Institusi' : 'Aktifkan Institusi' }}</span>
                        </button>
                    </form>
                    
                    <!-- Delete -->
                    <form action="{{ route('admin.institutions.destroy', $institution) }}" method="POST" 
                          onsubmit="return confirm('Yakin ingin menghapus institusi ini? Semua data terkait akan dihapus.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-red-50 text-red-700 hover:bg-red-100 rounded-lg font-medium transition-colors duration-200">
                            <i class="fas fa-trash"></i>
                            <span>Hapus Institusi</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection