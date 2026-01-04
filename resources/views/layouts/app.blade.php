<!DOCTYPE html>
<html lang="id">
<head>
  <style>
    .footer-link:hover {
        transform: translateX(5px);
        transition: all 0.3s ease;
    }
    
    .social-icon {
        transition: all 0.3s ease;
    }
    
    .social-icon:hover {
        transform: translateY(-2px);
    }
</style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPMAS - Sistem Pengaduan Masyarakat')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans flex flex-col min-h-screen">
    <x-header active="{{ $active ?? '' }}" />
    
    <main class="flex-grow">
        @yield('content')
    </main>

    <x-footer />
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>