<!DOCTYPE html>
<html>
<head>
    <title>Daftar Katalog</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow-lg rounded-xl w-full max-w-5xl p-6">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Daftar Katalog</h1>
        <!-- Tombol Tambah -->
        <div class="mb-4 flex justify-end">
            <a href="{{ route('catalog.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Tambah Katalog</a>
        </div>
        <!-- Tabel -->
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200 text-left">
                    <th class="p-3 border">No</th>
                    <th class="p-3 border">Nama</th>
                    <th class="p-3 border">Deskripsi</th>
                    <th class="p-3 border">Harga</th>
                    <th class="p-3 border">Kapasitas</th>
                    <th class="p-3 border">Gambar</th>
                    <th class="p-3 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($catalog as $index => $item)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border">{{ $index + 1 }}</td>
                    <td class="p-3 border">{{ $item->nama_catalog }}</td>
                    <td class="p-3 border">{{ $item->deskripsi }}</td>
                    <td class="p-3 border">Rp {{ number_format($item->harga,0,',','.') }}</td>
                    <td class="p-3 border">{{ $item->kapasitas }}</td>
                    <td class="p-3 border">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" class="w-20 h-20 object-cover rounded">
                        @endif
                    </td>
                    <td class="p-3 border flex space-x-2">
                        <a href="{{ route('catalog.edit', $item->id) }}" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a>
                        <form action="{{ route('catalog.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>