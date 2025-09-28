<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-gray-100 pt-20">
    <!-- Navbar Guest -->
    <nav class="bg-[#883355] shadow-md px-6 py-3 flex items-center justify-between fixed top-0 w-full z-50">
        <div class="flex items-center">
            <img src="/images/logo_jwp.png" alt="Logo" class="h-12 w-12 rounded-full object-contain">
        </div>
        <ul class="flex space-x-10 text-sm font-medium text-white">
            <li><a href="/" class="hover:text-white">HOME</a></li>
            <li><a href="#" class="hover:text-white">CATALOGUE</a></li>
            <!-- <li><a href="{{ route('login') }}" class="hover:text-white">LOGIN</a></li>
            <li><a href="{{ route('register') }}" class="hover:text-white">REGISTER</a></li> -->
        </ul>
        <div class="text-white">
            <i class="bi bi-telephone"></i>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>
</html>
