@extends('layouts.admin', [
    'active' => 'admin-reports',
    'page-title' => 'Laporan & Analitik',
    'page-description' => 'Analisis data dan laporan sistem pengaduan'
])

@section('title', 'Laporan & Analitik - Admin SIPMAS')

@section('styles')
<style>
    .stat-card {
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-2px);
    }
    .progress-bar {
        transition: width 0.6s ease;
    }
    @media print {
        .no-print {
            display: none !important;
        }
        .print-full {
            width: 100% !important;
        }
    }
</style>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header dengan Export Options -->
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 no-print">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Laporan & Analitik</h1>
                <p class="text-slate-600 mt-1">Analisis data dan statistik sistem pengaduan masyarakat</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button onclick="exportToPDF()" 
                        class="inline-flex items-center space-x-2 px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200">
                    <i class="fas fa-file-pdf"></i>
                    <span>Export PDF</span>
                </button>
                <button onclick="exportToExcel()" 
                        class="inline-flex items-center space-x-2 px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors duration-200">
                    <i class="fas fa-file-excel"></i>
                    <span>Export Excel</span>
                </button>
                <button onclick="window.print()" 
                        class="inline-flex items-center space-x-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-200">
                    <i class="fas fa-print"></i>
                    <span>Print</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
        <div class="stat-card bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">Total Pengaduan</p>
                    <p class="text-2xl font-bold mt-1">{{ $stats['total_pengaduan'] }}</p>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <i class="fas fa-clipboard-list text-xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-blue-100 text-sm">
                <i class="fas fa-chart-line mr-1"></i>
                <span>All Time</span>
            </div>
        </div>

        <div class="stat-card bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-green-100">Selesai</p>
                    <p class="text-2xl font-bold mt-1">{{ $stats['pengaduan_selesai'] }}</p>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <div class="w-full bg-white/20 rounded-full h-2">
                    <div class="bg-white h-2 rounded-full progress-bar" 
                         style="width: {{ $stats['total_pengaduan'] > 0 ? ($stats['pengaduan_selesai'] / $stats['total_pengaduan']) * 100 : 0 }}%"></div>
                </div>
                <p class="text-green-100 text-xs mt-2">
                    {{ $stats['total_pengaduan'] > 0 ? number_format(($stats['pengaduan_selesai'] / $stats['total_pengaduan']) * 100, 1) : 0 }}% Success Rate
                </p>
            </div>
        </div>

        <div class="stat-card bg-gradient-to-br from-yellow-500 to-yellow-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-yellow-100">Diproses</p>
                    <p class="text-2xl font-bold mt-1">{{ $stats['pengaduan_diproses'] }}</p>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <i class="fas fa-cog text-xl"></i>
                </div>
            </div>
            <div class="mt-4 text-yellow-100 text-sm">
                <i class="fas fa-clock mr-1"></i>
                <span>Dalam Proses</span>
            </div>
        </div>

        <div class="stat-card bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-purple-100">Total Users</p>
                    <p class="text-2xl font-bold mt-1">{{ $stats['total_users'] }}</p>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
            <div class="mt-4 text-purple-100 text-sm">
                <i class="fas fa-user-plus mr-1"></i>
                <span>Registered</span>
            </div>
        </div>

        <div class="stat-card bg-gradient-to-br from-indigo-500 to-indigo-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-indigo-100">Success Stories</p>
                    <p class="text-2xl font-bold mt-1">{{ $stats['success_stories'] }}</p>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <i class="fas fa-trophy text-xl"></i>
                </div>
            </div>
            <div class="mt-4 text-indigo-100 text-sm">
                <i class="fas fa-star mr-1"></i>
                <span>Active</span>
            </div>
        </div>

        <div class="stat-card bg-gradient-to-br from-cyan-500 to-cyan-600 text-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-cyan-100">Institusi</p>
                    <p class="text-2xl font-bold mt-1">{{ $stats['institutions'] }}</p>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <i class="fas fa-building text-xl"></i>
                </div>
            </div>
            <div class="mt-4 text-cyan-100 text-sm">
                <i class="fas fa-link mr-1"></i>
                <span>Connected</span>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top 5 Success Stories -->
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 print-full">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-slate-800">Top 5 Success Stories</h3>
                <div class="flex items-center space-x-2 text-slate-500">
                    <i class="fas fa-trophy"></i>
                </div>
            </div>
            <div class="space-y-4">
                @foreach($topPengaduan as $index => $story)
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg border border-slate-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-bold">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <p class="font-medium text-slate-800 text-sm">{{ Str::limit($story->judul, 40) }}</p>
                            <p class="text-slate-500 text-xs">{{ $story->pengaduan->user->name ?? '—' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="flex items-center space-x-1">
                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                            <span class="font-semibold text-slate-700 text-sm">{{ $story->rating }}</span>
                        </div>
                        <span class="text-xs text-slate-500 bg-slate-200 px-2 py-1 rounded-full">
                            {{ $story->response_time_days }} hari
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 print-full">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-slate-800">Aktivitas Terbaru</h3>
                <div class="flex items-center space-x-2 text-slate-500">
                    <i class="fas fa-history"></i>
                </div>
            </div>
            <div class="space-y-4">
                @foreach($recentPengaduan as $pengaduan)
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg border border-slate-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-cyan-400 rounded-full flex items-center justify-center text-white text-sm font-bold">
                            {{ strtoupper(substr($pengaduan->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-medium text-slate-800">{{ Str::limit($pengaduan->judul, 50) }}</p>
                            <p class="text-slate-500 text-sm">{{ $pengaduan->user->name ?? '—' }} • {{ $pengaduan->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-3 py-1 rounded-full text-xs font-medium 
                            {{ $pengaduan->status == 'menunggu' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : '' }}
                            {{ $pengaduan->status == 'diproses' ? 'bg-blue-100 text-blue-800 border border-blue-200' : '' }}
                            {{ $pengaduan->status == 'selesai' ? 'bg-green-100 text-green-800 border border-green-200' : '' }}
                            {{ $pengaduan->status == 'ditolak' ? 'bg-red-100 text-red-800 border border-red-200' : '' }}">
                            {{ ucfirst($pengaduan->status) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Detailed Statistics -->
    <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6 print-full">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-slate-800">Statistik Detail</h3>
            <div class="flex items-center space-x-2 text-slate-500">
                <i class="fas fa-chart-bar"></i>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-medium text-slate-700 mb-4">Distribusi Kategori Pengaduan</h4>
                <div class="space-y-3">
                    @foreach($totalByKategori as $item)
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600 capitalize">{{ $item->kategori }}</span>
                        <div class="flex items-center space-x-2">
                            <div class="w-20 bg-slate-200 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full" 
                                     style="width: {{ $stats['total_pengaduan'] > 0 ? ($item->total / $stats['total_pengaduan']) * 100 : 0 }}%"></div>
                            </div>
                            <span class="text-sm font-medium text-slate-700 w-8 text-right">{{ $item->total }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div>
                <h4 class="font-medium text-slate-700 mb-4">Distribusi Status Pengaduan</h4>
                <div class="space-y-3">
                    @foreach($totalByStatus as $item)
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600 capitalize">{{ $item->status }}</span>
                        <div class="flex items-center space-x-2">
                            <div class="w-20 bg-slate-200 rounded-full h-2">
                                <div class="h-2 rounded-full 
                                    {{ $item->status == 'menunggu' ? 'bg-yellow-500' : '' }}
                                    {{ $item->status == 'diproses' ? 'bg-blue-500' : '' }}
                                    {{ $item->status == 'selesai' ? 'bg-green-500' : '' }}
                                    {{ $item->status == 'ditolak' ? 'bg-red-500' : '' }}" 
                                     style="width: {{ $stats['total_pengaduan'] > 0 ? ($item->total / $stats['total_pengaduan']) * 100 : 0 }}%"></div>
                            </div>
                            <span class="text-sm font-medium text-slate-700 w-8 text-right">{{ $item->total }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        animateProgressBars();
    });

    function animateProgressBars() {
        const progressBars = document.querySelectorAll('.progress-bar');
        progressBars.forEach(bar => {
            const width = bar.style.width;
            bar.style.width = '0';
            setTimeout(() => {
                bar.style.width = width;
            }, 100);
        });
    }

    function exportToPDF() {
        Swal.fire({
            title: 'Generating PDF...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // AJAX request to generate PDF
        fetch('{{ route("admin.reports.export-pdf") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            Swal.close();
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'PDF Siap!',
                    html: `File <strong>${data.filename}</strong> berhasil di-generate.<br><br>
                           <small>Fitur download akan tersedia setelah instalasi library PDF.</small>`,
                    confirmButtonText: 'Mengerti'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: data.message
                });
            }
        })
        .catch(error => {
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan saat generate PDF'
            });
        });
    }

    function exportToExcel() {
        Swal.fire({
            title: 'Generating Excel...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // AJAX request to generate Excel
        fetch('{{ route("admin.reports.export-excel") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            Swal.close();
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Excel Siap!',
                    html: `File <strong>${data.filename}</strong> berhasil di-generate.<br><br>
                           <small>Fitur download akan tersedia setelah instalasi library Excel.</small>`,
                    confirmButtonText: 'Mengerti'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: data.message
                });
            }
        })
        .catch(error => {
            Swal.close();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan saat generate Excel'
            });
        });
    }
</script>
@endsection