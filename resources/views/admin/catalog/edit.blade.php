<!DOCTYPE html>
<html>
<head>
    <title>Edit Katalog</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow-lg rounded-xl w-full max-w-lg p-6">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Edit Katalog</h1>

        <form action="{{ route('catalog.update', $catalog->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div>
                <label class="block text-gray-700 mb-2">Nama Catalog</label>
                <input type="text" name="nama_catalog" value="{{ old('nama_catalog', $catalog->nama_catalog) }}" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300" required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300">{{ old('deskripsi', $catalog->deskripsi) }}</textarea>
            </div>

            <!-- Harga -->
            <div>
                <label class="block text-gray-700 mb-2">Harga</label>
                <input type="number" name="harga" value="{{ old('harga', $catalog->harga) }}" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300" required>
            </div>

            <!-- Kapasitas -->
            <div>
                <label class="block text-gray-700 mb-2">Kapasitas</label>
                <input type="number" name="kapasitas" value="{{ old('kapasitas', $catalog->kapasitas) }}" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300" required>
            </div>

            <!-- Upload Gambar -->
            <div>
                <label class="block text-gray-700 mb-2">Gambar (jpg/png)</label>
                @if($catalog->image)
                    <img src="{{ asset('storage/' . $catalog->image) }}" class="w-32 h-32 object-cover mb-2 rounded">
                @endif
                <input type="file" name="image" accept=".jpg,.jpeg,.png" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-300">
                <small class="text-gray-500">Kosongkan jika tidak ingin mengganti gambar</small>
            </div>

            <!-- Tombol -->
            <div class="flex justify-between mt-6">
                <a href="{{ route('catalog.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Kembali</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Update</button>
            </div>
        </form>
    </div>
</body>
</html>
