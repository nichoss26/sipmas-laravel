<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin SIPMAS - Sistem Pengaduan Masyarakat')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .admin-sidebar {
            transition: all 0.3s ease;
        }
        .sidebar-collapsed {
            width: 5rem;
        }
        .sidebar-expanded {
            width: 16rem;
        }
        .admin-content {
            transition: all 0.3s ease;
        }
        .content-expanded {
            margin-left: 16rem;
        }
        .content-collapsed {
            margin-left: 5rem;
        }
        .sidebar-item-text {
            transition: all 0.3s ease;
            opacity: 1;
        }
        .sidebar-collapsed .sidebar-item-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.mobile-open {
                transform: translateX(0);
            }
            .admin-content {
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-50 font-sans flex">
    <!-- Sidebar -->
    <div id="sidebar" class="admin-sidebar sidebar-expanded bg-slate-800 min-h-screen fixed left-0 top-0 z-40">
        <!-- Logo & Toggle -->
        <div class="p-4 border-b border-slate-700 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 min-w-0">
                <div class="bg-gradient-to-r from-purple-500 to-indigo-600 p-2 rounded-lg flex-shrink-0">
                    <i class="fas fa-crown text-white text-lg"></i>
                </div>
                <div class="sidebar-item-text">
                    <span class="text-xl font-bold text-white block truncate">SIPMAS</span>
                    <span class="text-xs text-purple-300 font-medium block">Admin Panel</span>
                </div>
            </a>
            <button onclick="toggleSidebar()" class="text-slate-300 hover:text-white p-1 rounded-lg hover:bg-slate-700 transition-colors duration-200 flex-shrink-0">
                <i class="fas fa-bars text-sm"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="p-4 space-y-2">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg transition-all duration-200 
                      {{ ($active ?? '') === 'admin-dashboard' ? 
                         'bg-purple-600 text-white shadow-lg' : 
                         'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                <i class="fas fa-chart-bar w-5 flex-shrink-0"></i>
                <span class="sidebar-item-text font-medium truncate">Dashboard</span>
            </a>

            <!-- Kelola Users -->
            <a href="{{ route('admin.users.index') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg transition-all duration-200 
                      {{ ($active ?? '') === 'admin-users' ? 
                         'bg-blue-600 text-white shadow-lg' : 
                         'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                <i class="fas fa-users w-5 flex-shrink-0"></i>
                <span class="sidebar-item-text font-medium truncate">Kelola Users</span>
            </a>

            <!-- Kelola Pengaduan -->
            <a href="{{ route('admin.pengaduan.index') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg transition-all duration-200 
                      {{ ($active ?? '') === 'admin-pengaduan' ? 
                         'bg-green-600 text-white shadow-lg' : 
                         'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                <i class="fas fa-list-check w-5 flex-shrink-0"></i>
                <span class="sidebar-item-text font-medium truncate">Kelola Pengaduan</span>
            </a>

            <!-- Kelola Success Stories -->
            <a href="{{ route('admin.success-stories.index') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg transition-all duration-200 
                      {{ ($active ?? '') === 'admin-success-stories' ? 
                         'bg-amber-600 text-white shadow-lg' : 
                         'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                <i class="fas fa-trophy w-5 flex-shrink-0"></i>
                <span class="sidebar-item-text font-medium truncate">Success Stories</span>
            </a>

            <!-- Kelola Instansi -->
            <a href="{{ route('admin.institutions.index') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg transition-all duration-200 
                      {{ ($active ?? '') === 'admin-institutions' ? 
                         'bg-cyan-600 text-white shadow-lg' : 
                         'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                <i class="fas fa-building w-5 flex-shrink-0"></i>
                <span class="sidebar-item-text font-medium truncate">Kelola Instansi</span>
            </a>

            <!-- Reports -->
            <a href="{{ route('admin.reports') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg transition-all duration-200 
                      {{ ($active ?? '') === 'admin-reports' ? 
                         'bg-red-600 text-white shadow-lg' : 
                         'text-slate-300 hover:bg-slate-700 hover:text-white' }}">
                <i class="fas fa-chart-pie w-5 flex-shrink-0"></i>
                <span class="sidebar-item-text font-medium truncate">Laporan</span>
            </a>

            <!-- Divider -->
            <div class="border-t border-slate-700 my-4"></div>

            <!-- Public Site -->
            <a href="{{ url('/') }}" 
               class="flex items-center space-x-3 px-3 py-3 rounded-lg transition-all duration-200 text-slate-300 hover:bg-slate-700 hover:text-white">
                <i class="fas fa-external-link-alt w-5 flex-shrink-0"></i>
                <span class="sidebar-item-text font-medium truncate">Public Site</span>
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-700">
            <div class="flex items-center space-x-3 px-3 py-2 text-slate-400">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse flex-shrink-0"></div>
                <span class="sidebar-item-text text-xs font-medium truncate">System Online</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div id="main-content" class="admin-content content-expanded flex-1 min-h-screen transition-all duration-300">
        <!-- Top Header -->
        <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-30">
            <div class="flex items-center justify-between px-6 py-4">
                <!-- Page Title & Mobile Menu -->
                <div class="flex items-center space-x-4">
                    <button onclick="toggleMobileSidebar()" class="lg:hidden text-slate-600 hover:text-slate-800 p-2 rounded-lg hover:bg-slate-100 transition-colors duration-200">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">@yield('page-title', 'Admin Dashboard')</h1>
                        <p class="text-slate-600 text-sm">@yield('page-description', 'Sistem Pengaduan Masyarakat')</p>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <button class="relative p-2 text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors duration-200">
                        <i class="fas fa-bell"></i>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                    </button>

                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="flex items-center space-x-3 p-2 rounded-lg hover:bg-slate-100 transition-all duration-200">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-500 to-indigo-600 flex items-center justify-center text-white font-semibold text-sm">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-sm font-medium text-slate-800">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-slate-500">Administrator</div>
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
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-slate-200 py-1 z-50">
                            <a href="{{ url('/profile') }}" 
                               class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition-colors duration-200">
                                <i class="fas fa-user mr-3 text-blue-500"></i>Profile
                            </a>
                            <a href="{{ url('/') }}" 
                               class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition-colors duration-200">
                                <i class="fas fa-external-link-alt mr-3 text-green-500"></i>Public Site
                            </a>
                            <div class="border-t border-slate-200 my-1"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-200">
                                    <i class="fas fa-sign-out-alt mr-3"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-6">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200 mt-auto">
            <div class="px-6 py-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div class="text-sm text-slate-600">
                        &copy; {{ date('Y') }} SIPMAS - Sistem Pengaduan Masyarakat. All rights reserved.
                    </div>
                    <div class="flex items-center space-x-4 mt-2 md:mt-0">
                        <span class="text-sm text-slate-500">Admin Panel v1.0</span>
                        <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <script>
        // Toggle sidebar collapse/expand
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('main-content');
            
            if (sidebar.classList.contains('sidebar-expanded')) {
                // Collapse sidebar
                sidebar.classList.remove('sidebar-expanded');
                sidebar.classList.add('sidebar-collapsed');
                content.classList.remove('content-expanded');
                content.classList.add('content-collapsed');
            } else {
                // Expand sidebar
                sidebar.classList.remove('sidebar-collapsed');
                sidebar.classList.add('sidebar-expanded');
                content.classList.remove('content-collapsed');
                content.classList.add('content-expanded');
            }
        }

        // Toggle mobile sidebar
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-open');
        }

        // Close mobile sidebar when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const mobileMenuButton = document.querySelector('button[onclick="toggleMobileSidebar()"]');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !mobileMenuButton.contains(event.target)) {
                sidebar.classList.remove('mobile-open');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('mobile-open');
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>