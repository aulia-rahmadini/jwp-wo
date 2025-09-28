<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    // Halaman admin untuk melihat semua pemesanan
    public function index()
    {
        // Ambil pemesanan beserta relasi catalog
        $pemesanan = Pemesanan::with('catalog')->orderByDesc('created_at')->get();

        return view('admin.pemesanan.index', compact('pemesanan'));
    }

    // Admin menyetujui pemesanan
    public function approve($id)
    {
        $pesan = Pemesanan::findOrFail($id);
        $pesan->status = 'approved';
        $pesan->save();

        return back()->with('success', 'Status pemesanan berhasil diubah ke Approved');
    }
}
