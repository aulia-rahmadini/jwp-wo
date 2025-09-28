<x-guest-layout>
    <div class="py-16 px-8 md:px-20">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kolom 1: Nama katalog & gambar --}}
                <div>
                    <div class="bg-[#883355] text-white rounded mb-4 flex items-center h-24">
                        <h2 class="text-4xl font-bold ml-4">{{ $katalog->nama_catalog }}</h2>
                    </div>

                    <img src="{{ asset('storage/' . $katalog->image) }}"
                        alt="{{ $katalog->nama_catalog }}"
                        class="w-full h-80 object-cover rounded bg-gray-300">
                </div>

                {{-- Kolom 2: Harga, deskripsi, dan form --}}
                <div>
                    <div class="bg-[#883355] text-white rounded mb-4 flex flex-col justify-center h-24">
                        <p class="text-3xl font-bold ml-4">Rp {{ number_format($katalog->harga, 0, ',', '.') }}</p>
                        <p class="text-sm ml-4">KAPASITAS: {{ $katalog->kapasitas ?? '—' }} orang</p>
                    </div>

                    <div class="bg-[#883355] p-4 rounded mb-4 text-white">
                        <p>{{ $katalog->deskripsi }}</p>
                    </div>

                    {{-- Alert pesan sukses --}}
                    @if (session('success'))
                        <div id="alert-success"
                            class="fixed inset-0 z-50 flex items-center justify-center">

                            {{-- Overlay gelap + blur --}}
                            <div class="absolute inset-0 bg-black/30 backdrop-blur-sm"></div>

                            {{-- Konten popup --}}
                            <div class="relative bg-white p-6 rounded shadow text-center max-w-sm w-full">
                                <p class="text-xl font-bold text-[#883355]">{{ session('success') }}</p>
                                <button onclick="window.location.href='{{ url('/') }}'"
                                        class="mt-4 bg-[#883355] text-white px-4 py-2 rounded">
                                    OK
                                </button>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('form.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="hidden" name="katalog_id" value="{{ $katalog->id }}">

                        <div>
                            <label class="block text-sm font-medium">Nama :</label>
                            <input type="text" name="nama" class="w-full border rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Email :</label>
                            <input type="email" name="email" class="w-full border rounded p-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium">Tanggal Acara :</label>
                            <input type="date" name="tanggal_acara" class="w-full border rounded p-2" required>
                        </div>
                        <button type="submit" class="bg-[#883355] text-white px-4 py-2 rounded w-full">
                            PESAN SEKARANG
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-guest-layout>