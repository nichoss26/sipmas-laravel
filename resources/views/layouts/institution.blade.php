<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ $institution->nama ?? 'SIPMAS' }}</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        /* Text truncation with ellipsis */
        .truncate-2-lines {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .truncate-1-line {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        /* Smooth transitions */
        .transition-all {
            transition: all 0.3s ease-in-out;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6">
            <div class="flex justify-between items-center h-16">
                <!-- Logo Section -->
                <div class="flex items-center space-x-3 flex-shrink-0">
                    <a href="{{ route('institution.dashboard') }}" class="flex items-center space-x-3 no-underline">
                        <!-- Logo Container -->
                        <div class="relative">
                            @if(isset($institution) && $institution->logo)
                                <img class="h-10 w-10 rounded-lg object-cover border border-gray-300 shadow-sm" 
                                     src="{{ asset('storage/' . $institution->logo) }}" 
                                     alt="{{ $institution->nama }}"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            @endif
                            <div class="h-10 w-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center shadow-sm @if(isset($institution) && $institution->logo) hidden @endif">
                                <i class="fas fa-building text-white text-lg"></i>
                            </div>
                        </div>
                        
                        <!-- Institution Info -->
                        <div class="hidden md:block min-w-0">
                            <h1 class="text-base font-bold text-gray-800 truncate-1-line max-w-[200px] lg:max-w-[300px] xl:max-w-[400px]">
                                {{ $institution->nama ?? 'Institusi' }}
                            </h1>
                            <p class="text-xs text-gray-600 truncate-1-line max-w-[200px] lg:max-w-[300px] xl:max-w-[400px]">
                                Dashboard Admin
                            </p>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-1 flex-1 justify-center">
                    @php
                        $menungguCount = isset($institution) ? 
                            \App\Models\Pengaduan::where('institution_id', $institution->id)
                                ->where('status', 'menunggu')
                                ->count() : 0;
                    @endphp
                    
                    <a href="{{ route('institution.dashboard') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all
                              {{ Request::is('institution/dashboard') ? 
                                 'bg-blue-50 text-blue-700 border border-blue-200 shadow-sm' : 
                                 'text-gray-700 hover:bg-gray-100 hover:text-gray-900 hover:shadow-sm' }}">
                        <i class="fas fa-tachometer-alt text-sm w-5 text-center"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{ route('institution.pengaduan.index') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all relative
                              {{ Request::is('institution/pengaduan*') ? 
                                 'bg-blue-50 text-blue-700 border border-blue-200 shadow-sm' : 
                                 'text-gray-700 hover:bg-gray-100 hover:text-gray-900 hover:shadow-sm' }}">
                        <i class="fas fa-comment-dots text-sm w-5 text-center"></i>
                        <span>Pengaduan</span>
                        @if($menungguCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold h-5 w-5 rounded-full flex items-center justify-center shadow-sm">
                            {{ $menungguCount }}
                        </span>
                        @endif
                    </a>
                    
                    <a href="{{ route('institution.profile') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-medium flex items-center space-x-2 transition-all
                              {{ Request::is('institution/profile') ? 
                                 'bg-blue-50 text-blue-700 border border-blue-200 shadow-sm' : 
                                 'text-gray-700 hover:bg-gray-100 hover:text-gray-900 hover:shadow-sm' }}">
                        <i class="fas fa-cog text-sm w-5 text-center"></i>
                        <span>Profil</span>
                    </a>
                </div>

                <!-- User Menu Desktop -->
                <div class="hidden md:flex items-center space-x-4 flex-shrink-0">
                    <!-- Notifications (Optional) -->
                    <!-- <button class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-full">
                        <i class="fas fa-bell"></i>
                    </button> -->
                    
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 focus:outline-none 
                                       focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 rounded-lg px-3 py-2 
                                       hover:bg-gray-100 transition-all min-w-0">
                            <div class="h-9 w-9 bg-gradient-to-r from-blue-100 to-blue-200 rounded-full flex items-center justify-center shadow-sm flex-shrink-0">
                                <i class="fas fa-user text-blue-600 text-sm"></i>
                            </div>
                            <div class="hidden lg:block text-left min-w-0">
                                <p class="text-sm font-medium text-gray-800 truncate-1-line max-w-[150px]">
                                    {{ Auth::user()->name }}
                                </p>
                                <p class="text-xs text-gray-500 truncate-1-line max-w-[150px]">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>
                            <i class="fas fa-chevron-down text-xs text-gray-400 flex-shrink-0" 
                               :class="{ 'transform rotate-180': open }"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false" 
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-2"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform -translate-y-2"
                             class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg py-2 z-50 border border-gray-200">
                            <!-- User Info -->
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-800 truncate-1-line">
                                    {{ Auth::user()->name }}
                                </p>
                                <p class="text-xs text-gray-600 mt-1 truncate-1-line">
                                    {{ Auth::user()->email }}
                                </p>
                                <p class="text-xs text-blue-600 mt-1">
                                    <i class="fas fa-building mr-1"></i>
                                    {{ $institution->nama ?? 'Institusi' }}
                                </p>
                            </div>
                            
                            <!-- Menu Items -->
                            <a href="{{ route('institution.profile') }}" 
                               class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                <i class="fas fa-cog w-5 text-gray-400 mr-3"></i>
                                <span>Pengaturan Institusi</span>
                            </a>
                            
                            <!-- Divider -->
                            <div class="border-t border-gray-100 my-1"></div>
                            
                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="flex items-center w-full text-left px-4 py-3 text-sm text-red-600 
                                               hover:bg-red-50 transition-colors">
                                    <i class="fas fa-sign-out-alt w-5 text-red-400 mr-3"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center space-x-2">
                    @if($menungguCount > 0)
                    <a href="{{ route('institution.pengaduan.index') }}" 
                       class="relative p-2 text-gray-600 hover:text-gray-900">
                        <i class="fas fa-comment-dots text-lg"></i>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold h-5 w-5 rounded-full flex items-center justify-center">
                            {{ $menungguCount }}
                        </span>
                    </a>
                    @endif
                    
                    <button @click="mobileMenuOpen = !mobileMenuOpen" 
                            x-data="{ mobileMenuOpen: false }"
                            class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-data="{ mobileMenuOpen: false }" 
             x-show="mobileMenuOpen" 
             @click.away="mobileMenuOpen = false"
             x-cloak
             class="md:hidden bg-white border-t border-gray-200 shadow-lg">
            <div class="px-4 py-3 space-y-1">
                <!-- Institution Info Mobile -->
                <div class="px-3 py-2 mb-2 border-b border-gray-100">
                    <p class="text-sm font-semibold text-gray-800 truncate-1-line">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-xs text-gray-600 truncate-1-line">
                        {{ Auth::user()->email }}
                    </p>
                </div>
                
                <!-- Menu Items -->
                <a href="{{ route('institution.dashboard') }}" 
                   class="flex items-center px-3 py-3 rounded-lg text-base font-medium
                          {{ Request::is('institution/dashboard') ? 
                             'bg-blue-50 text-blue-700' : 
                             'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-tachometer-alt w-6 text-center mr-3 text-gray-400"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('institution.pengaduan.index') }}" 
                   class="flex items-center px-3 py-3 rounded-lg text-base font-medium
                          {{ Request::is('institution/pengaduan*') ? 
                             'bg-blue-50 text-blue-700' : 
                             'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-comment-dots w-6 text-center mr-3 text-gray-400"></i>
                    <span>Pengaduan</span>
                    @if($menungguCount > 0)
                    <span class="ml-auto bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded-full">
                        {{ $menungguCount }}
                    </span>
                    @endif
                </a>
                
                <a href="{{ route('institution.profile') }}" 
                   class="flex items-center px-3 py-3 rounded-lg text-base font-medium
                          {{ Request::is('institution/profile') ? 
                             'bg-blue-50 text-blue-700' : 
                             'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fas fa-cog w-6 text-center mr-3 text-gray-400"></i>
                    <span>Profil Institusi</span>
                </a>
                
                <!-- Logout Mobile -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="flex items-center w-full text-left px-3 py-3 rounded-lg text-base font-medium 
                                   text-red-600 hover:bg-red-50 mt-4 border-t border-gray-100 pt-4">
                        <i class="fas fa-sign-out-alt w-6 text-center mr-3 text-red-400"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="flex-1 py-6 px-3 sm:px-4 lg:px-6">
        <div class="max-w-7xl mx-auto">
            <!-- Page Header -->
            <div class="mb-6">
                @hasSection('header')
                    @yield('header')
                @else
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="min-w-0 flex-1">
                            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 truncate-2-lines leading-tight">
                                @yield('title', 'Dashboard')
                            </h1>
                            @hasSection('subtitle')
                                <p class="text-gray-600 mt-2 text-sm sm:text-base truncate-2-lines">
                                    @yield('subtitle')
                                </p>
                            @endif
                        </div>
                        
                        @hasSection('actions')
                            <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                                @yield('actions')
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 p-4 animate-fade-in">
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                        <i class="fas fa-check-circle text-green-500 text-lg"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-green-800 leading-tight">
                            {{ session('success') }}
                        </p>
                    </div>
                    <button type="button" class="ml-auto -mx-1.5 -my-1.5 text-green-500 hover:text-green-600" 
                            onclick="this.parentElement.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 animate-fade-in">
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                        <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-red-800 leading-tight">
                            {{ session('error') }}
                        </p>
                    </div>
                    <button type="button" class="ml-auto -mx-1.5 -my-1.5 text-red-500 hover:text-red-600" 
                            onclick="this.parentElement.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            @endif

            @if(session('warning'))
            <div class="mb-6 rounded-lg bg-yellow-50 border border-yellow-200 p-4 animate-fade-in">
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                        <i class="fas fa-exclamation-triangle text-yellow-500 text-lg"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-yellow-800 leading-tight">
                            {{ session('warning') }}
                        </p>
                    </div>
                    <button type="button" class="ml-auto -mx-1.5 -my-1.5 text-yellow-500 hover:text-yellow-600" 
                            onclick="this.parentElement.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            @endif

            @if(session('info'))
            <div class="mb-6 rounded-lg bg-blue-50 border border-blue-200 p-4 animate-fade-in">
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                        <i class="fas fa-info-circle text-blue-500 text-lg"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium text-blue-800 leading-tight">
                            {{ session('info') }}
                        </p>
                    </div>
                    <button type="button" class="ml-auto -mx-1.5 -my-1.5 text-blue-500 hover:text-blue-600" 
                            onclick="this.parentElement.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 animate-fade-in">
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                        <i class="fas fa-exclamation-triangle text-red-500 text-lg"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <h3 class="text-sm font-semibold text-red-800 mb-2">Terjadi kesalahan:</h3>
                        <div class="text-sm text-red-700 space-y-1 max-h-32 overflow-y-auto pr-2">
                            @foreach($errors->all() as $error)
                                <div class="flex items-start">
                                    <i class="fas fa-circle text-[6px] mt-1.5 mr-2 text-red-500 flex-shrink-0"></i>
                                    <span class="leading-relaxed">{{ $error }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" class="ml-auto -mx-1.5 -my-1.5 text-red-500 hover:text-red-600 flex-shrink-0" 
                            onclick="this.parentElement.parentElement.remove()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            @endif

            <!-- Breadcrumbs (Optional) -->
            @hasSection('breadcrumbs')
                <div class="mb-6">
                    @yield('breadcrumbs')
                </div>
            @endif

            <!-- Main Content -->
            <div class="min-w-0">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-8">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-center md:text-left">
                    <p class="text-gray-600 text-sm">
                        &copy; {{ date('Y') }} {{ $institution->nama ?? 'SIPMAS' }}. 
                        <span class="hidden sm:inline">Hak Cipta Dilindungi.</span>
                    </p>
                    <p class="text-gray-500 text-xs mt-1">
                        SIPMAS v1.0
                    </p>
                </div>
                <div class="flex items-center justify-center space-x-2 text-gray-500 text-sm">
                    <div class="hidden sm:flex items-center space-x-2">
                        <div class="h-2 w-2 bg-gray-300 rounded-full"></div>
                        <span>{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-right text-xs"></i>
                        <span class="font-medium text-gray-700">
                            {{ $institution->nama ?? 'Institusi' }}
                        </span>
                    </div>
                    <div class="sm:hidden text-center">
                        <p class="text-xs text-gray-500">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ $institution->nama ?? 'Institusi' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Additional JavaScript -->
    <script>
        // Add fade-in animation
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation class to elements
            const style = document.createElement('style');
            style.textContent = `
                @keyframes fadeIn {
                    from { opacity: 0; transform: translateY(-10px); }
                    to { opacity: 1; transform: translateY(0); }
                }
                .animate-fade-in {
                    animation: fadeIn 0.3s ease-out;
                }
            `;
            document.head.appendChild(style);

            // Auto-dismiss flash messages after 5 seconds
            setTimeout(() => {
                document.querySelectorAll('.bg-green-50, .bg-red-50, .bg-yellow-50, .bg-blue-50').forEach(el => {
                    if (el.closest('.mb-6')) {
                        el.style.opacity = '0';
                        el.style.transition = 'opacity 0.3s';
                        setTimeout(() => el.remove(), 300);
                    }
                });
            }, 5000);
        });

        // Mobile menu toggle
        document.addEventListener('alpine:init', () => {
            Alpine.data('mobileMenu', () => ({
                open: false,
                toggle() {
                    this.open = !this.open;
                }
            }));
        });
    </script>
    
    @stack('scripts')
</body>
</html>