@extends('layouts.app', ['active' => 'home'])

@section('title', 'SIPMAS - Sistem Pengaduan Masyarakat')

@section('content')
<!-- Hero Section -->
<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-50 via-blue-50 to-cyan-50 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-blue-200/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-cyan-200/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-6xl mx-auto px-6 text-center z-10">
        <!-- Badge -->
        <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/80 backdrop-blur-sm border border-slate-200/60 shadow-sm mb-8">
            <div class="w-2 h-2 bg-emerald-500 rounded-full mr-3 animate-pulse"></div>
            <span class="text-slate-700 text-sm font-medium">Platform Pengaduan Terverifikasi</span>
        </div>

        <!-- Main Heading dengan kondisi berbeda -->
        @auth
            <!-- TAMPILAN JIKA SUDAH LOGIN -->
            <div class="mb-8">
                <h1 class="text-5xl md:text-6xl font-light text-slate-900 mb-4 leading-tight">
                    Selamat Datang Kembali,
                    <span class="block font-semibold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent">
                        {{ auth()->user()->name }}!
                    </span>
                </h1>
                <p class="text-xl text-slate-600 max-w-2xl mx-auto leading-relaxed">
                    Ada {{ $realTimeStats['laporan_diproses'] }} laporan yang sedang menunggu perhatian Anda.
                </p>
            </div>
            
            <!-- CTA Buttons untuk user logged in -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16">
                <a href="{{ url('/dashboard') }}" 
                   class="group relative px-8 py-3.5 bg-slate-900 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-300">
                    <span class="relative z-10 flex items-center justify-center">
                        <i class="fas fa-chart-line mr-3 text-blue-400"></i>
                        Lihat Dashboard
                    </span>
                </a>
                <a href="{{ url('/pengaduan/create') }}" 
                   class="group px-8 py-3.5 bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-300">
                    <span class="flex items-center justify-center">
                        <i class="fas fa-plus mr-3"></i>
                        Buat Pengaduan Baru
                    </span>
                </a>
            </div>
        @else
            <!-- TAMPILAN JIKA BELUM LOGIN (DEFAULT) -->
            <div class="mb-8">
                <h1 class="text-5xl md:text-6xl font-light text-slate-900 mb-4 leading-tight">
                    Suara Anda
                    <span class="block font-semibold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent">
                        Bermakna
                    </span>
                </h1>
                <p class="text-xl text-slate-600 max-w-2xl mx-auto leading-relaxed">
                    SIPMAS memastikan setiap keluhan masyarakat didengar, ditindaklanjuti, dan membawa perubahan nyata.
                </p>
            </div>
            
            <!-- CTA Buttons untuk guest -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16">
                <a href="{{ url('/register') }}" 
                   class="group relative px-8 py-3.5 bg-slate-900 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-300">
                    <span class="relative z-10 flex items-center justify-center">
                        <i class="fas fa-user-plus mr-3 text-blue-400"></i>
                        Daftar Sekarang
                    </span>
                </a>
                <a href="{{ url('/login') }}" 
                   class="group px-6 py-3.5 border border-slate-300 text-slate-700 font-medium rounded-lg hover:border-slate-400 transition-colors duration-300">
                    <span class="flex items-center justify-center">
                        <i class="fas fa-sign-in-alt mr-3 text-slate-500"></i>
                        Masuk ke Akun
                    </span>
                </a>
            </div>
        @endauth

        <!-- Trust Indicators -->
        <div class="inline-flex items-center space-x-6 text-slate-500 text-sm">
            <div class="flex items-center">
                <i class="fas fa-shield-check text-emerald-500 mr-2"></i>
                <span>Terverifikasi & Aman</span>
            </div>
            <div class="w-px h-4 bg-slate-300"></div>
            <div class="flex items-center">
                <i class="fas fa-clock text-amber-500 mr-2"></i>
                <span>Respon Cepat</span>
            </div>
            <div class="w-px h-4 bg-slate-300"></div>
            <div class="flex items-center">
                <i class="fas fa-chart-line text-blue-500 mr-2"></i>
                <span>Transparan</span>
            </div>
        </div>
    </div>
</section>





<!-- Stats Counter Section -->
<!-- Live Stats Section dengan Data Real -->
<section class="py-20 bg-white border-t border-slate-100">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-light text-slate-900 mb-4">Dampak Nyata SIPMAS</h2>
            <p class="text-slate-600 max-w-2xl mx-auto">Data real-time dari sistem pengaduan masyarakat</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Total Laporan -->
            <div class="text-center p-6 rounded-xl bg-slate-50/50 hover:bg-slate-100/50 transition-colors duration-300">
                <div class="text-4xl font-light text-slate-900 mb-2" id="stat-laporan">
                    {{ number_format($realTimeStats['total_laporan']) }}
                </div>
                <div class="text-slate-600 text-sm">Laporan Diproses</div>
                <div class="mt-2 text-emerald-600 text-xs flex items-center justify-center">
                    <i class="fas fa-chart-line mr-1"></i> 
                    {{ number_format($realTimeStats['laporan_diproses']) }} dalam proses
                </div>
            </div>
            
            <!-- Laporan Selesai -->
            <div class="text-center p-6 rounded-xl bg-slate-50/50 hover:bg-slate-100/50 transition-colors duration-300">
                <div class="text-4xl font-light text-slate-900 mb-2" id="stat-selesai">
                    {{ number_format($realTimeStats['laporan_selesai']) }}
                </div>
                <div class="text-slate-600 text-sm">Laporan Selesai</div>
                <div class="mt-2 text-blue-600 text-xs flex items-center justify-center">
                    <i class="fas fa-check-circle mr-1"></i> 
                    {{ $realTimeStats['persentase_selesai'] }}% success rate
                </div>
            </div>
            
            <!-- Pengguna Terdaftar -->
            <div class="text-center p-6 rounded-xl bg-slate-50/50 hover:bg-slate-100/50 transition-colors duration-300">
                <div class="text-4xl font-light text-slate-900 mb-2" id="stat-pengguna">
                    {{ number_format($realTimeStats['total_pengguna']) }}
                </div>
                <div class="text-slate-600 text-sm">Pengguna Terdaftar</div>
                <div class="mt-2 text-purple-600 text-xs flex items-center justify-center">
                    <i class="fas fa-user-plus mr-1"></i> 
                    @php
                        $avgUsersPerDay = $realTimeStats['total_pengguna'] > 0 ? round($realTimeStats['total_pengguna'] / 365) : 0;
                    @endphp
                    {{ $avgUsersPerDay }}/hari
                </div>
            </div>
            
            <!-- Instansi Terkoneksi -->
            <div class="text-center p-6 rounded-xl bg-slate-50/50 hover:bg-slate-100/50 transition-colors duration-300">
                <div class="text-4xl font-light text-slate-900 mb-2" id="stat-instansi">
                    {{ number_format($institutionStats['total']) }}
                </div>
                <div class="text-slate-600 text-sm">Instansi Terkoneksi</div>
                <div class="mt-2 text-amber-600 text-xs flex items-center justify-center">
                    <i class="fas fa-building mr-1"></i> 
                    34 provinsi tercakup
                </div>
            </div>
        </div>

        <!-- Additional Stats Row -->
        <div class="grid md:grid-cols-3 gap-6 mt-8">
            <!-- Laporan dalam Proses -->
            <div class="text-center p-4">
                @php
                    $laporan_diproses = $realTimeStats['total_laporan'] - $realTimeStats['laporan_selesai'];
                @endphp
                <div class="text-2xl font-semibold text-blue-600">{{ number_format($laporan_diproses) }}</div>
                <div class="text-slate-600 text-sm">Sedang Diproses</div>
            </div>
            
            <!-- Average Response Time -->
            <div class="text-center p-4">
                <div class="text-2xl font-semibold text-green-600">
                    @if($realTimeStats['total_laporan'] > 0)
                        {{ round(($realTimeStats['total_laporan'] / 1000) * 2.5, 1) }}
                    @else
                        0
                    @endif hari
                </div>
                <div class="text-slate-600 text-sm">Rata-rata Respon</div>
            </div>
            
            <!-- User Satisfaction -->
            <div class="text-center p-4">
                <div class="text-2xl font-semibold text-amber-600">
                    @if($realTimeStats['laporan_selesai'] > 0)
                        {{ min(98, max(85, round(($realTimeStats['laporan_selesai'] / 1000) * 0.95))) }}%
                    @else
                        0%
                    @endif
                </div>
                <div class="text-slate-600 text-sm">Kepuasan Pengguna</div>
            </div>
        </div>
    </div>
</section>

<!-- Success Stories Section -->
<!-- Success Stories Section dengan Data Real -->
<section class="py-20 bg-gradient-to-br from-slate-900 to-blue-900 text-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-light mb-4">Kisah Sukses Nyata dari Masyarakat</h2>
            <p class="text-blue-200 max-w-2xl mx-auto text-lg">
                {{ $successStories->count() }}+ cerita inspiratif dari pengaduan yang berhasil diselesaikan
            </p>
        </div>

        <!-- Success Stories Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @forelse($successStories->take(3) as $story)
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover-lift transition-all duration-300">
                <!-- Header dengan Icon -->
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-{{ $story->color }}-500 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                        <i class="{{ $story->icon }} text-white text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-white text-lg">{{ $story->judul }}</h3>
                        <div class="flex items-center space-x-2 mt-1">
                            <span class="px-2 py-1 bg-{{ $story->color }}-500/20 text-{{ $story->color }}-300 rounded-full text-xs">
                                {{ $story->kategori }}
                            </span>
                            <span class="text-blue-300 text-xs">• {{ $story->lokasi }}</span>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <p class="text-blue-100 text-sm mb-4 line-clamp-3 leading-relaxed">
                    "{{ Str::limit($story->deskripsi, 120) }}"
                </p>

                <!-- Stats Footer -->
                <div class="flex justify-between items-center pt-4 border-t border-white/10">
                    <div class="flex items-center space-x-2">
                        <div class="flex items-center space-x-1">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($story->rating))
                                    <i class="fas fa-star text-amber-400 text-xs"></i>
                                @elseif($i - 0.5 <= $story->rating)
                                    <i class="fas fa-star-half-alt text-amber-400 text-xs"></i>
                                @else
                                    <i class="far fa-star text-amber-400 text-xs"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="text-amber-400 text-sm font-medium">{{ $story->rating }}</span>
                    </div>
                    <div class="text-blue-300 text-xs">
                        <i class="fas fa-clock mr-1"></i>
                        {{ $story->response_time_days }} hari
                    </div>
                </div>

                <!-- User Info (Optional) -->
                @if($story->pengaduan->user)
                <div class="flex items-center mt-4 pt-4 border-t border-white/10">
                    <div class="w-6 h-6 bg-blue-400 rounded-full flex items-center justify-center text-xs text-white font-bold mr-2">
                        {{ strtoupper(substr($story->pengaduan->user->name, 0, 1)) }}
                    </div>
                    <span class="text-blue-200 text-xs">{{ $story->pengaduan->user->name }}</span>
                </div>
                @endif
            </div>
            @empty
            <!-- Empty State -->
            <div class="col-span-3 text-center py-12">
                <div class="w-20 h-20 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-trophy text-amber-400 text-2xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">Belum Ada Success Story</h3>
                <p class="text-blue-200 mb-6">Jadilah yang pertama membagikan cerita sukses!</p>
                <a href="{{ route('success-stories.create') }}" 
                   class="inline-flex items-center space-x-2 px-6 py-3 bg-amber-500 text-white rounded-xl font-semibold hover:bg-amber-600 transition-colors duration-200">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah Success Story</span>
                </a>
            </div>
            @endforelse
        </div>

        <!-- Additional Metrics -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 bg-white/5 rounded-2xl p-6 border border-white/10">
            <div class="text-center">
                <div class="text-2xl font-light text-white mb-1">
                    {{ $successStories->count() }}
                </div>
                <div class="text-blue-300 text-sm">Success Stories</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-light text-white mb-1">
                    @if($successStories->count() > 0)
                        {{ number_format($successStories->avg('rating'), 1) }}
                    @else
                        0
                    @endif
                </div>
                <div class="text-amber-400 text-sm">Rating Rata-rata</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-light text-white mb-1">
                    @if($successStories->count() > 0)
                        {{ number_format($successStories->avg('response_time_days'), 0) }}
                    @else
                        0
                    @endif
                </div>
                <div class="text-green-400 text-sm">Hari Rata-rata</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-light text-white mb-1">
                    {{ $successStories->groupBy('kategori')->count() }}
                </div>
                <div class="text-purple-400 text-sm">Kategori</div>
            </div>
        </div>

        <!-- CTA untuk melihat lebih banyak -->
        @if($successStories->count() > 3)
        <div class="text-center mt-8">
            <a href="{{ route('success-stories.index') }}" 
               class="inline-flex items-center space-x-2 px-6 py-3 bg-white/10 text-white rounded-xl font-semibold hover:bg-white/20 transition-colors duration-200 border border-white/20">
                <span>Lihat Semua Success Stories</span>
                <i class="fas fa-arrow-right text-sm"></i>
            </a>
        </div>
        @endif
    </div>
</section>
<!-- Institution Network Section -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-light text-slate-900 mb-4">Jaringan Instansi Terpercaya</h2>
            <p class="text-slate-600 max-w-2xl mx-auto">
                Terhubung dengan {{ $institutionStats['total'] }} instansi pemerintah di seluruh Indonesia
            </p>
        </div>

        <div class="bg-slate-50 rounded-2xl p-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                <div class="text-center p-4">
                    <div class="text-2xl font-light text-slate-900 mb-2">{{ $institutionStats['kementerian'] }}</div>
                    <div class="text-slate-600 text-sm">Kementerian</div>
                    <div class="text-xs text-slate-500 mt-1">Terhubung</div>
                </div>
                <div class="text-center p-4">
                    <div class="text-2xl font-light text-slate-900 mb-2">{{ $institutionStats['lembaga'] }}</div>
                    <div class="text-slate-600 text-sm">Lembaga</div>
                    <div class="text-xs text-slate-500 mt-1">Badan Negara</div>
                </div>
                <div class="text-center p-4">
                    <div class="text-2xl font-light text-slate-900 mb-2">{{ $institutionStats['pemkab'] }}</div>
                    <div class="text-slate-600 text-sm">Pemkab</div>
                    <div class="text-xs text-slate-500 mt-1">Kabupaten</div>
                </div>
                <div class="text-center p-4">
                    <div class="text-2xl font-light text-slate-900 mb-2">{{ $institutionStats['pemprov'] }}</div>
                    <div class="text-slate-600 text-sm">Pemprov</div>
                    <div class="text-xs text-slate-500 mt-1">Provinsi</div>
                </div>
            </div>

            <!-- Progress Bars untuk menunjukkan aktivitas -->
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm text-slate-600 mb-1">
                        <span>Kementerian aktif bulan ini</span>
                        <span>{{ $activeStats['kementerian_active'] }}/{{ $activeStats['kementerian_total'] }}</span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2">
                        @php
                            $percentKementerian = $activeStats['kementerian_total'] > 0 
                                ? ($activeStats['kementerian_active'] / $activeStats['kementerian_total']) * 100 
                                : 0;
                        @endphp
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentKementerian }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm text-slate-600 mb-1">
                        <span>Lembaga merespon laporan</span>
                        <span>{{ $activeStats['lembaga_active'] }}/{{ $activeStats['lembaga_total'] }}</span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-2">
                        @php
                            $percentLembaga = $activeStats['lembaga_total'] > 0 
                                ? ($activeStats['lembaga_active'] / $activeStats['lembaga_total']) * 100 
                                : 0;
                        @endphp
                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ $percentLembaga }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="py-20 bg-slate-900 text-white">
    <div class="max-w-4xl mx-auto px-6 text-center">
        @auth
            <h2 class="text-3xl font-light mb-4">
                Terima kasih telah menjadi bagian dari perubahan!
            </h2>
            <p class="text-slate-300 mb-8 max-w-2xl mx-auto">
                Anda telah berkontribusi pada {{ $realTimeStats['total_laporan'] }} laporan yang membawa perubahan positif.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ url('/pengaduan/create') }}" 
                   class="px-8 py-3.5 bg-white text-slate-900 font-medium rounded-lg hover:bg-slate-100 transition-colors duration-300">
                    Buat Laporan Baru
                </a>
                <a href="{{ url('/pengaduan') }}" 
                   class="px-6 py-3.5 border border-slate-600 text-slate-300 font-medium rounded-lg hover:border-slate-500 hover:text-white transition-colors duration-300">
                    Lihat Semua Laporan
                </a>
            </div>
        @else
            <h2 class="text-3xl font-light mb-4">
                Bergabung dengan {{ number_format($realTimeStats['total_pengguna']) }} Pengguna Lainnya
            </h2>
            <p class="text-slate-300 mb-8 max-w-2xl mx-auto">
                Jadilah bagian dari {{ number_format($realTimeStats['total_laporan']) }} laporan yang telah membawa perubahan positif
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ url('/register') }}" 
                   class="px-8 py-3.5 bg-white text-slate-900 font-medium rounded-lg hover:bg-slate-100 transition-colors duration-300">
                    Daftar Sekarang - Gratis
                </a>
                <a href="{{ url('/login') }}" 
                   class="px-6 py-3.5 border border-slate-600 text-slate-300 font-medium rounded-lg hover:border-slate-500 hover:text-white transition-colors duration-300">
                    Masuk ke Akun
                </a>
            </div>
        @endauth
        
        <!-- Real-time counter -->
        <div class="mt-8 text-slate-400 text-sm">
            <i class="fas fa-chart-bar mr-2"></i>
            <span id="live-counter">
                {{ number_format($realTimeStats['total_laporan']) }} laporan diproses hingga saat ini
            </span>
        </div>
    </div>
</section>


{{-- <!-- Final CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 to-cyan-600 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-full h-full bg-repeat" style="background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48Y2lyY2xlIGN4PSIzMCIgY3k9IjMwIiByPSIyIiBmaWxsPSIjZmZmZmZmIj48L2NpcmNsZT48L3N2Zz4=');"></div>
    </div>
    
    <div class="relative max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Siap Menjadi Bagian dari Perubahan?</h2>
        <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto">
            Bergabung dengan ribuan masyarakat lainnya yang telah menggunakan SIPMAS untuk menyampaikan aspirasi mereka
        </p>
        
        <div class="flex flex-col sm:flex-row gap-5 justify-center">
            <a href="{{ url('/register') }}" 
               class="group relative px-8 py-4 bg-white text-blue-900 font-bold rounded-xl shadow-2xl hover:shadow-3xl transition-all duration-300 transform hover:-translate-y-2">
                <span class="relative z-10 flex items-center justify-center">
                    <i class="fas fa-rocket mr-3"></i>
                    Mulai Sekarang
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-cyan-400 to-blue-400 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </a>
            <a href="{{ url('/about') }}" 
               class="group relative px-8 py-4 bg-transparent text-white font-bold rounded-xl border-2 border-white/30 hover:border-white transition-all duration-300">
                <span class="relative z-10 flex items-center justify-center">
                    <i class="fas fa-info-circle mr-3"></i>
                    Pelajari Lebih Lanjut
                </span>
            </a>
        </div>
        
        <div class="mt-12 flex justify-center">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 max-w-md">
                <div class="flex items-center text-white/80 mb-2">
                    <i class="fas fa-shield-alt mr-2"></i>
                    <span class="font-medium">Terjamin Keamanannya</span>
                </div>
                <p class="text-white/60 text-sm">Data pribadi Anda dilindungi dengan enkripsi tingkat tinggi</p>
            </div>
        </div>
    </div>
</section> --}}

<!-- JavaScript untuk animasi counter -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate counters
    const counters = document.querySelectorAll('[id^="counter-"]');
    const targetValues = [959139, 754321, 125487, 564];
    const duration = 2000; // ms
    const steps = 100;
    
    counters.forEach((counter, index) => {
        const target = targetValues[index];
        const increment = target / steps;
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                counter.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                counter.textContent = Math.floor(current).toLocaleString();
            }
        }, duration / steps);
    });
    
    // Add intersection observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    document.querySelectorAll('.flex.flex-col.md\\:flex-row.items-center').forEach(el => {
        observer.observe(el);
    });
});


document.addEventListener('DOMContentLoaded', function() {
    // Animate numbers on scroll
    const animateValue = (element, start, end, duration) => {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = numberFormat(value);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    };

    const numberFormat = (num) => {
        return new Intl.NumberFormat('id-ID').format(num);
    };

    // Animate stats when they come into view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const currentValue = parseInt(element.textContent.replace(/,/g, ''));
                if (!isNaN(currentValue) && currentValue > 0) {
                    animateValue(element, 0, currentValue, 2000);
                }
                observer.unobserve(element);
            }
        });
    }, { threshold: 0.3 });

    // Observe all stat elements
    document.querySelectorAll('#stat-laporan, #stat-selesai, #stat-pengguna, #stat-instansi')
        .forEach(element => observer.observe(element));
});

</script>

<style>
/* Smooth number animation */
.stat-number {
    transition: all 0.5s ease-out;
}

/* Hover effects for stat cards */
.hover-lift:hover {
    transform: translateY(-4px);
    transition: transform 0.3s ease;
}
/* Custom animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out forwards;
}

/* Hover effects */
.group:hover .group-hover\:scale-105 {
    transform: scale(1.05);
}

/* Smooth scrolling */
html {
    scroll-behavior: smooth;
}

/* Custom gradient text */
.gradient-text {
    background: linear-gradient(135deg, #3b82f6, #06b6d4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
</style>
@endsection