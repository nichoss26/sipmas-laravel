@extends('layouts.app', ['active' => 'success-stories'])

@section('title', 'Success Stories - SIPMAS')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50/30">
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-slate-800 to-blue-900 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-white/10 rounded-3xl flex items-center justify-center mx-auto mb-6 backdrop-blur-sm">
                    <i class="fas fa-trophy text-2xl text-yellow-300"></i>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4">
                    Success <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-amber-400">Stories</span>
                </h1>
                <p class="text-xl text-blue-200 max-w-3xl mx-auto mb-8 leading-relaxed">
                    Inspirasi dari pengaduan masyarakat yang berhasil diselesaikan dengan baik
                </p>
                
                <!-- Stats Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 text-center">
                        <div class="text-2xl md:text-3xl font-bold text-white mb-1">{{ $stats['total'] }}</div>
                        <div class="text-blue-200 text-sm">Total Stories</div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 text-center">
                        <div class="text-2xl md:text-3xl font-bold text-white mb-1">{{ number_format($stats['average_rating'], 1) }}/5</div>
                        <div class="text-blue-200 text-sm">Rating Rata-rata</div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 text-center">
                        <div class="text-2xl md:text-3xl font-bold text-white mb-1">{{ number_format($stats['average_response_time']) }} hari</div>
                        <div class="text-blue-200 text-sm">Waktu Respons</div>
                    </div>
                    
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 text-center">
                        <div class="text-2xl md:text-3xl font-bold text-white mb-1">{{ $stats['categories_count'] }}</div>
                        <div class="text-blue-200 text-sm">Kategori</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 -mt-8">
        <!-- Action Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Cerita Sukses Terbaru</h2>
                <p class="text-gray-600 mt-1">Lihat bagaimana pengaduan membawa perubahan positif</p>
            </div>
            
            @auth
            <a href="{{ route('success-stories.create') }}" 
               class="inline-flex items-center space-x-2 bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-lg">
                <i class="fas fa-plus"></i>
                <span>Buat Success Story</span>
            </a>
            @endauth
        </div>

        <!-- Stories Grid -->
        @if($successStories->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach($successStories as $story)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-xl hover:-translate-y-2 group">
                    <!-- Story Header -->
                    <div class="relative">
                        <!-- Category Badge -->
                        <div class="absolute top-4 left-4 z-10">
                            <span class="px-3 py-1 bg-white/90 backdrop-blur-sm rounded-full text-xs font-semibold text-gray-700">
                                {{ $story->kategori }}
                            </span>
                        </div>
                        
                        <!-- Icon Container -->
                        <div class="bg-gradient-to-br from-{{ $story->color }}-500 to-{{ $story->color }}-600 h-32 flex items-center justify-center">
                            <i class="{{ $story->icon }} text-white text-3xl"></i>
                        </div>
                    </div>

                    <!-- Story Content -->
                    <div class="p-6">
                        <h3 class="font-bold text-gray-900 text-lg mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors">
                            <a href="{{ route('success-stories.show', $story->id) }}" class="hover:underline">
                                {{ $story->judul }}
                            </a>
                        </h3>
                        
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3 leading-relaxed">
                            {{ Str::limit($story->deskripsi, 120) }}
                        </p>

                        <!-- Story Meta -->
                        <div class="space-y-3">
                            <!-- Location & Time -->
                            <div class="flex items-center justify-between text-sm text-gray-500">
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-map-marker-alt text-gray-400"></i>
                                        <span>{{ $story->lokasi }}</span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-clock text-gray-400"></i>
                                        <span>{{ $story->response_time_days }} hari</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Rating -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($story->rating))
                                            <i class="fas fa-star text-amber-400 text-sm"></i>
                                        @elseif($i - 0.5 <= $story->rating)
                                            <i class="fas fa-star-half-alt text-amber-400 text-sm"></i>
                                        @else
                                            <i class="far fa-star text-amber-400 text-sm"></i>
                                        @endif
                                    @endfor
                                    <span class="text-sm font-medium text-gray-700 ml-1">{{ $story->rating }}</span>
                                </div>
                                
                                <span class="text-xs text-gray-500">
                                    {{ $story->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <!-- User Info -->
                            @if($story->pengaduan && $story->pengaduan->user)
                            <div class="flex items-center space-x-2 pt-3 border-t border-gray-100">
                                <div class="w-6 h-6 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full flex items-center justify-center text-xs text-white font-bold">
                                    {{ strtoupper(substr($story->pengaduan->user->name, 0, 1)) }}
                                </div>
                                <span class="text-sm text-gray-600">{{ $story->pengaduan->user->name }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Hover Action -->
                    <div class="px-6 pb-4">
                        <a href="{{ route('success-stories.show', $story->id) }}" 
                           class="block w-full py-2 text-center bg-gray-100 hover:bg-blue-500 hover:text-white text-gray-700 rounded-lg font-medium transition-all duration-200 group-hover:shadow-md">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $successStories->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="w-24 h-24 bg-gray-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-trophy text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum Ada Success Stories</h3>
                <p class="text-gray-600 max-w-md mx-auto mb-6">
                    Belum ada cerita sukses yang dipublikasikan. Jadilah yang pertama membagikan pengalaman positif Anda!
                </p>
                @auth
                <a href="{{ route('success-stories.create') }}" 
                   class="inline-flex items-center space-x-2 bg-gradient-to-r from-green-500 to-teal-600 hover:from-green-600 hover:to-teal-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200">
                    <i class="fas fa-plus"></i>
                    <span>Buat Success Story Pertama</span>
                </a>
                @else
                <p class="text-gray-500 text-sm">
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">Login</a> untuk membagikan success story Anda
                </p>
                @endauth
            </div>
        @endif
    </section>

    <!-- CTA Section -->
    @auth
    <section class="bg-gradient-to-r from-slate-800 to-blue-900 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-6 backdrop-blur-sm">
                <i class="fas fa-share-alt text-2xl text-yellow-300"></i>
            </div>
            <h2 class="text-3xl font-bold mb-4">Bagikan Pengalaman Positif Anda</h2>
            <p class="text-blue-200 text-lg mb-8 max-w-2xl mx-auto">
                Ceritakan bagaimana pengaduan Anda berhasil diselesaikan dan inspirasi masyarakat lain
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('success-stories.create') }}" 
                   class="inline-flex items-center space-x-2 bg-gradient-to-r from-yellow-400 to-amber-500 hover:from-yellow-500 hover:to-amber-600 text-slate-900 px-8 py-4 rounded-xl font-bold transition-all duration-200 transform hover:-translate-y-1 hover:shadow-lg">
                    <i class="fas fa-pen-fancy"></i>
                    <span>Tulis Success Story</span>
                </a>
                <a href="{{ route('dashboard') }}" 
                   class="inline-flex items-center space-x-2 bg-white/10 hover:bg-white/20 text-white px-8 py-4 rounded-xl font-bold transition-all duration-200 backdrop-blur-sm">
                    <i class="fas fa-history"></i>
                    <span>Lihat Pengaduan Saya</span>
                </a>
            </div>
        </div>
    </section>
    @endauth
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Smooth animations */
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 300ms;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add staggered animation to cards
    const cards = document.querySelectorAll('.grid > div');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('stagger-item');
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>
@endsection