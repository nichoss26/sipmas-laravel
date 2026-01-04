@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800 mb-2">Detail Pengaduan</h1>
        <div class="h-1 w-20 bg-gradient-to-r from-slate-700 to-slate-500 rounded-full"></div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-slate-200">
        <!-- Status Badge -->
        <div class="px-6 py-4 bg-gradient-to-r from-slate-800 via-slate-700 to-slate-800">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                {{ $pengaduan->status === 'selesai' ? 'bg-green-100 text-green-800' : 
                   ($pengaduan->status === 'diproses' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                Status: {{ ucfirst($pengaduan->status) }}
            </span>
        </div>
        
        <!-- Content -->
        <div class="p-6">
            <!-- Grid Layout for Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Left Column -->
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Judul Pengaduan</h3>
                        <p class="mt-1 text-lg font-medium text-slate-800">{{ $pengaduan->judul }}</p>
                    </div>
                    
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Kategori</h3>
                        <p class="mt-1 text-slate-700">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                {{ ucfirst($pengaduan->kategori) }}
                            </span>
                        </p>
                    </div>

                    
                    
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Lokasi</h3>
                        <p class="mt-1 text-slate-700 flex items-center">
                            <svg class="w-4 h-4 mr-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $pengaduan->lokasi }}
                        </p>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Tanggal Dibuat</h3>
                        <p class="mt-1 text-slate-700 flex items-center">
                            <svg class="w-4 h-4 mr-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $pengaduan->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                    
                    <div>
                        <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide">Tanggal Ditanggapi</h3>
                        <p class="mt-1 text-slate-700 flex items-center">
                            <svg class="w-4 h-4 mr-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $pengaduan->ditanggapi_pada ? $pengaduan->ditanggapi_pada->format('d M Y H:i') : 'Belum ditanggapi' }}
                        </p>
                    </div>
                </div>
            </div>


            <div class="mb-6">
                <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Institusi Pengaduan</h3>
                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                    <p class="text-slate-700 leading-relaxed">{{ $pengaduan->institution->nama }}</p>
                </div>
            
            </div>
            
            <!-- Description Section -->
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Deskripsi Pengaduan</h3>
                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                    <p class="text-slate-700 leading-relaxed">{{ $pengaduan->deskripsi }}</p>
                </div>
            
            </div>
            
            <!-- Response Section -->
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Tanggapan</h3>
                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">
                    <p class="text-slate-700 leading-relaxed">{{ $pengaduan->tanggapan ?? 'Belum ada tanggapan' }}</p>
                </div>
            </div>
            
            <!-- Image Section -->
            @if($pengaduan->gambar)
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-slate-500 uppercase tracking-wide mb-2">Gambar</h3>
                <div class="border border-slate-200 rounded-lg overflow-hidden inline-block">
                    <img src="{{ asset('storage/' . $pengaduan->gambar) }}" 
                         alt="Gambar Pengaduan" 
                         class="max-w-full h-auto max-h-80 object-cover">
                </div>
            </div>
            @endif
            
            
            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('pengaduan.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white font-medium rounded-lg transition duration-150 ease-in-out shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali ke Daftar
                </a>
                
                <!-- Optional: Add more actions if needed -->
                <!--
                <button class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-150 ease-in-out shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Edit
                </button>
                -->
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom styles for better visual hierarchy */
    .bg-slate-50 {
        background-color: #f8fafc;
    }
</style>
@endsection