<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Homepage')</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gayathri:wght@100;400;700&display=swap" rel="stylesheet">
    @stack('styles')
</head>

<body class="bg-gray-100 pt-20">
    <!-- Navbar -->
    <nav class="bg-[#883355] shadow-md px-6 py-3 flex items-center justify-between fixed top-0 w-full z-50">
        
        <!-- Logo -->
        <div class="flex items-center">
            <img src="/images/logo_jwp.png" alt="Logo" class="h-12 w-12 rounded-full object-contain">
        </div>

        <!-- Menu -->
        <ul class="flex space-x-10 text-sm font-medium text-white">
            <li><a href="/" class="hover:text-white">HOME</a></li>
            <li><a href="#" class="hover:text-white">CATALOGUE</a></li>
        </ul>

        <!-- Icon Telepon -->
        <div class="text-white hover:text-white cursor-pointer">
            <i class="bi bi-telephone"></i>
        </div>
    </nav>

    {{-- Konten dinamis --}}
    <main>
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
