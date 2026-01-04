@props(['simple' => false])

<footer class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 border-t border-slate-700/50 {{ $simple ? 'mt-16' : 'mt-20' }} relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.1\"%3E%3Ccircle cx=\"30\" cy=\"30\" r=\"1\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    
    @if (!$simple)
    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand & Description -->
            <div class="col-span-1 md:col-span-2">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-gradient-to-r from-blue-500 to-cyan-400 p-2 rounded-lg shadow-lg transform hover:scale-105 transition-transform duration-300">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                        SIPMAS
                    </span>
                </div>
                <p class="text-slate-300 text-sm leading-relaxed max-w-md">
                    Sistem Pengaduan Masyarakat - Platform digital untuk menyampaikan keluhan dan aspirasi masyarakat 
                    dengan transparan dan akuntabel. Mari bersama-sama membangun lingkungan yang lebih baik.
                </p>
                <div class="flex space-x-4 mt-6">
                    <a href="#" class="bg-slate-700/50 hover:bg-blue-600 p-2 rounded-lg transition-all duration-300 transform hover:scale-110">
                        <i class="fab fa-facebook text-slate-300 hover:text-white"></i>
                    </a>
                    <a href="#" class="bg-slate-700/50 hover:bg-blue-400 p-2 rounded-lg transition-all duration-300 transform hover:scale-110">
                        <i class="fab fa-twitter text-slate-300 hover:text-white"></i>
                    </a>
                    <a href="#" class="bg-slate-700/50 hover:bg-gradient-to-r from-purple-500 to-pink-500 p-2 rounded-lg transition-all duration-300 transform hover:scale-110">
                        <i class="fab fa-instagram text-slate-300 hover:text-white"></i>
                    </a>
                    <a href="#" class="bg-slate-700/50 hover:bg-blue-700 p-2 rounded-lg transition-all duration-300 transform hover:scale-110">
                        <i class="fab fa-linkedin text-slate-300 hover:text-white"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4 flex items-center">
                    <i class="fas fa-link mr-2 text-blue-400"></i>Quick Links
                </h3>
                <ul class="space-y-3">
                    <li>
                        <a href="{{ url('/') }}" class="text-slate-300 hover:text-white transition-all duration-200 text-sm flex items-center group">
                            <i class="fas fa-home mr-3 text-blue-400 group-hover:scale-110 transition-transform duration-200"></i>
                            <span class="border-b border-transparent group-hover:border-blue-400">Beranda</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/about') }}" class="text-slate-300 hover:text-white transition-all duration-200 text-sm flex items-center group">
                            <i class="fas fa-info-circle mr-3 text-green-400 group-hover:scale-110 transition-transform duration-200"></i>
                            <span class="border-b border-transparent group-hover:border-green-400">Tentang Kami</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/pengaduan') }}" class="text-slate-300 hover:text-white transition-all duration-200 text-sm flex items-center group">
                            <i class="fas fa-list-check mr-3 text-amber-400 group-hover:scale-110 transition-transform duration-200"></i>
                            <span class="border-b border-transparent group-hover:border-amber-400">Pengaduan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('/help') }}" class="text-slate-300 hover:text-white transition-all duration-200 text-sm flex items-center group">
                            <i class="fas fa-question-circle mr-3 text-purple-400 group-hover:scale-110 transition-transform duration-200"></i>
                            <span class="border-b border-transparent group-hover:border-purple-400">Bantuan</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4 flex items-center">
                    <i class="fas fa-envelope mr-2 text-cyan-400"></i>Kontak
                </h3>
                <ul class="space-y-3">
                    <li class="flex items-start group">
                        <i class="fas fa-map-marker-alt text-cyan-400 mt-1 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="text-slate-300 text-sm group-hover:text-white transition-colors duration-200">Jl. Contoh Alamat No. 123<br>Kota Contoh, 12345</span>
                    </li>
                    <li class="flex items-center group">
                        <i class="fas fa-phone text-green-400 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="text-slate-300 text-sm group-hover:text-white transition-colors duration-200">(021) 1234-5678</span>
                    </li>
                    <li class="flex items-center group">
                        <i class="fas fa-envelope text-blue-400 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="text-slate-300 text-sm group-hover:text-white transition-colors duration-200">info@sipmas.dev</span>
                    </li>
                    <li class="flex items-center group">
                        <i class="fas fa-clock text-amber-400 mr-3 group-hover:scale-110 transition-transform duration-200"></i>
                        <span class="text-slate-300 text-sm group-hover:text-white transition-colors duration-200">Senin - Jumat: 08:00-17:00</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Bottom Bar -->
    <div class="border-t border-slate-700/50 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="md:flex md:items-center md:justify-between">
                <div class="flex justify-center md:justify-start">
                    <p class="text-sm text-slate-400 text-center md:text-left">
                        &copy; {{ date('Y') }} SIPMAS - Sistem Pengaduan Masyarakat. All rights reserved.
                    </p>
                </div>
                
                <div class="mt-4 md:mt-0 flex justify-center md:justify-end">
                    <div class="flex space-x-6 text-sm">
                        <a href="{{ url('/privacy') }}" class="text-slate-400 hover:text-white transition-all duration-200 flex items-center group">
                            <i class="fas fa-shield-alt mr-1 text-xs group-hover:scale-110 transition-transform duration-200"></i>
                            Kebijakan Privasi
                        </a>
                        <a href="{{ url('/terms') }}" class="text-slate-400 hover:text-white transition-all duration-200 flex items-center group">
                            <i class="fas fa-file-contract mr-1 text-xs group-hover:scale-110 transition-transform duration-200"></i>
                            Syarat & Ketentuan
                        </a>
                        <a href="{{ url('/sitemap') }}" class="text-slate-400 hover:text-white transition-all duration-200 flex items-center group">
                            <i class="fas fa-sitemap mr-1 text-xs group-hover:scale-110 transition-transform duration-200"></i>
                            Sitemap
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Development Badge -->
            <div class="mt-4 text-center md:text-left">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gradient-to-r from-blue-500/20 to-cyan-500/20 text-cyan-300 border border-cyan-500/30">
                    <i class="fas fa-code mr-1"></i>
                    Development Version 1.0.0
                </span>
            </div>
        </div>
    </div>
</footer>