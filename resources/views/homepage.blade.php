<!-- resources/views/homepage.blade.php -->
@extends('layouts.app')

@section('title', 'Homepage')

@section('content')
    <!-- Header Section -->
    <header class="relative mb-20">
        <img src="/images/header_jwp.png" alt="Wedding Header" class="w-full h-[650px] object-cover">
        <div class="absolute inset-0 bg-black/40 flex flex-col items-center justify-center text-center px-4">
        </div>
    </header>

    <!-- Section Maroon -->
    <section class="bg-[#883355] text-white py-16 px-8 md:px-20">
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center">
            <div>
                <p class="mb-4">
                    Pernikahan adalah perjalanan sakral yang dimulai dari sebuah janji suci.
                </p>
                <p>
                    Kami hadir untuk merangkai setiap detail indah, dari momen bahagia hingga kenangan abadi,
                    agar hari istimewa Anda menjadi sempurna dan penuh makna.
                </p>
            </div>
            <div class="text-center md:text-right">
                <h2 class="text-2xl md:text-3xl font-light tracking-widest">
                    FOREVER BEGINS HERE
                </h2>
            </div>
        </div>
    </section>

    <!-- Section List Katalog -->
    <section class="py-16 px-8 md:px-20 bg-gray-50">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-3xl font-light text-center mb-12 tracking-widest text-[#883355]">OUR CATALOGUE</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @foreach($catalogs as $item)
                    <div class="bg-white shadow-md rounded-lg overflow-hidden hover:shadow-xl transition">
                        <a href="{{ route('form.show', $item->id) }}">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->nama_catalog }}" class="h-48 w-full object-cover">
                        </a>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-[#883355] mb-2">{{ $item->nama_catalog }}</h3>
                            <p class="text-sm text-gray-600 mb-3">{{ $item->deskripsi }}</p>
                            <p class="text-[#883355] font-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>

                            <a href="{{ route('form.show', $item->id) }}" class="block bg-[#883355] text-white px-4 py-2 rounded text-center mt-3">
                                PESAN SEKARANG
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
