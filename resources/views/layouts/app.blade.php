<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    @vite('resources/css/app.css')
</head>
<body class="flex min-h-screen bg-gray-100">

    <!-- Side Navbar -->
    <aside class="w-64 bg-[#883355] text-white fixed h-full flex flex-col">
        <div class="p-6 flex items-center space-x-3">
            <img src="/images/logo_jwp.png" class="h-12 w-12 rounded-full" alt="Logo">
            <span class="font-bold text-lg">Admin Panel</span>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-[#aa4477]">Dashboard</a>
            <a href="{{ route('admin.catalog.index') }}" class="block px-3 py-2 rounded hover:bg-[#aa4477]">Catalogues</a>
            <a href="{{ route('admin.pemesanan.index') }}" class="block px-3 py-2 rounded hover:bg-[#aa4477]">Pemesanan</a>
        </nav>

        <div class="p-4 mt-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded hover:bg-[#aa4477]">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64 p-6">
        @yield('content')
    </main>

</body>
</html>
