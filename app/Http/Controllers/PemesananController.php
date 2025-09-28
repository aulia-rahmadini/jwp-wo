<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;
use App\Models\Catalog;

class PemesananController extends Controller
{
    public function create($id)
    {
        $katalog = Catalog::findOrFail($id);
        return view('form', compact('katalog'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'email' => 'required|email',
            'tanggal_acara' => 'required|date',
            'katalog_id' => 'required|exists:catalogs,id',
        ]);

        Pemesanan::create([
            'catalog_id' => $validated['katalog_id'],
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'tanggal_acara' => $validated['tanggal_acara'],
            // status otomatis 'request' dari default tabel
        ]);

        return back()->with('success', 'Pemesanan berhasil dikirim');
    }
}
