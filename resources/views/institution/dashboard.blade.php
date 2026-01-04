@extends('layouts.institution')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas dan statistik pengaduan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Stats -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Pengaduan -->
            <div class="bg-white rounded-xl shadow border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Pengaduan</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['total'] }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i class="fas fa-inbox text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('institution.pengaduan.index') }}" 
                       class="text-sm text-blue-600 hover:text-blue-700 font-medium inline-flex items-center">
                        Lihat semua <i class="fas fa-arrow-right ml-1 text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Menunggu -->
            <div class="bg-white rounded-xl shadow border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Menunggu</p>
                        <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $stats['menunggu'] }}</p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-lg">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('institution.pengaduan.index', ['status' => 'menunggu']) }}" 
                       class="text-sm text-yellow-600 hover:text-yellow-700 font-medium inline-flex items-center">
                        Tindak lanjuti <i class="fas fa-arrow-right ml-1 text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Diproses -->
            <div class="bg-white rounded-xl shadow border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Diproses</p>
                        <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['diproses'] }}</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i class="fas fa-sync-alt text-blue-600 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('institution.pengaduan.index', ['status' => 'diproses']) }}" 
                       class="text-sm text-blue-600 hover:text-blue-700 font-medium inline-flex items-center">
                        Pantau <i class="fas fa-arrow-right ml-1 text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Selesai -->
            <div class="bg-white rounded-xl shadow border border-gray-200 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Selesai</p>
                        <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['selesai'] }}</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('institution.pengaduan.index', ['status' => 'selesai']) }}" 
                       class="text-sm text-green-600 hover:text-green-700 font-medium inline-flex items-center">
                        Lihat riwayat <i class="fas fa-arrow-right ml-1 text-xs"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900">Statistik Pengaduan ({{ date('Y') }})</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-600">Bulanan</span>
                </div>
            </div>
            
            @if($chartData->count() > 0)
            <div class="h-64">
                <!-- Simple Bar Chart (bisa diganti dengan chart library) -->
                <div class="flex items-end h-48 space-x-2 mt-4">
                    @for($i = 1; $i <= 12; $i++)
                    @php
                        $count = $chartData[$i] ?? 0;
                        $height = $count > 0 ? ($count / max($chartData->max(), 10)) * 100 : 2;
                    @endphp
                    <div class="flex-1 flex flex-col items-center">
                        <div class="w-full bg-gradient-to-t from-blue-400 to-blue-600 rounded-t" 
                             style="height: {{ $height }}%">
                        </div>
                        <span class="text-xs text-gray-500 mt-2">{{ date('M', mktime(0, 0, 0, $i, 1)) }}</span>
                        <span class="text-xs font-medium text-gray-700 mt-1">{{ $count }}</span>
                    </div>
                    @endfor
                </div>
            </div>
            @else
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-line text-gray-400 text-2xl"></i>
                </div>
                <p class="text-gray-600">Belum ada data statistik untuk ditampilkan</p>
                <p class="text-gray-500 text-sm mt-1">Data akan muncul setelah ada pengaduan</p>
            </div>
            @endif
        </div>

        <!-- Recent Pengaduan -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900">Pengaduan Terbaru</h3>
                <a href="{{ route('institution.pengaduan.index') }}" 
                   class="text-sm text-blue-600 hover:text-blue-700 font-medium inline-flex items-center">
                    Lihat semua <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="space-y-4">
                @forelse($recentPengaduan as $item)
                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-2">
                                <span class="px-2 py-1 text-xs font-medium rounded-full 
                                    {{ $item->status == 'menunggu' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($item->status == 'diproses' ? 'bg-blue-100 text-blue-800' : 
                                       ($item->status == 'selesai' ? 'bg-green-100 text-green-800' : 
                                       ($item->status == 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))) }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-user mr-1"></i> {{ $item->user->name }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-calendar mr-1"></i> {{ $item->created_at->format('d/m/Y') }}
                                </span>
                            </div>
                            
                            <h4 class="font-medium text-gray-900 mb-1">{{ $item->judul }}</h4>
                            <p class="text-sm text-gray-600 mb-2">{{ Str::limit($item->deskripsi, 120) }}</p>
                            
                            <div class="flex items-center space-x-4">
                                <span class="text-xs text-gray-500">
                                    <i class="fas fa-map-marker-alt mr-1"></i> {{ $item->lokasi }}
                                </span>
                                <span class="text-xs px-2 py-1 bg-gray-100 text-gray-700 rounded">
                                    {{ ucfirst($item->kategori) }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('institution.pengaduan.show', $item->id) }}" 
                           class="ml-4 text-blue-600 hover:text-blue-800">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-inbox text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-gray-600">Belum ada pengaduan</p>
                    <p class="text-gray-500 text-sm mt-1">Pengaduan dari masyarakat akan muncul di sini</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Right Column: Info & Quick Actions -->
    <div class="space-y-6">
        <!-- Institution Info -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Info Institusi</h3>
            
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    @if($institution->logo)
                    <img class="h-12 w-12 rounded-lg object-cover border border-gray-300" 
                         src="{{ asset('storage/' . $institution->logo) }}" 
                         alt="{{ $institution->nama }}">
                    @else
                    <div class="h-12 w-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-building text-white text-xl"></i>
                    </div>
                    @endif
                    <div>
                        <p class="font-medium text-gray-900">{{ $institution->nama }}</p>
                        <p class="text-sm text-gray-600">{{ $institution->jenis_label }}</p>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Status</span>
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            {{ $institution->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $institution->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Total Respon</span>
                        <span class="text-sm font-medium text-gray-900">{{ $institution->response_count }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Aktif Bulanan</span>
                        <span class="text-sm font-medium text-gray-900">{{ $institution->active_monthly }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Total Instansi</span>
                        <span class="text-sm font-medium text-gray-900">{{ $institution->total_instances }}</span>
                    </div>
                </div>
                
                <div class="pt-4 border-t border-gray-200">
                    <a href="{{ route('institution.profile') }}" 
                       class="w-full flex items-center justify-center space-x-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                        <i class="fas fa-cog"></i>
                        <span>Kelola Profil</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Aksi Cepat</h3>
            
            <div class="space-y-3">
                <a href="{{ route('institution.pengaduan.index', ['status' => 'menunggu']) }}" 
                   class="flex items-center justify-between p-3 bg-yellow-50 border border-yellow-200 rounded-lg hover:bg-yellow-100 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Pengaduan Menunggu</p>
                            <p class="text-sm text-gray-600">{{ $stats['menunggu'] }} menunggu</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                </a>
                
                <a href="{{ route('institution.pengaduan.index', ['status' => 'diproses']) }}" 
                   class="flex items-center justify-between p-3 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-sync-alt text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Sedang Diproses</p>
                            <p class="text-sm text-gray-600">{{ $stats['diproses'] }} dalam proses</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                </a>
                
                <a href="{{ route('institution.export') }}" 
                   class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-file-export text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Export Laporan</p>
                            <p class="text-sm text-gray-600">PDF/Excel</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                </a>
            </div>
        </div>

        <!-- Performance Stats -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Kinerja</h3>
            
            @php
                $totalResponses = $stats['selesai'] + $stats['ditolak'];
                $completionRate = $stats['total'] > 0 ? round(($stats['selesai'] / $stats['total']) * 100, 1) : 0;
                $avgResponseTime = 'N/A'; // Bisa dihitung dari rata-rata ditanggapi_pada - created_at
            @endphp
            
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-gray-700">Tingkat Penyelesaian</span>
                        <span class="text-sm font-bold text-gray-900">{{ $completionRate }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $completionRate }}%"></div>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-3 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['selesai'] }}</p>
                        <p class="text-xs text-gray-600">Terselesaikan</p>
                    </div>
                    
                    <div class="text-center p-3 bg-gray-50 rounded-lg">
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['ditolak'] }}</p>
                        <p class="text-xs text-gray-600">Ditolak</p>
                    </div>
                </div>
                
                <div class="text-center pt-4 border-t border-gray-200">
                    <p class="text-sm text-gray-600">Total respons diberikan: <span class="font-medium">{{ $totalResponses }}</span></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection