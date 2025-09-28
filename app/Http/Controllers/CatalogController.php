<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index()
    {
        $catalog = Catalog::all();
        return view('admin.catalog.index', compact('catalog'));
    }

    public function showHome()
    {
        $catalogs = Catalog::all(); // ambil semua katalog
        return view('homepage', compact('catalogs'));
    }

    public function create()
    {
        return view('admin.catalog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_catalog' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric',
            'kapasitas' => 'required|integer',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048', // max 2MB
        ]);

        // Simpan file
        $imagePath = $request->file('image')->store('catalog_images', 'public');

        Catalog::create([
            'nama_catalog' => $request->nama_catalog,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'kapasitas' => $request->kapasitas,
            'image' => $imagePath,
        ]);

        return redirect()->route('catalog.index')->with('success', 'Katalog berhasil ditambahkan.');
    }

    public function edit(Catalog $catalog)
    {
        return view('admin.catalog.edit', compact('catalog'));
    }

    public function update(Request $request, Catalog $catalog)
    {
        $request->validate([
            'nama_catalog' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric',
            'kapasitas' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama_catalog','deskripsi','harga','kapasitas']);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('catalog_images', 'public');
            $data['image'] = $imagePath;
        }

        $catalog->update($data);

        return redirect()->route('catalog.index')->with('success', 'Katalog berhasil diperbarui.');
    }

    public function destroy(Catalog $catalog)
    {
        $catalog->delete();
        return redirect()->route('catalog.index')->with('success', 'Katalog berhasil dihapus.');
    }
}
