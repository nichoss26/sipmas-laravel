@extends('layouts.app', ['active' => 'dashboard'])

@section('title', 'Dashboard - SIPMAS')

@section('styles')
<style>
    .stat-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }
    .progress-bar {
        transition: width 1.5s ease-in-out;
    }
    .floating-action {
        animation: float 6s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .hover-lift {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50/20">
    <!-- Header dengan CTA yang Menonjol -->
    <div class="gradient-bg text-white pb-20 pt-8 bg-blue-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 text-blue-100 mb-2">
                        <span class="px-3 py-1 bg-white/20 rounded-full text-sm">SIPMAS Dashboard</span>
                    </div>
                    <h1 class="text-4xl font-bold mb-3">
                        @php
                            $hour = date('H');
                            if ($hour < 12) $greeting = 'Selamat Pagi';
                            elseif ($hour < 15) $greeting = 'Selamat Siang';
                            elseif ($hour < 18) $greeting = 'Selamat Sore';
                            else $greeting = 'Selamat Malam';
                        @endphp
                        {{ $greeting }}, {{ auth()->user()->name }}! 👋
                    </h1>
                    <p class="text-xl text-blue-100 mb-6 max-w-2xl">
                        @if($userStats['total_pengaduan'] > 0)
                            Progress laporan Anda: <strong>{{ $userStats['pengaduan_selesai'] }}/{{ $userStats['total_pengaduan'] }}</strong> telah terselesaikan.
                            Terus lanjutkan kontribusi positif Anda!
                        @else
                            Mari mulai membuat pengaduan pertama Anda untuk membawa perubahan positif di masyarakat.
                        @endif
                    </p>
                    
                    <!-- Primary CTA Button -->
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('pengaduan.create') }}" 
                           class="group px-8 py-4 bg-white text-blue-600 rounded-xl font-semibold hover:bg-blue-50 transition-all duration-300 hover-lift flex items-center space-x-3">
                            <i class="fas fa-plus-circle text-lg"></i>
                            <span>Buat Pengaduan Baru</span>
                        </a>
                        <a href="{{ route('pengaduan.index') }}" 
                           class="group px-6 py-4 bg-white/20 text-white rounded-xl font-semibold hover:bg-white/30 transition-all duration-300 hover-lift flex items-center space-x-3">
                            <i class="fas fa-list-check"></i>
                            <span>Lihat Semua Laporan</span>
                        </a>
                    </div>
                </div>
                
                <!-- Floating Stats -->
                <div class="hidden lg:block transform scale-110 floating-action">
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                        <div class="text-center text-white">
                            <div class="text-3xl font-bold mb-2">{{ $userStats['impact_score'] }}/100</div>
                            <div class="text-blue-200 text-sm">Impact Score</div>
                            <div class="mt-3 w-24 h-24 mx-auto relative">
                                <svg class="w-full h-full" viewBox="0 0 36 36">
                                    <path d="M18 2.0845
                                      a 15.9155 15.9155 0 0 1 0 31.831
                                      a 15.9155 15.9155 0 0 1 0 -31.831"
                                      fill="none"
                                      stroke="rgba(255,255,255,0.3)"
                                      stroke-width="3"/>
                                    <path d="M18 2.0845
                                      a 15.9155 15.9155 0 0 1 0 31.831
                                      a 15.9155 15.9155 0 0 1 0 -31.831"
                                      fill="none"
                                      stroke="#ffffff"
                                      stroke-width="3"
                                      stroke-dasharray="{{ $userStats['impact_score'] }}, 100"/>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <i class="fas fa-trophy text-amber-300 text-xl"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
            
            <!-- Left Column - Primary Content (2/3 width) -->
            <div class="xl:col-span-2 space-y-6">
                
                <!-- Key Metrics Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Total Pengaduan -->
                    <div class="stat-card bg-white rounded-2xl p-6 shadow-lg border-l-4 border-l-blue-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Total Pengaduan</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $userStats['total_pengaduan'] }}</p>
                                <div class="flex items-center mt-2">
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-500 h-2 rounded-full progress-bar" 
                                             style="width: {{ $userStats['total_pengaduan'] > 0 ? ($userStats['pengaduan_selesai']/$userStats['total_pengaduan'])*100 : 0 }}%"></div>
                                    </div>
                                    <span class="text-xs text-gray-500 ml-2">
                                        @if($userStats['total_pengaduan'] > 0)
                                            {{ number_format(($userStats['pengaduan_selesai']/$userStats['total_pengaduan'])*100, 1) }}%
                                        @else
                                            0%
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="p-4 bg-blue-50 rounded-xl">
                                <i class="fas fa-bullhorn text-2xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Terselesaikan -->
                    <div class="stat-card bg-white rounded-2xl p-6 shadow-lg border-l-4 border-l-green-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Terselesaikan</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $userStats['pengaduan_selesai'] }}</p>
                                <p class="text-xs text-gray-500 mt-2">
                                    <i class="fas fa-clock mr-1"></i>
                                    Rata-rata {{ $userStats['avg_response_time'] }} hari
                                </p>
                            </div>
                            <div class="p-4 bg-green-50 rounded-xl">
                                <i class="fas fa-check-circle text-2xl text-green-600"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Dalam Proses -->
                    <div class="stat-card bg-white rounded-2xl p-6 shadow-lg border-l-4 border-l-amber-500">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm font-medium">Dalam Proses</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $userStats['pengaduan_diproses'] }}</p>
                                <p class="text-xs text-gray-500 mt-2">
                                    {{ $userStats['pengaduan_menunggu'] }} menunggu respons
                                </p>
                            </div>
                            <div class="p-4 bg-amber-50 rounded-xl">
                                <i class="fas fa-sync-alt text-2xl text-amber-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Overview & Distribution -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Status Progress -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-lg font-semibold text-gray-900">Status Progress</h3>
                            <span class="text-xs text-gray-500">Update real-time</span>
                        </div>
                        <div class="space-y-5">
                            @php
                                $statuses = [
                                    'selesai' => ['color' => 'green', 'count' => $userStats['pengaduan_selesai'], 'icon' => 'check-circle'],
                                    'diproses' => ['color' => 'amber', 'count' => $userStats['pengaduan_diproses'], 'icon' => 'sync-alt'],
                                    'menunggu' => ['color' => 'blue', 'count' => $userStats['pengaduan_menunggu'], 'icon' => 'clock'],
                                    'ditolak' => ['color' => 'red', 'count' => $userStats['pengaduan_ditolak'] ?? 0, 'icon' => 'times-circle'],
                                ];
                            @endphp
                            
                            @foreach($statuses as $status => $data)
                            <div class="flex items-center justify-between group">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-{{ $data['color'] }}-50 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                                        <i class="fas fa-{{ $data['icon'] }} text-{{ $data['color'] }}-600 text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-900 capitalize">{{ $status }}</span>
                                        <p class="text-xs text-gray-500">{{ $data['count'] }} laporan</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-sm font-bold text-gray-900">
                                        @if($userStats['total_pengaduan'] > 0)
                                            {{ number_format(($data['count']/$userStats['total_pengaduan'])*100, 1) }}%
                                        @else
                                            0%
                                        @endif
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Kategori Distribution -->
                    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">Distribusi Kategori</h3>
                        
                        @if(isset($chartData['categories']) && count($chartData['categories']['data']) > 0)
                        <div class="space-y-4">
                            @php
                                $colors = ['blue', 'green', 'amber', 'red', 'purple', 'cyan', 'emerald'];
                                $total = array_sum($chartData['categories']['data']);
                            @endphp
                            
                            @foreach($chartData['categories']['labels'] as $index => $label)
                            @php
                                $count = $chartData['categories']['data'][$index] ?? 0;
                                $percentage = $total > 0 ? ($count / $total) * 100 : 0;
                                $color = $colors[$index % count($colors)];
                            @endphp
                            <div class="space-y-2 group">
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-3 h-3 bg-{{ $color }}-500 rounded-full group-hover:scale-150 transition-transform"></div>
                                        <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
                                    </div>
                                    <span class="text-xs text-gray-500">{{ $count }} ({{ number_format($percentage, 1) }}%)</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2.5">
                                    <div class="bg-{{ $color }}-500 h-2.5 rounded-full progress-bar" 
                                         style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-8">
                            <i class="fas fa-chart-pie text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500 text-sm">Belum ada data kategori</p>
                            <p class="text-gray-400 text-xs mt-1">Data akan muncul setelah Anda membuat pengaduan</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Pengaduan Terbaru - Prioritas Tinggi -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">Pengaduan Terbaru</h3>
                            <p class="text-sm text-gray-600 mt-1">Laporan yang paling baru Anda buat</p>
                        </div>
                        <a href="{{ route('pengaduan.index') }}" class="text-blue-600 hover:text-blue-500 font-medium flex items-center space-x-2">
                            <span>Lihat Semua</span>
                            <i class="fas fa-arrow-right text-sm"></i>
                        </a>
                    </div>

                    <div class="overflow-hidden">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Laporan</th>
                                    <th class="text-left py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="text-left py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="text-left py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($recentPengaduan as $pengaduan)
                                <tr class="hover:bg-gray-50 transition-colors duration-200 group">
                                    <td class="py-4">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-10 h-10 bg-{{ $pengaduan->status_color }}-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                                                <i class="fas fa-{{ $pengaduan->status_icon }} text-{{ $pengaduan->status_color }}-600"></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ Str::limit($pengaduan->judul, 35) }}</p>
                                                <div class="flex items-center space-x-2 mt-1">
                                                    <span class="px-2 py-1 text-xs bg-blue-50 text-blue-700 rounded-full">
                                                        {{ $pengaduan->kategori }}
                                                    </span>
                                                    <span class="text-xs text-gray-500">{{ $pengaduan->lokasi }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span class="px-3 py-1.5 text-xs font-semibold bg-{{ $pengaduan->status_color }}-100 text-{{ $pengaduan->status_color }}-800 rounded-full">
                                            {{ $pengaduan->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 text-sm text-gray-600">
                                        {{ $pengaduan->created_at->format('d M Y') }}
                                    </td>
                                    <td class="py-4">
                                        <a href="{{ route('pengaduan.show', $pengaduan->id) }}" 
                                           class="inline-flex items-center space-x-1 text-blue-600 hover:text-blue-500 font-medium text-sm">
                                            <span>Detail</span>
                                            <i class="fas fa-chevron-right text-xs"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                                            <p class="text-gray-600 mb-2">Belum ada pengaduan</p>
                                            <a href="{{ route('pengaduan.create') }}" 
                                               class="text-blue-600 hover:text-blue-500 font-medium inline-flex items-center space-x-1">
                                                <span>Buat pengaduan pertama</span>
                                                <i class="fas fa-arrow-right text-xs"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Success Story Section -->
                @if(session('success') || $userStats['pengaduan_selesai'] > 0)
                <div class="bg-gradient-to-r from-blue-50 to-emerald-50 rounded-2xl p-6 border border-blue-200">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Bagikan Cerita Sukses</h3>
                            <p class="text-sm text-gray-600 mt-1">Inspirasi komunitas dengan solusi yang berhasil</p>
                        </div>
                        <i class="fas fa-trophy text-amber-500 text-2xl"></i>
                    </div>
                    
                    @if(session('success'))
                    <div class="mb-4 p-4 bg-blue-100 border border-blue-300 rounded-xl text-blue-700">
                        {{ session('success') }}
                    </div>
                    @endif

                    <a href="{{ route('test.create') }}"
                       class="inline-flex items-center space-x-2 px-6 py-3 bg-blue-950 text-white rounded-xl font-semibold hover:bg-green-700 transition-colors duration-200 hover-lift">
                        <i class="fas fa-plus-circle"></i>
                        <span>Tambah Success Story</span>
                    </a>
                </div>
                @endif
            </div>

            <!-- Right Column - Secondary Content (1/3 width) -->
            <div class="space-y-6">
                
                <!-- Profile Card -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center space-x-4 mb-6">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-gray-900">{{ auth()->user()->name }}</h3>
                            <p class="text-sm text-gray-600 capitalize">{{ auth()->user()->role }}</p>
                            <div class="flex items-center mt-1">
                                <i class="fas fa-star text-amber-400 text-xs mr-1"></i>
                                <span class="text-xs text-gray-500">Member sejak {{ auth()->user()->created_at->format('M Y') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-3 text-sm border-t border-gray-200 pt-4">
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-600 flex items-center space-x-2">
                                <i class="fas fa-envelope text-gray-400"></i>
                                <span>Email:</span>
                            </span>
                            <span class="font-medium text-gray-900 text-right">{{ auth()->user()->email }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-600 flex items-center space-x-2">
                                <i class="fas fa-phone text-gray-400"></i>
                                <span>Telepon:</span>
                            </span>
                            <span class="font-medium text-gray-900">{{ auth()->user()->phone ?? '-' }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <a href="{{ url('/profile') }}" 
                           class="w-full py-3 px-4 text-center bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition-colors duration-200 hover-lift flex items-center justify-center space-x-2">
                            <i class="fas fa-user-edit"></i>
                            <span>Edit Profile</span>
                        </a>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('pengaduan.create') }}" 
                           class="group p-4 text-center rounded-xl border-2 border-dashed border-blue-200 bg-blue-50 hover:bg-blue-100 hover:border-blue-300 transition-all duration-300 hover-lift">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                <i class="fas fa-plus text-blue-600"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Buat Baru</span>
                        </a>
                        
                        <a href="{{ route('pengaduan.index') }}" 
                           class="group p-4 text-center rounded-xl border-2 border-dashed border-green-200 bg-green-50 hover:bg-green-100 hover:border-green-300 transition-all duration-300 hover-lift">
                            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                <i class="fas fa-list-check text-green-600"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Semua Laporan</span>
                        </a>

                        <a href="#" 
                           class="group p-4 text-center rounded-xl border-2 border-dashed border-purple-200 bg-purple-50 hover:bg-purple-100 hover:border-purple-300 transition-all duration-300 hover-lift">
                            <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                <i class="fas fa-chart-line text-purple-600"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Statistik</span>
                        </a>

                        <a href="#" 
                           class="group p-4 text-center rounded-xl border-2 border-dashed border-amber-200 bg-amber-50 hover:bg-amber-100 hover:border-amber-300 transition-all duration-300 hover-lift">
                            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                <i class="fas fa-download text-amber-600"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Export</span>
                        </a>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Notifikasi</h3>
                        <span class="flex items-center text-xs text-gray-500">
                            <span class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></span>
                            {{ $notifications->count() }} baru
                        </span>
                    </div>
                    
                    <div class="space-y-3 max-h-80 overflow-y-auto">
                        @forelse($notifications as $notification)
                        <div class="flex items-start space-x-3 p-3 rounded-xl bg-blue-50 border border-blue-200 hover-lift cursor-pointer">
                            <i class="fas fa-bell text-blue-500 mt-1 text-sm"></i>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900">{{ $notification->title }}</p>
                                <p class="text-xs text-gray-600 mt-1">{{ $notification->message }}</p>
                                <span class="text-xs text-blue-600 mt-2 block">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6">
                            <i class="fas fa-bell-slash text-gray-300 text-2xl mb-2"></i>
                            <p class="text-sm text-gray-600">Tidak ada notifikasi baru</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- System Status -->
                <div class="bg-gradient-to-br from-slate-800 to-slate-900 text-white rounded-2xl p-6">
                    <h3 class="text-lg font-semibold mb-4 flex items-center space-x-2">
                        <i class="fas fa-server"></i>
                        <span>Status Sistem</span>
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-white/10 rounded-xl">
                            <span class="text-sm text-slate-300">Layanan Pengaduan</span>
                            <span class="flex items-center text-xs text-green-400">
                                <i class="fas fa-circle text-xs mr-2 animate-pulse"></i> Online
                            </span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white/10 rounded-xl">
                            <span class="text-sm text-slate-300">Response Time</span>
                            <span class="text-xs text-slate-300">{{ $systemStats['avg_response_time'] }} jam</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white/10 rounded-xl">
                            <span class="text-sm text-slate-300">Instansi Aktif</span>
                            <span class="text-xs text-slate-300">{{ $systemStats['active_institutions'] }}/{{ $systemStats['total_institutions'] }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-slate-700">
                        <div class="text-xs text-slate-400 flex items-center space-x-2">
                            <i class="fas fa-clock"></i>
                            <span>Last updated: {{ now()->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Enhanced progress bar animations
    document.querySelectorAll('.progress-bar').forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.width = width;
        }, 300);
    });

    // Add interactive hover effects
    document.querySelectorAll('.hover-lift').forEach(element => {
        element.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        element.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Notification click handler
    document.querySelectorAll('.notification-dot').forEach(dot => {
        dot.addEventListener('click', function() {
            this.style.animation = 'none';
            setTimeout(() => {
                this.style.animation = 'pulse 2s infinite';
            }, 10);
        });
    });
});
</script>
@endsection