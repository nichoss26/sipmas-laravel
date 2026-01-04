@extends('layouts.institution')

@section('title', 'Detail Pengaduan #' . $pengaduan->id)

@section('actions')
<div class="flex items-center space-x-2">
    <a href="{{ route('institution.pengaduan.index') }}" 
       class="px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 
              hover:bg-gray-50 inline-flex items-center">
        <i class="fas fa-arrow-left mr-2"></i> Kembali
    </a>
    
    @if($pengaduan->status != 'selesai' && $pengaduan->status != 'ditolak')
    <div class="relative" x-data="{ open: false }">
        <button @click="open = !open" 
                class="px-3 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium 
                       hover:bg-blue-700 inline-flex items-center">
            <i class="fas fa-cog mr-2"></i> Aksi
            <i class="fas fa-chevron-down ml-1 text-xs"></i>
        </button>
        
        <div x-show="open" @click.away="open = false" 
             x-cloak
             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50 border border-gray-200">
            <button type="button" onclick="showQuickStatusModal('diproses')" 
                    class="flex items-center w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-blue-50">
                <i class="fas fa-play-circle mr-3"></i> Tandai Diproses
            </button>
            <button type="button" onclick="showQuickStatusModal('selesai')" 
                    class="flex items-center w-full text-left px-4 py-2 text-sm text-green-600 hover:bg-green-50">
                <i class="fas fa-check-circle mr-3"></i> Tandai Selesai
            </button>
            <button type="button" onclick="showQuickStatusModal('ditolak')" 
                    class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                <i class="fas fa-times-circle mr-3"></i> Tandai Ditolak
            </button>
        </div>
    </div>
    @endif
</div>
@endsection

@section('breadcrumbs')
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-2">
        <li class="inline-flex items-center">
            <a href="{{ route('institution.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                <i class="fas fa-home mr-2"></i>
                Dashboard
            </a>
        </li>
        <li>
            <div class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                <a href="{{ route('institution.pengaduan.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600">
                    Pengaduan
                </a>
            </div>
        </li>
        <li aria-current="page">
            <div class="flex items-center">
                <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                <span class="ml-1 text-sm font-medium text-gray-500">Detail #{{ $pengaduan->id }}</span>
            </div>
        </li>
    </ol>
</nav>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Pengaduan Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Pengaduan Card -->
        <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $pengaduan->judul }}</h2>
                    <div class="flex items-center space-x-3 mt-1">
                        <span class="px-3 py-1 text-xs font-medium rounded-full 
                            {{ $pengaduan->status == 'menunggu' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : 
                               ($pengaduan->status == 'diproses' ? 'bg-blue-100 text-blue-800 border border-blue-200' : 
                               ($pengaduan->status == 'selesai' ? 'bg-green-100 text-green-800 border border-green-200' : 
                               ($pengaduan->status == 'ditolak' ? 'bg-red-100 text-red-800 border border-red-200' : 
                               'bg-gray-100 text-gray-800 border border-gray-200'))) }}">
                            {{ ucfirst($pengaduan->status) }}
                        </span>
                        <span class="text-sm text-gray-600">
                            <i class="fas fa-calendar-alt mr-1"></i>
                            {{ $pengaduan->created_at->format('d F Y, H:i') }}
                        </span>
                        <span class="text-sm px-2 py-1 bg-gray-100 text-gray-700 rounded">
                            {{ ucfirst($pengaduan->kategori) }}
                        </span>
                    </div>
                </div>
                <div class="text-sm text-gray-500">
                    ID: #{{ $pengaduan->id }}
                </div>
            </div>

            <!-- Body -->
            <div class="p-6">
                <!-- Deskripsi -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fas fa-align-left mr-2 text-blue-500"></i>
                        Deskripsi Pengaduan
                    </h3>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <p class="text-gray-700 whitespace-pre-line">{{ $pengaduan->deskripsi }}</p>
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-3 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                            Informasi Pengaduan
                        </h4>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Kategori</span>
                                <span class="text-sm font-medium text-gray-900">
                                    {{ ucfirst($pengaduan->kategori) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Lokasi</span>
                                <span class="text-sm font-medium text-gray-900">
                                    <i class="fas fa-map-marker-alt mr-1 text-gray-400"></i>
                                    {{ $pengaduan->lokasi }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Tanggal Dibuat</span>
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $pengaduan->created_at->format('d/m/Y H:i') }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Terakhir Diupdate</span>
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $pengaduan->updated_at->format('d/m/Y H:i') }}
                                </span>
                            </div>
                            @if($pengaduan->ditanggapi_pada)
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Ditanggapi Pada</span>
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $pengaduan->ditanggapi_pada->format('d/m/Y H:i') }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <h4 class="text-sm font-medium text-gray-700 mb-3 flex items-center">
                            <i class="fas fa-user mr-2 text-blue-500"></i>
                            Informasi Pengadu
                        </h4>
                        <div class="flex items-center mb-3">
                            <div class="h-10 w-10 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-user text-gray-600"></i>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">{{ $pengaduan->user->name }}</div>
                                <div class="text-sm text-gray-600">{{ $pengaduan->user->email }}</div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Bergabung</span>
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $pengaduan->user->created_at->format('d/m/Y') }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Total Pengaduan</span>
                                <span class="text-sm font-medium text-gray-900">
                                    {{ $pengaduan->user->pengaduan->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gambar (jika ada) -->
                @if($pengaduan->gambar)
                <div class="mb-6">
                    <h4 class="text-sm font-medium text-gray-700 mb-3 flex items-center">
                        <i class="fas fa-image mr-2 text-blue-500"></i>
                        Lampiran Gambar
                    </h4>
                    <div class="flex space-x-4 overflow-x-auto pb-2">
                        <a href="{{ asset('storage/' . $pengaduan->gambar) }}" target="_blank" 
                           class="flex-shrink-0 group relative">
                            <img src="{{ asset('storage/' . $pengaduan->gambar) }}" 
                                 alt="Lampiran pengaduan" 
                                 class="h-48 w-auto rounded-lg border border-gray-300 object-cover group-hover:opacity-90 transition-opacity">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all rounded-lg"></div>
                        </a>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Klik gambar untuk melihat ukuran penuh</p>
                </div>
                @endif

                <!-- Tanggapan (jika ada) -->
                @if($pengaduan->tanggapan)
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-green-800 mb-2 flex items-center">
                        <i class="fas fa-comment-dots mr-2"></i>
                        Tanggapan Resmi
                    </h4>
                    <div class="prose max-w-none">
                        <p class="text-green-700 whitespace-pre-line">{{ $pengaduan->tanggapan }}</p>
                    </div>
                    @if($pengaduan->admin)
                    <div class="flex items-center text-xs text-green-600 mt-3">
                        <i class="fas fa-user-shield mr-1"></i>
                        Ditanggapi oleh: {{ $pengaduan->admin->name }}
                        @if($pengaduan->ditanggapi_pada)
                        pada {{ $pengaduan->ditanggapi_pada->format('d/m/Y H:i') }}
                        @endif
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <!-- Timeline -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-stream mr-2 text-blue-500"></i>
                Timeline Pengaduan
            </h3>
            <div class="space-y-6">
                @foreach($timeline as $item)
                <div class="flex">
                    <div class="flex flex-col items-center mr-4">
                        <div class="h-10 w-10 rounded-full flex items-center justify-center 
                            {{ $item['color'] == 'blue' ? 'bg-blue-100 text-blue-600 border-2 border-blue-200' : 
                               ($item['color'] == 'green' ? 'bg-green-100 text-green-600 border-2 border-green-200' : 
                               ($item['color'] == 'yellow' ? 'bg-yellow-100 text-yellow-600 border-2 border-yellow-200' : 
                               ($item['color'] == 'red' ? 'bg-red-100 text-red-600 border-2 border-red-200' : 
                               'bg-gray-100 text-gray-600 border-2 border-gray-200'))) }}">
                            <i class="fas fa-{{ $item['icon'] }}"></i>
                        </div>
                        @if(!$loop->last)
                        <div class="h-full w-0.5 bg-gray-200 mt-2"></div>
                        @endif
                    </div>
                    <div class="flex-1 pb-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-medium text-gray-900">{{ $item['status'] }}</h4>
                                <p class="text-sm text-gray-600 mt-1">{{ $item['description'] }}</p>
                            </div>
                            @if($item['time'])
                            <span class="text-sm text-gray-500 whitespace-nowrap bg-gray-50 px-3 py-1 rounded-full">
                                {{ $item['time']->format('d/m/Y H:i') }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right Column: Actions & Info -->
    <div class="space-y-6">
        <!-- Status Update Form -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-edit mr-2 text-blue-500"></i>
                Update Status
            </h3>
            
            <form method="POST" action="{{ route('institution.pengaduan.update-status', $pengaduan->id) }}" 
                  id="statusForm" class="space-y-4">
                @csrf
                
                <div class="space-y-4">
                    <!-- Status Select -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status Baru</label>
                        <select name="status" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm 
                                       focus:ring-blue-500 focus:border-blue-500"
                                id="statusSelect"
                                required>
                            <option value="menunggu" {{ $pengaduan->status == 'menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>
                            <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>
                            <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                            <option value="ditolak" {{ $pengaduan->status == 'ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>
                        </select>
                    </div>

                    <!-- Tanggapan Textarea -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggapan</label>
                        <textarea name="tanggapan" 
                                  rows="6" 
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm 
                                         focus:ring-blue-500 focus:border-blue-500"
                                  id="tanggapanInput"
                                  placeholder="Berikan tanggapan atau penjelasan mengenai penanganan pengaduan ini..."
                                  required>{{ old('tanggapan', $pengaduan->tanggapan) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Wajib diisi untuk status Selesai atau Ditolak</p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white font-medium py-2.5 px-4 rounded-lg 
                                   hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 
                                   transition-colors flex items-center justify-center">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </form>

            <!-- Quick Status Buttons -->
            <div class="border-t border-gray-200 pt-4 mt-6">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Aksi Cepat</h4>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="quickUpdate('diproses')" 
                            class="text-left px-4 py-3 text-sm bg-blue-50 text-blue-700 
                                   rounded-lg hover:bg-blue-100 transition-colors border border-blue-200">
                        <div class="flex items-center">
                            <i class="fas fa-play-circle mr-2"></i>
                            <div>
                                <div class="font-medium">Diproses</div>
                                <div class="text-xs opacity-75">Tandai sedang ditangani</div>
                            </div>
                        </div>
                    </button>
                    
                    <button type="button" onclick="quickUpdate('selesai')" 
                            class="text-left px-4 py-3 text-sm bg-green-50 text-green-700 
                                   rounded-lg hover:bg-green-100 transition-colors border border-green-200">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <div>
                                <div class="font-medium">Selesai</div>
                                <div class="text-xs opacity-75">Tandai selesai</div>
                            </div>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <!-- Institution Info -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-building mr-2 text-blue-500"></i>
                Info Institusi
            </h3>
            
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
                        <p class="font-medium text-gray-900 truncate-1-line">{{ $institution->nama }}</p>
                        <p class="text-sm text-gray-600">{{ $institution->jenis_label }}</p>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Status</span>
                        <span class="px-2 py-1 text-xs font-medium rounded-full 
                            {{ $institution->is_active ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200' }}">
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
                        <span class="text-sm text-gray-600">Bergabung</span>
                        <span class="text-sm font-medium text-gray-900">{{ $institution->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
                
                <div class="pt-3 border-t border-gray-200">
                    <a href="{{ route('institution.profile') }}" 
                       class="flex items-center justify-center space-x-2 px-4 py-2 bg-gray-100 text-gray-700 
                              rounded-lg font-medium hover:bg-gray-200 transition-colors w-full">
                        <i class="fas fa-cog"></i>
                        <span>Kelola Profil</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Additional Actions -->
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-tools mr-2 text-blue-500"></i>
                Aksi Lainnya
            </h3>
            
            <div class="space-y-2">
                <a href="{{ route('institution.pengaduan.index') }}" 
                   class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg 
                          hover:bg-gray-100 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-gray-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-list text-gray-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Lihat Semua Pengaduan</p>
                            <p class="text-sm text-gray-600">Kembali ke daftar</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                </a>
                
                @if($pengaduan->gambar)
                <a href="{{ asset('storage/' . $pengaduan->gambar) }}" target="_blank" 
                   class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg 
                          hover:bg-gray-100 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-download text-blue-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Download Gambar</p>
                            <p class="text-sm text-gray-600">Lampiran pengaduan</p>
                        </div>
                    </div>
                    <i class="fas fa-external-link-alt text-gray-400"></i>
                </a>
                @endif
                
                <button type="button" onclick="printPage()" 
                        class="w-full flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg 
                               hover:bg-gray-100 transition-colors text-left">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-print text-green-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Cetak Laporan</p>
                            <p class="text-sm text-gray-600">Detail pengaduan</p>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right text-gray-400"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Quick Status Modal -->
<div id="quickStatusModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md mx-4">
        <div class="p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-2" id="modalTitle"></h3>
            <p class="text-sm text-gray-600 mb-4" id="modalDescription"></p>
            
            <textarea id="quickTanggapan" 
                      rows="4" 
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-4 
                             focus:ring-blue-500 focus:border-blue-500"
                      placeholder="Berikan tanggapan..."></textarea>
            
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="hideQuickStatusModal()" 
                        class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium 
                               text-gray-700 hover:bg-gray-50">
                    Batal
                </button>
                <button type="button" id="modalConfirmBtn" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium 
                               hover:bg-blue-700">
                    Konfirmasi
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentStatus = '';

function quickUpdate(status) {
    currentStatus = status;
    
    const modal = document.getElementById('quickStatusModal');
    const title = document.getElementById('modalTitle');
    const description = document.getElementById('modalDescription');
    const confirmBtn = document.getElementById('modalConfirmBtn');
    
    if (status === 'diproses') {
        title.textContent = 'Tandai sebagai Diproses';
        description.textContent = 'Pengaduan akan ditandai sebagai sedang dalam penanganan. Berikan tanggapan jika diperlukan.';
        confirmBtn.className = 'px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700';
    } else if (status === 'selesai') {
        title.textContent = 'Tandai sebagai Selesai';
        description.textContent = 'Pengaduan akan ditandai sebagai selesai. Harap berikan tanggapan untuk pengadu.';
        confirmBtn.className = 'px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700';
    } else if (status === 'ditolak') {
        title.textContent = 'Tandai sebagai Ditolak';
        description.textContent = 'Pengaduan akan ditandai sebagai ditolak. Harap berikan alasan penolakan.';
        confirmBtn.className = 'px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700';
    }
    
    modal.classList.remove('hidden');
    document.getElementById('quickTanggapan').focus();
}

function showQuickStatusModal(status) {
    quickUpdate(status);
}

function hideQuickStatusModal() {
    document.getElementById('quickStatusModal').classList.add('hidden');
    document.getElementById('quickTanggapan').value = '';
    currentStatus = '';
}

document.getElementById('modalConfirmBtn').addEventListener('click', function() {
    const statusSelect = document.getElementById('statusSelect');
    const tanggapanInput = document.getElementById('tanggapanInput');
    const quickTanggapan = document.getElementById('quickTanggapan');
    
    statusSelect.value = currentStatus;
    tanggapanInput.value = quickTanggapan.value || 'Pengaduan telah diproses.';
    
    document.getElementById('statusForm').submit();
});

// Validation for status form
document.getElementById('statusForm').addEventListener('submit', function(e) {
    const statusSelect = document.getElementById('statusSelect');
    const tanggapanInput = document.getElementById('tanggapanInput');
    const status = statusSelect.value;
    
    if ((status === 'selesai' || status === 'ditolak') && !tanggapanInput.value.trim()) {
        e.preventDefault();
        alert('Harap berikan tanggapan untuk status ' + status + '.');
        tanggapanInput.focus();
        return false;
    }
    
    return true;
});

function printPage() {
    window.print();
}

// Auto-resize textarea
const textarea = document.getElementById('tanggapanInput');
textarea.addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = (this.scrollHeight) + 'px';
});
</script>

<style>
@media print {
    nav, footer, .no-print, .actions, .breadcrumbs {
        display: none !important;
    }
    
    body {
        font-size: 12pt;
        color: #000 !important;
        background: #fff !important;
    }
    
    .bg-white {
        background: #fff !important;
        border: 1px solid #000 !important;
    }
    
    .shadow, .rounded-xl {
        box-shadow: none !important;
        border-radius: 0 !important;
    }
    
    .grid {
        display: block !important;
    }
    
    .lg\:col-span-2 {
        width: 100% !important;
    }
    
    .space-y-6 > * + * {
        margin-top: 20pt !important;
    }
}

.truncate-1-line {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

#quickStatusModal {
    animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>
@endsection