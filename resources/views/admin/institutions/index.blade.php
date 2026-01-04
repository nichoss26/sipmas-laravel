@extends('layouts.admin', [
    'active' => 'admin-institutions',
    'page-title' => 'Kelola Institusi',
    'page-description' => 'Kelola semua institusi mitra'
])

@section('title', 'Kelola Institusi - Admin SIPMAS')

@section('styles')
<style>
    .institution-card {
        transition: all 0.3s ease;
    }
    .institution-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
</style>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Total Institusi</p>
                    <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-blue-500/10 p-3 rounded-lg">
                    <i class="fas fa-building text-blue-500 text-xl"></i>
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
                    <p class="text-sm font-medium text-slate-600">Total Respon</p>
                    <p class="text-2xl font-bold text-purple-600 mt-1">{{ $stats['total_responses'] }}</p>
                </div>
                <div class="bg-purple-500/10 p-3 rounded-lg">
                    <i class="fas fa-reply text-purple-500 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Aktif Bulanan</p>
                    <p class="text-2xl font-bold text-cyan-600 mt-1">{{ $stats['total_active_monthly'] }}</p>
                </div>
                <div class="bg-cyan-500/10 p-3 rounded-lg">
                    <i class="fas fa-chart-line text-cyan-500 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Actions -->
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h3 class="text-xl font-bold text-slate-800">Daftar Institusi</h3>
                <p class="text-slate-600 mt-1">Kelola semua institusi mitra yang terhubung</p>
            </div>
            <a href="{{ route('admin.institutions.create') }}" 
               class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                <i class="fas fa-plus"></i>
                <span>Tambah Institusi</span>
            </a>
        </div>
    </div>

    <!-- Institutions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($institutions as $institution)
        <div class="institution-card bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
            <!-- Header dengan gradient berdasarkan jenis -->
            <div class="h-2 bg-gradient-to-r 
                {{ $institution->jenis == 'kementerian' ? 'from-blue-500 to-cyan-400' : '' }}
                {{ $institution->jenis == 'lembaga' ? 'from-purple-500 to-pink-400' : '' }}
                {{ $institution->jenis == 'pemkab' ? 'from-green-500 to-emerald-400' : '' }}
                {{ $institution->jenis == 'pemprov' ? 'from-orange-500 to-red-400' : '' }}">
            </div>
            
            <div class="p-6">
                <!-- Logo dan Nama -->
                <div class="flex items-center space-x-4 mb-4">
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
                    <div class="min-w-0 flex-1">
                        <h4 class="font-bold text-slate-800 text-lg truncate">{{ $institution->nama }}</h4>
                        <div class="flex items-center space-x-2 mt-1">
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                {{ $institution->jenis == 'kementerian' ? 'bg-blue-100 text-blue-800 border border-blue-200' : '' }}
                                {{ $institution->jenis == 'lembaga' ? 'bg-purple-100 text-purple-800 border border-purple-200' : '' }}
                                {{ $institution->jenis == 'pemkab' ? 'bg-green-100 text-green-800 border border-green-200' : '' }}
                                {{ $institution->jenis == 'pemprov' ? 'bg-orange-100 text-orange-800 border border-orange-200' : '' }}">
                                {{ $institution->jenis_label }}
                            </span>
                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                {{ $institution->is_active ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200' }}">
                                {{ $institution->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div class="text-center">
                        <div class="text-xl font-bold text-slate-800">{{ $institution->response_count }}</div>
                        <div class="text-xs text-slate-500">Respon</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold text-slate-800">{{ $institution->active_monthly }}</div>
                        <div class="text-xs text-slate-500">Aktif/Bln</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl font-bold text-slate-800">{{ $institution->total_instances }}</div>
                        <div class="text-xs text-slate-500">Instansi</div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-4 border-t border-slate-200">
                    <div class="text-xs text-slate-500">
                        {{ $institution->subtitle }}
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <!-- View -->
                        <a href="{{ route('admin.institutions.show', $institution) }}" 
                           class="p-2 text-slate-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-eye text-sm"></i>
                        </a>
                        
                        <!-- Edit -->
                        <a href="{{ route('admin.institutions.edit', $institution) }}" 
                           class="p-2 text-slate-600 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors duration-200">
                            <i class="fas fa-edit text-sm"></i>
                        </a>
                        
                        <!-- Toggle Active -->
                        <form action="{{ route('admin.institutions.toggle-active', $institution) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="p-2 text-slate-600 hover:text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors duration-200">
                                <i class="fas fa-power-off text-sm"></i>
                            </button>
                        </form>
                        
                        <!-- Delete -->
                        <form action="{{ route('admin.institutions.destroy', $institution) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Yakin ingin menghapus institusi ini?')"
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
    @if($institutions->hasPages())
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
        {{ $institutions->links() }}
    </div>
    @endif

    <!-- Empty State -->
    @if($institutions->count() == 0)
    <div class="text-center py-12">
        <div class="w-24 h-24 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-building text-slate-400 text-3xl"></i>
        </div>
        <h3 class="text-2xl font-semibold text-slate-900 mb-3">Belum Ada Institusi</h3>
        <p class="text-slate-600 max-w-md mx-auto mb-8">
            Mulai tambahkan institusi untuk menampilkan mitra yang terhubung dengan sistem.
        </p>
        <a href="{{ route('admin.institutions.create') }}" 
           class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-400 text-white rounded-xl font-semibold hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
            <i class="fas fa-plus"></i>
            <span>Tambah Institusi Pertama</span>
        </a>
    </div>
    @endif
</div>
@endsection