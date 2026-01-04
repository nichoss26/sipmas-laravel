@extends('layouts.app', ['active' => 'success-stories'])

@section('title', $successStory->judul . ' - Success Stories - SIPMAS')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50/30 py-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-slate-800 to-blue-900 text-white py-16">
        <div class="max-w-4xl mx-auto px-6">
            <div class="flex items-center space-x-4 mb-4">
                <a href="{{ route('success-stories.index') }}" 
                   class="inline-flex items-center space-x-2 text-blue-200 hover:text-white transition-colors duration-200">
                    <i class="fas fa-arrow-left"></i>
                    <span class="text-sm font-medium">Kembali ke Success Stories</span>
                </a>
                <span class="text-blue-300">•</span>
                <span class="px-3 py-1 bg-white/10 rounded-full text-sm">
                    {{ $successStory->kategori }}
                </span>
            </div>

            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h1 class="text-3xl md:text-4xl font-bold mb-4 text-white leading-tight">
                        {{ $successStory->judul }}
                    </h1>
                    
                    <div class="flex flex-wrap items-center gap-4 text-blue-200 text-sm">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ $successStory->lokasi }}</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-clock"></i>
                            <span>Diselesaikan dalam {{ $successStory->response_time_days }} hari</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-calendar"></i>
                            <span>{{ $successStory->created_at->translatedFormat('d F Y') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Rating Box -->
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 text-center min-w-[120px]">
                    <div class="flex items-center justify-center space-x-1 mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($successStory->rating))
                                <i class="fas fa-star text-amber-400 text-sm"></i>
                            @elseif($i - 0.5 <= $successStory->rating)
                                <i class="fas fa-star-half-alt text-amber-400 text-sm"></i>
                            @else
                                <i class="far fa-star text-amber-400 text-sm"></i>
                            @endif
                        @endfor
                    </div>
                    <div class="text-2xl font-bold text-white">{{ $successStory->rating }}</div>
                    <div class="text-blue-200 text-xs">Rating</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="max-w-4xl mx-auto px-6 -mt-8">
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
                    <!-- Story Icon -->
                    <div class="flex items-center justify-center w-20 h-20 bg-{{ $successStory->color }}-100 rounded-2xl mb-6 mx-auto">
                        <i class="{{ $successStory->icon }} text-{{ $successStory->color }}-600 text-2xl"></i>
                    </div>

                    <!-- Story Description -->
                    <div class="prose prose-lg max-w-none">
                        <p class="text-gray-700 text-lg leading-relaxed mb-6">
                            "{{ $successStory->deskripsi }}"
                        </p>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-200 my-8"></div>

                    <!-- Story Details -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <h3 class="font-semibold text-gray-900 text-lg mb-4">Detail Pengaduan</h3>
                            
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-tag text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Kategori</p>
                                    <p class="font-medium text-gray-900">{{ $successStory->kategori }}</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Lokasi</p>
                                    <p class="font-medium text-gray-900">{{ $successStory->lokasi }}</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-amber-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-clock text-amber-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Waktu Penyelesaian</p>
                                    <p class="font-medium text-gray-900">{{ $successStory->response_time_days }} hari</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="font-semibold text-gray-900 text-lg mb-4">Status</h3>
                            
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-emerald-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check-circle text-emerald-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Status</p>
                                    <p class="font-medium text-gray-900">Berhasil Diselesaikan</p>
                                </div>
                            </div>

                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-star text-purple-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Tingkat Kepuasan</p>
                                    <p class="font-medium text-gray-900">
                                        @if($successStory->rating >= 4.5)
                                            Sangat Puas
                                        @elseif($successStory->rating >= 4.0)
                                            Puas
                                        @elseif($successStory->rating >= 3.0)
                                            Cukup Puas
                                        @else
                                            Kurang Puas
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <!-- User Info -->
                            @if($successStory->pengaduan && $successStory->pengaduan->user)
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center text-xs text-white font-bold">
                                        {{ strtoupper(substr($successStory->pengaduan->user->name, 0, 1)) }}
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Dilaporkan Oleh</p>
                                    <p class="font-medium text-gray-900">{{ $successStory->pengaduan->user->name }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                {{-- <!-- Share Story -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <h3 class="font-semibold text-gray-900 mb-4">Bagikan Cerita Ini</h3>
                    <div class="flex space-x-3">
                        <button class="flex-1 py-2 px-3 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors duration-200 flex items-center justify-center space-x-2">
                            <i class="fab fa-facebook-f"></i>
                            <span>Share</span>
                        </button>
                        <button class="flex-1 py-2 px-3 bg-blue-400 text-white rounded-lg text-sm font-medium hover:bg-blue-500 transition-colors duration-200 flex items-center justify-center space-x-2">
                            <i class="fab fa-twitter"></i>
                            <span>Tweet</span>
                        </button>
                    </div>
                </div> --}}

                <!-- Related Stories -->
                @if($relatedStories->count() > 0)
                <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
                    <h3 class="font-semibold text-gray-900 mb-4">Cerita Serupa</h3>
                    <div class="space-y-4">
                        @foreach($relatedStories as $related)
                        <a href="{{ route('success-stories.show', $related->id) }}" 
                           class="block p-3 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-all duration-200 group">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-{{ $related->color }}-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="{{ $related->icon }} text-{{ $related->color }}-600 text-xs"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate group-hover:text-blue-600">
                                        {{ $related->judul }}
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $related->lokasi }}</p>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- CTA Create Story -->
                @auth
                <div class="bg-gradient-to-r from-blue-600 to-cyan-600 rounded-2xl p-6 text-white text-center">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-trophy text-white"></i>
                    </div>
                    <h3 class="font-semibold mb-2">Bagikan Ceritamu</h3>
                    <p class="text-blue-100 text-sm mb-4">
                        Punya pengaduan yang berhasil diselesaikan?
                    </p>
                    <a href="{{ route('success-stories.create') }}" 
                       class="inline-flex items-center space-x-2 px-4 py-2 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition-colors duration-200 text-sm">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Success Story</span>
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </div>
</div>

<style>
.prose {
    line-height: 1.75;
}
.prose p {
    margin-bottom: 1.25em;
}
</style>
@endsection