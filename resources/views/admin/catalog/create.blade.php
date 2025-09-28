<!DOCTYPE html>
<html>
<head>
    <title>Tambah Katalog</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow-lg rounded-xl w-full max-w-lg p-6">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Tambah Katalog</h1>

        {{-- Flash message sukses --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error validasi --}}
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('catalog.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Nama -->
            <div>
                <label class="block text-gray-700 mb-2">Nama Catalog</label>
                <input type="text" name="nama_catalog"
                       value="{{ old('nama_catalog') }}"
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300"
                       required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Harga -->
            <div>
                <label class="block text-gray-700 mb-2">Harga</label>
                <input type="number" name="harga"
                       value="{{ old('harga') }}"
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300"
                       required>
            </div>

            <!-- Kapasitas -->
            <div>
                <label class="block text-gray-700 mb-2">Kapasitas</label>
                <input type="number" name="kapasitas"
                       value="{{ old('kapasitas') }}"
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300"
                       required>
            </div>

            <!-- Upload Gambar -->
            <div>
                <label class="block text-gray-700 mb-2">Gambar (jpg/png)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png"
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300" required>
            </div>

            <!-- Tombol -->
            <div class="flex justify-between mt-6">
                <a href="{{ route('catalog.index') }}"
                   class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Kembali</a>
                <button type="submit"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>
