@props(['active' => ''])

<header class="header bg-gradient-to-br from-slate-800 via-slate-900 to-slate-900 shadow-lg border-b border-slate-700/50 sticky top-0 z-50 backdrop-blur-sm">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo & Brand -->
            <div class="flex items-center space-x-3">
                <div class="flex-shrink-0">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2 group">
                        <div class="bg-gradient-to-r from-blue-500 to-cyan-400 p-2 rounded-lg shadow-lg transform group-hover:scale-105 transition-transform duration-300 group-hover:shadow-blue-500/25">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                            SIPMAS
                        </span>
                        <span class="text-xs text-cyan-300 font-medium bg-cyan-500/20 px-2 py-1 rounded-full border border-cyan-400/30">
                            Beta
                        </span>
                    </a>
                </div>
            </div>

            <!-- Right Section -->
            <div class="flex items-center space-x-4">
                @auth
                    <!-- User sudah login -->
                    <div class="hidden md:flex items-center space-x-2">
                        <a href="{{ url('/') }}" 
                           class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 
                                  {{ $active === 'home' ? 
                                    'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 
                                    'text-slate-300 hover:text-white hover:bg-white/5' }}">
                            <i class="fas fa-home mr-2"></i>Home
                        </a>
                        
                        <a href="{{ url('/dashboard') }}" 
                           class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 
                                  {{ $active === 'dashboard' ? 
                                    'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 
                                    'text-slate-300 hover:text-white hover:bg-white/5' }}">
                            <i class="fas fa-chart-line mr-2"></i>Dashboard
                        </a>
                        
                        <a href="{{ url('/pengaduan') }}" 
                           class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 
                                  {{ $active === 'pengaduan' ? 
                                    'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 
                                    'text-slate-300 hover:text-white hover:bg-white/5' }}">
                            <i class="fas fa-list-check mr-2"></i>Pengaduan
                        </a>

                       
                    </div>

                    <!-- User Menu -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="flex items-center space-x-3 p-2 rounded-lg hover:bg-white/5 transition-all duration-300 border border-slate-600/50 hover:border-slate-500">
                            <!-- Avatar dengan foto dari database -->
                            <div class="w-8 h-8 rounded-full flex items-center justify-center overflow-hidden shadow-md relative">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" 
                                         alt="{{ auth()->user()->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-r from-blue-500 to-cyan-400 flex items-center justify-center text-white font-semibold text-sm">
                                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                    </div>
                                @endif
                                
                                <!-- Badge Admin -->
                                @if(auth()->user()->role === 'admin')
                                <div class="absolute -top-1 -right-1 w-4 h-4 bg-amber-400 rounded-full flex items-center justify-center">
                                    <i class="fas fa-crown text-xs text-amber-900"></i>
                                </div>
                                @endif
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-sm font-medium text-white flex items-center space-x-2">
                                    <span>{{ auth()->user()->name ?? 'User' }}</span>
                                    @if(auth()->user()->role === 'admin')
                                    <span class="px-1.5 py-0.5 bg-amber-500/20 text-amber-300 text-xs rounded-full border border-amber-400/30">
                                        Admin
                                    </span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-400 capitalize">{{ auth()->user()->role ?? 'user' }}</div>
                            </div>
                            <i class="fas fa-chevron-down text-slate-400 text-xs transition-transform duration-300" 
                               :class="{ 'rotate-180': open }"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 transform scale-100"
                             x-transition:leave-end="opacity-0 transform scale-95"
                             class="absolute right-0 mt-2 w-48 bg-slate-800/95 backdrop-blur-md rounded-lg shadow-xl border border-slate-700/50 py-1 z-50">
                            <a href="{{ url('/profile') }}" 
                               class="flex items-center px-4 py-2 text-sm text-slate-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                                <i class="fas fa-user mr-3 text-cyan-400"></i>Profile
                            </a>
                            <a href="{{ url('/pengaduan/create') }}" 
                               class="flex items-center px-4 py-2 text-sm text-slate-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                                <i class="fas fa-plus mr-3 text-green-400"></i>Buat Pengaduan
                            </a>
                            
                            <!-- Menu khusus Admin di dropdown -->
                            @if(auth()->user()->role === 'admin')
                            <div class="border-t border-slate-700/50 my-1"></div>
                            <div class="px-3 py-1 text-xs font-semibold text-purple-400 uppercase tracking-wider">
                                <i class="fas fa-crown mr-1"></i>Admin Panel
                            </div>
                            <a href="{{ url('/admin/dashboard') }}" 
                               class="flex items-center px-4 py-2 text-sm text-slate-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                                <i class="fas fa-chart-bar mr-3 text-cyan-400"></i>Dashboard Admin
                            </a>
                            <a href="{{ url('/admin/users') }}" 
                               class="flex items-center px-4 py-2 text-sm text-slate-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                                <i class="fas fa-users mr-3 text-blue-400"></i>Kelola User
                            </a>
                            @endif
                            
                            <div class="border-t border-slate-700/50 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="flex items-center w-full px-4 py-2 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-colors duration-200">
                                    <i class="fas fa-sign-out-alt mr-3"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- User belum login -->
                    <div class="hidden md:flex items-center space-x-2">
                        <a href="{{ url('/') }}" 
                           class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 
                                  {{ $active === 'home' ? 
                                    'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 
                                    'text-slate-300 hover:text-white hover:bg-white/5' }}">
                            <i class="fas fa-home mr-2"></i>Home
                        </a>
                        
                        <a href="{{ url('/about') }}" 
                           class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 
                                  {{ $active === 'about' ? 
                                    'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 
                                    'text-slate-300 hover:text-white hover:bg-white/5' }}">
                            <i class="fas fa-info-circle mr-2"></i>Tentang
                        </a>

                        <a href="{{ route('success-stories.index') }}" 
                           class="px-4 py-2 rounded-lg font-medium text-sm transition-all duration-300 
                                  {{ $active === 'success-stories' ? 
                                    'bg-amber-500/20 text-amber-300 border border-amber-400/30' : 
                                    'text-slate-300 hover:text-white hover:bg-white/5' }}">
                            <i class="fas fa-trophy mr-2"></i>Success Stories
                        </a>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <a href="{{ url('/login') }}" 
                           class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white transition-colors duration-300">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                        <a href="{{ url('/register') }}" 
                           class="px-6 py-2 bg-gradient-to-r from-blue-500 to-cyan-400 text-white text-sm font-medium rounded-lg hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-blue-500/25">
                            <i class="fas fa-user-plus mr-2"></i>Daftar
                        </a>
                    </div>
                @endauth

                <!-- Mobile menu button -->
                <button class="md:hidden p-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/5 transition-colors duration-300 border border-slate-600/50">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="md:hidden border-t border-slate-700/50 py-3 bg-slate-800/50">
            <div class="flex space-x-3 overflow-x-auto pb-2">
                @auth
                    <a href="{{ url('/') }}" 
                       class="flex-shrink-0 px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                              {{ $active === 'home' ? 
                                'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 
                                'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="{{ url('/dashboard') }}" 
                       class="flex-shrink-0 px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                              {{ $active === 'dashboard' ? 
                                'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 
                                'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        <i class="fas fa-chart-line mr-2"></i>Dashboard
                    </a>
                    <a href="{{ url('/pengaduan') }}" 
                       class="flex-shrink-0 px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                              {{ $active === 'pengaduan' ? 
                                'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 
                                'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        <i class="fas fa-list-check mr-2"></i>Pengaduan
                    </a>
                    
                    <!-- Menu Admin Mobile -->
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ url('/admin/dashboard') }}" 
                       class="flex-shrink-0 px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                              {{ $active === 'admin-dashboard' ? 
                                'bg-purple-500/20 text-purple-300 border border-purple-400/30' : 
                                'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        <i class="fas fa-crown mr-2"></i>Admin
                    </a>
                    @endif
                    
                    <a href="{{ url('/pengaduan/create') }}" 
                       class="flex-shrink-0 px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 bg-green-500/20 text-green-300 border border-green-400/30">
                        <i class="fas fa-plus mr-2"></i>Buat
                    </a>
                @else
                    <a href="{{ url('/') }}" 
                       class="flex-shrink-0 px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                              {{ $active === 'home' ? 
                                'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 
                                'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="{{ url('/about') }}" 
                       class="flex-shrink-0 px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                              {{ $active === 'about' ? 
                                'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 
                                'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        <i class="fas fa-info-circle mr-2"></i>Tentang
                    </a>
                    <a href="{{ route('success-stories.index') }}" 
                       class="flex-shrink-0 px-4 py-2 text-sm font-medium rounded-lg transition-all duration-300 
                              {{ $active === 'success-stories' ? 
                                'bg-amber-500/20 text-amber-300 border border-amber-400/30' : 
                                'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        <i class="fas fa-trophy mr-2"></i>Stories
                    </a>
                @endauth
            </div>
        </div>
    </nav>
</header>