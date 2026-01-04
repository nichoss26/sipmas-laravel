@extends('layouts.admin', [
    'active' => 'admin-pengaduan',
    'page-title' => 'Detail Pengaduan',
    'page-description' => 'Lihat detail pengaduan dari masyarakat'
])

@section('title', 'Detail Pengaduan - Admin SIPMAS')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Card -->
        <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-slate-800 via-slate-900 to-slate-800 px-6 py-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-white">{{ $pengaduan->judul }}</h1>
                    <span class="px-3 py-1 rounded-full text-sm font-medium 
                        {{ $pengaduan->status == 'menunggu' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $pengaduan->status == 'diproses' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $pengaduan->status == 'selesai' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $pengaduan->status == 'ditolak' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($pengaduan->status) }}
                    </span>
                </div>
            </div>
            
            <!-- Content -->
            <div class="p-6">
                <!-- Informasi Pengaduan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Kategori</h3>
                            <p class="mt-1 text-slate-800">{{ ucfirst($pengaduan->kategori) }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Lokasi</h3>
                            <p class="mt-1 text-slate-800">{{ $pengaduan->lokasi }}</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Pelapor</h3>
                            <p class="mt-1 text-slate-800">{{ $pengaduan->user->name ?? '—' }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Tanggal Dibuat</h3>
                            <p class="mt-1 text-slate-800">{{ $pengaduan->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Deskripsi Pengaduan</h3>
                    <div class="bg-slate-50 rounded-lg p-4 border border-slate-200">
                        <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $pengaduan->deskripsi }}</p>
                    </div>
                </div>

                <!-- Gambar (jika ada) -->
                @if($pengaduan->gambar)
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Lampiran Gambar</h3>
                    <div class="bg-slate-50 rounded-lg p-4 border border-slate-200">
                        <img src="{{ asset('storage/' . $pengaduan->gambar) }}" 
                             alt="Lampiran pengaduan" 
                             class="max-w-full h-auto rounded-lg shadow-sm max-h-96 object-contain">
                    </div>
                </div>
                @endif

                <!-- Tanggapan (jika ada) -->
                @if($pengaduan->tanggapan)
                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Tanggapan</h3>
                    <div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
                        <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $pengaduan->tanggapan }}</p>
                        @if($pengaduan->ditanggapi_pada)
                        <p class="text-sm text-slate-500 mt-2">
                            Ditanggapi pada: {{ $pengaduan->ditanggapi_pada->format('d M Y, H:i') }}
                        </p>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Admin Actions -->
        @if(auth()->user()->role === 'admin')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Update Status Form -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Update Status</h3>
                <form method="POST" action="{{ route('admin.pengaduan.updateStatus', $pengaduan) }}">
                    @csrf
                    @method('PATCH')
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                            <select name="status" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300">
                                <option value="menunggu" {{ $pengaduan->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ $pengaduan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-cyan-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-blue-500/25 font-medium">
                            Update Status
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tanggapan Form -->
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Berikan Tanggapan</h3>
                <form method="POST" action="{{ route('admin.pengaduan.respond', $pengaduan) }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Tanggapan</label>
                            <textarea name="tanggapan" rows="4" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-300" placeholder="Tulis tanggapan Anda di sini...">{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-emerald-400 text-white py-2 px-4 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-green-500/25 font-medium">
                            Submit Tanggapan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex flex-wrap gap-4">
            <a href="{{ route('admin.pengaduan.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Daftar
            </a>
            
            @if($pengaduan->status !== 'selesai')
            <form action="{{ route('admin.pengaduan.markComplete', $pengaduan) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <button type="submit" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                    <i class="fas fa-check mr-2"></i>
                    Tandai Selesai
                </button>
            </form>
            @endif

            <form action="{{ route('admin.pengaduan.destroy', $pengaduan) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        onclick="return confirm('Yakin ingin menghapus pengaduan ini?')"
                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                    <i class="fas fa-trash mr-2"></i>
                    Hapus Pengaduan
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection