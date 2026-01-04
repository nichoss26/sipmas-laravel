<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPMAS - Sistem Pengaduan Masyarakat')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-cyan-100 min-h-screen flex flex-col">
    <div class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center space-x-2 group">
                    <div class="bg-gradient-to-r from-blue-600 to-cyan-500 p-2 rounded-lg shadow-lg transform group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-cyan-500 bg-clip-text text-transparent">
                        SIPMAS
                    </span>
                </a>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                    @yield('page-title')
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    @yield('page-subtitle')
                </p>
            </div>

            <!-- Content -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                @yield('content')
            </div>

            <!-- Footer Links -->
            <div class="text-center">
                <p class="text-sm text-gray-600">
                    @yield('auth-links')
                </p>
                <a href="{{ url('/') }}" class="text-sm text-blue-600 hover:text-blue-500 mt-4 inline-block">
                    <i class="fas fa-arrow-left mr-1"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <!-- Simple Footer untuk Auth Pages -->
    <x-footer simple="true" />
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>