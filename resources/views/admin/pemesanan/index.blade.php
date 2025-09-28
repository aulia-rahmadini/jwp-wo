@extends('layouts.app')

@section('title', 'Daftar Pemesanan')

@section('content')
<div class="py-16 px-8 md:px-20">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Daftar Pemesanan</h1>

        @if (session('success'))
            <div class="mb-4 bg-green-500 text-white px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-[#883355] text-white">
                    <th class="p-2 border">Nama</th>
                    <th class="p-2 border">Email</th>
                    <th class="p-2 border">Tanggal Acara</th>
                    <th class="p-2 border">Katalog</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pemesanan as $item)
                <tr>
                    <td class="p-2 border">{{ $item->nama }}</td>
                    <td class="p-2 border">{{ $item->email }}</td>
                    <td class="p-2 border">{{ $item->tanggal_acara }}</td>
                    <td class="p-2 border">{{ $item->catalog->nama_catalog ?? '-' }}</td>
                    <td class="p-2 border">{{ ucfirst($item->status) }}</td>
                    <td class="p-2 border text-center">
                        @if ($item->status === 'request')
                        <form action="{{ route('admin.pemesanan.approve', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="bg-green-500 text-white px-3 py-1 rounded">
                                Approve
                            </button>
                        </form>
                        @else
                            <span class="text-green-600 font-bold">Approved</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
