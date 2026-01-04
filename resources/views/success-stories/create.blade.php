@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50/30 py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Card -->
        <div class="bg-gradient-to-r from-slate-800 to-blue-900 rounded-2xl shadow-xl p-8 mb-8 text-white relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.1\"%3E%3Ccircle cx=\"30\" cy=\"30\" r=\"2\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            </div>
            
            <div class="relative z-10 text-center">
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-trophy text-2xl text-yellow-300"></i>
                </div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-white to-blue-100 bg-clip-text text-transparent">
                    Bagikan Cerita Sukses
                </h1>
                <p class="text-blue-200 mt-2 text-lg">
                    Inspirasi komunitas dengan solusi yang berhasil
                </p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
            <form action="{{ route('success-stories.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Pilih Pengaduan -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-900 flex items-center space-x-2">
                        <i class="fas fa-file-alt text-blue-600"></i>
                        <span>Pilih Pengaduan yang Berhasil</span>
                    </label>
                    <select name="pengaduan_id" required
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200 py-3 px-4 border-2 hover:border-blue-300">
                        <option value="" disabled selected>Pilih pengaduan yang telah selesai</option>
                        @foreach($pengaduanSelesai as $p)
                            <option value="{{ $p->id }}" class="py-2">
                                {{ $p->judul }} - {{ $p->lokasi }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-sm text-gray-500 mt-1">
                        Pilih dari pengaduan yang telah terselesaikan
                    </p>
                </div>

                <!-- Judul -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-900 flex items-center space-x-2">
                        <i class="fas fa-heading text-blue-600"></i>
                        <span>Judul Success Story</span>
                    </label>
                    <input type="text" name="judul" 
                        placeholder="Berikan judul yang menarik untuk cerita sukses ini"
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200 py-3 px-4 border-2 hover:border-blue-300"
                        required>
                </div>

                <!-- Deskripsi -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-900 flex items-center space-x-2">
                        <i class="fas fa-align-left text-blue-600"></i>
                        <span>Deskripsi Cerita Sukses</span>
                    </label>
                    <textarea name="deskripsi" rows="6" 
                        placeholder="Ceritakan bagaimana pengaduan ini berhasil diselesaikan dan dampak positif yang dihasilkan..."
                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200 py-3 px-4 border-2 hover:border-blue-300 resize-none"
                        required></textarea>
                    <p class="text-sm text-gray-500">
                        Jelaskan proses, tantangan yang dihadapi, dan hasil akhir yang dicapai
                    </p>
                </div>

                <!-- Rating -->
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-900 flex items-center space-x-2">
                        <i class="fas fa-star text-amber-500"></i>
                        <span>Rating Kepuasan</span>
                    </label>
                    <div class="flex items-center space-x-4">
                        <input type="number" name="rating" min="1" max="5" step="0.1" 
                            placeholder="4.5"
                            class="w-32 rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-all duration-200 py-3 px-4 border-2 hover:border-blue-300">
                        {{-- <div class="flex items-center space-x-1 text-amber-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div> --}}
                    </div>
                    <p class="text-sm text-gray-500">
                        Berikan rating 1-5 untuk menilai kepuasan Anda
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                    <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white py-4 px-6 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-200 transform hover:-translate-y-1 hover:shadow-lg flex items-center justify-center space-x-2">
                        <i class="fas fa-paper-plane"></i>
                        <span>Publikasikan Success Story</span>
                    </button>
                    
                    <a href="{{ url()->previous() }}" 
                        class="flex-1 bg-gray-100 text-gray-700 py-4 px-6 rounded-xl font-semibold hover:bg-gray-200 transition-all duration-200 transform hover:-translate-y-1 flex items-center justify-center space-x-2">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </form>
        </div>

        <!-- Info Card -->
        <div class="bg-gradient-to-r from-blue-50 to-cyan-50 rounded-2xl p-6 border border-blue-200 mt-6">
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-lightbulb text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 mb-2">Tips Menulis Success Story yang Baik</h3>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Jelaskan masalah awal dengan jelas</li>
                        <li>• Ceritakan proses penyelesaiannya</li>
                        <li>• Sertakan dampak positif yang tercipta</li>
                        <li>• Berikan apresiasi kepada pihak yang membantu</li>
                        <li>• Gunakan bahasa yang positif dan inspiratif</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    select option {
        padding: 12px;
        margin: 4px 0;
        border-bottom: 1px solid #f3f4f6;
    }
    
    select option:hover {
        background-color: #3b82f6;
        color: white;
    }
    
    select option:checked {
        background-color: #1d4ed8;
        color: white;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add focus styles to form elements
    const formElements = document.querySelectorAll('input, select, textarea');
    
    formElements.forEach(element => {
        element.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2', 'ring-blue-200', 'rounded-xl');
        });
        
        element.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2', 'ring-blue-200', 'rounded-xl');
        });
    });

    // Rating input validation
    const ratingInput = document.querySelector('input[name="rating"]');
    ratingInput.addEventListener('input', function() {
        if (this.value < 1) this.value = 1;
        if (this.value > 5) this.value = 5;
    });
});
</script>
@endsection