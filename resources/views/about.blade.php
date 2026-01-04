@extends('layouts.app', ['active' => 'about'])

@section('title', 'Tentang SIPMAS - Sistem Pengaduan Masyarakat')

@section('styles')
<style>
    .hero-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .floating-shape {
        animation: float 6s ease-in-out infinite;
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    .feature-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(10px);
    }
    .feature-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    }
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -30px;
        top: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #3b82f6;
    }
    .team-card {
        transition: all 0.3s ease;
    }
    .team-card:hover {
        transform: translateY(-5px);
    }
    .team-card:hover .team-image {
        transform: scale(1.1);
    }
    .stat-number {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
@endsection

@section('content')


<!-- Mission & Vision -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Visi & Misi Kami</h2>
                <p class="text-lg text-gray-600 mb-8">
                    Sejak 2024, SIPMAS berkomitmen untuk menjadi jembatan penghubung yang efektif 
                    antara aspirasi masyarakat dan tindakan nyata pemerintah.
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-bullseye text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Visi Kami</h3>
                            <p class="text-gray-600">
                                Menjadi platform pengaduan masyarakat terdepan yang mendorong 
                                terciptanya tata kelola pemerintahan yang transparan dan akuntabel.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-flag text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Misi Kami</h3>
                            <p class="text-gray-600">
                                Mempermudah akses masyarakat dalam menyampaikan pengaduan, 
                                memastikan setiap laporan ditindaklanjuti, dan menciptakan ekosistem 
                                pelayanan publik yang responsif.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="relative">
                <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-3xl p-8">
                    <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="Team Collaboration" 
                         class="rounded-2xl shadow-2xl">
                </div>
                <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl shadow-2xl p-6 border border-gray-100">
                    <div class="text-3xl font-bold text-blue-600 mb-2">95%</div>
                    <div class="text-sm text-gray-600">Kepuasan Pengguna</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- How It Works -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Bagaimana SIPMAS Bekerja?</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Proses sederhana yang menjamin setiap pengaduan Anda sampai ke pihak yang berwenang
            </p>
        </div>

        <div class="relative">
            <!-- Timeline Line -->
            <div class="hidden lg:block absolute left-1/2 top-0 bottom-0 w-1 bg-gradient-to-b from-blue-500 to-green-500 transform -translate-x-1/2"></div>
            
            <div class="space-y-12 lg:space-y-0">
                <!-- Step 1 -->
                <div class="relative flex flex-col lg:flex-row items-center">
                    <div class="lg:w-1/2 lg:pr-12 lg:text-right mb-8 lg:mb-0">
                        <div class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-medium mb-4">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-2"></span>
                            Langkah 1
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Laporkan Masalah</h3>
                        <p class="text-gray-600">
                            Warga melaporkan masalah melalui platform SIPMAS dengan mengisi form 
                            yang mudah dipahami dan melampirkan bukti foto jika diperlukan.
                        </p>
                    </div>
                    <div class="flex-shrink-0 relative">
                        <div class="w-20 h-20 bg-blue-500 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                            1
                        </div>
                    </div>
                    <div class="lg:w-1/2 lg:pl-12 mt-8 lg:mt-0">
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <i class="fas fa-edit text-blue-500 text-2xl mb-3"></i>
                            <h4 class="font-semibold text-gray-900 mb-2">Mudah & Cepat</h4>
                            <p class="text-gray-600 text-sm">Proses pelaporan hanya membutuhkan 2 menit</p>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative flex flex-col lg:flex-row items-center">
                    <div class="lg:w-1/2 lg:pr-12 mb-8 lg:mb-0 order-2 lg:order-1">
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <i class="fas fa-search text-green-500 text-2xl mb-3"></i>
                            <h4 class="font-semibold text-gray-900 mb-2">Verifikasi Ketat</h4>
                            <p class="text-gray-600 text-sm">Tim kami memvalidasi setiap laporan dengan cermat</p>
                        </div>
                    </div>
                    <div class="flex-shrink-0 relative order-1 lg:order-2">
                        <div class="w-20 h-20 bg-green-500 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                            2
                        </div>
                    </div>
                    <div class="lg:w-1/2 lg:pl-12 mt-8 lg:mt-0 order-3 lg:text-left lg:text-right">
                        <div class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-medium mb-4">
                            <span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>
                            Langkah 2
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Verifikasi & Kategorisasi</h3>
                        <p class="text-gray-600">
                            Tim SIPMAS memverifikasi kelayakan laporan dan mengkategorikan 
                            berdasarkan jenis masalah dan instansi terkait.
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative flex flex-col lg:flex-row items-center">
                    <div class="lg:w-1/2 lg:pr-12 lg:text-right mb-8 lg:mb-0">
                        <div class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-800 rounded-full text-sm font-medium mb-4">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>
                            Langkah 3
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Teruskan ke Instansi</h3>
                        <p class="text-gray-600">
                            Laporan yang terverifikasi diteruskan ke instansi pemerintah 
                            terkait untuk ditindaklanjuti sesuai kewenangan.
                        </p>
                    </div>
                    <div class="flex-shrink-0 relative">
                        <div class="w-20 h-20 bg-purple-500 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                            3
                        </div>
                    </div>
                    <div class="lg:w-1/2 lg:pl-12 mt-8 lg:mt-0">
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <i class="fas fa-paper-plane text-purple-500 text-2xl mb-3"></i>
                            <h4 class="font-semibold text-gray-900 mb-2">Jaringan Luas</h4>
                            <p class="text-gray-600 text-sm">Terhubung dengan 564+ instansi pemerintah</p>
                        </div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative flex flex-col lg:flex-row items-center">
                    <div class="lg:w-1/2 lg:pr-12 mb-8 lg:mb-0 order-2 lg:order-1">
                        <div class="bg-gray-50 rounded-2xl p-6">
                            <i class="fas fa-chart-line text-amber-500 text-2xl mb-3"></i>
                            <h4 class="font-semibold text-gray-900 mb-2">Pantau Progress</h4>
                            <p class="text-gray-600 text-sm">Transparansi penuh dari awal sampai selesai</p>
                        </div>
                    </div>
                    <div class="flex-shrink-0 relative order-1 lg:order-2">
                        <div class="w-20 h-20 bg-amber-500 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                            4
                        </div>
                    </div>
                    <div class="lg:w-1/2 lg:pl-12 mt-8 lg:mt-0 order-3 lg:text-left lg:text-right">
                        <div class="inline-flex items-center px-4 py-2 bg-amber-100 text-amber-800 rounded-full text-sm font-medium mb-4">
                            <span class="w-2 h-2 bg-amber-600 rounded-full mr-2"></span>
                            Langkah 4
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Pantau & Selesaikan</h3>
                        <p class="text-gray-600">
                            Warga dapat memantau progress penanganan secara real-time 
                            hingga laporan dinyatakan selesai oleh instansi terkait.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values & Principles -->
<section class="py-20 bg-gradient-to-br from-slate-900 to-blue-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Nilai & Prinsip Kami</h2>
            <p class="text-xl text-blue-200 max-w-3xl mx-auto">
                Fondasi yang membangun kepercayaan antara masyarakat dan pemerintah
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center p-6">
                <div class="w-20 h-20 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-eye text-3xl text-blue-400"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Transparansi</h3>
                <p class="text-blue-200">
                    Setiap proses dari pelaporan hingga penyelesaian dapat dipantau 
                    secara terbuka oleh semua pihak yang terlibat.
                </p>
            </div>
            <div class="text-center p-6">
                <div class="w-20 h-20 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-bolt text-3xl text-green-400"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Efisiensi</h3>
                <p class="text-blue-200">
                    Mengurangi birokrasi yang berbelit dengan sistem yang terintegrasi 
                    dan proses yang terstandarisasi.
                </p>
            </div>
            <div class="text-center p-6">
                <div class="w-20 h-20 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-3xl text-purple-400"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3">Kolaborasi</h3>
                <p class="text-blue-200">
                    Membangun sinergi antara masyarakat, pemerintah, dan stakeholder 
                    lainnya untuk solusi yang berkelanjutan.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-gray-900 mb-6">Siap Membuat Perubahan?</h2>
        <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
            Bergabung dengan ribuan warga lainnya yang telah menggunakan hak mereka 
            untuk membangun lingkungan yang lebih baik
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" 
               class="px-8 py-4 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition-all duration-300 transform hover:-translate-y-1">
                Daftar Sekarang - Gratis
            </a>
            <a href="{{ route('login') }}" 
               class="px-8 py-4 border-2 border-gray-300 text-gray-700 font-bold rounded-lg hover:border-blue-500 hover:text-blue-600 transition-all duration-300">
                Masuk ke Akun
            </a>
        </div>
        
        <div class="mt-8 text-sm text-gray-500">
            <i class="fas fa-lock mr-2"></i>Data Anda aman dan terlindungi
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate numbers on scroll
    const animateValue = (element, start, end, duration) => {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = value.toLocaleString() + (element.textContent.includes('%') ? '%' : '');
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    };

    // Animate stats when they come into view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const currentValue = parseInt(element.textContent.replace(/[^0-9]/g, ''));
                if (!isNaN(currentValue) && currentValue > 0) {
                    animateValue(element, 0, currentValue, 2000);
                }
                observer.unobserve(element);
            }
        });
    }, { threshold: 0.5 });

    // Observe all stat elements
    document.querySelectorAll('.stat-number').forEach(element => {
        observer.observe(element);
    });

    // Smooth scrolling for anchor links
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