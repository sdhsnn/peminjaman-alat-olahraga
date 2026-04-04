<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;
use Carbon\Carbon;

class PeminjamController extends Controller
{
    public function index(Request $request)
    {
        $query = Alat::query();

        // Fitur Filter Kategori
        if ($request->has('kategori') && $request->kategori != 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        // Fitur Search
        if ($request->has('search')) {
            $query->where('nama_alat', 'like', '%' . $request->search . '%');
        }

        $alats = $query->get();
        
        // Ambil daftar kategori unik untuk tombol filter
        $categories = Alat::distinct()->pluck('kategori');

        return view('peminjam.dashboard', compact('alats', 'categories'));
    }

    public function ajukanPeminjaman($id)
    {
        $alat = Alat::findOrFail($id);
        return view('peminjam.ajukan', compact('alat'));
    }

    public function storePeminjaman(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'id_alat'     => 'required|exists:alats,id',
            'jumlah'      => 'required|integer|min:1',
            'tgl_pinjam'  => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'tujuan'      => 'required|string|max:255',
        ], [
            // Custom Pesan Error (Opsional)
            'tgl_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam!',
        ]);

        // 2. Cek Stok (Keamanan tambahan)
        $alat = Alat::find($request->id_alat);
        if ($request->jumlah > $alat->stok_tersedia) {
            return back()->with('error', 'Maaf, stok tidak mencukupi.');
        }

        // 3. Simpan ke Database
        Peminjaman::create([
            'user_id'     => Auth::id(), // Mengambil ID user yang sedang login
            'alat_id'     => $request->id_alat,
            'jumlah'      => $request->jumlah,
            'tgl_pinjam'  => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'tujuan'      => $request->tujuan,
            'status'      => 'pending', // Default status
        ]);

        // 4. Redirect ke Dashboard atau Riwayat dengan pesan sukses
        return redirect()->route('peminjam.dashboard')->with('success', 'Permintaan pinjam berhasil dikirim. Menunggu verifikasi petugas!');
    }

    public function kembali()
    {
        return view ('peminjam.kembali');
    }
}
